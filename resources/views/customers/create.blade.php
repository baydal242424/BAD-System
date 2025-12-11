@extends('layouts.app')

@section('content')
  <h3>Create Customer</h3>
  <form method="POST" action="{{ route('customers.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">First name</label>
      <input name="first_name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Last name</label>
      <input name="last_name" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" type="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Contact No</label>
      <input name="contact_no" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Address</label>
      <textarea name="address" class="form-control"></textarea>
    </div>
    <button class="btn btn-primary">Save</button>
  </form>
@endsection
