@extends('layouts.app')

@section('title', 'New category')

@section('content')
    <h1>New category</h1>

    <form action="{{ route('categories.store') }}" method="POST" novalidate>
        @csrf

        @include('categories._form')

        <p>
            <button type="submit" class="button">Save</button>
            <a href="{{ route('categories.index') }}">Cancel</a>
        </p>
    </form>
@endsection
