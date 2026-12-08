<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tata_tertib', function (Blueprint $table) {
            $table->id();
            $table->string('nama_peraturan', 150);
            $table->text('deskripsi')->nullable();
            $table->string('status', 30)->default('aktif')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tata_tertib');
    }
};
