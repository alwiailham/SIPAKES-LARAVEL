@extends('rt.layouts.app')

@section('title', 'Manajemen Wisata RT')
@section('page-title', 'Manajemen Wisata RT')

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

    <a href="{{ url('/rt/wisata/create') }}" class="btn btn-primary shadow-sm d-flex align-items-center gap-2">
        <i class="fas fa-plus-circle"></i>
        <span>Tambah Wisata</span>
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
                                <i class="fas fa-map-marked-alt me-2"></i>
                                Destinasi Wisata
                            </h5>
                            <p class="text-white-50 mb-0">
                                Kelola seluruh tempat wisata di wilayah RT Anda
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="bg-white rounded-pill px-4 py-2 d-inline-block">
                                <small class="text-muted me-2">Total Wisata:</small>
                                <span id="totalWisata" class="fw-bold text-primary fs-5">0</span>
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
        <p class="text-muted mt-3">Memuat data wisata...</p>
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
                                <th class="py-3">Nama Wisata</th>
                                <th class="py-3">Lokasi</th>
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
                        <i class="fas fa-map-marked-alt fa-4x opacity-25"></i>
                    </div>
                    <h5 class="text-muted mb-3">Belum Ada Wisata</h5>
                    <p class="text-muted mb-4">
                        Anda belum menambahkan data wisata di wilayah RT Anda
                    </p>
                    <a href="{{ url('/rt/wisata/create') }}" class="btn btn-primary px-4">
                        <i class="fas fa-plus me-2"></i>Tambah Wisata Pertama
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .wisata-card {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
        overflow: hidden;
    }
    .wisata-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        border-color: #0d6efd;
    }
    .wisata-image {
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .wisata-card:hover .wisata-image {
        transform: scale(1.05);
    }
    .card-title {
        color: #2c3e50;
        font-weight: 600;
    }
    .location-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
</style>
@endpush

@push('scripts')
<script>
const token = localStorage.getItem('token');
const totalWisataEl = document.getElementById('totalWisata');
const loadingState = document.getElementById('loadingState');
const gridViewContainer = document.getElementById('gridViewContainer');
const listViewContainer = document.getElementById('listViewContainer');
const listViewTable = document.getElementById('listViewTable');
const emptyState = document.getElementById('emptyState');
const gridViewBtn = document.getElementById('gridView');
const listViewBtn = document.getElementById('listView');

let wisataData = [];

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

function loadWisata() {
    loadingState.style.display = 'block';
    gridViewContainer.style.display = 'none';
    listViewContainer.style.display = 'none';
    emptyState.style.display = 'none';

    fetch('/api/wisata', {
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
        wisataData = data || [];

        totalWisataEl.textContent = wisataData.length;

        if (wisataData.length === 0) {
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
                <p class="text-muted">Terjadi kesalahan saat memuat data wisata</p>
                <button onclick="loadWisata()" class="btn btn-outline-primary mt-2">
                    <i class="fas fa-redo me-1"></i>Coba Lagi
                </button>
            </div>
        `;
    });
}

function renderGridView() {
    gridViewContainer.innerHTML = '';
    
    wisataData.forEach((w, index) => {
        const card = document.createElement('div');
        card.className = 'col-xl-3 col-lg-4 col-md-6 mb-4';
        card.innerHTML = `
            <div class="card wisata-card shadow-sm h-100">
                <div class="position-relative overflow-hidden">
                    ${w.foto
                        ? `<img src="/storage/${w.foto}" class="wisata-image w-100" alt="${w.nama_wisata}">`
                        : `<div class="wisata-image w-100 bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-image text-muted fa-3x"></i>
                           </div>`
                    }
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="location-badge">
                            <i class="fas fa-map-marker-alt me-1"></i>${w.lokasi || 'Lokasi'}
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    <h5 class="card-title mb-2">${w.nama_wisata}</h5>
                    <p class="text-muted small mb-3" style="min-height: 60px;">
                        ${w.deskripsi ? (w.deskripsi.substring(0, 100) + (w.deskripsi.length > 100 ? '...' : '')) : 'Tidak ada deskripsi'}
                    </p>
                </div>
                
                <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/rt/wisata/${w.id}/edit" 
                           class="btn btn-outline-warning btn-sm d-flex align-items-center gap-1">
                            <i class="fas fa-edit"></i>
                            <span>Edit</span>
                        </a>
                        <button onclick="hapusWisata(${w.id}, '${w.nama_wisata.replace(/'/g, "\\'")}')" 
                                class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                            <i class="fas fa-trash"></i>
                            <span>Hapus</span>
                        </button>
                    </div>
                </div>
            </div>
        `;
        gridViewContainer.appendChild(card);
    });
}

function renderListView() {
    listViewTable.innerHTML = '';
    
    wisataData.forEach((w, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="ps-4 align-middle">
                <span class="badge bg-light text-dark fw-normal">${index + 1}</span>
            </td>
            <td class="align-middle">
                <div style="width: 80px; height: 60px; overflow: hidden; border-radius: 6px;">
                    ${w.foto
                        ? `<img src="/storage/${w.foto}" class="w-100 h-100" style="object-fit: cover;" alt="${w.nama_wisata}">`
                        : `<div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-image text-muted"></i>
                           </div>`
                    }
                </div>
            </td>
            <td class="align-middle">
                <strong class="d-block">${w.nama_wisata}</strong>
            </td>
            <td class="align-middle">
                <span class="text-truncate d-block" style="max-width: 200px;">
                    ${w.lokasi || '-'}
                </span>
            </td>
            <td class="align-middle">
                <small class="text-muted text-truncate d-block" style="max-width: 300px;">
                    ${w.deskripsi ? (w.deskripsi.substring(0, 80) + (w.deskripsi.length > 80 ? '...' : '')) : '-'}
                </small>
            </td>
            <td class="pe-4 align-middle text-end">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="/rt/wisata/${w.id}/edit" 
                       class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1">
                        <i class="fas fa-edit"></i>
                        <span>Edit</span>
                    </a>
                    <button onclick="hapusWisata(${w.id}, '${w.nama_wisata.replace(/'/g, "\\'")}')" 
                            class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                        <i class="fas fa-trash"></i>
                        <span>Hapus</span>
                    </button>
                </div>
            </td>
        `;
        listViewTable.appendChild(row);
    });
}

function hapusWisata(id, nama) {
    Swal.fire({
        title: 'Hapus Wisata?',
        html: `Apakah Anda yakin ingin menghapus <strong>"${nama}"</strong>?`,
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
            fetch(`/api/wisata/${id}`, {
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
                        text: 'Wisata berhasil dihapus',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        loadWisata();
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

// Load initial data
loadWisata();
</script>
@endpush