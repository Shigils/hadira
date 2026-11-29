<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $fillable = [
        'nama',
        'jam_masuk',
        'jam_pulang',
    ];

    public function penjadwalan(): HasMany
    {
        return $this->hasMany(PenjadwalanPengguna::class, 'jadwal_id');
    }

    protected function rentangJam(): Attribute
    {
        return Attribute::get(fn (): string => substr((string) $this->jam_masuk, 0, 5).' – '.substr((string) $this->jam_pulang, 0, 5));
    }
}
