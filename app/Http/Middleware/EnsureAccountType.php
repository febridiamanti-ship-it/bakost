<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountType
{
    public function handle(Request $request, Closure $next, string ...$types): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Admin bypasses all account_type restrictions
        if ($user->account_type === 'admin') {
            return $next($request);
        }

        if (!in_array($user->account_type, $types)) {
            return match($user->account_type) {
                'mitra' => redirect()->route('mitra.dashboard')->with('error', 'Akses tidak diizinkan.'),
                default  => redirect()->route('home')->with('error', 'Akses tidak diizinkan.'),
            };
        }

        return $next($request);
    }
}
