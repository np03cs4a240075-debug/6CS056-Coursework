@extends('layouts.campus')

@section('title', 'Manage Events')

@section('content')
<h1>Manage All Events</h1>
<p class="subtitle">Review events created by campus organizers.</p>

<div class="panel">
<table>
    <thead><tr><th>Event</th><th>Organizer</th><th>Venue</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($events as $event)
        <tr>
            <td>{{ $event->title }}</td>
            <td>{{ $event->organizer->name }}</td>
            <td>{{ $event->venue }}</td>
            <td>{{ $event->start_time->format('d M Y') }}</td>
            <td>{{ ucfirst($event->status) }}</td>
            <td>
                <form method="POST" action="{{ route('admin.events.delete', $event) }}" onsubmit="return confirm('Delete this event?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">No events found.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="pagination">{{ $events->links() }}</div>
</div>
@endsection