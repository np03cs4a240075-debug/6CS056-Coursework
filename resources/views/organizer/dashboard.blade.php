```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer Dashboard | Smart Campus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #F1F5F9;
            font-family: 'Instrument Sans', Arial, sans-serif;
            color: #172033;
        }
        .navbar {
            min-height: 64px;
            padding: 12px 32px;
            background: #172554;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 12px rgba(15,23,42,.12);
        }
        .brand { display:flex; align-items:center; gap:12px; font-size:18px; font-weight:700; }
        .brand-logo {
            width:40px; height:40px; flex:0 0 40px;
            display:flex; align-items:center; justify-content:center;
            border-radius:11px; background:#3B82F6; font-weight:800;
        }
        .navbar-right { display:flex; align-items:center; gap:20px; }
        .user-name { color:#DBEAFE; font-size:14px; }
        .logout-btn {
            border:0; border-radius:9px; padding:10px 19px;
            background:#3B82F6; color:white; font-size:13px;
            font-weight:600; cursor:pointer;
        }
        .logout-btn:hover { background:#2563EB; }
        .container { max-width:1280px; width:100%; margin:auto; padding:38px 28px; }
        .welcome { margin-bottom:30px; }
        .portal-label {
            color:#3B82F6; font-size:12px; font-weight:700;
            letter-spacing:1.2px; margin-bottom:9px;
        }
        .welcome h1 { color:#172554; font-size:30px; font-weight:800; margin:0; }
        .welcome p:last-child { color:#64748B; font-size:14px; margin-top:9px; line-height:1.6; }
        .stats-grid {
            display:grid; grid-template-columns:repeat(3,minmax(0,1fr));
            gap:22px; margin-bottom:30px;
        }
        .stat-card {
            background:white; border:1px solid #E2E8F0;
            border-radius:16px; padding:24px;
            box-shadow:0 2px 7px rgba(15,23,42,.04); transition:.2s;
        }
        .stat-card:hover { transform:translateY(-3px); box-shadow:0 7px 18px rgba(15,23,42,.08); }
        .stat-icon {
            width:48px; height:48px; min-width:48px;
            display:flex; align-items:center; justify-content:center;
            border-radius:13px; margin-bottom:18px;
        }
        .stat-icon svg { width:24px; height:24px; }
        .blue { background:#DBEAFE; color:#1E40AF; }
        .purple { background:#EDE9FE; color:#6D28D9; }
        .green { background:#DCFCE7; color:#15803D; }
        .stat-label { color:#64748B; font-size:14px; margin:0; }
        .stat-number { color:#172554; font-size:32px; font-weight:800; margin:7px 0; }
        .stat-description { color:#94A3B8; font-size:12px; margin:0; }
        .main-grid {
            display:grid; grid-template-columns:minmax(0,2fr) minmax(280px,1fr);
            gap:22px; align-items:start;
        }
        .content-card {
            min-width:0; background:white; border:1px solid #E2E8F0;
            border-radius:16px; padding:25px;
            box-shadow:0 2px 7px rgba(15,23,42,.04);
        }
        .section-header { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:22px; }
        .section-title,.actions-title { color:#172554; font-size:19px; font-weight:750; margin:0; }
        .section-description { color:#64748B; font-size:13px; margin-top:6px; }
        .event-badge { background:#DBEAFE; color:#1E40AF; padding:6px 13px; border-radius:20px; font-size:11px; font-weight:700; }
        .event-item { padding:17px 0; border-bottom:1px solid #E2E8F0; }
        .event-item:last-child { border-bottom:0; }
        .event-title { color:#172554; font-size:15px; font-weight:700; margin:0 0 8px; }
        .event-meta { color:#64748B; font-size:12px; line-height:1.8; margin:0; }
        .event-status { display:inline-block; padding:5px 10px; border-radius:20px; background:#DCFCE7; color:#15803D; font-size:11px; font-weight:700; margin-top:8px; }
        .empty-events { background:#F8FAFC; border:1px dashed #CBD5E1; border-radius:13px; padding:42px 20px; text-align:center; }
        .empty-icon { width:58px; height:58px; margin:0 auto 16px; display:flex; align-items:center; justify-content:center; border-radius:50%; background:#DBEAFE; color:#1E40AF; }
        .empty-icon svg { width:28px; height:28px; }
        .empty-title { color:#1E293B; font-size:15px; font-weight:700; margin:0; }
        .empty-description { color:#64748B; font-size:13px; margin-top:8px; line-height:1.6; }
        .actions-list { display:flex; flex-direction:column; gap:12px; margin-top:20px; }
        .action-link {
            display:flex; align-items:center; justify-content:space-between;
            gap:10px; padding:16px; background:#F8FAFC;
            border:1px solid #E2E8F0; border-radius:11px;
            color:#334155; text-decoration:none; font-size:13px; font-weight:650; transition:.2s;
        }
        .action-link:hover { background:#EFF6FF; border-color:#BFDBFE; color:#1D4ED8; }
        .arrow { color:#3B82F6; font-size:20px; }
        .create-event-btn {
            display:inline-flex; align-items:center; justify-content:center; gap:8px;
            padding:11px 16px; background:#172554; color:white;
            border-radius:9px; text-decoration:none; font-size:13px; font-weight:650;
        }
        .create-event-btn:hover { background:#1E40AF; }
        .create-event-btn svg { width:17px; height:17px; }
        .footer { text-align:center; color:#94A3B8; font-size:12px; padding:32px 10px 12px; }
        .alert { padding:13px 16px; border-radius:10px; margin-bottom:18px; font-size:13px; }
        .alert-success { background:#DCFCE7; color:#166534; }
        .alert-error { background:#FEE2E2; color:#991B1B; }
        @media(max-width:900px) { .main-grid { grid-template-columns:1fr; } }
        @media(max-width:650px) {
            .navbar { padding:12px 16px; }
            .brand { font-size:15px; }
            .user-name { display:none; }
            .container { padding:25px 16px; }
            .welcome h1 { font-size:24px; }
            .stats-grid { grid-template-columns:1fr; gap:14px; }
            .content-card { padding:20px; }
            .section-header { align-items:flex-start; }
            .create-event-btn { padding:9px 11px; font-size:12px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="brand">
        <div class="brand-logo">SC</div>
        <span>Smart Campus</span>
    </div>
    <div class="navbar-right">
        <span class="user-name">{{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<main class="container">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <section class="welcome">
        <p class="portal-label">EVENT ORGANIZER PORTAL</p>
        <h1>Welcome back, {{ Auth::user()->name }}!</h1>
        <p>Create events, manage registrations and bring your campus community together.</p>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>
                </svg>
            </div>
            <p class="stat-label">Total Events</p>
            <h2 class="stat-number">{{ $stats['total_events'] }}</h2>
            <p class="stat-description">Events created by you</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            </div>
            <p class="stat-label">Upcoming Events</p>
            <h2 class="stat-number">{{ $stats['upcoming_events'] }}</h2>
            <p class="stat-description">Events scheduled ahead</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M20 8v6M23 11h-6"/>
                </svg>
            </div>
            <p class="stat-label">Total Registrations</p>
            <h2 class="stat-number">{{ $stats['total_registrations'] }}</h2>
            <p class="stat-description">Students registered in your events</p>
        </div>
    </section>

    <section class="main-grid">
        <div class="content-card">
            <div class="section-header">
                <div>
                    <h2 class="section-title">My Events</h2>
                    <p class="section-description">View and manage the events you have created.</p>
                </div>
                <a href="{{ route('organizer.events.create') }}" class="create-event-btn">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Create Event
                </a>
            </div>

            @forelse($upcomingEvents as $event)
                <div class="event-item">
                    <h3 class="event-title">{{ $event->title }}</h3>
                    <p class="event-meta">
                        {{ $event->venue }}<br>
                        {{ $event->start_time->format('d M Y, h:i A') }}<br>
                        {{ $event->registered_count }} / {{ $event->capacity }} registrations
                    </p>
                    <span class="event-status">{{ ucfirst($event->status) }}</span>
                    <div style="margin-top:12px">
                        <a href="{{ route('organizer.events.edit', $event) }}" class="create-event-btn">Edit Event</a>
                    </div>
                </div>
            @empty
                <div class="empty-events">
                    <div class="empty-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>
                    <h3 class="empty-title">No events created yet</h3>
                    <p class="empty-description">Start by creating your first campus event.</p>
                </div>
            @endforelse
        </div>

        <div class="content-card">
            <h2 class="actions-title">Quick Actions</h2>
            <div class="actions-list">
                <a href="{{ route('organizer.events.create') }}" class="action-link">
                    <span>Create New Event</span><span class="arrow">+</span>
                </a>
                <a href="{{ route('organizer.events.index') }}" class="action-link">
                    <span>Manage My Events</span><span class="arrow">→</span>
                </a>
                <a href="{{ route('organizer.events.index') }}" class="action-link">
                    <span>View My Events</span><span class="arrow">→</span>
                </a>
                <a href="{{ route('organizer.events.index') }}" class="action-link">
                    <span>Manage Registrations</span><span class="arrow">→</span>
                </a>
            </div>
        </div>
    </section>

    <footer class="footer">
        © {{ date('Y') }} Smart Campus. All rights reserved.
    </footer>
</main>
</body>
</html>
