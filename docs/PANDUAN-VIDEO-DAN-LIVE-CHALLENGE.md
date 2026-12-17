# Panduan Video Demonstrasi YouTube & Persiapan Live Challenge Dosen

**Project**: Sistem Arsip Digital (`pbo-laravel-15-arsip`)  
**Nama Mahasiswa**: Muhamad Ikhsan Fadliansyah  
**NPM**: `2025606601017`  
**Kelas**: `A`  
**Tema Project**: Nomor 15 – Sistem Arsip Digital

---

## Bagian A — Naskah Siap Baca Video Demonstrasi YouTube (15–20 Menit)

Gunakan bahasa Indonesia yang santai, jelas, dan mudah dipahami saat merekam layar. Anda bisa membaca naskah di bawah ini sambil mempraktikkan langsung di browser dan VS Code.

---

### 1. `00:00 – 02:00` | Perkenalan diri, NIM/NPM, dan judul project
> **Tampilkan di layar**: Halaman Login (`http://127.0.0.1:8000/login`) lalu Dashboard.

**Naskah**:
> "Assalamu'alaikum warahmatullahi wabarakatuh, selamat pagi/siang/sore Bapak/Ibu Dosen dan teman-teman semua.
> Perkenalkan, nama saya **Muhamad Ikhsan Fadliansyah**, dengan **NPM 2025606601017**, dari **Kelas A**.
> Pada video kali ini, saya akan mempresentasikan tugas besar praktikum Pemrograman Berorientasi Objek (PBO) dengan tema project nomor 15, yaitu **Sistem Arsip Digital** berbasis **Laravel** dan **MySQL**.
> Aplikasi ini bukan hanya CRUD biasa, tetapi sudah menerapkan seluruh 14 materi PBO secara nyata di dalam alur bisnis aplikasi—mulai dari Class & Object, Inheritance, Polymorphism, Abstraction, Interface, Trait, Custom Exception, sampai Unit Test dan Feature Test."

---

### 2. `02:00 – 04:00` | Latar belakang masalah dan kebutuhan sistem
> **Tampilkan di layar**: Halaman Dashboard & menu Arsip Publik / Arsip Rahasia.

**Naskah**:
> "Latar belakang pembuatan Sistem Arsip Digital ini berangkat dari masalah yang sering terjadi di organisasi atau perusahaan. Banyak dokumen penting—seperti surat keputusan, kontrak vendor, maupun laporan keuangan—masih disimpan manual di folder komputer atau dikirim lewat chat. Akibatnya dokumen sering hilang, susah dicari, tidak memiliki penomoran yang seragam, dan dokumen rahasia bisa terbuka oleh orang yang tidak berhak.
> Karena itu, saya merancang **Sistem Arsip Digital** dengan dua jenis arsip utama:
> 1. **Arsip Publik (`PublicArchive`)**, yaitu dokumen yang terbuka bagi seluruh pegawai terautentikasi.
> 2. **Arsip Rahasia (`ConfidentialArchive`)**, yaitu dokumen sensitif yang file fisiknya disimpan di folder privat (`storage/app/private`) dan hanya bisa dibuka oleh pemilik dokumen atau Administrator.
> Selain itu, saya menambahkan fitur khusus bernama **Smart Archive Tracker** yang otomatis membuat nomor arsip, memantau status retensi atau kedaluwarsa dokumen, mencatat siapa pengubah terakhirnya, dan menampilkan timeline perjalanan dokumen."

---

### 3. `04:00 – 07:00` | Demonstrasi seluruh fitur website secara langsung (live demo)
> **Tampilkan di layar**: Browser (`http://127.0.0.1:8000`).

**Naskah & Langkah Demo**:
1. **Login Multi-Role (`04:00 – 04:45`)**:
   > "Pertama kita coba login sebagai **User biasa** terlebih dahulu memakai akun `user@arsipdigital.test` dengan password `password`."
   - Klik tombol **User Demo (Siti)** lalu klik **Masuk Sekarang**.
   > "Perhatikan di sidebar sebelah kiri: menu khusus Admin seperti Kategori, Klasifikasi, Laporan, dan Manajemen Pengguna tidak muncul. Dan jika User ini membuka menu **Arsip Rahasia**, dia hanya melihat dokumen miliknya sendiri, tidak bisa melihat arsip rahasia milik Budi atau Admin."
   - Logout, lalu login kembali sebagai **Admin** (`admin@arsipdigital.test` / `password`).
2. **Dashboard Dinamis (`04:45 – 05:15`)**:
   > "Sekarang kita masuk sebagai **Admin**. Di halaman Dashboard terdapat 6 kartu statistik yang semuanya dihitung langsung dari database MySQL: Total Dokumen, Arsip Publik, Arsip Rahasia, Kategori, Klasifikasi, dan Pengguna. Di bawahnya ada grafik batang jumlah dokumen per kategori, grafik donat status Smart Archive Tracker, serta kotak peringatan jika ada dokumen yang perlu ditinjau ulang atau sudah kedaluwarsa."
3. **CRUD Dokumen, Pencarian & Keamanan Download (`05:15 – 06:00`)**:
   > "Kita masuk ke menu **Data Dokumen**. Di sini kita bisa mencari dokumen berdasarkan judul atau nomor arsip, menyaring kategori, klasifikasi, jenis arsip, maupun rentang tanggal."
   - Klik **Unggah Dokumen Baru**, isi judul, pilih kategori & klasifikasi, pilih jenis arsip, unggah file PDF, lalu simpan.
   > "Begitu disimpan, nomor arsip otomatis langsung terbentuk—misalnya `ARS-PUB-SK-2026-...`—dan file tersimpan di `storage/app/private`, bukan di folder `public`. Saat kita klik **Unduh Berkas**, sistem memeriksa izin akses terlebih dahulu dan langsung mencatatnya ke riwayat."
4. **Arsip Publik, Arsip Rahasia & Smart Archive Tracker (`06:00 – 06:35`)**:
   > "Di halaman detail dokumen, ada tombol **Arsipkan** dan **Aktifkan** yang memanggil method interface `archive()` dan `restore()`. Lalu di menu **Riwayat Arsip** -> tab **Smart Archive Tracker**, kita bisa melihat timeline lengkap dokumen, siapa pengubah terakhirnya, serta klik **Tandai Ditinjau** untuk memperpanjang jadwal tinjau ulang."
5. **Laporan & Ekspor PDF (`06:35 – 07:00`)**:
   > "Terakhir di menu **Laporan**, Admin bisa menyaring laporan arsip publik, arsip rahasia, per kategori, per klasifikasi, atau per periode tanggal, lalu langsung klik **Cetak Laporan**, **Ekspor PDF** dengan DomPDF, atau **Ekspor CSV**."

---

### 4. `07:00 – 12:00` | Penjelasan penerapan 14 materi PBO dalam studi kasus
> **Tampilkan di layar**: VS Code, buka file satu per satu sambil dijelaskan pelan-pelan.

**Naskah**:
1. **Materi 1–2 (Class & Object)**:
   > "Di folder `app/Domain/Archives`, saya membuat 5 custom class buatan sendiri: `ArchiveFile`, `PublicArchive`, `ConfidentialArchive`, `ArchiveManager`, dan `ArchiveReport`. Objek dari class ini benar-benar diinstansiasi saat proses upload, pengecekan akses, pelacakan tracker, dan pembuatan laporan."
2. **Materi 3 (Property & Method)**:
   > "Setiap class memiliki property dan method bisnis, contohnya di `ArchiveManager.php` ada property `$allowedExtensions` dan `$maxBytes`, serta method `uploadDocument()`, `classifyDocument()`, dan `getArchiveStatus()`."
3. **Materi 4 (Constructor & Destructor)**:
   > "Di `ArchiveFile.php`, saya menggunakan `__construct()` untuk menginisialisasi objek arsip dari model `Document`, dan `__destruct()` untuk membersihkan buffer audit sementara ketika siklus objek selesai. Selain itu Controller juga memakai constructor injection untuk menerima Service."
4. **Materi 5 (Encapsulation)**:
   > "Property di `ArchiveFile.php` dan `ArchiveReport.php` dilindungi dengan `protected` dan `private`, seperti `$archiveCode` dan `$status`. Jadi data internal tidak bisa diubah sembarangan dari luar, melainkan harus lewat getter dan setter seperti `getArchiveCode()`, `getStatus()`, dan `setStatus()`."
5. **Materi 6 (Inheritance)**:
   > "`PublicArchive` dan `ConfidentialArchive` sama-sama menggunakan `extends ArchiveFile`, sehingga mewarisi properti dan method dasar dari parent class `ArchiveFile`."
6. **Materi 7 (Polymorphism)**:
   > "Kedua child class melakukan overriding pada method yang sama tetapi hasilnya berbeda. Contohnya `getAccessLevel()` di `PublicArchive` mengembalikan `'Public'`, sedangkan di `ConfidentialArchive` mengembalikan `'Restricted'`. Begitu juga `canBeAccessedBy($user)` yang aturannya berbeda."
7. **Materi 8 (Abstraction)**:
   > "`ArchiveFile` saya buat sebagai `abstract class` dan memiliki 4 `abstract method`, yaitu `getAccessLevel()`, `canBeAccessedBy()`, `getStorageDirectory()`, dan `getSecurityLabel()`. Karena `abstract`, `ArchiveFile` tidak bisa diinstansiasi langsung dengan `new ArchiveFile()`."
8. **Materi 9 (Interface)**:
   > "Di `app/Interfaces/ArchivableInterface.php`, saya membuat kontrak `archive()`, `restore()`, `getArchiveCode()`, dan `getAccessLevel()` yang diimplementasikan oleh hierarki `ArchiveFile`."
9. **Materi 10 (Static, Final, Trait)**:
   > "Untuk `static`, saya membuat `ArchiveFile::generateArchiveCode()` untuk menghasilkan nomor arsip otomatis tanpa membuat objek dulu. Untuk `final`, `ConfidentialArchive` ditandai `final class` dan `getStorageDisk()` ditandai `final` agar aturan keamanan dan lokasi penyimpanan privat tidak bisa diubah child class. Untuk `Trait`, saya membuat `ArchiveLoggerTrait` di `app/Traits/ArchiveLoggerTrait.php` untuk mencatat log aktivitas ke tabel `archive_histories`."
10. **Materi 11 (Exception Handling)**:
   > "Di folder `app/Exceptions/`, ada 3 custom exception: `ArchiveNotFoundException` (404), `UnauthorizedArchiveAccessException` (403), dan `InvalidArchiveFileException` (422). Semua ditangani dengan blok `try-catch` di `DocumentController` dan `ArchiveController`."
11. **Materi 12 (Relasi Objek & Database)**:
   > "Database memakai 5 tabel MySQL (`users`, `categories`, `classifications`, `documents`, `archive_histories`) dengan relasi `hasMany` dan `belongsTo` di masing-masing Model Eloquent, lalu diintegrasikan dengan custom class `ArchiveManager` dan `ArchiveFile`."
12. **Materi 13 (MVC & Service Layer)**:
   > "Logika bisnis tidak diletakkan di Controller. Alurnya rapi: `Route` -> `Controller` (validasi & response) -> `Service` (`DocumentService`, `ArchiveService`, `ArchiveTrackerService`, `ArchiveReportService`, `DashboardService`) -> `Domain Class` -> `Model` -> `View`."
13. **Materi 14 (Testing & Publikasi)**:
   > "Terakhir untuk testing, saya jalankan `php vendor/bin/phpunit` di terminal." *(Jalankan perintahnya di terminal)* "Terlihat seluruh **32 test dan 190 assertions** berjalan dan **PASSED** semua, mencakup unit test OOP, exception, autentikasi, role, CRUD, keamanan arsip rahasia, tracker, hingga ekspor PDF."

---

### 5. `12:00 – 16:00` | Bedah source code (menunjukkan class, inheritance, interface, exception, service, dll.)
> **Tampilkan di layar**: `DocumentController.php` -> `DocumentService.php` -> `ArchiveManager.php`.

**Naskah**:
> "Sekarang mari kita bedah alur kodenya secara nyata. Misalnya saat pengguna mengunggah dokumen:
> 1. Request dari form masuk ke `DocumentController::store()`, dilakukan validasi input Laravel, lalu Controller memanggil `$this->documentService->createDocument(...)` di dalam blok `try-catch`.
> 2. `DocumentService` menjalankan transaksi database (`DB::transaction`) dan memanggil `ArchiveManager::uploadDocument()`.
> 3. Di dalam `ArchiveManager`, file dicek lewat `validateUploadedFile()`—jika format tidak diizinkan, dilempar `InvalidArchiveFileException`. Kemudian nomor arsip dibuat oleh `ArchiveFile::generateArchiveCode()`, objek dibuat lewat `resolveArchiveObject()` (menghasilkan `PublicArchive` atau `ConfidentialArchive`), file disimpan di disk privat `local`, data disimpan ke tabel `documents`, dan terakhir `ArchiveLoggerTrait::logArchiveActivity()` mencatat riwayat ke `archive_histories`.
> Hal yang sama terjadi saat mengunduh dokumen rahasia: `DocumentService::downloadDocument()` memanggil `ArchiveManager::assertCanAccess()`. Jika user bukan pemilik dan bukan Admin, dilempar `UnauthorizedArchiveAccessException` sehingga muncul halaman `403 Akses Ditolak`."

---

### 6. `16:00 – 18:00` | Penjelasan struktur repository GitHub dan riwayat commit
> **Tampilkan di layar**: `README.md` dan repository GitHub `pbo-laravel-15-arsip` (atau terminal Git).

**Naskah**:
> "Untuk dokumentasi dan publikasi, project ini disiapkan pada repository `pbo-laravel-15-arsip`. Di file `README.md`, saya sudah melampirkan identitas mahasiswa, daftar teknologi, struktur folder, tabel pemetaan 14 materi PBO, penjelasan tiap konsep OOP, langkah instalasi, konfigurasi MySQL, akun demo, serta daftar screenshot. Commit juga disusun bertahap sesuai progres modul mulai dari setup database, autentikasi, dashboard, domain PBO, tracker & laporan, hingga testing dan dokumentasi."

---

### 7. `18:00 – 20:00` | Kesimpulan dan penutup
> **Tampilkan di layar**: Dashboard Sistem Arsip Digital.

**Naskah**:
> "Sebagai kesimpulan, Sistem Arsip Digital ini berhasil menggabungkan kebutuhan pengelolaan dokumen modern—pemisahan arsip publik dan rahasia, pencarian cepat, Smart Archive Tracker, dan laporan PDF—dengan penerapan nyata 14 materi Pemrograman Berorientasi Objek. Arsitektur Domain dan Service Layer membuat kode terstruktur, aman, tidak duplikatif, dan siap dikembangkan lebih lanjut.
> Terima kasih atas perhatian Bapak/Ibu Dosen dan teman-teman semua. Wassalamu'alaikum warahmatullahi wabarakatuh."

---

## Bagian B — Persiapan Live Challenge: Contoh Pertanyaan Dosen & Jawabannya

### 1. *Apa bedanya `abstract class ArchiveFile` dengan `interface ArchivableInterface` di project kamu?*
> **Jawaban**: `ArchivableInterface` hanya berisi kontrak nama method (`archive()`, `restore()`, `getArchiveCode()`, `getAccessLevel()`) tanpa implementasi maupun properti. Sedangkan `abstract class ArchiveFile` mengimplementasikan interface tersebut sekaligus menyediakan properti dasar (`$document`, `$archiveCode`, `$status`), constructor/destructor, serta method konkret (`archive()`, `restore()`, `getStorageDisk()`) yang diwariskan ke `PublicArchive` dan `ConfidentialArchive`.

### 2. *Di mana letak Polymorphism yang benar-benar berjalan di aplikasimu?*
> **Jawaban**: Pada `PublicArchive` dan `ConfidentialArchive` yang sama-sama mewarisi `ArchiveFile`. Saat `ArchiveManager::resolveArchiveObject($document)` dipanggil, sistem mengembalikan salah satu dari keduanya sebagai tipe `ArchiveFile`. Ketika method `getAccessLevel()`, `canBeAccessedBy($user)`, atau `getStorageDirectory()` dipanggil, hasilnya berbeda secara dinamis: `PublicArchive` mengembalikan `"Public"` dan mengizinkan semua user aktif, sedangkan `ConfidentialArchive` mengembalikan `"Restricted"` dan hanya mengizinkan Admin atau pengunggah dokumen itu sendiri.

### 3. *Kenapa `ConfidentialArchive` dibuat `final class`, dan `getStorageDisk()` dibuat `final`?*
> **Jawaban**: Keyword `final` pada `ConfidentialArchive` mencegah class lain mewarisinya lalu melonggarkan aturan keamanan `canBeAccessedBy()`. Sedangkan `final` pada `getStorageDisk()` memastikan seluruh child class wajib menyimpan berkas di disk privat `'local'` (`storage/app/private`), bukan ke folder `public/` yang bisa diakses langsung lewat URL.

### 4. *Mengapa logika bisnis tidak ditulis langsung di Controller?*
> **Jawaban**: Mengikuti konsep MVC dan Service Layer (Materi 13), Controller hanya bertugas memvalidasi request HTTP, memanggil Service (`DocumentService`, `ArchiveService`, `ArchiveTrackerService`, `ArchiveReportService`), menangkap custom exception dengan `try-catch`, dan mengembalikan View atau Redirect. Dengan begitu kode lebih bersih, mudah diuji di Unit Test, dan logika Domain OOP bisa dipakai ulang di banyak tempat.

### 5. *Bagaimana cara kerja Custom Exception saat user biasa mencoba membuka arsip rahasia orang lain?*
> **Jawaban**: Di `DocumentController::show()` atau `download()`, `DocumentService` memanggil `ArchiveManager::assertCanAccess($document, $user)`. Jika `$archive->canBeAccessedBy($user)` bernilai `false`, `ArchiveManager` melempar `UnauthorizedArchiveAccessException` (kode 403). Controller menangkapnya di blok `catch (UnauthorizedArchiveAccessException $e)` lalu memanggil `abort(403, $e->getMessage())` yang merender halaman error `resources/views/errors/403.blade.php`.

### 6. *Live Challenge Modifikasi Cepat — "Coba tambah format file baru atau ubah prefix nomor arsip!"*
- **Jika diminta ubah/tambah format file**: Buka `app/Domain/Archives/ArchiveManager.php` pada properti `private array $allowedExtensions`.
- **Jika diminta ubah format nomor arsip**: Buka `app/Domain/Archives/ArchiveFile.php` pada method `public static function generateArchiveCode()`.
- **Jika diminta tambah aksi logging baru**: Panggil `$this->logArchiveActivity(...)` dari `app/Traits/ArchiveLoggerTrait.php`.

---

## Bagian C — Panduan Inisialisasi Git & Commit Bertahap ke GitHub

*(Catatan: Saat ini `git` belum terdeteksi di PATH Windows Anda. Install **Git for Windows** terlebih dahulu dari `https://git-scm.com/download/win`, lalu buka ulang terminal di `c:\xampp\htdocs\laravel`.)*

Setelah Git terpasang, jalankan perintah berikut secara bertahap (menggunakan tanggal commit nyata saat Anda melakukan commit):

```powershell
git init
git branch -M main

# Commit 1: Inisialisasi Laravel, konfigurasi env, migration, model & seeder
git add composer.json composer.lock .env.example config/ database/ app/Models/
git commit -m "chore: setup laravel project, mysql schema, models, and seeders"

# Commit 2: Autentikasi, middleware role, layout navy & manajemen pengguna
git add bootstrap/app.php app/Http/Middleware/ app/Http/Controllers/Auth/ app/Http/Controllers/UserController.php public/css/ resources/views/layouts/ resources/views/auth/ resources/views/users/ resources/views/errors/
git commit -m "feat: implement session authentication, RBAC middleware, and user management"

# Commit 3: Dashboard dinamis & CRUD kategori, klasifikasi, dokumen
git add app/Services/DashboardService.php app/Http/Controllers/DashboardController.php app/Http/Controllers/CategoryController.php app/Http/Controllers/ClassificationController.php app/Http/Controllers/DocumentController.php resources/views/dashboard/ resources/views/categories/ resources/views/classifications/ resources/views/documents/
git commit -m "feat: add dynamic dashboard and CRUD for categories, classifications, and documents"

# Commit 4: Implementasi 14 materi PBO (Domain, Interface, Trait, Exception, Services)
git add app/Domain/ app/Interfaces/ app/Traits/ app/Exceptions/ app/Services/DocumentService.php app/Services/ArchiveService.php app/Http/Controllers/ArchiveController.php resources/views/archives/
git commit -m "feat: implement OOP archive domain classes, interfaces, traits, and exceptions"

# Commit 5: Smart Archive Tracker, Riwayat Arsip, Laporan & Ekspor PDF/CSV
git add app/Services/ArchiveTrackerService.php app/Services/ArchiveReportService.php app/Http/Controllers/ArchiveHistoryController.php app/Http/Controllers/ReportController.php resources/views/histories/ resources/views/reports/ routes/web.php app/Providers/AppServiceProvider.php
git commit -m "feat: add smart archive tracker, activity history, and PDF/CSV reports"

# Commit 6: Unit test, Feature test, dan dokumentasi README
git add tests/ README.md docs/
git commit -m "test & docs: add PHPUnit test suite, README, and video/live-challenge guide"
```

Setelah Anda membuat repository kosong bernama **`pbo-laravel-15-arsip`** di GitHub dan mengonfirmasi URL-nya, hubungkan dan push:

```powershell
git remote add origin https://github.com/<username-github-anda>/pbo-laravel-15-arsip.git
git push -u origin main
```
