<!-- File: resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VAWC Reporting System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Chart.js for analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- ApexCharts for advanced analytics -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <style>
        :root {
            --primary-color: #4a154b;
            --primary-dark: #350a36;
            --primary-light: #6d2c70;
            --accent-color: #8e44ad;
            --background-light: #f8f4f9;
            --text-muted: #6c757d;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--background-light);
            color: #333;
            margin: 0;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            box-shadow: 0 2px 10px rgba(74, 21, 75, 0.2);
        }

        .navbar-brand, .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
        }

        .navbar-nav .nav-link:hover {
            color: #f8f9fa !important;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
        }

        .layout-wrapper {
            display: flex;
            min-height: calc(100vh - 76px); /* full height minus navbar */
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, var(--primary-color), var(--primary-dark));
            border-radius: 0 15px 15px 0;
            box-shadow: 5px 0 15px rgba(74, 21, 75, 0.1);
            padding-top: 20px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            margin: 5px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .main-content {
            flex-grow: 1;
            background-color: white;
            border-radius: 15px 0 0 15px;
            padding: 30px;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            border-radius: 15px 15px 0 0 !important;
            border-bottom: none;
            font-weight: 600;
        }

        /* Profile Picture Styles */
        .profile-picture {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .profile-picture-lg {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center;
            border: 4px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .profile-picture-md {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center;
            border: 3px solid white;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        .profile-picture-sm {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .profile-initials {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .profile-initials-lg {
            width: 150px;
            height: 150px;
            font-size: 48px;
        }

        .profile-initials-md {
            width: 80px;
            height: 80px;
            font-size: 28px;
        }

        .profile-initials-sm {
            width: 45px;
            height: 45px;
            font-size: 16px;
        }

        /* Analytics specific styles */
        .analytics-card {
            border-left: 4px solid var(--primary-color);
        }

        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .metric-card {
            text-align: center;
            padding: 20px;
            border-radius: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            margin-bottom: 20px;
        }

        .metric-value {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0;
        }

        .metric-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .trend-indicator {
            font-size: 0.8rem;
            padding: 2px 8px;
            border-radius: 12px;
            margin-left: 5px;
        }

        .trend-up {
            background-color: #28a745;
        }

        .trend-down {
            background-color: #dc3545;
        }

        /* Profile dropdown specific styles */
        .dropdown-menu {
            border: 1px solid rgba(0,0,0,.15);
            border-radius: 0.375rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #4a154b;
        }

        .dropdown-toggle::after {
            margin-left: 0.5rem;
        }

        .user-info-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .layout-wrapper {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                border-radius: 0;
            }
            .main-content {
                border-radius: 0;
            }
            
            .chart-container {
                height: 250px;
            }
            
            .metric-value {
                font-size: 2rem;
            }

            .navbar-nav {
                text-align: center;
            }

            .profile-picture {
                width: 30px;
                height: 30px;
            }

            .user-info-dropdown {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white" href="{{ auth()->check() ? route('dashboard') : route('welcome') }}">
                <i class="fas fa-shield-alt me-2"></i>VAWC Reporting System
            </a>
            
            <div class="d-flex align-items-center order-lg-3 ms-auto">
                @auth
                <!-- Notifications -->
                <div class="nav-item dropdown me-2">
                    <a class="nav-link dropdown-toggle position-relative text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell text-white"></i>
                        <span class="notification-badge" id="notificationBadge" style="display: none;"></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">Notifications</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('notifications.index') }}">View All</a></li>
                    </ul>
                </div>

                <!-- User Profile -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-info-dropdown">
                            @if(auth()->user()->profile_picture)
                                <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                    alt="{{ auth()->user()->full_name }}" 
                                    class="profile-picture">
                            @else
                                <div class="profile-initials">
                                    {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="d-none d-md-inline ms-2 text-white">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-header text-center">
                            @if(auth()->user()->profile_picture)
                                <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                    alt="{{ auth()->user()->full_name }}" 
                                    class="profile-picture-md mb-2">
                            @else
                                <div class="profile-initials profile-initials-md mb-2 mx-auto">
                                    {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="fw-bold">{{ auth()->user()->full_name }}</div>
                            <small class="text-muted">{{ auth()->user()->email }}</small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.show') }}">
                                <i class="fas fa-user me-2"></i>My Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-edit me-2"></i>Edit Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('change-password') }}">
                                <i class="fas fa-lock me-2"></i>Change Password
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                                @csrf
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </form>
                        </li>
                    </ul>
                </div>
                @endauth
                
                @guest
                <div class="nav-item">
                    <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
                </div>
                <div class="nav-item">
                    <a class="nav-link text-white" href="{{ route('register') }}">Register</a>
                </div>
                @endguest
            </div>

            <!-- Mobile menu button -->
            <button class="navbar-toggler order-lg-2 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <!-- Wrapper: Sidebar + Main -->
    <div class="layout-wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <ul class="nav flex-column">
                @auth
                @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                            <i class="fas fa-users me-2"></i>User Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.incidents*') ? 'active' : '' }}" href="{{ route('admin.incidents') }}">
                            <i class="fas fa-exclamation-triangle me-2"></i>All Incidents
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.activity-logs*') ? 'active' : '' }}" href="{{ route('admin.activity-logs') }}">
                            <i class="fas fa-clipboard-list me-2"></i>Activity Logs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                            <i class="fas fa-chart-line me-2"></i>Analytics & Reports
                        </a>
                    </li>
                @elseif(auth()->user()->isBarangayOfficial())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('official.dashboard') ? 'active' : '' }}" href="{{ route('official.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('incidents.*') ? 'active' : '' }}" href="{{ route('incidents.index') }}">
                            <i class="fas fa-file-alt me-2"></i>Incident Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('official.bpo.*') ? 'active' : '' }}" href="{{ route('official.bpo.index') }}">
                            <i class="fas fa-gavel me-2"></i>BPO Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('official.referrals.*') ? 'active' : '' }}" href="{{ route('official.referrals.index') }}">
                            <i class="fas fa-share-square me-2"></i>Referrals
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('incidents.create') ? 'active' : '' }}" href="{{ route('incidents.create') }}">
                            <i class="fas fa-plus-circle me-2"></i>Report Incident
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('incidents.index') ? 'active' : '' }}" href="{{ route('incidents.index') }}">
                            <i class="fas fa-list me-2"></i>My Reports
                        </a>
                    </li>
                @endif
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
                        <i class="fas fa-bell me-2"></i>Notifications
                    </a>
                </li>
                
                <!-- Profile link in sidebar -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}">
                        <i class="fas fa-user me-2"></i>My Profile
                    </a>
                </li>
                @endauth
            </ul>
        </nav>

        <!-- Main content -->
        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    
    <script>
        // CSRF Token setup for AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Check for unread notifications
        function updateNotificationBadge() {
            $.get('{{ route("notifications.unread-count") }}', function(data) {
                if (data.count > 0) {
                    $('#notificationBadge').text(data.count).show();
                } else {
                    $('#notificationBadge').hide();
                }
            }).fail(function() {
                // Silently fail if route doesn't exist
            });
        }

        // Initialize dropdowns and other components
        $(document).ready(function() {
            // Initialize all dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });

            updateNotificationBadge();
            setInterval(updateNotificationBadge, 30000);

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);

            // Mobile menu close on click
            $('.navbar-nav .nav-link').on('click', function() {
                var navbarCollapse = document.getElementById('navbarNav');
                if (navbarCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getInstance(navbarCollapse).hide();
                }
            });
        });

        // Analytics utility functions
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function getTrendIndicator(current, previous) {
            if (current > previous) {
                return '<span class="trend-indicator trend-up">↑ ' + Math.round(((current - previous) / previous) * 100) + '%</span>';
            } else if (current < previous) {
                return '<span class="trend-indicator trend-down">↓ ' + Math.round(((previous - current) / previous) * 100) + '%</span>';
            }
            return '<span class="trend-indicator">→ 0%</span>';
        }

        // Common chart configurations
        const chartConfigs = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        };
    </script>

    @stack('scripts')
</body>
</html>