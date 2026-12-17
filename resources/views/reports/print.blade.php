<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportData['title'] }} — Cetak Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; }
        .kop-header { border-bottom: 3px solid #0f2447; padding-bottom: 12px; margin-bottom: 20px; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0 !important; }
        }
    </style>
</head>
<body class="p-4 bg-white">
<div class="container-fluid">
    <div class="no-print mb-3 d-flex justify-content-between align-items-center bg-light p-3 rounded border">
        <span class="small text-muted">Pratinjau cetak resmi Sistem Arsip Digital</span>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF</button>
            <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Tutup</button>
        </div>
    </div>

    <div class="kop-header d-flex justify-content-between align-items-end">
        <div>
            <h1 class="h4 fw-bold text-uppercase mb-1" style="color: #0f2447;">Sistem Arsip Digital</h1>
            <div class="h6 mb-0">{{ $reportData['title'] }}</div>
        </div>
        <div class="text-end small text-muted">
            <div>Dicetak: {{ $reportData['generated_at'] }}</div>
            <div>Total: {{ $reportData['total_documents'] }} dokumen (Publik: {{ $reportData['public_documents'] }}, Rahasia: {{ $reportData['confidential_documents'] }})</div>
        </div>
    </div>

    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nomor Arsip</th>
                <th>Judul Dokumen</th>
                <th>Kategori</th>
                <th>Klasifikasi</th>
                <th>Jenis</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Pengunggah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reportData['documents'] as $index => $doc)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><code>{{ $doc->archive_number }}</code></td>
                    <td>{{ $doc->title }}</td>
                    <td>{{ $doc->category?->name ?? '-' }}</td>
                    <td>{{ $doc->classification?->code }} — {{ $doc->classification?->name }}</td>
                    <td>{{ $doc->isConfidential() ? 'Rahasia' : 'Publik' }}</td>
                    <td>{{ $doc->document_date->format('d/m/Y') }}</td>
                    <td>{{ strtoupper($doc->status) }}</td>
                    <td>{{ $doc->uploader?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-3">Tidak ada dokumen pada periode/filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
