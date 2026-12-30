@extends('layouts.admin', ['activeNav' => 'reports'])

@section('title', 'Report Management | AESS')

@push('styles')
<style>
<<<<<<< Updated upstream
    .rm-tabs { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
    .rm-tab {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 11px 18px; border-radius: 12px; background: #fff;
        border: 1.5px solid #e3e2ee; text-decoration: none;
        font-size: 13.5px; font-weight: 700; color: #434354;
        transition: all 0.15s ease;
    }
    .rm-tab:hover { border-color: var(--primary); color: var(--primary); background: #f8f7ff; }
    .rm-tab.active { background: var(--primary); color: #fff; border-color: var(--primary); box-shadow: 0 4px 12px rgba(91,78,245,0.22); }
    .rm-tab-badge { font-size: 11px; padding: 2px 8px; border-radius: 999px; background: rgba(255,255,255,0.22); }
    .rm-tab:not(.active) .rm-tab-badge { background: #f1effe; color: #5b4ef5; }

    .rm-kpi-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
    .rm-kpi-box { background: #fff; border-radius: 14px; padding: 18px 20px; box-shadow: var(--shadow-card); border: 1px solid #ecebf2; }
    .rm-kpi-label { display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: #6c6d7a; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; }
    .rm-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; flex-shrink: 0; }
    .rm-kpi-num { font-size: 30px; font-weight: 800; margin: 6px 0 2px; color: #1d1d24; }
    .rm-kpi-sub { font-size: 12px; font-weight: 600; }

    .rm-filter-card { background: #fff; border-radius: 14px; padding: 18px 20px; border: 1px solid #ecebf2; box-shadow: var(--shadow-card); margin-bottom: 18px; }
    .rm-filter-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto; gap: 10px; align-items: end; }
    .rm-field label { display: block; font-size: 11.5px; font-weight: 700; color: #5c5c6b; margin-bottom: 5px; }
    .rm-input, .rm-select {
        width: 100%; height: 39px; padding: 0 12px; border-radius: 9px;
        border: 1px solid #dcdbe6; background: #fbfbfe; font-family: inherit;
        font-size: 13px; color: #222;
    }
    .rm-input:focus, .rm-select:focus { outline: none; border-color: var(--primary); background: #fff; }

    .rm-help-panel {
        display: none; background: #f4f7ff; border: 1px solid #d5e0ff; border-radius: 12px;
        padding: 16px 20px; margin-bottom: 18px; font-size: 13px; color: #2c3550; line-height: 1.6;
    }
    .rm-help-panel.open { display: block; }
    .rm-help-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 10px; }
    .rm-help-item { background: #fff; border-radius: 10px; padding: 12px 14px; border: 1px solid #e4e9fa; }

    /* Formal SECD2613 WYSIWYG Report Sheet */
    .report-sheet {
        background: #fff; border-radius: 16px; border: 1px solid #e5e4ef;
        box-shadow: var(--shadow-card); overflow: hidden; margin-bottom: 20px;
    }
    .report-header {
        padding: 22px 26px; background: linear-gradient(135deg, #fbfaff 0%, #f1f6ff 100%);
        border-bottom: 2px solid #dfe4f3;
        display: flex; justify-content: space-between; align-items: flex-start; gap: 18px; flex-wrap: wrap;
    }
    .report-org { font-size: 11px; font-weight: 800; letter-spacing: 1px; color: var(--brand-maroon); text-transform: uppercase; margin-bottom: 4px; }
    .report-title { font-size: 20px; font-weight: 800; color: #191a24; margin: 0 0 6px; }
    .report-meta-grid { display: flex; flex-wrap: wrap; gap: 16px; font-size: 12.5px; color: #565868; }
    .report-meta-box { text-align: right; font-size: 12px; color: #55586a; line-height: 1.65; }

    .report-body { padding: 20px 26px; }
    .report-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .report-table thead th {
        background: #f2f1fc; color: #474560; font-weight: 700; font-size: 12px;
        text-transform: uppercase; letter-spacing: 0.35px;
        padding: 11px 12px; border-bottom: 2px solid #dcdaf2; text-align: left;
    }
    .report-table th.num, .report-table td.num { text-align: right; font-variant-numeric: tabular-nums; }
    .report-table td { padding: 11px 12px; border-bottom: 1px solid #f0eff6; vertical-align: middle; }
    .report-table tbody tr.data-row:hover { background: #faf9ff; }

    .report-table tr.group-header-row td {
        background: #f7f8fc; font-weight: 800; font-size: 13px; color: #262738;
        padding: 10px 12px; border-top: 2px solid #e1e3f0; border-bottom: 1px solid #e1e3f0;
    }
    .report-table tr.group-subtotal-row td {
        background: #fcfbff; font-weight: 700; font-size: 12.5px; color: #3c3a57;
        border-top: 1px dashed #c8c6e0; border-bottom: 2px solid #e2e1ef; padding: 10px 12px;
    }
    .report-table tr.grand-total-row td {
        background: #eceaff; font-weight: 800; font-size: 13.5px; color: #231f52;
        border-top: 2px solid #5b4ef5; padding: 13px 12px;
    }

    .report-footer {
        padding: 14px 26px; background: #fafafe; border-top: 1px solid #e8e7f2;
        display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;
        font-size: 12px; color: #676879;
    }

    .summary-visual-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 20px; margin-bottom: 22px; }
    .rm-pie { width: 170px; height: 170px; border-radius: 50%; flex-shrink: 0; }
    .ref-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
    .ref-done { background: #ddf8e4; color: #1b7a3d; }
    .ref-wait { background: #fff2c6; color: #9e6b00; }
    .parent-link { color: #3a32a8; font-weight: 600; text-decoration: none; }
    .parent-link:hover { text-decoration: underline; }

    .rm-export-bar {
        background: #dcebff; border-radius: 14px; padding: 18px 22px;
        display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;
    }

    @media (max-width: 1080px) {
        .rm-kpi-4 { grid-template-columns: repeat(2, 1fr); }
        .rm-filter-grid { grid-template-columns: 1fr 1fr; }
        .summary-visual-grid, .rm-help-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .rm-kpi-4, .rm-filter-grid { grid-template-columns: 1fr; }
    }
    @media print {
        .report-sheet { border: 1px solid #bbb; box-shadow: none; border-radius: 0; }
        .report-header { background: #f6f6f6 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .risk-badge, .ref-pill, .report-table tr.grand-total-row td, .report-table tr.group-header-row td {
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
    }
=======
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
>>>>>>> Stashed changes
</style>
@endpush

@section('content')
<<<<<<< Updated upstream
    <div class="aess-breadcrumb no-print"><span>NGO</span> <span>/</span> <span>Report management</span></div>

    <div class="aess-page-header no-print">
        <div>
            <h1 class="aess-page-title">Report management</h1>
            <p class="aess-page-subtitle">Structured NGO Screening Outputs — Only Showing Reports Confirmed &amp; Shared by Parents</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="button" class="aess-btn aess-btn-white" onclick="document.getElementById('rmHelpPanel').classList.toggle('open')" title="Toggle Report Guide">
                ❓ Report Guide
            </button>
            <button type="button" class="aess-btn aess-btn-white" onclick="window.openAdminCalendarPopup && window.openAdminCalendarPopup()">
                📅 Pick Date
            </button>
            <a href="{{ route('admin.dashboard') }}" class="aess-btn aess-btn-back">← Back</a>
        </div>
    </div>

    @if (session('success'))
        <div class="aess-alert aess-alert-success no-print">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="aess-alert aess-alert-error no-print">{{ $errors->first() }}</div>
    @endif

    {{-- Context-Sensitive Help Panel (UI Design Guideline #4) --}}
    <div class="rm-help-panel no-print" id="rmHelpPanel">
        <strong>How to use NGO Screening Reports (Output &amp; UI Design Standard):</strong>
        <div class="rm-help-grid">
            <div class="rm-help-item">
                <strong>📋 Detailed Report</strong><br>
                Displays every matching M-CHAT-R screening record with <em>Control Breaks</em> (grouped by Risk Level or Month), Group Subtotals, and Grand Totals.
            </div>
            <div class="rm-help-item">
                <strong>🚨 Exception Report</strong><br>
                Filters automatically to <em>action-required</em> cases only (High &amp; Moderate Risk) so NGO staff can follow up immediately.
            </div>
            <div class="rm-help-item">
                <strong>📊 Summary Report</strong><br>
                High-level decision overview showing one summary line per Risk Level and per Month with % share and average scores.
            </div>
        </div>
        <div style="margin-top:10px; font-size:12.5px;">
            <strong>Color Standard:</strong>
            <span class="risk-badge risk-high" style="margin:0 4px;">RED = High Risk (8–20, Immediate Action)</span>
            <span class="risk-badge risk-moderate" style="margin:0 4px;">YELLOW = Moderate Risk (3–7, Caution / Follow-Up)</span>
            <span class="risk-badge risk-low" style="margin:0 4px;">GREEN = Low Risk (0–2, Routine)</span>
        </div>
    </div>

    {{-- 3 Report Type Tabs --}}
    @php
        $baseQuery = array_filter([
            'search' => $filters['search'],
            'risk' => $filters['risk'],
            'month' => $filters['month'],
            'date_from' => $filters['date_from'],
            'date_to' => $filters['date_to'],
        ], fn ($v) => $v !== '' && $v !== null);
        $exceptionTotal = $overallStats['high'] + $overallStats['moderate'];
    @endphp
    <div class="rm-tabs no-print" role="tablist" aria-label="Report Type">
        <a href="{{ route('admin.reports', array_merge($baseQuery, ['report_type' => 'detailed'])) }}"
           class="rm-tab {{ $reportType === 'detailed' ? 'active' : '' }}">
            📋 Detailed Report <span class="rm-tab-badge">{{ $overallStats['total'] }}</span>
        </a>
        <a href="{{ route('admin.reports', array_merge($baseQuery, ['report_type' => 'exception'])) }}"
           class="rm-tab {{ $reportType === 'exception' ? 'active' : '' }}">
            🚨 Exception Report <span class="rm-tab-badge">{{ $exceptionTotal }}</span>
        </a>
        <a href="{{ route('admin.reports', array_merge($baseQuery, ['report_type' => 'summary'])) }}"
           class="rm-tab {{ $reportType === 'summary' ? 'active' : '' }}">
            📊 Summary Report <span class="rm-tab-badge">Overview</span>
        </a>
    </div>

    {{-- KPI Strip (Traffic-light color semantics: Red / Yellow / Green) --}}
    <div class="rm-kpi-4 no-print">
        <div class="rm-kpi-box">
            <div class="rm-kpi-label"><span class="rm-dot" style="background:#5b4ef5;"></span> Matching Reports</div>
            <div class="rm-kpi-num">{{ $stats['total'] }}</div>
            <div class="rm-kpi-sub" style="color:#5b4ef5;">Avg Score: {{ number_format($stats['avg_score'], 1) }} / 20</div>
        </div>
        <div class="rm-kpi-box">
            <div class="rm-kpi-label"><span class="rm-dot" style="background:#e03131;"></span> High Risk (Stop)</div>
            <div class="rm-kpi-num">{{ $stats['high'] }}</div>
            <div class="rm-kpi-sub" style="color:#c92a2a;">{{ $stats['high_need_referral'] }} pending referral</div>
        </div>
        <div class="rm-kpi-box">
            <div class="rm-kpi-label"><span class="rm-dot" style="background:#f0ad00;"></span> Moderate (Caution)</div>
            <div class="rm-kpi-num">{{ $stats['moderate'] }}</div>
            <div class="rm-kpi-sub" style="color:#9e6b00;">Follow-up recommended</div>
        </div>
        <div class="rm-kpi-box">
            <div class="rm-kpi-label"><span class="rm-dot" style="background:#2b8a3e;"></span> Low Risk (Go)</div>
            <div class="rm-kpi-num">{{ $stats['low'] }}</div>
            <div class="rm-kpi-sub" style="color:#1b7a3d;">{{ $stats['referred'] }} total referred</div>
        </div>
    </div>

    {{-- Search & Filter Controls --}}
    <form method="GET" action="{{ route('admin.reports') }}" class="rm-filter-card no-print">
        <input type="hidden" name="report_type" value="{{ $reportType }}">
        <div class="rm-filter-grid">
            <div class="rm-field">
                <label for="rmSearch">Search Records</label>
                <input id="rmSearch" type="text" name="search" class="rm-input"
                       value="{{ $filters['search'] }}"
                       placeholder="Report ID, child name, MyKad, parent name or email...">
            </div>

            <div class="rm-field">
                <label for="rmRisk">Risk Level</label>
                <select id="rmRisk" name="risk" class="rm-select">
                    <option value="">All Levels</option>
                    <option value="High" {{ strcasecmp($filters['risk'], 'High') === 0 ? 'selected' : '' }}>🔴 High Risk</option>
                    <option value="Moderate" {{ strcasecmp($filters['risk'], 'Moderate') === 0 ? 'selected' : '' }}>🟡 Moderate Risk</option>
                    @if ($reportType !== 'exception')
                        <option value="Low" {{ strcasecmp($filters['risk'], 'Low') === 0 ? 'selected' : '' }}>🟢 Low Risk</option>
                    @endif
                </select>
            </div>

            <div class="rm-field">
                <label for="rmDateFrom">Date From</label>
                <input id="rmDateFrom" type="date" name="date_from" class="rm-input" value="{{ $filters['date_from'] }}">
            </div>

            <div class="rm-field">
                <label for="rmDateTo">Date To</label>
                <input id="rmDateTo" type="date" name="date_to" class="rm-input" value="{{ $filters['date_to'] }}">
            </div>

            @if ($reportType === 'detailed')
                <div class="rm-field">
                    <label for="rmGroupBy">Control Break</label>
                    <select id="rmGroupBy" name="group_by" class="rm-select">
                        <option value="risk" {{ $groupBy === 'risk' ? 'selected' : '' }}>Group by Risk Level</option>
                        <option value="month" {{ $groupBy === 'month' ? 'selected' : '' }}>Group by Month</option>
                    </select>
                </div>
            @elseif ($reportType === 'exception')
                <div class="rm-field">
                    <label>Referral Filter</label>
                    <label style="display:flex; align-items:center; gap:7px; height:39px; padding:0 10px; background:#fbfbfe; border:1px solid #dcdbe6; border-radius:9px; margin:0; cursor:pointer; font-size:12.5px; font-weight:600; color:#333;">
                        <input type="checkbox" name="pending_only" value="1" {{ $filters['pending_only'] ? 'checked' : '' }}>
                        Pending only
                    </label>
                </div>
            @else
                <div class="rm-field">
                    <label for="rmMonth">Filter Month</label>
                    <input id="rmMonth" type="month" name="month" class="rm-input" value="{{ $filters['month'] }}">
                </div>
            @endif

            <div style="display:flex; gap:8px;">
                <button type="submit" class="aess-btn aess-btn-primary" style="height:39px; padding:0 16px; font-size:13px;">Filter</button>
                <a href="{{ route('admin.reports', ['report_type' => $reportType]) }}" class="aess-btn aess-btn-white" style="height:39px; padding:0 12px; font-size:13px;">Reset</a>
            </div>
        </div>
    </form>

    {{-- =====================================================================
         FORMAL WYSIWYG REPORT SHEET (Report Header + Page Header + Control Breaks + Report Footer + Page Footer)
       ===================================================================== --}}
    @php
        $reportHeading = match ($reportType) {
            'exception' => 'EXCEPTION REPORT — ACTION-REQUIRED SCREENING CASES',
            'summary' => 'MANAGEMENT SUMMARY REPORT — SCREENING OVERVIEW',
            default => 'DETAILED SCREENING REPORT (M-CHAT-R)',
        };
    @endphp

    <section class="report-sheet">
        {{-- Report Header --}}
        <div class="report-header">
            <div>
                <div class="report-org">Autism Early Screening Support System (AESS) · NGO Administration</div>
                <h2 class="report-title">{{ $reportHeading }}</h2>
                <div class="report-meta-grid">
                    <span><strong>Period:</strong> {{ $periodLabel }}</span>
                    <span><strong>Risk Filter:</strong> {{ $filters['risk'] ?: ($reportType === 'exception' ? 'High & Moderate Only' : 'All Risk Levels') }}</span>
                    @if ($filters['search'])
                        <span><strong>Search:</strong> "{{ $filters['search'] }}"</span>
                    @endif
                </div>
            </div>
            <div class="report-meta-box">
                <div><strong>Report Type:</strong> {{ ucfirst($reportType) }} Report</div>
                <div><strong>Generated:</strong> {{ now()->format('d M Y, h:i A') }}</div>
                <div><strong>Prepared By:</strong> NGO Admin ({{ session('admin_username', 'admin') }})</div>
                <div><strong>Records Included:</strong> {{ $stats['total'] }}</div>
            </div>
        </div>

        <div class="report-body">
            @if ($reportType === 'summary')
                {{-- SUMMARY REPORT VIEW --}}
                @php
                    $totalSafe = max(1, $stats['total']);
                    $lowDeg = round(($stats['low'] / $totalSafe) * 360);
                    $modDeg = round(($stats['moderate'] / $totalSafe) * 360);
                    $endLow = $lowDeg;
                    $endMod = $lowDeg + $modDeg;
                @endphp

                <div class="summary-visual-grid">
                    <div>
                        <h3 style="font-size:14.5px; font-weight:800; margin:0 0 12px; color:#2b2c3d;">1. Summary by Risk Classification</h3>
                        <div style="overflow-x:auto;">
                            <table class="report-table">
                                <thead>
                                    <tr>
                                        <th>Risk Classification</th>
                                        <th class="num">Total Cases</th>
                                        <th class="num">Share (%)</th>
                                        <th class="num">Avg Score</th>
                                        <th class="num">Referred</th>
                                        <th class="num">Pending</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($riskSummary as $rs)
                                        @php
                                            $cls = strtolower($rs['risk_level']) === 'high' ? 'risk-high' : (strtolower($rs['risk_level']) === 'moderate' ? 'risk-moderate' : 'risk-low');
                                        @endphp
                                        <tr class="data-row">
                                            <td><span class="risk-badge {{ $cls }}">{{ $rs['risk_level'] }} Risk</span></td>
                                            <td class="num"><strong>{{ $rs['count'] }}</strong></td>
                                            <td class="num">{{ number_format($rs['pct'], 1) }}%</td>
                                            <td class="num">{{ number_format($rs['avg_score'], 1) }} / 20</td>
                                            <td class="num">{{ $rs['referred'] }}</td>
                                            <td class="num">{{ $rs['pending'] }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="grand-total-row">
                                        <td>GRAND TOTAL</td>
                                        <td class="num">{{ $stats['total'] }}</td>
                                        <td class="num">{{ $stats['total'] > 0 ? '100.0%' : '0.0%' }}</td>
                                        <td class="num">{{ number_format($stats['avg_score'], 1) }} / 20</td>
                                        <td class="num">{{ $stats['referred'] }}</td>
                                        <td class="num">{{ $stats['pending'] }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div style="background:#fafafe; border:1px solid #ecebf5; border-radius:14px; padding:18px; display:flex; flex-direction:column; justify-content:center;">
                        <h3 style="font-size:14px; font-weight:800; margin:0 0 14px; color:#2b2c3d;">Risk Distribution Chart</h3>
                        <div style="display:flex; align-items:center; justify-content:center; gap:22px; flex-wrap:wrap;">
                            @if ($stats['total'] > 0)
                                <div class="rm-pie" style="background: conic-gradient(#8ce99a 0deg {{ $endLow }}deg, #ffe082 {{ $endLow }}deg {{ $endMod }}deg, #ff8a8a {{ $endMod }}deg 360deg);"></div>
                            @else
                                <div class="rm-pie" style="background:#eef1f7; display:flex; align-items:center; justify-content:center; color:#8b90a0; font-size:12.5px; font-weight:700; text-align:center;">No records<br>in period</div>
                            @endif
                            <div style="display:flex; flex-direction:column; gap:10px; font-size:13px;">
                                <div><span class="rm-dot" style="background:#ff8a8a; margin-right:8px;"></span>High: <strong>{{ $stats['high'] }}</strong></div>
                                <div><span class="rm-dot" style="background:#ffe082; margin-right:8px;"></span>Moderate: <strong>{{ $stats['moderate'] }}</strong></div>
                                <div><span class="rm-dot" style="background:#8ce99a; margin-right:8px;"></span>Low: <strong>{{ $stats['low'] }}</strong></div>
                                <a href="{{ route('admin.reports.charts') }}" class="no-print" style="margin-top:4px; font-size:12.5px; color:#5b4ef5; font-weight:700; text-decoration:none;">Open Full Graphs →</a>
                            </div>
                        </div>
                    </div>
                </div>

                <h3 style="font-size:14.5px; font-weight:800; margin:6px 0 12px; color:#2b2c3d;">2. Monthly Screening Summary (One Line per Month)</h3>
                <div style="overflow-x:auto;">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="num">Total Screened</th>
                                <th class="num">High Risk</th>
                                <th class="num">Moderate Risk</th>
                                <th class="num">Low Risk</th>
                                <th class="num">Avg Score</th>
                                <th class="num">Referred</th>
                                <th class="no-print">Drill-Down</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($monthlySummary as $m)
                                <tr class="data-row">
                                    <td><strong>{{ $m['label'] }}</strong></td>
                                    <td class="num"><strong>{{ $m['total'] }}</strong></td>
                                    <td class="num" style="color:#c92a2a; font-weight:700;">{{ $m['high'] }}</td>
                                    <td class="num" style="color:#9e6b00; font-weight:700;">{{ $m['moderate'] }}</td>
                                    <td class="num" style="color:#1b7a3d; font-weight:700;">{{ $m['low'] }}</td>
                                    <td class="num">{{ number_format($m['avg_score'], 1) }} / 20</td>
                                    <td class="num">{{ $m['referred'] }}</td>
                                    <td class="no-print">
                                        @if ($m['ym'] !== 'Unknown')
                                            <a href="{{ route('admin.reports', ['report_type' => 'detailed', 'month' => $m['ym']]) }}" style="color:#5b4ef5; font-weight:700; text-decoration:none;">View Detail →</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" style="text-align:center; color:#888; padding:26px;">No screening records match the current filter.</td></tr>
                            @endforelse
                            @if (!empty($monthlySummary))
                                <tr class="grand-total-row">
                                    <td>REPORT GRAND TOTAL ({{ count($monthlySummary) }} {{ count($monthlySummary) === 1 ? 'Month' : 'Months' }})</td>
                                    <td class="num">{{ $stats['total'] }}</td>
                                    <td class="num">{{ $stats['high'] }}</td>
                                    <td class="num">{{ $stats['moderate'] }}</td>
                                    <td class="num">{{ $stats['low'] }}</td>
                                    <td class="num">{{ number_format($stats['avg_score'], 1) }} / 20</td>
                                    <td class="num">{{ $stats['referred'] }}</td>
                                    <td class="no-print"></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            @else
                {{-- DETAILED REPORT & EXCEPTION REPORT (with Control Breaks + Group Subtotals + Grand Total) --}}
                @if ($reportType === 'exception')
                    <div style="background:#fff5f5; border:1px solid #ffd5d5; color:#a52222; border-radius:10px; padding:12px 16px; margin-bottom:16px; font-size:13px; font-weight:600;">
                        🚨 Exception Criteria: Showing only <strong>High Risk</strong> and <strong>Moderate Risk</strong> screening records that require NGO monitoring or clinical referral follow-up.
                    </div>
                @endif

                {{-- Bulk Select & Delete Toolbar --}}
                <form id="bulkDeleteReportsForm" method="POST" action="{{ route('admin.reports.bulk-delete') }}" class="no-print"
                      onsubmit="return confirm('Delete the selected screening report(s) permanently? This cannot be undone.');"
                      style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                    @csrf
                    <label style="display:inline-flex; align-items:center; gap:7px; font-size:12.5px; font-weight:700; color:#4f5062; cursor:pointer;">
                        <input type="checkbox" id="selectAllReports"> Select all visible reports
                    </label>
                    <button type="submit" id="bulkDeleteReportsBtn" disabled
                            class="aess-btn" style="background:#ffe5e5; color:#c92a2a; padding:7px 14px; font-size:12.5px; opacity:0.55; cursor:not-allowed;">
                        🗑️ Delete Selected (<span id="selectedReportsCount">0</span>)
                    </button>
                </form>

                <div style="overflow-x:auto;">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th class="no-print" style="width:36px;"></th>
                                <th>Report ID</th>
                                <th>Child Name</th>
                                <th>Age</th>
                                <th>Parent</th>
                                <th>Screening Date</th>
                                <th class="num">Score</th>
                                <th>Risk Level</th>
                                <th>Referral</th>
                                <th class="no-print">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($groupedRecords as $group)
                                {{-- Control Break Group Header --}}
                                <tr class="group-header-row">
                                    <td colspan="10">
                                        @if ($group['badge_class'] !== 'group-neutral')
                                            <span class="risk-badge {{ $group['badge_class'] }}" style="margin-right:8px;">{{ $group['key'] }}</span>
                                        @else
                                            <span style="margin-right:6px;">📅</span>
                                        @endif
                                        {{ $group['label'] }}
                                        <span style="font-weight:600; color:#6b6c7e; font-size:12px; margin-left:8px;">({{ $group['count'] }} {{ $group['count'] === 1 ? 'record' : 'records' }})</span>
                                    </td>
                                </tr>

                                {{-- Detail Lines --}}
                                @foreach ($group['items'] as $s)
                                    @php
                                        $lvlClass = strtolower($s['risk_level']) === 'high' ? 'risk-high' : (strtolower($s['risk_level']) === 'moderate' ? 'risk-moderate' : 'risk-low');
                                    @endphp
                                    <tr class="data-row">
                                        <td class="no-print">
                                            <input type="checkbox" class="report-row-chk" name="report_ids[]" value="{{ $s['report_id'] }}" form="bulkDeleteReportsForm" aria-label="Select {{ $s['report_id'] }}">
                                        </td>
                                        <td style="font-family:monospace; font-size:12px; color:#555;">{{ $s['report_id'] }}</td>
                                        <td>
                                            <strong>{{ $s['child_name'] }}</strong>
                                            @if (!empty($s['mykad']) && $s['mykad'] !== '-')
                                                <div style="font-size:11.5px; color:#777;">MyKad: {{ $s['mykad'] }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $s['age'] }}</td>
                                        <td>
                                            @if (!empty($s['user_id']))
                                                <a href="{{ route('admin.parents.show', ['userId' => $s['user_id']]) }}" class="parent-link" title="View Parent Info">
                                                    {{ $s['parent_name'] }}
                                                </a>
                                            @else
                                                {{ $s['parent_name'] }}
                                            @endif
                                            <div style="font-size:11.5px; color:#777;">{{ $s['parent_email'] }}</div>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($s['date'])->format('d/m/Y') }}</td>
                                        <td class="num"><strong>{{ $s['score'] }}/20</strong></td>
                                        <td><span class="risk-badge {{ $lvlClass }}">{{ $s['risk_level'] }}</span></td>
                                        <td>
                                            @if (!empty($s['referred']))
                                                <span class="ref-pill ref-done">✓ Referred</span>
                                            @else
                                                <span class="ref-pill ref-wait">Pending</span>
                                            @endif
                                        </td>
                                        <td class="no-print" style="white-space:nowrap;">
                                            <a href="{{ route('admin.reports.show', ['reportId' => $s['report_id']]) }}" style="color:#5b4ef5; font-weight:700; text-decoration:none; margin-right:8px;">Inspect →</a>
                                            @if ($reportType === 'exception' && empty($s['referred']))
                                                <form method="POST" action="{{ route('admin.reports.email', ['reportId' => $s['report_id']]) }}" style="display:inline; margin-right:6px;">
                                                    @csrf
                                                    <button type="submit" style="background:#ffe8e8; color:#c92a2a; border:none; border-radius:7px; padding:4px 9px; font-size:11.5px; font-weight:700; cursor:pointer;">📧 Follow-Up</button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('admin.reports.delete', ['reportId' => $s['report_id']]) }}" style="display:inline;"
                                                  onsubmit="return confirm('Delete screening report {{ $s['report_id'] }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete Report" style="background:#fff0f0; color:#c92a2a; border:1px solid #f7c7c7; border-radius:7px; padding:3px 8px; font-size:11.5px; font-weight:700; cursor:pointer;">🗑️</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach

                                {{-- Control Break Group Footer / Subtotal --}}
                                <tr class="group-subtotal-row">
                                    <td colspan="6">Subtotal — {{ $group['label'] }} ({{ $group['count'] }} {{ $group['count'] === 1 ? 'case' : 'cases' }})</td>
                                    <td class="num">Avg {{ number_format($group['avg_score'], 1) }}/20</td>
                                    <td colspan="3">Referred: {{ $group['referred_count'] }} · Pending: {{ $group['pending_count'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" style="text-align:center; color:#888; padding:32px;">
                                        @if ($reportType === 'exception')
                                            No High or Moderate risk exception cases match the selected filters.
                                        @else
                                            No screening reports match the selected filters yet.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse

                            {{-- Report Footer / Grand Total --}}
                            @if ($stats['total'] > 0)
                                <tr class="grand-total-row">
                                    <td colspan="6">REPORT GRAND TOTAL ({{ $stats['total'] }} {{ $stats['total'] === 1 ? 'Screening' : 'Screenings' }})</td>
                                    <td class="num">Avg {{ number_format($stats['avg_score'], 1) }}/20</td>
                                    <td colspan="3">High: {{ $stats['high'] }} · Moderate: {{ $stats['moderate'] }} · Low: {{ $stats['low'] }} · Referred: {{ $stats['referred'] }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Page Footer --}}
        <div class="report-footer">
            <span><strong>Note:</strong> M-CHAT-R screening outcomes are early developmental indicators and do not constitute a formal clinical diagnosis.</span>
            <span>Internal NGO Output · Page 1 of 1</span>
        </div>
    </section>

    {{-- Export & Management Actions --}}
    @php
        $exportQuery = array_filter([
            'report_type' => $reportType,
            'search' => $filters['search'],
            'risk' => $filters['risk'],
            'month' => $filters['month'],
            'date_from' => $filters['date_from'],
            'date_to' => $filters['date_to'],
            'pending_only' => $filters['pending_only'] ? 1 : null,
        ], fn ($v) => $v !== '' && $v !== null);
    @endphp
    <div class="rm-export-bar no-print">
        <div>
            <strong style="font-size:15px; color:#1d2740;">Output &amp; Export Options (WYSIWYG)</strong>
            <div style="font-size:12.5px; color:#495978;">Print directly as PDF or export the currently filtered {{ ucfirst($reportType) }} report to CSV.</div>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="button" class="aess-btn aess-btn-white" onclick="window.print()" style="color:#4b3fe0;">🖨️ Print / PDF</button>
            <a href="{{ route('admin.reports.export', $exportQuery) }}" class="aess-btn aess-btn-white" style="color:#4b3fe0;">📥 Export CSV</a>
            <a href="{{ route('admin.reports.charts') }}" class="aess-btn aess-btn-white" style="color:#4b3fe0;">📊 View Charts</a>
            <a href="{{ route('admin.questions') }}" class="aess-btn aess-btn-white" style="color:#4b3fe0;">📝 Manage Questions</a>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function() {
        const selectAll = document.getElementById('selectAllReports');
        const btn = document.getElementById('bulkDeleteReportsBtn');
        const countEl = document.getElementById('selectedReportsCount');
        const rows = Array.from(document.querySelectorAll('.report-row-chk'));
        if (!selectAll || !btn || !rows.length) return;

        function syncState() {
            const checked = rows.filter((c) => c.checked).length;
            countEl.textContent = checked;
            btn.disabled = checked === 0;
            btn.style.opacity = checked === 0 ? '0.55' : '1';
            btn.style.cursor = checked === 0 ? 'not-allowed' : 'pointer';
            selectAll.checked = checked > 0 && checked === rows.length;
        }

        selectAll.addEventListener('change', () => {
            rows.forEach((c) => { c.checked = selectAll.checked; });
            syncState();
        });
        rows.forEach((c) => c.addEventListener('change', syncState));
    })();
</script>
@endpush
=======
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
>>>>>>> Stashed changes
