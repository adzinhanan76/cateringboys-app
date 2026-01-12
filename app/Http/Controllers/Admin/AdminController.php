<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; // Pastikan Model Order di-import
use App\Models\User;

class AdminController extends Controller 
{
    public function index()
    {
        // --- DATA UNTUK KARTU ATAS (STATS) ---
        
        // 1. Total Semua Pesanan Masuk
        $totalPesanan = Order::count();

        // 2. Pendapatan (Hanya hitung yang statusnya 'paid', 'processing', atau 'completed')
        $pendapatan = Order::whereIn('status', ['paid', 'processing', 'completed'])->sum('total_price');

        // 3. Pesanan Baru (Belum Bayar / Unpaid)
        $pesananBaru = Order::where('status', 'unpaid')->count(); 

        // 4. Pesanan Lunas/Proses (Paid + Processing)
        $pesananSelesai = Order::whereIn('status', ['paid', 'processing', 'completed'])->count();

        
        // --- DATA UNTUK TABEL BAWAH ---
        
        // 5. Ambil 5 Pesanan Terbaru untuk Tabel Dashboard
        $pesananTerbaru = Order::with('user')
                                ->latest()
                                ->take(5)
                                ->get();
        
        // Return ke view admin dashboard
        return view('admin.dashboard', compact(
            'totalPesanan', 
            'pesananSelesai', 
            'pesananBaru', 
            'pendapatan', 
            'pesananTerbaru'
        ));
    }
}