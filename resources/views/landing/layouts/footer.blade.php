<footer class="footer bg-gradient-secondary text-white position-relative">
    <!-- Wave Top -->
    <div class="footer-wave-top">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="currentColor" fill-opacity="1" 
                  d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,218.7C672,235,768,245,864,240C960,235,1056,213,1152,192C1248,171,1344,149,1392,138.7L1440,128L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z">
            </path>
        </svg>
    </div>

    <div class="container position-relative">
        <!-- Footer Top -->
        <div class="row g-4 py-5">
            <!-- Logo & Description -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-logo mb-4" data-aos="fade-up">
                    <div class="d-flex align-items-center mb-3">
                        <div class="footer-logo-icon">
                            <i class="fas fa-mountain"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="mb-0 fw-bold">SIPAKES</h3>
                            <small class="opacity-75">Sistem Informasi Kelurahan</small>
                        </div>
                    </div>
                    <p class="opacity-90 mb-4">
                        Platform informasi terintegrasi untuk kemajuan dan perkembangan Kelurahan. 
                        Menyajikan data terkini, pelayanan publik, dan informasi perkembangan Kelurahan.
                    </p>
                    <div class="footer-social" data-aos="fade-up" data-aos-delay="100">
                        <a href="#" class="social-icon" data-tooltip="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon" data-tooltip="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon" data-tooltip="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="social-icon" data-tooltip="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="social-icon" data-tooltip="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="mb-4 text-white" data-aos="fade-up">Menu Cepat</h5>
                <ul class="list-unstyled" data-aos="fade-up" data-aos-delay="50">
                    <li class="mb-3">
                        <a href="{{ route('branda') }}" class="footer-link d-flex align-items-center">
                            <i class="fas fa-chevron-right me-2 opacity-75"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('profile-desa') }}" class="footer-link d-flex align-items-center">
                            <i class="fas fa-chevron-right me-2 opacity-75"></i>
                            <span>Profil Kelurahan</span>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('umkm') }}" class="footer-link d-flex align-items-center">
                            <i class="fas fa-chevron-right me-2 opacity-75"></i>
                            <span>UMKM Kelurahan</span>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('wisata') }}" class="footer-link d-flex align-items-center">
                            <i class="fas fa-chevron-right me-2 opacity-75"></i>
                            <span>Wisata Kelurahan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kontak') }}" class="footer-link d-flex align-items-center">
                            <i class="fas fa-chevron-right me-2 opacity-75"></i>
                            <span>Kontak Kami</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="mb-4 text-white" data-aos="fade-up">Kontak Kami</h5>
                <ul class="list-unstyled" data-aos="fade-up" data-aos-delay="100">
                    <li class="mb-4 d-flex">
                        <div class="contact-icon me-3">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="text-white mb-1">Alamat Kantor</h6>
                            <p class="mb-0 opacity-90">Jl. DI. Panjaitan Raya No.46, Siroto, Susukan<br>Kecamatan Ungaran Timur, Kabupaten Semarang, Provinsi Jawa Tengah</p>
                        </div>
                    </li>
                    <li class="mb-4 d-flex">
                        <div class="contact-icon me-3">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="text-white mb-1">Telepon</h6>
                            <p class="mb-0 opacity-90">(021) 1234-5678</p>
                        </div>
                    </li>
                    <li class="d-flex">
                        <div class="contact-icon me-3">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="text-white mb-1">Email</h6>
                            <p class="mb-0 opacity-90">info@SIPAKES.kelurahan.id</p>
                        </div>
                    </li>
                </ul>
            </div>


                <!-- Operating Hours -->
                <div class="mt-4" data-aos="fade-up" data-aos-delay="150">
                    <h6 class="text-white mb-3">Jam Operasional</h6>
                    <div class="operating-hours">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="opacity-90">Senin - Kamis</span>
                            <span class="badge badge-gradient-primary">08:00 - 16:00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="opacity-90">Jumat</span>
                            <span class="badge badge-gradient-primary">08:00 - 11:00</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="opacity-90">Sabtu</span>
                            <span class="badge badge-gradient-accent">Libur</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="opacity-90">Minggu</span>
                            <span class="badge badge-gradient-accent">Libur</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Elements -->
    <div class="footer-floating">
        <div class="floating-dot dot-1"></div>
        <div class="floating-dot dot-2"></div>
        <div class="floating-dot dot-3"></div>
    </div>
</footer>

<style>
    /* Footer Styles */
    .footer {
        padding-top: 80px;
        position: relative;
        overflow: hidden;
    }

    /* Footer Wave */
    .footer-wave-top {
        position: absolute;
        top: -1px;
        left: 0;
        width: 100%;
        height: 100px;
        color: rgba(255, 255, 255, 0.05);
        transform: rotate(180deg);
    }

    .footer-wave-top svg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    /* Footer Logo */
    .footer-logo-icon {
        width: 50px;
        height: 50px;
        border-radius: var(--radius-lg);
        background: var(--gradient-triple);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--color-white);
        font-size: 1.5rem;
        box-shadow: var(--shadow-md);
        animation: pulse 2s infinite;
    }

    /* Social Icons */
    .footer-social {
        display: flex;
        gap: 12px;
    }

    .social-icon {
        width: 40px;
        height: 40px;
        border-radius: var(--radius-full);
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--color-white);
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
    }

    .social-icon::before {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(-10px);
        background: var(--color-secondary);
        color: var(--color-white);
        padding: 5px 10px;
        border-radius: var(--radius-sm);
        font-size: 0.8rem;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        margin-bottom: 8px;
    }

    .social-icon:hover::before {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(0);
    }

    .social-icon:hover {
        background: var(--gradient-primary);
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    /* Footer Links */
    .footer-link {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        transition: all 0.3s ease;
        padding: 4px 0;
    }

    .footer-link:hover {
        color: var(--color-white);
        padding-left: 5px;
    }

    .footer-link i {
        transition: transform 0.3s ease;
    }

    .footer-link:hover i {
        transform: translateX(3px);
    }

    /* Contact Icons */
    .contact-icon {
        width: 36px;
        height: 36px;
        border-radius: var(--radius-full);
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--color-primary);
        flex-shrink: 0;
    }

    /* Newsletter Form */
    .newsletter-form .form-control {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--color-white);
        border-radius: var(--radius-full) 0 0 var(--radius-full);
        border-right: none;
    }

    .newsletter-form .form-control::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    .newsletter-form .form-control:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: var(--color-primary);
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
    }

    .newsletter-form .btn {
        border-radius: 0 var(--radius-full) var(--radius-full) 0;
        padding: 0.75rem 1.5rem;
    }

    /* Operating Hours */
    .operating-hours {
        background: rgba(255, 255, 255, 0.05);
        padding: 1rem;
        border-radius: var(--radius-lg);
    }

    /* Floating Dots */
    .footer-floating {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .floating-dot {
        position: absolute;
        border-radius: var(--radius-full);
        opacity: 0.1;
        animation: float-dots 15s infinite linear;
    }

    .dot-1 {
        width: 100px;
        height: 100px;
        background: var(--color-primary);
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }

    .dot-2 {
        width: 80px;
        height: 80px;
        background: var(--color-accent);
        top: 60%;
        right: 15%;
        animation-delay: 5s;
    }

    .dot-3 {
        width: 60px;
        height: 60px;
        background: var(--color-secondary);
        bottom: 20%;
        left: 20%;
        animation-delay: 10s;
    }

    @keyframes float-dots {
        0%, 100% {
            transform: translate(0, 0) rotate(0deg);
        }
        33% {
            transform: translate(30px, -20px) rotate(120deg);
        }
        66% {
            transform: translate(-20px, 30px) rotate(240deg);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .footer {
            padding-top: 60px;
        }
        
        .footer-social {
            justify-content: center;
        }
        
        .footer-link {
            padding: 3px 0;
        }
        
        .contact-icon {
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 576px) {
        .footer-logo-icon {
            width: 40px;
            height: 40px;
            font-size: 1.25rem;
        }
        
        .social-icon {
            width: 36px;
            height: 36px;
            font-size: 0.9rem;
        }
        
        .newsletter-form .btn {
            padding: 0.75rem 1rem;
        }
    }
</style>

<script>
    // Footer Script
    document.addEventListener('DOMContentLoaded', function() {
        // Update current year
        document.getElementById('currentYear').textContent = new Date().getFullYear();
        
        // Newsletter form submission
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const emailInput = this.querySelector('input[type="email"]');
                const submitBtn = this.querySelector('button[type="submit"]');
                
                if (emailInput.value) {
                    // Show loading state
                    const originalHTML = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    submitBtn.disabled = true;
                    
                    // Simulate API call
                    setTimeout(() => {
                        // Show success toast
                        showToast('Berhasil berlangganan newsletter!', 'success');
                        
                        // Reset form
                        this.reset();
                        
                        // Restore button
                        submitBtn.innerHTML = originalHTML;
                        submitBtn.disabled = false;
                    }, 1500);
                }
            });
        }
        
        // Initialize tooltips
        const socialIcons = document.querySelectorAll('.social-icon');
        socialIcons.forEach(icon => {
            icon.addEventListener('mouseenter', function() {
                const tooltip = this.getAttribute('data-tooltip');
                if (tooltip) {
                    // Tooltip is handled by CSS
                }
            });
        });
        
        // Initialize AOS for footer animations
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                once: true,
                offset: 100
            });
        }
        
        // Toast function
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `toast toast-${type} show`;
            toast.innerHTML = `
                <div class="toast-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
                <button class="toast-close">&times;</button>
            `;
            
            // Add toast styles if not exists
            if (!document.querySelector('#toast-styles')) {
                const style = document.createElement('style');
                style.id = 'toast-styles';
                style.textContent = `
                    .toast {
                        position: fixed;
                        bottom: 20px;
                        right: 20px;
                        background: var(--color-white);
                        border-radius: var(--radius-lg);
                        padding: var(--space-md) var(--space-lg);
                        box-shadow: var(--shadow-xl);
                        display: flex;
                        align-items: center;
                        gap: var(--space-sm);
                        transform: translateX(100%);
                        opacity: 0;
                        transition: all var(--transition-normal);
                        z-index: 9999;
                    }
                    .toast.show {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    .toast-success {
                        border-left: 4px solid #28a745;
                    }
                    .toast-success .fa-check-circle {
                        color: #28a745;
                    }
                    .toast-close {
                        background: none;
                        border: none;
                        font-size: 1.25rem;
                        cursor: pointer;
                        color: var(--color-gray);
                        margin-left: var(--space-sm);
                    }
                `;
                document.head.appendChild(style);
            }
            
            document.body.appendChild(toast);
            
            // Remove toast after 5 seconds
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 5000);
            
            // Close button
            toast.querySelector('.toast-close').addEventListener('click', () => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            });
        }
    });
</script>