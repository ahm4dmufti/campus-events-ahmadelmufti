@extends('layouts.app')

@section('title', 'Edit event')

@section('content')
    <h1>Edit event</h1>

    <form action="{{ route('events.update', $event) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        @include('events._form')

        <p>
            <button type="submit" class="button">Save changes</button>
            <a href="{{ route('events.index') }}">Cancel</a>
        </p>
    </form>
@endsection
