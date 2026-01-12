<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order; // Pakai Model Order yang baru

class OrderController extends Controller
{
    // Menampilkan daftar riwayat pesanan (Dashboard)
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Pastikan view-nya mengarah ke folder 'orders' yang baru kita buat
        // Nanti kita pastikan foldernya ada. Untuk sekarang kodenya dulu.
        return view('customer.orders.index', compact('orders'));
    }

    // Menampilkan detail satu pesanan
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
                      ->with('orderItems.menu') // Load relasi item dan menu
                      ->findOrFail($id);

        return view('customer.orders.show', compact('order')); 
    }
}