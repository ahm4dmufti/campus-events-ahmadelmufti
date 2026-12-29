@extends('layouts.app')

@section('title', 'New event')

@section('content')
    <h1>New event</h1>

    <form action="{{ route('events.store') }}" method="POST" novalidate>
        @csrf

        @include('events._form')

        <p>
            <button type="submit" class="button">Save</button>
            <a href="{{ route('events.index') }}">Cancel</a>
        </p>
    </form>
@endsection
