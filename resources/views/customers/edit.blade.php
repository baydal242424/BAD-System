@extends('layouts.app')

@section('content')
  <h3>Edit Customer</h3>
  <form method="POST" action="{{ route('customers.update', $customer->customer_id) }}">
    @csrf @method('PUT')
    <div class="mb-3">
      <label class="form-label">First name</label>
      <input name="first_name" class="form-control" value="{{ $customer->first_name }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Last name</label>
      <input name="last_name" class="form-control" value="{{ $customer->last_name }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" type="email" class="form-control" value="{{ $customer->email }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Contact No</label>
      <input name="contact_no" class="form-control" value="{{ $customer->contact_no }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Address</label>
      <textarea name="address" class="form-control">{{ $customer->address }}</textarea>
    </div>
    <button class="btn btn-primary">Update</button>
  </form>
@endsection
