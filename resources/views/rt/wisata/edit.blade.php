@extends('rt.layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Edit Wisata</div>
        <div class="card-body">
            <form id="formEdit" enctype="multipart/form-data">
                @include('rt.wisata.form')

                <button class="btn btn-warning mt-3">Update</button>
                <a href="{{ url('/rt/wisata') }}" class="btn btn-secondary mt-3">Kembali</a>
            </form>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const token = localStorage.getItem('token');
    const wisataId = {{ $id }};

    fetch('/api/wisata/' + wisataId, {
        headers: {
            'Authorization': 'Bearer ' + token
        }
    })
    .then(res => res.json())
    .then(w => {
        document.getElementById('nama_wisata').value = w.nama_wisata;
        document.getElementById('lokasi').value      = w.lokasi ?? '';
        document.getElementById('deskripsi').value   = w.deskripsi ?? '';

        if (w.foto) {
            document.getElementById('fotoPreview').innerHTML = `
                <img src="/storage/${w.foto}" class="img-thumbnail" style="max-width:150px">
                <small class="text-muted d-block mt-1">Foto saat ini</small>
            `;
        }
    });

    document.getElementById('formEdit').addEventListener('submit', e => {
        e.preventDefault();

        fetch('/api/wisata/' + wisataId, {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token,
                'X-HTTP-Method-Override': 'PUT'
            },
            body: new FormData(e.target)
        })
        .then(() => window.location.href = '/rt/wisata');
    });

});
</script>
@endsection
