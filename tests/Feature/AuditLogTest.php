<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_admin_can_filter_audit_logs(): void
    {
        $admin = $this->createUserWithRole('admin_rs');
        $actor = $this->createUserWithRole('petugas_pendaftaran');

        AuditLog::create([
            'user_id' => $actor->id,
            'role_snapshot' => 'petugas_pendaftaran',
            'action' => 'Created patient',
            'module' => 'patients',
            'record_id' => 42,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Feature test',
            'created_at' => now(),
        ]);
        AuditLog::create([
            'user_id' => $actor->id,
            'role_snapshot' => 'petugas_pendaftaran',
            'action' => 'Registered appointment',
            'module' => 'appointments',
            'record_id' => 55,
            'created_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->withoutVite()
            ->get(route('audit-logs.index', ['module' => 'patients']));

        $response->assertOk()
            ->assertSee('Created patient')
            ->assertDontSee('Registered appointment');
    }

    public function test_management_cannot_view_audit_logs(): void
    {
        $management = $this->createUserWithRole('manajemen');

        $this->actingAs($management)
            ->get(route('audit-logs.index'))
            ->assertForbidden();
    }
}
