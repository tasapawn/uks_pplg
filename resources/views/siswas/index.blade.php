@extends('layouts.app')

@section('title', 'Data Siswa - Sistem Informasi UKS')
@section('page-title', 'Data Siswa')
@section('page-subtitle', 'Daftar Siswa Terdaftar di Unit Kesehatan Sekolah')

@section('topbar-actions')
    @php
        $isAdmin = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';
    @endphp
    @if ($isAdmin)
        <a href="{{ route('siswas.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
    @endif
    <button type="button" class="btn btn-export" onclick="exportToPDF()">Export PDF</button>
    <button type="button" class="btn btn-export" onclick="exportTableToExcel('tableSiswa', 'data-siswa', 'DATA SISWA UKS')">Export Excel</button>
@endsection

@section('content')
    @php
        $siswaCol    = collect($siswas);
        $isAdmin     = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';
        $daftarKelas = $siswaCol->pluck('kelas')->filter()->unique()->sort()->values();
    @endphp

    {{-- FILTER DATA SISWA --}}
    <section class="filter-card no-print">
        <div class="filter-grid">
            <div class="filter-item filter-search">
                <label for="searchSiswa">Cari Siswa (Nama, Jurusan, No HP)</label>
                <input type="text" id="searchSiswa" placeholder="Ketik kata kunci pencarian...">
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
                <label for="filterJk">Jenis Kelamin</label>
                <select id="filterJk">
                    <option value="">Semua</option>
                    <option value="laki-laki">Laki-laki</option>
                    <option value="perempuan">Perempuan</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="button" class="btn" onclick="resetSiswaFilters()">Reset</button>
            </div>
        </div>
    </section>

    {{-- TABEL DATA SISWA --}}
    <section class="section" id="sec-siswa">
        <div class="section-header">
            <div class="section-title">
                <h2>Daftar Data Siswa</h2>
                <span class="section-badge" id="badgeSiswa">{{ $siswaCol->count() }} data</span>
            </div>
            <div class="action-group no-print">
                <button type="button" class="btn btn-sm" onclick="exportToPDF()">PDF</button>
                <button type="button" class="btn btn-sm" onclick="exportTableToExcel('tableSiswa', 'data-siswa', 'DATA SISWA UKS')">Excel</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="tableSiswa">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>No HP</th>
                        @if ($isAdmin)
                            <th class="col-aksi">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswaCol as $siswa)
                        <tr class="data-row"
                            data-kelas="{{ strtolower($siswa->kelas ?? '') }}"
                            data-jk="{{ strtolower($siswa->jenis_kelamin ?? '') }}">
                            <td class="td-num">{{ $loop->iteration }}</td>
                            <td class="td-strong">{{ $siswa->nama }}</td>
                            <td><span class="pill-soft">{{ $siswa->kelas }}</span></td>
                            <td><span class="pill-soft">{{ $siswa->jurusan }}</span></td>
                            <td>{{ $siswa->jenis_kelamin }}</td>
                            <td>{{ $siswa->no_hp ?? '-' }}</td>
                            @if ($isAdmin)
                                <td class="col-aksi">
                                    <div class="action-group">
                                        <a href="{{ route('siswas.edit', $siswa) }}" class="btn btn-sm btn-edit">Edit</a>
                                        <form action="{{ route('siswas.destroy', $siswa) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Hapus data siswa ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 7 : 6 }}" class="empty-state">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const searchSiswa = document.getElementById('searchSiswa');
    const filterKelas = document.getElementById('filterKelas');
    const filterJk    = document.getElementById('filterJk');

    function applySiswaFilters() {
        const keyword = (searchSiswa.value || '').trim().toLowerCase();
        const kelas   = filterKelas.value;
        const jk      = filterJk.value;
        let count     = 0;

        document.querySelectorAll('#tableSiswa tbody tr.data-row').forEach(row => {
            const rowText = row.innerText.toLowerCase();
            let visible   = true;

            if (keyword && !rowText.includes(keyword)) visible = false;
            if (visible && kelas && (row.dataset.kelas || '') !== kelas) visible = false;
            if (visible && jk && (row.dataset.jk || '') !== jk) visible = false;

            row.style.display = visible ? '' : 'none';
            if (visible) count++;
        });

        document.getElementById('badgeSiswa').textContent = count + ' data';
    }

    function resetSiswaFilters() {
        searchSiswa.value = '';
        filterKelas.value = '';
        filterJk.value    = '';
        applySiswaFilters();
    }

    [searchSiswa, filterKelas, filterJk].forEach(el => {
        el.addEventListener('input', applySiswaFilters);
        el.addEventListener('change', applySiswaFilters);
    });
</script>
@endpush
