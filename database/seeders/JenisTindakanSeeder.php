<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisTindakan;

class JenisTindakanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $data = [
            ['kode' => '1', 'nama' => 'Cat Calling', 'deskripsi' => 'Bersiul, menggoda, atau memanggil korban dengan maksud melecehkan.'],
            ['kode' => '2', 'nama' => 'Menatap Seksual', 'deskripsi' => 'Menatap korban dengan nuansa seksual.'],
            ['kode' => '3', 'nama' => 'Pesan Bernuansa Seksual', 'deskripsi' => 'Mengirim pesan, gambar, atau lelucon bernuansa seksual.'],
            ['kode' => '4', 'nama' => 'Pelecehan Fisik', 'deskripsi' => 'Menyentuh alat vital saat korban sadar atau tidur.'],
            // Tambahkan jenis tindakan lainnya sesuai SOP
        ];

        foreach ($data as $item) {
            JenisTindakan::create($item);
        }
    }
}
