<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem; // Pastikan ini ada dan mengarah ke model MenuItem Anda

class MenuController extends Controller
{
    public function index()
    {
        // Ambil semua menu item dari database
        // Anda bisa menambahkan ->where('is_available', true) jika ada kolom is_available
        $menuItems = MenuItem::all();

        // Kirim data menu item ke view
        return view('menu.index', compact('menuItems'));
    }
}