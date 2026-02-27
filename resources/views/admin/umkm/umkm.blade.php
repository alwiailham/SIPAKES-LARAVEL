@extends('admin.layouts.app')

@section('title', 'Data UMKM')
@section('page-title', 'Data UMKM')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center py-3">
                <div>
                    <h5 class="mb-0"><i class="bi bi-shop me-2"></i> Daftar UMKM</h5>
                    <small class="opacity-75">Kelola seluruh usaha mikro, kecil, dan menengah</small>
                </div>
                <div class="badge bg-light text-primary fw-semibold px-3 py-2">
                    Total: <span id="totalUmkm" class="ms-1">0</span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 ps-4" width="50">#</th>
                                <th class="py-3">Foto</th>
                                <th class="py-3">Nama Usaha</th>
                                <th class="py-3">Pemilik</th>
                                <th class="py-3">Lokasi</th>
                                <th class="py-3">Harga</th>
                                <th class="py-3 pe-4 text-center" width="160">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="umkmTable">
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                                    Memuat data UMKM...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white py-3 border-top">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Klik <strong>Detail</strong> untuk melihat informasi lengkap
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.04);
        transition: background-color 0.2s ease;
    }
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    .badge-admin {
        font-size: 0.75rem;
        padding: 0.35rem 0.75rem;
    }
</style>
@endpush

@push('scripts')
<script>
const token = localStorage.getItem('token');
const table = document.getElementById('umkmTable');
const totalUmkm = document.getElementById('totalUmkm');

/* ======================
   LOAD UMKM (ADMIN)
====================== */
fetch('/api/admin/umkm', {
    headers: {
        'Authorization': 'Bearer ' + token
    }
})
.then(res => res.json())
.then(data => {
    table.innerHTML = '';

    if (!data || data.length === 0) {
        table.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-5">
                    <div class="text-muted mb-3">
                        <i class="bi bi-inbox display-6"></i>
                    </div>
                    <h6 class="text-muted mb-2">Data UMKM Belum Tersedia</h6>
                    <p class="text-muted small">Belum ada UMKM yang terdaftar dalam sistem</p>
                </td>
            </tr>`;
        totalUmkm.textContent = '0';
        return;
    }

    totalUmkm.textContent = data.length;
    
    data.forEach((item, index) => {
        table.innerHTML += `
            <tr>
                <td class="ps-4">
                    <span class="badge bg-light text-dark fw-normal">${index + 1}</span>
                </td>
                <td>
                    <div class="position-relative" style="width: 60px; height: 60px; overflow: hidden; border-radius: 8px;">
                        ${item.foto 
                            ? `<img src="/storage/${item.foto}" class="w-100 h-100" style="object-fit: cover;" alt="${item.nama_usaha}">`
                            : `<div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                <i class="bi bi-image text-muted"></i>
                               </div>`
                        }
                    </div>
                </td>
                <td>
                    <div>
                        <strong class="d-block">${item.nama_usaha}</strong>
                        <small class="text-muted text-truncate d-block" style="max-width: 250px;">
                            ${item.deskripsi ? item.deskripsi.substring(0, 80) + (item.deskripsi.length > 80 ? '...' : '') : 'Tidak ada deskripsi'}
                        </small>
                    </div>
                </td>
                <td>
                    <span class="fw-medium">${item.pemilik}</span>
                </td>
                <td>
                    <span class="badge bg-light text-dark">
                        <i class="bi bi-geo-alt me-1"></i>
                        RT ${item.user?.rt?.nomor_rt ?? '-'} / RW ${item.user?.rt?.rw?.nomor_rw ?? '-'}
                    </span>
                </td>
                <td>
                    ${item.harga 
                        ? `<span class="fw-semibold text-success">Rp ${Number(item.harga).toLocaleString('id-ID')}</span>`
                        : '<span class="text-muted">-</span>'
                    }
                </td>
                <td class="pe-4 text-center">
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="/admin/umkm/${item.id}" 
                           class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                            <i class="bi bi-eye"></i>
                            <span>Detail</span>
                        </a>
                        <button class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1"
                            onclick="hapusUmkm(${item.id}, '${item.nama_usaha.replace(/'/g, "\\'")}')">
                            <i class="bi bi-trash"></i>
                            <span>Hapus</span>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
})
.catch(error => {
    console.error('Error:', error);
    table.innerHTML = `
        <tr>
            <td colspan="7" class="text-center py-5">
                <div class="text-danger mb-3">
                    <i class="bi bi-exclamation-triangle display-6"></i>
                </div>
                <h6 class="text-danger mb-2">Gagal Memuat Data</h6>
                <p class="text-muted small">Terjadi kesalahan saat memuat data UMKM</p>
            </td>
        </tr>`;
});

/* ======================
   HAPUS UMKM (ADMIN)
====================== */
function hapusUmkm(id, nama) {
    Swal.fire({
        title: 'Hapus UMKM?',
        html: `Apakah Anda yakin ingin menghapus <strong>"${nama}"</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('/api/admin/umkm/' + id, {
                method: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'UMKM berhasil dihapus',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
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
</script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif
@endpush