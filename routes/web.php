<?php

use App\Livewire\Auth\Login;
use App\Livewire\Students\StudentDirectory;
use App\Livewire\Teachers\TeacherDirectory;
use App\Livewire\Guardians\GuardianDirectory;
use App\Livewire\Academics\AcademicManager;
use App\Livewire\Operations\OperationsManager;
use App\Livewire\Audit\AuditLogViewer;
use App\Livewire\Reports\ReportsDashboard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', Login::class)
    ->middleware('guest')
    ->name('login');

Route::middleware(['auth', 'active.account'])->group(function () {
    Route::get('/dashboard', function () {
        return view('layouts.app', [
            'title' => 'Dashboard',
            'slot' => view('dashboard'),
        ]);
    })->name('dashboard');

    Route::get('/students', StudentDirectory::class)
        ->middleware('can:students.view')
        ->name('students.index');

    Route::get('/teachers', TeacherDirectory::class)
        ->middleware('can:teachers.view')
        ->name('teachers.index');

    Route::get('/guardians', GuardianDirectory::class)
        ->middleware('can:students.view')
        ->name('guardians.index');

    Route::get('/academics', AcademicManager::class)
        ->middleware('can:settings.manage')
        ->name('academics.index');

    Route::get('/operations', OperationsManager::class)
        ->name('operations.index');

    Route::get('/audit-logs', AuditLogViewer::class)
        ->middleware('can:audit-logs.view')
        ->name('audit-logs.index');

    Route::get('/reports', ReportsDashboard::class)
        ->middleware('can:reports.view')
        ->name('reports.index');

    Route::post('/logout', function () {
        $user = Auth::user();
        DB::table('login_history')->insert([
            'user_id' => $user?->id,
            'email' => $user?->email ?? '',
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 255),
            'event' => 'logout',
            'occurred_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
