<?php
// app/Models/ReportHistory.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ReportHistory extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    // IMPORTANT: Match the exact table name from migration
    protected $table = 'report_history';

    protected $fillable = [
        'uuid',
        'account_id',
        'report_template_id',
        'user_id',
        'name',
        'type',
        'parameters',
        'file_path',
        'file_size',
        'record_count',
        'generated_at'
    ];

    protected $casts = [
        'parameters' => 'array',
        'record_count' => 'integer',
        'generated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($history) {
            if (empty($history->uuid)) {
                $history->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function template()
    {
        return $this->belongsTo(ReportTemplate::class, 'report_template_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('generated_at', 'desc')->limit($limit);
    }
}
