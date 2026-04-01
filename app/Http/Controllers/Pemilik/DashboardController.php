<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\kost;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user   = auth()->user();
        $kostList = $user->kostList()->latest()->paginate(10);

        $stats = [
            'total'     => $user->kostList()->count(),
            'available' => $user->kostList()->where('is_available', true)->count(),
            'penuh'     => $user->kostList()->where('is_available', false)->count(),
            'favorit'   => \App\Models\kost::where('user_id', $user->id)
                            ->withCount('favoritedBy')->get()
                            ->sum('favorited_by_count'),
        ];

        return view('pemilik.dashboard', compact('kostList', 'stats'));
    }

    public function toggleAvailable(kost $kost)
    {
        // Pastikan hanya pemilik kost ini yang bisa ubah
        if ($kost->user_id !== auth()->id()) {
            abort(403);
        }
        $kost->update(['is_available' => !$kost->is_available]);

        return back()->with('success', 'Status kost diperbarui!');
    }
}
