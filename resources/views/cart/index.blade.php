@extends('layouts.app')

@section('content')
    <div class="container text-center py-10">
        <h1 class="text-4xl font-bold mb-4">Keranjang Belanja</h1>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @if(session('cart') && count(session('cart')) > 0)
            <div class="cart-items-list">
                @foreach(session('cart') as $id => $details)
                    <div class="cart-item-card">
                        @if(isset($details['image']) && $details['image'])
                            <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}" class="cart-item-image">
                        @else
                            <div class="no-image-placeholder">No Image</div>
                        @endif
                        <div class="item-details">
                            <h2 class="item-name">{{ $details['name'] }}</h2>
                            <p class="item-price">Rp {{ number_format($details['price'], 0, ',', '.') }}</p>

                            {{-- Form untuk Update Quantity --}}
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="update-cart-form">
                                @csrf
                                @method('PATCH') {{-- Menggunakan method PATCH untuk update --}}
                                <label for="quantity-{{ $id }}">Jumlah:</label>
                                <input type="number" id="quantity-{{ $id }}" name="quantity" value="{{ $details['quantity'] }}" min="1" class="quantity-input">
                                <button type="submit" class="update-quantity-button">Update</button>
                            </form>

                            <p class="item-subtotal">Subtotal: Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
                            
                            {{-- Form untuk Hapus Item --}}
                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="remove-cart-form">
                                @csrf
                                @method('DELETE') {{-- Menggunakan method DELETE untuk hapus --}}
                                <button type="submit" class="remove-item-button">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <?php $total = 0; ?>
            @foreach(session('cart') as $details)
                <?php $total += $details['price'] * $details['quantity']; ?>
            @endforeach
            <div class="cart-total-summary">
                <h3>Total Belanja: Rp {{ number_format($total, 0, ',', '.') }}</h3>
                <a href="{{ route('checkout.process') }}" class="checkout-button">Checkout</a> {{-- Mengarahkan ke rute checkout --}}
            </div>
        @else
            <p>Keranjang Anda kosong.</p>
        @endif

        <a href="{{ route('menu.index') }}" class="back-to-menu-button">Lanjutkan Belanja</a>
    </div>
@endsection