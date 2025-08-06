<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class doctors extends Model
{
    protected $table = "doctors";
    protected $fillable = [
        'nama_dokter',
        'gelar_depan',
        'gelar_belakang',
        'spesialis',
        'status',
        'jk',
        'alamat',
        'telepon',
        'agama',
        'foto',
    ];

    public $timestamps = false;
}
