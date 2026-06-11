<?php

namespace App\Providers;

use App\Events\DeliveryProofUploaded;
use App\Events\OrderAssigned;
use App\Events\OrderCancelled;
use App\Events\OrderConfirmed;
use App\Events\OrderCreated;
use App\Events\OrderDelivered;
use App\Events\OrderStatusUpdated;
use App\Listeners\LogOrderAssignedActivity;
use App\Listeners\LogOrderCancelledActivity;
use App\Listeners\LogOrderCreatedActivity;
use App\Listeners\LogOrderStatusUpdatedActivity;
use App\Listeners\SendOrderAssignedNotification;
use App\Listeners\SendOrderAssignedNotificationToDriver;
use App\Listeners\SendOrderCreatedNotification;
use App\Listeners\SendOrderCreatedNotificationToAdmin;
use App\Listeners\SendOrderDeliveredNotification;
use App\Listeners\SendOrderStatusUpdatedNotification;
use App\Listeners\UpdateVehicleStatusOnAssigned;
use App\Listeners\UpdateVehicleStatusOnDelivered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        OrderCreated::class => [
            LogOrderCreatedActivity::class,
            SendOrderCreatedNotification::class,
        ],

        OrderConfirmed::class => [
            LogOrderStatusUpdatedActivity::class,
        ],

        OrderAssigned::class => [
            LogOrderAssignedActivity::class,
            SendOrderAssignedNotification::class,
            UpdateVehicleStatusOnAssigned::class,
        ],

        OrderStatusUpdated::class => [
            LogOrderStatusUpdatedActivity::class,
            SendOrderStatusUpdatedNotification::class,
        ],

        OrderDelivered::class => [
            UpdateVehicleStatusOnDelivered::class,
            SendOrderDeliveredNotification::class,
        ],

        OrderCancelled::class => [
            LogOrderCancelledActivity::class,
        ],

        DeliveryProofUploaded::class => [
            // Opsional: tambahkan listener untuk notifikasi admin
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
