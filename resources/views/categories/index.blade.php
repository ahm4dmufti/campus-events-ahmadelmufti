@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <h1>Categories</h1>

    <p><a class="button" href="{{ route('categories.create') }}">New category</a></p>

    @if ($categories->isEmpty())
        <p>No categories yet.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Events</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td><span class="label">{{ $category->name }}</span></td>
                            <td>{{ $category->events_count }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('categories.edit', $category) }}">Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" novalidate onsubmit="return confirm('Are you sure?')">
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
