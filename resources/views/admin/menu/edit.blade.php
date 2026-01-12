@extends('layouts.admin')

@section('title', 'Edit Menu Makanan')

@section('content')

    {{-- 
      SOLUSI DARURAT: 
      Script ini akan memaksa browser memuat Tailwind CSS 
      meskipun Anda belum menjalankan 'npm run dev'.
    --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        green: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                        }
                    }
                }
            }
        }
    </script>

    {{-- Style Tambahan untuk memaksa elemen rapi jika Tailwind gagal --}}
    <style>
        .custom-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db; /* Gray-300 */
            border-radius: 0.5rem; /* Rounded-lg */
            outline: none;
        }
        .custom-input:focus {
            border-color: #22c55e; /* Green-500 */
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
        }
        .preview-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>

    <div class="py-12 bg-gray-50 min-h-screen font-sans">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Header --}}
            <div class="flex items-center justify-between mb-6 px-4 sm:px-0">
                <h2 class="text-2xl font-bold text-gray-800">
                    Edit Menu
                </h2>
                <a href="{{ route('admin.menus.index') }}" 
                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition shadow-sm font-medium">
                    &larr; Kembali
                </a>
            </div>

            {{-- Form Container --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                
                {{-- Form Header --}}
                <div class="bg-green-50 px-8 py-4 border-b border-green-100">
                    <p class="text-green-800 font-medium">Perbarui informasi menu katering Anda.</p>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') 

                        {{-- Layout Grid: Kiri (Input) - Kanan (Gambar) --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            
                            {{-- KOLOM KIRI (Data Teks) --}}
                            <div class="md:col-span-2 space-y-6">
                                
                                {{-- Nama Menu --}}
                                <div>
                                    <label class="block text-gray-700 font-bold mb-2">Nama Menu</label>
                                    <input type="text" name="nama_menu" 
                                           value="{{ old('nama_menu', $menu->nama_menu) }}" 
                                           class="custom-input"
                                           placeholder="Contoh: Nasi Box Ayam Bakar" required>
                                </div>

                                {{-- Harga & Kategori (Sebaris) --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-700 font-bold mb-2">Harga (Rp)</label>
                                        <input type="number" name="harga" 
                                               value="{{ old('harga', $menu->harga) }}" 
                                               class="custom-input"
                                               required>
                                    </div>

                                    <div>
                                        <label class="block text-gray-700 font-bold mb-2">Kategori</label>
                                        <select name="kategori_id" class="custom-input bg-white cursor-pointer">
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ old('kategori_id', $menu->kategori_id) == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->nama ?? $cat->nama_kategori }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Deskripsi --}}
                                <div>
                                    <label class="block text-gray-700 font-bold mb-2">Deskripsi</label>
                                    <textarea name="deskripsi" rows="5" 
                                              class="custom-input"
                                              placeholder="Deskripsi menu...">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                                </div>
                            </div>

                            {{-- KOLOM KANAN (Gambar) --}}
                            <div class="md:col-span-1">
                                <label class="block text-gray-700 font-bold mb-2">Foto Menu</label>
                                
                                <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 bg-gray-50 flex flex-col items-center">
                                    
                                    {{-- Preview Gambar --}}
                                    <div class="w-full mb-4">
                                        @if($menu->gambar)
                                            <img src="{{ asset('storage/' . $menu->gambar) }}" 
                                                 alt="Foto Menu" 
                                                 class="preview-img shadow-sm">
                                            <p class="text-center text-xs text-green-600 mt-2 font-semibold">Foto Saat Ini</p>
                                        @else
                                            <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                                                <span>Belum ada foto</span>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Input File --}}
                                    <div class="w-full">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto:</label>
                                        <input type="file" name="gambar" class="block w-full text-sm text-gray-500
                                            file:mr-4 file:py-2 file:px-4
                                            file:rounded-full file:border-0
                                            file:text-sm file:font-semibold
                                            file:bg-green-100 file:text-green-700
                                            hover:file:bg-green-200
                                            cursor-pointer border rounded-lg">
                                        <p class="text-xs text-gray-500 mt-2">*Maksimal 2MB (JPG/PNG)</p>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- Footer / Tombol Simpan --}}
                        <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end gap-3">
                            <a href="{{ route('admin.menus.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-700 font-bold rounded-lg hover:bg-gray-300 transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection