<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    protected $fillable = [
        'tahun_ajaran',
        'semester',
        'status',
    ];

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }
}