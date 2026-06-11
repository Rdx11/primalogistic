<x-mail::message>
# Status Order Diperbarui

Halo **{{ $order->client->company_name }}**,

Status order Anda telah diperbarui.

## Detail Order

<x-mail::panel>
**Kode Order:** {{ $order->order_code }}  
**Status Sebelumnya:** {{ $oldStatus->label() }}  
**Status Baru:** {{ $newStatus->label() }}  
**Diperbarui:** {{ now()->format('d F Y, H:i') }}
</x-mail::panel>

### Informasi Pengiriman

**Material:** {{ $order->materialType->name }} ({{ number_format($order->weight_kg, 2) }} Kg)  
**Tujuan:** {{ $order->destination_address }}  
**Jadwal:** {{ $order->scheduled_at->format('d F Y, H:i') }}

@if($order->activeAssignment)
**Driver:** {{ $order->activeAssignment->driver->user->name }}  
**Kendaraan:** {{ $order->activeAssignment->vehicle->plate_number }}
@endif

<x-mail::button :url="$trackingUrl">
Lacak Order
</x-mail::button>

Anda dapat melihat detail lengkap dan riwayat status pengiriman melalui halaman tracking.

Terima kasih.

Salam,  
{{ config('app.name') }}
</x-mail::message>
