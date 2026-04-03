-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 26, 2026 at 01:50 PM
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
-- Database: `scam_prevention`
--

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `body` text NOT NULL,
  `level` enum('safe','suspicious','dangerous') NOT NULL DEFAULT 'suspicious',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `source` enum('system','reported') NOT NULL DEFAULT 'system',
  `status` enum('unread','reviewed','resolved') NOT NULL DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alerts`
--

INSERT INTO `alerts` (`id`, `title`, `body`, `level`, `created_at`, `source`, `status`) VALUES
(1, 'University Bursary Scam', 'Messages claiming to offer bursary refunds and asking for bank details are scams.', 'dangerous', '2026-03-10 22:09:49', 'system', 'unread'),
(2, 'Login Safety Reminder', 'Never share your password or one-time codes via email or SMS.', 'safe', '2026-03-10 22:09:49', 'system', 'unread'),
(3, 'Student Report: Sms', 'Reporter: Claudia (claudia1234@gmail.com)\nType: sms\nDetails: An SMS was sent to me saying that my fees has been reversed to my bank account.\r\nSender\'s contact; 0754372895\nReport ID: 4', 'suspicious', '2026-03-19 00:40:01', 'reported', 'resolved'),
(4, 'Student Report: Email', 'Reporter: adrianzeph (adrian1234@gmail.com)\nType: email\nDetails: Sender was asking for my bank details.\nReport ID: 5', 'suspicious', '2026-03-19 14:19:46', 'reported', 'resolved');

-- --------------------------------------------------------

--
-- Table structure for table `blocks`
--

CREATE TABLE `blocks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `contact` varchar(120) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sender` varchar(120) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `body` text NOT NULL,
  `status` enum('safe','suspicious','dangerous') NOT NULL,
  `risk_score` int(11) NOT NULL DEFAULT 0,
  `link_preview` text DEFAULT NULL,
  `received_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `sender`, `subject`, `body`, `status`, `risk_score`, `link_preview`, `received_at`, `deleted_at`) VALUES
(1, 1, 'tushmike96@gmail.com', 'Fees payment', 'hello, I\'m writing to confirm if my fees was paid', 'safe', 0, '[]', '2026-03-10 22:16:11', NULL),
(2, 2, 'tushmike96@gmail.com', 'Fees payment', 'spam prevention', 'safe', 0, '[]', '2026-03-10 22:42:38', NULL),
(3, 4, 'tushmike96@gmail.com', 'Fees payment', 'I paid extra money via the bank and i kindly wanted a refund wired through my bank account.', 'safe', 0, '[]', '2026-03-11 13:37:14', NULL),
(4, 3, 'tushmike96@gmail.com', 'Fees payment', 'refunding of schools fees  overpay', 'safe', 0, '[]', '2026-03-12 11:30:27', '2026-03-19 00:59:22'),
(5, 6, 'security@gmail.com', 'results', 'send money to receive results', 'safe', 0, '[]', '2026-03-12 11:33:12', NULL),
(6, 7, 'claudiagaceri@@gmail.com', 'results', 'welcome', 'safe', 0, '[]', '2026-03-13 06:54:30', NULL),
(7, 2, 'claudiagaceri@@gmail.com', 'Fees payment', 'i have paid extra fees and i kindly request for the refund via my bank', 'safe', 0, '[]', '2026-03-13 06:59:19', NULL),
(8, 2, 'claudiagaceri@@gmail.com', 'https://claudiabonavesta-debug.github.io/SSPS/ui/dashboard.html', 'https://claudiabonavesta-debug.github.io/SSPS/ui/dashboard.html', 'safe', 0, '[\"https://claudiabonavesta-debug.github.io/SSPS/ui/dashboard.html\"]', '2026-03-13 07:01:08', NULL),
(9, 3, 'tushmike96@gmail.com', 'results', 'i have your report', 'safe', 0, '[]', '2026-03-13 08:17:34', '2026-03-19 00:59:29'),
(10, 3, 'claudiagaceri@@gmail.com', 'Fees payment', 'cleared', 'safe', 0, '[]', '2026-03-13 08:18:33', NULL),
(11, 8, 'mutuma', 'Fees payment', 'hello world', 'safe', 0, '[]', '2026-03-18 14:19:39', NULL),
(12, 8, 'mutuma', 'Fees payment', 'hellooo', 'safe', 0, '[]', '2026-03-18 15:14:28', NULL),
(13, 8, 'mutuma', 'Fees payment', 'hellooo', 'safe', 0, '[]', '2026-03-18 19:19:35', NULL),
(14, 3, 'tushmike96@gmail.com', 'Fees payment', 'Lotary winner', 'safe', 0, '[]', '2026-03-18 20:33:48', '2026-03-19 03:22:24'),
(15, 3, 'security@gmail.com', 'Bank details', 'Hello, kindly send us your bank details for verification.', 'safe', 0, '[]', '2026-03-18 20:35:21', '2026-03-19 17:07:33'),
(16, 3, 'security@gmail.com', 'Send bank details', 'Send bank details.', 'dangerous', 3, '[]', '2026-03-18 20:37:38', NULL),
(17, 3, 'tushmike96@gmail.com', 'Fees payment', 'Send your bank details so that excess fees can be reversed to you.', 'safe', 0, '[]', '2026-03-18 20:46:34', NULL),
(18, 3, 'tushmike96@gmail.com', 'Fees payment', 'Lottery winner', 'suspicious', 1, '[]', '2026-03-18 20:47:23', '2026-03-19 00:59:06'),
(19, 8, 'mutuma', 'Fees payment', 'hellooo', 'safe', 0, '[]', '2026-03-18 20:52:38', NULL),
(20, 3, 'claudiagaceri@@gmail.com', 'Jackpot!', 'Play and win free money online.', 'safe', 0, '[]', '2026-03-19 00:44:36', '2026-03-19 03:44:49'),
(21, 3, 'claudiagaceri@@gmail.com', 'Jackpot!', 'Play and win free money', 'safe', 0, '[]', '2026-03-19 00:45:30', NULL),
(22, 11, 'claudiagaceri@@gmail.com', 'account info request', 'Send you bank details', 'dangerous', 3, '[]', '2026-03-19 14:18:20', NULL),
(23, 2, 'tushmike96@gmail.com', 'Fees reversal', 'Someone is saying that my fees will be reversed to my bank account', 'dangerous', 3, '[]', '2026-03-24 16:34:13', NULL),
(24, 2, 'claudia1234', 'Bursary payment', 'Someone says that my bursary was disbursed', 'safe', 0, '[]', '2026-03-24 18:27:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `message_images`
--

CREATE TABLE `message_images` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `stored_name` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime` varchar(100) NOT NULL,
  `size` int(11) NOT NULL,
  `status` varchar(20) NOT NULL,
  `risk_score` int(11) NOT NULL,
  `issues` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`issues`)),
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_images`
--

INSERT INTO `message_images` (`id`, `message_id`, `stored_name`, `original_name`, `mime`, `size`, `status`, `risk_score`, `issues`, `details`, `created_at`, `deleted_at`) VALUES
(1, 14, '0a8984fda3285ac3f015035e5acc7412.png', 'Screenshot (2).png', 'image/png', 623782, 'safe', 0, '[]', '{\"width\":1600,\"height\":900,\"embedded_urls\":[],\"ocr_text\":\"\",\"ocr_status\":null,\"ocr_risk_score\":0,\"ocr_matches\":[],\"ocr_error\":\"Tesseract OCR not found.\"}', '2026-03-18 20:33:48', NULL),
(2, 19, 'fce2d69be5c94ebb7defa2aab9764943.png', 'Screenshot (1).png', 'image/png', 197877, 'safe', 0, '[]', '{\"width\":1600,\"height\":900,\"embedded_urls\":[],\"ocr_text\":\"\",\"ocr_status\":null,\"ocr_risk_score\":0,\"ocr_matches\":[],\"ocr_error\":\"Tesseract OCR not found.\"}', '2026-03-18 20:52:38', NULL),
(3, 23, '32d303210274fec999b04fc6ae0bdf5a.png', 'Screenshot (2763).png', 'image/png', 146231, 'suspicious', 1, '[\"OCR text matched suspicious scam rules.\"]', '{\"width\":1366,\"height\":768,\"embedded_urls\":[],\"ocr_text\":\"#8 4 Lony Bway X Marioo Wewe Hap ) Leam Course - Bible Adventure x + - x\\n<>\\u00b0e Q @ localhost:8000/child/learn el@ a \\u00ae soResSse=\\nLevel Beginner Level Beginner Level Beginner\\nReady to Continue Ready to Continue\\nCreation \\u2014 The Beginning God\'s Great Adventure: Exploring the God\'s Great Adventure: Exploring the\\nLearn about how God created the world and everything Old Testament Old Testament\\ninit. Join us on an exciting journey through the Old Join us on an exciting journey through the Old\\nProgress oe Testament, where we\'ll discover incredible stories, mee.. Testament, where we\'ll discover incredible stories, mee...\\nProgress 0% Progress o%\\nContinue Journey\\nContinue Journey\\nView All Lessons\\nView All Lessons View All Lessons\\nNew Testament Journey oc ou\\nFollow Jesus, miracles, and the early church OUSES essons\",\"ocr_status\":\"suspicious\",\"ocr_risk_score\":1,\"ocr_matches\":[{\"pattern\":\"all caps emphasis\",\"severity\":\"suspicious\",\"description\":\"Heuristic: aggressive or urgent formatting.\"}],\"ocr_error\":null,\"ocr_engine\":\"tesseract\",\"ocr_language\":\"eng\",\"ocr_variant\":\"original\",\"ocr_psm\":6,\"ocr_binary\":\"C:\\\\Program Files\\\\Tesseract-OCR\\\\tesseract.exe\"}', '2026-03-24 16:34:22', NULL),
(4, 24, '7a9c97043143200c5088d9dcdf38f78a.png', 'Screenshot (2764).png', 'image/png', 142964, 'safe', 0, '[]', '{\"width\":1366,\"height\":768,\"embedded_urls\":[],\"ocr_text\":\"# \\u00a9 Lony Buay X Marioo Wewe Hap \\u2019) Lean Course - Bible Adventure X + = X\\n<> C [0 @ localhost8000/child/learn cle A \\u00ae 40246 =\\nLevel Beginner Level Beginner Level Beginner\\nReady to Continue Ready to Continue\\nCreation \\u2014 The Beginning God\'s Great Adventure: Exploring the God\'s Great Adventure: Exploring the\\nLearn about how God created the world and everything Old Testament Old Testament\\ninit Join us on an exciting journey through the Old Join us on an exciting journey through the Old\\nJ I. Testament, where we\'ll discover incredible stories, mee... Testament, where we\'ll discover incredible stories, mee...\\nProgress 0% Progress 0%\\nContinue Journey\\nContinue Journey\\nView All Lessons\\nView All Lessons View All Lessons\\nNew Testament Journey ve o\\nFollow Jesus, miracles, and the early church ours sens\",\"ocr_status\":\"safe\",\"ocr_risk_score\":0,\"ocr_matches\":[],\"ocr_error\":null,\"ocr_engine\":\"tesseract.js\",\"ocr_language\":\"eng\",\"ocr_variant\":\"browser-upload\",\"ocr_psm\":null,\"ocr_binary\":null,\"ocr_source\":\"browser\"}', '2026-03-24 18:27:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message_id` int(11) DEFAULT NULL,
  `type` enum('email','sms','call','website') NOT NULL,
  `content` text NOT NULL,
  `status` enum('pending','reviewed','resolved') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `message_id`, `type`, `content`, `status`, `created_at`) VALUES
(1, 7, NULL, 'sms', '074575765', 'pending', '2026-03-13 06:56:53'),
(2, 3, NULL, 'website', 'https://claudiabonavesta-debug.github.io/SSPS/ui/results.html', 'pending', '2026-03-13 08:19:31'),
(3, 3, NULL, 'email', 'an email asking for my bank details from tushmike96@gmail.com', 'pending', '2026-03-19 00:30:20'),
(4, 3, NULL, 'sms', 'An SMS was sent to me saying that my fees has been reversed to my bank account.\r\nSender\'s contact; 0754372895', 'resolved', '2026-03-19 00:40:01'),
(5, 11, NULL, 'email', 'Sender was asking for my bank details.', 'pending', '2026-03-19 14:19:46');

-- --------------------------------------------------------

--
-- Table structure for table `rules`
--

CREATE TABLE `rules` (
  `id` int(11) NOT NULL,
  `pattern` varchar(200) NOT NULL,
  `severity` enum('suspicious','dangerous') NOT NULL DEFAULT 'suspicious',
  `description` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rules`
--

INSERT INTO `rules` (`id`, `pattern`, `severity`, `description`, `active`) VALUES
(1, 'urgent', 'suspicious', 'Urgency triggers', 1),
(2, 'verify your account', 'dangerous', 'Phishing attempt', 1),
(3, 'gift card', 'dangerous', 'Payment scam keyword', 1),
(4, 'click this link', 'suspicious', 'Generic lure phrase', 1),
(5, 'password', 'suspicious', 'Credentials mention', 1),
(6, 'send bank details', 'dangerous', 'Requests sensitive banking information.', 1),
(7, 'bursary allocated', 'suspicious', 'Unverified bursary allocation message.', 1),
(8, 'transaction was completed', '', 'Benign transaction status phrasing.', 1),
(9, 'fees reversed', 'dangerous', 'Fee reversal scam phrasing.', 1),
(10, 'fees have been reversed', 'dangerous', 'Fee reversal scam phrasing.', 1),
(11, 'fees were reversed', 'dangerous', 'Fee reversal scam phrasing.', 1),
(12, 'urgent verification', 'suspicious', 'Urgent verification prompt.', 1),
(13, 'account suspended', 'suspicious', 'Account suspension scare tactic.', 1),
(14, 'verify your account', 'suspicious', 'Phishing account verification.', 1),
(15, 'reset your password', 'suspicious', 'Unsolicited password reset prompt.', 1),
(16, 'cash prize', 'suspicious', 'Prize/lottery lure.', 1),
(17, 'lottery winner', 'suspicious', 'Prize/lottery lure.', 1),
(18, 'limited time offer', 'suspicious', 'Pressure tactic.', 1),
(19, 'student loan approved', 'suspicious', 'Unverified loan approval.', 1),
(20, 'scholarship approved', 'suspicious', 'Unverified scholarship approval.', 1),
(21, 'Play and win free money.', 'dangerous', 'There\'s nothing that comes for free!!', 1),
(22, 'bank account', 'suspicious', 'Dont send your personal info', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','admin') NOT NULL DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Admin User', 'admin@ssps.local', '$2y$10$Y/cMS7TfgOyDGrEdmpDLvuWlPJpgMlawOuO2TEfzm6HN7lJrmChKm', 'admin', '2026-03-10 22:08:37'),
(2, 'Claudia gaceri', 'claudiabonavesta@gmail.com', '$2y$10$iPd.D3CHZKRx5rcHOy6qje8iOmuPbmX5ZumOqXS.vaBiYEaYcDyi.', 'student', '2026-03-10 22:22:15'),
(3, 'Claudia', 'claudia1234@gmail.com', '$2y$10$.Qp6XoIg6JckdSluHAJDlek8WBVgWybbdW6FMF29JR9Rlmufl/.hu', 'student', '2026-03-10 22:27:52'),
(4, 'mike', 'mike@gmail.com', '$2y$10$fD7PvZRSRJkULQH8ol75Tud4gXTu3WCwAA6Z6ecl1cyKDwkY5JjZO', 'student', '2026-03-11 13:31:42'),
(5, 'Claudia gaceri', 'claudia124@gmail.com', '$2y$10$/OcJG.8ZOCGPVEONcsbQtOYI6sjnKY8uFBcoZvy8OLBGhFz82sBwu', 'student', '2026-03-12 11:09:15'),
(6, 'CHARLES', 'charles1234@gmail.com', '$2y$10$diUmDVkTWagU.Bk0wuTeJupP2SANFmVjJEOTlA/8TdowIG7XodApW', 'student', '2026-03-12 11:29:28'),
(7, 'barbarakarimi', 'barbarakarimi@gmail.com', '$2y$10$2Q2NNnNCF/TeNVw1Lrx9f.KmroroKKDHpRp3Ae6potMrQYJXigEZS', 'student', '2026-03-13 06:50:35'),
(8, 'Tush m', 'claudia1@gmail.com', '$2y$10$HvPk97ZjLBfeds.SQqOVIu679SvU8/qtqfYUeC9V3ZwGNrA6TFwW.', 'student', '2026-03-18 14:06:11'),
(9, 'erick mwenda', 'erick@gmail.com', '$2y$10$/R5lbNaYn2tcfzmyP4gNqO/5mQY6Uj85qB1wn06En5Qosuy3HLB4O', 'student', '2026-03-18 19:57:36'),
(10, 'Mike', 'mike@admin.com', '$2y$10$WL7JG.UBBk3zdpz10HG5XeT8D35gqzLF5pLq9lqlnSV31D3b2Kh8.', 'admin', '2026-03-19 00:56:53'),
(11, 'adrianzeph', 'adrian1234@gmail.com', '$2y$10$j23N3lW1XV7H8zD3AXogZ.hdlkcXFh.Q/m6S7hG9JX.bnfhgE68Bi', 'student', '2026-03-19 14:10:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blocks`
--
ALTER TABLE `blocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `message_images`
--
ALTER TABLE `message_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_message_images_message_id` (`message_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `rules`
--
ALTER TABLE `rules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `blocks`
--
ALTER TABLE `blocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `message_images`
--
ALTER TABLE `message_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rules`
--
ALTER TABLE `rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blocks`
--
ALTER TABLE `blocks`
  ADD CONSTRAINT `blocks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_images`
--
ALTER TABLE `message_images`
  ADD CONSTRAINT `fk_message_images_message_id` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
