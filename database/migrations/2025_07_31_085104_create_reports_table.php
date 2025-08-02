<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('judul_laporan');
            $table->string('nama_korban');
            $table->string('kelas_asrama');
            $table->integer('usia_korban');
            $table->dateTime('waktu_kejadian');
            $table->string('lokasi_kejadian');
            $table->foreignId('jenis_tindakan_id')->constrained('jenis_tindakans')->onDelete('restrict');
            $table->text('kronologi');
            $table->enum('status', ['terkirim', 'diverifikasi', 'diproses', 'selesai'])->default('terkirim');
            $table->enum('tingkat_keparahan', ['ringan', 'sedang', 'berat'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('reports');
    }
};
