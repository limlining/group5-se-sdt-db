@extends('layouts.parent-screening')

@section('title', 'Screening Complete | AESS')
@section('main_bg', 'bg-lavender')

@push('styles')
<style>
    .result-grid { display: grid; grid-template-columns: 1.45fr 0.85fr; gap: 28px; align-items: start; margin-top: 22px; }
    .result-card { background: #fff9dc; border-radius: 22px; padding: 40px 38px; min-height: 390px; }
    .result-risk { font-size: 24px; font-weight: 800; text-transform: uppercase; margin: 0 0 18px; }
    .result-risk.high { color: #e03131; }
    .result-risk.moderate { color: #ff3b4e; }
    .result-risk.low { color: #1f8a4c; }
    .result-score { font-size: 46px; font-weight: 800; margin: 0 0 28px; }
    .result-divider { height: 1px; background: #e9e2be; margin-bottom: 24px; }
    .result-actions-card { background: #fff; border-radius: 20px; padding: 26px; box-shadow: var(--shadow-card); display: flex; flex-direction: column; gap: 16px; }
    .result-actions-card .aess-btn-sky { width: 100%; height: 46px; font-size: 13.5px; }
    @media (max-width: 840px) { .result-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><a href="{{ route('parent.dashboard') }}">Home</a> <span>/</span> <a href="{{ route('parent.screening') }}">Screening</a> <span>/</span> <span>Result</span></div>
    <h1 class="aess-page-title">SCREENING COMPLETE</h1>

    @if (session('success'))
        <div class="aess-alert aess-alert-success">{{ session('success') }}</div>
    @endif

    @php $lvlLower = strtolower($report['risk_level'] ?? 'moderate'); @endphp

    <div class="result-grid">
        <section class="result-card">
            <h2 class="result-risk {{ $lvlLower }}">{{ strtoupper($report['risk_level']) }} RISK</h2>
            <div class="result-score">Score: {{ $report['score'] }}/20</div>
            <div class="result-divider"></div>
            <p style="font-size:13.5px; font-weight:800; margin:0 0 10px;">Recommendation:</p>
            <p style="font-size:17px; line-height:1.55; margin:0;">{{ $report['recommendation'] }}</p>
        </section>

        <aside class="result-actions-card">
            <a href="{{ route('parent.reports.show', ['reportId' => $report['report_id']]) }}" class="aess-btn aess-btn-sky">📥 Download PDF Report</a>
            <form method="POST" action="{{ route('parent.screening.share', ['reportId' => $report['report_id']]) }}" style="margin:0;">
                @csrf
                <button type="submit" class="aess-btn aess-btn-sky">📧 Shared with your NGO through gmail</button>
            </form>
            <form method="POST" action="{{ route('parent.notifications.rescreen') }}" style="margin:0;">
                @csrf
                <input type="hidden" name="child_name" value="{{ $report['child_name'] }}">
                <button type="submit" class="aess-btn aess-btn-sky">🔔 Set Reminder to Re-screen</button>
            </form>
            <a href="{{ route('parent.dashboard') }}" class="aess-btn aess-btn-sky">Close and back</a>
        </aside>
    </div>
@endsection
