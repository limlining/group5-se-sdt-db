@extends('layouts.admin', ['activeNav' => 'calendar'])

@section('title', 'NGO Calendar | AESS')

@push('styles')
<style>
    .cal-card { background: #fff; border-radius: 20px; padding: 32px 36px; box-shadow: var(--shadow-card); }
    .cal-head { display: flex; align-items: center; justify-content: space-between; max-width: 520px; margin: 0 auto 30px; }
    .cal-nav-btn { width: 48px; height: 48px; border-radius: 12px; border: 1px solid #e2e2ea; background: #fff; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; font-size: 20px; color: #666; }
    .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; text-align: center; }
    .cal-dow { font-size: 13px; font-weight: 700; color: #888; padding-bottom: 12px; }
    .cal-day { height: 58px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 15px; font-weight: 600; cursor: pointer; border: 2px solid transparent; background: transparent; font-family: inherit; }
    .cal-day:hover { background: #f4f3ff; }
    .cal-day.has-event { border-color: #22d3ee; background: #ecfeff; color: #0e7490; font-weight: 800; }
    .cal-day.selected { border-color: #5b4ef5; background: #eeecfe; color: #5b4ef5; }
    .cal-event-dot { width: 6px; height: 6px; border-radius: 50%; background: #5b4ef5; margin-top: 3px; }
</style>
@endpush

@section('content')
    @php
        $first = \Carbon\Carbon::create($year, $month, 1);
        $daysInMonth = $first->daysInMonth;
        $startWeekday = $first->dayOfWeekIso;
        $prev = $first->copy()->subMonth();
        $next = $first->copy()->addMonth();
    @endphp

    <div class="aess-breadcrumb"><span>NGO</span> <span>/</span> <span>Calendar</span></div>
    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">Calendar</h1>
            <p class="aess-page-subtitle">{{ strtoupper($first->format('F Y')) }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="aess-btn aess-btn-back">← Back</a>
    </div>

    <section class="cal-card">
        <div class="cal-head">
            <a href="{{ route('admin.calendar', ['year' => $prev->year, 'month' => $prev->month]) }}" class="cal-nav-btn">‹</a>
            <strong style="font-size:21px;">{{ strtoupper($first->format('F Y')) }}</strong>
            <a href="{{ route('admin.calendar', ['year' => $next->year, 'month' => $next->month]) }}" class="cal-nav-btn">›</a>
        </div>

        <div class="cal-grid">
            @foreach (['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'] as $dow)
                <div class="cal-dow">{{ $dow }}</div>
            @endforeach
            @for ($blank = 1; $blank < $startWeekday; $blank++)
                <div></div>
            @endfor
            @for ($d = 1; $d <= $daysInMonth; $d++)
                @php
                    $iso = sprintf('%04d-%02d-%02d', $year, $month, $d);
                    $events = $byDate[$iso] ?? [];
                @endphp
                <button type="button" class="cal-day {{ !empty($events) ? 'has-event' : '' }}" onclick="selectCalDate('{{ $iso }}', this)">
                    <span>{{ $d }}</span>
                    @if (!empty($events)) <span class="cal-event-dot"></span> @endif
                </button>
            @endfor
        </div>

        <div id="calDetails" style="margin-top:24px; padding-top:18px; border-top:1px solid #f0eff5; display:none;">
            <h3 id="calDetailsTitle" style="font-size:15px; font-weight:800; margin:0 0 12px;"></h3>
            <div id="calDetailsBody"></div>
        </div>

        <div style="display:flex; justify-content:flex-end; margin-top:26px;">
            <a href="{{ route('admin.reports', ['month' => $first->format('Y-m')]) }}" class="aess-btn aess-btn-primary" style="min-width:130px;">DONE</a>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const EVENTS_BY_DATE = @json($byDate);
    function selectCalDate(iso, btn) {
        document.querySelectorAll('.cal-day').forEach(el => el.classList.remove('selected'));
        btn.classList.add('selected');
        const box = document.getElementById('calDetails');
        const list = EVENTS_BY_DATE[iso] || [];
        document.getElementById('calDetailsTitle').textContent = 'Screenings on ' + iso + ' (' + list.length + ')';
        document.getElementById('calDetailsBody').innerHTML = list.length === 0
            ? '<p style="font-size:13.5px; color:#888; margin:0;">No screening submissions on this date.</p>'
            : list.map(item => `
                <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 14px; background:#f7f7fc; border-radius:10px; margin-bottom:8px; font-size:13.5px;">
                    <div><strong>${item.child_name}</strong> · Parent: ${item.parent_name} · Score: ${item.score}/20 (${item.risk_level} Risk)</div>
                    <a href="{{ url('/admin/reports') }}/${item.report_id}" style="color:#5b4ef5; font-weight:700; text-decoration:none;">View Report →</a>
                </div>
            `).join('');
        box.style.display = 'block';
    }
</script>
@endpush
