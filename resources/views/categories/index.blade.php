@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <div class="page-header">
        <h1>Categories</h1>
        <a class="button" href="{{ route('categories.create') }}">New category</a>
    </div>

    @if ($categories->isEmpty())
        <p class="card">No categories yet.</p>
    @else
        <div class="card table-wrap">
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
                            <td data-label="Events">{{ $category->events_count }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button button-light small" href="{{ route('categories.edit', $category) }}">Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" novalidate onsubmit="return confirm('Are you sure?')">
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
