<?php

namespace App\Http\Requests\Vehicle;

use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $vehicleId = $this->route('record');

        return [
            'plate_number' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{1,3}$/',
                Rule::unique('vehicles', 'plate_number')->ignore($vehicleId),
            ],
            'type' => ['required', Rule::enum(VehicleType::class)],
            'capacity_kg' => ['required', 'numeric', 'min:0', 'max:50000'],
            'status' => ['required', Rule::enum(VehicleStatus::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'plate_number.required' => 'Nomor plat kendaraan wajib diisi.',
            'plate_number.unique' => 'Nomor plat sudah terdaftar.',
            'plate_number.regex' => 'Format plat tidak valid. Contoh: B 1234 ABC',
            'type.required' => 'Jenis kendaraan wajib dipilih.',
            'capacity_kg.required' => 'Kapasitas angkut wajib diisi.',
            'capacity_kg.min' => 'Kapasitas harus lebih dari 0 kg.',
            'capacity_kg.max' => 'Kapasitas maksimal 50.000 kg.',
            'status.required' => 'Status kendaraan wajib dipilih.',
        ];
    }
}
