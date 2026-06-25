<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚡ Electric Bus System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #ffffff;
            box-shadow: 2px 0 10px rgba(0,0,0,0.08);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 20px;
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            color: white;
            text-align: center;
        }

        .sidebar-brand h4 { margin: 0; font-weight: 700; font-size: 16px; }
        .sidebar-brand p  { margin: 0; font-size: 11px; opacity: 0.8; }

        .sidebar-menu { padding: 15px 0; }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #e8f0fe;
            color: #1a73e8;
            border-left: 3px solid #1a73e8;
        }

        .sidebar-menu a i { width: 20px; margin-right: 10px; font-size: 15px; }

        .sidebar-menu .menu-label {
            padding: 10px 20px 5px;
            font-size: 11px;
            font-weight: 600;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .main-content { margin-left: 260px; min-height: 100vh; }

        .topbar {
            background: #ffffff;
            padding: 12px 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h5 { margin: 0; font-weight: 600; color: #333; }

        .content-area { padding: 25px; }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: none;
            transition: transform 0.2s;
        }

        .stat-card:hover { transform: translateY(-3px); }

        .stat-icon {
            width: 55px; height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }

        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }

        .card-header {
            background: white;
            border-bottom: 1px solid #f0f0f0;
            padding: 15px 20px;
            border-radius: 12px 12px 0 0 !important;
        }

        .btn-primary { background: #1a73e8; border-color: #1a73e8; }
        .btn-primary:hover { background: #0d47a1; border-color: #0d47a1; }

        .table th {
            font-size: 13px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-top: none;
        }

        .badge-active  { background: #e6f4ea; color: #1e8e3e; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-inactive{ background: #fce8e6; color: #d93025; padding: 4px 10px; border-radius: 20px; font-size: 12px; }

        .alert { border: none; border-radius: 10px; }

        .role-badge-admin {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .role-badge-user {
            background: #e8f0fe;
            color: #1a73e8;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .profile-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <div style="font-size: 30px; margin-bottom: 8px;">⚡🚌</div>
        <h4>Electric Bus System</h4>
        <p>Management Portal</p>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Main Menu</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <div class="menu-label">Management</div>
        <a href="{{ route('buses.index') }}" class="{{ request()->routeIs('buses.*') ? 'active' : '' }}">
            <i class="fas fa-bus"></i> Buses
        </a>
        <a href="{{ route('routes.index') }}" class="{{ request()->routeIs('routes.*') ? 'active' : '' }}">
            <i class="fas fa-route"></i> Routes
        </a>
        <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}">
            <i class="fas fa-ticket-alt"></i> Ticket Prices
        </a>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('staff.index') }}" class="{{ request()->routeIs('staff.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Staff Details
            </a>
        @endif

        <div class="menu-label">Tools</div>
        <a href="{{ route('find-route') }}" class="{{ request()->routeIs('find-route') ? 'active' : '' }}">
            <i class="fas fa-search-location"></i> Find My Route
        </a>
        <a href="{{ route('ticket.checker') }}" class="{{ request()->routeIs('ticket.checker') ? 'active' : '' }}">
            <i class="fas fa-tags"></i> Ticket Checker
        </a>
        <a href="{{ route('bus.timings') }}" class="{{ request()->routeIs('bus.timings') ? 'active' : '' }}">
            <i class="fas fa-clock"></i> Bus Timings
        </a>
        {{-- ✅ FAQs link added below Bus Timings --}}
        <a href="{{ route('faqs.index') }}" class="{{ request()->routeIs('faqs.*') ? 'active' : '' }}">
            <i class="fas fa-question-circle"></i> FAQs
        </a>

        <div class="menu-label">Account</div>
        <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="fas fa-user-circle"></i> My Profile
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="#" onclick="this.closest('form').submit()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </form>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <h5>@yield('page-title', 'Dashboard')</h5>
        <div class="d-flex align-items-center gap-3">
            @if(auth()->user()->isAdmin())
                <span class="role-badge-admin"><i class="fas fa-shield-alt me-1"></i>Admin</span>
            @else
                <span class="role-badge-user"><i class="fas fa-user me-1"></i>User</span>
            @endif
            <a href="{{ route('profile.show') }}" class="profile-avatar" title="My Profile">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </a>
            <span class="text-muted" style="font-size: 13px;">{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>