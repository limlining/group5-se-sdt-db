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
<<<<<<< Updated upstream
    .share-modal-backdrop { display: none; position: fixed; inset: 0; background: rgba(18, 19, 34, 0.52); z-index: 200; align-items: center; justify-content: center; padding: 20px; }
    .share-modal-backdrop.open { display: flex; }
    .share-modal-card { background: #fff; border-radius: 18px; max-width: 480px; width: 100%; padding: 26px 28px; box-shadow: 0 20px 50px rgba(0,0,0,0.22); }
=======
>>>>>>> Stashed changes
    @media (max-width: 780px) { .rep-top-grid, .rep-bottom-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb no-print"><a href="{{ route('parent.dashboard') }}">Home</a> <span>/</span> <a href="{{ route('parent.screening') }}">Report</a> <span>/</span> <span>Screening report</span></div>

<<<<<<< Updated upstream
    @php $isShared = !empty($report['shared_with_ngo']); @endphp

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">SCREENING REPORT</h1>
            <div style="margin-top:6px;">
                @if ($isShared)
                    <span class="risk-badge risk-low">✅ Shared with NGO</span>
                @else
                    <span class="risk-badge" style="background:#f1effe; color:#4b3fe0;">🔒 Private — Not yet shared with NGO</span>
                @endif
            </div>
        </div>
        <div class="no-print" style="display:flex; gap:10px; flex-wrap:wrap;">
            @if (!$isShared)
                <button type="button" class="aess-btn aess-btn-white" style="color:#4b3fe0; border-color:#c9c4fa;" onclick="document.getElementById('repShareModal').classList.add('open')">
                    🤝 Share with NGO
                </button>
            @endif
            <button type="button" class="aess-btn aess-btn-primary" onclick="window.print()">📥 Print / Download PDF</button>
        </div>
    </div>

    @if (session('success'))
        <div class="aess-alert aess-alert-success no-print">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="aess-alert aess-alert-error no-print">{{ $errors->first() }}</div>
    @endif

=======
    <div class="aess-page-header">
        <h1 class="aess-page-title">SCREENING REPORT</h1>
        <button type="button" class="aess-btn aess-btn-primary no-print" onclick="window.print()">📥 Print / Download PDF</button>
    </div>

>>>>>>> Stashed changes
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
<<<<<<< Updated upstream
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
=======
        <h2 style="font-size:16px; font-weight:800; margin:0 0 14px;">📝 M-CHAT-R Answers ({{ count($questions) }} Questions)</h2>
        @foreach ($questions as $q)
            @php $ans = strtoupper($report['answers'][$q['number']] ?? 'NO'); @endphp
            <div class="rep-answer-row">
                <div><strong style="color:#777; margin-right:8px;">{{ $q['number'] }}.</strong>{{ $q['text'] }}</div>
                <span style="font-size:18px; flex-shrink:0;">{{ $ans === 'YES' ? '✅' : '❌' }}</span>
>>>>>>> Stashed changes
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
<<<<<<< Updated upstream
        @if ($isShared)
            <a href="{{ route('parent.dashboard') }}" class="aess-btn aess-btn-primary" style="background:#1f8a4c;">✓ Done</a>
        @else
            <a href="{{ route('parent.screening') }}" class="aess-btn" style="background:#f5def5; color:#2b2333;">Close &amp; Back</a>
        @endif
    </div>

    @if (!$isShared)
        <div class="share-modal-backdrop no-print" id="repShareModal" role="dialog" aria-modal="true">
            <div class="share-modal-card">
                <h2 style="font-size:19px; font-weight:800; margin:0 0 8px;">🔒 Confirm Share with NGO?</h2>
                <p style="font-size:13.5px; color:#55586b; margin:0 0 14px; line-height:1.55;">
                    NGO Admin can only see <strong>{{ $report['child_name'] }}</strong>'s screening report (<strong>{{ $report['report_id'] }}</strong>) after you confirm below.
                </p>
                <form method="POST" action="{{ route('parent.screening.share', ['reportId' => $report['report_id']]) }}" style="margin:0;">
                    @csrf
                    <label style="display:flex; align-items:flex-start; gap:9px; font-size:13px; font-weight:600; color:#2b2c3d; cursor:pointer; margin-bottom:18px; line-height:1.45;">
                        <input type="checkbox" name="confirm_share" value="1" id="repConfirmChk" required style="margin-top:3px; width:16px; height:16px;">
                        <span>I confirm that I want to share this M-CHAT-R screening result with the NGO Admin team.</span>
                    </label>
                    <div style="display:flex; justify-content:flex-end; gap:10px;">
                        <button type="button" class="aess-btn aess-btn-white" onclick="document.getElementById('repShareModal').classList.remove('open')">Cancel</button>
                        <button type="submit" id="repConfirmBtn" class="aess-btn aess-btn-primary" disabled style="opacity:0.55; cursor:not-allowed;">✓ Confirm &amp; Share</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    (function() {
        const chk = document.getElementById('repConfirmChk');
        const btn = document.getElementById('repConfirmBtn');
        if (chk && btn) {
            chk.addEventListener('change', () => {
                btn.disabled = !chk.checked;
                btn.style.opacity = chk.checked ? '1' : '0.55';
                btn.style.cursor = chk.checked ? 'pointer' : 'not-allowed';
            });
        }
    })();
</script>
@endpush
=======
        <a href="{{ route('parent.screening') }}" class="aess-btn" style="background:#f5def5; color:#2b2333;">Close &amp; Back</a>
    </div>
@endsection
>>>>>>> Stashed changes
