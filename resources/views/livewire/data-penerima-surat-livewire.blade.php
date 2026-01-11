<div>
    @section('title')
        Data Penerima Surat
    @endsection

    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
            <div class="container-xl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i class="bi bi-people fs-4 text-primary"></i></div>
                                &nbsp;Data Penerima Surat
                            </h1>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main page content -->
        <div class="container-xl px-4 mt-4">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-header-actions mb-4">
                        <div class="card-header">
                            List Data Penerima Surat
                            <button class="btn btn-sm btn-primary" wire:click="openModalCreate()">Tambah Data</button>
                        </div>

                        <!-- Modal Create -->
                        @if($isModalOpenCreate)
                            <div class="modal fade show d-block" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true" style="display: block;">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">                                            
                                            <h1 class="modal-title fs-5">Tambah Data Penerima Surat</h1>
                                            <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                                        </div>
                                        <form wire:submit.prevent="store">
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label for="nama_kadiv" class="form-label">Nama Penerima Surat</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-person-vcard fs-5 text-primary"></i></span>
                                                                <input wire:model="nama" type="text" class="form-control" id="nama" placeholder="Masukkan Nama Penerima Surat">                                                                
                                                            </div>    
                                                        </div>                                                                                                
                                                    </div>                                                                                                                                                                                                                                                            
                                                
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label for="nomor_handphone" class="form-label">Nomor Handphone</label>                                                            
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-person-badge fs-5 text-primary"></i></span>
                                                                <input wire:model="nomor_handphone" type="text" class="form-control" id="nomor_handphone" placeholder="Masukkan Nomor Handphone">                                                                
                                                            </div>    
                                                        </div>                                                                                                                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                                <button type="button" class="btn btn-secondary" wire:click="closeModal()">Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="card-body">
                            @if (session()->has('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No.</th>                                          
                                        <th>Nama Penerima Surat</th>      
                                        <th>Nomor Handphone</th>                             
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datapenerimasurat as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}.</td>                                                                               
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->nomor_handphone }}</td>
                                            <td>
                                                <button class="bi bi-pencil-square btn-warning btn-xs" wire:click="edit({{ $item->id }})">&nbsp; Edit</button>

                                                <!-- Modal Edit -->
                                                @if($isModalOpenEdit)
                                                    <div class="modal fade show d-block" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true" style="display: block;">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">                                            
                                                                    <h1 class="modal-title fs-5">Tambah Data Penerima Surat</h1>
                                                                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                                                                </div>
                                                                <form wire:submit.prevent="store">
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="nama_kadiv" class="form-label">Nama Penerima Surat</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-person-vcard fs-5 text-primary"></i></span>
                                                                                        <input wire:model="nama" type="text" class="form-control" id="nama" placeholder="Masukkan Nama Penerima Surat">                                                                
                                                                                    </div>    
                                                                                </div>                                                                                                
                                                                            </div>                                                                                                                                                                                                                                                            
                                                                        
                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="nomor_handphone" class="form-label">Nomor Handphone</label>                                                            
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-person-badge fs-5 text-primary"></i></span>
                                                                                        <input wire:model="nomor_handphone" type="text" class="form-control" id="nomor_handphone" placeholder="Masukkan Nomor Handphone">                                                                
                                                                                    </div>    
                                                                                </div>                                                                                                                                                        
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                                        <button type="button" class="btn btn-secondary" wire:click="closeModal()">Batal</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                <button class="btn-danger bi bi-trash3 btn-xs" wire:click="delete({{ $item->id }})">&nbsp; Hapus</button>                                                                                                                                         
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>