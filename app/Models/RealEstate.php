<?php

namespace App\Models;

use App\Models\PropertyConstruction;
use App\Services\ActivityLogService;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RealEstate extends Model
{
    use Notifiable, HasFactory, LogsActivity, BelongsToTenant;

    protected $fillable = [
        'tag_id',
        'title',
        'description',
        'features',
        'feature_price_title',
        'feature_price',
        'highlights',
        'active',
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
        'active' => 'boolean',
        'highlights' => 'boolean',
    ];

    public function scopeActive($query){
        return $query->where('active', 1);
    }
    public function tag()
    {
        return $this->belongsTo(Tag::class, 'tag_id');
    }

    public function construction()
    {
        return $this->hasOne(PropertyConstruction::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        $activityLogService = new ActivityLogService($this);
        
        return LogOptions::defaults()
            ->logOnly($activityLogService->getLoggableAttributes());
    }
}
