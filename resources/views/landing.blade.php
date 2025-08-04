{{-- resources/views/landing.blade.php --}}
@extends('layouts.base')

@section('content')
    {{-- Memanggil Navbar --}}
    @include('layouts._navbar')

    {{-- Hero Section --}}
    <section class="py-5 text-center bg-light-gray">
        <div class="container">
            <h1 class="display-5 fw-bold">Aplikasi Pengaduan Pesantren</h1>
            <p class="fs-5 text-muted col-lg-8 mx-auto">Platform Pengaduan Kekerasan Seksual yang Aman dan Rahasia untuk Lingkungan Pesantren Anda  .</p>
            <a href="{{ url('/pengaduan/buat') }}" class="btn btn-primary btn-lg mt-3">Buat Laporan Sekarang</a>
        </div>
    </section>

    {{-- Features Section --}}
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Mengapa Melapor di Sini?</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="p-4 rounded-3 feature-card h-100">
                        <i class="fa-solid fa-shield-halved fs-1 text-primary mb-3"></i>
                        <h4 class="fw-bold">Aman & Rahasia</h4>
                        <p>Identitas Anda terlindungi dan laporan Anda dienkripsi untuk kerahasiaan maksimal.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="p-4 rounded-3 feature-card h-100">
                        <i class="fa-solid fa-file-pen fs-1 text-primary mb-3"></i>
                        <h4 class="fw-bold">Mudah Digunakan</h4>
                        <p>Formulir pelaporan yang sederhana dan intuitif, dapat diakses kapan saja dan di mana saja.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="p-4 rounded-3 feature-card h-100">
                        <i class="fa-solid fa-rocket fs-1 text-primary mb-3"></i>
                        <h4 class="fw-bold">Respon Cepat</h4>
                        <p>Tim khusus akan meninjau setiap laporan yang masuk dengan sigap dan profesional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Partner Logos Section --}}
    <section class="py-5 bg-light-gray">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Didukung Oleh</h2>
            <div class="row justify-content-center align-items-center">
                <div class="col-6 col-md-3 text-center">
                    <img src="https://via.placeholder.com/200x60.png?text=Logo+Pesantren" class="img-fluid" alt="Logo Pesantren Nurul Huda">
                </div>
                <div class="col-6 col-md-3 text-center">
                    <img src="https://via.placeholder.com/200x60.png?text=Logo+UNIGA" class="img-fluid" alt="Logo Universitas Garut">
                </div>
            </div>
        </div>
    </section>

    {{-- Footer Section --}}
    <footer class="footer py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Aplikasi Pengaduan Pesantren. Semua Hak Cipta Dilindungi.</p>
            <p class="mb-0">Bekerja sama dengan Universitas Garut.</p>
        </div>
    </footer>
@endsection