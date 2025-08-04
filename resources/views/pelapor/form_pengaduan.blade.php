{{-- resources/views/pelapor/form_pengaduan.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Formulir Pengaduan Baru</h3>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title mb-4">Silakan isi data berikut dengan benar</h5>

            <form method="POST" action="{{ route('pengaduan.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Judul Laporan</label>
                        <input type="text" name="judul_laporan" value="{{ old('judul_laporan') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Korban</label>
                        <input type="text" name="nama_korban" value="{{ old('nama_korban') }}" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kelas / Asrama</label>
                        <input type="text" name="kelas_asrama" value="{{ old('kelas_asrama') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Usia Korban</label>
                        <input type="number" name="usia_korban" value="{{ old('usia_korban') }}" class="form-control" required min="1">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Waktu Kejadian</label>
                        <input type="datetime-local" name="waktu_kejadian" value="{{ old('waktu_kejadian') }}" class="form-control" required>
                    </div>
                     <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi Kejadian</label>
                        <input type="text" name="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Tindakan</label>
                    <select name="jenis_tindakan_id" class="form-select" required>
                        <option value="">-- Pilih Jenis Tindakan --</option>
                        @foreach($jenisTindakans as $jenis)
                            <option value="{{ $jenis->id }}" {{ old('jenis_tindakan_id') == $jenis->id ? 'selected' : '' }}>
                                {{ $jenis->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kronologi Kejadian</label>
                    <textarea name="kronologi" rows="5" class="form-control" placeholder="Jelaskan kronologi kejadian secara detail..." required>{{ old('kronologi') }}</textarea>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection