<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\PenggunaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['nama', 'email', 'permintaan_role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';

    /** @use HasFactory<PenggunaFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class);
    }

    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class);
    }

    public function pelanggaranDibuat(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'pelapor_id');
    }

    public function pelanggaranDivalidasi(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'validator_id');
    }

    public function tindakLanjut(): HasMany
    {
        return $this->hasMany(TindakLanjut::class, 'penanggung_jawab_id');
    }

    public function perkembanganSikap(): HasMany
    {
        return $this->hasMany(PerkembanganSikap::class, 'penilai_id');
    }
}
