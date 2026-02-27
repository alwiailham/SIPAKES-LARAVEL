<div id="pageLoader" class="page-loader">
    <div class="loader-content">
        <!-- Logo Animation -->
        <div class="logo-spinner">
            <div class="logo-circle">
                <div class="logo-inner">
                    <span class="logo-text">S</span>
                </div>
            </div>
            
            <!-- Spinning Ring -->
            <div class="spinner-ring">
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>
        
        <!-- Loading Text -->
        <div class="loader-text mt-4">
            <h4 class="fw-semibold mb-2">SIPADES Susukan</h4>
            <p class="text-muted mb-0">Memuat sistem...</p>
        </div>
        
        <!-- Progress -->
        <div class="loader-progress mt-3">
            <div class="progress-bar"></div>
        </div>
    </div>
</div>

<style>
.page-loader {
    position: fixed;
    inset: 0;
    background: white;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 1;
    visibility: visible;
    transition: opacity 0.3s ease, visibility 0.3s ease;
}

.page-loader.hidden {
    opacity: 0;
    visibility: hidden;
}

.loader-content {
    text-align: center;
    max-width: 300px;
}

.logo-spinner {
    position: relative;
    width: 80px;
    height: 80px;
    margin: 0 auto;
}

.logo-circle {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 32px rgba(67, 97, 238, 0.2);
}

.logo-inner {
    width: 56px;
    height: 56px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-text {
    font-size: 2rem;
    font-weight: 800;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.spinner-ring {
    position: absolute;
    top: -8px;
    left: -8px;
    width: 96px;
    height: 96px;
}

.spinner-ring div {
    position: absolute;
    width: 100%;
    height: 100%;
    border: 4px solid transparent;
    border-top-color: var(--primary-color);
    border-radius: 50%;
    animation: spinner-ring 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
}

.spinner-ring div:nth-child(1) {
    animation-delay: -0.45s;
}

.spinner-ring div:nth-child(2) {
    animation-delay: -0.3s;
}

.spinner-ring div:nth-child(3) {
    animation-delay: -0.15s;
}

@keyframes spinner-ring {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.loader-progress {
    width: 200px;
    margin: 0 auto;
}

.progress-bar {
    height: 4px;
    background: linear-gradient(to right, var(--primary-color) 0%, var(--primary-color) 50%, #e5e7eb 50%, #e5e7eb 100%);
    background-size: 200% 100%;
    background-position: 100% 0;
    border-radius: 2px;
    animation: progress-loading 2s ease-in-out infinite;
}

@keyframes progress-loading {
    0% {
        background-position: 100% 0;
    }
    100% {
        background-position: -100% 0;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .logo-spinner {
        width: 60px;
        height: 60px;
    }
    
    .logo-circle {
        width: 60px;
        height: 60px;
    }
    
    .logo-inner {
        width: 42px;
        height: 42px;
    }
    
    .logo-text {
        font-size: 1.5rem;
    }
    
    .spinner-ring {
        width: 72px;
        height: 72px;
        top: -6px;
        left: -6px;
    }
}
</style>

<script>
class PageLoader {
    constructor() {
        this.loader = document.getElementById('pageLoader');
        this.progress = 0;
    }
    
    show() {
        this.loader.classList.remove('hidden');
        this.animateProgress();
    }
    
    hide() {
        // Finish progress
        this.animateProgress(100);
        
        // Hide after delay
        setTimeout(() => {
            this.loader.classList.add('hidden');
        }, 500);
    }
    
    animateProgress(target = 90) {
        const progressBar = this.loader.querySelector('.progress-bar');
        if (progressBar) {
            progressBar.style.backgroundPosition = `${100 - target}% 0`;
        }
    }
    
    simulateLoad(duration = 1500) {
        this.show();
        setTimeout(() => {
            this.hide();
        }, duration);
    }
}

// Initialize loader
const pageLoader = new PageLoader();

// Auto-hide on page load
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        pageLoader.hide();
    }, 800);
});

// Export for use in other files
window.PageLoader = pageLoader;
</script>