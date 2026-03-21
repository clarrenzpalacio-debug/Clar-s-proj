<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSU Events Hub - Register</title>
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

        .wrapper {
            background: #1a1a2e;
            border-radius: 24px;
            width: 100%;
            max-width: calc(100vw - 60px);
            min-height: calc(100vh - 60px);
            display: flex;
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0,0,0,0.5);
        }

        /* Left branding panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(145deg, #16162a 0%, #1e1e3a 50%, #1a2e1a 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(74,222,128,0.12) 0%, transparent 70%);
            top: -100px; left: -100px;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(74,222,128,0.08) 0%, transparent 70%);
            bottom: -50px; right: -50px;
        }

        .brand { text-align: center; position: relative; z-index: 1; }

        .brand-logo {
            width: 80px; height: 80px;
            background: #4ade80;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 0 40px rgba(74,222,128,0.3);
        }

        .brand-logo svg { width: 44px; height: 44px; }
        .brand-name { color: #fff; font-size: 36px; font-weight: 800; letter-spacing: -1px; }
        .brand-sub  { color: #4ade80; font-size: 16px; font-weight: 500; margin-top: 4px; }
        .brand-desc { color: #555; font-size: 14px; margin-top: 20px; line-height: 1.6; max-width: 300px; }

        .features { margin-top: 48px; display: flex; flex-direction: column; gap: 16px; width: 100%; max-width: 320px; position: relative; z-index: 1; }
        .feature { display: flex; align-items: center; gap: 14px; }
        .feature-icon { width: 36px; height: 36px; background: #1e1e38; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
        .feature-text { color: #888; font-size: 13px; }
        .feature-text strong { color: #ccc; display: block; font-size: 13px; margin-bottom: 2px; }

        /* Right form panel */
        .right-panel {
            width: 480px;
            flex-shrink: 0;
            background: #252540;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px;
        }

        .form-title { color: #fff; font-size: 26px; font-weight: 700; margin-bottom: 6px; }
        .form-sub { color: #666; font-size: 14px; margin-bottom: 28px; }

        .form-group { display: flex; flex-direction: column; gap: 7px; margin-bottom: 16px; }
        label { color: #aaa; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }

        .input-wrap { position: relative; }
        .input-wrap .icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #555; }
        .input-wrap .icon svg { width: 15px; height: 15px; }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            background: #1a1a2e;
            border: 1px solid #33334d;
            border-radius: 12px;
            padding: 13px 16px 13px 42px;
            color: #fff;
            font-size: 14px;
            outline: none;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: #4ade80;
            box-shadow: 0 0 0 3px rgba(74,222,128,0.1);
        }

        input::placeholder { color: #555; }

        .field-error { color: #f87171; font-size: 11px; margin-top: 4px; }
        .alert { background: #3a1a1a; border: 1px solid #f87171; color: #f87171; padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; }

        .btn-register {
            width: 100%;
            background: #4ade80;
            color: #111;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.2s, transform 0.1s;
            margin-top: 4px;
            margin-bottom: 20px;
        }
        .btn-register:hover { background: #22c55e; }
        .btn-register:active { transform: scale(0.99); }

        .divider { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .divider-line { flex: 1; height: 1px; background: #33334d; }
        .divider-text { color: #555; font-size: 12px; }

        .login-row { text-align: center; }
        .login-row span { color: #666; font-size: 13px; }
        .login-row a { color: #4ade80; font-size: 13px; text-decoration: none; font-weight: 600; }
        .login-row a:hover { color: #22c55e; }

        .terms { color: #555; font-size: 11px; text-align: center; margin-top: 16px; line-height: 1.5; }
    </style>
</head>
<body>
<div class="wrapper">

    {{-- Left branding panel --}}
    <div class="left-panel">
        <div class="brand">
            <div class="brand-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2.5">
                    <path d="M12 2C8 2 5 6 5 10c0 6 7 12 7 12s7-6 7-12c0-4-3-8-7-8z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
            <div class="brand-name">SNSU</div>
            <div class="brand-sub">Events Hub</div>
            <div class="brand-desc">Create your account and start exploring campus events today.</div>
        </div>

        <div class="features">
            <div class="feature">
                <div class="feature-icon">📅</div>
                <div class="feature-text">
                    <strong>Browse Events</strong>
                    Find upcoming academic, sports & cultural events
                </div>
            </div>
            <div class="feature">
                <div class="feature-icon">✅</div>
                <div class="feature-text">
                    <strong>Easy Registration</strong>
                    Join events with one click, leave anytime
                </div>
            </div>
            <div class="feature">
                <div class="feature-icon">🔔</div>
                <div class="feature-text">
                    <strong>Stay Updated</strong>
                    Get notified about event announcements
                </div>
            </div>
        </div>
    </div>

    {{-- Right form panel --}}
    <div class="right-panel">
        <div class="form-title">Create account 🎉</div>
        <div class="form-sub">Join SNSU Events Hub today</div>

        @if($errors->any())
        <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Full Name</label>
                <div class="input-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                        </svg>
                    </span>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Juan Dela Cruz" required autofocus>
                </div>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@snsu.edu.ph" required>
                </div>
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </span>
                    <input type="password" name="password" placeholder="Min. 8 characters" required>
                </div>
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <div class="input-wrap">
                    <span class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </span>
                    <input type="password" name="password_confirmation" placeholder="Re-enter password" required>
                </div>
            </div>

            <button type="submit" class="btn-register">Create Account →</button>
        </form>

        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">or</span>
            <div class="divider-line"></div>
        </div>

        <div class="login-row">
            <span>Already have an account? </span>
            <a href="{{ route('login') }}">Sign in</a>
        </div>

        <div class="terms">By creating an account you agree to the SNSU Events Hub terms of use.</div>
    </div>

</div>
</body>
</html>