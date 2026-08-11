<?php

namespace App\Http\Middleware;

use App\Models\AccountSubscription;
use Closure;
use Illuminate\Http\Request;

class EnforceSubscriptionAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) return $next($request);
        $accountId = $request->user()->account_id;
        if (!$accountId) return $next($request);

        $accountCreatedAt = $request->user()->account?->created_at ?: now();
        $subscription = AccountSubscription::firstOrCreate(
            ['account_id' => $accountId],
            ['status' => 'trial', 'trial_ends_at' => $accountCreatedAt->copy()->addDays(config('payflow.trial_days'))]
        );

        if (!$request->isMethodSafe() && !$request->routeIs('logout', 'subscriptions.*') && !$subscription->canWrite()) {
            $message = 'Your PayFlow access is read-only. Choose a plan and submit payment proof to continue making changes.';
            return $request->expectsJson()
                ? response()->json(['message' => $message, 'subscription_state' => 'read_only'], 402)
                : back()->with('error', $message);
        }
        return $next($request);
    }
}
