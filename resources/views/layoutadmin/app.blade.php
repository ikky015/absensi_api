<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Sistem E-Absensi Pegawai')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/dist/img/rbg.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet" />

    <style>
        /* Card Container */
.stat-card {
    display: flex;
    align-items: center;
    padding: 1.5rem;
    border-radius: 12px;
    color: white;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%; /* Ensure all cards have the same height */
    position: relative;
    overflow: hidden;
}

/* Hover Effect */
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

/* Background Colors */
.stat-card.primary {
    background: linear-gradient(45deg, #007bff, #0056b3);
}

.stat-card.success {
    background: linear-gradient(45deg, #28a745, #1e7e34);
}

.stat-card.warning {
    background: linear-gradient(45deg, #ffc107, #d39e00);
}

/* Card Content */
.stat-card .card-content {
    flex-grow: 1;
}

.stat-card h5 {
    font-size: 1rem;
    font-weight: 400;
    margin-bottom: 0.25rem;
    opacity: 0.9;
}

.stat-card h3 {
    font-size: 2.25rem;
    font-weight: 700;
    margin: 0;
}

/* Icon Styling */
.stat-card .icon-large {
    font-size: 3.5rem;
    margin-right: 1.5rem;
    opacity: 0.7;
    position: relative;
}

/* Background Shape for Visual Appeal */
.stat-card::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 150px;
    height: 150px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    transform: rotate(20deg);
    z-index: 1;
}
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            width: 250px;
            background-color: #1f2a40;
            color: #ffffff;
            padding: 1.5rem 1rem;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .logo-img {
            max-width: 60px;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed .logo-img {
            max-width: 40px;
        }

        .sidebar .logo-text {
            font-size: 1rem;
            font-weight: bold;
            color: white;
            margin-top: 0.5rem;
        }

        .sidebar.collapsed .logo-text {
            display: none;
        }

        .sidebar .nav-link {
            color: #cfd8dc;
            font-weight: 500;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #3498db;
            color: #fff;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px; /* Ensure consistent icon spacing */
            text-align: center;
        }

        .sidebar.collapsed .text-label {
            display: none !important;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 0.75rem 0;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        .main-content.collapsed {
            margin-left: 80px;
            width: calc(100% - 80px);
        }

        .navbar-custom {
            background-color: #fff;
            border-bottom: 1px solid #e1e4e8;
            padding: 1rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .toggle-btn {
            border: none;
            background: none;
            font-size: 1.2rem;
            margin-right: 1rem;
            cursor: pointer;
        }

        footer {
            text-align: center;
            color: #aaa;
            padding: 1.5rem;
            margin-top: auto;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -250px;
                top: 0;
                width: 250px;
                height: 100%;
                z-index: 1050;
                background-color: #1f2a40;
                transition: left 0.3s ease;
            }

            .sidebar.mobile-open {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .main-content.collapsed {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    @stack('scripts')

<div class="sidebar" id="sidebar">
    <div class="mb-3 text-center">
        <img src="{{ asset('assets/image.png') }}" 
             alt="Logo" 
             style="width: 60px; height: 60px; object-fit: contain;" 
             class="mb-1">

        <div class="logo-text">ePusda Kabupaten<br>Poso</div>
    </div>
    <br>


        <nav id="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    {{-- Use Request::routeIs() for robust active state based on route names --}}
                    <a class="nav-link {{ Request::routeIs('admin.index') ? 'active' : '' }}" href="{{ route('admin.index') }}">
                        <i class="fas fa-home"></i>
                        <span class="text-label">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('karyawan.index') ? 'active' : '' }}" href="{{ route('karyawan.index') }}">
                        <i class="fas fa-users"></i>
                        <span class="text-label">Daftar Pegawai</span>
                    </a>
                </li>
                <li class="nav-item">
                    {{-- For routes that don't have explicit names or might have sub-routes --}}
                    <a class="nav-link {{ Request::routeIs('admin.absensi') ? 'active' : '' }}" href="{{ route('admin.absensi') }}">
                        <i class="fas fa-camera"></i>
                        <span class="text-label">Riwayat Absensi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.pengajuan') ? 'active' : '' }}" href="{{ route('admin.pengajuan') }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="text-label">Daftar Pengajuan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('akun.karyawan.*') ? 'active' : '' }}" href="{{ route('akun.karyawan.index') }}">
                        <i class="fas fa-user-plus"></i> <!-- Ganti icon agar beda dengan menu Karyawan -->
                        <span class="text-label">Daftar Akun Pegawai</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.absensi.config*') ? 'active' : '' }}" href="{{ route('admin.absensi.config') }}">
                        <i class="fas fa-table"></i> <!-- Ganti icon agar beda dengan menu Karyawan -->
                        <span class="text-label">Konfigurasi</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <div class="main-content" id="mainContent">
        <nav class="navbar navbar-expand navbar-light navbar-custom" id="navbar">
            <div class="container-fluid">
                <button class="toggle-btn" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="navbar-brand mb-0 h5"></span>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name ?? 'Admin' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><hr class="dropdown-divider" /></li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="p-4">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleSidebarBtn = document.getElementById('toggleSidebar');

        toggleSidebarBtn.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-open');
            } else {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed');
            }
        });

        // Optional: close sidebar on mobile if user clicks outside
        window.addEventListener('click', function (e) {
            if (window.innerWidth <= 768 && sidebar.classList.contains('mobile-open') && !sidebar.contains(e.target) && !e.target.closest('#toggleSidebar')) {
                sidebar.classList.remove('mobile-open');
            }
        });
    </script>

    @yield('scripts')
</body>
</html>