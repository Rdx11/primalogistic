<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
        ]);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // SUPERADMIN, ADMIN: can view all users
        if (in_array($user->role, [UserRole::SUPERADMIN, UserRole::ADMIN])) {
            return true;
        }

        // Users can view their own profile
        return $user->id === $model->id;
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
    public function update(User $user, User $model): bool
    {
        // SUPERADMIN: can update all users
        if ($user->role === UserRole::SUPERADMIN) {
            return true;
        }

        // ADMIN: can update users except SUPERADMIN
        if ($user->role === UserRole::ADMIN) {
            return $model->role !== UserRole::SUPERADMIN;
        }

        // Users can update their own profile (limited fields)
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Cannot delete self
        if ($user->id === $model->id) {
            return false;
        }

        // SUPERADMIN: can delete all users except themselves
        if ($user->role === UserRole::SUPERADMIN) {
            return true;
        }

        // ADMIN: can delete users except SUPERADMIN
        if ($user->role === UserRole::ADMIN) {
            return $model->role !== UserRole::SUPERADMIN;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return $user->role === UserRole::SUPERADMIN;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return $user->role === UserRole::SUPERADMIN && $user->id !== $model->id;
    }
}
