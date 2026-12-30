@extends('layouts.admin', ['activeNav' => 'reports'])

@section('title', 'Screening Report Detail | AESS')

@push('styles')
<style>
    .ngorep-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 20px; }
    .info-sky-card { background: #eaf8ff; border-radius: 16px; padding: 22px 24px; }
    .info-row { display: grid; grid-template-columns: 90px 1fr; gap: 8px; font-size: 13.5px; margin-bottom: 8px; }
    .info-row span:first-child { color: #6b7280; }
    .ngorep-bottom { display: grid; grid-template-columns: 1.35fr 0.85fr; gap: 20px; margin-top: 22px; }
    @media (max-width: 820px) { .ngorep-grid, .ngorep-bottom { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb no-print"><span>NGO</span> <span>/</span> <a href="{{ route('admin.reports') }}">Report management</a> <span>/</span> <span>SCREENING REPORT</span></div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">SCREENING REPORT</h1>
            <p class="aess-page-subtitle">{{ $report['child_name'] }} · {{ $report['report_id'] }}</p>
        </div>
        <a href="{{ route('admin.reports') }}" class="aess-btn aess-btn-back no-print">← Back</a>
    </div>

    @if (session('success'))
        <div class="aess-alert aess-alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="aess-alert aess-alert-error">{{ $errors->first() }}</div>
    @endif

    @php $lvlColor = strtolower($report['risk_level']) === 'high' ? '#d92d20' : (strtolower($report['risk_level']) === 'moderate' ? '#ff3b4e' : '#1b8a4b'); @endphp

    <div class="ngorep-grid">
        <div style="display:flex; flex-direction:column; gap:16px;">
            <div class="info-sky-card">
                <h2 style="font-size:15px; font-weight:800; margin:0 0 12px;">👶 CHILD INFO</h2>
                <div class="info-row"><span>Name</span><strong>{{ $report['child_name'] }}</strong></div>
                <div class="info-row"><span>MyKad</span><strong>{{ $report['mykad'] ?? '-' }}</strong></div>
                <div class="info-row"><span>Age</span><strong>{{ $report['age'] ?? '-' }}</strong></div>
                <div class="info-row"><span>Date</span><strong>{{ \Carbon\Carbon::parse($report['date'])->format('d M Y') }}</strong></div>
            </div>

            <div class="info-sky-card">
<<<<<<< Updated upstream
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                    <h2 style="font-size:15px; font-weight:800; margin:0;">👪 PARENT</h2>
                    @if (!empty($report['user_id']))
                        <a href="{{ route('admin.parents.show', ['userId' => $report['user_id']]) }}" class="no-print" style="font-size:12.5px; font-weight:700; color:#5b4ef5; text-decoration:none;">View Full Parent Info →</a>
                    @endif
                </div>
=======
                <h2 style="font-size:15px; font-weight:800; margin:0 0 12px;">👪 PARENT</h2>
>>>>>>> Stashed changes
                <div class="info-row"><span>Name</span><strong>{{ $report['parent_name'] }}</strong></div>
                <div class="info-row"><span>Phone</span><strong>{{ $report['parent_phone'] ?? '-' }}</strong></div>
                <div class="info-row"><span>Email</span><strong>{{ $report['parent_email'] ?? '-' }}</strong></div>
            </div>
        </div>

        <div style="display:flex; flex-direction:column; gap:16px;">
            <div class="info-sky-card" style="flex:1;">
                <h2 style="font-size:15px; font-weight:800; margin:0 0 10px;">🏆 OVERALL RESULT</h2>
                <div style="font-size:22px; font-weight:800; color:{{ $lvlColor }}; margin-bottom:6px;">{{ $report['risk_level'] }} Risk</div>
                <div style="font-size:22px; font-weight:800; margin-bottom:14px;">Score: {{ $report['score'] }}/20</div>
                <p style="font-size:13.5px; line-height:1.55; margin:0; color:#333;"><strong>Recommendation:</strong><br>{{ $report['recommendation'] }}</p>
            </div>
            <div class="aess-card" style="padding:18px 22px; font-size:13px; line-height:1.75;">
                0–2 points : Low Risk<br>3–7 points : Moderate Risk<br>8–20 points : High Risk
            </div>
        </div>
    </div>

    <section class="aess-card" style="padding:0; overflow:hidden;">
        <div style="background:#edf5ff; padding:16px 24px; display:flex; justify-content:space-between; font-weight:800; font-size:15px;">
            <span>📝 M-CHAT-R Answers ({{ count($questions) }} Questions)</span>
<<<<<<< Updated upstream
            <span style="font-size:12.5px; color:#6b7280;">Parent Answer · Auto Score</span>
        </div>
        <div style="padding:8px 24px;">
            @foreach ($questions as $q)
                @php
                    $ans = strtoupper($report['answers'][$q['number']] ?? 'NO');
                    $riskAns = \App\Services\AessDataStore::mchatRiskAnswerForQuestion((int) $q['number']);
                    $isRisk = ($ans === $riskAns);
                @endphp
                <div style="display:flex; justify-content:space-between; align-items:center; gap:18px; padding:13px 0; border-bottom:1px solid #f0eff5; font-size:13.5px;">
                    <div><strong style="color:#888; margin-right:8px;">{{ $q['number'] }}.</strong>{{ $q['text'] }}</div>
                    <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
                        <span style="font-size:12px; font-weight:800; padding:3px 9px; border-radius:8px; background:#f5f6fb; border:1px solid #e1e3ee; color:#333;">{{ $ans }}</span>
                        <span class="risk-badge {{ $isRisk ? 'risk-high' : 'risk-low' }}" style="font-size:11.5px;">
                            {{ $isRisk ? '⚠ Risk (+1)' : '✓ Pass (0)' }}
                        </span>
                    </div>
=======
            <span style="font-size:12.5px; color:#6b7280;">Answer</span>
        </div>
        <div style="padding:8px 24px;">
            @foreach ($questions as $q)
                @php $ans = strtoupper($report['answers'][$q['number']] ?? 'NO'); @endphp
                <div style="display:flex; justify-content:space-between; gap:18px; padding:13px 0; border-bottom:1px solid #f0eff5; font-size:13.5px;">
                    <div><strong style="color:#888; margin-right:8px;">{{ $q['number'] }}.</strong>{{ $q['text'] }}</div>
                    <span style="font-size:17px; flex-shrink:0;">{{ $ans === 'YES' ? '✅' : '❌' }}</span>
>>>>>>> Stashed changes
                </div>
            @endforeach
        </div>
    </section>

    <div class="ngorep-bottom">
        <div style="background:#e3fce6; border-radius:16px; padding:22px 24px;">
            <h3 style="font-size:15px; font-weight:800; margin:0 0 14px;">📊 SCREENING HISTORY</h3>
            @foreach ($history as $h)
                @php $cls = strtolower($h['risk_level']) === 'high' ? 'risk-high' : (strtolower($h['risk_level']) === 'moderate' ? 'risk-moderate' : 'risk-low'); @endphp
                <div style="background:#fff; border-radius:10px; padding:12px 16px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center; font-size:13.5px;">
                    <span>{{ \Carbon\Carbon::parse($h['date'])->format('d/m/y') }}</span>
                    <span class="risk-badge {{ $cls }}">{{ $h['risk_level'] }}</span>
                    <strong>{{ $h['score'] }}/20</strong>
                </div>
            @endforeach
        </div>

        <div class="no-print" style="background:#ffe5e5; border-radius:16px; padding:22px 24px; display:flex; flex-direction:column; gap:12px;">
            <h3 style="font-size:15px; font-weight:800; margin:0 0 4px;">Report actions</h3>
<<<<<<< Updated upstream
            @if (!empty($report['user_id']))
                <a href="{{ route('admin.appointments', ['user_id' => $report['user_id'], 'child_id' => $report['child_id'] ?? 0, 'report_id' => $report['report_id']]) }}" class="aess-btn aess-btn-primary" style="width:100%;">🩺 Book Therapist &amp; Email Parent</a>
            @endif
            <button type="button" class="aess-btn aess-btn-white" style="width:100%;" onclick="window.print()">📥 Download PDF</button>
=======
            <button type="button" class="aess-btn aess-btn-primary" style="width:100%;" onclick="window.print()">📥 Download PDF</button>
>>>>>>> Stashed changes
            <form method="POST" action="{{ route('admin.reports.email', ['reportId' => $report['report_id']]) }}" style="margin:0;">
                @csrf
                <button type="submit" class="aess-btn aess-btn-white" style="width:100%; color:#5b4ef5;">📧 Send Email Contact Parent</button>
            </form>
<<<<<<< Updated upstream
            <form method="POST" action="{{ route('admin.reports.delete', ['reportId' => $report['report_id']]) }}" style="margin:0;"
                  onsubmit="return confirm('Delete screening report {{ $report['report_id'] }} permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="aess-btn aess-btn-white" style="width:100%; color:#c92a2a; border-color:#f5c2c2;">🗑️ Delete Screening Report</button>
            </form>
=======
>>>>>>> Stashed changes
        </div>
    </div>
@endsection
