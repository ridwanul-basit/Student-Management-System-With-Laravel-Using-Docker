<?php

namespace Database\Seeders;

use App\Enums\PermissionName;
use App\Enums\UserRole;
use App\Models\GradingScale;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        GradingScale::updateOrCreate(
            [
                'name' => 'Default',
                'minimum_percentage' => 80,
                'maximum_percentage' => 100,
                'grade' => 'A',
            ],
            ['grade_point' => 4],
        );

        foreach (PermissionName::cases() as $permission) {
            Permission::findOrCreate($permission->value, 'web');
        }

        foreach (UserRole::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }

        $superAdmin = Role::findByName(UserRole::SuperAdmin->value);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::findByName(UserRole::Admin->value);
        $admin->syncPermissions(array_map(
            fn (PermissionName $permission) => $permission->value,
            [
            PermissionName::StudentsView,
            PermissionName::StudentsCreate,
            PermissionName::StudentsUpdate,
            PermissionName::StudentsDelete,
            PermissionName::TeachersView,
            PermissionName::TeachersManage,
            PermissionName::AttendanceManage,
            PermissionName::AttendanceView,
            PermissionName::ExamsManage,
            PermissionName::ResultsManage,
            PermissionName::FeesManage,
            PermissionName::PaymentsView,
            PermissionName::ReportsView,
            PermissionName::UsersManage,
            PermissionName::SettingsManage,
            PermissionName::AuditLogsView,
            ],
        ));

        Role::findByName(UserRole::Teacher->value)->syncPermissions(array_map(
            fn (PermissionName $permission) => $permission->value,
            [
            PermissionName::StudentsView,
            PermissionName::AttendanceManage,
            PermissionName::AttendanceView,
            PermissionName::ExamsManage,
            PermissionName::ResultsManage,
            ],
        ));

        Role::findByName(UserRole::Student->value)->syncPermissions(array_map(
            fn (PermissionName $permission) => $permission->value,
            [
            PermissionName::AttendanceView,
            PermissionName::PaymentsView,
            ],
        ));

        Role::findByName(UserRole::Guardian->value)->syncPermissions(array_map(
            fn (PermissionName $permission) => $permission->value,
            [
            PermissionName::StudentsView,
            PermissionName::AttendanceView,
            PermissionName::PaymentsView,
            ],
        ));

        Role::findByName(UserRole::Accountant->value)->syncPermissions(array_map(
            fn (PermissionName $permission) => $permission->value,
            [
            PermissionName::FeesManage,
            PermissionName::PaymentsView,
            PermissionName::ReportsView,
            ],
        ));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
