<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\User;
use App\Models\JenisTindakan;
use Illuminate\Support\Str;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'pelapor')->first();
        $jenis = JenisTindakan::inRandomOrder()->first();

        for ($i = 0; $i < 100; $i++) {
            Report::create([
                'user_id' => $user->id,
                'judul_laporan' => 'Contoh Laporan',
                'nama_korban' => 'Ahmad S',
                'kelas_asrama' => '12 IPA 1 / Blok B',
                'usia_korban' => 17,
                'waktu_kejadian' => now()->subDays(2),
                'lokasi_kejadian' => 'Kamar Mandi Barat',
                'jenis_tindakan_id' => $jenis->id,
                'kronologi' => 'Kronologi kejadian secara singkat ditulis di sini.',
                'status' => 'terkirim',
                'tingkat_keparahan' => null,
            ]);
        }
    }
}
