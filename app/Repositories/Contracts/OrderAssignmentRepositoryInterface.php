<?php

namespace App\Repositories\Contracts;

interface OrderAssignmentRepositoryInterface
{
    public function create(array $data): object;

    public function deactivateActiveAssignments(int $orderId): bool;

    public function getActiveAssignment(int $orderId): ?object;
}
