-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 13, 2026 at 01:56 AM
-- Server version: 8.0.46
-- PHP Version: 8.5.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aevent_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `event_id` bigint UNSIGNED NOT NULL,
  `booking_reference` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int UNSIGNED NOT NULL DEFAULT '1',
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `booking_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `booked_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `event_id`, `booking_reference`, `quantity`, `total_amount`, `booking_status`, `booked_at`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'BK-20261005-0001', 2, 300.00, 'confirmed', '2026-10-05 06:30:00', '2026-10-10 18:10:38', '2026-10-10 18:26:18'),
(2, 5, 2, 'BK-20261008-0002', 1, 200.00, 'pending', '2026-10-08 01:15:00', '2026-10-10 18:10:38', '2026-10-10 18:26:18'),
(3, 6, 3, 'BK-20261001-0003', 3, 0.00, 'confirmed', '2026-10-01 08:45:00', '2026-10-10 18:10:38', '2026-10-10 18:26:18'),
(4, 4, 5, 'BK-20261003-0004', 1, 30.00, 'cancelled', '2026-10-03 03:20:00', '2026-10-10 18:10:38', '2026-10-10 18:26:18'),
(5, 5, 6, 'BK-20261009-0005', 4, 200.00, 'cancelled', '2026-10-09 07:00:00', '2026-10-10 18:10:38', '2026-10-12 01:33:41'),
(6, 5, 1, 'BK-20261012-ESE13V', 1, 150.00, 'confirmed', '2026-10-12 01:36:54', '2026-10-12 01:36:54', '2026-10-12 02:44:47'),
(7, 4, 3, 'BK-20261012-YKG4TX', 2, 0.00, 'confirmed', '2026-10-12 05:15:56', '2026-10-12 05:15:56', '2026-10-12 05:30:17'),
(8, 4, 8, 'BK-20261012-PLWRB7', 3, 165.00, 'pending', '2026-10-12 12:56:25', '2026-10-12 12:56:25', '2026-10-12 12:56:25');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `organiser_id` bigint UNSIGNED NOT NULL,
  `venue_id` bigint UNSIGNED DEFAULT NULL,
  `event_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `ticket_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_tickets` int UNSIGNED NOT NULL DEFAULT '0',
  `available_tickets` int UNSIGNED NOT NULL DEFAULT '0',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `organiser_id`, `venue_id`, `event_name`, `description`, `category`, `event_date`, `start_time`, `end_time`, `ticket_price`, `total_tickets`, `available_tickets`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Tech Conference 2026', 'Annual technology conference featuring industry leaders and networking opportunities.', 'Conference', '2026-11-15', '10:00:00', '18:00:00', 150.00, 500, 449, 'published', '2026-10-10 18:10:38', '2026-10-12 01:36:54'),
(2, 2, 2, 'Rock Concert Night', 'An unforgettable night with top local rock bands performing their greatest hits.', 'Concert', '2026-11-20', '20:00:00', '23:00:00', 200.00, 5000, 25, 'published', '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(3, 3, 3, 'Startup Pitch Day', 'Watch aspiring founders pitch their ideas to investors and industry experts.', 'Workshop', '2026-12-01', '14:00:00', '17:00:00', 0.00, 100, 98, 'published', '2026-10-10 18:10:38', '2026-10-12 05:15:56'),
(4, 3, 4, 'Jazz & Wine Evening', 'Relaxing evening with smooth jazz and fine wine selections.', 'Concert', '2026-12-10', '19:30:00', '22:30:00', 280.00, 200, 0, 'published', '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(5, 2, 5, 'Art Exhibition Opening', 'Contemporary art exhibition featuring works from Malaysian artists.', 'Exhibition', '2026-12-15', '11:00:00', '18:00:00', 30.00, 300, 180, 'published', '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(6, 3, 6, 'Food Festival Weekend', 'Two days of amazing local and international cuisine.', 'Festival', '2026-12-20', '10:00:00', '22:00:00', 45.00, 2000, 804, 'published', '2026-10-10 18:10:38', '2026-10-12 01:33:41'),
(7, 2, 2, 'D-day', 'Will be informed', 'Education', '2026-10-30', '15:30:00', '18:30:00', 400.00, 50, 50, 'draft', '2026-10-11 07:27:16', '2026-10-11 07:27:16'),
(8, 1, 3, 'Splash Splash Day', NULL, 'Music', '2026-10-20', '08:00:00', '16:00:00', 55.00, 150, 147, 'published', '2026-10-12 04:01:04', '2026-10-12 12:56:25'),
(9, 3, 3, 'Cyber Security Workshop', 'Get to know better about the cyber world!', 'Workshop', '2026-10-20', '13:00:00', '17:00:00', 40.00, 100, 100, 'draft', '2026-10-12 05:57:06', '2026-10-12 17:13:39'),
(10, 1, 1, 'Sri Rampai Festival 2026', NULL, 'Festival', '2026-10-26', '01:30:00', '13:30:00', 15.00, 250, 250, 'published', '2026-10-12 06:28:27', '2026-10-12 06:29:29'),
(12, 2, 6, 'Makan-Makan Day', 'Come and get a taste of various foods!', 'Other', '2026-10-30', '13:00:00', '23:05:00', 5.00, 500, 500, 'draft', '2026-10-12 07:05:38', '2026-10-12 07:05:38'),
(13, 2, 1, 'Cyber Security Workshop', 'Get to know about cyber world with us', 'Workshop', '2026-10-17', '11:00:00', '15:15:00', 45.00, 100, 100, 'draft', '2026-10-12 07:11:04', '2026-10-12 07:11:04'),
(14, 2, 1, 'Press Conference F1 Sepang', 'George Russel', 'Conference', '2026-10-19', '20:14:00', '23:15:00', 5.00, 50, 50, 'draft', '2026-10-12 07:14:48', '2026-10-12 07:14:48'),
(15, 2, 3, 'Press Conference Malam Bintang Sepang', 'KUDRAT casts', 'Conference', '2026-10-30', '20:20:00', '22:20:00', 20.00, 50, 50, 'published', '2026-10-12 07:16:15', '2026-10-12 07:16:15'),
(16, 2, 1, 'Makan-Makan Day', 'Letssgooo', 'Other', '2026-10-19', '01:22:00', '17:27:00', 3.50, 40, 40, 'draft', '2026-10-12 08:21:17', '2026-10-12 08:21:17'),
(18, 2, 1, 'Makan-Makan Day', 'jom', 'Other', '2026-10-16', '08:30:00', '12:30:00', 12.00, 40, 40, 'draft', '2026-10-12 15:28:04', '2026-10-12 15:28:04'),
(19, 3, 4, 'Open Day', 'Welcome!', 'Other', '2026-10-19', '20:30:00', '22:30:00', 10.00, 100, 100, 'draft', '2026-10-12 17:18:08', '2026-10-12 17:18:08');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `booking_id` bigint UNSIGNED NOT NULL,
  `payment_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `payment_reference`, `payment_method`, `amount`, `payment_status`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'PAY-20261005-001', 'credit_card', 300.00, 'completed', '2026-10-05 06:35:00', '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(2, 2, 'PAY-20261008-002', 'online_banking', 200.00, 'pending', NULL, '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(3, 3, 'PAY-20261001-003', 'credit_card', 0.00, 'completed', '2026-10-01 08:50:00', '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(4, 4, 'PAY-20261003-004', 'e_wallet', 30.00, 'refunded', '2026-10-03 03:25:00', '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(5, 5, 'PAY-20261009-005', 'credit_card', 200.00, 'completed', '2026-10-09 07:05:00', '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(6, 6, 'PAY-20261012-HBFFGQ', 'credit_card', 150.00, 'completed', '2026-10-12 02:44:47', '2026-10-12 02:44:47', '2026-10-12 02:44:47'),
(7, 7, 'PAY-20261012-HEZQZJ', 'e_wallet', 0.00, 'completed', '2026-10-12 05:30:17', '2026-10-12 05:30:17', '2026-10-12 05:30:17');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1, 'AEvent API Token', '7de2b7c2243004e3821e95ee1f66c43b4134dfd95911a772460d2fc2e7105d39', '[\"*\"]', NULL, NULL, '2026-10-12 09:50:38', '2026-10-12 09:50:38'),
(2, 'App\\Models\\User', 1, 'AEvent API Token', 'ea45ea4a135af2740c00b32dd383517410eb2cd85607a9c8181bbcc450640788', '[\"*\"]', NULL, NULL, '2026-10-12 09:52:26', '2026-10-12 09:52:26'),
(3, 'App\\Models\\User', 1, 'AEvent API Token', 'bd809582df7d50803ac25bc1ccaeff59b048e1d848f9a349ddec13e9b2a6ffd1', '[\"*\"]', '2026-10-12 10:02:53', NULL, '2026-10-12 09:56:00', '2026-10-12 10:02:53'),
(4, 'App\\Models\\User', 4, 'AEvent API Token', '11f656f6371a3cf3d0c583f4397513c56fc5c55461120efe593db197c56224b0', '[\"*\"]', '2026-10-12 10:06:23', NULL, '2026-10-12 10:00:54', '2026-10-12 10:06:23'),
(5, 'App\\Models\\User', 4, 'AEvent API Token', '5d9510c0fca55072adbec697adb94b25426b43d878ddfd0c4c649b29bf4d0cd0', '[\"*\"]', NULL, NULL, '2026-10-12 10:05:23', '2026-10-12 10:05:23'),
(7, 'App\\Models\\User', 1, 'AEvent API Token', '96ecc91d35b726cf8bf495131fd18fd023e47daa0520607947a989319412409c', '[\"*\"]', '2026-10-12 10:46:48', NULL, '2026-10-12 10:15:45', '2026-10-12 10:46:48'),
(8, 'App\\Models\\User', 1, 'aevent-admin-users', '53e955efd839872c3d04c9a3ee04c81f18e58efbfaa6cacd2ff47fd285c4ce81', '[\"*\"]', '2026-10-12 11:05:02', NULL, '2026-10-12 10:55:08', '2026-10-12 11:05:02'),
(9, 'App\\Models\\User', 1, 'aevent-admin-users', 'f846a65a5d3fcfa077ea0c83dafd94b7727f0481426d024b8918d74234b2a878', '[\"*\"]', '2026-10-12 11:05:46', NULL, '2026-10-12 11:05:15', '2026-10-12 11:05:46'),
(10, 'App\\Models\\User', 1, 'aevent-admin-users', 'ada26b3821cd924d29a20629e710d17075066627cecdc944f74884cea8920975', '[\"*\"]', NULL, NULL, '2026-10-12 11:05:47', '2026-10-12 11:05:47'),
(11, 'App\\Models\\User', 1, 'aevent-admin-users', 'e0b87e6266b54b2dc2fe25d018ea49ede89a489bde156c37a341a9e38d7e41de', '[\"*\"]', NULL, NULL, '2026-10-12 11:05:48', '2026-10-12 11:05:48'),
(12, 'App\\Models\\User', 1, 'aevent-admin-users', '3610769bc927ba5936f91b756a8d5b04f531dfe5c41f16447979738ef34f8e32', '[\"*\"]', NULL, NULL, '2026-10-12 11:05:48', '2026-10-12 11:05:48'),
(13, 'App\\Models\\User', 1, 'aevent-admin-users', '1ea05e927b4c2c50d241513f0d49df7e5c3544c84f4666875d0a6ce2527ff9e3', '[\"*\"]', NULL, NULL, '2026-10-12 11:05:49', '2026-10-12 11:05:49'),
(14, 'App\\Models\\User', 1, 'aevent-admin-users', '3b76c693a3091595684d197237fe78a1a60aa3aa4bf2898616ee7324199790ad', '[\"*\"]', NULL, NULL, '2026-10-12 11:05:49', '2026-10-12 11:05:49'),
(15, 'App\\Models\\User', 1, 'aevent-admin-users', '3f6c6821f802491fb2ab06a4ccf603368c10b1970f37d3a6a2cb44323823ce72', '[\"*\"]', NULL, NULL, '2026-10-12 11:05:50', '2026-10-12 11:05:50'),
(16, 'App\\Models\\User', 1, 'aevent-admin-users', 'a6e7d461bd95433dc94d00200b2c7e91c3ac20bfab864ff21f6b0ece7bf479af', '[\"*\"]', NULL, NULL, '2026-10-12 11:05:51', '2026-10-12 11:05:51'),
(17, 'App\\Models\\User', 1, 'aevent-admin-users', '5780f08bab9155b92df0284f142d80a56ae1dcc04c1f8fe150e03cc3f56af3ca', '[\"*\"]', NULL, NULL, '2026-10-12 11:05:51', '2026-10-12 11:05:51'),
(18, 'App\\Models\\User', 1, 'aevent-admin-users', '57ebc7810d22231d5c456b2651de3967136e51ab9a862211b7233e21b3bc8e7c', '[\"*\"]', '2026-10-12 11:06:23', NULL, '2026-10-12 11:05:52', '2026-10-12 11:06:23'),
(19, 'App\\Models\\User', 1, 'aevent-admin-users', '4f8398c47fd2b9877c07cf26b982a6218437be0516e81dc63261fc3bdce78a04', '[\"*\"]', '2026-10-12 11:09:21', NULL, '2026-10-12 11:08:50', '2026-10-12 11:09:21'),
(20, 'App\\Models\\User', 1, 'aevent-admin-users', 'c5387c0d0becad6280fbfd1d8d3e627ebcd77cb45fcfdbe57328969e7fa1bab9', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:22', '2026-10-12 11:09:22'),
(21, 'App\\Models\\User', 1, 'aevent-admin-users', 'b40bfa2e2791aa10bb13cfcacd030263d577fecb921ad96ec5969ed898fffd36', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:22', '2026-10-12 11:09:22'),
(22, 'App\\Models\\User', 1, 'aevent-admin-users', '614b14df9f41399c95079a83d89f71fcce3fcfe2c42bf1a86963268496109b5b', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:23', '2026-10-12 11:09:23'),
(23, 'App\\Models\\User', 1, 'aevent-admin-users', 'ca6aad24868b1fb2ac2c3e0616cc3b379c8108047b726f1eb439710aae05e887', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:24', '2026-10-12 11:09:24'),
(24, 'App\\Models\\User', 1, 'aevent-admin-users', '2ef6318f78ccbf1cd252341ab108787d153cd65f22c84b638aa542267f1951db', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:25', '2026-10-12 11:09:25'),
(25, 'App\\Models\\User', 1, 'aevent-admin-users', '3403e32e22441606043dc460a413776939fed9272cb7add670bef1579d454177', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:25', '2026-10-12 11:09:25'),
(26, 'App\\Models\\User', 1, 'aevent-admin-users', '1ed82036c3906f0a92dde73de758ad57412645a968b63e16635988838fb29891', '[\"*\"]', '2026-10-12 11:09:57', NULL, '2026-10-12 11:09:26', '2026-10-12 11:09:57'),
(27, 'App\\Models\\User', 1, 'aevent-admin-users', '0a4c1b805abe218e37ac711361ecf4d76552e7e93451f76fd3b5612d6bef2c47', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:58', '2026-10-12 11:09:58'),
(28, 'App\\Models\\User', 1, 'aevent-admin-users', '6abe1144ca8ce317363bababecdec34ef9b0d66e8377a1aad2bceb40a8b91a42', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:58', '2026-10-12 11:09:58'),
(29, 'App\\Models\\User', 1, 'aevent-admin-users', 'e7fa8c27ab26d389f44d5285e4a25435f7f3e5db560bbb321096f16a14ad6e2e', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:59', '2026-10-12 11:09:59'),
(30, 'App\\Models\\User', 1, 'aevent-admin-users', '32d7e375a20ed216e50886fc3f4c1a456fb79d41e5f7ff17022232e0c01ad793', '[\"*\"]', NULL, NULL, '2026-10-12 11:09:59', '2026-10-12 11:09:59'),
(31, 'App\\Models\\User', 1, 'aevent-admin-users', '344383e138b1df705dbc5356cf1d33c9a8129dd88e4150df90f367122ac94416', '[\"*\"]', NULL, NULL, '2026-10-12 11:10:00', '2026-10-12 11:10:00'),
(32, 'App\\Models\\User', 1, 'aevent-admin-users', 'a96b41490fd0973d700c08ff992072b81ba308cb2d98ef2de47493468cd3a9d6', '[\"*\"]', NULL, NULL, '2026-10-12 11:10:01', '2026-10-12 11:10:01'),
(33, 'App\\Models\\User', 1, 'aevent-admin-users', '853c42a06c917d60011880aec9cd8e8da96594a39687922503fb50f091fef3e1', '[\"*\"]', NULL, NULL, '2026-10-12 11:10:01', '2026-10-12 11:10:01'),
(34, 'App\\Models\\User', 1, 'aevent-admin-users', '0212eb9f689a0ad06e6fee6a6a096a019f7c251dfe4b72ae69a0f94c62dc13cf', '[\"*\"]', NULL, NULL, '2026-10-12 11:10:02', '2026-10-12 11:10:02'),
(35, 'App\\Models\\User', 1, 'aevent-admin-users', 'ef434d56f5c6de352c4f85e06b92927fea2acd0984756c7a69f36bb5805e6923', '[\"*\"]', NULL, NULL, '2026-10-12 11:10:02', '2026-10-12 11:10:02'),
(36, 'App\\Models\\User', 1, 'aevent-admin-users', '595e6fbcdd7769e3416df7efffb54bf66680d9dc4a792b2562ee1aec23b5b602', '[\"*\"]', NULL, NULL, '2026-10-12 11:10:03', '2026-10-12 11:10:03'),
(37, 'App\\Models\\User', 1, 'aevent-admin-users', '7a2cc10a8d401f9c6615366c4ae8b4b17c23ac1ef168194941f985a52ee612db', '[\"*\"]', NULL, NULL, '2026-10-12 11:10:04', '2026-10-12 11:10:04'),
(38, 'App\\Models\\User', 1, 'aevent-admin-users', '4cd8d99f539e4ac15ffce2d206bd107fd3de3baa4d549c547807c762c4309915', '[\"*\"]', NULL, NULL, '2026-10-12 11:10:05', '2026-10-12 11:10:05'),
(39, 'App\\Models\\User', 1, 'aevent-admin-users', '6071d4d42afa24a99cc0f85d41bb78ce9e929332b8ac9d3a3b3df8187d257b0e', '[\"*\"]', NULL, NULL, '2026-10-12 11:10:05', '2026-10-12 11:10:05'),
(40, 'App\\Models\\User', 1, 'aevent-admin-users', '265736b71b6d569730b714a886d53d9582aded7ede708cdd5575acac8f838cee', '[\"*\"]', '2026-10-12 11:10:37', NULL, '2026-10-12 11:10:06', '2026-10-12 11:10:37'),
(41, 'App\\Models\\User', 1, 'aevent-admin-users', '371e7cd425f53edfea9d79ffe68be11011456a8f32527800dad41aaf26367828', '[\"*\"]', NULL, NULL, '2026-10-12 11:13:20', '2026-10-12 11:13:20'),
(42, 'App\\Models\\User', 1, 'aevent-admin-users', 'a76fd8f845d7c13b10570cbc9c9d1b53f1a421c8ea081d4d17590d127e503d20', '[\"*\"]', '2026-10-12 11:16:09', NULL, '2026-10-12 11:15:59', '2026-10-12 11:16:09'),
(43, 'App\\Models\\User', 1, 'aevent-admin-users', 'b390d38ac9f770751665b8811a1a066797bb9a72125c56ef3671d1b982a2e8a4', '[\"*\"]', NULL, NULL, '2026-10-12 11:17:54', '2026-10-12 11:17:54'),
(44, 'App\\Models\\User', 1, 'AEvent API Token', '190019ede7dfdaadde6bfbcc5153bbb1a27da4d4e51e21ebbf442d1dbaef6906', '[\"*\"]', '2026-10-12 12:47:33', NULL, '2026-10-12 12:44:06', '2026-10-12 12:47:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('administrator','organiser','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Alya Firzana', 'alyafirzana@aevent.com', NULL, '$2y$12$nkoxwuRevQpy3IZRH4NfHOYDuPx0v9ckiFma38zmkTdTNMshpPJjy', 'administrator', NULL, '2026-10-10 18:10:38', '2026-10-10 18:26:18'),
(2, 'Amalia Qistina', 'qistina@aevent.com', NULL, '$2y$12$WTPp6oK6x9XilunlLp9V8OH/aodGswTyjvxbZ8b5n78qZTcULuBdC', 'organiser', NULL, '2026-10-10 18:10:38', '2026-10-10 18:26:18'),
(3, 'Ajlaa Halim', 'lala@aevent.com', NULL, '$2y$12$fvkTJX0.IqWwAa9HiHECLubWdCJmwUzUqV0ZBt/VxOAqpHEEgDHV6', 'organiser', NULL, '2026-10-10 18:10:38', '2026-10-10 18:35:44'),
(4, 'Fariduddin', 'dindin@aevent.com', NULL, '$2y$12$j8oEhzy/FsqmMCOAErA1tuvO/EY9q2VljgXk4Dz98dXByE2qJbux2', 'customer', NULL, '2026-10-10 18:10:38', '2026-10-10 18:26:18'),
(5, 'Haziq Kamarol', 'miji@aevent.com', NULL, '$2y$12$72M47.fPLDfvvkQe5JmUHOkUL36nicMHfCFtKtEbLKJSO1OEQB9Mq', 'customer', NULL, '2026-10-10 18:10:38', '2026-10-10 18:26:18'),
(6, 'Baim Shah', 'baim@aevent.com', NULL, '$2y$12$elCjWWjRhlfy5Jlb3xSCgO0oo6.i4gCpZGr2Zn42SpFHL8UbPGXlW', 'customer', NULL, '2026-10-10 18:10:38', '2026-10-10 18:26:18'),
(19, 'Hana Elisya', 'hanna@aevent.com', NULL, '$2y$12$h4oI8PRKrSw1d2Df7AfaHO0viGYkPvDCTNxEURBxExFeHSBxQfDhu', 'customer', NULL, '2026-10-10 20:56:53', '2026-10-10 20:56:53'),
(20, 'Dhia Ratna Najwa', 'dhiya@aevent.com', NULL, '$2y$12$I3anZm0oichbNDX7K2r/HuuptDtHNQdegZW25ZbRTB68rpkdeWE3O', 'customer', NULL, '2026-10-10 20:59:19', '2026-10-10 21:10:44'),
(22, 'Fatehah Jusoh Ismail', 'fatehah@aevent.com', NULL, '$2y$12$Z2Bn.qv6zQD3WhaCA5npgu5YwDKPj8ZRBXbCw5EM2Xwu7Rm0CylWO', 'customer', NULL, '2026-10-11 07:19:19', '2026-10-12 11:18:25'),
(25, 'Syed Saddiq', 'saddiq@aevent.com', NULL, '$2y$12$Fy8B2GLoc6fhfx6PjFcKGuO1EN0LUIYql4k29hDbvoMtG6FcY3mku', 'organiser', NULL, '2026-10-12 11:18:58', '2026-10-12 11:18:58'),
(28, 'Qistina Amalin', 'amalin@aevent.com', NULL, '$2y$12$0d9Lf50jwI3sd152ZoowsOAuK.TTBtT/0bnyHDCAePeC1i4INIJG2', 'customer', NULL, '2026-10-12 11:41:18', '2026-10-12 11:41:18');

-- --------------------------------------------------------

--
-- Table structure for table `venues`
--

CREATE TABLE `venues` (
  `id` bigint UNSIGNED NOT NULL,
  `venue_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int UNSIGNED NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `venues`
--

INSERT INTO `venues` (`id`, `venue_name`, `address`, `capacity`, `description`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'KLCC Hall A', 'Jalan Ampang, Kuala Lumpur', 500, 'Modern conference hall located in the heart of KLCC with state-of-the-art facilities.', 'available', 1, '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(2, 'Stadium Merdeka', 'Jalan Stadium, Kuala Lumpur', 5000, 'Historic stadium suitable for large concerts and outdoor events.', 'available', 1, '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(3, 'Cyberjaya Convention Centre', 'Persiaran Multimedia, Cyberjaya', 1000, 'Premium convention centre with modern AV system and ample parking.', 'available', 1, '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(4, 'The Ritz Ballroom', 'Jalan Sultan Ahmad Shah, Penang', 200, 'Elegant ballroom perfect for formal dinners and weddings.', 'available', 1, '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(5, 'National Art Gallery', 'Jalan Temerloh, Kuala Lumpur', 300, 'Spacious gallery hosting contemporary art exhibitions.', 'available', 1, '2026-10-10 18:10:38', '2026-10-10 18:10:38'),
(6, 'Putrajaya Lakefront', 'Presint 1, Putrajaya', 2000, 'Open-air venue overlooking the scenic Putrajaya Lake.', 'unavailable', 1, '2026-10-10 18:10:38', '2026-10-11 07:03:25'),
(9, 'Glass Hall Putrajaya', 'Presint 12, Putrajaya', 1000, 'Allow for wedding', 'available', 1, '2026-10-11 07:28:05', '2026-10-11 07:36:35'),
(10, 'Genting Highland Theme Park', 'Genting Highland', 500000, NULL, 'available', 1, '2026-10-12 06:25:25', '2026-10-12 06:25:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_reference` (`booking_reference`),
  ADD KEY `fk_bookings_user` (`user_id`),
  ADD KEY `fk_bookings_event` (`event_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_events_organiser` (`organiser_id`),
  ADD KEY `fk_events_venue` (`venue_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_reference` (`payment_reference`),
  ADD KEY `fk_payments_booking` (`booking_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `venues`
--
ALTER TABLE `venues`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_venues_creator` (`created_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `venues`
--
ALTER TABLE `venues`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `fk_events_organiser` FOREIGN KEY (`organiser_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_events_venue` FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `venues`
--
ALTER TABLE `venues`
  ADD CONSTRAINT `fk_venues_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
