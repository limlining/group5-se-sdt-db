<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
<<<<<<< Updated upstream
    <title>@yield('title', 'Parent Workspace | AESS')</title>
=======
    <title>@yield('title', 'Screening | AESS')</title>
>>>>>>> Stashed changes
    <link rel="stylesheet" href="{{ asset('assets/aess.css') }}">
    @stack('styles')
</head>
<body>
<<<<<<< Updated upstream
    @php
        $shellUnread = 0;
        $shellChildren = [];
        $shellActiveChild = null;
        if (auth()->check()) {
            try {
                $uid = (int) auth()->id();
                $shellUnread = collect(\App\Services\AessDataStore::getReminders($uid))
                    ->where('is_read', false)
                    ->count();
                $shellChildren = \App\Services\AessDataStore::getChildrenForUser($uid);
                $shellActiveChild = \App\Services\AessDataStore::getActiveChild($uid);
            } catch (\Throwable $e) {
                $shellUnread = 0;
            }
        }
        $isMainMode = request()->routeIs('parent.home');
    @endphp
=======
>>>>>>> Stashed changes

    <header class="aess-topbar">
        <div style="display:flex; align-items:center; gap:14px;">
            <button type="button" class="aess-mobile-menu-btn" id="mobileSidebarToggle" aria-label="Toggle Menu">☰</button>
            <a href="{{ route('parent.dashboard') }}" class="aess-brand">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </a>
        </div>

        <div class="aess-topbar-right">
<<<<<<< Updated upstream
            @if (!empty($shellChildren))
                <form method="POST" action="{{ route('parent.active-child.switch') }}" style="display:inline-flex; align-items:center; gap:6px; margin:0; background:#f4f2ff; border:1px solid #dfdcfb; border-radius:999px; padding:4px 10px;">
                    @csrf
                    <span style="font-size:12px; font-weight:800; color:#4b3fe0;">👶</span>
                    <select name="child_id" onchange="this.form.submit()" aria-label="Select Active Child"
                            style="border:none; background:transparent; font-family:inherit; font-size:12.5px; font-weight:700; color:#2b2848; cursor:pointer; outline:none; padding-right:4px;">
                        @foreach ($shellChildren as $sc)
                            <option value="{{ $sc->child_id }}" {{ ($shellActiveChild && (int) $shellActiveChild->child_id === (int) $sc->child_id) ? 'selected' : '' }}>
                                {{ $sc->child_name }}
                            </option>
                        @endforeach
                    </select>
                    <a href="{{ route('parent.child-profile.create', ['mode' => 'new']) }}" title="Add Another Child"
                       style="display:inline-flex; align-items:center; justify-content:center; width:22px; height:22px; border-radius:50%; background:#5b4ef5; color:#fff; text-decoration:none; font-size:14px; font-weight:800; line-height:1;">+</a>
                </form>
            @endif

            <span class="aess-mode-label">{{ $isMainMode ? 'Main / Choose Mode' : 'Parent mode' }}</span>
            <a href="{{ route('parent.home') }}" class="aess-switch-link">⇄ Switch mode</a>

            <a href="{{ route('parent.notifications') }}" class="aess-icon-btn" title="Reminder &amp; Alerts" aria-label="Reminder and Alerts" style="position:relative;">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10 21h4"/>
                </svg>
                @if ($shellUnread > 0)
                    <span style="position:absolute; top:1px; right:1px; min-width:16px; height:16px; padding:0 4px; border-radius:999px; background:#e03131; color:#fff; font-size:10px; font-weight:800; display:inline-flex; align-items:center; justify-content:center;">{{ $shellUnread }}</span>
                @endif
            </a>

            <a href="{{ route('parent.notifications.settings') }}" class="aess-icon-btn" title="Reminder Settings" aria-label="Reminder Settings">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.08a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h.08a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.08a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
            </a>
=======
            <span class="aess-mode-label">Parent mode</span>
            <a href="{{ route('parent.home') }}" class="aess-switch-link">Switch mode</a>
            <a href="{{ route('parent.notifications') }}" title="Reminder &amp; Alerts" aria-label="Reminder and Alerts" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; color:#333; text-decoration:none; font-size:17px;">🔔</a>
            <a href="{{ route('parent.notifications.settings') }}" title="Reminder Settings" aria-label="Reminder Settings" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; color:#333; text-decoration:none; font-size:17px;">⚙</a>
>>>>>>> Stashed changes
        </div>
    </header>

    <div class="aess-shell">
        <aside class="aess-sidebar" id="aessSidebar">
            <p class="aess-sidebar-heading">YOUR WORKSPACE</p>

            <nav class="aess-nav">
<<<<<<< Updated upstream
                <a href="{{ route('parent.home') }}" class="aess-nav-link {{ request()->routeIs('parent.home') ? 'active' : '' }}">
=======
                <a href="{{ route('parent.home') }}" class="aess-nav-link">
>>>>>>> Stashed changes
                    <svg viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1z"/></svg>
                    <span>Main</span>
                </a>

<<<<<<< Updated upstream
                <a href="{{ route('parent.dashboard') }}" class="aess-nav-link {{ request()->routeIs('parent.dashboard') ? 'active' : '' }}">
=======
                <a href="{{ route('parent.dashboard') }}" class="aess-nav-link">
>>>>>>> Stashed changes
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Parent Dashboard</span>
                </a>

<<<<<<< Updated upstream
                <a href="{{ route('parent.screening') }}" class="aess-nav-link {{ request()->routeIs('parent.screening*', 'parent.reports*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="12" y2="16"/></svg>
                    <span>M-CHAT-R Screening</span>
                </a>

                <a href="{{ route('parent.record-voice') }}" class="aess-nav-link {{ request()->routeIs('parent.record-voice*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 5.5a9 9 0 0 1 0 13"/></svg>
                    <span>Parent Voice</span>
                </a>

                <a href="{{ route('parent.child-profile.create') }}" class="aess-nav-link {{ request()->routeIs('parent.child-profile*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    <span>Child Profile</span>
                </a>

                <a href="{{ route('parent.profile') }}" class="aess-nav-link {{ request()->routeIs('parent.profile*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <span>BPPOKU Profile</span>
                </a>

                <a href="{{ route('parent.notifications') }}" class="aess-nav-link {{ request()->routeIs('parent.notifications') ? 'active' : '' }}">
=======
                <a href="{{ route('parent.record-voice') }}" class="aess-nav-link">
                    <svg viewBox="0 0 24 24"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="17" y1="9" x2="17" y2="15"/><line x1="14" y1="12" x2="20" y2="12"/></svg>
                    <span>Parent Voice</span>
                </a>

                <a href="{{ route('parent.screening') }}" class="aess-nav-link {{ request()->routeIs('parent.screening*', 'parent.reports*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="12" y2="16"/></svg>
                    <span>Report</span>
                </a>

                <a href="{{ route('parent.notifications') }}" class="aess-nav-link {{ request()->routeIs('parent.notifications*') ? 'active' : '' }}">
>>>>>>> Stashed changes
                    <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                    <span>Notifications</span>
                </a>

<<<<<<< Updated upstream
                <a href="{{ route('parent.notifications.settings') }}" class="aess-nav-link {{ request()->routeIs('parent.notifications.settings*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.08a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h.08a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.08a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    <span>Reminder Settings</span>
                </a>
            </nav>

            <div class="aess-sidebar-footer" style="margin-top:auto;">
                <p class="aess-sidebar-heading" style="margin:0 0 8px 12px;">SWITCH MODE</p>
                <a href="{{ route('child.communication') }}">☺ Child Mode</a>
                <a href="{{ route('parent.home') }}">⇄ Choose Mode</a>

                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="logout-btn">↪ Log out</button>
=======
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
>>>>>>> Stashed changes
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
