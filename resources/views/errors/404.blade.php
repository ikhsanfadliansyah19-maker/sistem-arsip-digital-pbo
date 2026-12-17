<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Arsip Tidak Ditemukan — Sistem Arsip Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/arsip.css') }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card-corporate p-5 text-center" style="max-width: 520px;">
        <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2rem;">
            <i class="bi bi-file-earmark-x-fill"></i>
        </div>
        <h1 class="h3 fw-bold text-dark mb-2">404 — Dokumen Tidak Ditemukan</h1>
        <p class="text-muted mb-4">
            {{ $exception->getMessage() ?: 'Dokumen arsip yang Anda cari tidak tersedia atau telah dihapus.' }}
        </p>
        <a href="{{ route('dashboard') }}" class="btn btn-navy px-4 py-2">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>
</body>
</html>
