<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;

class KategoriMenuController extends Controller
{
    /**
     * Menampilkan daftar kategori
     */
    public function index()
    {
        $categories = KategoriMenu::all();
        // Pastikan view ini ada (resources/views/admin/categories/index.blade.php)
        // Jika belum ada, kode ini mungkin error view not found, tapi controller sudah jalan.
        // Untuk sementara kita return view create saja atau string kosong jika index belum dibuat
        if (view()->exists('admin.categories.index')) {
            return view('admin.categories.index', compact('categories'));
        }
        return "Halaman Index Kategori (Buat view index terlebih dahulu)";
    }

    /**
     * Menampilkan form tambah kategori
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Menyimpan data kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        KategoriMenu::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        // Redirect kembali ke halaman create menu agar bisa langsung dipakai
        return redirect()->route('admin.menus.create')->with('success', 'Kategori berhasil ditambahkan!');
    }

    
    public function destroy($id)
    {
        $kategori = KategoriMenu::findOrFail($id);
        $kategori->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }
}