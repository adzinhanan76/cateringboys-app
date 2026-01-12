@extends('layouts.admin')

@section('title', 'Tambah Menu Baru')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.menus.index') }}" class="btn btn-light rounded-circle me-3 shadow-sm text-secondary">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="fw-bold text-dark m-0">Tambah Menu Baru</h3>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    
                    <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Nama Menu --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Nama Menu</label>
                            <input type="text" name="nama" class="form-control form-control-lg bg-light border-0 @error('nama') is-invalid @enderror" placeholder="Contoh: Nasi Goreng Spesial" value="{{ old('nama') }}" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Kategori Menu --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Kategori Menu</label>
                            <select name="kategori_id" class="form-select form-select-lg bg-light border-0 @error('kategori_id') is-invalid @enderror" required>
                                <option value="" selected disabled>-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('kategori_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            {{-- Harga --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Harga (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-secondary text-white">Rp</span>
                                    <input type="number" name="harga" class="form-control form-control-lg bg-light border-0 @error('harga') is-invalid @enderror" placeholder="0" value="{{ old('harga') }}" required>
                                </div>
                                @error('harga') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            
                            {{-- Gambar --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Foto Menu</label>
                                <input type="file" name="gambar" class="form-control form-control-lg bg-light border-0 @error('gambar') is-invalid @enderror" accept="image/*" required>
                                <small class="text-muted">Format: JPG, PNG. Max: 2MB</small>
                                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Deskripsi Singkat</label>
                            <textarea name="deskripsi" rows="4" class="form-control bg-light border-0" placeholder="Jelaskan detail menu...">{{ old('deskripsi') }}</textarea>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.menus.index') }}" class="btn btn-light px-4 py-2 rounded-pill fw-bold">Batal</a>
                            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill fw-bold bg-gradient-purple border-0">
                                <i class="fas fa-save me-2"></i> Simpan Menu
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="alert alert-info border-0 shadow-sm rounded-4">
                <h5 class="fw-bold"><i class="fas fa-info-circle me-2"></i> Tips</h5>
                <p class="small mb-0">Pilih kategori yang sesuai agar pelanggan lebih mudah menemukan menu Anda di halaman depan.</p>
            </div>
        </div>
    </div>
</div>
@endsection