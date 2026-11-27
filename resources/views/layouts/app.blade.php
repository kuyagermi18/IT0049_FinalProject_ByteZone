
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | BYTEZONE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bz-sidebar: #10121b;
            --bz-blue: #4776ff;
            --bz-violet: #8957ff;
            --bz-text: #202438;
            --bz-muted: #858ba0;
            --bz-bg: #f5f6fa;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: var(--bz-bg);
            color: var(--bz-text);
        }

        .app-shell {
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 258px;
            min-height: 100vh;
            flex-shrink: 0;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            color: white;
            background:
                linear-gradient(180deg, rgba(12, 14, 25, .91), rgba(12, 14, 25, .98)),
                url('https://images.unsplash.com/photo-1593305841991-05c297ba4575?auto=format&fit=crop&w=900&q=85');
            background-size: cover;
            background-position: center;
            border-right: 1px solid rgba(255,255,255,.07);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 28px 24px;
            text-decoration: none;
            color: white;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: white;
            font-size: 21px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--bz-blue), var(--bz-violet));
            box-shadow: 0 5px 22px rgba(71,118,255,.35);
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .brand-subtitle {
            display: block;
            margin-top: 2px;
            color: #969bb0;
            font-size: 9px;
            letter-spacing: 2px;
        }

        .sidebar-section {
            padding: 12px 24px 8px;
            color: #777e96;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .sidebar-nav {
            padding: 0 14px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 4px 0;
            padding: 12px 14px;
            border-radius: 9px;
            color: #aeb3c5;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: .2s ease;
        }

        .sidebar-link i {
            font-size: 17px;
        }

        .sidebar-link:hover {
            color: white;
            background: rgba(255,255,255,.08);
        }

        .sidebar-link.active {
            color: white;
            background: linear-gradient(100deg, rgba(71,118,255,.28), rgba(137,87,255,.15));
            box-shadow: inset 3px 0 0 var(--bz-blue);
        }

        .sidebar-link.active i {
            color: #83a2ff;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 18px 14px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .user-panel {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 10px;
            background: rgba(255,255,255,.06);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            color: white;
            font-size: 13px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--bz-blue), var(--bz-violet));
        }

        .user-name {
            color: white;
            font-size: 12px;
            font-weight: 600;
        }

        .user-role {
            color: #9298ac;
            font-size: 10px;
        }

        /* Main workspace */
        .main-wrapper {
            width: calc(100% - 258px);
            min-height: 100vh;
            margin-left: 258px;
        }

        .topbar {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
            background: rgba(255,255,255,.92);
            border-bottom: 1px solid #e9eaf0;
        }

        .topbar-label {
            color: var(--bz-muted);
            font-size: 12px;
        }

        .topbar-title {
            margin: 3px 0 0;
            font-size: 15px;
            font-weight: 700;
        }

        .workspace {
            padding: 34px 38px;
        }

        .page-heading {
            margin-bottom: 26px;
        }

        .page-heading h1 {
            margin-bottom: 6px;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .page-heading p {
            margin: 0;
            color: var(--bz-muted);
            font-size: 13px;
        }

        /* Shared components */
        .btn-primary {
            border: none;
            background: linear-gradient(110deg, var(--bz-blue), var(--bz-violet));
            box-shadow: 0 4px 12px rgba(71,118,255,.2);
        }

        .btn-primary:hover {
            background: linear-gradient(110deg, #3565ef, #7845ee);
        }

        .alert {
            border: none;
            border-radius: 10px;
            font-size: 13px;
        }

        .content-card {
            padding: 24px;
            border: 1px solid #eaebf1;
            border-radius: 14px;
            background: white;
            box-shadow: 0 4px 18px rgba(20,25,50,.025);
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main-wrapper {
                width: calc(100% - 220px);
                margin-left: 220px;
            }

            .workspace {
                padding: 25px 22px;
            }

            .topbar {
                padding: 0 22px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 68px;
            }

            .brand {
                justify-content: center;
                padding: 20px 8px;
            }

            .brand-name,
            .brand-subtitle,
            .sidebar-section,
            .sidebar-link span,
            .user-details,
            .sidebar-bottom form button span {
                display: none;
            }

            .sidebar-nav {
                padding: 0 9px;
            }

            .sidebar-link {
                justify-content: center;
                padding: 13px 8px;
            }

            .sidebar-link i {
                font-size: 19px;
            }

            .sidebar-bottom {
                padding: 12px 8px;
            }

            .user-panel {
                justify-content: center;
                padding: 7px 0;
            }

            .main-wrapper {
                width: calc(100% - 68px);
                margin-left: 68px;
            }

            .workspace {
                padding: 22px 15px;
            }

            .topbar {
                padding: 0 15px;
            }
        }
    </style>
</head>

<body>
<div class="app-shell">

    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <div class="brand-mark">B</div>
            <div>
                <div class="brand-name">BYTEZONE</div>
                <span class="brand-subtitle">TECH RETAIL SYSTEM</span>
            </div>
        </a>

        <div class="sidebar-section">WORKSPACE</div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Overview</span>
            </a>

            <a href="{{ route('products.index') }}"
               class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>

            <a href="{{ route('customers.index') }}"
               class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Customers</span>
            </a>

            <a href="{{ route('staff.index') }}"
               class="sidebar-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i>
                <span>Staff</span>
            </a>
        </nav>

        <div class="sidebar-section mt-3">TRANSACTIONS</div>

        <nav class="sidebar-nav">
            <a href="{{ route('sales.create') }}"
               class="sidebar-link {{ request()->routeIs('sales.create') ? 'active' : '' }}">
                <i class="bi bi-cart-plus"></i>
                <span>New Sale</span>
            </a>

            <a href="{{ route('sales.index') }}"
               class="sidebar-link {{ request()->routeIs('sales.index', 'sales.show') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Sales History</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="user-panel">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                </div>
                <div class="user-details">
                    <div class="user-name">{{ auth()->user()->full_name }}</div>
                    <div class="user-role">Authorized Staff</div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link w-100 border-0 bg-transparent text-start">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Sign out</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div>
                <div class="topbar-label">BYTEZONE / STORE MANAGEMENT</div>
                <div class="topbar-title">@yield('page-title', 'Overview')</div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="text-secondary small d-none d-sm-inline">
                    <i class="bi bi-shield-check me-1"></i>
                    Secure workspace
                </span>
                <div class="user-avatar" style="width:34px;height:34px;">
                    {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="workspace">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
