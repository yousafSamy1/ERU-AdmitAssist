<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ERU Student Portal | Admission Advisor</title>

    <!-- Bootstrap 5 CDN for reliability -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <style>
        :root {
            --eru-navy: #003366;
            --eru-gold: #d4af37;
            --eru-red: #cc0000;
            --bg-light: #f8fafc;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .student-navbar {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 1.2rem 0;
        }

        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--eru-navy) !important;
        }

        .navbar-brand span {
            color: var(--eru-gold);
        }

        .nav-link {
            color: #64748b !important;
            font-weight: 500;
            padding: 0.5rem 1.5rem !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--eru-navy) !important;
        }

        .logout-btn {
            background: var(--eru-navy);
            color: white !important;
            border-radius: 50px;
            padding: 0.6rem 2rem !important;
            box-shadow: 0 4px 12px rgba(0, 51, 102, 0.2);
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        }

        .main-content {
            flex: 1;
            padding: 3rem 0;
        }

        footer {
            padding: 40px 0;
            background: white;
            border-top: 1px solid #e2e8f0;
        }

        /* RTL Helper */
        body.rtl { direction: rtl; text-align: right; }
        body.rtl .me-auto { margin-left: auto !important; margin-right: 0 !important; }
        body.rtl .ms-auto { margin-right: auto !important; margin-left: 0 !important; }
    </style>
</head>
<body id="app-body">

    <nav class="navbar navbar-expand-lg student-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('student.dashboard') }}">
                ERU <span>Portal</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        <i data-feather="message-circle"></i> AI Advisor
                    </a>
                    </li>
                    <li class="nav-item">
                    @php
                        $hasApp = Auth::user()->application;
                    @endphp
                    <a href="{{ $hasApp ? route('student.application.status') : route('student.application.apply') }}" class="nav-link {{ request()->routeIs('student.application.*') ? 'active' : '' }}">
                        <i data-feather="file-text"></i> {{ $hasApp ? 'Application Status' : 'Apply Now' }}
                    </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('student.profile') }}" class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                            <i data-feather="user"></i> My Profile
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <span class="me-4 d-none d-lg-inline text-muted" id="user-greeting">Hi, <strong>{{ Auth::user()->name }}</strong></span>
                    <form method="POST" action="{{ route('logout') }}" id="logoutForm">@csrf</form>
                    <a href="#" class="nav-link logout-btn" onclick="document.getElementById('logoutForm').submit()">
                        <i data-feather="log-out"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <p class="text-muted mb-0">© {{ date('Y') }} Egyptian Russian University - Admission System</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        feather.replace();
    </script>
    @stack('scripts')
</body>
</html>
