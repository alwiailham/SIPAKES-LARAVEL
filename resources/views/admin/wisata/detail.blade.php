@extends('admin.layouts.app')

@section('title', 'Detail Wisata')
@section('page-title', 'Detail Wisata')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-gradient-success text-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i> Detail Wisata</h5>
                        <small class="opacity-75">Informasi lengkap destinasi wisata</small>
                    </div>
                    <a href="{{ url('/admin/wisata') }}" class="btn btn-light btn-sm d-flex align-items-center gap-1">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- GAMBAR UTAMA --}}
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0"><i class="bi bi-image me-2"></i>Gambar Wisata</h6>
            </div>
            <div class="card-body p-4">
                <div class="text-center" id="gambarContainer">
                    <img id="fotoWisata"
                         class="img-fluid rounded shadow-lg mb-3"
                         style="max-height: 400px; object-fit: cover;"
                         alt="Foto Wisata">
                    <div id="noGambar" class="d-none">
                        <div class="bg-light rounded-3 p-5 mb-4">
                            <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                        </div>
                        <p class="text-muted">Tidak ada gambar wisata tersedia</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI WISATA --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informasi Wisata</h6>
            </div>
            <div class="card-body p-4">
                
                <div class="mb-4">
                    <h3 id="namaWisata" class="fw-bold mb-2 text-success">-</h3>
                    <div class="mb-3">
                        <p class="text-muted mb-2" id="deskripsi" style="min-height: 60px;">Memuat deskripsi...</p>
                    </div>
                </div>

                <div class="border rounded-3 p-3 bg-light mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-white rounded p-2 me-3 shadow-sm">
                            <i class="bi bi-geo text-success"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Lokasi</small>
                            <strong id="lokasi" class="d-block">Memuat lokasi...</strong>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-white rounded p-2 me-3 shadow-sm">
                            <i class="bi bi-pin-map text-success"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Area</small>
                            <strong id="rtRw" class="d-block">Memuat area...</strong>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded p-2 me-3 shadow-sm">
                            <i class="bi bi-person-check text-success"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Pengelola</small>
                            <strong id="user" class="d-block">Memuat pengelola...</strong>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button onclick="hapusWisata()" 
                            class="btn btn-danger d-flex align-items-center justify-content-center gap-2 py-2">
                        <i class="bi bi-trash"></i>
                        <span>Hapus Wisata</span>
                    </button>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Data wisata dikelola oleh admin dan dapat dihapus jika diperlukan
                    </small>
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
    .bg-gradient-success {
        background: linear-gradient(135deg, #20c997 0%, #198754 100%);
    }
    .card-header h6 {
        color: #495057;
    }
    .info-box {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    .rounded-3 {
        border-radius: 1rem !important;
    }
    .shadow-lg {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endpush

@push('scripts')
<script>
const token = localStorage.getItem('token');
const id = "{{ $id }}";

/* ======================
   LOAD DETAIL WISATA
====================== */
fetch('/api/admin/wisata/' + id, {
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
    document.getElementById('namaWisata').innerText = data.nama_wisata || '-';
    document.getElementById('deskripsi').innerText = data.deskripsi || 'Tidak ada deskripsi';
    document.getElementById('lokasi').innerText = data.lokasi || 'Lokasi tidak tersedia';
    
    // Set area
    const rt = data.user?.rt?.nomor_rt ?? '-';
    const rw = data.user?.rt?.rw?.nomor_rw ?? '-';
    document.getElementById('rtRw').innerHTML = `RT ${rt} / RW ${rw}`;
    
    // Set pengelola
    document.getElementById('user').innerText = data.user?.name || 'Tidak diketahui';
    
    // Set gambar
    const gambarContainer = document.getElementById('gambarContainer');
    const fotoWisata = document.getElementById('fotoWisata');
    const noGambar = document.getElementById('noGambar');
    
    if (data.foto) {
        fotoWisata.src = '/storage/' + data.foto;
        fotoWisata.classList.remove('d-none');
        noGambar.classList.add('d-none');
        fotoWisata.alt = data.nama_wisata;
    } else {
        fotoWisata.classList.add('d-none');
        noGambar.classList.remove('d-none');
    }
})
.catch(error => {
    console.error('Error:', error);
    Swal.fire({
        icon: 'error',
        title: 'Gagal Memuat Data',
        text: 'Terjadi kesalahan saat memuat detail wisata',
        confirmButtonText: 'Kembali ke Daftar'
    }).then(() => {
        window.location.href = '/admin/wisata';
    });
});

/* ======================
   HAPUS WISATA
====================== */
function hapusWisata() {
    Swal.fire({
        title: 'Hapus Wisata?',
        text: "Data wisata yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus Permanen!',
        cancelButtonText: 'Batalkan',
        reverseButtons: true,
        customClass: {
            confirmButton: 'px-4',
            cancelButton: 'px-4'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('/api/admin/wisata/' + id, {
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
                        title: 'Berhasil Dihapus!',
                        text: 'Wisata berhasil dihapus dari sistem',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/admin/wisata';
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
                    title: 'Gagal Menghapus!',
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