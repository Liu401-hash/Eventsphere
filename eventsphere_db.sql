-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 29, 2026 at 02:39 AM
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
-- Database: `eventsphere_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `event_id`, `booking_date`, `total_amount`, `status`) VALUES
(1, 4, 1, '2026-06-27 14:31:06', 1000.00, 'confirmed'),
(2, 4, 1, '2026-06-27 14:36:59', 1000.00, 'confirmed'),
(3, 4, 1, '2026-06-27 15:00:21', 1000.00, 'confirmed'),
(4, 4, 1, '2026-06-27 15:00:24', 1000.00, 'confirmed'),
(5, 4, 1, '2026-06-27 15:00:25', 1000.00, 'confirmed'),
(6, 4, 1, '2026-06-27 15:00:25', 1000.00, 'confirmed'),
(7, 4, 2, '2026-06-27 19:47:38', 500.00, 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `status`, `created_at`) VALUES
(1, 'Seminar', 'active', '2026-06-27 10:10:27'),
(2, 'Workshop', 'active', '2026-06-27 10:10:27'),
(3, 'Concert', 'active', '2026-06-27 10:10:27'),
(4, 'Hackathon', 'active', '2026-06-27 10:10:27'),
(5, 'Sports', 'active', '2026-06-27 10:10:27'),
(6, 'Cultural Program', 'active', '2026-06-27 10:10:27'),
(7, 'event', 'active', '2026-06-27 10:15:35');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `organizer_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `event_title` varchar(150) NOT NULL,
  `event_description` text DEFAULT NULL,
  `venue` varchar(200) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `ticket_price` decimal(10,2) NOT NULL,
  `total_seats` int(11) NOT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `organizer_id`, `category_id`, `event_title`, `event_description`, `venue`, `event_date`, `event_time`, `ticket_price`, `total_seats`, `banner_image`, `status`, `created_at`) VALUES
(1, 3, 7, 'puja', 'yddtydty', 'dhamondi', '2026-06-30', '10:30:00', 1000.00, 1, '1782567020_Screenshot 2026-06-27 192608.png', 'approved', '2026-06-27 13:30:20'),
(2, 3, 3, 'Joy Bangla', 'traditional program ', 'uiu', '2026-06-29', '14:45:00', 500.00, 200, '1782589544_joy-bangla-concert-1.jpeg', 'approved', '2026-06-27 19:45:44');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `payment_method` varchar(50) DEFAULT 'Dummy Payment',
  `amount` decimal(10,2) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `payment_method`, `amount`, `transaction_id`, `status`, `payment_date`) VALUES
(1, 2, 'Dummy Payment', 1000.00, NULL, 'paid', '2026-06-27 14:36:59'),
(2, 3, 'Dummy Payment', 1000.00, NULL, 'paid', '2026-06-27 15:00:24'),
(3, 4, 'Dummy Payment', 1000.00, NULL, 'paid', '2026-06-27 15:00:25'),
(4, 5, 'Dummy Payment', 1000.00, NULL, 'paid', '2026-06-27 15:00:25'),
(5, 6, 'Dummy Payment', 1000.00, NULL, 'paid', '2026-06-27 15:00:25'),
(6, 7, 'Dummy Payment', 500.00, NULL, 'paid', '2026-06-27 19:47:38');

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `seat_number` varchar(20) NOT NULL,
  `status` enum('available','reserved','booked') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`id`, `event_id`, `seat_number`, `status`, `created_at`) VALUES
(1, 1, 'A1', 'available', '2026-06-27 13:30:20'),
(2, 1, 'GENERAL', 'booked', '2026-06-27 14:36:59'),
(3, 1, 'GENERAL', 'booked', '2026-06-27 15:00:23'),
(4, 1, 'GENERAL', 'booked', '2026-06-27 15:00:25'),
(5, 1, 'GENERAL', 'booked', '2026-06-27 15:00:25'),
(6, 1, 'GENERAL', 'booked', '2026-06-27 15:00:25'),
(7, 2, 'A1', 'available', '2026-06-27 19:45:44'),
(8, 2, 'A2', 'available', '2026-06-27 19:45:44'),
(9, 2, 'A3', 'available', '2026-06-27 19:45:44'),
(10, 2, 'A4', 'available', '2026-06-27 19:45:44'),
(11, 2, 'A5', 'available', '2026-06-27 19:45:44'),
(12, 2, 'A6', 'available', '2026-06-27 19:45:44'),
(13, 2, 'A7', 'available', '2026-06-27 19:45:44'),
(14, 2, 'A8', 'available', '2026-06-27 19:45:44'),
(15, 2, 'A9', 'available', '2026-06-27 19:45:44'),
(16, 2, 'A10', 'available', '2026-06-27 19:45:44'),
(17, 2, 'A11', 'available', '2026-06-27 19:45:44'),
(18, 2, 'A12', 'available', '2026-06-27 19:45:44'),
(19, 2, 'A13', 'available', '2026-06-27 19:45:44'),
(20, 2, 'A14', 'available', '2026-06-27 19:45:44'),
(21, 2, 'A15', 'available', '2026-06-27 19:45:44'),
(22, 2, 'A16', 'available', '2026-06-27 19:45:45'),
(23, 2, 'A17', 'available', '2026-06-27 19:45:45'),
(24, 2, 'A18', 'available', '2026-06-27 19:45:45'),
(25, 2, 'A19', 'available', '2026-06-27 19:45:45'),
(26, 2, 'A20', 'available', '2026-06-27 19:45:45'),
(27, 2, 'A21', 'available', '2026-06-27 19:45:45'),
(28, 2, 'A22', 'available', '2026-06-27 19:45:45'),
(29, 2, 'A23', 'available', '2026-06-27 19:45:45'),
(30, 2, 'A24', 'available', '2026-06-27 19:45:45'),
(31, 2, 'A25', 'available', '2026-06-27 19:45:45'),
(32, 2, 'A26', 'available', '2026-06-27 19:45:45'),
(33, 2, 'A27', 'available', '2026-06-27 19:45:45'),
(34, 2, 'A28', 'available', '2026-06-27 19:45:45'),
(35, 2, 'A29', 'available', '2026-06-27 19:45:45'),
(36, 2, 'A30', 'available', '2026-06-27 19:45:45'),
(37, 2, 'A31', 'available', '2026-06-27 19:45:45'),
(38, 2, 'A32', 'available', '2026-06-27 19:45:45'),
(39, 2, 'A33', 'available', '2026-06-27 19:45:45'),
(40, 2, 'A34', 'available', '2026-06-27 19:45:45'),
(41, 2, 'A35', 'available', '2026-06-27 19:45:45'),
(42, 2, 'A36', 'available', '2026-06-27 19:45:45'),
(43, 2, 'A37', 'available', '2026-06-27 19:45:45'),
(44, 2, 'A38', 'available', '2026-06-27 19:45:45'),
(45, 2, 'A39', 'available', '2026-06-27 19:45:45'),
(46, 2, 'A40', 'available', '2026-06-27 19:45:45'),
(47, 2, 'A41', 'available', '2026-06-27 19:45:45'),
(48, 2, 'A42', 'available', '2026-06-27 19:45:45'),
(49, 2, 'A43', 'available', '2026-06-27 19:45:45'),
(50, 2, 'A44', 'available', '2026-06-27 19:45:45'),
(51, 2, 'A45', 'available', '2026-06-27 19:45:45'),
(52, 2, 'A46', 'available', '2026-06-27 19:45:45'),
(53, 2, 'A47', 'available', '2026-06-27 19:45:45'),
(54, 2, 'A48', 'available', '2026-06-27 19:45:45'),
(55, 2, 'A49', 'available', '2026-06-27 19:45:45'),
(56, 2, 'A50', 'available', '2026-06-27 19:45:45'),
(57, 2, 'A51', 'available', '2026-06-27 19:45:45'),
(58, 2, 'A52', 'available', '2026-06-27 19:45:45'),
(59, 2, 'A53', 'available', '2026-06-27 19:45:45'),
(60, 2, 'A54', 'available', '2026-06-27 19:45:45'),
(61, 2, 'A55', 'available', '2026-06-27 19:45:45'),
(62, 2, 'A56', 'available', '2026-06-27 19:45:45'),
(63, 2, 'A57', 'available', '2026-06-27 19:45:45'),
(64, 2, 'A58', 'available', '2026-06-27 19:45:45'),
(65, 2, 'A59', 'available', '2026-06-27 19:45:45'),
(66, 2, 'A60', 'available', '2026-06-27 19:45:45'),
(67, 2, 'A61', 'available', '2026-06-27 19:45:45'),
(68, 2, 'A62', 'available', '2026-06-27 19:45:45'),
(69, 2, 'A63', 'available', '2026-06-27 19:45:45'),
(70, 2, 'A64', 'available', '2026-06-27 19:45:45'),
(71, 2, 'A65', 'available', '2026-06-27 19:45:45'),
(72, 2, 'A66', 'available', '2026-06-27 19:45:45'),
(73, 2, 'A67', 'available', '2026-06-27 19:45:45'),
(74, 2, 'A68', 'available', '2026-06-27 19:45:45'),
(75, 2, 'A69', 'available', '2026-06-27 19:45:45'),
(76, 2, 'A70', 'available', '2026-06-27 19:45:45'),
(77, 2, 'A71', 'available', '2026-06-27 19:45:45'),
(78, 2, 'A72', 'available', '2026-06-27 19:45:45'),
(79, 2, 'A73', 'available', '2026-06-27 19:45:45'),
(80, 2, 'A74', 'available', '2026-06-27 19:45:45'),
(81, 2, 'A75', 'available', '2026-06-27 19:45:45'),
(82, 2, 'A76', 'available', '2026-06-27 19:45:45'),
(83, 2, 'A77', 'available', '2026-06-27 19:45:45'),
(84, 2, 'A78', 'available', '2026-06-27 19:45:45'),
(85, 2, 'A79', 'available', '2026-06-27 19:45:45'),
(86, 2, 'A80', 'available', '2026-06-27 19:45:45'),
(87, 2, 'A81', 'available', '2026-06-27 19:45:45'),
(88, 2, 'A82', 'available', '2026-06-27 19:45:45'),
(89, 2, 'A83', 'available', '2026-06-27 19:45:45'),
(90, 2, 'A84', 'available', '2026-06-27 19:45:45'),
(91, 2, 'A85', 'available', '2026-06-27 19:45:45'),
(92, 2, 'A86', 'available', '2026-06-27 19:45:45'),
(93, 2, 'A87', 'available', '2026-06-27 19:45:45'),
(94, 2, 'A88', 'available', '2026-06-27 19:45:45'),
(95, 2, 'A89', 'available', '2026-06-27 19:45:45'),
(96, 2, 'A90', 'available', '2026-06-27 19:45:45'),
(97, 2, 'A91', 'available', '2026-06-27 19:45:45'),
(98, 2, 'A92', 'available', '2026-06-27 19:45:45'),
(99, 2, 'A93', 'available', '2026-06-27 19:45:45'),
(100, 2, 'A94', 'available', '2026-06-27 19:45:45'),
(101, 2, 'A95', 'available', '2026-06-27 19:45:45'),
(102, 2, 'A96', 'available', '2026-06-27 19:45:45'),
(103, 2, 'A97', 'available', '2026-06-27 19:45:45'),
(104, 2, 'A98', 'available', '2026-06-27 19:45:45'),
(105, 2, 'A99', 'available', '2026-06-27 19:45:45'),
(106, 2, 'A100', 'available', '2026-06-27 19:45:45'),
(107, 2, 'A101', 'available', '2026-06-27 19:45:45'),
(108, 2, 'A102', 'available', '2026-06-27 19:45:45'),
(109, 2, 'A103', 'available', '2026-06-27 19:45:45'),
(110, 2, 'A104', 'available', '2026-06-27 19:45:45'),
(111, 2, 'A105', 'available', '2026-06-27 19:45:45'),
(112, 2, 'A106', 'available', '2026-06-27 19:45:45'),
(113, 2, 'A107', 'available', '2026-06-27 19:45:45'),
(114, 2, 'A108', 'available', '2026-06-27 19:45:45'),
(115, 2, 'A109', 'available', '2026-06-27 19:45:45'),
(116, 2, 'A110', 'available', '2026-06-27 19:45:45'),
(117, 2, 'A111', 'available', '2026-06-27 19:45:45'),
(118, 2, 'A112', 'available', '2026-06-27 19:45:45'),
(119, 2, 'A113', 'available', '2026-06-27 19:45:45'),
(120, 2, 'A114', 'available', '2026-06-27 19:45:45'),
(121, 2, 'A115', 'available', '2026-06-27 19:45:45'),
(122, 2, 'A116', 'available', '2026-06-27 19:45:45'),
(123, 2, 'A117', 'available', '2026-06-27 19:45:45'),
(124, 2, 'A118', 'available', '2026-06-27 19:45:45'),
(125, 2, 'A119', 'available', '2026-06-27 19:45:45'),
(126, 2, 'A120', 'available', '2026-06-27 19:45:45'),
(127, 2, 'A121', 'available', '2026-06-27 19:45:45'),
(128, 2, 'A122', 'available', '2026-06-27 19:45:45'),
(129, 2, 'A123', 'available', '2026-06-27 19:45:45'),
(130, 2, 'A124', 'available', '2026-06-27 19:45:45'),
(131, 2, 'A125', 'available', '2026-06-27 19:45:45'),
(132, 2, 'A126', 'available', '2026-06-27 19:45:45'),
(133, 2, 'A127', 'available', '2026-06-27 19:45:45'),
(134, 2, 'A128', 'available', '2026-06-27 19:45:45'),
(135, 2, 'A129', 'available', '2026-06-27 19:45:45'),
(136, 2, 'A130', 'available', '2026-06-27 19:45:45'),
(137, 2, 'A131', 'available', '2026-06-27 19:45:45'),
(138, 2, 'A132', 'available', '2026-06-27 19:45:45'),
(139, 2, 'A133', 'available', '2026-06-27 19:45:45'),
(140, 2, 'A134', 'available', '2026-06-27 19:45:45'),
(141, 2, 'A135', 'available', '2026-06-27 19:45:45'),
(142, 2, 'A136', 'available', '2026-06-27 19:45:45'),
(143, 2, 'A137', 'available', '2026-06-27 19:45:45'),
(144, 2, 'A138', 'available', '2026-06-27 19:45:45'),
(145, 2, 'A139', 'available', '2026-06-27 19:45:45'),
(146, 2, 'A140', 'available', '2026-06-27 19:45:45'),
(147, 2, 'A141', 'available', '2026-06-27 19:45:45'),
(148, 2, 'A142', 'available', '2026-06-27 19:45:45'),
(149, 2, 'A143', 'available', '2026-06-27 19:45:45'),
(150, 2, 'A144', 'available', '2026-06-27 19:45:45'),
(151, 2, 'A145', 'available', '2026-06-27 19:45:45'),
(152, 2, 'A146', 'available', '2026-06-27 19:45:45'),
(153, 2, 'A147', 'available', '2026-06-27 19:45:45'),
(154, 2, 'A148', 'available', '2026-06-27 19:45:45'),
(155, 2, 'A149', 'available', '2026-06-27 19:45:45'),
(156, 2, 'A150', 'available', '2026-06-27 19:45:45'),
(157, 2, 'A151', 'available', '2026-06-27 19:45:45'),
(158, 2, 'A152', 'available', '2026-06-27 19:45:45'),
(159, 2, 'A153', 'available', '2026-06-27 19:45:45'),
(160, 2, 'A154', 'available', '2026-06-27 19:45:45'),
(161, 2, 'A155', 'available', '2026-06-27 19:45:45'),
(162, 2, 'A156', 'available', '2026-06-27 19:45:45'),
(163, 2, 'A157', 'available', '2026-06-27 19:45:45'),
(164, 2, 'A158', 'available', '2026-06-27 19:45:45'),
(165, 2, 'A159', 'available', '2026-06-27 19:45:45'),
(166, 2, 'A160', 'available', '2026-06-27 19:45:45'),
(167, 2, 'A161', 'available', '2026-06-27 19:45:45'),
(168, 2, 'A162', 'available', '2026-06-27 19:45:45'),
(169, 2, 'A163', 'available', '2026-06-27 19:45:45'),
(170, 2, 'A164', 'available', '2026-06-27 19:45:45'),
(171, 2, 'A165', 'available', '2026-06-27 19:45:45'),
(172, 2, 'A166', 'available', '2026-06-27 19:45:45'),
(173, 2, 'A167', 'available', '2026-06-27 19:45:45'),
(174, 2, 'A168', 'available', '2026-06-27 19:45:45'),
(175, 2, 'A169', 'available', '2026-06-27 19:45:45'),
(176, 2, 'A170', 'available', '2026-06-27 19:45:45'),
(177, 2, 'A171', 'available', '2026-06-27 19:45:45'),
(178, 2, 'A172', 'available', '2026-06-27 19:45:45'),
(179, 2, 'A173', 'available', '2026-06-27 19:45:45'),
(180, 2, 'A174', 'available', '2026-06-27 19:45:45'),
(181, 2, 'A175', 'available', '2026-06-27 19:45:45'),
(182, 2, 'A176', 'available', '2026-06-27 19:45:45'),
(183, 2, 'A177', 'available', '2026-06-27 19:45:45'),
(184, 2, 'A178', 'available', '2026-06-27 19:45:45'),
(185, 2, 'A179', 'available', '2026-06-27 19:45:45'),
(186, 2, 'A180', 'available', '2026-06-27 19:45:45'),
(187, 2, 'A181', 'available', '2026-06-27 19:45:45'),
(188, 2, 'A182', 'available', '2026-06-27 19:45:45'),
(189, 2, 'A183', 'available', '2026-06-27 19:45:45'),
(190, 2, 'A184', 'available', '2026-06-27 19:45:45'),
(191, 2, 'A185', 'available', '2026-06-27 19:45:45'),
(192, 2, 'A186', 'available', '2026-06-27 19:45:45'),
(193, 2, 'A187', 'available', '2026-06-27 19:45:45'),
(194, 2, 'A188', 'available', '2026-06-27 19:45:45'),
(195, 2, 'A189', 'available', '2026-06-27 19:45:45'),
(196, 2, 'A190', 'available', '2026-06-27 19:45:45'),
(197, 2, 'A191', 'available', '2026-06-27 19:45:45'),
(198, 2, 'A192', 'available', '2026-06-27 19:45:45'),
(199, 2, 'A193', 'available', '2026-06-27 19:45:45'),
(200, 2, 'A194', 'available', '2026-06-27 19:45:45'),
(201, 2, 'A195', 'available', '2026-06-27 19:45:45'),
(202, 2, 'A196', 'available', '2026-06-27 19:45:45'),
(203, 2, 'A197', 'available', '2026-06-27 19:45:45'),
(204, 2, 'A198', 'available', '2026-06-27 19:45:45'),
(205, 2, 'A199', 'available', '2026-06-27 19:45:45'),
(206, 2, 'A200', 'available', '2026-06-27 19:45:45'),
(207, 2, 'GENERAL', 'booked', '2026-06-27 19:47:38');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `seat_id` int(11) NOT NULL,
  `ticket_code` varchar(100) NOT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `status` enum('valid','used','cancelled','expired') DEFAULT 'valid',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `booking_id`, `seat_id`, `ticket_code`, `qr_code`, `status`, `created_at`) VALUES
(2, 2, 2, 'EVT-1782571019-2', NULL, 'valid', '2026-06-27 14:36:59'),
(3, 3, 3, 'EVT-1782572423-3', NULL, 'valid', '2026-06-27 15:00:24'),
(4, 4, 4, 'EVT-1782572425-4', NULL, 'valid', '2026-06-27 15:00:25'),
(5, 5, 5, 'EVT-1782572425-5', NULL, 'valid', '2026-06-27 15:00:25'),
(6, 6, 6, 'EVT-1782572425-6', NULL, 'valid', '2026-06-27 15:00:25'),
(7, 7, 207, 'EVT-1782589658-7', NULL, 'valid', '2026-06-27 19:47:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','organizer','customer','staff') DEFAULT 'customer',
  `profile_image` varchar(255) DEFAULT 'default.png',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `profile_image`, `status`, `created_at`) VALUES
(1, 'sithi das', 'liudash250@gmai.com', '01705342427', '$2y$10$SgRheNUKfYHxxNKcLNH5ke/4ty42bTbN5N9gl5iKvL9sbEMElkBzy', 'customer', 'default.png', 'active', '2026-06-27 08:52:39'),
(2, 'leo', 'ldas192027@bscse.uiu.ac.bd', '01303389397', '$2y$10$Noq6PSFoKOo38pkKukmpteXF84lXoiY3PMA3SAY1g.3RJ8cSWoPxS', 'admin', 'default.png', 'active', '2026-06-27 08:54:02'),
(3, 'apu', 'liudas4441@gmail.com', '01710596865', '$2y$10$rH6M346hmXTMPYMIFDfcguKq9iUGCo3ZF.BV3Q/qiGpOZNRO3HZrO', 'organizer', 'default.png', 'active', '2026-06-27 12:59:33'),
(4, 'mishu', 'liudas@gmail.com', '01731415611', '$2y$10$eQ7ZeIaT6WDhlWH1VpetbOQkbefOY4V5TDb89lNIOniWJimtQiVly', 'customer', 'default.png', 'active', '2026-06-27 13:47:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `organizer_id` (`organizer_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_code` (`ticket_code`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `seat_id` (`seat_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=208;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `events_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`);

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  ADD CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
