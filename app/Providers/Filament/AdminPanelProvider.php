<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('PT Prima Anugerah Logistik')
            ->brandLogo(fn () => view('filament.admin.brand-logo'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('/logo/logo_primalogi.png'))
            ->colors([
                'primary' => Color::Blue,
            ])
            ->authGuard('web')
            ->viteTheme('resources/css/filament/admin/theme.css')
            // Sidebar Configuration
            ->sidebarCollapsibleOnDesktop()
            ->sidebarFullyCollapsibleOnDesktop()
            // Manual resource registration to ensure they are all loaded
            ->resources([
                \App\Filament\Resources\Orders\OrderResource::class,
                \App\Filament\Resources\Documents\DocumentResource::class,
                \App\Filament\Resources\Clients\ClientResource::class,
                \App\Filament\Resources\Carriers\CarrierResource::class,
                \App\Filament\Resources\Drivers\DriverResource::class,
                \App\Filament\Resources\Vehicles\VehicleResource::class,
                \App\Filament\Resources\Users\UserResource::class,
                \App\Filament\Resources\MaterialTypes\MaterialTypeResource::class,
            ])
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                \App\Filament\Widgets\StatsOverview::class,
                \App\Filament\Widgets\OrdersChart::class,
                \App\Filament\Widgets\OrderStatusChart::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->spa();
    }
}
