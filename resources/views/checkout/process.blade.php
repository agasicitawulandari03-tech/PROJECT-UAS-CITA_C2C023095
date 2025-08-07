@extends('layouts.app')

@section('content')
    <div class="container py-10">
        <h1 class="text-4xl font-bold text-center mb-6">Konfirmasi Pesanan</h1>

        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <div class="checkout-summary-card">
            <h2 class="text-2xl font-semibold mb-4">Ringkasan Pesanan</h2>
            <div class="cart-items-list-summary">
                @if(isset($cartItems) && count($cartItems) > 0)
                    @foreach($cartItems as $item)
                        <div class="cart-item-summary">
                            <span>{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
                            <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                @else
                    <p>Keranjang Anda kosong.</p>
                @endif
            </div>
            <div class="total-summary">
                <strong>Total:</strong> Rp {{ number_format($total ?? 0, 0, ',', '.') }}
            </div>
        </div>

        <div class="checkout-form-card">
            <h2 class="text-2xl font-semibold mb-4">Form Pemesanan</h2>
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <!-- Hidden input untuk menyimpan data keranjang -->
                <input type="hidden" name="cart_items_json" value="{{ json_encode($cartItems) }}">
                
                <div class="form-group">
                    <label for="customer_name">Nama Lengkap:</label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required class="form-control">
                    @error('customer_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="customer_address">Nomor Meja:</label>
                    <input type="text" id="customer_address" name="customer_address" value="{{ old('customer_address') }}" required class="form-control">
                    @error('customer_address')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="customer_phone">Nomor Telepon:</label>
                    <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required class="form-control">
                    @error('customer_phone')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="payment_method">Metode Pembayaran:</label>
                    <select id="payment_method" name="payment_method" required class="form-control">
                        <option value="">Pilih Metode Pembayaran</option>
                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="qris" {{ old('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                    @error('payment_method')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="text-center mt-6">
                    <button type="submit" class="place-order-button">Lakukan Pemesanan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
