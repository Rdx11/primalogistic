<?php

namespace App\Repositories\Eloquent;

use App\Models\ActivityLog;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ActivityLogRepository implements ActivityLogRepositoryInterface
{
    public function create(array $data): object
    {
        return ActivityLog::create($data);
    }

    public function log(array $data): object
    {
        return $this->create($data);
    }

    public function getByUser(int $userId, int $perPage = 20): LengthAwarePaginator
    {
        return ActivityLog::where('user_id', $userId)
            ->latest('created_at')
            ->paginate($perPage);
    }

    public function getBySubject(string $subjectType, int $subjectId, int $perPage = 20): LengthAwarePaginator
    {
        return ActivityLog::where('subject_type', $subjectType)
            ->where('subject_id', $subjectId)
            ->latest('created_at')
            ->paginate($perPage);
    }

    public function getByAction(string $action, int $perPage = 20): LengthAwarePaginator
    {
        return ActivityLog::where('action', $action)
            ->latest('created_at')
            ->paginate($perPage);
    }
}
