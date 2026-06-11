<?php

namespace App\Exceptions\Domain;

use App\Enums\DocumentType;
use RuntimeException;

class DocumentAlreadyExistsException extends RuntimeException
{
    public function __construct(string $message = 'Dokumen dengan tipe ini sudah ada untuk order ini.')
    {
        parent::__construct($message);
    }

    public static function ofType(DocumentType $type): self
    {
        return new self("{$type->label()} sudah dibuat untuk order ini.");
    }

    public function getStatusCode(): int
    {
        return 422;
    }
}
