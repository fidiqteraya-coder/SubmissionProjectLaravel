<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusans';

    protected $fillable = [
        'code',
        'nama',
        'jenjang',
        'akreditasi',
        'keterangan',
    ];
}
