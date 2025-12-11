@extends('layouts.app')

@section('content')
  <h3>Edit Subscription</h3>
  <form method="POST" action="{{ route('subscriptions.update', $subscription->subscription_id) }}">
    @csrf @method('PUT')
    <div class="mb-3">
      <label class="form-label">Customer</label>
      <select name="customer_id" class="form-select" required>
        @foreach($customers as $c)
          <option value="{{ $c->customer_id }}" @if($subscription->customer_id==$c->customer_id) selected @endif>{{ $c->first_name }} {{ $c->last_name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Plan</label>
      <select name="plan_id" class="form-select" required>
        @foreach($plans as $p)
          <option value="{{ $p->plan_id }}" @if($subscription->plan_id==$p->plan_id) selected @endif>{{ $p->plan_name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Start Date</label>
      <input name="start_date" type="date" class="form-control" value="{{ $subscription->start_date }}">
    </div>
    <div class="mb-3">
      <label class="form-label">End Date</label>
      <input name="end_date" type="date" class="form-control" value="{{ $subscription->end_date }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select"><option @if($subscription->status=='active') selected @endif>active</option><option @if($subscription->status=='cancelled') selected @endif>cancelled</option><option @if($subscription->status=='suspended') selected @endif>suspended</option></select>
    </div>
    <button class="btn btn-primary">Update</button>
  </form>
@endsection
