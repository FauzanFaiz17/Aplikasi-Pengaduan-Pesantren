@extends('layouts.app')

@push('styles')
<style>
    .summary-card {
        border-left: 5px solid;
        transition: transform 0.2s ease-in-out;
    }
    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .card-total { border-color: #6f42c1; } /* Ungu */
    .card-terkirim { border-color: #0d6efd; } /* Biru */
    .card-diverifikasi { border-color: #0dcaf0; } /* Cyan */
    .card-diproses { border-color: #ffc107; } /* Kuning */
    .card-selesai { border-color: #198754; } /* Hijau */
    .card-ringan { border-color: #6c757d; } /* Abu-abu */
    .card-sedang { border-color: #fd7e14; } /* Oranye */
    .card-berat { border-color: #dc3545; } /* Merah */

    .card-icon {
        font-size: 2.5rem;
        opacity: 0.3;
    }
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
    {{-- Data untuk kartu ringkasan (placeholder). Ganti dengan data asli dari controller. --}}
    @php
        $summary = (object) [
            'total' => 125,
            'terkirim' => 15,
            'diverifikasi' => 20,
            'diproses' => 40,
            'selesai' => 50,
            'ringan' => 60,
            'sedang' => 45,
            'berat' => 20,
        ];
    @endphp

    <h3 class="mb-4">Menu Utama</h3>

    <!-- Kartu Ringkasan -->
    <div class="row g-4">
        {{-- Total Laporan --}}
        <div class="col-12">
            <div class="card summary-card card-total shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title text-secondary">Total Laporan</h5>
                        <p class="card-text fs-2 fw-bold">{{ $summary->total }}</p>
                    </div>
                    <i class="fa-solid fa-file-alt card-icon"></i>
                </div>
            </div>
        </div>
    </div>


    <!-- Tabel Daftar Laporan -->
    <div class="card mt-5">
        <div class="card-header">
            <h5>Daftar Laporan Masuk</h5>
        </div>
        <div class="card-body">
            {{-- Form untuk Filter dan Pencarian (sekarang dikontrol oleh JS) --}}
            <div class="row mb-3 g-3">
                <div class="col-md-8">
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari berdasarkan judul laporan...">
                </div>
                <div class="col-md-4">
                    <select id="statusFilter" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Terkirim">Terkirim</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                        {{-- Tambahkan status lain jika ada --}}
                    </select>
                </div>
            </div>

            {{-- Tabel Laporan (Struktur Sesuai Permintaan) --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Judul Laporan</th>
                            <th>Tanggal Dilaporkan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="reportTableBody">
                        {{-- Data tabel akan diisi oleh data asli dari controller --}}
                        @forelse ($reports as $report)
                            <tr>
                                <td>{{ $report->judul_laporan }}</td>
                                <td>{{ $report->created_at->format('d F Y, H:i') }}</td>
                                <td>
                                    @if($report->status == 'dikirim')
                                        <span class="badge bg-primary">Terkirim</span>
                                    @elseif($report->status == 'diproses')
                                        <span class="badge bg-warning text-dark">Diproses</span>
                                    @elseif($report->status == 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($report->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    Anda belum membuat laporan apapun.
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
    <br>
    {{-- ... Kartu ringkasan lainnya ... --}}
    <div class="row g-4">
        <h3>Ringkasan Laporan</h3>
        <div class="col-lg-3 col-md-6"><div class="card summary-card card-terkirim shadow-sm"><div class="card-body"><h6 class="card-title text-secondary">Terkirim</h6><p class="card-text fs-3 fw-bold">{{ $summary->terkirim }}</p></div></div></div>
        <div class="col-lg-3 col-md-6"><div class="card summary-card card-diverifikasi shadow-sm"><div class="card-body"><h6 class="card-title text-secondary">Diverifikasi</h6><p class="card-text fs-3 fw-bold">{{ $summary->diverifikasi }}</p></div></div></div>
        <div class="col-lg-3 col-md-6"><div class="card summary-card card-diproses shadow-sm"><div class="card-body"><h6 class="card-title text-secondary">Diproses</h6><p class="card-text fs-3 fw-bold">{{ $summary->diproses }}</p></div></div></div>
        <div class="col-lg-3 col-md-6"><div class="card summary-card card-selesai shadow-sm"><div class="card-body"><h6 class="card-title text-secondary">Selesai</h6><p class="card-text fs-3 fw-bold">{{ $summary->selesai }}</p></div></div></div>
        <div class="col-lg-4 col-md-6"><div class="card summary-card card-ringan shadow-sm"><div class="card-body"><h6 class="card-title text-secondary">Tingkat Ringan</h6><p class="card-text fs-3 fw-bold">{{ $summary->ringan }}</p></div></div></div>
        <div class="col-lg-4 col-md-6"><div class="card summary-card card-sedang shadow-sm"><div class="card-body"><h6 class="card-title text-secondary">Tingkat Sedang</h6><p class="card-text fs-3 fw-bold">{{ $summary->sedang }}</p></div></div></div>
        <div class="col-lg-4 col-md-6"><div class="card summary-card card-berat shadow-sm"><div class="card-body"><h6 class="card-title text-secondary">Tingkat Berat</h6><p class="card-text fs-3 fw-bold">{{ $summary->berat }}</p></div></div></div>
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
    const maxPageButtons = 5;
    let currentPage = 1;
    let filteredRows = allRows;

    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;

        filteredRows = allRows.filter(row => {
            if (row.children.length < 3) return false;

            const title = row.children[0].textContent.toLowerCase();
            const status = row.children[2].textContent.trim();

            const matchesSearch = title.includes(searchTerm);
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
            td.colSpan = 3;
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

        // Previous Button
        paginationControls.appendChild(createNavButton('&laquo;', currentPage > 1, () => {
            currentPage--;
            render();
        }));

        // Page Number Buttons
        const startPage = Math.floor((currentPage - 1) / maxPageButtons) * maxPageButtons + 1;
        const endPage = Math.min(startPage + maxPageButtons - 1, pageCount);

        for (let i = startPage; i <= endPage; i++) {
            paginationControls.appendChild(createPageButton(i));
        }

        // Next Button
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

    // Initial check and render
    if (allRows.length === 1 && allRows[0].children[0].colSpan === 3) {
        // Do nothing if table is empty from server
    } else {
        handleFilterChange();
    }

    // Event listeners
    searchInput.addEventListener('keyup', handleFilterChange);
    statusFilter.addEventListener('change', handleFilterChange);
});
</script>
@endpush
