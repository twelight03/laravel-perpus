<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuTamu extends Model
{
    protected $table = 'tb_buku_tamu';
    protected $primaryKey = 'id_tamu';
    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'nama',
        'instansi',
        'keperluan'
    ];
}
