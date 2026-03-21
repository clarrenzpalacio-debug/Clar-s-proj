<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSU Events Hub - Settings</title>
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
        .nav a.active, .nav-bottom a.active { background: #4ade80; color: #111; font-weight: 600; }
        .nav a svg, .nav-bottom a svg { width: 15px; height: 15px; flex-shrink: 0; }
        .spacer { flex: 1; }
        .nav-bottom { display: flex; flex-direction: column; gap: 3px; }
        .main { flex: 1; padding: 26px 28px; display: flex; flex-direction: column; gap: 22px; overflow: auto; }
        .page-title { color: #fff; font-size: 22px; font-weight: 700; flex-shrink: 0; }
        .settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .settings-card { background: #252540; border-radius: 16px; padding: 24px; }
        .card-title { color: #fff; font-size: 15px; font-weight: 600; margin-bottom: 6px; }
        .card-sub { color: #666; font-size: 12px; margin-bottom: 20px; }
        .card-divider { height: 1px; background: #33334d; margin-bottom: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 7px; margin-bottom: 16px; }
        .form-group:last-of-type { margin-bottom: 0; }
        label { color: #aaa; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        input { background: #1a1a2e; border: 1px solid #33334d; border-radius: 10px; padding: 11px 14px; color: #fff; font-size: 13px; outline: none; font-family: 'Inter', sans-serif; transition: border-color 0.2s; width: 100%; }
        input:focus { border-color: #4ade80; }
        input::placeholder { color: #555; }
        .error { color: #f87171; font-size: 11px; }
        .success-msg { background: #1a3a25; border: 1px solid #4ade80; color: #4ade80; padding: 10px 16px; border-radius: 10px; font-size: 13px; flex-shrink: 0; }
        .btn-save { background: #4ade80; color: #111; border: none; padding: 11px 24px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; transition: background 0.2s; margin-top: 16px; }
        .btn-save:hover { background: #22c55e; }
        .info-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #1e1e38; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #777; font-size: 13px; }
        .info-val { color: #fff; font-size: 13px; font-weight: 500; }
        .badge-active { background: #1a3a25; color: #4ade80; font-size: 11px; padding: 3px 10px; border-radius: 20px; }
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
            <a href="{{ route('dashboard') }}">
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
            <a href="{{ route('settings') }}" class="active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                Settings
            </a>
        </div>
    </aside>

    <main class="main">
        <div class="page-title">Settings</div>

        @if(session('success'))
        <div class="success-msg">✓ {{ session('success') }}</div>
        @endif

        <div class="settings-grid">
            <div class="settings-card">
                <div class="card-title">👤 Account Info</div>
                <div class="card-sub">Update your name and email address</div>
                <div class="card-divider"></div>
                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf @method('PATCH')
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" required>
                        @error('name')<span class="error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required>
                        @error('email')<span class="error">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn-save">Save Changes</button>
                </form>
            </div>

            <div class="settings-card">
                <div class="card-title">🔒 Change Password</div>
                <div class="card-sub">Choose a strong password</div>
                <div class="card-divider"></div>
                <form method="POST" action="{{ route('settings.password') }}">
                    @csrf @method('PATCH')
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" placeholder="••••••••">
                        @error('current_password')<span class="error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="password" placeholder="••••••••">
                        @error('password')<span class="error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn-save">Update Password</button>
                </form>
            </div>

            <div class="settings-card">
                <div class="card-title">📋 Account Details</div>
                <div class="card-sub">Your account information</div>
                <div class="card-divider"></div>
                <div class="info-row"><span class="info-label">Account ID</span><span class="info-val">#{{ auth()->user()->id }}</span></div>
                <div class="info-row"><span class="info-label">Member Since</span><span class="info-val">{{ auth()->user()->created_at->format('M d, Y') }}</span></div>
                <div class="info-row"><span class="info-label">Status</span><span class="badge-active">Active</span></div>
                <div class="info-row"><span class="info-label">Events Joined</span><span class="info-val">{{ auth()->user()->registrations()->count() }}</span></div>
            </div>

            <div class="settings-card">
                <div class="card-title">⚠️ Danger Zone</div>
                <div class="card-sub">These actions are permanent and cannot be undone</div>
                <div class="card-divider"></div>
                <div class="info-row">
                    <div>
                        <div style="color:#fff;font-size:13px;font-weight:500;">Logout of all devices</div>
                        <div style="color:#666;font-size:12px;margin-top:2px;">End all active sessions</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="background:#3a1a1a;color:#f87171;border:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>