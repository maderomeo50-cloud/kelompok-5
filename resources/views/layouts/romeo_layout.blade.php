<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Made Romeo | Portofolio & Profil')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN (mendukung utility class gelap & glassmorphism) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        slatebg: '#0b0f19',
                        cardbg: '#111827',
                        limeaccent: '#a3e635',
                    }
                }
            }
        }
    </script>

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Muat otomatis file CSS lokal di public/css/ jika ada -->
    @if(file_exists(public_path('css/style.css')))
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @endif
    @if(file_exists(public_path('css/romeo.css')))
        <link rel="stylesheet" href="{{ asset('css/romeo.css') }}">
    @endif

    <style>
        :root {
            --bg-primary: #0b0f19;
            --bg-secondary: #111827;
            --accent-lime: #a3e635;
            --accent-lime-hover: #bef264;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --glass-bg: rgba(17, 24, 39, 0.75);
            --glass-border: rgba(255, 255, 255, 0.08);
        }

        body {
            background-color: var(--bg-primary) !important;
            background-image: 
                radial-gradient(circle at 15% 15%, rgba(163, 230, 53, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(56, 189, 248, 0.06) 0%, transparent 45%);
            color: var(--text-main) !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .navbar-glass {
            background: rgba(11, 15, 25, 0.85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--glass-border);
            padding: 0.9rem 0;
        }

        .brand-logo {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--text-main);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .brand-logo span {
            color: var(--accent-lime);
        }

        .nav-link-custom {
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.92rem;
            text-decoration: none;
            padding: 0.45rem 0.9rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: var(--accent-lime);
            background: rgba(163, 230, 53, 0.1);
        }

        .glass-card, .card {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border) !important;
            border-radius: 1rem;
            color: var(--text-main) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        }

        .btn-lime {
            background-color: var(--accent-lime);
            color: #0b0f19;
            font-weight: 700;
            border: none;
            border-radius: 0.6rem;
            padding: 0.55rem 1.2rem;
            transition: all 0.2s ease;
        }

        .btn-lime:hover {
            background-color: var(--accent-lime-hover);
            color: #0b0f19;
            transform: translateY(-1px);
        }

        main {
            flex: 1;
            padding-top: 2rem;
            padding-bottom: 3rem;
        }

        footer {
            background: rgba(11, 15, 25, 0.9);
            border-top: 1px solid var(--glass-border);
            color: var(--text-muted);
            font-size: 0.85rem;
            padding: 1.25rem 0;
        }
    </style>

    <!-- Mendukung semua kemungkinan nama section/stack CSS dari romeo.blade.php -->
    @yield('styles')
    @yield('style')
    @yield('css')
    @stack('styles')
    @stack('css')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-glass sticky-top">
        <div class="container">
            <a class="brand-logo" href="{{ url('/') }}">
                <i class="bi bi-terminal-fill" style="color: #a3e635;"></i>
                Made<span>Romeo</span>
            </a>

            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarRomeo">
                <i class="bi bi-list fs-3"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarRomeo">
                <ul class="navbar-nav align-items-lg-center gap-2 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link-custom" href="{{ url('/') }}">Portal Kelompok 5</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom active" href="{{ url('/romeo') }}">Profil Romeo</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-lime btn-sm ms-lg-2" href="https://github.com/maderomeo50-cloud" target="_blank">
                            <i class="bi bi-github me-1"></i> GitHub
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div>
                &copy; {{ date('Y') }} <strong class="text-white">Made Romeo</strong> (NIM 2413231023) &mdash; Informatika UHN I Gusti Bagus Sugriwa Denpasar
            </div>
            <div>
                Kelompok 5 &bull; <span style="color: #a3e635;">WRB.Store Project</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
    @stack('scripts')
</body>
</html> 