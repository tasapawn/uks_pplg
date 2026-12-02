<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;

class DashboardController extends Controller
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
}
