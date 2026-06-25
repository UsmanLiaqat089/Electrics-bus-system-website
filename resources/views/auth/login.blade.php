<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electric Bus System — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-wrapper {
            display: flex;
            width: 900px;
            min-height: 550px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        }

        /* Left Panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px 40px;
            color: white;
            text-align: center;
        }

        .left-panel .bus-icon {
            font-size: 70px;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .left-panel h2 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .left-panel p {
            font-size: 14px;
            opacity: 0.85;
            line-height: 1.7;
        }

        .feature-list {
            margin-top: 30px;
            text-align: left;
            width: 100%;
        }

        .feature-list div {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 13px;
            opacity: 0.9;
        }

        .feature-list i {
            background: rgba(255,255,255,0.2);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        /* Right Panel */
        .right-panel {
            flex: 1;
            background: #ffffff;
            padding: 50px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-panel h4 {
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 5px;
            font-size: 24px;
        }

        .right-panel p.subtitle {
            color: #888;
            font-size: 13px;
            margin-bottom: 25px;
        }

        /* Tabs */
        .role-tabs {
            display: flex;
            background: #f0f2f5;
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 25px;
        }

        .role-tab {
            flex: 1;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: #888;
            transition: all 0.3s;
            border: none;
            background: transparent;
        }

        .role-tab.active {
            background: white;
            color: #1a73e8;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .role-tab i { margin-right: 6px; }

        /* Form */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 5px;
        }

        .form-control {
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            padding: 11px 15px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
        }

        .input-group .form-control {
            border-right: none;
            border-radius: 10px 0 0 10px;
        }

        .input-group-text {
            background: white;
            border: 1.5px solid #e0e0e0;
            border-left: none;
            border-radius: 0 10px 10px 0;
            cursor: pointer;
            color: #888;
        }

        .btn-login {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s;
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26,115,232,0.4);
            color: white;
        }

        .admin-badge {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }

        .admin-badge:hover {
            box-shadow: 0 8px 20px rgba(245,87,108,0.4);
        }

        .divider {
            text-align: center;
            color: #bbb;
            font-size: 12px;
            margin: 15px 0;
            position: relative;
        }

        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #eee;
        }

        .divider::before { left: 0; }
        .divider::after { right: 0; }

        .register-link {
            text-align: center;
            font-size: 13px;
            color: #888;
            margin-top: 15px;
        }

        .register-link a {
            color: #1a73e8;
            font-weight: 600;
            text-decoration: none;
        }

        .alert {
            border-radius: 10px;
            font-size: 13px;
            border: none;
        }

        .admin-info {
            background: #fff3cd;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 12px;
            color: #856404;
            margin-bottom: 15px;
            display: none;
        }

        .admin-info i { margin-right: 5px; }
    </style>
</head>
<body>

<div class="login-wrapper">
    <!-- Left Panel -->
    <div class="left-panel">
        <div class="bus-icon">⚡🚌</div>
        <h2>Electric Bus System</h2>
        <p>Smart management portal for modern electric bus operations</p>

        <div class="feature-list">
            <div>
                <i class="fas fa-route"></i>
                Manage bus routes efficiently
            </div>
            <div>
                <i class="fas fa-ticket-alt"></i>
                Track ticket prices in real-time
            </div>
            <div>
                <i class="fas fa-users"></i>
                Monitor staff performance
            </div>
            <div>
                <i class="fas fa-chart-bar"></i>
                Dashboard analytics & insights
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <h4>Welcome Back 👋</h4>
        <p class="subtitle">Sign in to access your dashboard</p>

        <!-- Role Tabs -->
        <div class="role-tabs">
            <button class="role-tab active" id="userTab" onclick="switchTab('user')">
                <i class="fas fa-user"></i> User Login
            </button>
            <button class="role-tab" id="adminTab" onclick="switchTab('admin')">
                <i class="fas fa-shield-alt"></i> Admin Login
            </button>
        </div>

        <!-- Admin Info -->
        <div class="admin-info" id="adminInfo">
            <i class="fas fa-info-circle"></i>
            Admin access only. Contact system administrator for credentials.
        </div>

        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('status'))
            <div class="alert alert-success mb-3">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" autocomplete="off">
            @csrf
            <input type="hidden" name="role" id="roleInput" value="user">

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
    value=""
    placeholder="Enter your email"
    autocomplete="new-password"
    required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" class="form-control"
    id="passwordField" placeholder="Enter your password"
    autocomplete="new-password" required>
                    <span class="input-group-text" onclick="togglePassword()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" style="font-size:13px; color:#666;">
                        Remember me
                    </label>
                </div>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    style="font-size:13px; color:#1a73e8; text-decoration:none;">
                    Forgot password?
                </a>
                @endif
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <i class="fas fa-sign-in-alt me-2"></i> Sign In as User
            </button>
        </form>

        <div class="divider" id="registerDivider">or</div>

        <div class="register-link" id="registerSection">
            Don't have an account?
            <a href="{{ route('register') }}">Create one here</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function switchTab(role) {
        const userTab = document.getElementById('userTab');
        const adminTab = document.getElementById('adminTab');
        const loginBtn = document.getElementById('loginBtn');
        const roleInput = document.getElementById('roleInput');
        const adminInfo = document.getElementById('adminInfo');
        const registerSection = document.getElementById('registerSection');
        const registerDivider = document.getElementById('registerDivider');

        if (role === 'admin') {
            adminTab.classList.add('active');
            userTab.classList.remove('active');
            loginBtn.innerHTML = '<i class="fas fa-shield-alt me-2"></i> Sign In as Admin';
            loginBtn.classList.add('admin-badge');
            roleInput.value = 'admin';
            adminInfo.style.display = 'block';
            registerSection.style.display = 'none';
            registerDivider.style.display = 'none';
        } else {
            userTab.classList.add('active');
            adminTab.classList.remove('active');
            loginBtn.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i> Sign In as User';
            loginBtn.classList.remove('admin-badge');
            roleInput.value = 'user';
            adminInfo.style.display = 'none';
            registerSection.style.display = 'block';
            registerDivider.style.display = 'block';
        }
    }

    function togglePassword() {
        const field = document.getElementById('passwordField');
        const icon = document.getElementById('eyeIcon');
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
</body>
</html>