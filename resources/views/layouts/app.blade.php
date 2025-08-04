{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pengaduan Pesantren</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bs-primary-rgb: 25, 135, 84;
            --sidebar-width: 280px;
        }
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #212529;
            z-index: 1100;
            transition: transform 0.3s ease-in-out;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 10px 20px;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            color: #fff;
            background-color: #343a40;
        }
        .sidebar .nav-link .fa-fw {
            margin-right: 10px;
        }
        .main-content {
            padding: 20px;
            padding-top: 60px;
            transition: margin-left 0.3s ease-in-out;
        }
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1200;
            border: none;
            background: #343a40;
            color: white;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 1.2rem;
            transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
        }
        .sidebar.is-visible ~ .sidebar-toggle {
            opacity: 0;
            visibility: hidden;
        }
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1099;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
        }
        .sidebar.is-visible ~ .sidebar-overlay {
            opacity: 1;
            visibility: visible;
        }
        .hidden {
            display: none !important;
        }
        
        /* CSS untuk Tombol Tutup di dalam sidebar */
        .sidebar-close-btn {
            text-decoration: none;
        }

        @media (min-width: 992px) {
            .sidebar {
                transform: translateX(0);
            }
            .main-content {
                margin-left: var(--sidebar-width);
                padding-top: 20px;
            }
             .sidebar-close-btn {
                display: none; /* Sembunyikan tombol tutup di desktop */
            }
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.is-visible {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            .sidebar-toggle {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<button class="sidebar-toggle" id="sidebar-toggle-btn">
    <i class="fa-solid fa-bars"></i>
</button>

<div class="sidebar d-flex flex-column p-3 text-white bg-dark" id="sidebar">
    {{-- HEADER SIDEBAR DENGAN TOMBOL TUTUP BARU --}}
    <div class="d-flex align-items-center mb-3 mb-md-0">
        <a href="/" class="d-flex align-items-center text-white text-decoration-none">
            <img src="https://via.placeholder.com/32" alt="" width="32" height="32" class="rounded-circle me-2">
            <span class="fs-4">Pilihan Aksi</span>
        </a>
        {{-- Tombol 'X' untuk menutup, hanya tampil di mobile --}}
        <a href="#" class="ms-auto sidebar-close-btn" id="sidebar-close-btn">
            <i class="fa-solid fa-xmark fs-4 text-white"></i>
        </a>
    </div>

    <hr>
    
    <ul class="nav nav-pills flex-column mb-auto justify-content-center">
        @if(auth()->user()->role == 'admin') 
             <li class="nav-item"><a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-house fa-fw"></i> Menu Utama</a></li>
            <!-- "Buat Pengaduan" perlu disesuaikan -->
            <li class="nav-item mt-2"><a href="{{ url('/pengaduan/buat') }}" class="nav-link {{ request()->is('pengaduan/buat*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-file-pen fa-fw"></i> Buat Laporan Baru</a></li>
            <!-- "Manajemen Laporan" hanya sidebar sementara untuk dilihat. Mungkin implementasinya akan disatukan saja langsung dari dashboard. -->
            <li><a href="{{ url('/admin/proses') }}" class="nav-link {{ request()->is('admin/proses*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-file-lines fa-fw"></i> Manajemen Laporan</a></li>
            <!-- "Manajemen Pengguna" perlu dihapus ketika sudah disesuaikan -->
            <li><a href="{{ url('/admin/kelola') }}" class="nav-link {{ request()->is('admin/kelola*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-users fa-fw"></i> Manajemen Pengguna</a></li>
            <li class="nav-item"><a href="{{ route('logout') }}" class="nav-link {{ request()->is('logout*') ? 'active' : 'text-white' }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa-solid fa-right-from-bracket fa-fw"></i> Keluar</a></li>
        @elseif(auth()->user()->role == 'superadmin')
             <li class="nav-item"><a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-house fa-fw"></i> Menu Utama</a></li>
            <!-- "Buat Pengaduan" perlu disesuaikan -->
            <li class="nav-item mt-2"><a href="{{ url('/pengaduan/buat') }}" class="nav-link {{ request()->is('pengaduan/buat*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-file-pen fa-fw"></i> Buat Laporan Baru</a></li>
            <li><a href="{{ url('/admin/proses') }}" class="nav-link {{ request()->is('admin/proses*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-file-lines fa-fw"></i> Manajemen Laporan</a></li>
            <li><a href="{{ url('/admin/kelola') }}" class="nav-link {{ request()->is('admin/kelola*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-users fa-fw"></i> Manajemen Pengguna</a></li>
            <li class="nav-item"><a href="{{ route('logout') }}" class="nav-link {{ request()->is('logout*') ? 'active' : 'text-white' }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa-solid fa-right-from-bracket fa-fw"></i> Keluar</a></li>
        @else
            <li class="nav-item"><a href="{{ url('/dashboard') }}" class="nav-link {{ request()->is('dashboard*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-house fa-fw"></i> Menu Utama</a></li>
            <li class="nav-item mt-2"><a href="{{ url('/pengaduan/buat') }}" class="nav-link {{ request()->is('pengaduan/buat*') ? 'active' : 'text-white' }}"><i class="fa-solid fa-file-pen fa-fw"></i> Buat Laporan Baru</a></li>
            <li class="nav-item"><a href="{{ route('logout') }}" class="nav-link {{ request()->is('logout*') ? 'active' : 'text-white' }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa-solid fa-right-from-bracket fa-fw"></i> Keluar</a></li>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        @endif
    </ul>
    
    <hr>
    <div class="dropdown">
        <!-- <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false"> -->
            <strong>{{ auth()->user()->name }}</strong>
        <!-- </a> -->
         <!-- <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="#">Profil</a></li> 
                <li><hr class="dropdown-divider"></li> 
            <li>
                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log out</a>
            </li>
        </ul> -->
    </div>
</div>

<div class="main-content">
    @yield('content')
</div>

<div class="sidebar-overlay" id="sidebar-overlay"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- JavaScript dengan LOGIKA BARU untuk Tombol Tutup Internal --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebar-toggle-btn');
        const closeBtn = document.getElementById('sidebar-close-btn');
        const overlay = document.getElementById('sidebar-overlay');

        function openSidebar() {
            sidebar.classList.add('is-visible');
            toggleBtn.classList.add('hidden');
        }

        function closeSidebar() {
            sidebar.classList.remove('is-visible');
            
            // Tunggu hingga transisi animasi selesai sebelum menampilkan tombol
            const transitionDuration = parseFloat(
                getComputedStyle(sidebar).transitionDuration
            ) * 1000 || 300; // Default 300ms jika tidak ada transisi
            
            setTimeout(() => {
                toggleBtn.classList.remove('hidden');
            }, transitionDuration + 50); // Tambah buffer 50ms untuk aman
        }

        toggleBtn.addEventListener('click', openSidebar);
        overlay.addEventListener('click', closeSidebar);
        closeBtn.addEventListener('click', function (e) {
            e.preventDefault();
            closeSidebar();
        });
    });
</script>
@stack('scripts')
</body>
</html>