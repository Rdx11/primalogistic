<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    /**
     * Order Report Page
     */
    public function orders(Request $request)
    {
        $filters = $request->only(['status', 'client_id', 'from_date', 'to_date']);
        
        return inertia('Reports/Orders', [
            'filters' => $filters,
        ]);
    }

    /**
     * Delivery Report Page
     */
    public function deliveries(Request $request)
    {
        $filters = $request->only(['client_id', 'from_date', 'to_date']);
        
        return inertia('Reports/Deliveries', [
            'filters' => $filters,
        ]);
    }

    /**
     * Driver Performance Report Page
     */
    public function driverPerformance(Request $request)
    {
        $filters = $request->only(['from_date', 'to_date']);
        $data = $this->reportService->getDriverPerformanceReport($filters);
        
        return inertia('Reports/DriverPerformance', [
            'drivers' => $data,
            'filters' => $filters,
        ]);
    }

    /**
     * Export Orders to Excel
     */
    public function exportOrdersExcel(Request $request)
    {
        $filters = $request->only(['status', 'client_id', 'from_date', 'to_date']);
        
        return $this->reportService->exportOrdersToExcel($filters);
    }

    /**
     * Export Orders to PDF
     */
    public function exportOrdersPdf(Request $request)
    {
        $filters = $request->only(['status', 'client_id', 'from_date', 'to_date']);
        
        return $this->reportService->exportOrdersToPdf($filters);
    }

    /**
     * Export Delivery Report to Excel
     */
    public function exportDeliveriesExcel(Request $request)
    {
        $filters = $request->only(['client_id', 'from_date', 'to_date']);
        
        return $this->reportService->exportDeliveryReportToExcel($filters);
    }

    /**
     * Export Delivery Report to PDF
     */
    public function exportDeliveriesPdf(Request $request)
    {
        $filters = $request->only(['client_id', 'from_date', 'to_date']);
        
        return $this->reportService->exportDeliveryReportToPdf($filters);
    }

    /**
     * Get KPI Summary (API for dashboard)
     */
    public function kpiSummary(Request $request)
    {
        $filters = $request->only(['from_date', 'to_date']);
        $data = $this->reportService->getKpiSummary($filters);
        
        return response()->json($data);
    }
}
