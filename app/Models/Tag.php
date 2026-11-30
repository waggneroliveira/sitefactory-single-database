<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'active',
        'sorting',
    ];

    protected $casts = [
        'active' => 'boolean',
        'sorting' => 'integer',
    ];

    public function realEstates()
    {
        return $this->hasMany(RealEstate::class);
    }
}
