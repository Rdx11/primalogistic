<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exports\DeliveryReportExport;
use App\Exports\OrdersExport;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

class ReportService
{
    /**
     * Generate Order Report Data
     */
    public function getOrderReportData(array $filters = []): Collection
    {
        $query = Order::query()
            ->with(['client:id,company_name', 'materialType:id,name', 'activeAssignment.driver.user:id,name'])
            ->select([
                'id',
                'order_code',
                'client_id',
                'material_type_id',
                'origin_address',
                'destination_address',
                'weight_kg',
                'status',
                'scheduled_at',
                'delivered_at',
                'created_at',
            ]);

        // Apply filters
        if (isset($filters['status']) && !empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['client_id']) && !empty($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }

        if (isset($filters['from_date']) && !empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date']) && !empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        return $query->latest()->get();
    }

    /**
     * Generate Delivery Report Data
     */
    public function getDeliveryReportData(array $filters = []): Collection
    {
        $query = Order::query()
            ->with([
                'client:id,company_name',
                'materialType:id,name',
                'activeAssignment.driver.user:id,name',
                'activeAssignment.vehicle:id,plate_number',
            ])
            ->select([
                'id',
                'order_code',
                'client_id',
                'material_type_id',
                'origin_address',
                'destination_address',
                'weight_kg',
                'scheduled_at',
                'delivered_at',
            ])
            ->where('status', OrderStatus::DELIVERED);

        // Apply filters
        if (isset($filters['client_id']) && !empty($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }

        if (isset($filters['from_date']) && !empty($filters['from_date'])) {
            $query->whereDate('delivered_at', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date']) && !empty($filters['to_date'])) {
            $query->whereDate('delivered_at', '<=', $filters['to_date']);
        }

        return $query->orderBy('delivered_at', 'desc')->get();
    }

    /**
     * Generate KPI Summary
     */
    public function getKpiSummary(array $filters = []): array
    {
        $query = Order::query();

        // Apply date filters
        if (isset($filters['from_date']) && !empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date']) && !empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        $total = (clone $query)->count();
        $delivered = (clone $query)->where('status', OrderStatus::DELIVERED)->count();
        $onTimeDelivery = (clone $query)
            ->where('status', OrderStatus::DELIVERED)
            ->whereColumn('delivered_at', '<=', 'scheduled_at')
            ->count();

        return [
            'total_orders' => $total,
            'pending' => (clone $query)->where('status', OrderStatus::PENDING)->count(),
            'confirmed' => (clone $query)->where('status', OrderStatus::CONFIRMED)->count(),
            'assigned' => (clone $query)->where('status', OrderStatus::ASSIGNED)->count(),
            'on_delivery' => (clone $query)->where('status', OrderStatus::ON_DELIVERY)->count(),
            'delivered' => $delivered,
            'cancelled' => (clone $query)->where('status', OrderStatus::CANCELLED)->count(),
            'on_time_delivery' => $onTimeDelivery,
            'on_time_percentage' => $delivered > 0 ? round(($onTimeDelivery / $delivered) * 100, 2) : 0,
            'total_weight_kg' => (clone $query)->sum('weight_kg'),
        ];
    }

    /**
     * Export Orders to Excel
     */
    public function exportOrdersToExcel(array $filters = [])
    {
        $filename = 'laporan-order-' . now()->format('Y-m-d-His') . '.xlsx';
        
        return Excel::download(new OrdersExport($filters), $filename);
    }

    /**
     * Export Delivery Report to Excel
     */
    public function exportDeliveryReportToExcel(array $filters = [])
    {
        $filename = 'laporan-pengiriman-' . now()->format('Y-m-d-His') . '.xlsx';
        
        return Excel::download(new DeliveryReportExport($filters), $filename);
    }

    /**
     * Export Orders to PDF
     */
    public function exportOrdersToPdf(array $filters = [])
    {
        $orders = $this->getOrderReportData($filters);
        $kpi = $this->getKpiSummary($filters);

        $pdf = Pdf::loadView('reports.orders-pdf', [
            'orders' => $orders,
            'kpi' => $kpi,
            'filters' => $filters,
            'generated_at' => now(),
        ]);

        $pdf->setPaper('a4', 'landscape');

        $filename = 'laporan-order-' . now()->format('Y-m-d-His') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Export Delivery Report to PDF
     */
    public function exportDeliveryReportToPdf(array $filters = [])
    {
        $orders = $this->getDeliveryReportData($filters);
        $kpi = $this->getKpiSummary($filters);

        $pdf = Pdf::loadView('reports.delivery-pdf', [
            'orders' => $orders,
            'kpi' => $kpi,
            'filters' => $filters,
            'generated_at' => now(),
        ]);

        $pdf->setPaper('a4', 'landscape');

        $filename = 'laporan-pengiriman-' . now()->format('Y-m-d-His') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Get Driver Performance Report
     */
    public function getDriverPerformanceReport(array $filters = []): Collection
    {
        $query = Order::query()
            ->with(['activeAssignment.driver.user:id,name'])
            ->select([
                'id',
                'status',
                'scheduled_at',
                'delivered_at',
            ])
            ->whereHas('activeAssignment')
            ->where('status', OrderStatus::DELIVERED);

        // Apply date filters
        if (isset($filters['from_date']) && !empty($filters['from_date'])) {
            $query->whereDate('delivered_at', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date']) && !empty($filters['to_date'])) {
            $query->whereDate('delivered_at', '<=', $filters['to_date']);
        }

        $orders = $query->get();

        // Group by driver and calculate metrics
        return $orders->groupBy(function ($order) {
            return $order->activeAssignment->driver->user->id;
        })->map(function ($driverOrders, $userId) {
            $driver = $driverOrders->first()->activeAssignment->driver;
            $onTime = $driverOrders->filter(fn($o) => $o->delivered_at <= $o->scheduled_at)->count();
            $total = $driverOrders->count();

            return [
                'driver_id' => $driver->id,
                'driver_name' => $driver->user->name,
                'total_deliveries' => $total,
                'on_time_deliveries' => $onTime,
                'late_deliveries' => $total - $onTime,
                'on_time_percentage' => $total > 0 ? round(($onTime / $total) * 100, 2) : 0,
            ];
        })->sortByDesc('total_deliveries')->values();
    }
}
