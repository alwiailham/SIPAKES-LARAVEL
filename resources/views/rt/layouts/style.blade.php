<style>
    :root {
        --primary-color: #4361ee;
        --primary-light: #4cc9f0;
        --primary-dark: #3a0ca3;
        --secondary-color: #7209b7;
        --success-color: #4ade80;
        --warning-color: #fbbf24;
        --danger-color: #f87171;
        --info-color: #60a5fa;
        --light-color: #f8fafc;
        --dark-color: #1e293b;
        --sidebar-width: 260px;
        --sidebar-collapsed: 80px;
        --topbar-height: 64px;
        --mobile-nav-height: 56px;
        --border-radius: 12px;
        --border-radius-sm: 8px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        height: 100%;
        overflow-x: hidden;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
        color: #334155;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    /* ============ GLOBAL LOADING ============ */
    .global-loading {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(4px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    .loading-content {
        text-align: center;
    }

    .loading-content .spinner-border {
        width: 3rem;
        height: 3rem;
    }

    .loading-content p {
        color: #334155;
        font-weight: 500;
        margin-top: 1rem;
    }

    /* ============ MOBILE NAVBAR ============ */
    .mobile-navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: var(--mobile-nav-height);
        background: white;
        z-index: 1050;
        box-shadow: var(--shadow-sm);
        display: none;
        align-items: center;
        padding: 0 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .mobile-navbar .container-fluid {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0;
        width: 100%;
    }

    .mobile-navbar .sidebar-toggle-btn,
    .mobile-navbar .user-toggle-btn {
        width: 40px;
        height: 40px;
        padding: 0;
        border-radius: var(--border-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: white;
        color: #64748b;
        transition: var(--transition);
    }

    .mobile-navbar .sidebar-toggle-btn:hover,
    .mobile-navbar .user-toggle-btn:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: var(--primary-color);
    }

    .mobile-navbar .navbar-brand {
        display: flex;
        align-items: center;
        font-weight: 600;
        color: var(--primary-color);
        font-size: 1.1rem;
        text-decoration: none;
    }

    .mobile-navbar .navbar-brand i {
        color: var(--primary-color);
    }

    .mobile-navbar .brand-text {
        margin-left: 0.5rem;
        color: var(--primary-color);
    }

    /* ============ APP CONTAINER ============ */
    .app-container {
        display: flex;
        min-height: 100vh;
        position: relative;
        transition: var(--transition);
        width: 100%;
    }

    @media (min-width: 992px) {
        .app-container {
            padding-top: 0;
        }
    }

    /* ============ SIDEBAR ============ */
    .app-sidebar {
        width: var(--sidebar-width);
        background: linear-gradient(180deg, var(--dark-color) 0%, #0f172a 100%);
        color: white;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        z-index: 1100;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
        box-shadow: 4px 0 12px rgba(0, 0, 0, 0.1);
        transform: translateX(-100%);
        overflow: hidden;
        will-change: transform, width;
    }

    /* Mobile sidebar open state */
    .app-container.sidebar-open .app-sidebar {
        transform: translateX(0);
    }

    /* Desktop sidebar */
    @media (min-width: 992px) {
        .app-sidebar {
            transform: translateX(0) !important;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
        }
        
        .app-container.sidebar-collapsed .app-sidebar {
            width: var(--sidebar-collapsed);
        }
        
        /* Adjust mobile navbar when sidebar is present */
        .mobile-navbar {
            display: none !important;
        }
    }

    /* Sidebar Header */
    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        min-height: 80px;
        flex-shrink: 0;
        background: rgba(255, 255, 255, 0.05);
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        transition: var(--transition);
        text-decoration: none;
        color: white;
        width: 100%;
    }

    .brand-logo {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        border-radius: var(--border-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
        transition: var(--transition);
    }

    .brand-text {
        transition: var(--transition);
        opacity: 1;
        overflow: hidden;
        white-space: nowrap;
        flex: 1;
        min-width: 0;
    }

    .brand-text h4 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: white;
    }

    .brand-text small {
        font-size: 0.75rem;
        opacity: 0.8;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: rgba(255, 255, 255, 0.8);
    }

    .sidebar-close {
        background: transparent;
        border: none;
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.25rem;
        width: 40px;
        height: 40px;
        border-radius: var(--border-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        flex-shrink: 0;
        cursor: pointer;
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
    }

    .sidebar-close:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }

    /* Sidebar Menu */
    .sidebar-menu {
        flex: 1;
        padding: 1rem 0.75rem;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-menu::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 3px;
    }

    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }

    .sidebar-menu::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .sidebar-menu .nav-link {
        color: rgba(255, 255, 255, 0.85);
        padding: 0.875rem 1rem;
        margin: 0.25rem 0;
        border-radius: var(--border-radius-sm);
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        transition: var(--transition);
        white-space: nowrap;
        position: relative;
        font-size: 0.95rem;
        font-weight: 500;
        background: transparent;
        border: none;
        width: 100%;
        text-align: left;
    }

    .sidebar-menu .nav-link:hover {
        color: white;
        background: rgba(255, 255, 255, 0.1);
        padding-left: 1.25rem;
    }

    .sidebar-menu .nav-link.active {
        background: linear-gradient(90deg, rgba(67, 97, 238, 0.25), rgba(67, 97, 238, 0.15));
        color: white;
        box-shadow: inset 3px 0 0 var(--primary-color);
    }

    .sidebar-menu .nav-link i {
        width: 20px;
        text-align: center;
        font-size: 1.1rem;
        flex-shrink: 0;
        color: rgba(255, 255, 255, 0.9);
    }

    .sidebar-menu .nav-link span {
        transition: var(--transition);
        opacity: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: inherit;
    }

    .sidebar-divider {
        margin: 1rem 0;
        border: none;
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
    }

    /* User Info */
    .user-info {
        padding: 1.25rem 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.05);
        flex-shrink: 0;
        margin-top: auto;
    }

    .user-info .user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--secondary-color), var(--primary-light));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
        color: white;
        font-weight: 600;
        transition: var(--transition);
    }

    .user-info .user-details {
        transition: var(--transition);
        opacity: 1;
        overflow: hidden;
        min-width: 0;
    }

    .user-info .user-name {
        font-size: 0.875rem;
        color: white;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.2;
    }

    .user-info .user-role {
        font-size: 0.75rem;
        opacity: 0.8;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.2;
        margin-top: 2px;
        color: rgba(255, 255, 255, 0.8);
    }

    /* ============ MAIN CONTENT ============ */
    .main-content {
        flex: 1;
        width: 100%;
        transition: var(--transition);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background: #f8fafc;
        position: relative;
    }

    @media (min-width: 992px) {
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
        }
        
        .app-container.sidebar-collapsed .main-content {
            margin-left: var(--sidebar-collapsed);
            width: calc(100% - var(--sidebar-collapsed));
        }
    }

    /* Top Navbar (Desktop) */
    .top-navbar {
        height: var(--topbar-height);
        background: white;
        border-bottom: 1px solid #e2e8f0;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        padding: 0 1.5rem;
    }

    .sidebar-toggle-btn {
        width: 40px;
        height: 40px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--border-radius-sm);
        border: 1px solid #e2e8f0;
        background: white;
        transition: var(--transition);
        cursor: pointer;
        color: #64748b;
        flex-shrink: 0;
    }

    .sidebar-toggle-btn:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: var(--primary-color);
        transform: translateY(-1px);
    }

    .top-navbar .breadcrumb {
        margin-bottom: 0;
        font-size: 0.875rem;
        background: transparent;
        padding: 0;
    }

    .top-navbar .breadcrumb-item {
        display: flex;
        align-items: center;
    }

    .top-navbar .breadcrumb-item a {
        color: var(--primary-color);
        text-decoration: none;
        transition: var(--transition);
        font-weight: 500;
    }

    .top-navbar .breadcrumb-item a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }

    .top-navbar .breadcrumb-item.active {
        color: #64748b;
        font-weight: 500;
    }

    .top-navbar .breadcrumb-item + .breadcrumb-item::before {
        content: "/";
        color: #94a3b8;
        padding: 0 0.5rem;
    }

    .top-navbar .avatar-sm {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        flex-shrink: 0;
    }

    .top-navbar .dropdown-menu {
        border: 1px solid #e2e8f0;
        box-shadow: var(--shadow-lg);
        border-radius: var(--border-radius-sm);
        margin-top: 0.75rem;
        min-width: 220px;
        padding: 0.5rem 0;
        animation: slideDown 0.2s ease-out;
    }

    .top-navbar .dropdown-item {
        padding: 0.625rem 1rem;
        color: #334155;
        transition: var(--transition);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .top-navbar .dropdown-item:hover {
        background: #f1f5f9;
        color: var(--primary-color);
    }

    .top-navbar .dropdown-item i {
        width: 20px;
        text-align: center;
        color: #64748b;
    }

    /* Content Area */
    .content-area {
        flex: 1;
        padding: 1.5rem;
        overflow-y: auto;
        position: relative;
        background: #f8fafc;
        min-height: calc(100vh - var(--topbar-height) - 70px);
    }

    /* Page Header */
    .page-header {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow);
        border-left: 4px solid var(--primary-color);
        animation: slideInDown 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
        opacity: 0.1;
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
        line-height: 1.3;
        position: relative;
        display: inline-block;
    }

    .page-title::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 40px;
        height: 3px;
        background: var(--primary-color);
        border-radius: 2px;
    }

    .page-subtitle {
        font-size: 0.95rem;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 0;
        max-width: 600px;
    }

    .page-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }

    @media (min-width: 768px) {
        .page-actions {
            margin-top: 0;
            justify-content: flex-end;
        }
    }

    /* Content Wrapper */
    .content-wrapper {
        animation: fadeIn 0.4s ease;
        height: 100%;
    }

    /* ============ FOOTER ============ */
    .app-footer {
        background: white;
        border-top: 1px solid #e2e8f0;
        padding: 1rem 1.5rem;
        margin-top: auto;
        font-size: 0.875rem;
        color: #64748b;
        z-index: 10;
        position: relative;
    }

    .app-footer .container-fluid {
        padding: 0;
    }

    .app-footer .row {
        margin: 0;
    }

    .app-footer a {
        color: var(--primary-color);
        text-decoration: none;
        transition: var(--transition);
    }

    .app-footer a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }

    @media (max-width: 767.98px) {
        .app-footer .col-md-6 {
            text-align: center !important;
            margin-bottom: 0.5rem;
        }
        
        .app-footer .col-md-6:last-child {
            margin-bottom: 0;
        }
    }

    /* ============ SIDEBAR OVERLAY ============ */
    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1090;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
        backdrop-filter: blur(4px);
        cursor: pointer;
    }

    .app-container.sidebar-open .sidebar-overlay {
        opacity: 1;
        visibility: visible;
    }

    @media (min-width: 992px) {
        .sidebar-overlay {
            display: none !important;
        }
    }

    /* ============ COLLAPSED STATE (Desktop) ============ */
    @media (min-width: 992px) {
        .app-container.sidebar-collapsed .app-sidebar {
            overflow: visible;
        }
        
        .app-container.sidebar-collapsed .brand-text,
        .app-container.sidebar-collapsed .nav-link span,
        .app-container.sidebar-collapsed .user-details {
            opacity: 0;
            width: 0;
            overflow: hidden;
            white-space: nowrap;
            margin: 0;
            padding: 0;
            flex-shrink: 0;
        }

        .app-container.sidebar-collapsed .sidebar-brand {
            justify-content: center;
            padding: 0;
        }

        .app-container.sidebar-collapsed .brand-logo {
            margin: 0;
            transform: scale(1.1);
        }

        .app-container.sidebar-collapsed .user-info {
            padding: 1rem;
            justify-content: center;
        }

        .app-container.sidebar-collapsed .user-avatar {
            margin: 0;
        }

        .app-container.sidebar-collapsed .nav-link {
            justify-content: center;
            padding: 0.875rem;
        }

        .app-container.sidebar-collapsed .nav-link:hover span,
        .app-container.sidebar-collapsed .user-info:hover .user-details {
            opacity: 1;
            width: auto;
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            background: var(--dark-color);
            padding: 0.5rem 0.75rem;
            border-radius: var(--border-radius-sm);
            box-shadow: var(--shadow-lg);
            white-space: nowrap;
            margin-left: 0.5rem;
            z-index: 1000;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
        }

        .app-container.sidebar-collapsed .user-info:hover .user-name {
            color: white;
        }

        .app-container.sidebar-collapsed .user-info:hover .user-role {
            color: rgba(255, 255, 255, 0.8);
        }

        .app-container.sidebar-collapsed .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            padding-left: 0.875rem !important;
        }
    }

    /* Hide close button on desktop */
    @media (min-width: 992px) {
        .sidebar-close {
            display: none;
        }
    }

    /* Show mobile navbar on mobile */
    @media (max-width: 991.98px) {
        .mobile-navbar {
            display: flex;
        }
        
        .top-navbar {
            display: none !important;
        }
        
        .main-content {
            margin-left: 0 !important;
            width: 100% !important;
            padding-top: var(--mobile-nav-height);
        }
        
        .content-area {
            min-height: calc(100vh - var(--mobile-nav-height) - 70px);
        }
    }

    /* ============ RESPONSIVE UTILITIES ============ */
    @media (max-width: 575.98px) {
        .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .content-area {
            padding: 1rem;
        }
        
        .page-header {
            padding: 1.25rem;
            margin-bottom: 1rem;
        }
        
        .page-title {
            font-size: 1.5rem;
        }
        
        .page-actions .btn {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            width: 100%;
            justify-content: center;
        }
        
        .page-actions {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .text-md-end {
            text-align: left !important;
        }
    }

    @media (min-width: 576px) and (max-width: 767.98px) {
        .container-fluid {
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }
        
        .content-area {
            padding: 1.25rem;
        }
    }

    @media (min-width: 768px) and (max-width: 991.98px) {
        .content-area {
            padding: 1.5rem;
        }
    }

    /* ============ CARDS & COMPONENTS ============ */
    .card {
        border: none;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        transition: var(--transition);
        margin-bottom: 1.5rem;
        background: white;
        overflow: hidden;
    }

    .card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }

    .card-header {
        background: white;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
        font-weight: 600;
        color: var(--dark-color);
    }

    .card-body {
        padding: 1.5rem;
    }

    .stat-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
    }

    .stat-card .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
        line-height: 1.2;
        margin-bottom: 0.5rem;
    }

    .stat-card .stat-label {
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 500;
    }

    .stat-card .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: var(--border-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: white;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    }

    /* ============ BUTTONS ============ */
    .btn {
        border-radius: var(--border-radius-sm);
        padding: 0.625rem 1.5rem;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        font-size: 0.875rem;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
        z-index: -1;
    }

    .btn:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn i {
        font-size: 1rem;
    }

    @media (max-width: 575.98px) {
        .btn {
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
        }
    }

    /* ============ TEXT COLORS ============ */
    .text-dark {
        color: #334155 !important;
    }

    .text-light {
        color: #f8fafc !important;
    }

    .text-muted {
        color: #64748b !important;
    }

    .text-primary {
        color: var(--primary-color) !important;
    }

    .text-secondary {
        color: var(--secondary-color) !important;
    }

    .text-success {
        color: var(--success-color) !important;
    }

    .text-danger {
        color: var(--danger-color) !important;
    }

    .text-warning {
        color: var(--warning-color) !important;
    }

    .text-info {
        color: var(--info-color) !important;
    }

    /* ============ ANIMATIONS ============ */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInLeft {
        from {
            transform: translateX(-20px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ============ CUSTOM SCROLLBAR ============ */
    ::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 5px;
    }

    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 5px;
        border: 2px solid #f1f5f9;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* ============ TOUCH OPTIMIZATIONS ============ */
    @media (hover: none) and (pointer: coarse) {
        .btn, 
        .nav-link,
        .sidebar-toggle-btn,
        .user-toggle-btn {
            min-height: 44px;
            min-width: 44px;
        }
        
        .sidebar-menu .nav-link {
            padding: 1rem;
        }
        
        .table td, 
        .table th {
            padding: 0.75rem;
        }
        
        .card {
            margin-bottom: 1rem;
        }
    }

    /* ============ PRINT STYLES ============ */
    @media print {
        .app-sidebar,
        .top-navbar,
        .mobile-navbar,
        .sidebar-overlay,
        .app-footer,
        .page-actions,
        .btn {
            display: none !important;
        }
        
        .main-content {
            margin: 0 !important;
            width: 100% !important;
        }
        
        .content-area {
            padding: 0;
            background: white;
        }
        
        .page-header {
            box-shadow: none;
            border: 1px solid #ddd;
            margin: 0 0 1rem 0;
        }
        
        .card {
            box-shadow: none;
            border: 1px solid #ddd;
            page-break-inside: avoid;
        }
    }

    /* ============ ACCESSIBILITY ============ */
    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>