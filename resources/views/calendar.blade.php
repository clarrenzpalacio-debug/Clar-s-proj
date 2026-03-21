<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSU Events Hub - Calendar</title>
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
        .cal-section { background: #252540; border-radius: 16px; padding: 24px; flex-shrink: 0; }
        .cal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .cal-month { color: #fff; font-size: 16px; font-weight: 700; }
        .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
        .cal-day-header { color: #555; font-size: 11px; text-align: center; padding: 6px 0; font-weight: 600; }
        .cal-day { min-height: 60px; background: #1e1e38; border-radius: 8px; padding: 6px; }
        .cal-day.today { border: 1px solid #4ade80; }
        .cal-day.other-month { opacity: 0.3; }
        .cal-day-num { color: #777; font-size: 11px; font-weight: 600; margin-bottom: 3px; }
        .cal-day.today .cal-day-num { color: #4ade80; }
        .cal-event-dot { background: linear-gradient(135deg,#7c3aed,#a855f7); color: #fff; font-size: 9px; padding: 2px 4px; border-radius: 3px; margin-bottom: 2px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .cal-event-dot.past { background: #2a2a3a; color: #555; }
        .panels { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; flex: 1; min-height: 0; }
        .panel { background: #252540; border-radius: 16px; padding: 20px; overflow: hidden; display: flex; flex-direction: column; }
        .panel-title { color: #fff; font-size: 14px; font-weight: 600; margin-bottom: 14px; display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .dot { width: 8px; height: 8px; border-radius: 50%; }
        .dot-green { background: #4ade80; }
        .dot-gray { background: #555; }
        .event-list { display: flex; flex-direction: column; gap: 8px; overflow-y: auto; flex: 1; }
        .event-item { background: #1e1e38; border-radius: 10px; padding: 11px 14px; display: flex; align-items: center; gap: 12px; text-decoration: none; flex-shrink: 0; }
        .event-item:hover { background: #2a2a4a; }
        .event-item-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
        .event-item-name { color: #fff; font-size: 13px; font-weight: 500; flex: 1; }
        .event-item-date { color: #666; font-size: 11px; margin-top: 2px; }
        .event-item-cnt { background: #1a3a25; color: #4ade80; font-size: 10px; padding: 2px 7px; border-radius: 10px; }
        .event-item-cnt.past-cnt { background: #2a2a3a; color: #555; }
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
            <a href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard</a>
            <a href="{{ route('events.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>Events</a>
            <a href="{{ route('calendar') }}" class="active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/></svg>Calendar</a>
            <a href="{{ route('profile') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>Profile</a>
            <a href="{{ route('events.past') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 8,14"/></svg>Past Events</a>
        </nav>
        <div class="spacer"></div>
        <div class="nav-bottom">
            <a href="{{ route('settings') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>Settings</a>
        </div>
    </aside>
    <main class="main">
        <div class="page-title">Calendar</div>
        @php
            $now = now();
            $firstDay = $now->copy()->startOfMonth();
            $lastDay = $now->copy()->endOfMonth();
            $startPad = $firstDay->dayOfWeek;
            $allEvents = $upcomingEvents->concat($pastEvents);
        @endphp
        <div class="cal-section">
            <div class="cal-header">
                <div class="cal-month">{{ $now->format('F Y') }}</div>
            </div>
            <div class="cal-grid">
                @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d)
                <div class="cal-day-header">{{ $d }}</div>
                @endforeach
                @for($i = 0; $i < $startPad; $i++)<div class="cal-day other-month"></div>@endfor
                @for($day = 1; $day <= $lastDay->day; $day++)
                @php
                    $isToday = $day === $now->day;
                    $dayEvents = $allEvents->filter(fn($e) => \Carbon\Carbon::parse($e->event_date)->day == $day && \Carbon\Carbon::parse($e->event_date)->month == $now->month);
                @endphp
                <div class="cal-day {{ $isToday ? 'today' : '' }}">
                    <div class="cal-day-num">{{ $day }}</div>
                    @foreach($dayEvents->take(2) as $e)
                    <div class="cal-event-dot {{ \Carbon\Carbon::parse($e->event_date)->isPast() ? 'past' : '' }}">{{ Str::limit($e->title, 10) }}</div>
                    @endforeach
                </div>
                @endfor
            </div>
        </div>
        <div class="panels">
            <div class="panel">
                <div class="panel-title"><span class="dot dot-green"></span>Upcoming Events<span style="margin-left:auto;background:#1a3a25;color:#4ade80;font-size:11px;padding:2px 10px;border-radius:10px;">{{ $upcomingEvents->count() }}</span></div>
                <div class="event-list">
                    @php $colors = ['linear-gradient(135deg,#7c3aed,#a855f7)','linear-gradient(135deg,#d97706,#f59e0b)','linear-gradient(135deg,#0ea5e9,#38bdf8)','linear-gradient(135deg,#10b981,#34d399)','linear-gradient(135deg,#ef4444,#f97316)']; $emojis = ['🔧','🎵','🏃','⚡','🎯']; @endphp
                    @forelse($upcomingEvents as $event)
                    <a href="{{ route('events.show', $event) }}" class="event-item">
                        <div class="event-item-icon" style="background:{{ $colors[$loop->index % 5] }}">{{ $emojis[$loop->index % 5] }}</div>
                        <div><div class="event-item-name">{{ $event->title }}</div><div class="event-item-date">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</div></div>
                        <span class="event-item-cnt">👥 {{ $event->users()->count() }}</span>
                    </a>
                    @empty
                    <div class="empty-state">No upcoming events</div>
                    @endforelse
                </div>
            </div>
            <div class="panel">
                <div class="panel-title"><span class="dot dot-gray"></span>Past Events<span style="margin-left:auto;background:#2a2a3a;color:#666;font-size:11px;padding:2px 10px;border-radius:10px;">{{ $pastEvents->count() }}</span></div>
                <div class="event-list">
                    @forelse($pastEvents as $event)
                    <a href="{{ route('events.show', $event) }}" class="event-item">
                        <div class="event-item-icon" style="background:#2a2a4a;">📁</div>
                        <div><div class="event-item-name" style="color:#aaa;">{{ $event->title }}</div><div class="event-item-date">{{ \Carbon\Carbon::parse($event->event_date)->diffForHumans() }}</div></div>
                        <span class="event-item-cnt past-cnt">{{ $event->users()->count() }} attended</span>
                    </a>
                    @empty
                    <div class="empty-state">No past events</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>