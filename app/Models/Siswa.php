<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['pengguna_id', 'kelas_id', 'rombel', 'nis', 'nisn', 'nama_siswa', 'jenis_kelamin', 'alamat', 'status'])]
class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class);
    }

    public function perkembanganSikap(): HasMany
    {
        return $this->hasMany(PerkembanganSikap::class);
    }
}
