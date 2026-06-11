<?php

namespace App\Exceptions\Domain;

use RuntimeException;

class VehicleNotAvailableException extends RuntimeException
{
    public function __construct(string $message = 'Kendaraan tidak tersedia saat ini.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 422;
    }
}
