<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use App\Livewire\Students\StudentDirectory;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_admin_can_create_student(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole(UserRole::Admin->value);

        Livewire::actingAs($admin)
            ->test(StudentDirectory::class)
            ->call('create')
            ->set('first_name', 'Ada')
            ->set('last_name', 'Lovelace')
            ->set('email', 'ada@example.com')
            ->set('admission_date', '2026-08-01')
            ->set('status', 'active')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('students', [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
        ]);
    }

    public function test_student_cannot_view_directory_without_permission(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $student = User::factory()->create(['is_active' => true]);
        $student->assignRole(UserRole::Student->value);

        $this->actingAs($student)
            ->get('/students')
            ->assertForbidden();
    }
}
