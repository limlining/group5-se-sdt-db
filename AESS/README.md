# Screening + Notification module (Laragon)

1. Copy this folder to `C:\laragon\www\autism_screening`
2. Start Laragon (Apache + MySQL). Open HeidiSQL / phpMyAdmin and run `sql/schema.sql`
3. Edit `config/config.php` if your DB user/password differ
4. Visit http://localhost/autism_screening/  (or http://autism_screening.test/ with Laragon auto virtual hosts; then set BASE_URL to '')
5. dev_login.php auto-logs in the seeded parent (user_id 1) with child "Adam" - replace with US001 login when merged.
6. Reminders / email retry: run `php cron/send_reminders.php` (Task Scheduler hourly). Emails are saved in storage/mails (MAIL_DRIVER='file').
