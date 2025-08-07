@extends('layouts.app')

@section('content')
    <div class="text-center py-10">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Daftar Menu Es Krim</h1>
        <p class="text-lg text-gray-600">Nikmati pilihan es krim lezat kami.</p>

        <div class="grid-container mt-8"> {{-- Ganti grid dengan kelas kustom Anda, misalnya 'grid-container' --}}
            @forelse($menuItems as $item)
                <div class="menu-item-card"> {{-- Ganti dengan kelas kustom Anda, misalnya 'menu-item-card' --}}
                    @if($item->image)
                        {{-- Baris ini akan menampilkan gambar jika ada --}}
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="menu-item-image"> {{-- Ganti dengan kelas kustom Anda --}}
                    @else
                        {{-- Jika tidak ada gambar, tampilkan placeholder atau teks alternatif --}}
                        <div class="no-image-placeholder">No Image</div>
                    @endif
                    <h2 class="menu-item-title">{{ $item->name }}</h2> {{-- Ganti dengan kelas kustom --}}
                    <p class="menu-item-description">{{ $item->description }}</p> {{-- Ganti dengan kelas kustom --}}
                    <span class="menu-item-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span> {{-- Ganti dengan kelas kustom --}}
                    {{-- Asumsi ada kolom is_available di tabel menu_items Anda --}}
                    @if ($item->is_available ?? true) {{-- Gunakan null coalescing operator jika is_available bisa null --}}
                        <form action="{{ route('cart.add', $item->id) }}" method="POST" class="mt-4">
                            @csrf
                            <button type="submit" class="add-to-cart-button">Tambah ke Keranjang</button> {{-- Ganti dengan kelas kustom --}}
                        </form>
                    @else
                        <p class="not-available-text">Stok Habis</p> {{-- Ganti dengan kelas kustom --}}
                    @endif
                </div>
            @empty
                <p class="no-menu-text">Belum ada menu yang ditambahkan.</p> {{-- Ganti dengan kelas kustom --}}
            @endforelse
        </div>
        <div class="mt-8">
            <a href="/cart" class="view-cart-button">Lihat Keranjang Anda</a> {{-- Ganti dengan kelas kustom --}}
        </div>
    </div>
@endsection