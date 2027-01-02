<?php
session_start();

require_once "../config/db.php";

// ==========================================
// 1. CHECK LOGIN
// ==========================================

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION["user_id"];

// CSRF protection
if (empty($_SESSION["voice_csrf"])) {
    $_SESSION["voice_csrf"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["voice_csrf"];

// ==========================================
// 2. HANDLE AUDIO UPLOAD
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST"
    && ($_POST["action"] ?? "") === "upload") {

    header("Content-Type: application/json");

    try {

        if (!hash_equals(
            $_SESSION["voice_csrf"] ?? "",
            $_POST["csrf_token"] ?? ""
        )) {
            throw new Exception("Invalid request. Please refresh the page.");
        }

        $voiceType = $_POST["voice_type"] ?? "";

        $allowedTypes = [
            "Non-verbal",
            "Single Word",
            "Short Phrases"
        ];

        if (!in_array($voiceType, $allowedTypes, true)) {
            throw new Exception("Please select a valid voice type.");
        }

        if (
            !isset($_FILES["audio"]) ||
            $_FILES["audio"]["error"] !== UPLOAD_ERR_OK
        ) {
            throw new Exception("Please record your voice before saving.");
        }

        $audio = $_FILES["audio"];

        // Maximum upload size: 20 MB
        if ($audio["size"] > 20 * 1024 * 1024) {
            throw new Exception("Recording is too large. Maximum size is 20 MB.");
        }

        // Check actual audio MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($audio["tmp_name"]);

        $allowedFormats = [
            "audio/webm" => "webm",
            "audio/ogg" => "ogg",
            "audio/mp4" => "mp4",
            "audio/mpeg" => "mp3",
            "audio/wav" => "wav",
            "audio/x-wav" => "wav"
        ];

        if (!isset($allowedFormats[$mimeType])) {
            throw new Exception("Unsupported audio format. Please record again.");
        }

        // Create upload directory if it does not exist
        $uploadDirectory = __DIR__ . "/../uploads/parent-voices/";

        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0755, true);
        }

        // Generate a unique filename
        $extension = $allowedFormats[$mimeType];

        $fileName = bin2hex(random_bytes(16)) . "." . $extension;

        $destination = $uploadDirectory . $fileName;

        if (!move_uploaded_file($audio["tmp_name"], $destination)) {
            throw new Exception("Unable to save recording. Please try again.");
        }

        // Store relative file path
        $filePath = "../uploads/parent-voices/" . $fileName;

        // Save recording information in database
        $sql = "
            INSERT INTO parent_voice_records
            (user_id, voice_type, file_name, file_path)
            VALUES
            (:user_id, :voice_type, :file_name, :file_path)
        ";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            "user_id" => $userId,
            "voice_type" => $voiceType,
            "file_name" => $fileName,
            "file_path" => $filePath
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Voice has been saved successfully."
        ]);

    } catch (Throwable $e) {

        error_log("AESS Voice Recording Error: " . $e->getMessage());

        echo json_encode([
            "success" => false,
            "message" => $e->getMessage()
        ]);
    }

    exit();
}

// ==========================================
// 3. GET PREVIOUS RECORDINGS
// ==========================================

$stmt = $conn->prepare("
    SELECT voice_id, voice_type, file_path, created_at
    FROM parent_voice_records
    WHERE user_id = :user_id
    ORDER BY created_at DESC
");

$stmt->execute([
    "user_id" => $userId
]);

$recordings = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
    margin-top: 20px;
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

        <h1>Record Parent Voice</h1>

        <p>Record and save your voice for your child's communication support.</p>

    </div>


    <div class="main-layout">

        <!-- LEFT: VOICE TYPE -->

        <section class="card">

            <h2>Parent Voice Chosen</h2>

            <button
                type="button"
                class="voice-option active"
                data-type="Non-verbal"
            >
                Non-verbal
            </button>

            <button
                type="button"
                class="voice-option"
                data-type="Single Word"
            >
                Single Word
            </button>

            <button
                type="button"
                class="voice-option"
                data-type="Short Phrases"
            >
                Short Phrases
            </button>

        </section>


        <!-- RIGHT: RECORDER -->

        <section class="card recorder">

            <h2>Recording Parent Voice</h2>

            <button
                type="button"
                class="mic-button"
                id="micButton"
                aria-label="Microphone"
            >
                <span id="micIcon">🎙</span>
            </button>

            <div class="timer" id="timer">
                00:00
            </div>

            <div class="controls">

                <button
                    type="button"
                    class="btn start-btn"
                    id="startButton"
                >
                    ● Start Recording
                </button>

                <button
                    type="button"
                    class="btn stop-btn"
                    id="stopButton"
                    disabled
                >
                    ■ Stop Recording
                </button>

            </div>

            <div class="status" id="status">
                Select a voice type and start recording.
            </div>

            <audio id="previewAudio" controls hidden></audio>

            <button
                type="button"
                class="save-btn"
                id="saveButton"
                disabled
            >
                ▣ SAVE
            </button>

        </section>

    </div>


    <!-- PREVIOUS RECORDINGS -->

    <section class="card saved-section">

        <h2>Saved Parent Voices</h2>

        <?php if (empty($recordings)): ?>

            <p class="status">No recordings saved yet.</p>

        <?php else: ?>

            <?php foreach ($recordings as $record): ?>

                <div class="recording-item">

                    <strong>
                        <?= htmlspecialchars($record["voice_type"]) ?>
                    </strong>

                    <small>
                        <?= htmlspecialchars($record["created_at"]) ?>
                    </small>

                    <audio controls preload="none">
                        <source
                            src="<?= htmlspecialchars($record["file_path"]) ?>"
                        >
                        Your browser does not support audio playback.
                    </audio>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>


    <p style="margin-top:25px;">
        <a href="parentdashboard.php" style="color:#777;">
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

        <button
            type="button"
            onclick="closeSuccessModal()"
        >
            Done
        </button>

    </div>

</div>


<script>

// ==========================================
// 4. RECORDING VARIABLES
// ==========================================

let mediaRecorder = null;
let audioChunks = [];
let audioBlob = null;
let audioUrl = null;
let selectedVoiceType = "Non-verbal";

let seconds = 0;
let timerInterval = null;


// ==========================================
// 5. ELEMENTS
// ==========================================

const micButton = document.getElementById("micButton");
const startButton = document.getElementById("startButton");
const stopButton = document.getElementById("stopButton");
const saveButton = document.getElementById("saveButton");

const timerDisplay = document.getElementById("timer");
const statusDisplay = document.getElementById("status");

const previewAudio = document.getElementById("previewAudio");
const successModal = document.getElementById("successModal");


// ==========================================
// 6. SELECT VOICE TYPE
// ==========================================

document.querySelectorAll(".voice-option").forEach(button => {

    button.addEventListener("click", function() {

        if (mediaRecorder && mediaRecorder.state === "recording") {
            alert("Please stop recording before changing voice type.");
            return;
        }

        document.querySelectorAll(".voice-option").forEach(item => {
            item.classList.remove("active");
        });

        this.classList.add("active");

        selectedVoiceType = this.dataset.type;

        statusDisplay.textContent =
            "Selected: " + selectedVoiceType;

    });

});


// ==========================================
// 7. START RECORDING
// ==========================================

startButton.addEventListener("click", async function() {

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        alert("Your browser does not support microphone recording.");
        return;
    }

    try {

        const stream = await navigator.mediaDevices.getUserMedia({
            audio: true
        });

        let mimeType = "";

        if (MediaRecorder.isTypeSupported("audio/webm;codecs=opus")) {
            mimeType = "audio/webm;codecs=opus";
        } else if (MediaRecorder.isTypeSupported("audio/mp4")) {
            mimeType = "audio/mp4";
        } else if (MediaRecorder.isTypeSupported("audio/ogg")) {
            mimeType = "audio/ogg";
        }

        mediaRecorder = mimeType
            ? new MediaRecorder(stream, { mimeType })
            : new MediaRecorder(stream);

        audioChunks = [];
        audioBlob = null;

        mediaRecorder.ondataavailable = function(event) {

            if (event.data.size > 0) {
                audioChunks.push(event.data);
            }

        };

        mediaRecorder.onstop = function() {

            const actualType = mediaRecorder.mimeType || "audio/webm";

            audioBlob = new Blob(audioChunks, {
                type: actualType
            });

            if (audioUrl) {
                URL.revokeObjectURL(audioUrl);
            }

            audioUrl = URL.createObjectURL(audioBlob);

            previewAudio.src = audioUrl;
            previewAudio.hidden = false;

            saveButton.disabled = false;
            saveButton.classList.add("ready");

            statusDisplay.textContent =
                "Recording completed. You can preview before saving.";

            stream.getTracks().forEach(track => track.stop());

        };

        mediaRecorder.start();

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

        previewAudio.hidden = true;

        statusDisplay.textContent = "Recording in progress...";

    } catch (error) {

        alert("Unable to access microphone. Please allow microphone permission.");

        console.error(error);

    }

});


// ==========================================
// 8. STOP RECORDING
// ==========================================

stopButton.addEventListener("click", function() {

    if (mediaRecorder && mediaRecorder.state === "recording") {

        mediaRecorder.stop();

        clearInterval(timerInterval);

        micButton.classList.remove("recording");

        startButton.disabled = false;
        stopButton.disabled = true;

    }

});


// ==========================================
// 9. SAVE RECORDING TO SERVER
// ==========================================

saveButton.addEventListener("click", async function() {

    if (!audioBlob) {
        alert("Please record your voice first.");
        return;
    }

    saveButton.disabled = true;
    saveButton.textContent = "SAVING...";

    const formData = new FormData();

    const extension = audioBlob.type.includes("mp4")
        ? "mp4"
        : audioBlob.type.includes("ogg")
            ? "ogg"
            : "webm";

    formData.append(
        "audio",
        audioBlob,
        "parent-voice." + extension
    );

    formData.append("voice_type", selectedVoiceType);
    formData.append("action", "upload");

    formData.append(
        "csrf_token",
        <?= json_encode($csrfToken) ?>
    );

    try {

        const response = await fetch("record-voice.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (result.success) {

            successModal.style.display = "flex";

        } else {

            alert(result.message);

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
// 10. SUCCESS POPUP
// ==========================================

function closeSuccessModal() {

    successModal.style.display = "none";

    window.location.reload();

}

</script>

</body>
</html>