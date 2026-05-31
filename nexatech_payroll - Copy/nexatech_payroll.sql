-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 31, 2026 at 09:50 PM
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
-- Database: `nexatech_payroll`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `activity_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `action_message` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`activity_id`, `admin_id`, `action_message`, `created_at`) VALUES
(1, 1, 'Added Admin structural credentials parameters context index verification profile mapping coordinate node targeted at identity user resource name value variable configuration map pointer lookup element: Test (test@gmail.com)', '2026-05-31 11:58:14'),
(2, 1, 'Updated Salary / Structural Meta Settings Context Profile for resource registry object trace index code parameter target identification metadata pointer: Gian Flores', '2026-05-31 11:58:45'),
(3, 1, 'Updated Salary / Structural Meta Settings Context Profile for resource registry object trace index code parameter target identification metadata pointer: Gian Flores', '2026-05-31 11:58:52'),
(4, 1, 'Added Employee structural metadata context trace profile targeted at entity name: Test', '2026-05-31 11:59:01'),
(5, 2, 'Paid John Arellano with net salary ₱116,000.00. Bonus: Christmas Bonus (₱1,000.00).', '2026-05-31 18:20:10'),
(6, 2, 'Paid John Arellano with net salary ₱116,000.00. Bonus: Christmas Bonus (₱1,000.00).', '2026-05-31 18:23:43');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `full_name`, `email`, `password`, `created_at`) VALUES
(1, 'Josh Patrick Lim', 'joshpatricklim@gmail.com', '$2y$10$zmUhtM6hgjSwmRKxnTak6.xvMCYYn5M685Oe6wOQHmH3P8z2tRTma', '2026-05-31 10:24:18'),
(2, 'Test', 'test@gmail.com', '$2y$10$0bI87aTrsYm9HDr7944PpevlPpdpUFFqWsMdKkwlXYUZAoftWLHna', '2026-05-31 11:58:14');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `employee_internal_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` enum('On-Time','Late','Absent') NOT NULL,
  `late_hours` decimal(4,2) DEFAULT 0.00 CHECK (`late_hours` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `employee_internal_id`, `date`, `status`, `late_hours`) VALUES
(1, 1, '2026-05-29', 'On-Time', 0.00),
(2, 2, '2026-05-29', 'Late', 1.50),
(3, 3, '2026-05-29', 'On-Time', 0.00),
(4, 4, '2026-05-29', 'Absent', 0.00),
(5, 5, '2026-05-29', 'On-Time', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `department_name`) VALUES
(4, 'Cybersecurity'),
(3, 'Mobile Development'),
(1, 'Software Development'),
(5, 'Technical Support'),
(2, 'Web Development');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_internal_id` int(11) NOT NULL,
  `employee_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `position_id` int(11) NOT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_internal_id`, `employee_id`, `full_name`, `position_id`, `status`, `created_at`) VALUES
(1, 'TT-2026-001', 'Gian Flores', 2, 'Inactive', '2026-05-31 10:24:17'),
(2, 'TT-2026-002', 'John Arellano', 1, 'Active', '2026-05-31 10:24:17'),
(3, 'TT-2026-003', 'Jordan Ebale', 3, 'Active', '2026-05-31 10:24:17'),
(4, 'TT-2026-004', 'Shin Del Rosario', 2, 'Active', '2026-05-31 10:24:17'),
(5, 'TT-2026-005', 'Raven Grande', 5, 'Active', '2026-05-31 10:24:17'),
(6, 'TT-2026-81D4F9', 'Test', 5, 'Inactive', '2026-05-31 11:59:01');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `reset_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payroll`
--

CREATE TABLE `payroll` (
  `payroll_id` int(11) NOT NULL,
  `employee_internal_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `pay_period_month` tinyint(4) NOT NULL CHECK (`pay_period_month` between 1 and 12),
  `pay_period_year` smallint(6) NOT NULL,
  `basic_salary` decimal(12,2) NOT NULL,
  `gross_salary` decimal(12,2) NOT NULL,
  `net_salary` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll`
--

INSERT INTO `payroll` (`payroll_id`, `employee_internal_id`, `admin_id`, `pay_period_month`, `pay_period_year`, `basic_salary`, `gross_salary`, `net_salary`, `created_at`) VALUES
(1, 2, 2, 5, 2026, 115000.00, 116000.00, 116000.00, '2026-05-31 18:20:10'),
(2, 2, 2, 5, 2026, 115000.00, 116000.00, 116000.00, '2026-05-31 18:23:43');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_adjustments`
--

CREATE TABLE `payroll_adjustments` (
  `adjustment_id` int(11) NOT NULL,
  `payroll_id` int(11) NOT NULL,
  `bonuses` decimal(12,2) DEFAULT 0.00 CHECK (`bonuses` >= 0),
  `incentives` decimal(12,2) DEFAULT 0.00 CHECK (`incentives` >= 0),
  `deductions` decimal(12,2) DEFAULT 0.00 CHECK (`deductions` >= 0),
  `thirteenth_month` decimal(12,2) DEFAULT 0.00 CHECK (`thirteenth_month` >= 0),
  `maternity_leave` decimal(12,2) DEFAULT 0.00 CHECK (`maternity_leave` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll_adjustments`
--

INSERT INTO `payroll_adjustments` (`adjustment_id`, `payroll_id`, `bonuses`, `incentives`, `deductions`, `thirteenth_month`, `maternity_leave`) VALUES
(1, 1, 1000.00, 0.00, 0.00, 0.00, 0.00),
(2, 2, 1000.00, 0.00, 0.00, 0.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `payroll_transactions`
--

CREATE TABLE `payroll_transactions` (
  `transaction_id` int(11) NOT NULL,
  `payroll_id` int(11) NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL,
  `status` enum('Paid','Cancelled') NOT NULL DEFAULT 'Paid',
  `cancellation_reason` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll_transactions`
--

INSERT INTO `payroll_transactions` (`transaction_id`, `payroll_id`, `amount_paid`, `status`, `cancellation_reason`, `updated_at`) VALUES
(1, 1, 116000.00, 'Paid', NULL, '2026-05-31 18:20:10'),
(2, 2, 116000.00, 'Paid', NULL, '2026-05-31 18:23:43');

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `position_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `position_name` varchar(100) NOT NULL,
  `base_salary` decimal(12,2) NOT NULL CHECK (`base_salary` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`position_id`, `department_id`, `position_name`, `base_salary`) VALUES
(1, 1, 'Senior Java Software Engineer', 115000.00),
(2, 2, 'Lead Full Stack Web Developer', 95000.00),
(3, 3, 'Senior iOS/Android Specialist', 105000.00),
(4, 4, 'Cyber Threat Intelligence Lead', 125000.00),
(5, 5, 'Tier-3 Infrastructure Support Specialist', 65000.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`activity_id`),
  ADD KEY `fk_logs_admins` (`admin_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_admin_email` (`email`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `uidx_emp_date` (`employee_internal_id`,`date`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `department_name` (`department_name`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_internal_id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`),
  ADD KEY `idx_employee_lookup` (`employee_id`),
  ADD KEY `fk_employees_positions` (`position_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`reset_id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `idx_reset_email_token` (`email`,`token`);

--
-- Indexes for table `payroll`
--
ALTER TABLE `payroll`
  ADD PRIMARY KEY (`payroll_id`),
  ADD KEY `fk_payroll_employees` (`employee_internal_id`),
  ADD KEY `fk_payroll_admins` (`admin_id`);

--
-- Indexes for table `payroll_adjustments`
--
ALTER TABLE `payroll_adjustments`
  ADD PRIMARY KEY (`adjustment_id`),
  ADD KEY `fk_adjustments_payroll` (`payroll_id`);

--
-- Indexes for table `payroll_transactions`
--
ALTER TABLE `payroll_transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `fk_transactions_payroll` (`payroll_id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`position_id`),
  ADD UNIQUE KEY `uidx_dept_position` (`department_id`,`position_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `activity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_internal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `reset_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payroll`
--
ALTER TABLE `payroll`
  MODIFY `payroll_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payroll_adjustments`
--
ALTER TABLE `payroll_adjustments`
  MODIFY `adjustment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payroll_transactions`
--
ALTER TABLE `payroll_transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_logs_admins` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `fk_attendance_employees` FOREIGN KEY (`employee_internal_id`) REFERENCES `employees` (`employee_internal_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `fk_employees_positions` FOREIGN KEY (`position_id`) REFERENCES `positions` (`position_id`) ON UPDATE CASCADE;

--
-- Constraints for table `payroll`
--
ALTER TABLE `payroll`
  ADD CONSTRAINT `fk_payroll_admins` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_payroll_employees` FOREIGN KEY (`employee_internal_id`) REFERENCES `employees` (`employee_internal_id`) ON UPDATE CASCADE;

--
-- Constraints for table `payroll_adjustments`
--
ALTER TABLE `payroll_adjustments`
  ADD CONSTRAINT `fk_adjustments_payroll` FOREIGN KEY (`payroll_id`) REFERENCES `payroll` (`payroll_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payroll_transactions`
--
ALTER TABLE `payroll_transactions`
  ADD CONSTRAINT `fk_transactions_payroll` FOREIGN KEY (`payroll_id`) REFERENCES `payroll` (`payroll_id`) ON UPDATE CASCADE;

--
-- Constraints for table `positions`
--
ALTER TABLE `positions`
  ADD CONSTRAINT `fk_positions_departments` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
