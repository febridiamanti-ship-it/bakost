<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status   = $request->get('status');
        $bookings = Booking::forUser(auth()->id())
            ->when($status, fn($q) => $q->where('status', $status))
            ->with([
                'room:id,type_name,kost_id',
                'room.kost:id,name,slug,address',
                'room.kost.photos' => fn($q) => $q->where('is_cover', true),
            ])
            ->latest()->paginate(10);

        return view('user.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);
        $booking->load([
            'room.kost.photos' => fn($q) => $q->where('is_cover', true),
            'review',
        ]);
        return view('user.bookings.show', compact('booking'));
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        try {
            $booking = app(BookingService::class)
                ->createBooking($request->validated(), auth()->user());

            return redirect()
                ->route('user.bookings.show', $booking->booking_code)
                ->with('success', 'Permintaan booking berhasil dikirim! Tunggu konfirmasi mitra.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        if (!$booking->cancel()) {
            return back()->withErrors(['error' => 'Booking tidak dapat dibatalkan.']);
        }

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
