<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tindak_lanjut', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggaran_id')->constrained('pelanggaran')->restrictOnDelete();
            $table->foreignId('penanggung_jawab_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('jenis_tindak_lanjut', 150);
            $table->text('catatan')->nullable();
            $table->date('tanggal_tindak_lanjut')->nullable();
            $table->string('status', 30)->default('menunggu')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tindak_lanjut');
    }
};
