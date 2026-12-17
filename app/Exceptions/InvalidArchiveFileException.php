<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidArchiveFileException extends RuntimeException
{
    public function __construct(string $message = 'File dokumen tidak valid. Gunakan format PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, JPG, atau PNG maksimal 10 MB.')
    {
        parent::__construct($message, 422);
    }
}
