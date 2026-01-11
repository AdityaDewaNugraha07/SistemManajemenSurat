<?php

namespace App\Livewire;

use App\Models\DataPenggunaSistem;
use Livewire\Component;

class DataPenggunaSistemLivewire extends Component
{
    public $datapenggunasistem, $username_system, $nama_kadiv, $nomor_handphone, $role, $password,
    $datapenggunasistem_id;

    public $isModalOpenCreate = false;
    public $isModalOpenEdit = false;

    public function render()
    {
        $this->datapenggunasistem = DataPenggunaSistem::all();
        return view('livewire.data-pengguna-sistem-livewire');
    }

    public function openModalCreate()
    {
        $this->isModalOpenCreate = true;
        $this->resetInputFields();
    }

    public function resetInputFields()
    {
        $this->username_system = '';
        $this->nama_kadiv = '';
        $this->nomor_handphone = '';        
        $this->role = '';
        $this->password = '';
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
            'username_system' => 'required',
            'nama_kadiv' => 'required',
            'nomor_handphone' => 'required',
            'role' => 'required',
        ]);

        // Buat array data yang akan di-update
        $data = [
            'username_system' => $this->username_system,
            'nama_kadiv' => $this->nama_kadiv,
            'nomor_handphone' => $this->nomor_handphone,
            'role' => $this->role
        ];

        // **Hanya update password jika diisi**
        if (!empty($this->password)) {
            $data['password'] = $this->password;
        }

        DataPenggunaSistem::updateOrCreate(['id' => $this->datapenggunasistem_id], $data);

        session()->flash('message', $this->datapenggunasistem_id ? 'Data pengguna berhasil diperbarui.' : 'Data pengguna berhasil ditambahkan.');
        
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

        $datapenggunasistem = DataPenggunaSistem::findOrFail($id);
        $this->datapenggunasistem_id = $id;
        $this->username_system = $datapenggunasistem->username_system;
        $this->nama_kadiv = $datapenggunasistem->nama_kadiv;
        $this->nomor_handphone = $datapenggunasistem->nomor_handphone;
        $this->role = $datapenggunasistem->role;
        $this->password = '';
    }

    public function delete($id)
    {
        DataPenggunaSistem::findOrFail($id)->delete();
        session()->flash('message', 'Surat Masuk Deleted Successfully.');
    }
}