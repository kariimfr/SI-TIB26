<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['pelanggaran_id', 'penanggung_jawab_id', 'jenis_tindak_lanjut', 'catatan', 'tanggal_tindak_lanjut', 'status'])]
class TindakLanjut extends Model
{
    use HasFactory;

    protected $table = 'tindak_lanjut';

    protected function casts(): array
    {
        return ['tanggal_tindak_lanjut' => 'date'];
    }

    public function pelanggaran(): BelongsTo
    {
        return $this->belongsTo(Pelanggaran::class);
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'penanggung_jawab_id');
    }

    public function perkembanganSikap(): HasMany
    {
        return $this->hasMany(PerkembanganSikap::class);
    }
}
