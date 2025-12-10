-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 06:52 AM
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
-- Database: `lostfound`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `location_found` varchar(255) DEFAULT NULL,
  `status` enum('lost','found','claimed') DEFAULT 'lost',
  `reported_by` varchar(50) DEFAULT NULL,
  `date_found` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `item_name`, `description`, `category`, `location_found`, `status`, `reported_by`, `date_found`, `created_at`) VALUES
(1, 'iPhone 13', 'Black iPhone 13 with blue case', 'Electronics', 'Main Library', 'lost', 'john_doe', '2024-01-15', '2025-11-29 17:54:57'),
(2, 'Water Bottle', 'Red Hydro Flask', 'Personal Items', 'Student Center', 'found', 'jane_smith', '2024-01-16', '2025-11-29 17:54:57'),
(3, 'Wallet', 'Brown leather wallet with ID', 'Personal Items', 'Parking Lot B', 'claimed', 'mike_wilson', '2024-01-14', '2025-11-29 17:54:57'),
(4, 'Backpack', 'Blue Jansport with books', 'Bags', 'Science Building', 'found', 'sarah_k', '2024-01-17', '2025-11-29 17:54:57'),
(5, 'Keys', 'Set of 5 keys with keychain', 'Personal Items', 'Cafeteria', 'lost', 'alex_j', '2024-01-16', '2025-11-29 17:54:57'),
(6, 'Poco F5', 'this is test', 'electronics', 'Cas Bldg', 'found', 'John Edcel E. Hermoso', '2025-12-24', '2025-12-07 13:49:32'),
(7, 'Lara Jane Nanay', 'A stinky little baby at school has gnats around her.nawa raman to siyag kalit oy ;(', 'other', 'Basketball Court near Marine Bldg.', 'lost', 'Warlito Alcaria', '2025-12-01', '2025-12-08 12:40:39');

-- --------------------------------------------------------

--
-- Table structure for table `tb_claim`
--

CREATE TABLE `tb_claim` (
  `claim_id` int(11) NOT NULL,
  `student_id` varchar(12) DEFAULT NULL,
  `fullname` varchar(30) DEFAULT NULL,
  `phone_number` int(11) DEFAULT NULL,
  `verification_method` varchar(255) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_claim`
--

INSERT INTO `tb_claim` (`claim_id`, `student_id`, `fullname`, `phone_number`, `verification_method`, `item_id`) VALUES
(3, '87687', 'John Edcel Hermoso', 2147483647, '', NULL),
(4, '5775', 'john edcxel', 2147483647, '', NULL),
(5, '87687', 'john edcxel', 2147483647, '', NULL),
(6, '233', 'ryan chavez', 97897797, 'I have purchase receipt', NULL),
(7, '34575', 'lara jane noynay', 96765767, 'I Know the Password', NULL),
(8, '565', 'kimberly', 2147483647, 'I can provide relevant features', NULL),
(9, '545', 'ryah', 2147483647, 'I can provide relevant features', 3),
(10, '565', 'janjan', 956857656, 'I have purchase receipt', 3),
(11, '24', 'Jack Spearman', 995856755, 'I have picture/documentation on the item', 5),
(12, '0', '', 0, '', 5),
(13, '87687', 'john edcxel', 956857656, 'I have purchase receipt', 1),
(14, '233', 'kimberly', 2147483647, 'I Know the Password', 3),
(15, '565', 'John Edcel Hermoso', 995856755, 'I have purchase receipt', 5),
(16, '1394494', 'John Edcel E. Hermoso', 96965965, 'I can provide relevant features', 5),
(17, '4857566', 'Justin Hermoso', 976778685, 'I have picture/documentation on the item', 3),
(18, '4857566', 'Justin Hermoso', 976778685, 'I have picture/documentation on the item', 3),
(19, '4857566', 'Justin Hermoso', 976778685, 'I have picture/documentation on the item', 3),
(20, '565666', 'Justin Beiber', 98856886, 'I have purchase receipt', 3),
(21, '565666', 'Justin Beiber', 98856886, 'I have purchase receipt', 3),
(22, '565666', 'Justin Beiber', 98856886, 'I have purchase receipt', 3),
(23, '565', 'Justin Hermoso', 2147483647, 'I can provide relevant features', 1),
(24, '7556', 'hgh', 2147483647, 'I have purchase receipt', 1),
(25, '678956', 'John Edcel Hermoso', 2147483647, 'I Know the Password', 1),
(26, '678956', 'John Edcel Hermoso', 2147483647, 'I Know the Password', 1),
(27, '453455', 'gdfgdg', 0, 'I Know the Password', 1),
(28, '0', 'fg', 0, '', 1),
(29, '7556', 'hgh', 2147483647, 'I have purchase receipt', 1),
(30, '87687', '', 869458665, '', 1),
(31, '87687', '', 869458665, '', 1),
(32, '87687', 'ggfg', 2147483647, '', 1),
(33, '87687', 'john edcxel', 2147483647, 'I Know the Password', 1),
(34, '674734', 'john edcel hermoso', 976778685, 'I have picture/documentation on the item', 1),
(35, '565', 'Justin Hermoso', 2147483647, 'Password', 1),
(36, '5775', 'kimberly', 2147483647, 'Distinct Features', 1),
(37, '87687', 'Justin Hermoso', 2147483647, 'Photos / Documents', 1),
(38, '87687', 'Justin Hermoso', 2147483647, 'Photos / Documents', 1),
(39, '87687', 'Justin Hermoso', 2147483647, 'Photos / Documents', 1),
(40, '565', 'John Edcel Hermoso', 2147483647, 'Distinct Features', 1),
(41, '24', 'Ryan Chavez', 995856755, 'Password', 6),
(42, '24', 'Ryan Chavez', 995856755, 'Password', 6),
(43, '24', 'Ryan Ponce', 2147483647, 'Password', 6),
(44, '24-0508-453', 'Ryan Ponce', 2147483647, 'Password', 6),
(45, '24-6956-549', 'Lara Jane Nanay', 956857656, 'Receipt', 1),
(46, '24-868-874', 'John Edcel Hermoso', 976778685, 'Photos / Documents', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_claim`
--
ALTER TABLE `tb_claim`
  ADD PRIMARY KEY (`claim_id`),
  ADD KEY `item_id` (`item_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_claim`
--
ALTER TABLE `tb_claim`
  MODIFY `claim_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_claim`
--
ALTER TABLE `tb_claim`
  ADD CONSTRAINT `tb_claim_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
