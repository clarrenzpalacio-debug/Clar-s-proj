<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSU Events Hub - Past Events</title>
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
        .main { flex: 1; padding: 26px 28px; display: flex; flex-direction: column; gap: 18px; overflow: auto; }
        .topbar { display: flex; align-items: center; justify-content: space-between; flex-shrink: 0; }
        .page-title { color: #fff; font-size: 22px; font-weight: 700; }
        .subtitle { color: #666; font-size: 13px; margin-top: 3px; }
        .stats-row { display: grid; grid-template-columns: repeat(3,1fr); gap: 12px; flex-shrink: 0; }
        .stat-card { background: #252540; border-radius: 12px; padding: 16px; text-align: center; }
        .stat-num { font-size: 26px; font-weight: 700; color: #666; }
        .stat-label { color: #555; font-size: 12px; margin-top: 3px; }
        .table-wrap { background: #252540; border-radius: 14px; overflow: hidden; flex: 1; overflow-y: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #1e1e38; position: sticky; top: 0; }
        th { color: #777; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 12px 16px; text-align: left; }
        td { padding: 13px 16px; border-bottom: 1px solid #1e1e38; color: #ccc; font-size: 13px; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #2a2a4a; }
        .event-title { color: #aaa; font-weight: 600; }
        .badge-gray { background: #2a2a3a; color: #666; font-size: 11px; padding: 3px 10px; border-radius: 20px; display: inline-block; }
        .attendee-wrap { display: flex; flex-direction: column; gap: 4px; min-width: 120px; }
        .attendee-label { font-size: 11px; color: #666; display: flex; justify-content: space-between; }
        .progress-bar { height: 5px; background: #1e1e38; border-radius: 10px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 10px; background: #555; }
        .btn-sm { padding: 5px 12px; border-radius: 7px; font-size: 11px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; }
        .btn-view { background: #252560; color: #818cf8; }
        .btn-view:hover { background: #303070; }
        .empty { text-align: center; padding: 60px 20px; color: #555; }
        .empty svg { width: 48px; height: 48px; margin-bottom: 16px; opacity: 0.3; display: block; margin: 0 auto 16px; }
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
            <a href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard</a>
            <a href="{{ route('events.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>Events</a>
            <a href="{{ route('calendar') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/></svg>Calendar</a>
            <a href="{{ route('profile') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>Profile</a>
            <a href="{{ route('events.past') }}" class="active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 8,14"/></svg>Past Events</a>
        </nav>
        <div class="spacer"></div>
        <div class="nav-bottom">
            <a href="{{ route('settings') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>Settings</a>
        </div>
    </aside>
    <main class="main">
        <div class="topbar">
            <div><div class="page-title">Past Events</div><div class="subtitle">Events that have already taken place</div></div>
        </div>
        <div class="stats-row">
            <div class="stat-card"><div class="stat-num">{{ $events->count() }}</div><div class="stat-label">Total Past Events</div></div>
            <div class="stat-card"><div class="stat-num">{{ $events->sum(fn($e) => $e->users()->count()) }}</div><div class="stat-label">Total Attendees</div></div>
            <div class="stat-card"><div class="stat-num">{{ $events->where('max_attendees', '!=', null)->count() }}</div><div class="stat-label">Had Capacity Limit</div></div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Title</th><th>Date</th><th>Location</th><th>Attendance</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                    @php $cnt = $event->users()->count(); $max = $event->max_attendees; $pct = $max ? min(100, round(($cnt / $max) * 100)) : 0; @endphp
                    <tr>
                        <td style="color:#555;">{{ $loop->iteration }}</td>
                        <td><div class="event-title">{{ $event->title }}</div></td>
                        <td><span class="badge-gray">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</span><div style="color:#555;font-size:11px;margin-top:3px;">{{ \Carbon\Carbon::parse($event->event_date)->diffForHumans() }}</div></td>
                        <td style="color:#777;">{{ $event->location }}</td>
                        <td>
                            @if($max)
                            <div class="attendee-wrap"><div class="attendee-label"><span>{{ $cnt }} attended</span><span>{{ $max }} max</span></div><div class="progress-bar"><div class="progress-fill" style="width:{{ $pct }}%"></div></div></div>
                            @else
                            <span style="color:#666;font-weight:600;">{{ $cnt }}</span><span style="color:#444;font-size:11px;"> attended</span>
                            @endif
                        </td>
                        <td><a href="{{ route('events.show', $event) }}" class="btn-sm btn-view">👁 View</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6"><div class="empty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 8,14"/></svg><p>No past events yet.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>