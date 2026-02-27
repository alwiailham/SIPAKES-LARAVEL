<aside class="app-sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <i class="fas fa-landmark"></i>
            </div>
            <div class="brand-text">
                <h4>SIPAKES</h4>
                <small>Susukan</small>
            </div>
        </div>
        <!-- Close button for mobile -->
        <button class="sidebar-close d-lg-none">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Sidebar Menu -->
    <div class="sidebar-menu">
        <ul class="nav flex-column">
            @php
                $currentRoute = request()->segment(1);
                $isAdmin = $currentRoute === 'admin';
                $isRT = $currentRoute === 'rt';
            @endphp
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('*/dashboard') ? 'active' : '' }}" 
                   href="{{ url($currentRoute . '/dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('*/umkm*') ? 'active' : '' }}" 
                   href="{{ url($currentRoute . '/umkm') }}">
                    <i class="fas fa-store"></i>
                    <span>UMKM</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('*/wisata*') ? 'active' : '' }}" 
                   href="{{ url($currentRoute . '/wisata') }}">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Wisata</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->is('*/berita*') ? 'active' : '' }}" 
                   href="{{ url($currentRoute . '/berita') }}">
                    <i class="fas fa-newspaper"></i>
                    <span>Berita</span>
                </a>
            </li>
            
            @if($isAdmin)
            <li class="nav-item">
                <a class="nav-link {{ request()->is('*/users*') ? 'active' : '' }}" 
                   href="{{ url('admin/users') }}">
                    <i class="fas fa-users"></i>
                    <span>Pengguna</span>
                </a>
            </li>
            @endif
            
            <!-- Divider -->
            <li class="nav-item my-4">
                <hr class="sidebar-divider">
            </li>
            
            <!-- User Info -->
            <li class="nav-item user-info">
                <div class="d-flex align-items-center p-3">
                    <div class="user-avatar me-3">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="user-details">
                        <div id="sidebarUserName" class="user-name fw-semibold">Loading...</div>
                        <small id="sidebarUserRole" class="user-role text-muted">Role</small>
                    </div>
                </div>
            </li>
            
            <!-- Logout -->
            <li class="nav-item">
                <a class="nav-link text-danger" href="#" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
</aside>