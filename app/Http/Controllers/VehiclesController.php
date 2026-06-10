<?php

namespace App\Http\Controllers;

use App\Models\Vehicles;
use App\Models\Brand;
use App\Models\VehicleCategories;
use App\Models\VehicleImage;
use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\DataTables\VehiclesDataTable;
use App\Services\ImageService;
use Illuminate\Support\Facades\Storage;

class VehiclesController extends Controller
{
    protected $data = [];

    /**
     * Display a listing of the resource.
     */
    public function index(VehiclesDataTable $dataTable)
    {
        return $dataTable->render('vehicles.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->data['brands'] = Brand::orderBy('name')->get();
        $this->data['categories'] = VehicleCategories::orderBy('name')->get();
        $this->data['action'] = "/vehicle";
        return view('vehicles.form', $this->data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehicleRequest $request, ImageService $imageService)
    {
        $data = $request->validated();
        $data['featured'] = $request->has('featured') ? true : false;

        $vehicle = Vehicles::create($data);

        if ($request->hasFile('images')) {
            $files = $request->file('images');
            foreach ($files as $index => $file) {
                // Compress & resize image
                $compressed = $imageService->compress($file);
                
                // Generate a unique filename
                $filename = 'vehicles/' . uniqid() . '.jpg';

                // Save to public storage disk
                Storage::disk('public')->put($filename, $compressed);

                $imageUrl = asset('storage/' . $filename);

                // Create database record
                $vehicle->images()->create([
                    'image'      => $imageUrl,
                    'sort_order' => $index,
                    'is_primary' => $index === 0, // Set first image as primary by default
                ]);
            }
        }

        return redirect('/vehicle')->with('success', 'New vehicle has been created!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicles $vehicle)
    {
        $vehicle->load('images');
        $this->data['vehicle_data'] = $vehicle;
        $this->data['brands'] = Brand::orderBy('name')->get();
        $this->data['categories'] = VehicleCategories::orderBy('name')->get();
        $this->data['action'] = "/vehicle/" . $vehicle->uuid;
        return view('vehicles.form', $this->data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVehicleRequest $request, Vehicles $vehicle, ImageService $imageService)
    {
        $data = $request->validated();
        $data['featured'] = $request->has('featured') ? true : false;

        $vehicle->update($data);

        // Handle deleted images
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = $vehicle->images()->find($imageId);
                if ($image) {
                    // Delete physical file
                    Storage::disk('public')->delete($image->image);
                    // Delete DB record
                    $image->delete();
                }
            }
        }

        // Handle new image uploads
        if ($request->hasFile('images')) {
            $files = $request->file('images');
            $maxSortOrder = $vehicle->images()->max('sort_order') ?? -1;

            foreach ($files as $index => $file) {
                $compressed = $imageService->compress($file);
                $filename = 'vehicles/' . uniqid() . '.jpg';
                Storage::disk('public')->put($filename, $compressed);
                $imageUrl = asset('storage/' . $filename);

                $vehicle->images()->create([
                    'image'      => $imageUrl,
                    'sort_order' => $maxSortOrder + $index + 1,
                    'is_primary' => false,
                ]);
            }
        }

        // Handle primary image selection
        if ($request->has('primary_image_id')) {
            $primaryId = $request->primary_image_id;
            
            // Set all to false first
            $vehicle->images()->update(['is_primary' => false]);
            
            // Set selected to true
            $vehicle->images()->where('id', $primaryId)->update(['is_primary' => true]);
        } else {
            // Ensure at least one image is marked as primary if any images exist
            $hasPrimary = $vehicle->images()->where('is_primary', true)->exists();
            if (!$hasPrimary) {
                $firstImage = $vehicle->images()->orderBy('sort_order')->first();
                if ($firstImage) {
                    $firstImage->update(['is_primary' => true]);
                }
            }
        }

        return redirect('/vehicle')->with('success', 'Vehicle has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicles $vehicle)
    {
        // Delete all physical files of associated images
        foreach ($vehicle->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        // Delete vehicle record (cascading deletes the DB records in vehicle_images)
        $vehicle->delete();

        return redirect('/vehicle')->with('success', 'Vehicle has been deleted!');
    }
}
