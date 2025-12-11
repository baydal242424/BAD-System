@extends('layouts.app')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Subscriptions</h3>
    <a href="{{ route('subscriptions.create') }}" class="btn btn-primary">New Subscription</a>
  </div>
  <table class="table table-striped">
    <thead>
      <tr><th>#</th><th>Customer</th><th>Plan</th><th>Start</th><th>End</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      @foreach($subscriptions as $s)
        <tr>
          <td>{{ $s->subscription_id }}</td>
          <td>{{ $s->customer->first_name ?? '—' }} {{ $s->customer->last_name ?? '' }}</td>
          <td>{{ $s->plan->plan_name ?? '—' }}</td>
          <td>{{ $s->start_date }}</td>
          <td>{{ $s->end_date }}</td>
          <td>{{ $s->status }}</td>
          <td>
            <a href="{{ route('subscriptions.edit', $s->subscription_id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('subscriptions.destroy', $s->subscription_id) }}" method="POST" style="display:inline-block">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Delete subscription?')">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection
