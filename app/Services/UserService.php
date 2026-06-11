<?php

namespace App\Services;

use App\Exceptions\Domain\DriverNotAvailableException;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'] ?? null,
                'is_active' => true,
            ]);

            $user->assignRole($data['role']);

            if ($data['role'] === 'driver') {
                Driver::create([
                    'user_id' => $user->id,
                    'license_number' => $data['license_number'] ?? null,
                    'license_expiry' => $data['license_expiry'] ?? null,
                ]);
            }

            return $user;
        });
    }

    public function updateUser(int $userId, array $data): User
    {
        $user = User::findOrFail($userId);

        $user->update([
            'name' => $data['name'] ?? $user->name,
            'phone' => $data['phone'] ?? $user->phone,
            'is_active' => $data['is_active'] ?? $user->is_active,
        ]);

        return $user->fresh();
    }

    public function updatePassword(int $userId, string $newPassword): bool
    {
        return User::where('id', $userId)
            ->update(['password' => Hash::make($newPassword)]);
    }

    public function deactivateUser(int $userId): bool
    {
        $user = User::findOrFail($userId);

        if ($user->hasRole('driver')) {
            $driver = $user->driver;

            if ($driver && $driver->activeAssignment) {
                $activeOrder = $driver->activeAssignment->order;

                if ($activeOrder && $activeOrder->status->value === 'on_delivery') {
                    throw new DriverNotAvailableException(
                        'Driver sedang dalam pengiriman dan tidak dapat dinonaktifkan.'
                    );
                }
            }
        }

        return $user->update(['is_active' => false]);
    }

    public function assignRole(int $userId, string $role): User
    {
        $user = User::findOrFail($userId);
        $user->syncRoles([$role]);

        return $user;
    }
}
