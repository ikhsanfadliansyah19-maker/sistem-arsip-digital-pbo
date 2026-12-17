@extends('layouts.app')

@section('title', 'Kategori Arsip — Sistem Arsip Digital')
@section('page-title', 'Kategori Arsip')
@section('page-subtitle', 'Kelola pengelompokan jenis dokumen arsip')

@section('content')
<div class="card-corporate p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="{{ route('categories.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control" style="width: 240px;" placeholder="Cari nama atau kode...">
            <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search me-1"></i>Cari</button>
            @if($search !== '')
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('categories.create') }}" class="btn btn-navy px-3 py-2">
            <i class="bi bi-plus-circle-fill me-2"></i>Tambah Kategori
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-corporate table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Dokumen</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>
                            <span class="badge text-white px-3 py-2" style="background-color: {{ $category->color }}">
                                {{ $category->code }}
                            </span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $category->name }}</td>
                        <td class="text-muted small">{{ Str::limit($category->description ?? '-', 70) }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $category->documents_count }} dokumen</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada kategori arsip.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $categories->links() }}</div>
</div>
@endsection
