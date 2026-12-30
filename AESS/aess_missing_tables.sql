-- ============================================================================
-- AESS Missing Tables SQL Patch (Safe to run on existing `aess_db`)
-- Matches existing `users.user_id` (INT UNSIGNED) & `children.child_id` (INT UNSIGNED)
-- Will NOT alter or delete any of your existing tables or data.
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- ----------------------------------------------------------------------------
-- 1. M-CHAT-R Screening Questions (20 questions, editable by NGO Admin)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `screening_questions` (
  `question_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `question_number` tinyint UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `risk_answer` enum('YES','NO') NOT NULL DEFAULT 'NO',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`question_id`),
  UNIQUE KEY `uq_question_number` (`question_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Seed default 20 official M-CHAT-R questions (Q2, Q5, Q12 are reverse-scored: YES = risk)
INSERT IGNORE INTO `screening_questions` (`question_number`, `question_text`, `risk_answer`) VALUES
(1, 'If you point at something across the room, does your child look at it? (FOR EXAMPLE, if you point at a toy or an animal, does your child look at the toy or animal?)', 'NO'),
(2, 'Have you ever wondered if your child might be deaf?', 'YES'),
(3, 'Does your child enjoy pretending to play? (FOR EXAMPLE, pretend to drink from an empty cup, talk on a phone, or feed a doll or stuffed animal?)', 'NO'),
(4, 'Does your child like climbing on things? (FOR EXAMPLE, furniture, playground equipment, or stairs)', 'NO'),
(5, 'Does your child make unusual finger movements near their eyes? (FOR EXAMPLE, does your child wiggle their fingers close to their eyes?)', 'YES'),
(6, 'Does your child point with one finger to ask for something? (FOR EXAMPLE, pointing to food or a toy that is out of reach?)', 'NO'),
(7, 'Does your child point with one finger to show interest in something? (FOR EXAMPLE, pointing to an airplane in the sky or a truck on the road)', 'NO'),
(8, 'Is your child interested in other children? (FOR EXAMPLE, does your child watch, smile at, or go toward other children?)', 'NO'),
(9, 'Does your child bring things to show you — not for help, but just to share? (FOR EXAMPLE, a flower, a doll, or a toy)', 'NO'),
(10, 'Does your child respond when you call their name? (FOR EXAMPLE, does he/she look up, babble, or stop what he/she is doing when you call?)', 'NO'),
(11, 'Does your child smile back at you when you smile at them?', 'NO'),
(12, 'Does your child get upset by everyday noises? (FOR EXAMPLE, does he/she scream or cry at the sound of a vacuum cleaner or loud music?)', 'YES'),
(13, 'Is your child able to walk?', 'NO'),
(14, 'Does your child look at you when you talk to them, play with them, or dress them?', 'NO'),
(15, 'Does your child try to copy what you do? (FOR EXAMPLE, wave, clap, or make a funny sound?)', 'NO'),
(16, 'If you turn your head to look at something, does your child turn to look too?', 'NO'),
(17, 'Does your child try to get you to watch them? (FOR EXAMPLE, does he/she look at you for praise, or say "look at me"?)', 'NO'),
(18, 'Does your child understand when you tell them to do something? (FOR EXAMPLE, without pointing, can he/she understand "put the book on the chair" or "bring me the blanket"?)', 'NO'),
(19, 'When something new happens, does your child look at you to see how you feel? (FOR EXAMPLE, if he/she hears a strange noise or sees a new toy, will he/she look at your face?)', 'NO'),
(20, 'Does your child enjoy movement activities? (FOR EXAMPLE, being swung on your knee or bounced on your lap?)', 'NO');

-- ----------------------------------------------------------------------------
-- 2. M-CHAT-R Screenings / Reports (Parent sees own user_id; NGO sees all)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `screenings` (
  `screening_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` varchar(50) NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `child_id` int UNSIGNED DEFAULT NULL,
  `score` tinyint UNSIGNED NOT NULL DEFAULT 0,
  `risk_level` enum('Low','Moderate','High') NOT NULL,
  `recommendation` text,
  `referred` tinyint(1) NOT NULL DEFAULT 0,
<<<<<<< Updated upstream
  `shared_with_ngo` tinyint(1) NOT NULL DEFAULT 0,
  `shared_at` timestamp NULL DEFAULT NULL,
=======
>>>>>>> Stashed changes
  `screening_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`screening_id`),
  UNIQUE KEY `uq_report_id` (`report_id`),
  KEY `idx_screenings_user` (`user_id`),
  KEY `idx_screenings_child` (`child_id`),
  KEY `idx_screenings_risk` (`risk_level`),
  KEY `idx_screenings_date` (`screening_date`),
  CONSTRAINT `fk_screenings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_screenings_child` FOREIGN KEY (`child_id`) REFERENCES `children` (`child_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------------------------------------------------------
-- 3. M-CHAT-R Screening Answers (Normalized per-question YES/NO answers)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `screening_answers` (
  `answer_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `screening_id` int UNSIGNED NOT NULL,
  `question_id` int UNSIGNED NOT NULL,
  `answer` enum('YES','NO') NOT NULL,
  `is_risk` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`answer_id`),
  UNIQUE KEY `uq_screening_question` (`screening_id`, `question_id`),
  KEY `idx_answers_question` (`question_id`),
  CONSTRAINT `fk_answers_screening` FOREIGN KEY (`screening_id`) REFERENCES `screenings` (`screening_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_answers_question` FOREIGN KEY (`question_id`) REFERENCES `screening_questions` (`question_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------------------------------------------------------
-- 4. Child Mode Per-Card Parent Voices (🎙️ on each emoji card)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `child_card_voices` (
  `card_voice_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `card_key` varchar(30) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`card_voice_id`),
  UNIQUE KEY `uq_user_card_key` (`user_id`, `card_key`),
  CONSTRAINT `fk_card_voices_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------------------------------------------------------
-- 5. Child Mode Customization (Avatar, Voice Volume, Music Volume)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `child_customizations` (
  `customization_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `avatar` enum('apple','puzzle','pet','car') NOT NULL DEFAULT 'apple',
  `voice_volume` tinyint UNSIGNED NOT NULL DEFAULT 80,
  `music_volume` tinyint UNSIGNED NOT NULL DEFAULT 60,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`customization_id`),
  UNIQUE KEY `uq_customization_user` (`user_id`),
  CONSTRAINT `fk_customization_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------------------------------------------------------
-- 6. Parent Reminder & Notification Settings (Optional Figma Reminders module)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `reminder_settings` (
  `setting_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `push_notifications` tinyint(1) NOT NULL DEFAULT 1,
  `email_summary_weekly` tinyint(1) NOT NULL DEFAULT 1,
  `app_badges` tinyint(1) NOT NULL DEFAULT 1,
  `preferred_time` time NOT NULL DEFAULT '09:00:00',
  `auto_remind_unfinished` tinyint(1) NOT NULL DEFAULT 1,
  `monthly_backup_reminder` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_id`),
  UNIQUE KEY `uq_reminder_settings_user` (`user_id`),
  CONSTRAINT `fk_reminder_settings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `reminders` (
  `reminder_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` varchar(255) DEFAULT NULL,
  `due_date` date NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`reminder_id`),
  KEY `idx_reminders_user` (`user_id`),
  CONSTRAINT `fk_reminders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

<<<<<<< Updated upstream
-- ----------------------------------------------------------------------------
-- 7. NGO Therapist Appointments (Booked by NGO Admin & synced to Parent Email)
-- ----------------------------------------------------------------------------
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

=======
>>>>>>> Stashed changes
COMMIT;
