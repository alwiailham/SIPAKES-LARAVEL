@extends('rt.layouts.app')

@section('title', 'Manajemen Berita RT')
@section('page-title', 'Manajemen Berita RT')

{{-- ===== PAGE ACTIONS (BUTTON DI HEADER) ===== --}}
@section('page-actions')
<div class="d-flex gap-2 align-items-center">
    <div class="me-3">
        <span class="text-muted me-2">Tampilan:</span>
        <div class="btn-group btn-group-sm" role="group" aria-label="View Toggle">
            <button type="button" id="gridView" class="btn btn-outline-secondary active">
                <i class="fas fa-th-large"></i>
            </button>
            <button type="button" id="listView" class="btn btn-outline-secondary">
                <i class="fas fa-list"></i>
            </button>
        </div>
    </div>

    <a href="{{ url('/rt/berita/create') }}" class="btn btn-primary shadow-sm d-flex align-items-center gap-2">
        <i class="fas fa-plus-circle"></i>
        <span>Buat Berita Baru</span>
    </a>
</div>
@endsection

{{-- ===== CONTENT ===== --}}
@section('content')
<div class="container-fluid px-0">
    {{-- Header Info --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 bg-gradient-primary shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="text-white mb-1">
                                <i class="fas fa-newspaper me-2"></i>
                                Informasi & Berita Terkini
                            </h5>
                            <p class="text-white-50 mb-0">
                                Kelola informasi dan berita penting untuk warga RT
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="bg-white rounded-pill px-4 py-2 d-inline-block">
                                <small class="text-muted me-2">Total Berita:</small>
                                <span id="totalBerita" class="fw-bold text-primary fs-5">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Loading State --}}
    <div id="loadingState" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Memuat...</span>
        </div>
        <p class="text-muted mt-3">Memuat data berita...</p>
    </div>

    {{-- Grid View Container --}}
    <div id="gridViewContainer" class="row" style="display: none;">
        {{-- Cards will be inserted here --}}
    </div>

    {{-- List View Container --}}
    <div id="listViewContainer" class="row" style="display: none;">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 ps-4" width="60">#</th>
                                <th class="py-3">Gambar</th>
                                <th class="py-3">Judul Berita</th>
                                <th class="py-3">Tanggal</th>
                                <th class="py-3">Isi Berita</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 pe-4 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="listViewTable">
                            {{-- Table rows will be inserted here --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Empty State --}}
    <div id="emptyState" class="row" style="display: none;">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="text-muted mb-4">
                        <i class="fas fa-newspaper fa-4x opacity-25"></i>
                    </div>
                    <h5 class="text-muted mb-3">Belum Ada Berita</h5>
                    <p class="text-muted mb-4">
                        Mulai dengan membagikan informasi penting kepada warga RT Anda
                    </p>
                    <a href="{{ url('/rt/berita/create') }}" class="btn btn-primary px-4">
                        <i class="fas fa-plus me-2"></i>Buat Berita Pertama
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .berita-card {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
        overflow: hidden;
    }
    .berita-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        border-color: #0d6efd;
    }
    .berita-image {
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .berita-card:hover .berita-image {
        transform: scale(1.05);
    }
    .card-title {
        color: #2c3e50;
        font-weight: 600;
    }
    .date-badge {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .btn-group .btn.active {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
    .status-published {
        color: #198754;
        font-weight: 500;
    }
    .status-draft {
        color: #6c757d;
        font-weight: 500;
    }
    .view-count {
        color: #6c757d;
        font-size: 0.875rem;
    }
</style>
@endpush

@push('scripts')
<script>
const token = localStorage.getItem('token');
const totalBeritaEl = document.getElementById('totalBerita');
const loadingState = document.getElementById('loadingState');
const gridViewContainer = document.getElementById('gridViewContainer');
const listViewContainer = document.getElementById('listViewContainer');
const listViewTable = document.getElementById('listViewTable');
const emptyState = document.getElementById('emptyState');
const gridViewBtn = document.getElementById('gridView');
const listViewBtn = document.getElementById('listView');

let beritaData = [];

// Toggle View Functions
gridViewBtn.addEventListener('click', () => {
    gridViewBtn.classList.add('active');
    listViewBtn.classList.remove('active');
    gridViewContainer.style.display = 'flex';
    listViewContainer.style.display = 'none';
});

listViewBtn.addEventListener('click', () => {
    listViewBtn.classList.add('active');
    gridViewBtn.classList.remove('active');
    gridViewContainer.style.display = 'none';
    listViewContainer.style.display = 'block';
});

/* ======================
   FORMAT TANGGAL
====================== */
function formatTanggal(tanggal) {
    if (!tanggal) return '-';
    const d = new Date(tanggal);
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    };
    return d.toLocaleDateString('id-ID', options);
}

/* ======================
   FORMAT TANGGAL SINGKAT
====================== */
function formatTanggalSingkat(tanggal) {
    if (!tanggal) return '-';
    const d = new Date(tanggal);
    return d.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

/* ======================
   WAKTU RELATIF
====================== */
function waktuRelatif(tanggal) {
    if (!tanggal) return '';
    
    const sekarang = new Date();
    const waktuBerita = new Date(tanggal);
    const selisih = Math.floor((sekarang - waktuBerita) / 1000);
    
    if (selisih < 60) return 'Baru saja';
    if (selisih < 3600) return `${Math.floor(selisih/60)} menit lalu`;
    if (selisih < 86400) return `${Math.floor(selisih/3600)} jam lalu`;
    if (selisih < 2592000) return `${Math.floor(selisih/86400)} hari lalu`;
    
    return formatTanggalSingkat(tanggal);
}

/* ======================
   POTONG TEKS
====================== */
function potongTeks(teks, panjang) {
    if (!teks) return '-';
    return teks.length > panjang ? teks.substring(0, panjang) + '...' : teks;
}

/* ======================
   LOAD DATA BERITA
====================== */
function loadBerita() {
    loadingState.style.display = 'block';
    gridViewContainer.style.display = 'none';
    listViewContainer.style.display = 'none';
    emptyState.style.display = 'none';

    fetch('/api/berita', {
        headers: {
            'Authorization': 'Bearer ' + token
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Gagal memuat data');
        return res.json();
    })
    .then(data => {
        loadingState.style.display = 'none';
        beritaData = data || [];

        totalBeritaEl.textContent = beritaData.length;

        if (beritaData.length === 0) {
            emptyState.style.display = 'block';
            return;
        }

        renderGridView();
        renderListView();
        
        // Default view
        gridViewBtn.click();
    })
    .catch(error => {
        console.error('Error:', error);
        loadingState.innerHTML = `
            <div class="text-center py-5">
                <div class="text-danger mb-3">
                    <i class="fas fa-exclamation-triangle fa-3x"></i>
                </div>
                <h6 class="text-danger mb-2">Gagal Memuat Data</h6>
                <p class="text-muted">Terjadi kesalahan saat memuat data berita</p>
                <button onclick="loadBerita()" class="btn btn-outline-primary mt-2">
                    <i class="fas fa-redo me-1"></i>Coba Lagi
                </button>
            </div>
        `;
    });
}

/* ======================
   RENDER GRID VIEW
====================== */
function renderGridView() {
    gridViewContainer.innerHTML = '';
    
    // Urutkan berdasarkan tanggal terbaru
    beritaData.sort((a, b) => new Date(b.tanggal) - new Date(a.tanggal));
    
    beritaData.forEach((berita, index) => {
        const card = document.createElement('div');
        card.className = 'col-xl-4 col-lg-4 col-md-6 mb-4';
        card.innerHTML = `
            <div class="card berita-card shadow-sm h-100">
                <div class="position-relative overflow-hidden">
                    ${berita.foto
                        ? `<img src="/storage/${berita.foto}" class="berita-image w-100" alt="${berita.judul}">`
                        : `<div class="berita-image w-100 bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-newspaper text-muted fa-3x"></i>
                           </div>`
                    }
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="date-badge">
                            <i class="fas fa-calendar-alt me-1"></i>${formatTanggalSingkat(berita.tanggal)}
                        </span>
                    </div>
                </div>
                
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="status-${berita.status || 'published'}">
                            ${berita.status === 'draft' ? 'Draft' : 'Published'}
                        </span>
                        <span class="view-count">
                            <i class="fas fa-eye me-1"></i>${berita.dilihat || 0}
                        </span>
                    </div>
                    
                    <h5 class="card-title mb-2">${potongTeks(berita.judul, 50)}</h5>
                    
                    <p class="text-muted small mb-3 flex-grow-1" style="min-height: 60px;">
                        ${berita.isi ? potongTeks(berita.isi, 100) : 'Tidak ada konten'}
                    </p>
                    
                    <div class="text-muted small mb-2">
                        <i class="fas fa-clock me-1"></i>
                        ${waktuRelatif(berita.tanggal)}
                    </div>
                </div>
                
                <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/rt/berita/${berita.id}" 
                           class="btn btn-outline-info btn-sm d-flex align-items-center gap-1"
                           data-bs-toggle="tooltip"
                           title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="/rt/berita/${berita.id}/edit" 
                           class="btn btn-outline-warning btn-sm d-flex align-items-center gap-1"
                           data-bs-toggle="tooltip"
                           title="Edit Berita">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="hapusBerita(${berita.id}, '${berita.judul.replace(/'/g, "\\'")}')" 
                                class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1"
                                data-bs-toggle="tooltip"
                                title="Hapus Berita">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        gridViewContainer.appendChild(card);
    });

    // Inisialisasi tooltip
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => new bootstrap.Tooltip(tooltip));
}

/* ======================
   RENDER LIST VIEW
====================== */
function renderListView() {
    listViewTable.innerHTML = '';
    
    // Urutkan berdasarkan tanggal terbaru
    beritaData.sort((a, b) => new Date(b.tanggal) - new Date(a.tanggal));
    
    beritaData.forEach((berita, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="ps-4 align-middle">
                <span class="badge bg-light text-dark fw-normal">${index + 1}</span>
            </td>
            <td class="align-middle">
                <div style="width: 80px; height: 60px; overflow: hidden; border-radius: 6px;">
                    ${berita.foto
                        ? `<img src="/storage/${berita.foto}" class="w-100 h-100" style="object-fit: cover;" alt="${berita.judul}">`
                        : `<div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-newspaper text-muted"></i>
                           </div>`
                    }
                </div>
            </td>
            <td class="align-middle">
                <strong class="d-block mb-1">${potongTeks(berita.judul, 40)}</strong>
                <small class="text-muted">
                    <i class="fas fa-clock me-1"></i>
                    ${waktuRelatif(berita.tanggal)}
                </small>
            </td>
            <td class="align-middle">
                ${formatTanggalSingkat(berita.tanggal)}
            </td>
            <td class="align-middle">
                <small class="text-muted text-truncate d-block" style="max-width: 300px;">
                    ${berita.isi ? potongTeks(berita.isi, 80) : '-'}
                </small>
            </td>
            <td class="align-middle">
                <span class="status-${berita.status || 'published'}">
                    <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                    ${berita.status === 'draft' ? 'Draft' : 'Published'}
                </span>
            </td>
            <td class="pe-4 align-middle text-end">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="/rt/berita/${berita.id}" 
                       class="btn btn-sm btn-outline-info d-flex align-items-center gap-1"
                       data-bs-toggle="tooltip"
                       title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="/rt/berita/${berita.id}/edit" 
                       class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1"
                       data-bs-toggle="tooltip"
                       title="Edit Berita">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button onclick="hapusBerita(${berita.id}, '${berita.judul.replace(/'/g, "\\'")}')" 
                            class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1"
                            data-bs-toggle="tooltip"
                            title="Hapus Berita">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        `;
        listViewTable.appendChild(row);
    });

    // Inisialisasi tooltip
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => new bootstrap.Tooltip(tooltip));
}

/* ======================
   HAPUS BERITA
====================== */
function hapusBerita(id, judul) {
    Swal.fire({
        title: 'Hapus Berita?',
        html: `Apakah Anda yakin ingin menghapus berita <strong>"${judul}"</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        backdrop: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/api/berita/${id}`, {
                method: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            })
            .then(response => {
                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Berita berhasil dihapus',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        loadBerita();
                    });
                } else {
                    throw new Error('Gagal menghapus data');
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menghapus data'
                });
            });
        }
    });
}

/* ======================
   TOAST NOTIFICATION
====================== */
function showToast(title, message, type = 'info') {
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        document.body.appendChild(toastContainer);
    }

    const colors = {
        success: 'bg-success text-white',
        danger: 'bg-danger text-white',
        warning: 'bg-warning text-dark',
        info: 'bg-info text-white'
    };

    const toastId = 'toast-' + Date.now();
    const toastHTML = `
        <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header ${colors[type]}">
                <strong class="me-auto">${title}</strong>
                <small>baru saja</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;

    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
    toast.show();

    toastElement.addEventListener('hidden.bs.toast', () => {
        toastElement.remove();
    });
}

/* ======================
   INITIAL LOAD
====================== */
document.addEventListener('DOMContentLoaded', function() {
    loadBerita();
});
</script>
@endpush