{{-- resources/views/pelapor/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Menu Utama</h3>
        <a href="{{ url('/pengaduan/buat') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Buat Laporan Baru
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            Riwayat Laporan Anda
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Judul Laporan</th>
                            <th>Tanggal Dilaporkan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                <td colspan="3" class="text-center">Anda belum membuat laporan apapun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


@endsection