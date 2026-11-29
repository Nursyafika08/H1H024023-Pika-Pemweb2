@extends('layouts.app')

@section('judul', 'Daftar Mahasiswa')

@section('konten')
<div class="container mt-4">
    <h2>Daftar Mahasiswa</h2>

    <x-kartu-info judul="Informasi">
        Data pada halaman ini masih berupa array statis.
        Pada modul berikutnya data akan diambil dari basis data.
    </x-kartu-info>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Program Studi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $mhs['nim'] }}</td>
                    <td>{{ $mhs['nama'] }}</td>
                    <td>{{ $mhs['prodi'] }}</td>
                    <td>
                        <a href="{{ route('web.mahasiswa.detail', $mhs['nim']) }}"
                           class="btn btn-primary btn-sm">
                            Detail
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection