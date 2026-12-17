<?php

namespace App\Exceptions;

use RuntimeException;

class ArchiveNotFoundException extends RuntimeException
{
    public function __construct(string $message = 'Dokumen arsip tidak ditemukan atau berkas fisiknya tidak tersedia.')
    {
        parent::__construct($message, 404);
    }
}
