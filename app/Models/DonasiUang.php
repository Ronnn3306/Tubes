<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonasiUang extends Model
{
    use HasFactory;

    protected $table = 'donasi_uangs';

    protected $fillable = [
        'nama_donatur',
        'jumlah',
        'metode_pembayaran',
        'pesan',
    ];
}
