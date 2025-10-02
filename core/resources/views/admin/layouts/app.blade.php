<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap & Font Awesome CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

    <style>
        .sticky-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            background-color: #000080;
            padding: 10px 20px;
        }
        .sidebar {
            min-height: 100vh;
            border-right: 1px solid #dee2e6;
        }
        .nav-link.active {
            background-color: #0d6efd;
            color: #fff !important;
        }
        .nav-link {
            color: #333;
        }
        .nav-link:hover {
            background-color: #e9ecef;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">


    <!-- Top Navbar -->
    <div class="sticky-topbar d-flex justify-content-between align-items-center text-white shadow-sm">
        <a href="{{ route('admin.dashboard') }}" class="text-white fw-bold d-flex align-items-center text-decoration-none">
            <img src="{{ asset('storage/images/chc-logo.png') }}" alt="Logo" height="30" class="me-2">
            <span>Admin</span>
        </a>

        <div class="dropdown">
            <a href="#" class="text-white text-decoration-none dropdown-toggle d-flex align-items-center" id="adminDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ asset('storage/images/chc-logo.png') }}" alt="Profile" width="32" height="32" class="rounded-circle me-2">
                <strong>Admin</strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                <li><a class="dropdown-item" href="#">👤 Profile</a></li>
                <li><a class="dropdown-item" href="#">🔒 Change Password</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit">🚪 Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

   <div class="container-fluid flex-grow-1">
        <div class="row h-100">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block bg-light sidebar p-3">
                <h6 class="text-muted text-uppercase">Navigation</h6>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link {{ request()->routeIs('admin.contestants.*') ? 'active' : '' }}" href="{{ route('admin.contestants.index') }}">
                            <i class="fas fa-users me-2"></i> Contestants
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-4 py-4 d-flex flex-column">
                <div class="flex-grow-1">
                    @yield('content')
                </div>


                <!-- Footer -->
                <div class="text-center py-4">
                    <p class="text-sm text-gray-600 mb-0">
                        &copy; {{ date('Y') }} Voting System. All rights reserved. |
                        powered by
                        <a href="https://yugeekreations.tech" target="_blank" rel="noopener noreferrer">
                            <img src="{{ asset('storage/images/logo.svg') }}" alt="Yugee" class="inline h-4 ms-1" style="height: 16px;">
                        </a>
                    </p>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
