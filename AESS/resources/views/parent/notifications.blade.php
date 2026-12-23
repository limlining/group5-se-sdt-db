@extends('layouts.parent-screening')

@section('title', 'Reminder And Alerts | AESS')
@section('main_bg', 'bg-lavender')

@push('styles')
<style>
    .notif-section-title { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 800; color: #3d3572; margin: 24px 0 14px; letter-spacing: 0.4px; }
    .notif-card { background: #fff; border: 1px solid #efedf5; border-radius: 16px; padding: 22px 26px; display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 14px; box-shadow: var(--shadow-card); }
    .notif-card.is-read { opacity: 0.65; }
    .notif-left { display: flex; align-items: center; gap: 18px; }
    .notif-dot { width: 24px; height: 24px; border-radius: 50%; flex-shrink: 0; }
    .dot-red { background: radial-gradient(circle at 35% 35%, #ff7878, #c91818); }
    .dot-yellow { background: radial-gradient(circle at 35% 35%, #ffe666, #d4a100); }
    .dot-blue { background: radial-gradient(circle at 35% 35%, #5aa2ff, #1450b8); }
    .notif-card h3 { font-size: 16px; font-weight: 800; margin: 0 0 4px; }
    .notif-card p { font-size: 13.5px; color: #767682; margin: 0; }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb">
        <a href="{{ route('parent.home') }}">Main</a> <span>/</span> <span>Notifications</span>
    </div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">Reminder And Alerts</h1>
            <a href="{{ route('parent.dashboard') }}" style="font-size:13px; color:#767682; text-decoration:none;">← Back to Dashboard</a>
        </div>

        <a href="{{ route('parent.notifications.settings') }}" class="aess-btn aess-btn-white" title="Reminder Settings">
            ⚙ Notification Settings
        </a>
    </div>

    @if (session('success'))
        <div class="aess-alert aess-alert-success">{{ session('success') }}</div>
    @endif

    <div class="notif-section-title">📅 TODAY</div>

    @if (!$hasScreening && $settings['auto_remind_unfinished'])
        <div class="notif-card">
            <div class="notif-left">
                <span class="notif-dot dot-red"></span>
                <div>
                    <h3>Screening not started yet...</h3>
                    <p>Complete your child's M-CHAT-R 20-question screening</p>
                </div>
            </div>
            <a href="{{ route('parent.screening.questions') }}" class="aess-btn" style="background:#fff6d6; color:#9c4a1a; min-width:86px;">GO</a>
        </div>
    @endif

    @forelse ($reminders as $rem)
        <div class="notif-card {{ $rem['is_read'] ? 'is-read' : '' }}">
            <div class="notif-left">
                <span class="notif-dot dot-yellow"></span>
                <div>
                    <h3>{{ $rem['title'] }}</h3>
                    <p>{{ $rem['message'] }} · Due: {{ \Carbon\Carbon::parse($rem['due_date'])->format('d M Y') }} (Preferred time {{ $settings['preferred_hour'] }}:{{ $settings['preferred_minute'] }})</p>
                </div>
            </div>
            @if (!$rem['is_read'])
                <form method="POST" action="{{ route('parent.notifications.read', ['reminderId' => $rem['reminder_id']]) }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="aess-btn aess-btn-white" style="color:#1d5cff; min-width:86px;">OK</button>
                </form>
            @else
                <span class="risk-badge risk-low">Done</span>
            @endif
        </div>
    @empty
        <div class="notif-card">
            <div class="notif-left">
                <span class="notif-dot dot-yellow"></span>
                <div>
                    <h3>No custom re-screen reminders yet</h3>
                    <p>Preferred reminder time: {{ $settings['preferred_hour'] }}:{{ $settings['preferred_minute'] }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('parent.notifications.rescreen') }}" style="margin:0;">
                @csrf
                <button type="submit" class="aess-btn aess-btn-white" style="color:#1d5cff;">+ Add 6-Month Reminder</button>
            </form>
        </div>
    @endforelse

    <div class="notif-section-title">📅 RESOURCES</div>

    <div class="notif-card">
        <div class="notif-left">
            <span class="notif-dot dot-blue"></span>
            <div>
                <h3>Parent Communication Guide</h3>
                <p>Practice daily emotions and activities with Child Mode AAC</p>
            </div>
        </div>
        <a href="{{ route('child.communication') }}" class="aess-btn" style="background:#2f2f32; color:#fff; min-width:86px;">VIEW</a>
    </div>

    <a href="{{ route('parent.notifications.settings') }}" class="aess-btn aess-btn-white" style="width:100%; margin-top:12px;">
        ⚙ MANAGE REMINDER SETTINGS
    </a>
@endsection
