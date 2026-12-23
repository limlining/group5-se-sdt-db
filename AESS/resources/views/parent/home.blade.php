<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Main — Choose Mode | AESS</title>

    <link rel="stylesheet" href="{{ asset('assets/home.css') }}">

    <style>
        body.home-page {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        }

        .home-header {
            height: 68px;
            border-bottom: 1px solid #ece8df;
            padding: 0 36px;
        }

        .home-brand {
            font-size: 13px;
            text-decoration: none;
            color: #641212;
        }

        .header-switch-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 999px;
            background: #eeecfe;
            color: #5b4ef5 !important;
            text-decoration: none !important;
            font-weight: 700;
            font-size: 13px;
            transition: background 0.16s, color 0.16s;
        }

        .header-switch-pill:hover {
            background: #5b4ef5;
            color: #ffffff !important;
        }

        .home-layout {
            min-height: calc(100vh - 68px);
        }

        .home-sidebar {
            width: 225px;
            border-right: 1px solid #ecebf2;
            padding: 26px 16px;
        }

        .home-logout-button {
            display: block;
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #8d8d99;
            cursor: pointer;
            font-family: inherit;
        }

        .home-logout-button:hover {
            background: #fff1f1;
            color: #d94141;
        }

        .mode-bar form {
            margin: 0;
            width: 100%;
        }

        .mode-bar .mode-logout {
            width: 100%;
            min-height: 44px;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        .home-inner {
            max-width: 1040px;
            margin: 0 auto;
        }

        .child-card {
            box-shadow: 0 3px 14px rgba(20, 28, 42, 0.05);
            justify-content: space-between;
        }

        .child-card-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .quick-card {
            box-shadow: 0 3px 14px rgba(20, 28, 42, 0.04);
            border: 1px solid #f2e8f7;
        }
    </style>
</head>

<body class="home-page">

    <!-- HEADER -->
    <header class="home-header">

        <a href="{{ route('parent.home') }}" class="home-brand">
            AUTISM EARLY SCREENING<br>
            SUPPORT SYSTEM
        </a>

        <div class="header-mode" style="display:flex; align-items:center; gap:14px;">
            <span style="color:#7c7a74;">Main / Choose Mode</span>
            <a href="{{ route('parent.dashboard') }}" class="header-switch-pill">Go to Parent Mode →</a>
            <a href="{{ route('parent.notifications') }}" title="Reminder &amp; Alerts" style="text-decoration:none; font-size:17px;">🔔</a>
            <a href="{{ route('parent.notifications.settings') }}" title="Reminder Settings" style="text-decoration:none; font-size:17px;">⚙</a>
        </div>

    </header>

    <div class="home-layout">

        <!-- SIDEBAR -->
        <aside class="home-sidebar">

            <p class="sidebar-heading">YOUR WORKSPACE</p>

            <nav class="sidebar-menu">

                <a href="{{ route('parent.home') }}" class="active">
                    <span>⌂</span> Main
                </a>

                <a href="{{ route('parent.dashboard') }}">
                    <span>▤</span> Parent Dashboard
                </a>

                <a href="{{ route('parent.screening') }}">
                    <span>📋</span> M-CHAT-R Screening
                </a>

                <a href="{{ route('parent.record-voice') }}">
                    <span>🎙</span> Parent Voice
                </a>

                <a href="{{ route('parent.child-profile.create') }}">
                    <span>♙</span> Child Profile
                </a>

                <a href="{{ route('parent.profile') }}">
                    <span>♧</span> BPPOKU Profile
                </a>

                <a href="{{ route('parent.notifications') }}">
                    <span>🔔</span> Notifications
                </a>

                <a href="{{ route('parent.notifications.settings') }}">
                    <span>⚙</span> Reminder Settings
                </a>

            </nav>

            <div class="sidebar-extra">

                <a href="{{ route('child.communication') }}">Child Mode</a>

                <a href="{{ route('parent.dashboard') }}">Parent Mode</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="home-logout-button">Log Out</button>
                </form>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="home-main">
            <div class="home-inner">

                <div class="breadcrumb">
                    Main &nbsp;/&nbsp; Choose Mode
                </div>

                <h1 class="page-title">Choose Mode</h1>

                <!-- MODE NAVIGATION -->
                <div class="mode-bar">

                    <a href="{{ route('parent.home') }}" class="mode-home active-mode">
                        MAIN
                    </a>

                    <a href="{{ route('child.communication') }}" class="mode-button">
                        CHILD MODE
                    </a>

                    <a href="{{ $parentModeLink ?? route('parent.dashboard') }}" class="mode-button">
                        PARENT MODE
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="mode-logout">LOG OUT</button>
                    </form>

                </div>

                <!-- WELCOME SECTION -->
                <section class="welcome-section">
                    <h2>Hello, {{ $userName }}!</h2>
                    <p>Let's help your child grow and thrive.</p>
                </section>

                <!-- CHILD PROFILE -->
                <section class="child-card">
                    <div class="child-card-left">
                        @if ($child)
                            @if (!empty($child->photo))
                                <img src="{{ asset($child->photo) }}" alt="Child photo" class="child-avatar">
                            @else
                                <div class="child-avatar placeholder-avatar">👧</div>
                            @endif

                            <div class="child-information">
                                <span>Child</span>
                                <h3>{{ $child->child_name }}</h3>
                                <a href="{{ route('parent.child-profile.create') }}">Edit Profile</a>
                            </div>
                        @else
                            <div class="child-avatar placeholder-avatar">👧</div>

                            <div class="child-information">
                                <span>Child Profile</span>
                                <h3>No profile added yet</h3>
                                <a href="{{ route('parent.child-profile.create') }}">Create Profile</a>
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('child.communication') }}" class="header-switch-pill">Open Child Mode →</a>
                </section>

                <!-- QUICK ACCESS -->
                <section class="quick-section">
                    <h3>Quick Access</h3>

                    <div class="quick-grid">

                        <a href="{{ route('parent.screening') }}" class="quick-card mchat-card">
                            <div class="quick-icon">▤</div>
                            <div>
                                <h4>M-CHAT-R™</h4>
                                <p>Start or continue M-CHAT screening</p>
                            </div>
                        </a>

                        <a href="{{ route('child.communication') }}" class="quick-card customization-card">
                            <div class="quick-icon">☷</div>
                            <div>
                                <h4>Child Mode &amp; Customization</h4>
                                <p>Customize avatar, volume &amp; record card voice</p>
                            </div>
                        </a>

                    </div>
                </section>

            </div>
        </main>

    </div>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="mobile-bottom-nav">

        <a href="{{ route('parent.home') }}" class="bottom-link active-bottom">
            <span>⌂</span>
            <small>Main</small>
        </a>

        <a href="{{ route('child.communication') }}" class="bottom-link">
            <span>☺</span>
            <small>Child</small>
        </a>

        <a href="{{ route('parent.dashboard') }}" class="bottom-link">
            <span>▤</span>
            <small>Parent</small>
        </a>

        <form method="POST" action="{{ route('logout') }}" style="flex:1; margin:0; display:flex;">
            @csrf
            <button type="submit" class="bottom-link" style="background:none; border:none; width:100%; cursor:pointer;">
                <span>↪</span>
                <small>Log Out</small>
            </button>
        </form>

    </nav>

</body>
</html>
