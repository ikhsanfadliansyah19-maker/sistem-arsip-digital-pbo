@extends('layouts.app')

@section('title', 'Arsip Publik — Sistem Arsip Digital')
@section('page-title', 'Arsip Publik (Public Archive)')
@section('page-subtitle', 'Dokumen resmi terbuka yang dapat dicari, dilihat, dan diunduh oleh seluruh pengguna')

@section('content')
<div class="card-corporate p-4 mb-4 border-start border-4 border-success">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-success-subtle text-success border border-success-subtle mb-2">
                <i class="bi bi-globe2 me-1"></i>Class Domain: PublicArchive (Access Level: Public)
            </span>
            <h2 class="h6 fw-bold mb-1">Pencarian Arsip Publik</h2>
            <small class="text-muted">Seluruh pengguna terautentikasi memiliki izin membaca dan mengunduh arsip publik.</small>
        </div>
        <a href="{{ route('documents.create') }}" class="btn btn-navy px-3 py-2">
            <i class="bi bi-plus-circle-fill me-2"></i>Unggah Dokumen
        </a>
    </div>

    <form action="{{ route('archives.public') }}" method="GET" class="row g-2 mt-3">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Cari judul atau nomor arsip...">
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
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Cari</button>
            <a href="{{ route('archives.public') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                    <th>Tanggal</th>
                    <th>Pengunggah</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark">{{ $doc->title }}</div>
                            <small class="text-muted"><code>{{ $doc->archive_number }}</code> • {{ $doc->formattedFileSize() }}</small>
                        </td>
                        <td>
                            <span class="badge text-white" style="background-color: {{ $doc->category?->color ?? '#1e3a8a' }}">
                                {{ $doc->category?->name ?? '-' }}
                            </span>
                        </td>
                        <td class="small">{{ $doc->classification?->code }} — {{ $doc->classification?->name }}</td>
                        <td class="small text-muted">{{ $doc->document_date->format('d M Y') }}</td>
                        <td class="small">{{ $doc->uploader?->name ?? '-' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                                <a href="{{ route('documents.download', $doc->id) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-download me-1"></i>Unduh
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada arsip publik yang cocok dengan pencarian Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $documents->links() }}</div>
</div>
@endsection
