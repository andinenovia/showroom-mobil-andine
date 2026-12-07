<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function mobil(): Response|RedirectResponse
    {
        if (! class_exists(Pdf::class)) {
            return back()->with(
                'error',
                'DomPDF belum terpasang. Jalankan: composer require barryvdh/laravel-dompdf'
            );
        }

        $mobils = Mobil::orderBy('merk')
            ->orderBy('nama_mobil')
            ->get();

        return Pdf::loadView('admin.reports.mobil', compact('mobils'))
            ->download('laporan-data-mobil.pdf');
    }
}
