<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function rules(): array
    {
        $vehicleType = $this->input('vehicle_type', 'motor');

        // Ambil batas max dari rules
        $maxCapacity = MitraProfile::CAPACITY_RULES[$vehicleType]['max'] ?? 1;

        return [
            'service_type'    => 'required|in:kirim_barang,antar_orang,food_delivery',
            'vehicle_type'    => 'required|in:motor,mobil',
            'pickup_address'  => 'required|string',
            'destination_address' => 'required|string',

            // Hanya wajib & divalidasi jika service_type = antar_orang
            'passenger_count' => [
                Rule::requiredIf($this->service_type === 'antar_orang'),
                'integer',
                'min:1',
                "max:{$maxCapacity}",
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'passenger_count.required' => 'Jumlah penumpang wajib diisi untuk layanan antar orang.',
            'passenger_count.min'      => 'Minimal 1 penumpang.',
            'passenger_count.max'      => "Maksimal :max penumpang untuk kendaraan {$this->vehicle_type}.",
        ];
    }
}