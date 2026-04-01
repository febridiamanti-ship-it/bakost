<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $mitraId = auth()->id();

        $totalkosts      = auth()->user()->kosts()->count();
        $pendingBookings = Booking::whereHas('room.kost', fn($q) => $q->where('mitra_id', $mitraId))->pending()->count();
        $activeBookings  = Booking::whereHas('room.kost', fn($q) => $q->where('mitra_id', $mitraId))->active()->count();
        $monthlyRevenue  = Booking::whereHas('room.kost', fn($q) => $q->where('mitra_id', $mitraId))
            ->whereIn('status', ['active', 'completed'])
            ->whereMonth('created_at', now()->month)
            ->sum('total_price');

        $recentBookings = Booking::whereHas('room.kost', fn($q) => $q->where('mitra_id', $mitraId))
            ->with(['user:id,name,avatar', 'room:id,type_name,kost_id', 'room.kost:id,name,slug'])
            ->latest()->take(8)->get();

        return view('mitra.dashboard', compact(
            'totalkosts', 'pendingBookings', 'activeBookings', 'recentBookings', 'monthlyRevenue'
        ));
    }
}
