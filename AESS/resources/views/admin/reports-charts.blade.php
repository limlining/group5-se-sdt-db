@extends('layouts.admin', ['activeNav' => 'reports'])

@section('title', 'Report Graphs | AESS')

@push('styles')
<style>
    .charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; margin-top: 22px; }
    .bar-chart-stage { height: 260px; display: flex; align-items: flex-end; justify-content: space-around; padding: 20px 16px 0; }
    .bar-col { display: flex; flex-direction: column; align-items: center; gap: 10px; width: 72px; }
    .bar-rect { width: 58px; border-radius: 10px 10px 4px 4px; min-height: 18px; display: flex; align-items: flex-start; justify-content: center; padding-top: 6px; font-size: 12px; font-weight: 800; }
    @media (max-width: 820px) { .charts-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><span>NGO</span> <span>/</span> <a href="{{ route('admin.reports') }}">Report management</a> <span>/</span> <span>Charts</span></div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">Report management</h1>
            <p class="aess-page-subtitle">SUMMARY TOTAL REPORT UNTIL TODAY</p>
        </div>
        <a href="{{ route('admin.reports') }}" class="aess-btn aess-btn-back">← Back</a>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-bottom:20px;">
        <strong style="font-size:16px;">📋 TOTAL = {{ $stats['total'] }}</strong>
        <button type="button" class="aess-btn aess-btn-primary no-print" onclick="window.print()">EXPORT</button>
    </div>

    @php
        $total = max(1, $stats['total']);
        $maxVal = max(1, $stats['high'], $stats['moderate'], $stats['low']);
        $lowDeg = round(($stats['low'] / $total) * 360);
        $modDeg = round(($stats['moderate'] / $total) * 360);
        $endLow = $lowDeg;
        $endMod = $lowDeg + $modDeg;
    @endphp

    <div class="charts-grid">
        <section class="aess-card">
            <h2 style="font-size:17px; font-weight:800; margin:0 0 22px;">Risk distribution</h2>
            <div style="display:flex; align-items:center; justify-content:center; gap:30px; flex-wrap:wrap;">
                @if ($stats['total'] > 0)
                    <div style="width:220px; height:220px; border-radius:50%; background: conic-gradient(#e7fce9 0deg {{ $endLow }}deg, #ffeeb8 {{ $endLow }}deg {{ $endMod }}deg, #ff8f8f {{ $endMod }}deg 360deg);"></div>
                @else
                    <div style="width:220px; height:220px; border-radius:50%; background:#eef1f7; display:flex; align-items:center; justify-content:center; color:#8b90a0; font-size:13px; font-weight:700; text-align:center;">No data yet</div>
                @endif
                <div style="display:flex; flex-direction:column; gap:12px; font-size:14px;">
                    <div><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#ff8f8f;margin-right:8px;"></span>High ({{ $stats['high'] }})</div>
                    <div><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#ffeeb8;margin-right:8px;"></span>Moderate ({{ $stats['moderate'] }})</div>
                    <div><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#8ce99a;margin-right:8px;"></span>Low ({{ $stats['low'] }})</div>
                </div>
            </div>
        </section>

        <section class="aess-card">
            <h2 style="font-size:17px; font-weight:800; margin:0 0 12px;">BAR CHART</h2>
            <div class="bar-chart-stage">
                <div class="bar-col">
                    <div class="bar-rect" style="height:{{ $stats['total'] > 0 ? max(24, round(($stats['high'] / $maxVal) * 200)) : 24 }}px; background:#ff8f8f;">{{ $stats['high'] }}</div>
                    <strong style="font-size:12px;">HIGH</strong>
                </div>
                <div class="bar-col">
                    <div class="bar-rect" style="height:{{ $stats['total'] > 0 ? max(24, round(($stats['moderate'] / $maxVal) * 200)) : 24 }}px; background:#ffe79e;">{{ $stats['moderate'] }}</div>
                    <strong style="font-size:12px;">MODERATE</strong>
                </div>
                <div class="bar-col">
                    <div class="bar-rect" style="height:{{ $stats['total'] > 0 ? max(24, round(($stats['low'] / $maxVal) * 200)) : 24 }}px; background:#a6f7b0;">{{ $stats['low'] }}</div>
                    <strong style="font-size:12px;">LOW</strong>
                </div>
            </div>
        </section>
    </div>
@endsection
