<?php

namespace App\Exceptions\Domain;

use RuntimeException;

class DriverNotAvailableException extends RuntimeException
{
    public function __construct(string $message = 'Driver tidak tersedia untuk pengiriman saat ini.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 422;
    }
}
