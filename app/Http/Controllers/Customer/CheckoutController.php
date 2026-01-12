<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman Checkout
     */
    public function index()
    {
        // Ambil keranjang user saat ini
        $carts = Cart::where('user_id', Auth::id())->with('menu')->get();

        // Jika keranjang kosong, tendang balik ke menu
        if ($carts->isEmpty()) {
            return redirect()->route('menu.index')->with('error', 'Keranjang Anda kosong, silakan belanja dulu.');
        }
        
        // Hitung total harga (Support 'price'/'harga' dan 'quantity'/'jumlah')
        $total = $carts->sum(function($item) {
            $qty = $item->quantity ?? $item->jumlah; // Cek kolom quantity
            $price = $item->menu->price ?? $item->menu->harga; // Cek kolom harga
            return $price * $qty;
        });

        return view('customer.checkout', compact('carts', 'total'));
    }

    /**
     * Memproses penyimpanan pesanan (Checkout Process)
     */
    public function store(Request $request)
    {
        // 1. VALIDASI INPUT
        $request->validate([
            'phone'           => 'required|numeric|digits_between:10,15',
            'delivery_method' => 'required|in:pickup,delivery',
            'address'         => 'required_if:delivery_method,delivery',
            'note'            => 'nullable|string|max:500'
        ], [
            'phone.numeric' => 'Nomor HP harus berupa angka.',
            'address.required_if' => 'Alamat wajib diisi jika memilih Delivery.',
        ]);

        // 2. CEK KERANJANG LAGI
        $carts = Cart::where('user_id', Auth::id())->with('menu')->get();
        if ($carts->isEmpty()) { 
            return redirect()->route('menu.index')->with('error', 'Keranjang kosong.'); 
        }

        // 3. HITUNG TOTAL FINAL
        $totalPrice = $carts->sum(function($item) {
            $qty = $item->quantity ?? $item->jumlah;
            $price = $item->menu->price ?? $item->menu->harga; // Cek kolom harga
            return $price * $qty;
        });

        // 4. MULAI TRANSAKSI DATABASE
        DB::beginTransaction();
        try {
            // Tentukan Alamat Final
            $alamatFinal = ($request->delivery_method == 'pickup') 
                            ? 'Ambil Sendiri di Toko' 
                            : $request->address;

            // A. Simpan Data Order Utama
            $order = Order::create([
                'user_id'         => Auth::id(),
                'name'            => Auth::user()->name,
                'phone'           => $request->phone,
                'shipping_method' => $request->delivery_method, // Pastikan shipping_method
                'address'         => $alamatFinal,
                'note'            => $request->note,
                'total_price'     => $totalPrice,
                'status'          => 'unpaid',
            ]);

            // B. Simpan Detail Item
            foreach ($carts as $cart) {
                if($cart->menu) {
                    // --- PERBAIKAN FINAL ---
                    // Cek Quantity (quantity / jumlah)
                    $qty = $cart->quantity ?? $cart->jumlah; 
                    
                    // Cek Harga (price / harga)
                    $price = $cart->menu->price ?? $cart->menu->harga;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id'  => $cart->menu_id,
                        'quantity' => $qty, 
                        'price'    => $price, // Masukkan harga yang sudah ditemukan
                    ]);
                }
            }

            // C. Kosongkan Keranjang
            Cart::where('user_id', Auth::id())->delete();
            
            // D. Commit Transaksi
            DB::commit();

            // 5. REDIRECT KE PEMBAYARAN
            return redirect()->route('customer.pembayaran.create', $order->id);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
        }
    }
}