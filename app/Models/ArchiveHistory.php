<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'document_id',
    'user_id',
    'archive_number',
    'document_title',
    'action',
    'description',
    'metadata',
])]
class ArchiveHistory extends Model
{
    use HasFactory;

    public const ACTION_CREATED = 'created';

    public const ACTION_UPDATED = 'updated';

    public const ACTION_DELETED = 'deleted';

    public const ACTION_DOWNLOADED = 'downloaded';

    public const ACTION_CLASSIFIED = 'classified';

    public const ACTION_ARCHIVED = 'archived';

    public const ACTION_RESTORED = 'restored';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    /**
     * Relasi belongsTo: riwayat merujuk pada satu dokumen (termasuk soft-deleted).
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id')->withTrashed();
    }

    /**
     * Relasi belongsTo: riwayat dilakukan oleh satu pengguna.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
