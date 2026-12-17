<?php

namespace App\Services;

use App\Domain\Archives\ArchiveFile;
use App\Domain\Archives\ArchiveManager;
use App\Exceptions\ArchiveNotFoundException;
use App\Models\ArchiveHistory;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use App\Traits\ArchiveLoggerTrait;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentService
{
    use ArchiveLoggerTrait;

    public function __construct(
        private readonly ArchiveManager $archiveManager
    ) {}

    /**
     * Mengambil daftar dokumen dengan pencarian, filter lengkap, dan pembatasan hak akses role.
     *
     * @param  array<string, mixed>  $filters
     */
    public function listDocuments(User $user, array $filters = [], ?string $forcedType = null): LengthAwarePaginator
    {
        $query = Document::query()->with(['category', 'classification', 'uploader', 'updater']);

        if ($forcedType === Document::TYPE_PUBLIC) {
            $query->where('archive_type', Document::TYPE_PUBLIC);
        } elseif ($forcedType === Document::TYPE_CONFIDENTIAL) {
            $query->where('archive_type', Document::TYPE_CONFIDENTIAL);
            if (! $user->isAdmin()) {
                $query->where('uploaded_by', $user->id);
            }
        } elseif (! $user->isAdmin()) {
            $query->where(function (Builder $sub) use ($user): void {
                $sub->where('archive_type', Document::TYPE_PUBLIC)
                    ->orWhere('uploaded_by', $user->id);
            });
        }

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function (Builder $sub) use ($search): void {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('archive_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['classification_id'])) {
            $query->where('classification_id', (int) $filters['classification_id']);
        }

        if ($forcedType === null && ! empty($filters['archive_type']) && in_array($filters['archive_type'], [Document::TYPE_PUBLIC, Document::TYPE_CONFIDENTIAL], true)) {
            $query->where('archive_type', $filters['archive_type']);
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

        return $query->latest('document_date')->latest('id')->paginate(10)->withQueryString();
    }

    /**
     * Mencari dokumen berdasarkan ID dan melempar ArchiveNotFoundException jika tidak ditemukan.
     */
    public function findOrFail(int $documentId): Document
    {
        $document = Document::with(['category', 'classification', 'uploader', 'updater', 'histories.user'])
            ->find($documentId);

        if (! $document) {
            throw new ArchiveNotFoundException("Dokumen dengan ID #{$documentId} tidak ditemukan dalam sistem arsip.");
        }

        return $document;
    }

    /**
     * Mengambil detail dokumen beserta objek ArchiveFile & status Smart Archive Tracker.
     *
     * @return array{document: Document, archiveObject: ArchiveFile, trackerStatus: array<string, mixed>}
     */
    public function getDocumentDetail(int $documentId, User $user): array
    {
        $document = $this->findOrFail($documentId);
        $archiveObject = $this->archiveManager->assertCanAccess($document, $user);
        $trackerStatus = $this->archiveManager->getArchiveStatus($document);

        return [
            'document' => $document,
            'archiveObject' => $archiveObject,
            'trackerStatus' => $trackerStatus,
        ];
    }

    /**
     * Menyimpan dokumen baru lewat ArchiveManager di dalam transaksi database.
     *
     * @param  array<string, mixed>  $data
     */
    public function createDocument(array $data, UploadedFile $file, User $uploader): Document
    {
        return DB::transaction(fn () => $this->archiveManager->uploadDocument($data, $file, $uploader));
    }

    /**
     * Memperbarui metadata/file dokumen, mencatat perubahan klasifikasi/jenis, serta histori update.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateDocument(int $documentId, array $data, User $actor, ?UploadedFile $newFile = null): Document
    {
        $document = $this->findOrFail($documentId);
        $this->archiveManager->assertCanManage($document, $actor);

        return DB::transaction(function () use ($document, $data, $actor, $newFile): Document {
            if ($newFile !== null) {
                $this->archiveManager->validateUploadedFile($newFile);

                $tempDoc = clone $document;
                $tempDoc->archive_type = $data['archive_type'];
                $targetObj = $this->archiveManager->resolveArchiveObject($tempDoc, $actor);

                if (Storage::disk('local')->exists($document->file_path)) {
                    Storage::disk('local')->delete($document->file_path);
                }

                $storedName = now()->format('YmdHis').'-'.Str::random(8).'.'.strtolower($newFile->getClientOriginalExtension());
                $document->file_path = $newFile->storeAs($targetObj->getStorageDirectory(), $storedName, $targetObj->getStorageDisk());
                $document->original_filename = $newFile->getClientOriginalName();
                $document->mime_type = $newFile->getClientMimeType() ?? 'application/octet-stream';
                $document->file_size = $newFile->getSize();
            }

            $classificationChanged = (int) $document->classification_id !== (int) $data['classification_id'];
            $typeChanged = $document->archive_type !== $data['archive_type'];

            $document->title = $data['title'];
            $document->description = $data['description'] ?? null;
            $document->document_date = $data['document_date'];
            $document->category_id = (int) $data['category_id'];
            $document->status = $data['status'] ?? $document->status;
            $document->review_due_at = $data['review_due_at'] ?? $document->review_due_at;
            $document->expires_at = $data['expires_at'] ?? $document->expires_at;
            $document->updated_by = $actor->id;
            $document->save();

            if ($classificationChanged || $typeChanged) {
                $newClassification = Classification::findOrFail((int) $data['classification_id']);
                $this->archiveManager->classifyDocument($document, $newClassification, $actor, $data['archive_type']);
            } else {
                $this->logArchiveActivity(
                    $document,
                    $actor,
                    ArchiveHistory::ACTION_UPDATED,
                    'Metadata dokumen "'.$document->title.'" diperbarui.'
                );
            }

            return $document->fresh(['category', 'classification', 'uploader', 'updater']);
        });
    }

    /**
     * Menghapus dokumen (soft delete) setelah verifikasi izin dan mencatat riwayat.
     */
    public function deleteDocument(int $documentId, User $actor): void
    {
        $document = $this->findOrFail($documentId);
        $this->archiveManager->assertCanManage($document, $actor);

        DB::transaction(function () use ($document, $actor): void {
            $this->logArchiveActivity(
                $document,
                $actor,
                ArchiveHistory::ACTION_DELETED,
                'Dokumen "'.$document->title.'" ('.$document->archive_number.') dihapus dari daftar aktif.'
            );

            $document->updated_by = $actor->id;
            $document->save();
            $document->delete();
        });
    }

    /**
     * Mengunduh dokumen secara aman melewati pemeriksaan otorisasi OOP & mencatat histori unduhan.
     */
    public function downloadDocument(int $documentId, User $user): StreamedResponse
    {
        $document = $this->findOrFail($documentId);
        $archiveObject = $this->archiveManager->assertCanAccess($document, $user);
        $disk = $archiveObject->getStorageDisk();

        if (! Storage::disk($disk)->exists($document->file_path)) {
            throw new ArchiveNotFoundException('Berkas fisik untuk dokumen "'.$document->title.'" tidak ditemukan di penyimpanan aman.');
        }

        $this->logArchiveActivity(
            $document,
            $user,
            ArchiveHistory::ACTION_DOWNLOADED,
            'Dokumen "'.$document->original_filename.'" diunduh oleh '.$user->name.'.',
            ['access_level' => $archiveObject->getAccessLevel()]
        );

        return Storage::disk($disk)->download($document->file_path, $document->original_filename);
    }
}
