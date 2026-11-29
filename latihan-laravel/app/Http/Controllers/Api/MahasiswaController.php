<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'angkatan' => ['sometimes', 'integer', 'between:2000,2100'],
            'per_halaman' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'urut' => [
                'sometimes',
                'string',
                'in:nim,nama,angkatan,ipk,created_at',
            ],
            'arah' => ['sometimes', 'in:asc,desc'],
        ]);

        $query = Mahasiswa::with('programStudi');

        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->integer('angkatan'));
        }

        $urut = $request->input('urut', 'nim');
        $arah = $request->input('arah', 'asc');
        $perHalaman = $request->integer('per_halaman', 10);

        $mahasiswa = $query
            ->orderBy($urut, $arah)
            ->paginate($perHalaman)
            ->withQueryString();

        return MahasiswaResource::collection($mahasiswa);
    }

    public function store(StoreMahasiswaRequest $request)
    {
        $mahasiswa = Mahasiswa::create($request->validated());

        $mahasiswa->load('programStudi');

        return (new MahasiswaResource($mahasiswa))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('programStudi');

        return new MahasiswaResource($mahasiswa);
    }

    public function update(
        UpdateMahasiswaRequest $request,
        Mahasiswa $mahasiswa
    ) {
        $mahasiswa->update($request->validated());

        $mahasiswa->load('programStudi');

        return new MahasiswaResource($mahasiswa);
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->json([
            'message' => 'Data mahasiswa berhasil dihapus.',
        ]);
    }
}