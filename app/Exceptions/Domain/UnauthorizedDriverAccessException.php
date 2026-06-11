<?php

namespace App\Exceptions\Domain;

use RuntimeException;

class UnauthorizedDriverAccessException extends RuntimeException
{
    public function __construct(string $message = 'Driver tidak memiliki akses ke order ini.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 403;
    }
}
