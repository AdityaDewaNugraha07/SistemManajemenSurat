<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    use HasFactory;

    protected $table = 'surat_masuk'; // Sesuaikan nama tabel

    protected $fillable = [
        'nomor_agenda',
        'tanggal_agenda',
        'nomor_surat',
        'tanggal_surat',
        'asal_surat',
        'tujuan_surat',
        'perihal',
        'sifat_surat',
        'file_surat',
        'status_disposisi',
    ];

    public function disposisi()
    {
        // Relasi menggunakan nomor_surat sebagai foreign key
        return $this->hasMany(Disposisi::class, 'nomor_surat', 'nomor_surat');
    }

    public function penerima()
    {
        return $this->belongsTo(DataPenerimaSurat::class, 'tujuan_surat');
    }
}