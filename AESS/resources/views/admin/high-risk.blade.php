@extends('layouts.admin', ['activeNav' => 'high-risk'])

@section('title', 'High Risk Children | AESS')

@section('content')
    <div class="aess-breadcrumb"><span>NGO</span> <span>/</span> <span>High risk children</span></div>

    <div class="aess-page-header">
        <div>
            <h1 class="aess-page-title">🔴 HIGH RISK CHILDREN</h1>
            <p class="aess-page-subtitle">NGO Admin Panel</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="aess-btn aess-btn-back">← Back</a>
    </div>

    <div style="background:#ffe4e2; color:#b82520; padding:18px 24px; border-radius:14px; font-size:17px; font-weight:800; margin-bottom:22px;">
        🚨 {{ count($highRisk) }} {{ count($highRisk) === 1 ? 'child needs' : 'children need' }} immediate action
    </div>

    <section class="aess-card">
        <h2 style="font-size:17px; font-weight:800; margin:0 0 18px;">URGENT</h2>
        <div style="overflow-x:auto;">
            <table class="aess-table">
                <thead>
                    <tr>
                        <th>Name</th><th>Age</th><th>Risk Level</th><th>Parent</th><th>Date</th><th>Score</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($highRisk as $item)
                        <tr>
                            <td><strong>{{ $item['child_name'] }}</strong></td>
                            <td>{{ $item['age'] }}</td>
                            <td><span class="risk-badge risk-high">High</span></td>
<<<<<<< Updated upstream
                            <td>
                                @if (!empty($item['user_id']))
                                    <a href="{{ route('admin.parents.show', ['userId' => $item['user_id']]) }}" style="color:#3a32a8; font-weight:600; text-decoration:none;">{{ $item['parent_name'] }}</a>
                                @else
                                    {{ $item['parent_name'] }}
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item['date'])->format('d/m/Y') }}</td>
                            <td><strong>{{ $item['score'] }}/20</strong></td>
                            <td style="white-space:nowrap;">
                                <a href="{{ route('admin.reports.show', ['reportId' => $item['report_id']]) }}" style="color:#5b4ef5; font-weight:700; text-decoration:none; margin-right:10px;">Inspect →</a>
                                @if (!empty($item['user_id']))
                                    <a href="{{ route('admin.appointments', ['user_id' => $item['user_id'], 'child_id' => $item['child_id'] ?? 0, 'report_id' => $item['report_id']]) }}" style="background:#e8e6ff; color:#4337c8; padding:4px 9px; border-radius:7px; font-size:11.5px; font-weight:700; text-decoration:none;">🩺 Book Therapist</a>
                                @endif
                            </td>
=======
                            <td>{{ $item['parent_name'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['date'])->format('d/m/Y') }}</td>
                            <td><strong>{{ $item['score'] }}/20</strong></td>
                            <td><a href="{{ route('admin.reports.show', ['reportId' => $item['report_id']]) }}" style="color:#5b4ef5; font-weight:700; text-decoration:none;">Inspect →</a></td>
>>>>>>> Stashed changes
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center; color:#888; padding:24px;">No high risk cases currently recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="display:flex; justify-content:flex-end; margin-top:22px;">
            <a href="{{ route('admin.reports.export', ['risk' => 'High']) }}" class="aess-btn" style="background:#ffe4e2; color:#b82520;">📄 Export High Risk List</a>
        </div>
    </section>
@endsection
