<?php

namespace App\Http\Requests\Order;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => [
                'required',
                'integer',
                'exists:clients,id',
            ],
            'material_type_id' => [
                'required',
                'integer',
                'exists:material_types,id',
            ],
            'origin_address' => [
                'required',
                'string',
                'max:500',
            ],
            'destination_address' => [
                'required',
                'string',
                'max:500',
            ],
            'origin_lat' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],
            'origin_lng' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],
            'destination_lat' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],
            'destination_lng' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],
            'weight_kg' => [
                'required',
                'numeric',
                'min:0.1',
                'max:50000',
            ],
            'scheduled_at' => [
                'required',
                'date',
            ],
            'status' => [
                'required',
                Rule::enum(OrderStatus::class),
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'Klien wajib dipilih.',
            'client_id.exists' => 'Klien yang dipilih tidak valid.',
            'material_type_id.required' => 'Jenis material wajib dipilih.',
            'material_type_id.exists' => 'Jenis material yang dipilih tidak valid.',
            'origin_address.required' => 'Alamat asal wajib diisi.',
            'origin_address.max' => 'Alamat asal maksimal 500 karakter.',
            'destination_address.required' => 'Alamat tujuan wajib diisi.',
            'destination_address.max' => 'Alamat tujuan maksimal 500 karakter.',
            'origin_lat.between' => 'Latitude asal harus berada di antara -90 dan 90.',
            'origin_lng.between' => 'Longitude asal harus berada di antara -180 dan 180.',
            'destination_lat.between' => 'Latitude tujuan harus berada di antara -90 dan 90.',
            'destination_lng.between' => 'Longitude tujuan harus berada di antara -180 dan 180.',
            'weight_kg.required' => 'Berat kiriman wajib diisi.',
            'weight_kg.min' => 'Berat kiriman minimal 0.1 kg.',
            'weight_kg.max' => 'Berat kiriman maksimal 50.000 kg.',
            'scheduled_at.required' => 'Jadwal pengiriman wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'client_id' => 'klien',
            'material_type_id' => 'jenis material',
            'origin_address' => 'alamat asal',
            'destination_address' => 'alamat tujuan',
            'origin_lat' => 'latitude asal',
            'origin_lng' => 'longitude asal',
            'destination_lat' => 'latitude tujuan',
            'destination_lng' => 'longitude tujuan',
            'weight_kg' => 'berat',
            'scheduled_at' => 'jadwal pengiriman',
            'status' => 'status',
            'notes' => 'catatan',
        ];
    }
}
