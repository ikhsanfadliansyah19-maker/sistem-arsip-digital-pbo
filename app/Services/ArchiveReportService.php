<?php

namespace App\Services;

use App\Domain\Archives\ArchiveReport;
use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArchiveReportService
{
    /**
     * Membangun objek domain ArchiveReport dari hasil query database berdasarkan filter.
     *
     * @param  array<string, mixed>  $filters
     */
    public function buildReport(array $filters = []): ArchiveReport
    {
        $query = Document::query()
            ->with(['category', 'classification', 'uploader', 'updater']);

        if (! empty($filters['archive_type']) && in_array($filters['archive_type'], [Document::TYPE_PUBLIC, Document::TYPE_CONFIDENTIAL], true)) {
            $query->where('archive_type', $filters['archive_type']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['classification_id'])) {
            $query->where('classification_id', (int) $filters['classification_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('document_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('document_date', '<=', $filters['date_to']);
        }

        $documents = $query->latest('document_date')->latest('id')->get();
        $title = $this->resolveReportTitle($filters);

        return new ArchiveReport($documents, $title);
    }

    /**
     * Mengekspor laporan arsip ke berkas PDF menggunakan DomPDF.
     *
     * @param  array<string, mixed>  $filters
     */
    public function downloadPdf(array $filters = []): Response
    {
        $report = $this->buildReport($filters);
        $reportData = $report->toArray();

        $pdf = Pdf::loadView('reports.pdf', [
            'report' => $report,
            'reportData' => $reportData,
            'filters' => $filters,
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-arsip-'.now()->format('Ymd-His').'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Mengekspor laporan arsip ke format CSV (kompatibel Excel).
     *
     * @param  array<string, mixed>  $filters
     */
    public function downloadCsv(array $filters = []): StreamedResponse
    {
        $report = $this->buildReport($filters);
        $reportData = $report->toArray();
        $filename = 'laporan-arsip-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($reportData): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'Nomor Arsip',
                'Judul Dokumen',
                'Tanggal Dokumen',
                'Jenis Arsip',
                'Kategori',
                'Klasifikasi',
                'Status',
                'Pengunggah',
                'Pengubah Terakhir',
            ]);

            foreach ($reportData['documents'] as $doc) {
                fputcsv($handle, [
                    $doc->archive_number,
                    $doc->title,
                    $doc->document_date->format('Y-m-d'),
                    $doc->isConfidential() ? 'Arsip Rahasia' : 'Arsip Publik',
                    $doc->category?->name ?? '-',
                    $doc->classification?->name ?? '-',
                    $doc->status,
                    $doc->uploader?->name ?? '-',
                    $doc->updater?->name ?? $doc->uploader?->name ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function resolveReportTitle(array $filters): string
    {
        return match ($filters['archive_type'] ?? '') {
            Document::TYPE_PUBLIC => 'Laporan Arsip Publik',
            Document::TYPE_CONFIDENTIAL => 'Laporan Arsip Rahasia',
            default => 'Laporan Rekapitulasi Seluruh Arsip Digital',
        };
    }
}
