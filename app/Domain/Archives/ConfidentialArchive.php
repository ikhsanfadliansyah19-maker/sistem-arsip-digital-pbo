<?php

namespace App\Domain\Archives;

use App\Models\User;

/**
 * Materi 6, 7, & 10 (Inheritance, Polymorphism, & Final Class):
 * Class ini ditandai final agar aturan akses arsip rahasia tidak dapat diturunkan/dilonggarkan.
 */
final class ConfidentialArchive extends ArchiveFile
{
    public function getAccessLevel(): string
    {
        return 'Restricted';
    }

    public function canBeAccessedBy(User $user): bool
    {
        if (! $user->is_active) {
            return false;
        }

        return $user->isAdmin() || (int) $this->document->uploaded_by === (int) $user->id;
    }

    public function getStorageDirectory(): string
    {
        return 'archives/confidential';
    }

    public function getSecurityLabel(): string
    {
        return 'Arsip Rahasia (Terbatas)';
    }
}
