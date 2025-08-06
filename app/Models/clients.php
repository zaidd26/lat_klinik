<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class clients extends Model
{
    protected $table = "clients";
    protected $fillable = [
        'nama_lengkap',
        'no_hp',
        'email',
        'alamat',
        'jk',
        'tanggal_lahir',
        'status',
        'foto',
    ];

    public $timestamps = false;
}

