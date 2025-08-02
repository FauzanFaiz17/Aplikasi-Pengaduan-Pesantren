<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul_laporan',
        'nama_korban',
        'kelas_asrama',
        'usia_korban',
        'waktu_kejadian',
        'lokasi_kejadian',
        'jenis_tindakan_id',
        'kronologi',
        'status',
        'tingkat_keparahan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenisTindakan()
    {
        return $this->belongsTo(JenisTindakan::class);
    }
}
