@extends('layouts.campus')

@section('title', 'Explore Events')

@section('content')
<h1>Explore Campus Events</h1>
<p class="subtitle">Discover upcoming events and reserve your place.</p>

<div class="panel">
    <form method="GET" action="{{ route('student.events.index') }}" class="grid">
        <div>
            <label>Search events</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, venue or category">
        </div>
        <div>
            <label>Category</label>
            <select name="category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') == $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div style="align-self:end;margin-bottom:15px">
            <button class="btn">Search Events</button>
            <a class="btn btn-light" href="{{ route('student.events.index') }}">Clear</a>
        </div>
    </form>
</div>

<div class="grid">
    @forelse($events as $event)
        <div class="panel">
            <div class="card-title">{{ $event->title }}</div>
            <p class="muted">{{ $event->category ?? 'General' }} · {{ $event->venue }}</p>
            <p>{{ \Illuminate\Support\Str::limit($event->description, 120) }}</p>
            <p><strong>Date:</strong> {{ $event->start_time->format('d M Y, h:i A') }}</p>
            <p><strong>Organizer:</strong> {{ $event->organizer->name }}</p>
            <p><strong>Seats:</strong> {{ max(0, $event->capacity - $event->registered_count) }} available / {{ $event->capacity }}</p>

            @php
                $myRegistration = $event->registrations->firstWhere('student_id', auth()->id());
            @endphp

            @if($myRegistration && $myRegistration->status === 'registered')
                <form method="POST" action="{{ route('student.events.cancel', $event) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Cancel Registration</button>
                </form>
                <p class="muted">You are registered.</p>
            @elseif($event->registered_count < $event->capacity)
                <form method="POST" action="{{ route('student.events.register', $event) }}">
                    @csrf
                    <button class="btn">Register Now</button>
                </form>
            @else
                <button class="btn btn-light" disabled>Event Full</button>
            @endif
        </div>
    @empty
        <div class="panel">No upcoming events found. Try another search or check again later.</div>
    @endforelse
</div>

<div class="pagination">{{ $events->links() }}</div>
@endsection