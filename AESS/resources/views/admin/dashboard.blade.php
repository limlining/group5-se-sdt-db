@extends('layouts.admin', ['activeNav' => 'dashboard'])

@section('title', 'NGO Dashboard | AESS')

@push('styles')
<style>
    .ngo-kpi-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px; margin-bottom: 24px; }
    .ngo-kpi-card { background: #fff; border-radius: 18px; padding: 28px 30px; box-shadow: var(--shadow-card); text-decoration: none; color: inherit; display: block; transition: transform 0.15s; }
    .ngo-kpi-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-soft); }
    .ngo-kpi-val { font-size: 46px; font-weight: 800; color: #18181f; display: flex; align-items: center; gap: 14px; margin: 14px 0 12px; }
    .red-dot { width: 14px; height: 14px; border-radius: 50%; background: #ff7a7a; display: inline-block; }
    .alerts-box { background: #fff9e0; border-radius: 18px; padding: 24px 26px; }
    .alerts-box h2 { font-size: 16px; font-weight: 800; margin: 0 0 16px; }
    .alert-row-card { background: #fff; border-radius: 12px; padding: 16px 20px; margin-bottom: 12px; font-size: 14.5px; color: #25252b; display: flex; align-items: center; justify-content: space-between; text-decoration: none; }
    .alert-row-card:last-child { margin-bottom: 0; }
    @media (max-width: 720px) { .ngo-kpi-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><span>NGO</span> <span>/</span> <span>Dashboard</span></div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">Dashboard</h1>
            <p class="aess-page-subtitle">NGO Admin Panel</p>
        </div>
        <a href="{{ route('admin.reports') }}" class="aess-btn aess-btn-back">View Reports →</a>
    </div>

    <div class="ngo-kpi-grid">
        <a href="{{ route('admin.high-risk') }}" class="ngo-kpi-card">
            <div style="font-size:15px; font-weight:800;">High</div>
            <div class="ngo-kpi-val"><span class="red-dot"></span><span>{{ $stats['high'] }}</span></div>
            <div style="font-size:13.5px; color:#b8332a; font-weight:600;">↑ High risk cases requiring attention</div>
        </a>

        <a href="{{ route('admin.reports') }}" class="ngo-kpi-card">
            <div style="font-size:15px; font-weight:800;">📧 Refer</div>
            <div class="ngo-kpi-val"><span>{{ $stats['referred'] }}</span></div>
            <div style="font-size:13.5px; color:#4f5460;">{{ $stats['referred'] }} notices sent · {{ $stats['total'] }} total screenings</div>
        </a>
    </div>

    <section class="alerts-box">
        <h2>🔔 Referral Alerts</h2>

        <a href="{{ route('admin.high-risk') }}" class="alert-row-card">
            <span>⚠️ {{ $stats['high_need_referral'] }} high risk {{ $stats['high_need_referral'] === 1 ? 'case needs' : 'cases need' }} referral</span>
            <span style="color:#5b4ef5; font-size:13px; font-weight:700;">Review →</span>
        </a>

        <a href="{{ route('admin.reports') }}" class="alert-row-card">
            <span>📧 {{ $stats['referred'] }} {{ $stats['referred'] === 1 ? 'referral' : 'referrals' }} sent, awaiting reply</span>
            <span style="color:#5b4ef5; font-size:13px; font-weight:700;">View All →</span>
        </a>
    </section>
@endsection
