@extends('layouts.parent-screening')

@section('title', 'M-CHAT-R Screening | AESS')
@section('main_bg', 'bg-white')

@push('styles')
<style>
    .mchat-banner { background: #ddf9ff; border-radius: 24px; padding: 44px 42px; margin-top: 14px; }
    .mchat-banner h1 { font-size: 32px; font-weight: 800; line-height: 1.25; margin: 0 0 28px; }
    .mchat-inner { display: grid; grid-template-columns: 1.35fr 0.65fr; gap: 32px; align-items: center; }
    .mchat-about { background: #fffbe6; border-radius: 18px; padding: 28px 30px; }
    .mchat-about h2 { font-size: 18px; font-weight: 800; margin: 0 0 16px; }
    .mchat-about ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 13px; font-size: 14.5px; }
    .mchat-cta-col { display: flex; flex-direction: column; gap: 16px; }
    @media (max-width: 820px) { .mchat-banner { padding: 26px 20px; } .mchat-inner { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><a href="{{ route('parent.dashboard') }}">Home</a> <span>/</span> <span>Screening</span></div>
    <a href="{{ route('parent.dashboard') }}" style="display:inline-flex;align-items:center;gap:6px;text-decoration:none;color:#333;font-size:13.5px;font-weight:600;margin-bottom:8px;">← Back</a>

    @if ($errors->any())
        <div class="aess-alert aess-alert-error">{{ $errors->first() }}</div>
    @endif

<<<<<<< Updated upstream
    @if (!empty($child))
        <div style="background:#f3f1ff; border:1px solid #dfdcfb; border-radius:12px; padding:12px 16px; margin-bottom:14px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; font-size:13.5px;">
            <span>👶 <strong>Currently Screening For:</strong> {{ $child->child_name }}</span>
            <span style="font-size:12.5px; color:#5a5c72;">Have another child? Use the <strong>👶 child switcher</strong> in the top bar before starting.</span>
        </div>
    @endif

=======
>>>>>>> Stashed changes
    <section class="mchat-banner">
        <h1>M-CHAT-R SCREENING<br>AUTISM SCREENING TOOL</h1>
        <div class="mchat-inner">
            <div class="mchat-about">
                <h2>📋 About this screening</h2>
                <ul>
                    <li>• 20 questions</li>
                    <li>• Takes 5–10 minutes</li>
                    <li>• Automatic scoring after completion</li>
<<<<<<< Updated upstream
                    <li>• Results stay <strong>private to you</strong> — NGO only receives them after you confirm Share</li>
=======
                    <li>• Results are private to your account and your NGO</li>
>>>>>>> Stashed changes
                </ul>
            </div>
            <div class="mchat-cta-col">
                <a href="{{ route('parent.screening.questions') }}" class="aess-btn aess-btn-primary" style="height:48px;">Start Screening</a>
                <a href="#previous-results" class="aess-btn aess-btn-white" style="height:48px;">👀 View My Results</a>
            </div>
        </div>
    </section>

    <section id="previous-results" class="aess-card" style="margin-top:28px;">
        <h2 style="font-size:18px; font-weight:800; margin:0 0 16px;">My Previous Screening Results</h2>

        @if (!empty($myReports))
            <div style="overflow-x:auto;">
                <table class="aess-table">
                    <thead>
<<<<<<< Updated upstream
                        <tr><th>Report ID</th><th>Child</th><th>Date</th><th>Score</th><th>Risk Level</th><th>NGO Privacy</th><th>Action</th></tr>
=======
                        <tr><th>Report ID</th><th>Child</th><th>Date</th><th>Score</th><th>Risk Level</th><th>Action</th></tr>
>>>>>>> Stashed changes
                    </thead>
                    <tbody>
                        @foreach ($myReports as $r)
                            @php $lvlClass = strtolower($r['risk_level']) === 'high' ? 'risk-high' : (strtolower($r['risk_level']) === 'moderate' ? 'risk-moderate' : 'risk-low'); @endphp
                            <tr>
                                <td><strong>{{ $r['report_id'] }}</strong></td>
                                <td>{{ $r['child_name'] }}</td>
                                <td>{{ \Carbon\Carbon::parse($r['date'])->format('d M Y') }}</td>
                                <td>{{ $r['score'] }}/20</td>
                                <td><span class="risk-badge {{ $lvlClass }}">{{ $r['risk_level'] }} Risk</span></td>
<<<<<<< Updated upstream
                                <td>
                                    @if (!empty($r['shared_with_ngo']))
                                        <span class="risk-badge risk-low">✅ Shared with NGO</span>
                                    @else
                                        <span class="risk-badge" style="background:#f1effe; color:#4b3fe0;">🔒 Private</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('parent.reports.show', ['reportId' => $r['report_id']]) }}" style="color:#5b4ef5; font-weight:700; text-decoration:none; margin-right:10px;">View Report →</a>
                                    @if (empty($r['shared_with_ngo']))
                                        <a href="{{ route('parent.screening.result', ['reportId' => $r['report_id']]) }}" style="background:#eeecfe; color:#4b3fe0; padding:4px 9px; border-radius:7px; font-size:11.5px; font-weight:700; text-decoration:none;">🤝 Share</a>
                                    @endif
                                </td>
=======
                                <td><a href="{{ route('parent.reports.show', ['reportId' => $r['report_id']]) }}" style="color:#5b4ef5; font-weight:700; text-decoration:none;">View Report →</a></td>
>>>>>>> Stashed changes
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="font-size:14px; color:#767682; margin:0;">
                You haven't completed an M-CHAT-R screening yet. Click <strong>Start Screening</strong> above to begin.
            </p>
        @endif
    </section>
@endsection
