@extends('layouts.app')

@section('title', 'Edit Kategori — Sistem Arsip Digital')
@section('page-title', 'Edit Kategori Arsip')
@section('page-subtitle', 'Perbarui data kategori dokumen')

@section('content')
<div class="card-corporate p-4" style="max-width: 680px;">
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Kode Kategori</label>
                <input type="text" name="code" value="{{ old('code', $category->code) }}" class="form-control text-uppercase" required>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold small">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Warna Badge</label>
                <input type="color" name="color" value="{{ old('color', $category->color) }}" class="form-control form-control-color w-100">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-navy px-4"><i class="bi bi-save me-2"></i>Perbarui</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4">Kembali</a>
        </div>
    </form>
</div>
@endsection
