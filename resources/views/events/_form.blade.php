{{-- The fields shared by the create and edit pages. --}}

<label for="title">Title</label>
<input type="text" id="title" name="title" value="{{ old('title', $event->title) }}">
@error('title')
    <p class="error">{{ $message }}</p>
@enderror

<label for="description">Description (optional)</label>
<textarea id="description" name="description" rows="4">{{ old('description', $event->description) }}</textarea>
@error('description')
    <p class="error">{{ $message }}</p>
@enderror

<label for="location">Location</label>
<input type="text" id="location" name="location" value="{{ old('location', $event->location) }}">
@error('location')
    <p class="error">{{ $message }}</p>
@enderror

<label for="event_date">Date</label>
<input type="date" id="event_date" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}">
@error('event_date')
    <p class="error">{{ $message }}</p>
@enderror

<label for="seats">Seats</label>
<input type="number" id="seats" name="seats" value="{{ old('seats', $event->seats) }}">
@error('seats')
    <p class="error">{{ $message }}</p>
@enderror

<label for="category_id">Category</label>
<select id="category_id" name="category_id">
    <option value="">Choose a category</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $event->category_id) == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>
@error('category_id')
    <p class="error">{{ $message }}</p>
@enderror
