@extends('landing.layouts.app')

@section('title', $berita->judul . ' - Berita & Kegiatan - SIPADES')

@push('styles')
<style>
    /* ========== VARIABLES ========== */
    :root {
        --primary-blue: #3498db;
        --dark-blue: #2980b9;
        --light-blue: #e3f2fd;
        --sky-blue: #87CEEB;
        --dark-bg: #121212;
        --card-dark: #1e1e1e;
        --text-light: #ffffff;
        --text-muted: #b0b0b0;
        --border-dark: #2d2d2d;
        --success-green: #27ae60;
        --warning-orange: #f39c12;
        --danger-red: #e74c3c;
    }

    /* ========== GLOBAL STYLES ========== */
    body {
        background-color: var(--dark-bg) !important;
        color: var(--text-light) !important;
    }

    /* ========== HERO SECTION ========== */
    .hero-section {
        background: linear-gradient(135deg, rgba(18, 18, 18, 0.9), rgba(52, 152, 219, 0.8)),
                    url('https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        padding: 120px 0 80px;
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

    /* ========== TYPOGRAPHY ========== */
    .section-title {
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 40px;
        font-weight: 700;
        color: var(--text-light) !important;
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

    /* ========== CARD STYLES ========== */
    .detail-card {
        background: var(--card-dark);
        border: 1px solid var(--border-dark);
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        color: var(--text-light);
    }

    .detail-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(185, 186, 186, 0.2);
        border-color: var(--primary-blue);
    }

    .sidebar-card {
        background: var(--card-dark);
        border: 1px solid var(--border-dark);
        border-radius: 15px;
        color: var(--text-light);
        overflow: hidden;
    }

    /* ========== BLOG CONTENT ========== */
    .blog-content {
        line-height: 1.8;
        font-size: 1.1rem;
        color: var(--text-light);
    }

    .blog-content p {
        margin-bottom: 1.5rem;
    }

    .blog-content h1,
    .blog-content h2,
    .blog-content h3,
    .blog-content h4,
    .blog-content h5,
    .blog-content h6 {
        color: var(--text-light) !important;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    .blog-content ul,
    .blog-content ol {
        padding-left: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .blog-content li {
        margin-bottom: 0.5rem;
    }

    /* ========== IMAGE STYLES ========== */
    .featured-image {
        width: 100%;
        max-height: 500px;
        object-fit: cover;
        border-radius: 10px;
        transition: transform 0.5s ease;
    }

    .featured-image:hover {
        transform: scale(1.02);
    }

    .related-image {
        height: 200px;
        width: 100%;
        object-fit: cover;
        border-radius: 10px 10px 0 0;
        transition: transform 0.5s ease;
    }

    .related-card:hover .related-image {
        transform: scale(1.05);
    }

    /* ========== META INFO ========== */
    .meta-item {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        border: 1px solid var(--border-dark);
        transition: all 0.3s ease;
    }

    .meta-item:hover {
        background: rgba(52, 152, 219, 0.1);
        border-color: var(--primary-blue);
        transform: translateY(-2px);
    }

    /* ========== BADGE STYLES ========== */
    .category-badge {
        background: rgba(52, 152, 219, 0.2);
        color: var(--primary-blue);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid rgba(52, 152, 219, 0.3);
    }

    .date-badge {
        background: rgba(39, 174, 96, 0.2);
        color: var(--success-green);
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 500;
    }

    /* ========== LIST GROUP ========== */
    .list-group-item {
        background: transparent;
        border: none;
        border-bottom: 1px solid var(--border-dark);
        color: var(--text-light);
        transition: all 0.3s ease;
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    .list-group-item:hover {
        background: rgba(52, 152, 219, 0.1);
        padding-left: 25px;
    }

    .list-group-item.active {
        background: rgba(52, 152, 219, 0.2);
        border-left: 4px solid var(--primary-blue);
        color: var(--text-light);
    }

    /* ========== BUTTON STYLES ========== */
    .btn-primary {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        border: none;
        color: white;
        transition: all 0.3s ease;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue));
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-blue);
        color: var(--primary-blue);
        background: transparent;
        border-radius: 10px;
        padding: 10px 20px;
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background: var(--primary-blue);
        color: white;
        transform: translateY(-2px);
    }

    /* ========== NAVIGATION ========== */
    .breadcrumb {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border-radius: 10px;
        padding: 15px 20px;
        border: 1px solid var(--border-dark);
    }

    .breadcrumb-item a {
        color: var(--text-light) !important;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: var(--sky-blue) !important;
    }

    .breadcrumb-item.active {
        color: var(--text-muted) !important;
    }

    /* ========== STATS CARD ========== */
    .stats-card {
        background: linear-gradient(135deg, rgba(52, 152, 219, 0.15), rgba(135, 206, 235, 0.1));
        border: 1px solid rgba(52, 152, 219, 0.2);
        border-radius: 10px;
        color: var(--text-light);
        transition: all 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.2);
    }

    /* ========== RELATED CARDS ========== */
    .related-card {
        background: var(--card-dark);
        border: 1px solid var(--border-dark);
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        color: var(--text-light);
    }

    .related-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(185, 186, 186, 0.2);
        border-color: var(--primary-blue);
    }

    /* ========== TEXT COLORS ========== */
    .text-muted {
        color: var(--text-muted) !important;
    }

    .text-primary {
        color: var(--primary-blue) !important;
    }

    .text-success {
        color: var(--success-green) !important;
    }

    /* ========== BORDER COLORS ========== */
    .border-primary {
        border-color: var(--primary-blue) !important;
    }

    .border-dark {
        border-color: var(--border-dark) !important;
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

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .hero-section {
            padding: 80px 0 60px;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .featured-image {
            max-height: 300px;
        }
        
        .blog-content {
            font-size: 1rem;
        }
    }

    /* ========== SCROLLBAR ========== */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--dark-bg);
    }

    ::-webkit-scrollbar-thumb {
        background: var(--primary-blue);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--dark-blue);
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
                    <span class="badge bg-primary mb-3 px-3 py-2" style="font-size: 14px;">
                        <i class="fas fa-newspaper me-2"></i>Detail Berita
                    </span>
                    <h1 class="display-5 fw-bold mb-3">{{ $berita->judul }}</h1>
                </div>
                
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('branda') }}" class="text-decoration-none d-flex align-items-center">
                                <i class="fas fa-home me-2"></i> Beranda
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Detail Berita
                        </li>
                    </ol>
                </nav>
            </div>
            
            <div class="col-lg-4">
                <div class="detail-card border-0 p-4">
                    <div class="text-center">
                        <div class="stats-icon mb-3" style="width: 80px; height: 80px; margin: 0 auto;">
                            <i class="fas fa-calendar-alt fs-3"></i>
                        </div>
                        <h6 class="mb-2">Tanggal Publikasi</h6>
                        <p class="mb-0 text-muted">{{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Detail Berita -->
<section class="py-5">
    <div class="container">
        <div class="row fade-in-up">
            <!-- Konten Berita -->
            <div class="col-lg-8 mb-5 mb-lg-0">
                <article class="detail-card p-4">
                    <!-- Meta Info -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="meta-item p-3 d-flex align-items-center">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Penulis</h6>
                                    <p class="mb-0 text-muted small">{{ $berita->user->name ?? 'Admin Desa' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="meta-item p-3 d-flex align-items-center">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Lokasi</h6>
                                    <p class="mb-0 text-muted small">
                                        @if($berita->user && $berita->user->rt)
                                            RT {{ $berita->user->rt->nomor_rt }} / RW {{ $berita->user->rt->rw->nomor_rw ?? '-' }}
                                        @else
                                            Desa
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gambar Utama -->
                    @if($berita->foto)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $berita->foto) }}" 
                             alt="{{ $berita->judul }}" 
                             class="featured-image shadow-sm">
                        <p class="text-muted text-center mt-2 small">
                            <i class="fas fa-image me-1"></i> Ilustrasi: {{ $berita->judul }}
                        </p>
                    </div>
                    @endif

                    <!-- Konten -->
                    <div class="blog-content my-4">
                        {!! nl2br(e($berita->isi)) !!}
                    </div>

                    <!-- Tags & Kategori -->
                    <div class="border-top border-bottom py-4 my-5">
                        <div class="d-flex flex-wrap align-items-center justify-content-between">
                            <div>
                                <h6 class="mb-3">Kategori:</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @php
                                        $kategori = '';
                                        if (strpos(strtolower($berita->judul), 'pelatihan') !== false || 
                                            strpos(strtolower($berita->judul), 'bimbingan') !== false) {
                                            $kategori = 'Kegiatan';
                                        } elseif (strpos(strtolower($berita->judul), 'pengumuman') !== false) {
                                            $kategori = 'Pengumuman';
                                        } else {
                                            $kategori = 'Berita';
                                        }
                                    @endphp
                                    <span class="category-badge">
                                        <i class="fas fa-tag me-1"></i> {{ $kategori }}
                                    </span>
                                    @if($berita->user && $berita->user->rt)
                                        <span class="category-badge">
                                            <i class="fas fa-home me-1"></i> RT {{ $berita->user->rt->nomor_rt }}
                                        </span>
                                    @endif
                                    <span class="category-badge">
                                        <i class="fas fa-village me-1"></i> Desa
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigasi Berita -->
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                        @php
                            $prevBerita = \App\Models\Berita::where('id', '<', $berita->id)->latest('id')->first();
                            $nextBerita = \App\Models\Berita::where('id', '>', $berita->id)->oldest('id')->first();
                        @endphp
                        
                        @if($prevBerita)
                        <a href="{{ route('berita.detail', $prevBerita->id) }}" class="btn btn-outline-primary text-start">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-arrow-left me-3 fs-4"></i>
                                <div>
                                    <div class="small text-muted mb-1">Berita Sebelumnya</div>
                                    <div class="fw-semibold">{{ Str::limit($prevBerita->judul, 40) }}</div>
                                </div>
                            </div>
                        </a>
                        @endif

                        @if($nextBerita)
                        <a href="{{ route('berita.detail', $nextBerita->id) }}" class="btn btn-outline-primary text-end">
                            <div class="d-flex align-items-center justify-content-end">
                                <div>
                                    <div class="small text-muted mb-1">Berita Selanjutnya</div>
                                    <div class="fw-semibold">{{ Str::limit($nextBerita->judul, 40) }}</div>
                                </div>
                                <i class="fas fa-arrow-right ms-3 fs-4"></i>
                            </div>
                        </a>
                        @endif
                    </div>
                </article>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Berita Terbaru -->
                <div class="sidebar-card mb-4">
                    <div class="card-header border-bottom border-dark py-4 px-4">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <div class="bg-primary rounded-circle p-2 me-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <span>Berita Terbaru</span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach($beritaTerbaru as $item)
                            <a href="{{ route('berita.detail', $item->id) }}" 
                               class="list-group-item list-group-item-action py-3 px-4 {{ $item->id == $berita->id ? 'active' : '' }}">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ Str::limit($item->judul, 50) }}</h6>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted">
                                        <i class="far fa-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->diffForHumans() }}
                                    </small>
                                    <span class="date-badge">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M') }}
                                    </span>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="sidebar-card">
                    <div class="card-header border-bottom border-dark py-4 px-4">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <div class="bg-primary rounded-circle p-2 me-3">
                                <i class="fas fa-chart-bar text-white"></i>
                            </div>
                            <span>Statistik Berita</span>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="stats-card text-center p-3">
                                    <div class="display-6 fw-bold mb-2">{{ \App\Models\Berita::count() }}</div>
                                    <div class="small text-muted">Total Berita</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stats-card text-center p-3">
                                    <div class="display-6 fw-bold mb-2 text-success">
                                        {{ \App\Models\Berita::whereMonth('tanggal', now()->month)->count() }}
                                    </div>
                                    <div class="small text-muted">Bulan Ini</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-center mt-3">
                                    <p class="small text-muted mb-0">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Update terbaru: {{ now()->translatedFormat('d F Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Berita Terkait -->
<section class="py-5" style="background: rgba(0, 0, 0, 0.3);">
    <div class="container">
        <h2 class="section-title text-center mb-5">
            <i class="fas fa-newspaper text-primary me-3"></i>Berita Lainnya
        </h2>
        
        <div class="row g-4 fade-in-up">
            @php
                $relatedBerita = \App\Models\Berita::where('id', '!=', $berita->id)
                    ->latest()
                    ->take(3)
                    ->get();
            @endphp
            
            @foreach($relatedBerita as $item)
            <div class="col-lg-4 col-md-6">
                <div class="related-card">
                    <div class="position-relative overflow-hidden">
                        <img src="{{ $item->foto ? asset('storage/' . $item->foto) : 'https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80' }}" 
                             class="related-image" alt="{{ $item->judul }}">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="date-badge">
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d M') }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">{{ Str::limit($item->judul, 60) }}</h5>
                        <p class="card-text text-muted mb-4">{{ Str::limit(strip_tags($item->isi), 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle p-1 me-2">
                                    <i class="fas fa-user text-white" style="font-size: 12px;"></i>
                                </div>
                                <small class="text-muted">{{ $item->user->name ?? 'Admin' }}</small>
                            </div>
                            <a href="{{ route('berita.detail', $item->id) }}" class="text-primary text-decoration-none small">
                                Baca <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if(targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if(targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Add animation to cards on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all cards
    document.querySelectorAll('.detail-card, .sidebar-card, .related-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease-out';
        observer.observe(card);
    });
    
    // Copy URL to clipboard
    const copyUrlBtn = document.getElementById('copy-url-btn');
    if (copyUrlBtn) {
        copyUrlBtn.addEventListener('click', function() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check me-2"></i> Tersalin!';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
        });
    }
});
</script>
@endpush