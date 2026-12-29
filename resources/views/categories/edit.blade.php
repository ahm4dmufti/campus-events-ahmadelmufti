@extends('layouts.app')

@section('title', 'Rename category')

@section('content')
    <div class="page-header">
        <h1>Rename category</h1>
    </div>

    <form action="{{ route('categories.update', $category) }}" method="POST" class="card narrow" novalidate>
        @csrf
        @method('PUT')

        @include('categories._form')

        <p>
            <button type="submit" class="button">Save changes</button>
            <a href="{{ route('categories.index') }}">Cancel</a>
        </p>
    </form>
@endsection
