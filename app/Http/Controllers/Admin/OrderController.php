<?php

namespace App\Http\Controllers\Admin; // <--- INI PERBAIKANNYA (Harus Admin, bukan Customer)

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; // Gunakan Model Order
use App\Models\User;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan (Admin View)
     */
    public function index()
    {
        // Ambil data order terbaru, relasi ke user
        $orders = Order::with('user')->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail satu pesanan
     */
    public function show($id)
    {
        $order = Order::with(['user', 'orderItems.menu'])->findOrFail($id);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update status pembayaran/pengiriman (Opsional jika diperlukan)
     */
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        // Contoh update status
        $order->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status pesanan diperbarui');
    }
}