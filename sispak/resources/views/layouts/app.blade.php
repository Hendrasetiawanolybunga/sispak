<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Sispak Risiko Stunting')</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        #sidebar-wrapper {
            min-height: 100vh;
            margin-left: -250px;
            transition: margin 0.25s ease-out;
            background-color: #343a40;
            width: 250px;
            position: fixed;
            z-index: 1000;
        }
        
        #sidebar-wrapper.active {
            margin-left: 0;
        }
        
        #sidebar-wrapper .sidebar-heading {
            padding: 0.875rem 1.25rem;
            font-size: 1.2rem;
        }
        
        #sidebar-wrapper .list-group {
            width: 250px;
        }
        
        #page-content-wrapper {
            min-width: 0;
            width: 100%;
            margin-left: 250px;
            transition: margin 0.25s ease-out;
            padding-bottom: 60px; /* Space for footer */
        }
        
        #wrapper.toggled #sidebar-wrapper {
            margin-left: 0;
        }
        
        #wrapper.toggled #page-content-wrapper {
            margin-left: 0;
            padding-left: 0;
        }
        
        .sidebar-nav {
            padding-left: 0;
            list-style: none;
        }
        
        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 0.75rem 1.25rem;
            text-decoration: none;
            display: block;
        }
        
        .sidebar-nav .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-nav .nav-link.active {
            color: #fff;
            background-color: #0d6efd;
        }
        
        .sidebar-nav .nav-link i {
            margin-right: 0.5rem;
        }
        
        .dashboard-footer {
            position: fixed;
            bottom: 0;
            left: 250px; /* Align with content area */
            right: 0;
            height: 60px;
            line-height: 60px;
            background-color: #0d6efd; /* Consistent with primary color */
            color: white;
            text-align: center;
            z-index: 1000;
            transition: left 0.25s ease-out;
        }
        
        #wrapper.toggled .dashboard-footer {
            left: 0;
        }
        
        @media (min-width: 768px) {
            #sidebar-wrapper {
                margin-left: 0;
            }
            
            #page-content-wrapper {
                min-width: 0;
                margin-left: 250px;
            }
            
            #wrapper.toggled #sidebar-wrapper {
                margin-left: -250px;
            }
            
            #wrapper.toggled #page-content-wrapper {
                margin-left: 0;
            }
        }
        
        @media (max-width: 767.98px) {
            .dashboard-footer {
                left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading text-white">
                <a href="{{ route('dashboard.index') }}" class="text-decoration-none text-white">
                    <i class="fas fa-child"></i> Sispak Risiko Stunting
                </a>
            </div>
            <div class="list-group list-group-flush">
                <ul class="sidebar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}" href="{{ route('dashboard.index') }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard.faktor-risiko.*') ? 'active' : '' }}" href="{{ route('dashboard.faktor-risiko.index') }}">
                            <i class="fas fa-list"></i> Faktor Risiko
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard.risiko-stunting.*') ? 'active' : '' }}" href="{{ route('dashboard.risiko-stunting.index') }}">
                            <i class="fas fa-exclamation-triangle"></i> Risiko Stunting
                        </a>
                    </li>
                </ul>
                
                <hr class="w-100 text-white mt-auto">
                
                <ul class="sidebar-nav mt-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h2 class="mb-0">@yield('header')</h2>
                        <div>
                            @yield('actions')
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid py-4">
                @include('dashboard._alerts')
                @yield('content')
            </div>
        </div>
        
        <!-- Dashboard Footer -->
        <footer class="dashboard-footer">
            <div class="container-fluid">
                <p class="mb-0">&copy; {{ date('Y') }} Sispak Risiko Stunting. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const wrapper = document.getElementById('wrapper');
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    wrapper.classList.toggle('toggled');
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>