@extends('layouts.tabler')
@section('title', 'Plans & billing')
@section('content')
<div class="container-xl py-4 payflow-billing">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div><div class="text-uppercase text-muted small fw-bold">Billing</div><h1 class="mb-1">Choose what fits your team</h1><p class="text-muted mb-0">Simple monthly plans. Your payroll data always remains visible.</p></div>
        <span class="badge bg-{{ $subscription->accessState() === 'read_only' ? 'red' : 'green' }}-lt fs-6">{{ str_replace('_', ' ', ucfirst($subscription->accessState())) }}</span>
    </div>
    @if($subscription->accessState() === 'trial')<div class="alert alert-success">Your 7-day free trial ends {{ $subscription->trial_ends_at->format('d M Y') }}.</div>@endif
    @if($subscription->accessState() === 'grace')<div class="alert alert-warning">You are in the 5-day grace period with full access until {{ $subscription->grace_ends_at->format('d M Y') }}.</div>@endif
    @if($subscription->accessState() === 'read_only')<div class="alert alert-warning">Your workspace is read-only. You can view and export existing data, but cannot create or update records.</div>@endif
    <div class="row g-3">
        @foreach($plans as $plan)
        <div class="col-md-6 col-xl-3"><div class="card h-100 {{ $plan->slug === 'flow-core' ? 'border-success' : '' }}">
            <div class="card-body d-flex flex-column">
                <h2>{{ $plan->name }}</h2><p class="text-muted" style="min-height:48px">{{ $plan->description }}</p>
                <div class="display-6 fw-bold mb-3">{{ $plan->price ? 'TZS '.number_format($plan->price) : 'Let’s talk' }}<small class="fs-6 text-muted">{{ $plan->price ? '/month' : '' }}</small></div>
                <p><strong>{{ $plan->employee_limit ?: 'Flexible' }}</strong> employees<br><strong>{{ $plan->user_limit ?: 'Flexible' }}</strong> users</p>
                <a class="btn btn-payflow mt-auto" href="{{ route('subscriptions.pay', $plan) }}">{{ $plan->price ? 'Choose plan' : 'Request custom plan' }}</a>
            </div>
        </div></div>
        @endforeach
    </div>
    @if($payments->isNotEmpty())<div class="card mt-4"><div class="card-header"><h3 class="card-title">Payment requests</h3></div><div class="table-responsive"><table class="table table-vcenter"><thead><tr><th>Date</th><th>Plan</th><th>Amount</th><th>Status</th></tr></thead><tbody>@foreach($payments as $payment)<tr><td>{{ $payment->created_at->format('d M Y') }}</td><td>{{ $payment->plan->name }}</td><td>TZS {{ number_format($payment->amount) }}</td><td><span class="badge">{{ ucfirst($payment->status) }}</span></td></tr>@endforeach</tbody></table></div></div>@endif
</div>
@endsection
