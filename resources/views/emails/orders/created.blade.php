<x-mail::message>
# Order Baru Telah Dibuat

Halo **{{ $client->company_name }}**,

Order Anda telah berhasil dibuat dan akan segera diproses oleh tim kami.

## Detail Order

<x-mail::panel>
**Kode Order:** {{ $order->order_code }}  
**Material:** {{ $order->materialType->name }}  
**Berat:** {{ number_format($order->weight_kg, 2) }} Kg  
**Jadwal Pengiriman:** {{ $order->scheduled_at->format('d F Y, H:i') }}
</x-mail::panel>

### Alamat Pengiriman

**Dari:** {{ $order->origin_address }}  
**Ke:** {{ $order->destination_address }}

@if($order->notes)
### Catatan
{{ $order->notes }}
@endif

<x-mail::button :url="$trackingUrl">
Lacak Order
</x-mail::button>

Anda dapat melacak status pengiriman kapan saja menggunakan kode order **{{ $order->order_code }}**.

Terima kasih telah mempercayakan pengiriman Anda kepada kami.

Salam,  
{{ config('app.name') }}
</x-mail::message>
