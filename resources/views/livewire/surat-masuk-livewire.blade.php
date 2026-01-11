<div>
    @livewireStyles
    @section('title')
        Surat Masuk
    @endsection

    
    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
            <div class="container-xl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i class="bi bi-envelope fs-4 text-primary"></i></div>
                                &nbsp;Surat Masuk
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
                            List Surat Masuk
                            <button class="bi bi-file-earmark-plus btn btn-sm btn-primary" wire:click="openModalCreate()">&nbsp; Tambah Data</button>
                            <button class="bi bi-printer btn btn-sm btn-primary" wire:click="exportPdf()">&nbsp; Cetak PDF</button>
                        </div>

                        <!-- Modal Create -->
                        @if($isModalOpenCreate)
                            <div class="modal fade show d-block" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true" style="display: block;">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">                                            
                                            <h1 class="modal-title fs-5">Tambah Data Surat Masuk</h1>
                                            <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                                        </div>
                                        <form wire:submit.prevent="store">
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label for="nomor_agenda" class="form-label">Nomor Agenda</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-file-earmark-text fs-5 text-primary"></i></span>
                                                                <input wire:model="nomor_agenda" type="text" class="form-control" id="nomor_agenda" placeholder="Masukkan Nomor Agenda">
                                                            </div>    
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="tanggal_agenda" class="form-label">Tanggal Agenda</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-calendar-date fs-5 text-primary"></i></span>
                                                                <input wire:model="tanggal_agenda" type="date" class="form-control" id="tanggal_agenda">
                                                            </div>                                                                
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label for="nomor_surat" class="form-label">Nomor Surat</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-clipboard fs-5 text-primary"></i></span>
                                                                <input wire:model="nomor_surat" type="text" class="form-control" id="nomor_surat" placeholder="Masukkan Nomor Surat">
                                                            </div>    
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="tanggal_surat" class="form-label">Tanggal Surat</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-calendar-date fs-5 text-primary"></i></span>
                                                                <input wire:model="tanggal_surat" type="date" class="form-control" id="tanggal_surat">
                                                            </div> 
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label for="asal_surat" class="form-label">Asal Surat</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-building fs-5 text-primary"></i></span>
                                                                <input wire:model="asal_surat" type="text" class="form-control" id="asal_surat" placeholder="Masukkan Asal Surat">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="tujuan_surat" class="form-label">Penerima Surat</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-people fs-5 text-primary"></i></span>                                                                
                                                                <select wire:model="tujuan_surat" class="form-control" id="tujuan_surat" required>
                                                                    <option value="" disabled selected>Pilih Penerima Surat...</option>
                                                                    @foreach ($datapenerimasurat as $item)
                                                                        <option value="{{ $item->id }}" {{ (old('tujuan_surat') == $item->id)? 'selected':''; }}>{{ $item->nama }}</option>
                                                                    @endforeach
                                                                </select> 
                                                            </div>    
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label for="perihal" class="form-label">Perihal</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-card-text fs-5 text-primary"></i></span>
                                                                <input wire:model="perihal" type="text" class="form-control" id="perihal" placeholder="Masukkan Perihal">
                                                            </div>    
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="sifat_surat" class="form-label">Sifat Surat</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-exclamation-circle fs-5 text-primary"></i></span>                                                                
                                                                <select wire:model="sifat_surat" class="form-control" id="sifat_surat" required>
                                                                    <option value="" disabled selected>Pilih Sifat Surat...</option>
                                                                    <option>Biasa</option>
                                                                    <option>Penting</option>
                                                                    <option>Sangat Penting</option>
                                                                    <option>Segera</option>
                                                                </select>
                                                            </div>    
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label for="file_surat" class="form-label">File Surat Masuk</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="bi bi-file-earmark-pdf fs-5 text-primary"></i></span>
                                                                <input wire:model="file_surat" type="file" class="form-control" id="file_surat">
                                                            </div>
                                                            @error('file_surat') <span class="text-danger">{{ $message }}</span> @enderror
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
                            <table class="table table-striped" style="min-width: 1500px; table-layout: auto; white-space: nowrap;">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nomor Agenda <br> Tanggal Agenda</th>
                                        <th>Nomor Surat <br> Tanggal Surat </th>
                                        <th>Asal Surat <br> Tujuan Surat</th>
                                        <th>Perihal <br> File Surat</th>
                                        <th>Sifat <br> Surat</th>                                                                                
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody style="overflow-x: auto;">
                                    @foreach($suratmasuk as $suratmasuk)
                                        <tr>
                                            <td>{{ $loop->iteration }}.</td>
                                            <td>{{ $suratmasuk->nomor_agenda }} <br> {{ $suratmasuk->tanggal_agenda }}</td>                                  
                                            <td>{{ $suratmasuk->nomor_surat }} <br> {{ $suratmasuk->tanggal_surat }} </td>                        
                                            <td>{{ $suratmasuk->asal_surat }} <br> {{ $datapenerimasurat->firstWhere('id', $suratmasuk->tujuan_surat)->nama ?? 'Tidak ditemukan' }} </td>                                                      
                                            <td>
                                                {{ $suratmasuk->perihal }} <br>
                                                
                                                @if ($suratmasuk->file_surat)
                                                    <a href="{{ Storage::url($suratmasuk->file_surat) }}" target="_blank" class="text-primary">Download File</a>
                                                @else
                                                    <span class="text-muted">Tidak ada file</span>
                                                @endif
                                            </td>                                                        
                                            <td>{{ $suratmasuk->sifat_surat }}</td>                                                                                       
                                            <td>
                                                <button type="button" class="bi bi-pencil-square btn btn-warning btn-xs" wire:click="edit({{ $suratmasuk->id }})">&nbsp; Edit</button>

                                                <!-- Modal Edit -->
                                                @if($isModalOpenEdit)
                                                    <div class="modal fade show d-block" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true" style="display: block;">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">                                            
                                                                    <h1 class="modal-title fs-5">Edit Data Surat Masuk</h1>
                                                                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                                                                </div>
                                                                <form wire:submit.prevent="store">
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="nomor_agenda" class="form-label">Nomor Agenda</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-file-earmark-text fs-5 text-primary"></i></span>
                                                                                        <input wire:model="nomor_agenda" type="text" class="form-control" id="nomor_agenda" placeholder="Masukkan Nomor Agenda">
                                                                                    </div>    
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label for="tanggal_agenda" class="form-label">Tanggal Agenda</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-calendar-date fs-5 text-primary"></i></span>
                                                                                        <input wire:model="tanggal_agenda" type="date" class="form-control" id="tanggal_agenda">
                                                                                    </div>                                                                
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="nomor_surat" class="form-label">Nomor Surat</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-clipboard fs-5 text-primary"></i></span>
                                                                                        <input wire:model="nomor_surat" type="text" class="form-control" id="nomor_surat" placeholder="Masukkan Nomor Surat">
                                                                                    </div>    
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label for="tanggal_surat" class="form-label">Tanggal Surat</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-calendar-date fs-5 text-primary"></i></span>
                                                                                        <input wire:model="tanggal_surat" type="date" class="form-control" id="tanggal_surat">
                                                                                    </div> 
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="asal_surat" class="form-label">Asal Surat</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-building fs-5 text-primary"></i></span>
                                                                                        <input wire:model="asal_surat" type="text" class="form-control" id="asal_surat" placeholder="Masukkan Asal Surat">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label for="tujuan_surat" class="form-label">Tujuan Surat</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-people fs-5 text-primary"></i></span>                                                                
                                                                                        <select wire:model="tujuan_surat" class="form-control" id="tujuan_surat" required>
                                                                                            <option value="" disabled selected>Pilih Penerima Surat...</option>
                                                                                            @foreach ($datapenerimasurat as $item)
                                                                                                <option value="{{ $item->id }}" {{ (old('tujuan_surat') == $item->id)? 'selected':''; }}>{{ $item->nama }}</option>
                                                                                            @endforeach
                                                                                        </select> 
                                                                                    </div>    
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="perihal" class="form-label">Perihal</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-card-text fs-5 text-primary"></i></span>
                                                                                        <input wire:model="perihal" type="text" class="form-control" id="perihal" placeholder="Masukkan Perihal">
                                                                                    </div>    
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label for="sifat_surat" class="form-label">Sifat Surat</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-exclamation-circle fs-5 text-primary"></i></span>                                                                
                                                                                        <select wire:model="sifat_surat" class="form-control" id="sifat_surat" required>
                                                                                            <option value="" disabled selected>Pilih Sifat Surat...</option>
                                                                                            <option>Biasa</option>
                                                                                            <option>Penting</option>
                                                                                            <option>Sangat Penting</option>
                                                                                            <option>Segera</option>
                                                                                        </select>
                                                                                    </div>    
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="file_surat" class="form-label">File Surat</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-file-earmark-pdf fs-5 text-primary"></i></span>
                                                                                        <input wire:model="file_surat" type="file" class="form-control" id="file_surat">
                                                                                    </div>
                                                                                    @error('file_surat') <span class="text-danger">{{ $message }}</span> @enderror
                                                                                </div>
                                                                            </div>
                                                                                
                                                                            {{-- <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="status_disposisi" class="form-label">Status Disposisi</label>
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-text"><i class="bi bi-check2-circle fs-5 text-primary"></i></span>
                                                                                        <input wire:model="status_disposisi" type="text" class="form-control" id="status_disposisi" placeholder="Masukkan Status Disposisi">
                                                                                    </div>    
                                                                                </div>
                                                                            </div> --}}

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

                                                <button type="button" class="btn btn-danger bi bi-trash3 btn-xs" wire:click="delete({{ $suratmasuk->id }})">&nbsp; Hapus</button>                                                                                                                                                     
                                                
                                                <button type="button" class="btn btn-secondary bi bi-arrow-right-circle btn-xs" 
                                                    wire:click="openModalDisposisi({{ $suratmasuk->id }})">
                                                    &nbsp; Disposisi
                                                </button>

                                                <br>                                                                                                
                                                
                                                <!-- Modal Disposisi -->    
                                                @if($isModalOpenDisposisi)
                                                    <div class="modal fade show d-block" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true" style="display: block;">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">                                                                                                                                
                                                                    <h1 class="modal-title fs-5">Tambah Disposisi</h1>
                                                                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                                                                </div>
                                                                <form wire:submit.prevent="storeDisposisi">
                                                                    <div class="modal-body">
                                                                        <div class="row">                                                        
                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="nomor_surat" class="form-label">Nomor Surat</label>                                                                                    
                                                                                    <input wire:model="nomor_surat" type="text" class="form-control" id="nomor_surat" readonly>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label for="tanggal_surat" class="form-label">Tanggal Surat</label>
                                                                                    <input wire:model="tanggal_surat" type="date" class="form-control" id="tanggal_surat" readonly>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-sm-6">
                                                                                <div class="mb-3">
                                                                                    <label for="asal_surat" class="form-label">Asal Surat</label>
                                                                                    <input wire:model="asal_surat" type="text" class="form-control" id="asal_surat" readonly>
                                                                                </div>
                                                                                
                                                                                <div class="mb-3">
                                                                                    <label for="perihal" class="form-label">Perihal</label>
                                                                                    <input wire:model="perihal" type="text" class="form-control" id="perihal" readonly>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-sm-6">                                                                                
                                                                                <div class="mb-3">
                                                                                    <label for="diteruskan_kepada" class="form-label">Diteruskan Kepada</label>                                                                                    
                                                                                    <select wire:model="diteruskan_kepada" class="form-control" id="diteruskan_kepada" required>
                                                                                        <option value="" disabled selected>Pilih Kadiv...</option>
                                                                                        @foreach ($datapenggunasistem as $item)
                                                                                            <option value="{{ $item->id }}" {{ (old('diteruskan_kepada') == $item->id)? 'selected':''; }}>{{ $item->nama_kadiv }}</option>
                                                                                        @endforeach
                                                                                    </select>                                                                                    
                                                                                </div> 
                                                                                
                                                                                <div class="mb-3">
                                                                                    <label for="isi_disposisi" class="form-label">Isi Disposisi</label>
                                                                                    <input wire:model="isi_disposisi" type="text" class="form-control" id="isi_disposisi" >
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-sm-6">                                                                                
                                                                                <div class="mb-3">
                                                                                    <label for="sifat_disposisi" class="form-label">Sifat Disposisi</label>                                                                                    
                                                                                    <select wire:model="sifat_disposisi" class="form-control" id="sifat_disposisi" required>
                                                                                        <option value="" disabled selected>Pilih Sifat Disposisi...</option>
                                                                                        <option>Biasa</option>
                                                                                        <option>Penting</option>
                                                                                        <option>Sangat Penting</option>
                                                                                        <option>Segera</option>
                                                                                    </select>
                                                                                </div>

                                                                                <div class="mb-3">
                                                                                    <label for="tanggal_disposisi" class="form-label">Tanggal Disposisi</label>
                                                                                    <input wire:model="tanggal_disposisi" type="date" class="form-control" id="tanggal_disposisi">
                                                                                </div> 
                                                                            </div>                                                                                                                                                       
                                                                                                                                                        
                                                                            <div class="mb-3">
                                                                                <div>
                                                                                    <label for="file_surat" class="form-label">File Surat</label> <br>                                                                                    
                                                                                    <div class="input-group">
                                                                                        <input wire:model="file_surat" type="text" class="form-control" id="file_surat" value="{{ $suratmasuk->file_surat }}" readonly>
                                                                                        <div class="input-group-append">
                                                                                            <a href="{{ Storage::url($suratmasuk->file_surat) }}" target="_blank" class="btn btn-primary">Lihat File</a>
                                                                                        </div>
                                                                                    </div>                                                                                                                                                                        
                                                                                </div>                                                                                                                                                                                                                                                   
                                                                                @error('file_surat') <span class="text-danger">{{ $message }}</span> @enderror
                                                                            </div>                                                                           
                                                                                                                                                                                                                                    
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        {{-- <button type="submit" class="btn btn-primary">Simpan</button> --}}
                                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                                        <button type="button" class="btn btn-secondary" wire:click="closeModal()">Batal</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                <button type="button" class="btn btn-success bi bi-whatsapp btn-xs" wire:click="openWhatsApp({{ $suratmasuk->id }})">&nbsp; Proses Kirim WhatsApp</button>

                                                <i class="bi bi-arrow-right-circle"></i>
                                                
                                                @if($openUrl)
                                                    <a href="{{ $openUrl }}" target="_blank" class="btn btn-success bi bi-whatsapp btn-xs">&nbsp; Siap Kirim WhatsApp</a>
                                                @endif                                                                                                                                                                                                                                                                                                                                                                                         
                                                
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
    
    @livewireScripts
</div>