@extends('layouts.parent-screening')

@section('title', 'Screening (M-CHAT-R) | AESS')
@section('main_bg', 'bg-lavender')

@push('styles')
<style>
    .q-tabs { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px; }
    .q-tab-btn { background: #fff; border: 1px solid #efedf5; border-radius: 12px; padding: 15px 22px; text-align: left; font-size: 13.5px; font-weight: 700; color: #6b6b78; cursor: pointer; font-family: inherit; }
    .q-tab-btn.active { background: #eeecfe; border-color: #dcd8fb; color: #5b4ef5; }
    .q-list-card { background: #fff; border-radius: 18px; padding: 12px 28px; border: 1px solid #efedf5; box-shadow: var(--shadow-card); }
    .q-row { display: flex; align-items: center; justify-content: space-between; gap: 28px; padding: 22px 0; border-bottom: 1px solid #f2f1f7; }
    .q-row:last-child { border-bottom: none; }
    .q-num { font-size: 12.5px; font-weight: 800; color: #5b4ef5; margin-bottom: 6px; }
    .q-text { font-size: 14.5px; line-height: 1.55; }
    .q-choices { display: flex; gap: 12px; flex-shrink: 0; }
    .q-choice input { display: none; }
    .q-choice span { display: inline-flex; align-items: center; justify-content: center; min-width: 82px; height: 40px; border-radius: 8px; background: #fdeae7; color: #2b2323; font-size: 13px; font-weight: 700; cursor: pointer; }
    .q-choice input:checked + span { background: #5b4ef5; color: #fff; }
    .q-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 22px; }
    .q-next-mint { background: #dffbe2; color: #1a3a22; border: 1px solid #bdeec3; min-width: 150px; height: 44px; }
    .q-page { display: none; }
    .q-page.active { display: block; }
    @media (max-width: 760px) { .q-row { flex-direction: column; align-items: flex-start; gap: 14px; } .q-tabs { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><a href="{{ route('parent.dashboard') }}">Home</a> <span>/</span> <a href="{{ route('parent.screening') }}">Screening</a></div>
    <h1 class="aess-page-title">Screening (M-CHAT-R)</h1>
<<<<<<< Updated upstream
    <p class="aess-page-subtitle" style="margin-bottom:22px;">
        Question Interface ( {{ count($questions) }} questions )
        @if (!empty($child))
            · <strong>Child: {{ $child->child_name }}</strong>
        @endif
    </p>
=======
    <p class="aess-page-subtitle" style="margin-bottom:22px;">Question Interface ( {{ count($questions) }} questions )</p>
>>>>>>> Stashed changes

    @if ($errors->any())
        <div class="aess-alert aess-alert-error">{{ $errors->first() }}</div>
    @endif

    @php
        $part1 = array_slice($questions, 0, 10);
        $part2 = array_slice($questions, 10);
    @endphp

    <div class="q-tabs">
        <button type="button" class="q-tab-btn active" id="tabBtn1" onclick="showQPage(1)">01 — Questions 1–{{ count($part1) }}</button>
        <button type="button" class="q-tab-btn" id="tabBtn2" onclick="showQPage(2)">02 — Questions {{ count($part1) + 1 }}–{{ count($questions) }}</button>
    </div>

    <form method="POST" action="{{ route('parent.screening.submit') }}">
        @csrf
        <div class="q-page active" id="qPage1">
            <div class="q-list-card">
                @foreach ($part1 as $q)
                    <div class="q-row">
                        <div>
                            <div class="q-num">Question {{ $q['number'] }}</div>
                            <div class="q-text">{{ $q['text'] }}</div>
                        </div>
                        <div class="q-choices">
                            <label class="q-choice"><input type="radio" name="answers[{{ $q['number'] }}]" value="YES" required><span>YES</span></label>
                            <label class="q-choice"><input type="radio" name="answers[{{ $q['number'] }}]" value="NO" required><span>NO</span></label>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="q-footer">
                <span style="font-size:13px; color:#767682;">Questions 1–{{ count($part1) }} of {{ count($questions) }}</span>
                <button type="button" class="aess-btn q-next-mint" onclick="nextToPage2()">NEXT</button>
            </div>
        </div>

        <div class="q-page" id="qPage2">
            <div class="q-list-card">
                @foreach ($part2 as $q)
                    <div class="q-row">
                        <div>
                            <div class="q-num">Question {{ $q['number'] }}</div>
                            <div class="q-text">{{ $q['text'] }}</div>
                        </div>
                        <div class="q-choices">
                            <label class="q-choice"><input type="radio" name="answers[{{ $q['number'] }}]" value="YES" required><span>YES</span></label>
                            <label class="q-choice"><input type="radio" name="answers[{{ $q['number'] }}]" value="NO" required><span>NO</span></label>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="q-footer">
                <button type="button" class="aess-btn aess-btn-white" onclick="showQPage(1)">← Back to 1–10</button>
                <button type="submit" class="aess-btn aess-btn-primary" style="min-width:180px; height:46px;">SUBMIT SCREENING</button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    function showQPage(num) {
        document.getElementById('qPage1').classList.toggle('active', num === 1);
        document.getElementById('qPage2').classList.toggle('active', num === 2);
        document.getElementById('tabBtn1').classList.toggle('active', num === 1);
        document.getElementById('tabBtn2').classList.toggle('active', num === 2);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    function nextToPage2() {
        const names = new Set();
        document.querySelectorAll('#qPage1 input[type="radio"]').forEach(i => names.add(i.name));
        for (const name of names) {
            if (!document.querySelector(`input[name="${name}"]:checked`)) {
                alert('Please answer all questions 1–10 before moving to the next page.');
                return;
            }
        }
        showQPage(2);
    }
</script>
@endpush
