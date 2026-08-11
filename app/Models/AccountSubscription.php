<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountSubscription extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    protected $fillable = ['account_id', 'subscription_plan_id', 'status', 'trial_ends_at', 'starts_at', 'ends_at', 'grace_ends_at'];
    protected $casts = ['trial_ends_at' => 'datetime', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'grace_ends_at' => 'datetime'];

    public function plan() { return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id'); }

    public function accessState(): string
    {
        $now = now();
        if ($this->status === 'trial' && $this->trial_ends_at?->isFuture()) return 'trial';
        if ($this->status === 'active' && (!$this->ends_at || $this->ends_at->isFuture())) return 'active';
        $accessEnd = $this->ends_at ?: $this->trial_ends_at;
        $graceEnd = $this->grace_ends_at ?: ($accessEnd?->copy()->addDays(config('payflow.grace_days')));
        return $graceEnd?->isFuture() ? 'grace' : 'read_only';
    }

    public function canWrite(): bool { return $this->accessState() !== 'read_only'; }
}
