<?php

use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Auth;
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

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
