@extends('landing.layouts.app')

@section('title', 'Profil Kelurahan - SIPAKES')

@push('styles')
<style>
    /* ========== VARIABLES ========== */
    :root {
        --primary-blue: #3498db;
        --dark-blue: #2980b9;
        --light-blue: #e3f2fd;
        --sky-blue: #87CEEB;
        --dark-bg: #0a0a0a;
        --card-dark: #1a1a1a;
        --text-light: #ffffff;
        --text-muted: #b0b0b0;
        --border-dark: #2d2d2d;
        --success-green: #27ae60;
        --warning-orange: #f39c12;
        --danger-red: #e74c3c;
        
        /* Gradients */
        --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
        --gradient-secondary: linear-gradient(135deg, var(--dark-bg) 0%, #1a1a1a 100%);
        
        /* Shadows */
        --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
        --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.4);
        --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.5);
    }

    /* ========== NAVBAR STYLES ========== */
    .navbar {
        background: #ffffff !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        padding: 0.8rem 0;
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        z-index: 1030;
    }

    .navbar.scrolled {
        padding: 0.5rem 0;
        background: #ffffff !important;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border-bottom: 1px solid rgba(52, 152, 219, 0.2);
    }

    .navbar-brand {
        padding: 0;
        margin: 0;
        color: #333333 !important;
        transition: all 0.3s ease;
    }

    .navbar-brand:hover {
        transform: translateY(-2px);
    }

    .brand-icon {
        width: 45px;
        height: 45px;
        background: var(--gradient-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        transition: all 0.3s ease;
    }

    .navbar-brand:hover .brand-icon {
        transform: rotate(10deg);
        box-shadow: 0 8px 20px rgba(52, 152, 219, 0.4);
    }

    .brand-text {
        line-height: 1.2;
    }

    .brand-text span {
        font-size: 1.3rem;
        color: #333333;
        display: block;
    }

    .brand-text small {
        font-size: 0.7rem;
        color: #666666;
        letter-spacing: 0.5px;
    }

    .navbar-toggler {
        border: none;
        padding: 10px;
        border-radius: 10px;
        background: rgba(52, 152, 219, 0.1);
        transition: all 0.3s ease;
    }

    .navbar-toggler:hover {
        background: rgba(52, 152, 219, 0.2);
        transform: rotate(90deg);
    }

    .navbar-toggler:focus {
        box-shadow: none;
        outline: none;
    }


    .navbar-nav {
        align-items: center;
        gap: 0.2rem;
    }

    .nav-item {
        position: relative;
    }

    .nav-link {
        color: #333333 !important;
        font-weight: 500;
        padding: 0.7rem 1.2rem !important;
        border-radius: 50px;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        white-space: nowrap;
    }

    .nav-link i {
        font-size: 1rem;
        color: #333333;
        transition: all 0.3s ease;
    }

    .nav-link:hover {
        color: var(--primary-blue) !important;
        background: rgba(52, 152, 219, 0.08);
        transform: translateY(-2px);
    }

    .nav-link:hover i {
        color: var(--primary-blue);
        transform: scale(1.1);
    }

    .nav-link.active {
        color: var(--primary-blue) !important;
        background: rgba(52, 152, 219, 0.12);
        font-weight: 600;
    }

    .nav-link.active i {
        color: var(--primary-blue);
    }

    .btn-login {
        background: var(--gradient-primary) !important;
        color: white !important;
        padding: 0.7rem 1.8rem !important;
        border-radius: 50px;
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        position: relative;
        overflow: hidden;
        border: none !important;
    }

    .btn-login i {
        color: white !important;
    }

    .btn-login:hover {
        transform: translateY(-3px) !important;
        box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4);
        background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue)) !important;
    }

    .btn-login:hover i {
        color: white !important;
        transform: scale(1.1);
    }

    .admin-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #e74c3c;
        color: white;
        font-size: 0.6rem;
        padding: 2px 6px;
        border-radius: 20px;
        font-weight: 600;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Mobile Responsive Navbar */
    @media (max-width: 991.98px) {
        .navbar {
            padding: 0.5rem 0;
            background: #ffffff !important;
        }

        .navbar-collapse {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #ffffff !important;
            padding: 1rem;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-height: calc(100vh - 70px);
            overflow-y: auto;
            z-index: 1020;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .navbar-nav {
            padding: 0.5rem 0;
            align-items: stretch;
        }

        .nav-item {
            width: 100%;
            margin: 0.25rem 0;
        }

        .nav-link {
            padding: 0.8rem 1rem !important;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
            color: #333333 !important;
        }

        .nav-link i {
            width: 24px;
            font-size: 1.1rem;
            color: var(--primary-blue);
        }

        .nav-link:hover {
            background: rgba(52, 152, 219, 0.08);
            transform: translateX(5px);
            color: var(--primary-blue) !important;
        }

        .nav-link.active {
            background: rgba(52, 152, 219, 0.12);
            border-left: 3px solid var(--primary-blue);
            color: var(--primary-blue) !important;
        }

        .btn-login {
            margin-top: 0.5rem;
            padding: 0.8rem 1rem !important;
            justify-content: center;
            width: 100%;
        }

        .btn-login i {
            color: white !important;
        }

        .btn-login span:not(.admin-badge) {
            display: inline-block;
            margin-left: 0.5rem;
        }

        .admin-badge {
            top: -8px;
            right: 10px;
        }
    }

    @media (max-width: 576px) {
        .navbar {
            padding: 0.4rem 0;
        }

        .brand-icon {
            width: 35px;
            height: 35px;
            font-size: 1.2rem;
        }

        .brand-text span {
            font-size: 1rem;
            color: #333333;
        }

        .brand-text small {
            font-size: 0.6rem;
            color: #666666;
        }

        .navbar-toggler {
            padding: 8px;
        }

        .navbar-collapse {
            max-height: calc(100vh - 60px);
        }

        .nav-link {
            padding: 0.7rem 0.8rem !important;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 991.98px) and (orientation: landscape) {
        .navbar-collapse {
            max-height: 300px;
        }
    }

    /* ========== GLOBAL STYLES ========== */
    body {
        background-color: var(--dark-bg) !important;
        color: var(--text-light) !important;
        padding-top: 76px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    }

    /* ========== HERO SECTION ========== */
    .hero-section {
        background: linear-gradient(135deg, rgba(10, 10, 10, 0.95), rgba(52, 152, 219, 0.85));
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        padding: 120px 0 80px;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(52, 152, 219, 0.2) 0%, transparent 50%);
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-content h1 {
        color: #ffffff;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .hero-content .lead {
        color: rgba(255, 255, 255, 0.95);
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }

    /* ========== TYPOGRAPHY ========== */
    .section-title {
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 40px;
        font-weight: 700;
        color: #ffffff !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .section-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-blue), var(--sky-blue));
        border-radius: 2px;
    }

    .section-title.center::after {
        left: 50%;
        transform: translateX(-50%);
    }

    /* ========== CARD STYLES ========== */
    .profile-card {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        color: #ffffff;
        height: 100%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .profile-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(52, 152, 219, 0.3);
        border-color: var(--primary-blue);
    }

    .profile-card .card-body {
        background: #1a1a1a;
    }

    .profile-card h5, .profile-card h4, .profile-card h3 {
        color: #ffffff;
    }

    .profile-card .text-muted {
        color: #b0b0b0 !important;
    }

    .stats-card {
        background: linear-gradient(135deg, #1a1a1a, #1e1e1e);
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        color: #ffffff;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
        border-color: var(--primary-blue);
    }

    .stats-card h2, .stats-card h5, .stats-card p {
        color: #ffffff;
    }

    .stats-card .text-muted {
        color: #b0b0b0 !important;
    }

    .visi-card, .misi-card {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        transition: all 0.3s ease;
        height: 100%;
        color: #ffffff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .visi-card:hover, .misi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
        border-color: var(--primary-blue);
    }

    .visi-card .text-muted, .misi-card .text-muted {
        color: #b0b0b0 !important;
    }

    /* ========== IMAGE STYLES ========== */
    .sejarah-image {
        height: 300px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        border-bottom: 1px solid #2d2d2d;
    }

    .profile-card:hover .sejarah-image {
        transform: scale(1.05);
    }

    /* ========== VISI MISI STYLES ========== */
    .visi-quote {
        background: rgba(52, 152, 219, 0.1);
        border-left: 4px solid var(--primary-blue);
        border-radius: 10px;
        color: #e0e0e0;
        backdrop-filter: blur(10px);
        padding: 1.5rem;
    }

    .misi-item {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        transition: all 0.3s ease;
        color: #e0e0e0;
        border: 1px solid #2d2d2d;
        padding: 1rem;
        display: flex;
        align-items: center;
    }

    .misi-item:hover {
        background: rgba(52, 152, 219, 0.15);
        transform: translateX(5px);
        border-color: var(--primary-blue);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.2);
    }

    /* ========== BADGE STYLES ========== */
    .badge-circle {
        background: var(--primary-blue);
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
    }

    .badge.bg-primary {
        background: var(--gradient-primary) !important;
        color: white;
        box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
    }

    /* ========== SEJARAH FOOTER ========== */
    .sejarah-footer {
        background: var(--gradient-primary);
        color: white;
        border: none;
        padding: 15px 20px;
    }

    .sejarah-footer i {
        color: white;
        opacity: 0.9;
    }

    .sejarah-footer strong {
        color: white;
    }

    /* ========== MAP SECTION ========== */
    .map-card {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        overflow: hidden;
        color: #ffffff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .info-list {
        background: transparent;
    }

    .info-list li {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        transition: all 0.3s ease;
        color: #e0e0e0;
        border: 1px solid #2d2d2d;
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 1rem;
    }

    .info-list li:hover {
        background: rgba(52, 152, 219, 0.15);
        border-color: var(--primary-blue);
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.2);
    }

    .info-list li i {
        color: var(--primary-blue);
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
    }

    .info-list li div {
        flex: 1;
    }

    .info-list li strong {
        color: #ffffff;
    }

    .info-list li .text-muted {
        color: #b0b0b0 !important;
    }

    /* ========== BREADCRUMB ========== */
    .breadcrumb {
        background: rgba(26, 26, 26, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 10px;
        padding: 15px 20px;
        border: 1px solid #2d2d2d;
    }

    .breadcrumb-item a {
        color: #e0e0e0 !important;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .breadcrumb-item a:hover {
        color: var(--primary-blue) !important;
    }

    .breadcrumb-item.active {
        color: #b0b0b0 !important;
        display: flex;
        align-items: center;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        color: #666666;
        content: "/";
    }

    /* ========== STATS ICONS ========== */
    .stats-icon {
        width: 60px;
        height: 60px;
        background: rgba(52, 152, 219, 0.15);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        border: 1px solid rgba(52, 152, 219, 0.3);
    }

    .stats-icon i {
        color: var(--primary-blue) !important;
        font-size: 2rem;
    }

    /* ========== TEXT COLORS ========== */
    .text-muted {
        color: #b0b0b0 !important;
    }

    .text-primary {
        color: var(--primary-blue) !important;
    }

    .text-success {
        color: var(--success-green) !important;
    }

    /* ========== BORDER COLORS ========== */
    .border-primary {
        border-color: var(--primary-blue) !important;
    }

    .border-dark {
        border-color: #2d2d2d !important;
    }

    /* ========== BUTTON STYLES ========== */
    .btn-primary {
        background: var(--gradient-primary);
        border: none;
        color: white;
        transition: all 0.3s ease;
        border-radius: 10px;
        padding: 12px 30px;
        font-weight: 500;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue));
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        color: white;
    }

    .btn-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--text-light);
        border-radius: 10px;
        padding: 12px 30px;
        font-weight: 500;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    }

    .btn-light:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.3);
        color: var(--text-light);
        transform: translateY(-2px);
    }

    /* ========== CARD FOOTER ========== */
    .card-footer {
        background: rgba(0, 0, 0, 0.2);
        border-top: 1px solid #2d2d2d;
        color: #b0b0b0;
    }

    /* ========== EMPTY STATE ========== */
    .empty-state {
        background: #1a1a1a;
        border: 2px dashed #2d2d2d;
        border-radius: 15px;
        padding: 3rem;
        text-align: center;
    }

    .empty-state i {
        color: rgba(255, 255, 255, 0.1);
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .empty-state h4, .empty-state p {
        color: #b0b0b0;
    }

    /* ========== ANIMATIONS ========== */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }

    /* ========== SECTION BACKGROUNDS ========== */
    section:not(.hero-section) {
        background: rgba(0, 0, 0, 0.3) !important;
    }

    /* ========== SCROLLBAR ========== */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #0a0a0a;
    }

    ::-webkit-scrollbar-thumb {
        background: var(--primary-blue);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--dark-blue);
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        body {
            padding-top: 70px;
        }
        
        .hero-section {
            padding: 80px 0 60px;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .sejarah-image {
            height: 200px;
        }
        
        .misi-item {
            padding: 15px !important;
        }
        
        .breadcrumb {
            padding: 12px 15px;
        }
        
        .stats-card .display-4 {
            font-size: 32px;
        }
        
        .stats-card h5 {
            font-size: 16px;
        }
    }

    @media (max-width: 576px) {
        .hero-section {
            padding: 60px 0 40px;
        }
        
        .hero-section h1 {
            font-size: 28px;
        }
        
        .hero-section .lead {
            font-size: 16px;
        }
        
        .visi-card h3, .misi-card h3 {
            font-size: 20px;
        }
        
        .visi-quote p {
            font-size: 16px !important;
        }
        
        .btn-lg {
            padding: 10px 20px !important;
            font-size: 16px;
        }
    }

    /* ========== UTILITY CLASSES ========== */
    .opacity-90 {
        opacity: 0.9;
    }

    .bg-dark-light {
        background: #1a1a1a;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container hero-content">
        <div class="row align-items-center fade-in-up">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="mb-4">
                    <span class="badge bg-primary mb-3 px-3 py-2" style="font-size: 14px;">
                        <i class="fas fa-landmark me-2"></i>Informasi Kelurahan
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Profil Kelurahan</h1>
                    <p class="lead mb-4 opacity-90">
                        Mengenal lebih dekat sejarah, visi misi, dan struktur pemerintahan desa kami. 
                        Temukan informasi lengkap tentang perkembangan dan potensi desa.
                    </p>
                </div>
                
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('branda') }}">
                                <i class="fas fa-home me-2"></i> Beranda
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-landmark me-2"></i> Profil Desa
                        </li>
                    </ol>
                </nav>
            </div>
            
            <div class="col-lg-4">
                <div class="profile-card border-0 p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3">
                                <div class="mb-2">
                                    <i class="fas fa-calendar-alt fs-2 text-primary"></i>
                                </div>
                                <h6 class="mb-1">Didirikan</h6>
                                <p class="mb-0 small text-muted">Tahun -</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3">
                                <div class="mb-2">
                                    <i class="fas fa-users fs-2 text-primary"></i>
                                </div>
                                <h6 class="mb-1">Penduduk</h6>
                                <p class="mb-0 small text-muted">9864 Jiwa</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="text-center">
                                <p class="small text-muted mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Data terbaru tahun 2022
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistik Desa -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">
            <i class="fas fa-chart-bar text-primary me-3"></i>Statistik Desa
        </h2>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stats-card text-center h-100 p-4">
                    <div class="stats-icon">
                        <i class="fas fa-user fs-3"></i>
                    </div>
                    <h2 class="display-4 fw-bold mb-2">9,864</h2>
                    <h5 class="mb-2">Jiwa</h5>
                    <p class="text-muted mb-0">Total Penduduk</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stats-card text-center h-100 p-4">
                    <div class="stats-icon">
                        <i class="fas fa-home fs-3"></i>
                    </div>
                    <h2 class="display-4 fw-bold mb-2">3,162</h2>
                    <h5 class="mb-2">KK</h5>
                    <p class="text-muted mb-0">Kepala Keluarga</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stats-card text-center h-100 p-4">
                    <div class="stats-icon">
                        <i class="fas fa-expand-arrows-alt fs-3"></i>
                    </div>
                    <h2 class="display-4 fw-bold mb-2">303.50</h2>
                    <h5 class="mb-2">Hektar</h5>
                    <p class="text-muted mb-0">Luas Wilayah</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah Desa -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center fade-in-up">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="section-title">Profil Kelurahan</h2>
                <p class="mb-4">Kelurahan Susukan merupakan salah satu Kelurahan yang berada di wilayah Kecamatan Ungaran Timur, Kabupaten Semarang, Provinsi Jawa Tengah. Secara geografis, desa ini berada di kawasan strategis yang dekat dengan pusat pemerintahan Kabupaten Semarang di wilayah Ungaran, sehingga memiliki akses yang cukup baik terhadap fasilitas umum, pendidikan, dan layanan kesehatan.</p>
                <p class="mb-4">Seiring berjalannya waktu, desa berkembang pesat menjadi salah satu desa mandiri di wilayah ini dengan berbagai pencapaian di bidang ekonomi, sosial, dan budaya.</p>
                <p class="mb-4">Masyarakat Desa Susukan menjunjung tinggi nilai gotong royong, kebersamaan, serta partisipasi aktif dalam kegiatan kemasyarakatan. Tradisi lokal dan kegiatan keagamaan rutin menjadi bagian dari kehidupan sosial warga.</p>

            </div>
            <div class="col-lg-6">
                <div class="profile-card">
                    <div class="position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1560264280-88b68371db39?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                             class="img-fluid w-100 sejarah-image" alt="Sejarah Desa">
                    </div>
                    <div class="card-footer sejarah-footer">
                        <div class="row">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    <div>
                                        <small class="d-block">Didirikan</small>
                                        <strong>1920</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-users me-2"></i>
                                    <div>
                                        <small class="d-block">Penduduk</small>
                                        <strong>9864 Jiwa</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi & Misi -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">Visi & Misi Desa</h2>
        
        <div class="row fade-in-up">
            <!-- Visi -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="visi-card h-100 p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-bullseye text-white fs-4"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="mb-0">Visi Kelurahan</h3>
                            <small class="text-muted">Tujuan Jangka Panjang</small>
                        </div>
                    </div>
                    <blockquote class="visi-quote p-4">
                        <p class="mb-0 fst-italic fs-5">
                            "Terwujudnya Pelayanan Prima yang Mapan dan Berbakat."
                        </p>
                    </blockquote>
                </div>
            </div>
            
            <!-- Misi -->
            <div class="col-lg-6">
                <div class="misi-card h-100 p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-tasks text-white fs-4"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="mb-0">Misi Desa</h3>
                            <small class="text-muted">Langkah Strategis</small>
                        </div>
                    </div>
                    <div class="list-unstyled">
                        <div class="misi-item p-3 mb-3 d-flex align-items-center">
                            <span class="badge-circle me-3">1</span>
                            <span>Mewujudkan Pelayanan Publik yang Prima</span>
                        </div>
                        <div class="misi-item p-3 mb-3 d-flex align-items-center">
                            <span class="badge-circle me-3">2</span>
                            <span>Meningkatkan Partisipasi Masyarakat dalam Pembangunan.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Peta Lokasi -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">
            <i class="fas fa-map-marker-alt text-primary me-3"></i>Lokasi & Wilayah
        </h2>
        
        <div class="row fade-in-up">
            <div class="col-lg-8 mx-auto">
                <div class="map-card">
                    <!-- Google Maps Embed -->
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3959.100575890483!2d110.4144031!3d-7.1143424!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7088c8dfdc2fef%3A0xebad6e72dc5f425c!2sKantor%20Lurah%20Kelurahan%20Susukan!5e0!3m2!1sid!2sid!4v1771903080564!5m2!1sid!2sid"
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                    
                    <div class="p-4">
                        <div class="row">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <h5 class="mb-3 d-flex align-items-center">
                                    <i class="fas fa-info-circle text-primary me-2"></i>
                                    Informasi Geografis
                                </h5>
                                <ul class="info-list list-unstyled">
                                    <li class="mb-2 p-3">
                                        <i class="fas fa-map-marker-alt text-primary"></i>
                                        <div>
                                            <strong class="d-block">Kecamatan</strong>
                                            <span class="text-muted">Ungaran Timur</span>
                                        </div>
                                    </li>
                                    <li class="mb-2 p-3">
                                        <i class="fas fa-city text-primary"></i>
                                        <div>
                                            <strong class="d-block">Kabupaten</strong>
                                            <span class="text-muted">Semarang</span>
                                        </div>
                                    </li>
                                    <li class="mb-2 p-3">
                                        <i class="fas fa-mountain text-primary"></i>
                                        <div>
                                            <strong class="d-block">Ketinggian</strong>
                                            <span class="text-muted">650 mdpl</span>
                                        </div>
                                    </li>
                                    <li class="p-3">
                                        <i class="fas fa-expand-arrows-alt text-primary"></i>
                                        <div>
                                            <strong class="d-block">Luas Wilayah</strong>
                                            <span class="text-muted">303.50 Hektar</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-3 d-flex align-items-center">
                                    <i class="fas fa-compass text-primary me-2"></i>
                                    Batas Wilayah
                                </h5>
                                <ul class="info-list list-unstyled">
                                    <li class="mb-2 p-3">
                                        <i class="fas fa-arrow-up text-primary"></i>
                                        <div>
                                            <strong class="d-block">Utara</strong>
                                            <span class="text-muted">Kel Budakpayung</span>
                                        </div>
                                    </li>
                                    <li class="mb-2 p-3">
                                        <i class="fas fa-arrow-down text-primary"></i>
                                        <div>
                                            <strong class="d-block">Selatan</strong>
                                            <span class="text-muted">Kel Kalirejo</span>
                                        </div>
                                    </li>
                                    <li class="mb-2 p-3">
                                        <i class="fas fa-arrow-left text-primary"></i>
                                        <div>
                                            <strong class="d-block">Barat</strong>
                                            <span class="text-muted">Bandarjo</span>
                                        </div>
                                    </li>
                                    <li class="p-3">
                                        <i class="fas fa-arrow-right text-primary"></i>
                                        <div>
                                            <strong class="d-block">Timur</strong>
                                            <span class="text-muted">Desa Mluweh</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Navbar scroll effect
    const navbar = document.getElementById('mainNavbar');
    
    function handleScroll() {
        if (navbar) {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }
    }
    
    window.addEventListener('scroll', handleScroll);
    
    // Close mobile menu when clicking outside
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.getElementById('navbarPublic');
    
    if (navbarToggler && navbarCollapse) {
        document.addEventListener('click', function(event) {
            const isNavbar = navbar?.contains(event.target);
            const isToggler = navbarToggler.contains(event.target);
            
            if (!isNavbar && !isToggler && navbarCollapse.classList.contains('show')) {
                const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                if (bsCollapse) {
                    bsCollapse.hide();
                }
            }
        });
        
        // Close mobile menu when clicking a link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 992 && navbarCollapse.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                    if (bsCollapse) {
                        bsCollapse.hide();
                    }
                }
            });
        });
        
        // Prevent body scroll when mobile menu is open
        navbarCollapse.addEventListener('show.bs.collapse', function() {
            if (window.innerWidth < 992) {
                document.body.style.overflow = 'hidden';
            }
        });
        
        navbarCollapse.addEventListener('hidden.bs.collapse', function() {
            document.body.style.overflow = '';
        });
    }
    
    // Handle resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth >= 992) {
                document.body.style.overflow = '';
                if (navbarCollapse?.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                    if (bsCollapse) {
                        bsCollapse.hide();
                    }
                }
            }
        }, 250);
    });
    
    // Add animation to cards on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all cards
    document.querySelectorAll('.profile-card, .stats-card, .visi-card, .misi-card, .map-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease-out';
        observer.observe(card);
    });
    
    // Smooth scroll for navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Add hover effect to stats cards
    document.querySelectorAll('.stats-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endpush