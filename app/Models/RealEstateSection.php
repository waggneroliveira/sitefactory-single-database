<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateSection extends Model
{
    protected $fillable = [
        'title',
        'tag',
        'description',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
}
