@extends('layouts.app')

@section('content')
    <div class="container text-center py-10">
        <h1 class="text-4xl font-bold mb-4 success-title">Pesanan Berhasil Dibuat!</h1>
        <p class="text-lg text-gray-600 mb-6">Terima kasih telah berbelanja di Es Krim Ceria.</p>

        @if($order)
            <div class="order-details-card">
                <h2 class="text-2xl font-semibold mb-4">Detail Pesanan Anda (#{{ $order->id }})</h2>
                <p><strong>Nama Pemesan:</strong> {{ $order->customer_name }}</p>
                <p><strong>Nomor Meja:</strong> {{ $order->customer_address }}</p>
                <p><strong>Telepon:</strong> {{ $order->customer_phone }}</p>
                <p><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method) }}</p>

                <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

                <h3 class="text-xl font-semibold mt-6 mb-3">Item Pesanan:</h3>
                <ul class="order-items-list">
                    @foreach($order->orderItems as $item)
                        <li>{{ $item->item_name }} (x{{ $item->quantity }}) - Rp {{ number_format($item->item_price * $item->quantity, 0, ',', '.') }}</li>
                    @endforeach
                </ul>
            </div>
        @else
            <p class="error-message">Detail pesanan tidak ditemukan.</p>
        @endif

        <a href="{{ route('menu.index') }}" class="back-to-menu-button mt-8">Kembali ke Menu</a>
    </div>
@endsection
