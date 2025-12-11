@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Renewal Notifications</h1>
    <a href="{{ route('renewal_notifications.create') }}" class="btn btn-sm btn-primary">Create Notification</a>
    <ul class="list-group mt-3">
        @foreach($notes as $n)
            <li class="list-group-item">{{ $n->notification_date }} — {{ $n->status }}</li>
        @endforeach
    </ul>
</div>
@endsection
