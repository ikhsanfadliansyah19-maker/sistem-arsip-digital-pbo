<?php

namespace App\Services;

use App\Domain\Archives\ArchiveManager;
use App\Exceptions\ArchiveNotFoundException;
use App\Models\ArchiveHistory;
use App\Models\Document;
use App\Models\User;
use App\Traits\ArchiveLoggerTrait;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ArchiveService
{
    use ArchiveLoggerTrait;

    public function __construct(
        private readonly ArchiveManager $archiveManager,
        private readonly DocumentService $documentService
    ) {}

    /**
     * Mengambil daftar khusus Arsip Publik.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPublicArchives(User $user, array $filters = []): LengthAwarePaginator
    {
        return $this->documentService->listDocuments($user, $filters, Document::TYPE_PUBLIC);
    }

    /**
     * Mengambil daftar khusus Arsip Rahasia sesuai otorisasi role dan kepemilikan.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getConfidentialArchives(User $user, array $filters = []): LengthAwarePaginator
    {
        return $this->documentService->listDocuments($user, $filters, Document::TYPE_CONFIDENTIAL);
    }

    /**
     * Menjalankan aksi archive() melalui kontrak ArchivableInterface pada PublicArchive / ConfidentialArchive.
     *
     * @return array<string, mixed>
     */
    public function archiveDocument(int $documentId, User $actor): array
    {
        $document = $this->documentService->findOrFail($documentId);
        $this->archiveManager->assertCanManage($document, $actor);

        return DB::transaction(function () use ($document, $actor): array {
            $archiveObject = $this->archiveManager->resolveArchiveObject($document, $actor);
            $result = $archiveObject->archive();

            $document->updated_by = $actor->id;
            $document->save();

            $this->logArchiveActivity(
                $document,
                $actor,
                ArchiveHistory::ACTION_ARCHIVED,
                'Dokumen "'.$document->title.'" diarsipkan melalui '.class_basename($archiveObject).'::archive().',
                $result
            );

            return $result;
        });
    }

    /**
     * Menjalankan aksi restore() melalui kontrak ArchivableInterface.
     *
     * @return array<string, mixed>
     */
    public function restoreDocument(int $documentId, User $actor): array
    {
        $document = Document::withTrashed()->find($documentId);

        if (! $document) {
            throw new ArchiveNotFoundException("Dokumen dengan ID #{$documentId} tidak ditemukan.");
        }

        $this->archiveManager->assertCanManage($document, $actor);

        return DB::transaction(function () use ($document, $actor): array {
            $archiveObject = $this->archiveManager->resolveArchiveObject($document, $actor);
            $result = $archiveObject->restore();

            $document->updated_by = $actor->id;
            $document->save();

            $this->logArchiveActivity(
                $document,
                $actor,
                ArchiveHistory::ACTION_RESTORED,
                'Dokumen "'.$document->title.'" diaktifkan kembali melalui '.class_basename($archiveObject).'::restore().',
                $result
            );

            return $result;
        });
    }
}
