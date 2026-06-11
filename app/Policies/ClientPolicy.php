<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
            UserRole::DISPATCHER,
            UserRole::MANAJER,
        ]);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Client $client): bool
    {
        // SUPERADMIN, ADMIN, DISPATCHER, MANAJER: can view all
        if (in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
            UserRole::DISPATCHER,
            UserRole::MANAJER,
        ])) {
            return true;
        }

        // KLIEN: can only view their own profile
        if ($user->role === UserRole::KLIEN) {
            return $client->id === $user->client?->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
        ]);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Client $client): bool
    {
        // SUPERADMIN, ADMIN: can update all
        if (in_array($user->role, [UserRole::SUPERADMIN, UserRole::ADMIN])) {
            return true;
        }

        // KLIEN: can update their own profile (limited fields)
        if ($user->role === UserRole::KLIEN) {
            return $client->id === $user->client?->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Client $client): bool
    {
        return in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
        ]);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Client $client): bool
    {
        return $user->role === UserRole::SUPERADMIN;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Client $client): bool
    {
        return $user->role === UserRole::SUPERADMIN;
    }
}
