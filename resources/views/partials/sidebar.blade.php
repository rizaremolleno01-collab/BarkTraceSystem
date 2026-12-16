<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">CORE</div>
                    <a class="nav-link {{ request()->routeIs('admin.dashboard', 'dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                        My Profile
                    </a>

                    <div class="sb-sidenav-menu-heading">MANAGEMENT</div>

                    @if(Auth::check() && Auth::user()->usertype === 'admin')
                        <a class="nav-link {{ request()->routeIs('users.index', 'users.create', 'users.edit') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                            User Management
                        </a>
                        <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-id-badge"></i></div>
                            Employee List
                        </a>
                        <a class="nav-link {{ request()->routeIs('dogs.*') ? 'active' : '' }}" href="{{ route('dogs.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-dog"></i></div>
                            Impounded Dogs
                        </a>
                        <a class="nav-link {{ request()->routeIs('users.archived') ? 'active' : '' }}" href="{{ route('users.archived') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-trash"></i></div>
                            Trash
                        </a>
                    @else
                        <a class="nav-link {{ request()->routeIs('dogs.*') ? 'active' : '' }}" href="{{ route('dogs.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-dog"></i></div>
                            Impounded Dogs
                        </a>
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                            User Management
                        </a>
                        <a class="nav-link" href="#">
                            <div class="sb-nav-link-icon"><i class="fas fa-trash"></i></div>
                            Trash
                        </a>
                    @endif
                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Logged in as:</div>
                {{ Auth::check() && Auth::user()->usertype === 'admin' ? 'Administrator' : (Auth::user()->username ?? 'Administrator') }}
            </div>
        </nav>
    </div>
</div>
