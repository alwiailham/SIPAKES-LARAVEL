@extends('rt.layouts.app')

@section('title', 'Dashboard Ketua RT')
@section('page-title', 'Dashboard Ketua RT')

@section('content')

<!-- Header dengan Quick Stats -->
<div class="dashboard-header mb-5">
    <div class="row">
        <div class="col-md-8">
            <h1 class="display-6 fw-bold text-dark mb-2">Selamat Datang, Ketua RT</h1>
            <p class="text-muted">Monitor dan kelola data UMKM, Wisata, dan Berita wilayah Anda</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-light btn-refresh" onclick="refreshAllData()">
                <i class="fas fa-sync-alt me-2"></i>Refresh Data
            </button>
        </div>
    </div>
</div>

<!-- Stats Cards Grid -->
<div class="row mb-5">
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="stat-card card-hover bg-gradient-primary">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon me-3">
                        <i class="fas fa-store fa-2x"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 mb-1">Total UMKM</h6>
                        <h2 class="mb-0 text-white" id="total-umkm">0</h2>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-arrow-up"></i>
                        <span>12%</span>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-white-75">Terdaftar aktif di wilayah RT</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="stat-card card-hover bg-gradient-success">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon me-3">
                        <i class="fas fa-map-marked-alt fa-2x"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 mb-1">Tempat Wisata</h6>
                        <h2 class="mb-0 text-white" id="total-wisata">0</h2>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-arrow-up"></i>
                        <span>8%</span>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-white-75">Lokasi wisata terkelola</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="stat-card card-hover bg-gradient-warning">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon me-3">
                        <i class="fas fa-newspaper fa-2x"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 mb-1">Berita & Artikel</h6>
                        <h2 class="mb-0 text-white" id="total-berita">0</h2>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-arrow-up"></i>
                        <span>15%</span>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-white-75">Publikasi bulan ini</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Tabs -->
<div class="row">
    <div class="col-12">
        <div class="card shadow border-0 mb-5">
            <div class="card-header bg-white border-0 pt-4">
                <ul class="nav nav-tabs card-header-tabs" id="dashboardTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="umkm-tab" data-bs-toggle="tab" data-bs-target="#umkm-panel" type="button">
                            <i class="fas fa-store me-2"></i>UMKM
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="wisata-tab" data-bs-toggle="tab" data-bs-target="#wisata-panel" type="button">
                            <i class="fas fa-map-marked-alt me-2"></i>Wisata
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="berita-tab" data-bs-toggle="tab" data-bs-target="#berita-panel" type="button">
                            <i class="fas fa-newspaper me-2"></i>Berita
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-0">
                <div class="tab-content" id="dashboardTabsContent">
                    <!-- UMKM Panel -->
                    <div class="tab-pane fade show active" id="umkm-panel" role="tabpanel">
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">Daftar UMKM Terdaftar</h5>
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                    <i class="fas fa-store me-1"></i>
                                    <span id="umkm-count">0</span> Usaha
                                </span>
                            </div>
                            <div class="row" id="umkm-grid"></div>
                        </div>
                    </div>
                    
                    <!-- Wisata Panel -->
                    <div class="tab-pane fade" id="wisata-panel" role="tabpanel">
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">Lokasi Wisata</h5>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                    <i class="fas fa-map-marked-alt me-1"></i>
                                    <span id="wisata-count">0</span> Tempat
                                </span>
                            </div>
                            <div class="row" id="wisata-grid"></div>
                        </div>
                    </div>
                    
                    <!-- Berita Panel -->
                    <div class="tab-pane fade" id="berita-panel" role="tabpanel">
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">Berita Terbaru</h5>
                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                    <i class="fas fa-newspaper me-1"></i>
                                    <span id="berita-count">0</span> Artikel
                                </span>
                            </div>
                            <div class="row" id="berita-grid"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h5 class="card-title mb-4">
                    <i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat
                </h5>
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ url('rt/umkm/create') }}" class="quick-action-card">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body text-center p-4">
                                    <div class="quick-action-icon bg-primary bg-opacity-10 text-primary mb-3">
                                        <i class="fas fa-plus fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold">Tambah UMKM</h6>
                                    <small class="text-muted">Registrasi usaha baru</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ url('rt/wisata/create') }}" class="quick-action-card">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body text-center p-4">
                                    <div class="quick-action-icon bg-success bg-opacity-10 text-success mb-3">
                                        <i class="fas fa-map-pin fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold">Tambah Wisata</h6>
                                    <small class="text-muted">Daftarkan tempat wisata</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ url('rt/berita/create') }}" class="quick-action-card">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body text-center p-4">
                                    <div class="quick-action-icon bg-warning bg-opacity-10 text-warning mb-3">
                                        <i class="fas fa-edit fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold">Buat Berita</h6>
                                    <small class="text-muted">Publikasi informasi</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ url('rt/dashboard') }}" class="quick-action-card">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body text-center p-4">
                                    <div class="quick-action-icon bg-info bg-opacity-10 text-info mb-3">
                                        <i class="fas fa-chart-line fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold">Lihat Statistik</h6>
                                    <small class="text-muted">Analisis data lengkap</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Activity Status -->
<div class="row">
    <div class="col-12">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">
                        <i class="fas fa-history text-primary me-2"></i>Status Sistem
                    </h5>
                    <div class="status-indicator">
                        <span class="status-dot bg-success"></span>
                        <small class="text-muted ms-2">Semua sistem berjalan normal</small>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="status-card">
                            <div class="status-icon bg-primary">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="status-info">
                                <h6 class="mb-0">API UMKM</h6>
                                <small class="text-muted" id="umkm-status">Mengambil data...</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="status-card">
                            <div class="status-icon bg-success">
                                <i class="fas fa-map"></i>
                            </div>
                            <div class="status-info">
                                <h6 class="mb-0">API Wisata</h6>
                                <small class="text-muted" id="wisata-status">Mengambil data...</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="status-card">
                            <div class="status-icon bg-warning">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="status-info">
                                <h6 class="mb-0">API Berita</h6>
                                <small class="text-muted" id="berita-status">Mengambil data...</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="status-card">
                            <div class="status-icon bg-info">
                                <i class="fas fa-server"></i>
                            </div>
                            <div class="status-info">
                                <h6 class="mb-0">Server</h6>
                                <small class="text-success">Online</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* Custom Dashboard Styles */
.dashboard-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2.5rem;
    border-radius: 20px;
    color: white;
    margin-top: 1rem;
}

.stat-card {
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: none;
    position: relative;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: rgba(255,255,255,0.3);
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
}

.stat-icon {
    background: rgba(255,255,255,0.2);
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-trend {
    background: rgba(255,255,255,0.2);
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
}

/* Data Cards */
.data-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    border: 1px solid #eef2f7;
    transition: all 0.3s ease;
    height: 100%;
}

.data-card:hover {
    border-color: #667eea;
    box-shadow: 0 8px 16px rgba(102,126,234,0.1);
}

.data-card h6 {
    color: #2d3748;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.data-card p {
    color: #718096;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.data-card .badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.75rem;
}

/* Tabs Customization */
.nav-tabs .nav-link {
    border: none;
    padding: 1rem 1.5rem;
    color: #718096;
    font-weight: 500;
    border-bottom: 3px solid transparent;
}

.nav-tabs .nav-link:hover {
    color: #667eea;
    background: transparent;
}

.nav-tabs .nav-link.active {
    color: #667eea;
    background: transparent;
    border-bottom: 3px solid #667eea;
}

/* Quick Action Cards */
.quick-action-card {
    text-decoration: none;
    color: inherit;
    display: block;
}

.quick-action-card .card {
    transition: all 0.3s ease;
}

.quick-action-card:hover .card {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.quick-action-icon {
    width: 70px;
    height: 70px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* Status Cards */
.status-card {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

.status-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    color: white;
}

.status-info h6 {
    margin: 0;
    color: #2d3748;
}

.status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
}

/* Loader */
.data-loader {
    width: 50px;
    height: 50px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-header {
        padding: 1.5rem;
        margin-top: 0;
    }
    
    .nav-tabs .nav-link {
        padding: 0.75rem;
        font-size: 0.875rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const token = localStorage.getItem('token');

    if (!token) {
        showLoginAlert();
        return;
    }

    // Fetch semua data
    fetchAllData(token);
});

function showLoginAlert() {
    const alertHtml = `
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Sesi login habis!</strong> Silakan login kembali untuk mengakses dashboard.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    document.querySelector('.content').insertAdjacentHTML('afterbegin', alertHtml);
    setTimeout(() => window.location.href = '/login', 3000);
}

/* =========================
   LOADING INDICATOR
========================= */
function showLoading(containerId) {
    const container = document.getElementById(containerId);
    container.innerHTML = `
        <div class="col-12 text-center py-5">
            <div class="data-loader mx-auto mb-3"></div>
            <p class="text-muted">Memuat data...</p>
        </div>
    `;
}

/* =========================
   FETCH GENERIC WITH LOADING
========================= */
async function apiFetch(url, token, statusId = null) {
    if (statusId) {
        document.getElementById(statusId).innerHTML = 'Memuat...';
    }
    
    try {
        const res = await fetch(url, {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json',
                'Cache-Control': 'no-cache'
            }
        });

        if (!res.ok) {
            throw new Error(`HTTP ${res.status}`);
        }

        const data = await res.json();
        
        if (statusId) {
            document.getElementById(statusId).innerHTML = 
                `<span class="text-success">${data.length} data ditemukan</span>`;
        }
        
        return data;
    } catch (err) {
        console.error('API Error:', err);
        if (statusId) {
            document.getElementById(statusId).innerHTML = 
                `<span class="text-danger">Gagal mengambil data</span>`;
        }
        throw err;
    }
}

/* =========================
   FETCH ALL DATA
========================= */
async function fetchAllData(token) {
    try {
        await Promise.all([
            fetchUmkm(token),
            fetchWisata(token),
            fetchBerita(token)
        ]);
        
        // Update last refresh time
        updateLastRefresh();
        
    } catch (err) {
        console.error('Error fetching data:', err);
        showErrorAlert('Gagal memuat data. Coba refresh halaman.');
    }
}

function updateLastRefresh() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID');
    const refreshBtn = document.querySelector('.btn-refresh');
    refreshBtn.innerHTML = `<i class="fas fa-sync-alt me-2"></i>Terakhir: ${timeString}`;
}

/* =========================
   UMKM
========================= */
async function fetchUmkm(token) {
    showLoading('umkm-grid');
    
    try {
        const data = await apiFetch('/api/umkm', token, 'umkm-status');

        // Update stats
        document.getElementById('total-umkm').innerText = data.length;
        document.getElementById('umkm-count').innerText = data.length;

        // Render cards
        const container = document.getElementById('umkm-grid');
        container.innerHTML = '';

        if (data.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-store fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum ada UMKM terdaftar</h6>
                    </div>
                </div>
            `;
            return;
        }

        data.slice(0, 6).forEach(item => {
            const price = item.harga ? `Rp ${formatNumber(item.harga)}` : 'Tidak ada harga';
            container.innerHTML += `
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="data-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2">UMKM</span>
                                <h6 class="mb-1">${escapeHtml(item.nama_usaha || 'Nama Usaha')}</h6>
                            </div>
                            <i class="fas fa-store text-primary"></i>
                        </div>
                        <div class="mb-3">
                            <p class="mb-1">
                                <i class="fas fa-user text-muted me-2"></i>
                                ${escapeHtml(item.pemilik || 'Tidak diketahui')}
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-tag text-muted me-2"></i>
                                ${price}
                            </p>
                        </div>
                        <small class="text-muted">
                            <i class="far fa-clock me-1"></i> Terdaftar
                        </small>
                    </div>
                </div>
            `;
        });

        // Show "View All" if more than 6
        if (data.length > 6) {
            container.innerHTML += `
                <div class="col-12 text-center mt-3">
                    <a href="{{ url('rt/umkm') }}" class="btn btn-outline-primary">
                        <i class="fas fa-eye me-2"></i>Lihat Semua ${data.length} UMKM
                    </a>
                </div>
            `;
        }

    } catch (err) {
        document.getElementById('umkm-grid').innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Gagal memuat data UMKM
                </div>
            </div>
        `;
    }
}

/* =========================
   WISATA
========================= */
async function fetchWisata(token) {
    showLoading('wisata-grid');
    
    try {
        const data = await apiFetch('/api/wisata', token, 'wisata-status');

        // Update stats
        document.getElementById('total-wisata').innerText = data.length;
        document.getElementById('wisata-count').innerText = data.length;

        // Render cards
        const container = document.getElementById('wisata-grid');
        container.innerHTML = '';

        if (data.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum ada wisata terdaftar</h6>
                    </div>
                </div>
            `;
            return;
        }

        data.slice(0, 6).forEach(item => {
            container.innerHTML += `
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="data-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-success bg-opacity-10 text-success mb-2">WISATA</span>
                                <h6 class="mb-1">${escapeHtml(item.nama_wisata || 'Nama Wisata')}</h6>
                            </div>
                            <i class="fas fa-map-marker-alt text-success"></i>
                        </div>
                        <div class="mb-3">
                            <p class="mb-1">
                                <i class="fas fa-map-pin text-muted me-2"></i>
                                ${escapeHtml(item.lokasi || 'Lokasi tidak tersedia')}
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-info-circle text-muted me-2"></i>
                                ${escapeHtml(item.kategori || 'Umum')}
                            </p>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-star text-warning me-1"></i>
                            Rating: ${item.rating || 'Belum ada'}
                        </small>
                    </div>
                </div>
            `;
        });

        if (data.length > 6) {
            container.innerHTML += `
                <div class="col-12 text-center mt-3">
                    <a href="{{ url('rt/wisata') }}" class="btn btn-outline-success">
                        <i class="fas fa-eye me-2"></i>Lihat Semua ${data.length} Wisata
                    </a>
                </div>
            `;
        }

    } catch (err) {
        document.getElementById('wisata-grid').innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Gagal memuat data Wisata
                </div>
            </div>
        `;
    }
}

/* =========================
   BERITA
========================= */
async function fetchBerita(token) {
    showLoading('berita-grid');
    
    try {
        const data = await apiFetch('/api/berita', token, 'berita-status');

        // Update stats
        document.getElementById('total-berita').innerText = data.length;
        document.getElementById('berita-count').innerText = data.length;

        // Render cards
        const container = document.getElementById('berita-grid');
        container.innerHTML = '';

        if (data.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum ada berita</h6>
                    </div>
                </div>
            `;
            return;
        }

        data.slice(0, 6).forEach(item => {
            const content = item.isi ? item.isi.substring(0, 120) + '...' : 'Tidak ada konten';
            const date = item.tanggal ? new Date(item.tanggal).toLocaleDateString('id-ID') : 'Tanggal tidak tersedia';
            
            container.innerHTML += `
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="data-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-warning bg-opacity-10 text-warning mb-2">BERITA</span>
                                <h6 class="mb-1">${escapeHtml(item.judul || 'Judul Berita')}</h6>
                            </div>
                            <i class="fas fa-newspaper text-warning"></i>
                        </div>
                        <p class="mb-3 text-muted">${escapeHtml(content)}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="far fa-calendar me-1"></i>${date}
                            </small>
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-eye me-1"></i>${item.views || 0}
                            </span>
                        </div>
                    </div>
                </div>
            `;
        });

        if (data.length > 6) {
            container.innerHTML += `
                <div class="col-12 text-center mt-3">
                    <a href="{{ url('rt/berita') }}" class="btn btn-outline-warning">
                        <i class="fas fa-eye me-2"></i>Lihat Semua ${data.length} Berita
                    </a>
                </div>
            `;
        }

    } catch (err) {
        document.getElementById('berita-grid').innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Gagal memuat data Berita
                </div>
            </div>
        `;
    }
}

/* =========================
   UTILITY FUNCTIONS
========================= */
function refreshAllData() {
    const token = localStorage.getItem('token');
    if (!token) {
        showLoginAlert();
        return;
    }
    
    const refreshBtn = document.querySelector('.btn-refresh');
    refreshBtn.innerHTML = '<i class="fas fa-sync-alt fa-spin me-2"></i>Memuat...';
    refreshBtn.disabled = true;
    
    fetchAllData(token).finally(() => {
        setTimeout(() => {
            refreshBtn.disabled = false;
        }, 2000);
    });
}

function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showErrorAlert(message) {
    const alertHtml = `
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    const content = document.querySelector('.content');
    if (content) {
        content.insertAdjacentHTML('afterbegin', alertHtml);
    }
}

// Auto-refresh every 5 minutes
setInterval(() => {
    if (document.visibilityState === 'visible') {
        const token = localStorage.getItem('token');
        if (token) {
            fetchAllData(token);
        }
    }
}, 300000);

// Tab switching behavior
document.querySelectorAll('#dashboardTabs button').forEach(tab => {
    tab.addEventListener('click', () => {
        // Update active tab style
        document.querySelectorAll('#dashboardTabs button').forEach(t => {
            t.classList.remove('active');
        });
        tab.classList.add('active');
    });
});
</script>
@endpush