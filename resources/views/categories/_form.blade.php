{{-- The field shared by the create and edit pages. --}}

<label for="name">Name</label>
<input type="text" id="name" name="name" value="{{ old('name', $category->name) }}">
@error('name')
    <p class="error">{{ $message }}</p>
@enderror
