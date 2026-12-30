<?php

namespace App\Http\Controllers;

use App\Services\AessDataStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentNotificationController extends Controller
{
    public function index()
    {
        $userId = (int) Auth::id();
        $settings = AessDataStore::getReminderSettings($userId);
        $reminders = AessDataStore::getReminders($userId);
        $myScreenings = AessDataStore::getScreeningsForUser($userId);
<<<<<<< Updated upstream
        $appointments = AessDataStore::getTherapistAppointmentsForUser($userId);
=======
>>>>>>> Stashed changes

        return view('parent.notifications', [
            'settings' => $settings,
            'reminders' => $reminders,
            'hasScreening' => !empty($myScreenings),
<<<<<<< Updated upstream
            'appointments' => $appointments,
=======
>>>>>>> Stashed changes
        ]);
    }

    public function settings()
    {
        $userId = (int) Auth::id();

        return view('parent.notification-settings', [
            'settings' => AessDataStore::getReminderSettings($userId),
        ]);
    }

    public function saveSettings(Request $request)
    {
        $userId = (int) Auth::id();

        AessDataStore::saveReminderSettings($userId, [
            'push_notifications' => $request->boolean('push_notifications'),
            'email_summary_weekly' => $request->boolean('email_summary_weekly'),
            'app_badges' => $request->boolean('app_badges'),
            'preferred_hour' => $request->input('preferred_hour', 9),
            'preferred_minute' => $request->input('preferred_minute', 0),
            'auto_remind_unfinished' => $request->boolean('auto_remind_unfinished'),
            'monthly_backup_reminder' => $request->boolean('monthly_backup_reminder'),
        ]);

        return back()->with('success', 'Reminder settings saved to database.');
    }

    public function resetSettings()
    {
        $userId = (int) Auth::id();

        AessDataStore::saveReminderSettings($userId, [
            'push_notifications' => true,
            'email_summary_weekly' => true,
            'app_badges' => true,
            'preferred_hour' => '09',
            'preferred_minute' => '00',
            'auto_remind_unfinished' => true,
            'monthly_backup_reminder' => true,
        ]);

        return back()->with('success', 'All reminder settings have been reset to default.');
    }

    public function addRescreenReminder()
    {
        $userId = (int) Auth::id();
        $dueDate = now()->addMonths(6)->format('Y-m-d');

        AessDataStore::addReminder(
            $userId,
            'Re-screen due in 6 months',
            'Scheduled M-CHAT-R follow-up screening reminder.',
            $dueDate
        );

        return redirect()->route('parent.notifications')
            ->with('success', 'Re-screen reminder saved for ' . now()->addMonths(6)->format('d M Y') . '.');
    }

    public function markRead(int $reminderId)
    {
        AessDataStore::markReminderRead((int) Auth::id(), $reminderId);

        return back()->with('success', 'Reminder marked as read.');
    }
}
