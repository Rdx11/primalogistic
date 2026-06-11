<?php

namespace App\Exceptions\Domain;

use RuntimeException;

class OrderAlreadyAssignedException extends RuntimeException
{
    public function __construct(string $message = 'Order sudah memiliki driver yang ditugaskan.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 422;
    }
}
