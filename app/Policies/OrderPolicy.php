<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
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
    public function view(User $user, Order $order): bool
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

        // DRIVER: can only view assigned orders
        if ($user->role === UserRole::DRIVER) {
            return $order->activeAssignment && 
                   $order->activeAssignment->driver_id === $user->driver?->id;
        }

        // KLIEN: can only view their own orders
        if ($user->role === UserRole::KLIEN) {
            return $order->client_id === $user->client?->id;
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
            UserRole::DISPATCHER,
        ]);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        // Cannot update if delivered or cancelled
        if (in_array($order->status, [OrderStatus::DELIVERED, OrderStatus::CANCELLED])) {
            return false;
        }

        // SUPERADMIN, ADMIN: can update all orders
        if (in_array($user->role, [UserRole::SUPERADMIN, UserRole::ADMIN])) {
            return true;
        }

        // DISPATCHER: can update orders
        if ($user->role === UserRole::DISPATCHER) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        // Only SUPERADMIN and ADMIN can delete
        if (!in_array($user->role, [UserRole::SUPERADMIN, UserRole::ADMIN])) {
            return false;
        }

        // Cannot delete if delivered
        if ($order->status === OrderStatus::DELIVERED) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        return in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
        ]);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return $user->role === UserRole::SUPERADMIN;
    }

    /**
     * Determine whether the user can assign driver to order.
     */
    public function assignDriver(User $user, Order $order): bool
    {
        return in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
            UserRole::DISPATCHER,
        ]);
    }

    /**
     * Determine whether the user can update order status.
     */
    public function updateStatus(User $user, Order $order): bool
    {
        // SUPERADMIN, ADMIN, DISPATCHER: can update status
        if (in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
            UserRole::DISPATCHER,
        ])) {
            return true;
        }

        // DRIVER: can update status for assigned orders only
        if ($user->role === UserRole::DRIVER) {
            return $order->activeAssignment && 
                   $order->activeAssignment->driver_id === $user->driver?->id;
        }

        return false;
    }

    /**
     * Determine whether the user can cancel order.
     */
    public function cancel(User $user, Order $order): bool
    {
        // Cannot cancel if already delivered
        if ($order->status === OrderStatus::DELIVERED) {
            return false;
        }

        return in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
            UserRole::DISPATCHER,
        ]);
    }

    /**
     * Determine whether the user can upload documents for order.
     */
    public function uploadDocument(User $user, Order $order): bool
    {
        // SUPERADMIN, ADMIN, DISPATCHER: can upload
        if (in_array($user->role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN,
            UserRole::DISPATCHER,
        ])) {
            return true;
        }

        // DRIVER: can upload for assigned orders (POD)
        if ($user->role === UserRole::DRIVER) {
            return $order->activeAssignment && 
                   $order->activeAssignment->driver_id === $user->driver?->id;
        }

        return false;
    }
}
