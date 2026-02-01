<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4"
    id="sidenav-main">

    {{-- Header --}}
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-xl-none"
           aria-hidden="true" id="iconSidenav"></i>

        <a class="navbar-brand m-0" href="{{ route('dashboard') }}">
            <img src="{{ asset('argon/assets/img/saiera.jpg') }}"
                 class="navbar-brand-img h-100" alt="logo">
            <span class="ms-1 font-weight-bold">Technician Panel</span>
        </a>
    </div>

    <hr class="horizontal dark mt-0">

    {{-- Menu --}}
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">

            {{-- Dashboard --}}
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() === 'dashboard' ? 'active' : '' }}"
                   href="{{ route('dashboard') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            {{-- Section --}}
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">
                    Repairs
                </h6>
            </li>

            {{-- My Repairs --}}
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() === 'repairs.index' ? 'active' : '' }}"
                   href="{{ route('repairs.index') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-settings text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">My Repairs</span>
                </a>
            </li>

            {{-- Find Shops --}}
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() === 'find-shops' ? 'active' : '' }}"
                   href="{{ route('find-shops') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-bullet-list-67 text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Find Shops</span>
                </a>
            </li>

            {{-- Section --}}
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">
                    Account
                </h6>
            </li>

            {{-- Profile --}}
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() === 'technician.profile' ? 'active' : '' }}"
                   href="{{ route('technician.profile') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Profile</span>
                </a>
            </li>

            {{-- Logout --}}
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link text-danger bg-transparent border-0 w-100 text-start">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-user-run text-danger text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Logout</span>
                    </button>
                </form>
            </li>

        </ul>
    </div>

    {{-- Footer --}}
    <div class="sidenav-footer mx-3">
        <div class="card card-plain shadow-none">
            <div class="card-body text-center p-3">
                <h6 class="mb-0">Technician Access</h6>
                <p class="text-xs">Repair Management System</p>
            </div>
        </div>
    </div>

</aside>

<style>
    /* Remove scroll functionality */
    .sidenav {
        overflow: visible !important;
    }
    
    .navbar-vertical {
        overflow: visible !important;
    }
    
    .navbar-collapse {
        overflow: visible !important;
    }
    
    .navbar-nav {
        overflow: visible !important;
    }
    
    /* Remove slide/toggle functionality */
    #iconSidenav {
        display: none !important;
    }
    
    /* Ensure everything stays visible */
    .collapse:not(.show) {
        display: block !important;
    }
    
    /* Remove any mobile toggle behaviors */
    .navbar-toggler {
        display: none !important;
    }
</style>

<script>
    // Remove any slide/toggle JavaScript functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Remove click event from the close icon
        const iconSidenav = document.getElementById('iconSidenav');
        if (iconSidenav) {
            iconSidenav.replaceWith(iconSidenav.cloneNode(true));
        }
        
        // Prevent any collapse behaviors
        const sidenavCollapse = document.getElementById('sidenav-collapse-main');
        if (sidenavCollapse) {
            sidenavCollapse.classList.add('show');
            sidenavCollapse.style.height = 'auto';
        }
    });
</script>