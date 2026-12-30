@extends('layouts.parent-screening')

@section('title', 'Screening Complete | AESS')
@section('main_bg', 'bg-lavender')

@push('styles')
<style>
    .result-grid { display: grid; grid-template-columns: 1.45fr 0.85fr; gap: 28px; align-items: start; margin-top: 22px; }
<<<<<<< Updated upstream
    .result-card { background: #fff9dc; border-radius: 22px; padding: 36px 38px; min-height: 390px; }
    .result-risk { font-size: 24px; font-weight: 800; text-transform: uppercase; margin: 0 0 14px; }
    .result-risk.high { color: #e03131; }
    .result-risk.moderate { color: #d97706; }
    .result-risk.low { color: #1f8a4c; }
    .result-score { font-size: 46px; font-weight: 800; margin: 0 0 22px; }
    .result-divider { height: 1px; background: #e9e2be; margin-bottom: 22px; }
    .result-actions-card { background: #fff; border-radius: 20px; padding: 26px; box-shadow: var(--shadow-card); display: flex; flex-direction: column; gap: 14px; }
    .result-actions-card .aess-btn-sky, .result-actions-card .aess-btn-primary { width: 100%; height: 46px; font-size: 13.5px; }

    .privacy-banner {
        display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px;
        border-radius: 999px; font-size: 12.5px; font-weight: 800; margin-bottom: 18px;
    }
    .privacy-private { background: #f3efff; color: #4b3fe0; border: 1px solid #d9d2fc; }
    .privacy-shared { background: #ddf8e4; color: #1b7a3d; border: 1px solid #b6ecc5; }

    .share-modal-backdrop {
        display: none; position: fixed; inset: 0; background: rgba(18, 19, 34, 0.52);
        z-index: 200; align-items: center; justify-content: center; padding: 20px;
    }
    .share-modal-backdrop.open { display: flex; }
    .share-modal-card {
        background: #fff; border-radius: 18px; max-width: 480px; width: 100%;
        padding: 26px 28px; box-shadow: 0 20px 50px rgba(0,0,0,0.22);
    }
    .share-summary-box {
        background: #f8f8fe; border: 1px solid #e4e2f4; border-radius: 12px;
        padding: 12px 15px; font-size: 13px; color: #2b2c3d; margin: 14px 0; line-height: 1.65;
    }
=======
    .result-card { background: #fff9dc; border-radius: 22px; padding: 40px 38px; min-height: 390px; }
    .result-risk { font-size: 24px; font-weight: 800; text-transform: uppercase; margin: 0 0 18px; }
    .result-risk.high { color: #e03131; }
    .result-risk.moderate { color: #ff3b4e; }
    .result-risk.low { color: #1f8a4c; }
    .result-score { font-size: 46px; font-weight: 800; margin: 0 0 28px; }
    .result-divider { height: 1px; background: #e9e2be; margin-bottom: 24px; }
    .result-actions-card { background: #fff; border-radius: 20px; padding: 26px; box-shadow: var(--shadow-card); display: flex; flex-direction: column; gap: 16px; }
    .result-actions-card .aess-btn-sky { width: 100%; height: 46px; font-size: 13.5px; }
>>>>>>> Stashed changes
    @media (max-width: 840px) { .result-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><a href="{{ route('parent.dashboard') }}">Home</a> <span>/</span> <a href="{{ route('parent.screening') }}">Screening</a> <span>/</span> <span>Result</span></div>
    <h1 class="aess-page-title">SCREENING COMPLETE</h1>

    @if (session('success'))
        <div class="aess-alert aess-alert-success">{{ session('success') }}</div>
    @endif
<<<<<<< Updated upstream
    @if ($errors->any())
        <div class="aess-alert aess-alert-error">{{ $errors->first() }}</div>
    @endif

    @php
        $lvlLower = strtolower($report['risk_level'] ?? 'moderate');
        $isShared = !empty($report['shared_with_ngo']);
    @endphp

    <div class="result-grid">
        <section class="result-card">
            @if ($isShared)
                <div class="privacy-banner privacy-shared">
                    ✅ Shared with NGO @if(!empty($report['shared_at'])) · {{ \Carbon\Carbon::parse($report['shared_at'])->format('d M Y, h:i A') }} @endif
                </div>
            @else
                <div class="privacy-banner privacy-private">
                    🔒 Private Result — NGO cannot see this until you confirm Share
                </div>
            @endif

            <div style="font-size:13px; color:#6b6550; font-weight:700; margin-bottom:6px;">
                Child: {{ $report['child_name'] }} · Report ID: {{ $report['report_id'] }}
            </div>

=======

    @php $lvlLower = strtolower($report['risk_level'] ?? 'moderate'); @endphp

    <div class="result-grid">
        <section class="result-card">
>>>>>>> Stashed changes
            <h2 class="result-risk {{ $lvlLower }}">{{ strtoupper($report['risk_level']) }} RISK</h2>
            <div class="result-score">Score: {{ $report['score'] }}/20</div>
            <div class="result-divider"></div>
            <p style="font-size:13.5px; font-weight:800; margin:0 0 10px;">Recommendation:</p>
<<<<<<< Updated upstream
            <p style="font-size:16.5px; line-height:1.55; margin:0;">{{ $report['recommendation'] }}</p>
        </section>

        <aside class="result-actions-card">
            <a href="{{ route('parent.reports.show', ['reportId' => $report['report_id']]) }}" class="aess-btn aess-btn-sky">📥 View / Download PDF Report</a>

            @if ($isShared)
                <div style="background:#e6f9ed; border:1px solid #bce8cb; color:#1b6e38; border-radius:12px; padding:13px 15px; font-size:13px; font-weight:700; text-align:center;">
                    ✅ Shared with NGO Admin
                </div>
                <a href="{{ route('parent.dashboard') }}" class="aess-btn aess-btn-primary" style="background:#1f8a4c;">✓ Done</a>
            @else
                <button type="button" class="aess-btn aess-btn-primary" onclick="openShareConfirmModal()">
                    🤝 Share Result with NGO
                </button>
                <p style="font-size:12px; color:#6c6d7e; margin:-6px 0 2px; line-height:1.45; text-align:center;">
                    Your screening stays private until you explicitly confirm sharing.
                </p>
            @endif

=======
            <p style="font-size:17px; line-height:1.55; margin:0;">{{ $report['recommendation'] }}</p>
        </section>

        <aside class="result-actions-card">
            <a href="{{ route('parent.reports.show', ['reportId' => $report['report_id']]) }}" class="aess-btn aess-btn-sky">📥 Download PDF Report</a>
            <form method="POST" action="{{ route('parent.screening.share', ['reportId' => $report['report_id']]) }}" style="margin:0;">
                @csrf
                <button type="submit" class="aess-btn aess-btn-sky">📧 Shared with your NGO through gmail</button>
            </form>
>>>>>>> Stashed changes
            <form method="POST" action="{{ route('parent.notifications.rescreen') }}" style="margin:0;">
                @csrf
                <input type="hidden" name="child_name" value="{{ $report['child_name'] }}">
                <button type="submit" class="aess-btn aess-btn-sky">🔔 Set Reminder to Re-screen</button>
            </form>
<<<<<<< Updated upstream
            @if (!$isShared)
                <a href="{{ route('parent.dashboard') }}" class="aess-btn aess-btn-sky">Close and back</a>
            @endif
        </aside>
    </div>

    {{-- Explicit Parent Privacy Consent Modal --}}
    @if (!$isShared)
        <div class="share-modal-backdrop" id="shareConfirmModal" role="dialog" aria-modal="true" aria-labelledby="shareModalTitle">
            <div class="share-modal-card">
                <h2 id="shareModalTitle" style="font-size:19px; font-weight:800; margin:0 0 8px; color:#1b1c26;">
                    🔒 Confirm Share with NGO?
                </h2>
                <p style="font-size:13.5px; color:#55586b; margin:0; line-height:1.55;">
                    For your family's privacy, NGO Admin can <strong>only</strong> receive this screening report after you confirm below.
                </p>

                <div class="share-summary-box">
                    <div><strong>Child:</strong> {{ $report['child_name'] }}</div>
                    <div><strong>Report ID:</strong> {{ $report['report_id'] }}</div>
                    <div><strong>Result:</strong> {{ $report['risk_level'] }} Risk (Score: {{ $report['score'] }}/20)</div>
                </div>

                <form method="POST" action="{{ route('parent.screening.share', ['reportId' => $report['report_id']]) }}" style="margin:0;">
                    @csrf
                    <label style="display:flex; align-items:flex-start; gap:9px; font-size:13px; color:#2b2c3d; font-weight:600; cursor:pointer; margin-bottom:18px; line-height:1.45;">
                        <input type="checkbox" name="confirm_share" value="1" id="confirmShareChk" required style="margin-top:3px; width:16px; height:16px;">
                        <span>I confirm that I want to share this M-CHAT-R screening result and answers with the NGO Admin team for follow-up support.</span>
                    </label>

                    <div style="display:flex; justify-content:flex-end; gap:10px;">
                        <button type="button" class="aess-btn aess-btn-white" onclick="closeShareConfirmModal()">Cancel</button>
                        <button type="submit" id="confirmShareBtn" class="aess-btn aess-btn-primary" disabled style="opacity:0.55; cursor:not-allowed;">
                            ✓ Confirm &amp; Share
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function openShareConfirmModal() {
        const m = document.getElementById('shareConfirmModal');
        if (m) m.classList.add('open');
    }
    function closeShareConfirmModal() {
        const m = document.getElementById('shareConfirmModal');
        if (m) m.classList.remove('open');
    }
    (function() {
        const chk = document.getElementById('confirmShareChk');
        const btn = document.getElementById('confirmShareBtn');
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
            <a href="{{ route('parent.dashboard') }}" class="aess-btn aess-btn-sky">Close and back</a>
        </aside>
    </div>
@endsection
>>>>>>> Stashed changes
