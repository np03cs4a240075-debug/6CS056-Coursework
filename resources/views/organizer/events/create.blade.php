@extends('layouts.campus')

@section('title', 'Create Event')

@section('content')
<h1>Create New Event</h1>
<p class="subtitle">Add an event for students to discover and join.</p>

<div class="panel">
<form method="POST" action="{{ route('organizer.events.store') }}">
    @csrf

    <label>Event Title</label>
    <input name="title" value="{{ old('title') }}" required>

    <label>Description</label>
    <textarea name="description" rows="4" required>{{ old('description') }}</textarea>

    <div class="grid">
        <div>
            <label>Category</label>
            <input name="category" value="{{ old('category') }}" placeholder="Workshop, Sports, Seminar">
        </div>
        <div>
            <label>Venue</label>
            <input name="venue" value="{{ old('venue') }}" required>
        </div>
        <div>
            <label>Start Date & Time</label>
            <input type="datetime-local" name="start_time" value="{{ old('start_time') }}" required>
        </div>
        <div>
            <label>End Date & Time</label>
            <input type="datetime-local" name="end_time" value="{{ old('end_time') }}" required>
        </div>
        <div>
            <label>Maximum Participants</label>
            <input type="number" name="capacity" min="1" value="{{ old('capacity', 50) }}" required>
        </div>
        <div>
            <label>Latitude (optional)</label>
            <input type="number" step="any" name="latitude" value="{{ old('latitude') }}">
        </div>
        <div>
            <label>Longitude (optional)</label>
            <input type="number" step="any" name="longitude" value="{{ old('longitude') }}">
        </div>
    </div>

    <button class="btn">Publish Event</button>
    <a class="btn btn-light" href="{{ route('organizer.events.index') }}">Cancel</a>
</form>
</div>
@endsection