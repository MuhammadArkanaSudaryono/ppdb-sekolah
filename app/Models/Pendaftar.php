<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pendaftar extends Model
{
    protected $table = 'pendaftar';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nisn',
        'asal_sekolah',
        'alamat',
        'no_hp',
        'jurusan_pilihan',
        'status',
        'foto',
        'bukti_transfer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function berkas()
    {
        return $this->hasMany(Berkas::class);
    }

    public function seleksi()
    {
        return $this->hasOne(Seleksi::class);
    }

    use SoftDeletes;
}
