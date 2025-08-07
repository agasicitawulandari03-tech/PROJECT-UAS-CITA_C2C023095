@extends('layouts.app')

@section('content')
    <div class="text-center py-10">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Daftar Menu Es Krim</h1>
        <p class="text-lg text-gray-600">Nikmati pilihan es krim lezat kami.</p>

        {{-- Formulir Pencarian Baru --}}
        <form action="{{ route('menu.index') }}" method="GET" class="flex justify-center mt-8 mb-8">
            <input type="text" name="search" placeholder="Cari menu..."
                   class="w-full max-w-lg px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="{{ $searchQuery ?? '' }}">
        </form>

        <div class="grid-container mt-8">
            {{-- Menggunakan @forelse untuk menangani kasus pencarian kosong --}}
            @forelse($menuItems as $item)
                <div class="menu-item-card">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="menu-item-image">
                    @else
                        <div class="no-image-placeholder">No Image</div>
                    @endif
                    <h2 class="menu-item-title">{{ $item->name }}</h2>
                    <p class="menu-item-description">{{ $item->description }}</p>
                    <span class="menu-item-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    @if ($item->is_available ?? true)
                        <form action="{{ route('cart.add', $item->id) }}" method="POST" class="mt-4">
                            @csrf
                            <button type="submit" class="add-to-cart-button">Tambah ke Keranjang</button>
                        </form>
                    @else
                        <p class="not-available-text">Stok Habis</p>
                    @endif
                </div>
            @empty
                {{-- Pesan ini akan muncul jika $menuItems kosong --}}
                <p class="col-span-full no-menu-text">
                    Maaf, tidak ada menu yang ditemukan untuk kata kunci "{{ $searchQuery }}".
                </p>
            @endforelse
        </div>

        <div class="mt-8">
            <a href="/cart" class="view-cart-button">Lihat Keranjang Anda</a>
        </div>
    </div>
@endsection
