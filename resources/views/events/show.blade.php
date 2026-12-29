@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <h1>{{ $event->title }}</h1>

    <p><span class="label">{{ $event->category->name }}</span></p>

    <p><strong>Date:</strong> {{ $event->event_date->format('d M Y') }}</p>
    <p><strong>Location:</strong> {{ $event->location }}</p>
    <p><strong>Seats:</strong> {{ $event->seats }}</p>

    @if ($event->description)
        <p class="description">{{ $event->description }}</p>
    @endif

    <div class="actions">
        <a href="{{ route('events.index') }}">Back to events</a>
        <a href="{{ route('events.edit', $event) }}">Edit</a>
        <form action="{{ route('events.destroy', $event) }}" method="POST" novalidate onsubmit="return confirm('Are you sure?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="button button-danger">Delete</button>
        </form>
    </div>
@endsection
