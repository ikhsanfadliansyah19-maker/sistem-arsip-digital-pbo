<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Arsip Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/arsip.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card row g-0">
        <div class="col-lg-5 login-hero d-none d-lg-flex">
            <div>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="brand-icon">
                        <i class="bi bi-archive-fill"></i>
                    </span>
                    <div>
                        <h2 class="h5 fw-bold mb-0">Sistem Arsip Digital</h2>
                        <small class="text-white-50">Smart Archive Tracker</small>
                    </div>
                </div>

                <h3 class="fw-bold mb-3">Kelola Dokumen Organisasi Secara Aman &amp; Terstruktur</h3>
                <p class="text-white-50 small lh-lg">
                    Platform pengarsipan berbasis Laravel dengan pemisahan Arsip Publik dan Arsip Rahasia,
                    klasifikasi retensi otomatis, serta pelacakan riwayat dokumen real-time.
                </p>
            </div>

            <div class="border-top border-white border-opacity-25 pt-3 small text-white-50">
                <div><i class="bi bi-person-check me-2 text-info"></i>Muhamad Ikhsan Fadliansyah</div>
                <div><i class="bi bi-mortarboard me-2 text-info"></i>NPM: 2025606601017 • Kelas A</div>
            </div>
        </div>

        <div class="col-lg-7 p-4 p-md-5 bg-white">
            <div class="mb-4">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-2">
                    <i class="bi bi-shield-check me-1"></i>Autentikasi Terproteksi
                </span>
                <h1 class="h3 fw-bold text-dark mb-1">Masuk ke Sistem Arsip</h1>
                <p class="text-muted small mb-0">Gunakan akun Admin atau Pengguna terdaftar untuk mengakses arsip.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success small rounded-3">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small rounded-3">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="needs-validation">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="nama@arsipdigital.test"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            required
                        >
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword" title="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-navy w-100 py-2.5 fs-6">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
                </button>
            </form>

            <div class="mt-4 p-3 rounded-3 bg-light border">
                <div class="small fw-bold text-dark mb-2">
                    <i class="bi bi-info-circle text-primary me-1"></i>Akun Demo (Klik untuk mengisi otomatis):
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary demo-fill" data-email="admin@arsipdigital.test" data-password="password">
                        <i class="bi bi-shield-fill-check me-1"></i>Admin Demo
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary demo-fill" data-email="user@arsipdigital.test" data-password="password">
                        <i class="bi bi-person-fill me-1"></i>User Demo (Siti)
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary demo-fill" data-email="budi@arsipdigital.test" data-password="password">
                        <i class="bi bi-person-fill me-1"></i>User Demo (Budi)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });

    document.querySelectorAll('.demo-fill').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('email').value = this.dataset.email;
            document.getElementById('password').value = this.dataset.password;
        });
    });
</script>
</body>
</html>
