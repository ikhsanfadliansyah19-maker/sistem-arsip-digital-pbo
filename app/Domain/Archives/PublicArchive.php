<?php

namespace App\Domain\Archives;

use App\Models\User;

/**
 * Materi 6 & 7 (Inheritance & Polymorphism):
 * Representasi Arsip Publik dengan akses terbuka untuk seluruh pengguna terautentikasi.
 */
class PublicArchive extends ArchiveFile
{
    public function getAccessLevel(): string
    {
        return 'Public';
    }

    public function canBeAccessedBy(User $user): bool
    {
        return $user->is_active;
    }

    public function getStorageDirectory(): string
    {
        return 'archives/public';
    }

    public function getSecurityLabel(): string
    {
        return 'Arsip Publik (Terbuka)';
    }
}
