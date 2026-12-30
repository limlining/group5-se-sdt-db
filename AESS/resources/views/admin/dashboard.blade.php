@extends('layouts.admin', ['activeNav' => 'dashboard'])

@section('title', 'NGO Dashboard | AESS')

@push('styles')
<style>
<<<<<<< Updated upstream
    .ngo-kpi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px; }
    .ngo-kpi-card { background: #fff; border-radius: 18px; padding: 26px 28px; box-shadow: var(--shadow-card); text-decoration: none; color: inherit; display: block; transition: transform 0.15s; border: 1px solid #ecebf2; }
    .ngo-kpi-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-soft); }
    .ngo-kpi-val { font-size: 42px; font-weight: 800; color: #18181f; display: flex; align-items: center; gap: 14px; margin: 12px 0 10px; }
    .red-dot { width: 14px; height: 14px; border-radius: 50%; background: #e03131; display: inline-block; }
    .alerts-box { background: #fff9e0; border-radius: 18px; padding: 24px 26px; border: 1px solid #f6e7a8; }
    .alerts-box h2 { font-size: 16px; font-weight: 800; margin: 0 0 16px; }
    .alert-row-card { background: #fff; border-radius: 12px; padding: 16px 20px; margin-bottom: 12px; font-size: 14.5px; color: #25252b; display: flex; align-items: center; justify-content: space-between; text-decoration: none; }
    .alert-row-card:last-child { margin-bottom: 0; }
    @media (max-width: 860px) { .ngo-kpi-grid { grid-template-columns: 1fr; } }
=======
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
>>>>>>> Stashed changes
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><span>NGO</span> <span>/</span> <span>Dashboard</span></div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">Dashboard</h1>
<<<<<<< Updated upstream
            <p class="aess-page-subtitle">NGO Admin Panel — Live Overview from MySQL</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.appointments') }}" class="aess-btn aess-btn-primary">🩺 Book Therapist</a>
            <a href="{{ route('admin.parents') }}" class="aess-btn aess-btn-white">👪 Parents Info</a>
            <a href="{{ route('admin.reports') }}" class="aess-btn aess-btn-back">View Reports →</a>
        </div>
=======
            <p class="aess-page-subtitle">NGO Admin Panel</p>
        </div>
        <a href="{{ route('admin.reports') }}" class="aess-btn aess-btn-back">View Reports →</a>
>>>>>>> Stashed changes
    </div>

    <div class="ngo-kpi-grid">
        <a href="{{ route('admin.high-risk') }}" class="ngo-kpi-card">
<<<<<<< Updated upstream
            <div style="font-size:14.5px; font-weight:800;">🔴 High Risk Cases</div>
            <div class="ngo-kpi-val"><span class="red-dot"></span><span>{{ $stats['high'] }}</span></div>
            <div style="font-size:13px; color:#b8332a; font-weight:600;">{{ $stats['high_need_referral'] }} requiring immediate referral</div>
        </a>

        <a href="{{ route('admin.reports') }}" class="ngo-kpi-card">
            <div style="font-size:14.5px; font-weight:800;">📋 Screening Reports</div>
            <div class="ngo-kpi-val"><span>{{ $stats['total'] }}</span></div>
            <div style="font-size:13px; color:#4f5460;">{{ $stats['referred'] }} referred · {{ $stats['moderate'] }} moderate · {{ $stats['low'] }} low</div>
        </a>

        <a href="{{ route('admin.parents') }}" class="ngo-kpi-card">
            <div style="font-size:14.5px; font-weight:800;">👪 Registered Parents</div>
            <div class="ngo-kpi-val"><span style="color:#5b4ef5;">{{ $parentCount ?? 0 }}</span></div>
            <div style="font-size:13px; color:#4f5460;">{{ $childCount ?? 0 }} registered {{ ($childCount ?? 0) === 1 ? 'child' : 'children' }} · View profiles →</div>
=======
            <div style="font-size:15px; font-weight:800;">High</div>
            <div class="ngo-kpi-val"><span class="red-dot"></span><span>{{ $stats['high'] }}</span></div>
            <div style="font-size:13.5px; color:#b8332a; font-weight:600;">↑ High risk cases requiring attention</div>
        </a>

        <a href="{{ route('admin.reports') }}" class="ngo-kpi-card">
            <div style="font-size:15px; font-weight:800;">📧 Refer</div>
            <div class="ngo-kpi-val"><span>{{ $stats['referred'] }}</span></div>
            <div style="font-size:13.5px; color:#4f5460;">{{ $stats['referred'] }} notices sent · {{ $stats['total'] }} total screenings</div>
>>>>>>> Stashed changes
        </a>
    </div>

    <section class="alerts-box">
<<<<<<< Updated upstream
        <h2>🔔 Referral &amp; Follow-Up Alerts</h2>

        <a href="{{ route('admin.reports', ['report_type' => 'exception']) }}" class="alert-row-card">
            <span>🚨 {{ $stats['high_need_referral'] }} high risk {{ $stats['high_need_referral'] === 1 ? 'case needs' : 'cases need' }} referral (Exception Report)</span>
            <span style="color:#5b4ef5; font-size:13px; font-weight:700;">Open Exception Report →</span>
        </a>

        <a href="{{ route('admin.reports', ['report_type' => 'summary']) }}" class="alert-row-card">
            <span>📊 {{ $stats['referred'] }} {{ $stats['referred'] === 1 ? 'referral' : 'referrals' }} sent · View Management Summary Report</span>
            <span style="color:#5b4ef5; font-size:13px; font-weight:700;">Open Summary →</span>
        </a>

        <a href="{{ route('admin.appointments') }}" class="alert-row-card">
            <span>🩺 {{ $scheduledAppointments ?? 0 }} upcoming therapist {{ ($scheduledAppointments ?? 0) === 1 ? 'appointment' : 'appointments' }} booked ({{ $totalAppointments ?? 0 }} total) · Auto-syncs to Parent Email</span>
            <span style="color:#5b4ef5; font-size:13px; font-weight:700;">Manage Appointments →</span>
        </a>

        <a href="{{ route('admin.parents') }}" class="alert-row-card">
            <span>👪 Inspect parent accounts, BPPOKU profiles, and children details</span>
            <span style="color:#5b4ef5; font-size:13px; font-weight:700;">Parents Info →</span>
=======
        <h2>🔔 Referral Alerts</h2>

        <a href="{{ route('admin.high-risk') }}" class="alert-row-card">
            <span>⚠️ {{ $stats['high_need_referral'] }} high risk {{ $stats['high_need_referral'] === 1 ? 'case needs' : 'cases need' }} referral</span>
            <span style="color:#5b4ef5; font-size:13px; font-weight:700;">Review →</span>
        </a>

        <a href="{{ route('admin.reports') }}" class="alert-row-card">
            <span>📧 {{ $stats['referred'] }} {{ $stats['referred'] === 1 ? 'referral' : 'referrals' }} sent, awaiting reply</span>
            <span style="color:#5b4ef5; font-size:13px; font-weight:700;">View All →</span>
>>>>>>> Stashed changes
        </a>
    </section>
@endsection
