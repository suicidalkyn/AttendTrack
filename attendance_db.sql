-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2026 at 09:49 PM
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
-- Database: `attendance_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time_in` time DEFAULT NULL,
  `time_out` time DEFAULT NULL,
  `status` enum('present','absent','late','half-day','leave') DEFAULT 'present',
  `remarks` text DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `employee_id`, `date`, `time_in`, `time_out`, `status`, `remarks`, `recorded_by`, `created_at`) VALUES
(1, 1, '2026-03-18', '08:01:00', '17:05:00', 'present', NULL, 1, '2026-03-18 09:42:06'),
(2, 2, '2026-03-18', '07:55:00', '17:00:00', 'present', NULL, 1, '2026-03-18 09:42:06'),
(3, 3, '2026-03-18', '09:15:00', '17:00:00', 'late', NULL, 1, '2026-03-18 09:42:06'),
(4, 4, '2026-03-18', NULL, NULL, 'absent', NULL, 1, '2026-03-18 09:42:06'),
(5, 5, '2026-03-18', '08:00:00', '17:00:00', 'present', NULL, 1, '2026-03-18 09:42:06'),
(6, 6, '2026-03-18', '08:30:00', '12:30:00', 'half-day', NULL, 1, '2026-03-18 09:42:06'),
(7, 7, '2026-03-18', '08:05:00', '17:10:00', 'present', NULL, 1, '2026-03-18 09:42:06'),
(8, 8, '2026-03-18', NULL, NULL, 'leave', NULL, 1, '2026-03-18 09:42:06'),
(9, 1, '2026-03-20', '21:42:00', '22:42:00', 'present', '', 2, '2026-03-20 13:39:28'),
(10, 8, '2026-03-20', '23:14:00', '05:14:00', 'absent', 'He is sick, Headache. The proof(Medical Record) is submitted to the office.', 2, '2026-03-20 13:39:28'),
(11, 4, '2026-03-20', NULL, NULL, 'leave', '', 2, '2026-03-20 13:39:28'),
(12, 5, '2026-03-20', NULL, NULL, 'leave', '', 2, '2026-03-20 13:39:28'),
(13, 6, '2026-03-20', NULL, NULL, 'leave', '', 2, '2026-03-20 13:39:28'),
(14, 3, '2026-03-20', NULL, NULL, 'leave', '', 2, '2026-03-20 13:39:28'),
(15, 2, '2026-03-20', NULL, NULL, 'leave', '', 2, '2026-03-20 13:39:28'),
(16, 7, '2026-03-20', NULL, NULL, 'leave', '', 2, '2026-03-20 13:39:28');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department_name`, `description`, `created_at`) VALUES
(1, 'Engineering', 'Software and hardware engineering', '2026-03-18 09:42:06'),
(2, 'Human Resources', 'HR and people management', '2026-03-18 09:42:06'),
(3, 'Finance', 'Accounting and finance', '2026-03-18 09:42:06'),
(4, 'Marketing', 'Marketing and sales', '2026-03-18 09:42:06'),
(5, 'Operations', 'Day-to-day operations', '2026-03-18 09:42:06');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `employee_code` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employee_code`, `first_name`, `last_name`, `email`, `phone`, `department_id`, `position`, `status`, `created_at`) VALUES
(1, 'EMP001', 'Juan', 'dela Cruz', 'juan@gmail.com', '09171234567', 1, 'Software Engineer', 'active', '2026-03-18 09:42:06'),
(2, 'EMP002', 'Maria', 'Santos', 'maria@gmail.com', '09181234567', 2, 'HR Manager', 'active', '2026-03-18 09:42:06'),
(3, 'EMP003', 'Pedro', 'Reyes', 'pedro@gmail.com', '09191234567', 3, 'Accountant', 'active', '2026-03-18 09:42:06'),
(4, 'EMP004', 'Ana', 'Garcia', 'ana@gmail.com', '09201234567', 4, 'Marketing Lead', 'active', '2026-03-18 09:42:06'),
(5, 'EMP005', 'Carlos', 'Lopez', 'carlos@gmail.com', '09211234567', 1, 'Backend Developer', 'active', '2026-03-18 09:42:06'),
(6, 'EMP006', 'Rosa', 'Mendoza', 'rosa@gmail.com', '09221234567', 5, 'Operations Manager', 'active', '2026-03-18 09:42:06'),
(7, 'EMP007', 'Jose', 'Torres', 'jose@gmail.com', '09231234567', 1, 'Frontend Developer', 'active', '2026-03-18 09:42:06'),
(8, 'EMP008', 'Luisa', 'Flores', 'luisa@gmail.com', '09241234567', 2, 'HR Coordinator', 'active', '2026-03-18 09:42:06'),
(9, 'EMP1234', 'Corazon', 'Galang', 'cora@gmail.com', '09977911112', 1, 'Attendance Officer', 'active', '2026-03-20 20:44:27');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `created_at`) VALUES
(1, 'Admin', '2026-03-18 09:42:06'),
(2, 'Staff', '2026-03-18 09:42:06'),
(3, 'Viewer', '2026-03-18 09:42:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 3,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `employee_id` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role_id`, `created_at`, `employee_id`) VALUES
(1, 'Administrator', 'admin@gmail.com', '$2y$10$flGB4Dh.c/neRqA0W/IIJuXiMCF6RVnhWCR89BA7JMKh3uITiKw/y', 1, '2026-03-18 09:42:06', NULL),
(2, 'Staff User', 'staff@gmail.com', '$2y$10$QS1SwFJfepiFEO0KlXsZsOb/5kuLeAE46bh/nIwFQSrIrUG6ZNLAa', 2, '2026-03-18 09:42:06', NULL),
(3, 'Viewer User', 'viewer@gmail.com', '$2y$10$rm5RdQB8Vz8tSpG0kkp4kuQkskjhIaH3Ff/bFd2Eb58xCZesZd/mO', 3, '2026-03-18 09:42:06', NULL),
(4, 'Corazon Galang', 'cora@gmail.com', '$2y$10$SAJoVmsqmwABstK0tbGrnelYYP.Yv1pMliaWm5trF8W5HMaiztz/q', 2, '2026-03-20 15:04:25', NULL),
(6, 'Juan dela Cruz', 'juan@gmail.com', '$2y$10$3pWHSw09zYADVnvWKhEKhOhAQQaAPxZaTGYTF2Qb6BbqafpeBi3Oy', 3, '2026-03-20 19:41:36', 'EMP001'),
(7, 'Luisa Flores', 'luisa@gmail.com', '$2y$10$9THA9IZY274PVxrcJi8txuvmFv.uGI.JwyPKkJWrgxlb2rIyXir6C', 3, '2026-03-20 19:42:26', 'EMP008'),
(8, 'Ana Garcia', 'ana@gmail.com', '$2y$10$1o/D65hleiAKOl3yd/.yqun/Vd2K.1r8ne1O26zqf5sj3wrQ1jPQu', 3, '2026-03-20 19:43:15', 'EMP004'),
(9, 'Carlos Lopez', 'carlos@gmail.com', '$2y$10$h5rVvQ1E0p/G0tQC9QRRi.N9Yt1gNKgJDd9.yXe2C2gyrmM0Zl5SO', 3, '2026-03-20 19:43:49', 'EMP005'),
(10, 'Rosa Mendoza', 'rosa@gmail.com', '$2y$10$e/UZKFRgPDfA9kK1sQCxueA8K8LgszVk6QDCnj6rSAFrxrFExzMKy', 3, '2026-03-20 19:44:40', 'EMP006'),
(11, 'Pedro Reyes', 'pedro@gmail.com', '$2y$10$sO23QM9rfrvZDuZ90c7iNu3J3cFip0yN7LP9SkynzQAwnl6K5rKNa', 3, '2026-03-20 19:45:31', 'EMP003'),
(12, 'Maria Santos', 'maria@gmail.com', '$2y$10$B17YIaxb0V.6Nq2XoBKTOOS4sNSaCnzBYqCXMS6Ed7CwKIMp6oL4K', 3, '2026-03-20 19:46:05', 'EMP002'),
(13, 'Jose Torres', 'jose@gmail.com', '$2y$10$dJ1spkqK7CsQpzKDKsIAs.X7sDFXtXV6/ikUfcG3CvSoUjdpvsxQS', 3, '2026-03-20 19:46:34', 'EMP007');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`employee_id`,`date`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `department_name` (`department_name`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_code` (`employee_code`),
  ADD UNIQUE KEY `employee_code_2` (`employee_code`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `fk_user_employee` (`employee_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

-- --------------------------------------------------------
-- Table structure for table `pending_registrations`
--
CREATE TABLE IF NOT EXISTS `pending_registrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `employee_code` varchar(20) DEFAULT NULL,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_verified` tinyint(1) DEFAULT 0,
  `otp_sent_at` timestamp NULL DEFAULT NULL,
  `status` enum('pending_form','pending_otp','pending_approval') DEFAULT 'pending_form',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `status` (`status`),
  CONSTRAINT `pending_reg_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `email_verifications`
--
CREATE TABLE IF NOT EXISTS `email_verifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `code` varchar(6) NOT NULL,
  `expires_at` datetime NOT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `email` (`email`),
  KEY `expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_code`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- Add leave_requests table for managing employee leave requests

CREATE TABLE IF NOT EXISTS `leave_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_id` int(11) NOT NULL,
  `leave_date` date NOT NULL,
  `reason` text,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_by` int(11) DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `employee_id` (`employee_id`),
  KEY `leave_date` (`leave_date`),
  KEY `status` (`status`),
  UNIQUE KEY `unique_request` (`employee_id`, `leave_date`),
  CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `leave_requests_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `leave_requests_ibfk_3` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Create attendance_requests table for approval-based attendance marking
CREATE TABLE IF NOT EXISTS attendance_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    request_date DATE NOT NULL,
    request_time TIME NOT NULL,
    timezone VARCHAR(50) DEFAULT 'UTC',
    reason TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_by INT,
    approved_at TIMESTAMP NULL,
    rejection_reason TEXT,
    rejected_by INT,
    rejected_at TIMESTAMP NULL,
    
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (rejected_by) REFERENCES users(id) ON DELETE SET NULL,
    
    UNIQUE KEY unique_daily_request (employee_id, request_date),
    INDEX idx_status (status),
    INDEX idx_request_date (request_date),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Create shift_settings table for managing shift times

CREATE TABLE IF NOT EXISTS `shift_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `time_in_start` time NOT NULL,
  `time_in_deadline` time NOT NULL,
  `time_out_start` time NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `recurring` enum('none','weekly','monthly') DEFAULT 'none',
  `week_day` int(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `date` (`date`),
  KEY `week_day` (`week_day`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample shift settings for testing
INSERT INTO `shift_settings` (`date`, `time_in_start`, `time_in_deadline`, `time_out_start`, `created_by`, `recurring`, `week_day`) 
VALUES 
('2026-03-25', '08:00:00', '09:30:00', '17:00:00', 1, 'none', NULL),
('2026-03-26', '08:00:00', '09:30:00', '17:00:00', 1, 'none', NULL);

-- Insert recurring weekly shifts (Monday-Friday)
INSERT INTO `shift_settings` (`time_in_start`, `time_in_deadline`, `time_out_start`, `created_by`, `recurring`, `week_day`) 
VALUES 
('08:00:00', '09:30:00', '17:00:00', 1, 'weekly', 1),
('08:00:00', '09:30:00', '17:00:00', 1, 'weekly', 2),
('08:00:00', '09:30:00', '17:00:00', 1, 'weekly', 3),
('08:00:00', '09:30:00', '17:00:00', 1, 'weekly', 4),
('08:00:00', '09:30:00', '17:00:00', 1, 'weekly', 5);


-- Cleanup script for shift_settings table to fix old data
-- This removes any recurring shifts that have dates set (they should have NULL dates)

-- First, let's check what we have:
-- SELECT id, date, recurring, week_day, time_in_start FROM shift_settings WHERE recurring != 'none' ORDER BY date DESC;

-- Then run this to fix the data:
-- Remove dates from recurring shifts (they should use NULL for date column)
UPDATE shift_settings SET date = NULL WHERE recurring = 'weekly' OR recurring = 'monthly';

-- Optional: Remove any corrupt records with date = '0000-00-00' or year < 1970
DELETE FROM shift_settings WHERE YEAR(date) < 1970 OR date = '0000-00-00-00';

-- Verify the fix:
SELECT id, date, recurring, week_day, time_in_start, time_in_deadline, time_out_start 
FROM shift_settings 
ORDER BY recurring DESC, week_day ASC;

-- You should now see:
-- - One-time shifts with actual dates and recurring='none'
-- - Recurring shifts with NULL dates and recurring='weekly'/'monthly'

  