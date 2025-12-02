<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Admin Panel')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        /* Fixed navbar height */
        :root {
            --navbar-height: 90px;
            --sidebar-width: 250px;
        }

        body {
            margin: 0;
            padding-top: var(--navbar-height);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fff;
        }

        /* Fixed Navbar */
        nav.navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--navbar-height);
            background-color: rgb(245, 244, 240);
            border-bottom: 1px solid #ddd;
            z-index: 1030; /* above everything */
            display: flex;
            align-items: center;
            padding: 0 1rem;
        }

        /* Fixed Sidebar */
        .sidebar {
            position: fixed;
            top: var(--navbar-height);
            left: 0;
            width: var(--sidebar-width);
            height: calc(100vh - var(--navbar-height));
            background-color: #F4F4F4;
            border-right: 1px solid #ddd;
            padding: 1rem;
            overflow-y: auto;
            color: #333;
            z-index: 1020;
        }

        .sidebar .nav-link {
            color: #333;
            transition: background-color 0.3s, color 0.3s;
            padding: 10px 15px;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }
        .sidebar .nav-link:hover {
            background-color: #E0E0E0;
            color: #000;
            text-decoration: none;
        }
        .sidebar .nav-link.active {
            background-color: #FFFFFF;
            color: #000;
            font-weight: bold;
            border-left: 4px solid #333;
        }

        /* Main content area with margin */
        main.main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: calc(100vh - var(--navbar-height));
            background-color: #fff;
        }

        /* Responsive: On smaller screens, sidebar can be toggled (optional) */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                border-right: none;
                border-bottom: 1px solid #ddd;
            }
            main.main-content {
                margin-left: 0;
                padding: 1rem;
            }
            nav.navbar {
                height: auto;
                padding: 0.5rem 1rem;
            }
        }
    </style>

    @yield('styles')
</head>
<body>

    {{-- Fixed Navbar --}}
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <!-- Logo + Brand -->
            <a class="navbar-brand fw-bold text-dark d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                <img src="/images/ACE BANQUET LOGO.png" alt="Logo" style="height: 80px; width: 110px;" class="me-2" />
                
            </a>

            <div class="d-flex ms-auto align-items-center">
                <span class="me-3 text-dark">
                    Welcome, {{ auth('admin')->user()->name ?? 'Admin' }}
                </span>

                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Fixed Sidebar --}}
    <div class="sidebar">
        @include('admin.partials.sidebar')
    </div>

    {{-- Main Content Area --}}
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>
</html>
