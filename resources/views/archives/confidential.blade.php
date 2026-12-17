@extends('layouts.app')

@section('title', 'Arsip Rahasia — Sistem Arsip Digital')
@section('page-title', 'Arsip Rahasia (Confidential Archive)')
@section('page-subtitle', 'Dokumen sensitif dengan proteksi otorisasi ketat & penyimpanan privat')

@section('content')
<div class="card-corporate p-4 mb-4 border-start border-4 border-danger">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-2">
                <i class="bi bi-shield-lock-fill me-1"></i>Final Class: ConfidentialArchive (Access Level: Restricted)
            </span>
            <h2 class="h6 fw-bold mb-1">Zona Keamanan Arsip Rahasia</h2>
            <small class="text-muted">
                @if(auth()->user()->isAdmin())
                    Anda masuk sebagai <strong>Admin</strong> — berwenang memantau seluruh arsip rahasia. File tersimpan aman di direktori privat (bukan <code>public/</code>).
                @else
                    Anda hanya dapat melihat dan mengunduh arsip rahasia <strong>milik Anda sendiri</strong>. Percobaan membuka arsip rahasia pengguna lain akan ditolak oleh <code>UnauthorizedArchiveAccessException</code>.
                @endif
            </small>
        </div>
        <a href="{{ route('documents.create') }}" class="btn btn-navy px-3 py-2">
            <i class="bi bi-shield-plus me-2"></i>Unggah Arsip Rahasia
        </a>
    </div>

    <form action="{{ route('archives.confidential') }}" method="GET" class="row g-2 mt-3">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Cari judul atau nomor arsip rahasia...">
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="classification_id" class="form-select">
                <option value="">Semua Klasifikasi</option>
                @foreach($classifications as $classification)
                    <option value="{{ $classification->id }}" @selected(($filters['classification_id'] ?? '') == $classification->id)>{{ $classification->code }} — {{ $classification->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-danger w-100"><i class="bi bi-search me-1"></i>Cari</button>
            <a href="{{ route('archives.confidential') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<div class="card-corporate p-4">
    <div class="table-responsive">
        <table class="table table-corporate table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor &amp; Judul</th>
                    <th>Kategori</th>
                    <th>Klasifikasi</th>
                    <th>Status</th>
                    <th>Pemilik</th>
                    <th class="text-end">Aksi Terproteksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark">
                                <i class="bi bi-lock-fill text-danger me-1"></i>{{ $doc->title }}
                            </div>
                            <small class="text-muted"><code>{{ $doc->archive_number }}</code> • {{ $doc->formattedFileSize() }}</small>
                        </td>
                        <td>
                            <span class="badge text-white" style="background-color: {{ $doc->category?->color ?? '#1e3a8a' }}">
                                {{ $doc->category?->name ?? '-' }}
                            </span>
                        </td>
                        <td class="small">{{ $doc->classification?->code }} — {{ $doc->classification?->name }}</td>
                        <td>
                            <span class="badge {{ $doc->status === 'active' ? 'bg-success' : ($doc->status === 'review_needed' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                {{ strtoupper(str_replace('_', ' ', $doc->status)) }}
                            </span>
                        </td>
                        <td class="small">{{ $doc->uploader?->name ?? '-' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                                <a href="{{ route('documents.download', $doc->id) }}" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-download me-1"></i>Unduh Aman
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Tidak ada arsip rahasia yang dapat Anda akses saat ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $documents->links() }}</div>
</div>
@endsection
