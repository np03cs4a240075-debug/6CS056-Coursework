
@extends('layouts.campus')

@section('title', 'Admin Dashboard')

@section('content')

<style>
    .admin-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .admin-heading h1 {
        font-size: 29px;
        font-weight: 800;
        letter-spacing: -0.7px;
    }

    .admin-tag {
        background: #dbeafe;
        color: #1e40af;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .admin-stat {
        background: white;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.035);
        transition: transform .2s, box-shadow .2s;
    }

    .admin-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
    }

    .admin-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .admin-stat-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }

    .admin-stat-icon svg {
        width: 21px;
        height: 21px;
    }

    .icon-blue { background: #dbeafe; color: #2563eb; }
    .icon-purple { background: #ede9fe; color: #7c3aed; }
    .icon-green { background: #dcfce7; color: #16a34a; }
    .icon-orange { background: #ffedd5; color: #ea580c; }

    .admin-stat-value {
        display: block;
        font-size: 32px;
        font-weight: 800;
        color: #172554;
        line-height: 1.2;
    }

    .admin-stat-description {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 7px;
    }

    .admin-panel {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        margin-bottom: 24px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.035);
    }

    .admin-panel-header {
        padding: 21px 23px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    .admin-panel-header h2 {
        font-size: 17px;
        font-weight: 750;
        color: #172554;
        margin: 0;
    }

    .admin-panel-subtitle {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 5px;
    }

    .admin-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 570px;
    }

    .admin-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .6px;
        font-weight: 700;
        padding: 14px 22px;
        white-space: nowrap;
    }

    .admin-table td {
        padding: 16px 22px;
        color: #334155;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
    }

    .admin-table tbody tr:hover {
        background: #f8fafc;
    }

    .admin-table tbody tr:last-child td {
        border-bottom: none;
    }

    .admin-event-name {
        font-weight: 700;
        color: #172554;
    }

    .admin-user-name {
        font-weight: 700;
        color: #172554;
    }

    .admin-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-published {
        background: #dcfce7;
        color: #15803d;
    }

    .status-draft {
        background: #fef3c7;
        color: #b45309;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }

    .role-student {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .role-organizer {
        background: #ede9fe;
        color: #6d28d9;
    }

    .role-admin {
        background: #ffedd5;
        color: #c2410c;
    }

    .admin-empty {
        text-align: center;
        padding: 35px 15px !important;
        color: #94a3b8 !important;
    }

    .admin-empty svg {
        width: 35px;
        height: 35px;
        margin: 0 auto 10px;
        color: #cbd5e1;
    }

    .admin-email {
        color: #64748b;
        font-size: 12px;
    }

    @media(max-width: 850px) {
        .admin-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 500px) {
        .admin-stats {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .admin-heading h1 {
            font-size: 24px;
        }

        .admin-stat {
            padding: 18px;
        }

        .admin-panel-header {
            padding: 17px;
        }
    }
</style>

<div class="admin-heading">
    <div>
        <h1>Admin Dashboard</h1>
        <p class="subtitle">
            Welcome back! Here's what's happening across your campus.
        </p>
    </div>

    <span class="admin-tag">SYSTEM ADMINISTRATOR</span>
</div>

{{-- Statistics --}}
<div class="admin-stats">

    <div class="admin-stat">
        <div class="admin-stat-top">
            <span class="admin-stat-label">Total Students</span>
            <span class="admin-stat-icon icon-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </span>
        </div>
        <strong class="admin-stat-value">{{ $stats['students'] }}</strong>
        <p class="admin-stat-description">Registered student accounts</p>
    </div>

    <div class="admin-stat">
        <div class="admin-stat-top">
            <span class="admin-stat-label">Total Organizers</span>
            <span class="admin-stat-icon icon-purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 15l-2 5 2-1 2 1-2-5z"/>
                    <circle cx="12" cy="8" r="6"/>
                    <path d="m9.5 8 1.5 1.5L15 6"/>
                </svg>
            </span>
        </div>
        <strong class="admin-stat-value">{{ $stats['organizers'] }}</strong>
        <p class="admin-stat-description">Campus event organizers</p>
    </div>

    <div class="admin-stat">
        <div class="admin-stat-top">
            <span class="admin-stat-label">Total Events</span>
            <span class="admin-stat-icon icon-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
            </span>
        </div>
        <strong class="admin-stat-value">{{ $stats['events'] }}</strong>
        <p class="admin-stat-description">Events across the platform</p>
    </div>

    <div class="admin-stat">
        <div class="admin-stat-top">
            <span class="admin-stat-label">Total Clubs</span>
            <span class="admin-stat-icon icon-orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 8v6M17 11h6"/>
                </svg>
            </span>
        </div>
        <strong class="admin-stat-value">{{ $stats['clubs'] }}</strong>
        <p class="admin-stat-description">Available campus clubs</p>
    </div>

</div>

{{-- Recent Events --}}
<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <h2>Recent Events</h2>
            <p class="admin-panel-subtitle">Latest events created on the platform</p>
        </div>
        <span class="admin-tag">EVENTS</span>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Organizer</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentEvents as $event)
                    <tr>
                        <td>
                            <span class="admin-event-name">
                                {{ $event->title }}
                            </span>
                        </td>

                        <td>
                            {{ $event->organizer->name ?? 'Unknown' }}
                        </td>

                        <td>
                            {{ $event->start_time->format('d M Y') }}
                        </td>

                        <td>
                            <span class="admin-status
                                @if($event->status === 'published') status-published
                                @elseif($event->status === 'draft') status-draft
                                @else status-cancelled
                                @endif">
                                {{ $event->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="admin-empty">
                            No events created yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Recent Users --}}
<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <h2>Recent Users</h2>
            <p class="admin-panel-subtitle">Recently registered platform users</p>
        </div>
        <span class="admin-tag">USERS</span>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User Name</th>
                    <th>Email Address</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentUsers as $user)
                    <tr>
                        <td>
                            <span class="admin-user-name">
                                {{ $user->name }}
                            </span>
                        </td>

                        <td>
                            <span class="admin-email">
                                {{ $user->email }}
                            </span>
                        </td>

                        <td>
                            <span class="admin-status
                                @if($user->role === 'student') role-student
                                @elseif($user->role === 'organizer') role-organizer
                                @else role-admin
                                @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="admin-empty">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
