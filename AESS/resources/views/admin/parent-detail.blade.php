@extends('layouts.admin', ['activeNav' => 'parents'])

@section('title', 'Parent Full Info | AESS')

@push('styles')
<style>
    .pd-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .pd-section-title { font-size: 15px; font-weight: 800; color: #1f2030; margin: 0 0 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .pd-dl { display: grid; grid-template-columns: 155px 1fr; gap: 9px 12px; font-size: 13.5px; }
    .pd-dl dt { color: #6e7080; font-weight: 600; }
    .pd-dl dd { margin: 0; color: #1f202c; font-weight: 600; word-break: break-word; }
    .pd-child-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 16px; }
    .pd-child-card { background: #f7f9ff; border: 1px solid #e1e8fa; border-radius: 14px; padding: 16px 18px; }
    .pd-child-head { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
    .pd-child-avatar { width: 46px; height: 46px; border-radius: 50%; object-fit: cover; background: #e6e3ff; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .pd-bppoku-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .pd-subbox { background: #fafafe; border: 1px solid #ecebf4; border-radius: 12px; padding: 16px 18px; }
    .pd-subbox h3 { font-size: 13.5px; font-weight: 800; color: #4337c8; margin: 0 0 12px; text-transform: uppercase; letter-spacing: 0.4px; }
    .pd-input, .pd-textarea {
        width: 100%; border: 1px solid #dcdbe6; border-radius: 10px; padding: 10px 12px;
        font-family: inherit; font-size: 13.5px; background: #fff; color: #222;
    }
    .pd-textarea { min-height: 110px; resize: vertical; }
    @media (max-width: 860px) { .pd-grid-2, .pd-bppoku-grid { grid-template-columns: 1fr; } .pd-dl { grid-template-columns: 125px 1fr; } }
</style>
@endpush

@section('content')
    @php
        $fmtVal = function ($key) use ($profile) {
            $v = $profile[$key] ?? '';
            if (is_array($v)) {
                $v = implode(', ', array_filter(array_map('trim', $v)));
            }
            $v = trim((string) $v);
            return $v !== '' ? $v : '-';
        };
    @endphp

    <div class="aess-breadcrumb no-print">
        <span>NGO</span> <span>/</span>
        <a href="{{ route('admin.parents') }}">Parents info</a> <span>/</span>
        <span>{{ $parent->full_name }}</span>
    </div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">{{ $parent->full_name }}</h1>
            <p class="aess-page-subtitle">Parent Account #{{ $parent->user_id }} · {{ $parent->email }}</p>
        </div>
        <div class="no-print" style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.appointments', ['user_id' => $parent->user_id]) }}" class="aess-btn aess-btn-primary">🩺 Book Therapist</a>
            <button type="button" class="aess-btn aess-btn-white" onclick="window.print()">🖨️ Print Info</button>
            <form method="POST" action="{{ route('admin.parents.delete', ['userId' => $parent->user_id]) }}" style="margin:0;"
                  onsubmit="return confirm('Delete parent {{ addslashes($parent->full_name) }} and ALL linked children, BPPOKU profile, screenings, and appointments permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="aess-btn aess-btn-white" style="color:#c92a2a; border-color:#f5c2c2;">🗑️ Delete Parent</button>
            </form>
            <a href="{{ route('admin.parents') }}" class="aess-btn aess-btn-back">← Back to Parents</a>
        </div>
    </div>

    @if (session('success'))
        <div class="aess-alert aess-alert-success no-print">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="aess-alert aess-alert-error no-print">{{ $errors->first() }}</div>
    @endif

    <div class="pd-grid-2">
        {{-- Account & Contact Info --}}
        <section class="aess-card">
            <h2 class="pd-section-title">
                <span>👤 Parent Account &amp; Contact</span>
                <span class="risk-badge {{ $bppokuCompleted ? 'risk-low' : 'risk-moderate' }}">
                    {{ $bppokuCompleted ? 'BPPOKU Completed' : 'BPPOKU Pending' }}
                </span>
            </h2>
            <dl class="pd-dl">
                <dt>Full Name</dt><dd>{{ $parent->full_name }}</dd>
                <dt>Account Email</dt><dd>{{ $parent->email }}</dd>
                <dt>Profile Email</dt><dd>{{ $fmtVal('email') }}</dd>
                <dt>Mobile Phone</dt><dd>{{ $fmtVal('mobile_phone') }}</dd>
                <dt>Home Phone</dt><dd>{{ $fmtVal('home_phone') }}</dd>
                <dt>Office Phone</dt><dd>{{ $fmtVal('office_phone') }}</dd>
                <dt>Registered On</dt><dd>{{ $parent->created_at ? \Carbon\Carbon::parse($parent->created_at)->format('d M Y, h:i A') : '-' }}</dd>
                <dt>Address</dt>
                <dd>
                    {{ $fmtVal('correspondence_address') }}
                    @if ($fmtVal('postal_code') !== '-' || $fmtVal('city') !== '-' || $fmtVal('state') !== '-')
                        <br>{{ implode(', ', array_filter([$profile['postal_code'] ?? '', $profile['city'] ?? '', $profile['state'] ?? ''])) }}
                    @endif
                </dd>
            </dl>
        </section>

        {{-- Direct NGO Follow-up Email --}}
        <section class="aess-card no-print" style="background:#fbfaff;">
            <h2 class="pd-section-title"><span>📧 Send NGO Follow-Up Email</span></h2>
            <form method="POST" action="{{ route('admin.parents.email', ['userId' => $parent->user_id]) }}">
                @csrf
                <div style="margin-bottom:12px;">
                    <label for="emailSubject" style="display:block; font-size:12px; font-weight:700; color:#555; margin-bottom:5px;">Subject</label>
                    <input id="emailSubject" type="text" name="subject" class="pd-input" required
                           value="{{ old('subject', 'AESS NGO Follow-up for ' . $parent->full_name) }}">
                </div>
                <div style="margin-bottom:14px;">
                    <label for="emailMessage" style="display:block; font-size:12px; font-weight:700; color:#555; margin-bottom:5px;">Message to {{ $parent->email }}</label>
                    <textarea id="emailMessage" name="message" class="pd-textarea" required placeholder="Write follow-up notes, appointment advice, or referral guidance...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="aess-btn aess-btn-primary" style="width:100%;">Send Follow-Up Email</button>
            </form>
        </section>
    </div>

    {{-- Linked Children Profiles --}}
    <section class="aess-card" style="margin-bottom:20px;">
        <h2 class="pd-section-title"><span>👶 Linked Children ({{ count($children) }})</span></h2>
        @if (empty($children))
            <p style="color:#777; font-size:13.5px; margin:0;">This parent has not added any child profile yet.</p>
        @else
            <div class="pd-child-grid">
                @foreach ($children as $c)
                    <div class="pd-child-card">
                        <div class="pd-child-head">
                            @if (!empty($c['photo']))
                                <img src="{{ asset('uploads/children/' . $c['photo']) }}" alt="{{ $c['child_name'] }}" class="pd-child-avatar" onerror="this.style.display='none'">
                            @else
                                <div class="pd-child-avatar">🧒</div>
                            @endif
                            <div>
                                <div style="font-size:15.5px; font-weight:800; color:#1d1e2a;">{{ $c['child_name'] }}</div>
                                <div style="font-size:12px; color:#666;">{{ $c['age'] }} · DOB: {{ $c['date_of_birth'] ? \Carbon\Carbon::parse($c['date_of_birth'])->format('d M Y') : '-' }}</div>
                            </div>
                        </div>
                        <dl class="pd-dl" style="grid-template-columns: 120px 1fr; font-size:12.5px;">
                            <dt>MyKad</dt><dd>{{ $c['mykad'] ?: '-' }}</dd>
                            <dt>Favourite Item</dt><dd>{{ $c['favourite_item'] ?: '-' }}</dd>
                            <dt>Comm. Level</dt><dd>{{ $c['communication_level'] ?: '-' }}</dd>
                        </dl>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Complete BPPOKU Profile --}}
    <section class="aess-card" style="margin-bottom:20px;">
        <h2 class="pd-section-title">
            <span>📄 Complete BPPOKU Parent Profile</span>
            @if ($profileUpdatedAt)
                <span style="font-size:12px; font-weight:600; color:#777;">Last updated: {{ \Carbon\Carbon::parse($profileUpdatedAt)->format('d M Y, h:i A') }}</span>
            @endif
        </h2>

        @if (!$bppokuCompleted)
            <p style="color:#777; font-size:13.5px; margin:0;">This parent has not submitted their BPPOKU profile details yet.</p>
        @else
            <div class="pd-bppoku-grid">
                <div class="pd-subbox">
                    <h3>Personal &amp; Education</h3>
                    <dl class="pd-dl">
                        <dt>Marital Status</dt><dd>{{ $fmtVal('marital_status') }}</dd>
                        <dt>No. of Children</dt><dd>{{ $fmtVal('number_of_children') }}</dd>
                        <dt>Education Level</dt><dd>{{ $fmtVal('education_level') }}</dd>
                        <dt>Other Education</dt><dd>{{ $fmtVal('other_education') }}</dd>
                        <dt>Field of Study</dt><dd>{{ $fmtVal('field_of_study') }}</dd>
                        <dt>Institution</dt><dd>{{ $fmtVal('institution') }}</dd>
                    </dl>
                </div>

                <div class="pd-subbox">
                    <h3>Employment &amp; Income</h3>
                    <dl class="pd-dl">
                        <dt>Employment Status</dt><dd>{{ $fmtVal('employment_status') }}</dd>
                        <dt>Employment Type</dt><dd>{{ $fmtVal('employment_type') }}</dd>
                        <dt>Occupation</dt><dd>{{ $fmtVal('work') }}</dd>
                        <dt>Employer Name</dt><dd>{{ $fmtVal('employer_name') }}</dd>
                        <dt>Employer Phone</dt><dd>{{ $fmtVal('employer_phone') }}</dd>
                        <dt>Employer Address</dt>
                        <dd>
                            {{ $fmtVal('employer_address') }}
                            @if ($fmtVal('employer_postal_code') !== '-' || $fmtVal('employer_city') !== '-' || $fmtVal('employer_state') !== '-')
                                <br>{{ implode(', ', array_filter([$profile['employer_postal_code'] ?? '', $profile['employer_city'] ?? '', $profile['employer_state'] ?? ''])) }}
                            @endif
                        </dd>
                        <dt>Monthly Income</dt><dd>{{ $fmtVal('income') }}</dd>
                        <dt>Other Income</dt><dd>{{ $fmtVal('other_income') }}</dd>
                        <dt>Job Search</dt><dd>{{ $fmtVal('job_search') }}</dd>
                    </dl>
                </div>

                <div class="pd-subbox" style="grid-column: 1 / -1;">
                    <h3>Next of Kin / Emergency Contact</h3>
                    <div class="pd-bppoku-grid">
                        <dl class="pd-dl">
                            <dt>Full Name</dt><dd>{{ $fmtVal('kin_full_name') }}</dd>
                            <dt>Relationship</dt><dd>{{ $fmtVal('kin_relationship') }}</dd>
                            <dt>MyKad</dt><dd>{{ $fmtVal('kin_mykad') }}</dd>
                            <dt>Passport</dt><dd>{{ $fmtVal('kin_passport') }}</dd>
                            <dt>Citizenship</dt><dd>{{ $fmtVal('citizenship') }} {{ $fmtVal('other_citizenship') !== '-' ? '(' . $fmtVal('other_citizenship') . ')' : '' }}</dd>
                            <dt>Employment</dt><dd>{{ $fmtVal('kin_employment') }}</dd>
                            <dt>Income</dt><dd>{{ $fmtVal('kin_income') }}</dd>
                        </dl>
                        <dl class="pd-dl">
                            <dt>Mobile Phone</dt><dd>{{ $fmtVal('kin_mobile_phone') }}</dd>
                            <dt>Home Phone</dt><dd>{{ $fmtVal('kin_home_phone') }}</dd>
                            <dt>Office Phone</dt><dd>{{ $fmtVal('kin_office_phone') }}</dd>
                            <dt>Email</dt><dd>{{ $fmtVal('kin_email') }}</dd>
                            <dt>Permanent Address</dt>
                            <dd>
                                {{ $fmtVal('kin_permanent_address') }}
                                @if ($fmtVal('kin_postal_code') !== '-' || $fmtVal('kin_city') !== '-' || $fmtVal('kin_state') !== '-')
                                    <br>{{ implode(', ', array_filter([$profile['kin_postal_code'] ?? '', $profile['kin_city'] ?? '', $profile['kin_state'] ?? ''])) }}
                                @endif
                            </dd>
                            <dt>Correspondence</dt><dd>{{ $fmtVal('kin_correspondence_address') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- Therapist Appointments for This Parent --}}
    <section class="aess-card" style="margin-bottom:20px;">
        <div class="pd-section-title">
            <span>🩺 Booked Therapist Appointments ({{ count($appointments ?? []) }})</span>
            <a href="{{ route('admin.appointments', ['user_id' => $parent->user_id]) }}" class="no-print" style="font-size:12.5px; color:#5b4ef5; font-weight:700; text-decoration:none;">+ Book New Appointment →</a>
        </div>
        @if (empty($appointments))
            <p style="color:#777; font-size:13.5px; margin:0;">No therapist appointments booked for this parent yet.</p>
        @else
            <div style="overflow-x:auto;">
                <table class="aess-table">
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>Child</th>
                            <th>Therapist &amp; Clinic</th>
                            <th>Date &amp; Time</th>
                            <th>Email Sync</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appointments as $a)
                            <tr>
                                <td style="font-family:monospace; font-size:12px;">{{ $a['booking_code'] }}</td>
                                <td><strong>{{ $a['child_name'] }}</strong></td>
                                <td>
                                    <strong>{{ $a['therapist_name'] }}</strong> ({{ $a['therapist_specialty'] }})
                                    <div style="font-size:12px; color:#666;">{{ $a['clinic_name'] }}</div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($a['appointment_date'])->format('d M Y') }} · {{ $a['appointment_time'] }} ({{ $a['appointment_mode'] }})</td>
                                <td>{{ $a['email_sent'] ? '✓ Email Sent' : 'Pending' }}</td>
                                <td><strong>{{ $a['status'] }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- Screening History for This Parent --}}
    <section class="aess-card">
        <h2 class="pd-section-title"><span>📋 Screening History ({{ count($screenings) }})</span></h2>
        <div style="overflow-x:auto;">
            <table class="aess-table">
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Child</th>
                        <th>Date</th>
                        <th>Score</th>
                        <th>Risk Level</th>
                        <th>Referral</th>
                        <th class="no-print">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($screenings as $s)
                        @php $cls = strtolower($s['risk_level']) === 'high' ? 'risk-high' : (strtolower($s['risk_level']) === 'moderate' ? 'risk-moderate' : 'risk-low'); @endphp
                        <tr>
                            <td style="font-family:monospace; font-size:12px;">{{ $s['report_id'] }}</td>
                            <td><strong>{{ $s['child_name'] }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($s['date'])->format('d M Y') }}</td>
                            <td><strong>{{ $s['score'] }}/20</strong></td>
                            <td><span class="risk-badge {{ $cls }}">{{ $s['risk_level'] }}</span></td>
                            <td>{{ !empty($s['referred']) ? '✓ Referred' : 'Pending' }}</td>
                            <td class="no-print">
                                <a href="{{ route('admin.reports.show', ['reportId' => $s['report_id']]) }}" style="color:#5b4ef5; font-weight:700; text-decoration:none;">Inspect Report →</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:#888; padding:22px;">No M-CHAT-R screenings submitted by this parent yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
