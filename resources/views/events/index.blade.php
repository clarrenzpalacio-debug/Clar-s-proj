<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSU Events Hub - Events</title>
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
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .search-box { position: relative; }
        .search-box input { background: #252540; border: 1px solid #33334d; border-radius: 10px; padding: 9px 16px 9px 36px; color: #ccc; font-size: 13px; outline: none; font-family: 'Inter', sans-serif; width: 220px; transition: border-color 0.2s; }
        .search-box input:focus { border-color: #4ade80; }
        .search-box input::placeholder { color: #555; }
        .search-box .si { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #555; pointer-events: none; }
        .search-box .si svg { width: 13px; height: 13px; }
        .btn-create { display: inline-flex; align-items: center; gap: 6px; background: #4ade80; color: #111; border: none; padding: 9px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; transition: background 0.2s; }
        .btn-create:hover { background: #22c55e; }
        .toast { position: fixed; bottom: 30px; right: 30px; padding: 12px 20px; border-radius: 12px; font-size: 13px; font-weight: 500; z-index: 9999; opacity: 0; transform: translateY(10px); transition: all 0.3s; pointer-events: none; }
        .toast.show { opacity: 1; transform: translateY(0); }
        .toast.success { background: #1a3a25; border: 1px solid #4ade80; color: #4ade80; }
        .toast.error { background: #3a1a1a; border: 1px solid #f87171; color: #f87171; }
        .alert-success { background: #1a3a25; border: 1px solid #4ade80; color: #4ade80; padding: 10px 16px; border-radius: 10px; font-size: 13px; flex-shrink: 0; }
        .alert-error { background: #3a1a1a; border: 1px solid #f87171; color: #f87171; padding: 10px 16px; border-radius: 10px; font-size: 13px; flex-shrink: 0; }
        .table-wrap { background: #252540; border-radius: 14px; overflow: hidden; flex: 1; overflow-y: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #1e1e38; position: sticky; top: 0; }
        th { color: #777; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 12px 16px; text-align: left; white-space: nowrap; }
        td { padding: 13px 16px; border-bottom: 1px solid #1e1e38; color: #ccc; font-size: 13px; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #2a2a4a; }
        tr.removing { opacity: 0; transform: translateX(-20px); transition: all 0.3s; }
        .event-title { color: #fff; font-weight: 600; }
        .badge-green { background: #1a3a25; color: #4ade80; font-size: 11px; padding: 3px 10px; border-radius: 20px; display: inline-block; }
        .attendee-wrap { display: flex; flex-direction: column; gap: 4px; min-width: 130px; }
        .attendee-label { font-size: 11px; color: #aaa; display: flex; justify-content: space-between; }
        .progress-bar { height: 5px; background: #1e1e38; border-radius: 10px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 10px; background: #4ade80; transition: width 0.4s ease; }
        .progress-fill.warn { background: #f59e0b; }
        .progress-fill.full { background: #f87171; }
        .actions { display: flex; gap: 5px; flex-wrap: wrap; align-items: center; }
        .btn-sm { padding: 5px 11px; border-radius: 7px; font-size: 11px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: all 0.15s; display: inline-flex; align-items: center; gap: 3px; white-space: nowrap; }
        .btn-view { background: #252560; color: #818cf8; }
        .btn-view:hover { background: #303070; }
        .btn-edit { background: #2a3a1a; color: #86efac; }
        .btn-edit:hover { background: #354a22; }
        .btn-delete { background: #3a1a1a; color: #f87171; }
        .btn-delete:hover { background: #4a2222; }
        .btn-join { background: #1a3a25; color: #4ade80; border: 1px solid #4ade80 !important; }
        .btn-join:hover { background: #4ade80; color: #111; }
        .btn-leave { background: #3a2a1a; color: #f59e0b; border: 1px solid #f59e0b !important; }
        .btn-leave:hover { background: #f59e0b; color: #111; }
        .btn-full { background: #2a2a3a; color: #555; cursor: not-allowed; }
        .btn-sm:disabled { opacity: 0.6; cursor: wait; }
        .joined-badge { background: #1a3a25; color: #4ade80; font-size: 10px; padding: 2px 7px; border-radius: 10px; display: inline-block; margin-top: 3px; }
        .empty { text-align: center; padding: 60px 20px; color: #555; }
        .empty svg { width: 48px; height: 48px; margin-bottom: 16px; opacity: 0.4; display: block; margin: 0 auto 16px; }
        .empty p { font-size: 14px; margin-bottom: 16px; }
        .search-spinner { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); display: none; }
        .search-spinner.active { display: block; }
        @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }
        .spinner { width: 12px; height: 12px; border: 2px solid #33334d; border-top-color: #4ade80; border-radius: 50%; animation: spin 0.6s linear infinite; }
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
            <h1 class="page-title">All Events</h1>
            <div class="topbar-right">
                <div class="search-box">
                    <span class="si"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
                    <input type="text" id="search-input" placeholder="Search events...">
                    <span class="search-spinner" id="search-spinner"><div class="spinner"></div></span>
                </div>
                <a href="{{ route('events.create') }}" class="btn-create">+ Create Event</a>
            </div>
        </div>

        @if(session('success'))<div class="alert-success" id="flash-msg">✓ {{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert-error" id="flash-msg">✕ {{ session('error') }}</div>@endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Title</th><th>Date & Time</th><th>Location</th><th>Attendees</th><th>Actions</th></tr>
                </thead>
                <tbody id="events-tbody">
                    @include('events.partials.table-rows', ['events' => $events])
                </tbody>
            </table>
        </div>
    </main>
</div>

<div class="toast" id="toast"></div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

function showToast(msg, type = 'success') {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.className = `toast ${type} show`;
    clearTimeout(t._timer);
    t._timer = setTimeout(() => t.classList.remove('show'), 3000);
}

async function ajaxPost(url, method = 'POST') {
    const res = await fetch(url, {
        method,
        headers: {
            'X-CSRF-TOKEN': CSRF,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    });
    return res.json();
}

document.getElementById('events-tbody').addEventListener('click', async function(e) {
    const btn = e.target.closest('.ajax-join');
    if (!btn) return;
    btn.disabled = true;
    btn.textContent = '...';

    const id  = btn.dataset.id;
    const url = btn.dataset.url;

    try {
        const data = await ajaxPost(url);
        if (data.success) {
            showToast(data.message, 'success');
            updateAttendeeUI(id, data);
            btn.className = 'btn-sm btn-leave ajax-leave';
            btn.textContent = '↩ Leave';
            btn.dataset.url = url.replace('/join', '/leave');
            btn.disabled = false;
            const titleCell = document.querySelector(`#event-row-${id} .event-title`);
            if (titleCell && !titleCell.nextElementSibling) {
                const badge = document.createElement('span');
                badge.className = 'joined-badge';
                badge.id = `joined-badge-${id}`;
                badge.textContent = '✓ Joined';
                titleCell.insertAdjacentElement('afterend', badge);
            }
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.textContent = '+ Join';
        }
    } catch {
        showToast('Something went wrong.', 'error');
        btn.disabled = false;
        btn.textContent = '+ Join';
    }
});

document.getElementById('events-tbody').addEventListener('click', async function(e) {
    const btn = e.target.closest('.ajax-leave');
    if (!btn) return;
    btn.disabled = true;
    btn.textContent = '...';

    const id  = btn.dataset.id;
    const url = btn.dataset.url;

    try {
        const data = await ajaxPost(url);
        if (data.success) {
            showToast(data.message, 'success');
            updateAttendeeUI(id, data);
            btn.className = 'btn-sm btn-join ajax-join';
            btn.textContent = '+ Join';
            btn.dataset.url = url.replace('/leave', '/join');
            btn.disabled = false;
            const badge = document.getElementById(`joined-badge-${id}`);
            if (badge) badge.remove();
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.textContent = '↩ Leave';
        }
    } catch {
        showToast('Something went wrong.', 'error');
        btn.disabled = false;
        btn.textContent = '↩ Leave';
    }
});

document.getElementById('events-tbody').addEventListener('click', async function(e) {
    const btn = e.target.closest('.ajax-delete');
    if (!btn) return;

    if (!confirm(`Delete "${btn.dataset.title}"? This cannot be undone.`)) return;

    btn.disabled = true;

    try {
        const data = await ajaxPost(btn.dataset.url, 'DELETE');
        if (data.success) {
            const row = document.getElementById(`event-row-${btn.dataset.id}`);
            row.classList.add('removing');
            setTimeout(() => { row.remove(); renumberRows(); }, 300);
            showToast(data.message, 'success');
        } else {
            showToast('Could not delete event.', 'error');
            btn.disabled = false;
        }
    } catch {
        showToast('Something went wrong.', 'error');
        btn.disabled = false;
    }
});

function updateAttendeeUI(id, data) {
    const countEl    = document.getElementById(`count-${id}`);
    const progressEl = document.getElementById(`progress-${id}`);
    if (countEl) countEl.textContent = data.joined + (data.max ? ' joined' : '');
    if (progressEl) {
        progressEl.style.width = data.pct + '%';
        progressEl.className = 'progress-fill' +
            (data.pct >= 100 ? ' full' : data.pct >= 75 ? ' warn' : '');
    }
}

function renumberRows() {
    document.querySelectorAll('#events-tbody tr[id^="event-row-"]').forEach((row, i) => {
        const firstTd = row.querySelector('td:first-child');
        if (firstTd) firstTd.textContent = i + 1;
    });
}

let searchTimer;
document.getElementById('search-input').addEventListener('input', function() {
    clearTimeout(searchTimer);
    const spinner = document.getElementById('search-spinner');
    spinner.classList.add('active');

    searchTimer = setTimeout(async () => {
        try {
            const res = await fetch(`{{ route('events.index') }}?search=${encodeURIComponent(this.value)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                }
            });
            const data = await res.json();
            document.getElementById('events-tbody').innerHTML = data.html;
        } catch {
        } finally {
            spinner.classList.remove('active');
        }
    }, 350);
});

const flash = document.getElementById('flash-msg');
if (flash) setTimeout(() => flash.style.display = 'none', 4000);
</script>
</body>
</html>