<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyConstruction extends Model
{
    protected $fillable = [
        'real_estate_id',
        'title',
        'reference_month',
        'overall_progress',
    ];

    protected $casts = [
        'overall_progress' => 'integer',
    ];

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
