<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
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
        $tipe   = 'kunjungan';
        $siswas = Siswa::orderBy('nama')->get();
        $obats  = Obat::orderBy('nama_obat')->get();

        return view('create', compact('tipe', 'siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id'          => ['required', 'exists:siswas,id'],
            'obat_id'           => ['nullable', 'exists:obats,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan'           => ['required', 'string', 'max:255'],
            'jumlah_obat'       => ['nullable', 'integer', 'min:0'],
            'catatan'           => ['nullable', 'string'],
        ]);

        $validated['jumlah_obat'] = !empty($validated['obat_id']) ? ($validated['jumlah_obat'] ?? 0) : 0;

        DB::transaction(function () use ($validated) {
            if (!empty($validated['obat_id']) && $validated['jumlah_obat'] > 0) {
                $obat = Obat::lockForUpdate()->findOrFail($validated['obat_id']);

                if ($obat->stok < $validated['jumlah_obat']) {
                    throw ValidationException::withMessages([
                        'jumlah_obat' => 'Stok obat tidak mencukupi (tersedia: ' . $obat->stok . ').',
                    ]);
                }

                $obat->decrement('stok', $validated['jumlah_obat']);
            }

            Kunjungan::create($validated);
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $tipe   = 'kunjungan';
        $siswas = Siswa::orderBy('nama')->get();
        $obats  = Obat::orderBy('nama_obat')->get();

        return view('edit', compact('tipe', 'kunjungan', 'siswas', 'obats'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id'          => ['required', 'exists:siswas,id'],
            'obat_id'           => ['nullable', 'exists:obats,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan'           => ['required', 'string', 'max:255'],
            'jumlah_obat'       => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['jumlah_obat'] = !empty($validated['obat_id']) ? ($validated['jumlah_obat'] ?? 0) : 0;

        DB::transaction(function () use ($validated, $kunjungan) {
            if (!empty($kunjungan->obat_id) && $kunjungan->jumlah_obat > 0) {
                $obatLama = Obat::lockForUpdate()->find($kunjungan->obat_id);
                if ($obatLama) {
                    $obatLama->increment('stok', $kunjungan->jumlah_obat);
                }
            }

            if (!empty($validated['obat_id']) && $validated['jumlah_obat'] > 0) {
                $obatBaru = Obat::lockForUpdate()->findOrFail($validated['obat_id']);

                if ($obatBaru->stok < $validated['jumlah_obat']) {
                    throw ValidationException::withMessages([
                        'jumlah_obat' => 'Stok obat tidak mencukupi (tersedia: ' . $obatBaru->stok . ').',
                    ]);
                }

                $obatBaru->decrement('stok', $validated['jumlah_obat']);
            }

            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            if (!empty($kunjungan->obat_id) && $kunjungan->jumlah_obat > 0) {
                $obat = Obat::lockForUpdate()->find($kunjungan->obat_id);
                if ($obat) {
                    $obat->increment('stok', $kunjungan->jumlah_obat);
                }
            }

            $kunjungan->delete();
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }
}