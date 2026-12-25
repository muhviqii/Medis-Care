<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payment;
use Carbon\CarbonImmutable;

class ReportMetricsService
{
    public function summary(CarbonImmutable $start, CarbonImmutable $end, bool $includeFinancial = true): array
    {
        $startDate = $start->toDateString();
        $endDate = $end->toDateString();

        $appointmentCounts = Appointment::query()
            ->selectRaw('DATE(appointment_date) AS report_date, COUNT(*) AS total')
            ->whereDate('appointment_date', '>=', $startDate)
            ->whereDate('appointment_date', '<=', $endDate)
            ->groupByRaw('DATE(appointment_date)')
            ->pluck('total', 'report_date');

        $paymentTotals = $includeFinancial
            ? Payment::query()
                ->selectRaw('DATE(created_at) AS report_date, SUM(amount) AS total')
                ->where('status', 'success')
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $endDate)
                ->groupByRaw('DATE(created_at)')
                ->pluck('total', 'report_date')
            : collect();

        $labels = [];
        $appointmentsByDay = [];
        $paymentsByDay = [];

        for ($date = $start; $date->lte($end); $date = $date->addDay()) {
            $key = $date->toDateString();
            $labels[] = $date->format('d/m');
            $appointmentsByDay[] = (int) $appointmentCounts->get($key, 0);
            $paymentsByDay[] = $includeFinancial ? (float) $paymentTotals->get($key, 0) : null;
        }

        return [
            'totals' => [
                'patients' => Patient::query()->count(),
                'new_patients' => Patient::query()
                    ->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate)
                    ->count(),
                'appointments' => Appointment::query()
                    ->whereDate('appointment_date', '>=', $startDate)
                    ->whereDate('appointment_date', '<=', $endDate)
                    ->count(),
                'admissions' => Admission::query()
                    ->whereDate('admission_date', '>=', $startDate)
                    ->whereDate('admission_date', '<=', $endDate)
                    ->count(),
                'revenue' => $includeFinancial
                    ? (float) Payment::query()
                        ->where('status', 'success')
                        ->whereDate('created_at', '>=', $startDate)
                        ->whereDate('created_at', '<=', $endDate)
                        ->sum('amount')
                    : null,
                'unpaid_invoices' => $includeFinancial
                    ? Invoice::query()->whereIn('status', ['unpaid', 'partial'])->count()
                    : null,
                'active_doctors' => Doctor::query()->where('status', 'active')->count(),
                'available_beds' => Bed::query()->where('status', 'available')->count(),
            ],
            'chart' => [
                'labels' => $labels,
                'appointments' => $appointmentsByDay,
                'payments' => $paymentsByDay,
            ],
        ];
    }
}
