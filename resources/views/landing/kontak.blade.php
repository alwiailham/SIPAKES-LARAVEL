@extends('landing.layouts.app')

@section('title', 'Kontak - SIPAKES')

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
        background: linear-gradient(135deg, rgba(10, 10, 10, 0.95), rgba(52, 152, 219, 0.85)), 
                    url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        padding: 120px 0 80px;
        margin-top: -76px;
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

    .hero-section .badge {
        background: rgba(255, 255, 255, 0.2) !important;
        color: white !important;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* ========== TYPOGRAPHY ========== */
    .section-title {
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 40px;
        font-weight: 700;
        color: var(--text-light) !important;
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

    /* ========== CARD STYLES ========== */
    .contact-card {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        color: #ffffff;
        height: 100%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .contact-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(52, 152, 219, 0.3);
        border-color: var(--primary-blue);
    }

    .contact-card .card-body {
        background: #1a1a1a;
    }

    .contact-card h4, .contact-card h5, .contact-card h6 {
        color: #ffffff;
    }

    .contact-card p {
        color: #e0e0e0;
    }

    .map-card {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        overflow: hidden;
        color: #ffffff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .map-card:hover {
        border-color: var(--primary-blue);
        box-shadow: 0 10px 25px rgba(52, 152, 219, 0.2);
    }

    .info-card {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        color: #ffffff;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
        border-color: var(--primary-blue);
    }

    .info-card h4, .info-card h5 {
        color: #ffffff;
    }

    /* ========== CONTACT ICONS ========== */
    .contact-icon {
        width: 70px;
        height: 70px;
        background: rgba(52, 152, 219, 0.15);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        border: 1px solid rgba(52, 152, 219, 0.3);
    }

    .contact-icon i {
        color: var(--primary-blue) !important;
        font-size: 28px;
    }

    /* ========== SOCIAL ICONS ========== */
    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid #2d2d2d;
        border-radius: 50%;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #ffffff;
    }

    .social-icon:hover {
        transform: translateY(-3px);
        background: var(--gradient-primary);
        border-color: var(--primary-blue);
        color: white;
    }

    .social-icon.facebook:hover {
        background: #3b5998;
        border-color: #3b5998;
    }

    .social-icon.instagram:hover {
        background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d);
        border-color: transparent;
    }

    .social-icon.youtube:hover {
        background: #ff0000;
        border-color: #ff0000;
    }

    .social-icon.whatsapp:hover {
        background: #25D366;
        border-color: #25D366;
    }

    /* ========== TABLE STYLES ========== */
    .table-custom {
        background: transparent;
        border: 1px solid #2d2d2d;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-custom thead {
        background: rgba(52, 152, 219, 0.15);
        color: #ffffff;
    }

    .table-custom thead th {
        font-weight: 600;
        border-bottom: 1px solid #2d2d2d;
    }

    .table-custom tbody tr {
        background: transparent;
        color: #e0e0e0;
        border-bottom: 1px solid #2d2d2d;
        transition: all 0.3s ease;
    }

    .table-custom tbody tr:hover {
        background: rgba(52, 152, 219, 0.1);
    }

    .table-custom tbody tr:last-child {
        border-bottom: none;
    }

    .table-custom td, .table-custom th {
        padding: 12px;
        border-right: 1px solid #2d2d2d;
    }

    .table-custom td:last-child, .table-custom th:last-child {
        border-right: none;
    }

    /* ========== ALERT STYLES ========== */
    .alert-custom {
        background: rgba(52, 152, 219, 0.1);
        border: 1px solid rgba(52, 152, 219, 0.3);
        border-left: 4px solid var(--primary-blue);
        color: #e0e0e0;
        border-radius: 10px;
        padding: 15px;
    }

    .alert-custom h6 {
        color: #ffffff;
    }

    /* ========== BORDER STYLES ========== */
    .border-start {
        border-left: 3px solid var(--primary-blue) !important;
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

    /* ========== LINK STYLES ========== */
    a.text-light {
        transition: all 0.3s ease;
    }

    a.text-light:hover {
        color: var(--primary-blue) !important;
        transform: translateX(5px);
    }

    .hover-text-primary:hover {
        color: var(--primary-blue) !important;
    }

    .hover-text-success:hover {
        color: #25D366 !important;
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

    .section-bg-dark {
        background: rgba(0, 0, 0, 0.3);
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .hero-section {
            padding: 80px 0 60px;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .contact-icon {
            width: 60px;
            height: 60px;
        }
        
        .contact-icon i {
            font-size: 24px;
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

    /* ========== TEXT COLORS ========== */
    .text-primary {
        color: var(--primary-blue) !important;
    }

    .text-muted {
        color: #b0b0b0 !important;
    }

    .text-light {
        color: #ffffff !important;
    }

    .text-success {
        color: #27ae60 !important;
    }

    .text-warning {
        color: #f39c12 !important;
    }

    .text-danger {
        color: #e74c3c !important;
    }

    /* ========== BORDER COLORS ========== */
    .border-primary {
        border-color: var(--primary-blue) !important;
    }

    .border-warning {
        border-color: #f39c12 !important;
    }

    .border-success {
        border-color: #27ae60 !important;
    }

    /* ========== UTILITY CLASSES ========== */
    .opacity-90 {
        opacity: 0.9;
    }

    .bg-dark-card {
        background: #1a1a1a;
    }

    .shadow-custom {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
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
                    <span class="badge mb-3 px-3 py-2" style="font-size: 14px; background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3);">
                        <i class="fas fa-headset me-2"></i>Layanan Kontak
                    </span>
                    <h1 class="display-5 fw-bold mb-3 text-white">Hubungi Kami</h1>
                    <p class="lead mb-4 text-white opacity-90">
                        Kami siap melayani dan mendengarkan Anda. Hubungi kami untuk informasi, 
                        saran, pengaduan, atau sekadar berdiskusi tentang pengembangan desa.
                    </p>
                </div>
                
                <nav class="breadcrumb-custom">
                    <a href="{{ route('branda') }}">
                        <i class="fas fa-home me-2"></i> Beranda
                    </a>
                    <span class="separator">/</span>
                    <span class="active">
                        <i class="fas fa-headset me-2"></i> Kontak
                    </span>
                </nav>
            </div>
            
            <div class="col-lg-4">
                <div class="contact-card border-0 p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3">
                                <div class="mb-2">
                                    <i class="fas fa-clock fs-2 text-primary"></i>
                                </div>
                                <h6 class="mb-1">Jam Layanan</h6>
                                <p class="mb-0 small text-muted">08:00 - 16:00</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3">
                                <div class="mb-2">
                                    <i class="fas fa-calendar-check fs-2 text-primary"></i>
                                </div>
                                <h6 class="mb-1">Hari Kerja</h6>
                                <p class="mb-0 small text-muted">Senin - Sabtu</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="text-center">
                                <p class="small text-muted mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Respons cepat dalam 1x24 jam
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kontak Informasi -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">
            <i class="fas fa-address-card text-primary me-3"></i>Informasi Kontak
        </h2>
        
        <div class="row g-4">
            <!-- Alamat Kantor -->
            <div class="col-lg-4">
                <div class="contact-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Alamat Kantor</h4>
                        <p class="text-muted mb-0">Lokasi Kantor Desa</p>
                    </div>
                    
                    <div class="border-start border-3 border-primary ps-3 mb-4">
                        <p class="mb-2">
                            <i class="fas fa-location-dot text-primary me-2"></i>
                            <span class="text-light">Jl. Raya Desa No. 123, Dusun Mekar</span>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-map text-primary me-2"></i>
                            <span class="text-light">Kecamatan Contoh, Kabupaten Contoh</span>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-flag text-primary me-2"></i>
                            <span class="text-light">Provinsi Jawa Barat, Indonesia 12345</span>
                        </p>
                    </div>
                    
                    <a href="https://maps.google.com/?q=-7.1186485,110.4165266" target="_blank" class="btn btn-outline-primary w-100">
                        <i class="fas fa-directions me-2"></i> Petunjuk Arah
                    </a>
                </div>
            </div>
            
            <!-- Telepon & WhatsApp -->
            <div class="col-lg-4">
                <div class="contact-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Telepon & WhatsApp</h4>
                        <p class="text-muted mb-0">Hubungi Kami</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3 fw-semibold text-light">
                            <i class="fas fa-phone text-primary me-2"></i> Telepon Kantor
                        </h5>
                        <p class="mb-3 fs-5">
                            <a href="tel:02112345678" class="text-decoration-none text-light hover-text-primary">
                                (021) 1234-5678
                            </a>
                        </p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3 fw-semibold text-light">
                            <i class="fab fa-whatsapp text-success me-2"></i> WhatsApp
                        </h5>
                        <p class="mb-3 fs-5">
                            <a href="https://wa.me/6281234567890" target="_blank" class="text-decoration-none text-light hover-text-success">
                                +62 812-3456-7890
                            </a>
                        </p>
                    </div>
                    
                    <div>
                        <h5 class="mb-3 fw-semibold text-light">
                            <i class="fas fa-fax text-muted me-2"></i> Fax
                        </h5>
                        <p class="mb-0 fs-5 text-muted">(021) 1234-5679</p>
                    </div>
                </div>
            </div>
            
            <!-- Email & Media Sosial -->
            <div class="col-lg-4">
                <div class="contact-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Email & Media Sosial</h4>
                        <p class="text-muted mb-0">Terhubung dengan Kami</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3 fw-semibold text-light">
                            <i class="fas fa-envelope text-primary me-2"></i> Email Resmi
                        </h5>
                        <p class="mb-3">
                            <a href="mailto:info@sipades.desa.id" class="text-decoration-none text-light hover-text-primary">
                                info@sipades.desa.id
                            </a>
                        </p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3 fw-semibold text-light">
                            <i class="fas fa-exclamation-circle text-danger me-2"></i> Email Pengaduan
                        </h5>
                        <p class="mb-4">
                            <a href="mailto:pengaduan@sipades.desa.id" class="text-decoration-none text-light hover-text-danger">
                                pengaduan@sipades.desa.id
                            </a>
                        </p>
                    </div>
                    
                    <div>
                        <h5 class="mb-3 fw-semibold text-light">
                            <i class="fas fa-share-alt text-primary me-2"></i> Media Sosial
                        </h5>
                        <div class="d-flex justify-content-center">
                            <a href="#" class="social-icon facebook me-3">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-icon instagram me-3">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-icon youtube me-3">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="#" class="social-icon whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Peta dan Jam Operasional -->
<section class="py-5">
    <div class="container">
        <div class="row fade-in-up">
            <div class="col-lg-8 mb-5 mb-lg-0">
                <div class="map-card h-100">
                    <div class="card-header border-0 py-4" style="background: rgba(52, 152, 219, 0.15); border-bottom: 1px solid #2d2d2d;">
                        <h3 class="mb-0 fw-bold text-light">
                            <i class="fas fa-map-marked-alt text-primary me-2"></i> Lokasi Kantor Desa
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="ratio ratio-16x9">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3959.100575890483!2d110.4144031!3d-7.1143424!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7088c8dfdc2fef%3A0xebad6e72dc5f425c!2sKantor%20Lurah%20Kelurahan%20Susukan!5e0!3m2!1sid!2sid!4v1771903080564!5m2!1sid!2sid"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                class="w-100 h-100">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="info-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Jam Operasional</h4>
                        <p class="text-muted mb-0">Waktu Layanan Kantor</p>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th class="py-3">Hari</th>
                                    <th class="py-3 text-center">Jam Buka</th>
                                    <th class="py-3 text-center">Jam Tutup</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="py-3 fw-semibold">Senin - Kamis</td>
                                    <td class="py-3 text-center fw-bold text-success">08:00</td>
                                    <td class="py-3 text-center fw-bold text-danger">16:00</td>
                                </tr>
                                <tr>
                                    <td class="py-3 fw-semibold">Jumat</td>
                                    <td class="py-3 text-center fw-bold text-success">08:00</td>
                                    <td class="py-3 text-center fw-bold text-danger">11:00</td>
                                </tr>
                                <tr>
                                    <td class="py-3 fw-semibold">Sabtu</td>
                                    <td colspan="2" class="py-3 text-center text-muted fw-bold">
                                        <i class="fas fa-door-closed me-2"></i> Tutup
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3 fw-semibold text-muted">Minggu & Libur</td>
                                    <td colspan="2" class="py-3 text-center text-muted fw-bold">
                                        <i class="fas fa-door-closed me-2"></i> Tutup
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="alert-custom mt-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle fs-4 text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="alert-heading fw-bold mb-2">Informasi Pelayanan</h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-1">
                                        <i class="fas fa-check-circle text-success me-2 small"></i>
                                        <span class="small">Bawa dokumen lengkap untuk administrasi</span>
                                    </li>
                                    <li class="mb-1">
                                        <i class="fas fa-check-circle text-success me-2 small"></i>
                                        <span class="small">Pelayanan cepat untuk urusan mendesak</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check-circle text-success me-2 small"></i>
                                        <span class="small">Pengaduan melalui email atau langsung ke kantor</span>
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
    const navbar = document.querySelector('.navbar');
    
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
                entry.target.style.animation = 'fadeInUp 0.6s ease-out';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all cards
    document.querySelectorAll('.contact-card, .map-card, .info-card').forEach(card => {
        observer.observe(card);
    });
    
    // Form submission handling
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value;
        
        // Simple validation
        if (!name || !email || !subject || !message) {
            showAlert('Harap lengkapi semua field yang wajib diisi!', 'warning');
            return;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Mengirim...';
        submitBtn.disabled = true;
        
        // Simulate form submission
        showAlert('Pesan Anda sedang dikirim...', 'info');
        
        // In a real application, you would send data to server here
        setTimeout(() => {
            showAlert('Pesan berhasil dikirim! Kami akan menghubungi Anda segera.', 'success');
            document.getElementById('contactForm').reset();
            
            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 2000);
    });
    
    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlert = document.querySelector('.custom-alert');
        if (existingAlert) existingAlert.remove();
        
        // Define colors based on type
        const colors = {
            'success': { bg: 'linear-gradient(135deg, #27ae60, #2ecc71)', icon: 'fa-check-circle' },
            'warning': { bg: 'linear-gradient(135deg, #f39c12, #f1c40f)', icon: 'fa-exclamation-triangle' },
            'info': { bg: 'linear-gradient(135deg, #3498db, #2980b9)', icon: 'fa-info-circle' },
            'danger': { bg: 'linear-gradient(135deg, #e74c3c, #c0392b)', icon: 'fa-times-circle' }
        };
        
        const color = colors[type] || colors.info;
        
        // Create new alert
        const alertDiv = document.createElement('div');
        alertDiv.className = 'custom-alert fade-in-up';
        alertDiv.style.cssText = `
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            background: ${color.bg};
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            min-width: 300px;
            max-width: 90%;
            display: flex;
            align-items: center;
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        `;
        
        alertDiv.innerHTML = `
            <i class="fas ${color.icon} me-3 fs-5"></i>
            <span class="flex-grow-1">${message}</span>
            <button type="button" class="btn-close btn-close-white ms-3" onclick="this.parentElement.remove()"></button>
        `;
        
        // Add to page
        document.body.appendChild(alertDiv);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.remove();
            }
        }, 5000);
    }
    
    // Add clickable phone/email links with animation
    document.querySelectorAll('a[href^="tel:"], a[href^="mailto:"]').forEach(link => {
        link.addEventListener('click', function(e) {
            // Add a subtle click animation
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
});

// Custom hover text color effect
const style = document.createElement('style');
style.textContent = `
    .hover-text-primary:hover { color: #3498db !important; }
    .hover-text-success:hover { color: #25D366 !important; }
    .hover-text-danger:hover { color: #e74c3c !important; }
    .hover-text-warning:hover { color: #f39c12 !important; }
`;
document.head.appendChild(style);
</script>
@endpush