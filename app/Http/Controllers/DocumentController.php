<?php

namespace App\Http\Controllers;

use App\Exceptions\ArchiveNotFoundException;
use App\Exceptions\InvalidArchiveFileException;
use App\Exceptions\UnauthorizedArchiveAccessException;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(
        private readonly DocumentService $documentService
    ) {}

    /**
     * Menampilkan daftar dokumen dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        $filters = $request->only([
            'search',
            'category_id',
            'classification_id',
            'archive_type',
            'status',
            'date_from',
            'date_to',
        ]);

        $documents = $this->documentService->listDocuments($request->user(), $filters);
        $categories = Category::orderBy('name')->get();
        $classifications = Classification::orderBy('code')->get();

        return view('documents.index', compact('documents', 'categories', 'classifications', 'filters'));
    }

    /**
     * Menampilkan form unggah dokumen baru.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $classifications = Classification::orderBy('code')->get();

        return view('documents.create', compact('categories', 'classifications'));
    }

    /**
     * Menyimpan dokumen baru lewat DocumentService dengan penanganan InvalidArchiveFileException.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'document_date' => ['required', 'date'],
            'category_id' => ['required', 'exists:categories,id'],
            'classification_id' => ['required', 'exists:classifications,id'],
            'archive_type' => ['required', Rule::in([Document::TYPE_PUBLIC, Document::TYPE_CONFIDENTIAL])],
            'status' => ['nullable', Rule::in([Document::STATUS_ACTIVE, Document::STATUS_REVIEW_NEEDED, Document::STATUS_EXPIRED, Document::STATUS_ARCHIVED])],
            'review_due_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'file' => ['required', 'file'],
        ]);

        try {
            $document = $this->documentService->createDocument(
                $validated,
                $request->file('file'),
                $request->user()
            );

            return redirect()->route('documents.show', $document->id)
                ->with('success', 'Dokumen berhasil diunggah dengan nomor arsip '.$document->archive_number.'.');
        } catch (InvalidArchiveFileException $e) {
            return back()
                ->withInput()
                ->withErrors(['file' => $e->getMessage()]);
        }
    }

    /**
     * Menampilkan detail dokumen serta status Smart Archive Tracker.
     */
    public function show(Request $request, int $document): View
    {
        try {
            $detail = $this->documentService->getDocumentDetail($document, $request->user());

            return view('documents.show', $detail);
        } catch (ArchiveNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (UnauthorizedArchiveAccessException $e) {
            abort(403, $e->getMessage());
        }
    }

    /**
     * Menampilkan form edit dokumen (hanya Admin atau pemilik dokumen).
     */
    public function edit(Request $request, int $document): View
    {
        try {
            $detail = $this->documentService->getDocumentDetail($document, $request->user());
            $doc = $detail['document'];

            if (! $request->user()->isAdmin() && (int) $doc->uploaded_by !== (int) $request->user()->id) {
                throw new UnauthorizedArchiveAccessException('Anda tidak berhak mengedit dokumen milik pengguna lain.');
            }

            $categories = Category::orderBy('name')->get();
            $classifications = Classification::orderBy('code')->get();

            return view('documents.edit', [
                'document' => $doc,
                'categories' => $categories,
                'classifications' => $classifications,
            ]);
        } catch (ArchiveNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (UnauthorizedArchiveAccessException $e) {
            abort(403, $e->getMessage());
        }
    }

    /**
     * Memperbarui dokumen lewat DocumentService.
     */
    public function update(Request $request, int $document): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'document_date' => ['required', 'date'],
            'category_id' => ['required', 'exists:categories,id'],
            'classification_id' => ['required', 'exists:classifications,id'],
            'archive_type' => ['required', Rule::in([Document::TYPE_PUBLIC, Document::TYPE_CONFIDENTIAL])],
            'status' => ['required', Rule::in([Document::STATUS_ACTIVE, Document::STATUS_REVIEW_NEEDED, Document::STATUS_EXPIRED, Document::STATUS_ARCHIVED])],
            'review_due_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'file' => ['nullable', 'file'],
        ]);

        try {
            $updated = $this->documentService->updateDocument(
                $document,
                $validated,
                $request->user(),
                $request->file('file')
            );

            return redirect()->route('documents.show', $updated->id)
                ->with('success', 'Dokumen "'.$updated->title.'" berhasil diperbarui.');
        } catch (ArchiveNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (UnauthorizedArchiveAccessException $e) {
            abort(403, $e->getMessage());
        } catch (InvalidArchiveFileException $e) {
            return back()
                ->withInput()
                ->withErrors(['file' => $e->getMessage()]);
        }
    }

    /**
     * Menghapus dokumen (soft delete) dengan pemeriksaan hak akses.
     */
    public function destroy(Request $request, int $document): RedirectResponse
    {
        try {
            $this->documentService->deleteDocument($document, $request->user());

            return redirect()->route('documents.index')
                ->with('success', 'Dokumen berhasil dihapus dan dicatat pada riwayat arsip.');
        } catch (ArchiveNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (UnauthorizedArchiveAccessException $e) {
            abort(403, $e->getMessage());
        }
    }

    /**
     * Mengunduh dokumen secara aman melewati pemeriksaan otorisasi OOP.
     */
    public function download(Request $request, int $document): StreamedResponse
    {
        try {
            return $this->documentService->downloadDocument($document, $request->user());
        } catch (ArchiveNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (UnauthorizedArchiveAccessException $e) {
            abort(403, $e->getMessage());
        }
    }
}
