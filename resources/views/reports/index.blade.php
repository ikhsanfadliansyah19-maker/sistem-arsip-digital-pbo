@extends('layouts.app')

@section('title', 'Laporan Arsip — Sistem Arsip Digital')
@section('page-title', 'Laporan & Rekapitulasi Arsip')
@section('page-subtitle', 'Laporan jumlah dokumen, arsip publik/rahasia, kategori, klasifikasi, periode, cetak & ekspor PDF')

@section('content')
<div class="card-corporate p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reports.index') }}" class="btn btn-sm {{ empty($filters['archive_type']) ? 'btn-navy' : 'btn-outline-secondary' }}">
                Semua Dokumen
            </a>
            <a href="{{ route('reports.index', ['archive_type' => 'public']) }}" class="btn btn-sm {{ ($filters['archive_type'] ?? '') === 'public' ? 'btn-success' : 'btn-outline-success' }}">
                Laporan Arsip Publik
            </a>
            <a href="{{ route('reports.index', ['archive_type' => 'confidential']) }}" class="btn btn-sm {{ ($filters['archive_type'] ?? '') === 'confidential' ? 'btn-danger' : 'btn-outline-danger' }}">
                Laporan Arsip Rahasia
            </a>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reports.print', $filters) }}" target="_blank" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-printer-fill me-1"></i>Cetak Laporan
            </a>
            <a href="{{ route('reports.pdf', $filters) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Ekspor PDF
            </a>
            <a href="{{ route('reports.csv', $filters) }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i>Ekspor CSV
            </a>
        </div>
    </div>

    <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Jenis Arsip</label>
            <select name="archive_type" class="form-select">
                <option value="">Semua Jenis</option>
                <option value="public" @selected(($filters['archive_type'] ?? '') === 'public')>Arsip Publik</option>
                <option value="confidential" @selected(($filters['archive_type'] ?? '') === 'confidential')>Arsip Rahasia</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Kategori</label>
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Klasifikasi</label>
            <select name="classification_id" class="form-select">
                <option value="">Semua Klasifikasi</option>
                @foreach($classifications as $classification)
                    <option value="{{ $classification->id }}" @selected(($filters['classification_id'] ?? '') == $classification->id)>{{ $classification->code }} — {{ $classification->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Periode Dari</label>
            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Sampai</label>
            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control">
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-navy w-100" title="Terapkan"><i class="bi bi-funnel-fill"></i></button>
        </div>
    </form>
</div>

{{-- Ringkasan Statistik dari ArchiveReport --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small fw-semibold">Total Dokumen Sesuai Filter</div>
            <div class="fs-2 fw-bold text-dark mt-1">{{ $reportData['total_documents'] }}</div>
            <small class="text-muted">Diolah oleh domain class <code>ArchiveReport</code></small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small fw-semibold">Arsip Publik</div>
            <div class="fs-2 fw-bold text-success mt-1">{{ $reportData['public_documents'] }}</div>
            <small class="text-muted">Dokumen terbuka dalam laporan ini</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small fw-semibold">Arsip Rahasia</div>
            <div class="fs-2 fw-bold text-danger mt-1">{{ $reportData['confidential_documents'] }}</div>
            <small class="text-muted">Dokumen terbatas dalam laporan ini</small>
        </div>
    </div>
</div>

{{-- Breakdown Kategori & Klasifikasi --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card-corporate p-4 h-100">
            <h3 class="h6 fw-bold mb-3">Rekapitulasi Berdasarkan Kategori</h3>
            <ul class="list-group list-group-flush small">
                @forelse($reportData['by_category'] as $catName => $total)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <span>{{ $catName }}</span>
                        <span class="badge bg-primary rounded-pill">{{ $total }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Tidak ada data kategori.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-corporate p-4 h-100">
            <h3 class="h6 fw-bold mb-3">Rekapitulasi Berdasarkan Klasifikasi</h3>
            <ul class="list-group list-group-flush small">
                @forelse($reportData['by_classification'] as $clsName => $total)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <span>{{ $clsName }}</span>
                        <span class="badge bg-info text-dark rounded-pill">{{ $total }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Tidak ada data klasifikasi.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

{{-- Tabel Rincian Dokumen --}}
<div class="card-corporate p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="h6 fw-bold mb-0">{{ $reportData['title'] }}</h3>
            <small class="text-muted">Dibuat pada: {{ $reportData['generated_at'] }}</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-corporate table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor Arsip</th>
                    <th>Judul Dokumen</th>
                    <th>Kategori</th>
                    <th>Klasifikasi</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Pengunggah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reportData['documents'] as $doc)
                    <tr>
                        <td><code>{{ $doc->archive_number }}</code></td>
                        <td class="fw-semibold">{{ $doc->title }}</td>
                        <td>{{ $doc->category?->name ?? '-' }}</td>
                        <td>{{ $doc->classification?->code }} — {{ $doc->classification?->name }}</td>
                        <td>
                            <span class="badge {{ $doc->isConfidential() ? 'bg-danger' : 'bg-success' }}">
                                {{ $doc->isConfidential() ? 'Rahasia' : 'Publik' }}
                            </span>
                        </td>
                        <td class="small">{{ $doc->document_date->format('d M Y') }}</td>
                        <td class="small">{{ $doc->uploader?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada dokumen yang sesuai kriteria laporan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
