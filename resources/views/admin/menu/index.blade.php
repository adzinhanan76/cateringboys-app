@extends('layouts.admin')

@section('title', 'Kelola Menu Makanan')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Daftar Menu Makanan</h3>
        <a href="{{ route('admin.menus.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-2"></i> Tambah Menu Baru
        </a>
    </div>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="width: 100%;">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary text-uppercase font-weight-bold text-xs">Gambar</th>
                            <th class="py-3 text-secondary text-uppercase font-weight-bold text-xs">Nama & Deskripsi</th>
                            <th class="py-3 text-secondary text-uppercase font-weight-bold text-xs">Harga</th>
                            <th class="px-4 py-3 text-secondary text-uppercase font-weight-bold text-xs text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                            <tr>
                                <td class="px-4">
                                    @if($menu->gambar)
                                        <img src="{{ asset('storage/' . $menu->gambar) }}" class="rounded-3 shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 60px;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <h6 class="mb-1 text-dark fw-bold">{{ $menu->nama }}</h6>
                                    <small class="text-muted text-wrap" style="max-width: 300px; display:block;">
                                        {{ Str::limit($menu->deskripsi, 50) }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-4 text-end">
                                    <a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="fas fa-hamburger text-muted mb-3" style="font-size: 3rem;"></i>
                                        <h6 class="text-muted">Belum ada menu makanan yang ditambahkan.</h6>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection