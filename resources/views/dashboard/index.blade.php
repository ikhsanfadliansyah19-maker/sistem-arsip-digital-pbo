@extends('layouts.app')

@section('title', 'Dashboard — Sistem Arsip Digital')
@section('page-title', 'Dashboard Eksekutif')
@section('page-subtitle', 'Statistik, grafik arsip, dokumen terbaru, dan Smart Archive Tracker')

@section('content')
{{-- Welcome Banner --}}
<div class="card-corporate p-4 mb-4 border-0 text-white" style="background: linear-gradient(135deg, #0b1f3a 0%, #1e3a8a 60%, #0284c7 100%);">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 small mb-2">
                <i class="bi bi-radar"></i>
                <span>Smart Archive Tracker Aktif</span>
            </div>
            <h2 class="h4 fw-bold mb-1">Selamat Datang, {{ $user->name }}</h2>
            <p class="mb-0 text-white-50 small">
                Role: <strong class="text-white">{{ $user->isAdmin() ? 'Administrator (Akses Penuh)' : 'Pengguna Standar' }}</strong>
                • Unit: <strong class="text-white">{{ $user->department ?? 'Umum' }}</strong>
                • {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if(Route::has('documents.create'))
                <a href="{{ route('documents.create') }}" class="btn btn-light text-primary fw-semibold px-3">
                    <i class="bi bi-cloud-arrow-up-fill me-1"></i>Unggah Dokumen
                </a>
            @endif
            @if($user->isAdmin())
                <a href="{{ route('users.index') }}" class="btn btn-outline-light fw-semibold px-3">
                    <i class="bi bi-people-fill me-1"></i>Manajemen Pengguna
                </a>
            @endif
        </div>
    </div>
</div>

{{-- 6 KPI Stat Cards (100% dari Database) --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Total Dokumen</div>
                    <div class="fs-2 fw-extrabold text-dark lh-1 mt-1">{{ $stats['total_documents'] }}</div>
                </div>
                <span class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-files"></i>
                </span>
            </div>
            <small class="text-muted">Seluruh arsip tersimpan</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Arsip Publik</div>
                    <div class="fs-2 fw-extrabold text-success lh-1 mt-1">{{ $stats['public_documents'] }}</div>
                </div>
                <span class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-globe2"></i>
                </span>
            </div>
            <small class="text-muted">Terbuka untuk pegawai</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Arsip Rahasia</div>
                    <div class="fs-2 fw-extrabold text-danger lh-1 mt-1">{{ $stats['confidential_documents'] }}</div>
                </div>
                <span class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-shield-lock-fill"></i>
                </span>
            </div>
            <small class="text-muted">
                @if($user->isAdmin())
                    Akses terbatas &amp; terproteksi
                @else
                    Milik Anda: {{ $stats['my_confidential_documents'] }} dokumen
                @endif
            </small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Kategori Arsip</div>
                    <div class="fs-2 fw-extrabold text-info lh-1 mt-1">{{ $stats['total_categories'] }}</div>
                </div>
                <span class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-tags-fill"></i>
                </span>
            </div>
            <small class="text-muted">Kelompok jenis berkas</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Klasifikasi</div>
                    <div class="fs-2 fw-extrabold text-warning lh-1 mt-1">{{ $stats['total_classifications'] }}</div>
                </div>
                <span class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-diagram-3-fill"></i>
                </span>
            </div>
            <small class="text-muted">Skema retensi &amp; kode</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4 col-xxl-2">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Pengguna</div>
                    <div class="fs-2 fw-extrabold text-secondary lh-1 mt-1">{{ $stats['total_users'] }}</div>
                </div>
                <span class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
            <small class="text-muted">Akun Admin &amp; User</small>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card-corporate p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="h6 fw-bold mb-0">Grafik Jumlah Dokumen per Kategori</h3>
                    <small class="text-muted">Distribusi arsip yang dapat Anda akses berdasarkan kategori</small>
                </div>
                <span class="badge bg-primary-subtle text-primary">Data Live MySQL</span>
            </div>
            <div style="height: 280px;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-corporate p-4 h-100">
            <div class="mb-3">
                <h3 class="h6 fw-bold mb-0">Status Smart Archive Tracker</h3>
                <small class="text-muted">Kondisi siklus hidup dokumen aktif</small>
            </div>
            <div style="height: 240px;" class="d-flex align-items-center justify-content-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Smart Tracker Alert Banner (if any) --}}
@if($trackerAlerts->isNotEmpty())
<div class="card-corporate p-4 mb-4 border-start border-4 border-warning">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="h6 fw-bold mb-0 text-dark">
                <i class="bi bi-bell-fill text-warning me-2"></i>Peringatan Smart Archive Tracker
            </h3>
            <small class="text-muted">Dokumen yang perlu ditinjau ulang atau telah melewati masa retensi</small>
        </div>
        <span class="badge bg-warning text-dark">{{ $trackerAlerts->count() }} Dokumen</span>
    </div>

    <div class="row g-2">
        @foreach($trackerAlerts as $alertDoc)
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center gap-2">
                    <div class="min-w-0">
                        <div class="fw-semibold text-truncate small">{{ $alertDoc->title }}</div>
                        <small class="text-muted">
                            <code>{{ $alertDoc->archive_number }}</code> • {{ $alertDoc->classification?->name }}
                        </small>
                    </div>
                    <span class="badge {{ $alertDoc->isExpired() ? 'bg-danger' : 'bg-warning text-dark' }} flex-shrink-0">
                        {{ $alertDoc->isExpired() ? 'Kedaluwarsa' : 'Perlu Tinjau' }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Recent Documents & Recent Archive Activities --}}
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-corporate p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="h6 fw-bold mb-0">Dokumen Terbaru</h3>
                    <small class="text-muted">Arsip yang baru ditambahkan ke sistem</small>
                </div>
                @if(Route::has('documents.index'))
                    <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-corporate table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nomor &amp; Judul</th>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDocuments as $doc)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $doc->title }}</div>
                                    <small class="text-muted">
                                        <code>{{ $doc->archive_number }}</code> • {{ $doc->uploader?->name ?? '-' }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill text-white" style="background-color: {{ $doc->category?->color ?? '#1e3a8a' }}">
                                        {{ $doc->category?->code ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    @if($doc->isConfidential())
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                            <i class="bi bi-lock-fill me-1"></i>Rahasia
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="bi bi-globe me-1"></i>Publik
                                        </span>
                                    @endif
                                </td>
                                <td class="small text-muted text-nowrap">{{ $doc->document_date->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada dokumen arsip.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-corporate p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="h6 fw-bold mb-0">Aktivitas Pengarsipan Terbaru</h3>
                    <small class="text-muted">Jejak riwayat arsip terkini</small>
                </div>
                @if(Route::has('histories.index'))
                    <a href="{{ route('histories.index') }}" class="btn btn-sm btn-outline-primary">Riwayat</a>
                @endif
            </div>

            <div class="d-flex flex-column gap-3">
                @forelse($recentHistories as $history)
                    <div class="d-flex gap-3 pb-3 border-bottom">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                            <i class="bi bi-journal-check"></i>
                        </div>
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.68rem;">
                                    {{ $history->action }}
                                </span>
                                <small class="text-muted">{{ $history->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="fw-semibold small text-dark text-truncate mt-1">{{ $history->document_title }}</div>
                            <div class="small text-muted">{{ $history->description }}</div>
                            <small class="text-primary">Oleh: {{ $history->user?->name ?? 'Sistem' }}</small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 mb-0">Belum ada aktivitas pengarsipan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categoryData = @json($categoryChart);
        const statusData = @json($statusChart);

        const categoryCanvas = document.getElementById('categoryChart');
        if (categoryCanvas) {
            new Chart(categoryCanvas, {
                type: 'bar',
                data: {
                    labels: categoryData.labels,
                    datasets: [{
                        label: 'Jumlah Dokumen',
                        data: categoryData.counts,
                        backgroundColor: categoryData.colors,
                        borderRadius: 8,
                        maxBarThickness: 48
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, precision: 0 }
                        }
                    }
                }
            });
        }

        const statusCanvas = document.getElementById('statusChart');
        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: statusData.labels,
                    datasets: [{
                        data: statusData.counts,
                        backgroundColor: ['#16a34a', '#f59e0b', '#dc2626', '#64748b'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    cutout: '65%'
                }
            });
        }
    });
</script>
@endpush
