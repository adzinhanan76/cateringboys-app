@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-dark mb-4">Tambah Kategori Baru</h4>
                    
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control form-control-lg bg-light border-0" placeholder="Contoh: Makanan Berat, Minuman, Dessert" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.menus.create') }}" class="btn btn-light px-4 py-2 rounded-pill fw-bold">Kembali</a>
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill fw-bold">
                                <i class="fas fa-save me-2"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection