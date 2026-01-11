<?php

namespace App\Livewire;

use App\Models\DataPenerimaSurat;
use App\Models\DataPenggunaSistem;
use App\Models\SuratMasuk;
use App\Models\Disposisi;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\Snappy\Facades\SnappyPdf;
use TCPDF;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class SuratMasukLivewire extends Component
{
    
    use WithFileUploads;

    public $suratmasuk, $disposisi, $nomor_agenda, $tanggal_agenda, $nomor_surat, 
    $tanggal_surat, $asal_surat, $tujuan_surat, $perihal, $diteruskan_kepada, $isi_disposisi, $sifat_surat, 
    $sifat_disposisi, $tanggal_disposisi, $file_surat, $suratmasuk_id, 
    $disposisi_id, $datapenggunasistem, $datapenerimasurat, $jumlahSuratMasuk, $openUrl, $array; 
    
    public $isModalOpenCreate = false;
    public $isModalOpenEdit = false;
    public $isModalOpenDisposisi = false;

    public function exportPdf()
    {
        $this->suratmasuk = SuratMasuk::with('penerima')->get();

        $suratmasuk = SuratMasuk::all(); // Ambil semua data surat masuk
        
        // Render blade view sebagai PDF
        $pdf = Pdf::loadView('livewire.CetakPDF.cetak-surat-masuk-livewire', ['suratmasuk' => $suratmasuk]);

        // Unduh file PDF
        return response()->streamDownload(
            fn () => print($pdf->output()),
            'Rekap Surat Masuk.pdf'
        );
    }

    public function mount()
    {
        $this->tujuan_surat = DataPenerimaSurat::all();
        $this->datapenerimasurat = DataPenerimaSurat::all();
        $this->datapenggunasistem = DataPenggunaSistem::all();
    }

    public function render()
    {
        $user = auth()->user(); // Ambil user yang sedang login
        $this->jumlahSuratMasuk = SuratMasuk::count();
        $this->suratmasuk = SuratMasuk::all();

         // Hanya ambil disposisi yang sesuai dengan user login
        $this->disposisi = Disposisi::where('diteruskan_kepada', $user->username_system)->get();
        return view('livewire.surat-masuk-livewire');
    }

    public function openModalCreate()
    {
        $this->isModalOpenCreate = true;
        $this->resetInputFields();
    }

    public function resetInputFields()
    {
        $this->nomor_agenda = '';
        $this->tanggal_agenda = '';
        $this->nomor_surat = '';
        $this->tanggal_surat = '';
        $this->asal_surat = '';
        $this->tujuan_surat = '';
        $this->perihal = '';
        $this->diteruskan_kepada = '';
        $this->isi_disposisi = '';
        $this->sifat_surat = '';         
        $this->tanggal_disposisi = '';
        $this->file_surat = '';               
        $this->suratmasuk_id = '';
        $this->disposisi_id = '';
    }

    public function closeModal()
    {
        $this->isModalOpenCreate = false;
        $this->isModalOpenEdit = false;
        $this->isModalOpenDisposisi = false;
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate([
            'nomor_agenda' => 'required',
            'tanggal_agenda' => 'required|date',
            'nomor_surat' => 'required',
            'tanggal_surat' => 'required|date',
            'asal_surat' => 'required',
            'tujuan_surat' => 'required',
            'perihal' => 'required',
            'sifat_surat' => 'required',
            'file_surat' => 'required|file|mimes:pdf|max:102400', // Maksimal 100MB
        ]);

        $filePath = $this->file_surat->store('surat_masuk', 'public'); // Simpan file ke storage/public/surat_masuk

        SuratMasuk::updateOrCreate(['id' => $this->suratmasuk_id], 
        [
            'nomor_agenda' => $this->nomor_agenda,
            'tanggal_agenda' => $this->tanggal_agenda,
            'nomor_surat' => $this->nomor_surat,
            'tanggal_surat' => $this->tanggal_surat,
            'asal_surat' => $this->asal_surat,
            'tujuan_surat' => $this->tujuan_surat,
            'perihal' => $this->perihal,
            'sifat_surat' => $this->sifat_surat,
            'file_surat' => $filePath, // Simpan jalur file di database
        ]);
        $this->resetInputFields();
        $this->closeModal();
    }

    public function edit($id)
    {
        $this->openModalEdit();

        $suratmasuk = SuratMasuk::findOrFail($id);

        $this->suratmasuk_id = $id;

        $this->nomor_agenda = $suratmasuk->nomor_agenda;
        $this->tanggal_agenda = $suratmasuk->tanggal_agenda;
        $this->nomor_surat = $suratmasuk->nomor_surat;
        $this->tanggal_surat = $suratmasuk->tanggal_surat;
        $this->asal_surat = $suratmasuk->asal_surat;
        $this->tujuan_surat = $suratmasuk->tujuan_surat;
        $this->perihal = $suratmasuk->perihal;
        $this->sifat_surat = $suratmasuk->sifat_surat;
        $this->file_surat = $suratmasuk->file_surat;
    }

    public function openModalEdit()
    {
        $this->isModalOpenEdit = true;
        $this->resetInputFields();
    }

    protected $rules = [
        'file_surat' => 'nullable|file|max:102400', // Tidak wajib mengunggah ulang
    ];

    public function openModalDisposisi($id)
    {
        $this->isModalOpenDisposisi = true;

        $suratmasuk = SuratMasuk::findOrFail($id);

        $this->nomor_surat = $suratmasuk->nomor_surat;
        $this->tanggal_surat = $suratmasuk->tanggal_surat;
        $this->asal_surat = $suratmasuk->asal_surat;
        $this->tujuan_surat = $suratmasuk->tujuan_surat;
        $this->perihal = $suratmasuk->perihal;

        $this->diteruskan_kepada = '';
        $this->isi_disposisi = '';
        $this->sifat_disposisi = '';
        $this->tanggal_disposisi = '';

        $this->file_surat = $suratmasuk->file_surat;

        $suratmasuk = SuratMasuk::findOrFail($id);
        $user = auth()->user();

        // Cek apakah user yang login adalah penerima disposisi
        $disposisi = Disposisi::where('nomor_surat', $suratmasuk->nomor_surat)
                              ->where('diteruskan_kepada', $user->username_system)
                              ->first();
        if (!$disposisi) {
            session()->flash('error', 'Anda tidak berhak mengakses disposisi ini.');
            return;
        }
    }

    public function storeDisposisi()
    {    
        $this->validate([
            'nomor_surat' => 'required',
            'tanggal_surat' => 'required|date',
            'asal_surat' => 'required',
            'perihal' => 'required',
            'diteruskan_kepada' => 'required',
            'isi_disposisi' => 'required',
            'sifat_disposisi' => 'required',
            'tanggal_disposisi' => 'required|date',            
            'file_surat' => 'nullable',
        ]);
    
        Disposisi::create([
            'nomor_surat' => $this->nomor_surat,
            'tanggal_surat' => $this->tanggal_surat,
            'asal_surat' => $this->asal_surat,
            'tujuan_surat' => $this->tujuan_surat,
            'perihal' => $this->perihal,
            'diteruskan_kepada' => $this->diteruskan_kepada,
            'isi_disposisi' => $this->isi_disposisi,
            'sifat_disposisi' => $this->sifat_disposisi,
            'tanggal_disposisi' => $this->tanggal_disposisi,
            'file_surat' => $this->file_surat,
            // 'file_surat' => $filePath,
        ]);
    
        session()->flash('message', 'Disposisi berhasil disimpan.');
        $this->resetInputFields();
        $this->closeModal();
    }
               
    public function openWhatsApp($id)
    {
        $surat = SuratMasuk::findOrFail($id);
        $penerima = DataPenerimaSurat::find($surat->tujuan_surat);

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
        $tanggalSurat = date('d-m-Y', strtotime($surat->tanggal_surat));
        $text = "📩 *Ada Surat Masuk Tanggal*: $tanggalSurat\n"
            . "📜 No Surat: {$surat->nomor_surat}\n"
            . "📅 Tanggal Surat: $tanggalSurat\n"
            . "🏛️ Asal Surat: {$surat->asal_surat}\n"
            . "👤 Tujuan Surat Masuk: {$penerima->nama}\n"
            . "📝 Perihal: {$surat->perihal}";

        // ✅ 1. Gunakan API WhatsApp Web (Coba dulu dengan Web API, lalu fallback ke metode lain)
        $whatsappWebUrl = "https://web.whatsapp.com/send?phone=$phone&text=" . urlencode($text);
        
        // ✅ 2. Alternatif: Gunakan wa.me (Jika Web API gagal)
        $waMeUrl = "https://wa.me/$phone?text=" . rawurlencode($text);

        // ✅ 3. Gunakan API WhatsApp standar sebagai opsi terakhir
        $whatsappApiUrl = "https://api.whatsapp.com/send?phone=$phone&text=" . urlencode($text);

        // **Pilih metode terbaik berdasarkan kondisi browser**
        if (strpos($_SERVER['HTTP_USER_AGENT'], 'Windows') !== false || strpos($_SERVER['HTTP_USER_AGENT'], 'Mac') !== false) {
            // Jika pengguna memakai komputer/laptop, coba WhatsApp Web
            $this->openUrl = $whatsappWebUrl;
        } else {
            // Jika pengguna memakai HP, gunakan wa.me atau API WhatsApp
            $this->openUrl = $waMeUrl;
        }

        // Jika metode utama gagal, gunakan metode lain
        session()->flash('message', "Jika link tidak terbuka, coba secara manual: $whatsappApiUrl");
    }

    public function delete($id)
    {
        $surat = SuratMasuk::findOrFail($id);
    
        if ($surat->file_surat) {
            Storage::delete($surat->file_surat); // Hapus file dari storage
        }
    
        $surat->delete();
        session()->flash('message', 'Surat Masuk berhasil dihapus.');
    }
}