<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'jenis_diskon',
        'nilai_diskon',
        'minimal_belanja',
        'kuota',
        'tanggal_mulai',
        'tanggal_berakhir',
        'status',
        'syarat',
    ];
}
