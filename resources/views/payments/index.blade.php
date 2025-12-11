@extends('layouts.app')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Payments</h3>
    <a href="{{ route('payments.create') }}" class="btn btn-primary">Record Payment</a>
  </div>
  <table class="table table-striped">
    <thead>
      <tr><th>#</th><th>Subscription ID</th><th>Amount</th><th>Date</th><th></th></tr>
    </thead>
    <tbody>
      @foreach($payments as $p)
        <tr>
          <td>{{ $p->payment_id }}</td>
          <td>{{ $p->subscription_id ?? '—' }}</td>
          <td>{{ $p->amount }}</td>
          <td>{{ $p->payment_date }}</td>
          <td>
            <form action="{{ route('payments.destroy', $p->payment_id) }}" method="POST" style="display:inline-block">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Delete payment?')">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection
