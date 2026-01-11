<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class DataPenggunaSistem extends Authenticatable
{
    use HasFactory, Notifiable;

    // Nama tabel di database
    protected $table = 'data_pengguna_sistem';
    protected $primaryKey = 'id';

    // Kolom yang dapat diisi secara mass-assignment
    protected $fillable = [
        'username_system',
        'nama_kadiv',
        'nomor_handphone',
        'password',
        'role',
    ];

    // Kolom yang disembunyikan saat model diubah menjadi array atau JSON
    protected $hidden = [
        'password',
    ];

    /**
     * Mutator untuk mengenkripsi password secara otomatis.
     * Mutator ini memastikan setiap kali password disimpan ke database, akan di-hash terlebih dahulu.
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}