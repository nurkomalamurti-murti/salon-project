<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Data Pelanggan Salon')</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --salon-bg: #fff7fa;
            --salon-pink-light: #fce4ec;
            --salon-pink-mid: #f8bbd0;
            --salon-pink-border: #f3c6d7;
            --salon-pink-primary: #d63384;
            --salon-pink-hover: #b8246e;
            --salon-pink-dark: #7a1c47;
            --salon-text: #3a2b32;
        }

        body {
            background: linear-gradient(180deg, var(--salon-bg) 0%, #ffffff 65%);
            color: var(--salon-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .salon-navbar {
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
            border-bottom: 1px solid var(--salon-pink-border);
        }

        .salon-navbar .navbar-brand {
            color: var(--salon-pink-dark);
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .salon-navbar .nav-link {
            color: var(--salon-pink-dark);
            font-weight: 500;
            border-radius: 0.5rem;
            padding: 0.45rem 0.85rem;
            transition: background-color 0.2s ease;
        }

        .salon-navbar .nav-link:hover,
        .salon-navbar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.72);
            color: var(--salon-pink-primary);
        }

        .salon-card {
            background-color: #ffffff;
            border: 1px solid var(--salon-pink-border);
            border-radius: 1rem;
            box-shadow: 0 8px 24px rgba(214, 51, 132, 0.06);
        }

        .salon-stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #fff0f6 100%);
            border: 1px solid var(--salon-pink-border);
            border-radius: 1rem;
        }

        .btn-salon {
            background-color: var(--salon-pink-primary);
            border-color: var(--salon-pink-primary);
            color: #ffffff;
            font-weight: 500;
        }

        .btn-salon:hover,
        .btn-salon:focus {
            background-color: var(--salon-pink-hover);
            border-color: var(--salon-pink-hover);
            color: #ffffff;
        }

        .btn-salon-outline {
            background-color: #ffffff;
            border-color: var(--salon-pink-primary);
            color: var(--salon-pink-primary);
            font-weight: 500;
        }

        .btn-salon-outline:hover {
            background-color: var(--salon-pink-light);
            border-color: var(--salon-pink-hover);
            color: var(--salon-pink-dark);
        }

        .table-salon thead th {
            background-color: var(--salon-pink-light);
            color: var(--salon-pink-dark);
            border-bottom: 2px solid var(--salon-pink-mid);
            font-weight: 600;
            white-space: nowrap;
        }

        .table-salon tbody tr:hover {
            background-color: #fff9fb;
        }

        .badge-pink {
            background-color: #fde2ec;
            color: #9d174d;
            border: 1px solid #f8bbd0;
        }

        .badge-blue-soft {
            background-color: #eef4ff;
            color: #2c4b8f;
            border: 1px solid #cfe0ff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #e685b5;
            box-shadow: 0 0 0 0.25rem rgba(214, 51, 132, 0.16);
        }

        .pagination .page-link {
            color: var(--salon-pink-dark);
            border-color: var(--salon-pink-border);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--salon-pink-primary);
            border-color: var(--salon-pink-primary);
            color: #ffffff;
        }

        footer {
            margin-top: auto;
            border-top: 1px solid var(--salon-pink-border);
            background-color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg salon-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('pelanggan.index') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-danger shadow-sm" style="width: 36px; height: 36px;">
                    <i class="bi bi-scissors" style="color: var(--salon-pink-primary);"></i>
                </span>
                <span>Salon Cantik &mdash; Data Pelanggan</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#salonNavbar" aria-controls="salonNavbar" aria-expanded="false" aria-label="Toggle navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="salonNavbar">
                <ul class="navbar-nav ms-auto gap-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.index') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                            <i class="bi bi-people me-1"></i>Daftar Pelanggan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.create') ? 'active' : '' }}" href="{{ route('pelanggan.create') }}">
                            <i class="bi bi-person-plus me-1"></i>Tambah Pelanggan
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="py-3 text-center text-muted small">
        <div class="container">
            &copy; {{ date('Y') }} Sistem Informasi Data Pelanggan Salon &bull; Laravel 12
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
