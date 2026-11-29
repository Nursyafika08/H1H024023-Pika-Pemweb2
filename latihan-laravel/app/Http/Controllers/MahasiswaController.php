<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            [
                'nim' => 'H1H024001',
                'nama' => 'Andi',
                'prodi' => 'Informatika'
            ],
            [
                'nim' => 'H1H024002',
                'nama' => 'Budi',
                'prodi' => 'Informatika'
            ],
            [
                'nim' => 'H1H024003',
                'nama' => 'Citra',
                'prodi' => 'Informatika'
            ],
        ];

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function show(string $nim)
{
    return view('mahasiswa.show', compact('nim'));
}

    public function cari(Request $request)
{
    return response()->json([
        'kata_kunci' => $request->query('q'),
        'method' => $request->method(),
        'path' => $request->path(),
    ]);
}
}   