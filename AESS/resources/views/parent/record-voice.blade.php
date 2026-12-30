@extends('layouts.parent-screening')

@section('title', 'Record Parent Voice | AESS')
@section('main_bg', 'bg-warm')

@push('styles')
<style>
        .rv-header {
            margin-bottom: 18px;
        }

        .rv-header h1 {
            font-size: 26px;
            font-weight: 800;
            margin: 0 0 6px;
        }

        .rv-header p {
            color: #777;
            font-size: 14px;
            margin: 0;
        }

        .sync-banner {
            background: #ffffff;
            border: 1px solid #ece7e1;
            border-radius: 14px;
            padding: 13px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13.5px;
        }

        .sync-chips {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .sync-chip {
            background: #f5f2ee;
            padding: 5px 12px;
            border-radius: 999px;
            font-weight: 600;
            color: #444;
        }

        .sync-chip.ok {
            background: #e6f9ed;
            color: #1f6f3d;
        }

        .main-layout {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 24px;
            align-items: start;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            padding: 26px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.04);
        }

        .card h2 {
            font-size: 18px;
            margin: 0 0 14px;
        }

        .group-title {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #998f88;
            text-transform: uppercase;
            margin: 14px 0 10px;
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .item-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            padding: 12px 13px;
            background: #fff;
            border: 1.5px solid #ebe6e1;
            border-radius: 13px;
            color: #3f3b38;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.16s;
            text-align: left;
            font-family: inherit;
        }

        .item-option:hover {
            border-color: #e47f93;
            background: #fff8fa;
        }

        .item-option.active {
            border-color: #df6c83;
            background: #fff0f3;
            color: #b5455d;
            box-shadow: 0 3px 10px rgba(223, 108, 131, 0.15);
        }

        .item-left {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .item-emoji {
            font-size: 20px;
            flex-shrink: 0;
        }

        .item-badge {
            font-size: 10.5px;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 999px;
            flex-shrink: 0;
            white-space: nowrap;
        }

        .item-badge.saved {
            background: #d8f5e2;
            color: #1c743d;
        }

        .item-badge.system {
            background: #f1efec;
            color: #827c77;
        }

        .recorder {
            text-align: center;
            position: sticky;
            top: 86px;
        }

        .selected-card-banner {
            background: #faf6f2;
            border: 1px solid #ede6de;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            text-align: left;
        }

        .selected-card-title {
            font-size: 17px;
            font-weight: 800;
            color: #2f2b29;
        }

        .selected-card-sub {
            font-size: 12.5px;
            color: #7c7570;
            margin-top: 2px;
        }

        .tts-btn {
            border: 1px solid #ddd6cf;
            background: #fff;
            color: #4b4642;
            border-radius: 999px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .tts-btn:hover {
            border-color: #5b4ef5;
            color: #5b4ef5;
        }

        .mode-tabs {
            display: inline-flex;
            background: #f5eff1;
            padding: 4px;
            border-radius: 999px;
            margin-bottom: 12px;
            gap: 4px;
        }

        .mode-tab {
            border: none;
            background: transparent;
            color: #77686d;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 999px;
            cursor: pointer;
            transition: 0.18s;
        }

        .mode-tab.active {
            background: #e47f93;
            color: #fff;
            box-shadow: 0 2px 8px rgba(228, 127, 147, 0.35);
        }

        .mic-button {
            width: 124px;
            height: 124px;
            margin: 14px auto;
            border: 10px solid #f8d7df;
            border-radius: 50%;
            background: #fff0f3;
            color: #dc8195;
            font-size: 44px;
            cursor: pointer;
            box-shadow: 0 0 0 8px #fce9ed;
            transition: 0.2s;
        }

        .mic-button.recording {
            animation: pulse 1.2s infinite;
            background: #f9d2dc;
        }

        @keyframes pulse {
            50% { box-shadow: 0 0 0 17px #fce9ed; }
        }

        .timer {
            font-size: 19px;
            font-weight: 800;
            margin: 10px 0 16px;
            color: #d8758c;
        }

        .controls {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 25px;
            padding: 11px 18px;
            cursor: pointer;
            font-weight: 700;
            font-size: 13.5px;
        }

        .start-btn { background: #e47f93; color: white; }
        .stop-btn { background: #f2e6e8; color: #a66b79; }

        .save-btn {
            width: 100%;
            margin-top: 18px;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #dedede;
            color: #777;
            font-weight: 800;
            cursor: not-allowed;
            font-size: 14px;
        }

        .save-btn.ready {
            background: #e47f93;
            color: white;
            cursor: pointer;
        }

        .status {
            margin-top: 14px;
            font-size: 13px;
            color: #7c7772;
        }

<<<<<<< Updated upstream
        audio { width: 100%; margin-top: 12px; }
=======
        audio {
            width: 100%;
            margin-top: 16px;
        }

        .mode-tabs {
            display: inline-flex;
            background: #f5eff1;
            padding: 4px;
            border-radius: 999px;
            margin-bottom: 14px;
            gap: 4px;
        }

        .mode-tab {
            border: none;
            background: transparent;
            color: #77686d;
            font-size: 13px;
            font-weight: bold;
            padding: 8px 16px;
            border-radius: 999px;
            cursor: pointer;
            transition: 0.18s;
        }

        .mode-tab.active {
            background: #e47f93;
            color: #fff;
            box-shadow: 0 2px 8px rgba(228, 127, 147, 0.35);
        }

        .secure-warning {
            display: none;
            background: #fff4e5;
            border: 1px solid #ffd8a8;
            color: #8a4b08;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 13.5px;
            line-height: 1.55;
            text-align: left;
        }

        .secure-warning a {
            display: inline-block;
            margin-top: 8px;
            background: #e47f93;
            color: #fff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
        }

        .live-video-wrap {
            position: relative;
            width: 100%;
            max-width: 420px;
            margin: 12px auto;
            border-radius: 14px;
            overflow: hidden;
            background: #1a1a1f;
            display: none;
        }

        .live-video-wrap video {
            width: 100%;
            max-height: 260px;
            display: block;
            object-fit: cover;
        }

        .rec-live-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(224, 49, 49, 0.92);
            color: #fff;
            font-size: 11px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 999px;
            display: none;
        }

        .voice-meter {
            display: none;
            align-items: flex-end;
            justify-content: center;
            gap: 5px;
            height: 40px;
            margin: 8px auto 12px;
        }

        .voice-meter.active {
            display: flex;
        }

        .voice-bar {
            width: 6px;
            height: 8px;
            border-radius: 999px;
            background: #e47f93;
            transition: height 0.08s ease;
        }

        .preview-video {
            width: 100%;
            max-height: 280px;
            margin-top: 16px;
            border-radius: 12px;
            background: #111;
        }
>>>>>>> Stashed changes

        .secure-warning {
            display: none;
            background: #fff4e5;
            border: 1px solid #ffd8a8;
            color: #8a4b08;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 13.5px;
            line-height: 1.55;
            text-align: left;
        }

        .secure-warning a {
            display: inline-block;
            margin-top: 8px;
            background: #e47f93;
            color: #fff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
        }

        .live-video-wrap {
            position: relative;
            width: 100%;
            max-width: 400px;
            margin: 10px auto;
            border-radius: 14px;
            overflow: hidden;
            background: #1a1a1f;
            display: none;
        }

        .live-video-wrap video {
            width: 100%;
            max-height: 240px;
            display: block;
            object-fit: cover;
        }

        .rec-live-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(224, 49, 49, 0.92);
            color: #fff;
            font-size: 11px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 999px;
            display: none;
        }

        .voice-meter {
            display: none;
            align-items: flex-end;
            justify-content: center;
            gap: 5px;
            height: 36px;
            margin: 6px auto 8px;
        }

        .voice-meter.active { display: flex; }

        .voice-bar {
            width: 6px;
            height: 8px;
            border-radius: 999px;
            background: #e47f93;
            transition: height 0.08s ease;
        }

        .preview-video {
            width: 100%;
            max-height: 250px;
            margin-top: 12px;
            border-radius: 12px;
            background: #111;
        }

        .current-saved-box {
            margin-top: 16px;
            background: #f2fbf5;
            border: 1px solid #ccebd7;
            border-radius: 12px;
            padding: 12px 14px;
            text-align: left;
            display: none;
        }

        .current-saved-box .box-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 800;
            color: #1f743e;
        }

        .delete-link {
            background: none;
            border: none;
            color: #c92a2a;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            padding: 4px 6px;
        }

        .delete-link:hover { text-decoration: underline; }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.35);
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 80;
        }

        .modal-content {
            background: white;
            width: 330px;
            padding: 32px 24px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,0.12);
        }

        .modal-content h2 {
            font-size: 18px;
            color: #3f3b38;
            line-height: 1.5;
            margin: 0 0 10px;
        }

        .modal-content p {
            font-size: 13px;
            color: #777;
            margin: 0 0 16px;
        }

        .modal-content button {
            background: #e47f93;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 11px 26px;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 820px) {
            .main-layout { grid-template-columns: 1fr; }
            .recorder { position: static; }
        }
        @media (max-width: 520px) {
            .items-grid { grid-template-columns: 1fr; }
        }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb">
        <a href="{{ route('parent.dashboard') }}">Parent Dashboard</a> <span>/</span> <span>Parent Voice</span>
    </div>

    <div class="aess-page-header" style="margin-bottom:16px;">
        <div class="rv-header" style="margin:0;">
            <h1>Record Parent Voice &amp; Video</h1>
            <p>Recorded cards play <strong>your voice</strong> in Child Mode; unrecorded cards automatically use <strong>System TTS voice</strong>.</p>
        </div>
        <a href="{{ route('child.communication') }}" class="aess-btn aess-btn-primary">☺ Open Child Mode →</a>
    </div>

<<<<<<< Updated upstream
    <div class="sync-banner">
        <div class="sync-chips">
            <span class="sync-chip">👧 Child: <strong>{{ $child->child_name ?? 'Not set' }}</strong></span>
            <span class="sync-chip">💬 Level: <strong>{{ $commLevel }}</strong></span>
            <span class="sync-chip">⭐ Favourite Avatar: <strong>{{ $child->favourite_item ?? 'Apple' }}</strong></span>
        </div>
        <span class="sync-chip ok" id="savedCounterChip">🎙️ {{ count($cardVoices) }} / {{ count($items) }} cards have Parent Voice</span>
=======
    <div class="header">
        <h1>Record Parent Voice &amp; Video</h1>
        <p>Speak directly into your microphone (or camera + mic) and save it for your child's communication support.</p>
>>>>>>> Stashed changes
    </div>

    <div class="secure-warning" id="secureWarning">
        <strong>⚠️ Microphone / Camera is blocked on <code>http://group5-se-sdt-db.test</code></strong><br>
<<<<<<< Updated upstream
        Chrome requires <code>localhost</code> or <code>https://</code> for real microphone &amp; camera recording. Click below to open on <code>localhost</code> and record immediately:
=======
        Chrome requires <code>localhost</code> or <code>https://</code> to allow real microphone &amp; camera recording. Click below to open this exact page on <code>localhost</code> so you can record immediately:
>>>>>>> Stashed changes
        <br>
        <a id="localhostLink" href="http://localhost/group5-se-sdt-db/AESS/public/parent/record-voice">🔓 Open on localhost to Record Now</a>
    </div>

    <div class="main-layout">

        <!-- LEFT: ALL 12 COMMUNICATION CARDS (100% SYNCED WITH CHILD BOARD) -->
        <section class="card">
            <h2>Choose Communication Item to Record</h2>

            <div class="group-title">I FEEL... (Emotions)</div>
            <div class="items-grid" id="feelItemsGrid">
                @foreach ($items as $item)
                    @if ($item['board'] === 'feel')
                        @php $isSaved = isset($cardVoices[$item['key']]); @endphp
                        <button type="button"
                                class="item-option {{ $loop->first ? 'active' : '' }}"
                                data-key="{{ $item['key'] }}"
                                data-emoji="{{ $item['emoji'] }}"
                                data-word="{{ $item['word'] }}"
                                data-phrase="{{ $item['phrase'] }}">
                            <span class="item-left">
                                <span class="item-emoji">{{ $item['emoji'] }}</span>
                                <span>{{ $commLevel === 'Short Phrases' ? $item['phrase'] : $item['word'] }}</span>
                            </span>
                            <span class="item-badge {{ $isSaved ? 'saved' : 'system' }}" id="badge-{{ $item['key'] }}">
                                {{ $isSaved ? '🎙️ Parent' : '🔊 System' }}
                            </span>
                        </button>
                    @endif
                @endforeach
            </div>

            <div class="group-title">I WANT... (Activities)</div>
            <div class="items-grid" id="wantItemsGrid">
                @foreach ($items as $item)
                    @if ($item['board'] === 'want')
                        @php $isSaved = isset($cardVoices[$item['key']]); @endphp
                        <button type="button"
                                class="item-option"
                                data-key="{{ $item['key'] }}"
                                data-emoji="{{ $item['emoji'] }}"
                                data-word="{{ $item['word'] }}"
                                data-phrase="{{ $item['phrase'] }}">
                            <span class="item-left">
                                <span class="item-emoji">{{ $item['emoji'] }}</span>
                                <span>{{ $commLevel === 'Short Phrases' ? $item['phrase'] : $item['word'] }}</span>
                            </span>
                            <span class="item-badge {{ $isSaved ? 'saved' : 'system' }}" id="badge-{{ $item['key'] }}">
                                {{ $isSaved ? '🎙️ Parent' : '🔊 System' }}
                            </span>
                        </button>
                    @endif
                @endforeach
            </div>
        </section>

        <!-- RIGHT: RECORDER -->
        <section class="card recorder">

<<<<<<< Updated upstream
            <div class="selected-card-banner">
                <div>
                    <div class="selected-card-title" id="selectedCardTitle">😊 Happy</div>
                    <div class="selected-card-sub" id="selectedCardSub">Currently playing: System Voice (Default)</div>
                </div>
                <button type="button" class="tts-btn" id="testSystemVoiceBtn">🔊 Test System Voice</button>
=======
            <h2>Recording Parent Voice / Video</h2>

            <div class="mode-tabs" role="tablist">
                <button type="button" class="mode-tab active" id="modeAudioBtn" data-mode="audio">🎙️ Voice Only</button>
                <button type="button" class="mode-tab" id="modeVideoBtn" data-mode="video">🎬 Video + Voice</button>
            </div>

            <div id="audioIconWrap">
                <button type="button"
                        class="mic-button"
                        id="micButton"
                        title="Click to start / stop recording"
                        aria-label="Microphone">
                    <span id="micIcon">🎙</span>
                </button>
            </div>

            <div class="live-video-wrap" id="liveVideoWrap">
                <video id="liveCameraVideo" autoplay muted playsinline></video>
                <span class="rec-live-badge" id="recLiveBadge">● REC</span>
            </div>

            <div class="voice-meter" id="voiceMeter" aria-hidden="true">
                <span class="voice-bar"></span><span class="voice-bar"></span><span class="voice-bar"></span>
                <span class="voice-bar"></span><span class="voice-bar"></span><span class="voice-bar"></span>
                <span class="voice-bar"></span><span class="voice-bar"></span><span class="voice-bar"></span>
                <span class="voice-bar"></span><span class="voice-bar"></span><span class="voice-bar"></span>
            </div>

            <div class="timer" id="timer">
                00:00
>>>>>>> Stashed changes
            </div>

            <div class="mode-tabs" role="tablist">
                <button type="button" class="mode-tab active" id="modeAudioBtn" data-mode="audio">🎙️ Voice Only</button>
                <button type="button" class="mode-tab" id="modeVideoBtn" data-mode="video">🎬 Video + Voice</button>
            </div>

            <div id="audioIconWrap">
                <button type="button"
                        class="mic-button"
                        id="micButton"
                        title="Click to start / stop recording"
                        aria-label="Microphone">
                    <span id="micIcon">🎙</span>
                </button>
            </div>

            <div class="live-video-wrap" id="liveVideoWrap">
                <video id="liveCameraVideo" autoplay muted playsinline></video>
                <span class="rec-live-badge" id="recLiveBadge">● REC</span>
            </div>

            <div class="voice-meter" id="voiceMeter" aria-hidden="true">
                <span class="voice-bar"></span><span class="voice-bar"></span><span class="voice-bar"></span>
                <span class="voice-bar"></span><span class="voice-bar"></span><span class="voice-bar"></span>
                <span class="voice-bar"></span><span class="voice-bar"></span><span class="voice-bar"></span>
                <span class="voice-bar"></span><span class="voice-bar"></span><span class="voice-bar"></span>
            </div>

            <div class="timer" id="timer">00:00</div>

            <div class="controls">
                <button type="button" class="btn start-btn" id="startButton">● Start Recording</button>
                <button type="button" class="btn stop-btn" id="stopButton" disabled>■ Stop Recording</button>
            </div>

            <div class="status" id="status">
<<<<<<< Updated upstream
                Click the mic or "Start Recording" and speak clearly (up to 10s recommended).
=======
                Click the mic or "Start Recording" and speak directly into your microphone.
>>>>>>> Stashed changes
            </div>

            <audio id="previewAudio" controls hidden></audio>
            <video id="previewVideo" class="preview-video" controls playsinline hidden></video>

            <button type="button" class="save-btn" id="saveButton" disabled>
                💾 SAVE &amp; SYNC TO CHILD MODE
            </button>

            <div class="current-saved-box" id="currentSavedBox">
                <div class="box-head">
                    <span>✓ Saved Parent Recording (Active in Child Mode)</span>
                    <button type="button" class="delete-link" id="deleteCardBtn">🗑️ Revert to System Voice</button>
                </div>
                <audio id="savedCardAudio" controls hidden></audio>
                <video id="savedCardVideo" controls playsinline class="preview-video" hidden></video>
            </div>

        </section>

    </div>

<<<<<<< Updated upstream
    <!-- SUCCESS POPUP -->
    <div class="modal" id="successModal">
        <div class="modal-content">
            <h2>✓ VOICE SAVED &amp; SYNCED</h2>
            <p id="successModalMsg">Your recording is now live on the Child Communication Board.</p>
            <button type="button" onclick="closeSuccessModal()">Done</button>
        </div>
=======
    <!-- PREVIOUS RECORDINGS -->

    <section class="card saved-section">

        <h2>Saved Parent Voices &amp; Videos</h2>

        @forelse ($recordings as $record)
            @php $isVideo = str_starts_with($record->file_name ?? '', 'vid-'); @endphp

            <div class="recording-item">

                <strong>{{ $record->voice_type }} {{ $isVideo ? '🎬 Video + Voice' : '🎙️ Voice' }}</strong>

                <small>{{ $record->created_at }}</small>

                @if ($isVideo)
                    <video controls playsinline class="preview-video" style="margin-top:12px;">
                        <source src="{{ asset($record->file_path) }}">
                        Your browser does not support video playback.
                    </video>
                @else
                    <audio controls preload="none">
                        <source src="{{ asset($record->file_path) }}">
                        Your browser does not support audio playback.
                    </audio>
                @endif

            </div>

        @empty

            <p class="status">No recordings saved yet.</p>

        @endforelse

    </section>

    <p style="margin-top:25px;">
        <a href="{{ route('parent.dashboard') }}" style="color:#777;">
            ← Back to Parent Dashboard
        </a>
    </p>

</div>

<!-- SUCCESS POPUP -->

<div class="modal" id="successModal">

    <div class="modal-content">

        <h2>
            ✓<br>
            VOICE HAS<br>
            BEEN SAVED
        </h2>

        <button type="button" onclick="closeSuccessModal()">
            Done
        </button>

>>>>>>> Stashed changes
    </div>
@endsection

@push('scripts')
<script>
const COMM_LEVEL = @json($commLevel);
const CARD_VOICES = @json($cardVoices);
const TOTAL_ITEMS = {{ count($items) }};

let selectedCard = {
    key: 'happy',
    emoji: '😊',
    word: 'Happy',
    phrase: 'I feel happy'
};

let mediaRecorder = null;
let activeStream = null;
let audioChunks = [];
let recordedBlob = null;
let recordedUrl = null;
<<<<<<< Updated upstream
let mediaKind = "audio";
=======
let selectedVoiceType = "Non-verbal";
let mediaKind = "audio"; // 'audio' or 'video'

>>>>>>> Stashed changes
let seconds = 0;
let timerInterval = null;
let audioCtx = null;
let meterAnimFrame = null;
<<<<<<< Updated upstream
=======


// ==========================================
// 2. ELEMENTS
// ==========================================
>>>>>>> Stashed changes

const micButton = document.getElementById("micButton");
const audioIconWrap = document.getElementById("audioIconWrap");
const liveVideoWrap = document.getElementById("liveVideoWrap");
const liveCameraVideo = document.getElementById("liveCameraVideo");
const recLiveBadge = document.getElementById("recLiveBadge");
const voiceMeter = document.getElementById("voiceMeter");
const meterBars = Array.from(voiceMeter.querySelectorAll(".voice-bar"));

const modeAudioBtn = document.getElementById("modeAudioBtn");
const modeVideoBtn = document.getElementById("modeVideoBtn");
const startButton = document.getElementById("startButton");
const stopButton = document.getElementById("stopButton");
const saveButton = document.getElementById("saveButton");
const deleteCardBtn = document.getElementById("deleteCardBtn");
const testSystemVoiceBtn = document.getElementById("testSystemVoiceBtn");

const timerDisplay = document.getElementById("timer");
const statusDisplay = document.getElementById("status");
const previewAudio = document.getElementById("previewAudio");
const previewVideo = document.getElementById("previewVideo");
<<<<<<< Updated upstream
const currentSavedBox = document.getElementById("currentSavedBox");
const savedCardAudio = document.getElementById("savedCardAudio");
const savedCardVideo = document.getElementById("savedCardVideo");
const successModal = document.getElementById("successModal");
const secureWarning = document.getElementById("secureWarning");
const localhostLink = document.getElementById("localhostLink");
=======
const successModal = document.getElementById("successModal");
const secureWarning = document.getElementById("secureWarning");
const localhostLink = document.getElementById("localhostLink");

// Show localhost helper if opened via non-HTTPS virtual host (http://group5-se-sdt-db.test)
if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
    secureWarning.style.display = "block";
    localhostLink.href = "http://localhost/group5-se-sdt-db/AESS/public/parent/record-voice";
}
>>>>>>> Stashed changes

if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
    secureWarning.style.display = "block";
    localhostLink.href = "http://localhost/group5-se-sdt-db/AESS/public/parent/record-voice";
}

<<<<<<< Updated upstream
function updateSavedCounter() {
    const count = Object.keys(CARD_VOICES).length;
    document.getElementById("savedCounterChip").textContent =
        "🎙️ " + count + " / " + TOTAL_ITEMS + " cards have Parent Voice";
}

function refreshSelectedCardUI() {
    const displayLabel = COMM_LEVEL === 'Short Phrases' ? selectedCard.phrase : selectedCard.word;
    document.getElementById("selectedCardTitle").textContent = selectedCard.emoji + " " + displayLabel;

    const saved = CARD_VOICES[selectedCard.key] || null;
    if (saved) {
        document.getElementById("selectedCardSub").textContent =
            "Active in Child Mode: 🎙️ Parent's Recorded Voice";
        currentSavedBox.style.display = "block";
        if (saved.is_video) {
            savedCardAudio.hidden = true;
            savedCardVideo.src = saved.url;
            savedCardVideo.hidden = false;
        } else {
            savedCardVideo.hidden = true;
            savedCardAudio.src = saved.url;
            savedCardAudio.hidden = false;
        }
    } else {
        document.getElementById("selectedCardSub").textContent =
            "Active in Child Mode: 🔊 System Voice (Default TTS)";
        currentSavedBox.style.display = "none";
        savedCardAudio.hidden = true;
        savedCardVideo.hidden = true;
    }

    // Reset unsaved recording preview when switching cards
    recordedBlob = null;
    previewAudio.hidden = true;
    previewVideo.hidden = true;
    saveButton.disabled = true;
    saveButton.classList.remove("ready");
    saveButton.textContent = "💾 SAVE & SYNC TO CHILD MODE";
    timerDisplay.textContent = "00:00";
    statusDisplay.textContent = 'Ready to record "' + displayLabel + '". Speak clearly into your mic.';
}

document.querySelectorAll(".item-option").forEach(btn => {
    btn.addEventListener("click", function() {
=======
// ==========================================
// 3. MODE & VOICE TYPE SELECTION
// ==========================================

function setMediaKind(kind) {
    if (mediaRecorder && mediaRecorder.state === "recording") {
        alert("Please stop recording before switching mode.");
        return;
    }
    mediaKind = kind;
    modeAudioBtn.classList.toggle("active", kind === "audio");
    modeVideoBtn.classList.toggle("active", kind === "video");
    audioIconWrap.style.display = kind === "audio" ? "block" : "none";
    liveVideoWrap.style.display = kind === "video" ? "block" : "none";
    statusDisplay.textContent = kind === "video"
        ? "Video + Voice mode ready. Click Start Recording and speak into your camera & mic."
        : "Voice mode ready. Click the mic or Start Recording and speak directly.";
}

modeAudioBtn.addEventListener("click", () => setMediaKind("audio"));
modeVideoBtn.addEventListener("click", () => setMediaKind("video"));

document.querySelectorAll(".voice-option").forEach(button => {
    button.addEventListener("click", function() {
>>>>>>> Stashed changes
        if (mediaRecorder && mediaRecorder.state === "recording") {
            alert("Please stop recording before switching communication item.");
            return;
        }
<<<<<<< Updated upstream
        document.querySelectorAll(".item-option").forEach(i => i.classList.remove("active"));
        this.classList.add("active");
        selectedCard = {
            key: this.dataset.key,
            emoji: this.dataset.emoji,
            word: this.dataset.word,
            phrase: this.dataset.phrase
        };
        refreshSelectedCardUI();
=======
        document.querySelectorAll(".voice-option").forEach(item => item.classList.remove("active"));
        this.classList.add("active");
        selectedVoiceType = this.dataset.type;
        statusDisplay.textContent = "Selected: " + selectedVoiceType;
>>>>>>> Stashed changes
    });
});

testSystemVoiceBtn.addEventListener("click", function() {
    if (!('speechSynthesis' in window)) {
        alert("System Text-to-Speech is not supported in this browser.");
        return;
    }
    window.speechSynthesis.cancel();
    const text = COMM_LEVEL === 'Single Words' ? selectedCard.word : selectedCard.phrase;
    const u = new SpeechSynthesisUtterance(text);
    u.lang = 'en-US';
    u.rate = 0.88;
    window.speechSynthesis.speak(u);
});

<<<<<<< Updated upstream
function setMediaKind(kind) {
    if (mediaRecorder && mediaRecorder.state === "recording") {
        alert("Please stop recording before switching mode.");
        return;
    }
    mediaKind = kind;
    modeAudioBtn.classList.toggle("active", kind === "audio");
    modeVideoBtn.classList.toggle("active", kind === "video");
    audioIconWrap.style.display = kind === "audio" ? "block" : "none";
    liveVideoWrap.style.display = kind === "video" ? "block" : "none";
}

modeAudioBtn.addEventListener("click", () => setMediaKind("audio"));
modeVideoBtn.addEventListener("click", () => setMediaKind("video"));

function startVoiceMeter(stream) {
    try {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) return;
        audioCtx = new AudioContextClass();
        const source = audioCtx.createMediaStreamSource(stream);
        const analyser = audioCtx.createAnalyser();
        analyser.fftSize = 64;
        source.connect(analyser);
        const dataArray = new Uint8Array(analyser.frequencyBinCount);
        voiceMeter.classList.add("active");
=======
// ==========================================
// 4. LIVE VOICE METER (Visual feedback when speaking)
// ==========================================

function startVoiceMeter(stream) {
    try {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) return;
        audioCtx = new AudioContextClass();
        const source = audioCtx.createMediaStreamSource(stream);
        const analyser = audioCtx.createAnalyser();
        analyser.fftSize = 64;
        source.connect(analyser);

        const dataArray = new Uint8Array(analyser.frequencyBinCount);
        voiceMeter.classList.add("active");

>>>>>>> Stashed changes
        function tick() {
            analyser.getByteFrequencyData(dataArray);
            meterBars.forEach((bar, i) => {
                const val = dataArray[(i * 2) % dataArray.length] || 0;
<<<<<<< Updated upstream
                bar.style.height = Math.max(6, Math.min(34, Math.round((val / 255) * 34))) + "px";
=======
                const height = Math.max(6, Math.min(38, Math.round((val / 255) * 38)));
                bar.style.height = height + "px";
>>>>>>> Stashed changes
            });
            meterAnimFrame = requestAnimationFrame(tick);
        }
        tick();
<<<<<<< Updated upstream
    } catch (e) {}
}

function stopVoiceMeter() {
    if (meterAnimFrame) { cancelAnimationFrame(meterAnimFrame); meterAnimFrame = null; }
    if (audioCtx) { audioCtx.close().catch(() => {}); audioCtx = null; }
=======
    } catch (e) {
        console.warn("Meter unavailable:", e);
    }
}

function stopVoiceMeter() {
    if (meterAnimFrame) {
        cancelAnimationFrame(meterAnimFrame);
        meterAnimFrame = null;
    }
    if (audioCtx) {
        audioCtx.close().catch(() => {});
        audioCtx = null;
    }
>>>>>>> Stashed changes
    voiceMeter.classList.remove("active");
    meterBars.forEach(bar => { bar.style.height = "8px"; });
}

<<<<<<< Updated upstream
async function startRecording() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        secureWarning.style.display = "block";
        alert("Chrome blocks mic/camera on http://group5-se-sdt-db.test. Please click the yellow banner button to open on localhost!");
=======

// ==========================================
// 5. START & STOP RECORDING
// ==========================================

async function startRecording() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        secureWarning.style.display = "block";
        alert("Chrome blocks microphone/camera on http://group5-se-sdt-db.test. Please click the yellow banner button to open on http://localhost/group5-se-sdt-db/AESS/public/parent/record-voice !");
>>>>>>> Stashed changes
        return;
    }

    try {
        const constraints = mediaKind === "video"
            ? { video: { width: { ideal: 640 }, height: { ideal: 480 } }, audio: { echoCancellation: true, noiseSuppression: true } }
            : { audio: { echoCancellation: true, noiseSuppression: true } };

        activeStream = await navigator.mediaDevices.getUserMedia(constraints);

        if (mediaKind === "video") {
            liveVideoWrap.style.display = "block";
            liveCameraVideo.srcObject = activeStream;
            recLiveBadge.style.display = "inline-block";
        }

        let mimeType = "";
        const candidates = mediaKind === "video"
            ? ["video/webm;codecs=vp9,opus", "video/webm;codecs=vp8,opus", "video/webm", "video/mp4"]
            : ["audio/webm;codecs=opus", "audio/webm", "audio/mp4", "audio/ogg"];

        for (const c of candidates) {
            if (typeof MediaRecorder !== "undefined" && MediaRecorder.isTypeSupported(c)) {
                mimeType = c;
                break;
            }
        }

        mediaRecorder = mimeType
            ? new MediaRecorder(activeStream, { mimeType })
            : new MediaRecorder(activeStream);

        audioChunks = [];
        recordedBlob = null;

        mediaRecorder.ondataavailable = function(event) {
<<<<<<< Updated upstream
            if (event.data && event.data.size > 0) audioChunks.push(event.data);
=======
            if (event.data && event.data.size > 0) {
                audioChunks.push(event.data);
            }
>>>>>>> Stashed changes
        };

        mediaRecorder.onstop = function() {
            stopVoiceMeter();
            recLiveBadge.style.display = "none";
<<<<<<< Updated upstream
            const fallbackMime = mediaKind === "video" ? "video/webm" : "audio/webm";
            const actualType = mediaRecorder.mimeType || fallbackMime;
            recordedBlob = new Blob(audioChunks, { type: actualType });

            if (recordedUrl) URL.revokeObjectURL(recordedUrl);
            recordedUrl = URL.createObjectURL(recordedBlob);

            if (mediaKind === "video") {
                liveCameraVideo.srcObject = null;
                liveVideoWrap.style.display = "none";
                previewAudio.hidden = true;
                previewVideo.src = recordedUrl;
                previewVideo.hidden = false;
            } else {
                previewVideo.hidden = true;
                previewAudio.src = recordedUrl;
                previewAudio.hidden = false;
=======

            const fallbackMime = mediaKind === "video" ? "video/webm" : "audio/webm";
            const actualType = mediaRecorder.mimeType || fallbackMime;

            recordedBlob = new Blob(audioChunks, { type: actualType });

            if (recordedUrl) {
                URL.revokeObjectURL(recordedUrl);
>>>>>>> Stashed changes
            }
            recordedUrl = URL.createObjectURL(recordedBlob);

<<<<<<< Updated upstream
            saveButton.disabled = false;
            saveButton.classList.add("ready");
            saveButton.textContent = "💾 SAVE & SYNC TO CHILD MODE";
            statusDisplay.textContent = "Preview your recording above, then click SAVE to sync with Child Mode.";

            if (activeStream) {
                activeStream.getTracks().forEach(t => t.stop());
=======
            if (mediaKind === "video") {
                liveCameraVideo.srcObject = null;
                liveVideoWrap.style.display = "none";
                previewAudio.hidden = true;
                previewVideo.src = recordedUrl;
                previewVideo.hidden = false;
            } else {
                previewVideo.hidden = true;
                previewAudio.src = recordedUrl;
                previewAudio.hidden = false;
            }

            saveButton.disabled = false;
            saveButton.classList.add("ready");
            saveButton.textContent = "▣ SAVE";

            statusDisplay.textContent = "Recording completed! Play the preview above, then click SAVE.";

            if (activeStream) {
                activeStream.getTracks().forEach(track => track.stop());
>>>>>>> Stashed changes
                activeStream = null;
            }
        };

        mediaRecorder.start(250);
        startVoiceMeter(activeStream);

        seconds = 0;
        timerDisplay.textContent = "00:00";
        timerInterval = setInterval(function() {
            seconds++;
<<<<<<< Updated upstream
            const m = String(Math.floor(seconds / 60)).padStart(2, "0");
            const s = String(seconds % 60).padStart(2, "0");
            timerDisplay.textContent = m + ":" + s;
            // Gentle auto-stop at 10 seconds per SRS specification (max 10s clip)
            if (seconds >= 10) {
                stopRecording();
            }
=======
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;
            timerDisplay.textContent =
                String(minutes).padStart(2, "0") + ":" +
                String(remainingSeconds).padStart(2, "0");
>>>>>>> Stashed changes
        }, 1000);

        micButton.classList.add("recording");
        startButton.disabled = true;
        stopButton.disabled = false;
        saveButton.disabled = true;
        saveButton.classList.remove("ready");
        previewAudio.hidden = true;
        previewVideo.hidden = true;
<<<<<<< Updated upstream
        statusDisplay.textContent = mediaKind === "video"
            ? "🎬 Recording video & voice... Speak now! (max 10s)"
            : "🎙️ Recording voice... Speak now! (max 10s)";
=======

        statusDisplay.textContent = mediaKind === "video"
            ? "🎬 Recording video & voice... Speak now!"
            : "🎙️ Recording voice... Speak now!";
>>>>>>> Stashed changes

    } catch (error) {
        console.error(error);
        if (error && error.name === "NotAllowedError") {
<<<<<<< Updated upstream
            alert("Microphone/Camera permission denied. Please allow permission in your browser address bar.");
        } else if (error && error.name === "NotFoundError") {
            alert("No microphone or camera detected on this device.");
=======
            alert("Permission denied. Please allow Microphone / Camera access in your browser address bar and try again.");
        } else if (error && error.name === "NotFoundError") {
            alert("No microphone or camera was detected on this device.");
>>>>>>> Stashed changes
        } else {
            alert("Unable to start recording: " + (error.message || error));
        }
    }
}

function stopRecording() {
    if (mediaRecorder && mediaRecorder.state === "recording") {
        mediaRecorder.stop();
        clearInterval(timerInterval);
        micButton.classList.remove("recording");
        startButton.disabled = false;
        stopButton.disabled = true;
    }
}

startButton.addEventListener("click", startRecording);
stopButton.addEventListener("click", stopRecording);
micButton.addEventListener("click", function() {
<<<<<<< Updated upstream
    if (mediaRecorder && mediaRecorder.state === "recording") stopRecording();
    else startRecording();
=======
    if (mediaRecorder && mediaRecorder.state === "recording") {
        stopRecording();
    } else {
        startRecording();
    }
>>>>>>> Stashed changes
});

saveButton.addEventListener("click", async function() {
    if (!recordedBlob) {
<<<<<<< Updated upstream
        alert("Please record your voice first.");
=======
        alert("Please record your voice or video first.");
>>>>>>> Stashed changes
        return;
    }

    saveButton.disabled = true;
    saveButton.textContent = "SAVING...";

    const ext = recordedBlob.type.includes("mp4") ? "mp4"
        : recordedBlob.type.includes("ogg") ? "ogg"
        : recordedBlob.type.includes("mpeg") ? "mp3"
        : recordedBlob.type.includes("wav") ? "wav"
        : "webm";

<<<<<<< Updated upstream
    const fd = new FormData();
    fd.append("card_key", selectedCard.key);
    fd.append("media_kind", mediaKind);
    fd.append("audio", recordedBlob, "parent-" + selectedCard.key + "." + ext);

    try {
        const res = await fetch("{{ route('parent.record-voice.upload') }}", {
=======
    const extension = recordedBlob.type.includes("mp4")
        ? "mp4"
        : recordedBlob.type.includes("ogg")
            ? "ogg"
            : recordedBlob.type.includes("mpeg")
                ? "mp3"
                : recordedBlob.type.includes("wav")
                    ? "wav"
                    : "webm";

    formData.append("audio", recordedBlob, (mediaKind === "video" ? "parent-video." : "parent-voice.") + extension);
    formData.append("voice_type", selectedVoiceType);
    formData.append("media_kind", mediaKind);

    try {
        const response = await fetch("{{ route('parent.record-voice.upload') }}", {
>>>>>>> Stashed changes
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                "Accept": "application/json"
            },
<<<<<<< Updated upstream
            body: fd
        });
        const result = await res.json();

        if (res.ok && result.success) {
            CARD_VOICES[selectedCard.key] = {
                url: result.file_path,
                is_video: result.media_kind === "video"
            };

            const badge = document.getElementById("badge-" + selectedCard.key);
            if (badge) {
                badge.textContent = "🎙️ Parent";
                badge.classList.remove("system");
                badge.classList.add("saved");
            }

            updateSavedCounter();
            refreshSelectedCardUI();
            document.getElementById("successModalMsg").textContent =
                'Saved for "' + selectedCard.word + '"! Child Mode will now play your voice for this card.';
=======
            body: formData
        });

        const result = await response.json();

        if (response.ok && result.success) {
>>>>>>> Stashed changes
            successModal.style.display = "flex";
        } else {
            alert(result.message || "Unable to save recording.");
            saveButton.disabled = false;
<<<<<<< Updated upstream
            saveButton.textContent = "💾 SAVE & SYNC TO CHILD MODE";
        }
    } catch (err) {
        console.error(err);
        alert("Unable to save recording. Please try again.");
        saveButton.disabled = false;
        saveButton.textContent = "💾 SAVE & SYNC TO CHILD MODE";
=======
            saveButton.textContent = "▣ SAVE";
        }
    } catch (error) {
        alert("Unable to save recording. Please try again.");
        console.error(error);
        saveButton.disabled = false;
        saveButton.textContent = "▣ SAVE";
>>>>>>> Stashed changes
    }
});

deleteCardBtn.addEventListener("click", async function() {
    if (!confirm('Remove your recorded voice for "' + selectedCard.word + '" and switch back to System voice?')) {
        return;
    }

    try {
        const res = await fetch("{{ route('parent.record-voice.delete') }}", {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                "Accept": "application/json"
            },
            body: JSON.stringify({ card_key: selectedCard.key })
        });
        const data = await res.json();
        if (res.ok && data.success) {
            delete CARD_VOICES[selectedCard.key];
            const badge = document.getElementById("badge-" + selectedCard.key);
            if (badge) {
                badge.textContent = "🔊 System";
                badge.classList.remove("saved");
                badge.classList.add("system");
            }
            updateSavedCounter();
            refreshSelectedCardUI();
        }
    } catch (err) {
        console.error(err);
    }
});

function closeSuccessModal() {
    successModal.style.display = "none";
}

refreshSelectedCardUI();
</script>
@endpush
