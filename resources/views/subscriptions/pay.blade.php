@extends('layouts.tabler')
@section('title', 'Submit payment proof')
@section('content')
<div class="container-xl py-4">
    <div class="d-flex justify-content-between mb-4"><div><div class="text-uppercase text-muted small fw-bold">Billing</div><h1>Submit payment proof</h1><p class="text-muted">Your subscription activates after admin approval.</p></div><a href="{{ route('subscriptions.index') }}" class="btn btn-outline-dark align-self-start">Back to plans</a></div>
    <div class="row g-3"><div class="col-lg-5"><div class="card h-100"><div class="card-body"><div class="text-muted small fw-bold">SELECTED PLAN</div><h2>{{ $plan->name }}</h2><p class="text-muted">{{ $plan->description }}</p><div class="display-5">{{ $plan->price ? 'TZS '.number_format($payable) : 'Custom' }}</div>@if($isUpgrade)<div class="alert alert-success mt-3">Prorated upgrade price for the remainder of your current billing period.</div>@endif<hr><strong>{{ $plan->employee_limit ?: 'Flexible' }}</strong> employees · <strong>{{ $plan->user_limit ?: 'Flexible' }}</strong> users</div></div></div>
    <div class="col-lg-7"><form class="card" method="POST" enctype="multipart/form-data" action="{{ route('subscriptions.process-payment', $plan) }}">@csrf
        <div class="card-header"><h2 class="card-title">Payment details</h2></div><div class="card-body">
            <div class="row mb-4"><div class="col"><small class="text-muted">PROVIDER</small><div class="fw-bold">{{ config('payflow.payment.provider') }}</div></div><div class="col"><small class="text-muted">LIPA NUMBER</small><div class="fw-bold">{{ config('payflow.payment.number') }}</div></div><div class="col"><small class="text-muted">BENEFICIARY</small><div class="fw-bold">{{ config('payflow.payment.beneficiary') }}</div></div></div>
            <label class="form-label">Confirmation message</label><textarea name="confirmation_message" class="form-control mb-3" rows="4" required placeholder="Paste the mobile money confirmation message">{{ old('confirmation_message') }}</textarea>
            <div class="row"><div class="col-md-6"><label class="form-label">Phone used to pay</label><input name="phone" class="form-control" required value="{{ old('phone') }}" placeholder="2557XXXXXXXX"></div><div class="col-md-6"><label class="form-label">Proof screenshot or PDF</label><input type="file" name="proof" class="form-control" accept=".png,.jpg,.jpeg,.pdf"><small class="text-muted">Optional · maximum 10 MB</small></div></div>
        </div><div class="card-footer text-end"><button class="btn btn-payflow">Submit for approval</button></div></form></div></div>
</div>
@endsection
