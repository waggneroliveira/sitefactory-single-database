<?php

namespace App\Models;

use App\Services\ActivityLogService;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RealEstateConstructionMedia extends Model
{
    use BelongsToTenant, HasFactory, LogsActivity, Notifiable;

    protected $fillable = [
        'real_estate_id',
        'type',
        'file',
        'youtube_url',
    ];

    public function realEstate()
    {
        return $this->belongsTo(RealEstate::class);
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        return static::youtubeEmbedUrlFrom($this->youtube_url);
    }

    public static function youtubeEmbedUrlFrom(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        $videoId = null;

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $videoId = explode('/', $path)[0] ?? null;
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
            $videoId = $query['v'] ?? null;

            if (! $videoId && preg_match('~^(?:embed|shorts|live)/([^/]+)~', $path, $matches)) {
                $videoId = $matches[1];
            }
        }

        if (! is_string($videoId) || ! preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
            return null;
        }

        return 'https://www.youtube-nocookie.com/embed/'.$videoId;
    }

    public function getActivitylogOptions(): LogOptions
    {
        $activityLogService = new ActivityLogService($this);

        return LogOptions::defaults()
            ->logOnly($activityLogService->getLoggableAttributes());
    }
}
