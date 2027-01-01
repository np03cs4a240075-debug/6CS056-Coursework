@extends('layouts.campus')

@section('title', 'Manage Clubs')

@section('content')
<h1>Manage Clubs</h1>
<p class="subtitle">Create and manage campus clubs.</p>

<div class="panel">
    <h2>Create New Club</h2>
    <form method="POST" action="{{ route('admin.clubs.store') }}">
        @csrf
        <label>Club Name</label>
        <input name="name" value="{{ old('name') }}" required>

        <label>Category</label>
        <input name="category" value="{{ old('category') }}" placeholder="Technology, Sports, Arts">

        <label>Description</label>
        <textarea name="description" rows="3">{{ old('description') }}</textarea>

        <button class="btn">Create Club</button>
    </form>
</div>

<div class="panel">
    <h2>All Clubs</h2>
    <table>
        <thead><tr><th>Club</th><th>Category</th><th>Members</th><th>Action</th></tr></thead>
        <tbody>
        @forelse($clubs as $club)
            <tr>
                <td>{{ $club->name }}</td>
                <td>{{ $club->category ?? 'General' }}</td>
                <td>{{ $club->members_count }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.clubs.delete', $club) }}" onsubmit="return confirm('Delete this club?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No clubs created yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $clubs->links() }}</div>
</div>
@endsection