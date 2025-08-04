{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.base')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <img src="https://via.placeholder.com/150x40.png?text=Logo+Pesantren" alt="Logo" class="mb-3" style="height: 40px;">
                        <h3 class="fw-bold">Login Akun</h3>
                        <!-- <p class="text-muted">Selamat datang kembali!</p> -->
                    </div>

                    {{-- Menampilkan pesan error jika ada --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            Email atau password salah.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Login
                            </button>
                        </div>
                    </form>
                    
                    {{-- Link pendaftaran dihapus dan diganti pesan bantuan --}}
                    <div class="text-center mt-3">
                       <small class="text-muted">Tidak bisa login? Hubungi Pengelola Sistem.<br>
                       <a href="/" style="text-decoration: underline;">← Kembali ke Beranda</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection