<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    use HasFactory;

    protected $table = 'surat_keluar'; // Sesuaikan nama tabel

    protected $fillable = [
        'nomor_surat', 
        'tanggal_surat',
        'tujuan_surat',
        'perihal',
        'sifat_surat',
        'file_surat',
    ];

    public function disposisi()
    {
        return $this->belongsTo(SuratKeluar::class, 'nomor_surat', 'nomor_surat');
    }

}