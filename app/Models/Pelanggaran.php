<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['siswa_id', 'jenis_pelanggaran_id', 'pelapor_id', 'validator_id', 'tanggal_kejadian', 'lokasi_kejadian', 'deskripsi', 'poin_diberikan', 'status', 'alasan_penolakan', 'tanggal_verifikasi'])]
class Pelanggaran extends Model
{
    use HasFactory;

    protected $table = 'pelanggaran';

    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'datetime',
            'tanggal_verifikasi' => 'datetime',
            'poin_diberikan' => 'integer',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function jenisPelanggaran(): BelongsTo
    {
        return $this->belongsTo(JenisPelanggaran::class);
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pelapor_id');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'validator_id');
    }

    public function buktiPelanggaran(): HasMany
    {
        return $this->hasMany(BuktiPelanggaran::class);
    }

    public function tindakLanjut(): HasMany
    {
        return $this->hasMany(TindakLanjut::class);
    }
}
