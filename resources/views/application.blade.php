<!DOCTYPE html>
<html lang="en" data-menu-color="light">

<head>
    <meta charset="utf-8"/>
    <title>{{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="UFIC Sunday School Attendance System" name="author"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user" content="{{ json_encode($user) }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon_0.png') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Theme Styles -->
    <script src="{{ asset('assets/js/hyper-config.js') }}"></script>
    <link href="{{ asset('assets/css/app-saas.min.css') }}" rel="stylesheet" type="text/css" id="app-style"/>
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css"/>

    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #f8f9fc;
            --accent-color: #2e59d9;
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 80px;
            --transition-speed: 0.3s;
        }

        /* Modern sidebar styling */
        .leftside-menu {
            background: linear-gradient(135deg, #2c3e50 0%, #1a1a2e 100%);
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            transition: width var(--transition-speed);
        }

        .side-nav {
            padding: 15px 0;
        }

        .side-nav-item {
            margin: 5px 0;
        }

        .side-nav-link {
            color: rgba(255,255,255,0.8) !important;
            border-radius: 8px;
            margin: 0 10px;
            padding: 12px 15px !important;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .side-nav-link:hover {
            background: rgb(0, 94, 145) !important;
            color: white !important;
            transform: translateX(5px);
        }

        .side-nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        .side-nav-link.router-link-exact-active {
            background: var(--primary-color) !important;
            color: white !important;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3);
        }

        .side-nav-title {
            color: rgba(255,255,255,0.5) !important;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 15px 20px 5px !important;
        }

        /* Topbar styling */
        .topbar {
            background: white;
            box-shadow: 0 1px 15px rgba(0,0,0,0.04);
            height: 70px;
        }

        .logo-topbar img {
            height: 40px;
        }

        /* User dropdown */
        .nav-user {
            display: flex;
            align-items: center;
        }

        .account-user-avatar {
            margin-right: 10px;
        }

        /* Content area */
        .content-page {
            background-color: #f8f9fc;
            min-height: calc(100vh - 70px);
        }

        /* Modern animations */
        .slide-in-left-enter-active,
        .slide-in-left-leave-active {
            transition: all 0.4s ease;
        }

        .slide-in-left-enter-from,
        .slide-in-left-leave-to {
            opacity: 0;
            transform: translateX(30px);
        }


        /* Responsive adjustments */
        @media (max-width: 992px) {
            .leftside-menu {
                width: var(--sidebar-collapsed-width);
            }

            .side-nav-link span {
                display: none;
            }

            .side-nav-link i {
                margin-right: 0;
                font-size: 1.3rem;
            }

            .side-nav-title {
                display: none;
            }
        }

        /* Mobile menu styles */
        .mobile-menu {
            background: white;
            position: fixed;
            top: 70px;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
            display: none;
        }

        .mobile-menu.show {
            display: block;
        }

        .mobile-menu .nav-item {
            border-bottom: 1px solid #eee;
        }

        .mobile-menu .nav-link {
            padding: 15px 20px;
            color: #333;
            display: flex;
            align-items: center;
        }

        .mobile-menu .nav-link i {
            width: 24px;
            text-align: center;
        }

        /* Hide desktop sidebar on mobile */
        @media (max-width: 768px) {
            .leftside-menu {
                display: none;
            }

            .content-page {
                margin-left: 0 !important;
            }
        }
    </style>

    <!-- App Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
<!-- Begin page -->
<div id="app" class="wrapper">
    <div class="navbar-custom">
        <div class="topbar container-fluid">
            <div class="d-flex align-items-center gap-lg-2 gap-1">
                <!-- Logo -->
                <div class="logo-topbar">
                    <a href="/" class="logo-light">
                        <span class="logo-lg">
                            <img src="{{ asset('/images/ufic.png') }}" alt="logo">
                        </span>
                        <span class="logo-sm">
                            <img src="{{ asset('/images/ufic.png') }}" alt="small logo">
                        </span>
                    </a>
                </div>

                <button @click.prevent="openSideMenu" class="button-toggle-menu">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="font-weight-bolder fs-4 text-primary">{{ config('app.name') }}</div>

                <!-- Mobile menu toggle -->
                <button class="navbar-toggle d-lg-none" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content" aria-expanded="false" aria-controls="topnav-menu-content">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </button>
            </div>

            <ul class="topbar-menu d-flex align-items-center gap-3">
                <li class="dropdown">
                    <a class="nav-link dropdown-toggle arrow-none nav-user px-2" data-bs-toggle="dropdown" href="#"
                       role="button" aria-haspopup="false" aria-expanded="false">
                        <span class="account-user-avatar">
                            <img src="{{ asset('images/hiclipart.com.png') }}" alt="user-image" width="32"
                                 class="rounded-circle">
                        </span>
                        <span class="d-lg-flex flex-column gap-1 d-none">
                            <h5 class="my-0">{{ \Illuminate\Support\Str::limit(auth()->user()->name .' '. auth()->user()->last_name, 20 , '...') }}</h5>
                            <h6 class="my-0 fw-normal text-muted">{{ \Illuminate\Support\Str::limit( auth()->user()->email, 10 , '...') }}</h6>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated profile-dropdown">
                        <router-link to="/profile" class="dropdown-item">
                            <i class="fas fa-user-cog me-2"></i>
                            <span>Profile Settings</span>
                        </router-link>

                        <div class="dropdown-divider"></div>

                        <!-- Logout Link using plain JS -->
                        <a href="#" class="dropdown-item text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            <span>Logout</span>
                        </a>
                    </div>

                    <!-- Hidden logout form -->
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>

                </li>
            </ul>
        </div>
    </div>

    <div class="leftside-menu">
        <!-- Logo -->
        <a href="/" class="logo logo-light">
            <span class="logo-lg">
                <img src="{{ asset('/images/ufic.png') }}" alt="logo">
            </span>
            <span class="logo-sm">
                <img src="{{ asset('/images/ufic.png') }}" alt="small logo">
            </span>
        </a>

        <!-- Sidebar controls -->
        <div class="button-sm-hover" data-bs-toggle="tooltip" data-bs-placement="right" title="Show Full Sidebar">
            <i class="fas fa-circle-chevron-right"></i>
        </div>
        <div @click.prevent="closeSideMenu" class="button-close-fullsidebar">
            <i class="fas fa-times"></i>
        </div>

        <!-- Sidebar content -->
        <div class="h-100" id="leftside-menu-container" data-simplebar>
            <ul class="side-nav">
                <li class="side-nav-title">Navigation</li>

                <li class="side-nav-item">
                    <router-link to="/" class="side-nav-link" active-class="router-link-exact-active">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </router-link>
                </li>

                <li class="side-nav-item">
                    <router-link to="/users" class="side-nav-link" active-class="router-link-exact-active">
                        <i class="fas fa-users"></i>
                        <span>Teachers</span>
                    </router-link>
                </li>

                <li class="side-nav-item">
                    <router-link to="/students" class="side-nav-link" active-class="router-link-exact-active">
                        <i class="fas fa-child"></i>
                        <span>Child</span>
                    </router-link>
                </li>

                <li class="side-nav-item">
                    <router-link to="/guardian" class="side-nav-link" active-class="router-link-exact-active">
                        <i class="fas fa-user-shield"></i>
                        <span>Guardians</span>
                    </router-link>
                </li>

                <li class="side-nav-item">
                    <router-link to="/classes" class="side-nav-link" active-class="router-link-exact-active">
                        <i class="fas fa-chalkboard"></i>
                        <span>Classes</span>
                    </router-link>
                </li>

                <li class="side-nav-item">
                    <router-link to="/attendance" class="side-nav-link" active-class="router-link-exact-active">
                        <i class="fas fa-clipboard-check"></i>
                        <span>Attendance</span>
                    </router-link>
                </li>

                <li class="side-nav-title side-nav-item mt-3">Reports</li>
                <li class="side-nav-item">
                    <router-link to="/reports" class="side-nav-link" active-class="router-link-exact-active">
                        <i class="fas fa-chart-bar"></i>
                        <span>Analytics</span>
                    </router-link>
                </li>

                <li class="side-nav-item">
                    <router-link to="/reports/attendance" class="side-nav-link" active-class="router-link-exact-active">
                        <i class="fas fa-chart-pie"></i>
                        <span>Attendance Reports</span>
                    </router-link>
                </li>

            </ul>
            <div class="clearfix"></div>
        </div>
    </div>

    <div class="content-page py-3">
        <div class="content">
            <router-view v-slot="{ Component, route }">
                <transition name="slide-in-left">
                    <component :is="Component" :key="route.path" />
                </transition>
            </router-view>
        </div>

        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        {{ now()->format('Y') }} © {{ config('app.name') }} - KCTechSolutions Ltd
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="text-muted">v1.0.0</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

<script src="{{ asset('assets/js/vendor.min.js') }}"></script>
<script src="{{ asset('assets/js/app.min.js') }}"></script>

</body>
</html>
