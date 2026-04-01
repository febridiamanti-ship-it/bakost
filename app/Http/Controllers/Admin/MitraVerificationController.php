<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\kost;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MitraVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->get('status', 'pending');
        $kosts  = kost::when($status !== 'all', fn($q) => $q->where('status', $status))
            ->with('mitra:id,name,email,phone_number,is_verified')
            ->latest()->paginate(15);

        return view('admin.mitra.index', compact('kosts', 'status'));
    }

    public function show(kost $kost): View
    {
        $kost->load(['mitra', 'rooms', 'photos', 'facilities']);
        return view('admin.mitra.show', compact('kost'));
    }

    public function activate(kost $kost): RedirectResponse
    {
        $kost->update(['status' => 'active']);
        $kost->mitra->update(['is_verified' => true]);
        return back()->with('success', "kost \"{$kost->name}\" berhasil diaktifkan.");
    }

    public function deactivate(kost $kost): RedirectResponse
    {
        $kost->update(['status' => 'inactive']);
        return back()->with('success', "kost \"{$kost->name}\" dinonaktifkan.");
    }

    public function verifyMitra(User $user): RedirectResponse
    {
        $user->update(['is_verified' => true]);
        if (!$user->hasRole('mitra')) {
            $user->assignRole('mitra');
        }
        return back()->with('success', "Mitra {$user->name} berhasil diverifikasi.");
    }
}
