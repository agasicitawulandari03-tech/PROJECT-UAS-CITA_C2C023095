<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // Model untuk pesanan utama
use App\Models\OrderItem; // Model untuk detail item pesanan
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB; // Untuk transaksi database
use Illuminate\Support\Facades\Log; // Import facade Log

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout dengan ringkasan keranjang.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function process()
    {
        $cartItems = Session::get('cart', []);

        // Redirect jika keranjang kosong
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong, tidak dapat melakukan checkout.');
        }

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Jika keranjang tidak kosong, tampilkan halaman checkout dengan form
        return view('checkout.process', compact('cartItems', 'total'));
    }

    /**
     * Menyimpan pesanan dari keranjang ke database setelah form diisi.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi input dari form pemesanan, termasuk metode pembayaran
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_address' => 'required|string|max:50', // Validasi untuk Nomor Meja
            'customer_phone' => 'required|string|max:20',
            'payment_method' => 'required|string|in:cash,qris', // Validasi metode pembayaran
            'cart_items_json' => 'required|string', // Validasi input tersembunyi
        ]);

        // Ambil data keranjang dari input form, bukan dari session
        $cartItems = json_decode($request->input('cart_items_json'), true);

        // Periksa lagi apakah keranjang kosong
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong, tidak dapat melakukan checkout.');
        }

        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        // Memulai transaksi database untuk memastikan data konsisten
        DB::beginTransaction();

        try {
            // Buat Order baru
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'customer_address' => $request->customer_address,
                'customer_phone' => $request->customer_phone,
                'total_price' => $totalPrice,
                'payment_method' => $request->payment_method, // Simpan metode pembayaran
                'status' => 'pending',
            ]);

            // Tambahkan OrderItems untuk setiap item di keranjang
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item['id'],
                    'item_name' => $item['name'],
                    'item_price' => $item['price'],
                    'quantity' => $item['quantity'],
                ]);
            }

            // Hapus session keranjang setelah checkout berhasil
            Session::forget('cart');

            // --- FUNGSI UNTUK NOTIFIKASI ADMIN (Placeholder) ---
            Log::info("Pesanan baru masuk dari {$order->customer_name} di meja {$order->customer_address}. ID Pesanan: {$order->id}");

            // Komit transaksi
            DB::commit();

            // Jika semua berhasil, redirect ke halaman sukses
            return redirect()->route('checkout.success', $order->id)->with('success', 'Pesanan Anda berhasil dibuat!');

        } catch (\Exception $e) {
            // Rollback transaksi jika ada error
            DB::rollBack();
            Log::error('Checkout Error: ' . $e->getMessage());
            // Redirect kembali ke halaman sebelumnya dengan pesan error
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pesanan Anda. Silakan coba lagi.')->withInput();
        }
    }

    /**
     * Menampilkan halaman sukses checkout.
     *
     * @param  int  $orderId
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function success($orderId)
    {
        // Memuat relasi 'orderItems' yang benar
        $order = Order::with('orderItems')->find($orderId);

        if (!$order) {
            return redirect()->route('menu.index')->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('checkout.success', compact('order'));
    }
}
