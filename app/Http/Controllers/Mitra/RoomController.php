<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Models\kost;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function create(kost $kost): View
    {
        $this->authorize('update', $kost);
        return view('mitra.rooms.create', compact('kost'));
    }

    public function store(StoreRoomRequest $request, kost $kost): RedirectResponse
    {
        $this->authorize('update', $kost);

        $data = $request->safe()->except('image');
        $data['has_private_bathroom'] = $request->boolean('has_private_bathroom');
        $data['is_available']         = $request->boolean('is_available', true);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store("kosts/{$kost->id}/rooms", 'public');
        }

        $kost->rooms()->create($data);

        return redirect()
            ->route('mitra.kosts.show', $kost)
            ->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        $this->authorize('update', $room->kost);
        return view('mitra.rooms.edit', compact('room'));
    }

    public function update(StoreRoomRequest $request, Room $room): RedirectResponse
    {
        $this->authorize('update', $room->kost);

        $data = $request->safe()->except('image');
        $data['has_private_bathroom'] = $request->boolean('has_private_bathroom');
        $data['is_available']         = $request->boolean('is_available', true);

        if ($request->hasFile('image')) {
            if ($room->image_path) {
                Storage::disk('public')->delete($room->image_path);
            }
            $data['image_path'] = $request->file('image')->store("kosts/{$room->kost_id}/rooms", 'public');
        }

        $room->update($data);

        return redirect()
            ->route('mitra.kosts.show', $room->kost)
            ->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $this->authorize('update', $room->kost);
        $kost = $room->kost;

        if ($room->image_path) {
            Storage::disk('public')->delete($room->image_path);
        }

        $room->delete();

        return redirect()
            ->route('mitra.kosts.show', $kost)
            ->with('success', 'Tipe kamar berhasil dihapus.');
    }
}
