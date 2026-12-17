@extends('layouts.app')

@section('title', 'Smart Archive Tracker — Sistem Arsip Digital')
@section('page-title', 'Smart Archive Tracker')
@section('page-subtitle', 'Pelacakan kode arsip otomatis, status retensi, notifikasi tinjau ulang, dan timeline dokumen')

@section('content')
<ul class="nav nav-pills mb-4 gap-2">
    <li class="nav-item">
        <a class="nav-link bg-white border text-dark" href="{{ route('histories.index') }}">
            <i class="bi bi-clock-history me-1"></i>Riwayat Aktivitas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('tracker.index') }}">
            <i class="bi bi-radar me-1"></i>Smart Archive Tracker
        </a>
    </li>
</ul>

{{-- Ringkasan Status Tracker --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="text-muted small fw-semibold">Terpantau Tracker</div>
            <div class="fs-3 fw-bold text-dark mt-1">{{ $summary['total'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="text-muted small fw-semibold">Status Aktif</div>
            <div class="fs-3 fw-bold text-success mt-1">{{ $summary['active'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card border-warning">
            <div class="text-muted small fw-semibold">Perlu Tinjau Ulang</div>
            <div class="fs-3 fw-bold text-warning mt-1">{{ $summary['review_needed'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card border-danger">
            <div class="text-muted small fw-semibold">Kedaluwarsa</div>
            <div class="fs-3 fw-bold text-danger mt-1">{{ $summary['expired'] }}</div>
        </div>
    </div>
</div>

{{-- Notifikasi Dokumen Mendekati Kedaluwarsa / Perlu Ditinjau --}}
@if($attentionDocs->isNotEmpty())
<div class="card-corporate p-4 mb-4 border-start border-4 border-warning">
    <h2 class="h6 fw-bold mb-3"><i class="bi bi-bell-fill text-warning me-2"></i>Notifikasi Tinjau Ulang &amp; Kedaluwarsa</h2>
    <div class="row g-3">
        @foreach($attentionDocs as $alertDoc)
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center gap-3">
                    <div class="min-w-0">
                        <div class="fw-semibold text-dark text-truncate">{{ $alertDoc->title }}</div>
                        <small class="text-muted d-block">
                            <code>{{ $alertDoc->archive_number }}</code>
                            • Tinjau: {{ $alertDoc->review_due_at?->format('d M Y') ?? '-' }}
                            • Exp: {{ $alertDoc->expires_at?->format('d M Y') ?? '-' }}
                        </small>
                        <small class="text-primary">Pengubah terakhir: {{ $alertDoc->updater?->name ?? $alertDoc->uploader?->name ?? '-' }}</small>
                    </div>
                    <div class="d-flex flex-column gap-1 flex-shrink-0">
                        @if(auth()->user()->isAdmin() || (int) $alertDoc->uploaded_by === (int) auth()->id())
                            <form action="{{ route('tracker.review', $alertDoc->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning fw-semibold">
                                    <i class="bi bi-check2-circle me-1"></i>Tandai Ditinjau
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('tracker.index', ['document_id' => $alertDoc->id]) }}" class="btn btn-sm btn-outline-primary">Timeline</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-corporate p-4 h-100">
            <h3 class="h6 fw-bold mb-3">Status &amp; Pengubah Terakhir Dokumen</h3>
            <div class="table-responsive">
                <table class="table table-corporate table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode &amp; Dokumen</th>
                            <th>Status</th>
                            <th>Pengubah Terakhir</th>
                            <th class="text-end">Timeline</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trackedRows as $row)
                            @php
                                $doc = $row['document'];
                                $tracker = $row['tracker'];
                            @endphp
                            <tr class="{{ $selectedDocument && $selectedDocument->id === $doc->id ? 'table-primary' : '' }}">
                                <td>
                                    <div class="fw-semibold small text-dark">{{ $doc->title }}</div>
                                    <small class="text-muted"><code>{{ $tracker['archive_code'] }}</code> • {{ $tracker['access_level'] }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $tracker['badge_class'] }}">{{ $tracker['status_label'] }}</span>
                                </td>
                                <td class="small">
                                    <div class="fw-semibold">{{ $tracker['last_updated_by'] }}</div>
                                    <small class="text-muted">{{ $doc->updated_at->diffForHumans() }}</small>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('tracker.index', ['document_id' => $doc->id]) }}" class="btn btn-sm btn-outline-primary">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada dokumen untuk dilacak.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-corporate p-4 h-100">
            <h3 class="h6 fw-bold mb-3"><i class="bi bi-signpost-split-fill text-primary me-2"></i>Timeline Perjalanan Dokumen</h3>

            @if($selectedDocument)
                <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <code class="fw-bold">{{ $selectedDocument->archive_number }}</code>
                            <div class="fw-bold text-dark mt-1">{{ $selectedDocument->title }}</div>
                            <small class="text-muted">
                                Terakhir diubah oleh: <strong>{{ $selectedDocument->updater?->name ?? $selectedDocument->uploader?->name ?? '-' }}</strong>
                            </small>
                        </div>
                        <a href="{{ route('documents.show', $selectedDocument->id) }}" class="btn btn-sm btn-outline-primary">Buka</a>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse($selectedDocument->histories as $item)
                        <div class="d-flex gap-3 pb-3 border-bottom">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <span class="badge bg-secondary-subtle text-dark text-uppercase">{{ $item->action }}</span>
                                    <small class="text-muted">{{ $item->created_at->format('d M Y H:i') }}</small>
                                </div>
                                <div class="small text-dark mt-1">{{ $item->description }}</div>
                                <small class="text-primary">Oleh: {{ $item->user?->name ?? 'Sistem' }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada timeline untuk dokumen ini.</p>
                    @endforelse
                </div>
            @else
                <p class="text-muted small mb-0">Pilih dokumen di sebelah kiri untuk melihat timeline perjalanannya.</p>
            @endif
        </div>
    </div>
</div>
@endsection
