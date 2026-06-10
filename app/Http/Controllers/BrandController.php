<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\DataTables\BrandDataTable;
use App\Services\ImageService;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(BrandDataTable $dataTable)
    {
        return $dataTable->render('brand.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->data['action'] = "/brand";
        return view('brand.form', $this->data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBrandRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBrandRequest $request, ImageService $imageService)
    {
        $data = $request->all();
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // proses compress
            $compressed = $imageService->compress($file);

            // nama file unik
            $filename = 'brands/' . uniqid() . '.jpg';

            // simpan ke storage
            Storage::disk('public')->put($filename, $compressed);

            $data['image'] = asset('storage/' . $filename);
        }

        Brand::create($data);

        return redirect('/brand')->with('success', 'New brand has been created!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function edit(Brand $brand)
    {
        $this->data['brand_data'] = $brand;
        $this->data['action'] = "/brand/".$brand->uuid;
        return view('brand.form', $this->data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBrandRequest  $request
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBrandRequest $request, Brand $brand, ImageService $imageService)
    {
        $data = $request->all();

        if ($request->hasFile('image')) {

            if ($brand->image) {

                $oldPath = str_replace(
                    asset('storage') . '/',
                    '',
                    $brand->image
                );

                Storage::disk('public')->delete($oldPath);
            }

            $file = $request->file('image');

            $compressed = $imageService->compress($file);

            $filename = 'brands/' . uniqid() . '.jpg';

            Storage::disk('public')->put($filename, $compressed);

            $data['image'] = asset('storage/' . $filename);
        }

        $brand->update($data);

        return redirect('/brand')->with('success', 'Brand has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect('/brand')->with('success', 'Brand has been deleted!');
    }
}
