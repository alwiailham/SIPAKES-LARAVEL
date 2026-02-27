<nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNavbar">
    <div class="container">
        <!-- Logo/Brand dengan Animasi -->
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <div class="logo-animation me-2">
                <div class="logo-circle">
                    <i class="fas fa-archway"></i>
                </div>
                <div class="logo-ring"></div>
                <div class="logo-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <div>
                <span class="fw-bold fs-4">SIPAKES</span>
                <small class="d-block text-muted logo-subtitle" style="line-height: 1; font-size: 0.8rem;">Susukan</small>
            </div>
        </a>
        
        <!-- Mobile Toggle Button dengan Animasi -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic" 
                aria-controls="navbarPublic" aria-expanded="false" aria-label="Toggle navigation" id="navbarToggler">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navbar Menu dengan Efek Hover -->
        <div class="collapse navbar-collapse" id="navbarPublic">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-3 mx-1 fw-medium {{ request()->routeIs('branda') ? 'active' : '' }}" 
                       href="{{ route('branda') }}">
                        <i class="fas fa-home me-2"></i>
                        <span class="nav-text">Beranda</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 mx-1 fw-medium {{ request()->routeIs('profile-desa') ? 'active' : '' }}" 
                       href="{{ route('profile-desa') }}">
                        <i class="fas fa-info-circle me-2"></i>
                        <span class="nav-text">Profil Kelurahan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 mx-1 fw-medium {{ request()->routeIs('umkm') ? 'active' : '' }}" 
                       href="{{ route('umkm') }}">
                        <i class="fas fa-store me-2"></i>
                        <span class="nav-text">UMKM</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 mx-1 fw-medium {{ request()->routeIs('wisata') ? 'active' : '' }}" 
                       href="{{ route('wisata') }}">
                        <i class="fas fa-mountain me-2"></i>
                        <span class="nav-text">Wisata</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 mx-1 fw-medium {{ request()->routeIs('berita.public') ? 'active' : '' }}"
                       href="{{ route('berita.public') }}">
                        <i class="fas fa-newspaper me-2"></i>
                        <span class="nav-text">Berita & Kegiatan</span>
                    </a>    
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 mx-1 fw-medium {{ request()->routeIs('kontak') ? 'active' : '' }}" 
                       href="{{ route('kontak') }}">
                        <i class="fas fa-address-book me-2"></i>
                        <span class="nav-text">Kontak</span>
                    </a>
                </li>
            </ul>

            <!-- Login Admin dengan Badge -->
            <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
                <a href="{{ route('login') }}" class="btn-login">
                    <span class="login-icon">
                        <i class="fas fa-sign-in-alt"></i>
                        <span class="login-badge">Admin</span>
                    </span>
                    <span class="login-text">Login Admin</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Progress Indicator -->
    <div class="nav-progress"></div>
</nav>

<style>
    /* Variables */
    :root {
        --primary: #3498db;
        --primary-dark: #2980b9;
        --secondary: #2c3e50;
        --accent: #e74c3c;
        --light: #f8f9fa;
        --dark: #212529;
        --gradient-primary: linear-gradient(135deg, #3498db, #2980b9);
        --gradient-red: linear-gradient(135deg, #e74c3c, #c0392b);
        --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
        --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.12);
        --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.16);
        --transition: all 0.3s ease;
    }

    /* Navbar Enhanced Styles */
    .navbar {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        padding: 15px 0;
        z-index: 1030;
    }
    
    .navbar-scrolled {
        padding: 10px 0;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: var(--shadow-lg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
    }
    
    /* Logo Animation */
    .logo-animation {
        position: relative;
        width: 50px;
        height: 50px;
    }
    
    .logo-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        position: relative;
        z-index: 2;
        transition: var(--transition);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }
    
    .logo-ring {
        position: absolute;
        top: -5px;
        left: -5px;
        right: -5px;
        bottom: -5px;
        border: 2px solid var(--primary);
        border-radius: 50%;
        opacity: 0.5;
        animation: pulse-ring 2s infinite;
    }
    
    @keyframes pulse-ring {
        0% {
            transform: scale(0.95);
            opacity: 0.5;
        }
        50% {
            transform: scale(1.1);
            opacity: 0.2;
        }
        100% {
            transform: scale(0.95);
            opacity: 0.5;
        }
    }
    
    .logo-dots span {
        position: absolute;
        width: 6px;
        height: 6px;
        background: var(--accent);
        border-radius: 50%;
        animation: rotate-dots 8s linear infinite;
    }
    
    .logo-dots span:nth-child(1) {
        top: 0;
        left: 50%;
        transform: translateX(-50%);
    }
    
    .logo-dots span:nth-child(2) {
        top: 50%;
        right: 0;
        transform: translateY(-50%);
        animation-delay: 2s;
    }
    
    .logo-dots span:nth-child(3) {
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        animation-delay: 4s;
    }
    
    @keyframes rotate-dots {
        0% {
            transform: rotate(0deg) translate(25px) rotate(0deg);
        }
        100% {
            transform: rotate(360deg) translate(25px) rotate(-360deg);
        }
    }
    
    .navbar-brand:hover .logo-circle {
        transform: rotate(15deg) scale(1.1);
    }
    
    .logo-subtitle {
        position: relative;
        overflow: hidden;
    }
    
    .logo-subtitle::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 1px;
        background: var(--gradient-primary);
        transition: width 0.3s ease;
    }
    
    .navbar-brand:hover .logo-subtitle::after {
        width: 100%;
    }
    
    /* Navbar Toggler */
    .navbar-toggler {
        border: none;
        padding: 8px;
        background: rgba(52, 152, 219, 0.1);
        border-radius: 8px;
        transition: var(--transition);
    }
    
    .navbar-toggler:hover {
        background: rgba(52, 152, 219, 0.2);
        transform: rotate(90deg);
    }
    
    .navbar-toggler:focus {
        box-shadow: none;
        outline: none;
    }
    
    /* Nav Items */
    .nav-item {
        position: relative;
    }
    
    .nav-link {
        position: relative;
        padding: 12px 20px !important;
        margin: 0 5px;
        border-radius: 10px;
        transition: var(--transition);
        color: var(--dark);
    }
    
    .nav-link:hover {
        background: rgba(52, 152, 219, 0.08);
        transform: translateY(-2px);
    }
    
    .nav-link.active {
        background: rgba(52, 152, 219, 0.12);
        color: var(--primary);
        font-weight: 600;
    }
    
    .nav-link.active i {
        color: var(--primary);
    }
    
    .nav-link i {
        transition: var(--transition);
    }
    
    .nav-link:hover i {
        transform: scale(1.1);
    }
    
    /* Tooltip */
    .nav-link {
        position: relative;
    }
    
    .nav-link::before {
        content: attr(title);
        position: absolute;
        top: -40px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--dark);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition);
        z-index: 1000;
        pointer-events: none;
    }
    
    .nav-link:hover::before {
        opacity: 1;
        visibility: visible;
        top: -30px;
    }
    
    /* Login Button */
    .btn-login {
        display: inline-flex;
        align-items: center;
        padding: 10px 24px;
        background: transparent;
        border: 2px solid var(--primary);
        border-radius: 50px;
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        gap: 10px;
    }
    
    .login-icon {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .login-badge {
        position: absolute;
        top: -8px;
        right: -12px;
        background: var(--gradient-red);
        color: white;
        font-size: 0.6rem;
        padding: 2px 6px;
        border-radius: 10px;
        font-weight: 600;
        animation: badge-pulse 2s infinite;
    }
    
    @keyframes badge-pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    
    .btn-login:hover {
        background: var(--gradient-primary);
        color: white;
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(52, 152, 219, 0.3);
    }
    
    .btn-login:active {
        transform: translateY(0);
    }
    
    .btn-login:hover .login-badge {
        animation: none;
        transform: scale(1.1);
    }
    
    /* Progress Indicator */
    .nav-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, #3498db, #e74c3c, #f39c12);
        transition: width 0.1s linear;
        z-index: 1031;
    }
    
    /* Mobile Menu Animation */
    @media (max-width: 991.98px) {
        .navbar-collapse {
            position: fixed;
            top: 80px;
            left: 0;
            width: 100%;
            background: white;
            padding: 20px;
            box-shadow: var(--shadow-lg);
            border-radius: 0 0 20px 20px;
            max-height: calc(100vh - 80px);
            overflow-y: auto;
            transition: var(--transition);
        }
        
        .navbar-collapse.collapsing {
            transform: translateY(-100%);
        }
        
        .navbar-collapse.show {
            transform: translateY(0);
        }
        
        .nav-item {
            margin: 5px 0;
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.3s ease;
        }
        
        .navbar-collapse.show .nav-item {
            opacity: 1;
            transform: translateX(0);
        }
        
        /* Stagger animation for mobile menu items */
        .navbar-collapse.show .nav-item:nth-child(1) { transition-delay: 0.1s; }
        .navbar-collapse.show .nav-item:nth-child(2) { transition-delay: 0.2s; }
        .navbar-collapse.show .nav-item:nth-child(3) { transition-delay: 0.3s; }
        .navbar-collapse.show .nav-item:nth-child(4) { transition-delay: 0.4s; }
        .navbar-collapse.show .nav-item:nth-child(5) { transition-delay: 0.5s; }
        .navbar-collapse.show .nav-item:nth-child(6) { transition-delay: 0.6s; }
        
        .btn-login {
            margin-top: 20px;
            width: 100%;
            justify-content: center;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease 0.7s;
        }
        
        .navbar-collapse.show .btn-login {
            opacity: 1;
            transform: translateY(0);
        }
        
        .nav-link::before {
            display: none; /* Hide tooltips on mobile */
        }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .navbar {
            padding: 12px 0;
        }
        
        .logo-animation {
            width: 40px;
            height: 40px;
        }
        
        .logo-circle {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
        
        .navbar-brand .fs-4 {
            font-size: 1.3rem !important;
        }
    }
    
    @media (max-width: 576px) {
        .login-text {
            display: none;
        }
        
        .btn-login {
            padding: 10px;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            justify-content: center;
        }
        
        .login-icon {
            margin-right: 0;
        }
        
        .login-badge {
            top: -5px;
            right: -5px;
        }
    }
    
    /* Prevent body scroll when mobile menu is open */
    body.menu-open {
        overflow: hidden;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.getElementById('mainNavbar');
        const navProgress = document.querySelector('.nav-progress');
        const navToggler = document.getElementById('navbarToggler');
        const navbarCollapse = document.getElementById('navbarPublic');
        const navLinks = document.querySelectorAll('.nav-link');
        
        // Set tooltip titles
        navLinks.forEach(link => {
            const text = link.querySelector('.nav-text')?.textContent || '';
            if (text) {
                link.setAttribute('title', text);
            }
        });
        
        // Scroll effects
        function handleScroll() {
            // Navbar scroll effect
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
            
            // Progress indicator
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;
            
            if (navProgress) {
                navProgress.style.width = scrollPercent + '%';
            }
        }
        
        window.addEventListener('scroll', handleScroll);
        
        // Handle mobile menu open/close
        if (navToggler && navbarCollapse) {
            // Handle menu open
            navToggler.addEventListener('click', function() {
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                
                if (!isExpanded) {
                    // Menu will open
                    document.body.classList.add('menu-open');
                    
                    // Add backdrop if needed
                    if (!document.querySelector('.nav-backdrop')) {
                        const backdrop = document.createElement('div');
                        backdrop.className = 'nav-backdrop';
                        backdrop.style.cssText = `
                            position: fixed;
                            top: 0;
                            left: 0;
                            width: 100%;
                            height: 100%;
                            background: rgba(0,0,0,0.5);
                            backdrop-filter: blur(5px);
                            z-index: 1029;
                            opacity: 0;
                            transition: opacity 0.3s ease;
                        `;
                        document.body.appendChild(backdrop);
                        
                        // Trigger reflow
                        backdrop.offsetHeight;
                        backdrop.style.opacity = '1';
                        
                        // Close menu when clicking backdrop
                        backdrop.addEventListener('click', function() {
                            const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                            if (bsCollapse) {
                                bsCollapse.hide();
                            }
                        });
                    }
                }
            });
            
            // Handle menu close
            navbarCollapse.addEventListener('hidden.bs.collapse', function() {
                document.body.classList.remove('menu-open');
                const backdrop = document.querySelector('.nav-backdrop');
                if (backdrop) {
                    backdrop.style.opacity = '0';
                    setTimeout(() => backdrop.remove(), 300);
                }
            });
        }
        
        // Close menu when clicking a nav link on mobile
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (window.innerWidth < 992) {
                    const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                    if (bsCollapse) {
                        bsCollapse.hide();
                    }
                }
            });
        });
        
        // Logo hover animation
        const logoBrand = document.querySelector('.navbar-brand');
        if (logoBrand) {
            logoBrand.addEventListener('mouseenter', function() {
                const logoCircle = this.querySelector('.logo-circle');
                if (logoCircle) {
                    logoCircle.style.transform = 'rotate(15deg) scale(1.1)';
                }
            });
            
            logoBrand.addEventListener('mouseleave', function() {
                const logoCircle = this.querySelector('.logo-circle');
                if (logoCircle) {
                    logoCircle.style.transform = 'rotate(0deg) scale(1)';
                }
            });
        }
        
        // Login button hover animation
        const loginBtn = document.querySelector('.btn-login');
        if (loginBtn) {
            loginBtn.addEventListener('mouseenter', function() {
                const badge = this.querySelector('.login-badge');
                if (badge) {
                    badge.style.transform = 'scale(1.1)';
                }
            });
            
            loginBtn.addEventListener('mouseleave', function() {
                const badge = this.querySelector('.login-badge');
                if (badge) {
                    badge.style.transform = 'scale(1)';
                }
            });
        }
        
        // Clean up on page unload
        window.addEventListener('beforeunload', function() {
            document.body.classList.remove('menu-open');
            const backdrop = document.querySelector('.nav-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
        });
    });
</script>