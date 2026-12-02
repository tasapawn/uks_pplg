@extends('layouts.app')

@section('title', 'Data Obat - Sistem Informasi UKS')
@section('page-title', 'Data Obat')
@section('page-subtitle', 'Manajemen Stok, Gambar & Tanggal Kadaluarsa Obat UKS')

@section('topbar-actions')
    @php
        $isAdmin = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';
    @endphp
    @if ($isAdmin)
        <a href="{{ route('obats.create') }}" class="btn btn-primary">+ Tambah Obat</a>
    @endif
    <button type="button" class="btn btn-export" onclick="exportToPDF()">Export PDF</button>
    <button type="button" class="btn btn-export" onclick="exportTableToExcel('tableObat', 'data-obat', 'DATA OBAT UKS')">Export Excel</button>
@endsection

@section('content')
    @php
        $obatCol        = collect($obats);
        $isAdmin        = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';
        $daftarKategori = $obatCol->pluck('kategori')->filter()->unique()->sort()->values();
    @endphp

    {{-- FILTER DATA OBAT --}}
    <section class="filter-card no-print">
        <div class="filter-grid">
            <div class="filter-item filter-search">
                <label for="searchObat">Cari Obat (Nama Obat, Kategori, Satuan)</label>
                <input type="text" id="searchObat" placeholder="Ketik kata kunci pencarian...">
            </div>

            <div class="filter-item">
                <label for="filterKategori">Filter Kategori</label>
                <select id="filterKategori">
                    <option value="">Semua Kategori</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ strtolower($kategori) }}">{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label for="filterStok">Status Stok</label>
                <select id="filterStok">
                    <option value="">Semua Stok</option>
                    <option value="menipis">Stok Menipis (&le;5)</option>
                    <option value="aman">Stok Aman (&gt;5)</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="button" class="btn" onclick="resetObatFilters()">Reset</button>
            </div>
        </div>
    </section>

    {{-- TABEL DATA OBAT --}}
    <section class="section" id="sec-obat">
        <div class="section-header">
            <div class="section-title">
                <h2>Daftar Data Obat</h2>
                <span class="section-badge" id="badgeObat">{{ $obatCol->count() }} data</span>
            </div>
            <div class="action-group no-print">
                <button type="button" class="btn btn-sm" onclick="exportToPDF()">PDF</button>
                <button type="button" class="btn btn-sm" onclick="exportTableToExcel('tableObat', 'data-obat', 'DATA OBAT UKS')">Excel</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="tableObat">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="col-gambar">Gambar</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Tanggal Kadaluarsa</th>
                        @if ($isAdmin)
                            <th class="col-aksi">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obatCol as $obat)
                        <tr class="data-row"
                            data-kategori="{{ strtolower($obat->kategori ?? '') }}"
                            data-stok="{{ (int) $obat->stok }}">
                            <td class="td-num">{{ $loop->iteration }}</td>
                            <td class="col-gambar">
                                @include('partials.obat-thumb', ['obat' => $obat])
                            </td>
                            <td class="td-strong">{{ $obat->nama_obat }}</td>
                            <td>{{ $obat->kategori ?? '-' }}</td>
                            <td>
                                <span class="pill-soft {{ $obat->stok <= 5 ? 'pill-warn' : '' }}">{{ $obat->stok }}</span>
                            </td>
                            <td>{{ $obat->satuan }}</td>
                            <td>{{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d-m-Y') : '-' }}</td>
                            @if ($isAdmin)
                                <td class="col-aksi">
                                    <div class="action-group">
                                        <a href="{{ route('obats.edit', $obat) }}" class="btn btn-sm btn-edit">Edit</a>
                                        <form action="{{ route('obats.destroy', $obat) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Hapus data obat ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 8 : 7 }}" class="empty-state">Belum ada data obat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const searchObat     = document.getElementById('searchObat');
    const filterKategori = document.getElementById('filterKategori');
    const filterStok     = document.getElementById('filterStok');

    function applyObatFilters() {
        const keyword  = (searchObat.value || '').trim().toLowerCase();
        const kategori = filterKategori.value;
        const stokMode = filterStok.value;
        let count      = 0;

        document.querySelectorAll('#tableObat tbody tr.data-row').forEach(row => {
            const rowText = row.innerText.toLowerCase();
            const stok    = parseInt(row.dataset.stok || '0', 10);
            let visible   = true;

            if (keyword && !rowText.includes(keyword)) visible = false;
            if (visible && kategori && (row.dataset.kategori || '') !== kategori) visible = false;
            if (visible && stokMode === 'menipis' && stok > 5) visible = false;
            if (visible && stokMode === 'aman' && stok <= 5) visible = false;

            row.style.display = visible ? '' : 'none';
            if (visible) count++;
        });

        document.getElementById('badgeObat').textContent = count + ' data';
    }

    function resetObatFilters() {
        searchObat.value     = '';
        filterKategori.value = '';
        filterStok.value     = '';
        applyObatFilters();
    }

    [searchObat, filterKategori, filterStok].forEach(el => {
        el.addEventListener('input', applyObatFilters);
        el.addEventListener('change', applyObatFilters);
    });
</script>
@endpush
