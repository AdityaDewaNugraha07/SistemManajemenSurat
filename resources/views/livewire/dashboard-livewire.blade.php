<div>
    @section('title')
        Dashboard
    @endsection

    @section('container')
        <!-- Elemen Root Utama -->
        <main>
            <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
                <div class="container-xl px-4">
                    <div class="page-header-content pt-4">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-auto mt-4">
                                <h1 class="page-header-title">
                                    <div class="page-header-icon"><i class="bi bi-activity"></i></div>
                                    Dashboard
                                </h1>
                                <div class="page-header-subtitle">Administrator Panel</div>
                            </div>
                            <div class="col-12 col-xl-auto mt-4">
                                <div class="input-group input-group-joined border-0" style="width: 16.5rem">
                                    <span class="input-group-text"><i class="text-primary"
                                            data-feather="calendar"></i></span>
                                    <input class="form-control ps-0 pointer" id="litepickerRangePlugin"
                                        placeholder="Select date range..." />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main page content-->
            <div class="container-xl px-4 mt-n10">
                <div class="row">
                    <div class="col-xxl-4 col-xl-12 mb-4">
                        <div class="card h-100">
                            <div class="card-body h-100 p-5">
                                <div class="row align-items-center">
                                    <div class="col-xl-8 col-xxl-12">
                                        <div class="text-center text-xl-start text-xxl-center mb-4 mb-xl-0 mb-xxl-4">
                                            <h1 class="text-primary">Selamat Datang {{ Auth::user()->username_system }}!
                                            </h1>
                                            <p class="text-gray-700 mb-0">Di Aplikasi Simansur ( Sistem Manajemen Surat )
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-xxl-12 text-center">
                                        <img class="img-fluid" src="/admin/assets/img/illustrations/at-work.svg"
                                            style="max-width: 26rem" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Example Colored Cards for Dashboard Demo-->
                @if (Auth::check() && Auth::user()->role === 'Admin')
                    <div class="row">
                        <div class="col-lg-12 col-xl-4 mb-4">
                            <div class="card bg-danger text-white h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="me-3">
                                            <div class="text-white-100 large">Surat Masuk</div>
                                            <div style="text-align: center;" class="text-lg fw-bold">{{ $SuratMasukCount }}
                                            </div>
                                        </div>
                                        <i class="bi bi-envelope" style="font-size: 40px;"></i>
                                    </div>
                                </div>
                                <div class="card-footer d-flex align-items-center justify-content-between small">
                                    <a class="text-white stretched-link" href="{{ route('surat-masuk') }}"
                                        wire:navigate>Selengkapnya</a>
                                    <div class="text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                @endif

                @if (Auth::check() && in_array(Auth::user()->role, ['Admin', 'User']))
                    <div class="col-lg-12 col-xl-4 mb-4">
                        <div class="card bg-warning text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-3">
                                        <div class="text-white-100 large">Surat Keluar</div>
                                        <div style="text-align: center;" class="text-lg fw-bold">{{ $SuratKeluarCount }}
                                        </div>
                                    </div>
                                    <i class="bi bi-envelope-open" style="font-size: 40px;"></i>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between small">
                                <a class="text-white stretched-link" href="{{ route('surat-keluar') }}"
                                    wire:navigate>Selengkapnya</a>
                                <div class="text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (Auth::check() && in_array(Auth::user()->role, ['Admin', 'User']))
                    <div class="col-lg-12 col-xl-4 mb-4">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-3">
                                        <div class="text-white-100 large">Disposisi</div>
                                        <div class="text-lg fw-bold">
                                            @if (Auth::user()->role === 'Admin')
                                                {{ \App\Models\Disposisi::count() }} 
                                            @else
                                                {{ \App\Models\Disposisi::where('diteruskan_kepada', Auth::user()->id)->count() }}
                                            @endif
                                        </div>                                        
                                    </div>
                                    <i class="bi bi-arrow-right-circle" style="font-size: 40px;"></i>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between small">
                                <a class="text-white stretched-link" href="{{ route('disposisi') }}"
                                    wire:navigate>Selengkapnya</a>
                                <div class="text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (Auth::check() && Auth::user()->role === 'Admin')
                    <div class="col-lg-12 col-xl-4 mb-4">
                        <div class="card bg-blue text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-3">
                                        <div class="text-white-100 large">Data Pengguna Sistem</div>
                                        <div style="text-align: center;" class="text-lg fw-bold">
                                            {{ $DataPenggunaSistemCount }}</div>
                                    </div>
                                    <i class="bi bi-person-workspace" style="font-size: 40px;"></i>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between small">
                                <a class="text-white stretched-link" href="{{ route('data-pengguna-sistem') }}"
                                    wire:navigate>Selengkapnya</a>
                                <div class="text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (Auth::check() && Auth::user()->role === 'Admin')
                    <div class="col-lg-12 col-xl-4 mb-4">
                        <div class="card bg-purple text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-3">
                                        <div class="text-white-100 large">Data Penerima Surat</div>
                                        <div style="text-align: center;" class="text-lg fw-bold">
                                            {{ $DataPenerimaSuratCount }}</div>
                                    </div>
                                    <i class="bi bi-people" style="font-size: 40px;"></i>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between small">
                                <a class="text-white stretched-link" href="{{ route('data-penerima-surat') }}"
                                    wire:navigate>Selengkapnya</a>
                                <div class="text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
            </div>
            @endif
        </div>
    </main>
@endsection
</div>