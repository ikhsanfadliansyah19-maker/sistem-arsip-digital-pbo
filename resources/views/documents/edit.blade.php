@extends('layouts.app')

@section('title', 'Edit Dokumen — Sistem Arsip Digital')
@section('page-title', 'Edit Dokumen: ' . $document->archive_number)
@section('page-subtitle', 'Perbarui metadata, klasifikasi, atau ganti berkas dokumen')

@section('content')
<div class="card-corporate p-4" style="max-width: 860px;">
    <form action="{{ route('documents.update', $document->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Nomor Arsip</label>
                <input type="text" value="{{ $document->archive_number }}" class="form-control bg-light" readonly>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold small">Judul Dokumen</label>
                <input type="text" name="title" value="{{ old('title', $document->title) }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Tanggal Dokumen</label>
                <input type="date" name="document_date" value="{{ old('document_date', $document->document_date->toDateString()) }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Kategori Arsip</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $document->category_id) == $category->id)>{{ $category->code }} — {{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Klasifikasi Arsip</label>
                <select name="classification_id" class="form-select" required>
                    @foreach($classifications as $classification)
                        <option value="{{ $classification->id }}" @selected(old('classification_id', $document->classification_id) == $classification->id)>{{ $classification->code }} — {{ $classification->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Jenis Arsip</label>
                <select name="archive_type" class="form-select" required>
                    <option value="public" @selected(old('archive_type', $document->archive_type) === 'public')>Arsip Publik</option>
                    <option value="confidential" @selected(old('archive_type', $document->archive_type) === 'confidential')>Arsip Rahasia</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Status Smart Tracker</label>
                <select name="status" class="form-select" required>
                    <option value="active" @selected(old('status', $document->status) === 'active')>Aktif</option>
                    <option value="review_needed" @selected(old('status', $document->status) === 'review_needed')>Perlu Tinjau Ulang</option>
                    <option value="expired" @selected(old('status', $document->status) === 'expired')>Kedaluwarsa</option>
                    <option value="archived" @selected(old('status', $document->status) === 'archived')>Diarsipkan</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Tanggal Tinjau Ulang</label>
                <input type="date" name="review_due_at" value="{{ old('review_due_at', $document->review_due_at?->toDateString()) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Tanggal Kedaluwarsa</label>
                <input type="date" name="expires_at" value="{{ old('expires_at', $document->expires_at?->toDateString()) }}" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $document->description) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold small">Ganti Berkas Dokumen (Opsional)</label>
                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                <small class="text-muted">Berkas saat ini: <strong>{{ $document->original_filename }}</strong> ({{ $document->formattedFileSize() }}). Kosongkan jika tidak ingin mengganti berkas.</small>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-navy px-4"><i class="bi bi-save me-2"></i>Simpan Perubahan</button>
            <a href="{{ route('documents.show', $document->id) }}" class="btn btn-outline-secondary px-4">Kembali</a>
        </div>
    </form>
</div>
@endsection
