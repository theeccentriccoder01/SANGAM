<!-- resources/views/events/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Upcoming Events</h2>

    @if($events->count())
        <div class="row">
            @foreach($events as $event)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        @if($event->image_url)
                            <img src="{{ $event->image_url }}" class="card-img-top" alt="{{ $event->title }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $event->title }}</h5>
                            <p class="card-text">{{ $event->description }}</p>
                            <p><strong>Date:</strong> {{ date('F j, Y', strtotime($event->date)) }}</p>
                            <p><strong>Time:</strong> {{ $event->time }}</p>
                            <p><strong>Location:</strong> {{ $event->location ?? 'Online' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No upcoming events at the moment.</p>
    @endif
</div>
@endsection
