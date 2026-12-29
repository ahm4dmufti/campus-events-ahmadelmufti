@extends('layouts.app')

@section('title', 'New category')

@section('content')
    <div class="page-header">
        <h1>New category</h1>
    </div>

    <form action="{{ route('categories.store') }}" method="POST" class="card narrow" novalidate>
        @csrf

        @include('categories._form')

        <p>
            <button type="submit" class="button">Save</button>
            <a href="{{ route('categories.index') }}">Cancel</a>
        </p>
    </form>
@endsection
