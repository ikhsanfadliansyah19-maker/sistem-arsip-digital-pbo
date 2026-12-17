@extends('layouts.app')

@section('title', 'Riwayat Arsip — Sistem Arsip Digital')
@section('page-title', 'Riwayat Arsip & Smart Tracker')
@section('page-subtitle', 'Catatan aktivitas dokumen: unggah, perbarui, hapus, unduh, dan perubahan klasifikasi')

@section('content')
<ul class="nav nav-pills mb-4 gap-2">
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('histories.index') }}">
            <i class="bi bi-clock-history me-1"></i>Riwayat Aktivitas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link bg-white border text-dark" href="{{ route('tracker.index') }}">
            <i class="bi bi-radar me-1 text-primary"></i>Smart Archive Tracker
        </a>
    </li>
</ul>

<div class="card-corporate p-4 mb-4">
    <form action="{{ route('histories.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Cari Dokumen / Nomor Arsip</label>
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Judul, nomor arsip, atau keterangan...">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Jenis Aktivitas</label>
            <select name="action" class="form-select">
                <option value="">Semua Aktivitas</option>
                <option value="created" @selected(($filters['action'] ?? '') === 'created')>Dibuat</option>
                <option value="updated" @selected(($filters['action'] ?? '') === 'updated')>Diperbarui</option>
                <option value="classified" @selected(($filters['action'] ?? '') === 'classified')>Klasifikasi Diubah</option>
                <option value="downloaded" @selected(($filters['action'] ?? '') === 'downloaded')>Diunduh</option>
                <option value="archived" @selected(($filters['action'] ?? '') === 'archived')>Diarsipkan</option>
                <option value="restored" @selected(($filters['action'] ?? '') === 'restored')>Diaktifkan</option>
                <option value="deleted" @selected(($filters['action'] ?? '') === 'deleted')>Dihapus</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-navy w-100"><i class="bi bi-funnel-fill me-1"></i>Filter</button>
            <a href="{{ route('histories.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<div class="card-corporate p-4">
    <div class="table-responsive">
        <table class="table table-corporate table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Dokumen</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                    <th class="text-end">Tracker</th>
                </tr>
            </thead>
            <tbody>
                @forelse($histories as $history)
                    @php
                        $actionMap = [
                            'created' => ['bg-success', 'Dibuat'],
                            'updated' => ['bg-primary', 'Diperbarui'],
                            'classified' => ['bg-info text-dark', 'Klasifikasi'],
                            'downloaded' => ['bg-secondary', 'Diunduh'],
                            'archived' => ['bg-dark', 'Diarsipkan'],
                            'restored' => ['bg-success-subtle text-success border border-success-subtle', 'Diaktifkan'],
                            'deleted' => ['bg-danger', 'Dihapus'],
                        ];
                        [$badge, $actionLabel] = $actionMap[$history->action] ?? ['bg-light text-dark', $history->action];
                    @endphp
                    <tr>
                        <td class="small text-muted text-nowrap">
                            <div>{{ $history->created_at->format('d M Y') }}</div>
                            <small>{{ $history->created_at->format('H:i:s') }}</small>
                        </td>
                        <td class="small fw-semibold">{{ $history->user?->name ?? 'Sistem' }}</td>
                        <td>
                            <div class="fw-semibold text-dark small">{{ $history->document_title }}</div>
                            <small class="text-muted"><code>{{ $history->archive_number ?? '-' }}</code></small>
                        </td>
                        <td><span class="badge {{ $badge }}">{{ $actionLabel }}</span></td>
                        <td class="small text-muted">{{ $history->description }}</td>
                        <td class="text-end">
                            @if($history->document && ! $history->document->trashed())
                                <a href="{{ route('tracker.index', ['document_id' => $history->document->id]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-radar me-1"></i>Lacak
                                </a>
                            @else
                                <span class="badge bg-light text-muted border">Terhapus</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada catatan riwayat arsip.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $histories->links() }}</div>
</div>
@endsection
