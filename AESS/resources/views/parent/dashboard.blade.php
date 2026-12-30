<<<<<<< Updated upstream
@extends('layouts.parent-screening')

@section('title', 'Parent Dashboard | AESS')
@section('main_bg', 'bg-lavender')

@push('styles')
<style>
    .pd-welcome-card {
        background: linear-gradient(135deg, #ffffff 0%, #f7f4ff 100%);
        border: 1px solid #ece8f8;
        border-radius: 18px;
        padding: 24px 28px;
        box-shadow: var(--shadow-card);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .pd-child-wrap {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .pd-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        object-fit: cover;
        background: #eeecfe;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        flex-shrink: 0;
    }

    .pd-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .pd-card {
        background: #ffffff;
        border: 1px solid #efecf8;
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: var(--shadow-card);
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 14px;
        transition: transform 0.15s, border-color 0.15s;
    }

    .pd-card:hover {
        transform: translateY(-2px);
        border-color: #cfc9fa;
    }

    .pd-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #f2f0fe;
        color: #5b4ef5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .pd-card h3 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 6px;
        color: #18181f;
    }

    .pd-card p {
        font-size: 13px;
        color: #707484;
        margin: 0;
        line-height: 1.5;
    }

    .pd-status-tag {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .pd-status-ok { background: #ddf8e4; color: #1b7a3d; }
    .pd-status-pending { background: #fff2c6; color: #9e6b00; }

    @media (max-width: 900px) {
        .pd-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 600px) {
        .pd-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb">
        <a href="{{ route('parent.home') }}">Main</a> <span>/</span> <span>Parent Dashboard</span>
    </div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">Welcome back, {{ $userName }}!</h1>
            <p class="aess-page-subtitle">Manage your child's M-CHAT-R screening, voice cards, profiles, and NGO therapist updates</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('child.communication') }}" class="aess-btn aess-btn-primary">☺ Open Child Mode</a>
            <a href="{{ route('parent.home') }}" class="aess-btn aess-btn-white">⇄ Switch Mode</a>
        </div>
    </div>

    @if (session('success'))
        <div class="aess-alert aess-alert-success">{{ session('success') }}</div>
    @endif

    <section class="pd-welcome-card">
        <div class="pd-child-wrap">
            @if ($child && !empty($child->photo))
                <img src="{{ asset($child->photo) }}" alt="{{ $child->child_name }}" class="pd-avatar" onerror="this.style.display='none'">
            @else
                <div class="pd-avatar">🧒</div>
            @endif

            <div>
                <div style="font-size:11.5px; font-weight:800; color:#888a99; text-transform:uppercase; letter-spacing:0.5px;">Active Child Profile ({{ count($children ?? []) }} {{ count($children ?? []) === 1 ? 'child' : 'children' }})</div>
                @if ($child)
                    <div style="font-size:20px; font-weight:800; color:#18181f; margin:2px 0 4px;">{{ $child->child_name }}</div>
                    <span class="pd-status-tag pd-status-ok">✓ {{ $child->communication_level ?? 'Ready' }} · {{ $child->favourite_item ?? 'Apple' }}</span>
                @else
                    <div style="font-size:18px; font-weight:800; color:#18181f; margin:2px 0 4px;">No child profile added yet</div>
                    <span class="pd-status-tag pd-status-pending">Setup Recommended</span>
                @endif
            </div>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('parent.child-profile.create', ['mode' => 'new']) }}" class="aess-btn aess-btn-white">
                ＋ Add Child
            </a>
            @if ($child)
                <a href="{{ route('parent.child-profile.create', ['child_id' => $child->child_id]) }}" class="aess-btn aess-btn-white">
                    ✎ Edit Child
                </a>
            @endif
            <a href="{{ route('parent.screening') }}" class="aess-btn aess-btn-primary">
                📋 Start M-CHAT-R
            </a>
        </div>
    </section>

    <div class="pd-grid">
        <a href="{{ route('parent.screening') }}" class="pd-card">
            <div>
                <div class="pd-icon">📋</div>
                <h3 style="margin-top:14px;">M-CHAT-R Screening</h3>
                <p>Complete the 20-question early autism screening and view your own screening reports.</p>
            </div>
            <span style="font-size:13px; font-weight:700; color:#5b4ef5;">Open Screening →</span>
        </a>

        <a href="{{ route('parent.record-voice') }}" class="pd-card">
            <div>
                <div class="pd-icon">🎙️</div>
                <h3 style="margin-top:14px;">Record Parent Voice</h3>
                <p>Record voice or video prompts for each card — automatically synced with Child Mode.</p>
            </div>
            <span style="font-size:13px; font-weight:700; color:#5b4ef5;">Record Voices →</span>
        </a>

        <a href="{{ route('parent.child-profile.create') }}" class="pd-card">
            <div>
                <div class="pd-icon">👶</div>
                <h3 style="margin-top:14px;">Child Profile</h3>
                <p>Update child details, communication level, and favourite item (auto-syncs avatar).</p>
            </div>
            <span class="pd-status-tag {{ $child ? 'pd-status-ok' : 'pd-status-pending' }}">
                {{ $child ? '✓ Completed' : 'Not Set Yet' }}
            </span>
        </a>

        <a href="{{ route('parent.profile') }}" class="pd-card">
            <div>
                <div class="pd-icon">📄</div>
                <h3 style="margin-top:14px;">BPPOKU Parent Profile</h3>
                <p>Fill in or update your family contact, education, employment, and next-of-kin details.</p>
            </div>
            <span class="pd-status-tag {{ $hasParentProfile ? 'pd-status-ok' : 'pd-status-pending' }}">
                {{ $hasParentProfile ? '✓ Completed' : 'Pending Setup' }}
            </span>
        </a>

        <a href="{{ route('parent.notifications') }}" class="pd-card">
            <div>
                <div class="pd-icon">🔔</div>
                <h3 style="margin-top:14px;">Notifications &amp; Therapist Bookings</h3>
                <p>Check NGO-booked therapist appointments, screening alerts, and 6-month reminders.</p>
            </div>
            <span style="font-size:13px; font-weight:700; color:#5b4ef5;">View Alerts →</span>
        </a>

        <a href="{{ route('parent.notifications.settings') }}" class="pd-card">
            <div>
                <div class="pd-icon">⚙️</div>
                <h3 style="margin-top:14px;">Reminder Settings</h3>
                <p>Configure preferred reminder time, weekly summary emails, and unfinished alerts.</p>
            </div>
            <span style="font-size:13px; font-weight:700; color:#5b4ef5;">Manage Settings →</span>
        </a>
    </div>
@endsection
=======
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Parent Dashboard | AESS</title>

    <link rel="stylesheet" href="{{ asset('assets/parentdashboard.css') }}">

    <style>
        /* Smooth polish for Parent Dashboard */
        body.dashboard-page {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: #d9f7fb;
        }

        .db-header {
            height: 68px;
            border-bottom: 1px solid #ece8df;
            position: sticky;
            top: 0;
            z-index: 60;
        }

        .db-brand {
            color: #641212;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
        }

        .db-header-right {
            position: relative;
            display: flex;
            align-items: center;
            gap: 18px;
            font-size: 13px;
        }

        .db-mode-badge {
            color: #7c7a74;
            font-weight: 500;
        }

        .db-switch {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 999px;
            background: #eeecfe;
            color: #5b4ef5;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            position: relative;
            z-index: 65;
            transition: background 0.16s, color 0.16s, transform 0.14s;
        }

        .db-switch:hover {
            background: #5b4ef5;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .db-notification,
        .db-mobile-notification {
            border: none;
            background: transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            border-radius: 8px;
        }

        .db-notification:hover,
        .db-mobile-notification:hover {
            background: rgba(0, 0, 0, 0.05);
        }

        .db-notification svg,
        .db-mobile-notification svg {
            width: 21px;
            height: 21px;
            stroke: #333;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .notification-panel,
        .mobile-notification-panel {
            display: none;
            position: absolute;
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.14);
            padding: 18px;
            z-index: 1000;
        }

        .notification-panel { top: 48px; right: 0; width: 300px; }
        .mobile-notification-panel { top: 58px; right: 12px; width: min(300px, calc(100vw - 24px)); }
        .notification-panel.show, .mobile-notification-panel.show { display: block; }
        .notification-panel h3, .mobile-notification-panel h3 { font-size: 16px; margin: 0 0 10px; }
        .notification-empty { font-size: 13px; color: #777; padding: 10px 0 14px; line-height: 1.5; }
        .notification-close {
            display: block; margin-top: 8px; border: none; background: #eeecfe; color: #5b4ef5;
            padding: 9px 14px; border-radius: 8px; cursor: pointer; width: 100%; font-weight: 700;
        }

        .db-layout {
            min-height: calc(100vh - 68px);
        }

        .db-sidebar {
            width: 225px;
            padding: 26px 16px;
            border-right: 1px solid #ecebf2;
        }

        .db-sidebar-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #9393a0;
            margin: 0 0 16px 10px;
        }

        .db-sidebar-nav {
            gap: 6px;
        }

        .db-nav-link {
            font-size: 13.5px;
            font-weight: 500;
            padding: 11px 13px;
            border-radius: 10px;
            text-decoration: none;
            color: #363640;
            cursor: pointer;
        }

        .db-nav-link:hover,
        .db-nav-link.active {
            background: #eeecfe;
            color: #5b4ef5;
            font-weight: 600;
        }

        .db-sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #f0eff5;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .db-sidebar-bottom a {
            display: block;
            padding: 9px 13px;
            border-radius: 8px;
            text-decoration: none;
            color: #3c3c44;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }

        .db-sidebar-bottom a:hover {
            background: #f5f5f8;
            color: #5b4ef5;
        }

        .db-logout-button {
            display: block;
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #8d8d99;
            cursor: pointer;
            font-family: inherit;
        }

        .db-logout-button:hover {
            background: #fff1f1;
            color: #d94141;
        }

        .db-main {
            padding: 34px 44px 60px;
            background: #dcf8fc;
        }

        .db-inner {
            max-width: 1040px;
            margin: 0 auto;
        }

        .db-breadcrumb {
            font-size: 12.5px;
            color: #6b7d85;
            margin-bottom: 18px;
        }

        .db-breadcrumb a {
            color: #6b7d85;
            text-decoration: none;
        }

        .db-breadcrumb a:hover {
            color: #5b4ef5;
        }

        .db-welcome h1 {
            font-size: 32px;
            font-weight: 800;
            color: #16161a;
            margin-bottom: 8px;
        }

        .db-welcome p {
            font-size: 16px;
            color: #3a444d;
            margin-bottom: 18px;
        }

        .db-child-bar {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #ffffff;
            padding: 10px 18px 10px 12px;
            border-radius: 999px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            font-size: 13.5px;
            color: #5a626b;
        }

        .db-child-bar strong { color: #1a1a1f; }

        .db-child-bar a {
            color: #5b4ef5;
            font-weight: 700;
            text-decoration: none;
            margin-left: 6px;
        }

        .db-child-bar a:hover { text-decoration: underline; }

        .db-child-photo,
        .db-child-placeholder {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .db-child-photo { object-fit: cover; }

        .db-child-placeholder {
            background: #eeecfe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .db-card-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 26px;
            max-width: none;
        }

        .db-card {
            min-height: 134px;
            padding: 26px 28px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 3px 14px rgba(20, 28, 42, 0.05);
            gap: 20px;
        }

        .db-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(91, 78, 245, 0.1);
            border-color: #d6d1fc;
        }

        .db-card-icon { width: 44px; height: 44px; }
        .db-card-icon svg { width: 38px; height: 38px; stroke: #1f1f24; }
        .db-card-content h2 { font-size: 18px; font-weight: 800; margin-bottom: 5px; }
        .db-card-content p { font-size: 13.5px; color: #747884; }
        .db-card-arrow { right: 24px; font-size: 20px; color: #5b4ef5; font-weight: 700; }

        .db-profile-shortcut {
            margin-top: 22px;
            background: #ffffff;
            padding: 22px 26px;
            border-radius: 18px;
            box-shadow: 0 3px 14px rgba(20, 28, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        .db-profile-shortcut-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: 10px;
            background: #eeecfe;
            color: #5b4ef5;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 700;
            transition: background 0.15s, color 0.15s;
        }

        .db-profile-shortcut-btn:hover {
            background: #5b4ef5;
            color: #ffffff;
        }

        .db-flash-success {
            background: #e6f9ed;
            color: #1f6f3d;
            border: 1px solid #c3eed2;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 18px;
        }

        .db-mobile-header { position: relative; }

        @media (max-width: 768px) {
            .db-main { padding: 22px 18px 40px; }
            .db-card-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body class="dashboard-page">

    @php
        $dbReminders = \App\Services\AessDataStore::getReminders((int) auth()->id());
        $dbUnreadCount = collect($dbReminders)->where('is_read', false)->count();
        $dbTopReminders = array_slice($dbReminders, 0, 3);
    @endphp

    <!-- DESKTOP HEADER -->
    <header class="db-header">

        <a href="{{ route('parent.home') }}" class="db-brand">
            <span>AUTISM EARLY SCREENING</span>
            <span>SUPPORT SYSTEM</span>
        </a>

        <div class="db-header-right">

            <span class="db-mode-badge">Parent mode</span>

            <a href="{{ route('parent.home') }}" class="db-switch">
                ⇄ Switch mode
            </a>

            <button
                class="db-notification"
                type="button"
                id="notificationButton"
                aria-label="Notifications"
                aria-expanded="false"
                style="position:relative;"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10 21h4"/>
                </svg>
                @if ($dbUnreadCount > 0)
                    <span style="position:absolute; top:1px; right:1px; min-width:16px; height:16px; padding:0 4px; border-radius:999px; background:#e03131; color:#fff; font-size:10px; font-weight:800; display:inline-flex; align-items:center; justify-content:center;">{{ $dbUnreadCount }}</span>
                @endif
            </button>

            <a href="{{ route('parent.notifications.settings') }}" class="db-notification" title="Reminder Settings" aria-label="Reminder Settings" style="text-decoration:none; color:#333; font-size:18px;">
                ⚙
            </a>

            <div class="notification-panel" id="notificationPanel">
                <h3>Reminder &amp; Alerts</h3>
                @if (count($dbTopReminders) === 0)
                    <p class="notification-empty">You don't have any reminders yet.</p>
                @else
                    <div style="display:flex; flex-direction:column; gap:8px; margin-bottom:12px;">
                        @foreach ($dbTopReminders as $rem)
                            <div style="background:{{ $rem['is_read'] ? '#f7f7fa' : '#fff4f2' }}; border-radius:10px; padding:10px 12px; font-size:12.5px; line-height:1.45;">
                                <div style="font-weight:700; color:#1f1f24;">{{ $rem['title'] }}</div>
                                <div style="color:#666; margin-top:2px;">{{ $rem['message'] }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div style="display:flex; gap:8px; margin-bottom:8px;">
                    <a href="{{ route('parent.notifications') }}" style="flex:1; text-align:center; text-decoration:none; background:#5b4ef5; color:#fff; padding:8px 10px; border-radius:8px; font-size:12.5px; font-weight:700;">View Alerts</a>
                    <a href="{{ route('parent.notifications.settings') }}" style="flex:1; text-align:center; text-decoration:none; background:#ffe8e5; color:#7a2e2e; padding:8px 10px; border-radius:8px; font-size:12.5px; font-weight:700;">⚙ Settings</a>
                </div>
                <button type="button" class="notification-close" id="closeNotification">Close</button>
            </div>

        </div>

    </header>

    <!-- MOBILE TOP BAR -->
    <header class="db-mobile-header">

        <button
            type="button"
            class="db-menu-button"
            id="menuButton"
            aria-label="Open navigation menu"
            aria-expanded="false"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <span class="db-mobile-mode">Parent Mode</span>

        <a href="{{ route('parent.home') }}" class="db-switch" style="padding:6px 12px; font-size:12px; margin-right:8px;">
            Switch
        </a>

        <button
            class="db-mobile-notification"
            type="button"
            id="mobileNotificationButton"
            aria-label="Notifications"
            aria-expanded="false"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>
        </button>

        <div class="mobile-notification-panel" id="mobileNotificationPanel">
            <h3>Reminder &amp; Alerts</h3>
            @if (count($dbTopReminders) === 0)
                <p class="notification-empty">You don't have any reminders yet.</p>
            @else
                <div style="display:flex; flex-direction:column; gap:8px; margin-bottom:12px;">
                    @foreach ($dbTopReminders as $rem)
                        <div style="background:{{ $rem['is_read'] ? '#f7f7fa' : '#fff4f2' }}; border-radius:10px; padding:10px 12px; font-size:12.5px;">
                            <div style="font-weight:700; color:#1f1f24;">{{ $rem['title'] }}</div>
                            <div style="color:#666; margin-top:2px;">{{ $rem['message'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
            <div style="display:flex; gap:8px; margin-bottom:8px;">
                <a href="{{ route('parent.notifications') }}" style="flex:1; text-align:center; text-decoration:none; background:#5b4ef5; color:#fff; padding:8px 10px; border-radius:8px; font-size:12.5px; font-weight:700;">View Alerts</a>
                <a href="{{ route('parent.notifications.settings') }}" style="flex:1; text-align:center; text-decoration:none; background:#ffe8e5; color:#7a2e2e; padding:8px 10px; border-radius:8px; font-size:12.5px; font-weight:700;">⚙ Settings</a>
            </div>
            <button type="button" class="notification-close" id="closeMobileNotification">Close</button>
        </div>

    </header>

    <div class="db-layout">

        <!-- SIDEBAR -->
        <aside class="db-sidebar" id="sidebar">

            <p class="db-sidebar-title">YOUR WORKSPACE</p>

            <nav class="db-sidebar-nav">

                <a href="{{ route('parent.home') }}" class="db-nav-link">
                    <span class="db-nav-icon">⌂</span>
                    <span>Main</span>
                </a>

                <a href="{{ route('parent.dashboard') }}" class="db-nav-link active">
                    <span class="db-nav-icon">▤</span>
                    <span>Parent Dashboard</span>
                </a>

                <a href="{{ route('parent.screening') }}" class="db-nav-link">
                    <span class="db-nav-icon">📋</span>
                    <span>M-CHAT-R Screening</span>
                </a>

                <a href="{{ route('parent.record-voice') }}" class="db-nav-link">
                    <span class="db-nav-icon">🎙</span>
                    <span>Parent Voice</span>
                </a>

                <a href="{{ route('parent.child-profile.create') }}" class="db-nav-link">
                    <span class="db-nav-icon">♙</span>
                    <span>Child Profile</span>
                </a>

                <a href="{{ route('parent.profile') }}" class="db-nav-link">
                    <span class="db-nav-icon">♧</span>
                    <span>BPPOKU Profile</span>
                </a>

                <a href="{{ route('parent.notifications') }}" class="db-nav-link">
                    <span class="db-nav-icon">🔔</span>
                    <span>Notifications</span>
                </a>

                <a href="{{ route('parent.notifications.settings') }}" class="db-nav-link">
                    <span class="db-nav-icon">⚙</span>
                    <span>Reminder Settings</span>
                </a>

            </nav>

            <div class="db-sidebar-bottom">

                <a href="{{ route('child.communication') }}">Child Mode</a>

                <a href="{{ route('parent.home') }}">Main / Switch Mode</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="db-logout-button">Log out</button>
                </form>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="db-main">
            <div class="db-inner">

                <div class="db-breadcrumb">
                    <a href="{{ route('parent.home') }}">Main</a> <span>/</span> Parent Mode
                </div>

                @if (session('success'))
                    <div class="db-flash-success">{{ session('success') }}</div>
                @endif

                <!-- WELCOME -->
                <section class="db-welcome">

                    <h1>
                        Hello, {{ $userName }}!
                        <span class="db-wave">👋</span>
                    </h1>

                    <p>Let's help your child grow and thrive.</p>

                    @if ($child)
                        <div class="db-child-bar">
                            @if (!empty($child->photo))
                                <img src="{{ asset($child->photo) }}" alt="Child photo" class="db-child-photo">
                            @else
                                <div class="db-child-placeholder">👧</div>
                            @endif

                            <span>
                                Child: <strong>{{ $child->child_name }}</strong>
                            </span>

                            <a href="{{ route('parent.child-profile.create') }}">Edit Profile</a>
                        </div>
                    @else
                        <div class="db-child-bar">
                            <div class="db-child-placeholder">👧</div>
                            <span>No child profile added yet.</span>
                            <a href="{{ route('parent.child-profile.create') }}">Create Profile →</a>
                        </div>
                    @endif

                </section>

                <!-- QUICK ACCESS CARDS -->
                <section class="db-card-grid">

                    <!-- M-CHAT-R -->
                    <a href="{{ route('parent.screening') }}" class="db-card">
                        <div class="db-card-icon db-icon-screening">
                            <svg viewBox="0 0 48 48" aria-hidden="true">
                                <rect x="10" y="5" width="25" height="37" rx="2"/>
                                <path d="M16 12h13M16 18h13M16 24h13M16 30h13M16 36h8"/>
                                <path d="M6 12h2M6 18h2M6 24h2M6 30h2M6 36h2"/>
                            </svg>
                        </div>

                        <div class="db-card-content">
                            <h2>M-CHAT-R™</h2>
                            <p>Start or view your M-CHAT screening</p>
                        </div>

                        <span class="db-card-arrow">→</span>
                    </a>

                    <!-- CHILD MODE / COMMUNICATION -->
                    <a href="{{ route('child.communication') }}" class="db-card">
                        <div class="db-card-icon">
                            <svg viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M7 13h34M7 24h34M7 35h34"/>
                                <circle cx="18" cy="13" r="4"/>
                                <circle cx="31" cy="24" r="4"/>
                                <circle cx="15" cy="35" r="4"/>
                            </svg>
                        </div>

                        <div class="db-card-content">
                            <h2>Child Mode &amp; Customization</h2>
                            <p>Open AAC board, avatar &amp; card voice</p>
                        </div>

                        <span class="db-card-arrow">→</span>
                    </a>

                    <!-- PARENT VOICE -->
                    <a href="{{ route('parent.record-voice') }}" class="db-card">
                        <div class="db-card-icon">
                            <svg viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M7 19h8l12-9v28l-12-9H7z"/>
                                <path d="M34 19l7 10M41 19l-7 10"/>
                            </svg>
                        </div>

                        <div class="db-card-content">
                            <h2>Parent Voice</h2>
                            <p>Record parent voice clips</p>
                        </div>

                        <span class="db-card-arrow">→</span>
                    </a>

                    <!-- CHILDREN PROFILE -->
                    <a href="{{ route('parent.child-profile.create') }}" class="db-card">
                        <div class="db-card-icon">
                            <svg viewBox="0 0 48 48" aria-hidden="true">
                                <circle cx="24" cy="14" r="8"/>
                                <path d="M9 42v-5c0-8 6-13 15-13s15 5 15 13v5"/>
                            </svg>
                        </div>

                        <div class="db-card-content">
                            <h2>Children Profile</h2>
                            <p>{{ $child ? 'Edit child profile & level' : 'Create child profile' }}</p>
                        </div>

                        <span class="db-card-arrow">→</span>
                    </a>

                </section>

                <!-- BPPOKU PROFILE SHORTCUT -->
                <section class="db-profile-shortcut">
                    <div>
                        <h2 style="font-size:17px; margin:0 0 5px; color:#1a1a1f;">
                            Parent / Guardian Information
                        </h2>
                        <p style="font-size:13.5px; color:#747884; margin:0;">
                            Manage your BPPOKU profile and personal information.
                        </p>
                    </div>

                    <a href="{{ route('parent.profile') }}" class="db-profile-shortcut-btn">
                        {{ $hasParentProfile ? 'View / Edit BPPOKU Profile' : 'Complete BPPOKU Profile' }} →
                    </a>
                </section>

            </div>
        </main>

    </div>

    <script>
        const menuButton = document.getElementById("menuButton");
        const sidebar = document.getElementById("sidebar");

        if (menuButton && sidebar) {
            menuButton.addEventListener("click", function () {
                sidebar.classList.toggle("show");
                menuButton.setAttribute("aria-expanded", sidebar.classList.contains("show"));
            });
        }

        const notificationButton = document.getElementById("notificationButton");
        const notificationPanel = document.getElementById("notificationPanel");
        const closeNotification = document.getElementById("closeNotification");

        if (notificationButton && notificationPanel) {
            notificationButton.addEventListener("click", function (event) {
                event.stopPropagation();
                notificationPanel.classList.toggle("show");
                notificationButton.setAttribute("aria-expanded", notificationPanel.classList.contains("show"));
            });
        }

        if (closeNotification && notificationPanel) {
            closeNotification.addEventListener("click", function () {
                notificationPanel.classList.remove("show");
                notificationButton.setAttribute("aria-expanded", "false");
            });
        }

        const mobileNotificationButton = document.getElementById("mobileNotificationButton");
        const mobileNotificationPanel = document.getElementById("mobileNotificationPanel");
        const closeMobileNotification = document.getElementById("closeMobileNotification");

        if (mobileNotificationButton && mobileNotificationPanel) {
            mobileNotificationButton.addEventListener("click", function (event) {
                event.stopPropagation();
                mobileNotificationPanel.classList.toggle("show");
                mobileNotificationButton.setAttribute("aria-expanded", mobileNotificationPanel.classList.contains("show"));
            });
        }

        if (closeMobileNotification && mobileNotificationPanel) {
            closeMobileNotification.addEventListener("click", function () {
                mobileNotificationPanel.classList.remove("show");
                mobileNotificationButton.setAttribute("aria-expanded", "false");
            });
        }

        document.addEventListener("click", function (event) {
            if (notificationPanel && notificationButton && !notificationPanel.contains(event.target) && !notificationButton.contains(event.target)) {
                notificationPanel.classList.remove("show");
                notificationButton.setAttribute("aria-expanded", "false");
            }
            if (mobileNotificationPanel && mobileNotificationButton && !mobileNotificationPanel.contains(event.target) && !mobileNotificationButton.contains(event.target)) {
                mobileNotificationPanel.classList.remove("show");
                mobileNotificationButton.setAttribute("aria-expanded", "false");
            }
        });
    </script>

</body>
</html>
>>>>>>> Stashed changes
