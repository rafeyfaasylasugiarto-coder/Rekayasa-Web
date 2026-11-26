<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>

    <!-- Memuat CSS & JS utama menggunakan Vite (Bootstrap & dependensi dari NPM) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        const API_TOKEN = @json(session('api_token') ?? session('token') ?? '')
        || localStorage.getItem('api_token')
        || localStorage.getItem('token')
        || '';
    </script>

    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .admin-navbar {
            height: 60px;
            background-color: #ffc107; /* Kuning khas Unpam */
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .admin-navbar .brand {
            font-weight: bold;
            font-size: 1.25rem;
            color: #000;
            text-decoration: none;
        }

        .admin-navbar .nav-links a {
            color: #000;
            text-decoration: none;
            margin-left: 20px;
            font-size: 0.95rem;
        }

        .admin-sidebar {
            width: 240px;
            position: fixed;
            top: 60px;
            bottom: 0;
            left: 0;
            z-index: 1020;
            padding-top: 20px;
            background-color: #343a40;
            color: #fff;
        }

        .admin-sidebar .menu-title {
            padding: 10px 20px;
            font-size: 0.9rem;
            color: #adb5bd;
            font-weight: bold;
        }

        .admin-sidebar .nav-link {
            color: #adb5bd;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
            font-size: 0.95rem;
        }

        .admin-sidebar .nav-link:hover {
            color: #fff;
            background-color: #495057;
        }

        .admin-content {
            margin-left: 240px;
            margin-top: 60px;
            padding: 30px;
            min-height: calc(100vh - 60px);
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }

        .admin-footer {
            text-align: center;
            padding: 15px;
            font-size: 0.9rem;
            background-color: #f5f7f8;
            color: #050505;
            margin-top: auto;
            margin-left: -30px;
            margin-right: -30px;
            margin-bottom: -30px;
            border-top: 1px solid #dee2e6;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                top: 0;
                height: auto;
            }
            .admin-content {
                margin-left: 0;
                margin-top: 0;
            }
            .admin-footer {
                margin-left: -20px;
                margin-right: -20px;
                margin-bottom: -20px;
            }
        }
    </style>
</head>

<body>
    <nav class="admin-navbar shadow-sm">
        <a href="{{ route('admin_dashboard') }}" class="brand d-flex align-items-center text-decoration-none">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 38px; margin-right: 8px;">
            <div style="line-height: 1.1; display: flex; flex-direction: column;">
                <span style="font-size: 10px; font-weight: 600; color: #000;">UNIVERSITAS PAMULANG</span>
                <span style="font-size: 13px; font-weight: 800; color: #000;">SISTEM INFORMASI</span>
            </div>
        </a>

        <!-- Navbar Menu Kanan (Dashboard Publik & Dropdown User/Logout) -->
        <div class="nav-links d-flex align-items-center">
            <a href="{{ url('/') }}">Dashboard Web</a>

            <ul class="navbar-nav ms-3 mb-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-dark p-0" href="#" id="userDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name ?? 'Admin' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdown">
                        <li class="dropdown-item-text text-muted">
                            <small>{{ Auth::user()->email ?? '' }}</small>
                        </li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center py-2">
                                    <i class="fas fa-sign-out-alt mr-2" style="width: 20px;"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div class="admin-sidebar shadow">
        <div class="menu-title">Admin Menu</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin_dashboard') }}" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('projects.index') }}" class="nav-link">Data Project</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.users') }}" class="nav-link">Data Users</a>
            </li>
        </ul>
    </div>

    <div class="admin-content">
        <div>
            @yield('content')
        </div>

        <footer class="admin-footer">
            &copy; 2026 MyProfile.
        </footer>
    </div>

    @yield('script')
    @stack('scripts')
</body>

</html>