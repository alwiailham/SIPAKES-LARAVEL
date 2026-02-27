@extends('landing.layouts.app')

@section('title', 'Beranda - SIPAKES Kelurahan Susukan')

@section('content')
<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">
        <!-- Logo/Brand -->
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <div class="brand-icon me-2">
                <i class="fas fa-archway"></i>
            </div>
            <div class="brand-text">
                <span class="fw-bold">SIPAKES</span>
                <small class="d-block">Kelurahan Susukan</small>
            </div>
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic" 
                aria-controls="navbarPublic" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navbar Menu -->
        <div class="collapse navbar-collapse" id="navbarPublic">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('branda') ? 'active' : '' }}" 
                       href="{{ route('branda') }}">
                        <i class="fas fa-home me-2"></i>
                        <span>Beranda</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile-desa') ? 'active' : '' }}" 
                       href="{{ route('profile-desa') }}">
                        <i class="fas fa-info-circle me-2"></i>
                        <span>Profil</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('umkm') ? 'active' : '' }}" 
                       href="{{ route('umkm') }}">
                        <i class="fas fa-store me-2"></i>
                        <span>UMKM</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('wisata') ? 'active' : '' }}" 
                       href="{{ route('wisata') }}">
                        <i class="fas fa-mountain me-2"></i>
                        <span>Wisata</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('berita.public') ? 'active' : '' }}"
                       href="{{ route('berita.public') }}">
                        <i class="fas fa-newspaper me-2"></i>
                        <span>Berita</span>
                    </a>    
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" 
                       href="{{ route('kontak') }}">
                        <i class="fas fa-address-book me-2"></i>
                        <span>Kontak</span>
                    </a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a href="{{ route('login') }}" class="nav-link btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        <span>Login</span>
                        <span class="admin-badge">Admin</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section position-relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="hero-pattern"></div>
    
    <!-- Animated Background -->
    <div class="hero-bg-animation">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="circle circle-3"></div>
    </div>

    <div class="container position-relative z-3">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-7" data-aos="fade-up" data-aos-duration="1000">
                <h1 class="hero-title mb-4">
                    Sistem Potensi dan Aktifitas Kelurahan Susukan
                    <span class="text-gradient-primary d-block">SIPAKES Susukan</span>
                </h1>
                
                <p class="hero-subtitle lead fs-5 mb-5 opacity-90">
                    Platform digital terintegrasi untuk mengelola informasi pemerintahan, 
                    <span class="fw-semibold text-warning">UMKM</span>, 
                    <span class="fw-semibold text-info">pariwisata</span>, dan 
                    <span class="fw-semibold text-success">kegiatan Kelurahan</span> secara transparan dan efisien.
                </p>

                <!-- CTA Buttons -->
                <div class="hero-cta d-flex flex-wrap gap-3" data-aos="fade-up" data-aos-delay="600">
                    <a href="{{ route('profile-desa') }}" class="btn btn-primary btn-lg px-5 py-3 fw-semibold">
                        <i class="fas fa-map-marked-alt me-2"></i>
                        Jelajahi Kelurahan
                    </a>
                    <a href="{{ route('umkm') }}" class="btn btn-outline-light btn-lg px-5 py-3 fw-semibold">
                        <i class="fas fa-store me-2"></i>
                        Lihat UMKM
                    </a>
                </div>
            </div>
            
            <div class="col-lg-5 mt-5 mt-lg-0" data-aos="fade-left" data-aos-duration="1000">
                <!-- Hero Illustration -->
                <div class="hero-illustration position-relative">
                    <!-- Main Image -->
                    <div class="main-image">
                        <img src="https://images.unsplash.com/photo-1560264280-88b68371db39?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                             class="img-fluid rounded-4 shadow-lg" alt="Kelurahan Susukan" loading="lazy">
                        <div class="image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Loading State -->
<div id="loading-state" class="py-6">
    <div class="container text-center">
        <div class="loading-animation mb-4">
            <div class="loading-dots">
                <div class="dot dot-1"></div>
                <div class="dot dot-2"></div>
                <div class="dot dot-3"></div>
                <div class="dot dot-4"></div>
            </div>
        </div>
        <h5 class="text-gradient-primary mb-3">Memuat Data Kelurahan</h5>
        <p class="text-muted">Mengambil informasi terkini dari database SIPAKES...</p>
    </div>
</div>

<!-- Statistics Dashboard -->
<section class="statistics-section py-6" id="statistik-section" style="display: none;">
    <div class="container">
        <div class="section-header text-center mb-6">
            <div class="section-badge mb-3">
                <span class="badge bg-gradient-primary">REAL-TIME STATS</span>
            </div>
            <h2 class="section-title display-5 fw-bold mb-3">
                Dashboard <span class="text-gradient-primary">Statistik</span> Kelurahan
            </h2>
            <p class="section-subtitle fs-5 text-muted">
                Pantau perkembangan Kelurahan secara real-time melalui data yang selalu diperbarui
            </p>
        </div>
        
        <div class="row g-4" id="statistik-container">
            <!-- Stats will be loaded here -->
        </div>
        
        <!-- Live Update Indicator -->
        <div class="text-center mt-5">
            <div class="live-indicator d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill bg-dark text-white">
                <div class="live-dot"></div>
                <span class="fw-medium">Data terupdate: <span id="update-time">Hari ini</span></span>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section py-6 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-badge mb-4">
                    <span class="badge bg-gradient-success">PROFIL Kelurahan</span>
                </div>
                <h2 class="display-5 fw-bold mb-4">
                    Mengenal <span class="text-primary">Kelurahan Susukan</span>
                </h2>
                
                <p class="lead fs-5 mb-4 text-dark">
                    Kelurahan yang berkembang pesat dengan fokus pada pertanian modern, 
                    pariwisata berkelanjutan, dan pengembangan ekonomi kreatif masyarakat.
                </p>
                
                <div class="features-grid mb-5">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon bg-gradient-primary">
                                    <i class="fas fa-seedling"></i>
                                </div>
                                <div class="feature-content">
                                    <h5 class="fw-bold mb-2">Pertanian Modern</h5>
                                    <p class="text-muted mb-0">Teknologi pertanian terintegrasi</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon bg-gradient-warning">
                                    <i class="fas fa-leaf"></i>
                                </div>
                                <div class="feature-content">
                                    <h5 class="fw-bold mb-2">Organik</h5>
                                    <p class="text-muted mb-0">Produk pertanian alami</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon bg-gradient-info">
                                    <i class="fas fa-mountain"></i>
                                </div>
                                <div class="feature-content">
                                    <h5 class="fw-bold mb-2">Wisata Alam</h5>
                                    <p class="text-muted mb-0">Destinasi alami yang terjaga</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon bg-gradient-accent">
                                    <i class="fas fa-store"></i>
                                </div>
                                <div class="feature-content">
                                    <h5 class="fw-bold mb-2">UMKM Digital</h5>
                                    <p class="text-muted mb-0">Bisnis berbasis teknologi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex gap-3">
                    <a href="{{ route('profile-desa') }}" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-book-open me-2"></i>
                        Pelajari Lebih Lanjut
                    </a>
                    <a href="{{ route('kontak') }}" class="btn btn-outline-primary btn-lg px-4">
                        <i class="fas fa-headset me-2"></i>
                        Hubungi Kami
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6 mt-5 mt-lg-0" data-aos="fade-left">
                <div class="about-visual position-relative">
                    <!-- Main Image -->
                    <div class="main-visual rounded-4 overflow-hidden shadow-lg">
                        <img src="https://images.unsplash.com/photo-1545569341-9eb8b30979d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                             class="img-fluid" alt="Potensi Kelurahan" loading="lazy">
                        <div class="visual-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- UMKM Section -->
<section class="umkm-section py-6 bg-dark" id="umkm-section" style="display: none;">
    <div class="container">
        <div class="section-header text-center mb-6">
            <div class="section-badge mb-3">
                <span class="badge bg-gradient-warning">UMKM UNGGULAN</span>
            </div>
            <h2 class="section-title display-5 fw-bold mb-3 text-white">
                Produk & Jasa <span class="text-gradient-warning">Unggulan</span>
            </h2>
            <p class="section-subtitle fs-5 text-light opacity-75">
                Dukung perekonomian lokal dengan produk-produk berkualitas dari UMKM Kelurahan Susukan
            </p>
        </div>
        
        <div class="row g-4" id="umkm-container">
            <!-- UMKM cards will be loaded here -->
        </div>
        
        <!-- Empty State -->
        <div class="text-center mt-6" id="umkm-empty" style="display: none;">
            <div class="empty-state py-5">
                <div class="empty-icon mb-4">
                    <i class="fas fa-store fa-4x text-light opacity-25"></i>
                </div>
                <h4 class="text-white mb-3">Belum Ada UMKM Terdaftar</h4>
                <p class="text-light opacity-75 mb-4">Data UMKM akan ditampilkan di sini setelah terdaftar</p>
                <a href="{{ route('login') }}" class="btn btn-outline-light">
                    <i class="fas fa-plus me-2"></i>
                    Daftarkan UMKM
                </a>
            </div>
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-6">
            <a href="{{ route('umkm') }}" class="btn btn-light btn-lg px-5">
                <i class="fas fa-store me-2"></i>
                Lihat Semua UMKM
                <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Wisata Section -->
<section class="wisata-section py-6" id="wisata-section" style="display: none;">
    <div class="container">
        <div class="section-header text-center mb-6">
            <div class="section-badge mb-3">
                <span class="badge bg-gradient-success">DESTINASI WISATA</span>
            </div>
            <h2 class="section-title display-5 fw-bold mb-3">
                Jelajahi <span class="text-gradient-success">Keindahan</span> Kelurahan
            </h2>
            <p class="section-subtitle fs-5 text-muted">
                Temukan keindahan alam dan budaya Kelurahan Susukan yang memukau
            </p>
        </div>
        
        <div class="row g-4" id="wisata-container">
            <!-- Wisata cards will be loaded here -->
        </div>
        
        <!-- Empty State -->
        <div class="text-center mt-6" id="wisata-empty" style="display: none;">
            <div class="empty-state py-5">
                <div class="empty-icon mb-4">
                    <i class="fas fa-mountain fa-4x text-muted opacity-25"></i>
                </div>
                <h4 class="mb-3">Belum Ada Wisata Terdaftar</h4>
                <p class="text-muted mb-4">Destinasi wisata akan ditampilkan di sini setelah terdaftar</p>
                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Wisata
                </a>
            </div>
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-6">
            <a href="{{ route('wisata') }}" class="btn btn-primary btn-lg px-5">
                <i class="fas fa-compass me-2"></i>
                Temukan Semua Wisata
                <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Berita Section -->
<section class="berita-section py-6 bg-light" id="berita-section" style="display: none;">
    <div class="container">
        <div class="section-header text-center mb-6">
            <div class="section-badge mb-3">
                <span class="badge bg-gradient-info">BERITA TERKINI</span>
            </div>
            <h2 class="section-title display-5 fw-bold mb-3">
                Update <span class="text-gradient-info">Kegiatan</span> Kelurahan
            </h2>
            <p class="section-subtitle fs-5 text-muted">
                Ikuti perkembangan terbaru dari Pemerintah Kelurahan Susukan
            </p>
        </div>
        
        <div class="row g-4" id="berita-container">
            <!-- Berita cards will be loaded here -->
        </div>
        
        <!-- Empty State -->
        <div class="text-center mt-6" id="berita-empty" style="display: none;">
            <div class="empty-state py-5">
                <div class="empty-icon mb-4">
                    <i class="fas fa-newspaper fa-4x text-muted opacity-25"></i>
                </div>
                <h4 class="mb-3">Belum Ada Berita</h4>
                <p class="text-muted mb-4">Berita dan kegiatan akan ditampilkan di sini</p>
                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                    <i class="fas fa-plus me-2"></i>
                    Buat Berita
                </a>
            </div>
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-6">
            <a href="{{ route('berita.public') }}" class="btn btn-primary btn-lg px-5">
                <i class="fas fa-newspaper me-2"></i>
                Baca Semua Berita
                <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
    /* CSS Variables */
    :root {
        --primary: #3498db;
        --primary-dark: #2980b9;
        --secondary: #2c3e50;
        --secondary-dark: #1a252f;
        --accent: #e74c3c;
        --accent-dark: #c0392b;
        --light: #f8f9fa;
        --dark: #212529;
        --success: #2ecc71;
        --warning: #f39c12;
        --info: #3498db;
        
        /* Gradients */
        --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        --gradient-secondary: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
        --gradient-accent: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
        --gradient-success: linear-gradient(135deg, var(--success) 0%, #27ae60 100%);
        --gradient-warning: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
        --gradient-info: linear-gradient(135deg, var(--info) 0%, var(--primary-dark) 100%);
        
        /* Shadows */
        --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
        --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.12);
        --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.16);
        --shadow-xl: 0 16px 48px rgba(0, 0, 0, 0.2);
    }

    /* Navbar Modern & Responsive - FIXED */
    .navbar {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
        padding: 0.8rem 0;
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        z-index: 1030;
        /* Pastikan navbar selalu terlihat */
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
    }

    .navbar.scrolled {
        padding: 0.5rem 0;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    /* Mobile menu fixes */
    @media (max-width: 991.98px) {
        .navbar {
            padding: 0.5rem 0;
            /* Pastikan navbar selalu terlihat di mobile */
            opacity: 1 !important;
            visibility: visible !important;
        }

        .navbar-collapse {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            padding: 1rem;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            max-height: calc(100vh - 70px);
            overflow-y: auto;
            z-index: 1020;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Untuk memastikan menu tidak hilang saat transisi */
        .navbar-collapse.collapsing,
        .navbar-collapse.show {
            display: block !important;
        }

        .navbar-nav {
            padding: 0.5rem 0;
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
        }

        .nav-link i {
            width: 24px;
            font-size: 1.1rem;
        }

        /* Login button khusus mobile */
        .btn-login {
            margin-top: 0.5rem;
            padding: 0.8rem 1rem !important;
            justify-content: center;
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

    /* Small Mobile */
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
        }

        .brand-text small {
            font-size: 0.6rem;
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

    /* Landscape Mode */
    @media (max-width: 991.98px) and (orientation: landscape) {
        .navbar-collapse {
            max-height: 300px;
        }
    }

    /* Brand/Logo */
    .navbar-brand {
        padding: 0;
        margin: 0;
        color: #2c3e50;
        transition: all 0.3s ease;
    }

    .navbar-brand:hover {
        transform: translateY(-2px);
    }

    .brand-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #3498db, #2980b9);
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
        color: #2c3e50;
        display: block;
    }

    .brand-text small {
        font-size: 0.7rem;
        color: #7f8c8d;
        letter-spacing: 0.5px;
    }

    /* Navbar Toggler */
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

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(52, 152, 219, 0.8)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* Navigation Links */
    .navbar-nav {
        align-items: center;
        gap: 0.2rem;
    }

    .nav-item {
        position: relative;
    }

    .nav-link {
        color: #4a5568;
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
        color: #718096;
        transition: all 0.3s ease;
    }

    .nav-link:hover {
        color: #3498db;
        background: rgba(52, 152, 219, 0.08);
        transform: translateY(-2px);
    }

    .nav-link:hover i {
        color: #3498db;
        transform: scale(1.1);
    }

    .nav-link.active {
        color: #3498db;
        background: rgba(52, 152, 219, 0.12);
        font-weight: 600;
    }

    .nav-link.active i {
        color: #3498db;
    }

    /* Login Button with Badge */
    .btn-login {
        background: linear-gradient(135deg, #3498db, #2980b9) !important;
        color: white !important;
        padding: 0.7rem 1.8rem !important;
        border-radius: 50px;
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-login i {
        color: white !important;
    }

    .btn-login:hover {
        transform: translateY(-3px) !important;
        box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4);
        background: linear-gradient(135deg, #2980b9, #3498db) !important;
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

    /* Hero Section */
    .hero-section {
        background: var(--gradient-secondary);
        padding: 140px 0 80px;
        position: relative;
        overflow: hidden;
        min-height: 100vh;
        display: flex;
        align-items: center;
        margin-top: 0;
    }

    .hero-pattern {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 30%, rgba(52, 152, 219, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(231, 76, 60, 0.1) 0%, transparent 50%),
            url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%233498db' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    .hero-bg-animation {
        position: absolute;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .circle {
        position: absolute;
        border-radius: 50%;
        filter: blur(40px);
        opacity: 0.1;
    }

    .circle-1 {
        width: 300px;
        height: 300px;
        background: var(--primary);
        top: -150px;
        right: -100px;
        animation: float 20s infinite ease-in-out;
    }

    .circle-2 {
        width: 200px;
        height: 200px;
        background: var(--accent);
        bottom: -100px;
        left: -50px;
        animation: float 25s infinite ease-in-out reverse;
    }

    .circle-3 {
        width: 150px;
        height: 150px;
        background: var(--secondary);
        top: 50%;
        left: 20%;
        animation: float 30s infinite ease-in-out;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -30px) rotate(120deg); }
        66% { transform: translate(-20px, 40px) rotate(240deg); }
    }

    /* Hero Title */
    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: white;
        line-height: 1.2;
        margin-bottom: 1.5rem;
    }

    .text-gradient-primary {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .text-gradient-success {
        background: var(--gradient-success);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .text-gradient-warning {
        background: var(--gradient-warning);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .text-gradient-info {
        background: var(--gradient-info);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Hero Subtitle */
    .hero-subtitle {
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.6;
    }

    /* Hero CTA */
    .hero-cta .btn {
        transition: all 0.3s ease;
    }

    .hero-cta .btn:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    /* Hero Illustration */
    .hero-illustration {
        position: relative;
        height: 100%;
    }

    .main-image {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-xl);
        transform: perspective(1000px) rotateY(-5deg);
        transition: transform 0.5s ease;
    }

    .main-image:hover {
        transform: perspective(1000px) rotateY(0deg);
    }

    .main-image img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .main-image:hover img {
        transform: scale(1.05);
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.3) 0%, transparent 50%);
    }

    /* Loading Animation */
    .loading-animation {
        position: relative;
        height: 60px;
        margin: 0 auto;
    }

    .loading-dots {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        display: flex;
        gap: 12px;
    }

    .dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--gradient-primary);
        animation: loading-bounce 1.4s infinite ease-in-out both;
    }

    .dot-1 { animation-delay: -0.32s; }
    .dot-2 { animation-delay: -0.16s; }
    .dot-3 { animation-delay: 0s; }
    .dot-4 { animation-delay: 0.16s; }

    @keyframes loading-bounce {
        0%, 80%, 100% { transform: scale(0); }
        40% { transform: scale(1); }
    }

    /* Sections */
    .py-6 { padding: 6rem 0; }
    .min-vh-100 { min-height: 100vh; }

    .section-header {
        margin-bottom: 4rem;
    }

    .section-badge {
        margin-bottom: 1.5rem;
    }

    .section-title {
        margin-bottom: 1.5rem;
    }

    .section-subtitle {
        margin-bottom: 2rem;
        color: #6c757d;
    }

    /* Statistics Cards */
    .stats-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        text-align: center;
        box-shadow: var(--shadow-md);
        transition: all 0.4s ease;
        border: 2px solid transparent;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
        border-radius: 20px 20px 0 0;
    }

    .stats-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
        border-color: rgba(52, 152, 219, 0.2);
    }

    .stats-number {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Live Indicator */
    .live-indicator {
        background: var(--dark);
        border: 2px solid rgba(52, 152, 219, 0.3);
        backdrop-filter: blur(10px);
    }

    .live-dot {
        width: 8px;
        height: 8px;
        background: var(--success);
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    /* Features Grid */
    .feature-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 1.5rem;
        background: white;
        border-radius: 15px;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        height: 100%;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .feature-content h5 {
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    /* About Visual */
    .main-visual {
        position: relative;
        height: 400px;
    }

    .main-visual img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .main-visual:hover img {
        transform: scale(1.05);
    }

    .visual-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.3) 0%, transparent 50%);
        border-radius: 20px;
    }

    /* Cards */
    .product-card {
        position: relative;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        height: 100%;
        box-shadow: var(--shadow-md);
        transition: all 0.4s ease;
        border: 2px solid transparent;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
        border-color: rgba(52, 152, 219, 0.2);
    }

    .card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 2;
        padding: 8px 16px;
        font-weight: 700;
        border-radius: 30px;
        font-size: 0.75rem;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .card-image {
        height: 200px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .product-card:hover .card-image {
        transform: scale(1.1);
    }

    .card-body {
        padding: 1.5rem;
        flex: 1;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        color: var(--secondary);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 3rem;
    }

    .card-description {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 4.5rem;
        margin-bottom: 1rem;
    }

    .card-meta {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(0,0,0,0.1);
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--secondary);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .meta-item i {
        width: 20px;
        color: var(--primary);
    }

    .meta-item .badge {
        padding: 0.35rem 0.65rem;
        font-size: 0.75rem;
    }

    .card-footer {
        background: none;
        border-top: 1px solid rgba(0,0,0,0.1);
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-sm {
        padding: 0.4rem 0.8rem;
        font-size: 0.875rem;
    }

    /* Empty States */
    .empty-state {
        padding: 3rem 1rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        border: 2px dashed rgba(255, 255, 255, 0.1);
    }

    .empty-icon {
        color: rgba(255, 255, 255, 0.1);
    }

    /* Mobile Responsive untuk konten */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }
        
        .hero-cta {
            flex-direction: column;
        }
        
        .hero-cta .btn {
            width: 100%;
        }
        
        .py-6 {
            padding: 3rem 0;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .stats-card {
            padding: 1.5rem 1rem;
        }
        
        .stats-number {
            font-size: 2.5rem;
        }
        
        .feature-card {
            padding: 1rem;
        }
        
        .feature-icon {
            width: 50px;
            height: 50px;
            font-size: 1.3rem;
        }
        
        .main-image img,
        .main-visual img {
            height: 300px;
        }
    }

    /* Small Mobile */
    @media (max-width: 576px) {
        .hero-title {
            font-size: 1.8rem;
        }
        
        .hero-subtitle {
            font-size: 1rem !important;
        }
        
        .section-title {
            font-size: 1.5rem;
        }
        
        .section-subtitle {
            font-size: 0.95rem !important;
        }
        
        .stats-number {
            font-size: 2rem;
        }
        
        .stats-card h5 {
            font-size: 1rem;
        }
        
        .stats-card p {
            font-size: 0.85rem;
        }
        
        .feature-content h5 {
            font-size: 0.95rem;
        }
        
        .feature-content p {
            font-size: 0.8rem;
        }
        
        .main-image img,
        .main-visual img {
            height: 250px;
        }
        
        .card-title {
            font-size: 1.1rem;
        }
        
        .card-description {
            font-size: 0.85rem;
        }
        
        .btn-lg {
            padding: 0.8rem 1rem !important;
            font-size: 0.9rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const API_BASE_URL = '/api/public';
        const navbar = document.getElementById('mainNavbar');
        const navbarToggler = document.querySelector('.navbar-toggler');
        const navbarCollapse = document.getElementById('navbarPublic');
        const navLinks = document.querySelectorAll('.nav-link:not(.btn-login)');
        
        // Pastikan navbar selalu terlihat di awal
        if (navbar) {
            navbar.style.opacity = '1';
            navbar.style.visibility = 'visible';
            navbar.style.transform = 'translateY(0)';
        }
        
        // Scroll effect dengan penanganan yang lebih baik
        function handleScroll() {
            if (!navbar) return;
            
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }
        
        window.addEventListener('scroll', handleScroll);
        
        // Initialize Bootstrap collapse dengan penanganan error
        let bsCollapse = null;
        if (navbarCollapse && typeof bootstrap !== 'undefined') {
            try {
                bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                    toggle: false
                });
            } catch (e) {
                console.warn('Bootstrap collapse initialization failed:', e);
            }
        }
        
        // Toggle menu saat tombol diklik
        if (navbarToggler && navbarCollapse) {
            navbarToggler.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                if (navbarCollapse.classList.contains('show')) {
                    if (bsCollapse) {
                        bsCollapse.hide();
                    } else {
                        navbarCollapse.classList.remove('show');
                    }
                } else {
                    if (bsCollapse) {
                        bsCollapse.show();
                    } else {
                        navbarCollapse.classList.add('show');
                    }
                }
            });
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!navbar) return;
            
            const isNavbar = navbar.contains(event.target);
            const isToggler = navbarToggler?.contains(event.target);
            
            if (!isNavbar && !isToggler && navbarCollapse?.classList.contains('show')) {
                if (bsCollapse) {
                    bsCollapse.hide();
                } else {
                    navbarCollapse.classList.remove('show');
                }
            }
        });
        
        // Close mobile menu when clicking a link
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 992 && navbarCollapse?.classList.contains('show')) {
                    if (bsCollapse) {
                        bsCollapse.hide();
                    } else {
                        navbarCollapse.classList.remove('show');
                    }
                }
            });
        });
        
        // Prevent body scroll when mobile menu is open
        if (navbarCollapse) {
            navbarCollapse.addEventListener('show.bs.collapse', function() {
                if (window.innerWidth < 992) {
                    document.body.style.overflow = 'hidden';
                }
            });
            
            navbarCollapse.addEventListener('hidden.bs.collapse', function() {
                document.body.style.overflow = '';
            });
        }
        
        // Handle resize dengan debounce
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (window.innerWidth >= 992) {
                    document.body.style.overflow = '';
                    if (navbarCollapse?.classList.contains('show')) {
                        if (bsCollapse) {
                            bsCollapse.hide();
                        } else {
                            navbarCollapse.classList.remove('show');
                        }
                    }
                }
            }, 250);
        });
        
        // Format numbers
        function formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }
        
        // Format price
        function formatPrice(price) {
            if (!price) return 'Gratis';
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(price);
        }
        
        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
        
        // Get RT/RW display
        function getRtRwDisplay(rt, rw) {
            let display = [];
            if (rw && rw.nomor_rw) {
                display.push(`RW ${rw.nomor_rw}`);
            }
            if (rt && rt.nomor_rt) {
                display.push(`RT ${rt.nomor_rt}`);
            }
            return display.join(' / ') || 'RW 00 / RT 00';
        }
        
        // Animated counter
        function animateCounter(element, target, duration = 2000) {
            let start = 0;
            const increment = target / (duration / 16);
            
            function updateCounter() {
                start += increment;
                if (start < target) {
                    element.textContent = formatNumber(Math.floor(start));
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = formatNumber(target);
                }
            }
            
            updateCounter();
        }
        
        // Display statistics
        function displayStats(umkmCount, wisataCount, beritaCount) {
            const container = document.getElementById('statistik-container');
            
            const stats = [
                {
                    icon: 'fas fa-store',
                    value: umkmCount,
                    label: 'UMKM Terdaftar',
                    description: 'Usaha mikro kecil menengah aktif'
                },
                {
                    icon: 'fas fa-mountain',
                    value: wisataCount,
                    label: 'Destinasi Wisata',
                    description: 'Lokasi wisata desa'
                },
                {
                    icon: 'fas fa-calendar-check',
                    value: beritaCount,
                    label: 'Kegiatan Aktif',
                    description: 'Program yang berjalan'
                },
                {
                    icon: 'fas fa-users',
                    value: 1250,
                    label: 'Warga Terdaftar',
                    description: 'Penduduk terdaftar'
                },
                {
                    icon: 'fas fa-chart-line',
                    value: 100000000,
                    label: 'Nilai Transaksi',
                    description: 'Total transaksi tahun ini',
                    isPrice: true
                },
                {
                    icon: 'fas fa-seedling',
                    value: 85,
                    label: 'Digitalisasi',
                    description: 'Tingkat adopsi teknologi',
                    suffix: '%'
                }
            ];
            
            container.innerHTML = stats.map((stat, index) => `
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="${index * 100}">
                    <div class="stats-card">
                        <div class="stats-icon mb-3">
                            <i class="${stat.icon} fa-3x text-primary"></i>
                        </div>
                        <div class="stats-number" id="stat-${index}">
                            ${stat.isPrice ? formatPrice(stat.value) : formatNumber(stat.value)}${stat.suffix || ''}
                        </div>
                        <h5 class="fw-bold mb-2">${stat.label}</h5>
                        <p class="text-muted mb-0">${stat.description}</p>
                    </div>
                </div>
            `).join('');
            
            // Animate counters
            setTimeout(() => {
                stats.forEach((stat, index) => {
                    if (!stat.isPrice && index !== 5) {
                        const element = document.getElementById(`stat-${index}`);
                        if (element) {
                            animateCounter(element, stat.value);
                        }
                    }
                });
            }, 500);
            
            // Update time
            const updateTime = document.getElementById('update-time');
            if (updateTime) {
                const now = new Date();
                updateTime.textContent = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        }
        
        // Display UMKM
        function displayUmkm(umkmData) {
            const container = document.getElementById('umkm-container');
            const emptyState = document.getElementById('umkm-empty');
            
            if (!umkmData || umkmData.length === 0) {
                container.innerHTML = '';
                emptyState.style.display = 'block';
                return;
            }
            
            emptyState.style.display = 'none';
            
            const featuredUmkm = umkmData.slice(0, 3);
            container.innerHTML = featuredUmkm.map((umkm, index) => {
                const rt = umkm.user?.rt;
                const rw = umkm.user?.rt?.rw;
                const rtRwDisplay = getRtRwDisplay(rt, rw);
                
                return `
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="${index * 200}">
                    <div class="product-card">
                        <div class="card-badge bg-gradient-warning text-dark">
                            <i class="fas fa-star me-1"></i> UMKM
                        </div>
                        
                        <div class="position-relative overflow-hidden" style="height: 200px;">
                            <img src="${umkm.foto ? `/storage/${umkm.foto}` : 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80'}"
                                 class="card-image" alt="${umkm.nama_usaha}" loading="lazy">
                            ${umkm.harga ? `
                            <div class="position-absolute bottom-0 end-0 m-3">
                                <span class="badge bg-dark text-white px-3 py-2">
                                    ${formatPrice(umkm.harga)}
                                </span>
                            </div>
                            ` : ''}
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title">${umkm.nama_usaha || 'UMKM Desa'}</h5>
                            <p class="card-description">
                                ${umkm.deskripsi ? (umkm.deskripsi.length > 120 ? umkm.deskripsi.substring(0, 120) + '...' : umkm.deskripsi) : 'Deskripsi tidak tersedia'}
                            </p>
                            
                            <div class="card-meta">
                                <div class="meta-item">
                                    <i class="fas fa-user"></i>
                                    <span>${umkm.pemilik || umkm.user?.name || 'Warga'}</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>${rtRwDisplay}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <a href="{{ route('umkm') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i> Detail
                            </a>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                ${formatDate(umkm.created_at)}
                            </small>
                        </div>
                    </div>
                </div>
            `}).join('');
            
            document.getElementById('umkm-section').style.display = 'block';
        }
        
        // Display Wisata
        function displayWisata(wisataData) {
            const container = document.getElementById('wisata-container');
            const emptyState = document.getElementById('wisata-empty');
            
            if (!wisataData || wisataData.length === 0) {
                container.innerHTML = '';
                emptyState.style.display = 'block';
                return;
            }
            
            emptyState.style.display = 'none';
            
            const featuredWisata = wisataData.slice(0, 3);
            container.innerHTML = featuredWisata.map((wisata, index) => {
                const rt = wisata.user?.rt;
                const rw = wisata.user?.rt?.rw;
                const rtRwDisplay = getRtRwDisplay(rt, rw);
                
                return `
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="${index * 200}">
                    <div class="product-card">
                        <div class="card-badge bg-gradient-success text-white">
                            <i class="fas fa-leaf me-1"></i> WISATA
                        </div>
                        
                        <div class="position-relative overflow-hidden" style="height: 200px;">
                            <img src="${wisata.foto ? `/storage/${wisata.foto}` : 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80'}"
                                 class="card-image" alt="${wisata.nama_wisata}" loading="lazy">
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title">${wisata.nama_wisata || 'Wisata Desa'}</h5>
                            <p class="card-description">
                                ${wisata.deskripsi ? (wisata.deskripsi.length > 120 ? wisata.deskripsi.substring(0, 120) + '...' : wisata.deskripsi) : 'Deskripsi tidak tersedia'}
                            </p>
                            
                            <div class="card-meta">
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>${wisata.lokasi || 'Lokasi tidak tersedia'}</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-user"></i>
                                    <span>Pengelola: ${wisata.user?.name || 'Pemerintah Desa'}</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-location-dot"></i>
                                    <span class="badge bg-primary">${rtRwDisplay}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <a href="{{ route('wisata') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-directions me-1"></i> Lihat
                            </a>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                ${formatDate(wisata.created_at)}
                            </small>
                        </div>
                    </div>
                </div>
            `}).join('');
            
            document.getElementById('wisata-section').style.display = 'block';
        }
        
        // Display Berita
        function displayBerita(beritaData) {
            const container = document.getElementById('berita-container');
            const emptyState = document.getElementById('berita-empty');
            
            if (!beritaData || beritaData.length === 0) {
                container.innerHTML = '';
                emptyState.style.display = 'block';
                return;
            }
            
            emptyState.style.display = 'none';
            
            const sortedBerita = [...beritaData].sort((a, b) => 
                new Date(b.tanggal || b.created_at) - new Date(a.tanggal || a.created_at)
            );
            
            const featuredBerita = sortedBerita.slice(0, 3);
            container.innerHTML = featuredBerita.map((berita, index) => {
                const rt = berita.user?.rt;
                const rw = berita.user?.rt?.rw;
                const rtRwDisplay = getRtRwDisplay(rt, rw);
                
                return `
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="${index * 200}">
                    <div class="product-card">
                        <div class="card-badge bg-gradient-info text-white">
                            <i class="fas fa-newspaper me-1"></i> BERITA
                        </div>
                        
                        <div class="position-relative overflow-hidden" style="height: 200px;">
                            <img src="${berita.foto ? `/storage/${berita.foto}` : 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80'}"
                                 class="card-image" alt="${berita.judul}" loading="lazy">
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title">${berita.judul || 'Berita Desa'}</h5>
                            <p class="card-description">
                                ${berita.isi ? (berita.isi.length > 120 ? berita.isi.substring(0, 120) + '...' : berita.isi) : 'Konten tidak tersedia'}
                            </p>
                            
                            <div class="card-meta">
                                <div class="meta-item">
                                    <i class="fas fa-user"></i>
                                    <span>Diposting oleh: ${berita.user?.name || 'Admin'}</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-location-dot"></i>
                                    <span class="badge bg-primary">${rtRwDisplay}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <a href="{{ route('berita.public') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-book-open me-1"></i> Baca
                            </a>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                ${formatDate(berita.tanggal || berita.created_at)}
                            </small>
                        </div>
                    </div>
                </div>
            `}).join('');
            
            document.getElementById('berita-section').style.display = 'block';
        }
        
        // Load all data
        async function loadAllData() {
            try {
                const loadingState = document.getElementById('loading-state');
                
                // Load data in parallel
                const [umkmRes, wisataRes, beritaRes] = await Promise.all([
                    fetch(`${API_BASE_URL}/umkm`).catch(() => null),
                    fetch(`${API_BASE_URL}/wisata`).catch(() => null),
                    fetch(`${API_BASE_URL}/berita`).catch(() => null)
                ]);
                
                // Parse responses
                let umkmData = [], wisataData = [], beritaData = [];
                
                if (umkmRes?.ok) {
                    const data = await umkmRes.json();
                    umkmData = data.data || data || [];
                }
                
                if (wisataRes?.ok) {
                    const data = await wisataRes.json();
                    wisataData = data.data || data || [];
                }
                
                if (beritaRes?.ok) {
                    const data = await beritaRes.json();
                    beritaData = data.data || data || [];
                }
                
                // Get counts
                const umkmCount = umkmData.length || 0;
                const wisataCount = wisataData.length || 0;
                const beritaCount = beritaData.length || 0;
                
                // Hide loading
                if (loadingState) {
                    loadingState.style.display = 'none';
                }
                
                // Display data with animations
                displayStats(umkmCount, wisataCount, beritaCount);
                displayUmkm(umkmData);
                displayWisata(wisataData);
                displayBerita(beritaData);
                
                // Initialize AOS
                if (typeof AOS !== 'undefined') {
                    AOS.init({
                        duration: 1000,
                        once: true,
                        offset: 100
                    });
                }
                
            } catch (error) {
                console.error('Error loading data:', error);
                const loadingState = document.getElementById('loading-state');
                if (loadingState) {
                    loadingState.innerHTML = `
                        <div class="container text-center py-5">
                            <div class="error-state">
                                <i class="fas fa-exclamation-triangle fa-4x text-danger mb-4"></i>
                                <h4 class="text-danger mb-3">Gagal Memuat Data</h4>
                                <p class="text-muted mb-4">Silakan coba lagi atau hubungi administrator</p>
                                <button class="btn btn-primary" onclick="location.reload()">
                                    <i class="fas fa-sync-alt me-2"></i> Muat Ulang
                                </button>
                            </div>
                        </div>
                    `;
                }
            }
        }
        
        // Start loading data
        loadAllData();
    });
</script>
@endpush