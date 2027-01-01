@extends('layouts.campus')

@section('title', 'Campus Clubs')

@section('content')
<h1>Campus Clubs</h1>
<p class="subtitle">Explore communities and become a club member.</p>

<div class="grid">
    @forelse($clubs as $club)
        <div class="panel">
            <div class="card-title">{{ $club->name }}</div>
            <p class="muted">{{ $club->category ?? 'General Club' }}</p>
            <p>{{ $club->description ?? 'No description available.' }}</p>
            <p><strong>Members:</strong> {{ $club->members_count }}</p>

            @if(auth()->user()->clubs()->where('clubs.id', $club->id)->exists())
                <form method="POST" action="{{ route('student.clubs.leave', $club) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Leave Club</button>
                </form>
            @else
                <form method="POST" action="{{ route('student.clubs.join', $club) }}">
                    @csrf
                    <button class="btn">Join Club</button>
                </form>
            @endif
        </div>
    @empty
        <div class="panel">No clubs have been added yet.</div>
    @endforelse
</div>

<div class="pagination">{{ $clubs->links() }}</div>
@endsection