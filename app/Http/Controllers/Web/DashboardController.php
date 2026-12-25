<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReportMetricsService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, ReportMetricsService $metricsService): View
    {
        $user = $request->user();
        $endDate = CarbonImmutable::today();
        $startDate = $endDate->subDays(6);
        $canViewFinancialMetrics = $user->hasRole('super_admin')
            || $user->hasPermission('billing.manage')
            || $user->can('reports.view-aggregate');

        $view = match (true) {
            $user->hasRole('manajemen') => 'dashboard.management',
            $user->hasRole('dokter') => 'dashboard.doctor',
            default => 'dashboard.admin',
        };

        return view($view, [
            'user' => $user,
            'metrics' => $metricsService->summary($startDate, $endDate, $canViewFinancialMetrics),
            'startDate' => $startDate,
            'endDate' => $endDate,
            'canViewFinancialMetrics' => $canViewFinancialMetrics,
        ]);
    }
}
