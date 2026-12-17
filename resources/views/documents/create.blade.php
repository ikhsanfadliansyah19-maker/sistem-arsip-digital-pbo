@extends('layouts.app')

@section('title', 'Unggah Dokumen — Sistem Arsip Digital')
@section('page-title', 'Unggah Dokumen Baru')
@section('page-subtitle', 'Nomor arsip otomatis dibuat oleh ArchiveFile & disimpan di penyimpanan aman')

@section('content')
<div class="card-corporate p-4" style="max-width: 860px;">
    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="alert alert-info border-0 small mb-4">
            <i class="bi bi-magic me-2"></i>
            <strong>Nomor Arsip Otomatis:</strong> Sistem akan membuat nomor arsip unik (contoh: <code>ARS-PUB-SK-2026-0009</code>) serta menghitung tanggal jatuh tempo tinjau dan retensi secara otomatis.
        </div>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold small">Judul Dokumen</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Masukkan judul dokumen lengkap" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Tanggal Dokumen</label>
                <input type="date" name="document_date" value="{{ old('document_date', now()->toDateString()) }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Kategori Arsip</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->code }} — {{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Klasifikasi Arsip</label>
                <select name="classification_id" class="form-select" required>
                    <option value="">-- Pilih Klasifikasi --</option>
                    @foreach($classifications as $classification)
                        <option value="{{ $classification->id }}" @selected(old('classification_id') == $classification->id)>
                            {{ $classification->code }} — {{ $classification->name }} ({{ $classification->retention_years }} thn)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Jenis Arsip</label>
                <select name="archive_type" class="form-select" required>
                    <option value="public" @selected(old('archive_type') === 'public')>Arsip Publik (Terbuka)</option>
                    <option value="confidential" @selected(old('archive_type') === 'confidential')>Arsip Rahasia (Terbatas)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold small">Tanggal Tinjau Ulang (Opsional)</label>
                <input type="date" name="review_due_at" value="{{ old('review_due_at') }}" class="form-control">
                <small class="text-muted">Kosongkan untuk perhitungan otomatis berdasarkan retensi klasifikasi.</small>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Tanggal Kedaluwarsa (Opsional)</label>
                <input type="date" name="expires_at" value="{{ old('expires_at') }}" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold small">Deskripsi / Ringkasan Isi</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Deskripsi singkat isi dokumen...">{{ old('description') }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold small">Berkas Dokumen</label>
                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" required>
                <small class="text-muted">Format diizinkan: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, JPG, PNG (Maksimal 10 MB). File rahasia disimpan di direktori privat terproteksi.</small>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-navy px-4"><i class="bi bi-cloud-arrow-up-fill me-2"></i>Unggah &amp; Arsipkan</button>
            <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
