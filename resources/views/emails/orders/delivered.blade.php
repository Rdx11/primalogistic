<x-mail::message>
# 🎉 Order Telah Terkirim

Halo **{{ $client->company_name }}**,

Kami dengan senang hati memberitahukan bahwa order Anda telah berhasil diterima.

## Detail Order

<x-mail::panel>
**Kode Order:** {{ $order->order_code }}  
**Material:** {{ $order->materialType->name }}  
**Berat:** {{ number_format($order->weight_kg, 2) }} Kg  
**Diterima pada:** {{ $deliveredAt->format('d F Y, H:i') }}
</x-mail::panel>

### Waktu Pengiriman

**Dijadwalkan:** {{ $order->scheduled_at->format('d F Y, H:i') }}  
**Diterima:** {{ $deliveredAt->format('d F Y, H:i') }}  
@php
    $duration = $order->scheduled_at->diffForHumans($deliveredAt, ['parts' => 2]);
    $onTime = $deliveredAt <= $order->scheduled_at;
@endphp
**Status:** {{ $onTime ? '✅ Tepat Waktu' : '⏰ ' . $duration }}

### Lokasi Pengiriman

**Alamat:** {{ $order->destination_address }}

<x-mail::button :url="$trackingUrl">
Lihat Detail Order
</x-mail::button>

Terima kasih telah menggunakan layanan kami. Kami berharap dapat melayani Anda lagi di masa mendatang.

Jika ada pertanyaan atau masukan, jangan ragu untuk menghubungi kami.

Salam,  
{{ config('app.name') }}
</x-mail::message>
