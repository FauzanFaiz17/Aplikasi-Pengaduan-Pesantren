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
    {{-- Data Dummy untuk Testing Tampilan. Ganti dengan data asli dari controller. --}}
    @php
        $reports = collect([
            (object)['id' => 1, 'judul_laporan' => 'Laporan Kasus A', 'pelapor' => (object)['name' => 'Pelapor Satu'], 'created_at' => now()->subDay(), 'status' => 'diproses', 'tingkat_keparahan' => 'sedang'],
            (object)['id' => 2, 'judul_laporan' => 'Kejadian di Asrama B', 'pelapor' => (object)['name' => 'Pelapor Dua'], 'created_at' => now()->subDays(2), 'status' => 'terkirim', 'tingkat_keparahan' => null],
            (object)['id' => 3, 'judul_laporan' => 'Insiden C', 'pelapor' => (object)['name' => 'Pelapor Tiga'], 'created_at' => now()->subDays(3), 'status' => 'selesai', 'tingkat_keparahan' => 'ringan'],
            (object)['id' => 4, 'judul_laporan' => 'Masalah di Area Dapur', 'pelapor' => (object)['name' => 'Pelapor Satu'], 'created_at' => now()->subDays(4), 'status' => 'diverifikasi', 'tingkat_keparahan' => 'ringan'],
            (object)['id' => 5, 'judul_laporan' => 'Laporan Kasus Berat', 'pelapor' => (object)['name' => 'Pelapor Empat'], 'created_at' => now()->subDays(5), 'status' => 'diproses', 'tingkat_keparahan' => 'berat'],
            (object)['id' => 6, 'judul_laporan' => 'Laporan Tambahan 1', 'pelapor' => (object)['name' => 'Pelapor Dua'], 'created_at' => now()->subDays(6), 'status' => 'terkirim', 'tingkat_keparahan' => null],
            (object)['id' => 7, 'judul_laporan' => 'Laporan Tambahan 2', 'pelapor' => (object)['name' => 'Pelapor Tiga'], 'created_at' => now()->subDays(7), 'status' => 'selesai', 'tingkat_keparahan' => 'sedang'],
            (object)['id' => 8, 'judul_laporan' => 'Laporan Tambahan 3', 'pelapor' => (object)['name' => 'Pelapor Satu'], 'created_at' => now()->subDays(8), 'status' => 'diproses', 'tingkat_keparahan' => 'ringan'],
            (object)['id' => 9, 'judul_laporan' => 'Laporan Tambahan 4', 'pelapor' => (object)['name' => 'Pelapor Dua'], 'created_at' => now()->subDays(9), 'status' => 'terkirim', 'tingkat_keparahan' => null],
            (object)['id' => 10, 'judul_laporan' => 'Laporan Tambahan 5', 'pelapor' => (object)['name' => 'Pelapor Tiga'], 'created_at' => now()->subDays(10), 'status' => 'selesai', 'tingkat_keparahan' => 'berat'],
            (object)['id' => 11, 'judul_laporan' => 'Laporan Tambahan 6', 'pelapor' => (object)['name' => 'Pelapor Satu'], 'created_at' => now()->subDays(11), 'status' => 'diproses', 'tingkat_keparahan' => 'sedang'],
        ]);
    @endphp

    <h3 class="mb-4">Manajemen Laporan</h3>

    <!-- Tabel Daftar Laporan -->
    <div class="card mt-4">
        <div class="card-header">
            <h5>Semua Laporan Masuk</h5>
        </div>
        <div class="card-body">
            {{-- Form untuk Filter dan Pencarian (dikontrol oleh JS) --}}
            <div class="row mb-3 g-3">
                <div class="col-md-8">
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari berdasarkan judul atau nama pelapor...">
                </div>
                <div class="col-md-4">
                    <select id="statusFilter" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Terkirim">Terkirim</option>
                        <option value="Diverifikasi">Diverifikasi</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
            </div>

            {{-- Tabel Laporan --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Judul Laporan</th>
                            <th>Pelapor</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                            <th>Tingkat Keparahan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="reportTableBody">
                        @forelse ($reports as $report)
                            <tr>
                                <td>{{ $report->judul_laporan }}</td>
                                <td>{{ $report->pelapor->name }}</td>
                                <td>{{ $report->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    @if($report->status == 'terkirim')
                                        <span class="badge bg-primary">Terkirim</span>
                                    @elseif($report->status == 'diverifikasi')
                                        <span class="badge bg-info text-dark">Diverifikasi</span>
                                    @elseif($report->status == 'diproses')
                                        <span class="badge bg-warning text-dark">Diproses</span>
                                    @elseif($report->status == 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    @if($report->tingkat_keparahan == 'ringan')
                                        <span class="badge bg-secondary">Ringan</span>
                                    @elseif($report->tingkat_keparahan == 'sedang')
                                        <span class="badge bg-warning text-dark">Sedang</span>
                                    @elseif($report->tingkat_keparahan == 'berat')
                                        <span class="badge bg-danger">Berat</span>
                                    @else
                                        <span class="badge bg-light text-dark">N/A</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    {{-- Tombol ini akan mengarah ke halaman proses.blade.php --}}
                                    <a href="/admin/proses/id" class="btn btn-sm btn-secondary">
                                        Lihat & Proses
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    Tidak ada laporan yang ditemukan.
                                </td>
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
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.getElementById('reportTableBody');
    const paginationControls = document.getElementById('pagination-controls');
    const allRows = Array.from(tableBody.querySelectorAll('tr'));
    const rowsPerPage = 10;
    const maxPageButtons = 10;
    let currentPage = 1;
    let filteredRows = allRows;

    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;

        filteredRows = allRows.filter(row => {
            if (row.children.length < 5) return false;

            const title = row.children[0].textContent.toLowerCase();
            const reporter = row.children[1].textContent.toLowerCase();
            const status = row.children[3].textContent.trim();

            const matchesSearch = title.includes(searchTerm) || reporter.includes(searchTerm);
            const matchesStatus = statusValue === "" || status === statusValue;

            return matchesSearch && matchesStatus;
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
            td.colSpan = 6;
            td.className = 'text-center py-4';
            td.textContent = 'Tidak ada laporan yang sesuai dengan kriteria Anda.';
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

    if (allRows.length === 1 && allRows[0].children[0].colSpan === 6) {
        // Do nothing if table is empty from server
    } else {
        handleFilterChange();
    }

    searchInput.addEventListener('keyup', handleFilterChange);
    statusFilter.addEventListener('change', handleFilterChange);
});
</script>
@endpush
