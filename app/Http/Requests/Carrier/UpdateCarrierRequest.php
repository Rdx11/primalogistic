<?php

namespace App\Http\Requests\Carrier;

use App\Enums\ServiceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCarrierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $carrierId = $this->route('record');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('carriers', 'name')->ignore($carrierId),
            ],
            'contact_person' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^([0-9\s\-\+\(\)]*)$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'service_type' => ['required', Rule::enum(ServiceType::class)],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama carrier wajib diisi.',
            'name.unique' => 'Nama carrier sudah terdaftar.',
            'contact_person.required' => 'Nama contact person wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'email.email' => 'Format email tidak valid.',
            'service_type.required' => 'Jenis layanan wajib dipilih.',
        ];
    }
}
