<?php

namespace App\Http\Controllers;

use App\Services\AessDataStore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ParentScreeningController extends Controller
{
    public function intro()
    {
        $user = Auth::user();
<<<<<<< Updated upstream
        $userId = (int) $user->user_id;
        $child = AessDataStore::getActiveChild($userId);
        $children = AessDataStore::getChildrenForUser($userId);

        // STRICT PRIVACY: Parent ONLY sees their own screening reports (never other users)
        $myReports = AessDataStore::getScreeningsForUser($userId);

        return view('parent.screening-intro', [
            'child' => $child,
            'children' => $children,
=======
        $child = DB::table('children')
            ->where('user_id', $user->user_id)
            ->orderByDesc('child_id')
            ->first();

        // STRICT PRIVACY: Parent ONLY sees their own screening reports (never other users)
        $myReports = AessDataStore::getScreeningsForUser((int) $user->user_id);

        return view('parent.screening-intro', [
            'child' => $child,
>>>>>>> Stashed changes
            'myReports' => $myReports,
        ]);
    }

    public function questions()
    {
<<<<<<< Updated upstream
        $child = AessDataStore::getActiveChild((int) Auth::id());

        return view('parent.screening-questions', [
            'child' => $child,
=======
        return view('parent.screening-questions', [
>>>>>>> Stashed changes
            'questions' => AessDataStore::getQuestions(),
        ]);
    }

    public function submit(Request $request)
    {
        $questions = AessDataStore::getQuestions();
        $answers = $request->input('answers', []);

        if (!is_array($answers) || count($answers) < count($questions)) {
            return back()
                ->withErrors(['answers' => 'Please answer all screening questions before submitting.'])
                ->withInput();
        }

<<<<<<< Updated upstream
        // Official M-CHAT-R auto-calculation strictly based on parent's YES/NO answers
        $calc = AessDataStore::calculateMchatRScore($answers, $questions);
        $score = $calc['score'];
        $cleanAnswers = $calc['answers'];
        $riskLevel = $calc['risk_level'];
        $recommendation = $calc['recommendation'];

        $user = Auth::user();
        $child = AessDataStore::getActiveChild((int) $user->user_id);
=======
        $score = 0;
        $cleanAnswers = [];
        foreach ($questions as $q) {
            $num = $q['number'];
            $ans = strtoupper((string) ($answers[$num] ?? 'NO'));
            $ans = in_array($ans, ['YES', 'NO'], true) ? $ans : 'NO';
            $cleanAnswers[$num] = $ans;

            if ($ans === strtoupper($q['risk_answer'] ?? 'NO')) {
                $score++;
            }
        }

        if ($score <= 2) {
            $riskLevel = 'Low';
            $recommendation = 'Low risk. Continue routine developmental monitoring and re-screen at the next checkup if needed.';
        } elseif ($score <= 7) {
            $riskLevel = 'Moderate';
            $recommendation = 'Re-screen in 6 months. Monitor social interaction and communication, and consult a specialist for follow-up evaluation.';
        } else {
            $riskLevel = 'High';
            $recommendation = 'High risk detected. Immediate diagnostic evaluation and early intervention support are strongly recommended.';
        }

        $user = Auth::user();
        $child = DB::table('children')
            ->where('user_id', $user->user_id)
            ->orderByDesc('child_id')
            ->first();
>>>>>>> Stashed changes

        $parentProfileJson = DB::table('parent_profiles')
            ->where('user_id', $user->user_id)
            ->value('profile_data');
        $parentProfile = $parentProfileJson ? (json_decode($parentProfileJson, true) ?: []) : [];

        $ageText = 'N/A';
        if ($child && !empty($child->date_of_birth)) {
            $years = Carbon::parse($child->date_of_birth)->age;
            $ageText = $years . ' ' . ($years === 1 ? 'year old' : 'years old');
        }

<<<<<<< Updated upstream
        // Avoid report_id collisions even when older screenings were deleted
        $reportId = 'SCR-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
=======
        $reportId = 'SCR-' . now()->format('Ymd') . '-' . str_pad((string) (count(AessDataStore::getScreenings()) + 1), 3, '0', STR_PAD_LEFT);
>>>>>>> Stashed changes

        AessDataStore::addScreening([
            'report_id' => $reportId,
            'user_id' => (int) $user->user_id,
            'child_id' => $child ? (int) $child->child_id : 0,
            'child_name' => $child->child_name ?? ($user->full_name . "'s Child"),
            'mykad' => $child->mykad ?? '-',
            'age' => $ageText,
            'gender' => '-',
            'parent_name' => $user->full_name ?? 'Parent',
            'parent_phone' => $parentProfile['mobile_phone'] ?? ($parentProfile['home_phone'] ?? '-'),
            'parent_email' => $user->email,
            'date' => now()->format('Y-m-d'),
            'score' => $score,
            'risk_level' => $riskLevel,
            'recommendation' => $recommendation,
            'referred' => false,
<<<<<<< Updated upstream
            'shared_with_ngo' => false,
=======
>>>>>>> Stashed changes
            'answers' => $cleanAnswers,
        ]);

        return redirect()->route('parent.screening.result', ['reportId' => $reportId]);
    }

    public function result(string $reportId)
    {
        // STRICT PRIVACY: Only owner parent can view this result
        $report = AessDataStore::findScreeningForUser($reportId, (int) Auth::id());
        if (!$report) {
            return redirect()->route('parent.screening')
                ->withErrors(['report' => 'Screening result not found or you do not have access to it.']);
        }

        return view('parent.screening-result', [
            'report' => $report,
        ]);
    }

<<<<<<< Updated upstream
    public function shareWithNgo(Request $request, string $reportId)
    {
        $userId = (int) Auth::id();
        $report = AessDataStore::findScreeningForUser($reportId, $userId);
=======
    public function shareWithNgo(string $reportId)
    {
        $report = AessDataStore::findScreeningForUser($reportId, (int) Auth::id());
>>>>>>> Stashed changes
        if (!$report) {
            return redirect()->route('parent.screening')
                ->withErrors(['share' => 'Report not found or access denied.']);
        }

<<<<<<< Updated upstream
        if (!$request->boolean('confirm_share')) {
            return back()->withErrors(['share' => 'Please confirm that you want to share this screening result with the NGO.']);
        }

        // Explicitly record parent consent so NGO Admin can now receive and view this report
        AessDataStore::markScreeningSharedWithNgo($reportId, $userId);

=======
>>>>>>> Stashed changes
        $recipient = config('mail.from.address');

        try {
            if ($recipient) {
                $htmlBody = "
<<<<<<< Updated upstream
                    <h2>AESS M-CHAT-R Screening Report Shared by Parent</h2>
                    <p>A parent has explicitly confirmed and shared their child's M-CHAT-R screening report with the NGO Admin Panel.</p>
=======
                    <h2>AESS M-CHAT-R Screening Report Shared</h2>
>>>>>>> Stashed changes
                    <p><strong>Report ID:</strong> " . e($report['report_id']) . "</p>
                    <p><strong>Child Name:</strong> " . e($report['child_name']) . "</p>
                    <p><strong>Parent:</strong> " . e($report['parent_name']) . " (" . e($report['parent_email']) . ")</p>
                    <p><strong>Score:</strong> " . e($report['score']) . "/20</p>
                    <p><strong>Risk Level:</strong> " . e($report['risk_level']) . " Risk</p>
                    <p><strong>Recommendation:</strong> " . e($report['recommendation']) . "</p>
                ";

                Mail::html($htmlBody, function ($message) use ($recipient, $report) {
                    $message->to($recipient)
                        ->subject('AESS Screening Report Shared - ' . $report['report_id']);
                });
            }

<<<<<<< Updated upstream
            return back()->with('success', 'Confirmed! Screening report ' . $report['report_id'] . ' has been shared and received by the NGO Admin team.');
        } catch (Throwable $e) {
            report($e);
            return back()->with('success', 'Confirmed! Screening report ' . $report['report_id'] . ' is now shared and visible in the NGO Admin Panel.');
=======
            AessDataStore::markScreeningReferred($reportId);

            return back()->with('success', 'Screening report has been shared with your NGO.');
        } catch (Throwable $e) {
            report($e);
            AessDataStore::markScreeningReferred($reportId);
            return back()->with('success', 'Screening report has been logged for NGO review.');
>>>>>>> Stashed changes
        }
    }

    public function reportsIndex()
    {
        $myReports = AessDataStore::getScreeningsForUser((int) Auth::id());

        if (!empty($myReports)) {
            return redirect()->route('parent.reports.show', ['reportId' => $myReports[0]['report_id']]);
        }

        return redirect()->route('parent.screening');
    }

    public function report(string $reportId)
    {
        // STRICT PRIVACY: Only owner parent can view this report
        $report = AessDataStore::findScreeningForUser($reportId, (int) Auth::id());
        if (!$report) {
            return redirect()->route('parent.screening')
                ->withErrors(['report' => 'Screening report not found or you do not have access to it.']);
        }

        return view('parent.screening-report', [
            'report' => $report,
            'questions' => AessDataStore::getQuestions(),
        ]);
    }
}
