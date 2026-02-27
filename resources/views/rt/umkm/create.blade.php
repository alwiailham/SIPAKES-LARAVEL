@extends('rt.layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Tambah UMKM</div>
        <div class="card-body">
            <form id="formCreate" enctype="multipart/form-data">
                @include('rt.umkm.form')

                <button class="btn btn-primary mt-3">Simpan</button>
                <a href="{{ url('/rt/umkm') }}" class="btn btn-secondary mt-3">Kembali</a>
            </form>
        </div>
    </div>

</div>

<script>
const token = localStorage.getItem('token');
const form = document.getElementById('formCreate');

form.addEventListener('submit', e => {
    e.preventDefault();

    fetch('/api/umkm', {
        method: 'POST',
        headers: { 'Authorization': 'Bearer ' + token },
        body: new FormData(form)
    })
    .then(() => window.location.href = '/rt/umkm');
});
</script>
@endsection
