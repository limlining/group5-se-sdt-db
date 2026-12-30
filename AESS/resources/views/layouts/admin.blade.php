<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NGO Admin Panel | AESS')</title>
    <link rel="stylesheet" href="{{ asset('assets/aess.css') }}">
<<<<<<< Updated upstream
    <style>
        .cal-trigger-wrap { position: relative; display: inline-flex; align-items: center; }
        .cal-trigger-btn {
            display: inline-flex; align-items: center; gap: 6px;
            background: #f3f1ff; color: #4b3fe0; border: 1px solid #dfdcfb;
            border-radius: 999px; padding: 6px 13px; font-size: 12.5px; font-weight: 700;
            font-family: inherit; cursor: pointer; transition: background 0.15s, color 0.15s;
        }
        .cal-trigger-btn:hover, .cal-trigger-btn.open { background: #5b4ef5; color: #fff; border-color: #5b4ef5; }
        .cal-trigger-btn svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }

        .cal-popup {
            display: none; position: fixed; top: 74px; right: 28px; width: 356px; max-width: calc(100vw - 24px);
            background: #fff; border: 1px solid #e3e2ef; border-radius: 16px;
            box-shadow: 0 18px 46px rgba(24, 24, 48, 0.16); z-index: 120; overflow: hidden;
        }
        .cal-popup.open { display: block; }
        .cal-pop-head {
            background: linear-gradient(135deg, #5b4ef5 0%, #4438cf 100%); color: #fff;
            padding: 14px 16px; display: flex; align-items: center; justify-content: space-between;
        }
        .cal-pop-nav {
            background: rgba(255,255,255,0.18); color: #fff; border: none; width: 30px; height: 30px;
            border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .cal-pop-nav:hover { background: rgba(255,255,255,0.3); }
        .cal-pop-body { padding: 14px 16px; }
        .cal-dow { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; text-align: center; font-size: 11px; font-weight: 700; color: #8c8d9e; margin-bottom: 6px; }
        .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
        .cal-cell {
            height: 36px; border-radius: 9px; border: 1px solid transparent; background: transparent;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            font-size: 12.5px; font-weight: 600; color: #2b2b36; cursor: pointer; position: relative;
            font-family: inherit;
        }
        .cal-cell:hover { background: #f3f2fe; border-color: #dcd9fb; }
        .cal-cell.empty { cursor: default; pointer-events: none; }
        .cal-cell.today { border-color: #5b4ef5; color: #5b4ef5; font-weight: 800; }
        .cal-cell.selected { background: #5b4ef5; color: #fff; font-weight: 800; }
        .cal-cell.selected .cal-dots span { box-shadow: 0 0 0 1px #fff; }
        .cal-dots { display: flex; gap: 2px; margin-top: 2px; }
        .cal-dots span { width: 5px; height: 5px; border-radius: 50%; display: inline-block; }

        .cal-day-detail {
            margin-top: 12px; padding-top: 12px; border-top: 1px solid #efeff6;
        }
        .cal-day-list { max-height: 150px; overflow-y: auto; display: flex; flex-direction: column; gap: 6px; margin-top: 8px; }
        .cal-day-item {
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            background: #f9f9fd; border: 1px solid #ecebf5; border-radius: 9px; padding: 7px 10px;
            font-size: 12px; text-decoration: none; color: #262632;
        }
        .cal-day-item:hover { background: #f1effe; border-color: #d6d2fb; }
        .cal-pop-foot {
            padding: 10px 16px; background: #fafafe; border-top: 1px solid #efeff6;
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $calScreenings = [];
        try {
            foreach (\App\Services\AessDataStore::getSharedScreenings() as $cs) {
                $d = $cs['date'] ?? '';
                if ($d) {
                    $calScreenings[$d][] = [
                        'type' => 'screening',
                        'report_id' => $cs['report_id'],
                        'child_name' => $cs['child_name'],
                        'parent_name' => $cs['parent_name'],
                        'risk_level' => $cs['risk_level'],
                        'score' => $cs['score'],
                        'url' => route('admin.reports.show', ['reportId' => $cs['report_id']]),
                    ];
                }
            }
            foreach (\App\Services\AessDataStore::getTherapistAppointments() as $ca) {
                $d = $ca['appointment_date'] ?? '';
                if ($d) {
                    $calScreenings[$d][] = [
                        'type' => 'appointment',
                        'report_id' => $ca['booking_code'],
                        'child_name' => '🩺 ' . $ca['child_name'] . ' · ' . $ca['therapist_name'],
                        'parent_name' => $ca['clinic_name'] . ' (' . $ca['appointment_time'] . ')',
                        'risk_level' => $ca['status'],
                        'score' => $ca['appointment_mode'],
                        'url' => route('admin.appointments', ['search' => $ca['booking_code']]),
                    ];
                }
            }
        } catch (\Throwable $e) {
            $calScreenings = [];
        }
    @endphp
=======
    @stack('styles')
</head>
<body>
>>>>>>> Stashed changes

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

<<<<<<< Updated upstream
            {{-- Pop-up Calendar Control in Top Header (no standalone Calendar page) --}}
            <div class="cal-trigger-wrap">
                <button type="button" class="cal-trigger-btn" id="adminCalTrigger" aria-expanded="false" aria-controls="adminCalPopup" title="Open Screening Calendar">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>Calendar</span>
                </button>
            </div>

=======
>>>>>>> Stashed changes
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

<<<<<<< Updated upstream
    {{-- Top-Header Pop-up Calendar Control --}}
    <div class="cal-popup no-print" id="adminCalPopup" role="dialog" aria-label="Screening Date Calendar">
        <div class="cal-pop-head">
            <button type="button" class="cal-pop-nav" id="calPrevBtn" aria-label="Previous Month">‹</button>
            <div style="text-align:center;">
                <div id="calMonthLabel" style="font-size:14.5px; font-weight:800;"></div>
                <div style="font-size:11px; opacity:0.85;">Select a date to view or filter reports</div>
            </div>
            <button type="button" class="cal-pop-nav" id="calNextBtn" aria-label="Next Month">›</button>
        </div>

        <div class="cal-pop-body">
            <div class="cal-dow">
                <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
            </div>
            <div class="cal-grid" id="calDaysGrid"></div>

            <div class="cal-day-detail">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                    <strong id="calSelectedTitle" style="font-size:12.5px; color:#2b2c3d;">Select a date</strong>
                    <a id="calFilterDayLink" href="{{ route('admin.reports') }}" style="font-size:11.5px; font-weight:700; color:#5b4ef5; text-decoration:none; display:none;">Filter Day →</a>
                </div>
                <div class="cal-day-list" id="calDayList">
                    <div style="font-size:12px; color:#888;">Click any day above to inspect screenings on that date.</div>
                </div>
            </div>
        </div>

        <div class="cal-pop-foot">
            <button type="button" id="calTodayBtn" style="background:#f1effe; color:#4b3fe0; border:none; border-radius:8px; padding:6px 11px; font-size:12px; font-weight:700; cursor:pointer; font-family:inherit;">Today</button>
            <a id="calFilterMonthLink" href="{{ route('admin.reports') }}" style="background:#5b4ef5; color:#fff; border-radius:8px; padding:6px 12px; font-size:12px; font-weight:700; text-decoration:none;">Filter This Month →</a>
        </div>
    </div>

=======
>>>>>>> Stashed changes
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

<<<<<<< Updated upstream
                <a href="{{ route('admin.parents') }}" class="aess-nav-link {{ $activeNav === 'parents' ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span>Parents info</span>
                </a>

                <a href="{{ route('admin.appointments') }}" class="aess-nav-link {{ $activeNav === 'appointments' ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                        <path d="M9 16l2 2 4-4"/>
                    </svg>
                    <span>Therapist appointments</span>
                </a>

=======
>>>>>>> Stashed changes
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
<<<<<<< Updated upstream
=======

                <a href="{{ route('admin.calendar') }}" class="aess-nav-link {{ $activeNav === 'calendar' ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>Calendar</span>
                </a>
>>>>>>> Stashed changes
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
<<<<<<< Updated upstream

            // Top-Header Pop-up Calendar Control
            const calData = @json($calScreenings);
            const reportsBaseUrl = @json(route('admin.reports'));
            const trigger = document.getElementById('adminCalTrigger');
            const popup = document.getElementById('adminCalPopup');
            const monthLabel = document.getElementById('calMonthLabel');
            const daysGrid = document.getElementById('calDaysGrid');
            const selectedTitle = document.getElementById('calSelectedTitle');
            const dayList = document.getElementById('calDayList');
            const filterDayLink = document.getElementById('calFilterDayLink');
            const filterMonthLink = document.getElementById('calFilterMonthLink');
            const prevBtn = document.getElementById('calPrevBtn');
            const nextBtn = document.getElementById('calNextBtn');
            const todayBtn = document.getElementById('calTodayBtn');

            if (!trigger || !popup) return;

            const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
            const now = new Date();
            let viewYear = now.getFullYear();
            let viewMonth = now.getMonth();
            let selectedDate = `${viewYear}-${String(viewMonth + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;

            function pad(n) { return String(n).padStart(2, '0'); }
            function esc(str) {
                return String(str || '').replace(/[&<>"']/g, (m) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
            }

            function renderDayDetails(dateStr) {
                selectedDate = dateStr;
                const items = calData[dateStr] || [];
                selectedTitle.textContent = `Date: ${dateStr} (${items.length} item${items.length === 1 ? '' : 's'})`;
                filterDayLink.style.display = 'inline';
                filterDayLink.href = `${reportsBaseUrl}?date_from=${encodeURIComponent(dateStr)}&date_to=${encodeURIComponent(dateStr)}`;

                if (items.length === 0) {
                    dayList.innerHTML = '<div style="font-size:12px; color:#888; padding:4px 0;">No screenings or appointments recorded on this date.</div>';
                    return;
                }

                dayList.innerHTML = items.map((it) => {
                    if (it.type === 'appointment') {
                        return `<a class="cal-day-item" href="${esc(it.url)}">
                            <div>
                                <strong>${esc(it.child_name)}</strong>
                                <div style="font-size:11px; color:#6b6c7d;">${esc(it.parent_name)}</div>
                            </div>
                            <span class="risk-badge" style="background:#e8e6ff; color:#4337c8; font-size:10.5px; padding:2px 8px;">${esc(it.risk_level)}</span>
                        </a>`;
                    }
                    const lvl = String(it.risk_level || 'Low').toLowerCase();
                    const cls = lvl === 'high' ? 'risk-high' : (lvl === 'moderate' ? 'risk-moderate' : 'risk-low');
                    return `<a class="cal-day-item" href="${esc(it.url)}">
                        <div>
                            <strong>${esc(it.child_name)}</strong>
                            <div style="font-size:11px; color:#6b6c7d;">${esc(it.parent_name)} · ${esc(it.score)}/20</div>
                        </div>
                        <span class="risk-badge ${cls}" style="font-size:10.5px; padding:2px 8px;">${esc(it.risk_level)}</span>
                    </a>`;
                }).join('');
            }

            function renderCalendar() {
                monthLabel.textContent = `${monthNames[viewMonth]} ${viewYear}`;
                const ym = `${viewYear}-${pad(viewMonth + 1)}`;
                filterMonthLink.href = `${reportsBaseUrl}?month=${encodeURIComponent(ym)}`;

                const firstDay = new Date(viewYear, viewMonth, 1).getDay();
                const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
                const todayStr = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;

                daysGrid.innerHTML = '';
                for (let i = 0; i < firstDay; i++) {
                    const empty = document.createElement('div');
                    empty.className = 'cal-cell empty';
                    daysGrid.appendChild(empty);
                }

                for (let d = 1; d <= daysInMonth; d++) {
                    const dateStr = `${viewYear}-${pad(viewMonth + 1)}-${pad(d)}`;
                    const items = calData[dateStr] || [];
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'cal-cell';
                    if (dateStr === todayStr) btn.classList.add('today');
                    if (dateStr === selectedDate) btn.classList.add('selected');

                    let dotsHtml = '';
                    if (items.length > 0) {
                        const dots = items.slice(0, 3).map((it) => {
                            if (it.type === 'appointment') {
                                return `<span style="background:#5b4ef5;"></span>`;
                            }
                            const lvl = String(it.risk_level || 'Low').toLowerCase();
                            const color = lvl === 'high' ? '#e03131' : (lvl === 'moderate' ? '#f0ad00' : '#2b8a3e');
                            return `<span style="background:${color};"></span>`;
                        }).join('');
                        dotsHtml = `<div class="cal-dots">${dots}</div>`;
                    }

                    btn.innerHTML = `<span>${d}</span>${dotsHtml}`;
                    btn.addEventListener('click', () => {
                        renderDayDetails(dateStr);
                        renderCalendar();
                    });
                    daysGrid.appendChild(btn);
                }
            }

            function togglePopup(forceOpen) {
                const willOpen = typeof forceOpen === 'boolean' ? forceOpen : !popup.classList.contains('open');
                popup.classList.toggle('open', willOpen);
                trigger.classList.toggle('open', willOpen);
                trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                if (willOpen) {
                    renderCalendar();
                    renderDayDetails(selectedDate);
                }
            }

            window.openAdminCalendarPopup = function() {
                togglePopup(true);
            };

            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                togglePopup();
            });

            prevBtn.addEventListener('click', () => {
                viewMonth--;
                if (viewMonth < 0) { viewMonth = 11; viewYear--; }
                renderCalendar();
            });

            nextBtn.addEventListener('click', () => {
                viewMonth++;
                if (viewMonth > 11) { viewMonth = 0; viewYear++; }
                renderCalendar();
            });

            todayBtn.addEventListener('click', () => {
                viewYear = now.getFullYear();
                viewMonth = now.getMonth();
                selectedDate = `${viewYear}-${pad(viewMonth + 1)}-${pad(now.getDate())}`;
                renderCalendar();
                renderDayDetails(selectedDate);
            });

            document.addEventListener('click', (e) => {
                if (popup.classList.contains('open') && !popup.contains(e.target) && !trigger.contains(e.target)) {
                    togglePopup(false);
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && popup.classList.contains('open')) {
                    togglePopup(false);
                }
            });
=======
>>>>>>> Stashed changes
        })();
    </script>
    @stack('scripts')
</body>
</html>
