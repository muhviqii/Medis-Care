<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutpatientWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsRole(string $roleSlug): User
    {
        $user = $this->createUserWithRole($roleSlug);
        $this->actingAs($user);

        return $user;
    }

    public function test_medical_record_created_from_visit_remains_linked_to_that_appointment(): void
    {
        $this->actingAsRole('super_admin');
        $appointment = Appointment::factory()->create(['status' => 'in_service']);

        $this->get(route('medical-records.create', [
            'patient_id' => $appointment->patient_id,
            'appointment_id' => $appointment->id,
        ]))
            ->assertOk()
            ->assertSee('name="appointment_id" value="'.$appointment->id.'"', false)
            ->assertSee('name="doctor_id"', false);

        $this->post(route('medical-records.store'), [
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
            'appointment_id' => $appointment->id,
            'examination_date' => now()->format('Y-m-d H:i:s'),
            'diagnoses' => [['diagnosis_name' => 'Diagnosis kunjungan']],
        ])->assertRedirect(route('patients.show', $appointment->patient_id));

        $record = MedicalRecord::query()->where('appointment_id', $appointment->id)->firstOrFail();
        $this->assertDatabaseHas('diagnoses', [
            'medical_record_id' => $record->id,
            'diagnosis_name' => 'Diagnosis kunjungan',
        ]);

        $this->get(route('outpatient.show', $appointment))
            ->assertOk()
            ->assertSee('Diagnosis kunjungan');
    }

    public function test_outpatient_visit_must_be_called_before_start_and_started_before_completion(): void
    {
        $this->actingAsRole('dokter');
        $appointment = Appointment::factory()->create();
        $queue = Queue::factory()->create([
            'appointment_id' => $appointment->id,
            'polyclinic_id' => $appointment->polyclinic_id,
            'queue_date' => today()->toDateString(),
            'status' => 'waiting',
        ]);

        $this->post(route('outpatient.start', $appointment))
            ->assertSessionHasErrors('status');
        $this->post(route('outpatient.complete', $appointment))
            ->assertSessionHasErrors('status');

        $this->post(route('queue.call', $queue))->assertSessionHasNoErrors();
        $this->post(route('outpatient.start', $appointment))->assertSessionHasNoErrors();
        $this->assertSame('in_service', $appointment->fresh()->status);
        $this->assertSame('in_service', $queue->fresh()->status);

        $this->post(route('outpatient.complete', $appointment))->assertSessionHasNoErrors();
        $this->assertSame('completed', $appointment->fresh()->status);
        $this->assertSame('completed', $queue->fresh()->status);
    }

    public function test_medical_record_cannot_be_linked_to_another_patients_appointment(): void
    {
        $this->actingAsRole('super_admin');
        $patientAppointment = Appointment::factory()->create();
        $otherAppointment = Appointment::factory()->create();

        $this->post(route('medical-records.store'), [
            'patient_id' => $patientAppointment->patient_id,
            'doctor_id' => $patientAppointment->doctor_id,
            'appointment_id' => $otherAppointment->id,
            'examination_date' => now()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('appointment_id');

        $this->assertDatabaseCount('medical_records', 0);
    }
}
