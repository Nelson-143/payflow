<?php
// app/Models/CompanyConfiguration.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyConfiguration extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'account_id',
        'group',
        'key',
        'value',
        'description'
    ];

    protected $casts = [
        'value' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    // Scopes
    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    public function scopeByKey($query, $key)
    {
        return $query->where('key', $key);
    }

    // Helper methods
    public static function getValue($accountId, $group, $key, $default = null)
    {
        $config = self::where('account_id', $accountId)
                      ->where('group', $group)
                      ->where('key', $key)
                      ->first();

        return $config ? $config->value : $default;
    }

    public static function setValue($accountId, $group, $key, $value, $description = null)
    {
        return self::updateOrCreate(
            [
                'account_id' => $accountId,
                'group' => $group,
                'key' => $key
            ],
            [
                'value' => $value,
                'description' => $description
            ]
        );
    }
}
