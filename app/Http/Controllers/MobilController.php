<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function home()
    {
        $mobils = Mobil::latest()->take(3)->get();

        return view('home', compact('mobils'));
    }

    public function index(Request $request)
    {
        $query = Mobil::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_mobil', 'like', "%{$search}%")
                  ->orWhere('merk', 'like', "%{$search}%");
            });
        }

        if ($request->filled('merk')) {
            $query->where('merk', $request->merk);
        }

        $mobils = $query->orderBy('nama_mobil')
            ->paginate(8)
            ->withQueryString();

        $merks = Mobil::select('merk')
            ->distinct()
            ->orderBy('merk')
            ->pluck('merk');

        return view('mobil.index', compact('mobils', 'merks'));
    }

    public function show(Mobil $mobil)
    {
        return view('mobil.show', compact('mobil'));
    }
}
