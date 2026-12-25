<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Notifications\SystemNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_only_see_and_update_their_own_notifications(): void
    {
        $user = $this->createUserWithRole('petugas_pendaftaran');
        $otherUser = $this->createUserWithRole('admin_rs');

        $user->notify(new SystemNotification('Notifikasi saya', 'Pesan privat', '/dashboard'));
        $otherUser->notify(new SystemNotification('Notifikasi lain', 'Tidak boleh terlihat', '/dashboard'));

        $notification = $user->notifications()->firstOrFail();
        $response = $this->actingAs($user)->withoutVite()->get(route('notifications.index'));

        $response->assertOk()
            ->assertSee('Notifikasi saya')
            ->assertDontSee('Tidak boleh terlihat');

        $this->actingAs($user)
            ->patch(route('notifications.read', $notification->id))
            ->assertRedirect();
        $this->assertNotNull($user->notifications()->findOrFail($notification->id)->read_at);

        $otherNotification = $otherUser->notifications()->firstOrFail();
        $this->actingAs($user)
            ->patch(route('notifications.read', $otherNotification->id))
            ->assertNotFound();
        $this->assertNull($otherNotification->fresh()->read_at);
    }

    public function test_registration_notifies_admin_users(): void
    {
        $admin = $this->createUserWithRole('admin_rs');
        $staff = $this->createUserWithRole('petugas_pendaftaran');
        $patient = Patient::factory()->create();
        $polyclinic = Polyclinic::factory()->create();
        $doctor = Doctor::factory()->create(['polyclinic_id' => $polyclinic->id]);
        $schedule = DoctorSchedule::factory()->create([
            'doctor_id' => $doctor->id,
            'polyclinic_id' => $polyclinic->id,
            'schedule_date' => today()->toDateString(),
        ]);

        $this->actingAs($staff)->post(route('registration.store'), [
            'patient_id' => $patient->id,
            'polyclinic_id' => $polyclinic->id,
            'doctor_id' => $doctor->id,
            'doctor_schedule_id' => $schedule->id,
            'appointment_date' => today()->toDateString(),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(1, $admin->unreadNotifications()->count());
        $this->assertSame(0, $staff->unreadNotifications()->count());
        $this->assertSame('Pendaftaran baru', $admin->unreadNotifications()->first()->data['title']);
    }
}
