@auth
<nav class="sidebar">
    <a href="{{ url('/home') }}" class="sidebar-brand">
        <i class="bi bi-cpu-fill text-primary me-2"></i>
        <span>ADMIN HUB</span>
    </a>

    <div class="sidebar-menu">

        <ul class="nav flex-column gap-1 list-unstyled">
            <li class="nav-item">
                <a href="{{ url('/home') }}" class="nav-link-custom {{ Request::is('home') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-3"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link-custom {{ Request::is('users*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill me-3"></i> Manage Users
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('roles.index') }}" class="nav-link-custom {{ Request::is('roles*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock-fill me-3"></i> Manage Roles
                </a>
            </li>
            @can('role-list')
            <li class="nav-item">
                <a href="{{ route('permissions.index') }}" class="nav-link-custom {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                    <i class="bi bi-key-fill me-3"></i> Permission Manager
                </a>
            </li>
            @endcan

            <li class="nav-item">
                <a href="{{ route('products.index') }}" class="nav-link-custom {{ Request::is('products*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam-fill me-3"></i> Manage Products
                </a>
            </li>
        </ul>
    </div>
    
</nav>
@endauth