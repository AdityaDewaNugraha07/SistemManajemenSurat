<?php

namespace App\Livewire;

use App\Models\DataPenggunaSistem;
use App\Models\SuratKeluar;
use Livewire\Component;

class SuratKeluarLivewire extends Component
{
    public $surat_keluar, $datapenggunasistem, $openUrl;

    public function mount()
    {
        $this->surat_keluar = SuratKeluar::all();
        $this->datapenggunasistem = DataPenggunaSistem::all();
    }

    public function openWhatsApp($id)
{
    $surat_keluar = SuratKeluar::findOrFail($id); // Ambil data surat keluar

    // Cari nomor admin dari tabel DataPenggunaSistem
    $admin = DataPenggunaSistem::where('role', 'Admin')->first(); 

    if (!$admin) {
        session()->flash('error', 'Admin tidak ditemukan.');
        return;
    }

    // Format nomor admin ke dalam format internasional
    $phone = '62' . ltrim($admin->nomor_handphone, '0');

    // Validasi nomor HP
    if (!preg_match('/^62[0-9]{9,15}$/', $phone)) {
        session()->flash('error', 'Nomor WhatsApp admin tidak valid.');
        return;
    }

    // Format pesan
    $tanggal_surat = date('d-m-Y', strtotime($surat_keluar->tanggal_surat));
    $text = "Ada Surat Keluar Tanggal: $tanggal_surat\n"
        . "No Surat: {$surat_keluar->nomor_surat}\n"
        . "Tujuan Surat: {$surat_keluar->asal_surat}\n"
        . "Perihal: {$surat_keluar->perihal}";

    // ✅ Prioritas Penggunaan WhatsApp
    $whatsappWebUrl = "https://web.whatsapp.com/send?phone=$phone&text=" . urlencode($text);
    $waMeUrl = "https://wa.me/$phone?text=" . rawurlencode($text);
    $whatsappApiUrl = "https://api.whatsapp.com/send?phone=$phone&text=" . urlencode($text);

    // Pilih metode terbaik berdasarkan perangkat pengguna
    if (strpos($_SERVER['HTTP_USER_AGENT'], 'Windows') !== false || strpos($_SERVER['HTTP_USER_AGENT'], 'Mac') !== false) {
        $this->openUrl = $whatsappWebUrl;
    } else {
        $this->openUrl = $waMeUrl;
    }

    // Jika metode utama gagal, gunakan alternatif
    session()->flash('message', "Jika link tidak terbuka, coba secara manual: $whatsappApiUrl");
}


    public function render()
    {
        return view('livewire.surat-keluar-livewire');
    }
}