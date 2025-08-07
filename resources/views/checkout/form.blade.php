@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold text-center mb-8">Formulir Pemesanan Es Krim</h1>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST" class="bg-white p-8 rounded-lg shadow-lg">
        @csrf

        <h2 class="text-2xl font-semibold mb-6">Detail Pelanggan</h2>
        <div class="mb-4">
            <label for="customer_name" class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap:</label>
            <input type="text" name="customer_name" id="customer_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            @error('customer_name') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label for="customer_phone" class="block text-gray-700 text-sm font-bold mb-2">Nomor Telepon:</label>
            <input type="text" name="customer_phone" id="customer_phone" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            @error('customer_phone') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label for="customer_email" class="block text-gray-700 text-sm font-bold mb-2">Email (Opsional):</label>
            <input type="email" name="customer_email" id="customer_email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            @error('customer_email') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
        </div>
        <div class="mb-6">
            <label for="customer_address" class="block text-gray-700 text-sm font-bold mb-2">Alamat Pengiriman (Opsional):</label>
            <textarea name="customer_address" id="customer_address" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
            @error('customer_address') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
        </div>

        <h2 class="text-2xl font-semibold mb-6">Detail Pesanan</h2>
        <div id="cart-summary" class="mb-6">
            {{-- Ringkasan keranjang akan diisi oleh JavaScript --}}
        </div>

        <input type="hidden" name="cart_items" id="cart_items_input">

        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            Konfirmasi Pesanan
        </button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cart = JSON.parse(localStorage.getItem('ice_cream_cart')) || [];
            const cartSummaryDiv = document.getElementById('cart-summary');
            const cartItemsInput = document.getElementById('cart_items_input');
            let html = '<ul class="list-disc pl-5">';
            let totalPrice = 0;

            if (cart.length === 0) {
                cartSummaryDiv.innerHTML = '<p class="text-red-500">Keranjang Anda kosong. Silakan pilih menu terlebih dahulu.</p>';
                document.querySelector('form button[type="submit"]').disabled = true; // Nonaktifkan tombol submit
                return;
            }

            cart.forEach((item, index) => {
                html += `<li class="mb-2">
                            <span class="font-semibold">${item.name}</span> - Rp${item.price.toLocaleString('id-ID')} x
                            <input type="number" min="1" value="${item.quantity}" data-id="${item.id}" class="quantity-input w-20 p-1 border rounded text-center mr-2">
                            <input type="text" placeholder="Catatan rasa (opsional)" value="${item.flavor_notes || ''}" data-id="${item.id}" class="flavor-notes-input p-1 border rounded w-full md:w-1/2">
                            <span class="float-right font-bold">Total: Rp${(item.price * item.quantity).toLocaleString('id-ID')}</span>
                         </li>`;
                totalPrice += item.price * item.quantity;
            });
            html += `</ul><p class="text-xl font-bold mt-4">Total Keseluruhan: Rp${totalPrice.toLocaleString('id-ID')}</p>`;
            cartSummaryDiv.innerHTML = html;

            // Update cart data on quantity/notes change
            function updateCartAndDisplay() {
                let updatedCart = [];
                let newTotalPrice = 0;
                document.querySelectorAll('#cart-summary li').forEach(li => {
                    const id = li.querySelector('.quantity-input').dataset.id;
                    const quantity = parseInt(li.querySelector('.quantity-input').value);
                    const flavorNotes = li.querySelector('.flavor-notes-input').value;
                    const originalItem = cart.find(item => item.id === id);

                    if (originalItem) {
                        originalItem.quantity = quantity;
                        originalItem.flavor_notes = flavorNotes;
                        updatedCart.push(originalItem);
                        newTotalPrice += originalItem.price * quantity;
                    }
                });
                localStorage.setItem('ice_cream_cart', JSON.stringify(updatedCart));
                document.querySelector('#cart-summary p.text-xl').textContent = `Total Keseluruhan: Rp${newTotalPrice.toLocaleString('id-ID')}`;
                cartItemsInput.value = JSON.stringify(updatedCart); // Update hidden input
            }

            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', updateCartAndDisplay);
            });
            document.querySelectorAll('.flavor-notes-input').forEach(input => {
                input.addEventListener('input', updateCartAndDisplay);
            });

            // Set initial hidden input value
            cartItemsInput.value = JSON.stringify(cart);
        });
    </script>
@endsection