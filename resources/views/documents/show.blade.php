@extends('layouts.app')

@section('title', 'Detail Dokumen — Sistem Arsip Digital')
@section('page-title', 'Detail Dokumen & Smart Archive Tracker')
@section('page-subtitle', $document->archive_number . ' — ' . $document->title)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-corporate p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge bg-dark"><code>{{ $document->archive_number }}</code></span>
                        <span class="badge {{ $document->isConfidential() ? 'bg-danger' : 'bg-success' }}">
                            <i class="bi {{ $document->isConfidential() ? 'bi-shield-lock-fill' : 'bi-globe2' }} me-1"></i>
                            {{ $archiveObject->getSecurityLabel() }}
                        </span>
                        <span class="badge bg-{{ $trackerStatus['badge_class'] }}">{{ $trackerStatus['status_label'] }}</span>
                    </div>
                    <h2 class="h4 fw-bold text-dark mb-1">{{ $document->title }}</h2>
                    <p class="text-muted mb-0">{{ $document->description ?: 'Tidak ada deskripsi tambahan untuk dokumen ini.' }}</p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('documents.download', $document->id) }}" class="btn btn-success px-3">
                        <i class="bi bi-download me-1"></i>Unduh Berkas
                    </a>
                    @if(auth()->user()->isAdmin() || (int) $document->uploaded_by === (int) auth()->id())
                        <a href="{{ route('documents.edit', $document->id) }}" class="btn btn-outline-primary px-3">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        @if($document->status !== 'archived')
                            <form action="{{ route('documents.archive', $document->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary px-3">
                                    <i class="bi bi-archive-fill me-1"></i>Arsipkan
                                </button>
                            </form>
                        @else
                            <form action="{{ route('documents.restore', $document->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-info px-3">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Aktifkan
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

            <hr>

            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="text-muted">Kategori Arsip</div>
                    <div class="fw-semibold">{{ $document->category?->name ?? '-' }} ({{ $document->category?->code }})</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Klasifikasi &amp; Retensi</div>
                    <div class="fw-semibold">{{ $document->classification?->code }} — {{ $document->classification?->name }} ({{ $document->classification?->retention_years }} tahun)</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Tanggal Dokumen</div>
                    <div class="fw-semibold">{{ $document->document_date->format('d F Y') }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Nama Berkas &amp; Ukuran</div>
                    <div class="fw-semibold">{{ $document->original_filename }} ({{ $document->formattedFileSize() }})</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Diunggah Oleh</div>
                    <div class="fw-semibold">{{ $document->uploader?->name ?? '-' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Terakhir Diubah Oleh</div>
                    <div class="fw-semibold">{{ $trackerStatus['last_updated_by'] }} ({{ $document->updated_at->diffForHumans() }})</div>
                </div>
            </div>
        </div>

        {{-- Timeline Riwayat Dokumen --}}
        <div class="card-corporate p-4">
            <h3 class="h6 fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Timeline Perjalanan Dokumen</h3>
            <div class="d-flex flex-column gap-3">
                @forelse($document->histories as $history)
                    <div class="d-flex gap-3 pb-3 border-bottom">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                            <i class="bi bi-activity"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-light text-dark border text-uppercase">{{ $history->action }}</span>
                                <small class="text-muted">{{ $history->created_at->format('d M Y H:i') }}</small>
                            </div>
                            <div class="small text-dark mt-1">{{ $history->description }}</div>
                            <small class="text-primary">Pelaku: {{ $history->user?->name ?? 'Sistem' }}</small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada catatan timeline pada dokumen ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-corporate p-4 mb-4">
            <h3 class="h6 fw-bold mb-3"><i class="bi bi-radar text-primary me-2"></i>Smart Archive Tracker</h3>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Kode Arsip</span>
                    <code>{{ $trackerStatus['archive_code'] }}</code>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Level Akses OOP</span>
                    <strong>{{ $trackerStatus['access_level'] }}</strong>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Class Domain</span>
                    <code>{{ class_basename($archiveObject) }}</code>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Penyimpanan</span>
                    <code>{{ $archiveObject->getStorageDisk() }}</code>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Jatuh Tempo Tinjau</span>
                    <strong>{{ $trackerStatus['review_due_at'] ?? '-' }}</strong>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Kedaluwarsa</span>
                    <strong>{{ $trackerStatus['expires_at'] ?? '-' }}</strong>
                </li>
            </ul>

            @if($trackerStatus['needs_attention'])
                <div class="alert alert-warning small mt-3 mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Dokumen ini mendekati batas retensi atau perlu segera ditinjau ulang.
                </div>
            @endif
        </div>

        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Data Dokumen
        </a>
    </div>
</div>
@endsection
