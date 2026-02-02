<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SAIERA Dashboard</title>

    <!-- Favicon -->
    <link rel="icon" type="image/jpg" href="{{ asset('argon/assets/img/saiera.jpg') }}">

    <!-- Leaflet CSS -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- <link href="{{ asset('argon/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('argon/assets/css/nucleo-svg.css') }}" rel="stylesheet" /> -->

    <!-- Icons -->
    <link href="{{ asset('argon/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('argon/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

    <!-- Bootstrap CSS (IMPORTANT) -->
    <link href="{{ asset('argon/assets/css/bootstrap.min.css') }}" rel="stylesheet" />

    <!-- Argon CSS -->
    <link href="{{ asset('argon/assets/css/argon-dashboard.css') }}" rel="stylesheet" />

    <meta http-equiv="Permissions-Policy" content="geolocation=(self)">

    <!-- CSRF Token for JS requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">


</head>

<body class="g-sidenav-show bg-gray-100">

<style>
    /* Orange and light orange color scheme */
    body.g-sidenav-show {
        background: linear-gradient(135deg, #fff8f5 0%, #ffe8d6 100%);
        background-attachment: fixed;
    }

    .min-height-300 {
        background: linear-gradient(135deg, #ff6b35 0%, #ff8a50 100%);
    }
    
    /* More specific selector for image background */
    .min-height-300[style*="background"] {
        background-size: cover !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
    }
</style>

@auth
    {{-- Background header with image --}}
<div class="min-height-300 position-absolute w-100" 
     style="background: linear-gradient(rgba(255, 107, 53, 0.7), rgba(255, 138, 80, 0.7)), 
                     url('{{ asset('argon/assets/img/orange.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;">
</div>

    {{-- Sidebar --}}
    @if(auth()->user()->role === 'admin')
        @include('layouts.navbars.admin.sidenav')
    @elseif(auth()->user()->role === 'technician')
        @include('layouts.navbars.technician.sidenav')
    @endif

    {{-- Main Content --}}
    <main class="main-content position-relative border-radius-lg" style="margin-left: 280px;">
        {{-- Navbar --}}
        @if(auth()->user()->role === 'admin')
            @include('layouts.navbars.admin.navbar')
        @elseif(auth()->user()->role === 'technician')
            @include('layouts.navbars.technician.navbar')
        @endif

        <div class="container-fluid py-4">
            @yield('content')
        </div>

        {{-- Footer --}}
        <footer class="footer pt-3">
            <div class="container-fluid">
                <div class="row align-items-center justify-content-lg-between">
                    <div class="col-lg-6 mb-lg-0 mb-4">
                        <div class="copyright text-center text-sm text-muted text-lg-start">
                            © <script>
                                document.write(new Date().getFullYear())
                            </script>,
                            made with <i class="fa fa-heart"></i> by
                            <a href="https://www.saiera.com" class="font-weight-bold" target="_blank">SAIERA</a>
                            for a better repair management.
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </main>
@else
    {{-- Guest pages (login/register) --}}
    <main class="main-content mt-0">
        @yield('content')
    </main>
@endauth

<!-- Core JS -->
<script src="{{ asset('argon/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('argon/assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('argon/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('argon/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
    }
</script>

<script src="{{ asset('argon/assets/js/argon-dashboard.js') }}"></script>

<script>
    // Sidenav toggle functionality
    var sidenav = document.getElementById('sidenav-main');
    var iconSidenav = document.getElementById('iconSidenav');
    var iconNavbarSidenav = document.getElementById('iconNavbarSidenav');
    var body = document.getElementsByTagName('body')[0];
    var modal = document.querySelector('div[role="dialog"]');

    if (iconNavbarSidenav) {
        iconNavbarSidenav.addEventListener('click', function() {
            body.classList.toggle('g-sidenav-pinned');
        });
    }

    if (iconSidenav) {
        iconSidenav.addEventListener('click', function() {
            body.classList.toggle('g-sidenav-hidden');
        });
    }
</script>

@stack('js')

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@yield('scripts')

</body>
</html>
