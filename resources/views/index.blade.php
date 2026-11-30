<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi UKS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('project.css') }}">
</head>
<body class="app-body">
    @php
        $kunjunganCol = collect($kunjungans);
        $siswaCol     = collect($siswas);
        $obatCol      = collect($obats);

        $isAdmin = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';

        // Statistik Dashboard
        $kunjunganHariIni = $kunjunganCol->filter(function ($item) {
            return $item->tanggal_kunjungan && $item->tanggal_kunjungan->isToday();
        })->count();

        $totalObatKeluar = $kunjunganCol->sum('jumlah_obat');
        $obatMenipis     = $obatCol->where('stok', '<=', 5)->count();
        $obatExpiredSoon = $obatCol->filter(function ($obat) {
            return $obat->tanggal_kadaluarsa && $obat->tanggal_kadaluarsa->lte(now()->addDays(30));
        })->count();

        // Daftar kelas unik untuk dropdown filter
        $daftarKelas = $siswaCol->pluck('kelas')->filter()->unique()->sort()->values();

        // Statistik Kunjungan per Kelas (Top 5)
        $kunjunganPerKelas = $kunjunganCol
            ->groupBy(fn($k) => $k->siswa->kelas ?? 'Lainnya')
            ->map->count()
            ->sortDesc()
            ->take(5);
        $maxKelasCount = max(1, $kunjunganPerKelas->max() ?? 1);

        // Statistik Obat Paling Sering Dipakai (Top 5)
        $obatTerbanyak = $kunjunganCol
            ->filter(fn($k) => !empty($k->obat?->nama_obat))
            ->groupBy(fn($k) => $k->obat->nama_obat)
            ->map(fn($items) => $items->sum('jumlah_obat'))
            ->sortDesc()
            ->take(5);
        $maxObatCount = max(1, $obatTerbanyak->max() ?? 1);
    @endphp

    <div class="app-shell">
        {{-- OVERLAY MOBILE SIDEBAR --}}
        <div class="sidebar-backdrop no-print" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

        {{-- SIDEBAR NAVIGASI --}}
        <aside class="sidebar no-print" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                        <path d="M12 7v6"/>
                        <path d="M9 10h6"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <span class="brand-title">UKS Telkom</span>
                    <span class="brand-sub">Sistem Informasi</span>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="Menu Utama">
                <span class="nav-section-label">Menu</span>
                <a href="#sec-dashboard" class="nav-item active" onclick="toggleSidebar(false)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="#sec-kunjungan" class="nav-item" onclick="toggleSidebar(false)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>
                    <span>Data Kunjungan</span>
                </a>
                <a href="#sec-siswa" class="nav-item" onclick="toggleSidebar(false)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Data Siswa</span>
                </a>
                <a href="#sec-obat" class="nav-item" onclick="toggleSidebar(false)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
                    <span>Data Obat</span>
                </a>

                @if ($isAdmin)
                    <span class="nav-section-label">Aksi Cepat</span>
                    <a href="{{ route('kunjungans.create') }}" class="nav-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        <span>Tambah Kunjungan</span>
                    </a>

                    <a href="{{ route('obats.create') }}" class="nav-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                        <span>Tambah Obat</span>
                    </a>
                @endif
            </nav>

            {{-- FOOTER SIDEBAR: AKUN & LOGOUT --}}
            <div class="sidebar-footer">
                @auth
                    <div class="sidebar-user">
                        <div class="sidebar-user-avatar" aria-hidden="true">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="sidebar-user-meta">
                            <span class="sidebar-user-name">{{ auth()->user()->name }}</span>
                            <span class="role-pill {{ $isAdmin ? 'role-admin' : 'role-user' }}">
                                {{ ucfirst(auth()->user()->role ?? 'user') }}
                            </span>
                        </div>
                    </div>

                    @if (Route::has('logout'))
                        <div class="sidebar-account-actions">
                            <form action="{{ route('logout') }}" method="POST" class="sidebar-logout-form">
                                @csrf
                                <button type="submit" class="sidebar-logout-btn">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                                    <span>Log Out</span>
                                </button>
                            </form>
                        </div>
                    @endif
                @else
                    @if (Route::has('login'))
                        <div class="sidebar-account-actions">
                            <a href="{{ route('login') }}" class="sidebar-login-btn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                                <span>Login Akun</span>
                            </a>
                        </div>
                    @endif
                @endauth
            </div>
        </aside>

        {{-- KONTEN UTAMA --}}
        <div class="main-wrapper">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="menu-toggle no-print" onclick="toggleSidebar()" aria-label="Buka menu navigasi">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                    </button>
                    <div class="page-heading">
                        <h1>Sistem Informasi UKS</h1>
                        <p>Unit Kesehatan Sekolah &bull; Laporan &amp; Manajemen Data</p>
                    </div>
                </div>

                <div class="toolbar no-print">
                    @if ($isAdmin)
                        <a href="{{ route('kunjungans.create') }}" class="btn btn-primary">+ Kunjungan</a>
                        <a href="{{ route('obats.create') }}" class="btn">+ Obat</a>
                    @endif
                    <button type="button" class="btn btn-export" onclick="exportToPDF()">Export PDF</button>
                    <button type="button" class="btn btn-export" onclick="exportAllToExcel()">Export Excel</button>
                </div>
            </header>

            <main class="content-area">
                @if (session('success'))
                    <div class="alert-success no-print" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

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

                    {{-- GRAFIK STATISTIK SEDERHANA --}}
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
                            <label for="searchInput">Cari Data (Siswa, Keluhan, Obat, NIS)</label>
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

                {{-- TABEL KUNJUNGAN --}}
                <section class="section" id="sec-kunjungan">
                    <div class="section-header">
                        <div class="section-title">
                            <h2>Data Kunjungan</h2>
                            <span class="section-badge" id="badgeKunjungan">{{ $kunjunganCol->count() }} data</span>
                        </div>
                        <button type="button" class="btn btn-sm no-print" onclick="exportTableToExcel('tableKunjungan', 'data-kunjungan')">Excel Kunjungan</button>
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
                                    <th>Stok</th>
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
                                        <td>{{ $kunjungan->tanggal_kunjungan->format('d-m-Y') }}</td>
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
                                        <td colspan="{{ $isAdmin ? 9 : 8 }}" class="empty-state">Belum ada data kunjungan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- TABEL SISWA --}}
                <section class="section" id="sec-siswa">
                    <div class="section-header">
                        <div class="section-title">
                            <h2>Data Siswa</h2>
                            <span class="section-badge" id="badgeSiswa">{{ $siswaCol->count() }} data</span>
                        </div>
                        <button type="button" class="btn btn-sm no-print" onclick="exportTableToExcel('tableSiswa', 'data-siswa')">Excel Siswa</button>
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
                                        <td colspan="{{ $isAdmin ? 6 : 5 }}" class="empty-state">Belum ada data siswa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- TABEL OBAT --}}
                <section class="section" id="sec-obat">
                    <div class="section-header">
                        <div class="section-title">
                          
                        
                        
                        <h2>Data Obat</h2>
                            <span class="section-badge" id="badgeObat">{{ $obatCol->count() }} data</span>
                        </div>
                        <button type="button" class="btn btn-sm no-print" onclick="exportTableToExcel('tableObat', 'data-obat')">Excel Obat</button>
                    </div>
                    <div class="table-responsive">
                        <table id="tableObat">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th class="col-gambar">Gambar</th>
                                    <th>Nama Obat</th>
                                    <th>Stok</th>
                                    <th>Tanggal Kadaluarsa</th>
                                    <th>Satuan</th>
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
                                            @if (!empty($obat->gambar))
                                         <img src="{{ asset('obat/' . $obat->gambar) }}"
                                        alt="Gambar {{ $obat->nama_obat }}"class="obat-thumb">
                                            @else
                                                <div class="obat-thumb-empty" title="Belum ada gambar">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                                                        <path d="m8.5 8.5 7 7"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="td-strong">{{ $obat->nama_obat }}</td>
                                        <td>
                                            <span class="pill-soft {{ $obat->stok <= 5 ? 'pill-warn' : '' }}">{{ $obat->stok }}</span>
                                        </td>
                                        <td>{{ $obat->tanggal_kadaluarsa->format('d-m-Y') }}</td>
                                        <td>{{ $obat->satuan }}</td>
                                        @if ($isAdmin)
                                            <td class="col-aksi">
                                                <div class="action-group">
                                                    <a href="{{ route('obats.edit', $obat) }}" class="btn btn-sm btn-edit">Edit</a>
                                                    <form action="{{ route('obats.destroy', $obat) }}" method="POST" class="inline-form">
                                                        @csrf
                                                        @method('DELETE')
                     <button type="submit" class="btn btn-sm btn-delete"
                     onclick="return confirm('Hapus data obat ini?')">
                     Hapus
                    </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $isAdmin ? 7 : 6 }}" class="empty-state">Belum ada data obat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        const sidebar         = document.getElementById('sidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function toggleSidebar(forceState) {
            const shouldOpen = typeof forceState === 'boolean' ? forceState : !sidebar.classList.contains('open');
            sidebar.classList.toggle('open', shouldOpen);
            sidebarBackdrop.classList.toggle('show', shouldOpen);
        }

        document.querySelectorAll('.sidebar-nav a[href^="#"]').forEach(link => {
            link.addEventListener('click', () => {
                document.querySelectorAll('.sidebar-nav a[href^="#"]').forEach(el => el.classList.remove('active'));
                link.classList.add('active');
            });
        });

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

                // Filter pencarian teks (berlaku semua tabel)
                if (keyword && !rowText.includes(keyword)) {
                    visible = false;
                }

                // Filter kelas (kunjungan & siswa)
                if (visible && kelas && (tableType === 'kunjungan' || tableType === 'siswa')) {
                    if ((row.dataset.kelas || '') !== kelas) {
                        visible = false;
                    }
                }

                // Filter tanggal (kunjungan)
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


        function exportToPDF() {
            window.print();
        }

        function buildCleanTableHtml(tableId, title) {
            const source = document.getElementById(tableId);
            const clone  = source.cloneNode(true);

            clone.querySelectorAll('tr').forEach(tr => {
                if (tr.style.display === 'none') {
                    tr.remove();
                    return;
                }
                tr.querySelectorAll('.col-aksi, .col-gambar').forEach(cell => cell.remove());
            });

            return `<h3>${title}</h3>` + clone.outerHTML + '<br>';
        }

        function downloadExcelHtml(htmlBody, filename) {
            const template = `
                <html xmlns:o="urn:schemas-microsoft-com:office:office"
                      xmlns:x="urn:schemas-microsoft-com:office:excel"
                      xmlns="http://www.w3.org/TR/REC-html40">
                <head><meta charset="UTF-8"></head>
                <body>${htmlBody}</body>
                </html>`;
            const blob = new Blob(['\uFEFF' + template], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const url  = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = filename + '.xls';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }

        function exportTableToExcel(tableId, filename) {
            const html = buildCleanTableHtml(tableId, filename.replace('-', ' ').toUpperCase());
            downloadExcelHtml(html, filename);
        }

        function exportAllToExcel() {
            const html =
                buildCleanTableHtml('tableKunjungan', 'DATA KUNJUNGAN UKS') +
                buildCleanTableHtml('tableSiswa', 'DATA SISWA') +
                buildCleanTableHtml('tableObat', 'DATA OBAT UKS');
            downloadExcelHtml(html, 'laporan-uks-lengkap');
        }
    </script>
</body>
</html>