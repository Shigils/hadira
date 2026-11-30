<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    protected $fillable = [
        'nama',
    ];

    /**
     * Nama peran dalam bahasa Indonesia untuk ditampilkan.
     * Kolom `nama` tetap memakai kunci internal (admin, manager, karyawan).
     */
    protected function label(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->nama) {
            'admin' => 'Admin',
            'manager' => 'Manajer',
            'karyawan' => 'Karyawan',
            default => ucfirst((string) $this->nama),
        });
    }

    public function penggunas(): HasMany
    {
        return $this->hasMany(Pengguna::class);
    }
}
