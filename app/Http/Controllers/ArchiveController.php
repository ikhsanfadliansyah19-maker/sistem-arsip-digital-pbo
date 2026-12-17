<?php

namespace App\Http\Controllers;

use App\Exceptions\ArchiveNotFoundException;
use App\Exceptions\UnauthorizedArchiveAccessException;
use App\Models\Category;
use App\Models\Classification;
use App\Services\ArchiveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArchiveController extends Controller
{
    public function __construct(
        private readonly ArchiveService $archiveService
    ) {}

    /**
     * Menampilkan halaman khusus Arsip Publik.
     */
    public function publicIndex(Request $request): View
    {
        $filters = $request->only(['search', 'category_id', 'classification_id', 'date_from', 'date_to']);
        $documents = $this->archiveService->getPublicArchives($request->user(), $filters);
        $categories = Category::orderBy('name')->get();
        $classifications = Classification::orderBy('code')->get();

        return view('archives.public', compact('documents', 'categories', 'classifications', 'filters'));
    }

    /**
     * Menampilkan halaman khusus Arsip Rahasia (hanya untuk Admin atau pemilik dokumen).
     */
    public function confidentialIndex(Request $request): View
    {
        $filters = $request->only(['search', 'category_id', 'classification_id', 'date_from', 'date_to']);
        $documents = $this->archiveService->getConfidentialArchives($request->user(), $filters);
        $categories = Category::orderBy('name')->get();
        $classifications = Classification::orderBy('code')->get();

        return view('archives.confidential', compact('documents', 'categories', 'classifications', 'filters'));
    }

    /**
     * Mengarsipkan dokumen lewat ArchivableInterface::archive().
     */
    public function archive(Request $request, int $document): RedirectResponse
    {
        try {
            $result = $this->archiveService->archiveDocument($document, $request->user());

            return back()->with('success', 'Dokumen '.$result['archive_code'].' berhasil diarsipkan (Level: '.$result['access_level'].').');
        } catch (ArchiveNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (UnauthorizedArchiveAccessException $e) {
            abort(403, $e->getMessage());
        }
    }

    /**
     * Mengaktifkan kembali dokumen lewat ArchivableInterface::restore().
     */
    public function restore(Request $request, int $document): RedirectResponse
    {
        try {
            $result = $this->archiveService->restoreDocument($document, $request->user());

            return back()->with('success', 'Dokumen '.$result['archive_code'].' berhasil diaktifkan kembali.');
        } catch (ArchiveNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (UnauthorizedArchiveAccessException $e) {
            abort(403, $e->getMessage());
        }
    }
}
