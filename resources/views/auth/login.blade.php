{{--
  FILE: resources/views/auth/login.blade.php
  REPLACE entire file
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — BookHaven</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --orange: #f97316;
        --orange-dark: #ea580c;
        --orange-soft: #fff7ed;
        --cream: #fffbf5;
        --charcoal: #1a1a2e;
        --gray: #6b7280;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        min-height: 100vh;
        display: flex;
        background: var(--cream);
    }

    /* Left panel */
    .left-panel {
        width: 45%;
        background: linear-gradient(145deg, #f97316 0%, #fb923c 50%, #fbbf24 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 60px 48px;
        position: relative;
        overflow: hidden;
    }
    .left-panel::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Ccircle cx='40' cy='40' r='30'/%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }
    .left-panel .logo {
        font-family: 'Playfair Display', serif;
        font-size: 2.8rem;
        font-weight: 900;
        color: white;
        text-align: center;
        margin-bottom: 8px;
        position: relative;
    }
    .left-panel .tagline {
        color: rgba(255,255,255,0.85);
        font-size: 1rem;
        text-align: center;
        margin-bottom: 48px;
        position: relative;
    }
    .feature-list {
        list-style: none;
        position: relative;
        width: 100%;
    }
    .feature-list li {
        display: flex;
        align-items: center;
        gap: 12px;
        color: white;
        font-size: 15px;
        font-weight: 500;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.15);
    }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li span.icon {
        font-size: 22px;
        flex-shrink: 0;
    }
    .books-float {
        position: absolute;
        font-size: 80px;
        opacity: 0.08;
        bottom: 40px;
        right: 30px;
    }

    /* Right panel */
    .right-panel {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 32px;
    }
    .auth-card {
        width: 100%;
        max-width: 420px;
        animation: fadeUp 0.5s ease;
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .auth-card h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 900;
        color: var(--charcoal);
        margin-bottom: 6px;
    }
    .auth-card .subtitle {
        color: var(--gray);
        font-size: 14px;
        margin-bottom: 36px;
    }

    /* Form */
    .form-group { margin-bottom: 20px; }
    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--charcoal);
        margin-bottom: 7px;
        letter-spacing: 0.3px;
    }
    .form-input {
        width: 100%;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 13px 16px;
        font-size: 15px;
        font-family: 'DM Sans', sans-serif;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        background: white;
        color: var(--charcoal);
    }
    .form-input:focus {
        border-color: var(--orange);
        box-shadow: 0 0 0 3px rgba(249,115,22,0.12);
    }
    .form-input.error { border-color: #ef4444; }

    .error-msg {
        color: #ef4444;
        font-size: 12px;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Remember me */
    .remember-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
    }
    .remember-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: var(--gray);
        cursor: pointer;
    }
    .remember-label input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--orange);
        cursor: pointer;
    }
    .forgot-link {
        font-size: 13px;
        color: var(--orange);
        text-decoration: none;
        font-weight: 600;
    }
    .forgot-link:hover { text-decoration: underline; }

    /* Submit button */
    .btn-submit {
        width: 100%;
        background: var(--orange);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-size: 15px;
        font-weight: 700;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        transition: background 0.2s, transform 0.1s;
        box-shadow: 0 4px 20px rgba(249,115,22,0.3);
        letter-spacing: 0.3px;
    }
    .btn-submit:hover { background: var(--orange-dark); transform: translateY(-1px); }
    .btn-submit:active { transform: translateY(0); }

    /* Divider */
    .divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 24px 0;
        color: #d1d5db;
        font-size: 13px;
    }
    .divider::before, .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e5e7eb;
    }

    /* Register link */
    .register-prompt {
        text-align: center;
        font-size: 14px;
        color: var(--gray);
        margin-top: 20px;
    }
    .register-prompt a {
        color: var(--orange);
        font-weight: 700;
        text-decoration: none;
    }
    .register-prompt a:hover { text-decoration: underline; }

    /* Alert */
    .alert-error {
        background: #fef2f2;
        border: 1.5px solid #fca5a5;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 20px;
        font-size: 13px;
        color: #dc2626;
    }

    @media (max-width: 768px) {
        .left-panel { display: none; }
        .right-panel { padding: 24px 20px; }
    }
    </style>
</head>
<body>

    <!-- Left Panel -->
    <div class="left-panel">
        <div class="logo">📚 BookHaven</div>
        <p class="tagline">Your personal book companion</p>
        <ul class="feature-list">
            <li><span class="icon">✨</span> Personalised recommendations</li>
            <li><span class="icon">📖</span> Track your reading list</li>
            <li><span class="icon">⭐</span> Rate and review books</li>
            <li><span class="icon">🎭</span> Filter by mood & emotion</li>
            <li><span class="icon">🔥</span> Discover trending books</li>
        </ul>
        <div class="books-float">📚</div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <div class="auth-card">

            <h1>Welcome back 👋</h1>
            <p class="subtitle">Log in to your BookHaven account</p>

            <!-- Session errors -->
            @if($errors->any())
            <div class="alert-error">
                ⚠️ {{ $errors->first() }}
            </div>
            @endif

            @if(session('status'))
            <div style="background:#f0fdf4;border:1.5px solid #86efac;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#16a34a;">
                ✓ {{ session('status') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                           value="{{ old('email') }}" placeholder="you@example.com"
                           required autofocus autocomplete="email">
                    @error('email')
                    <p class="error-msg">⚠ {{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div style="position:relative;">
                        <input type="password" id="password" name="password"
                               class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                               placeholder="••••••••"
                               required autocomplete="current-password"
                               style="padding-right:48px;">
                        <button type="button" onclick="togglePwd('password','eye1')"
                                style="position:absolute;right:14px;top:50%;transform:translateY(-50%);
                                       background:none;border:none;cursor:pointer;font-size:18px;color:var(--gray);"
                                id="eye1">👁</button>
                    </div>
                    @error('password')
                    <p class="error-msg">⚠ {{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember + Forgot -->
                <div class="remember-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Remember me
                    </label>
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit">Log In →</button>
            </form>

            <div class="divider">or</div>

            <p class="register-prompt">
                Don't have an account? <a href="{{ route('register') }}">Create one free →</a>
            </p>

        </div>
    </div>

    <script>
    function togglePwd(id, btnId) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }
    </script>
</body>
</html>
