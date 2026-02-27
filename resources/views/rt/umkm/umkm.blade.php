@extends('rt.layouts.app')

@section('title', 'Manajemen UMKM RT')
@section('page-title', 'Manajemen UMKM RT')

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

    <a href="{{ url('/rt/umkm/create') }}" class="btn btn-primary shadow-sm d-flex align-items-center gap-2">
        <i class="fas fa-plus-circle"></i>
        <span>Tambah UMKM</span>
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
                                <i class="fas fa-store me-2"></i>
                                Usaha Mikro Kecil Menengah (UMKM)
                            </h5>
                            <p class="text-white-50 mb-0">
                                Kelola seluruh usaha mikro, kecil, dan menengah di wilayah RT Anda
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="bg-white rounded-pill px-4 py-2 d-inline-block">
                                <small class="text-muted me-2">Total UMKM:</small>
                                <span id="totalUmkm" class="fw-bold text-primary fs-5">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total UMKM</h6>
                            <h3 class="mb-0" id="totalCount">0</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-store fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Pemilik</h6>
                            <h3 class="mb-0" id="totalPemilik">0</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-users fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Kategori</h6>
                            <h3 class="mb-0" id="totalKategori">0</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-tags fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Rata-rata Harga</h6>
                            <h3 class="mb-0" id="hargaRata">Rp 0</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-money-bill-wave fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search Bar --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" 
                               id="searchInput" placeholder="Cari UMKM berdasarkan nama usaha, pemilik, atau deskripsi...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary flex-grow-1" id="refreshBtn">
                            <i class="fas fa-redo me-2"></i> Refresh
                        </button>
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
        <p class="text-muted mt-3">Memuat data UMKM...</p>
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
                                <th class="py-3">Nama Usaha</th>
                                <th class="py-3">Pemilik</th>
                                <th class="py-3">Kategori</th>
                                <th class="py-3">Harga</th>
                                <th class="py-3">Deskripsi</th>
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
                        <i class="fas fa-store fa-4x opacity-25"></i>
                    </div>
                    <h5 class="text-muted mb-3">Belum Ada UMKM</h5>
                    <p class="text-muted mb-4">
                        Anda belum menambahkan data UMKM di wilayah RT Anda
                    </p>
                    <a href="{{ url('/rt/umkm/create') }}" class="btn btn-primary px-4">
                        <i class="fas fa-plus me-2"></i>Tambah UMKM Pertama
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus UMKM ini?</p>
                <p class="text-muted small" id="umkmName"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .umkm-card {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
        overflow: hidden;
    }
    .umkm-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        border-color: #0d6efd;
    }
    .umkm-image {
        height: 180px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .umkm-card:hover .umkm-image {
        transform: scale(1.05);
    }
    .card-title {
        color: #2c3e50;
        font-weight: 600;
    }
    .category-badge {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
    .price-badge {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .btn-group .btn.active {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
    .truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .truncate-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush

@push('scripts')
<script>
const token = localStorage.getItem('token');
const totalUmkmEl = document.getElementById('totalUmkm');
const totalCountEl = document.getElementById('totalCount');
const loadingState = document.getElementById('loadingState');
const gridViewContainer = document.getElementById('gridViewContainer');
const listViewContainer = document.getElementById('listViewContainer');
const listViewTable = document.getElementById('listViewTable');
const emptyState = document.getElementById('emptyState');
const gridViewBtn = document.getElementById('gridView');
const listViewBtn = document.getElementById('listView');
const searchInput = document.getElementById('searchInput');
const refreshBtn = document.getElementById('refreshBtn');

let umkmData = [];
let deleteId = null;
let deleteName = '';

// Toggle View Functions
gridViewBtn.addEventListener('click', () => {
    gridViewBtn.classList.add('active');
    listViewBtn.classList.remove('active');
    gridViewContainer.style.display = 'flex';
    listViewContainer.style.display = 'none';
    renderGridView();
});

listViewBtn.addEventListener('click', () => {
    listViewBtn.classList.add('active');
    gridViewBtn.classList.remove('active');
    gridViewContainer.style.display = 'none';
    listViewContainer.style.display = 'block';
    renderListView();
});

// Search functionality
searchInput.addEventListener('input', function() {
    filterUmkm();
});

// Refresh button
refreshBtn.addEventListener('click', function() {
    const originalHtml = this.innerHTML;
    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
    this.disabled = true;
    
    loadUmkm();
    
    setTimeout(() => {
        this.innerHTML = originalHtml;
        this.disabled = false;
    }, 1000);
});

// Delete modal confirmation
document.getElementById('confirmDelete').addEventListener('click', function() {
    deleteUmkm();
});

/* ======================
   LOAD DATA UMKM
====================== */
function loadUmkm() {
    loadingState.style.display = 'block';
    gridViewContainer.style.display = 'none';
    listViewContainer.style.display = 'none';
    emptyState.style.display = 'none';

    fetch('/api/umkm', {
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json'
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Gagal memuat data');
        return res.json();
    })
    .then(data => {
        loadingState.style.display = 'none';
        umkmData = Array.isArray(data) ? data : [];

        // Update header count
        totalUmkmEl.textContent = umkmData.length;
        totalCountEl.textContent = umkmData.length;

        if (umkmData.length === 0) {
            emptyState.style.display = 'block';
            updateStats(umkmData);
            return;
        }

        updateStats(umkmData);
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
                <p class="text-muted">Terjadi kesalahan saat memuat data UMKM</p>
                <button onclick="loadUmkm()" class="btn btn-outline-primary mt-2">
                    <i class="fas fa-redo me-1"></i>Coba Lagi
                </button>
            </div>
        `;
    });
}

/* ======================
   UPDATE STATISTICS
====================== */
function updateStats(data) {
    document.getElementById('totalPemilik').textContent = calculateTotalPemilik(data);
    document.getElementById('totalKategori').textContent = calculateTotalKategori(data);
    document.getElementById('hargaRata').textContent = calculateHargaRata(data);
}

function calculateTotalPemilik(data) {
    const pemilikUnik = [...new Set(data.map(u => u.pemilik).filter(Boolean))];
    return pemilikUnik.length;
}

function calculateTotalKategori(data) {
    const kategoriUnik = [...new Set(data.map(u => u.kategori || 'Umum').filter(Boolean))];
    return kategoriUnik.length;
}

function calculateHargaRata(data) {
    const hargaValid = data.filter(u => u.harga && !isNaN(parseInt(u.harga)));
    if (hargaValid.length === 0) return 'Rp 0';
    
    const totalHarga = hargaValid.reduce((sum, u) => sum + parseInt(u.harga), 0);
    const rataHarga = Math.round(totalHarga / hargaValid.length);
    return 'Rp ' + rataHarga.toLocaleString('id-ID');
}

/* ======================
   RENDER GRID VIEW
====================== */
function renderGridView() {
    const filteredData = filterData(umkmData);
    gridViewContainer.innerHTML = '';
    
    if (filteredData.length === 0) {
        gridViewContainer.innerHTML = `
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3 opacity-50"></i>
                        <h4 class="text-muted mb-3">Tidak ditemukan</h4>
                        <p class="text-muted">Tidak ada UMKM yang sesuai dengan pencarian Anda</p>
                    </div>
                </div>
            </div>`;
        return;
    }
    
    filteredData.forEach((u, index) => {
        const kategori = u.kategori || 'Umum';
        const harga = u.harga ? parseInt(u.harga).toLocaleString('id-ID') : '0';
        
        const card = document.createElement('div');
        card.className = 'col-xl-3 col-lg-4 col-md-6 mb-4';
        card.innerHTML = `
            <div class="card umkm-card shadow-sm h-100">
                <div class="position-relative overflow-hidden">
                    ${u.foto
                        ? `<img src="/storage/${u.foto}" class="umkm-image w-100" alt="${u.nama_usaha}">`
                        : `<div class="umkm-image w-100 bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-store text-muted fa-3x"></i>
                           </div>`
                    }
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="category-badge">
                            <i class="fas fa-tag me-1"></i>${kategori}
                        </span>
                    </div>
                </div>
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title mb-2 truncate-1">${u.nama_usaha || 'Nama Usaha'}</h5>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">
                            <i class="fas fa-user me-1"></i>
                            <span class="truncate-1">${u.pemilik || 'Pemilik'}</span>
                        </small>
                    </div>
                    
                    <p class="text-muted small mb-3 flex-grow-1 truncate-2" style="min-height: 40px;">
                        ${u.deskripsi ? potongTeks(u.deskripsi, 80) : 'Tidak ada deskripsi'}
                    </p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span class="price-badge">
                            Rp ${harga}
                        </span>
                        
                        <div class="btn-group btn-group-sm">
                            <a href="/rt/umkm/${u.id}/edit" 
                               class="btn btn-outline-warning"
                               data-bs-toggle="tooltip"
                               title="Edit UMKM">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="showDeleteModal(${u.id}, '${u.nama_usaha}')" 
                                    class="btn btn-outline-danger"
                                    data-bs-toggle="tooltip"
                                    title="Hapus UMKM">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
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
    const filteredData = filterData(umkmData);
    listViewTable.innerHTML = '';
    
    if (filteredData.length === 0) {
        listViewContainer.innerHTML = `
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3 opacity-50"></i>
                        <h4 class="text-muted mb-3">Tidak ditemukan</h4>
                        <p class="text-muted">Tidak ada UMKM yang sesuai dengan pencarian Anda</p>
                    </div>
                </div>
            </div>`;
        return;
    }
    
    filteredData.forEach((u, index) => {
        const kategori = u.kategori || 'Umum';
        const harga = u.harga ? parseInt(u.harga).toLocaleString('id-ID') : '-';
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="ps-4 align-middle">
                <span class="badge bg-light text-dark fw-normal">${index + 1}</span>
            </td>
            <td class="align-middle">
                <div style="width: 80px; height: 60px; overflow: hidden; border-radius: 6px;">
                    ${u.foto
                        ? `<img src="/storage/${u.foto}" class="w-100 h-100" style="object-fit: cover;" alt="${u.nama_usaha}">`
                        : `<div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-store text-muted"></i>
                           </div>`
                    }
                </div>
            </td>
            <td class="align-middle">
                <strong class="d-block mb-1">${u.nama_usaha || 'Nama Usaha'}</strong>
            </td>
            <td class="align-middle">
                <span class="text-truncate d-block" style="max-width: 150px;">
                    ${u.pemilik || '-'}
                </span>
            </td>
            <td class="align-middle">
                <span class="badge bg-primary">${kategori}</span>
            </td>
            <td class="align-middle">
                ${u.harga ? `<span class="fw-bold text-success">Rp ${harga}</span>` : '<span class="text-muted">-</span>'}
            </td>
            <td class="align-middle">
                <small class="text-muted text-truncate d-block" style="max-width: 200px;">
                    ${u.deskripsi ? potongTeks(u.deskripsi, 60) : '-'}
                </small>
            </td>
            <td class="pe-4 align-middle text-end">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="/rt/umkm/${u.id}/edit" 
                       class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1"
                       data-bs-toggle="tooltip"
                       title="Edit UMKM">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button onclick="showDeleteModal(${u.id}, '${u.nama_usaha}')" 
                            class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1"
                            data-bs-toggle="tooltip"
                            title="Hapus UMKM">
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
   FILTER DATA
====================== */
function filterData(data) {
    const searchTerm = searchInput.value.toLowerCase();
    
    if (!searchTerm) return data;
    
    return data.filter(u => {
        const searchIn = [
            u.nama_usaha || '',
            u.pemilik || '',
            u.deskripsi || '',
            u.kategori || '',
            u.alamat || ''
        ].join(' ').toLowerCase();
        
        return searchIn.includes(searchTerm);
    });
}

function filterUmkm() {
    if (gridViewBtn.classList.contains('active')) {
        renderGridView();
    } else {
        renderListView();
    }
}

/* ======================
   UTILITY FUNCTIONS
====================== */
function potongTeks(teks, panjang) {
    if (!teks) return '-';
    return teks.length > panjang ? teks.substring(0, panjang) + '...' : teks;
}

/* ======================
   DELETE FUNCTIONS
====================== */
function showDeleteModal(id, name) {
    deleteId = id;
    deleteName = name;
    document.getElementById('umkmName').textContent = name;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function deleteUmkm() {
    if (!deleteId) return;
    
    fetch('/api/umkm/' + deleteId, {
        method: 'DELETE',
        headers: { 
            'Authorization': 'Bearer ' + token,
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (response.ok) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            
            // Show success message
            showToast('Berhasil!', 'UMKM berhasil dihapus', 'success');
            
            // Reload data
            loadUmkm();
        } else {
            throw new Error('Failed to delete');
        }
    })
    .catch(error => {
        showToast('Gagal!', 'Terjadi kesalahan saat menghapus data', 'danger');
    })
    .finally(() => {
        deleteId = null;
        deleteName = '';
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
    loadUmkm();
});
</script>
@endpush