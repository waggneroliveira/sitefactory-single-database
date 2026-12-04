<?php

namespace App\Models;

use App\Services\ActivityLogService;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RealEstateFloorPlan extends Model
{
    use BelongsToTenant, HasFactory, LogsActivity, Notifiable;

    protected $fillable = [
        'real_estate_id',
        'file',
    ];

    public function realEstate()
    {
        return $this->belongsTo(RealEstate::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        $activityLogService = new ActivityLogService($this);

        return LogOptions::defaults()
            ->logOnly($activityLogService->getLoggableAttributes());
    }
}
