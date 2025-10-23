<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Laundry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    
    <style>
        /* Menggunakan font yang lebih modern */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            min-height: 100vh;
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
        }

        /* === TEMA BIRU UNTUK SIDEBAR (FIXED) === */
        .sidebar {
            width: 250px;
            background-color: #1a3a6e;
            color: white;
            flex-shrink: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            
            /* KUNCI SIDEBAR FIXED */
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh; 
            overflow-y: auto; 
            z-index: 1030;
        }
        .sidebar h3 {
            text-align: center;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .sidebar ul {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }
        .sidebar ul li a {
            display: block;
            padding: 14px 25px;
            color: #d0d2d6;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #2a5298;
            color: #fff;
            border-left: 4px solid #6dd5ed;
            padding-left: 21px;
        }
        .sidebar ul li a i {
            width: 20px;
        }
        
        /* === MAIN CONTENT (Digeser) === */
        .main-content {
            flex-grow: 1;
            padding: 20px 20px 70px 20px; 
            margin-left: 250px; 
            position: relative; 
            min-height: 100vh;
        }
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-radius: 8px;
        }

        /* === GAYA KARTU STATISTIK (DIBIARKAN) === */
        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .stat-card .card-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .stat-card-content .stat-title {
            font-size: 0.95rem;
            color: #6c757d;
            font-weight: 500;
        }
        .stat-card-content .stat-count {
            font-size: 2.2rem;
            font-weight: 700;
            color: #1a3a6e;
        }
        .stat-card-icon i {
            font-size: 3rem;
            color: #1a3a6e;
            opacity: 0.15;
        }
        
        /* === FOOTER STYLE === */
        .admin-footer {
            position: absolute;
            bottom: 0; 
            left: 0; 
            width: 100%; 
            height: 50px; 
            background-color: #ffffff;
            border-top: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            color: #6c757d;
            padding: 0 20px;
        }

        /* === NOTIFICATION BELL STYLE === */
        .notification-bell {
            position: relative; 
            color: #1a3a6e;
            font-size: 1.2rem;
            margin-right: 15px; 
            cursor: pointer;
            transition: color 0.2s;
        }
        .notification-bell:hover {
            color: #2a5298;
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            padding: 3px 7px;
            border-radius: 50%;
            background-color: #dc3545; /* Merah */
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            line-height: 1; 
        }

    </style>
</head>
<body>
    <div class="sidebar">
        <h3>Admin <br>Laundry</h3>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.about.index') }}" class="{{ request()->routeIs('admin.about.*') ? 'active' : '' }}"><i class="fas fa-info-circle me-2"></i> About Sections</a></li>
            <li><a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}"><i class="fas fa-blog me-2"></i> Blogs</a></li>
            <li><a href="{{ route('admin.blog_categories.index') }}" class="{{ request()->routeIs('admin.blog_categories.*') ? 'active' : '' }}"><i class="fas fa-folder-open me-2"></i> Blog Categories</a></li>
            <li><a href="{{ route('admin.company_profiles.index') }}" class="{{ request()->routeIs('admin.company_profiles.*') ? 'active' : '' }}"><i class="fas fa-building me-2"></i> Company Profiles</a></li>
            <li><a href="{{ route('admin.contact.index') }}" class="{{ request()->routeIs('admin.contact.*') ? 'active' : '' }}"><i class="fas fa-envelope me-2"></i> Contacts</a></li>
            <li><a href="{{ route('admin.fun_facts.index') }}" class="{{ request()->routeIs('admin.fun_facts.*') ? 'active' : '' }}"><i class="fas fa-smile-beam me-2"></i> Fun Facts</a></li>
            <li><a href="{{ route('admin.hero_sections.index') }}" class="{{ request()->routeIs('admin.hero_sections.*') ? 'active' : '' }}"><i class="fas fa-photo-video me-2"></i> Hero Sections</a></li>
            <li><a href="{{ route('admin.mens.index') }}" class="{{ request()->routeIs('admin.mens.*') ? 'active' : '' }}"><i class="fas fa-users me-2"></i> Mens</a></li>
            <li><a href="{{ route('admin.process_steps.index') }}" class="{{ request()->routeIs('admin.process_steps.*') ? 'active' : '' }}"><i class="fas fa-sync-alt me-2"></i> Process Steps</a></li>
            <li><a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><i class="fas fa-tools me-2"></i> Services</a></li>
            <li><a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}"><i class="fas fa-comments me-2"></i> Testimonials</a></li>
        </ul>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white mb-4">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Dashboard Overview</a>
                
                <div class="d-flex align-items-center">
                    
                    {{-- Notifikasi BELL --}}
                    @php
                        // Variabel ini harus dikirim dari controller 
                        $unreadContactCount = $unreadContactCount ?? 0;
                    @endphp
                    
                    <a href="{{ route('admin.contact.index') }}" class="notification-bell text-decoration-none" title="Pesan Baru Masuk Hari Ini">
                        <i class="fas fa-bell"></i>
                        
                        @if ($unreadContactCount > 0)
                            <span class="notification-badge">{{ $unreadContactCount }}</span>
                        @endif
                    </a>

                    {{-- DROPDOWN PROFIL (Lihat Situs & Logout) --}}
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle d-flex align-items-center shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-2"></i>
                            Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li>
                                <a class="dropdown-item text-success" href="{{ url('/') }}" target="_blank">
                                    <i class="fas fa-external-link-alt me-2"></i> Lihat Situs
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('admin.login.process') }}" method="POST"> 
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </nav>

        <div class="container-fluid">
            @yield('content')
        </div>

        {{-- FOOTER STICKY --}}
        <footer class="admin-footer">
            <span>&copy; {{ date('Y') }} Laundry Admin Panel. All rights reserved.</span>
        </footer>
    </div>

    {{-- KUNCI SOLUSI: Mengganti link asset lokal dengan CDN Bootstrap 5 terbaru --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>