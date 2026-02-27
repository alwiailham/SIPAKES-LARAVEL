@extends('landing.layouts.app')

@section('title', 'Berita & Kegiatan - SIPAKES')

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
        background-color: #0a0a0a !important;
        color: var(--text-light) !important;
        padding-top: 76px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    }

    /* ========== HERO SECTION ========== */
    .hero-section {
        background: linear-gradient(135deg, rgba(10, 10, 10, 0.95), rgba(52, 152, 219, 0.85)), 
                    url('https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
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
    .news-card {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        color: #ffffff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .news-card:not(.stats-card):hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(52, 152, 219, 0.3);
        border-color: var(--primary-blue);
    }

    .news-card .card-body {
        background: #1a1a1a;
    }

    .news-card h5, .news-card h4, .news-card h3 {
        color: #ffffff;
    }

    .agenda-card {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        color: #ffffff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .agenda-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
        border-color: var(--primary-blue);
    }

    .agenda-card .card-body {
        background: #1a1a1a;
    }

    .agenda-card h5 {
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
        right: 15px;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: white;
        background: var(--gradient-primary);
        backdrop-filter: blur(10px);
        z-index: 1;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .featured-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: linear-gradient(45deg, #e74c3c, #e67e22);
        color: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .rt-badge {
        background: rgba(52, 152, 219, 0.15);
        color: var(--primary-blue);
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 500;
        border: 1px solid rgba(52, 152, 219, 0.3);
        display: inline-block;
    }

    /* ========== IMAGE STYLES ========== */
    .news-image {
        height: 220px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        border-bottom: 1px solid #2d2d2d;
    }

    .news-card:hover .news-image {
        transform: scale(1.05);
    }

    .image-wrapper {
        overflow: hidden;
        position: relative;
    }

    /* ========== SEARCH SECTION ========== */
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
        border-right: none !important;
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

    .btn-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--text-light);
        transition: all 0.3s ease;
    }

    .btn-light:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        color: white;
    }

    /* ========== SIDEBAR ========== */
    .news-sidebar {
        background: #1a1a1a;
        border: 1px solid #2d2d2d;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    .news-sidebar .card-header {
        background: transparent;
        border-bottom: 1px solid #2d2d2d;
        padding: 1.5rem 1.5rem 0.75rem;
    }

    .news-sidebar .card-title {
        color: #ffffff;
    }

    .news-sidebar .list-group-item {
        background: transparent;
        border: none;
        border-bottom: 1px solid #2d2d2d;
        color: #e0e0e0;
        transition: all 0.3s ease;
        padding: 1rem 1.5rem;
    }

    .news-sidebar .list-group-item:last-child {
        border-bottom: none;
    }

    .news-sidebar .list-group-item:hover {
        background: rgba(52, 152, 219, 0.1);
        padding-left: 2rem;
    }

    .news-sidebar .list-group-item h6 {
        color: #ffffff;
    }

    .news-sidebar .card-footer {
        background: transparent;
        border-top: 1px solid #2d2d2d;
        padding: 1rem 1.5rem 1.5rem;
    }

    /* ========== AGENDA DATE ========== */
    .agenda-date {
        background: var(--gradient-primary);
        color: white;
        padding: 20px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .agenda-date::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(45deg);
    }

    .agenda-day {
        font-size: 32px;
        font-weight: 700;
        line-height: 1;
        position: relative;
        z-index: 1;
    }

    .agenda-month {
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.9;
        position: relative;
        z-index: 1;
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

    /* ========== EMPTY STATE ========== */
    .empty-state {
        background: #1a1a1a;
        border: 2px dashed #2d2d2d;
        border-radius: 15px;
        padding: 3rem;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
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

    .section-bg-dark {
        background: rgba(0, 0, 0, 0.3);
    }

    /* ========== CTA SECTION ========== */
    .cta-section {
        background: linear-gradient(135deg, rgba(52, 152, 219, 0.95), rgba(41, 128, 185, 0.95));
        color: white;
        padding: 60px 0;
    }

    .cta-section h3, .cta-section p {
        color: white;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .hero-section {
            padding: 80px 0 60px;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .news-image {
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

    .text-white {
        color: #ffffff !important;
    }

    .text-warning {
        color: #f39c12 !important;
    }

    /* ========== BORDER COLORS ========== */
    .border-primary {
        border-color: var(--primary-blue) !important;
    }

    .border-warning {
        border-color: #f39c12 !important;
    }

    .border-dark {
        border-color: #2d2d2d !important;
    }

    /* ========== BACKGROUND COLORS ========== */
    .bg-primary {
        background: var(--gradient-primary) !important;
    }

    .bg-dark {
        background: #1a1a1a !important;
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
                        <i class="fas fa-newspaper me-2"></i>Informasi Terkini
                    </span>
                    <h1 class="display-5 fw-bold mb-3 text-white">Berita & Kegiatan Desa</h1>
                    <p class="lead mb-4 text-white opacity-90">
                        Temukan informasi terbaru tentang perkembangan, kegiatan, dan program pemerintah desa yang dapat Anda ikuti.
                    </p>
                </div>
                
                <nav class="breadcrumb-custom">
                    <a href="{{ route('branda') }}">
                        <i class="fas fa-home me-2"></i> Beranda
                    </a>
                    <span class="separator">/</span>
                    <span class="active">
                        <i class="fas fa-newspaper me-2"></i> Berita & Kegiatan
                    </span>
                </nav>
            </div>
            
            <div class="col-lg-4">
                <div class="stats-card border-0 p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3">
                                <div class="mb-2">
                                    <i class="fas fa-calendar-alt fs-2 text-primary"></i>
                                </div>
                                <h6 class="mb-1">Update Terakhir</h6>
                                <p class="mb-0 small text-muted">
                                    @if(isset($berita) && $berita->count() > 0)
                                        {{ \Carbon\Carbon::parse($berita->first()->tanggal)->translatedFormat('d F Y') }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3">
                                <div class="mb-2">
                                    <i class="fas fa-file-alt fs-2 text-primary"></i>
                                </div>
                                <h6 class="mb-1">Total Berita</h6>
                                <p class="mb-0 small text-muted">{{ isset($berita) ? $berita->count() : 0 }} Artikel</p>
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
                               id="searchBerita" 
                               placeholder="Cari berita, kegiatan, atau informasi...">
                    </div>
                </div>
                <div class="col-lg-5 col-md-6">
                    <select class="form-select" id="filterKategori">
                        <option value="all">Semua Kategori</option>
                        <option value="berita">Berita</option>
                        <option value="kegiatan">Kegiatan</option>
                        <option value="pengumuman">Pengumuman</option>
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

<!-- Berita Utama -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5 fade-in-up">
            <div class="col-12 mb-4">
                <h2 class="section-title">
                    <i class="fas fa-star text-warning me-3"></i>Berita Utama
                </h2>
            </div>
            
            <!-- Featured News -->
            <div class="col-lg-8 mb-4 mb-lg-0">
                @if(isset($berita) && $berita->count() > 0)
                    @php
                        $featured = $berita->first();
                        $category = detectCategory($featured);
                    @endphp
                <div class="news-card">
                    <div class="row g-0">
                        <div class="col-md-6 position-relative overflow-hidden">
                            <img src="{{ $featured->foto ? asset('storage/' . $featured->foto) : 'https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80' }}" 
                                 class="img-fluid h-100 w-100 news-image" alt="{{ $featured->judul }}">
                            <div class="featured-badge">
                                <i class="fas fa-crown me-2"></i> Utama
                            </div>
                            <div class="category-badge">
                                <i class="fas fa-tag me-1"></i> {{ ucfirst($category) }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card-body p-4 d-flex flex-column h-100">
                                <div class="mb-3">
                                    <span class="rt-badge mb-2 d-inline-block">
                                        <i class="fas fa-home me-1"></i>
                                        @if($featured->user && $featured->user->rt)
                                            RT {{ $featured->user->rt->nomor_rt }}/RW {{ $featured->user->rt->rw->nomor_rw ?? '-' }}
                                        @else
                                            Desa
                                        @endif
                                    </span>
                                    <small class="text-muted d-block">
                                        <i class="far fa-calendar me-1"></i> 
                                        {{ \Carbon\Carbon::parse($featured->tanggal)->translatedFormat('d F Y') }}
                                    </small>
                                </div>
                                
                                <h3 class="card-title mb-3">{{ $featured->judul }}</h3>
                                
                                <p class="card-text flex-grow-1 text-muted">
                                    {{ Str::limit(strip_tags($featured->isi), 180) }}
                                </p>
                                
                                <div class="mt-3 pt-3 border-top border-dark">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-dark rounded-circle p-2 me-2">
                                                    <i class="fas fa-user text-primary"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Penulis</small>
                                                    <small class="fw-semibold">{{ $featured->user->name ?? 'Admin Desa' }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <a href="{{ route('berita.detail', $featured->id) }}" class="btn btn-primary px-4 py-2">
                                        <i class="fas fa-book-reader me-2"></i> Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h4 class="text-muted mb-2">Belum ada berita utama</h4>
                    <p class="text-muted mb-0">Berita utama akan ditampilkan di sini</p>
                </div>
                @endif
            </div>
            
            <!-- Sidebar Berita Terbaru -->
            <div class="col-lg-4">
                <div class="news-sidebar sticky-top" style="top: 100px;">
                    <div class="card-header">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <div class="bg-primary rounded-circle p-2 me-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <span>Berita Terbaru</span>
                        </h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @if(isset($berita) && $berita->count() > 0)
                            @foreach($berita->take(5) as $item)
                            @php
                                $category = detectCategory($item);
                            @endphp
                            <a href="{{ route('berita.detail', $item->id) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <div class="bg-dark rounded p-2 me-3">
                                            <i class="fas fa-newspaper text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ Str::limit($item->judul, 40) }}</h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($item->tanggal)->diffForHumans() }}
                                            </small>
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1" style="font-size: 10px;">
                                                {{ ucfirst($category) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">Belum ada berita</p>
                        </div>
                        @endif
                    </div>
                    <div class="card-footer">
                        <a href="#berita-container" class="btn btn-outline-primary btn-sm w-100">
                            Lihat Semua Berita <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Semua Berita -->
        <div class="row mb-5 fade-in-up">
            <div class="col-12">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                    <h2 class="section-title mb-0">
                        <i class="fas fa-newspaper text-primary me-3"></i>Semua Berita & Kegiatan
                    </h2>
                    <div class="d-flex align-items-center">
                        <span class="me-2 text-muted">Urutkan:</span>
                        <select class="form-select form-select-sm" style="width: auto; background: #2d2d2d; color: white; border-color: #3d3d3d;" id="sortBerita">
                            <option value="terbaru" selected>Terbaru</option>
                            <option value="terlama">Terlama</option>
                            <option value="judul_asc">Judul (A-Z)</option>
                            <option value="judul_desc">Judul (Z-A)</option>
                        </select>
                    </div>
                </div>
                
                <div class="row g-4" id="berita-container">
                    @if(isset($berita) && $berita->count() > 0)
                        @foreach($berita as $item)
                            @php
                                $category = detectCategory($item);
                            @endphp
                        <div class="col-xl-3 col-lg-4 col-md-6 berita-item" data-category="{{ $category }}">
                            <div class="news-card h-100">
                                <div class="image-wrapper">
                                    <img src="{{ $item->foto ? asset('storage/' . $item->foto) : 'https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80' }}" 
                                         class="card-img-top news-image" alt="{{ $item->judul }}">
                                    <div class="category-badge">
                                        {{ ucfirst($category) }}
                                    </div>
                                </div>
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="mb-3">
                                        <span class="rt-badge mb-2 d-inline-block">
                                            @if($item->user && $item->user->rt)
                                                RT {{ $item->user->rt->nomor_rt }}
                                            @else
                                                Desa
                                            @endif
                                        </span>
                                        <small class="text-muted d-block">
                                            <i class="far fa-calendar me-1"></i> 
                                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                        </small>
                                    </div>
                                    <h5 class="card-title mb-3">{{ Str::limit($item->judul, 50) }}</h5>
                                    <p class="card-text text-muted mb-4 flex-grow-1">
                                        {{ Str::limit(strip_tags($item->isi), 80) }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-dark rounded-circle p-1 me-2">
                                                <i class="fas fa-user text-primary" style="font-size: 12px;"></i>
                                            </div>
                                            <small class="text-muted">{{ $item->user->name ?? 'Admin' }}</small>
                                        </div>
                                        <a href="{{ route('berita.detail', $item->id) }}" class="text-primary text-decoration-none small fw-semibold">
                                            Baca <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fas fa-newspaper"></i>
                            <h4 class="text-muted mb-2">Belum ada berita</h4>
                            <p class="text-muted mb-3">Silakan kembali nanti untuk melihat berita terbaru</p>
                            <button class="btn btn-primary" onclick="location.reload()">
                                <i class="fas fa-sync-alt me-2"></i> Refresh
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistik -->
<section class="py-5 section-bg-dark">
    <div class="container">
        <h2 class="section-title text-center mb-5">
            <i class="fas fa-chart-bar text-primary me-3"></i>Statistik Berita
        </h2>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stats-card text-center h-100 p-4">
                    <div class="stats-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <h2 class="display-4 fw-bold mb-2 text-primary">
                        {{ isset($berita) ? $berita->count() : 0 }}
                    </h2>
                    <h5 class="mb-2">Total Berita</h5>
                    <p class="text-muted mb-0">Berita yang telah diterbitkan</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stats-card text-center h-100 p-4">
                    <div class="stats-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h2 class="display-4 fw-bold mb-2 text-primary">
                        {{ isset($berita) ? $berita->where('tanggal', '>=', \Carbon\Carbon::now()->startOfMonth())->count() : 0 }}
                    </h2>
                    <h5 class="mb-2">Bulan Ini</h5>
                    <p class="text-muted mb-0">Berita diterbitkan bulan ini</p>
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

        // Search functionality
        const searchInput = document.getElementById('searchBerita');
        const filterCategory = document.getElementById('filterKategori');
        const searchButton = document.getElementById('searchButton');
        const sortBerita = document.getElementById('sortBerita');
        const beritaItems = document.querySelectorAll('.berita-item');
        
        function filterAndSearch() {
            const searchTerm = searchInput.value.toLowerCase();
            const category = filterCategory.value;
            
            beritaItems.forEach(item => {
                const title = item.querySelector('.card-title').textContent.toLowerCase();
                const description = item.querySelector('.card-text').textContent.toLowerCase();
                const itemCategory = item.dataset.category;
                
                const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
                const matchesCategory = category === 'all' || itemCategory === category;
                
                if (matchesSearch && matchesCategory) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
        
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
        
        searchInput.addEventListener('input', debounce(filterAndSearch, 500));
        filterCategory.addEventListener('change', filterAndSearch);
        searchButton.addEventListener('click', filterAndSearch);
        
        // Sorting functionality
        sortBerita.addEventListener('change', function() {
            const container = document.getElementById('berita-container');
            const items = Array.from(beritaItems).filter(item => item.style.display !== 'none');
            
            items.sort((a, b) => {
                const titleA = a.querySelector('.card-title').textContent.toLowerCase();
                const titleB = b.querySelector('.card-title').textContent.toLowerCase();
                const dateA = new Date(a.querySelector('.text-muted i.fa-calendar').parentNode.textContent.trim());
                const dateB = new Date(b.querySelector('.text-muted i.fa-calendar').parentNode.textContent.trim());
                
                switch(this.value) {
                    case 'terbaru':
                        return dateB - dateA;
                    case 'terlama':
                        return dateA - dateB;
                    case 'judul_asc':
                        return titleA.localeCompare(titleB);
                    case 'judul_desc':
                        return titleB.localeCompare(titleA);
                    default:
                        return 0;
                }
            });
            
            // Clear container
            container.innerHTML = '';
            
            // Append sorted items
            items.forEach(item => {
                container.appendChild(item);
            });
        });
        
        // Smooth scroll for anchor links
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
        
        // Add loading animation to cards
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
    });
</script>
@endpush

@php
    // Helper function untuk deteksi kategori
    function detectCategory($berita)
    {
        if (!isset($berita->judul)) {
            return 'berita';
        }
        
        $judul = strtolower($berita->judul);
        
        if (str_contains($judul, 'pelatihan') || 
            str_contains($judul, 'bimbingan') || 
            str_contains($judul, 'gotong') || 
            str_contains($judul, 'kerja bakti') ||
            str_contains($judul, 'kegiatan') ||
            str_contains($judul, 'acara')) {
            return 'kegiatan';
        } else if (str_contains($judul, 'pengumuman') || 
                   str_contains($judul, 'info') ||
                   str_contains($judul, 'edaran')) {
            return 'pengumuman';
        } else {
            return 'berita';
        }
    }
@endphp