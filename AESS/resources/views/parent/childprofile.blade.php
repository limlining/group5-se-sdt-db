
@extends('layouts.parent-screening')

@section('title', 'Child Profile | AESS')
@section('main_bg', 'bg-aqua')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/childprofile.css') }}">
<link rel="stylesheet" href="{{ asset('assets/aess.css') }}">
<style>
    .cp-page-title { margin-top: 0; }
    .mc-bar {
        background: #ffffff; border: 1px solid #dcebf2; border-radius: 16px;
        padding: 18px 20px; margin-bottom: 20px; box-shadow: 0 3px 12px rgba(24, 24, 38, 0.05);
    }
    .mc-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
    .mc-cards { display: flex; flex-wrap: wrap; gap: 12px; }
    .mc-card {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        background: #f8f9fe; border: 1.5px solid #e3e2f0; border-radius: 12px;
        padding: 10px 14px; min-width: 225px; transition: border-color 0.15s, background 0.15s;
    }
    .mc-card.is-editing { border-color: #5b4ef5; background: #f1efff; }
    .mc-card-link { display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit; flex: 1; }
    .mc-avatar {
        width: 38px; height: 38px; border-radius: 50%; object-fit: cover;
        background: #e6e3ff; display: flex; align-items: center; justify-content: center;
        font-size: 18px; flex-shrink: 0;
    }
    .mc-badge { display: inline-block; font-size: 10.5px; font-weight: 800; padding: 2px 7px; border-radius: 999px; background: #5b4ef5; color: #fff; margin-left: 4px; }
</style>
@endpush

<<<<<<< Updated upstream
@section('content')
            <div class="aess-breadcrumb">
                <a href="{{ route('parent.dashboard') }}">Parent Dashboard</a> <span>/</span> <span>Child Profile</span>
=======
    <link rel="stylesheet" href="{{ asset('assets/childprofile.css') }}">
    <style>
        .cp-success{background:#edf8ee;color:#286b36;padding:12px 16px;border-radius:9px;margin:14px 0;font-size:14px}
    </style>
</head>

<body class="child-profile-page">

    <!-- TOP HEADER -->
    <header class="cp-header">

        <div class="cp-brand">
            AUTISM EARLY SCREENING<br>
            SUPPORT SYSTEM
        </div>

        <div class="cp-header-right">
            <span>Parent mode</span>
            <a href="{{ url('/parent/home') }}">Switch mode</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Log out">↪</button>
            </form>
        </div>

    </header>

    <div class="cp-layout">

        <!-- SIDEBAR -->
        <aside class="cp-sidebar">

            <p class="cp-sidebar-title">YOUR WORKSPACE</p>

            <a href="{{ url('/parent/home') }}" class="cp-nav-link">
                <span>⌂</span> Home
            </a>

            <a href="{{ url('/parent/child-profile') }}" class="cp-nav-link active">
                <span>♙</span> Child Profile
            </a>

            <a href="{{ url('/parent/dashboard') }}" class="cp-nav-link">
                <span>▤</span> Parent Dashboard
            </a>

            <div class="cp-sidebar-bottom">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
>>>>>>> Stashed changes
            </div>

            @if (session('success'))
                <div class="aess-alert aess-alert-success">{{ session('success') }}</div>
            @endif

            {{-- My Children Switcher & Add New Child Bar --}}
            <section class="mc-bar">
                <div class="mc-head">
                    <div>
                        <strong style="font-size:15px; color:#1c1d28;">👶 My Children ({{ count($children ?? []) }})</strong>
                        <div style="font-size:12.5px; color:#696c7d;">Select a child to edit or set as active, or click <strong>+ Add New Child</strong> for another child under your account.</div>
                    </div>
                    <a href="{{ route('parent.child-profile.create', ['mode' => 'new']) }}"
                       class="aess-btn {{ !empty($isNewMode) ? 'aess-btn-primary' : 'aess-btn-white' }}"
                       style="padding:8px 15px; font-size:13px;">
                        ＋ Add New Child
                    </a>
                </div>

                @if (!empty($children))
                    @php
                        $favEmojiMap = ['Apple' => '🍎', 'Puzzle' => '🧩', 'Pets' => '🐾', 'Cars' => '🚗'];
                    @endphp
                    <div class="mc-cards">
                        @foreach ($children as $c)
                            @php
                                $isCurrentEdit = empty($isNewMode) && !empty($child_id) && (int) $child_id === (int) $c->child_id;
                                $isActive = !empty($activeChild) && (int) $activeChild->child_id === (int) $c->child_id;
                                $cAge = !empty($c->date_of_birth) ? \Carbon\Carbon::parse($c->date_of_birth)->age . ' yrs' : '';
                            @endphp
                            <div class="mc-card {{ $isCurrentEdit ? 'is-editing' : '' }}">
                                <a href="{{ route('parent.child-profile.create', ['child_id' => $c->child_id]) }}" class="mc-card-link" title="Select &amp; Edit {{ $c->child_name }}">
                                    @if (!empty($c->photo))
                                        <img src="{{ asset($c->photo) }}" alt="{{ $c->child_name }}" class="mc-avatar" onerror="this.style.display='none'">
                                    @else
                                        <div class="mc-avatar">{{ $favEmojiMap[$c->favourite_item ?? ''] ?? '🧒' }}</div>
                                    @endif
                                    <div>
                                        <div style="font-size:13.5px; font-weight:800; color:#1f2030;">
                                            {{ $c->child_name }}
                                            @if ($isActive)
                                                <span class="mc-badge">Active</span>
                                            @endif
                                        </div>
                                        <div style="font-size:11.5px; color:#6a6d7e;">
                                            {{ $cAge }}@if($c->communication_level) · {{ $c->communication_level }}@endif
                                        </div>
                                    </div>
                                </a>

                                @if (count($children) > 1)
                                    <form method="POST" action="{{ route('parent.child-profile.delete', ['childId' => $c->child_id]) }}" style="margin:0;"
                                          onsubmit="return confirm('Remove child profile {{ addslashes($c->child_name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Remove Child" style="background:transparent; border:none; color:#c92a2a; cursor:pointer; font-size:14px; padding:4px;">🗑️</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <h1 class="cp-page-title">
<<<<<<< Updated upstream
                @if (!empty($isNewMode))
                    ＋ Add a new child profile
                @else
                    ✎ Edit {{ $child_name }}'s profile
                @endif
=======
                {{ !empty($isEditing) ? "Edit your child's profile" : "Let's build your child's profile!" }}
>>>>>>> Stashed changes
            </h1>

            @if (session('success'))
                <div class="cp-message cp-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="cp-message cp-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('parent.child-profile.store') }}"
                enctype="multipart/form-data"
                class="cp-form"
            >
                @csrf
                @if (empty($isNewMode) && !empty($child_id))
                    <input type="hidden" name="child_id" value="{{ $child_id }}">
                @endif

                <!-- PHOTO + CHILD INFORMATION -->
                <section class="cp-information-card">

                    <div class="cp-photo-column">

                        <label for="photo" class="cp-photo-upload">

                            <img
                                id="photo-preview"
<<<<<<< Updated upstream
                                src="{{ !empty($existing_photo) ? asset($existing_photo) : '' }}"
                                alt="Child photo preview"
                                style="{{ !empty($existing_photo) ? 'display:block;' : 'display:none;' }}"
                            >

                            <span id="photo-placeholder" style="{{ !empty($existing_photo) ? 'display:none;' : '' }}">
=======
                                src="{{ !empty($photo) ? asset($photo) : '' }}"
                                alt="Child photo preview"
                                style="{{ !empty($photo) ? 'display:block;' : 'display:none;' }}"
                            >

                            <span id="photo-placeholder" style="{{ !empty($photo) ? 'display:none;' : '' }}">
>>>>>>> Stashed changes
                                <span class="cp-camera">▣</span>
                                <strong>＋ {{ !empty($existing_photo) ? 'Change photo' : 'Add a photo' }}</strong>
                            </span>

                            <input
                                type="file"
                                id="photo"
                                name="photo"
                                accept="image/jpeg,image/png,image/webp"
                            >

                        </label>

                        <p class="cp-photo-hint">
                            Used to customize the Communication Board buttons.
                        </p>

                    </div>

                    <div class="cp-child-details">

                        <h2>About your child</h2>

                        <div class="cp-fields-grid">

                            <div class="cp-field">

                                <label for="child_name">
                                    What's their name?
                                </label>

                                <input
                                    type="text"
                                    id="child_name"
                                    name="child_name"
                                    placeholder="e.g. Aisyah"
                                    value="{{ old('child_name', $child_name) }}"
                                    required
                                >

                            </div>

                            <div class="cp-field">

                                <label for="birthday">
                                    When is their birthday?
                                </label>

                                <input
                                    type="date"
                                    id="birthday"
                                    name="birthday"
                                    value="{{ old('birthday', $birthday) }}"
                                    max="{{ date('Y-m-d') }}"
                                    required
                                >

                            </div>

                            <div class="cp-field">

                                <label for="age">Age (Years)</label>

                                <input
                                    type="number"
                                    id="age"
                                    name="age_years"
                                    min="0"
                                    max="18"
                                    step="1"
                                    placeholder="e.g. 3"
                                    value="{{ old('age_years') }}"
                                >

                            </div>

                            <div class="cp-field">

                                <label for="mykad">MyKad / IC (12 digits)</label>

                                <input
                                    type="text"
                                    id="mykad"
                                    name="mykad"
                                    inputmode="numeric"
                                    maxlength="12"
                                    pattern="\d{12}"
                                    placeholder="12 digits e.g. 220101011234"
                                    value="{{ old('mykad', preg_replace('/\D/', '', (string) $mykad)) }}"
                                >
                                <small id="mykad-hint" style="display:block; margin-top:4px; font-size:11.5px; color:#64748b;">Numbers only, 12 digits (no dashes)</small>

                            </div>

                        </div>

                    </div>

                </section>

                <!-- FAVOURITE ITEM -->
                <section class="cp-option-card">

                    <h2>What do they love? <span>*</span></h2>

                    <p class="cp-option-hint">
                        Choose only one
                    </p>

                    <div class="cp-choice-group">

                        @php
                            $favourites = [
                                'Apple' => '🍎',
                                'Puzzle' => '🧩',
                                'Pets' => '🐾',
                                'Cars' => '🚗'
                            ];
                        @endphp

                        @foreach ($favourites as $item => $emoji)

                            <label class="cp-choice">

                                <input
                                    type="radio"
                                    name="favourite_item"
                                    value="{{ $item }}"
                                    {{ old('favourite_item', $favourite_item) === $item ? 'checked' : '' }}
                                    required
                                >

                                <span>
                                    {{ $emoji }} {{ $item }}
                                </span>

                            </label>

                        @endforeach

                    </div>

                    <p class="cp-small-note">
                        * Used to customize the Communication Board buttons.
                    </p>

                </section>

                <!-- COMMUNICATION LEVEL -->
                <section class="cp-option-card">

                    <h2>Communication level <span>*</span></h2>

                    <p class="cp-option-hint">
                        Choose only one
                    </p>

                    <div class="cp-choice-group cp-communication-group">

                        @php
                            $levels = [
                                'Non-verbal',
                                'Single Words',
                                'Short Phrases'
                            ];
                        @endphp

                        @foreach ($levels as $level)

                            <label class="cp-choice">

                                <input
                                    type="radio"
                                    name="communication_level"
                                    value="{{ $level }}"
                                    {{ old('communication_level', $communication_level) === $level ? 'checked' : '' }}
                                    required
                                >

                                <span>{{ $level }}</span>

                            </label>

                        @endforeach

                    </div>

                </section>

                <!-- ACTION BUTTONS -->
                <div class="cp-actions">

                    <button
                        type="reset"
                        class="cp-save-button"
                        onclick="resetPhotoPreview()"
                    >
                        Clear
                    </button>

                    <button
                        type="submit"
                        class="cp-start-button"
                    >
<<<<<<< Updated upstream
                        {{ !empty($isNewMode) ? '＋ Add Child Profile' : 'Save Changes' }}
=======
                        {{ !empty($isEditing) ? 'Save Changes' : 'Save Profile' }}
>>>>>>> Stashed changes
                    </button>

                </div>

            </form>
@endsection

@push('scripts')
    <script>

        // Preview uploaded photo
        const photoInput = document.getElementById("photo");
        const photoPreview = document.getElementById("photo-preview");
        const photoPlaceholder = document.getElementById("photo-placeholder");

        photoInput.addEventListener("change", function () {

            const file = this.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function (event) {
                    photoPreview.src = event.target.result;
                    photoPreview.style.display = "block";
                    photoPlaceholder.style.display = "none";
                };

                reader.readAsDataURL(file);
            }
        });

        function resetPhotoPreview() {
            photoPreview.src = "";
            photoPreview.style.display = "none";
            photoPlaceholder.style.display = "flex";
        }

        // Two-way sync between Birthday and editable Age (Years)
        const birthdayInput = document.getElementById("birthday");
        const ageInput = document.getElementById("age");

        function calculateAge() {
            if (!birthdayInput.value) {
                return;
            }

            const birthDate = new Date(birthdayInput.value + "T00:00:00");
            if (isNaN(birthDate.getTime())) return;

            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDifference = today.getMonth() - birthDate.getMonth();

            if (
                monthDifference < 0 ||
                (monthDifference === 0 && today.getDate() < birthDate.getDate())
            ) {
                age--;
            }

            ageInput.value = Math.max(0, age);
        }

        function syncBirthdayFromAge() {
            const raw = ageInput.value.trim();
            if (raw === "") return;
            const years = parseInt(raw, 10);
            if (isNaN(years) || years < 0 || years > 18) return;

            const today = new Date();
            const targetYear = today.getFullYear() - years;
            let month = String(today.getMonth() + 1).padStart(2, "0");
            let day = String(today.getDate()).padStart(2, "0");

            // Keep existing month/day if birthday already has a valid date
            if (birthdayInput.value && /^\d{4}-\d{2}-\d{2}$/.test(birthdayInput.value)) {
                const parts = birthdayInput.value.split("-");
                month = parts[1];
                day = parts[2];
                // Adjust if that month/day hasn't occurred yet this year
                const testDate = new Date(`${targetYear}-${month}-${day}T00:00:00`);
                let computed = today.getFullYear() - testDate.getFullYear();
                const md = today.getMonth() - testDate.getMonth();
                if (md < 0 || (md === 0 && today.getDate() < testDate.getDate())) {
                    computed--;
                }
                const adjustedYear = targetYear + (computed - years);
                birthdayInput.value = `${adjustedYear}-${month}-${day}`;
                return;
            }

            birthdayInput.value = `${targetYear}-${month}-${day}`;
        }

        birthdayInput.addEventListener("change", calculateAge);
        birthdayInput.addEventListener("input", calculateAge);
        ageInput.addEventListener("input", syncBirthdayFromAge);
        ageInput.addEventListener("change", syncBirthdayFromAge);

        calculateAge();

        // Enforce MyKad / IC strictly 12 numeric digits
        const mykadInput = document.getElementById("mykad");
        const mykadHint = document.getElementById("mykad-hint");

        function enforceMyKad() {
            if (!mykadInput) return;
            const cleaned = mykadInput.value.replace(/\D/g, "").slice(0, 12);
            if (mykadInput.value !== cleaned) {
                mykadInput.value = cleaned;
            }
            if (!mykadHint) return;
            if (cleaned.length === 0) {
                mykadHint.textContent = "Numbers only, 12 digits (no dashes)";
                mykadHint.style.color = "#64748b";
            } else if (cleaned.length === 12) {
                mykadHint.textContent = "✓ 12 / 12 digits valid";
                mykadHint.style.color = "#1b7a3d";
            } else {
                mykadHint.textContent = `${cleaned.length} / 12 digits (must be 12 digits)`;
                mykadHint.style.color = "#c92a2a";
            }
        }

        if (mykadInput) {
            mykadInput.addEventListener("input", enforceMyKad);
            mykadInput.addEventListener("paste", () => setTimeout(enforceMyKad, 0));
            enforceMyKad();
        }

    </script>
@endpush
