<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;

class MenuController extends Controller
{
    /**
     * Menampilkan daftar menu dengan fitur pencarian.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil input pencarian dari URL, jika ada
        $searchQuery = request('search');

        // Jika ada kata kunci pencarian, filter menu berdasarkan nama saja.
        // Bagian orWhere('topping', ...) dihapus karena kolomnya tidak ada.
        if ($searchQuery) {
            $menuItems = MenuItem::where('name', 'LIKE', '%' . $searchQuery . '%')
                             ->get();
        } else {
            // Jika tidak ada pencarian, tampilkan semua menu
            $menuItems = MenuItem::all();
        }

        // Kirim data menu dan kata kunci pencarian ke view
        return view('menu.index', compact('menuItems', 'searchQuery'));
    }
}
