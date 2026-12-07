<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Mobil;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'jumlahMobil' => Mobil::count(),
            'jumlahArtikel' => Artikel::count(),
            'mobilTersedia' => Mobil::where('status', 'tersedia')->count(),
        ]);
    }
}
