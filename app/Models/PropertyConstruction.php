<?php

namespace App\Models;

use App\Models\PropertyConstructionStep;
use App\Models\RealEstate;
use App\Services\ActivityLogService;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PropertyConstruction extends Model
{
    use Notifiable, HasFactory, LogsActivity, BelongsToTenant;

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

    public function getActivitylogOptions(): LogOptions
    {
        $activityLogService = new ActivityLogService($this);
        
        return LogOptions::defaults()
            ->logOnly($activityLogService->getLoggableAttributes());
    }
}
