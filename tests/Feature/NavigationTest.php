<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_navigate_to_all_available_modules(): void
    {
        $user = $this->createUserWithRole('super_admin');

        $response = $this->actingAs($user)->withoutVite()->get(route('dashboard'));

        $response->assertOk()->assertDontSee('href="#"', false);

        foreach ([
            'patients.index',
            'doctors.index',
            'schedules.index',
            'registration.index',
            'queue.index',
            'outpatient.index',
            'inpatient.index',
            'rooms.index',
            'medications.index',
            'laboratory.index',
            'radiology.index',
            'invoices.index',
            'reports.index',
            'audit-logs.index',
            'notifications.index',
        ] as $route) {
            $response->assertSee('href="'.route($route).'"', false);
        }
    }

    public function test_navigation_hides_modules_not_granted_to_the_user_role(): void
    {
        $user = $this->createUserWithRole('petugas_pendaftaran');

        $response = $this->actingAs($user)->withoutVite()->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('href="'.route('registration.index').'"', false)
            ->assertSee('href="'.route('queue.index').'"', false)
            ->assertDontSee('href="'.route('invoices.index').'"', false)
            ->assertDontSee('href="'.route('medications.index').'"', false);
    }

    public function test_module_lists_hide_create_actions_the_user_cannot_access(): void
    {
        $user = $this->createUserWithRole('petugas_pendaftaran');

        $this->actingAs($user)
            ->withoutVite()
            ->get(route('rooms.index'))
            ->assertOk()
            ->assertDontSee('href="'.route('rooms.create').'"', false);

        $this->actingAs($user)
            ->withoutVite()
            ->get(route('schedules.index'))
            ->assertOk()
            ->assertDontSee('href="'.route('schedules.create').'"', false);
    }

    public function test_professionalized_module_lists_render_their_page_headings(): void
    {
        $user = $this->createUserWithRole('super_admin');
        $pages = [
            'schedules.index' => 'Jadwal dokter',
            'registration.index' => 'Pendaftaran kunjungan',
            'queue.index' => 'Antrean pasien',
            'outpatient.index' => 'Kunjungan rawat jalan',
            'inpatient.index' => 'Perawatan rawat inap',
            'rooms.index' => 'Kamar dan tempat tidur',
            'laboratory.index' => 'Permintaan laboratorium',
            'radiology.index' => 'Permintaan radiologi',
            'invoices.index' => 'Daftar tagihan',
        ];

        foreach ($pages as $route => $heading) {
            $this->actingAs($user)
                ->withoutVite()
                ->get(route($route))
                ->assertOk()
                ->assertSee($heading);
        }
    }
}
