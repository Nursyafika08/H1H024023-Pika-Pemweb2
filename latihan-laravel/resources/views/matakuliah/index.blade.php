@extends('layouts.app')

@section('judul', 'Daftar Mata Kuliah')

@section('konten')
<div class="container mt-4">
    <h1>Daftar Mata Kuliah</h1>

    <form method="GET" action="{{ route('web.matakuliah.index') }}">
        <input
            type="text"
            name="kataKunci"
            value="{{ $kataKunci }}"
            placeholder="Cari mata kuliah..."
            class="form-control mb-2"
        >
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($matakuliah as $mk)
                <tr>
                    <td>
                        <a href="{{ route('web.matakuliah.show', $mk['kode']) }}">
                            {{ $mk['kode'] }}
                        </a>
                    </td>
                    <td>{{ $mk['nama'] }}</td>
                    <td>
                        <x-badge-sks :sks="$mk['sks']" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Mata kuliah tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection