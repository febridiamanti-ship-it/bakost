<?php

namespace App\Http\Controllers;

use App\Models\kost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class kostController extends Controller
{
    public function home()
{
    // Tambahkan with('rooms') agar harganya bisa muncul
    $kostUnggulan = Kost::with('rooms')->orderByDesc('created_at')->limit(8)->get();
    
    $kotaPopuler = Kost::selectRaw('city, COUNT(*) as total')
        ->groupBy('city')->orderByDesc('total')->limit(6)->get();

    return view('home', compact('kostUnggulan', 'kotaPopuler'));
}

    public function index(Request $request)
    {
        $query = kost::query();

        // Filter sederhana berdasarkan input
        if ($request->q) {
            $query->where('name', 'LIKE', '%' . $request->q . '%');
        }
        
        if ($request->kota) {
            $query->where('city', $request->kota);
        }

        $kostList = $query->paginate(12)->withQueryString();
        
        // Pastikan variabel map juga pakai kost
        $kostForMap = kost::select('id','name','nama_pemilik','kontak_pemilik')->get();

        return view('kost.index', compact('kostList', 'kostForMap', 'request'));
    }

    public function show(kost $kost) // Type hint disesuaikan ke kost
    {
        // Ambil kost sekitar berdasarkan kota yang sama
        $kostSekitar = kost::where('id', '!=', $kost->id)
            ->where('city', $kost->city)
            ->limit(4)->get();

        return view('kost.show', compact('kost', 'kostSekitar'));
    }

  
}