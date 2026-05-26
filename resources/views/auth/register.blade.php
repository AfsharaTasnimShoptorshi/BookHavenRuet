{{--
  FILE: resources/views/auth/register.blade.php
  REPLACE entire file
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — BookHaven</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
        --orange: #f97316; --orange-dark: #ea580c;
        --orange-soft: #fff7ed; --cream: #fffbf5;
        --charcoal: #1a1a2e; --gray: #6b7280;
    }
    body { font-family: 'DM Sans', sans-serif; min-height: 100vh; display: flex; background: var(--cream); }

    .left-panel {
        width: 40%;
        background: linear-gradient(145deg, #f97316 0%, #fb923c 50%, #fbbf24 100%);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        padding: 60px 40px; position: relative; overflow: hidden;
    }
    .left-panel::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Ccircle cx='40' cy='40' r='30'/%3E%3C/g%3E%3C/svg%3E");
    }
    .left-panel .logo {
        font-family: 'Playfair Display', serif;
        font-size: 2.4rem; font-weight: 900;
        color: white; text-align: center;
        margin-bottom: 8px; position: relative;
    }
    .left-panel .tagline {
        color: rgba(255,255,255,0.85);
        font-size: 0.95rem; text-align: center;
        margin-bottom: 40px; position: relative;
    }
    .step-list { list-style: none; position: relative; width: 100%; }
    .step-list li {
        display: flex; align-items: flex-start; gap: 14px;
        color: white; font-size: 14px; padding: 14px 0;
        border-bottom: 1px solid rgba(255,255,255,0.15);
    }
    .step-list li:last-child { border-bottom: none; }
    .step-num {
        width: 28px; height: 28px; border-radius: 50%;
        background: rgba(255,255,255,0.25);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 13px; flex-shrink: 0;
    }
    .step-text { line-height: 1.4; }
    .step-text strong { display: block; font-weight: 700; }
    .step-text span { opacity: 0.8; font-size: 12px; }

    .right-panel { flex: 1; display: flex; align-items: center; justify-content: center; padding: 32px; overflow-y: auto; }
    .auth-card { width: 100%; max-width: 440px; animation: fadeUp 0.5s ease; }
    @keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }

    .auth-card h1 { font-family: 'Playfair Display', serif; font-size: 1.9rem; font-weight: 900; color: var(--charcoal); margin-bottom: 6px; }
    .auth-card .subtitle { color: var(--gray); font-size: 14px; margin-bottom: 28px; }

    .form-row { display: flex; gap: 14px; }
    .form-row .form-group { flex: 1; }
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--charcoal); margin-bottom: 6px; }
    .form-input {
        width: 100%; border: 2px solid #e5e7eb; border-radius: 12px;
        padding: 12px 16px; font-size: 14px; font-family: 'DM Sans', sans-serif;
        outline: none; transition: all 0.2s; background: white; color: var(--charcoal);
    }
    .form-input:focus { border-color: var(--orange); box-shadow: 0 0 0 3px rgba(249,115,22,0.12); }
    .form-input.error { border-color: #ef4444; }
    .error-msg { color: #ef4444; font-size: 12px; margin-top: 4px; }

    /* Password strength */
    .pwd-strength { margin-top: 6px; }
    .pwd-bar { height: 4px; border-radius: 2px; background: #e5e7eb; overflow: hidden; margin-bottom: 4px; }
    .pwd-bar-fill { height: 100%; border-radius: 2px; transition: width 0.3s, background 0.3s; width: 0; }
    .pwd-label { font-size: 11px; color: var(--gray); }

    .btn-submit {
        width: 100%; background: var(--orange); color: white; border: none;
        border-radius: 12px; padding: 14px; font-size: 15px; font-weight: 700;
        font-family: 'DM Sans', sans-serif; cursor: pointer;
        box-shadow: 0 4px 20px rgba(249,115,22,0.3);
        transition: background 0.2s, transform 0.1s;
    }
    .btn-submit:hover { background: var(--orange-dark); transform: translateY(-1px); }

    .terms-text { font-size: 12px; color: var(--gray); text-align: center; margin-top: 14px; line-height: 1.5; }
    .terms-text a { color: var(--orange); text-decoration: none; font-weight: 600; }

    .login-prompt { text-align: center; font-size: 14px; color: var(--gray); margin-top: 20px; }
    .login-prompt a { color: var(--orange); font-weight: 700; text-decoration: none; }

    .alert-error { background: #fef2f2; border: 1.5px solid #fca5a5; border-radius: 10px; padding: 12px 16px; margin-bottom: 18px; font-size: 13px; color: #dc2626; }

    @media (max-width: 768px) { .left-panel { display: none; } .form-row { flex-direction: column; } }
    </style>
</head>
<body>

    <div class="left-panel">
        <div class="logo">📚 BookHaven</div>
        <p class="tagline">Join thousands of book lovers</p>
        <ul class="step-list">
            <li>
                <span class="step-num">1</span>
                <div class="step-text">
                    <strong>Create your account</strong>
                    <span>Free forever, no credit card needed</span>
                </div>
            </li>
            <li>
                <span class="step-num">2</span>
                <div class="step-text">
                    <strong>Rate books you've read</strong>
                    <span>Help us understand your taste</span>
                </div>
            </li>
            <li>
                <span class="step-num">3</span>
                <div class="step-text">
                    <strong>Get personalised picks</strong>
                    <span>AI learns what you love</span>
                </div>
            </li>
            <li>
                <span class="step-num">4</span>
                <div class="step-text">
                    <strong>Build your reading list</strong>
                    <span>Track what you've read & want to read</span>
                </div>
            </li>
        </ul>
    </div>

    <div class="right-panel">
        <div class="auth-card">
            <h1>Create Account 🚀</h1>
            <p class="subtitle">Start your reading journey with BookHaven</p>

            @if($errors->any())
            <div class="alert-error">⚠️ {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-input {{ $errors->has('name')?'error':'' }}"
                           value="{{ old('name') }}" placeholder="Your full name"
                           required autofocus autocomplete="name">
                    @error('name')<p class="error-msg">⚠ {{ $message }}</p>@enderror
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-input {{ $errors->has('email')?'error':'' }}"
                           value="{{ old('email') }}" placeholder="you@example.com"
                           required autocomplete="username">
                    @error('email')<p class="error-msg">⚠ {{ $message }}</p>@enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div style="position:relative;">
                        <input type="password" id="password" name="password"
                               class="form-input {{ $errors->has('password')?'error':'' }}"
                               placeholder="Min 8 characters"
                               required autocomplete="new-password"
                               oninput="checkStrength(this.value)"
                               style="padding-right:48px;">
                        <button type="button" onclick="togglePwd('password')"
                                style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:18px;color:var(--gray);">👁</button>
                    </div>
                    <div class="pwd-strength">
                        <div class="pwd-bar"><div class="pwd-bar-fill" id="pwd-fill"></div></div>
                        <span class="pwd-label" id="pwd-label">Enter a password</span>
                    </div>
                    @error('password')<p class="error-msg">⚠ {{ $message }}</p>@enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <div style="position:relative;">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-input"
                               placeholder="Repeat your password"
                               required autocomplete="new-password"
                               style="padding-right:48px;">
                        <button type="button" onclick="togglePwd('password_confirmation')"
                                style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:18px;color:var(--gray);">👁</button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Create My Account →</button>

                <p class="terms-text">
                    By registering, you agree to our
                    <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
                </p>
            </form>

            <p class="login-prompt">
                Already have an account? <a href="{{ route('login') }}">Log in →</a>
            </p>
        </div>
    </div>

    <script>
    function togglePwd(id) {
        const el = document.getElementById(id);
        el.type = el.type === 'password' ? 'text' : 'password';
    }
    function checkStrength(val) {
        const fill = document.getElementById('pwd-fill');
        const label = document.getElementById('pwd-label');
        let score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const levels = [
            { pct: '0%',   color: '#e5e7eb', text: 'Enter a password' },
            { pct: '25%',  color: '#ef4444', text: 'Weak' },
            { pct: '50%',  color: '#f97316', text: 'Fair' },
            { pct: '75%',  color: '#eab308', text: 'Good' },
            { pct: '100%', color: '#22c55e', text: 'Strong 💪' },
        ];
        const lvl = val.length === 0 ? levels[0] : levels[Math.min(score, 4)];
        fill.style.width = lvl.pct;
        fill.style.background = lvl.color;
        label.textContent = lvl.text;
        label.style.color = lvl.color;
    }
    </script>
</body>
</html>
