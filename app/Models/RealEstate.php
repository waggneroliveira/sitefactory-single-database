<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstate extends Model
{
    

    protected $casts = [
        'features' => 'array',
    ];

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }
    public function construction()
    {
        return $this->hasOne(PropertyConstruction::class);
    }
}
