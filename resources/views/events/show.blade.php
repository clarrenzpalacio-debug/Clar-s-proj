<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SNSU Events Hub - {{ $event->title }}</title>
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
        .topbar { display: flex; align-items: center; justify-content: space-between; flex-shrink: 0; }
        .page-title { color: #fff; font-size: 22px; font-weight: 700; }
        .back-btn { color: #888; font-size: 13px; text-decoration: none; }
        .back-btn:hover { color: #fff; }
        .event-grid { display: grid; grid-template-columns: 1fr 300px; gap: 20px; flex: 1; min-height: 0; }
        .event-card { background: #252540; border-radius: 16px; padding: 28px; overflow: auto; }
        .event-header { display: flex; align-items: flex-start; gap: 16px; margin-bottom: 24px; }
        .event-icon { width: 60px; height: 60px; border-radius: 14px; background: linear-gradient(135deg,#7c3aed,#a855f7); display: flex; align-items: center; justify-content: center; font-size: 28px; flex-shrink: 0; }
        .event-title { color: #fff; font-size: 22px; font-weight: 700; margin-bottom: 6px; }
        .event-desc { color: #888; font-size: 14px; line-height: 1.6; margin-bottom: 24px; }
        .event-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 24px; }
        .meta-item { background: #1e1e38; border-radius: 10px; padding: 14px; }
        .meta-item-label { color: #555; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; }
        .meta-item-val { color: #fff; font-size: 14px; font-weight: 500; }
        .attendee-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .attendee-title { color: #fff; font-size: 14px; font-weight: 600; }
        .attendee-count { color: #4ade80; font-size: 14px; font-weight: 700; }
        .progress-bar { height: 8px; background: #1e1e38; border-radius: 10px; overflow: hidden; margin-bottom: 8px; }
        .progress-fill { height: 100%; border-radius: 10px; background: linear-gradient(90deg,#4ade80,#22c55e); transition: width 0.3s ease; }
        .progress-fill.warn { background: linear-gradient(90deg,#f59e0b,#d97706); }
        .progress-fill.full { background: linear-gradient(90deg,#f87171,#ef4444); }
        .action-row { display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap; }
        .btn-join { display: inline-flex; align-items: center; gap: 6px; background: #1a3a25; color: #4ade80; border: none; padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .btn-join:hover { background: #22543d; }
        .btn-leave { display: inline-flex; align-items: center; gap: 6px; background: #3a1a1a; color: #f87171; border: none; padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .btn-leave:hover { background: #4a2222; }
        .btn-edit { display: inline-flex; align-items: center; gap: 6px; background: #2a3a1a; color: #86efac; border: none; padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn-edit:hover { background: #354a22; }
        .btn-delete { display: inline-flex; align-items: center; gap: 6px; background: #3a1a1a; color: #f87171; border: none; padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; }
        .btn-delete:hover { background: #4a2222; }
        .right-col { display: flex; flex-direction: column; gap: 16px; overflow: auto; }
        .info-card { background: #252540; border-radius: 14px; padding: 20px; }
        .info-card-title { color: #fff; font-size: 14px; font-weight: 600; margin-bottom: 14px; }
        .info-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #1e1e38; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #666; font-size: 12px; }
        .info-val { color: #ccc; font-size: 12px; font-weight: 500; }
        .badge-green { background: #1a3a25; color: #4ade80; font-size: 11px; padding: 3px 10px; border-radius: 20px; }
        .attendee-list { display: flex; flex-direction: column; gap: 8px; max-height: 220px; overflow-y: auto; }
        .attendee-item { display: flex; align-items: center; gap: 10px; }
        .attendee-avatar { width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg,#4ade80,#22c55e); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #111; flex-shrink: 0; }
        .attendee-name { color: #ccc; font-size: 12px; }
        .attendee-status { margin-left: auto; font-size: 10px; padding: 2px 7px; border-radius: 10px; }
        .status-registered { background: #1a3a25; color: #4ade80; }
        .status-attended { background: #1a2a4a; color: #60a5fa; }
        .status-cancelled { background: #3a1a1a; color: #f87171; }
        .empty-attendees { color: #555; font-size: 12px; text-align: center; padding: 16px; }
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
            <a href="{{ route('events.index') }}" class="active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>Events</a>
            <a href="{{ route('calendar') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/></svg>Calendar</a>
            <a href="{{ route('profile') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>Profile</a>
            <a href="{{ route('events.past') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 8,14"/></svg>Past Events</a>
        </nav>
        <div class="spacer"></div>
        <div class="nav-bottom">
            <a href="{{ route('settings') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>Settings</a>
        </div>
    </aside>
    <main class="main">
        <div class="topbar">
            <h1 class="page-title">Event Details</h1>
            <a href="{{ route('events.index') }}" class="back-btn">← Back to Events</a>
        </div>
        <div class="event-grid">
            <div class="event-card">
                <div class="event-header">
                    <div class="event-icon">🎯</div>
                    <div>
                        <div class="event-title">{{ $event->title }}</div>
                        <span class="badge-green">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</span>
                    </div>
                </div>
                <div class="event-desc">{{ $event->description }}</div>
                <div class="event-meta-grid">
                    <div class="meta-item"><div class="meta-item-label">📅 Date</div><div class="meta-item-val">{{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}</div></div>
                    <div class="meta-item"><div class="meta-item-label">🕐 Time</div><div class="meta-item-val">{{ \Carbon\Carbon::parse($event->event_date)->format('g:i A') }}</div></div>
                    <div class="meta-item"><div class="meta-item-label">📍 Location</div><div class="meta-item-val">{{ $event->location }}</div></div>
                    <div class="meta-item"><div class="meta-item-label">👥 Capacity</div><div class="meta-item-val">{{ $event->max_attendees ?? 'Unlimited' }}</div></div>
                </div>
                @php
                    $joined = $event->registrations()->count();
                    $max = $event->max_attendees;
                    $pct = $max ? min(100, round(($joined / $max) * 100)) : 0;
                    $fillClass = $pct >= 100 ? 'full' : ($pct >= 75 ? 'warn' : '');
                @endphp
                <div class="attendee-header">
                    <span class="attendee-title">👥 Attendees</span>
                    <span class="attendee-count" id="attendee-count">{{ $joined }}{{ $max ? ' / ' . $max : ' joined' }}</span>
                </div>
                @if($max)
                <div class="progress-bar"><div class="progress-fill {{ $fillClass }}" id="progress-fill" style="width:{{ $pct }}%"></div></div>
                <div style="color:#555;font-size:11px;" id="capacity-text">{{ $pct }}% capacity filled</div>
                @endif
                <div class="action-row">
                    @auth
                        @php
                            $userJoined = $event->registrations()->where('user_id', auth()->id())->exists();
                        @endphp
                        <button id="join-leave-btn" class="{{ $userJoined ? 'btn-leave' : 'btn-join' }}">
                            {{ $userJoined ? '❌ Leave Event' : '✅ Join Event' }}
                        </button>
                    @endauth
                    <a href="{{ route('events.edit', $event) }}" class="btn-edit">✏️ Edit Event</a>
                    <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete">🗑 Delete Event</button>
                    </form>
                </div>
            </div>
            <div class="right-col">
                <div class="info-card">
                    <div class="info-card-title">📋 Event Info</div>
                    <div class="info-row"><span class="info-label">Event ID</span><span class="info-val">#{{ $event->id }}</span></div>
                    <div class="info-row"><span class="info-label">Created</span><span class="info-val">{{ $event->created_at->format('M d, Y') }}</span></div>
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        @if(\Carbon\Carbon::parse($event->event_date)->isFuture())
                        <span class="badge-green">Upcoming</span>
                        @else
                        <span style="background:#1e1e38;color:#666;font-size:11px;padding:3px 10px;border-radius:20px;">Past</span>
                        @endif
                    </div>
                    <div class="info-row"><span class="info-label">Slots Left</span><span class="info-val" id="slots-left">{{ $max ? max(0, $max - $joined) . ' remaining' : 'Unlimited' }}</span></div>
                </div>
                <div class="info-card">
                    <div class="info-card-title">👥 Registered Students</div>
                    <div class="attendee-list" id="attendee-list">
                        @forelse($event->registrations()->with('user')->get() as $reg)
                        <div class="attendee-item">
                            <div class="attendee-avatar">{{ strtoupper(substr($reg->user->name ?? '?', 0, 1)) }}</div>
                            <div class="attendee-name">{{ $reg->user->name ?? 'Unknown' }}</div>
                            <span class="attendee-status status-{{ $reg->status }}">{{ ucfirst($reg->status) }}</span>
                        </div>
                        @empty
                        <div class="empty-attendees">No students registered yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('join-leave-btn');
    if (!btn) return;

    let isJoined = {{ $event->registrations()->where('user_id', auth()->id())->exists() ? 'true' : 'false' }};
    
    btn.addEventListener('click', async function() {
        const url = isJoined 
            ? '{{ route("events.leave", $event) }}' 
            : '{{ route("events.join", $event) }}';
        
        btn.disabled = true;
        btn.textContent = '...';
        
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            // Get response text first
            const text = await response.text();
            
            // Try to parse as JSON
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('Response was not JSON:', text);
                // Just reload the page if we can't parse
                window.location.reload();
                return;
            }

            if (response.ok && data.success) {
                // Toggle state
                isJoined = !isJoined;
                btn.className = isJoined ? 'btn-leave' : 'btn-join';
                btn.innerHTML = isJoined ? '❌ Leave Event' : '✅ Join Event';
                btn.disabled = false;

                // Update count
                const countEl = document.getElementById('attendee-count');
                countEl.textContent = data.joined + '{{ $max ? " / " . $max : " joined" }}';

                // Update progress bar
                @if($max)
                const progressBar = document.getElementById('progress-fill');
                progressBar.style.width = data.pct + '%';
                progressBar.className = 'progress-fill' + 
                    (data.pct >= 100 ? ' full' : data.pct >= 75 ? ' warn' : '');
                document.getElementById('capacity-text').textContent = data.pct + '% capacity filled';
                document.getElementById('slots-left').textContent = Math.max(0, {{ $max }} - data.joined) + ' remaining';
                @endif
            } else {
                alert(data.message || 'Something went wrong!');
                btn.disabled = false;
                btn.textContent = isJoined ? '❌ Leave Event' : '✅ Join Event';
            }
        } catch (error) {
            console.error('Fetch error:', error);
            // Just reload on error
            window.location.reload();
        }
    });
});
</script>
@endauth
</body>
</html>