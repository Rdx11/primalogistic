<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengiriman</title>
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
            border-bottom: 2px solid #10B981;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 18px;
            color: #10B981;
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
            width: 25%;
            text-align: center;
            padding: 10px;
            border: 1px solid #e2e8f0;
            background: #ecfdf5;
        }
        .kpi-value {
            font-size: 16px;
            font-weight: bold;
            color: #10B981;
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
            background-color: #10B981;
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
        .on-time {
            color: #10B981;
            font-weight: 600;
        }
        .late {
            color: #EF4444;
            font-weight: 600;
        }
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
        <h1>LAPORAN PENGIRIMAN</h1>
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
        <p><strong>Total Pengiriman:</strong> {{ $orders->count() }} order terkirim</p>
    </div>

    <div class="kpi-summary">
        <div class="kpi-item">
            <div class="kpi-value">{{ $kpi['delivered'] }}</div>
            <div class="kpi-label">Total Terkirim</div>
        </div>
        <div class="kpi-item">
            <div class="kpi-value">{{ $kpi['on_time_delivery'] }}</div>
            <div class="kpi-label">Tepat Waktu</div>
        </div>
        <div class="kpi-item">
            <div class="kpi-value">{{ $kpi['delivered'] - $kpi['on_time_delivery'] }}</div>
            <div class="kpi-label">Terlambat</div>
        </div>
        <div class="kpi-item">
            <div class="kpi-value">{{ $kpi['on_time_percentage'] }}%</div>
            <div class="kpi-label">Persentase Tepat Waktu</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%">Kode Order</th>
                <th style="width: 14%">Klien</th>
                <th style="width: 10%">Material</th>
                <th style="width: 7%">Berat (Kg)</th>
                <th style="width: 14%">Tujuan</th>
                <th style="width: 12%">Driver</th>
                <th style="width: 10%">Kendaraan</th>
                <th style="width: 9%">Jadwal</th>
                <th style="width: 9%">Terkirim</th>
                <th style="width: 5%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                @php
                    $onTime = $order->delivered_at && $order->scheduled_at && $order->delivered_at <= $order->scheduled_at;
                @endphp
                <tr>
                    <td><strong>{{ $order->order_code }}</strong></td>
                    <td>{{ $order->client?->company_name ?? '-' }}</td>
                    <td>{{ $order->materialType?->name ?? '-' }}</td>
                    <td style="text-align: right">{{ number_format($order->weight_kg, 2) }}</td>
                    <td>{{ Str::limit($order->destination_address, 35) }}</td>
                    <td>{{ $order->activeAssignment?->driver?->user?->name ?? '-' }}</td>
                    <td>{{ $order->activeAssignment?->vehicle?->plate_number ?? '-' }}</td>
                    <td>{{ $order->scheduled_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $order->delivered_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td class="{{ $onTime ? 'on-time' : 'late' }}">
                        {{ $onTime ? '✓' : '✗' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 20px; color: #999;">
                        Tidak ada data pengiriman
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
