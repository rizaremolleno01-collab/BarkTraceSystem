<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BarkTrace')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #26734f;
            --sidebar-gray: #12362f;
            --bt-ink: #20372f;
            --bt-muted: #708078;
            --bt-border: #e3ebe5;
            --bt-canvas: #f3f7f4;
            --bt-brand-soft: #e8f3ec;
            --bs-primary: #26734f;
            --bs-primary-rgb: 38, 115, 79;
            --bs-body-color: var(--bt-ink);
            --bs-body-bg: var(--bt-canvas);
            --bs-border-color: var(--bt-border);
        }

        body {
            background: var(--bt-canvas);
            color: var(--bt-ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        #app-shell {
            min-height: 100vh;
        }

        .app-sidebar {
            position: sticky;
            top: 0;
            display: flex;
            width: 272px;
            height: 100vh;
            min-height: 100vh;
            flex-shrink: 0;
            flex-direction: column;
            overflow-y: auto;
            padding: .9rem !important;
            background:
                radial-gradient(circle at 0 0, rgba(91, 166, 124, .2), transparent 16rem),
                linear-gradient(180deg, #163f35 0%, #102e28 100%);
            color: #eaf3ed;
        }

        .app-brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .8rem .7rem 1.35rem;
            color: #fff !important;
            text-decoration: none;
        }

        .app-brand-mark,
        .app-topbar-mark {
            display: grid;
            width: 2.7rem;
            height: 2.7rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: .9rem;
            background: linear-gradient(145deg, #b6e2a8, #75c696);
            color: #153c30;
            font-size: 1.1rem;
            box-shadow: 0 .45rem 1rem rgba(0, 0, 0, .14);
        }

        .app-brand-title {
            display: block;
            font-size: 1.08rem;
            font-weight: 750;
            letter-spacing: -.025em;
        }

        .app-brand-subtitle {
            display: block;
            margin-top: .1rem;
            color: #b6cfc0;
            font-size: .68rem;
            letter-spacing: .04em;
        }

        .app-sidebar .nav {
            flex: 1 0 auto;
            gap: .2rem;
        }

        .app-sidebar a {
            color: #d7e5dc;
            text-decoration: none;
        }

        .app-sidebar .nav-heading {
            padding: 1rem .75rem .45rem;
            color: #91b5a0;
            font-size: .66rem;
            font-weight: 700;
            letter-spacing: .14em;
        }

        .app-sidebar .nav-link {
            position: relative;
            display: flex;
            min-height: 2.7rem;
            align-items: center;
            gap: .75rem;
            margin: 0;
            padding: .65rem .8rem;
            border-radius: .75rem;
            color: #d7e5dc;
            font-size: .9rem;
            font-weight: 500;
            transition: background-color .18s ease, color .18s ease, transform .18s ease;
        }

        .app-sidebar .nav-link > i {
            width: 1.15rem;
            color: #a8c9b4;
            text-align: center;
        }

        .app-sidebar .nav-link:hover,
        .app-sidebar .nav-link.active {
            background: rgba(179, 226, 168, .13);
            color: #fff;
        }

        .app-sidebar .nav-link:hover {
            transform: translateX(2px);
        }

        .app-sidebar .nav-link.active {
            box-shadow: inset 0 0 0 1px rgba(183, 226, 168, .14);
        }

        .app-sidebar .nav-link.active::before {
            position: absolute;
            top: .55rem;
            bottom: .55rem;
            left: .25rem;
            width: 3px;
            border-radius: 999px;
            background: #b9e38f;
            content: "";
        }

        .app-logout-form {
            margin-top: auto;
            padding-top: .7rem !important;
        }

        .app-logout-form .nav-link {
            border: 1px solid rgba(255, 255, 255, .1) !important;
            background: rgba(255, 255, 255, .04) !important;
        }

        .app-logout-form .nav-link:hover {
            background: rgba(255, 255, 255, .1) !important;
        }

        .app-user-card {
            display: flex;
            align-items: center;
            gap: .7rem;
            margin: .9rem .15rem .15rem;
            padding: .75rem;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: .9rem;
            background: rgba(255, 255, 255, .055);
        }

        .app-user-avatar,
        .app-topbar-avatar {
            display: grid;
            width: 2.35rem;
            height: 2.35rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 50%;
            background: rgba(196, 230, 199, .16);
            color: #dbf0d7;
        }

        .app-user-name {
            display: block;
            overflow: hidden;
            color: #fff;
            font-size: .8rem;
            font-weight: 650;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .app-user-role {
            display: block;
            margin-top: .1rem;
            color: #a8c5b3;
            font-size: .68rem;
        }

        .app-content {
            min-width: 0;
            flex: 1 1 auto;
        }

        .app-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            min-height: 4.5rem;
            justify-content: space-between;
            border-bottom: 1px solid rgba(221, 231, 224, .9);
            background: rgba(255, 255, 255, .92);
            padding: .65rem 1.5rem;
            backdrop-filter: blur(14px);
        }

        .app-topbar-mark {
            width: 2.35rem;
            height: 2.35rem;
            border-radius: .75rem;
            font-size: .95rem;
        }

        .app-topbar-kicker {
            display: block;
            color: var(--bt-muted);
            font-size: .63rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .app-topbar-title {
            color: var(--bt-ink);
            font-size: .87rem;
            font-weight: 700;
        }

        .app-topbar-user {
            display: flex;
            align-items: center;
            gap: .6rem;
            color: var(--bt-ink);
            text-decoration: none;
        }

        .app-topbar-avatar {
            background: var(--bt-brand-soft);
            color: var(--primary-green);
        }

        .app-topbar-user-name {
            display: block;
            font-size: .82rem;
            font-weight: 650;
        }

        .app-topbar-user-label {
            display: block;
            color: var(--bt-muted);
            font-size: .68rem;
        }

        .app-content main {
            min-height: calc(100vh - 4.5rem);
        }

        .app-content main h1 {
            color: var(--bt-ink);
            font-weight: 750;
            letter-spacing: -.035em;
        }

        .card {
            border: 1px solid var(--bt-border);
            border-radius: 1rem;
            background: #fff;
        }

        .card.shadow-sm {
            box-shadow: 0 .6rem 1.8rem rgba(30, 65, 47, .055) !important;
        }

        .card-header {
            border-bottom-color: var(--bt-border);
            background: #fff;
            padding: 1rem 1.2rem;
        }

        .stat-card {
            border-left: .25rem solid var(--primary-green);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 1rem 2rem rgba(30, 65, 47, .1) !important;
        }

        .stat-card .card-body > i {
            display: grid;
            width: 3.2rem;
            height: 3.2rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 1rem;
            background: var(--bt-brand-soft);
            font-size: 1.25rem !important;
        }

        .table {
            --bs-table-color: var(--bt-ink);
            --bs-table-border-color: var(--bt-border);
            margin-bottom: 0;
        }

        .table > :not(caption) > * > * {
            padding: .9rem .85rem;
        }

        .table thead th {
            background: #f5f8f6;
            color: #63736a;
            font-size: .72rem;
            font-weight: 750;
            letter-spacing: .075em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody tr {
            transition: background-color .15s ease;
        }

        .table-hover > tbody > tr:hover > * {
            --bs-table-bg-state: #f3f8f4;
        }

        .form-label {
            margin-bottom: .45rem;
            color: #385044;
            font-size: .86rem;
            font-weight: 650;
        }

        .form-control,
        .form-select {
            min-height: 2.75rem;
            border-color: #dce6df;
            border-radius: .7rem;
            color: var(--bt-ink);
        }

        textarea.form-control {
            min-height: auto;
        }

        .form-control:focus,
        .form-select:focus,
        .form-check-input:focus {
            border-color: #76ad8c;
            box-shadow: 0 0 0 .22rem rgba(38, 115, 79, .13);
        }

        .form-check-input:checked {
            border-color: var(--primary-green);
            background-color: var(--primary-green);
        }

        .btn {
            border-radius: .7rem;
            font-weight: 650;
            transition: transform .16s ease, box-shadow .16s ease, background-color .16s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            --bs-btn-bg: var(--primary-green);
            --bs-btn-border-color: var(--primary-green);
            --bs-btn-hover-bg: #1d5e40;
            --bs-btn-hover-border-color: #1d5e40;
            --bs-btn-active-bg: #194f37;
            --bs-btn-active-border-color: #194f37;
        }

        .btn-outline-primary {
            --bs-btn-color: var(--primary-green);
            --bs-btn-border-color: #a5c9b2;
            --bs-btn-hover-bg: var(--primary-green);
            --bs-btn-hover-border-color: var(--primary-green);
            --bs-btn-hover-color: #fff;
        }

        .text-primary {
            color: var(--primary-green) !important;
        }

        .badge {
            font-weight: 650;
            letter-spacing: .01em;
        }

        .alert {
            border-radius: .85rem;
        }

        .pagination {
            gap: .3rem;
        }

        .page-link {
            border-color: var(--bt-border);
            border-radius: .55rem !important;
            color: var(--primary-green);
        }

        .page-item.active .page-link {
            border-color: var(--primary-green);
            background: var(--primary-green);
        }

        .confirmation-modal .modal-content {
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 1.5rem 4rem rgba(20, 35, 29, .24);
        }

        .confirmation-modal-icon {
            display: grid;
            width: 3.25rem;
            height: 3.25rem;
            margin: 0 auto 1rem;
            place-items: center;
            border-radius: 50%;
            background: #fff0ed;
            color: #b02a37;
            font-size: 1.25rem;
        }

        @media (max-width: 991.98px) {
            #app-shell {
                display: block !important;
            }

            .app-sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: 0;
                padding: .7rem .8rem .4rem !important;
            }

            .app-brand {
                padding: .3rem .5rem .75rem;
            }

            .app-brand-subtitle,
            .app-user-card {
                display: none;
            }

            .app-sidebar .nav {
                flex-direction: row !important;
                flex-wrap: nowrap;
                overflow-x: auto;
                gap: .3rem;
                padding-bottom: .35rem;
                scrollbar-width: thin;
            }

            .app-sidebar .nav-heading {
                display: none;
            }

            .app-sidebar .nav-link {
                flex: 0 0 auto;
                min-height: 2.45rem;
                padding: .55rem .7rem;
                font-size: .82rem;
                white-space: nowrap;
            }

            .app-sidebar .nav-link.active::before {
                top: auto;
                right: .6rem;
                bottom: .15rem;
                left: .6rem;
                width: auto;
                height: 2px;
            }

            .app-logout-form {
                margin-top: 0;
                padding: 0 !important;
            }

            .app-topbar {
                position: relative;
                min-height: 4rem;
                padding: .55rem 1rem;
            }
        }

        @media (max-width: 767.98px) {
            .app-content main {
                min-height: calc(100vh - 8rem);
                padding: 1.1rem !important;
            }

            .app-topbar-mark {
                display: none;
            }

            .app-topbar-title {
                font-size: .77rem;
            }

            .app-topbar-user-name {
                max-width: 7rem;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .table > :not(caption) > * > * {
                padding: .75rem .65rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
@auth
    <div id="app-shell" class="d-flex">
        <aside class="app-sidebar p-2">
            <a class="app-brand" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.home') }}">
                <span class="app-brand-mark"><i class="fa-solid fa-paw" aria-hidden="true"></i></span>
                <span>
                    <span class="app-brand-title">BarkTrace</span>
                    <span class="app-brand-subtitle">A better home for every dog</span>
                </span>
            </a>
            <nav class="nav flex-column">
                @if(auth()->user()->isAdmin())
                    <span class="nav-heading">ADMINISTRATION</span>
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i><span>Dashboard</span></a>
                    <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span>Reports</span></a>
                    <a class="nav-link {{ request()->routeIs('dogs.index', 'dogs.create', 'dogs.edit', 'dogs.archived') ? 'active' : '' }}" href="{{ route('dogs.index') }}"><i class="fa-solid fa-dog" aria-hidden="true"></i><span>Dog Management</span></a>
                    <a class="nav-link" href="{{ route('dogs.create') }}"><i class="fa-solid fa-circle-plus" aria-hidden="true"></i><span>Add New Dog</span></a>
                    <a class="nav-link {{ request()->routeIs('impounds.*') ? 'active' : '' }}" href="{{ route('impounds.index') }}"><i class="fa-solid fa-house-lock" aria-hidden="true"></i><span>Impound Records</span></a>
                    <a class="nav-link {{ request()->routeIs('adoptions.admin.*', 'adoptions.approve', 'adoptions.reject') ? 'active' : '' }}" href="{{ route('adoptions.admin.index') }}"><i class="fa-solid fa-file-circle-question" aria-hidden="true"></i><span>Adoption Requests</span></a>
                    <a class="nav-link {{ request()->routeIs('adoptions.records') ? 'active' : '' }}" href="{{ route('adoptions.records') }}"><i class="fa-solid fa-heart" aria-hidden="true"></i><span>Adoption Records</span></a>
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="fa-solid fa-users" aria-hidden="true"></i><span>User Management</span></a>
                    <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}"><i class="fa-solid fa-id-badge" aria-hidden="true"></i><span>Employee List</span></a>
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><i class="fa-solid fa-user-gear" aria-hidden="true"></i><span>My Profile</span></a>
                @else
                    <span class="nav-heading">USER MENU</span>
                    <a class="nav-link {{ request()->routeIs('user.home') ? 'active' : '' }}" href="{{ route('user.home') }}"><i class="fa-solid fa-house" aria-hidden="true"></i><span>Home</span></a>
                    <a class="nav-link {{ request()->routeIs('dogs.available', 'dogs.public-show') ? 'active' : '' }}" href="{{ route('dogs.available') }}"><i class="fa-solid fa-dog" aria-hidden="true"></i><span>Available Dogs</span></a>
                    <a class="nav-link {{ request()->routeIs('adoptions.mine') ? 'active' : '' }}" href="{{ route('adoptions.mine') }}"><i class="fa-solid fa-file-signature" aria-hidden="true"></i><span>My Adoption Requests</span></a>
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><i class="fa-solid fa-user-gear" aria-hidden="true"></i><span>My Profile</span></a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="app-logout-form">
                    @csrf
                    <button class="nav-link text-start w-100" type="submit"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i><span>Logout</span></button>
                </form>
            </nav>
            <div class="app-user-card">
                <span class="app-user-avatar"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                <span class="overflow-hidden">
                    <span class="app-user-name">{{ auth()->user()->full_name }}</span>
                    <span class="app-user-role">{{ ucfirst(auth()->user()->role) }} account</span>
                </span>
            </div>
        </aside>
        <div class="app-content flex-grow-1">
            <nav class="navbar app-topbar">
                <div class="d-flex align-items-center gap-3">
                    <span class="app-topbar-mark"><i class="fa-solid fa-paw" aria-hidden="true"></i></span>
                    <div>
                        <span class="app-topbar-kicker">Shelter workspace</span>
                        <span class="app-topbar-title">BarkTrace Dog Adoption System</span>
                    </div>
                </div>
                <a class="app-topbar-user" href="{{ route('profile.edit') }}">
                    <span class="app-topbar-avatar"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                    <span>
                        <span class="app-topbar-user-name">{{ auth()->user()->full_name }}</span>
                        <span class="app-topbar-user-label">View profile</span>
                    </span>
                </a>
            </nav>
            <main class="container-fluid py-4 px-3 px-lg-4">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>
@else
    <nav class="navbar navbar-expand bg-white border-bottom public-navbar">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('home') }}"><i class="fa-solid fa-paw text-primary me-2"></i>BarkTrace</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('dogs.available') }}">Available Dogs</a>
                <a class="nav-link" href="{{ route('login') }}">Login</a>
                <a class="nav-link" href="{{ route('register') }}">Register</a>
            </div>
        </div>
    </nav>
    <main class="@yield('main-class', 'container py-4')">
        @include('partials.flash')
        @yield('content')
    </main>
@endauth
<div class="modal fade confirmation-modal" id="action-confirmation-modal" tabindex="-1" aria-labelledby="action-confirmation-title" aria-describedby="action-confirmation-message" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="confirmation-modal-icon"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></div>
                <h2 class="h5 fw-bold mb-2" id="action-confirmation-title">Are you sure?</h2>
                <p class="text-secondary mb-0" id="action-confirmation-message"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button class="btn btn-light rounded-pill px-4" type="button" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger rounded-pill px-4" type="button" data-confirmation-submit>Confirm</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const confirmationModalElement = document.getElementById('action-confirmation-modal');
    const confirmationModal = bootstrap.Modal.getOrCreateInstance(confirmationModalElement);
    const confirmationMessage = document.getElementById('action-confirmation-message');
    const confirmationSubmit = confirmationModalElement.querySelector('[data-confirmation-submit]');
    let pendingConfirmationForm = null;
    let pendingConfirmationTrigger = null;

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.dataset.confirmMessage) {
            return;
        }

        event.preventDefault();
        pendingConfirmationForm = form;
        pendingConfirmationTrigger = event.submitter instanceof HTMLElement
            ? event.submitter
            : form.querySelector('button[type="submit"], input[type="submit"]');
        confirmationMessage.textContent = form.dataset.confirmMessage;
        confirmationModal.show();
    });

    confirmationSubmit.addEventListener('click', () => {
        if (!pendingConfirmationForm) {
            return;
        }

        const form = pendingConfirmationForm;
        pendingConfirmationForm = null;
        confirmationModal.hide();
        HTMLFormElement.prototype.submit.call(form);
    });

    confirmationModalElement.addEventListener('hidden.bs.modal', () => {
        pendingConfirmationForm = null;
        pendingConfirmationTrigger = null;
    });

    confirmationModalElement.addEventListener('hide.bs.modal', () => {
        const trigger = pendingConfirmationTrigger;

        if (trigger) {
            setTimeout(() => trigger.focus(), 0);
        }
    });
</script>
@stack('scripts')
</body>
</html>
