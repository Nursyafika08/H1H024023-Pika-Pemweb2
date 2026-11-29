<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mahasiswa = $this->route('mahasiswa');
        $id = $mahasiswa instanceof \App\Models\Mahasiswa
            ? $mahasiswa->id
            : $mahasiswa;

        return [
            'program_studi_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:program_studis,id',
            ],
            'nim' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('mahasiswas', 'nim')->ignore($id),
            ],
            'nama' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:100',
                Rule::unique('mahasiswas', 'email')->ignore($id),
            ],
            'angkatan' => [
                'sometimes',
                'required',
                'integer',
                'between:2000,2100',
            ],
            'ipk' => [
                'sometimes',
                'numeric',
                'between:0,4',
            ],
            'aktif' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}