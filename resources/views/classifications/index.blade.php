@extends('layouts.app')

@section('title', 'Klasifikasi Arsip — Sistem Arsip Digital')
@section('page-title', 'Klasifikasi Arsip')
@section('page-subtitle', 'Atur kode klasifikasi, masa retensi, dan akses default dokumen')

@section('content')
<div class="card-corporate p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="{{ route('classifications.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control" style="width: 240px;" placeholder="Cari kode atau nama...">
            <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search me-1"></i>Cari</button>
            @if($search !== '')
                <a href="{{ route('classifications.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('classifications.create') }}" class="btn btn-navy px-3 py-2">
            <i class="bi bi-plus-circle-fill me-2"></i>Tambah Klasifikasi
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-corporate table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Klasifikasi</th>
                    <th>Masa Retensi</th>
                    <th>Akses Default</th>
                    <th>Dokumen</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classifications as $item)
                    <tr>
                        <td><code class="fw-bold">{{ $item->code }}</code></td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $item->name }}</div>
                            <small class="text-muted">{{ Str::limit($item->description ?? '-', 60) }}</small>
                        </td>
                        <td><span class="badge bg-info-subtle text-info border border-info-subtle">{{ $item->retention_years }} Tahun</span></td>
                        <td>
                            <span class="badge {{ $item->default_access === 'confidential' ? 'bg-danger' : 'bg-success' }}">
                                {{ $item->default_access === 'confidential' ? 'Rahasia' : 'Publik' }}
                            </span>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $item->documents_count }} dokumen</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('classifications.show', $item) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('classifications.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('classifications.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus klasifikasi ini?');">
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
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data klasifikasi arsip.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $classifications->links() }}</div>
</div>
@endsection
