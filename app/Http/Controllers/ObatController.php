<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObatController extends Controller
{
    public function index()
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->get();
        $siswas = Siswa::orderBy('nama')->get();
        $obats  = Obat::orderBy('nama_obat')->get();

        return view('index', compact('kunjungans', 'siswas', 'obats'));
    }

    public function create()
    {
        $tipe = 'obat';

        return view('create', compact('tipe'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat'          => ['required', 'string', 'max:255'],
            'kategori'           => ['required', 'string', 'max:255'],
            'gambar'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'stok'               => ['required', 'integer', 'max:12'],
            'satuan'             => ['required', 'string', 'max:50'],
            'tanggal_kadaluarsa' => ['required', 'date'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('obats', 'public');
        }
        
        Obat::create([
            'nama_obat' => $validated['nama_obat'],
            'kategori' => $validated['kategori'],
            'gambar' => $validated['gambar'] ?? null,
            'stok' => $validated['stok'],
            'satuan' => $validated['satuan'],
            'tanggal_kadaluarsa' => $validated['tanggal_kadaluarsa'],
        ]);


        return redirect()->route('kunjungans.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        $tipe = 'obat';

        return view('edit', compact('tipe', 'obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat'          => ['required', 'string', 'max:255'],
            'kategori'           => ['required', 'string', 'max:255'],
            'gambar'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'stok'               => ['required', 'integer', 'min:0'],
            'satuan'             => ['required', 'string', 'max:50'],
            'tanggal_kadaluarsa' => ['required', 'date'],
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            if ($obat->gambar) {
               if (Storage::disk('public')->exists($obat->gambar)) {
                    Storage::disk('public')->delete($obat->gambar);
                }
            }
            $validated['gambar'] = $request->file('gambar')->store('obat', 'public');
        }




        $obat->update($validated);

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->gambar) {
            Storage::disk('public')->delete($obat->gambar);
        }

        $obat->delete();

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}