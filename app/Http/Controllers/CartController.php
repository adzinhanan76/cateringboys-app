<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Cart; // Pastikan Model Cart di-import
use Illuminate\Support\Facades\Auth; // Untuk mengambil ID user login

class CartController extends Controller
{
    // Menampilkan isi keranjang
    public function index()
    {
        // Ambil data keranjang milik user yang sedang login dari DATABASE
        $carts = Cart::where('user_id', Auth::id())->with('menu')->get();
        
        // Kirim data $carts ke view
        return view('customer.cart', compact('carts')); 
        // Catatan: Pastikan nama file view Anda benar (misal: 'customer.cart' atau 'cart')
    }

    // Tambah menu ke keranjang (Database)
    public function addToCart($id)
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $menu = Menu::findOrFail($id);
        $userId = Auth::id();

        // Cek apakah menu ini sudah ada di keranjang user tersebut?
        $cartItem = Cart::where('user_id', $userId)->where('menu_id', $id)->first();

        if($cartItem) {
            // Jika sudah ada, cukup tambahkan jumlahnya (quantity)
            $cartItem->increment('jumlah');
        } else {
            // Jika belum ada, buat baris baru di database
            Cart::create([
                'user_id' => $userId,
                'menu_id' => $id,
                'jumlah'  => 1
            ]);
        }

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }

    // Update jumlah pesanan di keranjang
    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            // Cari item cart berdasarkan ID
            $cart = Cart::where('user_id', Auth::id())->where('id', $request->id)->first();
            
            if($cart) {
                $cart->jumlah = $request->quantity;
                $cart->save();
            }
        }
        return redirect()->back()->with('success', 'Keranjang diperbarui!');
    }

    // Hapus item dari keranjang
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = Cart::where('user_id', Auth::id())->where('id', $request->id)->first();
            
            if($cart) {
                $cart->delete();
            }
        }
        return redirect()->back()->with('success', 'Item dihapus dari keranjang.');
    }
}