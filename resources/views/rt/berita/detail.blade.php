@extends('rt.layouts.app')

@section('title', 'Detail Berita')
@section('page-title', 'Detail Berita')

@section('page-actions')
<div class="d-flex gap-2">
    <a href="{{ url('/rt/berita') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
    <a href="#" id="editBtn" class="btn btn-warning d-none">
        <i class="fas fa-edit me-1"></i> Edit
    </a>
</div>
@endsection

@section('content')
<div class="container-fluid px-0">

    {{-- Loading --}}
    <div id="loadingState" class="text-center py-5">
        <div class="spinner-border text-primary"></div>
        <p class="text-muted mt-3">Memuat detail berita...</p>
    </div>

    {{-- Error --}}
    <div id="errorState" class="text-center py-5 d-none">
        <i class="fas fa-exclamation-circle fa-3x text-danger mb-3"></i>
        <h6 class="text-danger">Gagal Memuat Data</h6>
        <p class="text-muted">Berita tidak ditemukan atau terjadi kesalahan</p>
        <a href="{{ url('/rt/berita') }}" class="btn btn-outline-primary mt-3">
            Kembali
        </a>
    </div>

    {{-- Content --}}
    <div id="contentState" class="d-none">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <img id="beritaFoto" class="img-fluid rounded-top d-none" alt="Foto Berita">

                    <div class="card-body p-4">
                        <span id="beritaStatus" class="badge mb-3"></span>

                        <h3 id="beritaJudul" class="fw-bold mb-3"></h3>

                        <div class="text-muted mb-4 d-flex gap-4 flex-wrap">
                            <span>
                                <i class="fas fa-calendar-alt me-1"></i>
                                <span id="beritaTanggal"></span>
                            </span>
                            <span>
                                <i class="fas fa-eye me-1"></i>
                                <span id="beritaDilihat">0</span> kali dilihat
                            </span>
                        </div>

                        <div id="beritaIsi" class="berita-content"></div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-info-circle me-2"></i>Informasi Berita
                        </h6>

                        <ul class="list-unstyled mb-0 small">
                            <li class="mb-2">
                                <strong>Status:</strong>
                                <span id="sidebarStatus"></span>
                            </li>
                            <li class="mb-2">
                                <strong>Tanggal:</strong>
                                <span id="sidebarTanggal"></span>
                            </li>
                            <li class="mb-2">
                                <strong>Dilihat:</strong>
                                <span id="sidebarDilihat"></span> kali
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
.berita-content {
    line-height: 1.8;
    font-size: 1rem;
}
.berita-content p {
    margin-bottom: 1rem;
}
</style>
@endpush

@push('scripts')
<script>
const token = localStorage.getItem('token');
const beritaId = "{{ request()->route('id') }}";

const loadingState = document.getElementById('loadingState');
const errorState = document.getElementById('errorState');
const contentState = document.getElementById('contentState');

function formatTanggal(tanggal) {
    return new Date(tanggal).toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function loadDetailBerita() {
    fetch(`/api/berita/${beritaId}`, {
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json'
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Not found');
        return res.json();
    })
    .then(berita => {
        loadingState.classList.add('d-none');
        contentState.classList.remove('d-none');

        // Judul & isi
        document.getElementById('beritaJudul').innerText = berita.judul;
        document.getElementById('beritaIsi').innerHTML = berita.isi || '-';

        // Tanggal & view
        document.getElementById('beritaTanggal').innerText = formatTanggal(berita.tanggal);
        document.getElementById('beritaDilihat').innerText = berita.dilihat || 0;

        document.getElementById('sidebarTanggal').innerText = formatTanggal(berita.tanggal);
        document.getElementById('sidebarDilihat').innerText = berita.dilihat || 0;

        // Status
        const statusText = berita.status === 'draft' ? 'Draft' : 'Published';
        const statusClass = berita.status === 'draft' ? 'bg-secondary' : 'bg-success';

        document.getElementById('beritaStatus').className = `badge ${statusClass}`;
        document.getElementById('beritaStatus').innerText = statusText;
        document.getElementById('sidebarStatus').innerHTML = `<span class="badge ${statusClass}">${statusText}</span>`;

        // Foto
        if (berita.foto) {
            const foto = document.getElementById('beritaFoto');
            foto.src = `/storage/${berita.foto}`;
            foto.classList.remove('d-none');
        }

        // Tombol edit
        const editBtn = document.getElementById('editBtn');
        editBtn.href = `/rt/berita/${berita.id}/edit`;
        editBtn.classList.remove('d-none');
    })
    .catch(() => {
        loadingState.classList.add('d-none');
        errorState.classList.remove('d-none');
    });
}

document.addEventListener('DOMContentLoaded', loadDetailBerita);
</script>
@endpush
