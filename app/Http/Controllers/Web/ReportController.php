<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\ReportMetricsService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, ReportMetricsService $metrics): View
    {
        Gate::authorize('reports.view-aggregate');

        [$start, $end] = $this->period($request);

        return view('reports.index', [
            'summary' => $metrics->summary($start, $end),
            'startDate' => $start->toDateString(),
            'endDate' => $end->toDateString(),
            'canViewDetailed' => $request->user()->can('reports.view-detailed'),
        ]);
    }

    public function detailed(Request $request): View
    {
        Gate::authorize('reports.view-detailed');

        [$start, $end] = $this->period($request);

        $appointments = Appointment::query()
            ->with(['patient:id,full_name,medical_record_number', 'doctor:id,name', 'polyclinic:id,name'])
            ->whereDate('appointment_date', '>=', $start->toDateString())
            ->whereDate('appointment_date', '<=', $end->toDateString())
            ->latest('appointment_date')
            ->paginate(30)
            ->withQueryString();

        return view('reports.detailed', [
            'appointments' => $appointments,
            'startDate' => $start->toDateString(),
            'endDate' => $end->toDateString(),
        ]);
    }

    public function export(Request $request, ReportMetricsService $metrics): StreamedResponse
    {
        Gate::authorize('reports.view-aggregate');
        Gate::authorize('reports.export');

        [$start, $end] = $this->period($request);
        $totals = $metrics->summary($start, $end)['totals'];

        return response()->streamDownload(function () use ($totals, $start, $end): void {
            $stream = fopen('php://output', 'wb');
            if ($stream === false) {
                throw new \RuntimeException('Tidak dapat membuat file laporan.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, ['Laporan MedisCare', $start->toDateString(), $end->toDateString()]);
            fputcsv($stream, ['Metrik', 'Nilai']);
            fputcsv($stream, ['Total pasien', $totals['patients']]);
            fputcsv($stream, ['Pasien baru', $totals['new_patients']]);
            fputcsv($stream, ['Kunjungan', $totals['appointments']]);
            fputcsv($stream, ['Rawat inap', $totals['admissions']]);
            fputcsv($stream, ['Pembayaran berhasil', $totals['revenue']]);
            fputcsv($stream, ['Tagihan belum lunas', $totals['unpaid_invoices']]);
            fputcsv($stream, ['Dokter aktif', $totals['active_doctors']]);
            fputcsv($stream, ['Bed tersedia', $totals['available_beds']]);
            fclose($stream);
        }, 'laporan-mediscare-'.$start->toDateString().'-'.$end->toDateString().'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{CarbonImmutable, CarbonImmutable}
     */
    private function period(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $end = CarbonImmutable::parse($validated['end_date'] ?? today()->toDateString())->startOfDay();
        $start = CarbonImmutable::parse($validated['start_date'] ?? $end->subDays(29)->toDateString())->startOfDay();

        if ($start->gt($end)) {
            throw ValidationException::withMessages([
                'start_date' => 'Tanggal mulai tidak boleh melewati tanggal akhir.',
            ]);
        }

        if ($start->diffInDays($end) > 365) {
            throw ValidationException::withMessages([
                'end_date' => 'Rentang laporan maksimal 366 hari.',
            ]);
        }

        return [$start, $end];
    }
}
