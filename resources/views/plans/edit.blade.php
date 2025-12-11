@extends('layouts.app')

@section('content')
  <h3>Edit Plan</h3>
  <form method="POST" action="{{ route('plans.update', $plan->plan_id) }}">
    @csrf @method('PUT')
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="plan_name" class="form-control" value="{{ $plan->plan_name }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control">{{ $plan->description }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Price</label>
      <input name="price" type="number" step="0.01" class="form-control" value="{{ $plan->price }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Billing Cycle</label>
      <input name="billing_cycle" class="form-control" value="{{ $plan->billing_cycle }}">
    </div>
    <button class="btn btn-primary">Update</button>
  </form>
@endsection
