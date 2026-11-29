@extends('layouts.app')

@section('judul', 'Detail Mahasiswa')

@section('konten')
<div class="container mt-4">
    <h2>Detail Mahasiswa</h2>

    <div class="card">
        <div class="card-body">
            <h5>Data Mahasiswa</h5>
            <p>NIM: {{ $nim }}</p>
        </div>
    </div>

    <a href="{{ route('web.mahasiswa.index') }}"
       class="btn btn-secondary mt-3">
        Kembali
    </a>
</div>
@endsection