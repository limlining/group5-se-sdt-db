@extends('layouts.admin', ['activeNav' => 'appointments'])

@section('title', 'Therapist Appointments | AESS')

@push('styles')
<style>
    .apt-kpi-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
    .apt-kpi-box { background: #fff; border-radius: 14px; padding: 18px 20px; border: 1px solid #ecebf2; box-shadow: var(--shadow-card); }
    .apt-kpi-label { font-size: 12px; font-weight: 700; color: #6e6f7f; text-transform: uppercase; letter-spacing: 0.4px; }
    .apt-kpi-val { font-size: 30px; font-weight: 800; color: #1b1c26; margin: 6px 0 2px; }

    .apt-form-card { background: #fff; border-radius: 16px; padding: 24px 26px; border: 1px solid #e3e2f0; box-shadow: var(--shadow-card); margin-bottom: 22px; }
    .apt-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 14px; }
    .apt-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-bottom: 14px; }
    .apt-field label { display: block; font-size: 12px; font-weight: 700; color: #4d4e5e; margin-bottom: 5px; }
    .apt-input, .apt-select, .apt-textarea {
        width: 100%; border: 1px solid #dcdbe6; border-radius: 9px; padding: 9px 12px;
        font-family: inherit; font-size: 13.5px; color: #222; background: #fbfbfe;
    }
    .apt-input:focus, .apt-select:focus, .apt-textarea:focus { outline: none; border-color: var(--primary); background: #fff; }
    .apt-textarea { min-height: 78px; resize: vertical; }

    .apt-sync-banner {
        background: #eef4ff; border: 1px solid #cfe0ff; color: #20468f;
        border-radius: 10px; padding: 11px 14px; font-size: 13px; font-weight: 600;
        display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .apt-filter-bar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 16px; }
    .apt-status-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
    .st-scheduled { background: #e8e6ff; color: #4337c8; }
    .st-completed { background: #ddf8e4; color: #1b7a3d; }
    .st-cancelled { background: #ffe1e1; color: #c92a2a; }
    .mail-ok { background: #ddf8e4; color: #1b7a3d; }
    .mail-no { background: #fff2c6; color: #9e6b00; }

    @media (max-width: 960px) { .apt-kpi-4 { grid-template-columns: repeat(2, 1fr); } .apt-grid-3, .apt-grid-2 { grid-template-columns: 1fr; } }
    @media (max-width: 600px) { .apt-kpi-4 { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><span>NGO</span> <span>/</span> <span>Therapist appointments</span></div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">🩺 Therapist Appointments</h1>
            <p class="aess-page-subtitle">Book therapist consultations on behalf of families — automatically synced to the parent's email &amp; portal reminders</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="aess-btn aess-btn-back">← Back</a>
    </div>

    @if (session('success'))
        <div class="aess-alert aess-alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="aess-alert aess-alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="apt-kpi-4">
        <div class="apt-kpi-box">
            <div class="apt-kpi-label">Total Bookings</div>
            <div class="apt-kpi-val">{{ $summary['total'] }}</div>
            <div style="font-size:12px; color:#5b4ef5; font-weight:600;">All NGO therapist referrals</div>
        </div>
        <div class="apt-kpi-box">
            <div class="apt-kpi-label">Scheduled</div>
            <div class="apt-kpi-val" style="color:#4337c8;">{{ $summary['scheduled'] }}</div>
            <div style="font-size:12px; color:#4337c8; font-weight:600;">Upcoming sessions</div>
        </div>
        <div class="apt-kpi-box">
            <div class="apt-kpi-label">Completed</div>
            <div class="apt-kpi-val" style="color:#1b7a3d;">{{ $summary['completed'] }}</div>
            <div style="font-size:12px; color:#1b7a3d; font-weight:600;">Finished consultations</div>
        </div>
        <div class="apt-kpi-box">
            <div class="apt-kpi-label">Parent Emails Synced</div>
            <div class="apt-kpi-val">{{ $summary['emailed'] }}</div>
            <div style="font-size:12px; color:#4f5460; font-weight:600;">Email notices delivered</div>
        </div>
    </div>

    {{-- Book New Therapist Appointment Form --}}
    <section class="apt-form-card" id="bookAppointmentForm">
        <h2 style="font-size:16.5px; font-weight:800; margin:0 0 6px;">📅 Book Therapist Appointment for Parent</h2>
        <p style="font-size:13px; color:#6b6c7e; margin:0 0 16px;">Enter any therapist, hospital, or private clinic details below. Once booked, the confirmation is automatically emailed to the parent and added to their AESS portal.</p>

        @if (empty($parentOptions))
            <div class="aess-alert aess-alert-error" style="margin:0;">No registered parent accounts found in the database yet.</div>
        @else
            <form method="POST" action="{{ route('admin.appointments.store') }}">
                @csrf

                <div class="apt-sync-banner">
                    <span>📧 <strong>Auto Email Sync:</strong> <span id="selectedParentEmailPreview">Select a parent to preview recipient email</span></span>
                    <span style="font-size:12px; color:#4662a3;">Also synced to Parent Portal Notifications</span>
                </div>

                <div class="apt-grid-3">
                    <div class="apt-field">
                        <label for="aptParent">Parent Account *</label>
                        <select id="aptParent" name="user_id" class="apt-select" required>
                            <option value="">-- Select Parent --</option>
                            @foreach ($parentOptions as $po)
                                <option value="{{ $po['user_id'] }}"
                                        {{ (int) old('user_id', $preselect['user_id']) === $po['user_id'] ? 'selected' : '' }}>
                                    {{ $po['full_name'] }} ({{ $po['email'] }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="apt-field">
                        <label for="aptChild">Child Profile</label>
                        <select id="aptChild" name="child_id" class="apt-select">
                            <option value="">-- Select Child (Optional) --</option>
                        </select>
                    </div>

                    <div class="apt-field">
                        <label for="aptReport">Link Screening Report (Optional)</label>
                        <select id="aptReport" name="report_id" class="apt-select">
                            <option value="">-- None --</option>
                        </select>
                    </div>
                </div>

                <div class="apt-grid-3">
                    <div class="apt-field">
                        <label for="aptTherapistName">Therapist / Specialist Name *</label>
                        <input id="aptTherapistName" type="text" name="therapist_name" list="therapistSuggestions"
                               class="apt-input" required value="{{ old('therapist_name') }}"
                               placeholder="e.g. Dr. Nurul Aina / Any Therapist Name">
                        <datalist id="therapistSuggestions">
                            <option value="Dr. Nurul Aina (Developmental Pediatrician)">
                            <option value="Ms. Lim Wei Ling (Speech-Language Therapist)">
                            <option value="Mr. Ahmad Farid (Occupational Therapist)">
                            <option value="Dr. Priya Subramaniam (Child Clinical Psychologist)">
                            <option value="Ms. Hannah Tan (ABA Behavioral Therapist)">
                        </datalist>
                    </div>

                    <div class="apt-field">
                        <label for="aptSpecialty">Specialty / Therapy Type *</label>
                        <select id="aptSpecialty" name="therapist_specialty" class="apt-select" required>
                            @php
                                $specialties = [
                                    'Speech-Language Therapist',
                                    'Occupational Therapist',
                                    'Clinical Child Psychologist',
                                    'Developmental Pediatrician',
                                    'ABA / Behavioral Therapist',
                                    'Early Intervention Specialist',
                                    'Special Education Consultant',
                                ];
                                $oldSpec = old('therapist_specialty', 'Speech-Language Therapist');
                            @endphp
                            @foreach ($specialties as $sp)
                                <option value="{{ $sp }}" {{ $oldSpec === $sp ? 'selected' : '' }}>{{ $sp }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="apt-field">
                        <label for="aptClinicName">Clinic / Hospital / Center Name *</label>
                        <input id="aptClinicName" type="text" name="clinic_name" class="apt-input" required
                               value="{{ old('clinic_name') }}"
                               placeholder="e.g. Hospital Sultan Ismail / NASOM Center / Private Clinic">
                    </div>
                </div>

                <div class="apt-grid-3">
                    <div class="apt-field">
                        <label for="aptDate">Appointment Date *</label>
                        <input id="aptDate" type="date" name="appointment_date" class="apt-input" required
                               value="{{ old('appointment_date', now()->addDays(3)->format('Y-m-d')) }}">
                    </div>

                    <div class="apt-field">
                        <label for="aptTime">Appointment Time *</label>
                        <input id="aptTime" type="time" name="appointment_time" class="apt-input" required
                               value="{{ old('appointment_time', '10:00') }}">
                    </div>

                    <div class="apt-field">
                        <label for="aptMode">Session Mode *</label>
                        <select id="aptMode" name="appointment_mode" class="apt-select" required>
                            <option value="In-Person" {{ old('appointment_mode', 'In-Person') === 'In-Person' ? 'selected' : '' }}>🏥 In-Person Visit</option>
                            <option value="Online" {{ old('appointment_mode') === 'Online' ? 'selected' : '' }}>💻 Online Consultation</option>
                        </select>
                    </div>
                </div>

                <div class="apt-grid-3">
                    <div class="apt-field">
                        <label for="aptAddress">Clinic Address / Online Meeting Link</label>
                        <input id="aptAddress" type="text" name="clinic_address" class="apt-input"
                               value="{{ old('clinic_address') }}"
                               placeholder="Address, room number, or Google Meet/Zoom link">
                    </div>

                    <div class="apt-field">
                        <label for="aptTherapistPhone">Therapist / Clinic Phone (Optional)</label>
                        <input id="aptTherapistPhone" type="text" name="therapist_phone" class="apt-input"
                               value="{{ old('therapist_phone') }}"
                               placeholder="e.g. 07-356 5000">
                    </div>

                    <div class="apt-field">
                        <label for="aptTherapistEmail">Therapist Email (Optional)</label>
                        <input id="aptTherapistEmail" type="email" name="therapist_email" class="apt-input"
                               value="{{ old('therapist_email') }}"
                               placeholder="therapist@clinic.com (optional)">
                    </div>
                </div>

                <div class="apt-field" style="margin-bottom:14px;">
                    <label for="aptNotes">Referral Notes / What Parent Should Bring</label>
                    <textarea id="aptNotes" name="notes" class="apt-textarea" placeholder="e.g. Please bring child's MyKad, M-CHAT-R screening report, and arrive 15 minutes early...">{{ old('notes') }}</textarea>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap;">
                    <label style="display:inline-flex; align-items:center; gap:8px; font-size:13px; font-weight:600; color:#444; cursor:pointer;">
                        <input type="checkbox" name="notify_therapist" value="1" {{ old('notify_therapist') ? 'checked' : '' }}>
                        Also send referral email copy to Therapist Email (if entered)
                    </label>

                    <button type="submit" class="aess-btn aess-btn-primary">
                        📅 Book Appointment &amp; Notify Parent Email
                    </button>
                </div>
            </form>
        @endif
    </section>

    {{-- Booked Appointments Directory --}}
    <section class="aess-card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px;">
            <h2 style="font-size:16px; font-weight:800; margin:0;">📋 Booked Therapist Appointments ({{ count($appointments) }})</h2>

            <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <form method="GET" action="{{ route('admin.appointments') }}" class="apt-filter-bar" style="margin:0;">
                    <input type="text" name="search" class="apt-input" style="width:220px; height:36px;"
                           value="{{ $filters['search'] }}" placeholder="Search ref, parent, child, therapist...">
                    <select name="status" class="apt-select" style="width:130px; height:36px;">
                        <option value="">All Status</option>
                        <option value="Scheduled" {{ $filters['status'] === 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="Completed" {{ $filters['status'] === 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Cancelled" {{ $filters['status'] === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="aess-btn aess-btn-primary" style="height:36px; padding:0 14px; font-size:12.5px;">Filter</button>
                    @if ($filters['search'] || $filters['status'])
                        <a href="{{ route('admin.appointments') }}" class="aess-btn aess-btn-white" style="height:36px; padding:0 12px; font-size:12.5px;">Reset</a>
                    @endif
                </form>

                <form id="bulkDeleteAptsForm" method="POST" action="{{ route('admin.appointments.bulk-delete') }}" style="margin:0;"
                      onsubmit="return confirm('Delete the selected therapist appointment(s) permanently?');">
                    @csrf
                    <button type="submit" id="bulkDeleteAptsBtn" disabled
                            class="aess-btn" style="background:#ffe5e5; color:#c92a2a; height:36px; padding:0 14px; font-size:12.5px; opacity:0.55; cursor:not-allowed;">
                        🗑️ Delete Selected (<span id="selectedAptsCount">0</span>)
                    </button>
                </form>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="aess-table">
                <thead>
                    <tr>
                        <th style="width:36px;"><input type="checkbox" id="selectAllApts" aria-label="Select all appointments"></th>
                        <th>Ref &amp; Schedule</th>
                        <th>Parent &amp; Child</th>
                        <th>Therapist &amp; Clinic</th>
                        <th>Email Sync</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $a)
                        @php
                            $stClass = $a['status'] === 'Completed' ? 'st-completed' : ($a['status'] === 'Cancelled' ? 'st-cancelled' : 'st-scheduled');
                            $timeLabel = \Carbon\Carbon::createFromFormat('H:i', $a['appointment_time'])->format('h:i A');
                        @endphp
                        <tr>
                            <td>
                                <input type="checkbox" class="apt-row-chk" name="appointment_ids[]" value="{{ $a['appointment_id'] }}" form="bulkDeleteAptsForm" aria-label="Select {{ $a['booking_code'] }}">
                            </td>
                            <td>
                                <div style="font-family:monospace; font-size:12px; font-weight:700; color:#4337c8;">{{ $a['booking_code'] }}</div>
                                <div style="font-weight:700; margin-top:2px;">{{ \Carbon\Carbon::parse($a['appointment_date'])->format('d M Y') }} · {{ $timeLabel }}</div>
                                <div style="font-size:11.5px; color:#6b6c7d;">{{ $a['appointment_mode'] }}</div>
                            </td>
                            <td>
                                <strong>{{ $a['child_name'] }}</strong>
                                <div style="font-size:12px;">
                                    <a href="{{ route('admin.parents.show', ['userId' => $a['user_id']]) }}" style="color:#3a32a8; font-weight:600; text-decoration:none;">{{ $a['parent_name'] }}</a>
                                </div>
                                <div style="font-size:11.5px; color:#777;">{{ $a['parent_email'] }}</div>
                            </td>
                            <td>
                                <strong>{{ $a['therapist_name'] }}</strong>
                                <div style="font-size:12px; color:#5b4ef5; font-weight:600;">{{ $a['therapist_specialty'] }}</div>
                                <div style="font-size:12px; color:#555;">{{ $a['clinic_name'] }}</div>
                                @if ($a['clinic_address'])
                                    <div style="font-size:11.5px; color:#777;">{{ $a['clinic_address'] }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($a['email_sent'])
                                    <span class="apt-status-pill mail-ok">✓ Email Sent</span>
                                    @if ($a['email_sent_at'])
                                        <div style="font-size:11px; color:#777; margin-top:3px;">{{ \Carbon\Carbon::parse($a['email_sent_at'])->format('d/m H:i') }}</div>
                                    @endif
                                @else
                                    <span class="apt-status-pill mail-no">Pending Mail</span>
                                @endif
                            </td>
                            <td>
                                <span class="apt-status-pill {{ $stClass }}">{{ $a['status'] }}</span>
                            </td>
                            <td style="white-space:nowrap;">
                                <form method="POST" action="{{ route('admin.appointments.status', ['appointmentId' => $a['appointment_id']]) }}" style="display:inline-flex; gap:4px; align-items:center; margin-right:6px;">
                                    @csrf
                                    <select name="status" class="apt-select" style="width:108px; padding:4px 6px; font-size:12px; height:30px;">
                                        <option value="Scheduled" {{ $a['status'] === 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="Completed" {{ $a['status'] === 'Completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="Cancelled" {{ $a['status'] === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit" class="aess-btn aess-btn-white" style="padding:4px 9px; font-size:11.5px; height:30px;">Save</button>
                                </form>

                                <form method="POST" action="{{ route('admin.appointments.resend', ['appointmentId' => $a['appointment_id']]) }}" style="display:inline; margin-right:4px;">
                                    @csrf
                                    <button type="submit" class="aess-btn aess-btn-white" style="padding:4px 9px; font-size:11.5px; height:30px; color:#4b3fe0;" title="Resend Email to Parent">📧 Resend</button>
                                </form>

                                <form method="POST" action="{{ route('admin.appointments.delete', ['appointmentId' => $a['appointment_id']]) }}" style="display:inline;"
                                      onsubmit="return confirm('Delete appointment {{ $a['booking_code'] }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="aess-btn aess-btn-white" style="padding:4px 8px; font-size:11.5px; height:30px; color:#c92a2a; border-color:#f5c2c2;" title="Delete Appointment">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:#888; padding:28px;">No therapist appointments booked yet. Use the form above to book one and notify the parent.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function() {
        const parents = @json($parentOptions);
        const parentSelect = document.getElementById('aptParent');
        const childSelect = document.getElementById('aptChild');
        const reportSelect = document.getElementById('aptReport');
        const emailPreview = document.getElementById('selectedParentEmailPreview');

        if (!parentSelect) return;

        const preChildId = {{ (int) old('child_id', $preselect['child_id']) }};
        const preReportId = @json((string) old('report_id', $preselect['report_id']));

        function populateDependent(usePreselect) {
            const uid = parseInt(parentSelect.value || '0', 10);
            const found = parents.find((p) => p.user_id === uid);

            childSelect.innerHTML = '<option value="">-- Select Child (Optional) --</option>';
            reportSelect.innerHTML = '<option value="">-- None --</option>';

            if (!found) {
                emailPreview.textContent = 'Select a parent to preview recipient email';
                return;
            }

            emailPreview.textContent = `Confirmation email will be sent to ${found.email} (${found.full_name})`;

            (found.children || []).forEach((c, idx) => {
                const opt = document.createElement('option');
                opt.value = c.child_id;
                opt.textContent = c.child_name + (c.mykad ? ` (${c.mykad})` : '');
                if ((usePreselect && preChildId && c.child_id === preChildId) || (!preChildId && idx === 0)) {
                    opt.selected = true;
                }
                childSelect.appendChild(opt);
            });

            (found.screenings || []).forEach((s) => {
                const opt = document.createElement('option');
                opt.value = s.report_id;
                opt.textContent = `${s.report_id} · ${s.child_name} (${s.risk_level} Risk, ${s.date})`;
                if (usePreselect && preReportId && s.report_id === preReportId) {
                    opt.selected = true;
                }
                reportSelect.appendChild(opt);
            });
        }

        parentSelect.addEventListener('change', () => populateDependent(false));
        populateDependent(true);

        const selectAll = document.getElementById('selectAllApts');
        const delBtn = document.getElementById('bulkDeleteAptsBtn');
        const countEl = document.getElementById('selectedAptsCount');
        const rows = Array.from(document.querySelectorAll('.apt-row-chk'));
        if (selectAll && delBtn && rows.length) {
            function syncApts() {
                const checked = rows.filter((c) => c.checked).length;
                countEl.textContent = checked;
                delBtn.disabled = checked === 0;
                delBtn.style.opacity = checked === 0 ? '0.55' : '1';
                delBtn.style.cursor = checked === 0 ? 'not-allowed' : 'pointer';
                selectAll.checked = checked > 0 && checked === rows.length;
            }
            selectAll.addEventListener('change', () => {
                rows.forEach((c) => { c.checked = selectAll.checked; });
                syncApts();
            });
            rows.forEach((c) => c.addEventListener('change', syncApts));
        }
    })();
</script>
@endpush
