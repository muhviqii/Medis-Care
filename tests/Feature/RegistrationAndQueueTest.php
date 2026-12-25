<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationAndQueueTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsRole(string $roleSlug): User
    {
        $user = $this->createUserWithRole($roleSlug);
        $this->actingAs($user);

        return $user;
    }

    public function test_registering_existing_patient_generates_sequential_queue_numbers(): void
    {
        $this->actingAsRole('petugas_pendaftaran');
        $polyclinic = Polyclinic::factory()->create();
        $doctor = Doctor::factory()->create(['polyclinic_id' => $polyclinic->id]);
        $schedule = DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'schedule_date' => now()->toDateString(),
        ]);
        $patientA = Patient::factory()->create();
        $patientB = Patient::factory()->create();

        $firstResponse = $this->post('/registration', [
            'patient_id' => $patientA->id,
            'polyclinic_id' => $polyclinic->id,
            'doctor_id' => $doctor->id,
            'doctor_schedule_id' => $schedule->id,
            'appointment_date' => now()->toDateString(),
        ]);

        $secondResponse = $this->post('/registration', [
            'patient_id' => $patientB->id,
            'polyclinic_id' => $polyclinic->id,
            'doctor_id' => $doctor->id,
            'doctor_schedule_id' => $schedule->id,
            'appointment_date' => now()->toDateString(),
        ]);

        $firstResponse->assertSessionHasNoErrors();
        $secondResponse->assertSessionHasNoErrors();
        $this->assertDatabaseCount('appointments', 2);
        $this->assertDatabaseCount('queues', 2);

        $queues = Queue::orderBy('id')->pluck('queue_number')->toArray();

        $this->assertEquals(['A-001', 'A-002'], $queues);
    }

    public function test_registration_staff_can_search_active_patients_without_exposing_nik(): void
    {
        $this->actingAsRole('petugas_pendaftaran');
        $patient = Patient::factory()->create([
            'full_name' => 'Siti Aminah',
            'medical_record_number' => 'MR-SEARCH-001',
            'nik' => '3201234567890001',
        ]);
        Patient::factory()->create([
            'full_name' => 'Siti Tidak Aktif',
            'nik' => '3201234567890002',
            'status' => 'inactive',
        ]);

        $this->getJson(route('registration.patients.search', ['q' => '3201234567890001']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'id' => $patient->id,
                'name' => 'Siti Aminah',
                'medical_record_number' => 'MR-SEARCH-001',
            ])
            ->assertJsonMissing(['nik' => '3201234567890001']);
    }

    public function test_registration_form_explains_patient_search_and_loads_doctors_by_clinic(): void
    {
        $this->actingAsRole('petugas_pendaftaran');

        $this->withoutVite()
            ->get(route('registration.create'))
            ->assertOk()
            ->assertSee('Cari menggunakan nama, nomor rekam medis, atau NIK.')
            ->assertSee('data-patient-search-url', false)
            ->assertSee('data-doctors-url-template', false)
            ->assertSee('data-schedules-url', false)
            ->assertSee('name="doctor_schedule_id"', false);
    }

    public function test_registration_patient_search_requires_the_registration_permission(): void
    {
        $this->actingAsRole('dokter');

        $this->getJson(route('registration.patients.search', ['q' => 'Siti']))
            ->assertForbidden();
    }

    public function test_schedule_lookup_returns_only_available_shifts_for_the_selected_doctor_and_date(): void
    {
        $this->actingAsRole('petugas_pendaftaran');
        $polyclinic = Polyclinic::factory()->create();
        $doctor = Doctor::factory()->create(['polyclinic_id' => $polyclinic->id]);
        $available = DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'schedule_date' => today()->toDateString(),
            'status' => 'available',
        ]);
        DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'schedule_date' => today()->toDateString(),
            'status' => 'on_leave',
        ]);
        DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'schedule_date' => today()->addDay()->toDateString(),
            'status' => 'available',
        ]);

        $this->getJson(route('registration.schedules', [
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'date' => today()->toDateString(),
        ]))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['id' => $available->id]);
    }

    public function test_registration_rejects_a_schedule_outside_the_selected_doctor_and_date(): void
    {
        $this->actingAsRole('petugas_pendaftaran');
        $polyclinic = Polyclinic::factory()->create();
        $doctor = Doctor::factory()->create(['polyclinic_id' => $polyclinic->id]);
        $patient = Patient::factory()->create();
        $schedule = DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'schedule_date' => today()->addDay()->toDateString(),
        ]);

        $this->post(route('registration.store'), [
            'patient_id' => $patient->id,
            'polyclinic_id' => $polyclinic->id,
            'doctor_id' => $doctor->id,
            'doctor_schedule_id' => $schedule->id,
            'appointment_date' => today()->toDateString(),
        ])
            ->assertSessionHasErrors('doctor_schedule_id');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_inactive_patients_cannot_be_registered_for_a_new_visit(): void
    {
        $this->actingAsRole('petugas_pendaftaran');
        $patient = Patient::factory()->create(['status' => 'inactive']);
        $polyclinic = Polyclinic::factory()->create();
        $doctor = Doctor::factory()->create(['polyclinic_id' => $polyclinic->id]);

        $this->post('/registration', [
            'patient_id' => $patient->id,
            'polyclinic_id' => $polyclinic->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => now()->toDateString(),
        ])
            ->assertSessionHasErrors('patient_id');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_registering_new_patient_creates_patient_with_mr_number_and_appointment(): void
    {
        $this->actingAsRole('petugas_pendaftaran');
        $polyclinic = Polyclinic::factory()->create();
        $doctor = Doctor::factory()->create(['polyclinic_id' => $polyclinic->id]);
        $schedule = DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'schedule_date' => now()->toDateString(),
        ]);

        $response = $this->post('/registration', [
            'new_patient' => [
                'nik' => '3201234567890099',
                'full_name' => 'Pasien Baru Test',
                'gender' => 'female',
                'birth_date' => '1995-05-05',
            ],
            'polyclinic_id' => $polyclinic->id,
            'doctor_id' => $doctor->id,
            'doctor_schedule_id' => $schedule->id,
            'appointment_date' => now()->toDateString(),
        ]);

        $patient = Patient::where('nik', '3201234567890099')->first();

        $this->assertNotNull($patient);
        $this->assertStringStartsWith('MR-', $patient->medical_record_number);
        $response->assertRedirect();
    }

    public function test_queue_requires_the_outpatient_visit_to_start_before_completion(): void
    {
        $this->actingAsRole('dokter');
        $polyclinic = Polyclinic::factory()->create();
        $queue = Queue::factory()->create(['polyclinic_id' => $polyclinic->id, 'queue_date' => now()->toDateString()]);

        $this->post(route('queue.call', $queue))->assertSessionHasNoErrors();
        $this->assertEquals('called', $queue->fresh()->status);

        $this->post(route('queue.complete', $queue))->assertSessionHasErrors('queue');
        $this->post(route('outpatient.start', $queue->appointment))->assertSessionHasNoErrors();
        $this->post(route('queue.complete', $queue))->assertSessionHasNoErrors();
        $queue->refresh();
        $this->assertEquals('completed', $queue->status);
        $this->assertEquals('completed', $queue->appointment->fresh()->status);
    }

    public function test_only_one_queue_per_polyclinic_can_be_called_until_the_current_visit_ends(): void
    {
        $this->actingAsRole('petugas_pendaftaran');
        $polyclinic = Polyclinic::factory()->create();
        $first = Queue::factory()->create(['polyclinic_id' => $polyclinic->id, 'queue_date' => today()->toDateString()]);
        $second = Queue::factory()->create(['polyclinic_id' => $polyclinic->id, 'queue_date' => today()->toDateString()]);

        $this->post(route('queue.call', $first))->assertSessionHasNoErrors();
        $this->post(route('queue.call', $second))->assertSessionHasErrors('queue');
        $this->assertSame('waiting', $second->fresh()->status);
    }
}
