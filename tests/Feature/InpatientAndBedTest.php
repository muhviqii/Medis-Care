<?php

namespace Tests\Feature;

use App\Models\Bed;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InpatientAndBedTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsRole(string $roleSlug): User
    {
        $user = $this->createUserWithRole($roleSlug);
        $this->actingAs($user);

        return $user;
    }

    public function test_admitting_patient_marks_bed_as_occupied(): void
    {
        $this->actingAsRole('perawat');
        $room = Room::factory()->create();
        $bed = Bed::factory()->create(['room_id' => $room->id, 'status' => 'available']);
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create();

        $response = $this->post('/inpatient', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'bed_id' => $bed->id,
            'admission_date' => now()->toDateTimeString(),
        ]);

        $response->assertRedirect();
        $this->assertEquals('occupied', $bed->fresh()->status);
        $this->assertDatabaseHas('admissions', ['patient_id' => $patient->id, 'bed_id' => $bed->id, 'status' => 'admitted']);
    }

    public function test_discharging_patient_marks_bed_as_cleaning_not_directly_available(): void
    {
        $user = $this->actingAsRole('perawat');
        $room = Room::factory()->create();
        $bed = Bed::factory()->create(['room_id' => $room->id, 'status' => 'occupied']);
        $admission = \App\Models\Admission::factory()->create(['bed_id' => $bed->id, 'status' => 'admitted']);

        $response = $this->post("/inpatient/{$admission->id}/discharge", [
            'discharge_date' => now()->toDateTimeString(),
        ]);

        $response->assertRedirect(route('inpatient.index'));
        $this->assertEquals('discharged', $admission->fresh()->status);
        $this->assertEquals('cleaning', $bed->fresh()->status);
    }

    public function test_occupied_bed_cannot_be_double_booked(): void
    {
        $this->actingAsRole('perawat');
        $room = Room::factory()->create();
        $bed = Bed::factory()->create(['room_id' => $room->id, 'status' => 'occupied']);
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create();

        $response = $this->post('/inpatient', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'bed_id' => $bed->id,
            'admission_date' => now()->toDateTimeString(),
        ]);

        $response->assertStatus(422);
    }

    public function test_admission_form_lists_patient_doctor_and_available_bed_names(): void
    {
        $this->actingAsRole('perawat');
        $patient = Patient::factory()->create(['full_name' => 'Pasien Uji Rawat Inap']);
        $doctor = Doctor::factory()->create(['name' => 'Dokter Uji Rawat Inap']);
        $room = Room::factory()->create(['room_number' => 'UJI-01']);
        $bed = Bed::factory()->create(['room_id' => $room->id, 'bed_number' => '01', 'status' => 'available']);

        $this->get(route('inpatient.create'))
            ->assertOk()
            ->assertSee('Pasien Uji Rawat Inap')
            ->assertSee('Dokter Uji Rawat Inap')
            ->assertSee('UJI-01')
            ->assertSee('Bed 01')
            ->assertDontSee('name="patient_id" type="number"', false);
    }

    public function test_room_dashboard_renders_beds_in_the_room_card(): void
    {
        $this->actingAsRole('super_admin');
        $room = Room::factory()->create(['room_number' => 'UJI-02']);
        Bed::factory()->create(['room_id' => $room->id, 'bed_number' => '02', 'status' => 'available']);

        $this->get(route('rooms.index'))
            ->assertOk()
            ->assertSee('UJI-02')
            ->assertSee('Bed 02 — Tersedia');
    }

    public function test_occupied_bed_cannot_be_changed_manually(): void
    {
        $this->actingAsRole('perawat');
        $bed = Bed::factory()->create(['status' => 'occupied']);

        $this->post(route('beds.update-status', $bed), ['status' => 'available'])
            ->assertSessionHasErrors('status');

        $this->assertSame('occupied', $bed->fresh()->status);
    }

    public function test_bed_status_changes_follow_cleaning_and_maintenance_transitions(): void
    {
        $this->actingAsRole('perawat');
        $bed = Bed::factory()->create(['status' => 'cleaning']);

        $this->post(route('beds.update-status', $bed), ['status' => 'available'])
            ->assertSessionHasNoErrors();
        $this->assertSame('available', $bed->fresh()->status);

        $this->post(route('beds.update-status', $bed), ['status' => 'cleaning'])
            ->assertSessionHasErrors('status');
    }

    public function test_registration_staff_cannot_change_bed_status(): void
    {
        $this->actingAsRole('petugas_pendaftaran');
        $bed = Bed::factory()->create(['status' => 'available']);

        $this->post(route('beds.update-status', $bed), ['status' => 'maintenance'])
            ->assertForbidden();

        $this->assertSame('available', $bed->fresh()->status);
    }

    public function test_discharge_date_cannot_precede_admission_datetime(): void
    {
        $this->actingAsRole('perawat');
        $room = Room::factory()->create();
        $bed = Bed::factory()->create(['room_id' => $room->id, 'status' => 'occupied']);
        $admission = \App\Models\Admission::factory()->create([
            'bed_id' => $bed->id,
            'admission_date' => now()->subDay()->setTime(15, 0),
            'status' => 'admitted',
        ]);

        $this->post(route('inpatient.discharge', $admission), [
            'discharge_date' => now()->subDay()->setTime(14, 0)->format('Y-m-d\TH:i'),
        ])->assertSessionHasErrors('discharge_date');

        $this->assertSame('admitted', $admission->fresh()->status);
        $this->assertSame('occupied', $bed->fresh()->status);
    }

    public function test_discharge_cannot_be_processed_twice(): void
    {
        $this->actingAsRole('perawat');
        $room = Room::factory()->create();
        $bed = Bed::factory()->create(['room_id' => $room->id, 'status' => 'occupied']);
        $admission = \App\Models\Admission::factory()->create([
            'bed_id' => $bed->id,
            'status' => 'admitted',
        ]);
        $data = ['discharge_date' => now()->toDateTimeString()];

        $this->post(route('inpatient.discharge', $admission), $data)->assertSessionHasNoErrors();
        $this->post(route('inpatient.discharge', $admission), $data)->assertSessionHasErrors('status');

        $this->assertSame('discharged', $admission->fresh()->status);
        $this->assertSame('cleaning', $bed->fresh()->status);
    }
}
