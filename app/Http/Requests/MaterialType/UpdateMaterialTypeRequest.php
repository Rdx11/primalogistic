<?php

namespace App\Http\Requests\MaterialType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $materialTypeId = $this->route('record');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('material_types', 'name')->ignore($materialTypeId),
            ],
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
