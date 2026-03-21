<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSU Events Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        .featured { display: flex; align-items: center; gap: 10px; background: #252540; padding: 8px 14px; border-radius: 12px; }
        .featured-icon { width: 38px; height: 38px; background: linear-gradient(135deg,#5b4fcf,#8b5cf6); border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .featured-title { color: #fff; font-size: 13px; font-weight: 600; }
        .featured-sub { color: #777; font-size: 11px; }
        .search-row { display: flex; gap: 9px; align-items: center; flex-shrink: 0; }
        .search-box { flex: 1; position: relative; }
        .search-box input { width: 100%; background: #252540; border: none; border-radius: 10px; padding: 10px 16px 10px 38px; color: #ccc; font-size: 13px; outline: none; font-family: 'Inter', sans-serif; }
        .search-box input::placeholder { color: #555; }
        .search-box .si { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #555; }
        .search-box .si svg { width: 14px; height: 14px; }
        .ibtn { width: 38px; height: 38px; background: #252540; border: none; border-radius: 10px; color: #999; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .body-grid { display: grid; grid-template-columns: 1fr 280px; gap: 20px; flex: 1; min-height: 0; }
        .left { display: flex; flex-direction: column; gap: 18px; min-height: 0; overflow: auto; }
        .ecards { display: grid; grid-template-columns: repeat(3,1fr); gap: 12px; flex-shrink: 0; }
        .ecard { background: #252540; border-radius: 14px; padding: 15px; text-decoration: none; display: block; transition: transform 0.15s; }
        .ecard:hover { transform: translateY(-2px); }
        .ecard-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; }
        .ecard-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .ecard-badge { background: #33334d; color: #999; font-size: 10px; padding: 3px 8px; border-radius: 6px; font-weight: 500; }
        .ecard-title { color: #fff; font-size: 14px; font-weight: 600; margin-bottom: 3px; }
        .ecard-date { color: #666; font-size: 11px; margin-bottom: 9px; }
        .ecard-meta { display: flex; flex-direction: column; gap: 4px; }
        .ecard-meta-row { display: flex; align-items: center; gap: 5px; color: #666; font-size: 11px; }
        .ecard-meta-row svg { width: 11px; height: 11px; flex-shrink: 0; }
        .ecard-footer { margin-top: 12px; padding-top: 10px; border-top: 1px solid #33334d; display: flex; align-items: center; justify-content: space-between; }
        .ecard-attendees { display: flex; align-items: center; gap: 5px; color: #888; font-size: 11px; }
        .ecard-attendees svg { width: 12px; height: 12px; }
        .ecard-attendees strong { color: #4ade80; }
        .ecard-prog { flex: 1; margin-left: 10px; height: 4px; background: #1e1e38; border-radius: 10px; overflow: hidden; }
        .ecard-prog-fill { height: 100%; border-radius: 10px; background: #4ade80; }
        .ecard-prog-fill.warn { background: #f59e0b; }
        .ecard-prog-fill.full { background: #f87171; }
        .sec-hd { display: flex; align-items: center; justify-content: space-between; margin-bottom: 11px; flex-shrink: 0; }
        .sec-hd span { color: #fff; font-size: 15px; font-weight: 600; }
        .btn-create { display: inline-flex; align-items: center; gap: 6px; background: #4ade80; color: #111; border: none; padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; transition: background 0.2s; }
        .btn-create:hover { background: #22c55e; }
        .more-btn { background: #252540; border: none; color: #888; width: 28px; height: 28px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; text-decoration: none; }
        .ulist { display: flex; flex-direction: column; gap: 7px; overflow: auto; }
        .uitem { background: #252540; border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 11px; flex-shrink: 0; }
        .uitem-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; }
        .uitem-name { color: #fff; font-size: 13px; font-weight: 500; flex: 1; }
        .uitem-time { text-align: right; }
        .uitem-time .t1 { color: #999; font-size: 11px; font-weight: 500; }
        .uitem-time .t2 { color: #666; font-size: 10px; }
        .uitem-count { background: #1a3a25; color: #4ade80; font-size: 10px; padding: 2px 8px; border-radius: 10px; white-space: nowrap; transition: all 0.3s; }
        .right { display: flex; flex-direction: column; gap: 20px; min-height: 0; overflow: auto; }
        .widget-hd { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-shrink: 0; }
        .widget-hd span { color: #fff; font-size: 14px; font-weight: 600; }
        .widget-hd svg { width: 14px; height: 14px; color: #666; }
        .cal { display: grid; grid-template-columns: repeat(7,1fr); gap: 2px; }
        .cdn { color: #555; font-size: 10px; text-align: center; padding: 3px 0; font-weight: 500; }
        .cd { color: #777; font-size: 11px; text-align: center; padding: 6px 2px; border-radius: 6px; cursor: pointer; }
        .cd:hover { background: #252540; color: #ccc; }
        .cd.today { background: #4ade80; color: #111; font-weight: 700; border-radius: 50%; width: 26px; height: 26px; display: flex; align-items: center; justify-content: center; margin: 0 auto; }
        .cd.hl { background: #1a3a25; color: #4ade80; }
        .nlist { display: flex; flex-direction: column; gap: 10px; }
        .nitem { display: flex; align-items: center; gap: 10px; }
        .nicon { width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
        .ntext { color: #bbb; font-size: 12px; line-height: 1.4; }
        .ntext strong { color: #fff; }
        .nbadge { background: #252540; color: #777; font-size: 10px; padding: 2px 8px; border-radius: 10px; margin-left: auto; white-space: nowrap; }
        .live-dot { width: 7px; height: 7px; background: #4ade80; border-radius: 50%; display: inline-block; margin-left: 6px; animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:0.3;} }
        .update-flash { animation: flash 0.5s ease; }
        @keyframes flash { 0%{background:#1a3a25;} 100%{background:transparent;} }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2.5"><path d="M12 2C8 2 5 6 5 10c0 6 7 12 7 12s7-6 7-12c0-4-3-8-7-8z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div><div class="logo-name">SNSU</div><div class="logo-sub">Events Hub</div></div>
        </div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="active">
                <svg viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a>
            <a href="{{ route('events.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                Events
            </a>
            <a href="{{ route('calendar') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/></svg>
                Calendar
            </a>
            <a href="{{ route('profile') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                Profile
            </a>
            <a href="{{ route('events.past') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 8,14"/></svg>
                Past Events
            </a>
        </nav>
        <div class="spacer"></div>
        <div class="nav-bottom">
            <a href="{{ route('settings') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                Settings
            </a>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <h1 class="page-title">Events Dashboard</h1>
            <div class="featured">
                <div class="featured-icon">🎨</div>
                <div><div class="featured-title">Art Exhibition</div><div class="featured-sub">Art Exhibition</div></div>
            </div>
        </div>

        <div class="search-row">
            <div class="search-box">
                <span class="si"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
                <input type="text" id="search-input" placeholder="Search events..." autocomplete="off">
            </div>
            <button class="ibtn">⇅</button>
            <button class="ibtn">?</button>
        </div>

        <div class="body-grid">
            <div class="left">
                <div class="ecards" id="events-container">
                    @include('dashboard-events-partial')
                </div>

                <div>
                    <div class="sec-hd">
                        <span>Upcoming Events</span>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <a href="{{ route('events.create') }}" class="btn-create">+ Create Event</a>
                            <a href="{{ route('events.index') }}" class="more-btn">···</a>
                        </div>
                    </div>
                    <div class="ulist">
                        @php $uColors=['linear-gradient(135deg,#3b82f6,#06b6d4)','linear-gradient(135deg,#ef4444,#f97316)','linear-gradient(135deg,#8b5cf6,#6366f1)','linear-gradient(135deg,#10b981,#34d399)','linear-gradient(135deg,#f59e0b,#fbbf24)']; $uEmoji=['🤖','❤️','🎯','⚡','🌟']; @endphp
                        @forelse($events->skip(3)->take(5) as $event)
                        @php $cnt=$event->users()->count(); @endphp
                        <div class="uitem">
                            <div class="uitem-icon" style="background:{{ $uColors[$loop->index%5] }}">{{ $uEmoji[$loop->index%5] }}</div>
                            <span class="uitem-name">{{ $event->title }}</span>
                            <div class="uitem-time"><div class="t1">{{ \Carbon\Carbon::parse($event->event_date)->format('g:i A') }}</div><div class="t2">{{ \Carbon\Carbon::parse($event->event_date)->format('M d') }}</div></div>
                            <span class="uitem-count" id="dash-count-{{ $event->id }}">👥 {{ $cnt }} joined</span>
                        </div>
                        @empty
                        <div style="color:#555;font-size:13px;text-align:center;padding:20px;">No upcoming events. <a href="{{ route('events.create') }}" style="color:#4ade80;">Create one!</a></div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="right">
                <div>
                    <div class="widget-hd">
                        <span>Calendar View</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9,18 15,12 9,6"/></svg>
                    </div>
                    @php $today=now()->day; $daysInMonth=now()->daysInMonth; $firstDayOfWeek=now()->startOfMonth()->dayOfWeek; @endphp
                    <div class="cal">
                        <div class="cdn">Su</div><div class="cdn">Mo</div><div class="cdn">Tu</div><div class="cdn">We</div><div class="cdn">Th</div><div class="cdn">Fr</div><div class="cdn">Sa</div>
                        @for($i=0;$i<$firstDayOfWeek;$i++)<div class="cd"></div>@endfor
                        @for($d=1;$d<=$daysInMonth;$d++)<div class="cd {{ $d==$today?'today':($d==$today+1?'hl':'') }}">{{ $d }}</div>@endfor
                    </div>
                </div>

                <div>
                    <div class="widget-hd">
                        <span>Notifications <span class="live-dot" title="Live updates"></span></span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9,18 15,12 9,6"/></svg>
                    </div>
                    <div class="nlist" id="notifications-list">
                        @forelse($events->take(4) as $event)
                        <div class="nitem" id="notif-{{ $event->id }}">
                            <div class="nicon" style="background:#2a2a4a">📅</div>
                            <div class="ntext">
                                Upcoming: <strong>{{ $event->title }}</strong>
                                <div style="color:#555;font-size:10px;margin-top:1px;" id="notif-count-{{ $event->id }}">{{ $event->users()->count() }} students joined</div>
                            </div>
                        </div>
                        @empty
                        <div class="nitem"><div class="nicon" style="background:#2a2a4a">📭</div><div class="ntext">No events yet</div></div>
                        @endforelse
                        <div class="nitem">
                            <span class="nbadge" id="total-events-badge">{{ $events->count() }}</span>
                            <div class="ntext" style="margin-left:6px">Total Events</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
// ── AJAX Search ──────────────────────────────────────────────────────────
const searchInput = document.getElementById('search-input');
const eventsContainer = document.getElementById('events-container');
let searchTimeout;

searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const query = this.value.trim();
    
    searchTimeout = setTimeout(async () => {
        try {
            const url = '{{ route("dashboard") }}?search=' + encodeURIComponent(query);
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            eventsContainer.innerHTML = data.html;
        } catch (error) {
            console.error('Search error:', error);
        }
    }, 300);
});

// ── Live notification polling every 15 seconds ────────────────────────────────
const NOTIFICATIONS_URL = '{{ route("events.notifications") }}';

async function pollNotifications() {
    try {
        const res  = await fetch(NOTIFICATIONS_URL, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        const data = await res.json();

        const totalBadge = document.getElementById('total-events-badge');
        if (totalBadge) totalBadge.textContent = data.total;

        data.events.forEach(event => {
            const countEl = document.getElementById(`notif-count-${event.id}`);
            if (countEl) {
                const prev = countEl.textContent;
                const next = `${event.joined} students joined`;
                if (prev !== next) {
                    countEl.textContent = next;
                    countEl.closest('.nitem').classList.add('update-flash');
                    setTimeout(() => countEl.closest('.nitem').classList.remove('update-flash'), 500);
                }
            }

            const dashCount = document.getElementById(`dash-count-${event.id}`);
            if (dashCount) dashCount.textContent = `👥 ${event.joined} joined`;
        });

    } catch (e) {
        // fail silently
    }
}

// ── Refresh dashboard when returning from another page ────────────────────────
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        // Page became visible again - user came back from event detail page
        pollNotifications();
        // Also refresh the event cards if not searching
        if (!searchInput.value.trim()) {
            location.reload();
        }
    }
});

// Poll immediately, then every 15s
pollNotifications();
setInterval(pollNotifications, 15000);
</script>
</body>
</html>