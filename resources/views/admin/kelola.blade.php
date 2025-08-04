@extends('layouts.app')

@push('styles')
<style>
    /* Style untuk pagination */
    .pagination .page-link {
        cursor: pointer;
    }
    .pagination .page-item.active .page-link {
        z-index: 3;
        color: #fff;
        background-color: #198754; /* Warna hijau primer */
        border-color: #198754;
    }
    .pagination .page-item.disabled .page-link {
        color: #6c757d;
        pointer-events: none;
        background-color: #fff;
        border-color: #dee2e6;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    {{-- Data dummy diaktifkan untuk keperluan testing tampilan --}}
    @php
        $users = collect([
            (object)['id' => 1, 'name' => 'Superadmin Utama', 'email' => 'superadmin@example.com', 'role' => 'superadmin'],
            (object)['id' => 2, 'name' => 'Admin Satgas', 'email' => 'admin@example.com', 'role' => 'admin'],
            (object)['id' => 3, 'name' => 'Ustadz Ahmad (Pelapor)', 'email' => 'ahmad@example.com', 'role' => 'pelapor'],
            (object)['id' => 4, 'name' => 'Ketua Kobong (Pelapor)', 'email' => 'ketua.kobong@example.com', 'role' => 'pelapor'],
            (object)['id' => 5, 'name' => 'Admin Keuangan', 'email' => 'keuangan@example.com', 'role' => 'admin'],
            (object)['id' => 6, 'name' => 'Pengasuh Asrama Putra', 'email' => 'pengasuh.putra@example.com', 'role' => 'pelapor'],
        ]);
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Kelola Akun Pengguna</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahAkunModal">
            <i class="fa-solid fa-plus me-1"></i> Tambah Akun Baru
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            {{-- Form untuk Filter dan Pencarian (dikontrol oleh JS) --}}
            <div class="row mb-3 g-3">
                <div class="col-md-8">
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari berdasarkan nama atau email...">
                </div>
                <div class="col-md-4">
                    <select id="roleFilter" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="superadmin">Superadmin</option>
                        <option value="admin">Admin</option>
                        <option value="pelapor">Pelapor</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody">
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->role == 'superadmin')
                                        <span class="badge bg-danger">Superadmin</span>
                                    @elseif($user->role == 'admin')
                                        <span class="badge bg-warning text-dark">Admin</span>
                                    @else
                                        <span class="badge bg-secondary">Pelapor</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editAkunModal{{ $user->id }}">Edit</button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapusAkunModal{{ $user->id }}">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">Tidak ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Kontrol Pagination (dibuat oleh JS) --}}
            <nav>
                <ul class="pagination justify-content-center" id="pagination-controls">
                </ul>
            </nav>

        </div>
    </div>
</div>

<!-- Modal Tambah Akun -->
<div class="modal fade" id="tambahAkunModal" tabindex="-1" aria-labelledby="tambahAkunModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahAkunModalLabel">Form Tambah Akun Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- Action dikosongkan untuk keperluan desain --}}
            <form action="#" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="pelapor">Pelapor</option>
                            <option value="admin">Admin</option>
                            <option value="superadmin">Superadmin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modals untuk Edit dan Hapus (dibuat dinamis) --}}
@foreach ($users as $user)
    <!-- Modal Edit Akun -->
    <div class="modal fade" id="editAkunModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Akun: {{ $user->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                {{-- Action dikosongkan untuk keperluan desain --}}
                <form action="#" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="name" value="{{ $user->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" name="email" value="{{ $user->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru (Opsional)</label>
                            <input type="password" class="form-control" name="password">
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select class="form-select" name="role" required>
                                <option value="pelapor" {{ $user->role == 'pelapor' ? 'selected' : '' }}>Pelapor</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="superadmin" {{ $user->role == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Akun -->
    <div class="modal fade" id="hapusAkunModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Anda yakin ingin menghapus akun <strong>{{ $user->name }}</strong>?</p>
                    <p class="text-danger">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    {{-- Action dikosongkan untuk keperluan desain --}}
                    <form action="#" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const tableBody = document.getElementById('userTableBody');
    const paginationControls = document.getElementById('pagination-controls');
    const allRows = Array.from(tableBody.querySelectorAll('tr'));
    const rowsPerPage = 10;
    const maxPageButtons = 10;
    let currentPage = 1;
    let filteredRows = allRows;

    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const roleValue = roleFilter.value;

        filteredRows = allRows.filter(row => {
            if (row.children.length < 3) return false;

            const name = row.children[0].textContent.toLowerCase();
            const email = row.children[1].textContent.toLowerCase();
            const role = row.children[2].textContent.trim().toLowerCase();

            const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
            const matchesRole = roleValue === "" || role === roleValue;

            return matchesSearch && matchesRole;
        });
    }

    function displayPage() {
        tableBody.innerHTML = "";
        const start = rowsPerPage * (currentPage - 1);
        const end = start + rowsPerPage;
        const paginatedItems = filteredRows.slice(start, end);

        if (paginatedItems.length === 0 && allRows.length > 0) {
            const tr = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = 4;
            td.className = 'text-center py-4';
            td.textContent = 'Tidak ada pengguna yang sesuai dengan kriteria Anda.';
            tr.appendChild(td);
            tableBody.appendChild(tr);
        } else {
            paginatedItems.forEach(item => {
                tableBody.appendChild(item);
            });
        }
    }

    function setupPagination() {
        paginationControls.innerHTML = "";
        const pageCount = Math.ceil(filteredRows.length / rowsPerPage);
        if (pageCount <= 1) return;

        paginationControls.appendChild(createNavButton('&laquo;', currentPage > 1, () => {
            currentPage--;
            render();
        }));

        const startPage = Math.floor((currentPage - 1) / maxPageButtons) * maxPageButtons + 1;
        const endPage = Math.min(startPage + maxPageButtons - 1, pageCount);

        for (let i = startPage; i <= endPage; i++) {
            paginationControls.appendChild(createPageButton(i));
        }

        paginationControls.appendChild(createNavButton('&raquo;', currentPage < pageCount, () => {
            currentPage++;
            render();
        }));
    }
    
    function createPageButton(page) {
        const li = document.createElement('li');
        li.classList.add('page-item');
        if (page === currentPage) {
            li.classList.add('active');
        }

        const a = document.createElement('a');
        a.classList.add('page-link');
        a.innerText = page;
        a.addEventListener('click', function (e) {
            e.preventDefault();
            currentPage = page;
            render();
        });
        li.appendChild(a);
        return li;
    }

    function createNavButton(text, enabled, clickHandler) {
        const li = document.createElement('li');
        li.classList.add('page-item');
        if (!enabled) {
            li.classList.add('disabled');
        }

        const a = document.createElement('a');
        a.classList.add('page-link');
        a.innerHTML = text;
        if (enabled) {
            a.addEventListener('click', function(e) {
                e.preventDefault();
                clickHandler();
            });
        }
        li.appendChild(a);
        return li;
    }

    function render() {
        displayPage();
        setupPagination();
    }

    function handleFilterChange() {
        currentPage = 1;
        applyFilters();
        render();
    }

    if (allRows.length === 1 && allRows[0].children[0].colSpan === 4) {
        // Do nothing if table is empty from server
    } else {
        handleFilterChange();
    }

    searchInput.addEventListener('keyup', handleFilterChange);
    roleFilter.addEventListener('change', handleFilterChange);
});
</script>
@endpush
