<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleCategoriesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $vehicleCategory = $this->route('vehicle_category');
        $uuid = is_object($vehicleCategory) ? $vehicleCategory->uuid : $vehicleCategory;

        return [
            'name'        => 'required|string|unique:vehicle_categories,name,' . $uuid . ',uuid|max:100',
            'description' => 'nullable|string|max:1000',
        ];
    }
}
