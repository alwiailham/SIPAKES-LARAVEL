@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('page-actions')
<div class="d-flex gap-2">
    <button class="btn btn-outline-secondary" onclick="refreshDashboard()">
        <i class="fas fa-sync-alt me-1"></i> Refresh
    </button>
<button class="btn btn-danger" onclick="generateReport()">
    <i class="fas fa-file-pdf"></i> Unduh Laporan PDF
</button>

</div>
@endsection

@section('content')
<!-- STATISTIK UTAMA -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-lg-6">
        <div class="card border-0 shadow-sm hover-lift">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1" id="totalUmkm">0</h2>
                        <p class="text-muted mb-0">Total UMKM</p>
                        <div class="mt-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-arrow-up me-1"></i> <span id="umkmGrowth">0</span> dari bulan lalu
                            </span>
                        </div>
                    </div>
                    <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-store fa-2x"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 0%" id="umkmProgress"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6">
        <div class="card border-0 shadow-sm hover-lift">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1" id="totalWisata">0</h2>
                        <p class="text-muted mb-0">Total Wisata</p>
                        <div class="mt-3">
                            <span class="badge bg-success bg-opacity-10 text-success">
                                <i class="fas fa-arrow-up me-1"></i> <span id="wisataGrowth">0</span> dari bulan lalu
                            </span>
                        </div>
                    </div>
                    <div class="icon-circle bg-success bg-opacity-10 text-success">
                        <i class="fas fa-map-marked-alt fa-2x"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 0%" id="wisataProgress"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6">
        <div class="card border-0 shadow-sm hover-lift">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1" id="totalBerita">0</h2>
                        <p class="text-muted mb-0">Total Berita</p>
                        <div class="mt-3">
                            <span class="badge bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-arrow-up me-1"></i> <span id="beritaGrowth">0</span> dari bulan lalu
                            </span>
                        </div>
                    </div>
                    <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-newspaper fa-2x"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 0%" id="beritaProgress"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6">
        <div class="card border-0 shadow-sm hover-lift">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1" id="totalUsers">0</h2>
                        <p class="text-muted mb-0">Total Users</p>
                        <div class="mt-3">
                            <span class="badge bg-info bg-opacity-10 text-info">
                                <i class="fas fa-arrow-up me-1"></i> <span id="userGrowth">0</span> dari bulan lalu
                            </span>
                        </div>
                    </div>
                    <div class="icon-circle bg-info bg-opacity-10 text-info">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: 0%" id="usersProgress"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CHART DAN OVERVIEW -->
<!-- CHART DAN OVERVIEW -->
<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Statistik Data Bulan Ini</h5>
                    <p class="text-muted small mb-0">Perbandingan data UMKM, Wisata, dan Berita</p>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                            data-bs-toggle="dropdown">
                        <i class="fas fa-calendar me-1"></i> Bulan Ini
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="changeChartPeriod('week')">Minggu Ini</a></li>
                        <li><a class="dropdown-item" href="#" onclick="changeChartPeriod('month')">Bulan Ini</a></li>
                        <li><a class="dropdown-item" href="#" onclick="changeChartPeriod('year')">Tahun Ini</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body pt-4">
                <div class="chart-container" style="height: 300px;">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Distribusi Data</h5>
                <p class="text-muted small mb-0">Persentase data berdasarkan kategori</p>
            </div>
            <div class="card-body pt-4">
                <div class="distribution-list">
                    <div class="distribution-item d-flex align-items-center mb-3">
                        <div class="distribution-icon bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                            <i class="fas fa-store"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">UMKM</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Total data</small>
                                <span class="badge bg-primary bg-opacity-10 text-primary" id="umkmCount">0</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="distribution-item d-flex align-items-center mb-3">
                        <div class="distribution-icon bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Wisata</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Total data</small>
                                <span class="badge bg-success bg-opacity-10 text-success" id="wisataCount">0</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="distribution-item d-flex align-items-center mb-3">
                        <div class="distribution-icon bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Berita</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Total data</small>
                                <span class="badge bg-warning bg-opacity-10 text-warning" id="beritaCount">0</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="distribution-item d-flex align-items-center">
                        <div class="distribution-icon bg-info bg-opacity-10 text-info rounded-circle p-2 me-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Users</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Total akun</small>
                                <span class="badge bg-info bg-opacity-10 text-info" id="usersCount">0</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Update terakhir</small>
                        <small class="fw-semibold" id="lastUpdated">--:--:--</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- LOG AKTIVITAS -->
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Aktivitas Terbaru</h5>
                    <p class="text-muted small mb-0">Log aktivitas sistem terbaru</p>
                </div>
                <a href="/admin/activity-logs" class="btn btn-outline-primary btn-sm">
                    Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="40">#</th>
                                <th>User</th>
                                <th>Aktivitas</th>
                                <th>Waktu</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody id="activityLogs">
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                    Memuat aktivitas...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Quick Actions</h5>
                <p class="text-muted small mb-0">Aksi cepat untuk admin</p>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/admin/berita" class="btn btn-outline-primary text-start py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-layer-group text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">Kelola berita</div>
                                <small class="text-muted">Tambah/edit data Berita</small>
                            </div>
                        </div>
                    </a>
                    
                    <a href="/admin/wisata" class="btn btn-outline-success text-start py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-home text-success"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">Kelola Wisata</div>
                                <small class="text-muted">Tambah/edit data Wisata</small>
                            </div>
                        </div>
                    </a>
                    
                    <a href="/admin/users" class="btn btn-outline-warning text-start py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-user-tie text-warning"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Kelola Akun RT</div>
                                <small class="text-muted">Buat/edit akun ketua RT</small>
                            </div>
                        </div>
                    </a>
                    
                    <a href="/admin/umkm" class="btn btn-outline-info text-start py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-store text-info"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Kelola UMKM</div>
                                <small class="text-muted">Verifikasi data UMKM</small>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border: 1px solid rgba(0,0,0,.125);
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 5px 20px rgba(0,0,0,.08) !important;
    }
    
    .hover-lift {
        transition: transform 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
    }
    
    .icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .chart-container {
        position: relative;
        width: 100%;
    }
    
    .distribution-item {
        padding: 0.75rem;
        border-radius: 8px;
        transition: background-color 0.3s ease;
    }
    
    .distribution-item:hover {
        background-color: rgba(0,0,0,.02);
    }
    
    .distribution-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
    }
    
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        color: #6c757d;
        border-bottom: 2px solid #dee2e6;
    }
    
    .table tbody tr {
        border-bottom: 1px solid rgba(0,0,0,.05);
    }
    
    .table tbody tr:hover {
        background-color: rgba(0,0,0,.02);
    }
    
    .progress {
        border-radius: 10px;
        height: 4px;
        background-color: rgba(0,0,0,.05);
    }
    
    .progress-bar {
        border-radius: 10px;
        transition: width 1s ease-in-out;
    }
    
    .btn-outline-primary, 
    .btn-outline-success, 
    .btn-outline-warning, 
    .btn-outline-info {
        border: 1px solid #dee2e6;
        background: white;
        text-align: left;
    }
    
    .btn-outline-primary:hover, 
    .btn-outline-success:hover, 
    .btn-outline-warning:hover, 
    .btn-outline-info:hover {
        transform: translateX(5px);
        transition: all 0.3s ease;
    }

        .chart-container {
        position: relative;
        width: 100%;
    }
    
    /* Custom chart styling */
    canvas {
        max-height: 300px;
    }
    
    /* Distribution list hover effects */
    .distribution-item {
        padding: 0.75rem;
        border-radius: 8px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .distribution-item:hover {
        background-color: rgba(0, 0, 0, 0.03);
        transform: translateX(5px);
    }
    
    .distribution-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .distribution-item:hover .distribution-icon {
        transform: scale(1.1);
    }
    
    /* Progress bar animation */
    .progress-bar {
        transition: width 1.5s ease-in-out;
    }
    
    /* Chart period dropdown */
    .dropdown-menu {
        border: 1px solid rgba(0,0,0,.1);
        box-shadow: 0 5px 15px rgba(0,0,0,.05);
        border-radius: 8px;
        padding: 0.5rem 0;
    }
    
    .dropdown-item {
        padding: 0.5rem 1rem;
        transition: all 0.2s ease;
    }
    
    .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #4361ee;
    }
    
    /* Card hover effects */
    .card {
        border: 1px solid rgba(0,0,0,.125);
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,.08) !important;
        transform: translateY(-2px);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .chart-container {
            height: 250px !important;
        }
        
        .distribution-item {
            padding: 0.5rem;
        }
        
        .card-header h5 {
            font-size: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    const token = localStorage.getItem('token');
    let activityChart = null;
    let currentPeriod = 'month'; // default: bulan ini
    let allData = {
        umkm: [],
        wisata: [],
        berita: [],
        users: []
    };

    // Initialize dashboard
    document.addEventListener('DOMContentLoaded', async function() {
        await loadAllData();
        await processChartData();
        initChart();
        await loadActivityLogs();
        
        // Auto-refresh every 30 seconds
        setInterval(async () => {
            await loadAllData();
            await processChartData();
            updateChart();
            updateLastUpdated();
        }, 30000);
    });

    // Helper functions
    function safeSet(id, value) {
        const element = document.getElementById(id);
        if (element) {
            element.innerText = value !== undefined && value !== null ? value : '0';
        }
    }

    function formatNumber(num) {
        return num ? num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") : '0';
    }

    function updateLastUpdated() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', { 
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit'
        });
        safeSet('lastUpdated', timeString);
    }

    // Load all data from existing APIs
    async function loadAllData() {
        try {
            // Load UMKM data
            const umkmResponse = await fetch('/api/admin/umkm', {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            allData.umkm = umkmResponse.ok ? await umkmResponse.json() : [];
            
            // Load Wisata data
            const wisataResponse = await fetch('/api/admin/wisata', {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            allData.wisata = wisataResponse.ok ? await wisataResponse.json() : [];
            
            // Load Berita data
            const beritaResponse = await fetch('/api/admin/berita', {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            allData.berita = beritaResponse.ok ? await beritaResponse.json() : [];
            
            // Load Users data
            const usersResponse = await fetch('/api/akun-rt', {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            allData.users = usersResponse.ok ? await usersResponse.json() : [];
            
            // Update counts in UI
            safeSet('totalUmkm', formatNumber(allData.umkm.length));
            safeSet('totalWisata', formatNumber(allData.wisata.length));
            safeSet('totalBerita', formatNumber(allData.berita.length));
            safeSet('totalUsers', formatNumber(allData.users.length));
            
            safeSet('umkmCount', formatNumber(allData.umkm.length));
            safeSet('wisataCount', formatNumber(allData.wisata.length));
            safeSet('beritaCount', formatNumber(allData.berita.length));
            safeSet('usersCount', formatNumber(allData.users.length));
            
            // Calculate totals for progress bars
            const totalData = allData.umkm.length + allData.wisata.length + 
                             allData.berita.length + allData.users.length;
            
            updateProgressBars(
                allData.umkm.length, 
                allData.wisata.length, 
                allData.berita.length, 
                allData.users.length, 
                totalData
            );
            
            updateLastUpdated();
            
        } catch (error) {
            console.error('Error loading data:', error);
            showError('Gagal memuat data dashboard');
        }
    }

    // Process data for chart based on selected period
    async function processChartData() {
        try {
            // Process each data type based on selected period
            const chartData = {
                labels: getChartLabels(),
                umkm: await getDataByPeriod('umkm'),
                wisata: await getDataByPeriod('wisata'),
                berita: await getDataByPeriod('berita')
            };
            
            // Store processed data
            window.chartData = chartData;
            
        } catch (error) {
            console.error('Error processing chart data:', error);
        }
    }

    // Get chart labels based on period
    function getChartLabels() {
        const now = new Date();
        
        switch(currentPeriod) {
            case 'week':
                // Last 7 days
                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                return Array.from({length: 7}, (_, i) => {
                    const date = new Date();
                    date.setDate(date.getDate() - (6 - i));
                    return days[date.getDay()];
                });
                
            case 'month':
                // Last 4 weeks or weeks in current month
                return ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
                
            case 'year':
                // Last 12 months
                const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 
                                  'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                return monthNames;
                
            default:
                return ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
        }
    }

    // Get data count by period
    async function getDataByPeriod(dataType) {
        const data = allData[dataType] || [];
        
        switch(currentPeriod) {
            case 'week':
                return getWeeklyData(data);
            case 'month':
                return getMonthlyData(data);
            case 'year':
                return getYearlyData(data);
            default:
                return getMonthlyData(data);
        }
    }

    // Process data for weekly view
    function getWeeklyData(data) {
        const dailyCounts = Array(7).fill(0);
        const today = new Date();
        
        data.forEach(item => {
            const itemDate = new Date(item.created_at || item.tanggal || Date.now());
            const diffDays = Math.floor((today - itemDate) / (1000 * 60 * 60 * 24));
            
            if (diffDays >= 0 && diffDays < 7) {
                dailyCounts[diffDays]++;
            }
        });
        
        // Reverse to show from oldest to newest
        return dailyCounts.reverse();
    }

    // Process data for monthly view (by week)
    function getMonthlyData(data) {
        const now = new Date();
        const currentMonth = now.getMonth();
        const currentYear = now.getFullYear();
        
        // Get weeks in current month
        const weeks = getWeeksInMonth(currentYear, currentMonth);
        const weeklyCounts = Array(weeks.length).fill(0);
        
        data.forEach(item => {
            const itemDate = new Date(item.created_at || item.tanggal || Date.now());
            
            if (itemDate.getMonth() === currentMonth && 
                itemDate.getFullYear() === currentYear) {
                
                const day = itemDate.getDate();
                // Determine which week this day belongs to
                for (let i = 0; i < weeks.length; i++) {
                    if (day >= weeks[i].startDay && day <= weeks[i].endDay) {
                        weeklyCounts[i]++;
                        break;
                    }
                }
            }
        });
        
        return weeklyCounts;
    }

    // Process data for yearly view
    function getYearlyData(data) {
        const monthlyCounts = Array(12).fill(0);
        const currentYear = new Date().getFullYear();
        
        data.forEach(item => {
            const itemDate = new Date(item.created_at || item.tanggal || Date.now());
            
            if (itemDate.getFullYear() === currentYear) {
                const month = itemDate.getMonth(); // 0-11
                monthlyCounts[month]++;
            }
        });
        
        return monthlyCounts;
    }

    // Helper: Get weeks in a month
    function getWeeksInMonth(year, month) {
        const weeks = [];
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        
        let currentWeek = 1;
        let currentDay = 1;
        
        while (currentDay <= lastDay.getDate()) {
            const startDay = currentDay;
            let endDay = startDay + 6;
            
            if (endDay > lastDay.getDate()) {
                endDay = lastDay.getDate();
            }
            
            weeks.push({
                week: currentWeek,
                startDay: startDay,
                endDay: endDay
            });
            
            currentDay = endDay + 1;
            currentWeek++;
            
            if (currentWeek > 4) break; // Max 4 weeks for chart
        }
        
        return weeks;
    }

    // Update progress bars
    function updateProgressBars(umkm, wisata, berita, users, total) {
        if (total === 0) return;
        
        const umkmPercent = Math.min(100, Math.round((umkm / total) * 100));
        const wisataPercent = Math.min(100, Math.round((wisata / total) * 100));
        const beritaPercent = Math.min(100, Math.round((berita / total) * 100));
        const usersPercent = Math.min(100, Math.round((users / total) * 100));
        
        document.getElementById('umkmProgress').style.width = umkmPercent + '%';
        document.getElementById('wisataProgress').style.width = wisataPercent + '%';
        document.getElementById('beritaProgress').style.width = beritaPercent + '%';
        document.getElementById('usersProgress').style.width = usersPercent + '%';
    }

    // Initialize chart
    function initChart() {
        const ctx = document.getElementById('activityChart');
        if (!ctx) return;
        
        if (activityChart) {
            activityChart.destroy();
        }
        
        // Get initial data
        const chartData = window.chartData || {
            labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
            umkm: [0, 0, 0, 0],
            wisata: [0, 0, 0, 0],
            berita: [0, 0, 0, 0]
        };
        
        activityChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'UMKM',
                        data: chartData.umkm,
                        backgroundColor: 'rgba(67, 97, 238, 0.7)',
                        borderColor: '#4361ee',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Wisata',
                        data: chartData.wisata,
                        backgroundColor: 'rgba(6, 214, 160, 0.7)',
                        borderColor: '#06d6a0',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Berita',
                        data: chartData.berita,
                        backgroundColor: 'rgba(255, 209, 102, 0.7)',
                        borderColor: '#ffd166',
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            borderDash: [3, 3]
                        },
                        ticks: {
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                }
            }
        });
    }

    // Update chart with new data
    function updateChart() {
        if (!activityChart || !window.chartData) return;
        
        const chartData = window.chartData;
        
        activityChart.data.labels = chartData.labels;
        activityChart.data.datasets[0].data = chartData.umkm;
        activityChart.data.datasets[1].data = chartData.wisata;
        activityChart.data.datasets[2].data = chartData.berita;
        
        activityChart.update('none'); // Update without animation
    }

    // Change chart period
    async function changeChartPeriod(period) {
        currentPeriod = period;
        
        // Update dropdown button text
        const dropdownBtn = document.querySelector('#activityChart').closest('.card').querySelector('.dropdown-toggle');
        const icon = dropdownBtn.querySelector('i');
        const periodText = period === 'week' ? 'Minggu Ini' : 
                          period === 'month' ? 'Bulan Ini' : 'Tahun Ini';
        dropdownBtn.innerHTML = `<i class="${icon.className}"></i> ${periodText}`;
        
        // Process new data and update chart
        await processChartData();
        updateChart();
        
        showToast('info', `Chart diperbarui untuk periode ${periodText.toLowerCase()}`);
    }

    // Load activity logs
    async function loadActivityLogs() {
        try {
            const response = await fetch('/api/admin/activity-logs', {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            
            if (!response.ok) {
                throw new Error('Failed to fetch activity logs');
            }
            
            const data = await response.json();
            const logs = Array.isArray(data) ? data : [];
            const tbody = document.getElementById('activityLogs');
            
            if (!tbody) return;
            
            if (logs.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="fas fa-inbox me-2"></i> Belum ada aktivitas
                        </td>
                    </tr>`;
                return;
            }
            
            let html = '';
            logs.slice(0, 5).forEach((log, index) => {
                const userName = log.user?.name || 'System';
                const activity = log.aktivitas || 'Aktivitas';
                const description = log.keterangan || '';
                const date = new Date(log.created_at);
                const timeString = date.toLocaleTimeString('id-ID', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });
                const dateString = date.toLocaleDateString('id-ID');
                
                // Determine status color
                let statusClass = 'secondary';
                if (activity.toLowerCase().includes('tambah') || activity.toLowerCase().includes('buat')) {
                    statusClass = 'success';
                } else if (activity.toLowerCase().includes('edit') || activity.toLowerCase().includes('update')) {
                    statusClass = 'warning';
                } else if (activity.toLowerCase().includes('hapus') || activity.toLowerCase().includes('delete')) {
                    statusClass = 'danger';
                }
                
                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>
                            <div class="fw-semibold">${userName}</div>
                            <small class="text-muted">${log.user?.role || 'Admin'}</small>
                        </td>
                        <td>
                            <div class="fw-medium">${activity}</div>
                            ${description ? `<small class="text-muted">${description}</small>` : ''}
                        </td>
                        <td>
                            <div>${timeString}</div>
                            <small class="text-muted">${dateString}</small>
                        </td>
                        <td class="text-end">
                            <span class="badge bg-${statusClass} bg-opacity-10 text-${statusClass}">
                                ${activity}
                            </span>
                        </td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
            
        } catch (error) {
            console.error('Error loading activity logs:', error);
            const tbody = document.getElementById('activityLogs');
            if (tbody) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center text-danger py-4">
                            <i class="fas fa-exclamation-triangle me-2"></i> Gagal memuat aktivitas
                        </td>
                    </tr>`;
            }
        }
    }

    // Utility functions
    function refreshDashboard() {
        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Loading...';
        
        Promise.all([
            loadAllData(),
            processChartData(),
            loadActivityLogs()
        ]).then(() => {
            updateChart();
            btn.innerHTML = originalText;
            showToast('success', 'Dashboard berhasil diperbarui');
        }).catch(error => {
            btn.innerHTML = originalText;
            showError('Gagal memperbarui dashboard');
        });
    }

    function generateReport() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const reportData = {
        umkm: allData.umkm.length,
        wisata: allData.wisata.length,
        berita: allData.berita.length,
        users: allData.users.length,
        period: currentPeriod,
        lastUpdated: new Date().toLocaleString('id-ID')
    };

    /* ======================
       JUDUL
    ====================== */
    doc.setFontSize(16);
    doc.text('LAPORAN DATA SISTEM', 105, 20, { align: 'center' });

    doc.setFontSize(11);
    doc.text(`Periode: ${reportData.period}`, 14, 35);
    doc.text(`Terakhir diperbarui: ${reportData.lastUpdated}`, 14, 42);

    /* ======================
       GARIS PEMBATAS
    ====================== */
    doc.line(14, 48, 196, 48);

    /* ======================
       ISI LAPORAN
    ====================== */
    let y = 60;
    doc.text(`Jumlah UMKM      : ${reportData.umkm}`, 14, y); y += 8;
    doc.text(`Jumlah Wisata   : ${reportData.wisata}`, 14, y); y += 8;
    doc.text(`Jumlah Berita   : ${reportData.berita}`, 14, y); y += 8;
    doc.text(`Jumlah Pengguna : ${reportData.users}`, 14, y); y += 8;

    /* ======================
       FOOTER
    ====================== */
    doc.setFontSize(9);
    doc.text(
        'Dokumen ini dihasilkan secara otomatis oleh sistem',
        105,
        285,
        { align: 'center' }
    );

    /* ======================
       DOWNLOAD PDF
    ====================== */
    doc.save(`laporan-${reportData.period}.pdf`);
}

    // Enhanced toast notification
    function showToast(type, message) {
        // Remove existing toasts
        document.querySelectorAll('.custom-toast').forEach(toast => toast.remove());
        
        const toast = document.createElement('div');
        toast.className = `custom-toast position-fixed bottom-0 end-0 p-3`;
        toast.style.zIndex = '1050';
        
        const typeConfig = {
            success: { icon: 'check-circle', title: 'Berhasil' },
            info: { icon: 'info-circle', title: 'Info' },
            warning: { icon: 'exclamation-triangle', title: 'Peringatan' },
            danger: { icon: 'exclamation-circle', title: 'Error' }
        };
        
        const config = typeConfig[type] || typeConfig.info;
        
        toast.innerHTML = `
            <div class="toast show" role="alert" style="min-width: 300px;">
                <div class="toast-header bg-${type} text-white">
                    <i class="fas fa-${config.icon} me-2"></i>
                    <strong class="me-auto">${config.title}</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    function showError(message) {
        showToast('danger', message);
    }
</script>
@endpush