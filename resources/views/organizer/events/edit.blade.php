@extends('layouts.campus')

@section('title', 'Edit Event')

@section('content')
<h1>Edit Event</h1>
<p class="subtitle">Update your event information.</p>

<div class="panel">
<form method="POST" action="{{ route('organizer.events.update', $event) }}">
    @csrf
    @method('PUT')

    <label>Event Title</label>
    <input name="title" value="{{ old('title', $event->title) }}" required>

    <label>Description</label>
    <textarea name="description" rows="4" required>{{ old('description', $event->description) }}</textarea>

    <div class="grid">
        <div>
            <label>Category</label>
            <input name="category" value="{{ old('category', $event->category) }}">
        </div>
        <div>
            <label>Venue</label>
            <input name="venue" value="{{ old('venue', $event->venue) }}" required>
        </div>
        <div>
            <label>Start Date & Time</label>
            <input type="datetime-local" name="start_time" value="{{ old('start_time', $event->start_time->format('Y-m-d\TH:i')) }}" required>
        </div>
        <div>
            <label>End Date & Time</label>
            <input type="datetime-local" name="end_time" value="{{ old('end_time', $event->end_time->format('Y-m-d\TH:i')) }}" required>
        </div>
        <div>
            <label>Maximum Participants</label>
            <input type="number" name="capacity" min="1" value="{{ old('capacity', $event->capacity) }}" required>
        </div>
        <div>
            <label>Latitude</label>
            <input type="number" step="any" name="latitude" value="{{ old('latitude', $event->latitude) }}">
        </div>
        <div>
            <label>Longitude</label>
            <input type="number" step="any" name="longitude" value="{{ old('longitude', $event->longitude) }}">
        </div>
    </div>

    <button class="btn">Save Changes</button>
    <a class="btn btn-light" href="{{ route('organizer.events.index') }}">Cancel</a>
</form>
</div>
@endsection