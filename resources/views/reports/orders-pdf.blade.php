<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Order</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2563EB;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 18px;
            color: #2563EB;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 10px;
            color: #666;
        }
        .meta-info {
            margin-bottom: 20px;
            background: #f8fafc;
            padding: 10px;
            border-radius: 4px;
        }
        .meta-info p {
            margin-bottom: 5px;
        }
        .kpi-summary {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .kpi-item {
            display: table-cell;
            width: 16.66%;
            text-align: center;
            padding: 10px;
            border: 1px solid #e2e8f0;
            background: #f1f5f9;
        }
        .kpi-value {
            font-size: 16px;
            font-weight: bold;
            color: #2563EB;
            margin-bottom: 5px;
        }
        .kpi-label {
            font-size: 8px;
            color: #666;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #2563EB;
            color: white;
            padding: 8px 5px;
            text-align: left;
            font-size: 9px;
            font-weight: 600;
        }
        td {
            padding: 6px 5px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 8px;
        }
        tr:hover {
            background-color: #f8fafc;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-confirmed { background: #dbeafe; color: #1e40af; }
        .status-assigned { background: #e0e7ff; color: #3730a3; }
        .status-on_delivery { background: #fef3c7; color: #b45309; }
        .status-delivered { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #999;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ORDER</h1>
        <p>PT Prima Anugerah Logistik</p>
    </div>

    <div class="meta-info">
        <p><strong>Digenerate:</strong> {{ $generated_at->format('d F Y, H:i') }}</p>
        @if(isset($filters['from_date']) || isset($filters['to_date']))
            <p><strong>Periode:</strong> 
                {{ isset($filters['from_date']) ? \Carbon\Carbon::parse($filters['from_date'])->format('d/m/Y') : '-' }}
                s/d
                {{ isset($filters['to_date']) ? \Carbon\Carbon::parse($filters['to_date'])->format('d/m/Y') : '-' }}
            </p>
        @endif
        <p><strong>Total Data:</strong> {{ $orders->count() }} order</p>
    </div>

    <div class="kpi-summary">
        <div class="kpi-item">
            <div class="kpi-value">{{ $kpi['total_orders'] }}</div>
            <div class="kpi-label">Total Order</div>
        </div>
        <div class="kpi-item">
            <div class="kpi-value">{{ $kpi['delivered'] }}</div>
            <div class="kpi-label">Terkirim</div>
        </div>
        <div class="kpi-item">
            <div class="kpi-value">{{ $kpi['on_delivery'] }}</div>
            <div class="kpi-label">Dalam Pengiriman</div>
        </div>
        <div class="kpi-item">
            <div class="kpi-value">{{ $kpi['pending'] }}</div>
            <div class="kpi-label">Pending</div>
        </div>
        <div class="kpi-item">
            <div class="kpi-value">{{ $kpi['cancelled'] }}</div>
            <div class="kpi-label">Dibatalkan</div>
        </div>
        <div class="kpi-item">
            <div class="kpi-value">{{ number_format($kpi['total_weight_kg'], 2) }}</div>
            <div class="kpi-label">Total Berat (Kg)</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%">Kode Order</th>
                <th style="width: 15%">Klien</th>
                <th style="width: 12%">Material</th>
                <th style="width: 8%">Berat (Kg)</th>
                <th style="width: 15%">Tujuan</th>
                <th style="width: 10%">Status</th>
                <th style="width: 12%">Driver</th>
                <th style="width: 10%">Jadwal</th>
                <th style="width: 8%">Terkirim</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><strong>{{ $order->order_code }}</strong></td>
                    <td>{{ $order->client?->company_name ?? '-' }}</td>
                    <td>{{ $order->materialType?->name ?? '-' }}</td>
                    <td style="text-align: right">{{ number_format($order->weight_kg, 2) }}</td>
                    <td>{{ Str::limit($order->destination_address, 40) }}</td>
                    <td>
                        <span class="status-badge status-{{ strtolower(str_replace(' ', '_', $order->status->value)) }}">
                            {{ $order->status->label() }}
                        </span>
                    </td>
                    <td>{{ $order->activeAssignment?->driver?->user?->name ?? '-' }}</td>
                    <td>{{ $order->scheduled_at?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $order->delivered_at?->format('d/m/Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px; color: #999;">
                        Tidak ada data order
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh sistem TMS Primalogi</p>
        <p>© {{ date('Y') }} PT Prima Anugerah Logistik - Surabaya, Indonesia</p>
    </div>
</body>
</html>
