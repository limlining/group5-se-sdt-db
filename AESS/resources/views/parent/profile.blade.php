
@extends('layouts.parent-screening')

@section('title', 'BPPOKU Profile | AESS')
@section('main_bg', 'bg-aqua')

@push('styles')
    <style>
        .page-title {
            font-size: 26px;
            font-weight: 800;
            margin: 0 0 22px;
        }

        .profile-container {
            max-width: 1100px;
            margin: auto;
        }

        .step-indicator {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            background: white;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .step-tab {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 13px;
            color: #999;
        }

        .step-number {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eeeaf7;
            color: #8275ad;
            font-size: 12px;
        }

        .step-tab.active {
            color: #7562a7;
            font-weight: bold;
        }

        .step-tab.active .step-number {
            background: #7562a7;
            color: white;
        }

        .form-card {
            background: white;
            border-radius: 13px;
            padding: 30px;
            margin-bottom: 20px;
        }

        .step-content { display: none; }
        .step-content.active { display: block; }

        .form-card h2 {
            font-size: 21px;
            margin: 0 0 25px;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            margin: 22px 0 15px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-field { min-width: 0; }

        .form-field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #eee5ef;
            border-radius: 7px;
            background: #fffaff;
            font-size: 14px;
            outline: none;
        }

        .form-field input:focus,
        .form-field select:focus,
        .form-field textarea:focus {
            border-color: #8275ad;
        }

        .option-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .option {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            cursor: pointer;
            min-width: 0;
        }

        .option input {
            width: 17px;
            height: 17px;
            accent-color: #8275ad;
            flex-shrink: 0;
        }

        .option span { line-height: 1.4; }

        .form-navigation {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 25px;
        }

        .nav-button {
            min-width: 110px;
            padding: 12px 23px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .back-button {
            background: #f4f1f8;
            color: #62547e;
        }

        .next-button,
        .save-button {
            background: #7058e8;
            color: white;
        }

        .nav-button:hover { opacity: 0.85; }

        .message {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success {
            background: #e5f8ec;
            color: #287345;
        }

        .error {
            background: #ffe9e9;
            color: #a33;
        }

        @media (max-width: 768px) {
            .profile-header {
                height: 65px;
                padding: 0 15px;
            }

            .header-right { gap: 10px; }
            .profile-layout { display: block; }
            .sidebar { display: none; }

            .main { padding: 20px 13px 35px; }
            .page-title { font-size: 22px; }
            .form-card { padding: 20px 15px; }

            .step-indicator {
                padding: 12px 5px;
                gap: 3px;
            }

            .step-tab {
                flex-direction: column;
                gap: 5px;
                font-size: 10px;
                text-align: center;
            }

            .form-grid { grid-template-columns: 1fr; }

            .option-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px 8px;
            }

            .form-card h2 { font-size: 19px; }
        }

        @media (max-width: 380px) {
            .option-grid { grid-template-columns: 1fr; }
        }
    </style>
@endpush

@section('content')
        <div class="aess-breadcrumb">
            <a href="{{ route('parent.dashboard') }}">Parent Dashboard</a> <span>/</span> <span>BPPOKU Profile</span>
        </div>

        <div class="profile-container">

            <h1 class="page-title">BPPOKU Profile</h1>

            @if (session('success'))
                <div class="message success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="message error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="step-indicator">
                <div class="step-tab active" data-step="0">
                    <span class="step-number">1</span>
                    <span>Child Info</span>
                </div>

                <div class="step-tab" data-step="1">
                    <span class="step-number">2</span>
                    <span>Education</span>
                </div>

                <div class="step-tab" data-step="2">
                    <span class="step-number">3</span>
                    <span>Job</span>
                </div>

                <div class="step-tab" data-step="3">
                    <span class="step-number">4</span>
                    <span>Next of Kin</span>
                </div>
            </div>

            <form method="POST" action="{{ route('parent.profile.store') }}" id="profileForm">
                @csrf

                <!-- STEP 1 -->
                <section class="step-content active">
                    <div class="form-card">

                        <h2>Child's Information</h2>

                        <p class="section-title">Marital Status</p>

                        <div class="option-grid">
                            @php
                                $maritalOptions = [
                                    'Not Married',
                                    'Get Married',
                                    'Divorced',
                                    'Split',
                                    'Widowed/Widower',
                                    'No Information'
                                ];
                            @endphp

                            @foreach ($maritalOptions as $option)
                                <label class="option">
                                    <input type="checkbox"
                                           name="marital_status[]"
                                           value="{{ $option }}"
                                           @checked(in_array($option, old('marital_status', $data['marital_status'] ?? [])))>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="form-grid" style="margin-top:25px;">
                            <div class="form-field">
                                <label for="number_of_children">Number Of Children</label>
                                <input type="number" id="number_of_children"
                                       name="number_of_children"
                                       value="{{ old('number_of_children', $data['number_of_children'] ?? '') }}">
                            </div>
                        </div>

                        <p class="section-title">Contact Information</p>

                        <div class="form-grid">
                            @foreach ([
                                'home_phone' => ['Home Phone No', 'tel'],
                                'office_phone' => ['Office Phone No', 'tel'],
                                'mobile_phone' => ['Mobile Phone No', 'tel'],
                                'email' => ['Email Address', 'email']
                            ] as $name => $field)
                                <div class="form-field">
                                    <label for="{{ $name }}">{{ $field[0] }}</label>
                                    <input type="{{ $field[1] }}" id="{{ $name }}"
                                           name="{{ $name }}"
                                           value="{{ old($name, $data[$name] ?? '') }}">
                                </div>
                            @endforeach
                        </div>

                        <p class="section-title">Address</p>

                        <div class="form-grid">
                            @foreach ([
                                'correspondence_address' => 'Correspondence Address',
                                'city' => 'City',
                                'postal_code' => 'Postal Code',
                                'state' => 'State'
                            ] as $name => $label)
                                <div class="form-field">
                                    <label for="{{ $name }}">{{ $label }}</label>
                                    <input type="text" id="{{ $name }}" name="{{ $name }}"
                                           value="{{ old($name, $data[$name] ?? '') }}">
                                </div>
                            @endforeach
                        </div>

                    </div>
                </section>

                <!-- STEP 2 -->
                <section class="step-content">
                    <div class="form-card">

                        <h2>Education Information</h2>

                        <p class="section-title">Education Level</p>

                        @php
                            $educationOptions = [
                                'Not going to school',
                                'Pre-School',
                                'Elementary School',
                                'Secondary School',
                                'Vocational / Technical College',
                                'Certificate',
                                'Diploma',
                                'Degree',
                                'Master',
                                'Doctor of Philosophy (Ph.D.)',
                                'Other'
                            ];
                        @endphp

                        <div class="option-grid">
                            @foreach ($educationOptions as $option)
                                <label class="option">
                                    <input type="checkbox"
                                           name="education_level[]"
                                           value="{{ $option }}"
                                           @checked(in_array($option, old('education_level', $data['education_level'] ?? [])))>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="form-grid" style="margin-top:25px;">
                            @foreach ([
                                'other_education' => 'Other, specify',
                                'field_of_study' => 'Field of Study (Specify)',
                                'institution' => 'Name of Institution'
                            ] as $name => $label)
                                <div class="form-field">
                                    <label for="{{ $name }}">{{ $label }}</label>
                                    <input type="text" id="{{ $name }}" name="{{ $name }}"
                                           value="{{ old($name, $data[$name] ?? '') }}">
                                </div>
                            @endforeach
                        </div>

                    </div>
                </section>

                <!-- STEP 3 -->
                <section class="step-content">
                    <div class="form-card">

                        <h2>Job Information</h2>

                        <p class="section-title">Employment Type</p>

                        @php
                            $employmentTypeOptions = [
                                'Statutory Body',
                                'Private',
                                'Non-Government Organizations',
                                'Work Alone',
                                'Not Application'
                            ];
                        @endphp

                        <div class="option-grid">
                            @foreach ($employmentTypeOptions as $option)
                                <label class="option">
                                    <input type="checkbox"
                                           name="employment_type[]"
                                           value="{{ $option }}"
                                           @checked(in_array($option, old('employment_type', $data['employment_type'] ?? [])))>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>

                        <p class="section-title">Employment Status</p>

                        @php
                            $employmentStatusOptions = [
                                "Doesn't work",
                                'Employ',
                                'Government Employees',
                                'Private Employees',
                                'Work Alone',
                                'Retired'
                            ];
                        @endphp

                        <div class="option-grid">
                            @foreach ($employmentStatusOptions as $option)
                                <label class="option">
                                    <input type="checkbox"
                                           name="employment_status[]"
                                           value="{{ $option }}"
                                           @checked(in_array($option, old('employment_status', $data['employment_status'] ?? [])))>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>

                        <p class="section-title">Work Information</p>

                        <div class="form-grid">
                            @foreach ([
                                'work' => ['Work', 'text'],
                                'employer_name' => ['Name of Employer', 'text'],
                                'employer_phone' => ["Employer's Phone Number", 'tel'],
                                'employer_address' => ["Employer's Address", 'text'],
                                'employer_city' => ['City', 'text'],
                                'employer_postal_code' => ['Postal Code', 'text'],
                                'employer_state' => ['State', 'text']
                            ] as $name => $field)
                                <div class="form-field">
                                    <label for="{{ $name }}">{{ $field[0] }}</label>
                                    <input type="{{ $field[1] }}" id="{{ $name }}"
                                           name="{{ $name }}"
                                           value="{{ old($name, $data[$name] ?? '') }}">
                                </div>
                            @endforeach

                            @php
                                $incomeOptions = [
                                    'Below RM1,000',
                                    'RM1,000 - RM1,999',
                                    'RM2,000 - RM2,999',
                                    'RM3,000 - RM3,999',
                                    'RM4,000 - RM4,999',
                                    'RM5,000 and above'
                                ];
                            @endphp

                            <div class="form-field">
                                <label for="income">Income</label>
                                <select id="income" name="income">
                                    <option value="">Please select</option>
                                    @foreach ($incomeOptions as $option)
                                        <option value="{{ $option }}"
                                            @selected(old('income', $data['income'] ?? '') === $option)>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-field">
                                <label for="other_income">Other Sources of Income</label>
                                <input type="text" id="other_income" name="other_income"
                                       value="{{ old('other_income', $data['other_income'] ?? '') }}">
                            </div>
                        </div>

                        <p class="section-title">
                            Do you need a job or are you looking for a job?
                        </p>

                        <div class="option-grid">
                            @foreach (['Yes', 'No'] as $option)
                                <label class="option">
                                    <input type="radio" name="job_search"
                                           value="{{ $option }}"
                                           @checked(old('job_search', $data['job_search'] ?? '') === $option)>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>

                    </div>
                </section>

                <!-- STEP 4 -->
                <section class="step-content">
                    <div class="form-card">

                        <h2>Next of Kin Information</h2>

                        <div class="form-grid">
                            @foreach ([
                                'kin_mykad' => 'MyKad No.',
                                'kin_passport' => 'No. Passport',
                                'kin_full_name' => 'Full Name'
                            ] as $name => $label)
                                <div class="form-field">
                                    <label for="{{ $name }}">{{ $label }}</label>
                                    <input type="text" id="{{ $name }}" name="{{ $name }}"
                                           value="{{ old($name, $data[$name] ?? '') }}">
                                </div>
                            @endforeach
                        </div>

                        <p class="section-title">Citizenship</p>

                        <div class="option-grid">
                            @foreach (['Malaysia', 'Others'] as $option)
                                <label class="option">
                                    <input type="checkbox"
                                           name="citizenship[]"
                                           value="{{ $option }}"
                                           @checked(in_array($option, old('citizenship', $data['citizenship'] ?? [])))>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="form-grid" style="margin-top:20px;">
                            @foreach ([
                                'other_citizenship' => 'Others (Specify)',
                                'kin_relationship' => 'Relationship',
                                'kin_employment' => 'Employment'
                            ] as $name => $label)
                                <div class="form-field">
                                    <label for="{{ $name }}">{{ $label }}</label>
                                    <input type="text" id="{{ $name }}" name="{{ $name }}"
                                           value="{{ old($name, $data[$name] ?? '') }}">
                                </div>
                            @endforeach

                            <div class="form-field">
                                <label for="kin_income">Income</label>
                                <select id="kin_income" name="kin_income">
                                    <option value="">Please select</option>
                                    @foreach ($incomeOptions as $option)
                                        <option value="{{ $option }}"
                                            @selected(old('kin_income', $data['kin_income'] ?? '') === $option)>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <p class="section-title">Permanent Address</p>

                        <div class="form-grid">
                            @foreach ([
                                'kin_permanent_address' => 'Permanent Address',
                                'kin_postal_code' => 'Postal Code',
                                'kin_city' => 'City',
                                'kin_state' => 'State'
                            ] as $name => $label)
                                <div class="form-field">
                                    <label for="{{ $name }}">{{ $label }}</label>
                                    <input type="text" id="{{ $name }}" name="{{ $name }}"
                                           value="{{ old($name, $data[$name] ?? '') }}">
                                </div>
                            @endforeach
                        </div>

                        <p class="section-title">Contact Information</p>

                        <div class="form-grid">
                            @foreach ([
                                'kin_home_phone' => ['Home Phone Number', 'tel'],
                                'kin_office_phone' => ['Office Tel No.', 'tel'],
                                'kin_mobile_phone' => ['Mobile Phone Number', 'tel'],
                                'kin_email' => ['Email Address', 'email'],
                                'kin_correspondence_address' => ['Correspondence Address', 'text']
                            ] as $name => $field)
                                <div class="form-field">
                                    <label for="{{ $name }}">{{ $field[0] }}</label>
                                    <input type="{{ $field[1] }}" id="{{ $name }}"
                                           name="{{ $name }}"
                                           value="{{ old($name, $data[$name] ?? '') }}">
                                </div>
                            @endforeach
                        </div>

                    </div>
                </section>

                <!-- NAVIGATION BUTTONS -->
                <div class="form-navigation">

                    <button type="button"
                            class="nav-button back-button"
                            id="backButton"
                            onclick="changeStep(-1)"
                            style="display:none;">
                        ← Back
                    </button>

                    <button type="button"
                            class="nav-button next-button"
                            id="nextButton"
                            onclick="changeStep(1)">
                        NEXT →
                    </button>

                    <button type="submit"
                            class="nav-button save-button"
                            id="saveButton"
                            style="display:none;">
                        DONE ✓
                    </button>

                </div>

            </form>
        </div>
@endsection

@push('scripts')
<script>
    let currentStep = 0;

    const steps = document.querySelectorAll(".step-content");
    const tabs = document.querySelectorAll(".step-tab");

    const backButton = document.getElementById("backButton");
    const nextButton = document.getElementById("nextButton");
    const saveButton = document.getElementById("saveButton");

    function showStep(step) {
        steps.forEach((section, index) => {
            section.classList.toggle("active", index === step);
        });

        tabs.forEach((tab, index) => {
            tab.classList.toggle("active", index === step);
        });

        backButton.style.display =
            step === 0 ? "none" : "inline-block";

        nextButton.style.display =
            step === steps.length - 1 ? "none" : "inline-block";

        saveButton.style.display =
            step === steps.length - 1 ? "inline-block" : "none";

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }

    function changeStep(direction) {
        const nextStep = currentStep + direction;

        if (nextStep < 0 || nextStep >= steps.length) {
            return;
        }

        currentStep = nextStep;
        showStep(currentStep);
    }

    showStep(currentStep);
</script>
@endpush
