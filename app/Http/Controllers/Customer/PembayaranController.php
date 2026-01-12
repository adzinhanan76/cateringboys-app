<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;

class PembayaranController extends Controller
{
    public function create($id)
    {
        // 1. Ambil Data Order
        $order = Order::where('id', $id)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();

        // 2. Cek apakah sudah ada snap_token di database?
        // Jika belum ada atau status masih 'unpaid', kita generate ulang
        if (empty($order->snap_token) || $order->status == 'unpaid') {
            
            // Konfigurasi Midtrans
            Config::$serverKey = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production');
            Config::$isSanitized = config('midtrans.is_sanitized');
            Config::$is3ds = config('midtrans.is_3ds');

            // Siapkan Parameter Transaksi
            $params = [
                'transaction_details' => [
                    'order_id' => $order->id . '-' . time(), // Tambah time() biar unik jika user coba bayar ulang
                    'gross_amount' => (int) $order->total_price,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                    'phone' => $order->phone ?? Auth::user()->phone, // Ambil dari order atau user
                ],
            ];

            // Dapatkan Snap Token dari Midtrans
            try {
                $snapToken = Snap::getSnapToken($params);
                
                // Simpan snap_token ke database order (Anda punya kolom ini di database)
                $order->snap_token = $snapToken;
                $order->save();
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal memproses Token Midtrans: ' . $e->getMessage());
            }
        }

        // 3. Tampilkan View Pembayaran dengan Token
        return view('customer.pembayaran.create', compact('order'));
    }

    // Method untuk menangani redirect setelah bayar (Opsional/Callback)
    public function finish(Request $request)
    {
        return redirect()->route('customer.dashboard')->with('success', 'Transaksi selesai diproses!');
    }
}