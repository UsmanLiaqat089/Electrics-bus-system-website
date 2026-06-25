<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electric Bus System — Register</title>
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

        .register-wrapper {
            display: flex;
            width: 900px;
            min-height: 580px;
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

        .steps {
            margin-top: 30px;
            text-align: left;
            width: 100%;
        }

        .step-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            font-size: 13px;
            opacity: 0.9;
        }

        .step-num {
            background: rgba(255,255,255,0.2);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        /* Right Panel */
        .right-panel {
            flex: 1;
            background: #ffffff;
            padding: 45px;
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

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 14px;
        }

        .input-icon .form-control {
            padding-left: 38px;
        }

        .input-group .form-control {
            border-right: none;
            border-radius: 10px 0 0 10px;
            padding-left: 38px;
        }

        .input-group-text {
            background: white;
            border: 1.5px solid #e0e0e0;
            border-left: none;
            border-radius: 0 10px 10px 0;
            cursor: pointer;
            color: #888;
        }

        .btn-register {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            width: 100%;
            margin-top: 5px;
            transition: all 0.3s;
            letter-spacing: 0.5px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26,115,232,0.4);
            color: white;
        }

        .login-link {
            text-align: center;
            font-size: 13px;
            color: #888;
            margin-top: 15px;
        }

        .login-link a {
            color: #1a73e8;
            font-weight: 600;
            text-decoration: none;
        }

        .alert {
            border-radius: 10px;
            font-size: 13px;
            border: none;
        }

        .row-fields {
            display: flex;
            gap: 15px;
        }

        .row-fields .field-group {
            flex: 1;
        }
    </style>
</head>
<body>

<div class="register-wrapper">
    <!-- Left Panel -->
    <div class="left-panel">
        <div class="bus-icon">⚡🚌</div>
        <h2>Join Us Today!</h2>
        <p>Create your account to access the Electric Bus System portal</p>

        <div class="steps">
            <div class="step-item">
                <div class="step-num">1</div>
                Fill in your details below
            </div>
            <div class="step-item">
                <div class="step-num">2</div>
                Create a secure password
            </div>
            <div class="step-item">
                <div class="step-num">3</div>
                Access your dashboard
            </div>
            <div class="step-item">
                <div class="step-num">4</div>
                View routes, buses & tickets
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <h4>Create Account 🚀</h4>
        <p class="subtitle">Fill in the details to get started</p>

        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" autocomplete="off">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Enter your full name" required autofocus>
                </div>
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-icon">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
    value="" placeholder="Enter your email" autocomplete="new-password" required>
                </div>
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <i class="fas fa-lock" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#aaa; font-size:14px; z-index:10;"></i>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        id="passwordField" placeholder="Create a password" required>
                    <span class="input-group-text" onclick="togglePassword('passwordField', 'eyeIcon1')">
                        <i class="fas fa-eye" id="eyeIcon1"></i>
                    </span>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                    <i class="fas fa-lock" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#aaa; font-size:14px; z-index:10;"></i>
                    <input type="password" name="password_confirmation" class="form-control"
                        id="confirmField" placeholder="Confirm your password" required>
                    <span class="input-group-text" onclick="togglePassword('confirmField', 'eyeIcon2')">
                        <i class="fas fa-eye" id="eyeIcon2"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus me-2"></i> Create Account
            </button>
        </form>

        <div class="login-link">
            Already have an account?
            <a href="{{ route('login') }}">Sign in here</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword(fieldId, iconId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(iconId);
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