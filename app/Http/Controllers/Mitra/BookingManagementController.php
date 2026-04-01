<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->get('status', 'pending');

        $bookings = Booking::whereHas('room.kost', fn($q) => $q->where('mitra_id', auth()->id()))
            ->when($status !== 'all', fn($q) => $q->where('status', $status))
            ->with([
                'user:id,name,email,phone_number,avatar',
                'room:id,type_name,kost_id,price_per_month',
                'room.kost:id,name,slug',
            ])
            ->latest()
            ->paginate(15);

        $counts = Booking::whereHas('room.kost', fn($q) => $q->where('mitra_id', auth()->id()))
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('mitra.bookings.index', compact('bookings', 'status', 'counts'));
    }

    public function show(Booking $booking): View
    {
        $this->authorize('manage', $booking);
        $booking->load(['user', 'room.kost']);
        return view('mitra.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking): RedirectResponse
    {
        $this->authorize('manage', $booking);
        try {
            app(BookingService::class)->approveBooking($booking);
            return back()->with('success', "Booking {$booking->booking_code} berhasil disetujui.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('manage', $booking);
        $request->validate(['reason' => ['required', 'string', 'max:500']]);
        try {
            app(BookingService::class)->rejectBooking($booking, $request->reason);
            return back()->with('success', "Booking {$booking->booking_code} berhasil ditolak.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
