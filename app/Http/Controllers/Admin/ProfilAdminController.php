<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilAdminController extends Controller
{
    public function edit(): View
    {
        $profil = Profil::first() ?? new Profil([
            'nama_perusahaan' => 'Andine Showroom Mobil',
        ]);

        return view('admin.profil.form', compact('profil'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'tentang' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $profil = Profil::first();

        if ($profil) {
            $profil->update($data);
        } else {
            Profil::create($data);
        }

        return back()->with('success', 'Profil perusahaan berhasil disimpan.');
    }
}
