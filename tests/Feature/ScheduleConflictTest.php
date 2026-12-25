<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleConflictTest extends TestCase
{
    use RefreshDatabase;

    public function test_overlapping_schedule_is_flagged_as_conflict_and_blocked_by_default(): void
    {
        $user = $this->createUserWithRole('admin_rs');
        $doctor = Doctor::factory()->create();

        DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'schedule_date' => '2026-09-10',
            'start_time' => '08:00',
            'end_time' => '12:00',
        ]);

        $this->assertTrue(DoctorSchedule::conflicting(
            $doctor->id,
            '2026-09-10',
            '10:00',
            '14:00',
        )->exists());

        $response = $this->actingAs($user)->post('/schedules', [
            'doctor_id' => $doctor->id,
            'schedule_date' => '2026-09-10',
            'start_time' => '10:00',
            'end_time' => '14:00',
            'status' => 'available',
        ]);

        $response->assertSessionHasErrors('schedule_date');
        $this->assertEquals(1, DoctorSchedule::count());
    }

    public function test_conflict_can_be_forced_through_with_explicit_confirmation(): void
    {
        $user = $this->createUserWithRole('admin_rs');
        $doctor = Doctor::factory()->create();

        DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'schedule_date' => '2026-09-10',
            'start_time' => '08:00',
            'end_time' => '12:00',
        ]);

        $response = $this->actingAs($user)->post('/schedules', [
            'doctor_id' => $doctor->id,
            'schedule_date' => '2026-09-10',
            'start_time' => '10:00',
            'end_time' => '14:00',
            'status' => 'available',
            'force' => '1',
        ]);

        $response->assertRedirect(route('schedules.index'));
        $this->assertEquals(2, DoctorSchedule::count());
    }

    public function test_end_time_must_be_after_start_time(): void
    {
        $user = $this->createUserWithRole('admin_rs');
        $doctor = Doctor::factory()->create();

        $response = $this->actingAs($user)->post('/schedules', [
            'doctor_id' => $doctor->id,
            'schedule_date' => '2026-09-10',
            'start_time' => '14:00',
            'end_time' => '10:00',
            'status' => 'available',
        ]);

        $response->assertSessionHasErrors('end_time');
    }

    public function test_monthly_calendar_includes_full_weeks_and_period_navigation(): void
    {
        $user = $this->createUserWithRole('admin_rs');
        $doctor = Doctor::factory()->create(['name' => 'Dokter Kalender Bulanan']);
        DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'schedule_date' => '2026-08-31',
            'start_time' => '08:00',
            'end_time' => '12:00',
        ]);
        DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'schedule_date' => '2026-10-04',
            'start_time' => '13:00',
            'end_time' => '16:00',
        ]);

        $this->actingAs($user)
            ->withoutVite()
            ->get(route('schedules.index', ['view' => 'monthly', 'date' => '2026-09-10']))
            ->assertOk()
            ->assertSee('datetime="2026-08-31"', false)
            ->assertSee('datetime="2026-10-04"', false)
            ->assertSee('2026-08-10')
            ->assertSee('2026-10-10')
            ->assertSee('Dokter Kalender Bulanan');
    }

    public function test_adjacent_schedule_shifts_do_not_conflict(): void
    {
        $doctor = Doctor::factory()->create();
        DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'schedule_date' => '2026-09-10',
            'start_time' => '08:00',
            'end_time' => '12:00',
        ]);

        $this->assertFalse(DoctorSchedule::conflicting(
            $doctor->id,
            '2026-09-10',
            '12:00',
            '14:00',
        )->exists());
    }
}
