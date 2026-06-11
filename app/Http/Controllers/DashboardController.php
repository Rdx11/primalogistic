<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {}

    public function index(): Response
    {
        $kpiData = $this->reportService->getKpiSummary();
        $recentOrders = $this->reportService->getRecentOrders(limit: 5);
        $ordersByMonth = $this->reportService->getOrdersPerMonth();
        $onTimeRate = $this->reportService->getOnTimeDeliveryRate();

        return Inertia::render('Dashboard/Index', [
            'kpi' => $kpiData,
            'recentOrders' => $recentOrders,
            'ordersByMonth' => $ordersByMonth,
            'onTimeRate' => $onTimeRate,
        ]);
    }
}
