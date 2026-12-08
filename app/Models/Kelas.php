<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_kelas', 'tingkat', 'jurusan'])]
class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }
}
