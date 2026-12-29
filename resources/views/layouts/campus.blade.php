<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart Campus') | Smart Campus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body { margin:0; background:#f1f5f9; color:#172033; font-family:Arial,sans-serif; }
        .topbar { background:#172554; color:white; padding:17px 5%; display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; }
        .brand { font-size:20px; font-weight:800; }
        .nav { display:flex; align-items:center; gap:18px; flex-wrap:wrap; }
        .nav a { color:#e2e8f0; text-decoration:none; font-size:14px; }
        .nav a:hover { color:white; }
        .logout { background:#3b82f6; color:white; border:0; padding:9px 14px; border-radius:8px; cursor:pointer; }
        .container { max-width:1150px; margin:32px auto; padding:0 20px; }
        h1 { font-size:28px; margin:0 0 8px; color:#172554; }
        .subtitle { color:#64748b; margin:0 0 25px; }
        .panel { background:white; border:1px solid #e2e8f0; border-radius:14px; padding:22px; margin-bottom:20px; }
        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; }
        .stat { background:white; border:1px solid #e2e8f0; border-radius:14px; padding:22px; }
        .stat strong { display:block; font-size:28px; color:#172554; margin-top:10px; }
        .btn { display:inline-block; border:0; border-radius:8px; padding:10px 15px; background:#1e3a8a; color:white; text-decoration:none; cursor:pointer; font-size:14px; }
        .btn:hover { background:#172554; }
        .btn-danger { background:#dc2626; }
        .btn-light { background:#e2e8f0; color:#172554; }
        input, textarea, select { width:100%; padding:11px 12px; border:1px solid #cbd5e1; border-radius:8px; margin:7px 0 15px; font:inherit; }
        label { font-weight:600; font-size:14px; }
        table { width:100%; border-collapse:collapse; }
        th,td { padding:13px 10px; border-bottom:1px solid #e2e8f0; text-align:left; font-size:14px; vertical-align:middle; }
        th { color:#475569; background:#f8fafc; }
        .muted { color:#64748b; font-size:13px; }
        .alert { padding:13px 16px; border-radius:9px; margin-bottom:18px; background:#dcfce7; color:#166534; }
        .error { background:#fee2e2; color:#991b1b; }
        .actions { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
        .actions form { display:inline; }
        .card-title { font-weight:700; font-size:17px; color:#172554; }
        .pagination { margin-top:20px; }
        footer { text-align:center; padding:25px; color:#64748b; font-size:13px; }
        @media(max-width:650px) {
            .container { margin:22px auto; padding:0 13px; }
            .topbar { padding:15px; }
            .nav { gap:11px; }
            h1 { font-size:23px; }
            .panel { padding:15px; overflow-x:auto; }
            table { min-width:620px; }
        }
    </style>
</head>
<body>
<header class="topbar">
    <div class="brand">SC <span style="font-weight:400">Smart Campus</span></div>
    <nav class="nav">
        @auth
            @if(auth()->user()->role === 'student')
                <a href="{{ route('student.dashboard') }}">Dashboard</a>
                <a href="{{ route('student.events.index') }}">Events</a>
                <a href="{{ route('student.clubs.index') }}">Clubs</a>
            @elseif(auth()->user()->role === 'organizer')
                <a href="{{ route('organizer.dashboard') }}">Dashboard</a>
                <a href="{{ route('organizer.events.index') }}">My Events</a>
                <a href="{{ route('organizer.events.create') }}">Create Event</a>
            @elseif(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.users.index') }}">Users</a>
                <a href="{{ route('admin.clubs.index') }}">Clubs</a>
                <a href="{{ route('admin.events.index') }}">Events</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout" type="submit">Logout</button>
            </form>
        @endauth
    </nav>
</header>

<main class="container">
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert error">
            <strong>Please correct these errors:</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>
<footer>© {{ date('Y') }} Smart Campus Event & Club Management System</footer>
</body>
</html>