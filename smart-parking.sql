-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 08:50 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart-parking`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_codes`
--

CREATE TABLE `access_codes` (
  `number` int(11) NOT NULL,
  `visitor_id` varchar(20) NOT NULL,
  `purpose` varchar(50) NOT NULL,
  `code` char(6) NOT NULL,
  `created_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `access_codes`
--

INSERT INTO `access_codes` (`number`, `visitor_id`, `purpose`, `code`, `created_at`, `expires_at`, `used`) VALUES
(1, '517973799', 'interview', '977608', '2026-11-22 00:17:36', '2026-11-23 00:17:36', 0),
(2, '517973799', 'academicVisit', '379231', '2026-11-22 00:17:52', '2026-11-23 00:17:52', 0),
(3, '478916743', 'delivery', '392183', '2026-11-23 06:46:39', '2026-11-24 06:46:39', 0),
(4, '200600900', 'studentVisit', '903009', '2026-11-25 14:24:55', '2026-11-26 14:24:55', 0),
(5, '200600900', 'event', '471731', '2026-11-29 12:40:46', '2026-11-30 12:40:46', 0);

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `work_id` char(6) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`work_id`, `full_name`, `email`, `phone`, `password_hash`, `created_at`) VALUES
('200900', 'Lavender Bobo', 'lavender.bobo@gmail.com', '0725495005', '$2y$10$FM0OJVyJ1GPn.Blr939B2u0M3YOJynhxA9bPzC/1OFHPPqU/IEOCW', '2026-11-25 14:03:50'),
('374920', 'Nathan Baraka', 'nathan.baraka6@gmail.com', '0789657345', '$2y$10$iE2mFM0zu.mDd8N.BfGT4eb46g5kB39HEkocCWyzWkoeucJzri9FS', '2026-11-22 08:00:59');

-- --------------------------------------------------------

--
-- Table structure for table `staffs`
--

CREATE TABLE `staffs` (
  `staff_id` char(6) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `reg_number` varchar(15) NOT NULL,
  `color` varchar(30) NOT NULL,
  `car_type` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staffs`
--

INSERT INTO `staffs` (`staff_id`, `full_name`, `email`, `phone`, `reg_number`, `color`, `car_type`, `password_hash`, `created_at`) VALUES
('200600', 'Fred Bobo', 'fred.bobo@gmail.com', '0773454675', 'KBT 009R', 'Black', 'pickup', '$2y$10$Wr1YdOrwQrpDDKfxQkfxcuFAz0Zq4VsZDvtJKPJ8z1E441s1SbCqe', '2026-11-25 10:59:27'),
('206119', 'Carol Mwangi', 'carol.mwangi@strathmore.edu', '0700000001', 'KDQ 345R', 'Blue', 'suv', '$2y$10$nnyNR1IYNBAQJ7OD3s6A/eyYstDKvpUcpS7XXzSVKcq4J4ws1uM2S', '2026-11-20 23:37:54'),
('345411', 'David Kodongo', 'david.kodzy@strathmore.edu', '0702190792', 'KDA 479Q', 'Silver', 'saloon', '$2y$10$JMXOsYijGeEJTfxDRmOxaeG.E1tmH7ue05wM35J5sabmWvpXqOM8m', '2026-11-21 08:35:32');

-- --------------------------------------------------------

--
-- Table structure for table `staff_feedback`
--

CREATE TABLE `staff_feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `type` varchar(30) NOT NULL,
  `experience` varchar(20) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_feedback`
--

INSERT INTO `staff_feedback` (`id`, `name`, `email`, `type`, `experience`, `rating`, `message`, `created_at`) VALUES
(1, 'Carol Mwangi', 'carol.mwangi@strathmore.edu', 'compliment', 'Excellent', 5, 'The system is perfect.', '2026-11-21 11:49:51'),
(2, 'David Kodongo', 'david.kodzy@strathmore.edu', 'compliment', 'Good', 4, 'The system is helpful', '2026-11-21 11:48:33'),
(3, 'Fred Bobo', 'fred.bobo@gmail.com', 'compliment', 'Excellent', 5, 'The system\'s good', '2026-12-02 01:22:38');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` char(6) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `reg_number` varchar(15) NOT NULL,
  `car_type` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `color` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `full_name`, `email`, `phone`, `reg_number`, `car_type`, `password_hash`, `created_at`, `color`) VALUES
('124314', 'Brian Otieno', 'brian.otieno@strathmore.edu', '0789564345', 'KWR 204L', 'pickup', '$2y$10$LvaBp65Niy.uBEfSlPqV1uAF287WQ0EKKCRR0rBGnLAuf6hshsami', '2026-11-21 08:51:03', 'Black'),
('138942', 'Esther Agolla', 'essy.agolla@strathmore.edu', '0712441292', 'KEA 333B', 'suv', '$2y$10$eMLoMJ.VUbU/S8DLSnG5ie969hGmiNkRKttrP4knVj2wBFM3ebjNS', '2026-11-21 09:06:02', 'White'),
('241941', 'June Bobo', 'june.bobo@strathmore.edu', '0704696930', 'KDT 691E', 'saloon', '$2y$10$LLAhS80II4rOCzRJ0AS.2Ogb98vrYj4EXNZ3VspeJKciex0xRW4qu', '2026-10-28 12:49:59', 'Red'),
('241983', 'Peter Mutua', 'peter.mutua@strathmore.edu', '0720100100', 'KCR 411Z', 'pickup', '$2y$10$Wk/qFEraxgN1vvROcdfGE.uUQXTXk.X3BfUEoJEwG8c.ktCG3sjUS', '2026-11-21 09:11:27', 'Green'),
('416714', 'Alice Waweru', 'alice.waweru@strathmore.edu', '0788654345', 'KDC 890Z', 'saloon', '$2y$10$a0TV/azY8aH27a6sMdE5EuMGUv2FhSVfqwXhp2IgE.fEoaiukkzSq', '2026-11-21 09:01:41', 'Black'),
('600900', 'Amanda Bobo', 'amanda.bobo@gmail.com', '0765764324', 'KDE 675P', 'van', '$2y$10$RZFGbwXt6U1qnIid0yUs6.pKUXb5b7BKwnjc9Lmms/taxxujDWOq6', '2026-11-25 11:13:04', 'Silver');

-- --------------------------------------------------------

--
-- Table structure for table `student_feedback`
--

CREATE TABLE `student_feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `type` varchar(30) NOT NULL,
  `experience` varchar(20) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_feedback`
--

INSERT INTO `student_feedback` (`id`, `name`, `email`, `type`, `experience`, `rating`, `message`, `created_at`) VALUES
(1, 'Amanda Bobo', 'amanda.bobo@gmail.com', 'compliment', 'Okay', 3, 'The system is perfect', '2026-11-25 15:30:38'),
(2, 'Peter Mutua', 'peter.mutua@strathmore.edu', 'compliment', 'Excellent', 5, 'The system works perfectly.', '2026-11-21 10:11:56'),
(3, 'Amanda Bobo', 'amanda.bobo@gmail.com', 'compliment', 'Excellent', 5, 'The system is just too perfect.', '2026-11-30 17:34:33');

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `visitor_id` char(9) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `reg_number` varchar(15) NOT NULL,
  `color` varchar(30) NOT NULL,
  `car_type` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`visitor_id`, `full_name`, `email`, `phone`, `reg_number`, `color`, `car_type`, `password_hash`, `created_at`) VALUES
('200600900', 'Betty Bobo', 'betty.bobo@gmail.com', '0712441292', 'KDT 549P', 'Silver', 'suv', '$2y$10$KJvtnqHNz7EGl7GeB1wMIeI6LiQ34SnQ9vXA535Q/DprRsl/rDhI2', '2026-11-25 13:54:52'),
('478916743', 'Samuel Okoth', 'samuel.okoth@gmail.com', '0723900676', 'KAR 567E', 'Black', 'van', '$2y$10$FGEGSD2R20UFqurnP54yAOW8SS3cq.sRGabPtqkA1SHBjgqfYkcra', '2026-11-23 06:34:54'),
('517973799', 'Wema Bobo', 'wema.bobo@gmail.com', '0724906699', 'KCJ 523U', 'Black', 'saloon', '$2y$10$PDOC5XWsOMnw07adRwjc5u6LuEt1lfd9ecUv4Bhdkj3M4F2FGdoie', '2026-11-21 21:43:13');

-- --------------------------------------------------------

--
-- Table structure for table `visitor_feedback`
--

CREATE TABLE `visitor_feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `type` varchar(30) NOT NULL,
  `experience` varchar(20) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitor_feedback`
--

INSERT INTO `visitor_feedback` (`id`, `name`, `email`, `type`, `experience`, `rating`, `message`, `created_at`) VALUES
(1, 'Wema Bobo', 'wema.bobo@gmail.com', 'compliment', 'Good', 4, 'I love this system.', '2026-11-21 20:18:14'),
(2, 'Betty Bobo', 'betty.bobo@gmail.com', 'bug-report', 'Bad', 2, 'I get log in errors yet right details', '2026-12-03 01:19:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_codes`
--
ALTER TABLE `access_codes`
  ADD PRIMARY KEY (`number`),
  ADD KEY `code` (`code`),
  ADD KEY `visitor_id` (`visitor_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`work_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `staffs`
--
ALTER TABLE `staffs`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `reg_number` (`reg_number`);

--
-- Indexes for table `staff_feedback`
--
ALTER TABLE `staff_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `student_feedback`
--
ALTER TABLE `student_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`visitor_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `visitor_feedback`
--
ALTER TABLE `visitor_feedback`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_codes`
--
ALTER TABLE `access_codes`
  MODIFY `number` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `staff_feedback`
--
ALTER TABLE `staff_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `student_feedback`
--
ALTER TABLE `student_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `visitor_feedback`
--
ALTER TABLE `visitor_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `access_codes`
--
ALTER TABLE `access_codes`
  ADD CONSTRAINT `access_codes_ibfk_1` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
