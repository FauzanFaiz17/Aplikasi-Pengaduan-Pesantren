{{-- resources/views/edukasi.blade.php --}}
@extends('layouts.base')

@push('styles')
<style>
    /* Anda bisa copy-paste style dari landing page jika ingin konsisten */
    .btn-primary {
        background-color: #28a745;
        border-color: #28a745;
    }
    .content-section {
        padding: 60px 0;
    }
    .content-section h1 {
        font-weight: 500;
        margin-bottom: 30px;
    }
    .content-section .card {
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
    {{-- Memanggil Navbar --}}
    @include('layouts._navbar')

    {{-- Content Section --}}
    <div class="container content-section">
        <h1>Pusat Edukasi Kekerasan Seksual</h1>
        <p class="lead">Memahami adalah langkah pertama untuk mencegah. Berikut adalah beberapa informasi penting mengenai kekerasan seksual.</p>
        <hr>

        {{-- Konten Edukasi (Contoh) --}}
        <div class="card">
            <div class="card-header">
                <h5>Apa itu Kekerasan Seksual?</h5>
            </div>
            <div class="card-body">
                <p>Kekerasan seksual adalah setiap tindakan yang bernuansa seksual yang dilakukan secara sepihak dan tidak dikehendaki oleh korban.</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Bentuk-Bentuk Kekerasan Seksual</h5>
            </div>
            <div class="card-body">
                <p>Bentuknya sangat beragam, mulai dari pelecehan verbal, non-verbal (siulan, lirikan), pelecehan fisik (sentuhan tidak diinginkan), hingga pemerkosaan.</p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5>Mitos dan Fakta</h5>
            </div>
            <div class="card-body">
                <p><strong>Mitos:</strong> Pakaian korban memancing pelaku. <br><strong>Fakta:</strong> Apapun pakaiannya, tidak ada yang berhak menjadi korban kekerasan seksual. Satu-satunya penyebab adalah niat pelaku.</p>
            </div>
        </div>
    </div>
@endsection