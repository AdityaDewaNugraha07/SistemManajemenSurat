<?php

namespace App\Livewire;

use App\Models\DataPenerimaSurat;
use Livewire\Component;

class DataPenerimaSuratLivewire extends Component
{
    public $datapenerimasurat, $nama, $nomor_handphone, $datapenerimasurat_id;

    public $isModalOpenCreate = false;
    public $isModalOpenEdit = false;

    public function render()
    {
        $this->datapenerimasurat = DataPenerimaSurat::all();
        return view('livewire.data-penerima-surat-livewire');
    }

    public function openModalCreate()
    {
        $this->isModalOpenCreate = true;
        $this->resetInputFields();
    }

    public function resetInputFields()
    {
        $this->nama = '';
        $this->nomor_handphone = '';

    }

    public function closeModal()
    {
        $this->isModalOpenCreate = false;
        $this->isModalOpenEdit = false;
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'nomor_handphone' => 'required',
        ]);

        DataPenerimaSurat::updateOrCreate(['id' => $this->datapenerimasurat_id], 
        [
            'nama' => $this->nama,
            'nomor_handphone' => $this->nomor_handphone,
        ]);

        session()->flash('message', $this->datapenerimasurat_id ? 'Surat Masuk updated successfully.' : 'Surat Masuk created successfully.');
        $this->resetInputFields();
        $this->closeModal();
    }

    public function openModalEdit()
    {
        $this->isModalOpenEdit = true;
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $this->openModalEdit();

        $datapenerimasurat = DataPenerimaSurat::findOrFail($id);
        $this->datapenerimasurat_id = $id;
        $this->nama = $datapenerimasurat->nama;
        $this->nomor_handphone = $datapenerimasurat->nomor_handphone;
    }

    public function delete($id)
    {
        DataPenerimaSurat::findOrFail($id)->delete();
        session()->flash('message', 'Surat Masuk Deleted Successfully.');
    }
}