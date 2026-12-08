<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perkembangan_sikap', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->restrictOnDelete();
            $table->foreignId('tindak_lanjut_id')->nullable()->constrained('tindak_lanjut')->nullOnDelete();
            $table->foreignId('penilai_id')->constrained('pengguna')->restrictOnDelete();
            $table->date('tanggal_penilaian');
            $table->string('aspek_sikap', 100);
            $table->text('catatan')->nullable();
            $table->string('hasil_perkembangan', 100);
            $table->timestamps();
            $table->index('siswa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perkembangan_sikap');
    }
};
