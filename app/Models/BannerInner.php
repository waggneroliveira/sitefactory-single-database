<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class BannerInner extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'title',
        'description',
        'path_image',
    ];
}
