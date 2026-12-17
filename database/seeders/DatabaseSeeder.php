<?php

namespace Database\Seeders;

use App\Models\ArchiveHistory;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@arsipdigital.test'],
            [
                'name' => 'Muhamad Ikhsan Fadliansyah',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'department' => 'Tata Usaha & Kearsipan',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $userSiti = User::updateOrCreate(
            ['email' => 'user@arsipdigital.test'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
                'department' => 'Administrasi Umum',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $userBudi = User::updateOrCreate(
            ['email' => 'budi@arsipdigital.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
                'department' => 'Keuangan',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $categories = [
            [
                'code' => 'SK',
                'name' => 'Surat Keputusan',
                'slug' => 'surat-keputusan',
                'description' => 'Keputusan resmi pimpinan, penetapan kebijakan, dan pengangkatan pejabat.',
                'color' => '#1e3a8a',
            ],
            [
                'code' => 'SRT',
                'name' => 'Surat Resmi & Memo',
                'slug' => 'surat-resmi-memo',
                'description' => 'Surat masuk, surat keluar, nota dinas, dan edaran internal.',
                'color' => '#0284c7',
            ],
            [
                'code' => 'LAP',
                'name' => 'Laporan & Evaluasi',
                'slug' => 'laporan-evaluasi',
                'description' => 'Laporan kinerja berkala, evaluasi program kerja, dan notulensi rapat.',
                'color' => '#0f766e',
            ],
            [
                'code' => 'KTR',
                'name' => 'Kontrak & Perjanjian',
                'slug' => 'kontrak-perjanjian',
                'description' => 'Dokumen MoU, perjanjian kerja sama vendor, dan kontrak layanan.',
                'color' => '#7c3aed',
            ],
            [
                'code' => 'KEU',
                'name' => 'Dokumen Keuangan',
                'slug' => 'dokumen-keuangan',
                'description' => 'Anggaran, laporan audit internal, kwitansi resmi, dan dokumen pajak.',
                'color' => '#b45309',
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $item) {
            $categoryMap[$item['code']] = Category::updateOrCreate(
                ['code' => $item['code']],
                $item
            );
        }

        $classifications = [
            [
                'code' => 'KLS-001',
                'name' => 'Umum & Terbuka',
                'description' => 'Dokumen informasi publik yang dapat diakses oleh seluruh pegawai.',
                'retention_years' => 3,
                'default_access' => 'public',
            ],
            [
                'code' => 'KLS-002',
                'name' => 'Operasional Internal',
                'description' => 'Dokumen panduan kerja, SOP, dan operasional harian unit.',
                'retention_years' => 5,
                'default_access' => 'public',
            ],
            [
                'code' => 'KLS-003',
                'name' => 'Terbatas Pimpinan',
                'description' => 'Dokumen strategis yang hanya boleh diakses pemilik dan admin.',
                'retention_years' => 7,
                'default_access' => 'confidential',
            ],
            [
                'code' => 'KLS-004',
                'name' => 'Rahasia Keuangan & Legal',
                'description' => 'Dokumen sensitif terkait kontrak nilai tinggi, gaji, dan audit.',
                'retention_years' => 10,
                'default_access' => 'confidential',
            ],
            [
                'code' => 'KLS-005',
                'name' => 'Arsip Vital Permanen',
                'description' => 'Dokumen legalitas pendirian, sertifikat aset, dan arsip bernilai historis.',
                'retention_years' => 25,
                'default_access' => 'confidential',
            ],
        ];

        $classificationMap = [];
        foreach ($classifications as $item) {
            $classificationMap[$item['code']] = Classification::updateOrCreate(
                ['code' => $item['code']],
                $item
            );
        }

        $sampleDocuments = [
            [
                'archive_number' => 'ARS-PUB-2026-0001',
                'title' => 'Pedoman Tata Kelola Arsip Digital Perusahaan 2026',
                'description' => 'Standar operasional prosedur pengelolaan dokumen digital dari proses unggah hingga retensi.',
                'document_date' => now()->subDays(45)->toDateString(),
                'archive_type' => Document::TYPE_PUBLIC,
                'status' => Document::STATUS_ACTIVE,
                'review_due_at' => now()->addMonths(8)->toDateString(),
                'expires_at' => now()->addYears(5)->toDateString(),
                'filename' => 'pedoman-arsip-digital-2026.pdf',
                'category' => 'SK',
                'classification' => 'KLS-001',
                'uploaded_by' => $admin->id,
                'updated_by' => $admin->id,
            ],
            [
                'archive_number' => 'ARS-PUB-2026-0002',
                'title' => 'Surat Edaran Jadwal Kerja dan Libur Nasional',
                'description' => 'Edaran resmi bagian administrasi umum mengenai penyesuaian jam layanan.',
                'document_date' => now()->subDays(30)->toDateString(),
                'archive_type' => Document::TYPE_PUBLIC,
                'status' => Document::STATUS_ACTIVE,
                'review_due_at' => now()->addMonths(4)->toDateString(),
                'expires_at' => now()->addYears(3)->toDateString(),
                'filename' => 'surat-edaran-jadwal-kerja.pdf',
                'category' => 'SRT',
                'classification' => 'KLS-001',
                'uploaded_by' => $userSiti->id,
                'updated_by' => $userSiti->id,
            ],
            [
                'archive_number' => 'ARS-PUB-2026-0003',
                'title' => 'Laporan Kinerja Operasional Triwulan III',
                'description' => 'Rekapitulasi pencapaian target divisi operasional beserta evaluasi kendala lapangan.',
                'document_date' => now()->subDays(20)->toDateString(),
                'archive_type' => Document::TYPE_PUBLIC,
                'status' => Document::STATUS_REVIEW_NEEDED,
                'review_due_at' => now()->addDays(10)->toDateString(),
                'expires_at' => now()->addYears(4)->toDateString(),
                'filename' => 'laporan-kinerja-triwulan-iii.pdf',
                'category' => 'LAP',
                'classification' => 'KLS-002',
                'uploaded_by' => $userSiti->id,
                'updated_by' => $admin->id,
            ],
            [
                'archive_number' => 'ARS-PUB-2026-0004',
                'title' => 'SOP Peminjaman dan Verifikasi Arsip Fisik',
                'description' => 'Prosedur resmi peminjaman berkas fisik terintegrasi dengan kode arsip digital.',
                'document_date' => now()->subDays(12)->toDateString(),
                'archive_type' => Document::TYPE_PUBLIC,
                'status' => Document::STATUS_ACTIVE,
                'review_due_at' => now()->addMonths(10)->toDateString(),
                'expires_at' => now()->addYears(5)->toDateString(),
                'filename' => 'sop-verifikasi-arsip.pdf',
                'category' => 'SRT',
                'classification' => 'KLS-002',
                'uploaded_by' => $userBudi->id,
                'updated_by' => $userBudi->id,
            ],
            [
                'archive_number' => 'ARS-RHS-2026-0005',
                'title' => 'Kontrak Kerja Sama Infrastruktur Cloud Vendor',
                'description' => 'Perjanjian SLA dan kerahasiaan data layanan server cloud periode 2026–2028.',
                'document_date' => now()->subDays(18)->toDateString(),
                'archive_type' => Document::TYPE_CONFIDENTIAL,
                'status' => Document::STATUS_ACTIVE,
                'review_due_at' => now()->addMonths(6)->toDateString(),
                'expires_at' => now()->addYears(7)->toDateString(),
                'filename' => 'kontrak-cloud-vendor.pdf',
                'category' => 'KTR',
                'classification' => 'KLS-004',
                'uploaded_by' => $admin->id,
                'updated_by' => $admin->id,
            ],
            [
                'archive_number' => 'ARS-RHS-2026-0006',
                'title' => 'Laporan Audit Keuangan Internal Semester II',
                'description' => 'Hasil pemeriksaan kepatuhan anggaran dan rekonsiliasi kas divisi keuangan.',
                'document_date' => now()->subDays(8)->toDateString(),
                'archive_type' => Document::TYPE_CONFIDENTIAL,
                'status' => Document::STATUS_REVIEW_NEEDED,
                'review_due_at' => now()->addDays(7)->toDateString(),
                'expires_at' => now()->addYears(10)->toDateString(),
                'filename' => 'audit-keuangan-semester-ii.pdf',
                'category' => 'KEU',
                'classification' => 'KLS-004',
                'uploaded_by' => $userBudi->id,
                'updated_by' => $userBudi->id,
            ],
            [
                'archive_number' => 'ARS-RHS-2026-0007',
                'title' => 'Nota Dinas Restrukturisasi Tim Administrasi',
                'description' => 'Rancangan penempatan pegawai dan evaluasi kinerja internal unit administrasi.',
                'document_date' => now()->subDays(5)->toDateString(),
                'archive_type' => Document::TYPE_CONFIDENTIAL,
                'status' => Document::STATUS_ACTIVE,
                'review_due_at' => now()->addMonths(5)->toDateString(),
                'expires_at' => now()->addYears(7)->toDateString(),
                'filename' => 'nota-dinas-restrukturisasi.pdf',
                'category' => 'SRT',
                'classification' => 'KLS-003',
                'uploaded_by' => $userSiti->id,
                'updated_by' => $userSiti->id,
            ],
            [
                'archive_number' => 'ARS-PUB-2024-0008',
                'title' => 'Rekapitulasi Anggaran Tahunan Periode Lama',
                'description' => 'Dokumen arsip masa retensi habis yang memerlukan peninjauan pemusnahan atau pengarsipan permanen.',
                'document_date' => now()->subYears(2)->toDateString(),
                'archive_type' => Document::TYPE_PUBLIC,
                'status' => Document::STATUS_EXPIRED,
                'review_due_at' => now()->subDays(15)->toDateString(),
                'expires_at' => now()->subDays(5)->toDateString(),
                'filename' => 'rekap-anggaran-periode-lama.pdf',
                'category' => 'KEU',
                'classification' => 'KLS-001',
                'uploaded_by' => $admin->id,
                'updated_by' => $admin->id,
            ],
        ];

        foreach ($sampleDocuments as $item) {
            $relativePath = 'archives/'.$item['archive_type'].'/'.$item['filename'];
            $pdfContent = $this->generateSamplePdf($item['title'], $item['archive_number']);
            Storage::disk('local')->put($relativePath, $pdfContent);

            $document = Document::updateOrCreate(
                ['archive_number' => $item['archive_number']],
                [
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'document_date' => $item['document_date'],
                    'archive_type' => $item['archive_type'],
                    'status' => $item['status'],
                    'review_due_at' => $item['review_due_at'],
                    'expires_at' => $item['expires_at'],
                    'file_path' => $relativePath,
                    'original_filename' => $item['filename'],
                    'mime_type' => 'application/pdf',
                    'file_size' => strlen($pdfContent),
                    'category_id' => $categoryMap[$item['category']]->id,
                    'classification_id' => $classificationMap[$item['classification']]->id,
                    'uploaded_by' => $item['uploaded_by'],
                    'updated_by' => $item['updated_by'],
                ]
            );

            if ($document->histories()->count() === 0) {
                ArchiveHistory::create([
                    'document_id' => $document->id,
                    'user_id' => $item['uploaded_by'],
                    'archive_number' => $document->archive_number,
                    'document_title' => $document->title,
                    'action' => ArchiveHistory::ACTION_CREATED,
                    'description' => 'Dokumen diunggah dan diberi nomor arsip otomatis '.$document->archive_number.'.',
                    'metadata' => [
                        'archive_type' => $document->archive_type,
                        'status' => $document->status,
                    ],
                ]);

                ArchiveHistory::create([
                    'document_id' => $document->id,
                    'user_id' => $item['updated_by'],
                    'archive_number' => $document->archive_number,
                    'document_title' => $document->title,
                    'action' => ArchiveHistory::ACTION_CLASSIFIED,
                    'description' => 'Dokumen diklasifikasikan ke '.$classificationMap[$item['classification']]->name.' oleh Smart Archive Tracker.',
                    'metadata' => [
                        'classification_code' => $classificationMap[$item['classification']]->code,
                    ],
                ]);
            }
        }
    }

    /**
     * Membuat konten PDF sederhana yang valid agar file demo bisa langsung diunduh dan dibuka.
     */
    private function generateSamplePdf(string $title, string $archiveNumber): string
    {
        $safeTitle = preg_replace('/[^A-Za-z0-9 \-\.]/', '', $title) ?? 'Dokumen Arsip';
        $stream = "BT /F1 14 Tf 50 750 Td (SISTEM ARSIP DIGITAL) Tj 0 -24 Td (Nomor Arsip: {$archiveNumber}) Tj 0 -20 Td ({$safeTitle}) Tj ET";
        $length = strlen($stream);

        return "%PDF-1.4\n"
            ."1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n"
            ."4 0 obj << /Length {$length} >> stream\n{$stream}\nendstream endobj\n"
            ."5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n"
            ."xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n0000000380 00000 n \n"
            ."trailer << /Size 6 /Root 1 0 R >>\nstartxref\n450\n%%EOF\n";
    }
}
