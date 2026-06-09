<?php

namespace App\Http\Controllers;

use App\Models\VehicleCategories;
use App\Http\Requests\StoreVehicleCategoriesRequest;
use App\Http\Requests\UpdateVehicleCategoriesRequest;
use App\DataTables\VehicleCategoriesDataTable;

class VehicleCategoriesController extends Controller
{
    protected $data = [];

    /**
     * Display a listing of the resource.
     */
    public function index(VehicleCategoriesDataTable $dataTable)
    {
        return $dataTable->render('vehicle_categories.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->data['action'] = "/vehicle_categories";
        return view('vehicle_categories.form', $this->data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehicleCategoriesRequest $request)
    {
        $data = $request->all();
        
        VehicleCategories::create($data);

        return redirect('/vehicle_categories')->with('success', 'New vehicle category has been created!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VehicleCategories $vehicle_category)
    {
        $this->data['category_data'] = $vehicle_category;
        $this->data['action'] = "/vehicle_categories/".$vehicle_category->uuid;
        return view('vehicle_categories.form', $this->data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVehicleCategoriesRequest $request, VehicleCategories $vehicle_category)
    {
        $data = $request->all();

        $vehicle_category->update($data);

        return redirect('/vehicle_categories')->with('success', 'Vehicle category has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleCategories $vehicle_category)
    {
        $vehicle_category->delete();
        
        return redirect('/vehicle_categories')->with('success', 'Vehicle category has been deleted!');
    }
}
