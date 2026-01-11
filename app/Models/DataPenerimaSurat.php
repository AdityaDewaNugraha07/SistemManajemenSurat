<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataPenerimaSurat extends Model
{
    use HasFactory;

    protected $table = 'data_penerima_surat'; // Sesuaikan nama tabel

    protected $fillable = [
        'nama',
        'nomor_handphone',
    ];
}
