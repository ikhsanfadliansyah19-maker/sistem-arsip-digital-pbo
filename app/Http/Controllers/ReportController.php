<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Classification;
use App\Services\ArchiveReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ArchiveReportService $reportService
    ) {}

    /**
     * Menampilkan halaman laporan dengan filter periode, jenis arsip, kategori, dan klasifikasi.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['archive_type', 'category_id', 'classification_id', 'status', 'date_from', 'date_to']);
        $report = $this->reportService->buildReport($filters);
        $reportData = $report->toArray();

        $categories = Category::orderBy('name')->get();
        $classifications = Classification::orderBy('code')->get();

        return view('reports.index', compact('report', 'reportData', 'categories', 'classifications', 'filters'));
    }

    /**
     * Menampilkan tampilan cetak laporan siap print.
     */
    public function print(Request $request): View
    {
        $filters = $request->only(['archive_type', 'category_id', 'classification_id', 'status', 'date_from', 'date_to']);
        $report = $this->reportService->buildReport($filters);
        $reportData = $report->toArray();

        return view('reports.print', compact('report', 'reportData', 'filters'));
    }

    /**
     * Mengunduh laporan arsip dalam format PDF.
     */
    public function exportPdf(Request $request): Response
    {
        $filters = $request->only(['archive_type', 'category_id', 'classification_id', 'status', 'date_from', 'date_to']);

        return $this->reportService->downloadPdf($filters);
    }

    /**
     * Mengunduh laporan arsip dalam format CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $request->only(['archive_type', 'category_id', 'classification_id', 'status', 'date_from', 'date_to']);

        return $this->reportService->downloadCsv($filters);
    }
}
