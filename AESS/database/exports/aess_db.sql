-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 02:33 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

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
-- Table structure for table `child`
--

CREATE TABLE `child` (
  `childID` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `communicationLevel` enum('non-verbal','words','short phrases') NOT NULL DEFAULT 'non-verbal',
  `favouriteItem` varchar(60) NOT NULL DEFAULT 'apple'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `child`
--

INSERT INTO `child` (`childID`, `name`, `communicationLevel`, `favouriteItem`) VALUES
(1, 'Adam', 'non-verbal', 'apple');

-- --------------------------------------------------------

--
-- Table structure for table `communicationitem`
--

CREATE TABLE `communicationitem` (
  `itemID` int(11) NOT NULL,
  `iconName` varchar(100) NOT NULL,
  `category` enum('I want','I feel') NOT NULL,
  `labelText` varchar(100) NOT NULL,
  `isNegativeEmotion` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `communicationitem`
--

INSERT INTO `communicationitem` (`itemID`, `iconName`, `category`, `labelText`, `isNegativeEmotion`) VALUES
(1, 'play.png', 'I want', 'I want to play', 0),
(2, 'draw.png', 'I want', 'I want to draw', 0),
(3, 'read.png', 'I want', 'I want to read', 0),
(4, 'happy.png', 'I feel', 'I feel happy', 0),
(5, 'sad.png', 'I feel', 'I feel sad', 1),
(6, 'angry.png', 'I feel', 'I feel angry', 1);

-- --------------------------------------------------------

--
-- Table structure for table `communicationlog`
--

CREATE TABLE `communicationlog` (
  `logID` int(11) NOT NULL,
  `childID` int(11) NOT NULL,
  `itemID` int(11) NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `communicationlog`
--

INSERT INTO `communicationlog` (`logID`, `childID`, `itemID`, `timestamp`) VALUES
(1, 1, 1, '2026-12-13 23:15:47'),
(2, 1, 1, '2026-12-13 23:15:53'),
(3, 1, 2, '2026-12-13 23:16:03'),
(4, 1, 3, '2026-12-13 23:16:08'),
(5, 1, 4, '2026-12-13 23:16:14');

-- --------------------------------------------------------

--
-- Table structure for table `voiceclip`
--

CREATE TABLE `voiceclip` (
  `clipID` int(11) NOT NULL,
  `childID` int(11) NOT NULL,
  `itemID` int(11) NOT NULL,
  `audioPath` varchar(255) NOT NULL,
  `duration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `child`
--
ALTER TABLE `child`
  ADD PRIMARY KEY (`childID`);

--
-- Indexes for table `communicationitem`
--
ALTER TABLE `communicationitem`
  ADD PRIMARY KEY (`itemID`);

--
-- Indexes for table `communicationlog`
--
ALTER TABLE `communicationlog`
  ADD PRIMARY KEY (`logID`);

--
-- Indexes for table `voiceclip`
--
ALTER TABLE `voiceclip`
  ADD PRIMARY KEY (`clipID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `child`
--
ALTER TABLE `child`
  MODIFY `childID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `communicationitem`
--
ALTER TABLE `communicationitem`
  MODIFY `itemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `communicationlog`
--
ALTER TABLE `communicationlog`
  MODIFY `logID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `voiceclip`
--
ALTER TABLE `voiceclip`
  MODIFY `clipID` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
