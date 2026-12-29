@extends('layouts.app')

@section('title', 'Events')

@section('content')
    <div class="page-header">
        <h1>Events</h1>
        <a class="button" href="{{ route('events.create') }}">New event</a>
    </div>

    <form class="filter" action="{{ route('events.index') }}" method="GET">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="button button-light">Filter</button>
    </form>

    @if ($events->isEmpty())
        <p class="card">No events yet.</p>
    @else
        <div class="card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Seats</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td>
                                <time class="date" datetime="{{ $event->event_date->format('Y-m-d') }}">
                                    <span>{{ $event->event_date->format('M') }}</span>
                                    <strong>{{ $event->event_date->format('d') }}</strong>
                                    <small>{{ $event->event_date->format('Y') }}</small>
                                </time>
                            </td>
                            <td><a class="title-link" href="{{ route('events.show', $event) }}">{{ $event->title }}</a></td>
                            <td><span class="label">{{ $event->category->name }}</span></td>
                            <td data-label="Location">{{ $event->location }}</td>
                            <td data-label="Seats">{{ $event->seats }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button button-light small" href="{{ route('events.show', $event) }}">View</a>
                                    <a class="button button-light small" href="{{ route('events.edit', $event) }}">Edit</a>
                                    <form action="{{ route('events.destroy', $event) }}" method="POST" novalidate onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-danger small">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
