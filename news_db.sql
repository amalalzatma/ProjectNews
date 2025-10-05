-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 05 أكتوبر 2025 الساعة 13:22
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `news_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Ø³ÙŠØ§Ø³ÙŠØ©', '2025-10-04 14:59:20'),
(2, 'Ø±ÙŠØ§Ø¶ÙŠØ©', '2025-10-04 14:59:30'),
(3, 'ØªÙƒÙ†ÙˆÙ„ÙˆØ¬ÙŠØ§', '2025-10-04 14:59:37');

-- --------------------------------------------------------

--
-- بنية الجدول `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `category_id` int(11) NOT NULL,
  `details` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('active','deleted') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `news`
--

INSERT INTO `news` (`id`, `title`, `category_id`, `details`, `image`, `user_id`, `status`, `created_at`) VALUES
(1, 'Ø³ÙŠØ§Ø³ÙŠØ©', 1, 'Ø§Ø¬ØªÙ…Ø§Ø¹ Ù…Ø¹ Ø±Ø¦ÙŠØ³ Ø§Ù„ÙˆÙ„Ø§ÙŠØ§Øª Ø§Ù„Ù…ØªØ­Ø¯Ø© Ø§Ù„Ø§Ù…Ø±ÙŠÙƒÙŠØ© Ù„ÙˆÙ‚Ù Ø§Ù„Ø­Ø±Ø¨ ÙÙŠ ØºØ²Ø©', 'img_1759590478.jpg', 1, 'active', '2025-10-04 15:07:58'),
(2, 'Ø³ÙŠØ§Ø³ÙŠØ©', 1, 'ØªØ±Ø§Ù…Ø¨ ÙŠÙ‚ÙˆÙ… Ø¨ØªØ­Ù‚ÙŠÙ‚ Ø§Ù‡Ø¯Ø§Ù Ù†ØªÙŠÙ†ÙŠØ§Ù‡Ùˆ Ù„ÙˆÙ‚Ù Ø§Ù„Ø­Ø±Ø¨ ÙˆÙ„ÙŠØ³ Ø­Ù…Ø§Ø³', 'img_1759590678.jpg', 1, 'deleted', '2025-10-04 15:10:16'),
(3, 'Ø±ÙŠØ§Ø¶ÙŠØ©', 2, 'ÙÙˆØ²Ø± ÙØ±ÙŠÙ‚ Ø¨Ø±Ø´Ù„ÙˆÙ†Ø© Ø¹Ù„Ù‰ Ø±ÙŠØ§Ù„ Ù…Ø¯Ø±ÙŠØ¯', 'img_1759590731.jpg', 1, 'active', '2025-10-04 15:12:11'),
(4, 'ØªÙƒÙ†ÙˆÙ„ÙˆØ¬ÙŠØ§', 3, 'Ø¥Ø·Ù„Ø§Ù‚ Ù‡Ø§ØªÙ Ø¬Ø¯ÙŠØ¯ ÙŠØ¯Ø¹Ù… Ù…ÙŠØ²Ø§Øª Ø°ÙƒØ§Ø¡ Ø§ØµØ·Ù†Ø§Ø¹ÙŠ Ø¹Ù„Ù‰ Ø§Ù„Ø¬Ù‡Ø§Ø² ÙˆØªØ­Ø³ÙŠÙ†Ø§Øª ÙÙŠ Ø§Ù„Ø¨Ø·Ø§Ø±ÙŠØ©', 'img_1759590891.jpg', 1, 'active', '2025-10-04 15:14:51');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'amal al zatma', 'aalzatma@gmail.com', 'amal12300', '2025-10-04 14:53:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `news_ibfk_1` (`category_id`),
  ADD KEY `news_ibfk_2` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `news_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
