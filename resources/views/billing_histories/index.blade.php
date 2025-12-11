@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Billing Histories</h1>
    <a href="{{ route('billing_histories.create') }}" class="btn btn-sm btn-primary">Create Billing</a>
    <ul class="list-group mt-3">
        @foreach($histories as $h)
            <li class="list-group-item">{{ $h->billing_date }} — {{ $h->amount_due }} ({{ $h->status }})</li>
        @endforeach
    </ul>
</div>
@endsection
