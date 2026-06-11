<?php

namespace App\Http\Requests\Driver;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDriverRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $driverId = $this->route('record');

        return [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('drivers', 'user_id')->ignore($driverId),
            ],
            'license_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('drivers', 'license_number')->ignore($driverId),
            ],
            'license_expiry' => ['required', 'date', 'after:today'],
            'default_vehicle_id' => ['nullable', 'integer', 'exists:vehicles,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'User wajib dipilih.',
            'user_id.unique' => 'User sudah terdaftar sebagai driver.',
            'license_number.required' => 'Nomor SIM wajib diisi.',
            'license_number.unique' => 'Nomor SIM sudah terdaftar.',
            'license_expiry.required' => 'Tanggal exp SIM wajib diisi.',
            'license_expiry.after' => 'Tanggal exp SIM harus di masa depan.',
            'default_vehicle_id.exists' => 'Kendaraan tidak valid.',
        ];
    }
}
