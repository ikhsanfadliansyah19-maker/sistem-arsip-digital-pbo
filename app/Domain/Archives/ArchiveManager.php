<?php

namespace App\Domain\Archives;

use App\Exceptions\InvalidArchiveFileException;
use App\Exceptions\UnauthorizedArchiveAccessException;
use App\Models\ArchiveHistory;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use App\Traits\ArchiveLoggerTrait;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Materi 1, 2, 3, 10, 11, & 12:
 * Domain orchestrator untuk mengelola siklus hidup objek PublicArchive & ConfidentialArchive.
 */
class ArchiveManager
{
    use ArchiveLoggerTrait;

    /** @var list<string> */
    private array $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'jpg', 'jpeg', 'png'];

    private int $maxBytes = 10485760; // 10 MB

    /**
     * Membuat instance child class ArchiveFile (Polymorphism).
     */
    public function resolveArchiveObject(Document $document, ?User $actor = null): ArchiveFile
    {
        if ($document->isConfidential()) {
            return new ConfidentialArchive($document, $actor);
        }

        return new PublicArchive($document, $actor);
    }

    /**
     * Memeriksa apakah user boleh melihat/mengunduh dokumen, melempar Custom Exception jika ditolak.
     */
    public function assertCanAccess(Document $document, User $user): ArchiveFile
    {
        $archive = $this->resolveArchiveObject($document, $user);

        if (! $archive->canBeAccessedBy($user)) {
            throw new UnauthorizedArchiveAccessException(
                'Akses ditolak: Dokumen "'.$document->title.'" bertipe '.$archive->getSecurityLabel().' dan hanya dapat dibuka oleh pemilik atau Admin.'
            );
        }

        return $archive;
    }

    /**
     * Memeriksa apakah user boleh mengubah atau menghapus dokumen (Admin atau pemilik dokumen).
     */
    public function assertCanManage(Document $document, User $user): void
    {
        if (! $user->isAdmin() && (int) $document->uploaded_by !== (int) $user->id) {
            throw new UnauthorizedArchiveAccessException(
                'Anda hanya diperbolehkan mengelola dokumen yang Anda unggah sendiri.'
            );
        }
    }

    /**
     * Memvalidasi file unggahan menggunakan aturan OOP bisnis dan melempar InvalidArchiveFileException bila gagal.
     */
    public function validateUploadedFile(UploadedFile $file): void
    {
        if (! $file->isValid()) {
            throw new InvalidArchiveFileException('File gagal diunggah atau file rusak.');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (! in_array($extension, $this->allowedExtensions, true)) {
            throw new InvalidArchiveFileException(
                'Format file .'.$extension.' tidak diizinkan. Format yang didukung: '.strtoupper(implode(', ', $this->allowedExtensions)).'.'
            );
        }

        if ($file->getSize() > $this->maxBytes) {
            throw new InvalidArchiveFileException('Ukuran file melebihi batas maksimal 10 MB.');
        }
    }

    /**
     * Mengunggah dokumen baru dan mencatatnya melalui ArchiveLoggerTrait.
     *
     * @param  array<string, mixed>  $data
     */
    public function uploadDocument(array $data, UploadedFile $file, User $uploader): Document
    {
        $this->validateUploadedFile($file);

        $category = Category::findOrFail($data['category_id']);
        $classification = Classification::findOrFail($data['classification_id']);

        $nextSequence = ((int) Document::withTrashed()->max('id')) + 1;
        $archiveNumber = ArchiveFile::generateArchiveCode(
            $data['archive_type'],
            $nextSequence,
            $category->code
        );

        $tempDoc = new Document([
            'archive_number' => $archiveNumber,
            'archive_type' => $data['archive_type'],
            'status' => Document::STATUS_ACTIVE,
        ]);

        $archiveObj = $this->resolveArchiveObject($tempDoc, $uploader);
        $storedName = now()->format('YmdHis').'-'.Str::random(8).'.'.strtolower($file->getClientOriginalExtension());
        $filePath = $file->storeAs($archiveObj->getStorageDirectory(), $storedName, $archiveObj->getStorageDisk());

        $docDate = Carbon::parse($data['document_date']);
        $expiresAt = ! empty($data['expires_at'])
            ? Carbon::parse($data['expires_at'])
            : $docDate->copy()->addYears(max(1, (int) $classification->retention_years));

        $reviewDueAt = ! empty($data['review_due_at'])
            ? Carbon::parse($data['review_due_at'])
            : $expiresAt->copy()->subMonths(3);

        $status = $this->determineStatusFromDates($expiresAt, $reviewDueAt, $data['status'] ?? null);

        $document = Document::create([
            'archive_number' => $archiveNumber,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'document_date' => $docDate->toDateString(),
            'archive_type' => $data['archive_type'],
            'status' => $status,
            'review_due_at' => $reviewDueAt->toDateString(),
            'expires_at' => $expiresAt->toDateString(),
            'file_path' => $filePath,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType() ?? 'application/octet-stream',
            'file_size' => $file->getSize(),
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $uploader->id,
            'updated_by' => $uploader->id,
        ]);

        $this->logArchiveActivity(
            $document,
            $uploader,
            ArchiveHistory::ACTION_CREATED,
            'Dokumen diunggah ke '.$archiveObj->getSecurityLabel().' dengan nomor '.$document->archive_number.'.',
            [
                'access_level' => $archiveObj->getAccessLevel(),
                'original_filename' => $document->original_filename,
            ]
        );

        return $document;
    }

    /**
     * Mengubah klasifikasi dokumen atau memindahkan jenis arsip dan memperbarui file jika berpindah direktori.
     */
    public function classifyDocument(Document $document, Classification $classification, User $actor, ?string $newArchiveType = null): Document
    {
        $oldClassification = $document->classification?->name ?? '-';
        $oldType = $document->archive_type;
        $targetType = $newArchiveType ?? $document->archive_type;

        if ($oldType !== $targetType && Storage::disk('local')->exists($document->file_path)) {
            $targetObj = $targetType === Document::TYPE_CONFIDENTIAL
                ? new ConfidentialArchive($document, $actor)
                : new PublicArchive($document, $actor);

            $newPath = $targetObj->getStorageDirectory().'/'.basename($document->file_path);
            if ($newPath !== $document->file_path) {
                Storage::disk($targetObj->getStorageDisk())->move($document->file_path, $newPath);
                $document->file_path = $newPath;
            }
        }

        $document->classification_id = $classification->id;
        $document->archive_type = $targetType;
        $document->updated_by = $actor->id;
        $document->save();

        $this->logArchiveActivity(
            $document,
            $actor,
            ArchiveHistory::ACTION_CLASSIFIED,
            "Klasifikasi diubah dari '{$oldClassification}' menjadi '{$classification->name}'".($oldType !== $targetType ? " (jenis dipindah ke {$targetType})." : '.'),
            [
                'old_classification' => $oldClassification,
                'new_classification' => $classification->name,
                'old_type' => $oldType,
                'new_type' => $targetType,
            ]
        );

        return $document;
    }

    /**
     * Mengevaluasi status Smart Archive Tracker untuk suatu dokumen.
     *
     * @return array<string, mixed>
     */
    public function getArchiveStatus(Document $document): array
    {
        $archive = $this->resolveArchiveObject($document);

        $badgeClass = match ($document->status) {
            Document::STATUS_ACTIVE => 'success',
            Document::STATUS_REVIEW_NEEDED => 'warning',
            Document::STATUS_EXPIRED => 'danger',
            Document::STATUS_ARCHIVED => 'secondary',
            default => 'primary',
        };

        $label = match ($document->status) {
            Document::STATUS_ACTIVE => 'Aktif',
            Document::STATUS_REVIEW_NEEDED => 'Perlu Tinjau Ulang',
            Document::STATUS_EXPIRED => 'Kedaluwarsa',
            Document::STATUS_ARCHIVED => 'Diarsipkan',
            default => 'Tidak Diketahui',
        };

        return [
            'archive_code' => $archive->getArchiveCode(),
            'access_level' => $archive->getAccessLevel(),
            'security_label' => $archive->getSecurityLabel(),
            'status_key' => $document->status,
            'status_label' => $label,
            'badge_class' => $badgeClass,
            'needs_attention' => $document->isExpired() || $document->isExpiringSoon(),
            'last_updated_by' => $document->updater?->name ?? $document->uploader?->name ?? 'Sistem',
            'review_due_at' => $document->review_due_at?->format('d M Y'),
            'expires_at' => $document->expires_at?->format('d M Y'),
        ];
    }

    private function determineStatusFromDates(Carbon $expiresAt, Carbon $reviewDueAt, ?string $requestedStatus): string
    {
        if ($requestedStatus === Document::STATUS_ARCHIVED) {
            return Document::STATUS_ARCHIVED;
        }

        if ($expiresAt->isPast()) {
            return Document::STATUS_EXPIRED;
        }

        if ($reviewDueAt->lte(now()->addDays(30))) {
            return Document::STATUS_REVIEW_NEEDED;
        }

        return $requestedStatus ?: Document::STATUS_ACTIVE;
    }
}
