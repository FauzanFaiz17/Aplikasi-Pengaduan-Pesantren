@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Proses dan Detail Laporan</h3>

    {{-- Anggap kita mendapatkan data laporan dari controller dengan variabel $report --}}
    {{-- @php
        // Data dummy untuk testing tampilan. Ganti dengan data asli dari controller.
        $report = (object) [
            'id' => 1,
            'judul_laporan' => 'Contoh Judul Laporan dari Pelapor',
            'nama_korban' => 'Nama Korban (Disamarkan)',
            'kelas_asrama' => 'Asrama Al-Ikhlas',
            'usia_korban' => 16,
            'waktu_kejadian' => now()->subDays(2),
            'lokasi_kejadian' => 'Area Belakang Dapur Umum',
            'jenis_tindakan' => (object)['nama' => 'Menatap dengan nuansa seksual'],
            'kronologi' => 'Ini adalah contoh kronologi kejadian yang diceritakan oleh pelapor. Isinya bisa sangat panjang dan menjelaskan detail dari tindakan yang dialami oleh korban.',
            'status' => 'diverifikasi',
            'tingkat_keparahan' => 'ringan',
        ];
    @endphp --}}

    <div class="row">
        {{-- Kolom Kiri: Form Detail Laporan (Read-only) --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5>Detail Laporan Masuk</h5>
                </div>
                <div class="card-body">
                    {{-- Judul Laporan --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Laporan</label>
                        <input type="text" value="{{ $report->judul_laporan ?? '' }}" class="form-control" readonly>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Korban</label>
                            <input type="text" value="{{ $report->nama_korban ?? '' }}" class="form-control" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kelas / Asrama</label>
                            <input type="text" value="{{ $report->kelas_asrama ?? '' }}" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Usia Korban</label>
                            <input type="text" value="{{ $report->usia_korban ?? '' }}" class="form-control" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Waktu Kejadian</label>
                            <input type="text" value="{{ isset($report->waktu_kejadian) ? \Carbon\Carbon::parse($report->waktu_kejadian)->format('d F Y, H:i') : '' }}" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Lokasi Kejadian</label>
                        <input type="text" value="{{ $report->lokasi_kejadian ?? '' }}" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Tindakan</label>
                        <input type="text" value="{{ $report->jenis_tindakan->nama ?? '' }}" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kronologi Kejadian</label>
                        <textarea rows="6" class="form-control" readonly>{{ $report->kronologi ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Form Aksi Admin --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Aksi Admin</h5>
                </div>
                <div class="card-body">
                    {{-- Ganti action ke route yang sesuai untuk update --}}
                    <form method="POST" action="{{-- route('admin.laporan.update', $report->id) --}}">
                        @csrf
                        @method('PUT')

                        {{-- Dropdown Status Laporan --}}
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">Ubah Status Laporan</label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="terkirim" {{ ($report->status ?? '') == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                                <option value="diverifikasi" {{ ($report->status ?? '') == 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                                <option value="diproses" {{ ($report->status ?? '') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ ($report->status ?? '') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>

                        {{-- Dropdown Tingkat Keparahan --}}
                        <div class="mb-4">
                            <label for="tingkat_keparahan" class="form-label fw-bold">Tetapkan Tingkat Keparahan</label>
                            <select id="tingkat_keparahan" name="tingkat_keparahan" class="form-select">
                                <option value="">-- Belum Ditetapkan --</option>
                                <option value="ringan" {{ ($report->tingkat_keparahan ?? '') == 'ringan' ? 'selected' : '' }}>Ringan</option>
                                <option value="sedang" {{ ($report->tingkat_keparahan ?? '') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="berat" {{ ($report->tingkat_keparahan ?? '') == 'berat' ? 'selected' : '' }}>Berat</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection