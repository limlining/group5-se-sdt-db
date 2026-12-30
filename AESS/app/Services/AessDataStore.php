<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

class AessDataStore
{
    public static function defaultQuestions(): array
    {
        return [
            ['number' => 1, 'text' => 'If you point at something across the room, does your child look at it? (FOR EXAMPLE, if you point at a toy or an animal, does your child look at the toy or animal?)', 'risk_answer' => 'NO'],
            ['number' => 2, 'text' => 'Have you ever wondered if your child might be deaf?', 'risk_answer' => 'YES'],
            ['number' => 3, 'text' => 'Does your child enjoy pretending to play? (FOR EXAMPLE, pretend to drink from an empty cup, talk on a phone, or feed a doll or stuffed animal?)', 'risk_answer' => 'NO'],
            ['number' => 4, 'text' => 'Does your child like climbing on things? (FOR EXAMPLE, furniture, playground equipment, or stairs)', 'risk_answer' => 'NO'],
            ['number' => 5, 'text' => 'Does your child make unusual finger movements near their eyes? (FOR EXAMPLE, does your child wiggle their fingers close to their eyes?)', 'risk_answer' => 'YES'],
            ['number' => 6, 'text' => 'Does your child point with one finger to ask for something? (FOR EXAMPLE, pointing to food or a toy that is out of reach?)', 'risk_answer' => 'NO'],
            ['number' => 7, 'text' => 'Does your child point with one finger to show interest in something? (FOR EXAMPLE, pointing to an airplane in the sky or a truck on the road)', 'risk_answer' => 'NO'],
            ['number' => 8, 'text' => 'Is your child interested in other children? (FOR EXAMPLE, does your child watch, smile at, or go toward other children?)', 'risk_answer' => 'NO'],
            ['number' => 9, 'text' => 'Does your child bring things to show you — not for help, but just to share? (FOR EXAMPLE, a flower, a doll, or a toy)', 'risk_answer' => 'NO'],
            ['number' => 10, 'text' => 'Does your child respond when you call their name? (FOR EXAMPLE, does he/she look up, babble, or stop what he/she is doing when you call?)', 'risk_answer' => 'NO'],
            ['number' => 11, 'text' => 'Does your child smile back at you when you smile at them?', 'risk_answer' => 'NO'],
            ['number' => 12, 'text' => 'Does your child get upset by everyday noises? (FOR EXAMPLE, does he/she scream or cry at the sound of a vacuum cleaner or loud music?)', 'risk_answer' => 'YES'],
            ['number' => 13, 'text' => 'Is your child able to walk?', 'risk_answer' => 'NO'],
            ['number' => 14, 'text' => 'Does your child look at you when you talk to them, play with them, or dress them?', 'risk_answer' => 'NO'],
            ['number' => 15, 'text' => 'Does your child try to copy what you do? (FOR EXAMPLE, wave, clap, or make a funny sound?)', 'risk_answer' => 'NO'],
            ['number' => 16, 'text' => 'If you turn your head to look at something, does your child turn to look too?', 'risk_answer' => 'NO'],
            ['number' => 17, 'text' => 'Does your child try to get you to watch them? (FOR EXAMPLE, does he/she look at you for praise, or say "look at me"?)', 'risk_answer' => 'NO'],
            ['number' => 18, 'text' => 'Does your child understand when you tell them to do something? (FOR EXAMPLE, without pointing, can he/she understand "put the book on the chair" or "bring me the blanket"?)', 'risk_answer' => 'NO'],
            ['number' => 19, 'text' => 'When something new happens, does your child look at you to see how you feel? (FOR EXAMPLE, if he/she hears a strange noise or sees a new toy, will he/she look at your face?)', 'risk_answer' => 'NO'],
            ['number' => 20, 'text' => 'Does your child enjoy movement activities? (FOR EXAMPLE, being swung on your knee or bounced on your lap?)', 'risk_answer' => 'NO'],
        ];
    }

    // =========================================================================
    // 1. M-CHAT-R QUESTIONS (MySQL table: `screening_questions`)
    // =========================================================================

<<<<<<< Updated upstream
    public static function mchatRiskAnswerForQuestion(int $questionNumber): string
    {
        // Official M-CHAT-R auto-scoring rules: Q2, Q5, Q12 are reverse-scored (YES = risk)
        return in_array($questionNumber, [2, 5, 12], true) ? 'YES' : 'NO';
    }

    public static function calculateMchatRScore(array $answers, ?array $questions = null): array
    {
        $questions = $questions ?? self::getQuestions();
        $score = 0;
        $cleanAnswers = [];
        $perQuestion = [];

        foreach ($questions as $q) {
            $num = (int) ($q['number'] ?? 0);
            if ($num <= 0) {
                continue;
            }
            $ans = strtoupper((string) ($answers[$num] ?? 'NO'));
            $ans = in_array($ans, ['YES', 'NO'], true) ? $ans : 'NO';
            $cleanAnswers[$num] = $ans;

            $riskAns = self::mchatRiskAnswerForQuestion($num);
            $isRisk = ($ans === $riskAns);
            if ($isRisk) {
                $score++;
            }

            $perQuestion[$num] = [
                'answer' => $ans,
                'risk_answer' => $riskAns,
                'is_risk' => $isRisk,
                'points' => $isRisk ? 1 : 0,
            ];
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

        return [
            'score' => $score,
            'total_questions' => count($perQuestion),
            'risk_level' => $riskLevel,
            'recommendation' => $recommendation,
            'answers' => $cleanAnswers,
            'per_question' => $perQuestion,
        ];
    }

=======
>>>>>>> Stashed changes
    public static function getQuestions(): array
    {
        $rows = DB::table('screening_questions')
            ->where('is_active', 1)
            ->orderBy('question_number')
            ->get();

        if ($rows->isEmpty() && DB::table('screening_questions')->count() === 0) {
            self::saveQuestions(self::defaultQuestions());
            $rows = DB::table('screening_questions')
                ->where('is_active', 1)
                ->orderBy('question_number')
                ->get();
        }

        return $rows->map(fn ($r) => [
            'question_id' => (int) $r->question_id,
            'number' => (int) $r->question_number,
            'text' => $r->question_text,
            'risk_answer' => strtoupper($r->risk_answer),
        ])->all();
    }

    public static function saveQuestions(array $questions): void
    {
        DB::transaction(function () use ($questions) {
            $activeNumbers = [];

            foreach ($questions as $q) {
                $num = (int) ($q['number'] ?? 0);
                if ($num <= 0) {
                    continue;
                }
                $activeNumbers[] = $num;

                DB::table('screening_questions')->updateOrInsert(
                    ['question_number' => $num],
                    [
                        'question_text' => (string) ($q['text'] ?? ''),
                        'risk_answer' => strtoupper((string) ($q['risk_answer'] ?? 'NO')) === 'YES' ? 'YES' : 'NO',
                        'is_active' => 1,
                        'updated_at' => now(),
                    ]
                );
            }

            if (!empty($activeNumbers)) {
                DB::table('screening_questions')
                    ->whereNotIn('question_number', $activeNumbers)
                    ->update(['is_active' => 0, 'updated_at' => now()]);
            }
        });
    }

    // =========================================================================
    // 2. SCREENINGS & ANSWERS (MySQL tables: `screenings`, `screening_answers`)
    // =========================================================================

<<<<<<< Updated upstream
    private static bool $screeningShareColumnsReady = false;

    public static function ensureScreeningShareColumns(): void
    {
        if (self::$screeningShareColumnsReady) {
            return;
        }

        try {
            $cols = DB::select("SHOW COLUMNS FROM `screenings` LIKE 'shared_with_ngo'");
            if (empty($cols)) {
                DB::statement("ALTER TABLE `screenings` ADD COLUMN `shared_with_ngo` tinyint(1) NOT NULL DEFAULT 0 AFTER `referred`");
                DB::statement("ALTER TABLE `screenings` ADD COLUMN `shared_at` timestamp NULL DEFAULT NULL AFTER `shared_with_ngo`");
                // Preserve visibility only for previously referred/shared reports; unshared stay private (0)
                DB::statement("UPDATE `screenings` SET `shared_with_ngo` = 1, `shared_at` = COALESCE(`created_at`, NOW()) WHERE `referred` = 1");
            }
            self::$screeningShareColumnsReady = true;
        } catch (Throwable $e) {
            report($e);
        }
    }

=======
>>>>>>> Stashed changes
    private static function hydrateScreeningRow(object $row): array
    {
        $answerRows = DB::table('screening_answers')
            ->join('screening_questions', 'screening_answers.question_id', '=', 'screening_questions.question_id')
            ->where('screening_answers.screening_id', $row->screening_id)
            ->orderBy('screening_questions.question_number')
            ->get(['screening_questions.question_number', 'screening_answers.answer']);

        $answers = [];
        foreach ($answerRows as $a) {
            $answers[(int) $a->question_number] = strtoupper($a->answer);
        }

        $ageText = 'N/A';
        if (!empty($row->date_of_birth)) {
            $years = Carbon::parse($row->date_of_birth)->age;
            $ageText = $years . ' ' . ($years === 1 ? 'year old' : 'years old');
        }

        $parentPhone = '-';
        if (!empty($row->profile_data)) {
            $decoded = json_decode($row->profile_data, true);
            if (is_array($decoded)) {
                $parentPhone = $decoded['mobile_phone'] ?: ($decoded['home_phone'] ?: '-');
            }
        }

        return [
            'screening_id' => (int) $row->screening_id,
            'report_id' => $row->report_id,
            'user_id' => (int) $row->user_id,
            'child_id' => $row->child_id ? (int) $row->child_id : 0,
            'child_name' => $row->child_name ?? (($row->full_name ?? 'Parent') . "'s Child"),
            'mykad' => $row->mykad ?? '-',
            'age' => $ageText,
            'gender' => '-',
            'parent_name' => $row->full_name ?? 'Parent',
            'parent_phone' => $parentPhone,
            'parent_email' => $row->email ?? '-',
            'date' => $row->screening_date,
            'score' => (int) $row->score,
            'risk_level' => $row->risk_level,
            'recommendation' => $row->recommendation ?? '',
            'referred' => (bool) $row->referred,
<<<<<<< Updated upstream
            'shared_with_ngo' => (bool) ($row->shared_with_ngo ?? false),
            'shared_at' => $row->shared_at ?? null,
=======
>>>>>>> Stashed changes
            'answers' => $answers,
        ];
    }

    private static function baseScreeningQuery()
    {
<<<<<<< Updated upstream
        self::ensureScreeningShareColumns();

=======
>>>>>>> Stashed changes
        return DB::table('screenings')
            ->leftJoin('users', 'screenings.user_id', '=', 'users.user_id')
            ->leftJoin('children', 'screenings.child_id', '=', 'children.child_id')
            ->leftJoin('parent_profiles', 'screenings.user_id', '=', 'parent_profiles.user_id')
            ->select([
                'screenings.screening_id',
                'screenings.report_id',
                'screenings.user_id',
                'screenings.child_id',
                'screenings.score',
                'screenings.risk_level',
                'screenings.recommendation',
                'screenings.referred',
<<<<<<< Updated upstream
                'screenings.shared_with_ngo',
                'screenings.shared_at',
=======
>>>>>>> Stashed changes
                'screenings.screening_date',
                'users.full_name',
                'users.email',
                'children.child_name',
                'children.mykad',
                'children.date_of_birth',
                'parent_profiles.profile_data',
            ]);
    }

    public static function getScreenings(): array
    {
        $rows = self::baseScreeningQuery()
            ->orderByDesc('screenings.screening_id')
            ->get();

        return $rows->map(fn ($r) => self::hydrateScreeningRow($r))->all();
    }

<<<<<<< Updated upstream
    public static function getSharedScreenings(): array
    {
        $rows = self::baseScreeningQuery()
            ->where('screenings.shared_with_ngo', 1)
            ->orderByDesc('screenings.screening_id')
            ->get();

        return $rows->map(fn ($r) => self::hydrateScreeningRow($r))->all();
    }

=======
>>>>>>> Stashed changes
    public static function getScreeningsForUser(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $rows = self::baseScreeningQuery()
            ->where('screenings.user_id', $userId)
            ->orderByDesc('screenings.screening_id')
            ->get();

        return $rows->map(fn ($r) => self::hydrateScreeningRow($r))->all();
    }

<<<<<<< Updated upstream
    public static function getSharedScreeningsForUser(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $rows = self::baseScreeningQuery()
            ->where('screenings.user_id', $userId)
            ->where('screenings.shared_with_ngo', 1)
            ->orderByDesc('screenings.screening_id')
            ->get();

        return $rows->map(fn ($r) => self::hydrateScreeningRow($r))->all();
    }

=======
>>>>>>> Stashed changes
    public static function findScreening(string $reportId): ?array
    {
        $row = self::baseScreeningQuery()
            ->where('screenings.report_id', $reportId)
            ->first();

        return $row ? self::hydrateScreeningRow($row) : null;
    }

<<<<<<< Updated upstream
    public static function findSharedScreening(string $reportId): ?array
    {
        $row = self::baseScreeningQuery()
            ->where('screenings.report_id', $reportId)
            ->where('screenings.shared_with_ngo', 1)
            ->first();

        return $row ? self::hydrateScreeningRow($row) : null;
    }

=======
>>>>>>> Stashed changes
    public static function findScreeningForUser(string $reportId, int $userId): ?array
    {
        if ($userId <= 0) {
            return null;
        }

        $row = self::baseScreeningQuery()
            ->where('screenings.report_id', $reportId)
            ->where('screenings.user_id', $userId)
            ->first();

        return $row ? self::hydrateScreeningRow($row) : null;
    }

    public static function addScreening(array $record): array
    {
<<<<<<< Updated upstream
        self::ensureScreeningShareColumns();

=======
>>>>>>> Stashed changes
        DB::transaction(function () use ($record) {
            $childId = !empty($record['child_id']) ? (int) $record['child_id'] : null;

            $screeningId = DB::table('screenings')->insertGetId([
                'report_id' => $record['report_id'],
                'user_id' => (int) $record['user_id'],
                'child_id' => $childId,
                'score' => (int) $record['score'],
                'risk_level' => $record['risk_level'],
                'recommendation' => $record['recommendation'] ?? '',
                'referred' => !empty($record['referred']) ? 1 : 0,
<<<<<<< Updated upstream
                'shared_with_ngo' => !empty($record['shared_with_ngo']) ? 1 : 0,
                'shared_at' => !empty($record['shared_with_ngo']) ? now() : null,
=======
>>>>>>> Stashed changes
                'screening_date' => $record['date'] ?? now()->format('Y-m-d'),
                'created_at' => now(),
            ]);

            $questionMap = DB::table('screening_questions')
                ->get(['question_id', 'question_number', 'risk_answer'])
                ->keyBy('question_number');

            $answers = $record['answers'] ?? [];
            foreach ($answers as $num => $ans) {
                $q = $questionMap->get((int) $num);
                if (!$q) {
                    continue;
                }
                $ansClean = strtoupper((string) $ans) === 'YES' ? 'YES' : 'NO';
<<<<<<< Updated upstream
                $isRisk = ($ansClean === self::mchatRiskAnswerForQuestion((int) $q->question_number)) ? 1 : 0;
=======
                $isRisk = ($ansClean === strtoupper($q->risk_answer)) ? 1 : 0;
>>>>>>> Stashed changes

                DB::table('screening_answers')->insert([
                    'screening_id' => $screeningId,
                    'question_id' => (int) $q->question_id,
                    'answer' => $ansClean,
                    'is_risk' => $isRisk,
                ]);
            }
        });

        return $record;
    }

    public static function markScreeningReferred(string $reportId): void
    {
        DB::table('screenings')
            ->where('report_id', $reportId)
            ->update(['referred' => 1]);
    }

<<<<<<< Updated upstream
    public static function markScreeningSharedWithNgo(string $reportId, int $userId): bool
    {
        self::ensureScreeningShareColumns();

        $updated = DB::table('screenings')
            ->where('report_id', $reportId)
            ->where('user_id', $userId)
            ->update([
                'shared_with_ngo' => 1,
                'shared_at' => now(),
            ]);

        return $updated > 0;
    }

    public static function deleteScreenings(array $reportIds): int
    {
        $ids = array_values(array_unique(array_filter(array_map('strval', $reportIds))));
        if (empty($ids)) {
            return 0;
        }

        return DB::transaction(function () use ($ids) {
            $screeningIds = DB::table('screenings')
                ->whereIn('report_id', $ids)
                ->pluck('screening_id')
                ->all();

            if (empty($screeningIds)) {
                return 0;
            }

            DB::table('screening_answers')->whereIn('screening_id', $screeningIds)->delete();
            return DB::table('screenings')->whereIn('screening_id', $screeningIds)->delete();
        });
    }

    // =========================================================================
    // 3. MULTI-CHILD ACTIVE SELECTION (Same parent, multiple children cleanly)
    // =========================================================================

    public static function getChildrenForUser(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        return DB::table('children')
            ->where('user_id', $userId)
            ->orderBy('child_id')
            ->get()
            ->all();
    }

    public static function getActiveChild(int $userId): ?object
    {
        if ($userId <= 0) {
            return null;
        }

        $activeId = (int) session('active_child_id', 0);
        if ($activeId > 0) {
            $child = DB::table('children')
                ->where('user_id', $userId)
                ->where('child_id', $activeId)
                ->first();
            if ($child) {
                return $child;
            }
        }

        $fallback = DB::table('children')
            ->where('user_id', $userId)
            ->orderByDesc('child_id')
            ->first();

        if ($fallback) {
            session(['active_child_id' => (int) $fallback->child_id]);
        } else {
            session()->forget('active_child_id');
        }

        return $fallback;
    }

    public static function setActiveChild(int $userId, int $childId): ?object
    {
        $child = DB::table('children')
            ->where('user_id', $userId)
            ->where('child_id', $childId)
            ->first();

        if (!$child) {
            return null;
        }

        session(['active_child_id' => (int) $child->child_id]);

        $favMap = [
            'Apple' => 'apple',
            'Puzzle' => 'puzzle',
            'Pets' => 'pet',
            'Cars' => 'car',
        ];
        if (!empty($child->favourite_item) && isset($favMap[$child->favourite_item])) {
            $custom = self::getChildCustomization($userId);
            $custom['avatar'] = $favMap[$child->favourite_item];
            self::saveChildCustomization($userId, $custom);
        }

        return $child;
    }

    // =========================================================================
    // 4. CHILD CUSTOMIZATION (MySQL table: `child_customizations`)
=======
    // =========================================================================
    // 3. CHILD CUSTOMIZATION (MySQL table: `child_customizations`)
>>>>>>> Stashed changes
    // =========================================================================

    public static function hasChildCustomization(int $userId): bool
    {
        return DB::table('child_customizations')
            ->where('user_id', $userId)
            ->exists();
    }

    public static function getChildCustomization(int $userId): array
    {
        $row = DB::table('child_customizations')
            ->where('user_id', $userId)
            ->first();

        return [
            'avatar' => $row->avatar ?? 'apple',
            'voice_volume' => isset($row->voice_volume) ? (int) $row->voice_volume : 80,
            'music_volume' => isset($row->music_volume) ? (int) $row->music_volume : 60,
        ];
    }

    public static function saveChildCustomization(int $userId, array $data): void
    {
        $current = self::getChildCustomization($userId);

        DB::table('child_customizations')->updateOrInsert(
            ['user_id' => $userId],
            [
                'avatar' => $data['avatar'] ?? $current['avatar'],
                'voice_volume' => (int) ($data['voice_volume'] ?? $current['voice_volume']),
                'music_volume' => (int) ($data['music_volume'] ?? $current['music_volume']),
                'updated_at' => now(),
            ]
        );
    }

    // =========================================================================
    // 4. PER-CARD PARENT VOICES (MySQL table: `child_card_voices`)
    // =========================================================================

    public static function getCardVoices(int $userId): array
    {
        $rows = DB::table('child_card_voices')
            ->where('user_id', $userId)
            ->get(['card_key', 'file_path']);

        $result = [];
        foreach ($rows as $r) {
            $result[$r->card_key] = $r->file_path;
        }
        return $result;
    }

    public static function saveCardVoice(int $userId, string $cardKey, string $filePath): void
    {
        DB::table('child_card_voices')->updateOrInsert(
            [
                'user_id' => $userId,
                'card_key' => $cardKey,
            ],
            [
                'file_name' => basename($filePath),
                'file_path' => $filePath,
                'updated_at' => now(),
            ]
        );
    }

    public static function deleteCardVoice(int $userId, string $cardKey): void
    {
        DB::table('child_card_voices')
            ->where('user_id', $userId)
            ->where('card_key', $cardKey)
            ->delete();
    }

    // =========================================================================
    // 5. REMINDER SETTINGS & REMINDERS (MySQL: `reminder_settings`, `reminders`)
    // =========================================================================

    public static function getReminderSettings(int $userId): array
    {
        $row = DB::table('reminder_settings')
            ->where('user_id', $userId)
            ->first();

        $timeParts = explode(':', $row->preferred_time ?? '09:00:00');

        return [
            'push_notifications' => $row ? (bool) $row->push_notifications : true,
            'email_summary_weekly' => $row ? (bool) $row->email_summary_weekly : true,
            'app_badges' => $row ? (bool) $row->app_badges : true,
            'preferred_hour' => str_pad($timeParts[0] ?? '09', 2, '0', STR_PAD_LEFT),
            'preferred_minute' => str_pad($timeParts[1] ?? '00', 2, '0', STR_PAD_LEFT),
            'auto_remind_unfinished' => $row ? (bool) $row->auto_remind_unfinished : true,
            'monthly_backup_reminder' => $row ? (bool) $row->monthly_backup_reminder : true,
        ];
    }

    public static function saveReminderSettings(int $userId, array $settings): void
    {
        $hour = str_pad((string) max(0, min(23, (int) ($settings['preferred_hour'] ?? 9))), 2, '0', STR_PAD_LEFT);
        $minute = str_pad((string) max(0, min(59, (int) ($settings['preferred_minute'] ?? 0))), 2, '0', STR_PAD_LEFT);

        DB::table('reminder_settings')->updateOrInsert(
            ['user_id' => $userId],
            [
                'push_notifications' => !empty($settings['push_notifications']) ? 1 : 0,
                'email_summary_weekly' => !empty($settings['email_summary_weekly']) ? 1 : 0,
                'app_badges' => !empty($settings['app_badges']) ? 1 : 0,
                'preferred_time' => "{$hour}:{$minute}:00",
                'auto_remind_unfinished' => !empty($settings['auto_remind_unfinished']) ? 1 : 0,
                'monthly_backup_reminder' => !empty($settings['monthly_backup_reminder']) ? 1 : 0,
                'updated_at' => now(),
            ]
        );
    }

    public static function getReminders(int $userId): array
    {
        return DB::table('reminders')
            ->where('user_id', $userId)
            ->orderBy('is_read')
            ->orderByDesc('reminder_id')
            ->get()
            ->map(fn ($r) => [
                'reminder_id' => (int) $r->reminder_id,
                'title' => $r->title,
                'message' => $r->message ?? '',
                'due_date' => $r->due_date,
                'is_read' => (bool) $r->is_read,
                'created_at' => $r->created_at,
            ])
            ->all();
    }

    public static function addReminder(int $userId, string $title, string $message, string $dueDate): void
    {
        DB::table('reminders')->insert([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'due_date' => $dueDate,
            'is_read' => 0,
            'created_at' => now(),
        ]);
    }

    public static function markReminderRead(int $userId, int $reminderId): void
    {
        DB::table('reminders')
            ->where('user_id', $userId)
            ->where('reminder_id', $reminderId)
            ->update(['is_read' => 1]);
    }

    // =========================================================================
<<<<<<< Updated upstream
    // 6. THERAPIST APPOINTMENTS (MySQL table: `therapist_appointments`)
    // =========================================================================

    private static bool $appointmentsTableReady = false;

    public static function ensureTherapistAppointmentsTable(): void
    {
        if (self::$appointmentsTableReady) {
            return;
        }

        try {
            DB::statement("
                CREATE TABLE IF NOT EXISTS `therapist_appointments` (
                  `appointment_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
                  `booking_code` varchar(40) NOT NULL,
                  `user_id` int UNSIGNED NOT NULL,
                  `child_id` int UNSIGNED DEFAULT NULL,
                  `report_id` varchar(50) DEFAULT NULL,
                  `therapist_name` varchar(150) NOT NULL,
                  `therapist_specialty` varchar(120) NOT NULL,
                  `clinic_name` varchar(200) NOT NULL,
                  `clinic_address` varchar(300) DEFAULT NULL,
                  `therapist_email` varchar(255) DEFAULT NULL,
                  `therapist_phone` varchar(50) DEFAULT NULL,
                  `appointment_date` date NOT NULL,
                  `appointment_time` time NOT NULL,
                  `appointment_mode` enum('In-Person','Online') NOT NULL DEFAULT 'In-Person',
                  `status` enum('Scheduled','Completed','Cancelled') NOT NULL DEFAULT 'Scheduled',
                  `notes` text,
                  `email_sent` tinyint(1) NOT NULL DEFAULT 0,
                  `email_sent_at` timestamp NULL DEFAULT NULL,
                  `created_by` varchar(80) NOT NULL DEFAULT 'admin',
                  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  PRIMARY KEY (`appointment_id`),
                  UNIQUE KEY `uq_booking_code` (`booking_code`),
                  KEY `idx_appointments_user` (`user_id`),
                  KEY `idx_appointments_child` (`child_id`),
                  KEY `idx_appointments_date` (`appointment_date`),
                  CONSTRAINT `fk_appointments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
                  CONSTRAINT `fk_appointments_child` FOREIGN KEY (`child_id`) REFERENCES `children` (`child_id`) ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
            ");
            self::$appointmentsTableReady = true;
        } catch (Throwable $e) {
            report($e);
        }
    }

    private static function baseAppointmentQuery()
    {
        self::ensureTherapistAppointmentsTable();

        return DB::table('therapist_appointments')
            ->leftJoin('users', 'therapist_appointments.user_id', '=', 'users.user_id')
            ->leftJoin('children', 'therapist_appointments.child_id', '=', 'children.child_id')
            ->leftJoin('parent_profiles', 'therapist_appointments.user_id', '=', 'parent_profiles.user_id')
            ->select([
                'therapist_appointments.*',
                'users.full_name as parent_name',
                'users.email as parent_email',
                'children.child_name',
                'children.mykad',
                'parent_profiles.profile_data',
            ]);
    }

    private static function hydrateAppointmentRow(object $row): array
    {
        $parentPhone = '-';
        if (!empty($row->profile_data)) {
            $decoded = json_decode($row->profile_data, true);
            if (is_array($decoded)) {
                $parentPhone = ($decoded['mobile_phone'] ?? '') ?: (($decoded['home_phone'] ?? '') ?: '-');
            }
        }

        return [
            'appointment_id' => (int) $row->appointment_id,
            'booking_code' => $row->booking_code,
            'user_id' => (int) $row->user_id,
            'child_id' => $row->child_id ? (int) $row->child_id : 0,
            'report_id' => $row->report_id ?? '',
            'parent_name' => $row->parent_name ?? 'Parent',
            'parent_email' => $row->parent_email ?? '',
            'parent_phone' => $parentPhone,
            'child_name' => $row->child_name ?? (($row->parent_name ?? 'Parent') . "'s Child"),
            'therapist_name' => $row->therapist_name,
            'therapist_specialty' => $row->therapist_specialty,
            'clinic_name' => $row->clinic_name,
            'clinic_address' => $row->clinic_address ?? '',
            'therapist_email' => $row->therapist_email ?? '',
            'therapist_phone' => $row->therapist_phone ?? '',
            'appointment_date' => $row->appointment_date,
            'appointment_time' => substr((string) $row->appointment_time, 0, 5),
            'appointment_mode' => $row->appointment_mode ?? 'In-Person',
            'status' => $row->status ?? 'Scheduled',
            'notes' => $row->notes ?? '',
            'email_sent' => (bool) $row->email_sent,
            'email_sent_at' => $row->email_sent_at,
            'created_by' => $row->created_by ?? 'admin',
            'created_at' => $row->created_at,
        ];
    }

    public static function getTherapistAppointments(): array
    {
        $rows = self::baseAppointmentQuery()
            ->orderByDesc('therapist_appointments.appointment_date')
            ->orderByDesc('therapist_appointments.appointment_id')
            ->get();

        return $rows->map(fn ($r) => self::hydrateAppointmentRow($r))->all();
    }

    public static function getTherapistAppointmentsForUser(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $rows = self::baseAppointmentQuery()
            ->where('therapist_appointments.user_id', $userId)
            ->orderByDesc('therapist_appointments.appointment_date')
            ->orderByDesc('therapist_appointments.appointment_id')
            ->get();

        return $rows->map(fn ($r) => self::hydrateAppointmentRow($r))->all();
    }

    public static function findTherapistAppointment(int $appointmentId): ?array
    {
        $row = self::baseAppointmentQuery()
            ->where('therapist_appointments.appointment_id', $appointmentId)
            ->first();

        return $row ? self::hydrateAppointmentRow($row) : null;
    }

    public static function createTherapistAppointment(array $data): array
    {
        self::ensureTherapistAppointmentsTable();

        $bookingCode = 'APT-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        $timeFormatted = strlen((string) $data['appointment_time']) === 5
            ? $data['appointment_time'] . ':00'
            : $data['appointment_time'];

        $id = DB::table('therapist_appointments')->insertGetId([
            'booking_code' => $bookingCode,
            'user_id' => (int) $data['user_id'],
            'child_id' => !empty($data['child_id']) ? (int) $data['child_id'] : null,
            'report_id' => !empty($data['report_id']) ? (string) $data['report_id'] : null,
            'therapist_name' => trim((string) $data['therapist_name']),
            'therapist_specialty' => trim((string) $data['therapist_specialty']),
            'clinic_name' => trim((string) $data['clinic_name']),
            'clinic_address' => trim((string) ($data['clinic_address'] ?? '')) ?: null,
            'therapist_email' => trim((string) ($data['therapist_email'] ?? '')) ?: null,
            'therapist_phone' => trim((string) ($data['therapist_phone'] ?? '')) ?: null,
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $timeFormatted,
            'appointment_mode' => $data['appointment_mode'] ?? 'In-Person',
            'status' => 'Scheduled',
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
            'email_sent' => 0,
            'created_by' => (string) ($data['created_by'] ?? 'admin'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return self::findTherapistAppointment($id);
    }

    public static function markAppointmentEmailSent(int $appointmentId): void
    {
        self::ensureTherapistAppointmentsTable();
        DB::table('therapist_appointments')
            ->where('appointment_id', $appointmentId)
            ->update([
                'email_sent' => 1,
                'email_sent_at' => now(),
                'updated_at' => now(),
            ]);
    }

    public static function updateAppointmentStatus(int $appointmentId, string $status): void
    {
        self::ensureTherapistAppointmentsTable();
        DB::table('therapist_appointments')
            ->where('appointment_id', $appointmentId)
            ->update([
                'status' => $status,
                'updated_at' => now(),
            ]);
    }

    public static function deleteTherapistAppointments(array $appointmentIds): int
    {
        self::ensureTherapistAppointmentsTable();
        $ids = array_values(array_unique(array_filter(array_map('intval', $appointmentIds), fn ($v) => $v > 0)));
        if (empty($ids)) {
            return 0;
        }

        return DB::table('therapist_appointments')
            ->whereIn('appointment_id', $ids)
            ->delete();
    }

    public static function deleteParentAccounts(array $userIds): int
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $userIds), fn ($v) => $v > 0)));
        if (empty($ids)) {
            return 0;
        }

        self::ensureTherapistAppointmentsTable();

        return DB::transaction(function () use ($ids) {
            $screeningIds = DB::table('screenings')
                ->whereIn('user_id', $ids)
                ->pluck('screening_id')
                ->all();

            if (!empty($screeningIds)) {
                DB::table('screening_answers')->whereIn('screening_id', $screeningIds)->delete();
            }

            DB::table('screenings')->whereIn('user_id', $ids)->delete();
            DB::table('therapist_appointments')->whereIn('user_id', $ids)->delete();
            DB::table('reminders')->whereIn('user_id', $ids)->delete();
            DB::table('reminder_settings')->whereIn('user_id', $ids)->delete();
            DB::table('child_card_voices')->whereIn('user_id', $ids)->delete();
            DB::table('child_customizations')->whereIn('user_id', $ids)->delete();
            DB::table('parent_voice_records')->whereIn('user_id', $ids)->delete();
            DB::table('password_resets')->whereIn('user_id', $ids)->delete();
            DB::table('parent_profiles')->whereIn('user_id', $ids)->delete();
            DB::table('children')->whereIn('user_id', $ids)->delete();

            return DB::table('users')->whereIn('user_id', $ids)->delete();
        });
    }

    // =========================================================================
    // 7. COMMUNICATION LOG (Safe local log; avoids legacy `child` FK mismatch)
=======
    // 6. COMMUNICATION LOG (Safe local log; avoids legacy `child` FK mismatch)
>>>>>>> Stashed changes
    // =========================================================================

    public static function appendCommunicationLog(int $userId, ?int $childId, string $category, string $label): void
    {
        try {
            $dir = storage_path('app/aess_data');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $path = $dir . DIRECTORY_SEPARATOR . 'communication_logs.json';
            $logs = File::exists($path) ? (json_decode(File::get($path), true) ?: []) : [];
            array_unshift($logs, [
                'user_id' => $userId,
                'child_id' => $childId,
                'category' => $category,
                'label' => $label,
                'created_at' => now()->toDateTimeString(),
            ]);
            File::put($path, json_encode(array_slice($logs, 0, 500), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
