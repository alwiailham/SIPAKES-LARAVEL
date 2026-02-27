<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Custom Script -->
<script>
    // Initialize when document is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Bootstrap components
        initBootstrapComponents();
        
        // Initialize sidebar close button
        initSidebarClose();
        
        // Initialize charts if needed
        if (typeof window.initializeCharts === 'function') {
            window.initializeCharts();
        }
        
        // Handle mobile back button
        initMobileBackButton();
        
        // Prevent body scroll when sidebar is open on mobile
        preventBodyScroll();
    });
    
    function initBootstrapComponents() {
        // Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Popovers
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
        
        // Dropdowns
        var dropdownTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
        dropdownTriggerList.map(function (dropdownTriggerEl) {
            return new bootstrap.Dropdown(dropdownTriggerEl);
        });
    }
    
    function initSidebarClose() {
        const closeBtn = document.querySelector('.sidebar-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                closeMobileSidebar();
            });
        }
    }
    
    function initMobileBackButton() {
        // Handle Android back button
        if (window.history && window.history.pushState) {
            window.history.pushState(null, null, window.location.href);
            window.addEventListener('popstate', function() {
                if (document.querySelector('.app-container').classList.contains('sidebar-open')) {
                    closeMobileSidebar();
                    window.history.pushState(null, null, window.location.href);
                }
            });
        }
    }
    
    function preventBodyScroll() {
        const appContainer = document.querySelector('.app-container');
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === 'class') {
                    if (appContainer.classList.contains('sidebar-open')) {
                        document.body.style.overflow = 'hidden';
                        document.documentElement.style.overflow = 'hidden';
                    } else {
                        document.body.style.overflow = '';
                        document.documentElement.style.overflow = '';
                    }
                }
            });
        });
        
        observer.observe(appContainer, { attributes: true });
    }
    
    // Global functions
    window.toggleMobileSidebar = function() {
        const appContainer = document.querySelector('.app-container');
        appContainer.classList.toggle('sidebar-open');
    };
    
    window.closeMobileSidebar = function() {
        const appContainer = document.querySelector('.app-container');
        appContainer.classList.remove('sidebar-open');
        document.body.style.overflow = '';
        document.documentElement.style.overflow = '';
    };
    
    window.toggleDesktopSidebar = function() {
        const appContainer = document.querySelector('.app-container');
        if (window.innerWidth >= 992) {
            appContainer.classList.toggle('sidebar-collapsed');
            updateToggleIcon();
            saveSidebarState();
        }
    };
    
    function updateToggleIcon() {
        const appContainer = document.querySelector('.app-container');
        const toggleBtns = document.querySelectorAll('.sidebar-toggle-btn i');
        
        toggleBtns.forEach(icon => {
            if (appContainer.classList.contains('sidebar-collapsed')) {
                icon.className = 'fas fa-chevron-right';
            } else {
                icon.className = 'fas fa-bars';
            }
        });
    }
    
    function saveSidebarState() {
        const appContainer = document.querySelector('.app-container');
        if (window.innerWidth >= 992) {
            localStorage.setItem('sidebarCollapsed', appContainer.classList.contains('sidebar-collapsed'));
        }
    }
    
    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            const appContainer = document.querySelector('.app-container');
            
            if (window.innerWidth >= 992) {
                // Desktop: restore saved state
                appContainer.classList.remove('sidebar-open');
                const savedState = localStorage.getItem('sidebarCollapsed') === 'true';
                appContainer.classList.toggle('sidebar-collapsed', savedState);
                updateToggleIcon();
                document.body.style.overflow = '';
            } else {
                // Mobile: always collapsed
                appContainer.classList.remove('sidebar-collapsed');
                appContainer.classList.remove('sidebar-open');
                updateToggleIcon();
            }
        }, 250);
    });
    
    // Click outside sidebar to close (mobile only)
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 992) {
            const sidebar = document.querySelector('.app-sidebar');
            const mobileToggle = document.getElementById('mobileSidebarToggle');
            const appContainer = document.querySelector('.app-container');
            
            if (appContainer.classList.contains('sidebar-open') && 
                !sidebar.contains(e.target) && 
                (!mobileToggle || !mobileToggle.contains(e.target))) {
                closeMobileSidebar();
            }
        }
    });
    
    // Prevent click propagation in sidebar
    document.querySelector('.app-sidebar')?.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    
    // Sample chart initialization function
    window.initializeCharts = function() {
        // UMKM Chart
        const umkmCtx = document.getElementById('umkmChart');
        if (umkmCtx) {
            new Chart(umkmCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                    datasets: [{
                        label: 'Jumlah UMKM',
                        data: [12, 19, 15, 25, 22, 30],
                        borderColor: '#4361ee',
                        backgroundColor: 'rgba(67, 97, 238, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    };
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>