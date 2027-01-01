@extends('layouts.campus')

@section('title', 'Manage Users')

@section('content')
<h1>Manage Users</h1>
<p class="subtitle">View users and manage their platform roles.</p>

<div class="panel">
<table>
    <thead><tr><th>Name</th><th>Email</th><th>Current Role</th><th>Update Role</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ ucfirst($user->role) }}</td>
            <td>
                @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.role', $user) }}">
                        @csrf
                        @method('PATCH')
                        <select name="role">
                            @foreach(['student', 'organizer', 'admin'] as $role)
                                <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                        <button class="btn">Update</button>
                    </form>
                @else
                    <span class="muted">Current account</span>
                @endif
            </td>
            <td>
                @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.delete', $user) }}" onsubmit="return confirm('Delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                @else
                    —
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No users found.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="pagination">{{ $users->links() }}</div>
</div>
@endsection