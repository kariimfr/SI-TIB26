<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['pelanggaran_id', 'nama_file', 'path_file', 'tipe_file', 'ukuran_file', 'uploaded_by'])]
class BuktiPelanggaran extends Model
{
    use HasFactory;

    protected $table = 'bukti_pelanggaran';

    protected function casts(): array
    {
        return ['ukuran_file' => 'integer'];
    }

    public function pelanggaran(): BelongsTo
    {
        return $this->belongsTo(Pelanggaran::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'uploaded_by');
    }
}
