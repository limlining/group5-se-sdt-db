<?php

namespace App\Http\Controllers;

use App\Services\AessDataStore;
<<<<<<< Updated upstream
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
=======
use Illuminate\Http\Request;
>>>>>>> Stashed changes
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AdminDashboardController extends Controller
{
    private function checkAdmin()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }
        return null;
    }

    private function summarize(array $screenings): array
    {
        $high = 0;
        $moderate = 0;
        $low = 0;
        $referred = 0;
        $highNeedReferral = 0;
<<<<<<< Updated upstream
        $scoreSum = 0;

        foreach ($screenings as $s) {
            $lvl = strtolower($s['risk_level'] ?? 'low');
            $scoreSum += (int) ($s['score'] ?? 0);

=======

        foreach ($screenings as $s) {
            $lvl = strtolower($s['risk_level'] ?? 'low');
>>>>>>> Stashed changes
            if ($lvl === 'high') {
                $high++;
                if (empty($s['referred'])) {
                    $highNeedReferral++;
                }
            } elseif ($lvl === 'moderate') {
                $moderate++;
            } else {
                $low++;
            }
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
            if (!empty($s['referred'])) {
                $referred++;
            }
        }

<<<<<<< Updated upstream
        $total = count($screenings);

=======
>>>>>>> Stashed changes
        return [
            'high' => $high,
            'moderate' => $moderate,
            'low' => $low,
<<<<<<< Updated upstream
            'total' => $total,
            'referred' => $referred,
            'pending' => max(0, $total - $referred),
            'high_need_referral' => $highNeedReferral,
            'avg_score' => $total > 0 ? round($scoreSum / $total, 1) : 0.0,
        ];
    }

    private function filterScreenings(array $screenings, Request $request, bool $exceptionMode = false): array
    {
        $search = trim((string) $request->query('search', ''));
        $risk = trim((string) $request->query('risk', ''));
        $month = trim((string) $request->query('month', ''));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));
        $pendingOnly = $request->boolean('pending_only');

        return array_values(array_filter($screenings, function ($s) use ($search, $risk, $month, $dateFrom, $dateTo, $exceptionMode, $pendingOnly) {
            $lvl = strtolower($s['risk_level'] ?? 'low');

            if ($exceptionMode && !in_array($lvl, ['high', 'moderate'], true)) {
                return false;
            }

            if ($exceptionMode && $pendingOnly && !empty($s['referred'])) {
                return false;
            }

            if ($risk !== '' && strtolower($risk) !== $lvl) {
                return false;
            }

            $date = (string) ($s['date'] ?? '');
            if ($month !== '' && preg_match('/^\d{4}-\d{2}$/', $month) && !str_starts_with($date, $month)) {
                return false;
            }
            if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) && $date < $dateFrom) {
                return false;
            }
            if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo) && $date > $dateTo) {
                return false;
            }

            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(implode(' ', [
                    $s['report_id'] ?? '',
                    $s['child_name'] ?? '',
                    $s['mykad'] ?? '',
                    $s['parent_name'] ?? '',
                    $s['parent_email'] ?? '',
                    $s['parent_phone'] ?? '',
                ]));
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        }));
    }

    private function buildControlBreakGroups(array $records, string $groupBy = 'risk'): array
    {
        $buckets = [];

        if ($groupBy === 'month') {
            foreach ($records as $r) {
                $d = (string) ($r['date'] ?? '');
                $key = preg_match('/^\d{4}-\d{2}/', $d) ? substr($d, 0, 7) : 'Unknown';
                $label = $key !== 'Unknown'
                    ? Carbon::createFromFormat('Y-m', $key)->format('F Y')
                    : 'Undated';
                $buckets[$key]['key'] = $key;
                $buckets[$key]['label'] = $label;
                $buckets[$key]['badge_class'] = 'group-neutral';
                $buckets[$key]['items'][] = $r;
            }
            krsort($buckets);
        } else {
            $order = [
                'High' => ['label' => 'High Risk Cases (Urgent Follow-Up)', 'badge_class' => 'risk-high'],
                'Moderate' => ['label' => 'Moderate Risk Cases (Caution / Monitoring)', 'badge_class' => 'risk-moderate'],
                'Low' => ['label' => 'Low Risk Cases (Routine Development)', 'badge_class' => 'risk-low'],
            ];

            foreach ($order as $lvl => $meta) {
                $matched = array_values(array_filter($records, fn ($r) => strcasecmp($r['risk_level'] ?? '', $lvl) === 0));
                if (!empty($matched)) {
                    $buckets[$lvl] = [
                        'key' => $lvl,
                        'label' => $meta['label'],
                        'badge_class' => $meta['badge_class'],
                        'items' => $matched,
                    ];
                }
            }
        }

        $groups = [];
        foreach ($buckets as $g) {
            $items = $g['items'];
            $count = count($items);
            $scoreSum = array_sum(array_map(fn ($i) => (int) ($i['score'] ?? 0), $items));
            $referredCount = count(array_filter($items, fn ($i) => !empty($i['referred'])));

            $g['count'] = $count;
            $g['avg_score'] = $count > 0 ? round($scoreSum / $count, 1) : 0.0;
            $g['referred_count'] = $referredCount;
            $g['pending_count'] = max(0, $count - $referredCount);
            $groups[] = $g;
        }

        return $groups;
    }

    private function buildRiskSummary(array $records): array
    {
        $total = count($records);
        $levels = ['High', 'Moderate', 'Low'];
        $rows = [];

        foreach ($levels as $lvl) {
            $matched = array_values(array_filter($records, fn ($r) => strcasecmp($r['risk_level'] ?? '', $lvl) === 0));
            $count = count($matched);
            $scoreSum = array_sum(array_map(fn ($i) => (int) ($i['score'] ?? 0), $matched));
            $referred = count(array_filter($matched, fn ($i) => !empty($i['referred'])));

            $rows[] = [
                'risk_level' => $lvl,
                'count' => $count,
                'pct' => $total > 0 ? round(($count / $total) * 100, 1) : 0.0,
                'avg_score' => $count > 0 ? round($scoreSum / $count, 1) : 0.0,
                'referred' => $referred,
                'pending' => max(0, $count - $referred),
            ];
        }

        return $rows;
    }

    private function buildMonthlySummary(array $records): array
    {
        $byMonth = [];

        foreach ($records as $r) {
            $d = (string) ($r['date'] ?? '');
            $ym = preg_match('/^\d{4}-\d{2}/', $d) ? substr($d, 0, 7) : 'Unknown';
            if (!isset($byMonth[$ym])) {
                $byMonth[$ym] = [
                    'ym' => $ym,
                    'label' => $ym !== 'Unknown' ? Carbon::createFromFormat('Y-m', $ym)->format('F Y') : 'Undated',
                    'total' => 0,
                    'high' => 0,
                    'moderate' => 0,
                    'low' => 0,
                    'referred' => 0,
                    'score_sum' => 0,
                ];
            }
            $byMonth[$ym]['total']++;
            $byMonth[$ym]['score_sum'] += (int) ($r['score'] ?? 0);
            $lvl = strtolower($r['risk_level'] ?? 'low');
            if ($lvl === 'high') {
                $byMonth[$ym]['high']++;
            } elseif ($lvl === 'moderate') {
                $byMonth[$ym]['moderate']++;
            } else {
                $byMonth[$ym]['low']++;
            }
            if (!empty($r['referred'])) {
                $byMonth[$ym]['referred']++;
            }
        }

        krsort($byMonth);

        foreach ($byMonth as &$m) {
            $m['avg_score'] = $m['total'] > 0 ? round($m['score_sum'] / $m['total'], 1) : 0.0;
        }
        unset($m);

        return array_values($byMonth);
    }

    private function isBppokuCompleted(array $data): bool
    {
        foreach ($data as $val) {
            if (is_array($val) && count(array_filter($val)) > 0) {
                return true;
            }
            if (is_string($val) && trim($val) !== '') {
                return true;
            }
        }
        return false;
    }

=======
            'total' => count($screenings),
            'referred' => $referred,
            'high_need_referral' => $highNeedReferral,
        ];
    }

>>>>>>> Stashed changes
    public function dashboard()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

<<<<<<< Updated upstream
        $screenings = AessDataStore::getSharedScreenings();
        $stats = $this->summarize($screenings);
        $allAppointments = AessDataStore::getTherapistAppointments();
        $scheduledAppointments = count(array_filter($allAppointments, fn ($a) => ($a['status'] ?? '') === 'Scheduled'));
=======
        $screenings = AessDataStore::getScreenings();
        $stats = $this->summarize($screenings);
>>>>>>> Stashed changes

        return view('admin.dashboard', [
            'stats' => $stats,
            'screenings' => $screenings,
<<<<<<< Updated upstream
            'parentCount' => DB::table('users')->count(),
            'childCount' => DB::table('children')->count(),
            'scheduledAppointments' => $scheduledAppointments,
            'totalAppointments' => count($allAppointments),
=======
>>>>>>> Stashed changes
        ]);
    }

    public function reports(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

<<<<<<< Updated upstream
        $reportType = strtolower((string) $request->query('report_type', 'detailed'));
        if (!in_array($reportType, ['detailed', 'exception', 'summary'], true)) {
            $reportType = 'detailed';
        }

        $groupBy = strtolower((string) $request->query('group_by', 'risk'));
        if (!in_array($groupBy, ['risk', 'month'], true)) {
            $groupBy = 'risk';
        }

        $allScreenings = AessDataStore::getSharedScreenings();
        $filtered = $this->filterScreenings($allScreenings, $request, $reportType === 'exception');

        $filters = [
            'report_type' => $reportType,
            'group_by' => $groupBy,
            'search' => trim((string) $request->query('search', '')),
            'risk' => trim((string) $request->query('risk', '')),
            'month' => trim((string) $request->query('month', '')),
            'date_from' => trim((string) $request->query('date_from', '')),
            'date_to' => trim((string) $request->query('date_to', '')),
            'pending_only' => $request->boolean('pending_only'),
        ];

        $periodLabel = 'All Recorded Dates';
        if ($filters['date_from'] && $filters['date_to']) {
            $periodLabel = $filters['date_from'] === $filters['date_to']
                ? Carbon::parse($filters['date_from'])->format('d M Y')
                : Carbon::parse($filters['date_from'])->format('d M Y') . ' – ' . Carbon::parse($filters['date_to'])->format('d M Y');
        } elseif ($filters['date_from']) {
            $periodLabel = 'From ' . Carbon::parse($filters['date_from'])->format('d M Y');
        } elseif ($filters['date_to']) {
            $periodLabel = 'Up to ' . Carbon::parse($filters['date_to'])->format('d M Y');
        } elseif ($filters['month'] && preg_match('/^\d{4}-\d{2}$/', $filters['month'])) {
            $periodLabel = Carbon::createFromFormat('Y-m', $filters['month'])->format('F Y');
        }

        return view('admin.reports', [
            'reportType' => $reportType,
            'groupBy' => $groupBy,
            'filters' => $filters,
            'periodLabel' => $periodLabel,
            'screenings' => $filtered,
            'groupedRecords' => $this->buildControlBreakGroups($filtered, $reportType === 'exception' ? 'risk' : $groupBy),
            'riskSummary' => $this->buildRiskSummary($filtered),
            'monthlySummary' => $this->buildMonthlySummary($filtered),
            'stats' => $this->summarize($filtered),
            'overallStats' => $this->summarize($allScreenings),
=======
        $screenings = AessDataStore::getScreenings();
        $month = $request->query('month', '');

        $filtered = $screenings;
        if ($month && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $filtered = array_values(array_filter($screenings, fn ($s) => str_starts_with($s['date'] ?? '', $month)));
        }

        return view('admin.reports', [
            'screenings' => $filtered,
            'stats' => $this->summarize($filtered),
            'overallStats' => $this->summarize($screenings),
            'selectedMonth' => $month ?: now()->format('Y-m'),
            'isMonthFiltered' => !empty($month),
>>>>>>> Stashed changes
        ]);
    }

    public function charts()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

<<<<<<< Updated upstream
        $screenings = AessDataStore::getSharedScreenings();
=======
        $screenings = AessDataStore::getScreenings();
>>>>>>> Stashed changes

        return view('admin.reports-charts', [
            'stats' => $this->summarize($screenings),
        ]);
    }

    public function showReport(string $reportId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

<<<<<<< Updated upstream
        $report = AessDataStore::findSharedScreening($reportId);
=======
        $report = AessDataStore::findScreening($reportId);
>>>>>>> Stashed changes
        if (!$report) {
            return redirect()->route('admin.reports')->withErrors(['report' => 'Report not found.']);
        }

        $questions = AessDataStore::getQuestions();
<<<<<<< Updated upstream
        $history = array_values(array_filter(AessDataStore::getSharedScreenings(), function ($s) use ($report) {
=======
        $history = array_values(array_filter(AessDataStore::getScreenings(), function ($s) use ($report) {
>>>>>>> Stashed changes
            return ($s['child_name'] ?? '') === ($report['child_name'] ?? '');
        }));

        return view('admin.report-detail', [
            'report' => $report,
            'questions' => $questions,
            'history' => $history,
        ]);
    }

    public function contactParent(string $reportId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

<<<<<<< Updated upstream
        $report = AessDataStore::findSharedScreening($reportId);
=======
        $report = AessDataStore::findScreening($reportId);
>>>>>>> Stashed changes
        if (!$report) {
            return back()->withErrors(['email' => 'Report not found.']);
        }

        $parentEmail = $report['parent_email'] ?? '';
        if (!filter_var($parentEmail, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors(['email' => 'Parent email address is not available for this record.']);
        }

        try {
            $htmlBody = "
                <h2>AESS NGO Follow-up Notice</h2>
                <p>Hello " . e($report['parent_name']) . ",</p>
                <p>Our NGO team has reviewed the M-CHAT-R screening report (<strong>" . e($report['report_id']) . "</strong>) for <strong>" . e($report['child_name']) . "</strong>.</p>
                <p><strong>Result:</strong> " . e($report['risk_level']) . " Risk (Score: " . e($report['score']) . "/20)</p>
                <p><strong>Recommendation:</strong> " . e($report['recommendation']) . "</p>
                <p>Regards,<br>AESS NGO Admin Team</p>
            ";

            Mail::html($htmlBody, function ($message) use ($parentEmail, $report) {
                $message->to($parentEmail)
                    ->subject('AESS NGO Follow-up - Screening Report ' . $report['report_id']);
            });

            AessDataStore::markScreeningReferred($reportId);

            return back()->with('success', 'Follow-up email sent to ' . $parentEmail . '.');
        } catch (Throwable $e) {
            report($e);
            AessDataStore::markScreeningReferred($reportId);
            return back()->with('success', 'Referral notice recorded for ' . $parentEmail . '.');
        }
    }

    public function exportCsv(Request $request): StreamedResponse|\Illuminate\Http\RedirectResponse
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

<<<<<<< Updated upstream
        $reportType = strtolower((string) $request->query('report_type', 'detailed'));
        if (!in_array($reportType, ['detailed', 'exception', 'summary'], true)) {
            $reportType = 'detailed';
        }

        $allScreenings = AessDataStore::getSharedScreenings();
        $filtered = $this->filterScreenings($allScreenings, $request, $reportType === 'exception');

        $risk = trim((string) $request->query('risk', ''));
        $suffix = $risk ? ('-' . strtolower($risk) . '-risk') : ('-' . $reportType);
        $filename = 'aess-screening-report' . $suffix . '-' . now()->format('Ymd') . '.csv';

        if ($reportType === 'summary') {
            $riskSummary = $this->buildRiskSummary($filtered);
            $monthlySummary = $this->buildMonthlySummary($filtered);
            $stats = $this->summarize($filtered);

            return response()->streamDownload(function () use ($riskSummary, $monthlySummary, $stats) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['AESS NGO SUMMARY SCREENING REPORT', 'Generated: ' . now()->format('Y-m-d H:i')]);
                fputcsv($handle, []);
                fputcsv($handle, ['SUMMARY BY RISK LEVEL']);
                fputcsv($handle, ['Risk Level', 'Total Cases', 'Share (%)', 'Average Score (/20)', 'Referred', 'Pending Follow-Up']);
                foreach ($riskSummary as $r) {
                    fputcsv($handle, [$r['risk_level'], $r['count'], $r['pct'] . '%', $r['avg_score'], $r['referred'], $r['pending']]);
                }
                fputcsv($handle, ['GRAND TOTAL', $stats['total'], '100%', $stats['avg_score'], $stats['referred'], $stats['pending']]);
                fputcsv($handle, []);
                fputcsv($handle, ['MONTHLY SUMMARY']);
                fputcsv($handle, ['Month', 'Total Screened', 'High Risk', 'Moderate Risk', 'Low Risk', 'Avg Score', 'Referred']);
                foreach ($monthlySummary as $m) {
                    fputcsv($handle, [$m['label'], $m['total'], $m['high'], $m['moderate'], $m['low'], $m['avg_score'], $m['referred']]);
                }
                fclose($handle);
            }, $filename, ['Content-Type' => 'text/csv']);
        }

        return response()->streamDownload(function () use ($filtered) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Report ID', 'Child Name', 'MyKad', 'Age', 'Risk Level', 'Score', 'Parent Name', 'Parent Phone', 'Parent Email', 'Date', 'Referral Status']);
            foreach ($filtered as $s) {
=======
        $risk = $request->query('risk');
        $screenings = AessDataStore::getScreenings();
        if ($risk) {
            $screenings = array_values(array_filter($screenings, fn ($s) => strtolower($s['risk_level'] ?? '') === strtolower($risk)));
        }

        $filename = $risk ? ('aess-' . strtolower($risk) . '-risk-reports.csv') : 'aess-screening-reports.csv';

        return response()->streamDownload(function () use ($screenings) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Report ID', 'Child Name', 'MyKad', 'Age', 'Risk Level', 'Score', 'Parent Name', 'Parent Email', 'Date', 'Referred']);
            foreach ($screenings as $s) {
>>>>>>> Stashed changes
                fputcsv($handle, [
                    $s['report_id'] ?? '',
                    $s['child_name'] ?? '',
                    $s['mykad'] ?? '',
                    $s['age'] ?? '',
                    $s['risk_level'] ?? '',
                    ($s['score'] ?? 0) . '/20',
                    $s['parent_name'] ?? '',
<<<<<<< Updated upstream
                    $s['parent_phone'] ?? '-',
                    $s['parent_email'] ?? '',
                    $s['date'] ?? '',
                    !empty($s['referred']) ? 'Referred' : 'Pending',
=======
                    $s['parent_email'] ?? '',
                    $s['date'] ?? '',
                    !empty($s['referred']) ? 'Yes' : 'No',
>>>>>>> Stashed changes
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

<<<<<<< Updated upstream
    public function parents(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $users = DB::table('users')
            ->orderByDesc('user_id')
            ->get(['user_id', 'full_name', 'email', 'created_at', 'profile_setup_completed']);

        $profilesByUser = DB::table('parent_profiles')
            ->get(['user_id', 'profile_data', 'updated_at'])
            ->keyBy('user_id');

        $childrenByUser = DB::table('children')
            ->orderBy('child_id')
            ->get()
            ->groupBy('user_id');

        $allScreenings = AessDataStore::getSharedScreenings();
        $screeningsByUser = [];
        foreach ($allScreenings as $s) {
            $uid = (int) ($s['user_id'] ?? 0);
            if ($uid > 0) {
                $screeningsByUser[$uid][] = $s;
            }
        }

        $parents = [];
        $completedProfiles = 0;
        $totalChildren = 0;
        $parentsWithHighRisk = 0;

        foreach ($users as $u) {
            $uid = (int) $u->user_id;
            $rawProfile = $profilesByUser->get($uid);
            $profileData = [];
            if ($rawProfile && !empty($rawProfile->profile_data)) {
                $decoded = json_decode($rawProfile->profile_data, true);
                if (is_array($decoded)) {
                    $profileData = $decoded;
                }
            }

            $bppokuCompleted = $this->isBppokuCompleted($profileData);
            if ($bppokuCompleted) {
                $completedProfiles++;
            }

            $userChildren = [];
            foreach ($childrenByUser->get($uid, collect()) as $c) {
                $ageText = 'N/A';
                if (!empty($c->date_of_birth)) {
                    $years = Carbon::parse($c->date_of_birth)->age;
                    $ageText = $years . ' ' . ($years === 1 ? 'yr' : 'yrs');
                }
                $userChildren[] = [
                    'child_id' => (int) $c->child_id,
                    'child_name' => $c->child_name,
                    'mykad' => $c->mykad,
                    'date_of_birth' => $c->date_of_birth,
                    'age' => $ageText,
                    'favourite_item' => $c->favourite_item,
                    'communication_level' => $c->communication_level,
                ];
            }
            $totalChildren += count($userChildren);

            $userScreenings = $screeningsByUser[$uid] ?? [];
            $latestScreening = $userScreenings[0] ?? null;
            $hasHighRisk = false;
            foreach ($userScreenings as $us) {
                if (strtolower($us['risk_level'] ?? '') === 'high') {
                    $hasHighRisk = true;
                    break;
                }
            }
            if ($hasHighRisk) {
                $parentsWithHighRisk++;
            }

            $phone = trim((string) ($profileData['mobile_phone'] ?? ''));
            if ($phone === '') {
                $phone = trim((string) ($profileData['home_phone'] ?? ''));
            }

            $parents[] = [
                'user_id' => $uid,
                'full_name' => $u->full_name,
                'email' => $u->email,
                'created_at' => $u->created_at,
                'phone' => $phone !== '' ? $phone : '-',
                'city' => trim((string) ($profileData['city'] ?? '')),
                'state' => trim((string) ($profileData['state'] ?? '')),
                'bppoku_completed' => $bppokuCompleted,
                'profile_updated_at' => $rawProfile->updated_at ?? null,
                'children' => $userChildren,
                'screenings_count' => count($userScreenings),
                'latest_risk' => $latestScreening['risk_level'] ?? null,
                'latest_screening_date' => $latestScreening['date'] ?? null,
                'has_high_risk' => $hasHighRisk,
                'profile_data' => $profileData,
            ];
        }

        $search = trim((string) $request->query('search', ''));
        $profileFilter = trim((string) $request->query('profile_status', ''));
        $riskFilter = trim((string) $request->query('risk', ''));

        $filteredParents = array_values(array_filter($parents, function ($p) use ($search, $profileFilter, $riskFilter) {
            if ($profileFilter === 'completed' && !$p['bppoku_completed']) {
                return false;
            }
            if ($profileFilter === 'incomplete' && $p['bppoku_completed']) {
                return false;
            }

            if ($riskFilter !== '') {
                if ($riskFilter === 'none') {
                    if ($p['screenings_count'] > 0) {
                        return false;
                    }
                } elseif (strcasecmp((string) ($p['latest_risk'] ?? ''), $riskFilter) !== 0) {
                    return false;
                }
            }

            if ($search !== '') {
                $needle = mb_strtolower($search);
                $childStrings = [];
                foreach ($p['children'] as $c) {
                    $childStrings[] = ($c['child_name'] ?? '') . ' ' . ($c['mykad'] ?? '');
                }
                $haystack = mb_strtolower(implode(' ', [
                    $p['full_name'],
                    $p['email'],
                    $p['phone'],
                    $p['city'],
                    $p['state'],
                    implode(' ', $childStrings),
                ]));
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        }));

        return view('admin.parents', [
            'parents' => $filteredParents,
            'summary' => [
                'total_parents' => count($parents),
                'completed_profiles' => $completedProfiles,
                'total_children' => $totalChildren,
                'parents_with_high_risk' => $parentsWithHighRisk,
            ],
            'filters' => [
                'search' => $search,
                'profile_status' => $profileFilter,
                'risk' => $riskFilter,
            ],
        ]);
    }

    public function showParent(int $userId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $user = DB::table('users')
            ->where('user_id', $userId)
            ->first(['user_id', 'full_name', 'email', 'created_at', 'profile_setup_completed']);

        if (!$user) {
            return redirect()->route('admin.parents')->withErrors(['parent' => 'Parent record not found.']);
        }

        $profileRow = DB::table('parent_profiles')->where('user_id', $userId)->first();
        $profileData = [];
        if ($profileRow && !empty($profileRow->profile_data)) {
            $decoded = json_decode($profileRow->profile_data, true);
            if (is_array($decoded)) {
                $profileData = $decoded;
            }
        }

        $children = DB::table('children')
            ->where('user_id', $userId)
            ->orderBy('child_id')
            ->get()
            ->map(function ($c) {
                $ageText = 'N/A';
                if (!empty($c->date_of_birth)) {
                    $years = Carbon::parse($c->date_of_birth)->age;
                    $ageText = $years . ' ' . ($years === 1 ? 'year old' : 'years old');
                }
                return [
                    'child_id' => (int) $c->child_id,
                    'child_name' => $c->child_name,
                    'date_of_birth' => $c->date_of_birth,
                    'age' => $ageText,
                    'mykad' => $c->mykad,
                    'photo' => $c->photo,
                    'favourite_item' => $c->favourite_item,
                    'communication_level' => $c->communication_level,
                    'created_at' => $c->created_at,
                ];
            })
            ->all();

        $screenings = AessDataStore::getSharedScreeningsForUser($userId);
        $appointments = AessDataStore::getTherapistAppointmentsForUser($userId);

        return view('admin.parent-detail', [
            'parent' => $user,
            'profile' => $profileData,
            'bppokuCompleted' => $this->isBppokuCompleted($profileData),
            'profileUpdatedAt' => $profileRow->updated_at ?? null,
            'children' => $children,
            'screenings' => $screenings,
            'appointments' => $appointments,
        ]);
    }

    public function contactParentByUser(Request $request, int $userId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $user = DB::table('users')->where('user_id', $userId)->first(['user_id', 'full_name', 'email']);
        if (!$user || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors(['email' => 'Valid parent email address is not available.']);
        }

        try {
            $htmlBody = "
                <h2>" . e($validated['subject']) . "</h2>
                <p>Hello " . e($user->full_name) . ",</p>
                <p style='white-space:pre-line;'>" . e($validated['message']) . "</p>
                <p>Regards,<br>AESS NGO Admin Team</p>
            ";

            Mail::html($htmlBody, function ($message) use ($user, $validated) {
                $message->to($user->email)
                    ->subject($validated['subject']);
            });

            return back()->with('success', 'Email sent to ' . $user->email . '.');
        } catch (Throwable $e) {
            report($e);
            return back()->with('success', 'Follow-up message recorded for ' . $user->email . '.');
        }
    }

    private function sendAppointmentNotificationEmails(array $appt, bool $notifyTherapist = false, string $customHeadline = 'NGO Therapist Appointment Booked'): array
    {
        $parentEmail = trim((string) ($appt['parent_email'] ?? ''));
        $therapistEmail = trim((string) ($appt['therapist_email'] ?? ''));
        $formattedDate = Carbon::parse($appt['appointment_date'])->format('l, d M Y');
        $formattedTime = Carbon::createFromFormat('H:i', substr((string) $appt['appointment_time'], 0, 5))->format('h:i A');

        $notesHtml = !empty($appt['notes'])
            ? '<p><strong>NGO Notes / Instructions:</strong><br>' . nl2br(e($appt['notes'])) . '</p>'
            : '';
        $addressHtml = !empty($appt['clinic_address'])
            ? '<p><strong>Location / Link:</strong> ' . e($appt['clinic_address']) . '</p>'
            : '';
        $therapistPhoneHtml = !empty($appt['therapist_phone'])
            ? '<p><strong>Therapist / Clinic Contact:</strong> ' . e($appt['therapist_phone']) . '</p>'
            : '';

        $parentSent = false;
        $therapistSent = false;

        if (filter_var($parentEmail, FILTER_VALIDATE_EMAIL)) {
            try {
                $htmlBody = "
                    <div style='font-family:Arial,sans-serif; max-width:600px; color:#222; line-height:1.6;'>
                        <h2 style='color:#4b3fe0; margin-bottom:6px;'>" . e($customHeadline) . "</h2>
                        <p>Hello <strong>" . e($appt['parent_name']) . "</strong>,</p>
                        <p>The AESS NGO Admin Team has arranged a therapist appointment on your behalf for <strong>" . e($appt['child_name']) . "</strong>. Here are your booking details:</p>
                        <div style='background:#f6f5ff; border:1px solid #dfdcfb; border-radius:10px; padding:16px 18px; margin:14px 0;'>
                            <p style='margin:4px 0;'><strong>Booking Reference:</strong> " . e($appt['booking_code']) . "</p>
                            <p style='margin:4px 0;'><strong>Status:</strong> " . e($appt['status']) . "</p>
                            <p style='margin:4px 0;'><strong>Child:</strong> " . e($appt['child_name']) . "</p>
                            <p style='margin:4px 0;'><strong>Therapist:</strong> " . e($appt['therapist_name']) . " (" . e($appt['therapist_specialty']) . ")</p>
                            <p style='margin:4px 0;'><strong>Clinic / Center:</strong> " . e($appt['clinic_name']) . "</p>
                            <p style='margin:4px 0;'><strong>Date &amp; Time:</strong> " . e($formattedDate) . " at " . e($formattedTime) . "</p>
                            <p style='margin:4px 0;'><strong>Session Mode:</strong> " . e($appt['appointment_mode']) . "</p>
                        </div>
                        {$addressHtml}
                        {$therapistPhoneHtml}
                        {$notesHtml}
                        <p>You can also view this appointment anytime in your AESS Parent Portal under <strong>Notifications &amp; Reminders</strong>.</p>
                        <p style='margin-top:18px;'>Warm regards,<br><strong>AESS NGO Support Team</strong></p>
                    </div>
                ";

                Mail::html($htmlBody, function ($message) use ($parentEmail, $appt, $customHeadline) {
                    $message->to($parentEmail)
                        ->subject('[AESS] ' . $customHeadline . ' (' . $appt['booking_code'] . ')');
                });

                AessDataStore::markAppointmentEmailSent($appt['appointment_id']);
                $parentSent = true;
            } catch (Throwable $e) {
                report($e);
            }
        }

        if ($notifyTherapist && filter_var($therapistEmail, FILTER_VALIDATE_EMAIL)) {
            try {
                $therapistBody = "
                    <div style='font-family:Arial,sans-serif; max-width:600px; color:#222; line-height:1.6;'>
                        <h2 style='color:#4b3fe0;'>AESS NGO Referral &amp; Appointment Request</h2>
                        <p>Dear " . e($appt['therapist_name']) . ",</p>
                        <p>The AESS NGO team has scheduled a consultation for the following family:</p>
                        <div style='background:#f6f5ff; border:1px solid #dfdcfb; border-radius:10px; padding:16px 18px; margin:14px 0;'>
                            <p style='margin:4px 0;'><strong>Booking Reference:</strong> " . e($appt['booking_code']) . "</p>
                            <p style='margin:4px 0;'><strong>Child:</strong> " . e($appt['child_name']) . "</p>
                            <p style='margin:4px 0;'><strong>Parent / Guardian:</strong> " . e($appt['parent_name']) . " (" . e($appt['parent_email']) . " / " . e($appt['parent_phone']) . ")</p>
                            <p style='margin:4px 0;'><strong>Date &amp; Time:</strong> " . e($formattedDate) . " at " . e($formattedTime) . " (" . e($appt['appointment_mode']) . ")</p>
                            <p style='margin:4px 0;'><strong>Clinic / Location:</strong> " . e($appt['clinic_name']) . "</p>
                        </div>
                        {$notesHtml}
                        <p>Thank you,<br><strong>AESS NGO Admin Team</strong></p>
                    </div>
                ";

                Mail::html($therapistBody, function ($message) use ($therapistEmail, $appt) {
                    $message->to($therapistEmail)
                        ->subject('[AESS NGO Referral] Appointment ' . $appt['booking_code'] . ' - ' . $appt['child_name']);
                });

                $therapistSent = true;
            } catch (Throwable $e) {
                report($e);
            }
        }

        return [
            'parent_sent' => $parentSent,
            'therapist_sent' => $therapistSent,
        ];
    }

    public function appointments(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $allAppointments = AessDataStore::getTherapistAppointments();
        $search = trim((string) $request->query('search', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $filtered = array_values(array_filter($allAppointments, function ($a) use ($search, $statusFilter) {
            if ($statusFilter !== '' && strcasecmp($a['status'], $statusFilter) !== 0) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(implode(' ', [
                    $a['booking_code'],
                    $a['parent_name'],
                    $a['parent_email'],
                    $a['child_name'],
                    $a['therapist_name'],
                    $a['therapist_specialty'],
                    $a['clinic_name'],
                ]));
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }
            return true;
        }));

        $users = DB::table('users')
            ->orderBy('full_name')
            ->get(['user_id', 'full_name', 'email']);

        $childrenByUser = DB::table('children')
            ->orderBy('child_id')
            ->get(['child_id', 'user_id', 'child_name', 'mykad'])
            ->groupBy('user_id');

        $screeningsByUser = [];
        foreach (AessDataStore::getSharedScreenings() as $s) {
            $uid = (int) ($s['user_id'] ?? 0);
            if ($uid > 0) {
                $screeningsByUser[$uid][] = [
                    'report_id' => $s['report_id'],
                    'child_name' => $s['child_name'],
                    'risk_level' => $s['risk_level'],
                    'date' => $s['date'],
                ];
            }
        }

        $parentOptions = [];
        foreach ($users as $u) {
            $uid = (int) $u->user_id;
            $parentOptions[] = [
                'user_id' => $uid,
                'full_name' => $u->full_name,
                'email' => $u->email,
                'children' => $childrenByUser->get($uid, collect())->map(fn ($c) => [
                    'child_id' => (int) $c->child_id,
                    'child_name' => $c->child_name,
                    'mykad' => $c->mykad,
                ])->values()->all(),
                'screenings' => $screeningsByUser[$uid] ?? [],
            ];
        }

        $summary = [
            'total' => count($allAppointments),
            'scheduled' => count(array_filter($allAppointments, fn ($a) => $a['status'] === 'Scheduled')),
            'completed' => count(array_filter($allAppointments, fn ($a) => $a['status'] === 'Completed')),
            'emailed' => count(array_filter($allAppointments, fn ($a) => !empty($a['email_sent']))),
        ];

        return view('admin.appointments', [
            'appointments' => $filtered,
            'summary' => $summary,
            'parentOptions' => $parentOptions,
            'preselect' => [
                'user_id' => (int) $request->query('user_id', 0),
                'child_id' => (int) $request->query('child_id', 0),
                'report_id' => trim((string) $request->query('report_id', '')),
            ],
            'filters' => [
                'search' => $search,
                'status' => $statusFilter,
            ],
        ]);
    }

    public function storeAppointment(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,user_id'],
            'child_id' => ['nullable', 'integer'],
            'report_id' => ['nullable', 'string', 'max:50'],
            'therapist_name' => ['required', 'string', 'max:150'],
            'therapist_specialty' => ['required', 'string', 'max:120'],
            'clinic_name' => ['required', 'string', 'max:200'],
            'clinic_address' => ['nullable', 'string', 'max:300'],
            'therapist_email' => ['nullable', 'email', 'max:255'],
            'therapist_phone' => ['nullable', 'string', 'max:50'],
            'appointment_date' => ['required', 'date'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'appointment_mode' => ['required', 'in:In-Person,Online'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        // Ensure child belongs to selected parent if provided
        $childId = !empty($validated['child_id']) ? (int) $validated['child_id'] : null;
        if ($childId) {
            $validChild = DB::table('children')
                ->where('child_id', $childId)
                ->where('user_id', (int) $validated['user_id'])
                ->exists();
            if (!$validChild) {
                $childId = null;
            }
        }

        $validated['child_id'] = $childId;
        $validated['created_by'] = (string) session('admin_username', 'admin');

        $appt = AessDataStore::createTherapistAppointment($validated);

        if (!empty($validated['report_id'])) {
            AessDataStore::markScreeningReferred($validated['report_id']);
        }

        // Sync to Parent's in-app Reminders / Notifications
        $timePretty = Carbon::createFromFormat('H:i', $appt['appointment_time'])->format('h:i A');
        AessDataStore::addReminder(
            (int) $appt['user_id'],
            'Therapist Appointment: ' . $appt['therapist_name'] . ' (' . $appt['therapist_specialty'] . ')',
            'NGO booked for ' . $appt['child_name'] . ' at ' . $appt['clinic_name'] . ' on ' . Carbon::parse($appt['appointment_date'])->format('d M Y') . ' ' . $timePretty . ' (' . $appt['appointment_mode'] . '). Ref: ' . $appt['booking_code'],
            $appt['appointment_date']
        );

        // Automatically sync notification to Parent's Email (and optionally Therapist Email)
        $mailResult = $this->sendAppointmentNotificationEmails(
            $appt,
            $request->boolean('notify_therapist'),
            'NGO Therapist Appointment Booked'
        );

        $msg = 'Appointment ' . $appt['booking_code'] . ' booked for ' . $appt['child_name'] . ' and synced to parent portal.';
        if ($mailResult['parent_sent']) {
            $msg .= ' Confirmation email sent to ' . $appt['parent_email'] . '.';
        } else {
            $msg .= ' (Parent portal reminder saved; email delivery to ' . ($appt['parent_email'] ?: 'parent') . ' could not be completed by SMTP.)';
        }
        if ($mailResult['therapist_sent']) {
            $msg .= ' Referral copy also sent to ' . $appt['therapist_email'] . '.';
        }

        return redirect()->route('admin.appointments')->with('success', $msg);
    }

    public function updateAppointmentStatus(Request $request, int $appointmentId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Scheduled,Completed,Cancelled'],
        ]);

        $appt = AessDataStore::findTherapistAppointment($appointmentId);
        if (!$appt) {
            return back()->withErrors(['appointment' => 'Appointment not found.']);
        }

        AessDataStore::updateAppointmentStatus($appointmentId, $validated['status']);
        $updated = AessDataStore::findTherapistAppointment($appointmentId);

        if ($validated['status'] === 'Cancelled' && $updated) {
            $this->sendAppointmentNotificationEmails($updated, false, 'Therapist Appointment Cancelled');
            AessDataStore::addReminder(
                (int) $updated['user_id'],
                'Appointment Cancelled: ' . $updated['booking_code'],
                'Your therapist appointment with ' . $updated['therapist_name'] . ' on ' . Carbon::parse($updated['appointment_date'])->format('d M Y') . ' was marked as Cancelled by NGO Admin.',
                $updated['appointment_date']
            );
        }

        return back()->with('success', 'Appointment ' . $appt['booking_code'] . ' updated to ' . $validated['status'] . '.');
    }

    public function resendAppointmentEmail(int $appointmentId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $appt = AessDataStore::findTherapistAppointment($appointmentId);
        if (!$appt) {
            return back()->withErrors(['appointment' => 'Appointment not found.']);
        }

        $mailResult = $this->sendAppointmentNotificationEmails($appt, false, 'Therapist Appointment Confirmation');
        if ($mailResult['parent_sent']) {
            return back()->with('success', 'Appointment email synced & sent to ' . $appt['parent_email'] . ' (' . $appt['booking_code'] . ').');
        }

        return back()->withErrors(['email' => 'Could not send email to ' . ($appt['parent_email'] ?: 'parent') . '. Please check SMTP settings.']);
    }

    public function deleteReport(string $reportId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $deleted = AessDataStore::deleteScreenings([$reportId]);
        if ($deleted > 0) {
            return redirect()->route('admin.reports')->with('success', "Screening report {$reportId} deleted.");
        }

        return redirect()->route('admin.reports')->withErrors(['report' => 'Report not found or already deleted.']);
    }

    public function bulkDeleteReports(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $reportIds = $request->input('report_ids', []);
        if (!is_array($reportIds) || empty($reportIds)) {
            return back()->withErrors(['report' => 'Please select at least one screening report to delete.']);
        }

        $deleted = AessDataStore::deleteScreenings($reportIds);
        return back()->with('success', "Deleted {$deleted} selected screening " . ($deleted === 1 ? 'report.' : 'reports.'));
    }

    public function deleteParent(int $userId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $deleted = AessDataStore::deleteParentAccounts([$userId]);
        if ($deleted > 0) {
            return redirect()->route('admin.parents')->with('success', "Parent account #{$userId} and all linked records deleted.");
        }

        return redirect()->route('admin.parents')->withErrors(['parent' => 'Parent account not found.']);
    }

    public function bulkDeleteParents(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $userIds = $request->input('user_ids', []);
        if (!is_array($userIds) || empty($userIds)) {
            return back()->withErrors(['parent' => 'Please select at least one parent account to delete.']);
        }

        $deleted = AessDataStore::deleteParentAccounts($userIds);
        return back()->with('success', "Deleted {$deleted} selected parent " . ($deleted === 1 ? 'account and its linked data.' : 'accounts and their linked data.'));
    }

    public function deleteAppointment(int $appointmentId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $deleted = AessDataStore::deleteTherapistAppointments([$appointmentId]);
        if ($deleted > 0) {
            return back()->with('success', 'Therapist appointment deleted.');
        }

        return back()->withErrors(['appointment' => 'Appointment not found.']);
    }

    public function bulkDeleteAppointments(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $ids = $request->input('appointment_ids', []);
        if (!is_array($ids) || empty($ids)) {
            return back()->withErrors(['appointment' => 'Please select at least one appointment to delete.']);
        }

        $deleted = AessDataStore::deleteTherapistAppointments($ids);
        return back()->with('success', "Deleted {$deleted} selected therapist " . ($deleted === 1 ? 'appointment.' : 'appointments.'));
    }

=======
>>>>>>> Stashed changes
    public function highRisk()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

<<<<<<< Updated upstream
        $screenings = AessDataStore::getSharedScreenings();
=======
        $screenings = AessDataStore::getScreenings();
>>>>>>> Stashed changes
        $highRisk = array_values(array_filter($screenings, fn ($s) => strtolower($s['risk_level'] ?? '') === 'high'));

        return view('admin.high-risk', [
            'highRisk' => $highRisk,
        ]);
    }

    public function questions()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        return view('admin.questions', [
            'questions' => AessDataStore::getQuestions(),
        ]);
    }

    public function updateQuestion(Request $request, int $number)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'text' => ['required', 'string', 'max:1000'],
<<<<<<< Updated upstream
=======
            'risk_answer' => ['required', 'in:YES,NO'],
>>>>>>> Stashed changes
        ]);

        $questions = AessDataStore::getQuestions();
        foreach ($questions as &$q) {
            if ((int) $q['number'] === $number) {
                $q['text'] = trim($validated['text']);
<<<<<<< Updated upstream
                // Keep official M-CHAT-R auto-scoring rule (never manually maintained)
                $q['risk_answer'] = AessDataStore::mchatRiskAnswerForQuestion($number);
=======
                $q['risk_answer'] = $validated['risk_answer'];
>>>>>>> Stashed changes
                break;
            }
        }
        AessDataStore::saveQuestions($questions);

<<<<<<< Updated upstream
        return back()->with('success', "Question {$number} wording updated (official M-CHAT-R auto-scoring preserved).");
=======
        return back()->with('success', "Question {$number} updated successfully.");
>>>>>>> Stashed changes
    }

    public function deleteQuestion(int $number)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $questions = array_values(array_filter(AessDataStore::getQuestions(), fn ($q) => (int) $q['number'] !== $number));
        AessDataStore::saveQuestions($questions);

        return back()->with('success', "Question {$number} removed.");
    }

    public function restoreQuestions()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        AessDataStore::saveQuestions(AessDataStore::defaultQuestions());

        return back()->with('success', 'All 20 default M-CHAT-R questions restored.');
    }

<<<<<<< Updated upstream
    public function calendar()
=======
    public function calendar(Request $request)
>>>>>>> Stashed changes
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

<<<<<<< Updated upstream
        // Calendar is integrated as a top-header pop-up control (no standalone Calendar page)
        return redirect()->route('admin.reports');
=======
        $year = (int) $request->query('year', now()->year);
        $month = (int) $request->query('month', now()->month);
        if ($month < 1) { $month = 12; $year--; }
        if ($month > 12) { $month = 1; $year++; }

        $byDate = [];
        foreach (AessDataStore::getScreenings() as $s) {
            $d = $s['date'] ?? '';
            if ($d) {
                $byDate[$d][] = $s;
            }
        }

        return view('admin.calendar', [
            'year' => $year,
            'month' => $month,
            'byDate' => $byDate,
        ]);
>>>>>>> Stashed changes
    }
}
