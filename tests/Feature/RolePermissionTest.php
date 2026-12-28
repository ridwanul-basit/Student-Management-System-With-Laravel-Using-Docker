<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_and_permissions_are_seeded(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->assertDatabaseHas('roles', ['name' => UserRole::SuperAdmin->value]);
        $this->assertDatabaseHas('roles', ['name' => UserRole::Accountant->value]);
        $this->assertDatabaseHas('permissions', ['name' => 'students.view']);
    }

    public function test_super_admin_bypasses_permission_checks(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole(UserRole::SuperAdmin->value);

        $this->assertTrue(Gate::forUser($user)->allows('settings.manage'));
    }

    public function test_accountant_receives_only_financial_and_report_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole(UserRole::Accountant->value);

        $this->assertTrue($user->can('fees.manage'));
        $this->assertTrue($user->can('payments.view'));
        $this->assertFalse($user->can('students.delete'));
    }
}
