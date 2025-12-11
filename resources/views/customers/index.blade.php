@extends('layouts.app')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Customers</h3>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">New Customer</a>
  </div>
  <table class="table table-striped">
    <thead>
      <tr><th>#</th><th>Name</th><th>Email</th><th>Contact</th><th></th></tr>
    </thead>
    <tbody>
      @foreach($customers as $c)
        <tr>
          <td>{{ $c->customer_id }}</td>
          <td>{{ $c->first_name }} {{ $c->last_name }}</td>
          <td>{{ $c->email }}</td>
          <td>{{ $c->contact_no }}</td>
          <td>
            <a href="{{ route('customers.edit', $c->customer_id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('customers.destroy', $c->customer_id) }}" method="POST" style="display:inline-block">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Delete customer?')">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection
