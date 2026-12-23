@extends('layouts.admin', ['activeNav' => 'reports'])

@section('title', 'Report Management | AESS')

@push('styles')
<style>
    .rm-summary-head { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin: 18px 0 14px; }
    .rm-total-pill { background: #e9e6ff; color: #4b3fe0; padding: 7px 16px; border-radius: 10px; font-size: 13px; font-weight: 800; }
    .rm-kpi-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 22px; }
    .rm-kpi-box { background: #fff; border-radius: 16px; padding: 22px 24px; box-shadow: var(--shadow-card); }
    .rm-kpi-label { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #777; font-weight: 600; }
    .rm-dot { width: 9px; height: 9px; border-radius: 50%; display: inline-block; }
    .rm-kpi-num { font-size: 36px; font-weight: 800; margin: 8px 0 6px; }
    .rm-mid-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 22px; }
    .rm-pie-wrap { display: flex; align-items: center; justify-content: center; gap: 32px; padding: 16px 0; flex-wrap: wrap; }
    .rm-pie { width: 210px; height: 210px; border-radius: 50%; flex-shrink: 0; }
    .rm-month-card { background: #ebfbff; border-radius: 18px; padding: 26px 28px; display: flex; flex-direction: column; justify-content: space-between; min-height: 270px; }
    .rm-month-nav { display: flex; align-items: center; justify-content: space-between; margin: 28px 0; }
    .rm-month-arrow { width: 46px; height: 46px; border-radius: 12px; background: #fff; border: 1px solid #dfe8ee; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; text-decoration: none; color: #666; }
    .rm-bottom-grid { display: grid; grid-template-columns: 1.55fr 0.85fr; gap: 20px; margin-top: 22px; }
    .rm-export-box { background: #cce0ff; border-radius: 16px; padding: 22px 24px; }
    .rm-edit-box { background: #deddf9; border-radius: 16px; padding: 22px 24px; }
    @media (max-width: 860px) { .rm-kpi-3, .rm-mid-grid, .rm-bottom-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><span>NGO</span> <span>/</span> <span>Report management</span></div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">Report management</h1>
            <p class="aess-page-subtitle">NGO Admin Panel — All Users' Screening Reports</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="aess-btn aess-btn-back">← Back</a>
    </div>

    <div class="rm-summary-head">
        <span style="font-size:12px; font-weight:800; color:#6b7280; letter-spacing:0.6px;">SUMMARY TOTAL REPORT UNTIL TODAY</span>
        <span class="rm-total-pill">📋 TOTAL = {{ $overallStats['total'] }}</span>
    </div>

    <div class="rm-kpi-3">
        <div class="rm-kpi-box">
            <div class="rm-kpi-label"><span class="rm-dot" style="background:#ff8a8a;"></span> High</div>
            <div class="rm-kpi-num">{{ $overallStats['high'] }}</div>
            <div style="font-size:12px; color:#d94141; font-weight:700;">High risk cases</div>
        </div>
        <div class="rm-kpi-box">
            <div class="rm-kpi-label"><span class="rm-dot" style="background:#ffe082;"></span> Moderate</div>
            <div class="rm-kpi-num">{{ $overallStats['moderate'] }}</div>
            <div style="font-size:12px; color:#a37000; font-weight:700;">Moderate risk cases</div>
        </div>
        <div class="rm-kpi-box">
            <div class="rm-kpi-label"><span class="rm-dot" style="background:#8ce99a;"></span> Low</div>
            <div class="rm-kpi-num">{{ $overallStats['low'] }}</div>
            <div style="font-size:12px; color:#2b8a3e; font-weight:700;">Low risk cases</div>
        </div>
    </div>

    @php
        $total = max(1, $overallStats['total']);
        $lowDeg = round(($overallStats['low'] / $total) * 360);
        $modDeg = round(($overallStats['moderate'] / $total) * 360);
        $endLow = $lowDeg;
        $endMod = $lowDeg + $modDeg;
        $monthCarbon = \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth);
        $prevMonth = $monthCarbon->copy()->subMonth()->format('Y-m');
        $nextMonth = $monthCarbon->copy()->addMonth()->format('Y-m');
    @endphp

    <div class="rm-mid-grid">
        <section class="aess-card">
            <h2 style="font-size:16px; font-weight:800; margin:0 0 10px;">Risk distribution</h2>
            <div class="rm-pie-wrap">
                @if ($overallStats['total'] > 0)
                    <div class="rm-pie" style="background: conic-gradient(#e7fce9 0deg {{ $endLow }}deg, #ffeeb8 {{ $endLow }}deg {{ $endMod }}deg, #ff8f8f {{ $endMod }}deg 360deg);"></div>
                @else
                    <div class="rm-pie" style="background:#eef1f7; display:flex; align-items:center; justify-content:center; color:#8b90a0; font-size:13px; font-weight:700; text-align:center; padding:20px;">No screening<br>data yet</div>
                @endif
                <div style="display:flex; flex-direction:column; gap:12px; font-size:13.5px;">
                    <div><span class="rm-dot" style="background:#ff8f8f; margin-right:8px;"></span>High ({{ $overallStats['high'] }})</div>
                    <div><span class="rm-dot" style="background:#ffeeb8; margin-right:8px;"></span>Moderate ({{ $overallStats['moderate'] }})</div>
                    <div><span class="rm-dot" style="background:#8ce99a; margin-right:8px;"></span>Low ({{ $overallStats['low'] }})</div>
                </div>
            </div>
        </section>

        <section class="rm-month-card">
            <h2 style="font-size:16px; font-weight:800; margin:0;">Choose the month to get more details</h2>
            <div class="rm-month-nav">
                <a href="{{ route('admin.reports', ['month' => $prevMonth]) }}" class="rm-month-arrow">‹</a>
                <strong style="font-size:22px;">{{ strtoupper($monthCarbon->format('F Y')) }}</strong>
                <a href="{{ route('admin.reports', ['month' => $nextMonth]) }}" class="rm-month-arrow">›</a>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <a href="{{ route('admin.reports') }}" style="font-size:13px; color:#5b4ef5; font-weight:700; text-decoration:none;">Show All Months</a>
                <a href="{{ route('admin.calendar') }}" style="font-size:13px; color:#5b4ef5; font-weight:700; text-decoration:none;">Open Calendar →</a>
            </div>
        </section>
    </div>

    <section class="aess-card">
        <h2 style="font-size:16px; font-weight:800; margin:0 0 16px;">📋 RECENT SCREENINGS</h2>
        <div style="overflow-x:auto;">
            <table class="aess-table">
                <thead>
                    <tr>
                        <th>Name</th><th>Age</th><th>Risk Level</th><th>Parent</th><th>Date</th><th>Score</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($screenings as $s)
                        @php $lvlClass = strtolower($s['risk_level']) === 'high' ? 'risk-high' : (strtolower($s['risk_level']) === 'moderate' ? 'risk-moderate' : 'risk-low'); @endphp
                        <tr>
                            <td><strong>{{ $s['child_name'] }}</strong></td>
                            <td>{{ $s['age'] }}</td>
                            <td><span class="risk-badge {{ $lvlClass }}">{{ $s['risk_level'] }}</span></td>
                            <td>{{ $s['parent_name'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($s['date'])->format('d/m/Y') }}</td>
                            <td>{{ $s['score'] }}/20</td>
                            <td><a href="{{ route('admin.reports.show', ['reportId' => $s['report_id']]) }}" style="color:#5b4ef5; font-weight:700; text-decoration:none;">View →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center; color:#888; padding:24px;">No screening reports submitted by parents yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="rm-bottom-grid">
        <div class="rm-export-box">
            <h3 style="font-size:15.5px; font-weight:800; margin:0 0 14px;">Export All Reports</h3>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <button type="button" class="aess-btn aess-btn-white" onclick="window.print()" style="color:#4b3fe0;">📄 Export PDF</button>
                <a href="{{ route('admin.reports.charts') }}" class="aess-btn aess-btn-white" style="color:#4b3fe0;">📊 Export Graph</a>
                <a href="{{ route('admin.reports.export') }}" class="aess-btn aess-btn-white" style="color:#4b3fe0;">📥 Export CSV</a>
                <a href="{{ route('admin.reports.export', ['risk' => 'High']) }}" class="aess-btn aess-btn-white" style="color:#c92a2a;">🚨 Export High Risk Only</a>
            </div>
        </div>

        <div class="rm-edit-box">
            <h3 style="font-size:15.5px; font-weight:800; margin:0 0 14px;">Edit M-CHAT-R</h3>
            <a href="{{ route('admin.questions') }}" class="aess-btn aess-btn-white" style="width:100%; color:#4b3fe0;">📝 Edit M-CHAT-R Question</a>
        </div>
    </div>
@endsection
