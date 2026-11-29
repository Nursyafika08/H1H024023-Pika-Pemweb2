<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMatakuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $matakuliah = $this->route('matakuliah');
        $id = is_object($matakuliah) ? $matakuliah->id : $matakuliah;

        return [
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('matakuliahs', 'kode')->ignore($id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'sks' => ['required', 'integer', 'min:1', 'max:255'],
            'semester' => ['required', 'integer', 'min:1', 'max:255'],
        ];
    }
}