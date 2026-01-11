<?php

namespace App\Livewire;


use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DataPenggunaSistem;
use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Livewire\WithFileUploads;
use Livewire\Component;

class DisposisiLivewire extends Component
{
    use WithFileUploads;

    public $disposisi, $datapenggunasistem, $openUrl, $nomor_surat, $tanggal_surat, $tujuan_surat,
    $perihal, $sifat_surat, $file_surat, $status_surat_keluar_dibuat, $disposisi_id;

    public $isModalOpenCreateSuratKeluar = false;

    public function exportPdf()
    {
        $userId = auth()->user()->id; // Ambil ID user yang sedang login
        
        // Ambil hanya disposisi yang ditujukan kepada user yang login
        $disposisi = Disposisi::where('diteruskan_kepada', $userId)->get();
        
        // Ambil data pengguna sistem (jika diperlukan)
        $datapenggunasistem = DataPenggunaSistem::all();
        
        // Render blade view sebagai PDF
        $pdf = Pdf::loadView('livewire.CetakPDF.cetak-lembar-disposisi-livewire', [
            'disposisi' => $disposisi,
            'datapenggunasistem' => $datapenggunasistem
        ]);

        // Unduh file PDF
        return response()->streamDownload(
            fn () => print($pdf->output()),
            'Lembar Disposisi.pdf'
        );
    }

    public function mount()
    {
        $user = auth()->user(); // Ambil data user yang sedang login
        
        if ($user->role === 'Admin') {
            // Jika user adalah Admin, ambil semua data disposisi
            $this->disposisi = Disposisi::all();
        } else {
            // Jika user bukan Admin, hanya ambil disposisi yang diteruskan kepadanya
            $this->disposisi = Disposisi::where('diteruskan_kepada', $user->id)->get();
        }

        $this->tujuan_surat = SuratMasuk::all();
        // Ambil semua data pengguna sistem
        $this->datapenggunasistem = DataPenggunaSistem::all();
    }

    public function openWhatsApp($id)
    {
        $disposisi = Disposisi::findOrFail($id);
        $penerima = DataPenggunaSistem::find($disposisi->diteruskan_kepada);

        if (!$penerima) {
            session()->flash('error', 'Data penerima surat tidak ditemukan.');
            return;
        }

        // Format nomor HP
        $phone = '62' . ltrim($penerima->nomor_handphone, '0');

        // Validasi nomor HP
        if (!preg_match('/^62[0-9]{9,15}$/', $phone)) {
            session()->flash('error', 'Nomor WhatsApp tidak valid.');
            return;
        }

        // Format pesan
        $tanggalSurat = date('d-m-Y', strtotime($disposisi->tanggal_surat));
        $text = "📩 *Ada Disposisi Masuk*\n"
            . "📅 Tanggal: $tanggalSurat\n"
            . "📜 No Surat: {$disposisi->nomor_surat}\n"
            . "🏛️ Asal Surat: {$disposisi->asal_surat}\n"
            . "👤 Tujuan Disposisi: {$penerima->nama_kadiv}\n"
            . "📝 Perihal: {$disposisi->perihal}";

        // ✅ 1. Gunakan API WhatsApp Web terlebih dahulu
        $whatsappWebUrl = "https://web.whatsapp.com/send?phone=$phone&text=" . urlencode($text);
        
        // ✅ 2. Alternatif: Gunakan wa.me jika Web API gagal
        $waMeUrl = "https://wa.me/$phone?text=" . rawurlencode($text);

        // ✅ 3. Gunakan API WhatsApp standar sebagai opsi terakhir
        $whatsappApiUrl = "https://api.whatsapp.com/send?phone=$phone&text=" . urlencode($text);

        // **Pilih metode terbaik berdasarkan perangkat pengguna**
        if (strpos($_SERVER['HTTP_USER_AGENT'], 'Windows') !== false || strpos($_SERVER['HTTP_USER_AGENT'], 'Mac') !== false) {
            // Jika pengguna memakai komputer/laptop, gunakan WhatsApp Web
            $this->openUrl = $whatsappWebUrl;
        } else {
            // Jika pengguna memakai HP, gunakan wa.me atau API WhatsApp
            $this->openUrl = $waMeUrl;
        }

        // Jika metode utama gagal, tampilkan metode alternatif
        session()->flash('message', "Jika link tidak terbuka, coba secara manual: $whatsappApiUrl");
    }

    public function resetInputFields()
    {
        $this->nomor_surat = '';
        $this->tanggal_surat = '';
        $this->tujuan_surat = '';
        $this->perihal = '';
        $this->sifat_surat = '';                 
        $this->file_surat = '';                       
        $this->disposisi_id = '';
    }

    public function openModalCreateSuratKeluar($id)
    {
        $this->isModalOpenCreateSuratKeluar = true;

        // Ambil data disposisi berdasarkan ID untuk Proses Input Surat Keluar
        $surat_keluar = Disposisi::findOrFail($id);
        $surat_masuk = SuratMasuk::where('nomor_surat', $surat_keluar->nomor_surat)->first(); 

        if ($surat_masuk) {
            $this->file_surat = $surat_masuk->file_surat; // Sesuaikan dengan nama kolom yang benar
        } else {
            $this->file_surat = null; // Pastikan tidak terjadi error jika surat masuk tidak ditemukan
        }

        $this->disposisi_id = $id;

        // Isi properti dengan data disposisi
        $this->nomor_surat = $surat_keluar->nomor_surat;
        $this->tanggal_surat = $surat_keluar->tanggal_surat;
        $this->tujuan_surat = $surat_keluar->asal_surat;
        $this->perihal = $surat_keluar->perihal;
        $this->sifat_surat = $surat_keluar->sifat_surat;
        $this->file_surat = $surat_masuk->filePath;
    }

    public function storeDisposisi()
    {
        $this->validate([
            'nomor_surat' => 'required',
            'tanggal_surat' => 'required|date',
            'tujuan_surat' => 'required',
            'perihal' => 'required',
            'sifat_surat' => 'required',
            'file_surat' => 'required|file|mimes:pdf|max:102400', // Maksimal 100MB
            'status_surat_keluar_dibuat' => 'nullable',
        ]);

        $filePath = $this->file_surat->store('surat_masuk', 'public'); // Simpan file ke storage/public/surat_masuk
        
        SuratKeluar::create([
            'nomor_surat' => $this->nomor_surat,
            'tanggal_surat' => $this->tanggal_surat,
            'tujuan_surat' => $this->tujuan_surat,
            'perihal' => $this->perihal,
            'sifat_surat' => $this->sifat_surat,
            'file_surat' => $filePath, // Simpan jalur file di database
            'status_surat_keluar_dibuat' => 'Belum', // Setel status default
        ]);
        session()->flash('message', 'Disposisi berhasil disimpan.');
        $this->resetInputFields();
        $this->closeModal();
    }

    public function closeModal()
    {
        $this->isModalOpenCreateSuratKeluar = false;
        $this->resetInputFields();
    }
    
    public function markAsDisposisi($id)
    {
        $status_surat_keluar_dibuat = Disposisi::findOrFail($id);
        $status_surat_keluar_dibuat->update(['status_surat_keluar_dibuat' => 'Sudah']);
        
        // Refresh data untuk memastikan perubahan langsung terlihat
        $this->status_surat_keluar_dibuat = Disposisi::all();
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'status_disposisi') {
            $this->status_surat_keluar_dibuat = Disposisi::all(); // Refresh data
        }
    }

    public function render()
    {
        return view('livewire.disposisi-livewire', [
            'disposisi' => $this->disposisi,
        ]);
    }

}