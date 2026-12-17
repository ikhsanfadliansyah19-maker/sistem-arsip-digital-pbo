@extends('layouts.app')

@section('title', 'Detail Kategori — Sistem Arsip Digital')
@section('page-title', 'Detail Kategori: ' . $category->name)
@section('page-subtitle', 'Daftar dokumen yang terhubung ke kategori ' . $category->code)

@section('content')
<div class="card-corporate p-4 mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <span class="badge text-white px-3 py-2 mb-2" style="background-color: {{ $category->color }}">{{ $category->code }}</span>
            <h2 class="h4 fw-bold mb-1">{{ $category->name }}</h2>
            <p class="text-muted mb-0">{{ $category->description ?? 'Tidak ada deskripsi tambahan.' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>
</div>

<div class="card-corporate p-4">
    <h3 class="h6 fw-bold mb-3">Dokumen dalam Kategori Ini</h3>
    <div class="table-responsive">
        <table class="table table-corporate align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor Arsip</th>
                    <th>Judul Dokumen</th>
                    <th>Klasifikasi</th>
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
                        <td>{{ $doc->classification?->name ?? '-' }}</td>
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
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada dokumen pada kategori ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $documents->links() }}</div>
</div>
@endsection
