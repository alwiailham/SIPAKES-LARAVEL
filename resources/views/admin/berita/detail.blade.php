@extends('admin.layouts.app')

@section('title', 'Detail Berita')
@section('page-title', 'Detail Berita')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow border-0">
            <div class="card-header bg-gradient-info text-white py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-newspaper me-2"></i>Detail Berita
                        </h5>
                        <small class="opacity-75 mt-1 d-block">
                            <i class="bi bi-info-circle me-1"></i>
                            Informasi lengkap berita yang dipilih
                        </small>
                    </div>
                    <a href="{{ url('/admin/berita') }}" 
                       class="btn btn-light btn-sm px-4 d-inline-flex align-items-center gap-2">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- KONTEN UTAMA --}}
    <div class="col-lg-8">
        <div class="card shadow border-0 h-100">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-semibold text-dark">
                    <i class="bi bi-card-text me-2 text-info"></i>
                    Konten Berita
                </h6>
            </div>
            
            <div class="card-body p-4">
                {{-- Judul Berita --}}
                <h1 id="judul" class="fw-bold mb-3 text-dark">
                    <span class="text-info">|</span> Memuat judul...
                </h1>
                
                {{-- Metadata --}}
                <div class="d-flex flex-wrap gap-4 text-muted mb-4 pb-2 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-calendar3 text-info"></i>
                        <span id="tanggal" class="small">-</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock text-info"></i>
                        <span id="waktu" class="small">-</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt text-info"></i>
                        <span id="rtRw" class="small">-</span>
                    </div>
                </div>

                {{-- Penulis --}}
                <div class="mb-4">
                    <div class="bg-light rounded-3 p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white rounded-2 p-2 shadow-sm">
                                <i class="bi bi-person-circle fs-4 text-info"></i>
                            </div>
                            <div>
                                <small class="text-muted text-uppercase small fw-semibold">Ditulis Oleh</small>
                                <h6 id="penulis" class="mb-0 fw-semibold">Memuat penulis...</h6>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Konten --}}
                <div class="content-wrapper mb-5">
                    <div class="lead text-secondary mb-3 fst-italic border-start border-3 border-info ps-3" 
                         id="isiIntro">
                        Memuat intro...
                    </div>
                    <div class="news-content" id="isi" style="line-height: 1.8;">
                        Memuat konten berita...
                    </div>
                </div>

                {{-- Footer Actions --}}
                <div class="border-top pt-4 mt-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                        <small class="text-muted d-flex align-items-center gap-2">
                            <i class="bi bi-shield-lock text-info"></i>
                            <span>Akses terbatas untuk administrator</span>
                        </small>
                        
                        <button onclick="hapusBerita()" 
                                class="btn btn-outline-danger d-inline-flex align-items-center gap-2 px-4">
                            <i class="bi bi-trash3"></i>
                            <span>Hapus Berita</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SIDEBAR --}}
    <div class="col-lg-4">
        <div class="sticky-sidebar">
            {{-- Gambar Berita --}}
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-semibold text-dark">
                        <i class="bi bi-image me-2 text-info"></i>
                        Gambar Berita
                    </h6>
                </div>
                
                <div class="card-body p-4">
                    <div id="gambarContainer">
                        {{-- Gambar ada --}}
                        <div id="gambarAda" class="text-center">
                            <div class="image-wrapper mb-3">
                                <img id="fotoBerita"
                                     class="img-fluid rounded-3 shadow"
                                     style="max-height: 300px; width: 100%; object-fit: cover;"
                                     alt="Foto Berita">
                            </div>
                            <small class="text-muted d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-info-circle"></i>
                                Gambar ilustrasi berita
                            </small>
                        </div>
                        
                        {{-- Gambar tidak ada --}}
                        <div id="noGambar" class="text-center d-none">
                            <div class="no-image-placeholder mb-3">
                                <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                            </div>
                            <p class="text-muted mb-0">Tidak ada gambar berita</p>
                            <small class="text-muted">Silakan unggah gambar untuk berita ini</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informasi Tambahan --}}
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-semibold text-dark">
                        <i class="bi bi-info-circle me-2 text-info"></i>
                        Informasi Detail
                    </h6>
                </div>
                
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 pb-2 border-bottom d-flex justify-content-between align-items-center">
                            <small class="text-muted">Status</small>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                <i class="bi bi-check-circle-fill me-1 small"></i>
                                Published
                            </span>
                        </li>
                        
                        <li class="mb-3 pb-2 border-bottom d-flex justify-content-between align-items-center">
                            <small class="text-muted">Kategori</small>
                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                                <i class="bi bi-tag me-1 small"></i>
                                Berita Umum
                            </span>
                        </li>
                        
                        <li class="mb-3 pb-2 border-bottom d-flex justify-content-between align-items-center">
                            <small class="text-muted">Views</small>
                            <span class="fw-semibold">
                                <i class="bi bi-eye me-1 text-info"></i>
                                1,234
                            </span>
                        </li>
                        
                        <li class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Update Terakhir</small>
                            <span class="small" id="updatedAt">-</span>
                        </li>
                    </ul>
                    
                    <div class="mt-4 pt-2">
                        <div class="alert alert-info bg-opacity-10 border-0 rounded-3 py-2 px-3 mb-0">
                            <small class="d-flex align-items-center gap-2">
                                <i class="bi bi-lightbulb"></i>
                                <span>Berita ini hanya dapat dikelola oleh administrator</span>
                            </small>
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
    /* Card Styles */
    .card {
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #0dcaf0 0%, #0d6efd 100%);
    }
    
    /* Sidebar Sticky */
    .sticky-sidebar {
        position: sticky;
        top: 90px;
    }
    
    /* Content Styles */
    .news-content {
        color: #2c3e50;
        text-align: justify;
    }
    
    .news-content p {
        margin-bottom: 1.2rem;
        line-height: 1.8;
    }
    
    .lead {
        font-size: 1.1rem;
        color: #495057;
        font-weight: 400;
        line-height: 1.7;
    }
    
    .content-wrapper {
        background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
        padding: 2rem;
        border-radius: 16px;
        border: 1px solid rgba(13, 202, 240, 0.1);
    }
    
    /* Image Styles */
    .image-wrapper {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .image-wrapper:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 25px rgba(13, 202, 240, 0.2);
    }
    
    .no-image-placeholder {
        width: 100%;
        min-height: 200px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px dashed #dee2e6;
    }
    
    /* Badge Styles */
    .badge {
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    
    /* Button Styles */
    .btn-outline-danger {
        border-width: 2px;
    }
    
    .btn-outline-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.2);
    }
    
    .btn-light {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        font-weight: 500;
    }
    
    .btn-light:hover {
        background: white;
        color: #0d6efd;
        transform: translateY(-2px);
    }
    
    /* Typography */
    h1 {
        font-size: 2rem;
        line-height: 1.3;
    }
    
    @media (max-width: 768px) {
        h1 {
            font-size: 1.6rem;
        }
        
        .content-wrapper {
            padding: 1.5rem;
        }
    }
    
    @media (max-width: 576px) {
        h1 {
            font-size: 1.4rem;
        }
        
        .content-wrapper {
            padding: 1.2rem;
        }
    }
    
    /* List Styles */
    .list-unstyled li {
        transition: all 0.2s ease;
    }
    
    .list-unstyled li:hover {
        transform: translateX(5px);
    }
    
    /* Alert Styles */
    .alert-info {
        background: rgba(13, 202, 240, 0.05);
        color: #0d6efd;
        border: 1px solid rgba(13, 202, 240, 0.2);
    }
    
    /* Animation */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .card {
        animation: fadeIn 0.5s ease;
    }
    
    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #0dcaf0;
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #0d6efd;
    }
</style>
@endpush

@push('scripts')
<script>
const token = localStorage.getItem('token');
const id = "{{ $id }}";

/* ======================
   LOAD DETAIL BERITA
====================== */
fetch('/api/admin/berita/' + id, {
    headers: {
        'Authorization': 'Bearer ' + token,
        'Accept': 'application/json'
    }
})
.then(res => {
    if (!res.ok) {
        if (res.status === 401) {
            throw new Error('Sesi anda telah berakhir. Silakan login kembali.');
        }
        if (res.status === 404) {
            throw new Error('Berita tidak ditemukan');
        }
        throw new Error('Gagal memuat data berita');
    }
    return res.json();
})
.then(data => {
    // Set judul
    document.getElementById('judul').innerHTML = `<span class="text-info">|</span> ${data.judul || 'Tidak ada judul'}`;
    
    // Format tanggal
    const tanggal = new Date(data.tanggal);
    if (!isNaN(tanggal)) {
        document.getElementById('tanggal').innerText = tanggal.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        document.getElementById('waktu').innerText = tanggal.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            timeZoneName: 'short'
        });
    }
    
    // Set lokasi
    const rt = data.user?.rt?.nomor_rt ?? '-';
    const rw = data.user?.rt?.rw?.nomor_rw ?? '-';
    document.getElementById('rtRw').innerHTML = `RT ${rt} / RW ${rw}`;
    
    // Set penulis
    document.getElementById('penulis').innerText = data.user?.name || 'Tidak diketahui';
    
    // Set konten
    const isi = data.isi || 'Tidak ada konten berita';
    document.getElementById('isiIntro').innerText = isi.length > 150 
        ? isi.substring(0, 150) + '...' 
        : isi;
    document.getElementById('isi').innerHTML = isi.replace(/\n/g, '<br>');
    
    // Set gambar
    const fotoBerita = document.getElementById('fotoBerita');
    const gambarAda = document.getElementById('gambarAda');
    const noGambar = document.getElementById('noGambar');
    
    if (data.foto) {
        fotoBerita.src = '/storage/' + data.foto;
        fotoBerita.alt = data.judul || 'Foto Berita';
        gambarAda.classList.remove('d-none');
        noGambar.classList.add('d-none');
    } else {
        gambarAda.classList.add('d-none');
        noGambar.classList.remove('d-none');
    }
    
    // Set updated_at
    if (data.updated_at) {
        const updated = new Date(data.updated_at);
        if (!isNaN(updated)) {
            document.getElementById('updatedAt').innerText = updated.toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
    }
})
.catch(error => {
    console.error('Error:', error);
    
    let errorMessage = error.message;
    let redirectUrl = '/admin/berita';
    
    if (error.message.includes('Sesi')) {
        redirectUrl = '/login';
    }
    
    Swal.fire({
        icon: 'error',
        title: 'Gagal Memuat Berita',
        text: errorMessage,
        confirmButtonText: 'Kembali',
        confirmButtonColor: '#0d6efd'
    }).then(() => {
        window.location.href = redirectUrl;
    });
});

/* ======================
   HAPUS BERITA
====================== */
function hapusBerita() {
    Swal.fire({
        title: 'Hapus Berita?',
        html: `
            <div class="text-center">
                <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                <p class="mt-3 mb-0">Berita yang dihapus <strong>tidak dapat dipulihkan</strong> kembali!</p>
                <small class="text-muted">Data akan dihapus permanen dari sistem</small>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-2"></i>Ya, Hapus Permanen',
        cancelButtonText: '<i class="bi bi-x me-2"></i>Batalkan',
        reverseButtons: true,
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Tampilkan loading
            Swal.fire({
                title: 'Menghapus...',
                html: 'Mohon tunggu, sedang memproses',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('/api/admin/berita/' + id, {
                method: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(async response => {
                if (response.ok) {
                    return { success: true };
                } else {
                    const error = await response.json();
                    throw new Error(error.message || 'Gagal menghapus berita');
                }
            })
            .then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Dihapus!',
                    html: 'Berita telah dihapus dari sistem',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '/admin/berita';
                });
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menghapus!',
                    text: error.message || 'Terjadi kesalahan saat menghapus berita',
                    confirmButtonColor: '#0d6efd'
                });
            });
        }
    });
}

/* ======================
   HANDLE SESSION MESSAGES
====================== */
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session('success') }}',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false,
    toast: true,
    position: 'top-end'
});
@endif

@if(session('error'))
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: '{{ session('error') }}',
    confirmButtonColor: '#0d6efd'
});
@endif
</script>
@endpush