<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolWala.com | Super Admin Master Panel</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }
        
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            z-index: 100;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar .brand {
            padding: 20px;
            font-size: 22px;
            font-weight: 700;
            border-bottom: 1px inherit rgba(255,255,255,0.1);
            letter-spacing: 0.5px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 12px 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            border-radius: 4px;
            margin: 4px 12px;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            font-size: 18px;
            width: 24px;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(3px);
        }

        .main-content {
            margin-left: 260px;
            padding: 40px;
            min-height: 100vh;
        }

        .navbar-top {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 40px;
            margin-bottom: 30px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-stat {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform 0.2s ease;
        }

        .card-stat:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 6px;
            transition: opacity 0.2s;
        }

        .btn-gradient:hover {
            color: white;
            opacity: 0.9;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-server me-2"></i>SchoolWala
        </div>
        <div class="mt-4">
            <a href="{{ route('master.dashboard') }}" class="nav-link active">
                <i class="fa-solid fa-gauge"></i>Dashboard
            </a>
            <a href="#" class="nav-link">
                <i class="fa-solid fa-credit-card"></i>Billing & Plans
            </a>
            <a href="#" class="nav-link">
                <i class="fa-solid fa-chart-line"></i>Reports
            </a>
            <a href="#" class="nav-link">
                <i class="fa-solid fa-shield"></i>System Logs
            </a>
            
            <div class="position-absolute bottom-0 w-100 p-3">
                <form action="{{ route('master.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 text-start d-flex align-items-center">
                        <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="navbar-top">
            <div>
                <h4 class="mb-0 fw-bold">SaaS Master Portal</h4>
                <small class="text-muted">Welcome back, {{ session('super_admin_name') }}</small>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge bg-primary px-3 py-2 me-3">Super Admin</span>
                <i class="fa-regular fa-bell fs-5 text-muted pointer"></i>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fa-solid fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-allowed-dismiss="alert" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->has('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i>{{ $errors->first('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
