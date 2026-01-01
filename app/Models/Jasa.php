<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jasa extends Model
{
    protected $table = 'donasi_jasas';

    protected $fillable = [
        'nama',
        'deskripsi',
        'penyedia',
        'rating',
    ];
}
