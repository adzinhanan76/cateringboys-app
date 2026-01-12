@extends('layouts.guest')

@section('content')
<style>
    /* CUSTOM CSS UNTUK TAMPILAN PREMIUM */
    .register-container {
        min-height: 100vh;
        background-color: #fff;
    }
    .image-side {
        background: url('https://images.unsplash.com/photo-1543353071-87d8928ddbcc?q=80&w=1887&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        position: relative;
    }
    .image-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 3rem;
        color: white;
    }
    .form-side {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }
    .form-wrapper {
        width: 100%;
        max-width: 450px;
    }
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label {
        color: #198754; /* Warna Hijau Katering */
        font-weight: bold;
    }
    .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
    }
    .btn-primary-custom {
        background-color: #198754;
        border: none;
        padding: 12px;
        font-size: 16px;
        transition: all 0.3s;
    }
    .btn-primary-custom:hover {
        background-color: #146c43;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(20, 108, 67, 0.3);
    }
    /* Sembunyikan panah input number */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
</style>

<div class="container-fluid p-0 overflow-hidden">
    <div class="row g-0 register-container">
        
        {{-- BAGIAN KIRI: GAMBAR ESTETIK (Hanya muncul di Laptop/PC) --}}
        <div class="col-lg-6 d-none d-lg-block image-side">
            <div class="image-overlay">
                <h1 class="fw-bold display-4 mb-3">Rasa yang <br>Tak Terlupakan</h1>
                <p class="lead mb-4">Bergabunglah dengan ribuan pelanggan yang telah menikmati layanan katering terbaik kami.</p>
                <div class="d-flex gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-warning"></i> <span>Higienis</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-warning"></i> <span>Halal 100%</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-warning"></i> <span>Tepat Waktu</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN KANAN: FORM PENDAFTARAN --}}
        <div class="col-lg-6 form-side">
            <div class="form-wrapper">
                <div class="text-center mb-5">
                    <h3 class="fw-bold text-dark">Buat Akun Baru</h3>
                    <p class="text-muted">Isi data di bawah untuk memulai pesanan Anda</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- 1. NAMA LENGKAP (Floating Label) --}}
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control rounded-3" id="name" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus>
                        <label for="name"><i class="fas fa-user me-2 text-muted"></i>Nama Lengkap</label>
                        @error('name') <small class="text-danger ps-2">{{ $message }}</small> @enderror
                    </div>

                    {{-- 2. NO HP (Floating Label) --}}
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control rounded-3" id="no_hp" name="no_hp" placeholder="0812xxx" value="{{ old('no_hp') }}" required>
                        <label for="no_hp"><i class="fab fa-whatsapp me-2 text-muted"></i>No. WhatsApp / HP</label>
                        @error('no_hp') <small class="text-danger ps-2">{{ $message }}</small> @enderror
                    </div>

                    {{-- 3. EMAIL (Floating Label) --}}
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control rounded-3" id="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" required>
                        <label for="email"><i class="fas fa-envelope me-2 text-muted"></i>Alamat Email</label>
                        @error('email') <small class="text-danger ps-2">{{ $message }}</small> @enderror
                    </div>

                    {{-- 4. PASSWORD (Row) --}}
                    <div class="row g-2 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" class="form-control rounded-3" id="password" name="password" placeholder="Password" required autocomplete="new-password">
                                <label for="password"><i class="fas fa-lock me-2 text-muted"></i>Password</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" class="form-control rounded-3" id="password_confirmation" name="password_confirmation" placeholder="Confirm" required>
                                <label for="password_confirmation">Ulangi Password</label>
                            </div>
                        </div>
                        @error('password') <small class="text-danger ps-2">{{ $message }}</small> @enderror
                    </div>

                    {{-- TOMBOL DAFTAR --}}
                    <button type="submit" class="btn btn-primary-custom w-100 text-white rounded-pill fw-bold shadow">
                        DAFTAR SEKARANG
                    </button>

                    {{-- LOGIN LINK --}}
                    <div class="text-center mt-4">
                        <p class="text-muted small">Sudah punya akun? 
                            <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Masuk di sini</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection