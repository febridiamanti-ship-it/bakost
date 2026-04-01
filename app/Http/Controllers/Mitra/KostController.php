<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorekostRequest;
use App\Models\Facility;
use App\Models\kost;
use App\Models\kostPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class kostController extends Controller
{
    public function index(): View
    {
        $kosts = auth()->user()->kosts()
            ->withCount('rooms')
            ->with(['photos' => fn($q) => $q->where('is_cover', true)])
            ->latest()
            ->paginate(12);

        return view('mitra.kosts.index', compact('kosts'));
    }

    public function create(): View
    {
        $facilities = Facility::orderBy('category')->orderBy('name')->get()->groupBy('category');
        return view('mitra.kosts.create', compact('facilities'));
    }

    public function store(StorekostRequest $request): RedirectResponse
    {
        $kost = auth()->user()->kosts()->create(
            $request->safe()->except(['facility_ids', 'photos'])
        );

        if ($request->filled('facility_ids')) {
            $kost->facilities()->sync($request->facility_ids);
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $i => $photo) {
                $path = $photo->store("kosts/{$kost->id}", 'public');
                $kost->photos()->create([
                    'path'       => $path,
                    'is_cover'   => $i === 0,
                    'sort_order' => $i,
                ]);
            }
        }

        return redirect()
            ->route('mitra.kosts.show', $kost)
            ->with('success', 'kost berhasil ditambahkan! Menunggu verifikasi admin.');
    }

    public function show(kost $kost): View
    {
        $this->authorize('update', $kost);
        $kost->load(['rooms', 'photos', 'facilities']);

        $pendingBookings = \App\Models\Booking::whereHas('room', fn($q) => $q->where('kost_id', $kost->id))
            ->pending()->count();

        return view('mitra.kosts.show', compact('kost', 'pendingBookings'));
    }

    public function edit(kost $kost): View
    {
        $this->authorize('update', $kost);
        $facilities         = Facility::orderBy('category')->orderBy('name')->get()->groupBy('category');
        $selectedFacilities = $kost->facilities->pluck('id')->toArray();
        return view('mitra.kosts.edit', compact('kost', 'facilities', 'selectedFacilities'));
    }

    public function update(StorekostRequest $request, kost $kost): RedirectResponse
    {
        $this->authorize('update', $kost);

        $kost->update($request->safe()->except(['facility_ids', 'photos']));

        if ($request->filled('facility_ids')) {
            $kost->facilities()->sync($request->facility_ids);
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store("kosts/{$kost->id}", 'public');
                $kost->photos()->create([
                    'path'       => $path,
                    'is_cover'   => false,
                    'sort_order' => $kost->photos()->max('sort_order') + 1,
                ]);
            }
        }

        return redirect()
            ->route('mitra.kosts.show', $kost)
            ->with('success', 'kost berhasil diperbarui.');
    }

    public function destroy(kost $kost): RedirectResponse
    {
        $this->authorize('delete', $kost);

        // Delete photos from storage
        foreach ($kost->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }

        $kost->delete();
        return redirect()->route('mitra.kosts.index')->with('success', 'kost berhasil dihapus.');
    }

    public function deletePhoto(Request $request, kostPhoto $photo): RedirectResponse
    {
        $kost = $photo->kost;
        $this->authorize('update', $kost);

        Storage::disk('public')->delete($photo->path);

        // If deleted photo was cover, set next one as cover
        if ($photo->is_cover) {
            $next = $kost->photos()->where('id', '!=', $photo->id)->first();
            if ($next) $next->update(['is_cover' => true]);
        }

        $photo->delete();
        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function setCover(Request $request, kostPhoto $photo): RedirectResponse
    {
        $kost = $photo->kost;
        $this->authorize('update', $kost);

        $kost->photos()->update(['is_cover' => false]);
        $photo->update(['is_cover' => true]);

        return back()->with('success', 'Foto cover berhasil diubah.');
    }
}
