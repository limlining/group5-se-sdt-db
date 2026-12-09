-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261103.6f240a8f64
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 09, 2026 at 12:10 PM
-- Server version: 26.10.0
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aess_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--
CREATE TABLE `admins` (
  `admin_id` int UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$12$XEJOk9qQGwaWipn9Tn26fuLSc3vnvX4IpMPRt4eGjwRYn2LCpnH0.', '2026-12-09 07:09:36');

-- --------------------------------------------------------

--
-- Table structure for table `children`
--
CREATE TABLE `children` (
  `child_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `child_name` varchar(100) NOT NULL,
  `date_of_birth` date NOT NULL,
  `mykad` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `favourite_item` varchar(50) DEFAULT NULL,
  `communication_level` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `children`
--

INSERT INTO `children` (`child_id`, `user_id`, `child_name`, `date_of_birth`, `mykad`, `photo`, `favourite_item`, `communication_level`, `created_at`) VALUES
(1, 1, 'sss', '2026-11-13', '00256582399', 'assets/uploads/eb8110faf833127bacbb76565d1c130a.jpg', 'Puzzle', 'Non-verbal', '2026-12-05 13:28:40');

-- --------------------------------------------------------

--
-- Table structure for table `parent_profiles`
--
CREATE TABLE `parent_profiles` (
  `profile_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `profile_data` longtext,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parent_profiles`
--

INSERT INTO `parent_profiles` (`profile_id`, `user_id`, `profile_data`, `created_at`, `updated_at`) VALUES
(1, 2, '{\"marital_status\":[],\"education_level\":[],\"employment_type\":[],\"employment_status\":[],\"citizenship\":[],\"number_of_children\":\"\",\"home_phone\":\"\",\"office_phone\":\"\",\"mobile_phone\":\"\",\"email\":\"\",\"correspondence_address\":\"\",\"city\":\"\",\"postal_code\":\"\",\"state\":\"\",\"other_education\":\"\",\"field_of_study\":\"\",\"institution\":\"\",\"work\":\"\",\"employer_name\":\"\",\"employer_phone\":\"\",\"employer_address\":\"\",\"employer_city\":\"\",\"employer_postal_code\":\"\",\"employer_state\":\"\",\"income\":\"\",\"other_income\":\"\",\"job_search\":\"\",\"kin_mykad\":\"\",\"kin_passport\":\"\",\"kin_full_name\":\"\",\"other_citizenship\":\"\",\"kin_relationship\":\"\",\"kin_employment\":\"\",\"kin_income\":\"\",\"kin_permanent_address\":\"\",\"kin_postal_code\":\"\",\"kin_city\":\"\",\"kin_state\":\"\",\"kin_home_phone\":\"\",\"kin_office_phone\":\"\",\"kin_mobile_phone\":\"\",\"kin_email\":\"\",\"kin_correspondence_address\":\"\"}', '2026-12-07 14:08:59', '2026-12-07 14:08:59');

-- --------------------------------------------------------

--
-- Table structure for table `parent_voice_records`
--
CREATE TABLE `parent_voice_records` (
  `voice_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `voice_type` enum('Non-verbal','Single Word','Short Phrases') NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--
CREATE TABLE `password_resets` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token_hash`, `expires_at`, `used_at`, `created_at`) VALUES
(26, 2, 'c39aabf3660cb6554fadb591d4ebd04fe6dcfb7daf9992898633a2aed55aeb39', '2026-12-07 17:03:25', NULL, '2026-12-07 16:03:25'),
(34, 1, '4bf1fd1bb2170ae3b47f04725c9ac68234ea81b197fc439ef2f848d57f001f74', '2026-12-09 06:06:10', NULL, '2026-12-08 21:06:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `user_id` int UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `profile_setup_completed` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password_hash`, `created_at`, `profile_setup_completed`) VALUES
(1, 'limlining', 'limning0429@gmail.com', '$2y$12$X/Bw.5.x1OmSQ9NNLQ5LSucNH3dooC.huKLySKDJCD3koeZ3V35l.', '2026-12-05 13:14:10', 1),
(2, 'LIM LI NING', 'limlining@graduate.utm.my', '$2y$10$/EpTu.rgdg9F.xGfYMmU3eGMPhkywCz9Opow5HGhSPV0bi1pR/kja', '2026-12-06 13:34:42', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `children`
--
ALTER TABLE `children`
  ADD PRIMARY KEY (`child_id`),
  ADD KEY `fk_children_user` (`user_id`);

--
-- Indexes for table `parent_profiles`
--
ALTER TABLE `parent_profiles`
  ADD PRIMARY KEY (`profile_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `parent_voice_records`
--
ALTER TABLE `parent_voice_records`
  ADD PRIMARY KEY (`voice_id`),
  ADD KEY `fk_parent_voice_user` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_token_hash` (`token_hash`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `children`
--
ALTER TABLE `children`
  MODIFY `child_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `parent_profiles`
--
ALTER TABLE `parent_profiles`
  MODIFY `profile_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `parent_voice_records`
--
ALTER TABLE `parent_voice_records`
  MODIFY `voice_id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `children`
--
ALTER TABLE `children`
  ADD CONSTRAINT `fk_children_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `parent_profiles`
--
ALTER TABLE `parent_profiles`
  ADD CONSTRAINT `fk_parent_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `parent_voice_records`
--
ALTER TABLE `parent_voice_records`
  ADD CONSTRAINT `fk_parent_voice_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_password_resets_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
