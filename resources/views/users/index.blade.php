@extends('layouts.app')

@section('title', 'Manajemen Pengguna — Sistem Arsip Digital')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun Administrator dan Pengguna Sistem Arsip')

@section('content')
<div class="card-corporate p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="{{ route('users.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control" style="width: 240px;" placeholder="Cari nama, email, unit...">
            <select name="role" class="form-select" style="width: 160px;">
                <option value="">Semua Role</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="user" @selected($role === 'user')>User</option>
            </select>
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-search me-1"></i>Filter
            </button>
            @if($search !== '' || $role !== '')
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('users.create') }}" class="btn btn-navy px-3 py-2">
            <i class="bi bi-person-plus-fill me-2"></i>Tambah Pengguna
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-corporate table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama &amp; Email</th>
                    <th>Unit / Bagian</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Dokumen</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $item)
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark">{{ $item->name }}</div>
                            <small class="text-muted">{{ $item->email }}</small>
                        </td>
                        <td>{{ $item->department ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $item->isAdmin() ? 'bg-primary' : 'bg-secondary' }}">
                                {{ strtoupper($item->role) }}
                            </span>
                        </td>
                        <td>
                            @if($item->is_active)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $item->uploaded_documents_count }} file</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('users.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @if(! auth()->user()->is($item))
                                    <form action="{{ route('users.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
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
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data pengguna yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>
@endsection
