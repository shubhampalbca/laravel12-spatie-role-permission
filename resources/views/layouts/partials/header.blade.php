@auth
<header class="top-header border-bottom bg-white py-2 px-4 shadow-sm">
    <div class="d-flex justify-content-end align-items-center w-100">
        <div class="dropdown">
            <a class="nav-link dropdown-toggle fw-bold text-dark d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="avatar-sm me-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span>{{ Auth::user()->name }}</span>
            </a>

            <div class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <div class="px-3 py-2 border-bottom mb-2 bg-light">
                    <small class="text-muted d-block">Signed in as:</small>
                    <span class="fw-bold small text-truncate d-block" style="max-width: 150px;">{{ Auth::user()->email }}</span>
                </div>

                <a class="dropdown-item py-2" href="#">
                    <i class="bi bi-person me-2"></i> Profile Settings
                </a>

                <div class="dropdown-divider"></div>

                <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</header>
@endauth