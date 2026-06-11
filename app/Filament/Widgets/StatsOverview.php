<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Driver;
use App\Models\Order;
use App\Models\Vehicle;
use App\Services\ReportService;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $reportService = app(ReportService::class);
        
        // Get KPI summary for current month
        $kpi = $reportService->getKpiSummary([
            'from_date' => now()->startOfMonth()->toDateString(),
            'to_date' => now()->toDateString(),
        ]);

        // Additional real-time stats
        $activeDrivers = Driver::active()->count();
        $availableVehicles = Vehicle::available()->count();
        
        // Calculate trend for total orders (vs last month)
        $lastMonthOrders = Order::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        $ordersTrend = $lastMonthOrders > 0 
            ? round((($kpi['total_orders'] - $lastMonthOrders) / $lastMonthOrders) * 100, 1)
            : 0;

        return [
            Stat::make('Total Order Bulan Ini', $kpi['total_orders'])
                ->description($ordersTrend > 0 
                    ? "↑ {$ordersTrend}% dari bulan lalu" 
                    : ($ordersTrend < 0 ? "↓ " . abs($ordersTrend) . "% dari bulan lalu" : 'Sama dengan bulan lalu'))
                ->descriptionIcon($ordersTrend > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color('primary')
                ->chart([20, 25, 30, 28, 35, 40, $kpi['total_orders']]),
                
            Stat::make('Sedang Dikirim', $kpi['on_delivery'])
                ->description('Order dalam pengiriman')
                ->descriptionIcon('heroicon-m-truck')
                ->color('warning'),
                
            Stat::make('Terkirim', $kpi['delivered'])
                ->description("On-time: {$kpi['on_time_percentage']}%")
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([$kpi['on_time_delivery'], $kpi['delivered'] - $kpi['on_time_delivery']]),
                
            Stat::make('Pending & Confirmed', $kpi['pending'] + $kpi['confirmed'])
                ->description('Menunggu assignment')
                ->descriptionIcon('heroicon-m-clock')
                ->color('gray'),
                
            Stat::make('Driver Aktif', $activeDrivers)
                ->description('Driver tersedia saat ini')
                ->descriptionIcon('heroicon-m-user-circle')
                ->color('info'),
                
            Stat::make('Total Berat', number_format($kpi['total_weight_kg'], 0))
                ->description('Kg material bulan ini')
                ->descriptionIcon('heroicon-m-scale')
                ->color('success'),
        ];
    }
}
