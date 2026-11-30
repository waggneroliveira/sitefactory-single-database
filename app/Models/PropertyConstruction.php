<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyConstruction extends Model
{
    public function property()
    {
        return $this->belongsTo(RealEstate::class);
    }

    public function steps()
    {
        return $this->hasMany(PropertyConstructionStep::class)
            ->orderBy('order');
    }
}
