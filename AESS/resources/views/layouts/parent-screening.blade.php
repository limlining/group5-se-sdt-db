<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Screening | AESS')</title>
    <link rel="stylesheet" href="{{ asset('assets/aess.css') }}">
    @stack('styles')
</head>
<body>

    <header class="aess-topbar">
        <div style="display:flex; align-items:center; gap:14px;">
            <button type="button" class="aess-mobile-menu-btn" id="mobileSidebarToggle" aria-label="Toggle Menu">☰</button>
            <a href="{{ route('parent.dashboard') }}" class="aess-brand">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </a>
        </div>

        <div class="aess-topbar-right">
            <span class="aess-mode-label">Parent mode</span>
            <a href="{{ route('parent.home') }}" class="aess-switch-link">Switch mode</a>
            <a href="{{ route('parent.notifications') }}" title="Reminder &amp; Alerts" aria-label="Reminder and Alerts" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; color:#333; text-decoration:none; font-size:17px;">🔔</a>
            <a href="{{ route('parent.notifications.settings') }}" title="Reminder Settings" aria-label="Reminder Settings" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; color:#333; text-decoration:none; font-size:17px;">⚙</a>
        </div>
    </header>

    <div class="aess-shell">
        <aside class="aess-sidebar" id="aessSidebar">
            <p class="aess-sidebar-heading">YOUR WORKSPACE</p>

            <nav class="aess-nav">
                <a href="{{ route('parent.home') }}" class="aess-nav-link">
                    <svg viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1z"/></svg>
                    <span>Main</span>
                </a>

                <a href="{{ route('parent.dashboard') }}" class="aess-nav-link">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Parent Dashboard</span>
                </a>

                <a href="{{ route('parent.record-voice') }}" class="aess-nav-link">
                    <svg viewBox="0 0 24 24"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="17" y1="9" x2="17" y2="15"/><line x1="14" y1="12" x2="20" y2="12"/></svg>
                    <span>Parent Voice</span>
                </a>

                <a href="{{ route('parent.screening') }}" class="aess-nav-link {{ request()->routeIs('parent.screening*', 'parent.reports*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="12" y2="16"/></svg>
                    <span>Report</span>
                </a>

                <a href="{{ route('parent.notifications') }}" class="aess-nav-link {{ request()->routeIs('parent.notifications*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                    <span>Notifications</span>
                </a>

                <a href="{{ route('parent.child-profile.create') }}" class="aess-nav-link">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    <span>Child Profile</span>
                </a>

                <a href="{{ route('parent.profile') }}" class="aess-nav-link">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <span>BPPOKU Profile</span>
                </a>
            </nav>

            <div class="aess-sidebar-footer">
                <a href="{{ route('child.communication') }}">Child mode</a>
                <a href="{{ route('parent.dashboard') }}">Parent mode</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Log out</button>
                </form>
            </div>
        </aside>

        <main class="aess-main @yield('main_bg', 'bg-lavender')">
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
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
