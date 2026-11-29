<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatakuliahRequest;
use App\Http\Requests\UpdateMatakuliahRequest;
use App\Http\Resources\MatakuliahResource;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'per_halaman' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'semester' => ['sometimes', 'integer', 'min:1', 'max:255'],
        ]);

        $query = MataKuliah::query();

        if ($request->filled('semester')) {
            $query->where('semester', $request->integer('semester'));
        }

        $matakuliah = $query
            ->orderBy('kode')
            ->paginate($request->integer('per_halaman', 10))
            ->withQueryString();

        return MatakuliahResource::collection($matakuliah);
    }

    public function store(StoreMatakuliahRequest $request)
    {
        $matakuliah = MataKuliah::create($request->validated());

        return (new MatakuliahResource($matakuliah))
            ->response()
            ->setStatusCode(201);
    }

    public function show(MataKuliah $matakuliah)
    {
        return new MatakuliahResource($matakuliah);
    }

    public function update(
        UpdateMatakuliahRequest $request,
        MataKuliah $matakuliah
    ) {
        $matakuliah->update($request->validated());

        return new MatakuliahResource($matakuliah->refresh());
    }

    public function destroy(MataKuliah $matakuliah)
    {
        $matakuliah->delete();

        return response()->json([
            'message' => 'Data mata kuliah berhasil dihapus.',
        ]);
    }
}