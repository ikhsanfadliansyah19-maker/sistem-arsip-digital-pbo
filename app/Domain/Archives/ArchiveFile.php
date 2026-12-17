<?php

namespace App\Domain\Archives;

use App\Interfaces\ArchivableInterface;
use App\Models\Document;
use App\Models\User;

/**
 * Materi 6 & 8 (Inheritance & Abstraction):
 * Parent abstract class untuk seluruh tipe arsip digital.
 * Tidak dapat diinstansiasi langsung (new ArchiveFile(...)).
 */
abstract class ArchiveFile implements ArchivableInterface
{
    /**
     * Materi 5 (Encapsulation): properti dilindungi agar hanya diakses via getter/setter.
     */
    protected Document $document;

    private string $archiveCode;

    private string $status;

    private ?User $actor;

    /** @var list<string> */
    private array $sessionAuditBuffer = [];

    /**
     * Materi 4 (Constructor): menginisialisasi objek arsip dari model Eloquent Document.
     */
    public function __construct(Document $document, ?User $actor = null)
    {
        $this->document = $document;
        $this->archiveCode = $document->archive_number;
        $this->status = $document->status;
        $this->actor = $actor;
        $this->sessionAuditBuffer[] = 'Objek arsip diinisialisasi: '.$this->archiveCode;
    }

    /**
     * Materi 4 (Destructor): membersihkan buffer sementara saat siklus hidup objek berakhir.
     */
    public function __destruct()
    {
        $this->sessionAuditBuffer = [];
    }

    /**
     * Materi 10 (Static Method): helper statis untuk menghasilkan nomor arsip otomatis.
     */
    public static function generateArchiveCode(string $archiveType, ?int $sequence = null, ?string $categoryCode = null): string
    {
        $typePrefix = $archiveType === Document::TYPE_CONFIDENTIAL ? 'RHS' : 'PUB';
        $catSegment = $categoryCode ? strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $categoryCode) ?: 'DOC').'-' : '';
        $seqNumber = $sequence ?? random_int(1000, 9999);

        return sprintf('ARS-%s-%s%s-%04d', $typePrefix, $catSegment, now()->format('Y'), $seqNumber);
    }

    /**
     * Materi 10 (Final Method): kebijakan disk penyimpanan privat tidak boleh diubah oleh child class.
     */
    final public function getStorageDisk(): string
    {
        return 'local';
    }

    /**
     * Materi 8 (Abstract Methods): wajib diimplementasikan oleh PublicArchive dan ConfidentialArchive.
     */
    abstract public function getAccessLevel(): string;

    abstract public function canBeAccessedBy(User $user): bool;

    abstract public function getStorageDirectory(): string;

    abstract public function getSecurityLabel(): string;

    public function getDocument(): Document
    {
        return $this->document;
    }

    public function getArchiveCode(): string
    {
        return $this->archiveCode;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
        $this->document->status = $status;
        $this->sessionAuditBuffer[] = 'Status diubah menjadi: '.$status;
    }

    public function getActor(): ?User
    {
        return $this->actor;
    }

    /**
     * Implementasi kontrak ArchivableInterface::archive().
     *
     * @return array<string, mixed>
     */
    public function archive(): array
    {
        $this->setStatus(Document::STATUS_ARCHIVED);
        $this->document->save();

        return [
            'archive_code' => $this->getArchiveCode(),
            'access_level' => $this->getAccessLevel(),
            'status' => $this->getStatus(),
            'archived_at' => now()->toDateTimeString(),
        ];
    }

    /**
     * Implementasi kontrak ArchivableInterface::restore().
     *
     * @return array<string, mixed>
     */
    public function restore(): array
    {
        if ($this->document->trashed()) {
            $this->document->restore();
        }

        $this->setStatus(Document::STATUS_ACTIVE);
        $this->document->save();

        return [
            'archive_code' => $this->getArchiveCode(),
            'access_level' => $this->getAccessLevel(),
            'status' => $this->getStatus(),
            'restored_at' => now()->toDateTimeString(),
        ];
    }
}
