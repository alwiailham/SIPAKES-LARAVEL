@extends('rt.layouts.app')

@section('title', 'Tambah Berita')
@section('page-title', 'Tambah Berita')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form id="formCreate" enctype="multipart/form-data">
            @include('rt.berita.form')

            <button class="btn btn-primary mt-3">Simpan</button>
            <a href="{{ url('/rt/berita') }}" class="btn btn-secondary mt-3">Kembali</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const token = localStorage.getItem('token');

document.getElementById('formCreate').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('/api/berita', {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        body: formData
    })
    .then(res => res.json())
    .then(() => window.location.href = '/rt/berita');
});
document.addEventListener('DOMContentLoaded', function () {
    const tanggal = document.getElementById('tanggal');
    if (tanggal && !tanggal.value) {
        const today = new Date().toISOString().split('T')[0];
        tanggal.value = today;
    }
});
</script>
@endpush
