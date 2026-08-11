<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPaymentRequest extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    protected $fillable = ['account_id', 'subscription_plan_id', 'submitted_by', 'amount', 'phone', 'confirmation_message', 'proof_path', 'status', 'admin_note', 'reviewed_by', 'reviewed_at'];
    protected $casts = ['amount' => 'decimal:2', 'reviewed_at' => 'datetime'];
    public function plan() { return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id'); }
    public function account() { return $this->belongsTo(Account::class); }
    public function submitter() { return $this->belongsTo(User::class, 'submitted_by'); }
}
