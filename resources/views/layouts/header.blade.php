<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand text-center px-3">
        <div class="logo-wrapper">
            {{-- Logo Client (Bulat) --}}
            <img src="{{ Auth::user()->logo ? 'http://admin.lokavira.test/storage/'.Auth::user()->logo : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->business_name).'&background=fff&color=0089a1' }}" 
                 class="client-logo-circle shadow-sm">
        </div>
        <h6 class="fw-bold mb-0 text-white text-truncate px-2" style="font-size: 14px;">{{ Auth::user()->business_name }}</h6>
    </div>
    
    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('user.posts.index') }}" class="{{ request()->routeIs('user.posts.index') ? 'active' : '' }}">
                <i class="bi bi-play-circle"></i> <span>Grafik Konten</span>
            </a>
        </li>
        <li>
            <a href="https://wa.me/6285774407831" target="_blank">
                <i class="bi bi-whatsapp"></i> <span>Customer Service</span>
            </a>
        </li>
    </ul>

    {{-- FOOTER SIDEBAR: Logo LokaVira --}}
    <div class="sidebar-footer text-center w-100 pb-4" style="position: absolute; bottom: 0;">
        <div class="d-flex align-items-center justify-content-center gap-1">
            <img src="{{ asset('logolv.png') }}" height="18">
            <span class="text-white fw-bold" style="font-size: 12px; letter-spacing: 1px;">LokaVira</span>
        </div>
    </div>
</aside>

<header class="header-user shadow-sm" style="background: white; border-bottom: 1px solid #f1f5f9; position: sticky; top: 0; z-index: 1000;">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center h-100">
        <div class="d-flex align-items-center gap-3">
            <button id="sidebarToggle" class="btn-toggle-minimal">
                <i class="bi bi-text-left fs-2"></i>
            </button>
            <h5 class="page-title-minimal mb-0 text-uppercase fw-bold" style="color: #334155; letter-spacing: 0.5px;">
                {{ request()->routeIs('user.profile') ? 'PROFIL SAYA' : (request()->routeIs('user.dashboard') ? 'DASHBOARD' : 'GRAFIK KONTEN') }}
            </h5>
        </div>

        <div class="dropdown">
            <a href="#" class="text-decoration-none d-flex align-items-center gap-2" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="fw-bold text-dark" style="font-size: 14px;">{{ Auth::user()->business_name }}</span>
                <i class="bi bi-chevron-down small text-muted"></i>
            </a>
            
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3" style="border-radius: 15px; min-width: 240px; padding: 8px;">
                <li class="px-3 py-3 bg-light rounded-4 mb-2 mx-2">
                    <div class="text-muted" style="font-size: 10px; font-weight: 800; text-uppercase; letter-spacing: 1px;">Person In Charge</div>
                    <div class="fw-bold text-dark text-truncate" style="font-size: 14px;">{{ Auth::user()->representative_name }}</div>
                </li>
                
                @if(Auth::user()->is_admin)
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-3 text-primary fw-semibold" href="http://admin.lokavira.test/admin/users">
                            <i class="bi bi-arrow-left-square"></i> <span>Kembali ke Admin</span>
                        </a>
                    </li>
                @endif

                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-3" href="{{ route('user.profile') }}">
                        <i class="bi bi-person-gear"></i> <span>Pengaturan Profil</span>
                    </a>
                </li>
                
                <li><hr class="dropdown-divider opacity-50"></li>

                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-3 text-danger fw-semibold" href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                        <i class="bi bi-power"></i> <span>Keluar Sistem</span>
                    </a>
                    <form id="logout-form-header" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>