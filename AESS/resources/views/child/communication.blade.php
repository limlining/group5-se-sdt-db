<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Child Mode — Communication Board | AESS</title>
    <link rel="stylesheet" href="{{ asset('assets/aess.css') }}">
    <style>
        body { background: #f1eeea; min-height: 100vh; overflow-x: hidden; }
        .cm-wrapper { max-width: 1240px; margin: 28px auto; padding: 0 28px 40px; }
        .cm-scene { display: none; }
        .cm-scene.active { display: block; }

        /* ==============================================================
           COZY ROOM STAGE (Figma p110 / p149 / p150 / p183)
           ============================================================== */
        .room-stage {
            position: relative;
            border-radius: 26px;
            overflow: hidden;
            height: 620px;
            background: linear-gradient(to bottom, #ffecec 0%, #ffecec 60%, #d5cfc4 60%, #d5cfc4 100%);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            padding-bottom: 38px;
        }
        .room-window {
            position: absolute; top: 128px; left: 88px; width: 215px; height: 205px;
            background: #deeff3; border: 11px solid #c5bdb3; border-radius: 14px; overflow: hidden;
        }
        .room-window::after {
            content: ""; position: absolute; bottom: -36px; left: -20px; width: 250px; height: 110px;
            background: #c1dfa7; border-radius: 50%;
        }
        .room-clock {
            position: absolute; top: 90px; right: 92px; width: 126px; height: 126px;
            border-radius: 50%; background: #e9dde5; border: 10px solid #c4aebc;
            display: flex; align-items: center; justify-content: center;
        }
        .room-clock::before {
            content: ""; position: absolute; width: 34px; height: 2.5px; background: #9f959c;
            transform: rotate(-32deg) translateX(14px); border-radius: 2px;
        }
        .room-clock::after {
            content: ""; position: absolute; width: 26px; height: 2.5px; background: #9f959c;
            transform: rotate(195deg) translateX(10px); border-radius: 2px;
        }
        .room-menu-col {
            position: absolute; top: 24px; left: 24px; display: flex; flex-direction: column; gap: 14px; z-index: 10;
        }
        .room-circle-btn {
            width: 56px; height: 56px; border-radius: 50%; background: #f5f2ee; border: 2.5px solid #8a8580;
            color: #6e6a66; font-size: 24px; cursor: pointer; display: inline-flex; align-items: center;
            justify-content: center; text-decoration: none; transition: transform 0.14s, background 0.14s;
        }
        .room-circle-btn:hover { background: #fff; transform: scale(1.05); }
        .room-submenu { display: none; flex-direction: column; gap: 14px; }
        .room-submenu.open { display: flex; }

        .avatar-stage { position: relative; z-index: 2; display: flex; flex-direction: column; align-items: center; margin-bottom: 24px; }
        .avatar-rug { width: 265px; height: 64px; border-radius: 50%; background: #9aa7a4; box-shadow: inset 0 0 0 12px #b6c2bf; margin-top: -34px; z-index: 1; }
        .avatar-svg-box { position: relative; z-index: 2; width: 220px; height: 220px; display: flex; align-items: center; justify-content: center; animation: gentleBob 3.2s ease-in-out infinite; }
        @keyframes gentleBob { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }

        .room-pills { position: relative; z-index: 3; display: flex; gap: 24px; flex-wrap: wrap; justify-content: center; }
        .room-pill-btn {
            min-width: 220px; height: 68px; border-radius: 999px; background: #f5f2ee; border: 3px solid #7d7975;
            color: #7c7773; font-size: 22px; font-weight: 900; letter-spacing: 0.4px; cursor: pointer;
            transition: transform 0.15s, background 0.15s, border-color 0.15s; font-family: inherit;
        }
        .room-pill-btn:hover { background: #fff; border-color: #5b4ef5; color: #5b4ef5; transform: translateY(-2px); }

        /* ==============================================================
           3 COMMUNICATION LEVEL LAYOUTS (Match Figma p148 / p154 / p166)
           ============================================================== */
        .board-back {
            width: 44px; height: 44px; border-radius: 50%; background: #fff9f5; border: 1px solid #e6ddd6;
            color: #7c7772; font-size: 22px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .board-title { font-size: 38px; font-weight: 900; color: #7f7d7b; margin: 0; }
        .board-sub { font-size: 18px; font-weight: 700; color: #a9a6a2; margin: 4px 0 0; }

        .level-pill-tag {
            display: inline-block;
            background: #eeecfe;
            color: #5b4ef5;
            font-size: 12px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 999px;
        }

        /* Layout A: Single Words -> Left column + Right 3x2 grid (Figma p148 & p164) */
        .board-layout-single {
            display: grid;
            grid-template-columns: 270px 1fr;
            gap: 36px;
            align-items: center;
            min-height: 580px;
        }
        .board-layout-single .board-head {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .board-layout-single .board-bottom-cta {
            display: none;
        }
        .board-layout-single .aac-card {
            min-height: 235px;
        }

        /* Layout B: Non-verbal -> Top header + Center 3x2 emoji-only cards + Bottom speaker-only pill (Figma p154 & p155) */
        .board-layout-nonverbal,
        .board-layout-phrases {
            display: flex;
            flex-direction: column;
            gap: 26px;
            max-width: 980px;
            margin: 0 auto;
            padding-top: 12px;
        }
        .board-layout-nonverbal .board-head,
        .board-layout-phrases .board-head {
            display: flex;
            align-items: center;
            gap: 22px;
        }
        .board-layout-nonverbal .board-side-cta,
        .board-layout-phrases .board-side-cta {
            display: none;
        }
        .board-layout-nonverbal .board-bottom-cta,
        .board-layout-phrases .board-bottom-cta {
            display: flex;
            justify-content: center;
            margin-top: 8px;
        }
        .board-layout-nonverbal .aac-card {
            min-height: 185px;
        }
        .board-layout-nonverbal .aac-emoji {
            font-size: 68px;
        }
        .board-layout-nonverbal .aac-label {
            display: none;
        }
        .board-layout-nonverbal .read-aloud-btn {
            min-width: 280px;
            height: 64px;
            font-size: 28px;
        }

        /* Layout C: Short Phrases -> Top header + Wide 3x2 phrase cards + Bottom READ ALOUD pill (Figma p166 & p167) */
        .board-layout-phrases .aac-card {
            min-height: 180px;
            padding: 18px 14px;
        }
        .board-layout-phrases .aac-label {
            font-size: 19px;
        }
        .board-layout-phrases .read-aloud-btn {
            min-width: 240px;
        }

        .read-aloud-btn {
            height: 60px; border-radius: 999px; border: none; background: #d8d9db; color: #767574;
            font-size: 16px; font-weight: 900; display: inline-flex; align-items: center; justify-content: center;
            gap: 10px; cursor: pointer; padding: 0 28px; transition: all 0.16s; font-family: inherit;
        }
        .read-aloud-btn.ready { background: #5b4ef5; color: #fff; box-shadow: 0 6px 18px rgba(91, 78, 245, 0.25); }

        .aac-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .aac-card {
            position: relative; border-radius: 20px; border: 3px solid #fff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06); display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 14px; cursor: pointer;
            transition: transform 0.15s, border-color 0.15s, box-shadow 0.15s; font-family: inherit;
        }
        .aac-card.feel-card { background: #d3b8f3; color: #21164a; }
        .aac-card.want-card { background: #c8e4ff; color: #122c52; }
        .aac-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1); }
        .aac-card.selected { border-color: #5b4ef5; box-shadow: 0 0 0 4px rgba(91, 78, 245, 0.24); transform: scale(1.02); }

        /* Clickable Parent Voice Recorder icon on top of each emoji card */
        .aac-mic-btn {
            position: absolute; top: 12px; right: 12px;
            width: 38px; height: 38px; border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.85);
            background: rgba(255, 255, 255, 0.72);
            font-size: 17px; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center;
            transition: transform 0.14s, background 0.14s, box-shadow 0.14s;
            z-index: 4;
        }
        .aac-mic-btn:hover {
            transform: scale(1.12);
            background: #ffffff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }
        .aac-mic-btn.has-voice {
            background: #ffedf1;
            border-color: #df7484;
            box-shadow: 0 0 0 3px rgba(223, 116, 132, 0.25);
        }
        .aac-mic-btn.has-voice::after {
            content: "✓";
            position: absolute;
            bottom: -4px;
            right: -4px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #22b53b;
            color: #fff;
            font-size: 10px;
            font-weight: 900;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .aac-emoji { font-size: 56px; line-height: 1; }
        .aac-label { font-size: 20px; font-weight: 800; }

        /* ==============================================================
           GET READY COUNTDOWN (Silent Child Read Stage)
           ============================================================== */
        .ready-stage {
            position: relative; border-radius: 26px; background: #fff0f5; border: 2px solid #ffd5e3;
            height: 620px; overflow: hidden; display: flex; flex-direction: column;
            align-items: center; justify-content: center; text-align: center;
        }
        .pink-dot { position: absolute; border-radius: 50%; background: #fbcfe0; pointer-events: none; }
        .ready-title { position: relative; z-index: 2; font-size: 34px; font-weight: 900; color: #f486a8; margin: 0 0 10px; }
        .ready-sub { position: relative; z-index: 2; font-size: 20px; font-weight: 800; color: #7d193d; margin: 0 0 28px; }
        .countdown-circle {
            position: relative; z-index: 2; width: 270px; height: 270px; border-radius: 50%;
            background: radial-gradient(circle, #ffe2eb 45%, #fbc6d7 100%);
            display: flex; align-items: center; justify-content: center; font-size: 72px; font-weight: 800; margin-bottom: 30px;
        }

        /* ==============================================================
           MODALS (Settings Modal + Card Parent Voice Recorder Modal)
           ============================================================== */
        .cm-modal-backdrop { display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.45); align-items: center; justify-content: center; z-index: 120; padding: 20px; }
        .cm-modal-backdrop.open { display: flex; }

        .cm-settings-modal { width: 480px; max-width: 100%; background: #d0d1d4; border: 8px solid #fff9f5; border-radius: 32px; overflow: hidden; box-shadow: 0 18px 42px rgba(0, 0, 0, 0.25); }
        .cm-settings-head { background: #fff9f5; padding: 20px 24px; display: flex; align-items: center; gap: 18px; }
        .cm-settings-head h2 { font-size: 24px; font-weight: 900; color: #7e7d7b; margin: 0; }
        .cm-settings-body { padding: 24px 28px 30px; display: flex; flex-direction: column; gap: 18px; }
        .cm-change-avatar-btn { width: 100%; height: 50px; border: none; border-radius: 14px; background: #fff9f5; color: #7c7b79; font-size: 17px; font-weight: 900; cursor: pointer; font-family: inherit; }
        .cm-avatar-picker { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .cm-av-opt { background: #fff9f5; border: 2.5px solid transparent; border-radius: 12px; padding: 10px 6px; text-align: center; cursor: pointer; font-size: 26px; }
        .cm-av-opt.active { border-color: #5b4ef5; background: #eeecfe; }
        .cm-slider-row { display: flex; align-items: center; gap: 14px; }
        .cm-slider-ico { width: 48px; height: 48px; border-radius: 50%; background: #fff9f5; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .cm-slider-pill { flex: 1; height: 48px; border-radius: 14px; background: #fff9f5; display: flex; align-items: center; padding: 0 18px; }
        .cm-slider-pill input[type="range"] { width: 100%; accent-color: #7d7975; }

        /* Per-Card Parent Voice Recorder Modal (matches Figma p152) */
        .rec-modal {
            width: 470px; max-width: 100%; background: #f5f2ee; border: 8px solid #fff;
            border-radius: 30px; padding: 28px 28px 32px; text-align: center;
            box-shadow: 0 20px 46px rgba(0, 0, 0, 0.28);
        }
        .rec-mic-outer {
            width: 140px; height: 140px; border-radius: 50%; background: #f9d5dc;
            margin: 14px auto 16px; display: flex; align-items: center; justify-content: center;
            border: none; cursor: pointer;
        }
        .rec-mic-mid {
            width: 112px; height: 112px; border-radius: 50%; border: 6px solid #dc6d7e;
            display: flex; align-items: center; justify-content: center;
        }
        .rec-mic-inner {
            width: 76px; height: 76px; border-radius: 50%; background: #fff8f4;
            display: flex; align-items: center; justify-content: center; font-size: 32px;
        }
        .rec-mic-outer.recording {
            animation: recPulse 1s infinite;
        }
        @keyframes recPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(220, 109, 126, 0.45); }
            50% { box-shadow: 0 0 0 16px rgba(220, 109, 126, 0.05); }
        }
        .rec-controls { display: flex; justify-content: center; gap: 10px; margin: 14px 0; flex-wrap: wrap; }
        .rec-btn-start { background: #df7484; color: #fff; border: none; border-radius: 999px; padding: 10px 20px; font-weight: 700; cursor: pointer; font-family: inherit; }
        .rec-btn-stop { background: #e8dede; color: #8c5a63; border: none; border-radius: 999px; padding: 10px 20px; font-weight: 700; cursor: pointer; font-family: inherit; }
        .rec-btn-save { width: 100%; height: 48px; border: none; border-radius: 14px; background: #d5d6d8; color: #777; font-size: 16px; font-weight: 800; cursor: not-allowed; margin-top: 12px; font-family: inherit; }
        .rec-btn-save.ready { background: #df7484; color: #fff; cursor: pointer; }

        .breathe-btn { background: #ffd1e0; color: #e86b94; border: none; border-radius: 999px; padding: 14px 36px; font-size: 18px; font-weight: 900; cursor: pointer; margin-top: 14px; font-family: inherit; }
        .breathe-circle { width: 150px; height: 150px; border-radius: 50%; background: radial-gradient(circle, #b4f0c8, #6dc98e); margin: 24px auto; animation: calmBreathe 4s ease-in-out infinite alternate; }
        @keyframes calmBreathe { from { transform: scale(0.75); opacity: 0.7; } to { transform: scale(1.25); opacity: 1; } }

        @media (max-width: 900px) {
            .board-layout-single { grid-template-columns: 1fr; }
            .aac-grid { grid-template-columns: repeat(2, 1fr); }
            .room-window, .room-clock { display: none; }
        }
    </style>
</head>
<body>

    <header class="aess-topbar">
        <a href="{{ route('parent.home') }}" class="aess-brand">
            AUTISM EARLY SCREENING<br>
            SUPPORT SYSTEM
        </a>

        <div class="aess-topbar-right">
            <span class="level-pill-tag">{{ $commLevel }}</span>
            <span class="aess-mode-label">Child mode ({{ $childName }})</span>
            <a href="{{ route('parent.home') }}" class="aess-switch-link">Switch mode</a>
            <a href="{{ route('parent.notifications') }}" title="Reminder &amp; Alerts" aria-label="Reminder and Alerts" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; color:#333; text-decoration:none; font-size:17px;">🔔</a>
        </div>
    </header>

    @php
        $layoutClass = $commLevel === 'Non-verbal'
            ? 'board-layout-nonverbal'
            : ($commLevel === 'Short Phrases' ? 'board-layout-phrases' : 'board-layout-single');
    @endphp

    <div class="cm-wrapper">

        <!-- SCENE 1: CHILD MODE HOME ROOM -->
        <section id="sceneHome" class="cm-scene active">
            <div class="room-stage">
                <div class="room-menu-col">
                    <button type="button" class="room-circle-btn" id="roomMenuBtn" aria-label="Menu">☰</button>
                    <div class="room-submenu" id="roomSubmenu">
                        <a href="{{ route('parent.child-profile.create') }}" class="room-circle-btn" title="Edit Child Profile">👤</a>
                        <button type="button" class="room-circle-btn" onclick="openSettings()" title="Settings">⚙</button>
                    </div>
                </div>

                <div class="room-window"></div>
                <div class="room-clock"></div>

                <div class="avatar-stage">
                    <div class="avatar-svg-box" id="homeAvatarContainer"></div>
                    <div class="avatar-rug"></div>
                </div>

                <div class="room-pills">
                    <button type="button" class="room-pill-btn" onclick="openBoard('feel')">I FEEL...</button>
                    <button type="button" class="room-pill-btn" onclick="openBoard('want')">I WANT...</button>
                </div>
            </div>
        </section>

        <!-- SCENE 2: I FEEL... BOARD (Adapts layout & labels to Child Profile communication_level) -->
        <section id="sceneFeel" class="cm-scene">
            <div class="{{ $layoutClass }}">
                <div class="board-head">
                    <button type="button" class="board-back" onclick="goHomeFromBoard()">‹</button>
                    <div>
                        <h1 class="board-title">I FEEL...</h1>
                        <p class="board-sub">Choose an emotion · Tap 🎙️ to record parent voice</p>
                    </div>
                    <div class="board-side-cta" style="margin-top:18px;">
                        <button type="button" class="read-aloud-btn" id="feelReadBtnSide" onclick="triggerReadAloud('feel')">
                            🔊 <span>READ ALOUD</span>
                        </button>
                    </div>
                </div>

                <div class="aac-grid" id="feelGrid"></div>

                <div class="board-bottom-cta">
                    <button type="button" class="read-aloud-btn" id="feelReadBtnBottom" onclick="triggerReadAloud('feel')">
                        🔊 @if($commLevel !== 'Non-verbal')<span>READ ALOUD</span>@endif
                    </button>
                </div>
            </div>
        </section>

        <!-- SCENE 3: I WANT... BOARD (Adapts layout & labels to Child Profile communication_level) -->
        <section id="sceneWant" class="cm-scene">
            <div class="{{ $layoutClass }}">
                <div class="board-head">
                    <button type="button" class="board-back" onclick="goHomeFromBoard()">‹</button>
                    <div>
                        <h1 class="board-title">I WANT...</h1>
                        <p class="board-sub">Choose an activity · Tap 🎙️ to record parent voice</p>
                    </div>
                    <div class="board-side-cta" style="margin-top:18px;">
                        <button type="button" class="read-aloud-btn" id="wantReadBtnSide" onclick="triggerReadAloud('want')">
                            🔊 <span>READ ALOUD</span>
                        </button>
                    </div>
                </div>

                <div class="aac-grid" id="wantGrid"></div>

                <div class="board-bottom-cta">
                    <button type="button" class="read-aloud-btn" id="wantReadBtnBottom" onclick="triggerReadAloud('want')">
                        🔊 @if($commLevel !== 'Non-verbal')<span>READ ALOUD</span>@endif
                    </button>
                </div>
            </div>
        </section>

        <!-- SCENE 4: GET READY COUNTDOWN (03 -> 02 -> 01, SILENT for child read practice) -->
        <section id="sceneReady" class="cm-scene">
            <div class="ready-stage">
                <span class="pink-dot" style="width:180px;height:180px;top:30px;left:-40px;"></span>
                <span class="pink-dot" style="width:76px;height:76px;top:70px;left:22%;"></span>
                <span class="pink-dot" style="width:54px;height:54px;bottom:180px;left:14%;"></span>
                <span class="pink-dot" style="width:170px;height:170px;top:50px;right:6%;"></span>
                <span class="pink-dot" style="width:60px;height:60px;bottom:140px;right:20%;"></span>
                <span class="pink-dot" style="width:160px;height:160px;bottom:-40px;right:-30px;"></span>

                <h2 class="ready-title">GET READY...</h2>
<<<<<<< Updated upstream
                <p class="ready-sub" id="readySubText">Wait 3 seconds, then say it out loud!</p>
=======
                <p class="ready-sub">Let's get started!</p>
>>>>>>> Stashed changes

                <div class="countdown-circle" id="countdownNum">03</div>

                <button type="button" class="read-aloud-btn" style="position:relative;z-index:2;background:#fdd6e2;color:#f486a8;" onclick="skipCountdown()">
<<<<<<< Updated upstream
                    I'M READY NOW
=======
                    READ ALOUD
>>>>>>> Stashed changes
                </button>
            </div>
        </section>

        <!-- SCENE 5: CHILD READ / REACTION ROOM (SILENT — NO sound plays here) -->
        <section id="sceneReaction" class="cm-scene">
            <div class="room-stage">
                <div class="room-menu-col">
                    <button type="button" class="room-circle-btn" onclick="goHomeFromBoard()" title="Back Home">☰</button>
                </div>

                <div class="room-window"></div>
                <div class="room-clock"></div>

                <div class="avatar-stage">
                    <div class="avatar-svg-box" id="reactionAvatarContainer"></div>
                    <div class="avatar-rug"></div>
                </div>

                <div style="position:relative; z-index:3; text-align:center;">
<<<<<<< Updated upstream
                    <div style="display:inline-flex; align-items:center; gap:6px; background:#fff3d6; color:#8f5b00; border:1px solid #f7dc94; border-radius:999px; padding:6px 16px; font-size:13px; font-weight:800; letter-spacing:0.4px; margin-bottom:10px;">
                        🗣️ YOUR TURN — SAY IT OUT LOUD!
                    </div>
=======
>>>>>>> Stashed changes
                    <h2 id="reactionText" style="font-size:34px; font-weight:900; color:#7c7773; margin:0;">I FEEL HAPPY!</h2>

                    <div id="breathePrompt" style="display:none;">
                        <button type="button" class="breathe-btn" onclick="openBreathing()">LET'S BREATHE</button>
                    </div>

<<<<<<< Updated upstream
                    <div style="margin-top:16px; display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button type="button" class="aess-btn aess-btn-white" onclick="replaySelectedVoice()">🔊 Hear Hint</button>
=======
                    <div style="margin-top:16px;">
>>>>>>> Stashed changes
                        <button type="button" class="aess-btn aess-btn-white" onclick="goHomeFromBoard()">Choose Another</button>
                    </div>
                </div>
            </div>
        </section>

<<<<<<< Updated upstream
        <!-- SCENE 6: CALM BREATHING EXERCISE (Matches SRS Figure 6.2.3.5: calm concentric circles + soft bubbles, 4s cycle) -->
        <section id="sceneBreathe" class="cm-scene">
            <div class="ready-stage" style="background:#f2f0ec; border-color:#dcebf5; overflow:hidden;">
                <span class="pink-dot" style="background:#d9effc; width:140px;height:140px;top:24px;left:30px; opacity:0.85;"></span>
                <span class="pink-dot" style="background:#cde8fa; width:74px;height:74px;top:90px;right:12%; opacity:0.8;"></span>
                <span class="pink-dot" style="background:#e1f3fd; width:96px;height:96px;bottom:50px;left:14%; opacity:0.85;"></span>
                <span class="pink-dot" style="background:#d3ecfb; width:120px;height:120px;bottom:28px;right:8%; opacity:0.8;"></span>

                <div class="breathe-circle" style="display:flex; align-items:center; justify-content:center; font-size:60px; box-shadow: 0 0 0 18px #b7e2fb, 0 0 0 36px #dff2fd; background:#f7fcff;">
                    🌬️
                </div>
                <h2 id="breatheEmotionTitle" style="font-size:28px; font-weight:900; color:#6d6965; margin:20px 0 8px; letter-spacing:0.5px;">CHILD IS FEELING ANGRY...</h2>
                <p style="font-size:20px; font-weight:800; color:#7c7874; margin:0 0 6px;">CALM DOWN</p>
                <p id="breatheGuide" style="font-size:22px; color:#2b7ab8; font-weight:900; margin:0 0 12px;">BREATHE IN...</p>
                <p id="breatheTimer" style="font-size:18px; font-weight:800; color:#7b9eb8; margin:0 0 18px;">12s</p>
=======
        <!-- SCENE 6: CALM BREATHING EXERCISE -->
        <section id="sceneBreathe" class="cm-scene">
            <div class="ready-stage" style="background:#edf9f0; border-color:#c6eed1;">
                <h2 style="font-size:32px; font-weight:900; color:#2b7a4b; margin:0 0 8px;">LET'S BREATHE TOGETHER 🌿</h2>
                <p id="breatheGuide" style="font-size:18px; color:#3d6b50; font-weight:700; margin:0;">Breathe in slowly... and breathe out...</p>
                <div class="breathe-circle"></div>
                <p id="breatheTimer" style="font-size:24px; font-weight:800; color:#2b7a4b; margin:0 0 18px;">12s</p>
>>>>>>> Stashed changes
                <button type="button" class="aess-btn aess-btn-white" onclick="stopBreathing()">I feel better now</button>
            </div>
        </section>

    </div>

    <!-- SETTINGS MODAL -->
    <div class="cm-modal-backdrop" id="settingsModal">
        <div class="cm-settings-modal">
            <div class="cm-settings-head">
                <button type="button" class="board-back" onclick="closeSettings()">‹</button>
                <h2>SETTINGS</h2>
            </div>

            <div class="cm-settings-body">
                <button type="button" class="cm-change-avatar-btn">CHANGE AVATAR</button>

                <div class="cm-avatar-picker" id="avatarPicker">
                    <div class="cm-av-opt" data-av="apple" onclick="selectAvatar('apple')">🍎</div>
                    <div class="cm-av-opt" data-av="puzzle" onclick="selectAvatar('puzzle')">🧩</div>
                    <div class="cm-av-opt" data-av="pet" onclick="selectAvatar('pet')">🐶</div>
                    <div class="cm-av-opt" data-av="car" onclick="selectAvatar('car')">🚗</div>
                </div>

                <div class="cm-slider-row">
                    <div class="cm-slider-ico">🔊</div>
                    <div class="cm-slider-pill">
                        <input type="range" id="cmVoiceVol" min="0" max="100" value="{{ $customization['voice_volume'] ?? 80 }}" onchange="persistSettings()">
                    </div>
                </div>

                <div class="cm-slider-row">
                    <div class="cm-slider-ico">🎵</div>
                    <div class="cm-slider-pill">
                        <input type="range" id="cmMusicVol" min="0" max="100" value="{{ $customization['music_volume'] ?? 60 }}" onchange="persistSettings()">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PER-CARD PARENT VOICE RECORDER MODAL (Opens when tapping 🎙️ on any emoji card) -->
    <div class="cm-modal-backdrop" id="recordModal">
        <div class="rec-modal">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                <button type="button" class="board-back" onclick="closeRecordModal()">‹</button>
                <strong style="font-size:18px; color:#5e5a56;">Record Parent Voice</strong>
                <div style="width:44px;"></div>
            </div>

            <div id="recCardHeading" style="font-size:20px; font-weight:800; color:#2b2b33; margin-bottom:6px;">😊 Happy</div>
            <p id="recStatus" style="font-size:13px; color:#7c7772; margin:0 0 8px;">Press Start recording and speak directly into your mic or camera.</p>

            <div id="recSecureNotice" style="display:none; background:#fff4e5; border:1px solid #ffd8a8; color:#8a4b08; border-radius:10px; padding:10px 12px; font-size:12.5px; margin-bottom:10px; text-align:left; line-height:1.5;">
                ⚠️ Chrome blocks mic/camera on <code>http://group5-se-sdt-db.test</code>.
                <a href="http://localhost/group5-se-sdt-db/AESS/public/child/communication" style="display:inline-block; margin-top:6px; background:#d86a7c; color:#fff; text-decoration:none; padding:5px 10px; border-radius:7px; font-weight:700;">🔓 Open on localhost to Record</a>
            </div>

            <div style="display:inline-flex; background:#f2e7e9; padding:3px; border-radius:999px; gap:4px; margin-bottom:10px;">
                <button type="button" id="recModeAudio" onclick="setCardMediaKind('audio')" style="border:none; background:#d86a7c; color:#fff; font-size:12px; font-weight:700; padding:6px 14px; border-radius:999px; cursor:pointer;">🎙️ Voice</button>
                <button type="button" id="recModeVideo" onclick="setCardMediaKind('video')" style="border:none; background:transparent; color:#6b5c60; font-size:12px; font-weight:700; padding:6px 14px; border-radius:999px; cursor:pointer;">🎬 Video + Voice</button>
            </div>

            <div id="recMicWrap">
                <button type="button" class="rec-mic-outer" id="recMicBtn" onclick="toggleCardRecording()" aria-label="Record Microphone">
                    <span class="rec-mic-mid">
                        <span class="rec-mic-inner">🎙️</span>
                    </span>
                </button>
            </div>

            <div id="recLiveVideoWrap" style="display:none; position:relative; border-radius:12px; overflow:hidden; background:#111; margin:8px auto; max-width:340px;">
                <video id="recLiveVideo" autoplay muted playsinline style="width:100%; max-height:200px; display:block; object-fit:cover;"></video>
                <span id="recLiveDot" style="display:none; position:absolute; top:8px; left:8px; background:rgba(224,49,49,.9); color:#fff; font-size:11px; font-weight:700; padding:3px 8px; border-radius:999px;">● REC</span>
            </div>

            <div id="recMeter" style="display:none; align-items:flex-end; justify-content:center; gap:4px; height:32px; margin:6px auto 6px;">
                <span style="width:5px; height:6px; background:#d86a7c; border-radius:99px;"></span>
                <span style="width:5px; height:6px; background:#d86a7c; border-radius:99px;"></span>
                <span style="width:5px; height:6px; background:#d86a7c; border-radius:99px;"></span>
                <span style="width:5px; height:6px; background:#d86a7c; border-radius:99px;"></span>
                <span style="width:5px; height:6px; background:#d86a7c; border-radius:99px;"></span>
                <span style="width:5px; height:6px; background:#d86a7c; border-radius:99px;"></span>
                <span style="width:5px; height:6px; background:#d86a7c; border-radius:99px;"></span>
                <span style="width:5px; height:6px; background:#d86a7c; border-radius:99px;"></span>
            </div>

            <div style="font-size:20px; font-weight:800; color:#d86a7c;" id="recTimer">00:00</div>

            <div class="rec-controls">
                <button type="button" class="rec-btn-start" id="recStartBtn" onclick="startCardRecording()">● Start recording</button>
                <button type="button" class="rec-btn-stop" id="recStopBtn" onclick="stopCardRecording()" disabled>■ Stop recording</button>
            </div>

            <audio id="recPreviewAudio" controls hidden style="width:100%; margin-top:8px;"></audio>
            <video id="recPreviewVideo" controls playsinline hidden style="width:100%; max-height:200px; margin-top:8px; border-radius:10px; background:#111;"></video>

            <div id="recExistingBox" style="display:none; margin-top:10px; background:#fff; padding:10px 12px; border-radius:12px;">
                <div style="font-size:12px; font-weight:700; color:#2b7a4b; margin-bottom:6px;">Saved parent recording for this card:</div>
                <audio id="recExistingAudio" controls style="width:100%; height:36px;"></audio>
                <video id="recExistingVideo" controls playsinline hidden style="width:100%; max-height:180px; border-radius:8px; background:#111;"></video>
                <button type="button" onclick="deleteCardRecording()" style="margin-top:6px; background:none; border:none; color:#c92a2a; font-size:12px; font-weight:700; cursor:pointer;">🗑️ Remove saved recording</button>
            </div>

            <button type="button" class="rec-btn-save" id="recSaveBtn" onclick="saveCardRecording()" disabled>💾 SAVE RECORDING</button>
        </div>
    </div>

<script>
    const COMM_LEVEL = @json($commLevel);
    const CARD_VOICES = @json($cardVoices);
<<<<<<< Updated upstream
=======
    const VOICE_BY_TYPE = @json($voiceByType);
>>>>>>> Stashed changes
    let currentAvatar = @json($customization['avatar'] ?? 'apple');
    let voiceVolume = {{ (int) ($customization['voice_volume'] ?? 80) }};
    let musicVolume = {{ (int) ($customization['music_volume'] ?? 60) }};

    const FEEL_ITEMS = [
        { key: 'happy', emoji: '😊', word: 'Happy', phrase: 'I feel happy', reaction: 'I FEEL HAPPY!', mood: 'happy', negative: false },
        { key: 'sad', emoji: '😢', word: 'Sad', phrase: 'I feel sad', reaction: 'I FEEL SAD!', mood: 'sad', negative: true },
        { key: 'angry', emoji: '😠', word: 'Angry', phrase: 'I feel angry', reaction: 'I FEEL ANGRY!', mood: 'angry', negative: true },
        { key: 'scared', emoji: '😨', word: 'Scared', phrase: 'I feel scared', reaction: 'I FEEL SCARED!', mood: 'sad', negative: true },
        { key: 'tired', emoji: '😴', word: 'Tired', phrase: 'I feel tired', reaction: 'I FEEL TIRED!', mood: 'calm', negative: false },
        { key: 'excited', emoji: '🤩', word: 'Excited', phrase: 'I feel excited', reaction: 'I FEEL EXCITED!', mood: 'happy', negative: false },
    ];

    const WANT_ITEMS = [
        { key: 'play', emoji: '⚽', word: 'Play', phrase: 'I want to play', reaction: 'I WANT TO PLAY!', mood: 'happy', negative: false },
        { key: 'draw', emoji: '🖍️', word: 'Draw', phrase: 'I want to draw', reaction: 'I WANT TO DRAW!', mood: 'happy', negative: false },
        { key: 'read', emoji: '📚', word: 'Read', phrase: 'I want to read', reaction: 'I WANT TO READ!', mood: 'read', negative: false },
        { key: 'sleep', emoji: '😴', word: 'Sleep', phrase: 'I want to sleep', reaction: 'I WANT TO SLEEP!', mood: 'calm', negative: false },
        { key: 'walk', emoji: '🚶', word: 'Walk', phrase: 'I want to walk', reaction: 'I WANT TO WALK!', mood: 'happy', negative: false },
        { key: 'dance', emoji: '💃', word: 'Dance', phrase: 'I want to dance', reaction: 'I WANT TO DANCE!', mood: 'happy', negative: false },
    ];

    let selectedItem = null;
    let selectedBoard = null;
    let countdownTimer = null;
    let breatheInterval = null;
    let currentAudio = null;

    // Recording modal state
    let recordingCard = null;
    let cardMediaKind = 'audio';
    let cardStream = null;
    let cardAudioCtx = null;
    let cardMeterFrame = null;
    let mediaRecorder = null;
    let audioChunks = [];
    let recordedBlob = null;
    let recordedUrl = null;
    let recSeconds = 0;
    let recInterval = null;

    function stopAllAudio() {
        if (currentAudio) {
            currentAudio.pause();
            currentAudio.currentTime = 0;
            currentAudio = null;
        }
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
    }

    function renderAvatarSvg(avatar, mood = 'normal') {
<<<<<<< Updated upstream
=======
        const colors = {
            apple: { body: '#df7b7d', leaf: '#7b8b6d', stem: '#9f7d6e' },
            puzzle: { body: '#73b3e8', leaf: '#ffd166', stem: '#4d88c4' },
            pet: { body: '#e5a96b', leaf: '#c48148', stem: '#8c562c' },
            car: { body: '#e86f68', leaf: '#77c2e8', stem: '#4b5563' },
        };
        const c = colors[avatar] || colors.apple;

>>>>>>> Stashed changes
        let mouth = '<path d="M84 134 Q110 152 136 134" stroke="#454242" stroke-width="6" fill="none" stroke-linecap="round"/>';
        if (mood === 'happy') {
            mouth = '<path d="M82 130 Q110 166 138 130 Z" fill="#f7f4f4" stroke="#454242" stroke-width="5" stroke-linejoin="round"/>';
        } else if (mood === 'angry' || mood === 'sad') {
<<<<<<< Updated upstream
            mouth = '<path d="M86 148 Q110 128 134 148" stroke="#454242" stroke-width="6" fill="none" stroke-linecap="round"/>';
        }

        const brows = mood === 'angry'
            ? '<line x1="70" y1="88" x2="96" y2="96" stroke="#454242" stroke-width="5" stroke-linecap="round"/><line x1="150" y1="88" x2="124" y2="96" stroke="#454242" stroke-width="5" stroke-linecap="round"/>'
            : '';

        const glasses = mood === 'read'
            ? `<circle cx="84" cy="108" r="22" fill="rgba(255,255,255,0.28)" stroke="#9ab8d8" stroke-width="5"/>
               <circle cx="136" cy="108" r="22" fill="rgba(255,255,255,0.28)" stroke="#9ab8d8" stroke-width="5"/>
               <line x1="106" y1="108" x2="114" y2="108" stroke="#9ab8d8" stroke-width="5"/>
               <path d="M48 186 Q80 162 110 176 Q140 162 172 186 L166 202 Q138 184 110 194 Q82 184 54 202 Z" fill="#f2f0ee" stroke="#9f7d6e" stroke-width="4"/>`
            : '';

        // 1. PUZZLE AVATAR (Distinct cute jigsaw puzzle piece mascot)
        if (avatar === 'puzzle') {
            return `
                <svg viewBox="0 0 220 220" width="210" height="210" aria-label="Puzzle Companion Avatar">
                    <rect x="46" y="64" width="128" height="122" rx="24" fill="#6fb3ea"/>
                    <circle cx="110" cy="54" r="24" fill="#6fb3ea"/>
                    <circle cx="182" cy="124" r="22" fill="#6fb3ea"/>
                    <circle cx="48" cy="124" r="18" fill="#ffecec"/>
                    <circle cx="66" cy="130" r="10" fill="#a8d5f7" opacity="0.6"/>
                    <circle cx="154" cy="130" r="10" fill="#a8d5f7" opacity="0.6"/>
                    ${brows}
                    <ellipse cx="86" cy="108" rx="9.5" ry="14" fill="#3a3940"/>
                    <circle cx="83" cy="102" r="3.5" fill="#ffffff"/>
                    <ellipse cx="134" cy="108" rx="9.5" ry="14" fill="#3a3940"/>
                    <circle cx="131" cy="102" r="3.5" fill="#ffffff"/>
                    ${mouth}
                    ${glasses}
                </svg>
            `;
        }

        // 2. PETS AVATAR (Distinct cute golden puppy mascot with floppy ears & nose)
        if (avatar === 'pet') {
            return `
                <svg viewBox="0 0 220 220" width="210" height="210" aria-label="Pet Companion Avatar">
                    <ellipse cx="48" cy="108" rx="24" ry="44" fill="#c78348" transform="rotate(14 48 108)"/>
                    <ellipse cx="172" cy="108" rx="24" ry="44" fill="#c78348" transform="rotate(-14 172 108)"/>
                    <ellipse cx="110" cy="120" rx="68" ry="64" fill="#eab274"/>
                    <ellipse cx="110" cy="142" rx="34" ry="24" fill="#f7dec0"/>
                    <ellipse cx="110" cy="126" rx="12" ry="8" fill="#4a3831"/>
                    <circle cx="107" cy="124" r="2.5" fill="#ffffff" opacity="0.7"/>
                    ${brows}
                    <ellipse cx="84" cy="104" rx="9.5" ry="13.5" fill="#3d3430"/>
                    <circle cx="81" cy="99" r="3.5" fill="#ffffff"/>
                    <ellipse cx="136" cy="104" rx="9.5" ry="13.5" fill="#3d3430"/>
                    <circle cx="133" cy="99" r="3.5" fill="#ffffff"/>
                    ${mouth}
                    <rect x="76" y="176" width="68" height="12" rx="6" fill="#df6b77"/>
                    <circle cx="110" cy="186" r="7" fill="#ffd166"/>
                    ${glasses}
                </svg>
            `;
        }

        // 3. CARS AVATAR (Distinct cute smiling toy car mascot with windshield eyes & wheels)
        if (avatar === 'car') {
            return `
                <svg viewBox="0 0 220 220" width="210" height="210" aria-label="Car Companion Avatar">
                    <path d="M54 116 L72 68 Q78 56 92 56 L128 56 Q142 56 148 68 L166 116 Z" fill="#e86f68"/>
                    <path d="M68 112 L81 74 Q85 66 95 66 L125 66 Q135 66 139 74 L152 112 Z" fill="#dff3fc"/>
                    <rect x="28" y="112" width="164" height="58" rx="22" fill="#e86f68"/>
                    <rect x="42" y="142" width="136" height="16" rx="8" fill="#f9d8d6" opacity="0.65"/>
                    <circle cx="48" cy="134" r="10" fill="#ffe082"/>
                    <circle cx="172" cy="134" r="10" fill="#ffe082"/>
                    <circle cx="64" cy="174" r="21" fill="#3d434d"/>
                    <circle cx="64" cy="174" r="9" fill="#d9dfe6"/>
                    <circle cx="156" cy="174" r="21" fill="#3d434d"/>
                    <circle cx="156" cy="174" r="9" fill="#d9dfe6"/>
                    ${brows}
                    <ellipse cx="90" cy="94" rx="8.5" ry="12" fill="#3a3940"/>
                    <circle cx="87" cy="90" r="3" fill="#ffffff"/>
                    <ellipse cx="130" cy="94" rx="8.5" ry="12" fill="#3a3940"/>
                    <circle cx="127" cy="90" r="3" fill="#ffffff"/>
                    <g transform="translate(0, 12)">${mouth}</g>
                    ${glasses}
                </svg>
            `;
        }

        // 4. APPLE AVATAR (Default mascot matching SRS Figure 6.2.3.1)
        return `
            <svg viewBox="0 0 220 220" width="210" height="210" aria-label="Apple Companion Avatar">
                <path d="M108 56 L114 34 L124 38 L116 58 Z" fill="#9f7d6e"/>
                <path d="M106 54 Q78 24 62 34 Q72 68 106 58 Z" fill="#7b8b6d"/>
                <ellipse cx="110" cy="126" rx="76" ry="68" fill="#df7b7d"/>
                ${brows}
=======
            mouth = '<path d="M86 146 Q110 126 134 146" stroke="#454242" stroke-width="6" fill="none" stroke-linecap="round"/>';
        }

        const glasses = mood === 'read'
            ? `<circle cx="84" cy="108" r="24" fill="rgba(255,255,255,0.28)" stroke="#b6cde3" stroke-width="6"/>
               <circle cx="136" cy="108" r="24" fill="rgba(255,255,255,0.28)" stroke="#b6cde3" stroke-width="6"/>
               <line x1="108" y1="108" x2="112" y2="108" stroke="#b6cde3" stroke-width="6"/>
               <path d="M48 186 Q80 162 110 176 Q140 162 172 186 L166 202 Q138 184 110 194 Q82 184 54 202 Z" fill="#f2f0ee" stroke="#9f7d6e" stroke-width="4"/>`
            : '';

        const topDecor = avatar === 'pet'
            ? `<ellipse cx="64" cy="64" rx="22" ry="30" fill="${c.leaf}" transform="rotate(-22 64 64)"/>
               <ellipse cx="156" cy="64" rx="22" ry="30" fill="${c.leaf}" transform="rotate(22 156 64)"/>`
            : `<path d="M108 56 L114 34 L124 38 L116 58 Z" fill="${c.stem}"/>
               <path d="M106 54 Q78 24 62 34 Q72 68 106 58 Z" fill="${c.leaf}"/>`;

        return `
            <svg viewBox="0 0 220 220" width="210" height="210" aria-label="Companion Avatar">
                ${topDecor}
                <ellipse cx="110" cy="126" rx="76" ry="68" fill="${c.body}"/>
>>>>>>> Stashed changes
                <ellipse cx="84" cy="108" rx="10" ry="15" fill="#454242"/>
                <circle cx="81" cy="102" r="3.5" fill="#ffffff"/>
                <ellipse cx="136" cy="108" rx="10" ry="15" fill="#454242"/>
                <circle cx="133" cy="102" r="3.5" fill="#ffffff"/>
                ${mouth}
                ${glasses}
            </svg>
        `;
    }

    function updateAvatars(mood = 'normal') {
        document.getElementById('homeAvatarContainer').innerHTML = renderAvatarSvg(currentAvatar, 'normal');
        document.getElementById('reactionAvatarContainer').innerHTML = renderAvatarSvg(currentAvatar, mood);
        document.querySelectorAll('.cm-av-opt').forEach(el => {
            el.classList.toggle('active', el.dataset.av === currentAvatar);
        });
<<<<<<< Updated upstream
        // Subtle calm room-wall theme tint based on selected Favourite Item
        const wallByAvatar = {
            apple: 'linear-gradient(to bottom, #ffecec 0%, #ffecec 60%, #d5cfc4 60%, #d5cfc4 100%)',
            puzzle: 'linear-gradient(to bottom, #e9f4fd 0%, #e9f4fd 60%, #d5cfc4 60%, #d5cfc4 100%)',
            pet: 'linear-gradient(to bottom, #fdf3e6 0%, #fdf3e6 60%, #d5cfc4 60%, #d5cfc4 100%)',
            car: 'linear-gradient(to bottom, #edf7f2 0%, #edf7f2 60%, #d5cfc4 60%, #d5cfc4 100%)',
        };
        const stage = document.querySelector('.room-stage');
        if (stage) stage.style.background = wallByAvatar[currentAvatar] || wallByAvatar.apple;
=======
>>>>>>> Stashed changes
    }

    function getDisplayLabel(item) {
        if (COMM_LEVEL === 'Non-verbal') return '';
        if (COMM_LEVEL === 'Short Phrases') return item.phrase;
        return item.word;
    }

    function setReadButtonsReady(board, ready) {
        const ids = board === 'feel' ? ['feelReadBtnSide', 'feelReadBtnBottom'] : ['wantReadBtnSide', 'wantReadBtnBottom'];
        ids.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.classList.toggle('ready', ready);
        });
    }

    function buildCard(board, item, cardClass) {
        const btn = document.createElement('div');
        btn.setAttribute('role', 'button');
        btn.setAttribute('tabindex', '0');
        btn.className = 'aac-card ' + cardClass;
        btn.dataset.key = item.key;

        const lbl = getDisplayLabel(item);
        const hasVoice = Boolean(CARD_VOICES[item.key]);

        btn.innerHTML = `
            <button type="button" class="aac-mic-btn ${hasVoice ? 'has-voice' : ''}" title="Record parent voice for ${item.word}" aria-label="Record parent voice for ${item.word}">🎙️</button>
            <span class="aac-emoji">${item.emoji}</span>
            ${lbl ? `<span class="aac-label">${lbl}</span>` : ''}
        `;

        // Clicking 🎙️ above the emoji opens Parent Voice Recorder for THIS card
        btn.querySelector('.aac-mic-btn').addEventListener('click', (e) => {
            e.stopPropagation();
            stopAllAudio();
            openRecordModal(item);
        });

        // Clicking the card selects it AND plays sound ONCE at the start (一开始有声音)
        btn.addEventListener('click', () => {
            selectCard(board, item, btn);
            playInitialCardVoice(item);
        });

        return btn;
    }

    function buildBoards() {
        const feelGrid = document.getElementById('feelGrid');
        const wantGrid = document.getElementById('wantGrid');
        feelGrid.innerHTML = '';
        wantGrid.innerHTML = '';

        FEEL_ITEMS.forEach(item => feelGrid.appendChild(buildCard('feel', item, 'feel-card')));
        WANT_ITEMS.forEach(item => wantGrid.appendChild(buildCard('want', item, 'want-card')));
    }

    function showScene(id) {
        document.querySelectorAll('.cm-scene').forEach(s => s.classList.remove('active'));
        document.getElementById(id).classList.add('active');
    }

    function goHomeFromBoard() {
        clearInterval(countdownTimer);
        clearInterval(breatheInterval);
        stopAllAudio();
        showScene('sceneHome');
    }

    function openBoard(type) {
        stopAllAudio();
        selectedItem = null;
        selectedBoard = type;
        document.querySelectorAll('.aac-card').forEach(c => c.classList.remove('selected'));
        setReadButtonsReady('feel', false);
        setReadButtonsReady('want', false);
        showScene(type === 'feel' ? 'sceneFeel' : 'sceneWant');
    }

    function selectCard(board, item, el) {
        selectedBoard = board;
        selectedItem = item;
        document.querySelectorAll('.aac-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        setReadButtonsReady(board, true);
    }

<<<<<<< Updated upstream
    // Plays sound ONLY at initial card selection:
    // - If Parent recorded a voice for THIS card -> play Parent's recorded voice
    // - If NOT recorded -> play System default TTS voice (never mix other cards' recordings)
=======
    // Plays sound ONLY at the initial card selection stage (prefers card's recorded parent voice -> level voice -> TTS)
>>>>>>> Stashed changes
    function playInitialCardVoice(item) {
        stopAllAudio();

        const cardClip = CARD_VOICES[item.key] || null;
<<<<<<< Updated upstream
        const textToSpeak = COMM_LEVEL === 'Single Words' ? item.word : item.phrase;

        if (cardClip) {
            currentAudio = new Audio(cardClip);
=======
        const mapLevel = COMM_LEVEL === 'Single Words' ? 'Single Word' : COMM_LEVEL;
        const levelClip = VOICE_BY_TYPE[mapLevel] || null;
        const clipUrl = cardClip || levelClip;

        const textToSpeak = COMM_LEVEL === 'Single Words' ? item.word : item.phrase;

        if (clipUrl) {
            currentAudio = new Audio(clipUrl);
>>>>>>> Stashed changes
            currentAudio.volume = Math.max(0, Math.min(1, voiceVolume / 100));
            currentAudio.play().catch(() => ttsSpeak(textToSpeak));
        } else {
            ttsSpeak(textToSpeak);
        }
    }

    function ttsSpeak(text) {
        if (!('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(text);
        u.lang = 'en-US';
        u.rate = 0.88;
        u.volume = Math.max(0, Math.min(1, voiceVolume / 100));
        window.speechSynthesis.speak(u);
    }

    // Child Read Stage: NO sound plays during GET READY countdown or Reaction/Read screen!
    function triggerReadAloud(board) {
        if (!selectedItem) {
            alert('Please tap a card first!');
            return;
        }

        // Silence audio completely before entering Child Read stage
        stopAllAudio();

        fetch("{{ route('child.communication.log') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                category: board === 'feel' ? 'I feel' : 'I want',
                label: selectedItem.phrase
            })
        }).catch(() => {});

        showScene('sceneReady');
        let count = 3;
        const numEl = document.getElementById('countdownNum');
<<<<<<< Updated upstream
        const subEl = document.getElementById('readySubText');
        numEl.textContent = '03';
        if (subEl) {
            subEl.textContent = `Wait 3 seconds, then say "${COMM_LEVEL === 'Single Words' ? selectedItem.word : selectedItem.phrase}" out loud!`;
        }
=======
        numEl.textContent = '03';
>>>>>>> Stashed changes

        clearInterval(countdownTimer);
        countdownTimer = setInterval(() => {
            count--;
            if (count > 0) {
                numEl.textContent = '0' + count;
            } else {
                clearInterval(countdownTimer);
                showReaction();
            }
<<<<<<< Updated upstream
        }, 1000);
=======
        }, 700);
>>>>>>> Stashed changes
    }

    function skipCountdown() {
        clearInterval(countdownTimer);
        showReaction();
    }

<<<<<<< Updated upstream
    function replaySelectedVoice() {
        if (!selectedItem) return;
        playInitialCardVoice(selectedItem);
    }

    // Child Read / Reaction screen stays SILENT after 3-second wait so child reads aloud on their own
=======
    // Child Read / Reaction screen stays SILENT so child reads aloud on their own
>>>>>>> Stashed changes
    function showReaction() {
        if (!selectedItem) return;
        stopAllAudio();
        updateAvatars(selectedItem.mood);
<<<<<<< Updated upstream
        const promptText = COMM_LEVEL === 'Single Words' ? selectedItem.word.toUpperCase() + '!' : selectedItem.reaction;
        document.getElementById('reactionText').textContent = promptText;
=======
        document.getElementById('reactionText').textContent = selectedItem.reaction;
>>>>>>> Stashed changes
        document.getElementById('breathePrompt').style.display = selectedItem.negative ? 'block' : 'none';
        showScene('sceneReaction');
    }

    function openBreathing() {
        stopAllAudio();
<<<<<<< Updated upstream
        const emotionWord = selectedItem ? selectedItem.word.toUpperCase() : 'ANGRY';
        const titleEl = document.getElementById('breatheEmotionTitle');
        if (titleEl) titleEl.textContent = 'CHILD IS FEELING ' + emotionWord + '...';
=======
>>>>>>> Stashed changes
        showScene('sceneBreathe');
        let sec = 12;
        const tEl = document.getElementById('breatheTimer');
        const gEl = document.getElementById('breatheGuide');
        tEl.textContent = sec + 's';
<<<<<<< Updated upstream
        gEl.textContent = 'BREATHE IN...';
        clearInterval(breatheInterval);
        breatheInterval = setInterval(() => {
            sec--;
            if (sec <= 0) {
                clearInterval(breatheInterval);
                tEl.textContent = 'Great job! 🌿';
                gEl.textContent = 'You are calm and safe.';
            } else {
                tEl.textContent = sec + 's';
                gEl.textContent = Math.floor((12 - sec) / 4) % 2 === 0 ? 'BREATHE IN...' : 'BREATHE OUT...';
=======

        clearInterval(breatheInterval);
        breatheInterval = setInterval(() => {
            sec--;
            tEl.textContent = sec + 's';
            gEl.textContent = (Math.floor(sec / 4) % 2 === 0) ? 'Breathe out gently...' : 'Breathe in slowly...';
            if (sec <= 0) {
                clearInterval(breatheInterval);
                gEl.textContent = 'Great job! You are calm and ready ⭐';
                tEl.textContent = 'Done!';
>>>>>>> Stashed changes
            }
        }, 1000);
    }

    function stopBreathing() {
        clearInterval(breatheInterval);
        showScene('sceneHome');
    }

    // ==============================================================
    // PER-CARD PARENT VOICE RECORDING MODAL
    // ==============================================================
    function setCardMediaKind(kind) {
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            alert('Please stop recording first.');
            return;
        }
        cardMediaKind = kind;
        const btnA = document.getElementById('recModeAudio');
        const btnV = document.getElementById('recModeVideo');
        btnA.style.background = kind === 'audio' ? '#d86a7c' : 'transparent';
        btnA.style.color = kind === 'audio' ? '#fff' : '#6b5c60';
        btnV.style.background = kind === 'video' ? '#d86a7c' : 'transparent';
        btnV.style.color = kind === 'video' ? '#fff' : '#6b5c60';
        document.getElementById('recMicWrap').style.display = kind === 'audio' ? 'block' : 'none';
        document.getElementById('recLiveVideoWrap').style.display = kind === 'video' ? 'block' : 'none';
    }

    function startCardMeter(stream) {
        try {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            cardAudioCtx = new Ctx();
            const src = cardAudioCtx.createMediaStreamSource(stream);
            const analyser = cardAudioCtx.createAnalyser();
            analyser.fftSize = 64;
            src.connect(analyser);
            const data = new Uint8Array(analyser.frequencyBinCount);
            const meter = document.getElementById('recMeter');
            const bars = Array.from(meter.querySelectorAll('span'));
            meter.style.display = 'flex';
            function draw() {
                analyser.getByteFrequencyData(data);
                bars.forEach((b, i) => {
                    const v = data[(i * 2) % data.length] || 0;
                    b.style.height = Math.max(6, Math.min(30, Math.round((v / 255) * 30))) + 'px';
                });
                cardMeterFrame = requestAnimationFrame(draw);
            }
            draw();
        } catch (e) {}
    }

    function stopCardMeter() {
        if (cardMeterFrame) { cancelAnimationFrame(cardMeterFrame); cardMeterFrame = null; }
        if (cardAudioCtx) { cardAudioCtx.close().catch(() => {}); cardAudioCtx = null; }
        document.getElementById('recMeter').style.display = 'none';
    }

    function openRecordModal(item) {
        recordingCard = item;
        recordedBlob = null;
        if (recordedUrl) { URL.revokeObjectURL(recordedUrl); recordedUrl = null; }

        const titleText = COMM_LEVEL === 'Short Phrases' ? item.phrase : item.word;
        document.getElementById('recCardHeading').textContent = item.emoji + ' ' + titleText;
        document.getElementById('recStatus').textContent = 'Press Start recording and speak directly into your mic or camera.';
        document.getElementById('recTimer').textContent = '00:00';
        document.getElementById('recPreviewAudio').hidden = true;
        document.getElementById('recPreviewVideo').hidden = true;
        document.getElementById('recStartBtn').disabled = false;
        document.getElementById('recStopBtn').disabled = true;

        if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            document.getElementById('recSecureNotice').style.display = 'block';
        } else {
            document.getElementById('recSecureNotice').style.display = 'none';
        }

        const saveBtn = document.getElementById('recSaveBtn');
        saveBtn.disabled = true;
        saveBtn.classList.remove('ready');
        saveBtn.textContent = '💾 SAVE RECORDING';

        const existingUrl = CARD_VOICES[item.key] || null;
        const existingBox = document.getElementById('recExistingBox');
        const exAud = document.getElementById('recExistingAudio');
        const exVid = document.getElementById('recExistingVideo');
        if (existingUrl) {
            const isVid = existingUrl.includes('/vid-');
            if (isVid) {
                exAud.hidden = true;
                exVid.src = existingUrl;
                exVid.hidden = false;
            } else {
                exVid.hidden = true;
                exAud.src = existingUrl;
                exAud.hidden = false;
            }
            existingBox.style.display = 'block';
        } else {
            existingBox.style.display = 'none';
        }

        document.getElementById('recordModal').classList.add('open');
    }

    function closeRecordModal() {
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            stopCardRecording();
        }
        document.getElementById('recordModal').classList.remove('open');
    }

    function toggleCardRecording() {
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            stopCardRecording();
        } else {
            startCardRecording();
        }
    }

    async function startCardRecording() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            document.getElementById('recSecureNotice').style.display = 'block';
            alert('Chrome blocks microphone/camera on http://group5-se-sdt-db.test. Please click "Open on localhost to Record" above!');
            return;
        }

        try {
            const constraints = cardMediaKind === 'video'
                ? { video: { width: { ideal: 640 }, height: { ideal: 480 } }, audio: { echoCancellation: true, noiseSuppression: true } }
                : { audio: { echoCancellation: true, noiseSuppression: true } };

            cardStream = await navigator.mediaDevices.getUserMedia(constraints);

            if (cardMediaKind === 'video') {
                document.getElementById('recLiveVideoWrap').style.display = 'block';
                document.getElementById('recLiveVideo').srcObject = cardStream;
                document.getElementById('recLiveDot').style.display = 'inline-block';
            }

            let mimeType = '';
            const candidates = cardMediaKind === 'video'
                ? ['video/webm;codecs=vp9,opus', 'video/webm;codecs=vp8,opus', 'video/webm', 'video/mp4']
                : ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/ogg'];
            for (const c of candidates) {
                if (typeof MediaRecorder !== 'undefined' && MediaRecorder.isTypeSupported(c)) { mimeType = c; break; }
            }

            mediaRecorder = mimeType ? new MediaRecorder(cardStream, { mimeType }) : new MediaRecorder(cardStream);
            audioChunks = [];
            recordedBlob = null;

            mediaRecorder.ondataavailable = (e) => {
                if (e.data && e.data.size > 0) audioChunks.push(e.data);
            };

            mediaRecorder.onstop = () => {
                stopCardMeter();
                document.getElementById('recLiveDot').style.display = 'none';
                const fallbackMime = cardMediaKind === 'video' ? 'video/webm' : 'audio/webm';
                const actualType = mediaRecorder.mimeType || fallbackMime;
                recordedBlob = new Blob(audioChunks, { type: actualType });
                if (recordedUrl) URL.revokeObjectURL(recordedUrl);
                recordedUrl = URL.createObjectURL(recordedBlob);

                if (cardMediaKind === 'video') {
                    document.getElementById('recLiveVideo').srcObject = null;
                    document.getElementById('recLiveVideoWrap').style.display = 'none';
                    document.getElementById('recPreviewAudio').hidden = true;
                    const vPrev = document.getElementById('recPreviewVideo');
                    vPrev.src = recordedUrl;
                    vPrev.hidden = false;
                } else {
                    document.getElementById('recPreviewVideo').hidden = true;
                    const preview = document.getElementById('recPreviewAudio');
                    preview.src = recordedUrl;
                    preview.hidden = false;
                }

                const saveBtn = document.getElementById('recSaveBtn');
                saveBtn.disabled = false;
                saveBtn.classList.add('ready');
                document.getElementById('recStatus').textContent = 'Recording ready! Preview above or click SAVE RECORDING.';
                if (cardStream) {
                    cardStream.getTracks().forEach(t => t.stop());
                    cardStream = null;
                }
            };

            mediaRecorder.start(250);
            startCardMeter(cardStream);

            recSeconds = 0;
            document.getElementById('recTimer').textContent = '00:00';
            recInterval = setInterval(() => {
                recSeconds++;
                const m = String(Math.floor(recSeconds / 60)).padStart(2, '0');
                const s = String(recSeconds % 60).padStart(2, '0');
                document.getElementById('recTimer').textContent = m + ':' + s;
            }, 1000);

            document.getElementById('recMicBtn').classList.add('recording');
            document.getElementById('recStartBtn').disabled = true;
            document.getElementById('recStopBtn').disabled = false;
            document.getElementById('recPreviewAudio').hidden = true;
            document.getElementById('recPreviewVideo').hidden = true;
            document.getElementById('recStatus').textContent = cardMediaKind === 'video'
                ? '🎬 Recording video & voice... Speak now!'
                : '🎙️ Recording parent voice... Speak now!';
        } catch (err) {
            if (err && err.name === 'NotAllowedError') {
                alert('Microphone/Camera permission denied. Please allow permission in your browser and try again.');
            } else if (err && err.name === 'NotFoundError') {
                alert('No microphone or camera found on this device.');
            } else {
                alert('Unable to access microphone/camera: ' + (err.message || err));
            }
            console.error(err);
        }
    }

    function stopCardRecording() {
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            mediaRecorder.stop();
            clearInterval(recInterval);
            document.getElementById('recMicBtn').classList.remove('recording');
            document.getElementById('recStartBtn').disabled = false;
            document.getElementById('recStopBtn').disabled = true;
        }
    }

    async function saveCardRecording() {
        if (!recordedBlob || !recordingCard) return;

        const saveBtn = document.getElementById('recSaveBtn');
        saveBtn.disabled = true;
        saveBtn.textContent = 'SAVING...';

        const ext = recordedBlob.type.includes('mp4') ? 'mp4'
            : recordedBlob.type.includes('ogg') ? 'ogg'
            : recordedBlob.type.includes('mpeg') ? 'mp3'
            : recordedBlob.type.includes('wav') ? 'wav'
            : 'webm';

        const fd = new FormData();
        fd.append('card_key', recordingCard.key);
        fd.append('media_kind', cardMediaKind);
        fd.append('audio', recordedBlob, 'parent-' + recordingCard.key + '.' + ext);

        try {
            const res = await fetch("{{ route('child.communication.record-voice') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: fd
            });
            const data = await res.json();
            if (res.ok && data.success) {
                CARD_VOICES[recordingCard.key] = data.url;
                buildBoards();
                document.getElementById('recStatus').textContent = '✓ RECORDING SAVED!';
                const isVid = data.media_kind === 'video' || (data.url && data.url.includes('/vid-'));
                document.getElementById('recExistingAudio').hidden = isVid;
                document.getElementById('recExistingVideo').hidden = !isVid;
                if (isVid) {
                    document.getElementById('recExistingVideo').src = data.url;
                } else {
                    document.getElementById('recExistingAudio').src = data.url;
                }
                document.getElementById('recExistingBox').style.display = 'block';
                saveBtn.textContent = '✓ SAVED';
                setTimeout(() => closeRecordModal(), 800);
            } else {
                alert(data.message || 'Unable to save recording.');
                saveBtn.disabled = false;
                saveBtn.textContent = '💾 SAVE RECORDING';
            }
        } catch (e) {
            alert('Unable to save recording. Please try again.');
            saveBtn.disabled = false;
            saveBtn.textContent = '💾 SAVE RECORDING';
        }
    }

    async function deleteCardRecording() {
        if (!recordingCard) return;
        try {
            const res = await fetch("{{ route('child.communication.delete-voice') }}", {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ card_key: recordingCard.key })
            });
            const data = await res.json();
            if (data.success) {
                delete CARD_VOICES[recordingCard.key];
                buildBoards();
                document.getElementById('recExistingBox').style.display = 'none';
                document.getElementById('recStatus').textContent = 'Saved voice removed.';
            }
        } catch (e) {
            console.error(e);
        }
    }

    // Room Menu & Settings
    document.getElementById('roomMenuBtn').addEventListener('click', () => {
        document.getElementById('roomSubmenu').classList.toggle('open');
    });

    function openSettings() { document.getElementById('settingsModal').classList.add('open'); }
    function closeSettings() { document.getElementById('settingsModal').classList.remove('open'); }

    function selectAvatar(av) {
        currentAvatar = av;
        updateAvatars();
        persistSettings();
    }

    function persistSettings() {
        voiceVolume = parseInt(document.getElementById('cmVoiceVol').value, 10);
        musicVolume = parseInt(document.getElementById('cmMusicVol').value, 10);

        fetch("{{ route('child.communication.settings') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                avatar: currentAvatar,
                voice_volume: voiceVolume,
                music_volume: musicVolume
            })
        }).catch(() => {});
    }

    updateAvatars();
    buildBoards();
</script>
</body>
</html>
