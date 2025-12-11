@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4">Create Plan</h1>

            <form method="POST" action="{{ route('plans.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="plan_name" class="form-label">Name</label>
                    <input id="plan_name" name="plan_name" value="{{ old('plan_name') }}" class="form-control" />
                    @error('plan_name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input id="price" name="price" value="{{ old('price') }}" class="form-control" />
                </div>

                <div class="mb-3">
                    <label for="billing_cycle" class="form-label">Billing Cycle</label>
                    <input id="billing_cycle" name="billing_cycle" value="{{ old('billing_cycle', 'monthly') }}" class="form-control" />
                </div>

                <button class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
  <h3>Create Plan</h3>
  <form method="POST" action="{{ route('plans.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="plan_name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Price</label>
      <input name="price" type="number" step="0.01" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Billing Cycle</label>
      <input name="billing_cycle" class="form-control" value="monthly">
    </div>
    <button class="btn btn-primary">Save</button>
  </form>
@endsection
