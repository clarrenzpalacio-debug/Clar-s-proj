<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSU Events Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #4caf6e;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .app {
            background: #1a1a2e;
            border-radius: 20px;
            width: 100%;
            max-width: 1100px;
            min-height: 600px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 210px;
            background: #16162a;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 34px;
        }

        .logo-icon {
            width: 36px; height: 36px;
            background: #4ade80;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }

        .logo-icon svg { width: 20px; height: 20px; }
        .logo-name { color: #fff; font-size: 17px; font-weight: 700; line-height: 1; }
        .logo-sub  { color: #777; font-size: 11px; margin-top: 2px; }

        .nav { display: flex; flex-direction: column; gap: 3px; }

        .nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 13px; border-radius: 10px;
            color: #999; font-size: 13px; font-weight: 500;
            text-decoration: none; transition: all 0.18s;
        }

        .nav a:hover { background: #252540; color: #ddd; }
        .nav a.active { background: #4ade80; color: #111; font-weight: 600; }
        .nav a svg { width: 15px; height: 15px; flex-shrink: 0; }

        .spacer { flex: 1; }

        .nav-bottom a {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 13px; border-radius: 10px;
            color: #999; font-size: 13px; font-weight: 500;
            text-decoration: none; transition: all 0.18s;
        }
        .nav-bottom a:hover { background: #252540; color: #ddd; }
        .nav-bottom a svg { width: 15px; height: 15px; }

        /* ── MAIN ── */
        .main {
            flex: 1; padding: 26px 28px;
            display: flex; flex-direction: column; gap: 18px;
            overflow: auto;
        }

        /* Top bar */
        .topbar { display: flex; align-items: center; justify-content: space-between; }
        .page-title { color: #fff; font-size: 22px; font-weight: 700; }

        .featured {
            display: flex; align-items: center; gap: 10px;
            background: #252540; padding: 8px 14px; border-radius: 12px;
        }
        .featured-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, #5b4fcf, #8b5cf6);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center; font-size: 18px;
        }
        .featured-title { color: #fff; font-size: 13px; font-weight: 600; }
        .featured-sub   { color: #777; font-size: 11px; }

        /* Search */
        .search-row { display: flex; gap: 9px; align-items: center; }

        .search-box { flex: 1; position: relative; }
        .search-box input {
            width: 100%; background: #252540; border: none;
            border-radius: 10px; padding: 10px 16px 10px 38px;
            color: #ccc; font-size: 13px; outline: none; font-family: 'Inter', sans-serif;
        }
        .search-box input::placeholder { color: #555; }
        .search-box .si {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #555;
        }
        .search-box .si svg { width: 14px; height: 14px; }

        .ibtn {
            width: 38px; height: 38px; background: #252540; border: none;
            border-radius: 10px; color: #999; font-size: 13px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
        }

        /* Body grid */
        .body-grid {
            display: grid;
            grid-template-columns: 1fr 268px;
            gap: 20px;
            flex: 1;
        }

        .left { display: flex; flex-direction: column; gap: 18px; }

        /* Event cards */
        .ecards { display: grid; grid-template-columns: repeat(3,1fr); gap: 12px; }

        .ecard {
            background: #252540; border-radius: 14px; padding: 15px;
        }

        .ecard-top {
            display: flex; justify-content: space-between;
            align-items: flex-start; margin-bottom: 14px;
        }

        .ecard-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
        }

        .ecard-badge {
            background: #33334d; color: #999;
            font-size: 10px; padding: 3px 8px; border-radius: 6px; font-weight: 500;
        }

        .ecard-title { color: #fff; font-size: 14px; font-weight: 600; margin-bottom: 3px; }
        .ecard-date  { color: #666; font-size: 11px; margin-bottom: 9px; }

        .ecard-meta { display: flex; flex-direction: column; gap: 4px; }
        .ecard-meta-row { display: flex; align-items: center; gap: 5px; color: #666; font-size: 11px; }
        .ecard-meta-row svg { width: 11px; height: 11px; flex-shrink: 0; }

        /* Upcoming */
        .sec-hd { display: flex; align-items: center; justify-content: space-between; margin-bottom: 11px; }
        .sec-hd span { color: #fff; font-size: 15px; font-weight: 600; }
        .more-btn {
            background: #252540; border: none; color: #888;
            width: 28px; height: 28px; border-radius: 8px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; letter-spacing: 1px;
        }

        .ulist { display: flex; flex-direction: column; gap: 7px; }

        .uitem {
            background: #252540; border-radius: 10px;
            padding: 10px 14px; display: flex; align-items: center; gap: 11px;
        }

        .uitem-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
        }

        .uitem-name { color: #fff; font-size: 13px; font-weight: 500; flex: 1; }

        .uitem-time { text-align: right; }
        .uitem-time .t1 { color: #999; font-size: 11px; font-weight: 500; }
        .uitem-time .t2 { color: #666; font-size: 10px; }

        .uitem-dur { color: #777; font-size: 11px; margin-left: 14px; white-space: nowrap; }

        /* Right col */
        .right { display: flex; flex-direction: column; gap: 20px; }

        /* Calendar */
        .widget-hd { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .widget-hd span { color: #fff; font-size: 14px; font-weight: 600; }
        .widget-hd svg { width: 14px; height: 14px; color: #666; }

        .cal { display: grid; grid-template-columns: repeat(7,1fr); gap: 1px; }
        .cdn { color: #555; font-size: 10px; text-align: center; padding: 3px 0; font-weight: 500; }
        .cd  { color: #777; font-size: 11px; text-align: center; padding: 5px 2px; border-radius: 6px; cursor: pointer; }
        .cd:hover { background: #252540; color: #ccc; }
        .cd.today {
            background: #4ade80; color: #111; font-weight: 700;
            border-radius: 50%; width: 24px; height: 24px;
            display: flex; align-items: center; justify-content: center; margin: 0 auto;
        }
        .cd.hl { background: #1a3a25; color: #4ade80; }

        /* Notifications */
        .nlist { display: flex; flex-direction: column; gap: 10px; }
        .nitem { display: flex; align-items: center; gap: 10px; }
        .nicon {
            width: 30px; height: 30px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
        }
        .ntext { color: #bbb; font-size: 12px; line-height: 1.4; }
        .ntext strong { color: #fff; }
        .nbadge {
            background: #252540; color: #777; font-size: 10px;
            padding: 2px 8px; border-radius: 10px; margin-left: auto; white-space: nowrap;
        }
    </style>
</head>
<body>
<div class="app">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2.5">
                    <path d="M12 2C8 2 5 6 5 10c0 6 7 12 7 12s7-6 7-12c0-4-3-8-7-8z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
            <div>
                <div class="logo-name">SNSU</div>
                <div class="logo-sub">Events Hub</div>
            </div>
        </div>

        <nav class="nav">
            <a href="/dashboard" class="active">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('events.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                </svg>
                Events
            </a>
            <a href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="3" y1="9" x2="21" y2="9"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                </svg>
                Calendar
            </a>
            <a href="{{ route('profile') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>
                Profile
            </a>
            <a href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M12 1v3M12 20v3M4.22 4.22l2.12 2.12M17.66 17.66l2.12 2.12M1 12h3M20 12h3M4.22 19.78l2.12-2.12M17.66 6.34l2.12-2.12"/>
                </svg>
                Sofft
            </a>
        </nav>

        <div class="spacer"></div>

        <div class="nav-bottom">
            <a href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/>
                </svg>
                Settings
            </a>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="main">

        {{-- Topbar --}}
        <div class="topbar">
            <h1 class="page-title">Events Dashboard</h1>
            <div class="featured">
                <div class="featured-icon">🎨</div>
                <div>
                    <div class="featured-title">Art Exhibition</div>
                    <div class="featured-sub">Art Exhibition</div>
                </div>
            </div>
        </div>

        {{-- Search --}}
        <div class="search-row">
            <div class="search-box">
                <span class="si">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </span>
                <input type="text" placeholder="Search events...">
            </div>
            <button class="ibtn">⇅</button>
            <button class="ibtn">?</button>
        </div>

        {{-- Body grid --}}
        <div class="body-grid">

            {{-- Left column --}}
            <div class="left">

                {{-- Featured event cards --}}
                <div class="ecards">
                    @php
                        $cardColors = [
                            'linear-gradient(135deg,#7c3aed,#a855f7)',
                            'linear-gradient(135deg,#d97706,#f59e0b)',
                            'linear-gradient(135deg,#0ea5e9,#38bdf8)',
                        ];
                        $cardEmoji = ['🔧','🎵','🏃'];
                    @endphp

                    @forelse($featuredEvents ?? [] as $i => $event)
                    <div class="ecard">
                        <div class="ecard-top">
                            <div class="ecard-icon" style="background: {{ $cardColors[$i % 3] }}">
                                {{ $cardEmoji[$i % 3] }}
                            </div>
                            <span class="ecard-badge">{{ strtoupper(substr($event->name, 0, 2)) }}</span>
                        </div>
                        <div class="ecard-title">{{ $event->name }}</div>
                        <div class="ecard-date">{{ \Carbon\Carbon::parse($event->date ?? now())->format('M d, Y') }}</div>
                        <div class="ecard-meta">
                            <div class="ecard-meta-row">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>
                                {{ $event->duration ?? '3 hrs' }}
                            </div>
                            <div class="ecard-meta-row">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                {{ $event->location ?? 'TBA' }}
                            </div>
                        </div>
                    </div>
                    @empty
                    {{-- Static placeholders --}}
                    @foreach([['Tech Workshop','🔧','linear-gradient(135deg,#7c3aed,#a855f7)','TW'],['Music Night','🎵','linear-gradient(135deg,#d97706,#f59e0b)','MN'],['Sports Meet','🏃','linear-gradient(135deg,#0ea5e9,#38bdf8)','SM']] as $c)
                    <div class="ecard">
                        <div class="ecard-top">
                            <div class="ecard-icon" style="background:{{ $c[2] }}">{{ $c[1] }}</div>
                            <span class="ecard-badge">{{ $c[3] }}</span>
                        </div>
                        <div class="ecard-title">{{ $c[0] }}</div>
                        <div class="ecard-date">No date set</div>
                        <div class="ecard-meta">
                            <div class="ecard-meta-row">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>
                                3 hrs
                            </div>
                            <div class="ecard-meta-row">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                TBA
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endforelse
                </div>

                {{-- Upcoming events --}}
                <div>
                    <div class="sec-hd">
                        <span>Upcoming Events</span>
                        <button class="more-btn">···</button>
                    </div>
                    <div class="ulist">
                        @php
                            $uColors = [
                                'linear-gradient(135deg,#3b82f6,#06b6d4)',
                                'linear-gradient(135deg,#ef4444,#f97316)',
                                'linear-gradient(135deg,#8b5cf6,#6366f1)',
                            ];
                            $uEmoji = ['🤖','❤️','🎯'];
                        @endphp

                        @forelse($upcomingEvents ?? [] as $i => $event)
                        <div class="uitem">
                            <div class="uitem-icon" style="background:{{ $uColors[$i % 3] }}">{{ $uEmoji[$i % 3] }}</div>
                            <span class="uitem-name">{{ $event->name }}</span>
                            <div class="uitem-time">
                                <div class="t1">{{ \Carbon\Carbon::parse($event->date ?? now())->format('g:i A') }}</div>
                                <div class="t2">{{ \Carbon\Carbon::parse($event->date ?? now())->format('M d') }}</div>
                            </div>
                            <div class="uitem-dur">{{ $event->duration ?? '01:00 hr' }}</div>
                        </div>
                        @empty
                        @foreach([['AI Seminar','🤖','linear-gradient(135deg,#3b82f6,#06b6d4)','1:30 Apm','Seed Yew','01:30 M am'],['Career Fair','❤️','linear-gradient(135deg,#ef4444,#f97316)','1:30 Apm','Seed Yew','01:00 M am'],['Career Fair','🎯','linear-gradient(135deg,#8b5cf6,#6366f1)','2:30 Ppm','Seed Yew','01:00 M am']] as $u)
                        <div class="uitem">
                            <div class="uitem-icon" style="background:{{ $u[2] }}">{{ $u[1] }}</div>
                            <span class="uitem-name">{{ $u[0] }}</span>
                            <div class="uitem-time">
                                <div class="t1">{{ $u[3] }}</div>
                                <div class="t2">{{ $u[4] }}</div>
                            </div>
                            <div class="uitem-dur">{{ $u[5] }}</div>
                        </div>
                        @endforeach
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Right column --}}
            <div class="right">

                {{-- Calendar --}}
                <div>
                    <div class="widget-hd">
                        <span>Calendar View</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9,18 15,12 9,6"/></svg>
                    </div>
                    <div class="cal">
                        <div class="cdn">Son</div><div class="cdn">Mon</div><div class="cdn">Tue</div>
                        <div class="cdn">Tno</div><div class="cdn">Tr</div><div class="cdn">Fri</div><div class="cdn">Sat</div>

                        <div class="cd"></div><div class="cd"></div><div class="cd"></div>
                        <div class="cd"></div><div class="cd"></div>
                        <div class="cd">1</div><div class="cd">2</div>

                        <div class="cd">3</div><div class="cd">4</div><div class="cd">5</div>
                        <div class="cd today">6</div><div class="cd hl">7</div>
                        <div class="cd">8</div><div class="cd">9</div>

                        <div class="cd">10</div><div class="cd">11</div><div class="cd">12</div>
                        <div class="cd">13</div><div class="cd">14</div>
                        <div class="cd">15</div><div class="cd">16</div>

                        <div class="cd">17</div><div class="cd">18</div><div class="cd">19</div>
                        <div class="cd">20</div><div class="cd">21</div>
                        <div class="cd">22</div><div class="cd">23</div>

                        <div class="cd">24</div><div class="cd">25</div><div class="cd">26</div>
                        <div class="cd">27</div><div class="cd">28</div>
                        <div class="cd">29</div><div class="cd">30</div>

                        <div class="cd">31</div>
                    </div>
                </div>

                {{-- Notifications --}}
                <div>
                    <div class="widget-hd">
                        <span>Notifications</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9,18 15,12 9,6"/></svg>
                    </div>
                    <div class="nlist">
                        <div class="nitem">
                            <div class="nicon" style="background:#2a2a4a">🎮</div>
                            <div class="ntext">New event added: <strong>Hackathon</strong></div>
                        </div>
                        <div class="nitem">
                            <div class="nicon" style="background:#1a3a2e">👤</div>
                            <div class="ntext">Registration open for <strong>View</strong></div>
                        </div>
                        <div class="nitem">
                            <div class="nicon" style="background:#1a3a1a">✅</div>
                            <div class="ntext">Registration open for <strong>Art Exhibition</strong></div>
                        </div>
                        <div class="nitem">
                            <span class="nbadge">100</span>
                            <div class="ntext" style="margin-left:6px">Ac<strong>tivity</strong></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

</div>
</body>
</html>