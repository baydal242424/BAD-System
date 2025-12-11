@extends('layouts.app')

@section('content')
  <h3>Record Payment</h3>
  <form method="POST" action="{{ route('payments.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Subscription (optional)</label>
      <select name="subscription_id" class="form-select">
        <option value="">Select a subscription</option>
        @foreach($subscriptions as $sub)
          <option value="{{ $sub->subscription_id }}">
            {{ $sub->customer->first_name }} {{ $sub->customer->last_name }} - {{ $sub->plan->plan_name }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Amount</label>
      <input name="amount" type="number" step="0.01" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Payment Date</label>
      <input name="payment_date" type="date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Payment Method</label>
      <select name="payment_method" class="form-select" required>
        <option value="">Select payment method</option>
        <option value="credit_card">Credit Card</option>
        <option value="debit_card">Debit Card</option>
        <option value="bank_transfer">Bank Transfer</option>
        <option value="paypal">PayPal</option>
        <option value="cash">Cash</option>
        <option value="check">Check</option>
        <option value="other">Other</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Receipt No</label>
      <input name="receipt_no" class="form-control">
    </div>
    <button class="btn btn-primary">Record</button>
  </form>
@endsection
