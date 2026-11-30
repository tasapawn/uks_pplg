<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $kunjungans = \App\Models\Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->get();
        $siswas = Siswa::orderBy('nama')->get();
        $obats  = \App\Models\Obat::orderBy('nama_obat')->get();

        return view('kunjungans.index', compact('kunjungans', 'siswas', 'obats'));
    }

    public function create()
    {
        $tipe = 'siswa';

        return view('create', compact('tipe'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'           => ['required', 'string', 'max:50', 'unique:siswas,nama'],
            'kelas'          => ['required', 'string', 'max:255'],
            'jurusan'        => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'string', 'max:20'],
            'no_hp'          => ['required', 'string', 'max:20'],
        ]);

        Siswa::create($validated);

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        $tipe = 'siswa';

        return view('edit', compact('tipe', 'siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'kelas'         => ['required', 'string', 'max:50'],
            'jurusan'        => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'string', 'max:20'],
            'no_hp'          => ['required', 'string', 'max:20'],
        ]);

        $siswa->update($validated);

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}