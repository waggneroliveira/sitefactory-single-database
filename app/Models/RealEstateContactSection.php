<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RealEstateContactSection extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'eyebrow',
        'title',
        'description',
        'button_text',
        'privacy_text',
        'image_eyebrow',
        'image_title',
    ];
}
