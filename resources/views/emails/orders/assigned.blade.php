<x-mail::message>
# Driver Telah Ditugaskan

Halo **{{ $order->client->company_name }}**,

Driver telah ditugaskan untuk order Anda dan akan segera melakukan pengambilan barang.

## Detail Order

<x-mail::panel>
**Kode Order:** {{ $order->order_code }}  
**Status:** {{ $order->status->label() }}  
**Jadwal Pengiriman:** {{ $order->scheduled_at->format('d F Y, H:i') }}
</x-mail::panel>

### Informasi Driver & Kendaraan

**Driver:** {{ $driver->user->name }}  
**Nomor HP:** {{ $driver->user->phone ?? '-' }}  
**Kendaraan:** {{ $vehicle->plate_number }} ({{ $vehicle->type->label() }})  
**Kapasitas:** {{ number_format($vehicle->capacity_kg, 0, ',', '.') }} kg

@if($assignment->estimated_arrival)
**Estimasi Tiba:** {{ $assignment->estimated_arrival->format('d F Y, H:i') }}
@endif

@if($assignment->notes)
### Catatan
{{ $assignment->notes }}
@endif

<x-mail::button :url="$trackingUrl">
Lacak Order
</x-mail::button>

Anda dapat menghubungi driver untuk informasi lebih lanjut tentang pengiriman Anda.

Terima kasih atas kepercayaan Anda.

Salam,  
{{ config('app.name') }}
</x-mail::message>
