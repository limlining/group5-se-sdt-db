
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Record Parent Voice | AESS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f3ef;
            color: #383838;
        }

        .page {
            max-width: 1050px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #888;
            font-size: 14px;
        }

        .main-layout {
            display: grid;
            grid-template-columns: 0.85fr 1.2fr;
            gap: 25px;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.04);
        }

        .card h2 {
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 22px;
        }

        /* Voice type selection */

        .voice-option {
            display: block;
            width: 100%;
            padding: 16px;
            margin-bottom: 15px;
            background: white;
            border: 1px solid #e5e1dd;
            border-radius: 12px;
            color: #555;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .voice-option:hover,
        .voice-option.active {
            border-color: #df8293;
            background: #fff0f3;
            color: #c95f77;
        }

        /* Recorder */

        .recorder {
            text-align: center;
        }

        .mic-button {
            width: 135px;
            height: 135px;
            margin: 20px auto;
            border: 10px solid #f8d7df;
            border-radius: 50%;
            background: #fff0f3;
            color: #dc8195;
            font-size: 48px;
            cursor: pointer;
            box-shadow: 0 0 0 8px #fce9ed;
            transition: 0.2s;
        }

        .mic-button.recording {
            animation: pulse 1.2s infinite;
            background: #f9d2dc;
        }

        @keyframes pulse {
            50% {
                box-shadow: 0 0 0 17px #fce9ed;
            }
        }

        .timer {
            font-size: 19px;
            font-weight: bold;
            margin: 15px 0 25px;
            color: #d8758c;
        }

        .controls {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            cursor: pointer;
            font-weight: bold;
        }

        .start-btn {
            background: #e47f93;
            color: white;
        }

        .stop-btn {
            background: #f2e6e8;
            color: #a66b79;
        }

        .save-btn {
            width: 100%;
            margin-top: 30px;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: #dedede;
            color: #777;
            font-weight: bold;
            cursor: not-allowed;
        }

        .save-btn.ready {
            background: #e47f93;
            color: white;
            cursor: pointer;
        }

        .status {
            margin-top: 18px;
            font-size: 13px;
            color: #888;
        }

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

        /* Saved recordings */

        .saved-section {
            margin-top: 30px;
        }

        .recording-item {
            padding: 18px;
            border: 1px solid #eee;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .recording-item strong {
            display: block;
            margin-bottom: 8px;
        }

        .recording-item small {
            color: #999;
        }

        .recording-item audio {
            display: block;
        }

        /* Success popup */

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.35);
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 10;
        }

        .modal-content {
            background: white;
            width: 320px;
            padding: 35px 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .modal-content h2 {
            font-size: 19px;
            color: #555;
            line-height: 1.6;
        }

        .modal-content button {
            margin-top: 15px;
            background: #e47f93;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 12px 25px;
            cursor: pointer;
        }

        /* Mobile */

        @media (max-width: 700px) {
            .page {
                margin: 15px auto;
                padding: 15px;
            }

            .main-layout {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="header">
        <h1>Record Parent Voice &amp; Video</h1>
        <p>Speak directly into your microphone (or camera + mic) and save it for your child's communication support.</p>
    </div>

    <div class="secure-warning" id="secureWarning">
        <strong>⚠️ Microphone / Camera is blocked on <code>http://group5-se-sdt-db.test</code></strong><br>
        Chrome requires <code>localhost</code> or <code>https://</code> to allow real microphone &amp; camera recording. Click below to open this exact page on <code>localhost</code> so you can record immediately:
        <br>
        <a id="localhostLink" href="http://localhost/group5-se-sdt-db/AESS/public/parent/record-voice">🔓 Open on localhost to Record Now</a>
    </div>

    <div class="main-layout">

        <!-- LEFT: VOICE TYPE -->

        <section class="card">

            <h2>Parent Voice Chosen</h2>

            <button type="button"
                    class="voice-option active"
                    data-type="Non-verbal">
                Non-verbal
            </button>

            <button type="button"
                    class="voice-option"
                    data-type="Single Word">
                Single Word
            </button>

            <button type="button"
                    class="voice-option"
                    data-type="Short Phrases">
                Short Phrases
            </button>

        </section>

        <!-- RIGHT: RECORDER -->

        <section class="card recorder">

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
            </div>

            <div class="controls">

                <button type="button"
                        class="btn start-btn"
                        id="startButton">
                    ● Start Recording
                </button>

                <button type="button"
                        class="btn stop-btn"
                        id="stopButton"
                        disabled>
                    ■ Stop Recording
                </button>

            </div>

            <div class="status" id="status">
                Click the mic or "Start Recording" and speak directly into your microphone.
            </div>

            <audio id="previewAudio" controls hidden></audio>
            <video id="previewVideo" class="preview-video" controls playsinline hidden></video>

            <button type="button"
                    class="save-btn"
                    id="saveButton"
                    disabled>
                ▣ SAVE
            </button>

        </section>

    </div>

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

    </div>

</div>

<script>

// ==========================================
// 1. RECORDING VARIABLES
// ==========================================

let mediaRecorder = null;
let activeStream = null;
let audioChunks = [];
let recordedBlob = null;
let recordedUrl = null;
let selectedVoiceType = "Non-verbal";
let mediaKind = "audio"; // 'audio' or 'video'

let seconds = 0;
let timerInterval = null;
let audioCtx = null;
let meterAnimFrame = null;


// ==========================================
// 2. ELEMENTS
// ==========================================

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

const timerDisplay = document.getElementById("timer");
const statusDisplay = document.getElementById("status");

const previewAudio = document.getElementById("previewAudio");
const previewVideo = document.getElementById("previewVideo");
const successModal = document.getElementById("successModal");
const secureWarning = document.getElementById("secureWarning");
const localhostLink = document.getElementById("localhostLink");

// Show localhost helper if opened via non-HTTPS virtual host (http://group5-se-sdt-db.test)
if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
    secureWarning.style.display = "block";
    localhostLink.href = "http://localhost/group5-se-sdt-db/AESS/public/parent/record-voice";
}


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
        if (mediaRecorder && mediaRecorder.state === "recording") {
            alert("Please stop recording before changing voice type.");
            return;
        }
        document.querySelectorAll(".voice-option").forEach(item => item.classList.remove("active"));
        this.classList.add("active");
        selectedVoiceType = this.dataset.type;
        statusDisplay.textContent = "Selected: " + selectedVoiceType;
    });
});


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

        function tick() {
            analyser.getByteFrequencyData(dataArray);
            meterBars.forEach((bar, i) => {
                const val = dataArray[(i * 2) % dataArray.length] || 0;
                const height = Math.max(6, Math.min(38, Math.round((val / 255) * 38)));
                bar.style.height = height + "px";
            });
            meterAnimFrame = requestAnimationFrame(tick);
        }
        tick();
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
    voiceMeter.classList.remove("active");
    meterBars.forEach(bar => { bar.style.height = "8px"; });
}


// ==========================================
// 5. START & STOP RECORDING
// ==========================================

async function startRecording() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        secureWarning.style.display = "block";
        alert("Chrome blocks microphone/camera on http://group5-se-sdt-db.test. Please click the yellow banner button to open on http://localhost/group5-se-sdt-db/AESS/public/parent/record-voice !");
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
            if (event.data && event.data.size > 0) {
                audioChunks.push(event.data);
            }
        };

        mediaRecorder.onstop = function() {
            stopVoiceMeter();
            recLiveBadge.style.display = "none";

            const fallbackMime = mediaKind === "video" ? "video/webm" : "audio/webm";
            const actualType = mediaRecorder.mimeType || fallbackMime;

            recordedBlob = new Blob(audioChunks, { type: actualType });

            if (recordedUrl) {
                URL.revokeObjectURL(recordedUrl);
            }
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
            }

            saveButton.disabled = false;
            saveButton.classList.add("ready");
            saveButton.textContent = "▣ SAVE";

            statusDisplay.textContent = "Recording completed! Play the preview above, then click SAVE.";

            if (activeStream) {
                activeStream.getTracks().forEach(track => track.stop());
                activeStream = null;
            }
        };

        mediaRecorder.start(250);
        startVoiceMeter(activeStream);

        seconds = 0;
        timerDisplay.textContent = "00:00";

        timerInterval = setInterval(function() {
            seconds++;
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;
            timerDisplay.textContent =
                String(minutes).padStart(2, "0") + ":" +
                String(remainingSeconds).padStart(2, "0");
        }, 1000);

        micButton.classList.add("recording");
        startButton.disabled = true;
        stopButton.disabled = false;
        saveButton.disabled = true;
        saveButton.classList.remove("ready");
        previewAudio.hidden = true;
        previewVideo.hidden = true;

        statusDisplay.textContent = mediaKind === "video"
            ? "🎬 Recording video & voice... Speak now!"
            : "🎙️ Recording voice... Speak now!";

    } catch (error) {
        console.error(error);
        if (error && error.name === "NotAllowedError") {
            alert("Permission denied. Please allow Microphone / Camera access in your browser address bar and try again.");
        } else if (error && error.name === "NotFoundError") {
            alert("No microphone or camera was detected on this device.");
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
    if (mediaRecorder && mediaRecorder.state === "recording") {
        stopRecording();
    } else {
        startRecording();
    }
});


// ==========================================
// 6. SAVE RECORDING TO LARAVEL
// ==========================================

saveButton.addEventListener("click", async function() {
    if (!recordedBlob) {
        alert("Please record your voice or video first.");
        return;
    }

    saveButton.disabled = true;
    saveButton.textContent = "SAVING...";

    const formData = new FormData();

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
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                "Accept": "application/json"
            },
            body: formData
        });

        const result = await response.json();

        if (response.ok && result.success) {
            successModal.style.display = "flex";
        } else {
            alert(result.message || "Unable to save recording.");
            saveButton.disabled = false;
            saveButton.textContent = "▣ SAVE";
        }
    } catch (error) {
        alert("Unable to save recording. Please try again.");
        console.error(error);
        saveButton.disabled = false;
        saveButton.textContent = "▣ SAVE";
    }
});


// ==========================================
// 7. SUCCESS POPUP
// ==========================================

function closeSuccessModal() {

    successModal.style.display = "none";

    window.location.reload();

}

</script>

</body>
</html>
