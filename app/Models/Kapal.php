<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kapal extends Model
{
    protected $table = 'kapals';

    protected $fillable = [
        'nama_kapal',
        'jenis_kapal',
        'callsign',
        'mmsi',
        'flag',
        'gt',
        'panjang',
        'lebar',
        'agen',
    ];

    public function pergerakanKapals()
    {
        return $this->hasMany(PergerakanKapal::class);
    }
}
