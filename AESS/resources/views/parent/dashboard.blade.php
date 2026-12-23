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
