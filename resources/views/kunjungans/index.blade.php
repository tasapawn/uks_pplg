@extends('layouts.app')

@section('title', 'Data Kunjungan - Sistem Informasi UKS')
@section('page-title', 'Data Kunjungan')
@section('page-subtitle', 'Catatan Kunjungan Siswa & Penggunaan Obat UKS')

@section('topbar-actions')
    @php
        $isAdmin = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';
    @endphp
    @if ($isAdmin)
        <a href="{{ route('kunjungans.create') }}" class="btn btn-primary">+ Tambah Kunjungan</a>
    @endif
    <button type="button" class="btn btn-export" onclick="exportToPDF()">Export PDF</button>
    <button type="button" class="btn btn-export" onclick="exportTableToExcel('tableKunjungan', 'data-kunjungan', 'DATA KUNJUNGAN UKS')">Export Excel</button>
@endsection

@section('content')
    @php
        $kunjunganCol = collect($kunjungans);
        $siswaCol     = collect($siswas);
        $isAdmin      = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';
        $daftarKelas  = $siswaCol->pluck('kelas')->filter()->unique()->sort()->values();
    @endphp

    {{-- FILTER DATA KUNJUNGAN --}}
    <section class="filter-card no-print">
        <div class="filter-grid">
            <div class="filter-item filter-search">
                <label for="searchKunjungan">Cari Kunjungan (Siswa, Keluhan, Obat)</label>
                <input type="text" id="searchKunjungan" placeholder="Ketik kata kunci pencarian...">
            </div>

            <div class="filter-item">
                <label for="filterKelas">Filter Kelas</label>
                <select id="filterKelas">
                    <option value="">Semua Kelas</option>
                    @foreach ($daftarKelas as $kelas)
                        <option value="{{ strtolower($kelas) }}">{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label for="filterTglMulai">Tanggal Mulai</label>
                <input type="date" id="filterTglMulai">
            </div>

            <div class="filter-item">
                <label for="filterTglAkhir">Tanggal Akhir</label>
                <input type="date" id="filterTglAkhir">
            </div>

            <div class="filter-actions">
                <button type="button" class="btn" onclick="resetKunjunganFilters()">Reset</button>
            </div>
        </div>
    </section>

    {{-- TABEL DATA KUNJUNGAN --}}
    <section class="section" id="sec-kunjungan">
        <div class="section-header">
            <div class="section-title">
                <h2>Daftar Data Kunjungan</h2>
                <span class="section-badge" id="badgeKunjungan">{{ $kunjunganCol->count() }} data</span>
            </div>
            <div class="action-group no-print">
                <button type="button" class="btn btn-sm" onclick="exportToPDF()">PDF</button>
                <button type="button" class="btn btn-sm" onclick="exportTableToExcel('tableKunjungan', 'data-kunjungan', 'DATA KUNJUNGAN UKS')">Excel</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="tableKunjungan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Jumlah Obat</th>
                        @if ($isAdmin)
                            <th class="col-aksi">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjunganCol as $kunjungan)
                        <tr class="data-row"
                            data-kelas="{{ strtolower($kunjungan->siswa->kelas ?? '') }}"
                            data-date="{{ $kunjungan->tanggal_kunjungan ? $kunjungan->tanggal_kunjungan->format('Y-m-d') : '' }}">
                            <td class="td-num">{{ $loop->iteration }}</td>
                            <td>{{ $kunjungan->tanggal_kunjungan ? $kunjungan->tanggal_kunjungan->format('d-m-Y') : '-' }}</td>
                            <td class="td-strong">{{ $kunjungan->siswa->nama ?? '-' }}</td>
                            <td><span class="pill-soft">{{ $kunjungan->siswa->kelas ?? '-' }}</span></td>
                            <td>{{ $kunjungan->keluhan }}</td>
                            <td>{{ $kunjungan->obat->nama_obat ?? '-' }}</td>
                            <td>{{ $kunjungan->jumlah_obat }}</td>
                            @if ($isAdmin)
                                <td class="col-aksi">
                                    <div class="action-group">
                                        <a href="{{ route('kunjungans.edit', $kunjungan) }}" class="btn btn-sm btn-edit">Edit</a>
                                        <form action="{{ route('kunjungans.destroy', $kunjungan) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Hapus data kunjungan ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 8 : 7 }}" class="empty-state">Belum ada data kunjungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const searchKunjungan = document.getElementById('searchKunjungan');
    const filterKelas     = document.getElementById('filterKelas');
    const filterTglMulai  = document.getElementById('filterTglMulai');
    const filterTglAkhir  = document.getElementById('filterTglAkhir');

    function applyKunjunganFilters() {
        const keyword  = (searchKunjungan.value || '').trim().toLowerCase();
        const kelas    = filterKelas.value;
        const tglMulai = filterTglMulai.value;
        const tglAkhir = filterTglAkhir.value;
        let count      = 0;

        document.querySelectorAll('#tableKunjungan tbody tr.data-row').forEach(row => {
            const rowText = row.innerText.toLowerCase();
            const rowDate = row.dataset.date || '';
            let visible   = true;

            if (keyword && !rowText.includes(keyword)) visible = false;
            if (visible && kelas && (row.dataset.kelas || '') !== kelas) visible = false;
            if (visible && tglMulai && rowDate && rowDate < tglMulai) visible = false;
            if (visible && tglAkhir && rowDate && rowDate > tglAkhir) visible = false;

            row.style.display = visible ? '' : 'none';
            if (visible) count++;
        });

        document.getElementById('badgeKunjungan').textContent = count + ' data';
    }

    function resetKunjunganFilters() {
        searchKunjungan.value = '';
        filterKelas.value     = '';
        filterTglMulai.value  = '';
        filterTglAkhir.value  = '';
        applyKunjunganFilters();
    }

    [searchKunjungan, filterKelas, filterTglMulai, filterTglAkhir].forEach(el => {
        el.addEventListener('input', applyKunjunganFilters);
        el.addEventListener('change', applyKunjunganFilters);
    });
</script>
@endpush
