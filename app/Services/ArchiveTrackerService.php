<?php

namespace App\Services;

use App\Domain\Archives\ArchiveManager;
use App\Exceptions\ArchiveNotFoundException;
use App\Models\ArchiveHistory;
use App\Models\Document;
use App\Models\User;
use App\Traits\ArchiveLoggerTrait;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ArchiveTrackerService
{
    use ArchiveLoggerTrait;

    public function __construct(
        private readonly ArchiveManager $archiveManager
    ) {}

    /**
     * Mengambil riwayat aktivitas arsip dengan filter dan pembatasan hak akses.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getHistories(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = ArchiveHistory::query()->with(['user', 'document']);

        if (! $user->isAdmin()) {
            $query->where(function (Builder $sub) use ($user): void {
                $sub->where('user_id', $user->id)
                    ->orWhereHas('document', function (Builder $docQuery) use ($user): void {
                        $docQuery->withTrashed()->where(function (Builder $inner) use ($user): void {
                            $inner->where('archive_type', Document::TYPE_PUBLIC)
                                ->orWhere('uploaded_by', $user->id);
                        });
                    });
            });
        }

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function (Builder $sub) use ($search): void {
                $sub->where('document_title', 'like', "%{$search}%")
                    ->orWhere('archive_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()->paginate(15)->withQueryString();
    }

    /**
     * Mengambil data lengkap untuk halaman Smart Archive Tracker:
     * notifikasi dokumen perlu tinjau/kedaluwarsa, status semua dokumen, dan timeline terpilih.
     *
     * @return array<string, mixed>
     */
    public function getTrackerOverview(User $user, ?int $selectedDocumentId = null): array
    {
        $baseQuery = Document::query()->with(['category', 'classification', 'uploader', 'updater', 'histories.user']);

        if (! $user->isAdmin()) {
            $baseQuery->where(function (Builder $sub) use ($user): void {
                $sub->where('archive_type', Document::TYPE_PUBLIC)
                    ->orWhere('uploaded_by', $user->id);
            });
        }

        /** @var Collection<int, Document> $allDocs */
        $allDocs = (clone $baseQuery)->latest('updated_at')->get();

        $attentionDocs = $allDocs->filter(fn (Document $doc) => $doc->isExpired() || $doc->isExpiringSoon())->values();

        $selectedDocument = null;
        if ($selectedDocumentId !== null) {
            $selectedDocument = $allDocs->firstWhere('id', $selectedDocumentId);
        }
        $selectedDocument ??= $attentionDocs->first() ?? $allDocs->first();

        $trackedRows = $allDocs->take(20)->map(function (Document $doc): array {
            return [
                'document' => $doc,
                'tracker' => $this->archiveManager->getArchiveStatus($doc),
            ];
        });

        return [
            'attentionDocs' => $attentionDocs,
            'trackedRows' => $trackedRows,
            'selectedDocument' => $selectedDocument,
            'summary' => [
                'total' => $allDocs->count(),
                'active' => $allDocs->where('status', Document::STATUS_ACTIVE)->count(),
                'review_needed' => $allDocs->where('status', Document::STATUS_REVIEW_NEEDED)->count(),
                'expired' => $allDocs->where('status', Document::STATUS_EXPIRED)->count(),
                'archived' => $allDocs->where('status', Document::STATUS_ARCHIVED)->count(),
            ],
        ];
    }

    /**
     * Menandai dokumen sudah ditinjau ulang dan memperbarui jadwal tinjau berikutnya.
     */
    public function markAsReviewed(int $documentId, User $actor): Document
    {
        $document = Document::with(['classification', 'uploader', 'updater'])->find($documentId);

        if (! $document) {
            throw new ArchiveNotFoundException("Dokumen dengan ID #{$documentId} tidak ditemukan.");
        }

        $this->archiveManager->assertCanManage($document, $actor);

        return DB::transaction(function () use ($document, $actor): Document {
            $retentionYears = max(1, (int) ($document->classification?->retention_years ?? 5));
            $nextReview = now()->addYear();
            $nextExpires = $document->expires_at && $document->expires_at->isFuture()
                ? $document->expires_at
                : now()->addYears($retentionYears);

            if ($nextReview->gt($nextExpires)) {
                $nextReview = $nextExpires->copy()->subDays(30);
            }

            $document->status = Document::STATUS_ACTIVE;
            $document->review_due_at = $nextReview->toDateString();
            $document->expires_at = $nextExpires->toDateString();
            $document->updated_by = $actor->id;
            $document->save();

            $this->logArchiveActivity(
                $document,
                $actor,
                ArchiveHistory::ACTION_UPDATED,
                'Dokumen ditinjau ulang melalui Smart Archive Tracker. Jatuh tempo tinjau berikutnya: '.$nextReview->format('d M Y').'.',
                [
                    'tracker_review' => true,
                    'next_review_due_at' => $nextReview->toDateString(),
                    'next_expires_at' => $nextExpires->toDateString(),
                ]
            );

            return $document->fresh(['category', 'classification', 'uploader', 'updater']);
        });
    }
}
