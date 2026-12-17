@extends('layouts.app')

@section('title', 'Tambah Kategori — Sistem Arsip Digital')
@section('page-title', 'Tambah Kategori Arsip')
@section('page-subtitle', 'Tambahkan kategori dokumen baru')

@section('content')
<div class="card-corporate p-4" style="max-width: 680px;">
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Kode Kategori</label>
                <input type="text" name="code" value="{{ old('code') }}" class="form-control text-uppercase" placeholder="Misal: SK" required>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold small">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Misal: Surat Keputusan" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Warna Badge</label>
                <input type="color" name="color" value="{{ old('color', '#1e3a8a') }}" class="form-control form-control-color w-100">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Keterangan cakupan kategori...">{{ old('description') }}</textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-navy px-4"><i class="bi bi-save me-2"></i>Simpan</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
