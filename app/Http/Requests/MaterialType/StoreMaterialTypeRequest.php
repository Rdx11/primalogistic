<?php

namespace App\Http\Requests\MaterialType;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:material_types,name'],
            'unit' => ['required', 'string', 'max:50'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama jenis material wajib diisi.',
            'name.unique' => 'Jenis material ini sudah terdaftar.',
            'unit.required' => 'Satuan wajib diisi.',
        ];
    }
}
