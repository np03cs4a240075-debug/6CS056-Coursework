@extends('layouts.campus')

@section('title', 'Manage Events')

@section('content')
<div class="actions" style="justify-content:space-between">
    <div>
        <h1>My Events</h1>
        <p class="subtitle">Create and manage your campus events.</p>
    </div>
    <a class="btn" href="{{ route('organizer.events.create') }}">+ Create Event</a>
</div>

<div class="panel">
<table>
    <thead>
        <tr>
            <th>Event</th>
            <th>Venue</th>
            <th>Date</th>
            <th>Registrations</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($events as $event)
        <tr>
            <td><strong>{{ $event->title }}</strong><br><span class="muted">{{ $event->category }}</span></td>
            <td>{{ $event->venue }}</td>
            <td>{{ $event->start_time->format('d M Y') }}</td>
            <td>{{ $event->registered_count }} / {{ $event->capacity }}</td>
            <td>{{ ucfirst($event->status) }}</td>
            <td>
                <div class="actions">
                    <a class="btn btn-light" href="{{ route('organizer.events.edit', $event) }}">Edit</a>
                    <form method="POST" action="{{ route('organizer.events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">You have not created any events yet.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="pagination">{{ $events->links() }}</div>
</div>
@endsection