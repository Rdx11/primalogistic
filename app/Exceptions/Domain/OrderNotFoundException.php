<?php

namespace App\Exceptions\Domain;

use RuntimeException;

class OrderNotFoundException extends RuntimeException
{
    public function __construct(string $message = 'Order tidak ditemukan.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 404;
    }
}
