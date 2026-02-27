@extends('rt.layouts.app')

@section('title', 'Tambah Wisata')
@section('page-title', 'Tambah Wisata')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 bg-gradient-primary shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="text-white mb-1">
                                <i class="fas fa-plus-circle me-2"></i>
                                Tambah Wisata Baru
                            </h5>
                            <p class="text-white-50 mb-0">
                                Tambahkan tempat wisata baru di wilayah RT Anda
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ url('/rt/wisata') }}" 
                               class="btn btn-light btn-sm d-flex align-items-center gap-2">
                                <i class="fas fa-arrow-left"></i>
                                <span>Kembali ke Daftar</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="fas fa-plus-circle me-2 text-primary"></i>
                        Form Tambah Wisata
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form id="formCreate" enctype="multipart/form-data" class="needs-validation" novalidate>
                        @include('rt.wisata.form')

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-4 border-top">
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Pastikan semua data terisi dengan benar
                                </small>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="reset" 
                                        class="btn btn-outline-secondary d-flex align-items-center gap-2">
                                    <i class="fas fa-redo"></i>
                                    <span>Reset Form</span>
                                </button>
                                <button type="submit" 
                                        class="btn btn-primary d-flex align-items-center gap-2">
                                    <i class="fas fa-save"></i>
                                    <span>Simpan Wisata</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {

    const form = document.getElementById('formCreate');
    const token = localStorage.getItem('token');

    if (!token) {
        alert('Belum login');
        window.location.href = '/login';
        return;
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(form);

        fetch('/api/wisata', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token
            },
            body: formData
        })
        .then(res => {
            if (!res.ok) throw new Error('Gagal menyimpan');
            return res.json();
        })
        .then(() => {
            alert('Berhasil tambah wisata');
            window.location.href = '/rt/wisata';
        })
        .catch(err => {
            console.error(err);
            alert('Gagal menyimpan data');
        });

    });

});
</script>

<style>
.was-validated .form-control:valid,
.was-validated .form-control:invalid {
    background-position: right calc(0.375em + 0.1875rem) center !important;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem) !important;
}
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
.card {
    border-radius: 12px;
    overflow: hidden;
}
.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}
</style>
@endsection