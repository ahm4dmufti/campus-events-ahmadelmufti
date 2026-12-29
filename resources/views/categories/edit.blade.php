@extends('layouts.app')

@section('title', 'Rename category')

@section('content')
    <h1>Rename category</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        @include('categories._form')

        <p>
            <button type="submit" class="button">Save changes</button>
            <a href="{{ route('categories.index') }}">Cancel</a>
        </p>
    </form>
@endsection
