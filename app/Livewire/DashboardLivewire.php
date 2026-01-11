<?php

namespace App\Livewire;

use App\Models\DataPenerimaSurat;
use App\Models\DataPenggunaSistem;
use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class DashboardLivewire extends Component
{
    public $SuratMasukCount;
    public $SuratKeluarCount;
    public $DisposisiCount;
    public $DataPenggunaSistemCount;
    public $DataPenerimaSuratCount;

    public function mount()
    {
        $this->SuratMasukCount = SuratMasuk::count();
        $this->SuratKeluarCount = SuratKeluar::count();
        $this->DisposisiCount = Disposisi::count();
        $this->DataPenggunaSistemCount = DataPenggunaSistem::count();
        $this->DataPenerimaSuratCount = DataPenerimaSurat::count();
    }

    public function render()
    {
        return view('livewire.dashboard-livewire');
    }
}