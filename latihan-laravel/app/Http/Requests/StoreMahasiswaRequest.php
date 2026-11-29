<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'program_studi_id' => [
                'required',
                'integer',
                'exists:program_studis,id',
            ],
            'nim' => [
                'required',
                'string',
                'max:20',
                'unique:mahasiswas,nim',
            ],
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                'unique:mahasiswas,email',
            ],
            'angkatan' => [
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