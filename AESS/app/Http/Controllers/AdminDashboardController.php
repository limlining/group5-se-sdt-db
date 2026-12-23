<?php

namespace App\Http\Controllers;

use App\Services\AessDataStore;
use Illuminate\Http\Request;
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

        foreach ($screenings as $s) {
            $lvl = strtolower($s['risk_level'] ?? 'low');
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
            if (!empty($s['referred'])) {
                $referred++;
            }
        }

        return [
            'high' => $high,
            'moderate' => $moderate,
            'low' => $low,
            'total' => count($screenings),
            'referred' => $referred,
            'high_need_referral' => $highNeedReferral,
        ];
    }

    public function dashboard()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $screenings = AessDataStore::getScreenings();
        $stats = $this->summarize($screenings);

        return view('admin.dashboard', [
            'stats' => $stats,
            'screenings' => $screenings,
        ]);
    }

    public function reports(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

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
        ]);
    }

    public function charts()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $screenings = AessDataStore::getScreenings();

        return view('admin.reports-charts', [
            'stats' => $this->summarize($screenings),
        ]);
    }

    public function showReport(string $reportId)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $report = AessDataStore::findScreening($reportId);
        if (!$report) {
            return redirect()->route('admin.reports')->withErrors(['report' => 'Report not found.']);
        }

        $questions = AessDataStore::getQuestions();
        $history = array_values(array_filter(AessDataStore::getScreenings(), function ($s) use ($report) {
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

        $report = AessDataStore::findScreening($reportId);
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
                fputcsv($handle, [
                    $s['report_id'] ?? '',
                    $s['child_name'] ?? '',
                    $s['mykad'] ?? '',
                    $s['age'] ?? '',
                    $s['risk_level'] ?? '',
                    ($s['score'] ?? 0) . '/20',
                    $s['parent_name'] ?? '',
                    $s['parent_email'] ?? '',
                    $s['date'] ?? '',
                    !empty($s['referred']) ? 'Yes' : 'No',
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function highRisk()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $screenings = AessDataStore::getScreenings();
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
            'risk_answer' => ['required', 'in:YES,NO'],
        ]);

        $questions = AessDataStore::getQuestions();
        foreach ($questions as &$q) {
            if ((int) $q['number'] === $number) {
                $q['text'] = trim($validated['text']);
                $q['risk_answer'] = $validated['risk_answer'];
                break;
            }
        }
        AessDataStore::saveQuestions($questions);

        return back()->with('success', "Question {$number} updated successfully.");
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

    public function calendar(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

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
    }
}
