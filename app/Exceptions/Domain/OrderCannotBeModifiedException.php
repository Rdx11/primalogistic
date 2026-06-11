<?php

namespace App\Exceptions\Domain;

use App\Enums\OrderStatus;
use RuntimeException;

class OrderCannotBeModifiedException extends RuntimeException
{
    public function __construct(string $message = 'Order tidak dapat diubah pada status saat ini.')
    {
        parent::__construct($message);
    }

    public static function fromStatus(OrderStatus $status): self
    {
        return new self("Order dengan status {$status->label()} tidak dapat diubah.");
    }

    public function getStatusCode(): int
    {
        return 422;
    }
}
