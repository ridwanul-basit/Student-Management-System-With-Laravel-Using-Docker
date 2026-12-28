<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class LogoutButton extends Component
{
    public function logout(): mixed
    {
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
    }

    public function render()
    {
        return view('livewire.auth.logout-button');
    }
}
