<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatakuliahRequest;
use App\Http\Requests\UpdateMatakuliahRequest;
use App\Http\Resources\MatakuliahResource;
use App\Models\MataKuliah;
use Illuminate\Http\JsonResponse;

class MatakuliahController extends Controller
{
    public function index()
    {
        return MatakuliahResource::collection(MataKuliah::orderBy('nama')->paginate(10));
    }
    public function store(StoreMatakuliahRequest $request): JsonResponse
    {
        $mk = MataKuliah::create($request->validated());
        return response()->json(['sukses' => true, 'pesan' => 'Data matakuliah berhasil dibuat', 'data' => new MatakuliahResource($mk)], 201);
    }
    public function show(MataKuliah $matakuliah): JsonResponse
    {
        return response()->json(['sukses' => true, 'data' => new MatakuliahResource($matakuliah)]);
    }
    public function update(UpdateMatakuliahRequest $request, MataKuliah $matakuliah): JsonResponse
    {
        $matakuliah->update($request->validated());
        return response()->json(['sukses' => true, 'pesan' => 'Data matakuliah berhasil diperbarui', 'data' => new MatakuliahResource($matakuliah)]);
    }
    public function destroy(MataKuliah $matakuliah): JsonResponse
    {
        $matakuliah->delete();
        return response()->json(['sukses' => true, 'pesan' => 'Data matakuliah berhasil dihapus']);
    }
}