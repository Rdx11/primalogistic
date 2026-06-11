<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * Query builder
     */
    public function query()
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
        if (isset($this->filters['status']) && !empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (isset($this->filters['client_id']) && !empty($this->filters['client_id'])) {
            $query->where('client_id', $this->filters['client_id']);
        }

        if (isset($this->filters['from_date']) && !empty($this->filters['from_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['from_date']);
        }

        if (isset($this->filters['to_date']) && !empty($this->filters['to_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['to_date']);
        }

        return $query->latest();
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
            'Status',
            'Driver',
            'Jadwal',
            'Terkirim',
            'Dibuat',
        ];
    }

    /**
     * Map data
     */
    public function map($order): array
    {
        return [
            $order->order_code,
            $order->client?->company_name ?? '-',
            $order->materialType?->name ?? '-',
            number_format($order->weight_kg, 2),
            $order->origin_address,
            $order->destination_address,
            $order->status->label(),
            $order->activeAssignment?->driver?->user?->name ?? 'Belum Ditugaskan',
            $order->scheduled_at?->format('d/m/Y H:i') ?? '-',
            $order->delivered_at?->format('d/m/Y H:i') ?? '-',
            $order->created_at?->format('d/m/Y H:i') ?? '-',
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
        return 'Laporan Order';
    }
}
