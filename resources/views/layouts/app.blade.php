<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SmartCard') }}</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        #app { flex: 1 0 auto; }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .navbar-brand {
            font-weight: 700;
            color: #4361ee !important;
        }

        .user-avatar {
            width: 35px; height: 35px; background: #4361ee; color: white;
            display: flex; align-items: center; justify-content: center;
            border-radius: 10px; font-weight: bold; margin-right: 10px;
        }

        /* Estilos del Dropdown mejorados */
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-radius: 15px;
            padding: 10px;
            min-width: 220px;
            margin-top: 10px !important;
        }

        .dropdown-item { border-radius: 8px; padding: 10px 15px; font-weight: 500; }
        .dropdown-item:hover { background-color: #f0f3ff; color: #4361ee; }

        .role-badge {
            font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;
            background: #eef2ff; color: #4361ee; padding: 3px 8px; border-radius: 5px;
        }

        .footer-custom {
            flex-shrink: 0;
            background-color: #ffffff;
            border-top: 1px solid rgba(0,0,0,0.05);
            padding: 60px 0 30px;
            width: 100%;
        }

        .footer-logo { font-weight: 700; color: #4361ee; text-decoration: none; font-size: 1.2rem; }
        .footer-link { color: #64748b; text-decoration: none; font-size: 0.9rem; }
        .footer-link:hover { color: #4361ee; }
        .footer-title { font-size: 0.85rem; font-weight: 700; text-transform: uppercase; color: #1e293b; margin-bottom: 20px; }

        .copyright-bar { border-top: 1px solid #f1f5f9; margin-top: 40px; padding-top: 20px; font-size: 0.8rem; color: #94a3b8; }

        .online-dot {
            height: 8px; width: 8px; background-color: #10b981;
            border-radius: 50%; display: inline-block; margin-right: 5px;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
        }

        /* Animación de entrada */
        .animate { animation-duration: 0.2s; animation-fill-mode: both; }
        @keyframes slideIn {
            0% { transform: translateY(1rem); opacity: 0; }
            100% { transform: translateY(0rem); opacity: 1; }
        }
        .slideIn { animation-name: slideIn; }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light navbar-custom sticky-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                    <i class="fas fa-id-card-alt me-2"></i>
                    SmartCard
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link fw-semibold" href="{{ route('login') }}">{{ __('Acceder') }}</a>
                                </li>
                            @endif
                        @else
                            @php
                                $userRole = Auth::user()->roles->first()->name ?? 'Usuario';
                                $initial = strtoupper(substr(Auth::user()->name, 0, 1));
                            @endphp
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="user-avatar shadow-sm">{{ $initial }}</div>
                                    <span class="fw-bold text-dark">{{ Auth::user()->name }}</span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end shadow animate slideIn" aria-labelledby="navbarDropdown">
                                    <div class="px-3 py-2 border-bottom mb-2">
                                        <div class="fw-bold text-dark small">{{ Auth::user()->name }}</div>
                                        <div class="role-badge mt-1 d-inline-block">{{ $userRole }}</div>
                                    </div>

                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user-circle me-2 opacity-50"></i> Mi Perfil
                                    </a>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-cog me-2 opacity-50"></i> Ajustes
                                    </a>

                                    <div class="dropdown-divider"></div>

                                    <a class="dropdown-item text-danger fw-bold" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Cerrar sesión
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-5">
            @yield('content')
        </main>
    </div>

    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0 text-center text-lg-start">
                    <a class="footer-logo d-flex align-items-center mb-3 justify-content-center justify-content-lg-start" href="#">
                        <i class="fas fa-id-card-alt me-2"></i>
                        SmartCard
                    </a>
                    <p class="text-muted small">
                        Sistema integral para la gestión, diseño y emisión de carnets en PVC.
                    </p>
                </div>

                <div class="col-6 col-lg-2 offset-lg-2 mb-4 text-center text-lg-start">
                    <h6 class="footer-title">Sistema</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="footer-link">Dashboard</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 text-center text-lg-end">
                    <h6 class="footer-title">Servidor</h6>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 border border-success border-opacity-10" style="border-radius: 12px;">
                        <span class="online-dot"></span> En línea
                    </span>
                </div>
            </div>
        </div>
    </footer>

   @vite(['resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl)
            });
        });
    </script>
</body>
</html>
