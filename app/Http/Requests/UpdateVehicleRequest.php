<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $vehicle = $this->route('vehicle');
        $vehicleId = $vehicle ? $vehicle->id : null;

        return [
            'category_id'    => 'required|exists:vehicle_categories,id',
            'brand_id'       => 'required|exists:brands,id',
            'name'           => 'required|string|max:255',
            'model'          => 'nullable|string|max:255',
            'year'           => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate'  => 'required|string|unique:vehicles,license_plate,' . $vehicleId . '|max:50',
            'color'          => 'nullable|string|max:100',
            'seat_capacity'  => 'nullable|integer|min:1',
            'transmission'   => 'nullable|string|max:50',
            'fuel_type'      => 'nullable|string|max:50',
            'mileage'        => 'nullable|integer|min:0',
            'daily_price'    => 'required|integer|min:0',
            'description'    => 'nullable|string',
            'featured'       => 'nullable|boolean',
            'images'         => 'nullable|array',
            'images.*'       => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
