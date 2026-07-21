<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PergerakanKapal extends Model
{
    protected $fillable = [
        'kapal_id',
        'tk_kapal_id',
        'user_id',
        'status_pergerakan',
        'waktu_kejadian',
        'pelabuhan_asal',
        'pelabuhan_tujuan',
        'operator_vhf',
        'eta',
        'jumlah_penumpang_dn',
        'jumlah_penumpang_ln',
        'kendaraan_r2',
        'kendaraan_r3',
        'kendaraan_r4',
        'kendaraan_r6',
        'kendaraan_bus',
        'keterangan_muatan',
        'muatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kejadian' => 'datetime',
            'eta' => 'datetime',
        ];
    }

    public function kapal()
    {
        return $this->belongsTo(Kapal::class);
    }

    public function tkKapal()
    {
        return $this->belongsTo(Kapal::class, 'tk_kapal_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function catatanPergerakans()
    {
        return $this->hasMany(CatatanPergerakan::class, 'pergerakan_id');
    }
}
