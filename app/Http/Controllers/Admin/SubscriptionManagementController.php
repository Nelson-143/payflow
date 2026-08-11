<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountSubscription;
use App\Models\SubscriptionPaymentRequest;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionManagementController extends Controller
{
    public function index()
    {
        return view('vendor.backpack.ui.subscriptions', [
            'plans' => SubscriptionPlan::orderBy('sort_order')->get(),
            'requests' => SubscriptionPaymentRequest::with(['account', 'plan', 'submitter'])->latest()->paginate(30),
        ]);
    }

    public function updatePlan(Request $request, SubscriptionPlan $plan)
    {
        $data = $request->validate(['name'=>'required|max:100', 'description'=>'nullable|max:500', 'price'=>'nullable|numeric|min:0', 'employee_limit'=>'nullable|integer|min:1', 'user_limit'=>'nullable|integer|min:1', 'is_active'=>'nullable|boolean']);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $plan->update($data);
        return back()->with('success', 'Plan updated.');
    }

    public function review(Request $request, SubscriptionPaymentRequest $payment)
    {
        $data = $request->validate(['decision'=>'required|in:approved,rejected', 'admin_note'=>'nullable|max:1000', 'months'=>'nullable|integer|min:1|max:24']);
        DB::transaction(function () use ($payment, $data) {
            $payment->update(['status'=>$data['decision'], 'admin_note'=>$data['admin_note'] ?? null, 'reviewed_by'=>backpack_user()->id, 'reviewed_at'=>now()]);
            if ($data['decision'] === 'approved') {
                $start = now();
                $existing = AccountSubscription::with('plan')->where('account_id', $payment->account_id)->first();
                $hasActivePeriod = $existing?->status === 'active' && $existing->ends_at?->isFuture();
                $isActiveUpgrade = $hasActivePeriod && $existing->plan && $payment->plan->price > $existing->plan->price;
                $start = $isActiveUpgrade ? $existing->starts_at : now();
                $end = $isActiveUpgrade
                    ? $existing->ends_at->copy()
                    : ($hasActivePeriod ? $existing->ends_at->copy() : now())->addMonths($data['months'] ?? 1);
                AccountSubscription::updateOrCreate(['account_id'=>$payment->account_id], [
                    'subscription_plan_id'=>$payment->subscription_plan_id, 'status'=>'active',
                    'starts_at'=>$start, 'ends_at'=>$end,
                    'grace_ends_at'=>$end->copy()->addDays(config('payflow.grace_days')),
                ]);
            }
        });
        return back()->with('success', 'Payment request '.$data['decision'].'.');
    }
}
