<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;
use App\Models\Traits\HasSlug;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Brand;
use App\Models\VehicleCategories;
use App\Models\VehicleImage;

class Vehicles extends Model
{
    use HasFactory, HasUuid, SoftDeletes, HasSlug;

    protected $guarded = ['id','uuid'];

    protected string $slugFrom = 'name';

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function vehiclecategories()
    {
        return $this->belongsTo(VehicleCategories::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(VehicleImage::class, 'vehicle_id');
    }

    public function primaryImage()
    {
        return $this->hasOne(VehicleImage::class, 'vehicle_id')->where('is_primary', true);
    }

    public function getPrimaryImageUrlAttribute()
    {
        $primary = $this->images()->where('is_primary', true)->first();
        if ($primary) {
            return asset('storage/' . $primary->image);
        }
        $first = $this->images()->first();
        if ($first) {
            return asset('storage/' . $first->image);
        }
        return asset('images/no-image.png');
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
