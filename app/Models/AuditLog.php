<?php
// app/Models/AuditLog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'account_id',
        'user_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'ip_address'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeForModel($query, $modelType, $modelId)
    {
        return $query->where('model_type', $modelType)
                     ->where('model_id', $modelId);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    // Methods - FIXED to handle null model
    public static function log($accountId, $userId, $action, $model = null, $description = null)
    {
        $data = [
            'account_id' => $accountId,
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip()
        ];

        // Only set model_type and model_id if $model is provided and is an object
        if ($model !== null && is_object($model)) {
            $data['model_type'] = get_class($model);
            $data['model_id'] = $model->id;
        } else {
            $data['model_type'] = null;
            $data['model_id'] = null;
        }

        return self::create($data);
    }
}
