<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Arsip Digital')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/arsip.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <aside id="appSidebar" class="app-sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">
                <i class="bi bi-archive-fill"></i>
            </span>
            <div>
                <div class="fw-bold text-white lh-sm">Arsip Digital</div>
                <small class="text-info-emphasis" style="color: #93c5fd !important; font-size: 0.72rem;">Enterprise Archive System</small>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Menu Utama</div>

            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

            @if(Route::has('documents.index'))
                <a href="{{ route('documents.index') }}" class="sidebar-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                    <i class="bi bi-folder2-open"></i>
                    <span>Data Dokumen</span>
                </a>
            @endif

            @if(Route::has('archives.public'))
                <a href="{{ route('archives.public') }}" class="sidebar-link {{ request()->routeIs('archives.public*') ? 'active' : '' }}">
                    <i class="bi bi-globe2"></i>
                    <span>Arsip Publik</span>
                </a>
            @endif

            @if(Route::has('archives.confidential'))
                <a href="{{ route('archives.confidential') }}" class="sidebar-link {{ request()->routeIs('archives.confidential*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Arsip Rahasia</span>
                </a>
            @endif

            @if(auth()->user()->isAdmin() && (Route::has('categories.index') || Route::has('classifications.index')))
                <div class="sidebar-section-label mt-2">Master Data</div>
            @endif

            @if(auth()->user()->isAdmin() && Route::has('categories.index'))
                <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags-fill"></i>
                    <span>Kategori Arsip</span>
                </a>
            @endif

            @if(auth()->user()->isAdmin() && Route::has('classifications.index'))
                <a href="{{ route('classifications.index') }}" class="sidebar-link {{ request()->routeIs('classifications.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3-fill"></i>
                    <span>Klasifikasi Arsip</span>
                </a>
            @endif

            @if(Route::has('histories.index') || (auth()->user()->isAdmin() && Route::has('reports.index')) || auth()->user()->isAdmin())
                <div class="sidebar-section-label mt-2">Monitoring & Kontrol</div>
            @endif

            @if(Route::has('histories.index'))
                <a href="{{ route('histories.index') }}" class="sidebar-link {{ request()->routeIs('histories.*') || request()->routeIs('tracker.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Arsip</span>
                </a>
            @endif

            @if(auth()->user()->isAdmin() && Route::has('reports.index'))
                <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Laporan</span>
                </a>
            @endif

            @if(auth()->user()->isAdmin())
                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Manajemen Pengguna</span>
                </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="rounded-circle bg-primary bg-opacity-25 text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-white fw-semibold text-truncate small">{{ auth()->user()->name }}</div>
                    <span class="badge {{ auth()->user()->isAdmin() ? 'bg-info text-dark' : 'bg-secondary' }}" style="font-size: 0.68rem;">
                        {{ auth()->user()->isAdmin() ? 'Administrator' : 'Pengguna' }}
                    </span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link text-danger-emphasis" style="background: rgba(239, 68, 68, 0.14); color: #fecaca;">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" id="sidebarToggle" class="btn btn-outline-secondary btn-sm d-lg-none">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 fw-bold mb-0 text-dark">@yield('page-title', 'Dashboard')</h1>
                    <small class="text-muted">@yield('page-subtitle', 'Sistem Arsip Digital Terintegrasi')</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill text-bg-light border px-3 py-2 d-none d-md-inline-flex align-items-center gap-2">
                    <i class="bi bi-building text-primary"></i>
                    <span>{{ auth()->user()->department ?? 'Umum' }}</span>
                </span>
                <span class="badge rounded-pill {{ auth()->user()->isAdmin() ? 'bg-primary' : 'bg-secondary' }} px-3 py-2">
                    <i class="bi bi-person-badge me-1"></i>
                    {{ strtoupper(auth()->user()->role) }}
                </span>
            </div>
        </header>

        <main class="app-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-x-circle-fill me-2"></i>Terjadi kesalahan input:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('sidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        }

        if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
        if (backdrop) backdrop.addEventListener('click', toggleSidebar);
    });
</script>
@stack('scripts')
</body>
</html>
