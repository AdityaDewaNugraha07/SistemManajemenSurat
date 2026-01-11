<div>
    @section('title')
        Data Pengguna Sistem
    @endsection

    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
            <div class="container-xl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i class="bi bi-person-workspace fs-4 text-primary"></i></div>
                                &nbsp;Data Pengguna Sistem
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
                            List Data Pengguna Sistem
                            <button class="btn btn-sm btn-primary" wire:click="openModalCreate()">Tambah Data</button>
                        </div>

                        <!-- Modal Create -->
                        @if($isModalOpenCreate)
                            <div class="modal fade show d-block" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true" style="display: block;">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">                                            
                                            <h1 class="modal-title fs-5">Tambah Data Pengguna Sistem</h1>
                                            <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                                        </div>
                                        <form wire:submit.prevent="store">
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label for="username_system" class="form-label">Username System</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-person-workspace fs-5 text-primary"></i></span>
                                                                <input wire:model="username_system" type="text" class="form-control" id="username_system" placeholder="Masukkan Username System">                                                                
                                                            </div>    
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="nama_kadiv" class="form-label">Nama Kadiv</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-person-vcard fs-5 text-primary"></i></span>
                                                                <input wire:model="nama_kadiv" type="text" class="form-control" id="nama_kadiv" placeholder="Masukkan Nama Kadiv">                                                                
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
                                                        <div class="mb-3">
                                                            <label for="role" class="form-label">Role</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-people fs-5 text-primary"></i></span>
                                                                <select wire:model="role" class="form-control" id="role" required>
                                                                    <option value="" disabled selected>Pilih Role...</option>
                                                                    <option>Admin</option>
                                                                    <option>User</option>
                                                                </select>
                                                            </div>    
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="password" class="form-label">Password</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-person-badge fs-5 text-primary"></i></span>
                                                                <input wire:model="password" type="text" class="form-control" id="password" placeholder="Masukkan Password">                                                                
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
                        <div style="overflow-x: auto;">
                            <table class="table table-striped" style="min-width: 1200px;">
                                <thead>
                                    <tr>
                                        <th>No.</th>                                        
                                        <th>Username System</th>   
                                        <th>Nama Admin / Kadiv</th>      
                                        <th>Nomor Handphone</th>
                                        <th>Role</th>
                                        {{-- <th>Password</th> --}}
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datapenggunasistem as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}.</td>                                                                               
                                            <td>{{ $item->username_system }}</td>
                                            <td>{{ $item->nama_kadiv }}</td>
                                            <td>{{ $item->nomor_handphone }}</td>                                            
                                            <td>{{ $item->role }}</td>
                                            {{-- <td>{{ $item->password }}</td> --}}
                                            <td>
                                                <button class="bi bi-pencil-square btn-warning btn-xs" wire:click="edit({{ $item->id }})">&nbsp; Edit</button>

                                                 <!-- Modal Edit -->
                                                @if($isModalOpenEdit)
                                                    <div class="modal fade show d-block" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true" style="display: block;">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">                                            
                                                                    <h1 class="modal-title fs-5">Edit Data Pengguna Sistem</h1>
                                                                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                                                                </div>
                                                                <form wire:submit.prevent="store">
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="username_system" class="form-label">Username System</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-person-workspace fs-5 text-primary"></i></span>
                                                                                        <input wire:model="username_system" type="text" class="form-control" id="username_system" placeholder="Masukkan Username System">                                                                
                                                                                    </div>    
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label for="nama_kadiv" class="form-label">Nama Kadiv</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-person-vcard fs-5 text-primary"></i></span>
                                                                                        <input wire:model="nama_kadiv" type="text" class="form-control" id="nama_kadiv" placeholder="Masukkan Nama Kadiv">                                                                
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
                                                                                <div class="mb-3">
                                                                                    <label for="role" class="form-label">Role</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-people fs-5 text-primary"></i></span>
                                                                                        <select wire:model="role" class="form-control" id="role" required>
                                                                                            <option value="" disabled selected>Pilih Role...</option>
                                                                                            <option>Admin</option>
                                                                                            <option>User</option>
                                                                                        </select>
                                                                                    </div>    
                                                                                </div>

                                                                                <div class="mb-3">
                                                                                    <label for="password" class="form-label">Password</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-person-badge fs-5 text-primary"></i></span>
                                                                                        <input wire:model="password" type="text" class="form-control" id="password" placeholder="Masukkan Password Baru">                                                                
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
        </div>
    </main>
</div>