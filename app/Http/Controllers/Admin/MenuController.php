<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller 
{
    public function index() 
    {
        $menus = Menu::with('kategori')->latest()->get();
        return view('admin.menu.index', compact('menus'));
    }

    public function create() 
    {
        $categories = KategoriMenu::all();
        return view('admin.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // PERBAIKAN: Nama input diseragamkan menjadi 'nama_menu'
        $validated = $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategori_menu,id',
            'gambar'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Upload Gambar
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('menus', 'public');
        }

        Menu::create($validated);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit($id) 
    {
        $menu = Menu::findOrFail($id);
        $categories = KategoriMenu::all(); // Mengambil data kategori untuk dropdown
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'kategori_id' => 'required|exists:kategori_menu,id',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $menu = Menu::findOrFail($id);
        $data = $request->except(['gambar']);

        // Logika Ganti Gambar
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                Storage::disk('public')->delete($menu->gambar);
            }
            // Simpan gambar baru
            $data['gambar'] = $request->file('gambar')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id) 
    {
        $menu = Menu::findOrFail($id);
        if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
            Storage::disk('public')->delete($menu->gambar);
        }
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus!');
    }
}