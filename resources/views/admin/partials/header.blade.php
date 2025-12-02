<nav class="navbar navbar-expand-lg fixed-top" style="background-color:rgb(245, 244, 240) ; border-bottom: 1px solid #ddd;">
    <div class="container-fluid">
        <!-- Brand / Logo -->
        <a class="navbar-brand fw-bold text-dark d-flex align-items-center" href="{{ route('admin.dashboard') }}">
            <img src="/images/ACE BANQUET LOGO.png" alt="Logo" style="height: 80px; width: 110px;" class="me-2" />
        </a>


        <!-- Right side -->
        <div class="d-flex ms-auto align-items-center">
            <!-- Admin Name -->
            <span class="me-3 text-dark">
                Welcome, {{ auth('admin')->user()->name ?? 'Admin' }}
            </span>

            <!-- Logout Form -->
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>