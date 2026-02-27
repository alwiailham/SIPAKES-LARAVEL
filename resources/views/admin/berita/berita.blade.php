@extends('admin.layouts.app')

@section('title', 'Data Berita')
@section('page-title', 'Data Berita')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-gradient-info text-white d-flex justify-content-between align-items-center py-3">
                <div>
                    <h5 class="mb-0"><i class="bi bi-newspaper me-2"></i> Daftar Berita</h5>
                    <small class="opacity-75">Kelola seluruh berita dan informasi</small>
                </div>
                <div class="badge bg-light text-info fw-semibold px-3 py-2">
                    Total: <span id="totalBerita" class="ms-1">0</span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 ps-4" width="50">#</th>
                                <th class="py-3">Thumbnail</th>
                                <th class="py-3">Judul Berita</th>
                                <th class="py-3">Lokasi</th>
                                <th class="py-3">Tanggal</th>
                                <th class="py-3 pe-4 text-center" width="160">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="beritaTable">
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="spinner-border spinner-border-sm text-info me-2" role="status"></div>
                                    Memuat data berita...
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
                            Klik <strong>Detail</strong> untuk membaca berita lengkap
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
        background-color: rgba(13, 202, 240, 0.04);
        transition: background-color 0.2s ease;
    }
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    .news-thumbnail {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #dee2e6;
    }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush

@push('scripts')
<script>
const token = localStorage.getItem('token');
const table = document.getElementById('beritaTable');
const totalBerita = document.getElementById('totalBerita');

/* ======================
   LOAD BERITA (ADMIN)
====================== */
fetch('/api/admin/berita', {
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
                <td colspan="6" class="text-center py-5">
                    <div class="text-muted mb-3">
                        <i class="bi bi-newspaper display-6"></i>
                    </div>
                    <h6 class="text-muted mb-2">Belum Ada Berita</h6>
                    <p class="text-muted small">Tidak ada berita yang tersedia saat ini</p>
                </td>
            </tr>`;
        totalBerita.textContent = '0';
        return;
    }

    totalBerita.textContent = data.length;
    
    data.forEach((item, index) => {
        const tanggal = new Date(item.tanggal);
        const formattedDate = tanggal.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
        
        table.innerHTML += `
            <tr>
                <td class="ps-4">
                    <span class="badge bg-light text-dark fw-normal">${index + 1}</span>
                </td>
                <td>
                    <div class="position-relative" style="width: 80px; height: 60px; overflow: hidden; border-radius: 6px;">
                        ${item.foto
                            ? `<img src="/storage/${item.foto}" 
                                 class="news-thumbnail" 
                                 alt="${item.judul}">`
                            : `<div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                <i class="bi bi-image text-muted"></i>
                               </div>`
                        }
                    </div>
                </td>
                <td>
                    <div>
                        <strong class="d-block mb-1">${item.judul}</strong>
                        <small class="text-muted text-truncate-2 d-block" style="max-width: 300px;">
                            ${item.isi ? item.isi.substring(0, 100) + (item.isi.length > 100 ? '...' : '') : 'Tidak ada konten'}
                        </small>
                    </div>
                </td>
                <td>
                    <span class="badge bg-light text-dark">
                        <i class="bi bi-geo-alt me-1"></i>
                        RT ${item.user?.rt?.nomor_rt ?? '-'} / RW ${item.user?.rt?.rw?.nomor_rw ?? '-'}
                    </span>
                </td>
                <td>
                    <div class="d-flex flex-column">
                        <span class="fw-medium">${formattedDate}</span>
                        <small class="text-muted">${tanggal.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</small>
                    </div>
                </td>
                <td class="pe-4 text-center">
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="/admin/berita/${item.id}" 
                           class="btn btn-sm btn-outline-info d-flex align-items-center gap-1">
                            <i class="bi bi-eye"></i>
                            <span>Detail</span>
                        </a>
                        <button class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1"
                            onclick="hapusBerita(${item.id}, '${item.judul.replace(/'/g, "\\'")}')">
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
            <td colspan="6" class="text-center py-5">
                <div class="text-danger mb-3">
                    <i class="bi bi-exclamation-triangle display-6"></i>
                </div>
                <h6 class="text-danger mb-2">Gagal Memuat Data</h6>
                <p class="text-muted small">Terjadi kesalahan saat memuat data berita</p>
            </td>
        </tr>`;
});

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
            fetch('/api/admin/berita/' + id, {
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
                        text: 'Berita berhasil dihapus',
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
                    text: 'Terjadi kesalahan saat menghapus berita'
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