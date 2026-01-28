<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seleksi extends Model
{
    protected $table = 'seleksi';

    protected $fillable = [
        'pendaftar_id',
        'nilai',
        'catatan'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
