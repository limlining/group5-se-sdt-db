
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>My Communication Board | AESS</title>

    <style>

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #ffe9e9 0 68%, #d9d7cb 68% 100%);
            color: #555;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            min-height: 100vh;
            padding: 12px 22px;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            z-index: 2;
        }

        .menu-btn {
            width: 58px;
            height: 58px;
            border: 3px solid #aaa;
            border-radius: 50%;
            background: #fff;
            color: #888;
            font-size: 28px;
            cursor: pointer;
            box-shadow: 0 2px 3px #bbb;
        }

        .clock {
            width: 92px;
            height: 92px;
            border: 6px solid #d9cbd8;
            border-radius: 50%;
            background: #f8edf5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #888;
            font-size: 16px;
        }

        .decor-window {
            position: absolute;
            left: -18px;
            top: 115px;
            width: 100px;
            height: 150px;
            background: #dceef0;
            border: 8px solid #c5c8b7;
            border-radius: 10px;
            overflow: hidden;
        }

        .decor-window::after {
            content: "";
            position: absolute;
            bottom: -24px;
            left: -10px;
            width: 120px;
            height: 78px;
            background: #c5dfae;
            border-radius: 50% 50% 0 0;
        }

        .hero-screen {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding-top: 8px;
        }

        .apple-stage {
            flex: 1;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .apple {
            position: relative;
            width: min(34vw, 225px);
            height: min(31vw, 205px);
            min-width: 145px;
            min-height: 135px;
            background: #df7d80;
            border-radius: 48% 48% 46% 46%;
            box-shadow: 0 17px 0 #c9c9bd;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .apple::before {
            content: "";
            position: absolute;
            width: 9px;
            height: 35px;
            background: #786b50;
            top: -29px;
            left: 52%;
            transform: rotate(12deg);
            border-radius: 5px;
        }

        .apple::after {
            content: "";
            position: absolute;
            width: 48px;
            height: 25px;
            background: #81906b;
            top: -35px;
            left: 28%;
            border-radius: 100% 0 100% 0;
            transform: rotate(15deg);
        }

        .apple-face {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
            margin-top: 10px;
        }

        .apple-eyes { display: flex; gap: 48px; }

        .apple-eye {
            width: 17px;
            height: 23px;
            border-radius: 50%;
            background: #343b3b;
            position: relative;
        }

        .apple-eye::after {
            content: "";
            position: absolute;
            top: 4px;
            left: 4px;
            width: 5px;
            height: 7px;
            background: white;
            border-radius: 50%;
        }

        .apple-smile {
            width: 48px;
            height: 20px;
            border-bottom: 4px solid #493d3d;
            border-radius: 0 0 50% 50%;
        }

        .category-actions {
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 12px 0 15px;
        }

        .category-btn {
            flex: 1;
            max-width: 330px;
            min-height: 76px;
            border: 4px solid #999;
            outline: 3px solid white;
            outline-offset: -8px;
            border-radius: 45px;
            background: #fff;
            color: #777;
            font-size: clamp(19px, 3vw, 27px);
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 3px 0 #bbb;
        }

        .category-btn:active, .item:active { transform: scale(.96); }

        .communication-screen {
            width: 100%;
            max-width: 1100px;
            margin: 12px auto;
            position: relative;
            z-index: 1;
        }


/* BLUE THEME - I WANT */
.communication-screen.want-theme .comm-header h1 {
    color: #3986d8;
}

.communication-screen.want-theme .item {
    background: #e5f1ff;
    border: 3px solid #8bbcf0;
}

.communication-screen.want-theme .item:hover {
    background: #cfe5ff;
}

/* PURPLE THEME - I FEEL */
.communication-screen.feel-theme .comm-header h1 {
    color: #9b70d6;
}

.communication-screen.feel-theme .item {
    background: #f1e7ff;
    border: 3px solid #c3a2ed;
}

.communication-screen.feel-theme .item:hover {
    background: #e5d3ff;
}


        .comm-header {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 16px;
        }

        .back-btn {
            padding: 11px 21px;
            border: 3px solid #aaa;
            border-radius: 25px;
            background: white;
            color: #555;
            font-size: 16px;
            cursor: pointer;
        }

        .comm-header h1 { color: #d8797e; margin: 0; }
        .comm-header p { margin: 5px 0 0; color: #888; }

        .favourite {
            background: #fff5e9;
            border-radius: 15px;
            padding: 10px;
            text-align: center;
            margin-bottom: 15px;
        }

        .items {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .item {
            min-height: 120px;
            background: white;
            border: 3px solid #eee0df;
            border-radius: 20px;
            padding: 10px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 8px;
            transition: .2s;
        }

        .item:hover { border-color: #e8a36e; background: #fffaf4; }
        .item-icon { font-size: 48px; }
        .item-label { font-size: 16px; font-weight: bold; text-align: center; }
        .non-verbal .item-label { display: none; }
        .hidden { display: none !important; }

        .status { text-align: center; margin-top: 14px; color: #888; min-height: 22px; }

        .calm-area {
            display: none;
            text-align: center;
            margin-top: 12px;
            padding: 12px;
            background: #eaf5ed;
            border-radius: 20px;
        }

        .calm-area.show { display: block; }

        .breathing-circle {
            width: 75px;
            height: 75px;
            margin: 12px auto;
            border-radius: 50%;
            background: #8dc9a2;
        }

        .breathing-circle.active { animation: breathe 4s ease-in-out infinite alternate; }

        @keyframes breathe {
            from { transform: scale(.7); opacity: .65; }
            to { transform: scale(1.3); opacity: 1; }
        }

        @media (max-width: 650px) {
            .container { padding: 10px; }
            .clock { width: 65px; height: 65px; }
            .decor-window { width: 65px; height: 100px; top: 100px; }
            .category-actions { gap: 10px; }
            .category-btn { min-height: 60px; font-size: 17px; }
            .items { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (orientation: landscape) and (max-height: 500px) {
            .container { padding: 7px 16px; }
            .menu-btn { width: 43px; height: 43px; font-size: 21px; }
            .clock { width: 58px; height: 58px; font-size: 13px; }
            .apple { width: 150px; height: 135px; min-width: 150px; min-height: 135px; }
            .category-btn { min-height: 53px; }
            .decor-window { top: 75px; height: 95px; }
            .items { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
            .item { min-height: 90px; }
            .item-icon { font-size: 36px; }
        }

    </style>
</head>

<body>


<div class="container" id="board">

    <!-- HOME SCREEN -->
    <section class="hero-screen" id="heroScreen">

        <div class="topbar">
            <button class="menu-btn" type="button" onclick="goBack()">
                ☰
            </button>

            <div class="clock" id="clock"></div>
        </div>

        <div class="apple-stage">
            <div class="apple">
                <div class="apple-face">😊</div>
            </div>
        </div>

        <div class="category-actions">
            <button
                class="category-btn want-btn"
                type="button"
                data-category="I want">
                I WANT
            </button>

            <button
                class="category-btn feel-btn"
                type="button"
                data-category="I feel">
                I FEEL
            </button>
        </div>

    </section>


    <!-- COMMUNICATION SCREEN -->
    <section class="communication-screen hidden" id="communicationScreen">

        <div class="topbar">
            <button class="menu-btn" type="button" onclick="goHome()">
                ←
            </button>

            <div class="clock" id="communicationClock"></div>
        </div>

        <header class="comm-header">
            <h1 id="categoryTitle">I WANT...</h1>
            <p id="categorySubtitle">Choose an activity</p>
        </header>

        <div class="favourite">
            ⭐ My favourite: {{ ucfirst($child->favouriteItem) }}
        </div>

        <div class="items {{ $child->communicationLevel === 'non-verbal' ? 'non-verbal' : '' }}"
             id="items">

            @php
                $icons = [
                    'play.png' => '🎮',
                    'draw.png' => '🎨',
                    'read.png' => '📖',
                    'happy.png' => '😊',
                    'sad.png' => '😢',
                    'angry.png' => '😠',
                ];
            @endphp

            @foreach ($items as $item)

                @php
                    $clip = $voiceClips->get($item->itemID);
                @endphp

                <button
                    type="button"
                    class="item {{ $item->category === 'I feel' ? 'hidden' : '' }}"
                    data-category="{{ $item->category }}"
                    data-id="{{ $item->itemID }}"
                    data-label="{{ $item->labelText }}"
                    data-audio="{{ $clip ? asset($clip->audioPath) : '' }}"
                    data-negative="{{ $item->isNegativeEmotion }}"
                    aria-label="{{ $item->labelText }}"
                >

                    <span class="item-icon">
                        {{ $icons[$item->iconName] ?? '⭐' }}
                    </span>

                    <span class="item-label">
                        {{ $item->labelText }}
                    </span>

                </button>

            @endforeach

        </div>

        <div class="status" id="status">
            Select an icon to communicate.
        </div>

        <div class="calm-area" id="calmArea">
            <h2 id="calmTitle">Take a little break 🌿</h2>
            <p id="calmMessage">Let's relax together.</p>

            <div class="breathing-circle" id="breathingCircle"></div>

            <p id="countdown"></p>
        </div>

    </section>

</div>

<script>

    const categoryButtons = document.querySelectorAll('.category-btn');
    const items = document.querySelectorAll('.item');

    const statusDisplay = document.getElementById('status');
    const calmArea = document.getElementById('calmArea');
    const calmTitle = document.getElementById('calmTitle');
    const calmMessage = document.getElementById('calmMessage');
    const breathingCircle = document.getElementById('breathingCircle');
    const countdownDisplay = document.getElementById('countdown');

    let currentAudio = null;
    let speech = null;
    let activityTimer = null;
    let busy = false;

    const heroScreen = document.getElementById('heroScreen');
    const communicationScreen = document.getElementById('communicationScreen');
    const categoryTitle = document.getElementById('categoryTitle');
    const categorySubtitle = document.getElementById('categorySubtitle');

    
categoryButtons.forEach(button => {
    button.addEventListener('click', function () {
        if (busy) return;

        const selectedCategory = this.dataset.category;

        communicationScreen.classList.remove('want-theme', 'feel-theme');

        if (selectedCategory === 'I want') {
            communicationScreen.classList.add('want-theme');
        } else {
            communicationScreen.classList.add('feel-theme');
        }

        heroScreen.classList.add('hidden');
        communicationScreen.classList.remove('hidden');

        if (selectedCategory === 'I want') {
            categoryTitle.textContent = 'I WANT...';
            categorySubtitle.textContent = 'Choose an activity';
        } else {
            categoryTitle.textContent = 'I FEEL...';
            categorySubtitle.textContent = 'Choose an emotion';
        }

        items.forEach(item => {
            item.classList.toggle(
                'hidden',
                item.dataset.category !== selectedCategory
            );
        });

        statusDisplay.textContent = 'Select an icon to communicate.';
        calmArea.classList.remove('show');
    });
});


    items.forEach(item => {
        item.addEventListener('click', async function () {
            if (busy) return;

            busy = true;

            const itemID = this.dataset.id;
            const label = this.dataset.label;
            const audioPath = this.dataset.audio;
            const isNegative = this.dataset.negative === '1';

            statusDisplay.textContent = 'Communicating...';

            try {
                await fetch("{{ route('child.communication.log') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        itemID: itemID
                    })
                });
            } catch (error) {
                console.error('Unable to save communication history:', error);
            }

            if (audioPath) {
                currentAudio = new Audio(audioPath);

                currentAudio.addEventListener('ended', () => {
                    afterPlayback(isNegative);
                }, { once: true });

                currentAudio.addEventListener('error', () => {
                    speakLabel(label, isNegative);
                }, { once: true });

                currentAudio.play().catch(() => {
                    speakLabel(label, isNegative);
                });

            } else {
                speakLabel(label, isNegative);
            }
        });
    });

    function speakLabel(label, isNegative) {
        if (!('speechSynthesis' in window)) {
            afterPlayback(isNegative);
            return;
        }

        window.speechSynthesis.cancel();

        speech = new SpeechSynthesisUtterance(label);
        speech.lang = 'en-US';
        speech.rate = 0.85;

        speech.onend = () => afterPlayback(isNegative);
        speech.onerror = () => afterPlayback(isNegative);

        window.speechSynthesis.speak(speech);
    }

    function afterPlayback(isNegative) {
        calmArea.classList.add('show');

        let seconds = 3;

        calmTitle.textContent = 'Take a little break 🌿';
        calmMessage.textContent = 'Relax and get ready for your next message.';
        countdownDisplay.textContent = seconds;

        activityTimer = setInterval(() => {
            seconds--;

            countdownDisplay.textContent = seconds;

            if (seconds <= 0) {
                clearInterval(activityTimer);

                if (isNegative) {
                    startBreathing();
                } else {
                    finishActivity();
                }
            }
        }, 1000);
    }

    function startBreathing() {
        calmTitle.textContent = 'Let us calm down together 💚';
        calmMessage.textContent = 'Breathe in... and breathe out slowly.';

        breathingCircle.classList.add('active');

        let seconds = 12;
        countdownDisplay.textContent = seconds;

        activityTimer = setInterval(() => {
            seconds--;
            countdownDisplay.textContent = seconds;

            if (seconds <= 0) {
                clearInterval(activityTimer);
                breathingCircle.classList.remove('active');
                finishActivity();
            }
        }, 1000);
    }

    function finishActivity() {
        calmTitle.textContent = 'Well done! ⭐';
        calmMessage.textContent = 'You can choose another icon now.';
        countdownDisplay.textContent = '';

        busy = false;
    }

    
function goHome() {
    if (busy) return;

    if (currentAudio) {
        currentAudio.pause();
        currentAudio.currentTime = 0;
    }

    window.speechSynthesis?.cancel();
    clearInterval(activityTimer);
    breathingCircle.classList.remove('active');
    calmArea.classList.remove('show');

    busy = false;

    communicationScreen.classList.add('hidden');
    communicationScreen.classList.remove('want-theme', 'feel-theme');

    heroScreen.classList.remove('hidden');
}


    
function updateClock() {
    const now = new Date();

    const time = now.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
    });

    document.getElementById('clock').textContent = time;
    document.getElementById('communicationClock').textContent = time;
}


    updateClock();
    setInterval(updateClock, 1000);

    function goBack() {
        if (currentAudio) {
            currentAudio.pause();
            currentAudio.currentTime = 0;
        }

        window.speechSynthesis?.cancel();

        clearInterval(activityTimer);

        window.location.href = '/parent/dashboard';
    }
</script>

</body>
</html>
