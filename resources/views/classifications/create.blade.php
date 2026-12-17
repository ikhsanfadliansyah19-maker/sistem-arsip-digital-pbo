@extends('layouts.app')

@section('title', 'Tambah Klasifikasi — Sistem Arsip Digital')
@section('page-title', 'Tambah Klasifikasi Arsip')
@section('page-subtitle', 'Tentukan kode klasifikasi otomatis atau kustom beserta masa retensi')

@section('content')
<div class="card-corporate p-4" style="max-width: 720px;">
    <form action="{{ route('classifications.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold small">Kode Klasifikasi</label>
                <input type="text" name="code" value="{{ old('code', $suggestedCode) }}" class="form-control text-uppercase" placeholder="Kosongkan untuk otomatis">
                <small class="text-muted">Otomatis: {{ $suggestedCode }} (atau ubah sesuai kebutuhan)</small>
            </div>
            <div class="col-md-7">
                <label class="form-label fw-semibold small">Nama Klasifikasi</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Masa Retensi (Tahun)</label>
                <input type="number" name="retention_years" value="{{ old('retention_years', 5) }}" min="1" max="100" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Akses Default</label>
                <select name="default_access" class="form-select" required>
                    <option value="public" @selected(old('default_access') === 'public')>Publik</option>
                    <option value="confidential" @selected(old('default_access') === 'confidential')>Rahasia</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-navy px-4"><i class="bi bi-save me-2"></i>Simpan Klasifikasi</button>
            <a href="{{ route('classifications.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
