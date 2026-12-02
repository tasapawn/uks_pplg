@extends('layouts.app')

@section('title', 'Dashboard - Sistem Informasi UKS')
@section('page-title', 'Dashboard UKS')
@section('page-subtitle', 'Ringkasan Statistik, Grafik & Laporan Lengkap Unit Kesehatan Sekolah')

@section('topbar-actions')
    @php
        $isAdmin = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';
    @endphp
    @if ($isAdmin)
        <a href="{{ route('siswas.create') }}" class="btn btn-primary">+ Siswa</a>
        <a href="{{ route('obats.create') }}" class="btn">+ Obat</a>
        <a href="{{ route('kunjungans.create') }}" class="btn">+ Kunjungan</a>
    @endif
    <button type="button" class="btn btn-export" onclick="exportToPDF()">Export PDF</button>
    <button type="button" class="btn btn-export" onclick="exportAllToExcel()">Export Excel</button>
@endsection

@section('content')
    @php
        $kunjunganCol = collect($kunjungans);
        $siswaCol     = collect($siswas);
        $obatCol      = collect($obats);
        $isAdmin      = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';

        $kunjunganHariIni = $kunjunganCol->filter(function ($item) {
            return $item->tanggal_kunjungan && $item->tanggal_kunjungan->isToday();
        })->count();

        $totalObatKeluar = $kunjunganCol->sum('jumlah_obat');
        $obatMenipis     = $obatCol->where('stok', '<=', 5)->count();
        $obatExpiredSoon = $obatCol->filter(function ($obat) {
            return $obat->tanggal_kadaluarsa && $obat->tanggal_kadaluarsa->lte(now()->addDays(30));
        })->count();

        $daftarKelas = $siswaCol->pluck('kelas')->filter()->unique()->sort()->values();

        $kunjunganPerKelas = $kunjunganCol
            ->groupBy(fn($k) => $k->siswa->kelas ?? 'Lainnya')
            ->map->count()
            ->sortDesc()
            ->take(5);
        $maxKelasCount = max(1, $kunjunganPerKelas->max() ?? 1);

        $obatTerbanyak = $kunjunganCol
            ->filter(fn($k) => !empty($k->obat?->nama_obat))
            ->groupBy(fn($k) => $k->obat->nama_obat)
            ->map(fn($items) => $items->sum('jumlah_obat'))
            ->sortDesc()
            ->take(5);
        $maxObatCount = max(1, $obatTerbanyak->max() ?? 1);
    @endphp

    {{-- DASHBOARD STATISTIK --}}
    <section class="dashboard-section" id="sec-dashboard">
        <div class="stats-grid stats-grid-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Kunjungan</div>
                    <div class="stat-value">{{ $kunjunganCol->count() }}</div>
                    <div class="stat-sub">Hari ini: <strong>{{ $kunjunganHariIni }}</strong></div>
                </div>
                <div class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                        <path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>
                    </svg>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Data Siswa</div>
                    <div class="stat-value">{{ $siswaCol->count() }}</div>
                    <div class="stat-sub">{{ $daftarKelas->count() }} kelas terdaftar</div>
                </div>
                <div class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Jenis Obat</div>
                    <div class="stat-value">{{ $obatCol->count() }}</div>
                    <div class="stat-sub">Stok menipis (&le;5): <strong>{{ $obatMenipis }}</strong></div>
                </div>
                <div class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                        <path d="m8.5 8.5 7 7"/>
                    </svg>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Obat Terpakai</div>
                    <div class="stat-value">{{ $totalObatKeluar }}</div>
                    <div class="stat-sub">Kadaluarsa &le;30h: <strong>{{ $obatExpiredSoon }}</strong></div>
                </div>
                <div class="stat-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- GRAFIK STATISTIK --}}
        <div class="charts-grid no-print">
            <div class="chart-card">
                <h3>Kunjungan Terbanyak per Kelas</h3>
                @forelse ($kunjunganPerKelas as $kelas => $jumlah)
                    <div class="bar-row">
                        <span class="bar-label">{{ $kelas }}</span>
                        <div class="bar-track">
                            <div class="bar-fill" style="width: {{ round(($jumlah / $maxKelasCount) * 100) }}%"></div>
                        </div>
                        <span class="bar-count">{{ $jumlah }}</span>
                    </div>
                @empty
                    <p class="chart-empty">Belum ada data kunjungan untuk ditampilkan.</p>
                @endforelse
            </div>

            <div class="chart-card">
                <h3>Obat Paling Sering Digunakan</h3>
                @forelse ($obatTerbanyak as $namaObat => $total)
                    <div class="bar-row">
                        <span class="bar-label">{{ $namaObat }}</span>
                        <div class="bar-track">
                            <div class="bar-fill bar-fill-alt" style="width: {{ round(($total / $maxObatCount) * 100) }}%"></div>
                        </div>
                        <span class="bar-count">{{ $total }}</span>
                    </div>
                @empty
                    <p class="chart-empty">Belum ada penggunaan obat.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PENCARIAN & FILTER DATA --}}
    <section class="filter-card no-print">
        <div class="filter-grid">
            <div class="filter-item filter-search">
                <label for="searchInput">Cari Data (Siswa, Keluhan, Obat)</label>
                <input type="text" id="searchInput" placeholder="Ketik kata kunci pencarian...">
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
                <button type="button" class="btn" onclick="resetFilters()">Reset</button>
            </div>
        </div>
    </section>

    {{-- RINGKASAN DATA KUNJUNGAN --}}
    <section class="section">
        <div class="section-header">
            <div class="section-title">
                <h2>Data Kunjungan</h2>
                <span class="section-badge" id="badgeKunjungan">{{ $kunjunganCol->count() }} data</span>
            </div>
            <div class="action-group no-print">
                <a href="{{ route('kunjungans.index') }}" class="btn btn-sm">Buka Halaman</a>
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
                            data-table="kunjungan"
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

    {{-- RINGKASAN DATA SISWA --}}
    <section class="section">
        <div class="section-header">
            <div class="section-title">
                <h2>Data Siswa</h2>
                <span class="section-badge" id="badgeSiswa">{{ $siswaCol->count() }} data</span>
            </div>
            <div class="action-group no-print">
                <a href="{{ route('siswas.index') }}" class="btn btn-sm">Buka Halaman</a>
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
                            data-table="siswa"
                            data-kelas="{{ strtolower($siswa->kelas ?? '') }}">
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

    {{-- RINGKASAN DATA OBAT --}}
    <section class="section">
        <div class="section-header">
            <div class="section-title">
                <h2>Data Obat</h2>
                <span class="section-badge" id="badgeObat">{{ $obatCol->count() }} data</span>
            </div>
            <div class="action-group no-print">
                <a href="{{ route('obats.index') }}" class="btn btn-sm">Buka Halaman</a>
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
                            data-table="obat"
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
    const searchInput    = document.getElementById('searchInput');
    const filterKelas    = document.getElementById('filterKelas');
    const filterTglMulai = document.getElementById('filterTglMulai');
    const filterTglAkhir = document.getElementById('filterTglAkhir');

    function applyFilters() {
        const keyword  = (searchInput.value || '').trim().toLowerCase();
        const kelas    = filterKelas.value;
        const tglMulai = filterTglMulai.value;
        const tglAkhir = filterTglAkhir.value;

        const counts = { kunjungan: 0, siswa: 0, obat: 0 };

        document.querySelectorAll('tr.data-row').forEach(row => {
            const tableType = row.dataset.table;
            const rowText   = row.innerText.toLowerCase();
            let visible     = true;

            if (keyword && !rowText.includes(keyword)) {
                visible = false;
            }

            if (visible && kelas && (tableType === 'kunjungan' || tableType === 'siswa')) {
                if ((row.dataset.kelas || '') !== kelas) {
                    visible = false;
                }
            }

            if (visible && tableType === 'kunjungan') {
                const rowDate = row.dataset.date || '';
                if (tglMulai && rowDate && rowDate < tglMulai) visible = false;
                if (tglAkhir && rowDate && rowDate > tglAkhir) visible = false;
            }

            row.style.display = visible ? '' : 'none';
            if (visible) counts[tableType]++;
        });

        document.getElementById('badgeKunjungan').textContent = counts.kunjungan + ' data';
        document.getElementById('badgeSiswa').textContent     = counts.siswa + ' data';
        document.getElementById('badgeObat').textContent      = counts.obat + ' data';
    }

    function resetFilters() {
        searchInput.value    = '';
        filterKelas.value    = '';
        filterTglMulai.value = '';
        filterTglAkhir.value = '';
        applyFilters();
    }

    [searchInput, filterKelas, filterTglMulai, filterTglAkhir].forEach(el => {
        el.addEventListener('input', applyFilters);
        el.addEventListener('change', applyFilters);
    });

    function exportAllToExcel() {
        const html =
            buildCleanTableHtml('tableKunjungan', 'DATA KUNJUNGAN UKS') +
            buildCleanTableHtml('tableSiswa', 'DATA SISWA UKS') +
            buildCleanTableHtml('tableObat', 'DATA OBAT UKS');
        downloadExcelHtml(html, 'laporan-uks-lengkap');
    }
</script>
@endpush
