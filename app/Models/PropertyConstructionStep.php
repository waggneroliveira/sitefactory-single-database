<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyConstructionStep extends Model
{
    protected $fillable = [
        'property_construction_id',
        'name',
        'progress',
        'order',
    ];

    protected $casts = [
        'progress' => 'integer',
        'order' => 'integer',
    ];

    public function construction()
    {
        return $this->belongsTo(PropertyConstruction::class, 'property_construction_id');
    }
}
