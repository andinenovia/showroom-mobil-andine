<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MobilAdminController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_mobil' => ['required', 'string', 'max:255'],
            'merk' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'harga' => ['required', 'numeric', 'min:0'],
            'warna' => ['required', 'string', 'max:50'],
            'transmisi' => ['required', 'in:Manual,Automatic'],
            'bahan_bakar' => ['required', 'in:Bensin,Diesel,Hybrid,Listrik'],
            'kilometer' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:tersedia,terjual'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function index(): View
    {
        $mobils = Mobil::latest()->paginate(10);

        return view('admin.mobils.index', compact('mobils'));
    }

    public function create(): View
    {
        return view('admin.mobils.form', ['mobil' => new Mobil()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('mobils', 'public');
        } else {
            $data['gambar'] = '';
        }

        Mobil::create($data);

        return redirect()
            ->route('admin.mobils.index')
            ->with('success', 'Data mobil berhasil ditambahkan.');
    }

    public function edit(Mobil $mobil): View
    {
        return view('admin.mobils.form', compact('mobil'));
    }

    public function update(Request $request, Mobil $mobil): RedirectResponse
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            if ($mobil->gambar && Storage::disk('public')->exists($mobil->gambar)) {
                Storage::disk('public')->delete($mobil->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('mobils', 'public');
        } else {
            unset($data['gambar']);
        }

        $mobil->update($data);

        return redirect()
            ->route('admin.mobils.index')
            ->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil): RedirectResponse
    {
        if ($mobil->gambar && Storage::disk('public')->exists($mobil->gambar)) {
            Storage::disk('public')->delete($mobil->gambar);
        }

        $mobil->delete();

        return back()->with('success', 'Data mobil berhasil dihapus.');
    }
}
