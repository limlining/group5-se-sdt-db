
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>My Communication Board | AESS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff8f0;
            color: #414141;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 30px 20px;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        header h1 {
            color: #e58b55;
            font-size: 30px;
        }

        header p {
            color: #888;
        }

        .favourite {
            background: #fff0d9;
            border-radius: 16px;
            padding: 15px;
            text-align: center;
            margin-bottom: 25px;
        }

        .categories {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .category-btn {
            padding: 20px;
            border: 3px solid transparent;
            border-radius: 18px;
            background: white;
            font-size: 21px;
            font-weight: bold;
            cursor: pointer;
        }

        .category-btn.active {
            border-color: #e8a36e;
            background: #fff0df;
        }

        .items {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .item {
            min-height: 180px;
            background: white;
            border: 2px solid #eee5dc;
            border-radius: 20px;
            padding: 20px 10px;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 12px;
        }

        .item:hover {
            transform: translateY(-4px);
            border-color: #e8a36e;
            background: #fffaf4;
        }

        .item:active {
            transform: scale(0.96);
        }

        .item-icon {
            font-size: 65px;
        }

        .item-label {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        .non-verbal .item-label {
            display: none;
        }

        .hidden {
            display: none !important;
        }

        .status {
            text-align: center;
            margin-top: 25px;
            color: #999;
            min-height: 25px;
        }

        .calm-area {
            display: none;
            text-align: center;
            margin-top: 30px;
            padding: 25px;
            background: #eaf5ed;
            border-radius: 20px;
        }

        .calm-area.show {
            display: block;
        }

        .breathing-circle {
            width: 100px;
            height: 100px;
            margin: 20px auto;
            border-radius: 50%;
            background: #8dc9a2;
        }

        .breathing-circle.active {
            animation: breathe 4s ease-in-out infinite alternate;
        }

        @keyframes breathe {
            from {
                transform: scale(0.7);
                opacity: 0.65;
            }

            to {
                transform: scale(1.3);
                opacity: 1;
            }
        }

        .back-btn {
            display: block;
            margin: 35px auto 0;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            background: #eee5dc;
            color: #555;
            font-size: 15px;
            cursor: pointer;
        }

        @media (max-width: 600px) {
            .items {
                grid-template-columns: repeat(2, 1fr);
            }

            .item {
                min-height: 150px;
            }

            .item-icon {
                font-size: 50px;
            }
        }
    </style>
</head>

<body>

<div class="container" id="board">

    <header>
        <h1>Hello, {{ $child->name }}! 👋</h1>
        <p>What would you like to tell us today?</p>
    </header>

    <div class="favourite">
        ⭐ My favourite: {{ ucfirst($child->favouriteItem) }}
    </div>

    <div class="categories">
        <button class="category-btn active" data-category="I want">
            🧸 I Want
        </button>

        <button class="category-btn" data-category="I feel">
            💗 I Feel
        </button>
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

    <button class="back-btn" type="button" onclick="goBack()">
        ← Back to Main Board
    </button>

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

    categoryButtons.forEach(button => {
        button.addEventListener('click', function () {
            if (busy) return;

            categoryButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            const selectedCategory = this.dataset.category;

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
