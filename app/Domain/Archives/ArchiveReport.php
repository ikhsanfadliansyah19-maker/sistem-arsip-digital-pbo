<?php

namespace App\Domain\Archives;

use App\Models\Document;
use Illuminate\Support\Collection;

/**
 * Materi 1, 2, 3, & 5:
 * Custom domain object untuk mengolah data laporan arsip secara terenkapsulasi.
 */
class ArchiveReport
{
    private string $title;

    /** @var Collection<int, Document> */
    private Collection $documents;

    private string $generatedAt;

    /**
     * @param  Collection<int, Document>  $documents
     */
    public function __construct(Collection $documents, string $title = 'Laporan Rekapitulasi Arsip Digital')
    {
        $this->documents = $documents;
        $this->title = $title;
        $this->generatedAt = now()->format('d M Y H:i');
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getGeneratedAt(): string
    {
        return $this->generatedAt;
    }

    public function getTotalCount(): int
    {
        return $this->documents->count();
    }

    public function getPublicCount(): int
    {
        return $this->documents->where('archive_type', Document::TYPE_PUBLIC)->count();
    }

    public function getConfidentialCount(): int
    {
        return $this->documents->where('archive_type', Document::TYPE_CONFIDENTIAL)->count();
    }

    /**
     * @return array<string, int>
     */
    public function getCategoryBreakdown(): array
    {
        return $this->documents
            ->groupBy(fn (Document $doc) => $doc->category?->name ?? 'Tanpa Kategori')
            ->map(fn (Collection $group) => $group->count())
            ->toArray();
    }

    /**
     * @return array<string, int>
     */
    public function getClassificationBreakdown(): array
    {
        return $this->documents
            ->groupBy(fn (Document $doc) => $doc->classification?->name ?? 'Tanpa Klasifikasi')
            ->map(fn (Collection $group) => $group->count())
            ->toArray();
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'generated_at' => $this->generatedAt,
            'total_documents' => $this->getTotalCount(),
            'public_documents' => $this->getPublicCount(),
            'confidential_documents' => $this->getConfidentialCount(),
            'by_category' => $this->getCategoryBreakdown(),
            'by_classification' => $this->getClassificationBreakdown(),
            'documents' => $this->documents,
        ];
    }
}
