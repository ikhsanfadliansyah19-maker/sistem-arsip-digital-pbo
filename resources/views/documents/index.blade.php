@extends('layouts.app')

@section('title', 'Data Dokumen — Sistem Arsip Digital')
@section('page-title', 'Data Dokumen Arsip')
@section('page-subtitle', 'Kelola, cari, saring, dan unduh dokumen arsip sesuai hak akses')

@section('content')
<div class="card-corporate p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Pencarian &amp; Filter Dokumen</h2>
            <small class="text-muted">Cari berdasarkan judul, nomor arsip, kategori, klasifikasi, jenis arsip, atau rentang tanggal</small>
        </div>
        <a href="{{ route('documents.create') }}" class="btn btn-navy px-3 py-2">
            <i class="bi bi-cloud-arrow-up-fill me-2"></i>Unggah Dokumen Baru
        </a>
    </div>

    <form action="{{ route('documents.index') }}" method="GET" class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Judul atau nomor arsip...">
        </div>
        <div class="col-md-2">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="classification_id" class="form-select">
                <option value="">Semua Klasifikasi</option>
                @foreach($classifications as $classification)
                    <option value="{{ $classification->id }}" @selected(($filters['classification_id'] ?? '') == $classification->id)>{{ $classification->code }} — {{ $classification->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="archive_type" class="form-select">
                <option value="">Semua Jenis</option>
                <option value="public" @selected(($filters['archive_type'] ?? '') === 'public')>Arsip Publik</option>
                <option value="confidential" @selected(($filters['archive_type'] ?? '') === 'confidential')>Arsip Rahasia</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                <option value="review_needed" @selected(($filters['status'] ?? '') === 'review_needed')>Perlu Tinjau</option>
                <option value="expired" @selected(($filters['status'] ?? '') === 'expired')>Kedaluwarsa</option>
                <option value="archived" @selected(($filters['status'] ?? '') === 'archived')>Diarsipkan</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control" title="Dari tanggal">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control" title="Sampai tanggal">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary px-3"><i class="bi bi-funnel-fill me-1"></i>Terapkan Filter</button>
            <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card-corporate p-4">
    <div class="table-responsive">
        <table class="table table-corporate table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor &amp; Judul Dokumen</th>
                    <th>Kategori &amp; Klasifikasi</th>
                    <th>Jenis Arsip</th>
                    <th>Status Tracker</th>
                    <th>Pengunggah</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark">{{ $doc->title }}</div>
                            <small class="text-muted">
                                <code>{{ $doc->archive_number }}</code>
                                • {{ $doc->document_date->format('d M Y') }}
                                • {{ $doc->formattedFileSize() }}
                            </small>
                        </td>
                        <td>
                            <span class="badge text-white" style="background-color: {{ $doc->category?->color ?? '#1e3a8a' }}">
                                {{ $doc->category?->name ?? '-' }}
                            </span>
                            <div class="small text-muted mt-1">{{ $doc->classification?->code }} — {{ $doc->classification?->name }}</div>
                        </td>
                        <td>
                            @if($doc->isConfidential())
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                    <i class="bi bi-shield-lock-fill me-1"></i>Rahasia
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-globe2 me-1"></i>Publik
                                </span>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusMap = [
                                    'active' => ['bg-success', 'Aktif'],
                                    'review_needed' => ['bg-warning text-dark', 'Perlu Tinjau'],
                                    'expired' => ['bg-danger', 'Kedaluwarsa'],
                                    'archived' => ['bg-secondary', 'Diarsipkan'],
                                ];
                                [$badge, $label] = $statusMap[$doc->status] ?? ['bg-primary', $doc->status];
                            @endphp
                            <span class="badge {{ $badge }}">{{ $label }}</span>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $doc->uploader?->name ?? '-' }}</div>
                            <small class="text-muted">Update: {{ $doc->updater?->name ?? $doc->uploader?->name ?? '-' }}</small>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-sm btn-outline-secondary" title="Detail & Tracker">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('documents.download', $doc->id) }}" class="btn btn-sm btn-outline-success" title="Unduh">
                                    <i class="bi bi-download"></i>
                                </a>
                                @if(auth()->user()->isAdmin() || (int) $doc->uploaded_by === (int) auth()->id())
                                    <a href="{{ route('documents.edit', $doc->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus dokumen arsip ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada dokumen arsip yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $documents->links() }}</div>
</div>
@endsection
