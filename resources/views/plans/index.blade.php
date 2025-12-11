@extends('layouts.app')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Plans</h3>
    <a href="{{ route('plans.create') }}" class="btn btn-primary">New Plan</a>
  </div>
  <table class="table table-striped">
    <thead>
      <tr><th>#</th><th>Name</th><th>Price</th><th>Cycle</th><th></th></tr>
    </thead>
    <tbody>
      @foreach($plans as $plan)
        <tr>
          <td>{{ $plan->plan_id }}</td>
          <td>{{ $plan->plan_name }}</td>
          <td>{{ $plan->price }}</td>
          <td>{{ $plan->billing_cycle }}</td>
          <td>
            <a href="{{ route('plans.edit', $plan->plan_id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('plans.destroy', $plan->plan_id) }}" method="POST" style="display:inline-block">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Delete plan?')">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection
