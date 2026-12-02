<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi UKS')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('project.css') }}">
</head>
<body class="app-body">
    @php
        $isAdmin = auth()->check() && (auth()->user()->role ?? 'user') === 'admin';
        $displayName = auth()->check()
            ? (auth()->user()->nama ?: auth()->user()->username ?: 'Pengguna')
            : 'Tamu';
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
                <a href="{{ route('dashboard') }}"
                   class="nav-item {{ request()->routeIs('dashboard', 'index') ? 'active' : '' }}"
                   onclick="toggleSidebar(false)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('siswas.index') }}"
                   class="nav-item {{ request()->routeIs('siswas.index') ? 'active' : '' }}"
                   onclick="toggleSidebar(false)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Data Siswa</span>
                </a>
                <a href="{{ route('obats.index') }}"
                   class="nav-item {{ request()->routeIs('obats.index') ? 'active' : '' }}"
                   onclick="toggleSidebar(false)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
                    <span>Data Obat</span>
                </a>
                <a href="{{ route('kunjungans.index') }}"
                   class="nav-item {{ request()->routeIs('kunjungans.index') ? 'active' : '' }}"
                   onclick="toggleSidebar(false)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>
                    <span>Data Kunjungan</span>
                </a>

                @if ($isAdmin)
                    <span class="nav-section-label">Aksi Cepat Admin</span>
                    <a href="{{ route('siswas.create') }}"
                       class="nav-item {{ request()->routeIs('siswas.create') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                        <span>Tambah Siswa</span>
                    </a>
                    <a href="{{ route('obats.create') }}"
                       class="nav-item {{ request()->routeIs('obats.create') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                        <span>Tambah Obat</span>
                    </a>
                    <a href="{{ route('kunjungans.create') }}"
                       class="nav-item {{ request()->routeIs('kunjungans.create') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        <span>Tambah Kunjungan</span>
                    </a>
                @endif
            </nav>

            {{-- FOOTER SIDEBAR: AKUN & LOGOUT --}}
            <div class="sidebar-footer">
                @auth
                    <div class="sidebar-user">
                        <div class="sidebar-user-avatar" aria-hidden="true">
                            {{ strtoupper(substr($displayName, 0, 1)) }}
                        </div>
                        <div class="sidebar-user-meta">
                            <span class="sidebar-user-name">{{ $displayName }}</span>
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
            <header class="topbar no-print">
                <div class="topbar-left">
                    <button type="button" class="menu-toggle no-print" onclick="toggleSidebar()" aria-label="Buka menu navigasi">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                    </button>
                    <div class="page-heading">
                        <h1>@yield('page-title', 'Sistem Informasi UKS')</h1>
                        <p>@yield('page-subtitle', 'Unit Kesehatan Sekolah • Laporan & Manajemen Data')</p>
                    </div>
                </div>

                <div class="toolbar no-print">
                    @yield('topbar-actions')
                </div>
            </header>

            <main class="content-area">
                <div class="print-only">
                    <h2>Laporan @yield('page-title', 'Sistem Informasi UKS')</h2>
                    <p>UKS Telkom &bull; Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
                </div>

                @if (session('success'))
                    <div class="alert-success no-print" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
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

        function exportToPDF() {
            window.print();
        }

        function buildCleanTableHtml(tableId, title) {
            const source = document.getElementById(tableId);
            if (!source) return '';

            const clone = source.cloneNode(true);
            clone.setAttribute('border', '1');
            clone.setAttribute('cellspacing', '0');
            clone.setAttribute('cellpadding', '6');
            clone.style.borderCollapse = 'collapse';
            clone.style.width = '100%';

            clone.querySelectorAll('tr').forEach(tr => {
                if (tr.style.display === 'none') {
                    tr.remove();
                    return;
                }
                tr.querySelectorAll('.col-aksi, .col-gambar').forEach(cell => cell.remove());
            });

            return `<h3 style="margin-bottom:6px;font-family:Arial,sans-serif;">${title}</h3>` + clone.outerHTML + '<br>';
        }

        function downloadExcelHtml(htmlBody, filename) {
            const template = `
                <html xmlns:o="urn:schemas-microsoft-com:office:office"
                      xmlns:x="urn:schemas-microsoft-com:office:excel"
                      xmlns="http://www.w3.org/TR/REC-html40">
                <head>
                    <meta charset="UTF-8">
                    <style>
                        body { font-family: Arial, sans-serif; font-size: 12px; }
                        table { border-collapse: collapse; width: 100%; }
                        th { background-color: #0A3D2E; color: #ffffff; font-weight: bold; text-align: left; }
                        th, td { border: 1px solid #999999; padding: 6px 8px; }
                    </style>
                </head>
                <body>
                    <h2 style="margin-bottom:2px;">Sistem Informasi UKS Telkom</h2>
                    <p style="margin-top:0;color:#555;">Diekspor pada: ${new Date().toLocaleString('id-ID')}</p>
                    ${htmlBody}
                </body>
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

        function exportTableToExcel(tableId, filename, title) {
            const heading = title || filename.replace(/-/g, ' ').toUpperCase();
            const html = buildCleanTableHtml(tableId, heading);
            downloadExcelHtml(html, filename);
        }
    </script>
    @stack('scripts')
</body>
</html>
