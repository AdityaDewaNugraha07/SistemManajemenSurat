<div>
    @section('title')
        Surat Keluar
    @endsection

    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
            <div class="container-xl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i class="bi bi-envelope-open fs-4 text-primary"></i></div>
                                &nbsp;Surat Keluar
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
                            List Surat Keluar                           
                        </div>                                                

                        <div class="card-body">
                        <div style="overflow-x: auto;">    
                            <table class="table table-striped" style="min-width: 1500px; table-layout: auto; white-space: nowrap;">
                                <thead>
                                    <tr>
                                        <th>No.</th>                                        
                                        <th>Nomor Surat </th>
                                        <th>Tanggal Surat </th>
                                        <th>Tujuan Surat</th>
                                        <th>Perihal</th>
                                        <th>Sifat Surat</th>
                                        <th>File Surat</th>
                                        @if (Auth::check() && Auth::user()->role === 'User')
                                            <th>Aksi</th>   
                                        @endif                                   
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($surat_keluar as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}.</td>
                                            <td>{{ $item->nomor_surat }}</td>
                                            <td>{{ $item->tanggal_surat }} </td>
                                            <td>{{ $item->tujuan_surat }} </td>
                                            <td>{{ $item->perihal }} <br></td>
                                            <td>{{ $item->sifat_surat }} </td>
                                            <td>
                                                @if ($item->file_surat)
                                                    <a href="{{ Storage::url($item->file_surat) }}" target="_blank" class="text-primary">Download File</a>
                                                @else
                                                        <span class="text-muted">Tidak ada file</span>
                                                @endif    
                                            </td> 
                                            @if (Auth::check() && Auth::user()->role === 'User')        
                                                <td>
                                                    <button type="button" class="btn btn-success bi bi-whatsapp btn-xs" wire:click="openWhatsApp({{ $item->id }})">&nbsp; Proses Kirim WhatsApp Ke Admin</button>

                                                    <i class="bi bi-arrow-right-circle"></i>

                                                    @if($openUrl)
                                                        <a href="{{ $openUrl }}" target="_blank" class="btn btn-success bi bi-whatsapp btn-xs">&nbsp; Siap Kirim WhatsApp Ke Admin</a>
                                                    @endif
                                                </td>
                                            @endif
                                                                                                                                                                                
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