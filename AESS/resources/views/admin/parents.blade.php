@extends('layouts.admin', ['activeNav' => 'parents'])

@section('title', 'Parents Info | AESS')

@push('styles')
<style>
    .pi-kpi-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
    .pi-kpi-box { background: #fff; border-radius: 14px; padding: 18px 20px; border: 1px solid #ecebf2; box-shadow: var(--shadow-card); }
    .pi-kpi-label { font-size: 12px; font-weight: 700; color: #6e6f7f; text-transform: uppercase; letter-spacing: 0.4px; }
    .pi-kpi-val { font-size: 30px; font-weight: 800; color: #1b1c26; margin: 6px 0 2px; }
    .pi-filter-card { background: #fff; border-radius: 14px; padding: 16px 20px; border: 1px solid #ecebf2; box-shadow: var(--shadow-card); margin-bottom: 18px; }
    .pi-filter-grid { display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 10px; align-items: end; }
    .pi-field label { display: block; font-size: 11.5px; font-weight: 700; color: #5c5c6b; margin-bottom: 5px; }
    .pi-input, .pi-select {
        width: 100%; height: 39px; padding: 0 12px; border-radius: 9px;
        border: 1px solid #dcdbe6; background: #fbfbfe; font-family: inherit;
        font-size: 13px; color: #222;
    }
    .pi-child-pill {
        display: inline-flex; align-items: center; gap: 5px;
        background: #f1effe; color: #4337c8; border-radius: 999px;
        padding: 3px 10px; font-size: 11.5px; font-weight: 700; margin: 2px 4px 2px 0;
    }
    .status-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
    .status-ok { background: #ddf8e4; color: #1b7a3d; }
    .status-warn { background: #fff2c6; color: #9e6b00; }
    .status-muted { background: #eef0f6; color: #676a7a; }
    @media (max-width: 960px) { .pi-kpi-4 { grid-template-columns: repeat(2, 1fr); } .pi-filter-grid { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 600px) { .pi-kpi-4, .pi-filter-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="aess-breadcrumb"><span>NGO</span> <span>/</span> <span>Parents info</span></div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">Parents info</h1>
            <p class="aess-page-subtitle">View every registered parent's account, BPPOKU profile, linked children, and screening history</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="aess-btn aess-btn-back">← Back</a>
    </div>

    @if (session('success'))
        <div class="aess-alert aess-alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="aess-alert aess-alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="pi-kpi-4">
        <div class="pi-kpi-box">
            <div class="pi-kpi-label">Registered Parents</div>
            <div class="pi-kpi-val">{{ $summary['total_parents'] }}</div>
            <div style="font-size:12px; color:#5b4ef5; font-weight:600;">Active parent accounts</div>
        </div>
        <div class="pi-kpi-box">
            <div class="pi-kpi-label">BPPOKU Completed</div>
            <div class="pi-kpi-val">{{ $summary['completed_profiles'] }}</div>
            <div style="font-size:12px; color:#1b7a3d; font-weight:600;">Submitted profile records</div>
        </div>
        <div class="pi-kpi-box">
            <div class="pi-kpi-label">Registered Children</div>
            <div class="pi-kpi-val">{{ $summary['total_children'] }}</div>
            <div style="font-size:12px; color:#4f5460; font-weight:600;">Linked child profiles</div>
        </div>
        <div class="pi-kpi-box">
            <div class="pi-kpi-label">High Risk Families</div>
            <div class="pi-kpi-val" style="color:#c92a2a;">{{ $summary['parents_with_high_risk'] }}</div>
            <div style="font-size:12px; color:#c92a2a; font-weight:600;">Needs NGO follow-up</div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.parents') }}" class="pi-filter-card">
        <div class="pi-filter-grid">
            <div class="pi-field">
                <label for="piSearch">Search Parent or Child</label>
                <input id="piSearch" type="text" name="search" class="pi-input"
                       value="{{ $filters['search'] }}"
                       placeholder="Parent name, email, phone, state, child name or MyKad...">
            </div>

            <div class="pi-field">
                <label for="piProfileStatus">BPPOKU Profile</label>
                <select id="piProfileStatus" name="profile_status" class="pi-select">
                    <option value="">All Statuses</option>
                    <option value="completed" {{ $filters['profile_status'] === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="incomplete" {{ $filters['profile_status'] === 'incomplete' ? 'selected' : '' }}>Not Submitted</option>
                </select>
            </div>

            <div class="pi-field">
                <label for="piRisk">Latest Screening Risk</label>
                <select id="piRisk" name="risk" class="pi-select">
                    <option value="">All Risk Levels</option>
                    <option value="High" {{ strcasecmp($filters['risk'], 'High') === 0 ? 'selected' : '' }}>🔴 High Risk</option>
                    <option value="Moderate" {{ strcasecmp($filters['risk'], 'Moderate') === 0 ? 'selected' : '' }}>🟡 Moderate Risk</option>
                    <option value="Low" {{ strcasecmp($filters['risk'], 'Low') === 0 ? 'selected' : '' }}>🟢 Low Risk</option>
                    <option value="none" {{ $filters['risk'] === 'none' ? 'selected' : '' }}>No Screening Yet</option>
                </select>
            </div>

            <div style="display:flex; gap:8px;">
                <button type="submit" class="aess-btn aess-btn-primary" style="height:39px; padding:0 16px; font-size:13px;">Search</button>
                <a href="{{ route('admin.parents') }}" class="aess-btn aess-btn-white" style="height:39px; padding:0 12px; font-size:13px;">Reset</a>
            </div>
        </div>
    </form>

    <section class="aess-card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px;">
            <div>
                <h2 style="font-size:16px; font-weight:800; margin:0 0 4px;">👪 Registered Parents Directory ({{ count($parents) }})</h2>
                <span style="font-size:12.5px; color:#6b6c7e;">Select parents to delete or click "View Full Info" to inspect complete details</span>
            </div>

            <form id="bulkDeleteParentsForm" method="POST" action="{{ route('admin.parents.bulk-delete') }}" style="margin:0;"
                  onsubmit="return confirm('Delete selected parent account(s) AND all their children, BPPOKU profiles, screenings, and appointments permanently?');">
                @csrf
                <button type="submit" id="bulkDeleteParentsBtn" disabled
                        class="aess-btn" style="background:#ffe5e5; color:#c92a2a; padding:8px 14px; font-size:12.5px; opacity:0.55; cursor:not-allowed;">
                    🗑️ Delete Selected (<span id="selectedParentsCount">0</span>)
                </button>
            </form>
        </div>

        <div style="overflow-x:auto;">
            <table class="aess-table">
                <thead>
                    <tr>
                        <th style="width:36px;"><input type="checkbox" id="selectAllParents" aria-label="Select all parents"></th>
                        <th>Parent</th>
                        <th>Contact &amp; Location</th>
                        <th>Linked Children</th>
                        <th>BPPOKU Profile</th>
                        <th>Screenings &amp; Risk</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($parents as $p)
                        <tr>
                            <td>
                                <input type="checkbox" class="parent-row-chk" name="user_ids[]" value="{{ $p['user_id'] }}" form="bulkDeleteParentsForm" aria-label="Select {{ $p['full_name'] }}">
                            </td>
                            <td>
                                <strong>{{ $p['full_name'] }}</strong>
                                <div style="font-size:12px; color:#6b6c7d;">{{ $p['email'] }}</div>
                                <div style="font-size:11px; color:#8f91a2;">ID #{{ $p['user_id'] }} · Joined {{ $p['created_at'] ? \Carbon\Carbon::parse($p['created_at'])->format('d M Y') : '-' }}</div>
                            </td>
                            <td>
                                <div style="font-weight:600;">{{ $p['phone'] }}</div>
                                @if ($p['city'] || $p['state'])
                                    <div style="font-size:12px; color:#6b6c7d;">{{ implode(', ', array_filter([$p['city'], $p['state']])) }}</div>
                                @else
                                    <div style="font-size:12px; color:#9a9cae;">Location not set</div>
                                @endif
                            </td>
                            <td>
                                @forelse ($p['children'] as $c)
                                    <span class="pi-child-pill">👶 {{ $c['child_name'] }} ({{ $c['age'] }})</span>
                                @empty
                                    <span style="font-size:12.5px; color:#8f91a2;">No child profile yet</span>
                                @endforelse
                            </td>
                            <td>
                                @if ($p['bppoku_completed'])
                                    <span class="status-pill status-ok">✓ Completed</span>
                                @else
                                    <span class="status-pill status-warn">Not Submitted</span>
                                @endif
                            </td>
                            <td>
                                @if ($p['screenings_count'] > 0)
                                    @php
                                        $lvl = strtolower($p['latest_risk'] ?? 'low');
                                        $cls = $lvl === 'high' ? 'risk-high' : ($lvl === 'moderate' ? 'risk-moderate' : 'risk-low');
                                    @endphp
                                    <span class="risk-badge {{ $cls }}">{{ $p['latest_risk'] }}</span>
                                    <div style="font-size:11.5px; color:#6b6c7d; margin-top:4px;">{{ $p['screenings_count'] }} {{ $p['screenings_count'] === 1 ? 'report' : 'reports' }}</div>
                                @else
                                    <span class="status-pill status-muted">No screenings</span>
                                @endif
                            </td>
                            <td style="white-space:nowrap;">
                                <a href="{{ route('admin.parents.show', ['userId' => $p['user_id']]) }}" class="aess-btn aess-btn-primary" style="padding:7px 14px; font-size:12.5px; margin-right:6px;">View Full Info →</a>
                                <form method="POST" action="{{ route('admin.parents.delete', ['userId' => $p['user_id']]) }}" style="display:inline;"
                                      onsubmit="return confirm('Delete parent {{ addslashes($p['full_name']) }} and all linked children, screenings, and appointments?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="aess-btn aess-btn-white" style="padding:7px 10px; font-size:12.5px; color:#c92a2a; border-color:#f5c2c2;" title="Delete Parent">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:#888; padding:28px;">No parent accounts match your search filter.</td>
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
        const selectAll = document.getElementById('selectAllParents');
        const btn = document.getElementById('bulkDeleteParentsBtn');
        const countEl = document.getElementById('selectedParentsCount');
        const rows = Array.from(document.querySelectorAll('.parent-row-chk'));
        if (!selectAll || !btn || !rows.length) return;

        function syncState() {
            const checked = rows.filter((c) => c.checked).length;
            countEl.textContent = checked;
            btn.disabled = checked === 0;
            btn.style.opacity = checked === 0 ? '0.55' : '1';
            btn.style.cursor = checked === 0 ? 'not-allowed' : 'pointer';
            selectAll.checked = checked > 0 && checked === rows.length;
        }

        selectAll.addEventListener('change', () => {
            rows.forEach((c) => { c.checked = selectAll.checked; });
            syncState();
        });
        rows.forEach((c) => c.addEventListener('change', syncState));
    })();
</script>
@endpush
