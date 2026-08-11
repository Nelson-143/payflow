<?php

namespace Tests\Unit;

use App\Models\AccountSubscription;
use Carbon\Carbon;
use Tests\TestCase;

class SubscriptionAccessTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_trial_and_grace_allow_writes_then_become_read_only(): void
    {
        Carbon::setTestNow('2026-08-01 00:00:00');
        $subscription = new AccountSubscription(['status' => 'trial', 'trial_ends_at' => now()->addDays(7)]);
        $this->assertSame('trial', $subscription->accessState());
        $this->assertTrue($subscription->canWrite());

        Carbon::setTestNow('2026-08-09 00:00:00');
        $this->assertSame('grace', $subscription->accessState());
        $this->assertTrue($subscription->canWrite());

        Carbon::setTestNow('2026-08-14 00:00:00');
        $this->assertSame('read_only', $subscription->accessState());
        $this->assertFalse($subscription->canWrite());
    }

    public function test_paid_subscription_uses_expiry_and_grace_dates(): void
    {
        Carbon::setTestNow('2026-08-01 00:00:00');
        $subscription = new AccountSubscription([
            'status' => 'active', 'ends_at' => now()->addMonth(), 'grace_ends_at' => now()->addMonth()->addDays(5),
        ]);
        $this->assertSame('active', $subscription->accessState());
        Carbon::setTestNow('2026-09-03 00:00:00');
        $this->assertSame('grace', $subscription->accessState());
    }
}
