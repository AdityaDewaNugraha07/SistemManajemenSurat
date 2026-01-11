<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @livewireStyles
    <title>@yield('title') - Simansur PT. JTAB (Perseroda)</title>
    @stack('prepend-style')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
    <script src="{{ url('/admin/js/scripts.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css">
    <link rel="stylesheet" href="{{ url('/admin/css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    @stack('addon-style')
</head>
<body>

@if (!request()->routeIs('login'))
    <!-- Navbar (Tidak tampil di halaman login) -->
    <nav class="topnav navbar navbar-expand shadow justify-content-between justify-content-sm-start navbar-light bg-white" id="sidenavAccordion">
        <button class="btn btn-icon btn-transparent-dark order-1 order-lg-0 me-2 ms-lg-2 me-lg-0" id="sidebarToggle">
            <i class="bi bi-list fs-1"></i>
        </button>
        <a class="navbar-brand pe-3 ps-4 ps-lg-2" href="">Sistem Manajemen Surat PT. JTAB (Perseroda)</a>
        <form class="form-inline me-auto d-none d-lg-block me-3">
            <div class="input-group input-group-joined input-group-solid">
            </div>
        </form>
    <a href="#" class="btn btn-danger btn-xs me-3 me-lg-4"><livewire:logout/></a>                        
    </nav>

    <!-- Sidebar -->
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sidenav shadow-right sidenav-light">
                <div class="sidenav-menu">
                    <div class="nav accordion" id="accordionSidenav">
                        <div class="sidenav-menu-heading d-sm-none"></div>                       
                        <div class="sidenav-menu-heading">Menu</div>

                        <a class="nav-link" href="{{ route('dashboard') }}" wire:navigate>
                            <div class="nav-link-icon"><i class="bi bi-house-door fs-5"></i></div>
                            Dashboard
                        </a>

                        @if (Auth::check() && Auth::user()->role === 'Admin')
                            <!-- Menu khusus Admin -->
                            <a class="nav-link" href="{{ route('surat-masuk') }}" wire:navigate>
                                <div class="nav-link-icon"><i class="bi bi-envelope fs-5"></i></div>
                                Surat Masuk
                            </a>
                        @endif                        

                        <a class="nav-link" href="{{ route('surat-keluar') }}" wire:navigate>
                            <div class="nav-link-icon"><i class="bi bi-envelope-open fs-5"></i></div>
                            Surat Keluar
                        </a>

                        <a class="nav-link" href="{{ route('disposisi') }}" wire:navigate>
                            <div class="nav-link-icon"><i class="bi bi-arrow-right-circle fs-5"></i></div>
                            Disposisi
                        </a>     
                        
                        @if (Auth::check() && Auth::user()->role === 'Admin')
                        <!-- Menu khusus Admin -->
                        <a class="nav-link" href="{{ route('data-pengguna-sistem') }}" wire:navigate>
                            <div class="nav-link-icon"><i class="bi bi-person-workspace fs-5"></i></div>
                            Data Pengguna Sistem
                        </a>

                        <a class="nav-link" href="{{ route('data-penerima-surat') }}" wire:navigate>
                            <div class="nav-link-icon"><i class="bi bi-people fs-5"></i></div>
                            Data Penerima Surat
                        </a>
                        @endif

                    </div>
                </div>

                <!-- Sidenav Footer-->
                <div class="sidenav-footer">
                    <div class="sidenav-footer-content">
                        <div class="sidenav-footer-subtitle">Logged in as:</div>
                        <div class="sidenav-footer-title">{{ Auth::user()->username_system }}</div>
                    </div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            {{ $slot ?? '' }}
            @yield('container')
            <footer class="footer-admin mt-auto footer-light">
                <div class="container-xl px-4">
                    <div class="row">
                        <div class="col-md-6 small">PT. JTAB (Perseroda) {{ date('Y') }}</div>
                        <div class="col-md-6 text-md-end small">
                            <a href="ptjtab.com">JTAB</a>
                            &middot;
                            <a href="ptjtab.com">Jawa Tengah Agro Berdikari</a>
                        </div>
                    </div>
                </div>
            </footer>               
        </div>
    </div>

@else
    <!-- Layout untuk Halaman Login -->
    <div class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                {{ $slot ?? '' }}
            </div>
            <div id="layoutAuthentication_footer">
                <footer class="footer-admin mt-auto footer-dark">
                    <div class="container-xl px-4">
                        <div class="row">
                            <div class="col-md-6 small">PT. JTAB (Perseroda) {{ date('Y') }}</div>
                            <div class="col-md-6 text-md-end small">
                                <a href="ptjtab.com">JTAB</a>
                                &middot;
                                <a href="ptjtab.com">Jawa Tengah Agro Berdikari</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
@endif

@livewireScripts
</body>
</html>