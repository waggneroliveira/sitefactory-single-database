<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RealEstateLead extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'real_estate_id',
        'name',
        'email',
        'phone',
        'interest',
        'is_read',
        'is_responded',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_responded' => 'boolean',
    ];

    public function realEstate()
    {
        return $this->belongsTo(RealEstate::class);
    }
}
