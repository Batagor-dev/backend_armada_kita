<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    // protected $guarded = ['id','uuid'];

    protected $fillable = [
        'name',
        'description',
        'image',
    ];

    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
