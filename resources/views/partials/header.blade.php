<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Brand / Logo -->
        <a class="navbar-brand fw-bold text-white d-flex align-items-center text-decoration-none" href="{{ url('/') }}">
            <i class="bi bi-mortarboard-fill me-2 fs-4"></i>
            <span>UNPAM - Prodi SI</span>
        </a>

        <!-- Menu Navigasi -->
        <div class="d-flex align-items-center">
            <ul class="navbar-nav d-flex flex-row gap-3 mb-0 ps-0">
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('/') ? 'fw-bold border-bottom border-2 border-white' : '' }}" href="{{ url('/') }}">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('profile*') ? 'fw-bold border-bottom border-2 border-white' : '' }}" href="{{ url('/profile') }}">
                        Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('project*') ? 'fw-bold border-bottom border-2 border-white' : '' }}" href="{{ url('/project') }}">
                        Project
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('about*') ? 'fw-bold border-bottom border-2 border-white' : '' }}" href="{{ url('/about') }}">
                        About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('admin*') ? 'fw-bold border-bottom border-2 border-white' : '' }}" href="{{ url('/admin') }}">
                        Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>