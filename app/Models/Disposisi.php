<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disposisi extends Model
{
    use HasFactory;

    protected $table = 'disposisi'; // Sesuaikan nama tabel

    protected $fillable = [
        'nomor_surat',
        'tanggal_surat',
        'asal_surat',
        'tujuan_surat',
        'perihal',
        'diteruskan_kepada',
        'isi_disposisi',
        'sifat_disposisi',
        'tanggal_disposisi',
        'status_surat_keluar_dibuat',
        'file_surat',
    ];

    public function suratMasuk()
    {
        // Relasi hanya menggunakan nomor_surat sebagai foreign key
        return $this->belongsTo(SuratMasuk::class, 'nomor_surat', 'nomor_surat');
    }

    public function suratKeluar()
    {
        // Relasi untuk surat keluar
        return $this->hasMany(SuratKeluar::class, 'nomor_surat', 'nomor_surat');
    }
}