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

class PropertyConstructionStep extends Model
{
    use Notifiable, HasFactory, LogsActivity, BelongsToTenant;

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

    public function getActivitylogOptions(): LogOptions
    {
        $activityLogService = new ActivityLogService($this);
        
        return LogOptions::defaults()
            ->logOnly($activityLogService->getLoggableAttributes());
    }
}
