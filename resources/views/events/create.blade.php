@extends('layouts.app')

@section('title', 'New event')

@section('content')
    <div class="page-header">
        <h1>New event</h1>
    </div>

    <form action="{{ route('events.store') }}" method="POST" class="card narrow" novalidate>
        @csrf

        @include('events._form')

        <p>
            <button type="submit" class="button">Save</button>
            <a href="{{ route('events.index') }}">Cancel</a>
        </p>
    </form>
@endsection
