-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2026 at 06:45 PM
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
-- Database: `clinic_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `schedule_date_id` int(11) NOT NULL,
  `schedule_slot_id` int(11) NOT NULL,
  `status` enum('Pending','Approved','Completed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `doctor_id`, `schedule_date_id`, `schedule_slot_id`, `status`, `created_at`) VALUES
(1, 1, 3, 3, 6, 'Cancelled', '2026-06-25 03:47:32'),
(2, 2, 3, 5, 18, 'Approved', '2026-06-25 08:40:51'),
(3, 3, 3, 5, 18, 'Approved', '2026-06-25 10:08:39'),
(4, 4, 3, 3, 6, 'Approved', '2026-06-25 10:13:12'),
(5, 5, 3, 4, 14, 'Approved', '2026-06-25 10:23:16'),
(6, 6, 3, 3, 7, 'Cancelled', '2026-06-25 10:36:23');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `doctor_name` varchar(150) DEFAULT NULL,
  `specialization` varchar(150) DEFAULT NULL,
  `sex` varchar(20) DEFAULT NULL,
  `doctor_key` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `profile_photo`, `doctor_name`, `specialization`, `sex`, `doctor_key`, `created_at`) VALUES
(1, '1782219949_download (1).jpg', 'LEMON', 'Pediatrician', 'Male', '49917CVRAT', '2026-06-23 13:05:49'),
(3, '1782222632_download (1).jpg', 'GLADYS', 'Pediatrician', 'Female', '27682PGSYC', '2026-06-23 13:50:32'),
(4, '1782288246_download (1).jpg', 'JHON', 'Pediatrician', 'Male', '45993DDZXG', '2026-06-24 08:04:06'),
(5, '1782289730_download (1).jpg', 'Lyn', 'Surgery', 'Female', '64217VBVPB', '2026-06-24 08:28:50');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_keys`
--

CREATE TABLE `doctor_keys` (
  `key_id` int(11) NOT NULL,
  `doctor_name` varchar(150) DEFAULT NULL,
  `doctor_key` varchar(20) DEFAULT NULL,
  `status` varchar(30) DEFAULT 'Unused'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_keys`
--

INSERT INTO `doctor_keys` (`key_id`, `doctor_name`, `doctor_key`, `status`) VALUES
(1, 'LEMON', '49917CVRAT', 'Active'),
(2, 'GLADYS', '27682PGSYC', 'Active'),
(3, 'JHON', '45993DDZXG', 'Active'),
(4, 'Lyn', '64217VBVPB', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_schedules`
--

CREATE TABLE `doctor_schedules` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `schedule_date` date NOT NULL,
  `schedule_time` varchar(50) NOT NULL,
  `slot_limit` int(11) NOT NULL DEFAULT 10,
  `status` enum('open','closed') DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctor_schedule_dates`
--

CREATE TABLE `doctor_schedule_dates` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `schedule_date` date NOT NULL,
  `status` enum('open','closed') DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_schedule_dates`
--

INSERT INTO `doctor_schedule_dates` (`id`, `doctor_id`, `schedule_date`, `status`, `created_at`) VALUES
(3, 3, '2026-06-24', 'open', '2026-06-24 06:33:28'),
(4, 3, '2026-06-25', 'open', '2026-06-24 06:33:51'),
(5, 3, '2026-06-26', 'open', '2026-06-24 06:36:55'),
(6, 5, '2026-06-24', 'open', '2026-06-24 08:04:50'),
(7, 5, '2026-06-26', 'open', '2026-06-24 08:06:06'),
(8, 6, '2026-06-24', 'open', '2026-06-24 10:35:39'),
(9, 6, '2026-06-25', 'open', '2026-06-24 10:36:11'),
(10, 4, '2026-07-14', 'open', '2026-06-24 16:18:22'),
(11, 3, '2026-06-27', 'open', '2026-06-24 16:32:38'),
(12, 1, '2026-06-25', 'open', '2026-06-25 10:04:46');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_schedule_slots`
--

CREATE TABLE `doctor_schedule_slots` (
  `id` int(11) NOT NULL,
  `schedule_date_id` int(11) NOT NULL,
  `schedule_time` varchar(50) NOT NULL,
  `slot_limit` int(11) DEFAULT 10,
  `booked_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_schedule_slots`
--

INSERT INTO `doctor_schedule_slots` (`id`, `schedule_date_id`, `schedule_time`, `slot_limit`, `booked_count`) VALUES
(6, 3, '8:00 AM - 9:00 AM', 10, 0),
(7, 3, '9:00 AM - 10:00 AM', 10, 0),
(8, 3, '10:00 AM - 11:00 AM', 10, 0),
(9, 3, '11:00 AM - 12:00 PM', 10, 0),
(10, 3, '1:00 PM - 2:00 PM', 10, 0),
(11, 3, '2:00 PM - 3:00 PM', 10, 0),
(12, 3, '3:00 PM - 4:00 PM', 10, 0),
(13, 4, '8:00 AM - 9:00 AM', 10, 0),
(14, 4, '9:00 AM - 10:00 AM', 10, 0),
(15, 4, '10:00 AM - 11:00 AM', 10, 0),
(16, 4, '1:00 PM - 2:00 PM', 5, 0),
(17, 4, '2:00 PM - 3:00 PM', 5, 0),
(18, 5, '8:00 AM - 9:00 AM', 10, 0),
(19, 5, '9:00 AM - 10:00 AM', 10, 0),
(20, 5, '10:00 AM - 11:00 AM', 10, 0),
(21, 6, '8:00 AM - 9:00 AM', 5, 0),
(22, 6, '9:00 AM - 10:00 AM', 5, 0),
(23, 6, '10:00 AM - 11:00 AM', 5, 0),
(24, 7, '8:00 AM - 9:00 AM', 10, 0),
(25, 7, '9:00 AM - 10:00 AM', 4, 0),
(26, 7, '10:00 AM - 11:00 AM', 10, 0),
(27, 7, '11:00 AM - 12:00 PM', 10, 0),
(28, 7, '1:00 PM - 2:00 PM', 10, 0),
(29, 7, '2:00 PM - 3:00 PM', 5, 0),
(30, 7, '3:00 PM - 4:00 PM', 4, 0),
(31, 8, '8:00 AM - 9:00 AM', 10, 0),
(32, 8, '9:00 AM - 10:00 AM', 10, 0),
(33, 9, '8:00 AM - 9:00 AM', 10, 0),
(34, 9, '9:00 AM - 10:00 AM', 10, 0),
(35, 9, '10:00 AM - 11:00 AM', 10, 0),
(36, 9, '11:00 AM - 12:00 PM', 10, 0),
(37, 9, '1:00 PM - 2:00 PM', 5, 0),
(38, 9, '2:00 PM - 3:00 PM', 5, 0),
(39, 9, '3:00 PM - 4:00 PM', 5, 0),
(40, 10, '8:00 AM - 9:00 AM', 10, 0),
(41, 10, '9:00 AM - 10:00 AM', 10, 0),
(42, 10, '10:00 AM - 11:00 AM', 10, 0),
(43, 11, '3:00 PM - 4:00 PM', 1, 0),
(44, 12, '8:00 AM - 9:00 AM', 1, 0),
(45, 12, '9:00 AM - 10:00 AM', 4, 0);

-- --------------------------------------------------------

--
-- Table structure for table `holidays`
--

CREATE TABLE `holidays` (
  `holiday_id` int(11) NOT NULL,
  `holiday_name` varchar(100) DEFAULT NULL,
  `holiday_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('Unread','Read') DEFAULT 'Unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `message`, `status`, `created_at`) VALUES
(1, 'Appointment of  has been Approved.', 'Unread', '2026-06-25 10:11:13'),
(2, 'Appointment of  has been Approved.', 'Unread', '2026-06-25 10:13:45'),
(3, 'Appointment of Amelia Charlotte Davies has been Approved.', 'Unread', '2026-06-25 10:23:26'),
(4, 'Appointment of Isla Victoria Jones has been Cancelled.', 'Unread', '2026-06-25 10:36:30');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `birthdate` date NOT NULL,
  `age` int(11) NOT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `province` varchar(100) NOT NULL,
  `city_municipality` varchar(100) NOT NULL,
  `barangay` varchar(100) NOT NULL,
  `street_number` varchar(255) DEFAULT NULL,
  `gmail` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Completed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `full_name`, `birthdate`, `age`, `sex`, `province`, `city_municipality`, `barangay`, `street_number`, `gmail`, `username`, `password`, `status`, `created_at`) VALUES
(1, 'Noah', '2001-07-14', 24, 'Female', 'Zamboanga del Sur', 'Pagadian City', 'Kalasan', 'Purok 5', 'gladysticing@gmail.com', 'noah', 'noah', 'Cancelled', '2026-06-25 03:47:32'),
(2, 'Yash Yee', '2004-10-12', 21, 'Male', 'Zamboanga del Sur', 'Pagadian City', 'Kawit', 'Purok 5', 'yash@gmail.com', 'yash', 'yash', 'Approved', '2026-06-25 08:40:50'),
(3, 'king', '2021-06-03', 5, 'Female', 'Zamboanga del Sur', 'Pagadian City', 'Kalasan', 'Purok 5', 'yash@gmail.com', 'king', 'king', 'Approved', '2026-06-25 10:08:39'),
(4, 'loyd', '2022-01-03', 4, 'Female', 'Zamboanga del Sur', 'Pagadian City', 'Lourdes', 'Purok 5', 'yash@gmail.com', 'loyd', 'loyd', 'Approved', '2026-06-25 10:13:12'),
(5, 'Amelia Charlotte Davies', '2002-11-11', 23, 'Female', 'Zamboanga del Sur', 'Pagadian City', 'Lourdes', 'Purok 2a', 'Amelia@gmail.com', 'Amelia', 'Amelia ', 'Approved', '2026-06-25 10:23:16'),
(6, 'Isla Victoria Jones', '2003-12-11', 22, 'Male', 'Zamboanga del Sur', 'Pagadian City', 'Kawit', 'Purok 2a', 'Amelia@gmail.com', 'isla', 'isla', 'Cancelled', '2026-06-25 10:36:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` enum('staff','doctor','patient') NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `username`, `password`, `created_at`) VALUES
(1, 'staff', 'staffadmin', 'staff_clinic', '2026-06-23 02:39:41'),
(3, 'doctor', 'Kim', 'kim', '2026-06-23 13:31:18'),
(4, 'doctor', 'glad', 'glad', '2026-06-23 13:50:32'),
(5, 'doctor', 'JHON', 'JHON', '2026-06-24 08:04:06'),
(6, 'doctor', 'lyn', 'lyn', '2026-06-24 08:28:50'),
(7, 'patient', 'noah', 'noah', '2026-06-25 03:47:32'),
(8, 'patient', 'yash', 'yash', '2026-06-25 08:40:51'),
(9, 'patient', 'king', 'king', '2026-06-25 10:08:39'),
(10, 'patient', 'loyd', 'loyd', '2026-06-25 10:13:12'),
(11, 'patient', 'Amelia', 'Amelia ', '2026-06-25 10:23:16'),
(12, 'patient', 'isla', 'isla', '2026-06-25 10:36:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`);

--
-- Indexes for table `doctor_keys`
--
ALTER TABLE `doctor_keys`
  ADD PRIMARY KEY (`key_id`);

--
-- Indexes for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_schedule_dates`
--
ALTER TABLE `doctor_schedule_dates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_schedule_slots`
--
ALTER TABLE `doctor_schedule_slots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `holidays`
--
ALTER TABLE `holidays`
  ADD PRIMARY KEY (`holiday_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `doctor_keys`
--
ALTER TABLE `doctor_keys`
  MODIFY `key_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctor_schedule_dates`
--
ALTER TABLE `doctor_schedule_dates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `doctor_schedule_slots`
--
ALTER TABLE `doctor_schedule_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `holidays`
--
ALTER TABLE `holidays`
  MODIFY `holiday_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
