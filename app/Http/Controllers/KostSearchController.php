<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\kost;
use App\Services\kostSearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class kostSearchController extends Controller
{
    public function home(): View
    {
        $featured = kost::active()
            ->with([
                'photos'     => fn($q) => $q->orderBy('sort_order'),
                'rooms'      => fn($q) => $q->where('is_available', true),
                'facilities' => fn($q) => $q->take(5),
                'mitra:id,name,is_verified',
            ])
            ->withCount(['reviews as review_count' => fn($q) => $q->where('is_visible', true)])
            ->withAvg(['reviews as average_rating'  => fn($q) => $q->where('is_visible', true)], 'rating')
            ->latest()->take(6)->get();

        return view('public.home', compact('featured'));
    }

    public function index(Request $request): View
    {
        $filters    = $request->only(['q', 'type', 'min_price', 'max_price', 'facility_ids', 'available_only']);
        $kosts      = app(kostSearchService::class)->search($filters);
        $facilities = Facility::orderBy('category')->orderBy('name')->get()->groupBy('category');

        return view('public.kosts.index', compact('kosts', 'facilities', 'filters'));
    }

    public function show(kost $kost): View
    {
        abort_if($kost->status !== 'active', 404);

        $kost->load([
            'photos'     => fn($q) => $q->orderBy('sort_order'),
            'rooms'      => fn($q) => $q->where('is_available', true)->orderBy('price_per_month'),
            'facilities',
            'mitra:id,name,avatar,is_verified,phone_number',
            'reviews'    => fn($q) => $q->where('is_visible', true)->with('user:id,name,avatar')->latest()->take(10),
        ]);

        return view('public.kosts.show', compact('kost'));
    }
}
