<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SystemAnnouncement extends Model
{
    protected $fillable = ['uuid', 'title', 'message', 'style', 'is_active', 'starts_at', 'ends_at'];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (SystemAnnouncement $announcement): void {
            $announcement->uuid ??= (string) Str::uuid();
        });
    }

    public function dismissals(): HasMany
    {
        return $this->hasMany(SystemAnnouncementDismissal::class);
    }
}
