@extends('rt.layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Edit UMKM</div>
        <div class="card-body">
            <form id="formEdit" enctype="multipart/form-data">
                @include('rt.umkm.form')

                <button class="btn btn-warning mt-3">Update</button>
                <a href="{{ url('/rt/umkm') }}" class="btn btn-secondary mt-3">Kembali</a>
            </form>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const token  = localStorage.getItem('token');
    const umkmId = {{ $id }};

    fetch('/api/umkm/' + umkmId, {
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json'
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Gagal mengambil data UMKM');
        return res.json();
    })
    .then(u => {
        document.getElementById('nama_usaha').value = u.nama_usaha;
        document.getElementById('pemilik').value    = u.pemilik;
        document.getElementById('deskripsi').value  = u.deskripsi ?? '';
        document.getElementById('harga').value      = u.harga ?? '';

        // 🔥 Preview foto lama
        if (u.foto) {
            document.getElementById('fotoPreview').innerHTML = `
                <img src="/storage/${u.foto}"
                     class="img-thumbnail"
                     style="max-width:150px">
                <small class="d-block text-muted mt-1">
                    Foto saat ini
                </small>
            `;
        }
    })
    .catch(err => alert(err.message));

    // SUBMIT UPDATE
    document.getElementById('formEdit').addEventListener('submit', e => {
        e.preventDefault();

        fetch('/api/umkm/' + umkmId, {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token,
                'X-HTTP-Method-Override': 'PUT'
            },
            body: new FormData(e.target)
        })
        .then(res => {
            if (!res.ok) throw new Error('Gagal update UMKM');
            window.location.href = '/rt/umkm';
        })
        .catch(err => alert(err.message));
    });

});
</script>

@endsection
