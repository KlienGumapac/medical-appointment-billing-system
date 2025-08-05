-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2025 at 06:05 PM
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
-- Database: `medical`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `user_type` varchar(50) NOT NULL DEFAULT 'User',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`id`, `email`, `password`, `first_name`, `middle_name`, `last_name`, `contact`, `age`, `sex`, `user_type`, `created_at`) VALUES
(1, 'sample@gmail.com', '123', 'sample123', 'sample123', 'sample123', '123', 1, 'Male', 'Guest', '2025-03-28 12:43:07'),
(2, 'receptionist@gmail.com', '123', '', '', '', '', 0, '', 'User', '2025-03-28 12:50:52'),
(4, 's@gmail.com', '123', 'ss', 'ss', 'ss', '1233', 123, 'Female', 'Guest', '2025-03-31 04:36:33'),
(5, 'doc@gmail.com', '123', 'doctor', 'doctor', 'doctor', '', 0, '', 'Admin', '2025-05-05 14:58:38');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `service` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reminder_sent` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `first_name`, `middle_name`, `last_name`, `contact`, `age`, `sex`, `service`, `appointment_date`, `created_at`, `reminder_sent`) VALUES
(12, 'sample123', 'sample123', 'sample123', '123', 1, 'Male', 'Physical Therapy', '2025-05-07', '2025-05-06 13:23:43', 0);

-- --------------------------------------------------------

--
-- Table structure for table `doctor_leaves`
--

CREATE TABLE `doctor_leaves` (
  `id` int(11) NOT NULL,
  `leave_date` date NOT NULL,
  `reason` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_leaves`
--

INSERT INTO `doctor_leaves` (`id`, `leave_date`, `reason`, `created_at`) VALUES
(1, '2025-04-05', 'smeger', '2025-03-31 14:15:14');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `sent_at` datetime DEFAULT current_timestamp(),
  `seen` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `sent_at`, `seen`) VALUES
(1, 1, 5, 'helo', '2025-05-05 23:50:39', 1),
(2, 5, 1, 'hi', '2025-05-06 00:00:44', 1),
(3, 1, 5, 'sample', '2025-05-06 00:01:05', 1),
(4, 5, 1, 'nice!', '2025-05-06 00:01:13', 1),
(5, 1, 5, 'sample seen', '2025-05-06 00:06:10', 1),
(6, 5, 4, 'hey', '2025-05-06 00:14:08', 1),
(7, 4, 5, 'oy', '2025-05-06 00:14:34', 1),
(8, 1, 5, 'notif', '2025-05-06 00:16:41', 1),
(9, 1, 5, 'another', '2025-05-06 00:17:03', 1),
(10, 1, 5, 'asd', '2025-05-06 00:22:23', 1),
(11, 1, 5, 'asd', '2025-05-06 00:22:37', 1),
(12, 5, 1, 'was', '2025-05-06 00:23:26', 1),
(13, 1, 5, 'asdasdsa', '2025-05-06 00:24:03', 1),
(14, 1, 5, 'hi doc', '2025-05-06 00:46:56', 1);

-- --------------------------------------------------------

--
-- Table structure for table `paid_appointments`
--

CREATE TABLE `paid_appointments` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(10) NOT NULL,
  `service` varchar(255) NOT NULL,
  `appointment_date` datetime NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(50) NOT NULL DEFAULT 'Paid',
  `payment_date` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paid_appointments`
--

INSERT INTO `paid_appointments` (`id`, `first_name`, `middle_name`, `last_name`, `contact`, `age`, `sex`, `service`, `appointment_date`, `total_amount`, `payment_method`, `payment_status`, `payment_date`, `created_at`) VALUES
(7, 'sample123', 'sample123', 'sample123', '123', 1, 'Male', 'General Consultation', '2025-04-04 00:00:00', 1000.00, 'Credit Card', 'Paid', '2025-04-02 00:58:31', '2025-04-02 00:58:31'),
(8, 'sample123', 'sample123', 'sample123', '123', 1, 'Male', 'Dental Checkup', '2025-05-05 00:00:00', 500.00, 'GCash', 'Paid', '2025-05-06 18:20:58', '2025-05-06 18:20:58');

-- --------------------------------------------------------

--
-- Table structure for table `pending_appointment`
--

CREATE TABLE `pending_appointment` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` enum('Male','Female','Other') NOT NULL,
  `service` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pending_appointment`
--

INSERT INTO `pending_appointment` (`id`, `first_name`, `middle_name`, `last_name`, `contact`, `age`, `sex`, `service`, `appointment_date`, `status`, `created_at`) VALUES
(10, 'sample123', 'sample123', 'sample123', '123', 1, 'Male', 'Dental Checkup', '2025-05-24', 'Pending', '2025-05-06 13:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `pending_billing`
--

CREATE TABLE `pending_billing` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `sex` varchar(10) DEFAULT NULL,
  `service` varchar(255) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','paid') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `appointment_date` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pending_billing`
--

INSERT INTO `pending_billing` (`id`, `first_name`, `middle_name`, `last_name`, `contact`, `age`, `sex`, `service`, `total_amount`, `status`, `created_at`, `appointment_date`) VALUES
(6, 'sample123', 'sample123', 'sample123', '123', 1, 'Male', 'General Consultation', 1000.00, 'paid', '2025-04-01 16:58:21', '2025-04-04'),
(7, 'sample123', 'sample123', 'sample123', '123', 1, 'Male', 'Dental Checkup', 500.00, 'paid', '2025-05-06 10:20:32', '2025-05-05');

-- --------------------------------------------------------

--
-- Table structure for table `record`
--

CREATE TABLE `record` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` enum('Male','Female','Other') NOT NULL,
  `service` varchar(255) NOT NULL,
  `appointment_date` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'Unpaid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `record`
--

INSERT INTO `record` (`id`, `first_name`, `middle_name`, `last_name`, `contact`, `age`, `sex`, `service`, `appointment_date`, `created_at`, `status`) VALUES
(10, 'sample123', 'sample123', 'sample123', '123', 1, 'Male', 'General Consultation', '2025-04-04 00:00:00', '2025-04-01 15:28:24', 'Paid'),
(11, 'sample123', 'sample123', 'sample123', '123', 1, 'Male', 'Dental Checkup', '2025-05-05 00:00:00', '2025-05-05 07:30:44', 'Paid');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_leaves`
--
ALTER TABLE `doctor_leaves`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paid_appointments`
--
ALTER TABLE `paid_appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pending_appointment`
--
ALTER TABLE `pending_appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pending_billing`
--
ALTER TABLE `pending_billing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `record`
--
ALTER TABLE `record`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `doctor_leaves`
--
ALTER TABLE `doctor_leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `paid_appointments`
--
ALTER TABLE `paid_appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pending_appointment`
--
ALTER TABLE `pending_appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pending_billing`
--
ALTER TABLE `pending_billing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `record`
--
ALTER TABLE `record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
