<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->restrictOnDelete();
            $table->foreignId('jenis_pelanggaran_id')->constrained('jenis_pelanggaran')->restrictOnDelete();
            $table->foreignId('pelapor_id')->constrained('pengguna')->restrictOnDelete();
            $table->foreignId('validator_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->dateTime('tanggal_kejadian')->index();
            $table->string('lokasi_kejadian', 255);
            $table->text('deskripsi');
            $table->unsignedInteger('poin_diberikan')->nullable();
            $table->string('status', 30)->default('menunggu')->index();
            $table->text('alasan_penolakan')->nullable();
            $table->dateTime('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggaran');
    }
};
