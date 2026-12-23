@extends('layouts.parent-screening')

@section('title', 'Reminder Settings | AESS')
@section('main_bg', 'bg-lavender')

@push('styles')
<style>
    .rem-layout { display: grid; grid-template-columns: 1.55fr 0.65fr; gap: 24px; align-items: start; margin-top: 18px; }
    .rem-row { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 16px 0; border-bottom: 1px solid #f0eff5; }
    .rem-row:last-child { border-bottom: none; }
    .rem-pill-label { flex: 1; background: #fddad5; color: #2b2121; padding: 12px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; }
    .ios-switch { position: relative; display: inline-block; width: 48px; height: 26px; flex-shrink: 0; }
    .ios-switch input { opacity: 0; width: 0; height: 0; }
    .ios-slider { position: absolute; cursor: pointer; inset: 0; background-color: #d5d7e0; border-radius: 999px; transition: 0.2s; }
    .ios-slider::before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: #fff; border-radius: 50%; transition: 0.2s; }
    .ios-switch input:checked + .ios-slider { background-color: #0d6efd; }
    .ios-switch input:checked + .ios-slider::before { transform: translateX(22px); }
    .time-inputs { display: flex; align-items: center; gap: 8px; }
    .time-box { width: 60px; height: 44px; text-align: center; font-size: 18px; font-weight: 700; border: none; border-radius: 8px; outline: none; }
    @media (max-width: 820px) { .rem-layout { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb">
        <a href="{{ route('parent.home') }}">Main</a> <span>/</span>
        <a href="{{ route('parent.notifications') }}">Notifications</a> <span>/</span>
        <span>Settings</span>
    </div>

    <h1 class="aess-page-title">Reminder Settings</h1>
    <a href="{{ route('parent.notifications') }}" style="font-size:13px; color:#767682; text-decoration:none;">← Back</a>

    @if (session('success'))
        <div class="aess-alert aess-alert-success" style="margin-top:16px;">{{ session('success') }}</div>
    @endif

    <div class="rem-layout">
        <form method="POST" action="{{ route('parent.notifications.settings.save') }}" class="aess-card">
            @csrf

            <div class="rem-row">
                <div class="rem-pill-label">Push Notifications</div>
                <label class="ios-switch">
                    <input type="checkbox" name="push_notifications" value="1" @checked($settings['push_notifications'])>
                    <span class="ios-slider"></span>
                </label>
            </div>

            <div class="rem-row">
                <div class="rem-pill-label">Email Summary Weekly</div>
                <label class="ios-switch">
                    <input type="checkbox" name="email_summary_weekly" value="1" @checked($settings['email_summary_weekly'])>
                    <span class="ios-slider"></span>
                </label>
            </div>

            <div class="rem-row">
                <div class="rem-pill-label">App Badges</div>
                <label class="ios-switch">
                    <input type="checkbox" name="app_badges" value="1" @checked($settings['app_badges'])>
                    <span class="ios-slider"></span>
                </label>
            </div>

            <div class="rem-row">
                <div class="rem-pill-label">Preferred Time</div>
                <div class="time-inputs">
                    <input type="number" name="preferred_hour" min="0" max="23" value="{{ $settings['preferred_hour'] }}" class="time-box" style="background:#f3dcf7;">
                    <strong style="font-size:20px;">:</strong>
                    <input type="number" name="preferred_minute" min="0" max="59" value="{{ $settings['preferred_minute'] }}" class="time-box" style="background:#e6e6ea;">
                </div>
            </div>

            <div class="rem-row">
                <div class="rem-pill-label">Auto-remind unfinished screening</div>
                <label class="ios-switch">
                    <input type="checkbox" name="auto_remind_unfinished" value="1" @checked($settings['auto_remind_unfinished'])>
                    <span class="ios-slider"></span>
                </label>
            </div>

            <div class="rem-row">
                <div class="rem-pill-label">Monthly data backup reminder</div>
                <label class="ios-switch">
                    <input type="checkbox" name="monthly_backup_reminder" value="1" @checked($settings['monthly_backup_reminder'])>
                    <span class="ios-slider"></span>
                </label>
            </div>

            <div style="margin-top:22px; text-align:right;">
                <button type="submit" class="aess-btn aess-btn-primary">Save Settings</button>
            </div>
        </form>

        <div class="aess-card" style="text-align:center;">
            <form method="POST" action="{{ route('parent.notifications.settings.reset') }}" style="margin:0;">
                @csrf
                <button type="submit" class="aess-btn" style="width:100%; background:#dffbe2; color:#1d3b22; font-weight:800;">
                    RESET ALL SETTING
                </button>
            </form>
        </div>
    </div>
@endsection
