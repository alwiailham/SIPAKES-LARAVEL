<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS Library -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- Glide.js -->
<script src="https://cdn.jsdelivr.net/npm/@glidejs/glide@3.6.0/dist/glide.min.js"></script>

<!-- Custom JavaScript -->
<script>
    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-out-cubic'
        });
        
        // Initialize components
        initPreloader();
        initCursor();
        initScrollProgress();
        initBackToTop();
        initFloatingElements();
        initGlideCarousels();
        initCounters();
        initScrollAnimations();
        initInteractiveElements();
        initFormAnimations();
    });
    
    // Preloader
    function initPreloader() {
        const preloader = document.getElementById('preloader');
        if (preloader) {
            // Simulate loading time
            setTimeout(() => {
                preloader.classList.add('fade-out');
                
                // Remove from DOM after animation
                setTimeout(() => {
                    preloader.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }, 500);
            }, 2000); // 2 seconds loading time
        }
    }
    
 
        // Scroll Progress
        function initScrollProgress() {
            const scrollProgress = document.querySelector('.scroll-progress-bar');
            
            if (scrollProgress) {
                window.addEventListener('scroll', () => {
                    const windowHeight = document.documentElement.scrollHeight - window.innerHeight;
                    const scrolled = (window.scrollY / windowHeight) * 100;
                    scrollProgress.style.width = scrolled + '%';
                });
            }
        }
    
    // Back to Top Button
    function initBackToTop() {
        const backToTop = document.getElementById('backToTop');
        
        if (backToTop) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    backToTop.classList.add('visible');
                } else {
                    backToTop.classList.remove('visible');
                }
            });
            
            backToTop.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
            
            // Add hover animation
            backToTop.addEventListener('mouseenter', () => {
                backToTop.style.transform = 'translateY(-4px) rotate(0deg)';
            });
            
            backToTop.addEventListener('mouseleave', () => {
                backToTop.style.transform = 'translateY(0) rotate(0deg)';
            });
        }
    }
    
    // Floating Elements Animation
    function initFloatingElements() {
        const floatingElements = document.querySelectorAll('.floating-element');
        
        floatingElements.forEach(element => {
            const speed = parseFloat(element.getAttribute('data-speed')) || 1;
            let x = 0;
            let y = 0;
            
            function animate() {
                x += 0.01 * speed;
                y += 0.01 * speed;
                
                const xPos = Math.sin(x) * 20;
                const yPos = Math.cos(y) * 20;
                
                element.style.transform = `translate(${xPos}px, ${yPos}px)`;
                
                requestAnimationFrame(animate);
            }
            
            animate();
        });
    }
    
    // Glide.js Carousels
    function initGlideCarousels() {
        const carousels = document.querySelectorAll('.glide');
        
        carousels.forEach((carousel, index) => {
            new Glide(carousel, {
                type: 'carousel',
                startAt: 0,
                perView: 3,
                gap: 30,
                autoplay: 3000,
                hoverpause: true,
                breakpoints: {
                    1200: { perView: 3 },
                    992: { perView: 2 },
                    768: { perView: 1 }
                }
            }).mount();
        });
    }
    
    // Animated Counters
    function initCounters() {
        const counters = document.querySelectorAll('.counter');
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target')) || parseInt(counter.textContent);
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;
            
            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    counter.textContent = Math.floor(current).toLocaleString();
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target.toLocaleString();
                }
            };
            
            // Start when in viewport
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCounter();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(counter);
        });
    }
    
    // Scroll Animations
    function initScrollAnimations() {
        // Parallax effect
        const parallaxElements = document.querySelectorAll('[data-parallax]');
        
        parallaxElements.forEach(element => {
            const speed = parseFloat(element.getAttribute('data-parallax')) || 0.5;
            
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const rate = scrolled * speed;
                
                element.style.transform = `translateY(${rate}px)`;
            });
        });
        
        // Stagger animations
        const staggerElements = document.querySelectorAll('.stagger-animation');
        
        staggerElements.forEach((element, index) => {
            element.style.setProperty('--stagger-index', index);
            element.style.animationDelay = `${index * 0.1}s`;
        });
    }
    
    // Interactive Elements
    function initInteractiveElements() {
        // Ripple effect for buttons
        const buttons = document.querySelectorAll('.btn, .card, .social-icon');
        
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.3);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    width: ${size}px;
                    height: ${size}px;
                    top: ${y}px;
                    left: ${x}px;
                    pointer-events: none;
                `;
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
        
        // Card hover tilt effect
        const cards = document.querySelectorAll('.card');
        
        cards.forEach(card => {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateY = (x - centerX) / 25;
                const rotateX = (centerY - y) / 25;
                
                this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
            });
        });
    }
    
    // Form Animations
    function initFormAnimations() {
        const formInputs = document.querySelectorAll('.form-control');
        
        formInputs.forEach(input => {
            // Focus animation
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
                
                // Add floating label effect
                if (this.value === '') {
                    const label = this.parentElement.querySelector('.form-label');
                    if (label) {
                        label.style.transform = 'translateY(-25px) scale(0.85)';
                        label.style.color = 'var(--color-primary)';
                    }
                }
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
                
                // Remove floating label if empty
                if (this.value === '') {
                    const label = this.parentElement.querySelector('.form-label');
                    if (label) {
                        label.style.transform = '';
                        label.style.color = '';
                    }
                }
            });
            
            // Input validation animation
            input.addEventListener('input', function() {
                if (this.checkValidity()) {
                    this.style.borderColor = '#28a745';
                    this.style.boxShadow = '0 0 0 0.25rem rgba(40, 167, 69, 0.25)';
                } else {
                    this.style.borderColor = 'var(--color-accent)';
                    this.style.boxShadow = '0 0 0 0.25rem rgba(231, 76, 60, 0.25)';
                }
            });
        });
        
        // Form submission
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!this.checkValidity()) {
                    e.preventDefault();
                    
                    // Shake invalid inputs
                    const invalidInputs = this.querySelectorAll(':invalid');
                    invalidInputs.forEach(input => {
                        input.style.animation = 'shake 0.5s';
                        setTimeout(() => {
                            input.style.animation = '';
                        }, 500);
                    });
                } else {
                    // Show success animation
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-check"></i> Mengirim...';
                        submitBtn.disabled = true;
                    }
                }
            });
        });
    }
    
    // Shake animation for invalid inputs
    const shakeKeyframes = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
    `;
    
    // Ripple animation
    const rippleKeyframes = `
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    
    // Add animations to style
    const style = document.createElement('style');
    style.textContent = shakeKeyframes + rippleKeyframes;
    document.head.appendChild(style);
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl + / to focus search
        if (e.ctrlKey && e.key === '/') {
            e.preventDefault();
            const searchInput = document.querySelector('input[type="search"]');
            if (searchInput) searchInput.focus();
        }
        
        // Escape to close modals
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.modal.show');
            modals.forEach(modal => {
                modal.classList.remove('show');
            });
        }
    });
    

    
    // Service worker for PWA (optional)
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js').then(
                function(registration) {
                    console.log('ServiceWorker registration successful');
                },
                function(err) {
                    console.log('ServiceWorker registration failed: ', err);
                }
            );
        });
    }
    
    // Performance monitoring
    window.addEventListener('load', function() {
        // Log performance metrics
        const perfData = window.performance.timing;
        const loadTime = perfData.loadEventEnd - perfData.navigationStart;
        console.log(`Halaman dimuat dalam ${loadTime}ms`);
        
        // Send to analytics (simulated)
        if (loadTime > 3000) {
            console.warn('Performa loading lambat, pertimbangkan optimasi');
        }
    });
</script>

<style>
    /* Additional dynamic styles */
    .navbar.scrolled {
        background: rgba(255, 255, 255, 0.98) !important;
        backdrop-filter: blur(10px);
        box-shadow: var(--shadow-lg);
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 10px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: var(--radius-full);
    }
    
    ::-webkit-scrollbar-thumb {
        background: var(--gradient-primary);
        border-radius: var(--radius-full);
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: var(--gradient-accent);
    }
    
    /* Selection color */
    ::selection {
        background: rgba(52, 152, 219, 0.3);
        color: var(--color-secondary);
    }
    
    ::-moz-selection {
        background: rgba(52, 152, 219, 0.3);
        color: var(--color-secondary);
    }
    
    /* Focus styles */
    :focus-visible {
        outline: 2px solid var(--color-primary);
        outline-offset: 2px;
    }
    
    /* Print styles */
    @media print {
        .no-print {
            display: none !important;
        }
        
        body {
            font-size: 12pt;
            line-height: 1.5;
        }
        
        a {
            color: #000 !important;
            text-decoration: underline !important;
        }
        
        .card {
            break-inside: avoid;
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
    }
    
    /* Reduced motion preference */
    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
    }
    
    /* Dark mode preference */
    @media (prefers-color-scheme: dark) {
        :root {
            --color-light: #1a1a1a;
            --color-white: #ffffff;
            --color-dark: #f8f9fa;
        }
        
        body {
            background: #121212;
            color: #e0e0e0;
        }
        
        .card {
            background: #2d2d2d;
        }
    }
</style>