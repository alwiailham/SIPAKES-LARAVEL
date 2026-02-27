@extends('rt.layouts.app')

@section('title', 'Edit Berita')
@section('page-title', 'Edit Berita')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form id="formEdit" enctype="multipart/form-data">
            @include('rt.berita.form')

            <button class="btn btn-warning mt-3">Update</button>
            <a href="{{ url('/rt/berita') }}" class="btn btn-secondary mt-3">Kembali</a>
        </form>
    </div>
</div>
@endsection 

@push('scripts')
<script>
const token = localStorage.getItem('token');
const id = "{{ request()->route('id') }}";

fetch('/api/berita/' + id, {
    headers: { 'Authorization': 'Bearer ' + token }
})
.then(res => res.json())
.then(data => {
    document.getElementById('judul').value = data.judul;
    document.getElementById('isi').value = data.isi;
    document.getElementById('tanggal').value = data.tanggal;
});


document.getElementById('formEdit').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    formData.append('_method', 'PUT');

    fetch('/api/berita/' + id, {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        body: formData
    })
    .then(() => window.location.href = '/rt/berita');
});
</script>
@endpush
