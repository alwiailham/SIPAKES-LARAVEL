@extends('landing.layouts.app')

@section('title', 'Login - SIPADES')

@section('content')
<head>
    <meta charset="UTF-8">
    <title>Login SIPADES</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-sunset: #ff6b6b;
            --primary-amber: #feca57;
            --primary-ocean: #48dbfb;
            --primary-forest: #1dd1a1;
            --primary-purple: #5f27cd;
            --dark-deep: #130f40;
            --dark-soft: #30336b;
            --glass-white: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(255, 255, 255, 0.2);
            --success: #10ac84;
            --success-dark: #0e8c6a;
            --error: #ee5253;
            --error-bg: #fec9c9;
            --text-dark: #2c3e50;
            --text-soft: #576574;
            --text-light: #8395a7;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            position: relative;
            overflow-x: hidden;
        }

        /* Video Background */
        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
        }

        .video-background video {
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            object-fit: cover;
            filter: brightness(0.4) contrast(1.2);
        }

        .video-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                135deg,
                rgba(19, 15, 64, 0.8) 0%,
                rgba(48, 51, 107, 0.7) 50%,
                rgba(255, 107, 107, 0.3) 100%
            );
            z-index: -1;
        }

        /* Floating Orbs */
        .floating-orb {
            position: fixed;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-sunset), var(--primary-amber));
            opacity: 0.15;
            filter: blur(60px);
            animation: floatOrb 20s infinite ease-in-out;
            z-index: -1;
        }

        .orb-1 {
            width: 500px;
            height: 500px;
            top: -200px;
            right: -100px;
            background: linear-gradient(135deg, var(--primary-ocean), var(--primary-purple));
            animation-delay: 0s;
        }

        .orb-2 {
            width: 400px;
            height: 400px;
            bottom: -150px;
            left: -150px;
            background: linear-gradient(135deg, var(--primary-forest), var(--primary-amber));
            animation-delay: -5s;
        }

        .orb-3 {
            width: 300px;
            height: 300px;
            top: 40%;
            left: 30%;
            background: linear-gradient(135deg, var(--primary-sunset), var(--primary-purple));
            animation-delay: -10s;
        }

        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(100px, 100px) scale(1.2); }
            50% { transform: translate(0, 150px) scale(0.9); }
            75% { transform: translate(-100px, 50px) scale(1.1); }
        }

        /* Main Container */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }

        .login-container {
            width: 100%;
            max-width: 1400px;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            background: var(--glass-white);
            backdrop-filter: blur(20px);
            border-radius: 50px;
            overflow: hidden;
            box-shadow: 
                0 30px 60px -15px rgba(0, 0, 0, 0.5),
                inset 0 0 0 1px var(--glass-border);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Left Panel - Indonesian Culture Theme */
        .login-left {
            background: linear-gradient(
                145deg,
                rgba(19, 15, 64, 0.9) 0%,
                rgba(48, 51, 107, 0.85) 100%
            );
            padding: 4rem 3rem;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.15);
            overflow: hidden;
        }

        /* Batik Pattern Overlay */
        .batik-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 5L55 30L30 55L5 30L30 5Z' fill='none' stroke='rgba(255,255,255,0.03)' stroke-width='1'/%3E%3Cpath d='M30 15L45 30L30 45L15 30L30 15Z' fill='none' stroke='rgba(255,255,255,0.03)' stroke-width='1'/%3E%3C/svg%3E");
            opacity: 0.5;
            pointer-events: none;
        }

        .culture-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 0.75rem 1.5rem;
            border-radius: 40px;
            width: fit-content;
            margin-bottom: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 1px;
            position: relative;
            z-index: 2;
        }

        .culture-badge i {
            color: var(--primary-amber);
            font-size: 1rem;
        }

        .greeting-box {
            position: relative;
            z-index: 2;
            margin-bottom: 3rem;
        }

        .greeting-word {
            font-size: 5rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #fff, var(--primary-amber));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .greeting-sub {
            font-size: 1.5rem;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 0.5rem;
        }

        .greeting-desc {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.8;
            max-width: 450px;
        }

        /* Cultural Elements */
        .cultural-elements {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 3rem;
            position: relative;
            z-index: 2;
        }

        .cultural-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(5px);
            border-radius: 20px;
            padding: 1.5rem 1rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .cultural-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--primary-amber);
        }

        .cultural-icon {
            font-size: 2rem;
            margin-bottom: 0.75rem;
            background: linear-gradient(135deg, var(--primary-amber), var(--primary-sunset));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .cultural-title {
            font-weight: 600;
            color: white;
            margin-bottom: 0.25rem;
            font-size: 1rem;
        }

        .cultural-sub {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Right Panel - Modern Glass Card */
        .login-right {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 4rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
        }

        /* Animated Logo */
        .animated-logo {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo-wrapper {
            width: 90px;
            height: 90px;
            margin: 0 auto 1.5rem;
            position: relative;
        }

        .logo-circle {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-sunset), var(--primary-amber));
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation: morphLogo 8s ease-in-out infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 15px 30px rgba(255, 107, 107, 0.3);
        }

        .logo-circle i {
            font-size: 40px;
            color: white;
            filter: drop-shadow(0 5px 10px rgba(0, 0, 0, 0.2));
        }

        @keyframes morphLogo {
            0%, 100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            25% { border-radius: 58% 42% 75% 25% / 76% 46% 54% 24%; }
            50% { border-radius: 50% 50% 33% 67% / 55% 27% 73% 45%; }
            75% { border-radius: 33% 67% 58% 42% / 63% 68% 32% 37%; }
        }

        .login-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--dark-deep);
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            color: var(--text-soft);
            font-size: 0.95rem;
        }

        /* Modern Form */
        .modern-form {
            margin-top: 2.5rem;
        }

        .input-field {
            margin-bottom: 1.5rem;
        }

        .input-label {
            display: block;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .input-container {
            position: relative;
        }

        .input-field-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
            z-index: 1;
        }

        .input-highlight {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-sunset), var(--primary-amber));
            transition: width 0.3s ease;
        }

        .modern-input {
            width: 100%;
            padding: 1rem 1rem 1rem 48px;
            border: 2px solid #eef2f6;
            border-radius: 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            color: var(--text-dark);
        }

        .modern-input:focus {
            outline: none;
            border-color: transparent;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.15);
        }

        .modern-input:focus + .input-field-icon {
            color: var(--primary-sunset);
        }

        .modern-input:focus ~ .input-highlight {
            width: calc(100% - 48px);
            left: 48px;
        }

        .modern-input::placeholder {
            color: #b2bec3;
            font-size: 0.95rem;
        }

        /* Action Buttons */
        .login-actions {
            margin-top: 2rem;
        }

        .btn-modern {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 16px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-sunset), var(--primary-amber));
            color: white;
            box-shadow: 0 10px 20px -5px rgba(255, 107, 107, 0.4);
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .btn-modern:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px -5px rgba(255, 107, 107, 0.6);
        }

        .btn-modern:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .btn-modern i {
            font-size: 1.1rem;
        }

        /* Success State */
        .btn-modern.success {
            background: linear-gradient(135deg, var(--success), var(--success-dark));
            box-shadow: 0 10px 20px -5px rgba(16, 172, 132, 0.4);
        }

        /* Error Message */
        .error-message-modern {
            background: var(--error-bg);
            color: var(--error);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-top: 1.5rem;
            display: none;
            font-size: 0.9rem;
            text-align: center;
            border-left: 4px solid var(--error);
            animation: slideIn 0.3s ease;
            backdrop-filter: blur(10px);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Footer */
        .login-footer-modern {
            margin-top: 2.5rem;
            text-align: center;
            color: var(--text-light);
            font-size: 0.85rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 1rem;
        }

        .footer-links a {
            color: var(--text-soft);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--primary-sunset);
        }

        .copyright {
            font-size: 0.75rem;
            opacity: 0.7;
        }

        /* Loading Animation */
        .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 600px;
            }

            .login-left {
                padding: 3rem 2rem;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            }

            .login-right {
                padding: 3rem 2rem;
            }

            .greeting-word {
                font-size: 4rem;
            }

            .cultural-elements {
                margin-top: 2rem;
            }
        }

        @media (max-width: 640px) {
            .login-wrapper {
                padding: 1rem;
            }

            .login-left, .login-right {
                padding: 2rem 1.5rem;
            }

            .greeting-word {
                font-size: 3rem;
            }

            .greeting-sub {
                font-size: 1.2rem;
            }

            .cultural-elements {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .cultural-card {
                display: flex;
                align-items: center;
                text-align: left;
                padding: 1rem;
                gap: 1rem;
            }

            .cultural-icon {
                margin-bottom: 0;
                font-size: 1.5rem;
            }

            .footer-links {
                flex-wrap: wrap;
                gap: 1rem;
            }
        }

        /* Landscape Mode */
        @media (max-height: 700px) and (orientation: landscape) {
            .login-wrapper {
                min-height: auto;
                padding: 1rem;
            }

            .login-container {
                min-height: auto;
            }

            .login-left {
                padding: 1.5rem;
            }

            .greeting-word {
                font-size: 2.5rem;
                margin-bottom: 0.5rem;
            }

            .greeting-sub {
                font-size: 1rem;
            }

            .cultural-elements {
                margin-top: 1rem;
            }
        }

        /* Loading Skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Video Background -->
    <div class="video-background">
        <video autoplay muted loop playsinline>
            <source src="https://player.vimeo.com/external/370331493.sd.mp4?s=90c5c6b8a7d8e8b3c9d9b9a5c7b8a9b8c7d6e5f4&profile_id=139&oauth2_token_id=57447761" type="video/mp4">
            <!-- Fallback for browsers that don't support video -->
            Your browser does not support the video tag.
        </video>
    </div>
    <div class="video-overlay"></div>

    <!-- Floating Orbs -->
    <div class="floating-orb orb-1"></div>
    <div class="floating-orb orb-2"></div>
    <div class="floating-orb orb-3"></div>

    <div class="login-wrapper">
        <div class="login-container">
            <!-- Left Panel - Indonesian Heritage -->
            <div class="login-left">
                <div class="batik-pattern"></div>
                
                <div class="culture-badge">
                    <i class="fas fa-umbrella-beach"></i>
                    <span>Desa Wisata Digital</span>
                    <i class="fas fa-flower"></i>
                </div>

                <div class="greeting-box">
                    <div class="greeting-word">Sugeng</div>
                    <div class="greeting-word" style="font-size: 4rem;">Rawuh</div>
                    <div class="greeting-sub">di SIPAKES</div>
                    <div class="greeting-desc">
                        Platform digital untuk memajukan potensi desa, melestarikan budaya, 
                        dan membangun kemandirian masyarakat.
                    </div>
                </div>

                <!-- Cultural Elements -->
                <div class="cultural-elements">
                    <div class="cultural-card">
                        <i class="fas fa-temple cultural-icon"></i>
                        <div class="cultural-title">Gotong Royong</div>
                        <div class="cultural-sub">Bersama membangun</div>
                    </div>
                    <div class="cultural-card">
                        <i class="fas fa-leaf cultural-icon"></i>
                        <div class="cultural-title">Lestari</div>
                        <div class="cultural-sub">Alam & budaya</div>
                    </div>
                    <div class="cultural-card">
                        <i class="fas fa-hands-helping cultural-icon"></i>
                        <div class="cultural-title">Inovatif</div>
                        <div class="cultural-sub">Teknologi tepat guna</div>
                    </div>
                </div>
            </div>

            <!-- Right Panel - Modern Login -->
            <div class="login-right">
                <div class="login-card">
                    <!-- Animated Logo -->
                    <div class="animated-logo">
                        <div class="logo-wrapper">
                            <div class="logo-circle">
                                <i class="fas fa-village"></i>
                            </div>
                        </div>
                        <p class="login-subtitle">Masuk untuk melanjutkan pengelolaan desa</p>
                    </div>

                    <!-- Modern Form -->
                    <div class="modern-form">
                        <div class="input-field">
                            <label class="input-label">USERNAME</label>
                            <div class="input-container">
                                <i class="fas fa-user input-field-icon"></i>
                                <input type="text" id="username" class="modern-input" 
                                       placeholder="Masukkan username" autocomplete="username">
                                <span class="input-highlight"></span>
                            </div>
                        </div>

                        <div class="input-field">
                            <label class="input-label">PASSWORD</label>
                            <div class="input-container">
                                <i class="fas fa-lock input-field-icon"></i>
                                <input type="password" id="password" class="modern-input" 
                                       placeholder="Masukkan password" autocomplete="current-password">
                                <span class="input-highlight"></span>
                            </div>
                        </div>

                        <div class="login-actions">
                            <button class="btn-modern" onclick="login()" id="loginButton">
                                <i class="fas fa-sign-in-alt"></i>
                                <span>Masuk ke Dashboard</span>
                            </button>
                        </div>

                        <div id="error" class="error-message-modern" role="alert"></div>
                            <p class="copyright">
                                <i class="fas fa-copyright"></i> 2024 SIPAKES - Membangun Kelurahan Berbasis Digital
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Cache DOM elements
    const errorElement = document.getElementById('error');
    const loginButton = document.getElementById('loginButton');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');

    // Store original button text
    const originalButtonHtml = loginButton.innerHTML;

    function setLoading(isLoading) {
        if (isLoading) {
            loginButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span> Memproses...</span>';
            loginButton.disabled = true;
        } else {
            loginButton.innerHTML = originalButtonHtml;
            loginButton.disabled = false;
        }
    }

    function setSuccess() {
        loginButton.innerHTML = '<i class="fas fa-check"></i><span> Login Berhasil!</span>';
        loginButton.classList.add('success');
    }

    function showError(message) {
        errorElement.innerText = message;
        errorElement.style.display = 'block';
        
        // Auto-hide error after 5 seconds
        setTimeout(() => {
            errorElement.style.display = 'none';
        }, 5000);
    }

    function hideError() {
        errorElement.style.display = 'none';
    }

    function validateInputs(username, password) {
        if (!username || !username.trim()) {
            showError('Username harus diisi');
            usernameInput.focus();
            return false;
        }
        
        if (!password) {
            showError('Password harus diisi');
            passwordInput.focus();
            return false;
        }
        
        return true;
    }

    async function login() {
        // Hide any existing error
        hideError();
        
        // Get input values
        const username = usernameInput.value.trim();
        const password = passwordInput.value;
        
        // Validate inputs
        if (!validateInputs(username, password)) {
            return;
        }
        
        // Set loading state
        setLoading(true);
        
        try {
            // Send login request
            const response = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    username: username,
                    password: password
                })
            });
            
            const data = await response.json();
            
            if (response.ok && data.token) {
                // Save token to localStorage
                localStorage.setItem('token', data.token);
                localStorage.setItem('user', JSON.stringify(data.user));
                
                // Show success state
                setSuccess();
                
                // Get user role and redirect
                const role = data.user?.role;
                
                // Small delay before redirect for better UX
                setTimeout(() => {
                    if (role === 'admin') {
                        window.location.href = '/admin/dashboard';
                    } else if (role === 'rt') {
                        window.location.href = '/rt/dashboard';
                    } else {
                        showError('Role tidak dikenali. Hubungi administrator.');
                        setLoading(false);
                    }
                }, 1000);
            } else {
                // Show error message from server or default
                showError(data.message || 'Login gagal. Periksa username dan password Anda.');
                setLoading(false);
                
                // Clear password field for security
                passwordInput.value = '';
                passwordInput.focus();
            }
        } catch (error) {
            console.error('Login error:', error);
            showError('Terjadi kesalahan koneksi. Silakan coba lagi.');
            setLoading(false);
            
            // Clear password field for security
            passwordInput.value = '';
        }
    }

    // Event listeners for Enter key
    usernameInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            passwordInput.focus();
        }
    });

    passwordInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            login();
        }
    });

    // Clear error when user starts typing
    usernameInput.addEventListener('input', hideError);
    passwordInput.addEventListener('input', hideError);

    // Auto-focus username input on page load
    window.addEventListener('load', function() {
        usernameInput.focus();
    });

    // Check if token exists and is valid (optional)
    window.addEventListener('load', function() {
        const token = localStorage.getItem('token');
        if (token) {
            // Optional: Validate token with server
            // For now, we'll just redirect to dashboard based on stored role
            const user = JSON.parse(localStorage.getItem('user') || '{}');
            if (user.role === 'admin') {
                window.location.href = '/admin/dashboard';
            } else if (user.role === 'rt') {
                window.location.href = '/rt/dashboard';
            }
        }
    });

    // Add ripple effect to button
    loginButton.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        ripple.classList.add('ripple');
        this.appendChild(ripple);
        
        const x = e.clientX - e.target.offsetLeft;
        const y = e.clientY - e.target.offsetTop;
        
        ripple.style.left = `${x}px`;
        ripple.style.top = `${y}px`;
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
    </script>
</body>
@endsection