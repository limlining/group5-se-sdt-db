@extends('layouts.parent-screening')

@section('title', 'Main — Choose Mode | AESS')
@section('main_bg', 'bg-lavender')

@push('styles')
<style>
    .mode-bar {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin: 18px 0 28px;
    }

    .mode-bar form {
        margin: 0;
        width: 100%;
    }

    .mode-btn-item {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 46px;
        border-radius: 10px;
        border: 1.5px solid #e4e1f0;
        background: #ffffff;
        color: #363640;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.4px;
        text-decoration: none;
        cursor: pointer;
        font-family: inherit;
        transition: 0.16s;
    }

    .mode-btn-item:hover {
        border-color: #5b4ef5;
        color: #5b4ef5;
    }

    .mode-btn-item.active-mode {
        background: #5b4ef5;
        border-color: #5b4ef5;
        color: #ffffff;
    }

    .mode-btn-item.logout-mode {
        background: #fff4f4;
        border-color: #f6d4d4;
        color: #c92a2a;
    }

    .mode-btn-item.logout-mode:hover {
        background: #ffe3e3;
        color: #a61e1e;
    }

    .welcome-section h2 {
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 6px;
        color: #18181f;
    }

    .welcome-section p {
        font-size: 15px;
        color: #666977;
        margin: 0 0 22px;
    }

    .child-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 20px 24px;
        box-shadow: 0 3px 14px rgba(20, 28, 42, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 26px;
    }

    .child-card-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .child-avatar {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .placeholder-avatar {
        background: #eeecfe;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
    }

    .child-information span {
        font-size: 12px;
        font-weight: 700;
        color: #8b8d9a;
        text-transform: uppercase;
    }

    .child-information h3 {
        font-size: 20px;
        font-weight: 800;
        margin: 2px 0 4px;
        color: #18181f;
    }

    .child-information a {
        font-size: 13px;
        font-weight: 700;
        color: #5b4ef5;
        text-decoration: none;
    }

    .child-information a:hover { text-decoration: underline; }

    .quick-section h3 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 14px;
        color: #282834;
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .quick-card {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #ffffff;
        padding: 22px 24px;
        border-radius: 16px;
        text-decoration: none;
        color: inherit;
        border: 1px solid #f0e8f7;
        box-shadow: 0 3px 14px rgba(20, 28, 42, 0.04);
        transition: transform 0.15s, border-color 0.15s;
    }

    .quick-card:hover {
        transform: translateY(-2px);
        border-color: #cfc9fa;
    }

    .quick-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #f2f0fe;
        color: #5b4ef5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .quick-card h4 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 4px;
        color: #18181f;
    }

    .quick-card p {
        font-size: 13px;
        color: #747884;
        margin: 0;
    }

    @media (max-width: 768px) {
        .mode-bar { grid-template-columns: repeat(2, 1fr); }
        .quick-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb">
        <span>Main</span> <span>/</span> <span>Choose Mode</span>
    </div>

    <h1 class="aess-page-title">Choose Mode</h1>

    <!-- MODE NAVIGATION -->
    <div class="mode-bar">
        <a href="{{ route('parent.home') }}" class="mode-btn-item active-mode">MAIN</a>
        <a href="{{ route('child.communication') }}" class="mode-btn-item">CHILD MODE</a>
        <a href="{{ $parentModeLink ?? route('parent.dashboard') }}" class="mode-btn-item">PARENT MODE</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mode-btn-item logout-mode">LOG OUT</button>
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
                    <span>Active Child ({{ count($children ?? []) }})</span>
                    <h3>{{ $child->child_name }}</h3>
                    <div style="display:flex; gap:12px; flex-wrap:wrap;">
                        <a href="{{ route('parent.child-profile.create', ['child_id' => $child->child_id]) }}">Edit Profile</a>
                        <a href="{{ route('parent.child-profile.create', ['mode' => 'new']) }}">+ Add Another Child</a>
                    </div>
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

        <a href="{{ route('child.communication') }}" class="aess-btn aess-btn-primary">Open Child Mode →</a>
    </section>

    <!-- QUICK ACCESS -->
    <section class="quick-section">
        <h3>Quick Access</h3>

        <div class="quick-grid">
            <a href="{{ route('parent.screening') }}" class="quick-card">
                <div class="quick-icon">📋</div>
                <div>
                    <h4>M-CHAT-R™</h4>
                    <p>Start or continue M-CHAT screening</p>
                </div>
            </a>

            <a href="{{ route('child.communication') }}" class="quick-card">
                <div class="quick-icon">💬</div>
                <div>
                    <h4>Child Mode &amp; Customization</h4>
                    <p>Customize avatar, volume &amp; record card voice</p>
                </div>
            </a>
        </div>
    </section>
@endsection
