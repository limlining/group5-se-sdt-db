@extends('layouts.admin', ['activeNav' => 'questions'])

@section('title', 'Screening Questions | AESS')

@push('styles')
<style>
    .aq-toolbar { background: #fff; border-radius: 14px; padding: 12px 18px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin-bottom: 20px; box-shadow: var(--shadow-card); }
    .aq-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
    .aq-card { background: #fff; border-radius: 16px; padding: 22px 24px; box-shadow: var(--shadow-card); display: flex; flex-direction: column; justify-content: space-between; gap: 16px; }
    .aq-card-head { display: flex; justify-content: space-between; align-items: center; }
    .aq-pill-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .aq-pill { background: #fdeae7; color: #2b2323; text-align: center; padding: 10px; border-radius: 8px; font-size: 13px; font-weight: 700; }
    .aq-pill.risk-ans { outline: 2px solid #5b4ef5; }
    .aq-page { display: none; }
    .aq-page.active { display: grid; }
    .aq-modal-bg { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); align-items: center; justify-content: center; z-index: 120; padding: 20px; }
    .aq-modal-bg.open { display: flex; }
    .aq-modal-card { background: #fff; border-radius: 18px; padding: 28px; width: 520px; max-width: 100%; }
    @media (max-width: 820px) { .aq-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><span>NGO</span> <span>/</span> <span>Screening questions</span></div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">Screening (M-CHAT-R)</h1>
            <p class="aess-page-subtitle">Question Interface ( {{ count($questions) }} questions )</p>
        </div>
        <div style="display:flex; gap:10px;">
            <form method="POST" action="{{ route('admin.questions.restore') }}" style="margin:0;">
                @csrf
                <button type="submit" class="aess-btn aess-btn-white" style="font-size:13px;">↻ Restore Defaults</button>
            </form>
            <a href="{{ route('admin.reports') }}" class="aess-btn aess-btn-back">← Back</a>
        </div>
    </div>

    @if (session('success'))
        <div class="aess-alert aess-alert-success">{{ session('success') }}</div>
    @endif

<<<<<<< Updated upstream
    <div style="background:#eef4ff; border:1px solid #cfe0ff; color:#1f3f82; border-radius:12px; padding:13px 18px; margin-bottom:18px; font-size:13px; line-height:1.55;">
        ⚙️ <strong>Automatic M-CHAT-R Scoring Active:</strong> Right/wrong risk calculation is <strong>automatically computed</strong> from the parent's YES/NO answers (Q2, Q5, Q12 score +1 risk on <strong>YES</strong>; all other questions score +1 risk on <strong>NO</strong>. Total: 0–2 Low, 3–7 Moderate, 8–20 High). NGO only edits question wording here.
    </div>

=======
>>>>>>> Stashed changes
    @php
        $part1 = array_slice($questions, 0, 10);
        $part2 = array_slice($questions, 10);
    @endphp

    <div class="aq-toolbar">
        <div style="display:flex; gap:10px;">
            <button type="button" class="aess-btn aess-btn-primary" id="aqTab1" onclick="switchAqTab(1)">Questions 1–10</button>
            <button type="button" class="aess-btn aess-btn-white" id="aqTab2" onclick="switchAqTab(2)">Questions 11–20</button>
        </div>
        <span style="font-size:13px; color:#767682;">{{ count($questions) }} questions total</span>
    </div>

    <div class="aq-grid aq-page active" id="aqPage1">
        @foreach ($part1 as $q)
            <div class="aq-card">
                <div>
                    <div class="aq-card-head">
                        <strong style="font-size:15px;">Question {{ $q['number'] }}</strong>
                        <div style="display:flex; gap:8px;">
<<<<<<< Updated upstream
                            <button type="button" class="aess-icon-btn" onclick="openEditModal({{ $q['number'] }}, @js($q['text']))">✏️</button>
=======
                            <button type="button" class="aess-icon-btn" onclick="openEditModal({{ $q['number'] }}, @js($q['text']), '{{ $q['risk_answer'] }}')">✏️</button>
>>>>>>> Stashed changes
                            <form method="POST" action="{{ route('admin.questions.delete', ['number' => $q['number']]) }}" style="margin:0;" onsubmit="return confirm('Delete Question {{ $q['number'] }}?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="aess-icon-btn">🗑️</button>
                            </form>
                        </div>
                    </div>
                    <p style="font-size:13.5px; line-height:1.55; margin:12px 0 0;">{{ $q['text'] }}</p>
                </div>
<<<<<<< Updated upstream
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; background:#f8f8fc; border-radius:10px; padding:9px 12px; font-size:12px; color:#55586b;">
                    <span>Parent Options: <strong>YES / NO</strong></span>
                    <span style="color:#4b3fe0; font-weight:700;">Auto-score: {{ \App\Services\AessDataStore::mchatRiskAnswerForQuestion($q['number']) }} = +1 Risk</span>
=======
                <div class="aq-pill-row">
                    <div class="aq-pill {{ $q['risk_answer'] === 'YES' ? 'risk-ans' : '' }}">YES</div>
                    <div class="aq-pill {{ $q['risk_answer'] === 'NO' ? 'risk-ans' : '' }}">NO</div>
>>>>>>> Stashed changes
                </div>
            </div>
        @endforeach
    </div>

    <div class="aq-grid aq-page" id="aqPage2">
        @foreach ($part2 as $q)
            <div class="aq-card">
                <div>
                    <div class="aq-card-head">
                        <strong style="font-size:15px;">Question {{ $q['number'] }}</strong>
                        <div style="display:flex; gap:8px;">
<<<<<<< Updated upstream
                            <button type="button" class="aess-icon-btn" onclick="openEditModal({{ $q['number'] }}, @js($q['text']))">✏️</button>
=======
                            <button type="button" class="aess-icon-btn" onclick="openEditModal({{ $q['number'] }}, @js($q['text']), '{{ $q['risk_answer'] }}')">✏️</button>
>>>>>>> Stashed changes
                            <form method="POST" action="{{ route('admin.questions.delete', ['number' => $q['number']]) }}" style="margin:0;" onsubmit="return confirm('Delete Question {{ $q['number'] }}?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="aess-icon-btn">🗑️</button>
                            </form>
                        </div>
                    </div>
                    <p style="font-size:13.5px; line-height:1.55; margin:12px 0 0;">{{ $q['text'] }}</p>
                </div>
<<<<<<< Updated upstream
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; background:#f8f8fc; border-radius:10px; padding:9px 12px; font-size:12px; color:#55586b;">
                    <span>Parent Options: <strong>YES / NO</strong></span>
                    <span style="color:#4b3fe0; font-weight:700;">Auto-score: {{ \App\Services\AessDataStore::mchatRiskAnswerForQuestion($q['number']) }} = +1 Risk</span>
=======
                <div class="aq-pill-row">
                    <div class="aq-pill {{ $q['risk_answer'] === 'YES' ? 'risk-ans' : '' }}">YES</div>
                    <div class="aq-pill {{ $q['risk_answer'] === 'NO' ? 'risk-ans' : '' }}">NO</div>
>>>>>>> Stashed changes
                </div>
            </div>
        @endforeach
    </div>

    <div style="display:flex; justify-content:flex-end; margin-top:22px;">
        <button type="button" class="aess-btn aess-btn-primary" id="aqToggleNext" onclick="switchAqTab(2)">NEXT</button>
    </div>

    <div class="aq-modal-bg" id="editModal">
        <div class="aq-modal-card">
            <h2 id="editModalTitle" style="margin:0 0 16px; font-size:20px;">Edit Question</h2>
            <form method="POST" id="editModalForm">
                @csrf
                <label style="display:block; font-size:13px; font-weight:700; margin-bottom:6px;">Question Text</label>
<<<<<<< Updated upstream
                <textarea name="text" id="editQuestionText" rows="4" required style="width:100%; padding:12px; border:1px solid #dcdbe4; border-radius:10px; font-family:inherit; font-size:14px; margin-bottom:14px;"></textarea>
                <p style="font-size:12px; color:#6b6d7c; margin:0 0 18px;">Note: Scoring is calculated automatically using official M-CHAT-R rules based on parent YES/NO responses.</p>
=======
                <textarea name="text" id="editQuestionText" rows="4" required style="width:100%; padding:12px; border:1px solid #dcdbe4; border-radius:10px; font-family:inherit; font-size:14px; margin-bottom:16px;"></textarea>
                <label style="display:block; font-size:13px; font-weight:700; margin-bottom:6px;">Risk-Indicating Answer</label>
                <select name="risk_answer" id="editRiskAnswer" style="width:100%; padding:11px; border:1px solid #dcdbe4; border-radius:10px; margin-bottom:20px;">
                    <option value="NO">NO (Standard M-CHAT-R item)</option>
                    <option value="YES">YES (Reverse-scored item)</option>
                </select>
>>>>>>> Stashed changes
                <div style="display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" class="aess-btn aess-btn-white" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="aess-btn aess-btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function switchAqTab(n) {
        document.getElementById('aqPage1').classList.toggle('active', n === 1);
        document.getElementById('aqPage2').classList.toggle('active', n === 2);
        document.getElementById('aqTab1').className = n === 1 ? 'aess-btn aess-btn-primary' : 'aess-btn aess-btn-white';
        document.getElementById('aqTab2').className = n === 2 ? 'aess-btn aess-btn-primary' : 'aess-btn aess-btn-white';
        const nextBtn = document.getElementById('aqToggleNext');
        nextBtn.textContent = n === 1 ? 'NEXT' : '← PREV';
        nextBtn.onclick = () => switchAqTab(n === 1 ? 2 : 1);
    }
<<<<<<< Updated upstream
    function openEditModal(num, text) {
        document.getElementById('editModalTitle').textContent = 'Edit Question ' + num;
        document.getElementById('editQuestionText').value = text;
=======
    function openEditModal(num, text, riskAns) {
        document.getElementById('editModalTitle').textContent = 'Edit Question ' + num;
        document.getElementById('editQuestionText').value = text;
        document.getElementById('editRiskAnswer').value = riskAns;
>>>>>>> Stashed changes
        document.getElementById('editModalForm').action = "{{ url('/admin/questions') }}/" + num;
        document.getElementById('editModal').classList.add('open');
    }
    function closeEditModal() { document.getElementById('editModal').classList.remove('open'); }
</script>
@endpush
