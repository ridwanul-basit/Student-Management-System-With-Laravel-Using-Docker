# Roles and Permissions

Roles and permissions are managed by Spatie Laravel Permission and protected again in Laravel gates/policies.

## Roles

- Super Admin
- Admin
- Teacher
- Student
- Guardian / Parent
- Accountant

## Permission Groups

- `students.*`
- `teachers.*`
- `attendance.*`
- `exams.manage`
- `results.manage`
- `fees.manage`
- `payments.view`
- `reports.view`
- `users.manage`
- `settings.manage`
- `audit-logs.view`

## Enforcement

Every protected route or Livewire action must check authorization on the server. Blade `@can` directives only improve navigation and do not replace route, middleware, policy, or service checks.

The Super Admin role receives all permissions through the gate. Privilege assignment must remain restricted to authorized user-management code.

The role and permission definitions are seeded by:

```powershell
docker compose exec app php artisan db:seed --class=Database\Seeders\RolePermissionSeeder
```
