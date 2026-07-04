-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2026 at 05:41 PM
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
-- Database: `gas_monitoring_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `device_status`
--

CREATE TABLE `device_status` (
  `status_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_online` tinyint(1) DEFAULT 0,
  `last_seen` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `device_status`
--

INSERT INTO `device_status` (`status_id`, `user_id`, `is_online`, `last_seen`) VALUES
(1, 1, 1, '2025-11-21 13:05:52');

-- --------------------------------------------------------

--
-- Table structure for table `gas_control`
--

CREATE TABLE `gas_control` (
  `control_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `gas_flow` tinyint(1) DEFAULT 1,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gas_control`
--

INSERT INTO `gas_control` (`control_id`, `user_id`, `gas_flow`, `last_updated`) VALUES
(1, 1, 1, '2025-11-21 13:05:42');

-- --------------------------------------------------------

--
-- Table structure for table `gas_readings`
--

CREATE TABLE `gas_readings` (
  `reading_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `gas_value` int(11) NOT NULL,
  `alert` tinyint(1) DEFAULT 0,
  `reading_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gas_readings`
--

INSERT INTO `gas_readings` (`reading_id`, `user_id`, `gas_value`, `alert`, `reading_time`) VALUES
(181, 1, 880, 0, '2025-11-20 12:33:25'),
(182, 1, 778, 0, '2025-11-20 12:33:32'),
(183, 1, 2321, 1, '2025-11-20 12:34:22'),
(184, 1, 1989, 1, '2025-11-20 12:34:24'),
(185, 1, 1631, 1, '2025-11-20 12:34:26'),
(186, 1, 1328, 1, '2025-11-20 12:34:28'),
(187, 1, 1149, 1, '2025-11-20 12:34:30'),
(188, 1, 1018, 1, '2025-11-20 12:34:32'),
(189, 1, 893, 0, '2025-11-20 12:34:36'),
(190, 1, 2017, 1, '2025-11-20 12:34:38'),
(191, 1, 1648, 1, '2025-11-20 12:34:40'),
(192, 1, 1323, 1, '2025-11-20 12:34:42'),
(193, 1, 1106, 1, '2025-11-20 12:34:44'),
(194, 1, 944, 0, '2025-11-20 12:34:48'),
(195, 1, 843, 0, '2025-11-20 12:34:53'),
(196, 1, 734, 0, '2025-11-20 12:35:01'),
(197, 1, 2080, 1, '2025-11-20 12:39:31'),
(198, 1, 1584, 1, '2025-11-20 12:39:33'),
(199, 1, 1345, 1, '2025-11-20 12:39:35'),
(200, 1, 1149, 1, '2025-11-20 12:39:37'),
(201, 1, 976, 0, '2025-11-20 12:39:39'),
(202, 1, 840, 0, '2025-11-20 12:39:45'),
(203, 1, 734, 0, '2025-11-20 12:39:53'),
(204, 1, 1927, 1, '2025-11-20 12:41:07'),
(205, 1, 1531, 1, '2025-11-20 12:41:09'),
(206, 1, 2460, 1, '2025-11-20 12:41:11'),
(207, 1, 1165, 1, '2025-11-20 12:41:13'),
(208, 1, 954, 0, '2025-11-20 12:41:15'),
(209, 1, 1764, 1, '2025-11-20 12:41:18'),
(210, 1, 1257, 1, '2025-11-20 12:41:20'),
(211, 1, 934, 0, '2025-11-20 12:41:22'),
(212, 1, 1942, 1, '2025-11-20 12:41:24'),
(213, 1, 1358, 1, '2025-11-20 12:41:26'),
(214, 1, 1974, 1, '2025-11-20 12:41:28'),
(215, 1, 1339, 1, '2025-11-20 12:41:30'),
(216, 1, 976, 0, '2025-11-20 12:41:32'),
(217, 1, 766, 0, '2025-11-20 12:41:34'),
(218, 1, 2192, 1, '2025-11-20 16:00:09'),
(219, 1, 1409, 1, '2025-11-20 16:00:11'),
(220, 1, 995, 0, '2025-11-20 16:00:13'),
(221, 1, 794, 0, '2025-11-20 16:00:15'),
(222, 1, 2163, 1, '2025-11-20 16:00:25'),
(223, 1, 1559, 1, '2025-11-20 16:00:27'),
(224, 1, 1094, 1, '2025-11-20 16:00:29'),
(225, 1, 822, 0, '2025-11-20 16:00:31'),
(226, 1, 2365, 1, '2025-11-20 16:01:39'),
(227, 1, 1678, 1, '2025-11-20 16:01:41'),
(228, 1, 1121, 1, '2025-11-20 16:01:43'),
(229, 1, 867, 0, '2025-11-20 16:01:45'),
(230, 1, 726, 0, '2025-11-20 16:01:47'),
(231, 1, 736, 0, '2025-11-20 16:06:03'),
(232, 1, 2224, 1, '2025-11-20 16:25:40'),
(233, 1, 1600, 1, '2025-11-20 16:25:42'),
(234, 1, 1090, 1, '2025-11-20 16:25:44'),
(235, 1, 841, 0, '2025-11-20 16:25:46'),
(236, 1, 2495, 1, '2025-11-20 16:26:24'),
(237, 1, 1869, 1, '2025-11-20 16:26:26'),
(238, 1, 1271, 1, '2025-11-20 16:26:28'),
(239, 1, 944, 0, '2025-11-20 16:26:30'),
(240, 1, 763, 0, '2025-11-20 16:26:32'),
(241, 1, 718, 0, '2025-11-20 16:29:11'),
(242, 1, 779, 0, '2025-11-20 16:29:15'),
(243, 1, 1270, 1, '2025-11-20 17:07:38'),
(244, 1, 1406, 1, '2025-11-20 17:07:40'),
(245, 1, 1303, 1, '2025-11-20 17:07:42'),
(246, 1, 1072, 1, '2025-11-20 17:07:46'),
(247, 1, 907, 0, '2025-11-20 17:07:52'),
(248, 1, 787, 0, '2025-11-20 17:07:56'),
(249, 1, 2101, 1, '2025-11-20 17:43:28'),
(250, 1, 2314, 1, '2025-11-20 17:43:30'),
(251, 1, 2000, 1, '2025-11-20 17:43:32'),
(252, 1, 1678, 1, '2025-11-20 17:43:34'),
(253, 1, 1272, 1, '2025-11-20 17:43:36'),
(254, 1, 1014, 1, '2025-11-20 17:43:38'),
(256, 1, 713, 0, '2025-11-20 17:43:43'),
(257, 1, 2064, 1, '2025-11-20 17:46:07'),
(258, 1, 1328, 1, '2025-11-20 17:46:09'),
(259, 1, 929, 0, '2025-11-20 17:46:12'),
(260, 1, 737, 0, '2025-11-20 17:46:14'),
(261, 1, 2032, 1, '2025-11-20 17:51:25'),
(262, 1, 1825, 1, '2025-11-20 17:51:28'),
(263, 1, 1558, 1, '2025-11-20 17:51:30'),
(264, 1, 1353, 1, '2025-11-20 17:51:32'),
(265, 1, 1194, 1, '2025-11-20 17:51:34'),
(266, 1, 1087, 1, '2025-11-20 17:51:36'),
(267, 1, 946, 0, '2025-11-20 17:51:40'),
(268, 1, 834, 0, '2025-11-20 17:51:46'),
(269, 1, 722, 0, '2025-11-20 17:51:56'),
(270, 1, 810, 0, '2025-11-21 03:30:13'),
(271, 1, 1719, 1, '2025-11-21 03:30:15'),
(272, 1, 1535, 1, '2025-11-21 03:30:19'),
(273, 1, 1350, 1, '2025-11-21 03:30:21'),
(274, 1, 1149, 1, '2025-11-21 03:30:23'),
(275, 1, 951, 0, '2025-11-21 03:30:25'),
(276, 1, 787, 0, '2025-11-21 03:30:28'),
(277, 1, 2099, 1, '2025-11-21 03:44:30'),
(278, 1, 1435, 1, '2025-11-21 03:44:33'),
(279, 1, 1092, 1, '2025-11-21 03:44:35'),
(280, 1, 879, 0, '2025-11-21 03:44:37'),
(281, 1, 737, 0, '2025-11-21 03:44:39'),
(282, 1, 2012, 1, '2025-11-21 03:46:46'),
(283, 1, 1279, 1, '2025-11-21 03:46:48'),
(284, 1, 880, 0, '2025-11-21 03:46:50'),
(285, 1, 1629, 1, '2025-11-21 03:47:13'),
(286, 1, 1008, 1, '2025-11-21 03:47:15'),
(287, 1, 762, 0, '2025-11-21 03:47:17'),
(288, 1, 739, 0, '2025-11-21 12:59:11'),
(289, 1, 1455, 1, '2025-11-21 12:59:13'),
(290, 1, 1180, 1, '2025-11-21 12:59:17'),
(291, 1, 997, 0, '2025-11-21 12:59:20'),
(292, 1, 859, 0, '2025-11-21 12:59:23'),
(293, 1, 4095, 1, '2025-11-21 13:00:16'),
(294, 1, 2137, 1, '2025-11-21 13:00:17'),
(295, 1, 1941, 1, '2025-11-21 13:00:20'),
(296, 1, 1664, 1, '2025-11-21 13:00:22'),
(297, 1, 1412, 1, '2025-11-21 13:00:24'),
(298, 1, 1245, 1, '2025-11-21 13:00:25'),
(299, 1, 1099, 1, '2025-11-21 13:00:30'),
(300, 1, 987, 0, '2025-11-21 13:00:44'),
(301, 1, 4095, 1, '2025-11-21 13:00:52'),
(302, 1, 2166, 1, '2025-11-21 13:00:54'),
(303, 1, 1712, 1, '2025-11-21 13:00:56'),
(304, 1, 1382, 1, '2025-11-21 13:00:59'),
(305, 1, 1209, 1, '2025-11-21 13:01:01'),
(307, 1, 975, 0, '2025-11-21 13:01:07'),
(308, 1, 816, 0, '2025-11-21 13:01:35'),
(309, 1, 1052, 1, '2025-11-21 13:02:25'),
(310, 1, 821, 0, '2025-11-21 13:02:27'),
(311, 1, 944, 0, '2025-11-21 13:02:48'),
(312, 1, 816, 0, '2025-11-21 13:02:50'),
(313, 1, 1349, 1, '2025-11-21 13:03:27'),
(314, 1, 2765, 1, '2025-11-21 13:03:28'),
(315, 1, 2931, 1, '2025-11-21 13:03:33'),
(316, 1, 2514, 1, '2025-11-21 13:03:34'),
(317, 1, 1354, 1, '2025-11-21 13:03:37'),
(318, 1, 1069, 1, '2025-11-21 13:03:38'),
(319, 1, 945, 0, '2025-11-21 13:03:41'),
(320, 1, 814, 0, '2025-11-21 13:03:42'),
(321, 1, 971, 0, '2025-11-21 13:04:43'),
(322, 1, 775, 0, '2025-11-21 13:04:45'),
(323, 1, 880, 0, '2025-11-21 13:05:11'),
(324, 1, 733, 0, '2025-11-21 13:05:13'),
(325, 1, 861, 0, '2025-11-21 13:05:50'),
(326, 1, 752, 0, '2025-11-21 13:05:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `device_id` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `device_id`, `created_at`) VALUES
(1, 'testuser', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ESP32_001', '2025-11-20 03:37:37'),
(2, 'tuaha', 'syeedmdtuaha@gmail.com', '$2y$10$H.6Aw/74BeHYnARFSfLzt.6BrJyqosVQjScUQSTJoqzOPe2r/NGcu', 'esp32', '2025-11-20 12:19:50'),
(5, 'test', 'test@gmail.com', '$2y$12$keR05ePo1DXr24JP9B9rUOY3snXEd/MK2bnypzPWyr46HJjHWYtoC', 'esp32 -012', '2025-11-20 12:54:35'),
(6, 'towaha', 'sayedmdtowaha@gmail.com', '$2y$12$z7wyxRcx0D8CWlYRr0nRquctxf8/XjVglWX5N8MaBpDmw34txKdrC', 'esp32001', '2025-12-18 12:32:20'),
(10, 'sohel', 'sohelrahman336@gmail.com', '$2y$12$q5Zj0IlFCv/SBfBxLhmdhOgL6qeSpJz6Xq6JI366xBeBKDNZLF.D6', 'esp32 -sohel', '2026-07-03 15:19:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `device_status`
--
ALTER TABLE `device_status`
  ADD PRIMARY KEY (`status_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `gas_control`
--
ALTER TABLE `gas_control`
  ADD PRIMARY KEY (`control_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `gas_readings`
--
ALTER TABLE `gas_readings`
  ADD PRIMARY KEY (`reading_id`),
  ADD KEY `idx_user_time` (`user_id`,`reading_time`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `device_id` (`device_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `device_status`
--
ALTER TABLE `device_status`
  MODIFY `status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=327;

--
-- AUTO_INCREMENT for table `gas_control`
--
ALTER TABLE `gas_control`
  MODIFY `control_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `gas_readings`
--
ALTER TABLE `gas_readings`
  MODIFY `reading_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=327;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `device_status`
--
ALTER TABLE `device_status`
  ADD CONSTRAINT `device_status_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `gas_control`
--
ALTER TABLE `gas_control`
  ADD CONSTRAINT `gas_control_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `gas_readings`
--
ALTER TABLE `gas_readings`
  ADD CONSTRAINT `gas_readings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
