<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ─── Register ───
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)],
            'role'     => 'required|in:pencari,pemilik',
            'telepon'  => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'telepon'  => $validated['telepon'] ?? null,
        ]);

        Auth::login($user);

        return redirect($this->redirectAfterLogin($user))
            ->with('success', 'Selamat datang di Bakost, ' . $user->name . '! 🎉');
    }

    // ─── Login ───
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi input form
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // 2. Coba login (Sistem otomatis mencocokkan hash password)
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();

            // 3. Langsung arahkan (redirect) setelah berhasil masuk
            return redirect($this->redirectAfterLogin($user))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        // 4. Jika gagal, kembalikan ke form dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // ─── Logout ───
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('home')->with('success', 'Berhasil keluar.');
    }

    // ─── Redirect helper ───
    private function redirectAfterLogin(User $user): string
    {
        // Logika pengalihan rute berdasarkan role user
        return match($user->role) {
            'admin'   => route('admin.dashboard'),
            'pemilik' => route('pemilik.dashboard'),
            default   => route('home'),
        };
    }
}