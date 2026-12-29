@extends('layouts.app')

@section('title', 'Edit event')

@section('content')
    <div class="page-header">
        <h1>Edit event</h1>
    </div>

    <form action="{{ route('events.update', $event) }}" method="POST" class="card narrow" novalidate>
        @csrf
        @method('PUT')

        @include('events._form')

        <p>
            <button type="submit" class="button">Save changes</button>
            <a href="{{ route('events.index') }}">Cancel</a>
        </p>
    </form>
@endsection
