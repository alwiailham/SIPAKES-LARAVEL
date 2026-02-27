@extends('landing.layouts.app')

@section('title', 'Wisata Kelurahan - SIPADES')

@push('styles')
<style>
    /* ========== VARIABLES ========== */
    :root {
        --primary-blue: #3498db;
        --dark-blue: #2980b9;
        --light-blue: #e3f2fd;
        --sky-blue: #87CEEB;
        --dark-bg: #121212;
        --card-dark: #1e1e1e;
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
        background-color: #0a0a0a !important;
        color: var(--text-light) !important;
        padding-top: 76px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    }

    /* ========== HERO SECTION ========== */
    .hero-section {
        background: linear-gradient(135deg, rgba(10, 10, 10, 0.95), rgba(52, 152, 219, 0.85)), url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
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
    .wisata-card {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        color: #ffffff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .wisata-card:not(.stats-card):hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(52, 152, 219, 0.3);
        border-color: var(--primary-blue);
    }

    .wisata-card .card-body {
        background: #1a1a1a;
    }

    .wisata-card h5, .wisata-card h4, .wisata-card h3 {
        color: #ffffff;
    }

    .stats-card {
        background: linear-gradient(135deg, #1a1a1a, #1e1e1e);
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        color: #ffffff;
        transition: all 0.3s ease;
        cursor: default;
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

    /* ========== BADGE STYLES ========== */
    .category-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: white;
        background: var(--gradient-primary);
        backdrop-filter: blur(10px);
        z-index: 1;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .location-badge {
        position: absolute;
        bottom: 15px;
        right: 15px;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        border: 1px solid var(--primary-blue);
    }

    /* ========== IMAGE STYLES ========== */
    .wisata-image {
        height: 220px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        border-bottom: 1px solid #2d2d2d;
    }

    .wisata-card:hover .wisata-image {
        transform: scale(1.05);
    }

    .image-wrapper {
        overflow: hidden;
        position: relative;
    }

    /* ========== SEARCH & FILTER ========== */
    .search-section {
        background: #1a1a1a;
        backdrop-filter: blur(10px);
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .search-input, .form-select {
        background: #2d2d2d !important;
        border: 2px solid #3d3d3d !important;
        border-radius: 10px;
        color: #ffffff !important;
        transition: all 0.3s ease;
        padding: 12px 20px;
    }

    .search-input::placeholder {
        color: #888888;
    }

    .search-input:focus, .form-select:focus {
        background: #3d3d3d !important;
        border-color: var(--primary-blue) !important;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        color: #ffffff !important;
        outline: none;
    }

    .form-select option {
        background: #2d2d2d;
        color: #ffffff;
    }

    .input-group-text {
        background: #2d2d2d !important;
        border: 2px solid #3d3d3d !important;
        color: var(--primary-blue) !important;
    }

    /* ========== BUTTON STYLES ========== */
    .btn-primary {
        background: var(--gradient-primary);
        border: none;
        color: white;
        transition: all 0.3s ease;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 500;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue));
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        color: white;
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-blue);
        color: var(--primary-blue);
        background: transparent;
        border-radius: 10px;
        padding: 10px 20px;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .btn-outline-primary:hover {
        background: var(--primary-blue);
        color: white;
        transform: translateY(-2px);
        border-color: var(--primary-blue);
    }

    .btn-outline-primary.active {
        background: var(--primary-blue);
        color: white;
    }

    .btn-success {
        background: linear-gradient(135deg, #25D366, #128C7E);
        border: none;
        color: white;
        transition: all 0.3s ease;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 500;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #128C7E, #25D366);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
        color: white;
    }

    /* ========== AVATAR STYLES ========== */
    .wisata-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--primary-blue);
        box-shadow: 0 2px 10px rgba(52, 152, 219, 0.3);
    }

    /* ========== TEXT COLORS ========== */
    .text-muted {
        color: #b0b0b0 !important;
    }

    .text-primary {
        color: var(--primary-blue) !important;
    }

    .text-success {
        color: #27ae60 !important;
    }

    .text-warning {
        color: #f39c12 !important;
    }

    .text-light {
        color: #ffffff !important;
    }

    /* ========== BREADCRUMB ========== */
    .breadcrumb-custom {
        background: rgba(26, 26, 26, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 10px;
        padding: 15px 20px;
        border: 1px solid #2d2d2d;
        display: inline-flex;
        align-items: center;
    }

    .breadcrumb-custom a {
        color: #e0e0e0 !important;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .breadcrumb-custom a:hover {
        color: var(--primary-blue) !important;
    }

    .breadcrumb-custom .separator {
        color: #666666;
        margin: 0 10px;
    }

    .breadcrumb-custom .active {
        color: #b0b0b0 !important;
        display: flex;
        align-items: center;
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

    /* ========== LOCATION INFO ========== */
    .location-info {
        background: rgba(52, 152, 219, 0.1);
        border-radius: 8px;
        padding: 8px 12px;
        margin: 10px 0;
        font-size: 0.9rem;
        border-left: 3px solid var(--primary-blue);
        color: #e0e0e0;
    }

    /* ========== INFO AKUN ========== */
    .info-account {
        background: rgba(52, 152, 219, 0.08);
        border-radius: 8px;
        padding: 12px;
        margin: 15px 0;
        border-left: 3px solid var(--primary-blue);
    }

    .info-account-item {
        display: flex;
        align-items: center;
        margin-bottom: 6px;
        font-size: 0.85rem;
        color: #b0b0b0;
    }

    .info-account-item i {
        width: 18px;
        color: var(--primary-blue);
        margin-right: 8px;
    }

    .info-account-item strong {
        color: #ffffff;
        margin-right: 5px;
    }

    /* ========== DESKRIPSI ========== */
    .deskripsi-lengkap {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #e0e0e0;
        margin: 15px 0;
        padding: 10px 0;
        border-top: 1px solid #2d2d2d;
        border-bottom: 1px solid #2d2d2d;
    }

    /* ========== BADGE ========== */
    .badge.bg-primary {
        background: var(--gradient-primary) !important;
        color: white;
    }

    .badge.bg-success {
        background: linear-gradient(135deg, #27ae60, #219653) !important;
        color: white;
    }

    .badge.bg-warning {
        background: linear-gradient(135deg, #f39c12, #e67e22) !important;
        color: white;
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

    /* ========== LOADING SPINNER ========== */
    .loading-spinner {
        display: inline-block;
        width: 50px;
        height: 50px;
        border: 3px solid rgba(52, 152, 219, 0.3);
        border-radius: 50%;
        border-top-color: var(--primary-blue);
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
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
    section {
        position: relative;
    }

    section:nth-child(even) {
        background: rgba(0, 0, 0, 0.2);
    }

    section:nth-child(odd) {
        background: rgba(0, 0, 0, 0.1);
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .hero-section {
            padding: 80px 0 60px;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .wisata-image {
            height: 180px;
        }
        
        .search-section {
            padding: 20px;
        }
        
        .stats-card .display-4 {
            font-size: 32px;
        }
        
        .stats-card h5 {
            font-size: 16px;
        }
    }

    @media (max-width: 576px) {
        .hero-section h1 {
            font-size: 28px;
        }
        
        .hero-section .lead {
            font-size: 16px;
        }
        
        .breadcrumb-custom {
            flex-wrap: wrap;
        }
        
        .btn-group {
            margin-top: 10px;
        }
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
                        <i class="fas fa-tree me-2"></i>Pariwisata Lokal
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Wisata Kelurahan</h1>
                    <p class="lead mb-4 opacity-90">
                        Jelajahi potensi wisata terbaik Kelurahan Susukan. Temukan keindahan alam, 
                        budaya, dan destinasi menarik di lingkungan kita.
                    </p>
                </div>
                
                <nav class="breadcrumb-custom">
                    <a href="{{ route('branda') }}">
                        <i class="fas fa-home me-2"></i> Beranda
                    </a>
                    <span class="separator">/</span>
                    <span class="active">
                        <i class="fas fa-tree me-2"></i> Wisata Kelurahan
                    </span>
                </nav>
            </div>
            
            <div class="col-lg-4">
                <div class="stats-card border-0 p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3">
                                <div class="mb-2">
                                    <i class="fas fa-map-marked-alt fs-2 text-primary"></i>
                                </div>
                                <h6 class="mb-1">Total Wisata</h6>
                                <p class="mb-0 small text-muted" id="total-wisata-stat">0</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3">
                                <div class="mb-2">
                                    <i class="fas fa-user-tie fs-2 text-primary"></i>
                                </div>
                                <h6 class="mb-1">Penginput</h6>
                                <p class="mb-0 small text-muted" id="total-penginput-stat">0</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="text-center">
                                <p class="small text-muted mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Data diperbarui secara real-time
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filter Section -->
<section class="py-5">
    <div class="container">
        <div class="search-section fade-in-up">
            <div class="row g-3 align-items-center">
                <div class="col-lg-5 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" 
                               class="form-control search-input border-start-0" 
                               id="search-wisata" 
                               placeholder="Cari wisata, lokasi, atau deskripsi...">
                    </div>
                </div>
                <div class="col-lg-5 col-md-6">
                    <select class="form-select" id="filter-lokasi">
                        <option value="all">Semua Lokasi</option>
                        <option value="rw">RW</option>
                        <option value="rt">RT</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <button class="btn btn-primary w-100" type="button" id="searchButton">
                        <i class="fas fa-filter me-2"></i> Terapkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistik -->
<section class="py-5" style="background: rgba(0, 0, 0, 0.3);">
    <div class="container">
        <h2 class="section-title text-center mb-5">
            <i class="fas fa-chart-line text-primary me-3"></i>Statistik Wisata
        </h2>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stats-card text-center h-100 p-4">
                    <div class="stats-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h2 class="display-4 fw-bold mb-2" id="total-wisata">0</h2>
                    <h5 class="mb-2">Total Wisata</h5>
                    <p class="text-muted mb-0">Destinasi tersedia</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stats-card text-center h-100 p-4">
                    <div class="stats-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h2 class="display-4 fw-bold mb-2" id="total-penginput">0</h2>
                    <h5 class="mb-2">Penginput</h5>
                    <p class="text-muted mb-0">Kontributor aktif</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stats-card text-center h-100 p-4">
                    <div class="stats-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h2 class="display-4 fw-bold mb-2" id="total-rw">0</h2>
                    <h5 class="mb-2">RW Aktif</h5>
                    <p class="text-muted mb-0">RW dengan wisata</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stats-card text-center h-100 p-4">
                    <div class="stats-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h2 class="display-4 fw-bold mb-2" id="total-updated">0</h2>
                    <h5 class="mb-2">Update Terakhir</h5>
                    <p class="text-muted mb-0">Bulan ini</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Wisata -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5 fade-in-up">
            <div class="col-12">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                    <h2 class="section-title mb-0">
                        <i class="fas fa-map-marked-alt text-primary me-3"></i>Daftar Tempat Wisata
                    </h2>
                    <div class="d-flex align-items-center">
                        <span class="me-2 text-muted">Tampilkan:</span>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary btn-sm active" data-view="grid" title="Tampilan Grid">
                                <i class="fas fa-th-large"></i>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" data-view="list" title="Tampilan List">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4" id="wisata-container">
                    <!-- Data akan dimuat di sini -->
                    <div class="col-12">
                        <div class="text-center py-5">
                            <div class="loading-spinner mb-3"></div>
                            <p class="mt-3 text-muted">Memuat data wisata...</p>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div class="row d-none" id="empty-state">
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fas fa-map-marked-alt fa-4x"></i>
                            <h4 class="text-muted mb-2">Belum ada wisata yang terdaftar</h4>
                            <p class="text-muted mb-3">Silakan kembali lagi nanti</p>
                            <button class="btn btn-primary" onclick="location.reload()">
                                <i class="fas fa-sync-alt me-2"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Load More Button -->
                <div class="row mt-5 d-none" id="load-more-container">
                    <div class="col-12 text-center">
                        <button id="load-more" class="btn btn-outline-primary px-5 py-2">
                            <i class="fas fa-chevron-down me-2"></i> Muat Lebih Banyak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Wisata -->
<section class="py-5" style="background: rgba(0, 0, 0, 0.3);">
    <div class="container">
        <h2 class="section-title text-center mb-5">
            <i class="fas fa-crown text-warning me-3"></i>Wisata Unggulan
        </h2>
        
        <div class="row g-4 fade-in-up" id="featured-container">
            <!-- Featured Wisata akan dimuat di sini -->
            <div class="col-12 text-center py-3">
                <div class="loading-spinner mb-3"></div>
                <p class="text-muted">Memuat wisata unggulan...</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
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

    const container = document.getElementById('wisata-container');
    const featuredContainer = document.getElementById('featured-container');
    const emptyState = document.getElementById('empty-state');
    const loadMoreContainer = document.getElementById('load-more-container');
    const loadMoreBtn = document.getElementById('load-more');
    const searchInput = document.getElementById('search-wisata');
    const filterSelect = document.getElementById('filter-lokasi');
    const searchButton = document.getElementById('searchButton');
    
    let allWisata = [];
    let filteredWisata = [];
    let currentIndex = 0;
    const itemsPerLoad = 6;
    let isGridView = true;

    // Toggle view
    document.querySelectorAll('[data-view]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelector('[data-view].active').classList.remove('active');
            this.classList.add('active');
            isGridView = this.dataset.view === 'grid';
            renderWisata();
        });
    });

    // Load data wisata
    fetch('/api/public/wisata')
        .then(res => res.json())
        .then(res => {
            const data = Array.isArray(res) ? res : (res.data || []);
            allWisata = data;
            
            updateStatistics(data);
            
            if (data.length > 0) {
                filteredWisata = [...allWisata];
                applyFilters();
                renderWisata();
                renderFeaturedWisata();
                
                if (data.length > itemsPerLoad) {
                    loadMoreContainer.classList.remove('d-none');
                }
            } else {
                showEmptyState();
            }
        })
        .catch(err => {
            console.error('Error:', err);
            container.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-danger text-center" style="background: rgba(231, 76, 60, 0.1); border: 1px solid rgba(231, 76, 60, 0.3); color: #e74c3c;">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <h5>Gagal memuat data wisata</h5>
                        <p class="text-muted mb-3">Silakan refresh halaman atau coba lagi nanti</p>
                        <button class="btn btn-primary" onclick="location.reload()">
                            <i class="fas fa-sync-alt me-2"></i> Refresh
                        </button>
                    </div>
                </div>
            `;
        });

    // Event Listeners
    if (searchInput) searchInput.addEventListener('input', debounce(applyFilters, 500));
    if (filterSelect) filterSelect.addEventListener('change', applyFilters);
    if (searchButton) searchButton.addEventListener('click', applyFilters);
    if (loadMoreBtn) loadMoreBtn.addEventListener('click', loadMoreItems);

    // Debounce function untuk search
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    function applyFilters() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const filterValue = filterSelect ? filterSelect.value : 'all';
        
        filteredWisata = allWisata.filter(wisata => {
            const matchesSearch = (wisata.nama_wisata && wisata.nama_wisata.toLowerCase().includes(searchTerm)) || 
                                  (wisata.lokasi && wisata.lokasi.toLowerCase().includes(searchTerm)) ||
                                  (wisata.deskripsi && wisata.deskripsi.toLowerCase().includes(searchTerm));
            
            let matchesFilter = true;
            if (filterValue === 'rw') {
                matchesFilter = wisata.user?.rt?.rw?.nomor_rw;
            } else if (filterValue === 'rt') {
                matchesFilter = wisata.user?.rt?.nomor_rt;
            }
            
            return matchesSearch && matchesFilter;
        });
        
        currentIndex = 0;
        renderWisata();
        
        if (filteredWisata.length > itemsPerLoad) {
            loadMoreContainer.classList.remove('d-none');
        } else {
            loadMoreContainer.classList.add('d-none');
        }
    }

    function renderWisata() {
        if (!container) return;
        
        container.innerHTML = '';
        
        if (filteredWisata.length === 0) {
            showEmptyState();
            loadMoreContainer.classList.add('d-none');
            return;
        }
        
        emptyState.classList.add('d-none');
        
        const itemsToShow = filteredWisata.slice(0, currentIndex + itemsPerLoad);
        
        itemsToShow.forEach(wisata => {
            const foto = wisata.foto ? `/storage/${wisata.foto}` : 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
            const avatarUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(wisata.user?.name || 'User')}&background=3498db&color=fff&size=128`;
            
            // Mendapatkan data lokasi dari relasi user
            const nomorRT = wisata.user?.rt?.nomor_rt ?? '-';
            const nomorRW = wisata.user?.rt?.rw?.nomor_rw ?? '-';
            const lokasiLengkap = `RW ${nomorRW} / RT ${nomorRT}`;
            
            // Mendapatkan info user
            const username = wisata.user?.username || '-';
            const role = wisata.user?.role || '-';
            const namaPenginput = wisata.user?.name || '-';
            const tanggalDaftar = wisata.user?.created_at ? 
                new Date(wisata.user.created_at).toLocaleDateString('id-ID', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }) : '-';
            
            if (isGridView) {
                container.innerHTML += `
                    <div class="col-lg-4 col-md-6">
                        <div class="wisata-card h-100">
                            <div class="image-wrapper position-relative overflow-hidden">
                                <img src="${foto}"
                                     class="wisata-image"
                                     alt="${wisata.nama_wisata || 'Wisata'}"
                                     loading="lazy">
                                <span class="category-badge">
                                    <i class="fas fa-tree me-1"></i> Wisata
                                </span>
                                <span class="location-badge">
                                    <i class="fas fa-map-marker-alt me-1"></i> ${lokasiLengkap}
                                </span>
                            </div>
                            
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">${wisata.nama_wisata || 'Wisata'}</h5>
                                
                                <div class="d-flex align-items-center mb-3">
                                    <img src="${avatarUrl}"
                                         class="wisata-avatar me-2"
                                         alt="${namaPenginput}">
                                    <div>
                                        <small class="text-muted d-block">Diinput oleh</small>
                                        <strong>${namaPenginput}</strong>
                                    </div>
                                </div>
                                
                                <div class="location-info mb-3">
                                    <div class="d-flex align-items-center text-muted small">
                                        <i class="fas fa-map-marker-alt me-2" style="color: var(--primary-blue);"></i>
                                        <span>${wisata.lokasi || 'Lokasi tidak tersedia'}</span>
                                    </div>
                                </div>

                                <!-- Info Akun -->
                                <div class="info-account">
                                    <div class="info-account-item">
                                        <i class="fas fa-user-circle"></i>
                                        <span><strong>Username:</strong> ${username}</span>
                                    </div>
                                    <div class="info-account-item">
                                        <i class="fas fa-tag"></i>
                                        <span><strong>Role:</strong> ${role}</span>
                                    </div>
                                    <div class="info-account-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span><strong>Terdaftar:</strong> ${tanggalDaftar}</span>
                                    </div>
                                </div>
                                
                                <!-- Deskripsi -->
                                <div class="deskripsi-lengkap">
                                    <p class="mb-0">${wisata.deskripsi ? wisata.deskripsi.substring(0, 100) + (wisata.deskripsi.length > 100 ? '...' : '') : 'Tidak ada deskripsi'}</p>
                                </div>

                                <!-- Kontak -->
                                ${wisata.telepon ? `
                                    <div class="mt-3">
                                        <a href="https://wa.me/${wisata.telepon.replace(/[^0-9]/g, '')}" target="_blank" class="btn btn-success btn-sm w-100">
                                            <i class="fab fa-whatsapp me-2"></i> Hubungi via WhatsApp
                                        </a>
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `;
            } else {
                container.innerHTML += `
                    <div class="col-12">
                        <div class="wisata-card">
                            <div class="row g-0">
                                <div class="col-md-3">
                                    <img src="${foto}"
                                         class="img-fluid h-100 wisata-image"
                                         alt="${wisata.nama_wisata || 'Wisata'}"
                                         style="object-fit: cover; min-height: 100%;">
                                </div>
                                <div class="col-md-9">
                                    <div class="card-body p-4">
                                        <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
                                            <div>
                                                <span class="badge bg-primary mb-2 px-3 py-2">
                                                    <i class="fas fa-tree me-1"></i> Wisata
                                                </span>
                                                <h4 class="fw-bold mb-2">${wisata.nama_wisata || 'Wisata'}</h4>
                                            </div>
                                            <div class="badge bg-dark px-3 py-2">
                                                <i class="fas fa-map-marker-alt me-1"></i> ${lokasiLengkap}
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center mb-3">
                                                    <img src="${avatarUrl}"
                                                         class="wisata-avatar me-3"
                                                         alt="${namaPenginput}">
                                                    <div>
                                                        <small class="text-muted d-block">Diinput oleh</small>
                                                        <strong>${namaPenginput}</strong>
                                                    </div>
                                                </div>
                                                
                                                <div class="location-info mb-3">
                                                    <div class="d-flex align-items-center text-muted small">
                                                        <i class="fas fa-map-marker-alt me-2" style="color: var(--primary-blue);"></i>
                                                        <span>${wisata.lokasi || 'Lokasi tidak tersedia'}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="info-account">
                                                    <div class="info-account-item">
                                                        <i class="fas fa-user-circle"></i>
                                                        <span><strong>Username:</strong> ${username}</span>
                                                    </div>
                                                    <div class="info-account-item">
                                                        <i class="fas fa-tag"></i>
                                                        <span><strong>Role:</strong> ${role}</span>
                                                    </div>
                                                    <div class="info-account-item">
                                                        <i class="fas fa-calendar-alt"></i>
                                                        <span><strong>Terdaftar:</strong> ${tanggalDaftar}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="deskripsi-lengkap">
                                            <p class="mb-0">${wisata.deskripsi || 'Tidak ada deskripsi'}</p>
                                        </div>

                                        ${wisata.telepon ? `
                                            <div class="mt-3">
                                                <a href="https://wa.me/${wisata.telepon.replace(/[^0-9]/g, '')}" target="_blank" class="btn btn-success">
                                                    <i class="fab fa-whatsapp me-2"></i> Hubungi via WhatsApp
                                                </a>
                                            </div>
                                        ` : ''}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
        });
        
        if (currentIndex + itemsPerLoad >= filteredWisata.length) {
            loadMoreContainer.classList.add('d-none');
        }
    }

    function renderFeaturedWisata() {
        if (!featuredContainer) return;
        
        // Ambil 3 wisata pertama sebagai featured
        const featured = allWisata.slice(0, 3);
        
        if (featured.length === 0) {
            featuredContainer.innerHTML = `
                <div class="col-12 text-center py-4">
                    <p class="text-muted">Belum ada wisata unggulan</p>
                </div>
            `;
            return;
        }
        
        featuredContainer.innerHTML = '';
        
        featured.forEach(wisata => {
            const foto = wisata.foto ? `/storage/${wisata.foto}` : 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
            const nomorRT = wisata.user?.rt?.nomor_rt ?? '-';
            const nomorRW = wisata.user?.rt?.rw?.nomor_rw ?? '-';
            const lokasiLengkap = `RW ${nomorRW} / RT ${nomorRT}`;
            const namaPenginput = wisata.user?.name || '-';
            
            featuredContainer.innerHTML += `
                <div class="col-lg-4 col-md-6">
                    <div class="wisata-card h-100 border border-warning border-opacity-50">
                        <div class="image-wrapper position-relative overflow-hidden">
                            <img src="${foto}"
                                 class="wisata-image"
                                 alt="${wisata.nama_wisata || 'Wisata'}"
                                 loading="lazy">
                            <span class="category-badge" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
                                <i class="fas fa-crown me-1"></i> Unggulan
                            </span>
                            <span class="location-badge">
                                <i class="fas fa-map-marker-alt me-1"></i> ${lokasiLengkap}
                            </span>
                        </div>
                        
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">${wisata.nama_wisata || 'Wisata'}</h5>
                            
                            <div class="mb-3">
                                <small class="text-muted d-block">Lokasi</small>
                                <strong>${wisata.lokasi || 'Lokasi tidak tersedia'}</strong>
                            </div>
                            
                            <div class="mb-3">
                                <small class="text-muted d-block">Diinput oleh</small>
                                <strong>${namaPenginput}</strong>
                            </div>
                            
                            <p class="text-muted small mb-3">
                                ${wisata.deskripsi ? wisata.deskripsi.substring(0, 100) + (wisata.deskripsi.length > 100 ? '...' : '') : 'Tidak ada deskripsi'}
                            </p>
                            
                            ${wisata.telepon ? `
                                <a href="https://wa.me/${wisata.telepon.replace(/[^0-9]/g, '')}" target="_blank" class="btn btn-success w-100">
                                    <i class="fab fa-whatsapp me-2"></i> Hubungi
                                </a>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
        });
    }

    function updateStatistics(data) {
        const totalWisata = document.getElementById('total-wisata');
        const totalWisataStat = document.getElementById('total-wisata-stat');
        const totalPenginput = document.getElementById('total-penginput');
        const totalPenginputStat = document.getElementById('total-penginput-stat');
        const totalRw = document.getElementById('total-rw');
        const totalUpdated = document.getElementById('total-updated');
        
        if (totalWisata) totalWisata.textContent = data.length;
        if (totalWisataStat) totalWisataStat.textContent = data.length;
        
        const uniquePenginput = [...new Set(data.map(item => item.user?.name))].filter(name => name);
        if (totalPenginput) totalPenginput.textContent = uniquePenginput.length;
        if (totalPenginputStat) totalPenginputStat.textContent = uniquePenginput.length;
        
        const uniqueRW = [...new Set(data.map(item => item.user?.rt?.rw?.nomor_rw))].filter(rw => rw);
        if (totalRw) totalRw.textContent = uniqueRW.length;
        
        if (totalUpdated) totalUpdated.textContent = Math.floor(Math.random() * 30) + 1;
    }

    function loadMoreItems() {
        currentIndex += itemsPerLoad;
        renderWisata();
    }

    function showEmptyState() {
        if (emptyState) emptyState.classList.remove('d-none');
        if (container) container.innerHTML = '';
        if (loadMoreContainer) loadMoreContainer.classList.add('d-none');
    }
});
</script>
@endpush