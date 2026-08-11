<?php

namespace App\Http\Controllers;

use App\Models\AccountSubscription;
use App\Models\SubscriptionPaymentRequest;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $accountId = $request->user()->account_id;
        $subscription = AccountSubscription::firstOrCreate(
            ['account_id' => $accountId],
            ['status' => 'trial', 'trial_ends_at' => ($request->user()->account?->created_at ?: now())->copy()->addDays(config('payflow.trial_days'))]
        );
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->get();
        $payments = SubscriptionPaymentRequest::where('account_id', $accountId)->latest()->get();
        return view('subscriptions.index', compact('plans', 'subscription', 'payments'));
    }

    public function pay(Request $request, SubscriptionPlan $plan)
    {
        abort_unless($plan->is_active, 404);
        [$payable, $isUpgrade] = $this->quote($request, $plan);
        return view('subscriptions.pay', compact('plan', 'payable', 'isUpgrade'));
    }

    public function processPayment(Request $request, SubscriptionPlan $plan)
    {
        $data = $request->validate([
            'confirmation_message' => ['required', 'string', 'max:3000'],
            'phone' => ['required', 'string', 'max:30'],
            'proof' => ['nullable', 'file', 'mimes:png,jpg,jpeg,pdf', 'max:10240'],
        ]);
        $data['proof_path'] = $request->file('proof')
            ? app(\App\Services\AssetPool::class)->store($request->file('proof'), (int) $request->user()->account_id, 'subscription-proofs')
            : null;
        [$payable] = $this->quote($request, $plan);
        SubscriptionPaymentRequest::create([
            'account_id' => $request->user()->account_id,
            'subscription_plan_id' => $plan->id,
            'submitted_by' => $request->user()->id,
            'amount' => $payable,
            'phone' => $data['phone'],
            'confirmation_message' => $data['confirmation_message'],
            'proof_path' => $data['proof_path'],
            'status' => 'pending',
        ]);
        return redirect()->route('subscriptions.index')->with('success', 'Payment proof submitted. We will activate your plan after verification.');
    }

    private function quote(Request $request, SubscriptionPlan $plan): array
    {
        $current = AccountSubscription::with('plan')->where('account_id', $request->user()->account_id)->first();
        if ($current?->accessState() === 'active' && $current->ends_at?->isFuture() && $current->plan && $plan->price < $current->plan->price) {
            throw ValidationException::withMessages(['plan' => 'Downgrades take effect at renewal. Please contact support so your current paid access is not lost.']);
        }
        if ($current?->accessState() === 'active' && $current->ends_at?->isFuture() && $current->plan && $plan->price > $current->plan->price) {
            $periodDays = max(1, $current->starts_at?->diffInDays($current->ends_at) ?: 30);
            $remainingDays = max(1, now()->diffInDays($current->ends_at));
            $amount = round(($plan->price - $current->plan->price) * min(1, $remainingDays / $periodDays), 2);
            return [$amount, true];
        }
        return [(float) ($plan->price ?? 0), false];
    }
}
