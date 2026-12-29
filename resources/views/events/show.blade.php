@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <p><a href="{{ route('events.index') }}">&larr; Back to events</a></p>

    <article class="card narrow">
        <span class="label">{{ $event->category->name }}</span>
        <h1>{{ $event->title }}</h1>

        <dl class="facts">
            <dt>Date</dt>
            <dd>{{ $event->event_date->format('l, d F Y') }}</dd>
            <dt>Location</dt>
            <dd>{{ $event->location }}</dd>
            <dt>Seats</dt>
            <dd>{{ $event->seats }}</dd>
        </dl>

        @if ($event->description)
            <p class="description">{{ $event->description }}</p>
        @endif

        <div class="actions">
            <a class="button" href="{{ route('events.edit', $event) }}">Edit</a>
            <form action="{{ route('events.destroy', $event) }}" method="POST" novalidate onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="button button-danger">Delete</button>
            </form>
        </div>
    </article>
@endsection
