<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Polyclinic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_can_view_aggregate_report_and_export_but_not_patient_details(): void
    {
        $management = $this->createUserWithRole('manajemen');
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create();
        $polyclinic = Polyclinic::factory()->create();
        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'appointment_date' => today()->toDateString(),
        ]);
        Payment::factory()->create(['amount' => 123000, 'created_at' => now()]);

        $period = ['start_date' => today()->toDateString(), 'end_date' => today()->toDateString()];
        $response = $this->actingAs($management)
            ->withoutVite()
            ->get(route('reports.index', $period));

        $response->assertOk()
            ->assertViewHas('summary', fn (array $summary) => $summary['totals']['appointments'] === 1
                && $summary['totals']['revenue'] === 123000.0);

        $this->actingAs($management)
            ->get(route('reports.detailed', $period))
            ->assertForbidden();
        $this->actingAs($management)
            ->get(route('reports.export', $period))
            ->assertDownload();
    }

    public function test_admin_can_view_detailed_report(): void
    {
        $admin = $this->createUserWithRole('admin_rs');
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create();
        $polyclinic = Polyclinic::factory()->create();
        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'appointment_date' => today()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->withoutVite()
            ->get(route('reports.detailed', [
                'start_date' => today()->toDateString(),
                'end_date' => today()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee($patient->full_name);
    }

    public function test_dashboard_renders_live_aggregate_metrics(): void
    {
        $admin = $this->createUserWithRole('admin_rs');
        $patients = Patient::factory()->count(2)->create();
        $doctor = Doctor::factory()->create();
        $polyclinic = Polyclinic::factory()->create();
        Appointment::factory()->create([
            'patient_id' => $patients->first()->id,
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'appointment_date' => today()->toDateString(),
        ]);
        $this->actingAs($admin)
            ->withoutVite()
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-dashboard-chart', false)
            ->assertSee('Total pasien')
            ->assertSee('Akses cepat')
            ->assertViewHas('metrics', fn (array $metrics) => $metrics['totals']['patients'] === 2
                && $metrics['totals']['appointments'] === 1);
    }

    public function test_dashboard_shows_an_empty_state_when_there_is_no_activity(): void
    {
        $admin = $this->createUserWithRole('admin_rs');

        $this->actingAs($admin)
            ->withoutVite()
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Belum ada aktivitas pada periode ini')
            ->assertDontSee('data-dashboard-chart', false);
    }

    public function test_dashboard_hides_financial_metrics_from_roles_without_billing_access(): void
    {
        $doctor = $this->createUserWithRole('dokter');
        Payment::factory()->create(['amount' => 999000, 'created_at' => now()]);

        $this->actingAs($doctor)
            ->withoutVite()
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Pendapatan (7 hari)')
            ->assertViewHas('metrics', fn (array $metrics) => $metrics['totals']['revenue'] === null
                && array_filter($metrics['chart']['payments'], fn ($payment) => $payment !== null) === []);
    }
}
