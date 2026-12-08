<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_pelanggaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tata_tertib_id')->constrained('tata_tertib')->restrictOnDelete();
            $table->string('nama_pelanggaran', 150);
            $table->string('kategori', 50);
            $table->unsignedInteger('poin')->default(0);
            $table->text('deskripsi')->nullable();
            $table->string('status', 30)->default('aktif')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_pelanggaran');
    }
};
