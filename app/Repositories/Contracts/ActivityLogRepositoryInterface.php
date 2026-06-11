<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ActivityLogRepositoryInterface
{
    public function create(array $data): object;

    public function log(array $data): object;

    public function getByUser(int $userId, int $perPage = 20): LengthAwarePaginator;

    public function getBySubject(string $subjectType, int $subjectId, int $perPage = 20): LengthAwarePaginator;

    public function getByAction(string $action, int $perPage = 20): LengthAwarePaginator;
}
