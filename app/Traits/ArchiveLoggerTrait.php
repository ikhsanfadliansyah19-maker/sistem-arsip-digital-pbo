<?php

namespace App\Traits;

use App\Models\ArchiveHistory;
use App\Models\Document;
use App\Models\User;

trait ArchiveLoggerTrait
{
    /**
     * Mencatat seluruh aktivitas arsip ke tabel archive_histories.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function logArchiveActivity(
        Document $document,
        ?User $actor,
        string $action,
        string $description,
        array $metadata = []
    ): ArchiveHistory {
        return ArchiveHistory::create([
            'document_id' => $document->id,
            'user_id' => $actor?->id,
            'archive_number' => $document->archive_number,
            'document_title' => $document->title,
            'action' => $action,
            'description' => $description,
            'metadata' => array_merge([
                'archive_type' => $document->archive_type,
                'status' => $document->status,
                'recorded_at' => now()->toDateTimeString(),
            ], $metadata),
        ]);
    }
}
