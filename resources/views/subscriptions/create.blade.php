@extends('layouts.app')

@section('content')
  <h3>Create Subscription</h3>
  
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('subscriptions.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Customer</label>
      <input name="customer_name" type="text" class="form-control" placeholder="Enter customer name (e.g., John Doe)" value="{{ old('customer_name') }}" required>
      @error('customer_name')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>
    <div class="mb-3">
      <label class="form-label">Subscription Plan</label>
      <select name="plan_id" class="form-select" required>
        <option value="">Select subscription plan</option>
        @foreach($plans as $p)
          <option value="{{ $p->plan_id }}" {{ old('plan_id') == $p->plan_id ? 'selected' : '' }}>{{ $p->plan_name }} – {{ $p->description }} (${{ $p->price }})</option>
        @endforeach
      </select>
      @error('plan_id')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>
    <div class="mb-3">
      <label class="form-label">Start Date</label>
      <input name="start_date" type="date" class="form-control" value="{{ old('start_date') }}">
      @error('start_date')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>
    <div class="mb-3">
      <label class="form-label">End Date</label>
      <input name="end_date" type="date" class="form-control" value="{{ old('end_date') }}">
      @error('end_date')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>active</option>
        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>cancelled</option>
        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>suspended</option>
      </select>
    </div>
    <button class="btn btn-primary">Create</button>
  </form>
@endsection
