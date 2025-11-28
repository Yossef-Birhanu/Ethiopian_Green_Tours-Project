-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 13, 2025 at 07:52 PM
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
-- Database: `greenedendb`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `tour` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `first_name`, `last_name`, `phone`, `email`, `tour`, `amount`, `start_time`, `end_time`, `payment_method`, `notes`, `created_at`) VALUES
(1, 'Barie', 'Wakjira', '0921361845', 'wakbarie@gmail.com', 'Omo Valley', 130.00, '2025-08-19 15:37:00', '2025-08-19 15:42:00', 'CBE', 'This is my booking information ', '2025-08-13 12:37:57'),
(2, 'Barie', 'Wakjira', '0921361845', 'wkjirab@gmail.com', 'Omo Valley', 130.00, '2025-08-19 15:37:00', '2025-08-19 15:42:00', 'CBE', 'This is my booking information ', '2025-08-13 12:42:04'),
(3, 'Barie', 'Wakjira', '0921361845', 'barie@gmail.com', 'Omo Valley', 130.00, '2025-08-19 15:37:00', '2025-08-19 15:42:00', 'CBE', 'This is my booking information ', '2025-08-13 12:46:22'),
(4, 'Tigist ', 'Giragn', '+251991199424', 'wakjira@gmail.com', 'Awash Park', 90.00, '2025-08-20 15:47:00', '2025-08-30 15:48:00', 'CBE', 'welcome tg', '2025-08-13 12:49:15'),
(5, 'rabira', 'bekele', '0918171204', 'beke12@gmail.com', 'Awash Park', 90.00, '2025-08-18 15:57:00', '2025-08-25 15:57:00', 'Awash', 'I want to come to visit your Tours Boss!!', '2025-08-13 12:58:56');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'barie', 'as@gma.com', 'tour', 'hy', '2025-08-13 15:36:23'),
(3, 'bari wak', 'bar@gma.com', 'tour', 'hy', '2025-08-13 15:48:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password`, `phone`, `email`, `role`, `created_at`) VALUES
(2, 'Barie Wakjira', 'bari', '$2y$10$3ZIMtZI3NYcb.6Deou5AGuU8svpvemj4YLkyf7SuXopfjZm4iWlWi', '0921361845', 'wakjirabarie@gmail.com', 'user', '2025-08-12 04:50:02'),
(3, 'muleta', 'mule', '$2y$10$.uXj/nfD1LMfSg6UpgUf/.ikLsMFXvEdshf8NFd75l71o4vIaBHCS', '0921361845', 'mule12@Gmail.com', 'admin', '2025-08-12 06:29:54'),
(4, 'josy', 'jos', '$2y$10$iPZVmnMR8ga0roO7zu8ebusTloxmnj8zNQrBxR3e0xnSnltpVbgS.', '0921361845', 'jos2@gmail.com', 'user', '2025-08-12 07:45:22'),
(6, 'Barie Wakjira', 'bari12', '$2y$10$xDP1UE9fyNopiUOHUB7yqOQuPxO8xU.nk.wBleSdBYxYSNQhsbiv6', '0921361845', 'wakjiraba@gmail.com', 'user', '2025-08-13 14:31:27'),
(7, 'rabira bekele', 'rabira', '$2y$10$WdVsvAKKUR40p5QMvF5w2OGbyzeijrc3NkMReAvYq9VVyyx53X/gC', '0921361845', 'rabira1@gmail.com', 'user', '2025-08-13 14:41:23'),
(8, 'mulata nagesa', 'muleta', '$2y$10$FzkSPZN7cEmbuZMrJBbwFOPbnbzijY/5MM.3A7VuiauShcjzK2hr2', '0912345667', 'mule34@Gmail.com', 'user', '2025-08-13 14:54:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
