<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Queue;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Modul Rawat Jalan (Bagian 13). Alur: Pendaftaran -> Antrean -> Pemeriksaan ->
 * Diagnosis -> Tindakan -> Resep -> Administrasi -> Selesai. Sebagian besar tahapan
 * ini sudah ditangani modul Pendaftaran/Antrean (Tahap 5) dan Rekam Medis (Tahap 3);
 * controller ini menjadi "pusat" tampilan satu kunjungan rawat jalan dari awal sampai akhir.
 */
class OutpatientController extends Controller
{
    public function __construct(private readonly AuditLogService $audit) {}

    public function index(Request $request): View
    {
        $appointments = Appointment::with(['patient', 'doctor', 'polyclinic', 'queue'])
            ->whereDate('appointment_date', $request->date('date') ?? now())
            ->whereIn('status', ['registered', 'waiting', 'called', 'in_service'])
            ->orderBy('appointment_date')
            ->get();

        return view('outpatient.index', compact('appointments'));
    }

    /**
     * Layar satu kunjungan: ringkasan pasien + tautan cepat ke rekam medis, resep, lab, radiologi.
     */
    public function show(Appointment $outpatient): View
    {
        $outpatient->load(['patient', 'doctor', 'polyclinic', 'queue', 'medicalRecords.diagnoses', 'medicalRecords.actions', 'medicalRecords.prescriptions']);
        $visibleRecords = $outpatient->medicalRecords
            ->filter(fn ($record) => request()->user()->can('view', $record))
            ->values();
        $outpatient->setRelation('medicalRecords', $visibleRecords);

        return view('outpatient.show', ['appointment' => $outpatient]);
    }

    public function markInService(Appointment $outpatient): RedirectResponse
    {
        DB::transaction(function () use ($outpatient) {
            $queue = Queue::query()
                ->where('appointment_id', $outpatient->id)
                ->lockForUpdate()
                ->first();
            $appointment = Appointment::query()->lockForUpdate()->findOrFail($outpatient->id);

            if ($appointment->status !== 'called' || ! $queue || $queue->status !== 'called') {
                throw ValidationException::withMessages([
                    'status' => 'Pemeriksaan hanya dapat dimulai setelah antrean pasien dipanggil.',
                ]);
            }

            $appointment->update(['status' => 'in_service']);
            $queue->update(['status' => 'in_service']);
        });

        $this->audit->log('Started Outpatient Service', 'appointments', $outpatient->id);

        return back()->with('status', 'Pemeriksaan dimulai.');
    }

    public function complete(Appointment $outpatient): RedirectResponse
    {
        DB::transaction(function () use ($outpatient) {
            $queue = Queue::query()
                ->where('appointment_id', $outpatient->id)
                ->lockForUpdate()
                ->first();
            $appointment = Appointment::query()->lockForUpdate()->findOrFail($outpatient->id);

            if ($appointment->status !== 'in_service' || ! $queue || $queue->status !== 'in_service') {
                throw ValidationException::withMessages([
                    'status' => 'Kunjungan hanya dapat diselesaikan setelah pemeriksaan dimulai.',
                ]);
            }

            $appointment->update(['status' => 'completed']);
            $queue->update(['status' => 'completed', 'completed_at' => now()]);
        });

        $this->audit->log('Completed Outpatient Visit', 'appointments', $outpatient->id);

        return redirect()->route('outpatient.index')->with('status', 'Kunjungan rawat jalan selesai. Lanjutkan ke Administrasi untuk pembayaran.');
    }
}
