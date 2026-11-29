<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusJadwal extends Model
{
    protected $fillable = [
        'nama',
    ];

    public function penjadwalan(): HasMany
    {
        return $this->hasMany(PenjadwalanPengguna::class, 'status_id');
    }
}
