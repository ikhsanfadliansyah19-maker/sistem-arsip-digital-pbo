@extends('layouts.app')

@section('title', 'Edit Pengguna — Sistem Arsip Digital')
@section('page-title', 'Edit Pengguna')
@section('page-subtitle', 'Perbarui informasi dan hak akses akun')

@section('content')
<div class="card-corporate p-4" style="max-width: 720px;">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Role Akses</label>
                <select name="role" class="form-select" required>
                    <option value="user" @selected(old('role', $user->role) === 'user')>User (Pengguna Standar)</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (Administrator)</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Unit / Bagian</label>
                <input type="text" name="department" value="{{ old('department', $user->department) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Password Baru (Opsional)</label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $user->is_active))>
                    <label class="form-check-label" for="is_active">Akun Aktif</label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-navy px-4">
                <i class="bi bi-save me-2"></i>Simpan Perubahan
            </button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-4">Kembali</a>
        </div>
    </form>
</div>
@endsection
