@extends('layouts.app')

@section('title', 'Detail Klasifikasi — Sistem Arsip Digital')
@section('page-title', 'Klasifikasi: ' . $classification->code . ' — ' . $classification->name)
@section('page-subtitle', 'Hubungan klasifikasi dengan dokumen arsip')

@section('content')
<div class="card-corporate p-4 mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <span class="badge bg-primary mb-2">{{ $classification->code }}</span>
            <span class="badge bg-info-subtle text-info border border-info-subtle mb-2">Retensi {{ $classification->retention_years }} Tahun</span>
            <h2 class="h4 fw-bold mb-1">{{ $classification->name }}</h2>
            <p class="text-muted mb-0">{{ $classification->description ?? 'Tidak ada deskripsi tambahan.' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('classifications.edit', $classification) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
            <a href="{{ route('classifications.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>
</div>

<div class="card-corporate p-4">
    <h3 class="h6 fw-bold mb-3">Dokumen dengan Klasifikasi Ini</h3>
    <div class="table-responsive">
        <table class="table table-corporate align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor Arsip</th>
                    <th>Judul Dokumen</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Pengunggah</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr>
                        <td><code>{{ $doc->archive_number }}</code></td>
                        <td class="fw-semibold">{{ $doc->title }}</td>
                        <td>{{ $doc->category?->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $doc->isConfidential() ? 'bg-danger' : 'bg-success' }}">
                                {{ $doc->isConfidential() ? 'Rahasia' : 'Publik' }}
                            </span>
                        </td>
                        <td>{{ $doc->uploader?->name ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('documents.show', $doc) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada dokumen dengan klasifikasi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $documents->links() }}</div>
</div>
@endsection
