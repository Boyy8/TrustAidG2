<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrustAid | Login &amp; Account Activation</title>

    <style>
        :root {
            --brand: #6B46C1;
            --brand-dark: #44337A;
            --brand-light: #D6BCFA;
            --bg: #f3f0fa;
            --text: #2d2742;
            --muted: #7a8780;
            --border: #dedede;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        a { text-decoration: none; }

        body {
            min-height: 100vh;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-container {
            width: 100%;
            max-width: 1040px;
            background: #fff;
            display: flex;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0,0,0,0.08);
        }

        /* LEFT PANEL */
        .left-panel {
            width: 42%;
            background: linear-gradient(145deg, var(--brand), var(--brand-dark));
            color: #fff;
            padding: 55px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .brand { font-size: 36px; font-weight: 800; letter-spacing: -1px; }
        .brand span { color: var(--brand-light); }
        .brand-sub { font-size: 12px; color: #cfc3ea; margin: 6px 0 45px; line-height: 1.6; }
        .left-panel h1 { font-size: 30px; line-height: 1.3; margin-bottom: 18px; }
        .left-panel p { color: #e4dcf5; font-size: 14px; line-height: 1.8; }

        .roles { margin-top: 32px; display: grid; gap: 10px; }
        .role {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 14px;
            background: rgba(255,255,255,0.12);
            border-left: 4px solid var(--brand-light);
            border-radius: 10px;
            font-size: 13px;
            color: #f0eafa;
        }
        .role strong { display: block; font-size: 13px; color: #fff; }
        .left-footer { margin-top: 45px; color: #cfc3ea; font-size: 12px; }

        /* RIGHT PANEL */
        .right-panel {
            width: 58%;
            padding: 55px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .right-panel h2 { color: var(--text); font-size: 29px; margin-bottom: 8px; }
        .subtitle { color: #929292; font-size: 14px; margin-bottom: 28px; }

        .alert {
            padding: 12px 14px; border-radius: 9px; font-size: 13px; margin-bottom: 20px;
        }
        .alert-success { background: #e8f6ee; color: #14573f; border: 1px solid #bfe3cf; }
        .alert-error { background: #fdecee; color: #a52834; border: 1px solid #f5c2c7; }

        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block; color: #333; font-weight: 600; font-size: 14px; margin-bottom: 8px;
        }
        .input-wrapper { position: relative; }
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="text"] {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }
        .form-group input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(107,70,193,0.08);
        }
        .form-group input.is-invalid { border-color: #dc3545; }
        .password-input { padding-right: 65px !important; }

        .toggle-password {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            border: none; background: transparent;
            color: var(--brand); font-size: 12px; font-weight: 600; cursor: pointer;
        }
        .error-message { color: #dc3545; font-size: 13px; margin-top: 7px; }

        .form-options {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 24px; font-size: 13px;
        }
        .remember { display: flex; align-items: center; gap: 8px; color: #777; cursor: pointer; }
        .remember input { accent-color: var(--brand); }
        .forgot-password { color: var(--brand); font-weight: 600; }
        .forgot-password:hover { text-decoration: underline; }

        .login-button {
            width: 100%; padding: 15px;
            background: var(--brand); color: #fff;
            border: none; border-radius: 9px;
            font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.3s;
        }
        .login-button:hover {
            background: var(--brand-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(107,70,193,0.2);
        }

        /* FIRST-TIME ACTIVATION CARD */
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 26px 0 18px; color: #aaa; font-size: 12px;
        }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: #e8e8e8; }

        .activation-card {
            display: flex; align-items: center; gap: 16px;
            padding: 18px 20px;
            background: #f5f2fb;
            border: 1px solid #ded4f2;
            border-radius: 12px;
        }
        .activation-icon {
            flex: 0 0 42px; height: 42px; border-radius: 50%;
            background: var(--brand); color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .activation-text { flex: 1; }
        .activation-text h4 { font-size: 14px; color: var(--text); margin-bottom: 3px; }
        .activation-text p { font-size: 12px; color: var(--muted); line-height: 1.5; }
        .activate-button {
            padding: 10px 16px;
            border: 1.5px solid var(--brand);
            border-radius: 8px;
            color: var(--brand);
            font-size: 13px; font-weight: 700;
            white-space: nowrap; transition: 0.3s;
        }
        .activate-button:hover { background: var(--brand); color: #fff; }

        .back-home { text-align: center; margin-top: 24px; }
        .back-home a { color: #777; font-size: 13px; }
        .back-home a:hover { color: var(--brand); }

        /* RESPONSIVE */
        @media (max-width: 820px) {
            body { padding: 15px; }
            .login-container { flex-direction: column; max-width: 500px; }
            .left-panel, .right-panel { width: 100%; padding: 32px 26px; }
            .brand-sub { margin-bottom: 22px; }
            .left-panel h1 { font-size: 24px; }
            .roles, .left-footer { display: none; }
            .right-panel h2 { font-size: 26px; }
        }
        @media (max-width: 420px) {
            .form-options { flex-direction: column; align-items: flex-start; gap: 14px; }
            .activation-card { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- LEFT SIDE -->
    <div class="left-panel">
        <div class="brand">Trust<span>Aid.</span></div>
        <div class="brand-sub">
            A Smart Student Assistance Distribution System<br>
            Faculty of Computing (FK) &bull; UMPSA
        </div>

        <h1>Fair, Transparent &amp; Timely Student Assistance.</h1>
        <p>
            Sign in to manage or receive student assistance. Eligible students
            are identified and notified automatically, so no one gets left behind.
        </p>

        <div class="roles">
            <div class="role">🎓 <div><strong>Students</strong>View status &amp; notifications</div></div>
            <div class="role">🗂️ <div><strong>Faculty Admin</strong>Upload data &amp; set criteria</div></div>
            <div class="role">🧑‍🏫 <div><strong>PETAKOM Advisor</strong>View eligible student lists</div></div>
        </div>

        <div class="left-footer">© 2026 TrustAid. All Rights Reserved.</div>
    </div>


    <!-- RIGHT SIDE -->
    <div class="right-panel">

        <h2>Welcome Back!</h2>
        <p class="subtitle">Please enter your details to access your account.</p>

        {{-- Status messages (e.g. "Account activated, please log in") --}}
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        {{-- General login failure --}}
        @if ($errors->has('login'))
            <div class="alert alert-error">{{ $errors->first('login') }}</div>
        @endif

        <!-- LOGIN FORM -->
        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <!-- EMAIL -->
            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your university email"
                    value="{{ old('email') }}"
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    required
                    autofocus
                    autocomplete="email"
                >
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="password-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-password" id="toggleBtn" onclick="togglePassword()">
                        Show
                    </button>
                </div>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- REMEMBER / FORGOT -->
            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>
                <a href="{{ route('activation.request') }}" class="forgot-password">Forgot Password?</a>
            </div>

            <button type="submit" class="login-button">Login to TrustAid</button>
        </form>


        <!-- FIRST-TIME ACTIVATION -->
        <div class="divider">FIRST TIME HERE?</div>

        <div class="activation-card">
            <div class="activation-icon">✉</div>
            <div class="activation-text">
                <h4>Activate Your Account</h4>
                <p>Received an activation email from TrustAid? Set your password to get started.</p>
            </div>
            <a href="{{ route('activation.request') }}" class="activate-button">Activate</a>
        </div>

        <div class="back-home">
            <a href="/">← Back to Homepage</a>
        </div>

    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById("password");
        const btn = document.getElementById("toggleBtn");
        const hidden = input.type === "password";
        input.type = hidden ? "text" : "password";
        btn.textContent = hidden ? "Hide" : "Show";
    }
</script>

</body>
</html>