<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportData['title'] }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        .header {
            border-bottom: 2px solid #0f2447;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 16px;
            color: #0f2447;
        }
        .meta {
            font-size: 10px;
            color: #475569;
        }
        .summary {
            margin-bottom: 14px;
            padding: 8px 10px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #0f2447;
            color: #ffffff;
            font-size: 10px;
        }
        .badge-public { color: #15803d; font-weight: bold; }
        .badge-secret { color: #b91c1c; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM ARSIP DIGITAL — {{ strtoupper($reportData['title']) }}</h1>
        <div class="meta">
            Dicetak pada: {{ $reportData['generated_at'] }} |
            Muhamad Ikhsan Fadliansyah (NPM: 2025606601017 - Kelas A)
        </div>
    </div>

    <div class="summary">
        <strong>Ringkasan:</strong>
        Total Dokumen: {{ $reportData['total_documents'] }} |
        Arsip Publik: {{ $reportData['public_documents'] }} |
        Arsip Rahasia: {{ $reportData['confidential_documents'] }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 17%;">Nomor Arsip</th>
                <th style="width: 24%;">Judul Dokumen</th>
                <th style="width: 13%;">Kategori</th>
                <th style="width: 14%;">Klasifikasi</th>
                <th style="width: 9%;">Jenis</th>
                <th style="width: 9%;">Tanggal</th>
                <th style="width: 10%;">Pengunggah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reportData['documents'] as $idx => $doc)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $doc->archive_number }}</td>
                    <td>{{ $doc->title }}</td>
                    <td>{{ $doc->category?->name ?? '-' }}</td>
                    <td>{{ $doc->classification?->code }} - {{ $doc->classification?->name }}</td>
                    <td class="{{ $doc->isConfidential() ? 'badge-secret' : 'badge-public' }}">
                        {{ $doc->isConfidential() ? 'Rahasia' : 'Publik' }}
                    </td>
                    <td>{{ $doc->document_date->format('d/m/Y') }}</td>
                    <td>{{ $doc->uploader?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data arsip sesuai filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
