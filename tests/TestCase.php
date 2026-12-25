<?php

namespace Tests;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function createUserWithRole(string $roleSlug): User
    {
        $role = Role::factory()->create(['slug' => $roleSlug]);
        app(PermissionSeeder::class)->run();

        return User::factory()->create(['role_id' => $role->id]);
    }
}
