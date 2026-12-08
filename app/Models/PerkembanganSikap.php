<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['siswa_id', 'tindak_lanjut_id', 'penilai_id', 'tanggal_penilaian', 'aspek_sikap', 'catatan', 'hasil_perkembangan'])]
class PerkembanganSikap extends Model
{
    use HasFactory;

    protected $table = 'perkembangan_sikap';

    protected function casts(): array
    {
        return ['tanggal_penilaian' => 'date'];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function tindakLanjut(): BelongsTo
    {
        return $this->belongsTo(TindakLanjut::class);
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'penilai_id');
    }
}
