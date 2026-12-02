<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::orderBy('nama')->get();

        return view('siswas.index', compact('siswas'));
    }

    public function create()
    {
        $tipe = 'siswa';

        return view('create', compact('tipe'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'          => ['required', 'string', 'max:255', 'unique:siswas,nama'],
            'kelas'         => ['required', 'string', 'max:255'],
            'jurusan'       => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'no_hp'         => ['required', 'string', 'max:15'],
        ]);

        Siswa::create($validated);

        return redirect()->route('siswas.index')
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
            'nama'          => ['required', 'string', 'max:255', 'unique:siswas,nama,' . $siswa->id],
            'kelas'         => ['required', 'string', 'max:255'],
            'jurusan'       => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'no_hp'         => ['required', 'string', 'max:15'],
        ]);

        $siswa->update($validated);

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
