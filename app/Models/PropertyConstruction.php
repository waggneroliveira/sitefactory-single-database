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

    public static function calculateOverallProgress(iterable $steps): int
    {
        $progressValues = collect($steps)
            ->filter(static fn ($step) => filled(trim((string) data_get($step, 'name', ''))))
            ->map(static fn ($step) => (int) data_get($step, 'progress', 0));

        return $progressValues->isEmpty()
            ? 0
            : (int) round($progressValues->avg());
    }

    public function getCalculatedOverallProgressAttribute(): int
    {
        return self::calculateOverallProgress($this->steps);
    }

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
