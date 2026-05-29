<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Periode extends Model
{
    protected $fillable = [
        'nama',
        'tahun',
        'deskripsi',
        'status',
    ];

    public function kriterias(): HasMany
    {
        return $this->hasMany(Kriteria::class);
    }

    public function alternatifs(): HasMany
    {
        return $this->hasMany(Alternatif::class);
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
