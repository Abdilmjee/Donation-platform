-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2025 at 02:15 AM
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
-- Database: `donation_platform`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'بناء المساجد', 'بناء ', 'بناء المساجد', '2025-05-11 21:41:51', '2025-05-11 21:41:51'),
(2, 'تجديد اثاث المساجد', 'تجديد', 'تجديد', '2025-05-18 23:11:09', '2025-05-18 23:11:09'),
(3, 'ترميم وصيانة المساجد', 'ترميم وصيانة', 'ترميم وصيانة', '2025-05-18 23:11:50', '2025-05-18 23:11:50'),
(4, 'اهداء', 'اهداء', 'اهداء', '2025-05-18 23:13:04', '2025-05-18 23:13:04'),
(5, 'صدقة عامة ', 'صدقة عامة', 'صدقة عامة', '2025-05-18 23:19:21', '2025-05-18 23:19:21'),
(6, 'توفير ماء', 'توفير ماء ', 'توفير ماء', '2025-05-18 23:19:49', '2025-05-18 23:19:49');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `donation_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `donor_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `donation_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded') DEFAULT 'completed',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`donation_id`, `project_id`, `donor_id`, `amount`, `donation_date`, `payment_method`, `transaction_id`, `status`, `notes`) VALUES
(1, 5, NULL, 500.00, '2025-05-13 05:15:16', 'bank_transfer', NULL, 'completed', ''),
(3, 5, NULL, 500.00, '2025-05-13 05:16:13', 'bank_transfer', NULL, 'completed', ''),
(4, 5, NULL, 300.00, '2025-05-13 05:16:13', 'bank_transfer', NULL, 'completed', 'تبرع مجهول'),
(6, 5, NULL, 100.00, '2025-05-13 05:29:34', 'bank_transfer', NULL, 'completed', ''),
(7, 5, NULL, 100.00, '2025-05-13 05:29:34', 'bank_transfer', NULL, 'completed', ''),
(8, 7, NULL, 100.00, '2025-05-23 15:41:47', 'bank_transfer', NULL, 'completed', ''),
(12, 7, NULL, 100.00, '2025-05-23 16:25:21', 'bank_transfer', NULL, 'completed', ''),
(14, 7, NULL, 500.00, '2025-05-25 14:26:50', 'bank_transfer', NULL, 'completed', ''),
(15, 7, NULL, 500.00, '2025-05-25 14:34:19', 'bank_transfer', NULL, 'completed', ''),
(16, 7, NULL, 500.00, '2025-05-25 15:16:05', 'bank_transfer', NULL, 'completed', ''),
(17, 4, NULL, 500.00, '2025-05-25 17:04:08', 'bank_transfer', NULL, 'completed', ''),
(18, 4, NULL, 500.00, '2025-05-25 17:08:09', 'bank_transfer', NULL, 'completed', ''),
(19, 5, NULL, 500.00, '2025-05-25 17:48:35', 'bank_transfer', NULL, 'completed', ''),
(20, 4, NULL, 500.00, '2025-05-25 17:50:29', 'bank_transfer', NULL, 'completed', ''),
(21, 4, NULL, 500.00, '2025-06-14 22:47:30', 'bank_transfer', NULL, 'completed', ''),
(22, 5, NULL, 100.00, '2025-06-14 22:47:30', 'bank_transfer', NULL, 'completed', ''),
(23, 4, NULL, 500.00, '2025-06-14 23:41:02', 'bank_transfer', NULL, 'completed', ''),
(24, 4, NULL, 500.00, '2025-06-14 23:41:02', 'bank_transfer', NULL, 'completed', ''),
(25, 4, NULL, 500.00, '2025-06-15 00:01:49', 'bank_transfer', NULL, 'completed', ''),
(26, 4, NULL, 100.00, '2025-06-15 00:01:49', 'bank_transfer', NULL, 'completed', ''),
(27, 4, NULL, 500.00, '2025-06-15 00:01:49', 'bank_transfer', NULL, 'completed', ''),
(28, 4, NULL, 2000.00, '2025-06-15 00:01:49', 'bank_transfer', NULL, 'completed', ''),
(29, 4, NULL, 5000.00, '2025-06-15 00:01:49', 'bank_transfer', NULL, 'completed', '');

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

CREATE TABLE `donors` (
  `donor_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `media_id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `media_type` enum('image','video','document') NOT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `work_image` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `goal_amount` decimal(10,2) NOT NULL,
  `raised_amount` decimal(10,2) DEFAULT 0.00,
  `status` enum('active','pending','completed','cancelled') DEFAULT 'pending',
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_id`, `title`, `work_image`, `slug`, `description`, `goal_amount`, `raised_amount`, `status`, `category_id`, `created_at`, `updated_at`) VALUES
(4, 'بناء المساجد', 'بناء مساجد 1.png', 'بناء وترميم', 'بناء المساجد', 60000.00, 10100.00, 'active', 1, '2025-05-11 21:44:43', '2025-06-15 00:00:27'),
(5, 'صيانة و ترميم المساجد', 'ترميم مساجد.png', 'ترميم وتجديد المساجد', 'ترميم مساجد', 80000.00, 13000.00, 'active', 1, '2025-05-12 00:26:47', '2025-06-15 00:05:48'),
(7, 'تجديد اثاث المساجد', 'تجديد.png', 'تجديد المساجد', 'تجديد اثاث المساجد', 40000.00, 12650.00, 'active', 1, '2025-05-18 23:06:55', '2025-06-15 00:06:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('admin','editor') DEFAULT 'editor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `role`, `created_at`, `updated_at`) VALUES
(3, 'admin', '$2y$10$LjCJagNWJcQ8/8QqbNoHo.48sAy0xq8li.FTzKn2jXti1Xz/HD1YO', 'admin@gmail.com', 'admin', '2025-05-18 23:26:18', '2025-05-18 23:26:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_slug` (`slug`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`donation_id`),
  ADD KEY `idx_project_id` (`project_id`),
  ADD KEY `idx_donor_id` (`donor_id`);

--
-- Indexes for table `donors`
--
ALTER TABLE `donors`
  ADD PRIMARY KEY (`donor_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`media_id`),
  ADD KEY `idx_project_id` (`project_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_category_id` (`category_id`),
  ADD KEY `idx_slug` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `donors`
--
ALTER TABLE `donors`
  MODIFY `donor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `media_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`),
  ADD CONSTRAINT `donations_ibfk_2` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`donor_id`);

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`);

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
