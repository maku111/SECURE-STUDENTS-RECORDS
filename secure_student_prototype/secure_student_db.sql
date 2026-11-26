-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2026 at 03:31 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `secure_student_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `app_users`
--

CREATE TABLE `app_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','receptionist','student') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_users`
--

INSERT INTO `app_users` (`id`, `username`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin_demo', '$2y$10$w2le1E1tOEPsdJEHmM5rmuxhmoq3xtZz5VJMPYqqiLhNiKgTKD3zO', 'admin', '2026-11-25 14:12:18'),
(2, 'reception_demo', '$2y$10$vzjgvolv/AQZxB8nhnc8VuHzNT2ztzJxgI12ZVE9DIXugLbjjr6na', 'receptionist', '2026-11-25 14:12:18'),
(3, 'student_demo', '$2y$10$pGgBMXkFVEvTYv6KmWHoPepzVbjitO.3SD/NFNmq7NwALnFdOVUjy', 'student', '2026-11-25 14:12:18');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `audit_id` int(11) NOT NULL,
  `student_id` varchar(30) DEFAULT NULL,
  `action_type` varchar(20) NOT NULL,
  `performed_by` varchar(100) NOT NULL,
  `old_name` varchar(100) DEFAULT NULL,
  `new_name` varchar(100) DEFAULT NULL,
  `action_time` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`audit_id`, `student_id`, `action_type`, `performed_by`, `old_name`, `new_name`, `action_time`) VALUES
(1, 'AUDIT001', 'INSERT', 'reception_user@localhost', NULL, 'Audit Test Student', '2026-11-25 13:19:05'),
(2, 'AUDIT001', 'UPDATE', 'admin_user@localhost', 'Audit Test Student', 'Audit Updated Student', '2026-11-25 13:23:38'),
(3, 'AUDIT001', 'DELETE', 'admin_user@localhost', 'Audit Updated Student', NULL, '2026-11-25 13:23:55'),
(4, '2410144', 'INSERT', 'app_user@localhost', NULL, 'Tafadzwa Kamona', '2026-11-25 14:18:53'),
(5, 'ZUT006', 'UPDATE', 'app_user@localhost', 'Grace Tembo', 'Grace Tembo', '2026-11-25 14:19:07');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(30) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `programme` varchar(100) NOT NULL,
  `year_of_study` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `full_name`, `email`, `programme`, `year_of_study`, `created_at`) VALUES
(1, 'ZUT001', 'John Banda', 'john@gmail.com', 'Cyber Security', 3, '2026-11-25 12:19:33'),
(2, 'ZUT002', 'Mary Phiri', 'mary@gmail.com', 'Information Technology', 2, '2026-11-25 12:19:33'),
(3, 'ZUT003', 'Peter Zulu', 'peter@gmail.com', 'Computer Science', 3, '2026-11-25 12:19:33'),
(7, 'ZUT006', 'Grace Tembo', 'grace@gmail.com', 'Cyber Security', 6, '2026-11-25 12:57:07'),
(10, '2410144', 'Tafadzwa Kamona', 'taffy@gmail.com', 'BBA', 3, '2026-11-25 14:18:53');

--
-- Triggers `students`
--
DELIMITER $$
CREATE TRIGGER `after_student_delete` AFTER DELETE ON `students` FOR EACH ROW INSERT INTO audit_logs
(
    student_id,
    action_type,
    performed_by,
    old_name,
    new_name
)
VALUES
(
    OLD.student_id,
    'DELETE',
    USER(),
    OLD.full_name,
    NULL
)
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_student_insert` AFTER INSERT ON `students` FOR EACH ROW INSERT INTO audit_logs
(
    student_id,
    action_type,
    performed_by,
    old_name,
    new_name
)
VALUES
(
    NEW.student_id,
    'INSERT',
    USER(),
    NULL,
    NEW.full_name
)
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_student_update` AFTER UPDATE ON `students` FOR EACH ROW INSERT INTO audit_logs
(
    student_id,
    action_type,
    performed_by,
    old_name,
    new_name
)
VALUES
(
    NEW.student_id,
    'UPDATE',
    USER(),
    OLD.full_name,
    NEW.full_name
)
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_users`
--
ALTER TABLE `app_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`audit_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `app_users`
--
ALTER TABLE `app_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `audit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
