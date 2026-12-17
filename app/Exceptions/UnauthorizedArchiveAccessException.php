<?php

namespace App\Exceptions;

use RuntimeException;

class UnauthorizedArchiveAccessException extends RuntimeException
{
    public function __construct(string $message = 'Anda tidak memiliki izin untuk mengakses atau mengelola arsip rahasia ini.')
    {
        parent::__construct($message, 403);
    }
}
