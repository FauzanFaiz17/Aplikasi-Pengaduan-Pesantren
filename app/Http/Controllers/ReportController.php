<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisTindakan;
use App\Models\Report;

class ReportController extends Controller
{
    public function create()
    {
        $jenisTindakans = JenisTindakan::all();
        return view('pelapor.form_pengaduan', compact('jenisTindakans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'nama_korban' => 'required|string|max:255',
            'kelas_asrama' => 'required|string|max:255',
            'usia_korban' => 'required|integer|min:1',
            'waktu_kejadian' => 'required|date',
            'lokasi_kejadian' => 'required|string',
            'jenis_tindakan_id' => 'required|exists:jenis_tindakans,id',
            'kronologi' => 'required|string',
        ]);

        $validated['user_id'] = auth()->id();

        Report::create($validated);

        return redirect('/dashboard')->with('success', 'Laporan berhasil dikirim.');
    }

}
