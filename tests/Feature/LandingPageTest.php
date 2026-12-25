<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_public_company_profile_before_login(): void
    {
        $this->withoutVite()
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Layanan rumah sakit, terhubung dalam satu platform.')
            ->assertSee('Tentang MedisCare')
            ->assertSee('id="keunggulan"', false)
            ->assertSee('id="faq"', false)
            ->assertSee('halaman publik ini tidak mengumpulkan data pasien')
            ->assertSee(asset('images/mediscare-trusted-healthcare.jpeg'))
            ->assertSee('Login staf')
            ->assertSee('href="'.route('login').'"', false);
    }

    public function test_authenticated_staff_can_open_dashboard_from_public_landing_page(): void
    {
        $user = $this->createUserWithRole('super_admin');

        $this->actingAs($user)
            ->withoutVite()
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Buka dashboard')
            ->assertSee('href="'.route('dashboard').'"', false);
    }
}
