<?php

namespace App\Models;

use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'archive_number',
    'title',
    'description',
    'document_date',
    'archive_type',
    'status',
    'review_due_at',
    'expires_at',
    'file_path',
    'original_filename',
    'mime_type',
    'file_size',
    'category_id',
    'classification_id',
    'uploaded_by',
    'updated_by',
])]
class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use HasFactory, SoftDeletes;

    public const TYPE_PUBLIC = 'public';

    public const TYPE_CONFIDENTIAL = 'confidential';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_REVIEW_NEEDED = 'review_needed';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_ARCHIVED = 'archived';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'document_date' => 'date',
            'review_due_at' => 'date',
            'expires_at' => 'date',
            'file_size' => 'integer',
        ];
    }

    /**
     * Relasi belongsTo: dokumen termasuk ke dalam satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Relasi belongsTo: dokumen memiliki satu klasifikasi arsip.
     */
    public function classification(): BelongsTo
    {
        return $this->belongsTo(Classification::class, 'classification_id');
    }

    /**
     * Relasi belongsTo: dokumen diunggah oleh satu pengguna.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Relasi belongsTo: dokumen terakhir diubah oleh seorang pengguna.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Relasi one-to-many: satu dokumen memiliki banyak catatan riwayat arsip.
     */
    public function histories(): HasMany
    {
        return $this->hasMany(ArchiveHistory::class, 'document_id')->latest();
    }

    public function isConfidential(): bool
    {
        return $this->archive_type === self::TYPE_CONFIDENTIAL;
    }

    public function isPublic(): bool
    {
        return $this->archive_type === self::TYPE_PUBLIC;
    }

    public function isExpired(): bool
    {
        return $this->status === self::STATUS_EXPIRED
            || ($this->expires_at !== null && $this->expires_at->isPast());
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        if ($this->status === self::STATUS_REVIEW_NEEDED) {
            return true;
        }

        if ($this->review_due_at !== null && $this->review_due_at->lte(now()->addDays($days))) {
            return true;
        }

        return $this->expires_at !== null && ! $this->expires_at->isPast() && $this->expires_at->lte(now()->addDays($days));
    }

    public function formattedFileSize(): string
    {
        $bytes = $this->file_size;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }
}
