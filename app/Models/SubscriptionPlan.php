<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'price', 'employee_limit', 'user_limit', 'features', 'is_active', 'sort_order'];
    protected $casts = ['features' => 'array', 'price' => 'decimal:2', 'is_active' => 'boolean'];
}
