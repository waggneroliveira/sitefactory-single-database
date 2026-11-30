<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstate extends Model
{
    protected $fillable = [
        'tag_id',
        'title',
        'description',
        'features',
        'feature_price_title',
        'feature_price',
        'maps',
        'about_title',
        'about_subtitle',
        'about_text',
        'about_path_image',
        'reason_title',
        'reason_subtitle',
        'reason_text',
        'reason_path_image',
    ];

    protected $casts = [
        'features' => 'array',
        'feature_price' => 'decimal:2',
    ];

    public function tag()
    {
        return $this->belongsTo(Tag::class, 'tag_id');
    }

    public function construction()
    {
        return $this->hasOne(PropertyConstruction::class);
    }
}
