<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Services as Singletons
        $this->app->singleton(\App\Services\OrderService::class);
        $this->app->singleton(\App\Services\OrderStatusService::class);
        $this->app->singleton(\App\Services\OrderAssignmentService::class);
        $this->app->singleton(\App\Services\DocumentService::class);
        $this->app->singleton(\App\Services\ReportService::class);

        // Register Repository Interfaces
        $this->app->bind(
            \App\Repositories\Contracts\OrderRepositoryInterface::class,
            \App\Repositories\Eloquent\OrderRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\DriverRepositoryInterface::class,
            \App\Repositories\Eloquent\DriverRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\VehicleRepositoryInterface::class,
            \App\Repositories\Eloquent\VehicleRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\DocumentRepositoryInterface::class,
            \App\Repositories\Eloquent\DocumentRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\TrackingLogRepositoryInterface::class,
            \App\Repositories\Eloquent\TrackingLogRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\ActivityLogRepositoryInterface::class,
            \App\Repositories\Eloquent\ActivityLogRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\OrderAssignmentRepositoryInterface::class,
            \App\Repositories\Eloquent\OrderAssignmentRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\ClientRepositoryInterface::class,
            \App\Repositories\Eloquent\ClientRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\CarrierRepositoryInterface::class,
            \App\Repositories\Eloquent\CarrierRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\DeliveryRepositoryInterface::class,
            \App\Repositories\Eloquent\DeliveryRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\MaterialTypeRepositoryInterface::class,
            \App\Repositories\Eloquent\MaterialTypeRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->registerPolicies();
    }

    /**
     * Register model policies
     */
    protected function registerPolicies(): void
    {
        \Illuminate\Support\Facades\Gate::policy(\App\Models\User::class, \App\Policies\UserPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Order::class, \App\Policies\OrderPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Document::class, \App\Policies\DocumentPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Driver::class, \App\Policies\DriverPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Vehicle::class, \App\Policies\VehiclePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Client::class, \App\Policies\ClientPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Carrier::class, \App\Policies\CarrierPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\MaterialType::class, \App\Policies\MaterialTypePolicy::class);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
