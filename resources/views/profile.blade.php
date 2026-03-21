<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSU Events Hub - Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #1a1a2e; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 0; margin: 0; }
        .app { background: #1a1a2e; border-radius: 0; width: 100vw; height: 100vh; display: flex; overflow: hidden; box-shadow: none; }
        .sidebar { width: 220px; background: #16162a; padding: 28px 18px; display: flex; flex-direction: column; flex-shrink: 0; }
        .logo { display: flex; align-items: center; gap: 10px; margin-bottom: 34px; }
        .logo-icon { width: 36px; height: 36px; background: #4ade80; border-radius: 9px; display: flex; align-items: center; justify-content: center; }
        .logo-icon svg { width: 20px; height: 20px; }
        .logo-name { color: #fff; font-size: 17px; font-weight: 700; line-height: 1; }
        .logo-sub { color: #777; font-size: 11px; margin-top: 2px; }
        .nav { display: flex; flex-direction: column; gap: 3px; }
        .nav a, .nav-bottom a { display: flex; align-items: center; gap: 10px; padding: 10px 13px; border-radius: 10px; color: #999; font-size: 13px; font-weight: 500; text-decoration: none; transition: all 0.18s; }
        .nav a:hover, .nav-bottom a:hover { background: #252540; color: #ddd; }
        .nav a.active { background: #4ade80; color: #111; font-weight: 600; }
        .nav a svg, .nav-bottom a svg { width: 15px; height: 15px; flex-shrink: 0; }
        .spacer { flex: 1; }
        .nav-bottom { display: flex; flex-direction: column; gap: 3px; }
        .main { flex: 1; padding: 26px 28px; display: flex; flex-direction: column; gap: 20px; overflow: auto; }
        .page-title { color: #fff; font-size: 22px; font-weight: 700; flex-shrink: 0; }
        .profile-grid { display: grid; grid-template-columns: 280px 1fr; gap: 20px; flex: 1; min-height: 0; }
        .profile-card { background: #252540; border-radius: 16px; padding: 28px; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 12px; }
        .avatar { width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg,#4ade80,#22c55e); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; color: #111; }
        .profile-name { color: #fff; font-size: 20px; font-weight: 700; }
        .profile-email { color: #666; font-size: 13px; }
        .profile-badge { background: #1a3a25; color: #4ade80; font-size: 11px; padding: 4px 14px; border-radius: 20px; display: inline-block; }
        .profile-since { color: #555; font-size: 12px; }
        .divider { width: 100%; height: 1px; background: #33334d; }
        .meta-row { display: flex; align-items: center; gap: 10px; width: 100%; text-align: left; }
        .meta-icon { width: 30px; height: 30px; background: #1e1e38; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
        .meta-label { color: #555; font-size: 11px; }
        .meta-val { color: #ccc; font-size: 13px; font-weight: 500; }
        .btn-logout { background: #3a1a1a; color: #f87171; border: none; padding: 10px 24px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; width: 100%; margin-top: auto; }
        .btn-logout:hover { background: #4a2222; }
        .right-col { display: flex; flex-direction: column; gap: 16px; overflow: auto; }
        .stats-row { display: grid; grid-template-columns: repeat(3,1fr); gap: 12px; flex-shrink: 0; }
        .stat-card { background: #252540; border-radius: 14px; padding: 18px; text-align: center; }
        .stat-num { font-size: 28px; font-weight: 700; margin-bottom: 4px; }
        .stat-label { color: #666; font-size: 12px; }
        .events-card { background: #252540; border-radius: 16px; padding: 20px; flex: 1; overflow: auto; }
        .events-card-title { color: #fff; font-size: 14px; font-weight: 600; margin-bottom: 14px; }
        .event-list { display: flex; flex-direction: column; gap: 8px; }
        .event-item { display: flex; align-items: center; gap: 12px; padding: 10px 14px; background: #1e1e38; border-radius: 10px; text-decoration: none; }
        .event-item:hover { background: #2a2a4a; }
        .event-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
        .event-dot.upcoming { background: #4ade80; }
        .event-dot.past { background: #555; }
        .event-name { color: #fff; font-size: 13px; font-weight: 500; flex: 1; }
        .event-date { color: #666; font-size: 11px; }
        .empty-state { color: #555; font-size: 13px; text-align: center; padding: 30px; }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon"><svg viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2.5"><path d="M12 2C8 2 5 6 5 10c0 6 7 12 7 12s7-6 7-12c0-4-3-8-7-8z"/><circle cx="12" cy="10" r="3"/></svg></div>
            <div><div class="logo-name">SNSU</div><div class="logo-sub">Events Hub</div></div>
        </div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}">
                <svg viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard
            </a>
            <a href="{{ route('events.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>Events
            </a>
            <a href="{{ route('calendar') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/></svg>Calendar
            </a>
            <a href="{{ route('profile') }}" class="active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>Profile
            </a>
            <a href="{{ route('events.past') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 8,14"/></svg>Past Events
            </a>
        </nav>
        <div class="spacer"></div>
        <div class="nav-bottom">
            <a href="{{ route('settings') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>Settings
            </a>
        </div>
    </aside>

    <main class="main">
        <div class="page-title">Profile</div>
        @php
            $user = auth()->user();
            $allEvents = $user->events()->get();
            $upcoming = $allEvents->filter(fn($e) => \Carbon\Carbon::parse($e->event_date)->isFuture())->count();
            $past = $allEvents->filter(fn($e) => \Carbon\Carbon::parse($e->event_date)->isPast())->count();
        @endphp
        <div class="profile-grid">
            <div class="profile-card">
                <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="profile-name">{{ $user->name }}</div>
                <div class="profile-email">{{ $user->email }}</div>
                <span class="profile-badge">Student</span>
                <div class="divider"></div>
                <div class="meta-row">
                    <div class="meta-icon">📅</div>
                    <div><div class="meta-label">Member since</div><div class="meta-val">{{ $user->created_at->format('M d, Y') }}</div></div>
                </div>
                <div class="meta-row">
                    <div class="meta-icon">✉️</div>
                    <div><div class="meta-label">Email</div><div class="meta-val">{{ $user->email }}</div></div>
                </div>
                <div class="divider"></div>
                <form method="POST" action="{{ route('logout') }}" style="width:100%">
                    @csrf
                    <button type="submit" class="btn-logout">🚪 Logout</button>
                </form>
            </div>
            <div class="right-col">
                <div class="stats-row">
                    <div class="stat-card"><div class="stat-num" style="color:#4ade80;">{{ $allEvents->count() }}</div><div class="stat-label">Events Joined</div></div>
                    <div class="stat-card"><div class="stat-num" style="color:#fbbf24;">{{ $upcoming }}</div><div class="stat-label">Upcoming</div></div>
                    <div class="stat-card"><div class="stat-num" style="color:#60a5fa;">{{ $past }}</div><div class="stat-label">Attended</div></div>
                </div>
                <div class="events-card">
                    <div class="events-card-title">📅 Enrolled Events</div>
                    <div class="event-list">
                        @forelse($allEvents->sortBy('event_date') as $event)
                        @php $isUpcoming = \Carbon\Carbon::parse($event->event_date)->isFuture(); @endphp
                        <a href="{{ route('events.show', $event) }}" class="event-item">
                            <span class="event-dot {{ $isUpcoming ? 'upcoming' : 'past' }}"></span>
                            <span class="event-name">{{ $event->title }}</span>
                            <span class="event-date">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</span>
                        </a>
                        @empty
                        <div class="empty-state">You haven't joined any events yet. <a href="{{ route('events.index') }}" style="color:#4ade80;">Browse events</a></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>