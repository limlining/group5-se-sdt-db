<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NGO Admin Panel | AESS')</title>
    <link rel="stylesheet" href="{{ asset('assets/aess.css') }}">
    @stack('styles')
</head>
<body>

    <header class="aess-topbar">
        <div style="display:flex; align-items:center; gap:14px;">
            <button type="button" class="aess-mobile-menu-btn" id="mobileSidebarToggle" aria-label="Toggle Menu">☰</button>
            <a href="{{ route('admin.dashboard') }}" class="aess-brand">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </a>
        </div>

        <div class="aess-topbar-right">
            <span class="aess-mode-label">NGO mode</span>
            <a href="{{ url('/') }}" class="aess-switch-link">Switch mode</a>

            <a href="{{ route('admin.high-risk') }}" class="aess-icon-btn" title="High Risk Alerts" aria-label="High Risk Alerts">
                <svg viewBox="0 0 24 24">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10.3 21a2 2 0 0 0 3.4 0"/>
                </svg>
            </a>

            <a href="{{ route('admin.questions') }}" class="aess-icon-btn" title="Screening Questions" aria-label="Screening Questions">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
            </a>

            <span class="aess-icon-btn" title="Signed in as {{ session('admin_username', 'admin') }}">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <circle cx="12" cy="10" r="3"/>
                    <path d="M7 18.5c1.3-2 3-3 5-3s3.7 1 5 3"/>
                </svg>
            </span>
        </div>
    </header>

    <div class="aess-shell">
        <aside class="aess-sidebar" id="aessSidebar">
            <p class="aess-sidebar-heading">NGO WORKSPACE</p>

            @php $activeNav = $activeNav ?? ''; @endphp

            <nav class="aess-nav">
                <a href="{{ route('admin.dashboard') }}" class="aess-nav-link {{ $activeNav === 'dashboard' ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.reports') }}" class="aess-nav-link {{ $activeNav === 'reports' ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="8" y1="13" x2="16" y2="13"/>
                        <line x1="8" y1="17" x2="13" y2="17"/>
                    </svg>
                    <span>Report management</span>
                </a>

                <a href="{{ route('admin.high-risk') }}" class="aess-nav-link {{ $activeNav === 'high-risk' ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24">
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                        <line x1="12" y1="9" x2="12" y2="13"/>
                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                    <span>High risk children</span>
                </a>

                <a href="{{ route('admin.questions') }}" class="aess-nav-link {{ $activeNav === 'questions' ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <line x1="8" y1="8" x2="16" y2="8"/>
                        <line x1="8" y1="12" x2="16" y2="12"/>
                        <line x1="8" y1="16" x2="13" y2="16"/>
                    </svg>
                    <span>Screening questions</span>
                </a>

                <a href="{{ route('admin.calendar') }}" class="aess-nav-link {{ $activeNav === 'calendar' ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>Calendar</span>
                </a>
            </nav>

            <div class="aess-sidebar-footer">
                <a href="{{ Auth::check() ? route('child.communication') : route('login') }}">Child mode</a>
                <a href="{{ Auth::check() ? route('parent.dashboard') : route('login') }}">Parent mode</a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Log out</button>
                </form>
            </div>
        </aside>

        <main class="aess-main bg-ngo">
            <div class="aess-content-wrap">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        (function() {
            const toggle = document.getElementById('mobileSidebarToggle');
            const sidebar = document.getElementById('aessSidebar');
            if (toggle && sidebar) {
                toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
                document.addEventListener('click', (e) => {
                    if (window.innerWidth <= 960 && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
                        sidebar.classList.remove('open');
                    }
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
