@extends('layouts.app')

@section('title', 'Tambah Pengguna — Sistem Arsip Digital')
@section('page-title', 'Tambah Pengguna')
@section('page-subtitle', 'Buat akun baru untuk Administrator atau Pengguna')

@section('content')
<div class="card-corporate p-4" style="max-width: 720px;">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Role Akses</label>
                <select name="role" class="form-select" required>
                    <option value="user" @selected(old('role') === 'user')>User (Pengguna Standar)</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin (Administrator)</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Unit / Bagian</label>
                <input type="text" name="department" value="{{ old('department') }}" class="form-control" placeholder="Contoh: Administrasi Umum">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" checked>
                    <label class="form-check-label" for="is_active">Aktifkan akun pengguna ini</label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-navy px-4">
                <i class="bi bi-save me-2"></i>Simpan Pengguna
            </button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
