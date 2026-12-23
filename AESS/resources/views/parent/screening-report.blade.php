@extends('layouts.parent-screening')

@section('title', 'Screening Report | AESS')
@section('main_bg', 'bg-lavender')

@push('styles')
<style>
    .rep-meta { display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: 13px; color: #555; margin-bottom: 18px; }
    .rep-top-grid { display: grid; grid-template-columns: 0.75fr 1.25fr; gap: 18px; margin-bottom: 20px; }
    .rep-cream { background: #fff9dc; border-radius: 16px; padding: 24px 26px; }
    .rep-answers { background: #fff9dc; border-radius: 18px; padding: 24px 26px; margin-bottom: 20px; }
    .rep-answer-row { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 13px 0; border-bottom: 1px solid #efe7c4; font-size: 13.5px; line-height: 1.5; }
    .rep-answer-row:last-child { border-bottom: none; }
    .rep-bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 24px; }
    .rep-pink { background: #ffe5e5; border-radius: 16px; padding: 24px 26px; }
    .rep-green { background: #d9fce0; border-radius: 16px; padding: 24px 26px; }
    @media (max-width: 780px) { .rep-top-grid, .rep-bottom-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb no-print"><a href="{{ route('parent.dashboard') }}">Home</a> <span>/</span> <a href="{{ route('parent.screening') }}">Report</a> <span>/</span> <span>Screening report</span></div>

    <div class="aess-page-header">
        <h1 class="aess-page-title">SCREENING REPORT</h1>
        <button type="button" class="aess-btn aess-btn-primary no-print" onclick="window.print()">📥 Print / Download PDF</button>
    </div>

    <div class="rep-meta">
        <span><strong>Child:</strong> {{ $report['child_name'] }} · <strong>Screening Date:</strong> {{ \Carbon\Carbon::parse($report['date'])->format('d F Y') }}</span>
        <span><strong>Report ID:</strong> {{ $report['report_id'] }}</span>
    </div>

    @php $lvlColor = strtolower($report['risk_level']) === 'high' ? '#d92d20' : (strtolower($report['risk_level']) === 'moderate' ? '#ff3b4e' : '#1b8a4b'); @endphp

    <div class="rep-top-grid">
        <div class="rep-cream">
            <div style="font-size:13px; font-weight:800; margin-bottom:10px;">🏆 OVERALL RESULT</div>
            <div style="font-size:20px; font-weight:800; color:{{ $lvlColor }}; margin-bottom:8px;">{{ strtoupper($report['risk_level']) }} RISK</div>
            <div style="font-size:24px; font-weight:800;">Score: {{ $report['score'] }}/20</div>
        </div>
        <div class="rep-cream">
            <div style="font-size:14px; font-weight:800; margin-bottom:10px;">Recommendation:</div>
            <p style="margin:0; font-size:14.5px; line-height:1.6;">{{ $report['recommendation'] }}</p>
        </div>
    </div>

    <section class="rep-answers">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px;">
            <h2 style="font-size:16px; font-weight:800; margin:0;">📝 M-CHAT-R Answers ({{ count($questions) }} Questions)</h2>
            <span style="font-size:12px; color:#6b6550; font-weight:600;">Auto-calculated from your YES / NO answers</span>
        </div>
        @foreach ($questions as $q)
            @php
                $ans = strtoupper($report['answers'][$q['number']] ?? 'NO');
                $riskAns = \App\Services\AessDataStore::mchatRiskAnswerForQuestion((int) $q['number']);
                $isRisk = ($ans === $riskAns);
            @endphp
            <div class="rep-answer-row">
                <div><strong style="color:#777; margin-right:8px;">{{ $q['number'] }}.</strong>{{ $q['text'] }}</div>
                <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
                    <span style="font-size:12px; font-weight:800; padding:3px 9px; border-radius:8px; background:#fff; border:1px solid #e3dab2; color:#333;">{{ $ans }}</span>
                    <span class="risk-badge {{ $isRisk ? 'risk-high' : 'risk-low' }}" style="font-size:11.5px;">
                        {{ $isRisk ? '⚠ Risk (+1)' : '✓ Pass (0)' }}
                    </span>
                </div>
            </div>
        @endforeach
    </section>

    <div class="rep-bottom-grid">
        <div class="rep-pink">
            <h3 style="font-size:16px; font-weight:800; margin:0 0 12px;">📊 Scoring Guide</h3>
            <p style="margin:0 0 8px; font-size:13.5px;"><strong>0–2 points</strong> : Low Risk</p>
            <p style="margin:0 0 8px; font-size:13.5px;"><strong>3–7 points</strong> : Moderate Risk</p>
            <p style="margin:0; font-size:13.5px;"><strong>8–20 points</strong> : High Risk</p>
        </div>
        <div class="rep-green">
            <h3 style="font-size:16px; font-weight:800; margin:0 0 12px;">💡 Recommendations &amp; Resources</h3>
            <ul style="margin:0; padding-left:18px; font-size:13.5px; line-height:1.8;">
                <li>Contact early intervention center</li>
                <li>Use communication board daily</li>
                <li>Track behavioral changes</li>
                <li>Re-screen in 6 months</li>
            </ul>
        </div>
    </div>

    <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
        <form method="POST" action="{{ route('parent.notifications.rescreen') }}" style="margin:0;">
            @csrf
            <input type="hidden" name="child_name" value="{{ $report['child_name'] }}">
            <button type="submit" class="aess-btn aess-btn-sky">🔔 Set Reminder to Re-screen (6 Months)</button>
        </form>
        <a href="{{ route('parent.screening') }}" class="aess-btn" style="background:#f5def5; color:#2b2333;">Close &amp; Back</a>
    </div>
@endsection
