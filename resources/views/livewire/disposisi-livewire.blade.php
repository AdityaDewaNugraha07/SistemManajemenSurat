<div>
    @section('title')
        Disposisi
    @endsection

    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
            <div class="container-xl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i class="bi bi-arrow-right-circle fs-4 text-primary"></i></div>
                                &nbsp;Disposisi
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
                            List Disposisi                            
                        </div>

                        <div class="card-body">
                        {{-- <div style="overflow-x: auto;"> --}}
                            <div style="overflow-x: auto;">
                                <table class="table table-striped" style="min-width: 1500px; table-layout: auto; white-space: nowrap;">
                                    <thead>
                                        <tr>
                                            <th>No.</th>                                        
                                            <th>Nomor Surat <br> Tanggal Surat</th>
                                            <th>Asal <br> Surat</th>
                                            <th>Perihal <br> Diteruskan Kepada</th>
                                            <th>Isi Disposisi <br> Sifat Disposisi</th>
                                            <th>Tanggal Disposisi <br> File Surat</th>
                                            <th>Status Surat Masuk <br> Diterima / Belum</th>                                              
                                            <th>Aksi</th>                                                                                  
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($disposisi as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}.</td>
                                                <td>{{ $item->nomor_surat }} <br> {{ $item->tanggal_surat }}</td>
                                                <td>{{ $item->asal_surat }}</td>
                                                <td>{{ $item->perihal }} <br> {{ $datapenggunasistem->firstWhere('id', $item->diteruskan_kepada)->nama_kadiv ?? 'Tidak ditemukan' }}</td>
                                                <td>{{ $item->isi_disposisi }} <br> {{ $item->sifat_disposisi }}</td>
                                                <td>{{ $item->tanggal_disposisi }} <br> 
                                                    @if ($item->file_surat)
                                                        <a href="{{ Storage::url($item->file_surat) }}" target="_blank" class="text-primary">Download File</a>
                                                    @else
                                                        <span class="text-muted">Tidak ada file</span>
                                                    @endif
                                                </td>  
                                                <td>{{ $item->status_surat_keluar_dibuat }}</td>
                                    
                                                <!-- Tombol untuk Admin -->
                                                @if (Auth::check() && Auth::user()->role === 'Admin')
                                                    <td class="position-relative">                                                                                                       
                                                        <button type="button" class="btn btn-success bi bi-whatsapp btn-xs" wire:click="openWhatsApp({{ $item->id }})">
                                                            &nbsp; Proses Kirim WhatsApp
                                                        </button>
                                    
                                                        <i class="bi bi-arrow-right-circle"></i>
                                                        
                                                        @if($openUrl)
                                                            <a href="{{ $openUrl }}" target="_blank" class="btn btn-success bi bi-whatsapp btn-xs">
                                                                &nbsp; Siap Kirim WhatsApp
                                                            </a> 
                                                        @endif
                                                    </td>
                                                @endif  
                                    
                                                <!-- Tombol untuk User -->
                                                @if (Auth::check() && Auth::user()->role === 'User')
                                                    <td>
                                                        <button class="bi bi-printer btn btn-xs btn-purple" wire:click="exportPdf()">&nbsp; Cetak Disposisi</button>
                                    
                                                        @if ($item->status_surat_keluar_dibuat === 'Belum')
                                                            <button class="bi bi-check2-circle btn btn-orange btn-xs" 
                                                                    wire:click="markAsDisposisi({{ $item->id }})" 
                                                                    wire:loading.attr="disabled"
                                                                    wire:target="markAsDisposisi">&nbsp;Tandai Sudah
                                                                    <div wire:loading wire:target="markAsDisposisi">
                                                                        <span>Memproses...</span>
                                                                    </div>    
                                                            </button>                                            
                                                        @endif 
                                                    
                                                        <button class="bi bi-file-earmark-plus btn btn-xs btn-primary" wire:click="openModalCreateSuratKeluar({{ $item->id }})">&nbsp; Tambah Data Surat Keluar</button>
                                                        <!-- Modal Surat Keluar -->
                                                        @if($isModalOpenCreateSuratKeluar)
                                                            <div class="modal fade show d-block" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">                                                                
                                                                            <h1 class="modal-title fs-5">Tambah Data Surat Keluar</h1>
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
                                                                                            <label for="tujuan_surat" class="form-label">Tujuan Surat</label>
                                                                                            <input wire:model="tujuan_surat" type="text" class="form-control" id="tujuan_surat" readonly>
                                                                                        </div>
                                                        
                                                                                        <div class="mb-3">
                                                                                            <label for="perihal" class="form-label">Perihal</label>
                                                                                            <input wire:model="perihal" type="text" class="form-control" id="perihal" readonly>
                                                                                        </div>                                                                                                                                        
                                                                                    </div>
                                                        
                                                                                    <div class="col-sm-6">                                                        
                                                                                        <div class="mb-3">
                                                                                            <label for="sifat_disposisi" class="form-label">Sifat Surat</label>
                                                                                            <select wire:model="sifat_surat" class="form-control" id="sifat_surat" required>
                                                                                                <option value="" disabled selected>Pilih Sifat Surat...</option>
                                                                                                <option>Biasa</option>
                                                                                                <option>Penting</option>
                                                                                                <option>Sangat Penting</option>
                                                                                                <option>Segera</option>
                                                                                            </select>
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
                                                    </td>
                                                @endif 
                                            </tr>
                                        @endforeach
                                    </tbody>                                                                                                            
                                                                    
                                </table>
                            </div>                            
                        {{-- </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>