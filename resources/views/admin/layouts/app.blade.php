<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIPAKES SUSUKAN')</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Core Style -->
    @include('admin.layouts.style')
    @stack('styles')
</head>

<body>
    <!-- 🔹 GLOBAL LOADING -->
    <div id="globalLoading" class="global-loading">
        <div class="loading-content">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Memuat...</p>
        </div>
    </div>

    <!-- 🔹 MOBILE NAVBAR TOGGLE -->
    <nav class="mobile-navbar d-lg-none">
        <div class="container-fluid">
            <button class="sidebar-toggle-btn btn btn-light border" id="mobileSidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="navbar-brand">
                <i class="fas fa-landmark me-2 text-primary"></i>
                <span class="brand-text">SIPAKES</span>
            </div>
            <button class="user-toggle-btn btn btn-light border" data-bs-toggle="dropdown">
                <i class="fas fa-user"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="#" onclick="logout()">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- 🔹 MOBILE OVERLAY -->
    <div class="sidebar-overlay d-lg-none" id="sidebarOverlay"></div>

    <div class="app-container">

        <!-- ================= SIDEBAR ================= -->
        @include('admin.layouts.navbar')
        <!-- ========================================== -->

        <!-- ================= MAIN CONTENT ================= -->
        <div class="main-content">

            <!-- ===== TOP NAVBAR (DESKTOP) ===== -->
            <nav class="top-navbar navbar navbar-expand-lg navbar-light bg-white shadow-sm d-none d-lg-flex">
                <div class="container-fluid">

                    <!-- Sidebar Toggle -->
                    <button class="sidebar-toggle-btn btn btn-light border" id="desktopSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="ms-3">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="#"><i class="fas fa-home"></i></a>
                            </li>
                            <li class="breadcrumb-item active">
                                @yield('page-title')
                            </li>
                        </ol>
                    </nav>

                    <!-- User Menu -->
                    <div class="navbar-nav ms-auto align-items-center">
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <span id="topbarUserName">User</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="#" onclick="logout()">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Logout
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </nav>
            <!-- ===== END TOP NAVBAR ===== -->

            <!-- ===== CONTENT AREA ===== -->
            <main class="content-area">
                <div class="container-fluid py-3 py-lg-4">

                    <!-- Page Header -->
                    <div class="page-header mb-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                            <div>
                                <h1 class="page-title mb-1">@yield('page-title')</h1>
                                <p class="page-subtitle text-muted mb-0">
                                    @yield('page-subtitle', 'Sistem Informasi Desa Susukan')
                                </p>
                            </div>

                            <div class="page-actions">
                                @yield('page-actions')
                            </div>
                        </div>
                    </div>

                    <!-- Page Content -->
                    <div class="content-wrapper">
                        @yield('content')
                    </div>

                </div>
            </main>
            <!-- ===== END CONTENT AREA ===== -->

            <!-- ===== FOOTER ===== -->
            <footer class="app-footer border-top">
                <div class="container-fluid py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <span class="footer-text">
                                &copy; {{ date('Y') }} SIPAKES Susukan v1.0.0
                            </span>
                        </div>
                        <div class="col-md-6 text-md-end text-start">
                            <span class="footer-text">
                                Dikembangkan dengan
                                <i class="fas fa-heart text-danger"></i>
                                untuk Desa Susukan
                            </span>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- ===== END FOOTER ===== -->

        </div>
        <!-- ================= END MAIN CONTENT ================= -->

    </div>

    <!-- 🔹 SCRIPTS -->
    @include('admin.layouts.script')
    
    <script>
    /* ===============================
       🔐 GLOBAL AUTH GUARD (WAJIB)
       =============================== */
    (function () {
        const token = localStorage.getItem('token');
        const isLoginPage = window.location.pathname === '/login';

        if (!token && !isLoginPage) {
            window.location.replace('/login');
        }
    })();

    /* ===============================
       MAIN SCRIPT
       =============================== */
    document.addEventListener('DOMContentLoaded', function() {
        const appContainer   = document.querySelector('.app-container');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const mobileToggle   = document.getElementById('mobileSidebarToggle');
        const desktopToggle  = document.getElementById('desktopSidebarToggle');

        /* MOBILE SIDEBAR */
        if (mobileToggle) {
            mobileToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                appContainer.classList.add('sidebar-open');
                document.body.style.overflow = 'hidden';
            });
        }

        /* DESKTOP SIDEBAR */
        if (desktopToggle) {
            desktopToggle.addEventListener('click', function() {
                appContainer.classList.toggle('sidebar-collapsed');
                updateToggleIcon();
                saveSidebarState();
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeMobileSidebar);
        }

        document.addEventListener('click', function(e) {
            if (window.innerWidth < 992) {
                const sidebar = document.querySelector('.app-sidebar');
                if (
                    appContainer.classList.contains('sidebar-open') &&
                    sidebar &&
                    !sidebar.contains(e.target) &&
                    !mobileToggle.contains(e.target)
                ) {
                    closeMobileSidebar();
                }
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeMobileSidebar();
        });

        if (window.innerWidth >= 992) {
            const savedState = localStorage.getItem('sidebarCollapsed') === 'true';
            appContainer.classList.toggle('sidebar-collapsed', savedState);
            updateToggleIcon();
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                appContainer.classList.remove('sidebar-open');
                document.body.style.overflow = '';
            } else {
                appContainer.classList.remove('sidebar-collapsed');
                updateToggleIcon();
            }
        });

        loadUserInfo();

        setTimeout(() => {
            const loader = document.getElementById('globalLoading');
            if (loader) loader.style.display = 'none';
        }, 300);
    });

    /* ===============================
       FUNCTIONS
       =============================== */
    function updateToggleIcon() {
        const appContainer = document.querySelector('.app-container');
        document.querySelectorAll('.sidebar-toggle-btn i').forEach(icon => {
            icon.className = appContainer.classList.contains('sidebar-collapsed')
                ? 'fas fa-chevron-right'
                : 'fas fa-bars';
        });
    }

    function saveSidebarState() {
        const appContainer = document.querySelector('.app-container');
        if (window.innerWidth >= 992) {
            localStorage.setItem(
                'sidebarCollapsed',
                appContainer.classList.contains('sidebar-collapsed')
            );
        }
    }

    function closeMobileSidebar() {
        const appContainer = document.querySelector('.app-container');
        appContainer.classList.remove('sidebar-open');
        document.body.style.overflow = '';
    }

    /* ===============================
       👤 LOAD USER (AUTO LOGOUT IF FAIL)
       =============================== */
    function loadUserInfo() {
        const token = localStorage.getItem('token');
        if (!token) {
            window.location.replace('/login');
            return;
        }

        fetch('/api/me', {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            }
        })
        .then(res => {
            if (res.status === 401) throw new Error('Unauthorized');
            return res.json();
        })
        .then(user => {
            document.getElementById('sidebarUserName').textContent = user.name;
            document.getElementById('topbarUserName').textContent = user.name;
            document.getElementById('sidebarUserRole').textContent =
                user.role === 'admin' ? 'Administrator' : 'Ketua RT';
        })
        .catch(() => {
            forceLogout();
        });
    }

    /* ===============================
       🚪 LOGOUT
       =============================== */
    function logout() {
        if (!confirm('Apakah Anda yakin ingin keluar?')) return;

        fetch('/api/logout', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token'),
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).finally(forceLogout);
    }

    /* ===============================
       🔥 FORCE LOGOUT (ANTI BACK)
       =============================== */
    function forceLogout() {
        localStorage.removeItem('token');
        localStorage.removeItem('sidebarCollapsed');
        window.location.replace('/login');
    }

    /* ===============================
       PAGE LOADING EFFECT
       =============================== */
    document.addEventListener('click', function(e) {
        if (e.target.tagName === 'A' && e.target.href && !e.target.href.includes('#')) {
            const loader = document.getElementById('globalLoading');
            if (loader) loader.style.display = 'flex';
        }
    });

    document.addEventListener('submit', function(e) {
        if (e.target.tagName === 'FORM') {
            const loader = document.getElementById('globalLoading');
            if (loader) loader.style.display = 'flex';
        }
    });
    </script>
    
    @stack('scripts')
</body>
</html> 