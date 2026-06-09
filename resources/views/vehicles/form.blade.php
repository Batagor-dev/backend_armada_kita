@php
    $sub_title = ($breadcrumb = Breadcrumbs::current()) ? $breadcrumb->title : 'Dashboard';

    if (isset($vehicle_data)) {
        $breadcrumb_parent = Breadcrumbs::generate(Request::route()->getName(), $vehicle_data)
            ->where('title', '!=', $breadcrumb->title)
            ->last();
    } else {
        $breadcrumb_parent = Breadcrumbs::generate(Request::route()->getName())
            ->where('title', '!=', $breadcrumb->title)
            ->last();
    }
@endphp

@extends('layout.backend.main', [
    'title'     => 'Vehicle Form | ' . config('app.name'),
    'sub_title' => $sub_title,
])

@push('styles')
    <style>
        .existing-img-container {
            transition: all 0.3s ease-in-out;
        }
        .filepond--root {
            margin-bottom: 0;
        }
        .object-fit-cover {
            object-fit: cover;
        }
    </style>
@endpush

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
         {{ isset($vehicle_data) ? Breadcrumbs::render(Request::route()->getName(), $vehicle_data) : Breadcrumbs::render(Request::route()->getName()) }}
        
         <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @isset($vehicle_data)
                @method('PUT')
            @endisset
            @csrf

            <div class="row">
                <!-- Left Column: Core Vehicle Info -->
                <div class="col-xl-8 col-lg-7 col-md-12 mb-4">
                    <div class="card h-100">
                        <div class="card-header border-bottom">
                            <h5 class="card-title mb-0">Vehicle Information</h5>
                        </div>
                        <div class="card-body pt-4">
                            <!-- Name & Model -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Vehicle Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                        name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $vehicle_data->name ?? '') }}"
                                        placeholder="e.g. Toyota Avanza G CVT" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Model/Series</label>
                                    <input type="text"
                                        name="model"
                                        class="form-control @error('model') is-invalid @enderror"
                                        value="{{ old('model', $vehicle_data->model ?? '') }}"
                                        placeholder="e.g. Avanza, Brio, NMAX">
                                    @error('model')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Year & License Plate & Color -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">Year</label>
                                    <input type="number"
                                        name="year"
                                        class="form-control @error('year') is-invalid @enderror"
                                        value="{{ old('year', $vehicle_data->year ?? '') }}"
                                        placeholder="e.g. 2024" min="1900" max="{{ date('Y') + 1 }}">
                                    @error('year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">License Plate <span class="text-danger">*</span></label>
                                    <input type="text"
                                        name="license_plate"
                                        class="form-control @error('license_plate') is-invalid @enderror"
                                        value="{{ old('license_plate', $vehicle_data->license_plate ?? '') }}"
                                        placeholder="e.g. B 1234 CD" required>
                                    @error('license_plate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Color</label>
                                    <input type="text"
                                        name="color"
                                        class="form-control @error('color') is-invalid @enderror"
                                        value="{{ old('color', $vehicle_data->color ?? '') }}"
                                        placeholder="e.g. Silver Metallic">
                                    @error('color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Seat Capacity & Transmission & Fuel Type -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">Seat Capacity</label>
                                    <input type="number"
                                        name="seat_capacity"
                                        class="form-control @error('seat_capacity') is-invalid @enderror"
                                        value="{{ old('seat_capacity', $vehicle_data->seat_capacity ?? '') }}"
                                        placeholder="e.g. 7" min="1">
                                    @error('seat_capacity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Transmission</label>
                                    <select name="transmission" class="form-select select2 @error('transmission') is-invalid @enderror">
                                        <option value="">-- Select Transmission --</option>
                                        <option value="Manual" {{ old('transmission', $vehicle_data->transmission ?? '') == 'Manual' ? 'selected' : '' }}>Manual</option>
                                        <option value="Automatic" {{ old('transmission', $vehicle_data->transmission ?? '') == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                                        <option value="CVT" {{ old('transmission', $vehicle_data->transmission ?? '') == 'CVT' ? 'selected' : '' }}>CVT</option>
                                    </select>
                                    @error('transmission')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Fuel Type</label>
                                    <select name="fuel_type" class="form-select select2 @error('fuel_type') is-invalid @enderror">
                                        <option value="">-- Select Fuel Type --</option>
                                        <option value="Bensin" {{ old('fuel_type', $vehicle_data->fuel_type ?? '') == 'Bensin' ? 'selected' : '' }}>Bensin</option>
                                        <option value="Solar" {{ old('fuel_type', $vehicle_data->fuel_type ?? '') == 'Solar' ? 'selected' : '' }}>Solar</option>
                                        <option value="Hybrid" {{ old('fuel_type', $vehicle_data->fuel_type ?? '') == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                                        <option value="Electric" {{ old('fuel_type', $vehicle_data->fuel_type ?? '') == 'Electric' ? 'selected' : '' }}>Electric</option>
                                    </select>
                                    @error('fuel_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Mileage & Daily Price -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Mileage (km)</label>
                                    <input type="number"
                                        name="mileage"
                                        class="form-control @error('mileage') is-invalid @enderror"
                                        value="{{ old('mileage', $vehicle_data->mileage ?? '') }}"
                                        placeholder="e.g. 15000" min="0">
                                    @error('mileage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Daily Price (IDR) <span class="text-danger">*</span></label>

                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>

                                        <input type="text"
                                            id="daily_price"
                                            name="daily_price"
                                            class="form-control @error('daily_price') is-invalid @enderror"
                                            value="{{ old('daily_price', isset($vehicle_data) ? number_format($vehicle_data->daily_price, 0, ',', '.') : '') }}"
                                            placeholder="350.000"
                                            required>
                                    </div>

                                    @error('daily_price')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea
                                        name="description"
                                        rows="5"
                                        class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Enter descriptive features, guidelines, or conditions...">{{ old('description', $vehicle_data->description ?? '') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Settings & Uploads -->
                <div class="col-xl-4 col-lg-5 col-md-12 mb-4">
                    <div class="row g-4">
                        <!-- Categorization Card -->
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header border-bottom">
                                    <h5 class="card-title mb-0">Categorization</h5>
                                </div>
                                <div class="card-body pt-4">
                                    <div class="mb-4">
                                        <label class="form-label">Brand <span class="text-danger">*</span></label>
                                        <select name="brand_id" class="form-select select2 @error('brand_id') is-invalid @enderror" required>
                                            <option value=""></option>
                                            @foreach($brands as $brand)
                                                <option value="{{ $brand->id }}" {{ old('brand_id', $vehicle_data->brand_id ?? '') == $brand->id ? 'selected' : '' }}>
                                                    {{ $brand->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('brand_id')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Category <span class="text-danger">*</span></label>
                                        <select name="category_id" class="form-select select2 @error('category_id') is-invalid @enderror" required>
                                            <option value=""></option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $vehicle_data->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-2">
                                        <div class="form-check form-switch">
                                            <input type="checkbox"
                                                name="featured"
                                                class="form-check-input"
                                                id="featuredSwitch"
                                                value="1"
                                                {{ old('featured', $vehicle_data->featured ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-medium" for="featuredSwitch">Featured Vehicle</label>
                                            <div class="form-text">Show this vehicle on the homepage.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Images Upload Card -->
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header border-bottom">
                                    <h5 class="card-title mb-0">Vehicle Images</h5>
                                </div>
                                <div class="card-body pt-4">
                                    <div class="mb-4">
                                        <label class="form-label">Upload Images (Multiple)</label>
                                        <input type="file"
                                            name="images[]"
                                            multiple
                                            accept="image/*"
                                            data-max-files="10">
                                        <div class="form-text mt-2">Max 10 files. Maximum file size: 2MB.</div>
                                        @error('images')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        @error('images.*')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Existing Images Grid -->
                                    @if(isset($vehicle_data) && $vehicle_data->images->isNotEmpty())
                                        <hr>
                                        <h6 class="mb-3">Existing Images</h6>
                                        <div class="row row-cols-2 g-3 mt-2">
                                            @foreach($vehicle_data->images as $img)
                                                <div class="col existing-img-container" id="img-container-{{ $img->id }}">
                                                    <div class="card h-100 position-relative border overflow-hidden">
                                                        <img src="{{ asset('storage/' . $img->image) }}" class="card-img-top object-fit-cover" height="120">
                                                        <div class="card-body p-2 text-center bg-light border-top">
                                                            <div class="form-check form-check-inline m-0">
                                                                <input class="form-check-input" type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }}>
                                                                <label class="form-check-label small fw-medium">Primary</label>
                                                            </div>
                                                            <button type="button" class="btn btn-xs btn-outline-danger btn-icon rounded-pill ms-2 remove-img-btn" data-id="{{ $img->id }}" title="Remove Image">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card card-body">
                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                Submit
                            </button>
                            <button type="button"
                                class="btn btn-outline-secondary"
                                onclick="window.location.href='{{ $breadcrumb_parent->url }}'">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
         </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2({
                placeholder: "-- Choose Option --",
                allowClear: true
            });

            // Register FilePond plugins
            FilePond.registerPlugin(FilePondPluginImagePreview, FilePondPluginFileValidateType);

            // Initialize FilePond
            const inputElement = document.querySelector('input[name="images[]"]');
            const pond = FilePond.create(inputElement, {
                allowMultiple: true,
                maxFiles: 10,
                acceptedFileTypes: ['image/*'],
                storeAsFile: true,
                labelIdle: 'Drag & Drop files or <span class="filepond--label-action">Browse</span>'
            });

            $('#daily_price').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');

                $(this).val(
                    new Intl.NumberFormat('id-ID').format(value)
                );
            });

            $('form').on('submit', function() {
                let price = $('#daily_price').val().replace(/\./g, '');
                $('#daily_price').val(price);
            });

            // Handle removal of existing images (edit mode)
            $('.remove-img-btn').on('click', function(e) {
                e.preventDefault();
                let imgId = $(this).data('id');
                let container = $('#img-container-' + imgId);
                
                Swal.fire({
                    title: 'Remove this image?',
                    text: 'The image will be removed once you save the changes.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, remove'
                }).then((result) => {
                    if (result.isConfirmed) {
                        container.fadeOut(300, function() {
                            container.remove();
                        });
                        // Append delete parameter input to form
                        $('form').append('<input type="hidden" name="delete_images[]" value="' + imgId + '">');
                    }
                });
            });
        });
    </script>
@endpush
