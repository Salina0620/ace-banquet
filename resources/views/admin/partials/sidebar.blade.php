<style>
    .sidebar {
        position: fixed;
        top: 90px;
        /* height of fixed navbar */
        left: 0;
        width: 250px;
        height: calc(100vh - 90px);
        /* full viewport height minus navbar */
        background-color: #F4F4F4;
        color: #333;
        border-right: 1px solid #ddd;
        overflow-y: auto;
        /* scroll if content is tall */
        padding: 1rem;
        z-index: 1020;
        /* ensure it is above content but below navbar if needed */
    }

    .sidebar .nav-link {
        color: #333;
        transition: background-color 0.3s, color 0.3s;
        padding: 10px 15px;
        border-radius: 6px;
    }

    .sidebar .nav-link:hover {
        background-color: #E0E0E0;
        color: #000;
    }

    .sidebar .nav-link.active {
        background-color: #FFFFFF;
        color: #000;
        font-weight: bold;
        border-left: 4px solid #333;
    }
</style>

<div class="sidebar p-3">
    <ul class="nav flex-column gap-2">
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/galleries*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}">
                <i class="bi bi-image me-2"></i> Gallery
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/rooms*') ? 'active' : '' }}" href="{{ route('admin.rooms.index') }}">
                <i class="bi bi-building me-2"></i> Rooms
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/events*') ? 'active' : '' }}" href="{{ route('admin.events.index') }}">
                <i class="bi bi-calender me-2"></i> Events
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/abouts*') ? 'active' : '' }}" href="{{ route('admin.abouts.index') }}">
                <i class="bi bi-info-circle me-2"></i> About Us
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/contacts*') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}">
                <i class="bi bi-telephone me-2"></i> Contact Details
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/venue_stats*') ? 'active' : '' }}" href="{{ route('admin.venue_stats.index') }}">
                <i class="bi bi-bar-chart-line me-2"></i> Venue Stats
            </a>
        </li>
    </ul>
</div>