@extends('admin.layouts.app')

@section('title', 'Detail UMKM')
@section('page-title', 'Detail UMKM')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-gradient-primary text-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-shop me-2"></i> Detail UMKM</h5>
                        <small class="opacity-75">Informasi lengkap usaha mikro, kecil, dan menengah</small>
                    </div>
                    <a href="{{ url('/admin/umkm') }}" class="btn btn-light btn-sm d-flex align-items-center gap-1">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- FOTO UMKM --}}
    <div class="col-lg-5 col-md-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0"><i class="bi bi-image me-2"></i>Foto UMKM</h6>
            </div>
            <div class="card-body p-4 d-flex align-items-center justify-content-center">
                <div id="fotoContainer" class="text-center" style="min-height: 300px;">
                    <img id="fotoUmkm" 
                         class="img-fluid rounded shadow-sm mb-3"
                         style="max-height: 280px; object-fit: contain;"
                         alt="Foto UMKM">
                    <div id="noFoto" class="d-none">
                        <div class="bg-light rounded p-5 mb-3">
                            <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                        </div>
                        <p class="text-muted">Tidak ada foto tersedia</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DETAIL UMKM --}}
    <div class="col-lg-7 col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informasi UMKM</h6>
            </div>
            <div class="card-body p-4">
                
                <div class="mb-4">
                    <h3 id="namaUsaha" class="fw-bold mb-2 text-primary">-</h3>
                    <p class="text-muted mb-0" id="deskripsi">Memuat deskripsi...</p>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless mb-4">
                        <tbody>
                            <tr>
                                <td class="px-0" width="40%">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3">
                                            <i class="bi bi-person-circle text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Pemilik</small>
                                            <strong id="pemilik" class="d-block">-</strong>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-0" width="60%">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3">
                                            <i class="bi bi-tag text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Harga</small>
                                            <strong id="harga" class="d-block text-success">-</strong>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-0">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3">
                                            <i class="bi bi-geo-alt text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Lokasi</small>
                                            <strong id="rtRw" class="d-block">-</strong>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-0">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3">
                                            <i class="bi bi-person-badge text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Dibuat Oleh</small>
                                            <strong id="user" class="d-block">-</strong>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="border-top pt-4 mt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                Terakhir diperbarui: <span id="updatedAt">-</span>
                            </small>
                        </div>
                        <button class="btn btn-danger d-flex align-items-center gap-2"
                            onclick="hapusUmkm()">
                            <i class="bi bi-trash"></i>
                            <span>Hapus UMKM</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
    }
    .table-borderless td {
        padding: 1rem 0;
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .card-header h6 {
        color: #495057;
    }
    .info-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: rgba(13, 110, 253, 0.1);
    }
</style>
@endpush

@push('scripts')
<script>
const token = localStorage.getItem('token');
const id = "{{ request()->route('id') }}";

/* ======================
   LOAD DETAIL UMKM
====================== */
fetch('/api/admin/umkm/' + id, {
    headers: {
        'Authorization': 'Bearer ' + token
    }
})
.then(res => {
    if (!res.ok) {
        throw new Error('Gagal memuat data');
    }
    return res.json();
})
.then(data => {
    // Set data utama
    document.getElementById('namaUsaha').innerText = data.nama_usaha || '-';
    document.getElementById('deskripsi').innerText = data.deskripsi || 'Tidak ada deskripsi';
    document.getElementById('pemilik').innerText = data.pemilik || '-';
    
    // Format harga
    const hargaEl = document.getElementById('harga');
    if (data.harga) {
        hargaEl.innerHTML = `<span class="text-success">Rp ${Number(data.harga).toLocaleString('id-ID')}</span>`;
    } else {
        hargaEl.innerHTML = '<span class="text-muted">-</span>';
    }
    
    // Set lokasi
    const rt = data.user?.rt?.nomor_rt ?? '-';
    const rw = data.user?.rt?.rw?.nomor_rw ?? '-';
    document.getElementById('rtRw').innerHTML = `RT ${rt} / RW ${rw}`;
    
    // Set pembuat
    document.getElementById('user').innerText = data.user?.name || '-';
    
    // Set foto
    const fotoContainer = document.getElementById('fotoContainer');
    const fotoUmkm = document.getElementById('fotoUmkm');
    const noFoto = document.getElementById('noFoto');
    
    if (data.foto) {
        fotoUmkm.src = '/storage/' + data.foto;
        fotoUmkm.classList.remove('d-none');
        noFoto.classList.add('d-none');
        fotoUmkm.alt = data.nama_usaha;
    } else {
        fotoUmkm.classList.add('d-none');
        noFoto.classList.remove('d-none');
    }
    
    // Format tanggal jika tersedia
    if (data.updated_at) {
        const date = new Date(data.updated_at);
        document.getElementById('updatedAt').innerText = date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }
})
.catch(error => {
    console.error('Error:', error);
    Swal.fire({
        icon: 'error',
        title: 'Gagal Memuat Data',
        text: 'Terjadi kesalahan saat memuat detail UMKM',
        confirmButtonText: 'Kembali ke Daftar'
    }).then(() => {
        window.location.href = '/admin/umkm';
    });
});

/* ======================
   HAPUS UMKM
====================== */
function hapusUmkm() {
    Swal.fire({
        title: 'Hapus UMKM?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            confirmButton: 'px-4',
            cancelButton: 'px-4'
        }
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
                        window.location.href = '/admin/umkm';
                    });
                } else {
                    return response.json().then(err => {
                        throw new Error(err.message || 'Gagal menghapus data');
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message || 'Terjadi kesalahan saat menghapus data'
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