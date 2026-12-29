@extends('layouts.app')

@section('title', 'Events')

@section('content')
    <h1>Events</h1>

    <p><a class="button" href="{{ route('events.create') }}">New event</a></p>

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
        <button type="submit" class="button">Filter</button>
    </form>

    @if ($events->isEmpty())
        <p>No events yet.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Seats</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td>{{ $event->title }}</td>
                            <td><span class="label">{{ $event->category->name }}</span></td>
                            <td>{{ $event->event_date->format('d M Y') }}</td>
                            <td>{{ $event->location }}</td>
                            <td>{{ $event->seats }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('events.show', $event) }}">View</a>
                                    <a href="{{ route('events.edit', $event) }}">Edit</a>
                                    <form action="{{ route('events.destroy', $event) }}" method="POST" novalidate onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-danger">Delete</button>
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
