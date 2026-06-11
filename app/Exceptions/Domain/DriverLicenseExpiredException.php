<?php

namespace App\Exceptions\Domain;

use RuntimeException;

class DriverLicenseExpiredException extends RuntimeException
{
    public function __construct(string $message = 'SIM driver sudah kadaluarsa dan tidak dapat ditugaskan.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 422;
    }
}
