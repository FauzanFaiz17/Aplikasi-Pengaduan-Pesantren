@extends('layouts.app') {{-- Sesuaikan dengan layout kamu --}}

@section('content')

    <div class="col-sm-12">
        <form method="POST" action="{{ route('pengaduan.store') }}">
            @csrf

            <div class="card">
                <div class="card-header">
                    <h5>Formulir Pengaduan Baru</h5>
                    <span>Silakan isi data berikut dengan benar</span>
                </div>
                <div class="card-block">

                    {{-- Judul Laporan --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Judul Laporan</label>
                        <div class="col-sm-10">
                            <input type="text" name="judul_laporan" value="{{ old('judul_laporan') }}" class="form-control" required>
                        </div>
                    </div>

                    {{-- Nama Korban --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Korban</label>
                        <div class="col-sm-10">
                            <input type="text" name="nama_korban" value="{{ old('nama_korban') }}" class="form-control" required>
                        </div>
                    </div>

                    {{-- Kelas/Asrama --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Kelas / Asrama</label>
                        <div class="col-sm-10">
                            <input type="text" name="kelas_asrama" value="{{ old('kelas_asrama') }}" class="form-control" required>
                        </div>
                    </div>

                    {{-- Usia Korban --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Usia Korban</label>
                        <div class="col-sm-10">
                            <input type="number" name="usia_korban" value="{{ old('usia_korban') }}" class="form-control" required min="1">
                        </div>
                    </div>

                    {{-- Waktu Kejadian --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Waktu Kejadian</label>
                        <div class="col-sm-10">
                            <input type="datetime-local" name="waktu_kejadian" value="{{ old('waktu_kejadian') }}" class="form-control" required>
                        </div>
                    </div>

                    {{-- Lokasi Kejadian --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Lokasi Kejadian</label>
                        <div class="col-sm-10">
                            <input type="text" name="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}" class="form-control" required>
                        </div>
                    </div>

                    {{-- Jenis Tindakan --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Jenis Tindakan</label>
                        <div class="col-sm-10">
                            <select name="jenis_tindakan_id" class="form-control" required>
                                <option value="">-- Pilih Jenis Tindakan --</option>
                                @foreach($jenisTindakans as $jenis)
                                    <option value="{{ $jenis->id }}" {{ old('jenis_tindakan_id') == $jenis->id ? 'selected' : '' }}>
                                        {{ $jenis->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Kronologi --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Kronologi Kejadian</label>
                        <div class="col-sm-10">
                            <textarea name="kronologi" rows="5" class="form-control" placeholder="Jelaskan kronologi kejadian" required>{{ old('kronologi') }}</textarea>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="form-group row">
                        <div class="col-sm-10 offset-sm-2">
                            <button type="submit" class="btn btn-primary">Kirim Laporan</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

@endsection
