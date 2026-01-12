@extends('layouts.guest')

@section('content')
<style>
    .login-container {
        min-height: 100vh;
        background-color: #fff;
    }
    /* Gambar Sisi Kiri (Ganti URL jika mau) */
    .image-side {
        background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=2070&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        position: relative;
    }
    .image-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.6));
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
        max-width: 400px;
    }
    .btn-login {
        background-color: #198754;
        border: none;
        color: white;
        padding: 12px;
        width: 100%;
        border-radius: 50px;
        font-weight: bold;
        transition: 0.3s;
    }
    .btn-login:hover {
        background-color: #146c43;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(20, 108, 67, 0.3);
    }
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label {
        color: #198754;
        font-weight: bold;
    }
    .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
    }
</style>

<div class="container-fluid p-0 overflow-hidden">
    <div class="row g-0 login-container">
        
        {{-- SISI KIRI: GAMBAR --}}
        <div class="col-lg-7 d-none d-lg-block image-side">
            <div class="image-overlay">
                <h2 class="fw-bold display-5 mb-2">Selamat Datang Kembali</h2>
                <p class="fs-5">Masuk untuk melanjutkan pesanan katering favorit Anda.</p>
            </div>
        </div>

        {{-- SISI KANAN: FORM LOGIN --}}
        <div class="col-lg-5 form-side">
            <div class="form-wrapper">
                <div class="text-center mb-5">
                    <h3 class="fw-bold text-dark">Login Akun</h3>
                    <p class="text-muted">Silakan masukkan email dan password Anda</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- EMAIL --}}
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control rounded-3" id="email" name="email" 
                               placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                        <label for="email"><i class="fas fa-envelope me-2 text-muted"></i>Email Address</label>
                        @error('email')
                            <span class="text-danger small ms-2">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control rounded-3" id="password" name="password" 
                               placeholder="Password" required autocomplete="current-password">
                        <label for="password"><i class="fas fa-lock me-2 text-muted"></i>Password</label>
                        @error('password')
                            <span class="text-danger small ms-2">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- REMEMBER ME --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-muted small" for="remember">
                                Ingat Saya
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a class="text-success small fw-bold text-decoration-none" href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    {{-- TOMBOL LOGIN --}}
                    <button type="submit" class="btn-login shadow mb-4">
                        MASUK SEKARANG <i class="fas fa-sign-in-alt ms-2"></i>
                    </button>

                    {{-- DAFTAR BARU --}}
                    <div class="text-center">
                        <p class="text-muted small">Belum punya akun? 
                            <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Daftar disini</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection