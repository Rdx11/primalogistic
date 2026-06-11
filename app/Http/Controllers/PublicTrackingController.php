<?php

namespace App\Http\Controllers;

use App\Exceptions\Domain\OrderNotFoundException;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicTrackingController extends Controller
{
    public function __construct(
        private readonly TrackingService $trackingService
    ) {}

    public function index(): Response
    {
        return Inertia::render('Public/Tracking', [
            'tracking' => null,
            'orderCode' => null,
            'error' => null,
        ]);
    }

    public function show(string $orderCode): Response
    {
        try {
            $trackingData = $this->trackingService->getPublicTrackingInfo($orderCode);

            return Inertia::render('PublicTracking', [
                'tracking' => $trackingData,
                'orderCode' => $orderCode,
                'error' => null,
            ]);
        } catch (OrderNotFoundException $e) {
            return Inertia::render('PublicTracking', [
                'tracking' => null,
                'orderCode' => $orderCode,
                'error' => 'Order dengan kode tracking ini tidak ditemukan. Pastikan Anda memasukkan kode yang benar.',
            ]);
        }
    }
}
