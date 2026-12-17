# Sistem Arsip Digital (Smart Archive Tracker)

Aplikasi web manajemen pengarsipan dokumen perusahaan berbasis **Laravel** dan **MySQL** yang dibangun dengan pendekatan **Pemrograman Berorientasi Objek (PBO)** secara nyata melalui custom class pada layer Domain, Service, Interface, Trait, dan Custom Exception.

---

## 1. Nama Aplikasi
**Sistem Arsip Digital** (*Enterprise Digital Archive Management & Smart Archive Tracker*)

## 2. Deskripsi Aplikasi
**Sistem Arsip Digital** adalah aplikasi berbasis website untuk membantu pengelolaan dokumen organisasi secara digital, terstruktur, dan aman. Pengguna dapat mengunggah, mengelompokkan berdasarkan kategori, mengklasifikasikan dengan masa retensi, mencari dan menyaring dokumen, memantau timeline perubahan melalui **Smart Archive Tracker**, serta mencetak dan mengekspor laporan PDF/CSV.

Aplikasi memisahkan dua jenis arsip utama dengan perlakuan hak akses dan penyimpanan berbeda:
1. **Arsip Publik (`PublicArchive`)**: Dokumen terbuka yang dapat dicari, dilihat, dan diunduh oleh seluruh pengguna terautentikasi.
2. **Arsip Rahasia (`ConfidentialArchive`)**: Dokumen sensitif dengan penyimpanan privat (`storage/app/private/archives/confidential`) dan pembatasan akses ketat hanya untuk **Pemilik Dokumen** dan **Administrator**.

---

## 3. Identitas Mahasiswa
| Keterangan | Data |
|---|---|
| **Nama Mahasiswa** | Muhamad Ikhsan Fadliansyah |
| **NPM** | 2025606601017 |
| **Kelas** | A |
| **Tema Project** | Nomor 15 – Sistem Arsip Digital |
| **Repository GitHub** | `pbo-laravel-15-arsip` |

---

## 4. Teknologi dan Versi yang Digunakan
- **PHP**: `8.4.27`
- **Laravel Framework**: `13.48.0` (`laravel/laravel v13.11.0`)
- **Database**: MySQL / MariaDB `10.11.16` (XAMPP)
- **Composer**: `2.11.2`
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap `5.3.3`, Bootstrap Icons `1.11.3`, Chart.js `4.4.3`, Blade Template
- **ORM**: Eloquent ORM
- **PDF Generator**: `barryvdh/laravel-dompdf` (`v3.1.2`)
- **Testing**: PHPUnit `12.5.50`
- **Developer Tools**: Laravel Boost (`v2.11.1`), Laravel Pint (`v1.33.0`)

---

## 5. Fitur Aplikasi
1. **Autentikasi & Role-Based Access Control (RBAC)**:
   - Login, Logout, validasi input, hashing password (`Bcrypt`), session authentication, dan status aktif akun (`is_active`).
   - Middleware `EnsureUserHasRole` (`role:admin`) yang membedakan hak akses **Admin** dan **User**.
2. **Dashboard Eksekutif Dinamis**:
   - 6 kartu statistik real-time langsung dari MySQL (Total Dokumen, Arsip Publik, Arsip Rahasia, Kategori, Klasifikasi, Pengguna).
   - Grafik Batang (Dokumen per Kategori) & Grafik Donat (Status Smart Archive Tracker) dengan Chart.js.
   - Daftar dokumen terbaru, aktivitas terbaru (terisolasi sesuai hak akses), dan peringatan retensi dokumen.
3. **Manajemen Dokumen**:
   - Upload aman (`PDF`, `DOC`, `DOCX`, `XLS`, `XLSX`, `PPT`, `PPTX`, `TXT`, `JPG`, `PNG` maks. 10 MB) ke disk privat `local`.
   - Nomor arsip otomatis (`ARS-PUB-...` / `ARS-RHS-...`), edit, re-klasifikasi, soft delete, detail, dan unduh terproteksi.
4. **Arsip Publik & Arsip Rahasia**:
   - Halaman khusus Arsip Publik (`/archives/public`) dan Arsip Rahasia (`/archives/confidential`).
   - Aksi `archive()` dan `restore()` melalui kontrak `ArchivableInterface`.
5. **Kategori Arsip & Klasifikasi Arsip (Admin)**:
   - CRUD Kategori lengkap dengan halaman detail dokumen terkait.
   - CRUD Klasifikasi dengan kode otomatis (`KLS-XXX`) atau kustom oleh Admin, masa retensi (tahun), dan proteksi hapus bila masih dipakai dokumen.
6. **Riwayat Arsip & Fitur Unik *Smart Archive Tracker***:
   - Mencatat setiap aktivitas (`created`, `updated`, `classified`, `downloaded`, `archived`, `restored`, `deleted`).
   - Pelacakan kode arsip otomatis, status siklus hidup (`Aktif`, `Perlu Tinjau Ulang`, `Kedaluwarsa`, `Diarsipkan`), notifikasi tinjau ulang, tombol **Tandai Ditinjau**, timeline perjalanan dokumen, dan informasi **pengubah terakhir**.
7. **Pencarian, Filter & Pagination**:
   - Pencarian judul/nomor arsip, filter kategori, klasifikasi, jenis arsip, status, dan rentang tanggal dengan pagination Bootstrap 5.
8. **Laporan & Ekspor (Admin)**:
   - Laporan keseluruhan, Arsip Publik, Arsip Rahasia, per Kategori, per Klasifikasi, dan per Periode.
   - Fitur **Cetak Laporan**, **Ekspor PDF** (DomPDF), dan **Ekspor CSV**.
9. **Manajemen Pengguna (Admin)**:
   - Tambah, edit, aktif/nonaktifkan, dan hapus pengguna dengan proteksi agar akun aktif sendiri atau pemilik dokumen tidak terhapus sembarangan.

---

## 6. Struktur Folder
```text
app/
├── Domain/
│   └── Archives/
│       ├── ArchiveFile.php
│       ├── PublicArchive.php
│       ├── ConfidentialArchive.php
│       ├── ArchiveManager.php
│       └── ArchiveReport.php
├── Exceptions/
│   ├── ArchiveNotFoundException.php
│   ├── UnauthorizedArchiveAccessException.php
│   └── InvalidArchiveFileException.php
├── Http/
│   ├── Controllers/
│   │   ├── Auth/AuthController.php
│   │   ├── ArchiveController.php
│   │   ├── ArchiveHistoryController.php
│   │   ├── CategoryController.php
│   │   ├── ClassificationController.php
│   │   ├── DashboardController.php
│   │   ├── DocumentController.php
│   │   ├── ReportController.php
│   │   └── UserController.php
│   └── Middleware/
│       └── EnsureUserHasRole.php
├── Interfaces/
│   └── ArchivableInterface.php
├── Models/
│   ├── ArchiveHistory.php
│   ├── Category.php
│   ├── Classification.php
│   ├── Document.php
│   └── User.php
├── Services/
│   ├── ArchiveReportService.php
│   ├── ArchiveService.php
│   ├── ArchiveTrackerService.php
│   ├── DashboardService.php
│   └── DocumentService.php
└── Traits/
    └── ArchiveLoggerTrait.php
database/
├── factories/
├── migrations/
└── seeders/
resources/
└── views/
    ├── archives/
    ├── auth/
    ├── categories/
    ├── classifications/
    ├── dashboard/
    ├── documents/
    ├── errors/
    ├── histories/
    ├── layouts/
    ├── reports/
    └── users/
tests/
├── Feature/
└── Unit/
```

---

## 7. Pemetaan 14 Materi PBO

| Materi | Konsep PBO | Implementasi Nyata pada Aplikasi |
|---|---|---|
| **1–2** | Class & Object | Pembuatan custom class `ArchiveFile`, `PublicArchive`, `ConfidentialArchive`, `ArchiveManager`, dan `ArchiveReport` yang diinstansiasi saat upload, akses, tracking, dan pelaporan. |
| **3** | Property & Method | Properti (`$document`, `$archiveCode`, `$status`, `$allowedExtensions`, `$maxBytes`) dan method (`uploadDocument()`, `classifyDocument()`, `generateArchiveCode()`, `getArchiveStatus()`). |
| **4** | Constructor & Destructor | `__construct()` pada `ArchiveFile` & `ArchiveReport` untuk inisialisasi objek, dependency injection `__construct()` pada Service & Controller, serta `__destruct()` pada `ArchiveFile` untuk membersihkan buffer sementara objek. |
| **5** | Encapsulation | Penggunaan modifier `private` dan `protected` pada `ArchiveFile`, `ArchiveManager`, dan `ArchiveReport` disertai getter/setter (`getArchiveCode()`, `getStatus()`, `setStatus()`, `getDocument()`). |
| **6** | Inheritance | `PublicArchive extends ArchiveFile` dan `ConfidentialArchive extends ArchiveFile`. |
| **7** | Polymorphism | Method overriding `getAccessLevel()`, `canBeAccessedBy()`, `getStorageDirectory()`, dan `getSecurityLabel()` dengan hasil berbeda antara `PublicArchive` (`"Public"`) dan `ConfidentialArchive` (`"Restricted"`). |
| **8** | Abstraction | `ArchiveFile` dideklarasikan sebagai `abstract class` dengan 4 `abstract method` wajib sehingga tidak dapat dibuat objeknya secara langsung. |
| **9** | Interface | `ArchivableInterface` mendefinisikan kontrak `archive()`, `restore()`, `getArchiveCode()`, dan `getAccessLevel()` yang diimplementasikan oleh hierarki `ArchiveFile`. |
| **10** | Static, Final & Trait | `ArchiveFile::generateArchiveCode()` (`static`), `final class ConfidentialArchive`, `final public function getStorageDisk()`, dan `ArchiveLoggerTrait` untuk logging histori otomatis. |
| **11** | Exception Handling | Custom exception `ArchiveNotFoundException`, `UnauthorizedArchiveAccessException`, dan `InvalidArchiveFileException` yang ditangkap dengan blok `try-catch` pada Controller. |
| **12** | Relasi Objek & Database | Integrasi custom class `ArchiveManager`/`ArchiveFile` dengan 5 model Eloquent (`User`, `Document`, `Category`, `Classification`, `ArchiveHistory`) dan relasi `hasMany()` / `belongsTo()`. |
| **13** | MVC & Service Layer | Pemisahan tegas antara Route, Controller, Service (`DocumentService`, `ArchiveService`, `ArchiveTrackerService`, `ArchiveReportService`, `DashboardService`), Domain Class, Model, dan Blade View. |
| **14** | Testing & Publikasi | Pengujian Unit Test dan Feature Test memakai PHPUnit (`32 tests`, `190 assertions`) serta persiapan dokumentasi & repository GitHub. |

---

## 8. Nama Class dan Lokasi File Masing-Masing

| Nama Class / Interface / Trait | Lokasi File |
|---|---|
| `ArchivableInterface` | `app/Interfaces/ArchivableInterface.php` |
| `ArchiveLoggerTrait` | `app/Traits/ArchiveLoggerTrait.php` |
| `ArchiveFile` *(abstract)* | `app/Domain/Archives/ArchiveFile.php` |
| `PublicArchive` | `app/Domain/Archives/PublicArchive.php` |
| `ConfidentialArchive` *(final)* | `app/Domain/Archives/ConfidentialArchive.php` |
| `ArchiveManager` | `app/Domain/Archives/ArchiveManager.php` |
| `ArchiveReport` | `app/Domain/Archives/ArchiveReport.php` |
| `ArchiveNotFoundException` | `app/Exceptions/ArchiveNotFoundException.php` |
| `UnauthorizedArchiveAccessException` | `app/Exceptions/UnauthorizedArchiveAccessException.php` |
| `InvalidArchiveFileException` | `app/Exceptions/InvalidArchiveFileException.php` |
| `DocumentService` | `app/Services/DocumentService.php` |
| `ArchiveService` | `app/Services/ArchiveService.php` |
| `ArchiveTrackerService` | `app/Services/ArchiveTrackerService.php` |
| `ArchiveReportService` | `app/Services/ArchiveReportService.php` |
| `DashboardService` | `app/Services/DashboardService.php` |
| `EnsureUserHasRole` | `app/Http/Middleware/EnsureUserHasRole.php` |
| `User`, `Category`, `Classification`, `Document`, `ArchiveHistory` | `app/Models/` |

---

## 9. Penjelasan Konsep OOP Utama

### Inheritance (Pewarisan)
`ArchiveFile` bertindak sebagai *parent class* yang menyimpan atribut dan perilaku dasar arsip (`$document`, `$archiveCode`, `$status`, `archive()`, `restore()`, `getStorageDisk()`). Class `PublicArchive` dan `ConfidentialArchive` mewarisi seluruh kemampuan tersebut melalui `extends ArchiveFile` tanpa menulis ulang kode dasar.

### Polymorphism (Polimorfisme)
Melalui method overriding, objek `PublicArchive` dan `ConfidentialArchive` merespons pemanggilan method yang sama dengan perilaku berbeda:
- `PublicArchive::getAccessLevel()` mengembalikan `"Public"` dan `canBeAccessedBy()` mengizinkan seluruh user aktif.
- `ConfidentialArchive::getAccessLevel()` mengembalikan `"Restricted"` dan `canBeAccessedBy()` hanya mengembalikan `true` jika user adalah **Admin** atau **pemilik dokumen** (`uploaded_by`).

### Abstraction (Abstraksi)
`ArchiveFile` dideklarasikan sebagai `abstract class` sehingga tidak dapat diinstansiasi langsung dengan `new ArchiveFile(...)`. Class ini mendefinisikan abstract method `getAccessLevel()`, `canBeAccessedBy(User $user)`, `getStorageDirectory()`, dan `getSecurityLabel()` yang wajib diimplementasikan oleh setiap child class.

### Interface
`ArchivableInterface` menetapkan kontrak standar bagi entitas yang dapat diarsipkan: `archive()`, `restore()`, `getArchiveCode()`, dan `getAccessLevel()`. Service layer (`ArchiveService`) dapat memanggil method tersebut secara konsisten melalui kontrak interface.

### Exception Handling
Kesalahan proses bisnis ditangani secara eksplisit dengan 3 Custom Exception:
- `ArchiveNotFoundException` (`404`): dilempar saat ID dokumen atau file fisik tidak ditemukan.
- `UnauthorizedArchiveAccessException` (`403`): dilempar saat pengguna mencoba membuka, mengunduh, mengedit, atau menghapus arsip rahasia tanpa izin.
- `InvalidArchiveFileException` (`422`): dilempar saat ekstensi file atau ukuran unggahan tidak memenuhi syarat.

Controller membungkus pemanggilan Service dengan blok `try-catch` untuk mengembalikan halaman error yang jelas atau pesan validasi ramah pengguna.

---

## 10. Instalasi Project dari Awal
1. Clone repository atau masuk ke folder project:
   ```bash
   git clone https://github.com/<username-anda>/pbo-laravel-15-arsip.git
   cd pbo-laravel-15-arsip
   ```
2. Install dependency PHP melalui Composer:
   ```bash
   composer install
   ```
3. Salin file environment dan buat application key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

## 11. Konfigurasi Database
Pastikan service **MySQL** di XAMPP aktif, buat database `arsip_digital`, lalu sesuaikan file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arsip_digital
DB_USERNAME=root
DB_PASSWORD=
```

## 12. Cara Menjalankan Migration, Seeder & Aplikasi
```bash
php artisan migrate:fresh --seed
php artisan serve
```
Buka browser pada `http://127.0.0.1:8000`.

Untuk menjalankan seluruh pengujian PHPUnit:
```bash
php vendor/bin/phpunit
```

---

## 13. Akun Demo Admin dan User

| Role | Nama | Email | Password |
|---|---|---|---|
| **Admin** | Muhamad Ikhsan Fadliansyah | `admin@arsipdigital.test` | `password` |
| **User 1** | Siti Rahmawati | `user@arsipdigital.test` | `password` |
| **User 2** | Budi Santoso | `budi@arsipdigital.test` | `password` |

---

## 14. Screenshot Aplikasi
Simpan tangkapan layar aplikasi pada folder `docs/screenshots/` dengan penamaan berikut agar tampil otomatis di README:
- `docs/screenshots/01-login.png` — Halaman Login
- `docs/screenshots/02-dashboard.png` — Dashboard Statistik & Grafik
- `docs/screenshots/03-dokumen.png` — Manajemen Data Dokumen & Filter
- `docs/screenshots/04-smart-tracker.png` — Smart Archive Tracker & Timeline
- `docs/screenshots/05-laporan.png` — Laporan & Ekspor PDF

---

## 15. Link Repository & Video Demonstrasi
- **Link Repository GitHub**: `https://github.com/<username-anda>/pbo-laravel-15-arsip` *(akan diperbarui setelah konfirmasi push)*
- **Link Video Demonstrasi YouTube**: `[ISI LINK YOUTUBE DEMONSTRASI]`
#   t u g a s - p b o - s i s t e m - a r s i p - d i g i t a l  
 #   t u g a s - p b o - s i s t e m - a r s i p - d i g i t a l  
 #   p b o - l a r a v e l - s i s t e m - a r s i p - d i g i t a l  
 