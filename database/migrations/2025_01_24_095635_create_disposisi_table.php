<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('disposisi', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat');
            $table->string('tanggal_surat');
            $table->string('asal_surat');
            $table->string('tujuan_surat');
            $table->string('perihal');
            $table->string('diteruskan_kepada');
            $table->string('isi_disposisi');
            $table->string('sifat_disposisi');
            $table->string('tanggal_disposisi');
            $table->string('file_surat');
            $table->string('status_surat_keluar_dibuat')->default('Belum');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposisi');
    }
};