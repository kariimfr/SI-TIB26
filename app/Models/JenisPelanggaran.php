<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tata_tertib_id', 'nama_pelanggaran', 'kategori', 'poin', 'deskripsi', 'status'])]
class JenisPelanggaran extends Model
{
    use HasFactory;

    protected $table = 'jenis_pelanggaran';

    protected function casts(): array
    {
        return ['poin' => 'integer'];
    }

    public function tataTertib(): BelongsTo
    {
        return $this->belongsTo(TataTertib::class);
    }

    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class);
    }
}
