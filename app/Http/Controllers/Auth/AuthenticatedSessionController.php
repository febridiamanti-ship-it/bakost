<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = auth()->user();

        // Sinkronisasi Spatie role menggunakan kolom 'role'
        if (!$user->hasRole($user->role)) {
            $user->assignRole($user->role);
        }

        // Pengalihan (redirect) berdasarkan role yang baru
        return match($user->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'pemilik' => redirect()->route('pemilik.dashboard'), 
            'pencari' => redirect()->intended(route('home')),    
            default   => redirect()->intended(route('home')),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
