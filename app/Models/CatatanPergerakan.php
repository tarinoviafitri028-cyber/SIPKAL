<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanPergerakan extends Model
{
    protected $fillable = [
        'pergerakan_id',
        'isi_catatan',
    ];

    public function pergerakanKapal()
    {
        return $this->belongsTo(PergerakanKapal::class, 'pergerakan_id');
    }
}
