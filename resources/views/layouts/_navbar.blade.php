{{-- resources/views/layouts/_navbar.blade.php --}}
<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            {{-- Ganti placeholder ini dengan logo Anda --}}
            <img src="https://via.placeholder.com/150x40.png?text=Logo+Pesantren" alt="Logo Pesantren" style="height: 40px;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/edukasi') }}">Edukasi</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>