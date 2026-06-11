<?php

namespace App\Exports;

use App\Enums\OrderStatus;
use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DeliveryReportExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * Query builder - only delivered orders
     */
    public function query()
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
        if (isset($this->filters['client_id']) && !empty($this->filters['client_id'])) {
            $query->where('client_id', $this->filters['client_id']);
        }

        if (isset($this->filters['from_date']) && !empty($this->filters['from_date'])) {
            $query->whereDate('delivered_at', '>=', $this->filters['from_date']);
        }

        if (isset($this->filters['to_date']) && !empty($this->filters['to_date'])) {
            $query->whereDate('delivered_at', '<=', $this->filters['to_date']);
        }

        return $query->orderBy('delivered_at', 'desc');
    }

    /**
     * Column headings
     */
    public function headings(): array
    {
        return [
            'Kode Order',
            'Klien',
            'Material',
            'Berat (Kg)',
            'Asal',
            'Tujuan',
            'Driver',
            'Kendaraan',
            'Jadwal',
            'Terkirim',
            'Durasi (Jam)',
            'Status Ketepatan',
        ];
    }

    /**
     * Map data
     */
    public function map($order): array
    {
        $scheduledAt = $order->scheduled_at;
        $deliveredAt = $order->delivered_at;
        $durationHours = $scheduledAt && $deliveredAt 
            ? round($scheduledAt->diffInHours($deliveredAt, false), 2)
            : 0;
        $onTime = $deliveredAt && $scheduledAt && $deliveredAt <= $scheduledAt;

        return [
            $order->order_code,
            $order->client?->company_name ?? '-',
            $order->materialType?->name ?? '-',
            number_format($order->weight_kg, 2),
            $order->origin_address,
            $order->destination_address,
            $order->activeAssignment?->driver?->user?->name ?? '-',
            $order->activeAssignment?->vehicle?->plate_number ?? '-',
            $scheduledAt?->format('d/m/Y H:i') ?? '-',
            $deliveredAt?->format('d/m/Y H:i') ?? '-',
            $durationHours,
            $onTime ? 'Tepat Waktu' : 'Terlambat',
        ];
    }

    /**
     * Styling
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    /**
     * Sheet title
     */
    public function title(): string
    {
        return 'Laporan Pengiriman';
    }
}
