-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2025 at 04:30 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `edumate1`
--

-- --------------------------------------------------------

--
-- Table structure for table `collab_requests`
--

DROP TABLE IF EXISTS `collab_requests`;
CREATE TABLE IF NOT EXISTS `collab_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `project_title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `project_id` int(11) DEFAULT NULL,
  `attachment_filename` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `sender_id` (`sender_id`),
  KEY `receiver_id` (`receiver_id`),
  KEY `project_id` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `collab_requests`
--

INSERT DELAYED IGNORE INTO `collab_requests` (`id`, `sender_id`, `receiver_id`, `project_title`, `message`, `status`, `project_id`, `attachment_filename`, `created_at`) VALUES
(3, 12, 26, 'Looking for a UI/UX Designer for College Fest App', 'Working on an event management app for our fest. ...are you interested to join in this project?', 'accepted', 3, NULL, '2025-08-04 04:45:33'),
(4, 15, 8, 'AI-Powered Attendance System', 'i want to join in this project', 'accepted', 4, NULL, '2025-09-23 03:58:14'),
(5, 8, 16, 'cloud', 'i am interested to join in this project', 'accepted', 5, NULL, '2025-09-23 04:07:19'),
(6, 24, 16, 'cloud', 'i am interested', 'accepted', 6, NULL, '2025-09-23 04:19:28'),
(7, 15, 8, 'hgug', 'jhtu', 'pending', 7, NULL, '2025-09-23 04:42:47'),
(8, 7, 12, 'Looking for a UI/UX Designer for College Fest App', 'I like to join in this project', 'pending', 8, NULL, '2025-11-10 08:57:00'),
(9, 7, 12, 'sdfgbhnm', 'xsdcfvgb', 'pending', 9, '6912fa2416e38_tcp.pdf', '2025-11-11 08:56:04'),
(10, 7, 16, 'ann', 'sdfghj', 'pending', NULL, NULL, '2025-11-11 09:20:55'),
(11, 34, 7, 'Eco friendly smart bin', 'I am interested to join in this project.', 'rejected', NULL, '6913020ba137a_Screenshot_2025-10-02_190711.png', '2025-11-11 09:29:47'),
(12, 15, 12, 'Looking for a UI/UX Designer for College Fest App', 'i am interested to join in this project', 'rejected', NULL, NULL, '2025-11-11 13:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT DELAYED IGNORE INTO `comments` (`id`, `post_id`, `user_id`, `comment`, `created_at`) VALUES
(36, 4, 18, 'Good Initiative!', '2025-09-16 14:21:14'),
(39, 12, 34, 'Excellent', '2025-11-11 09:25:17');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT DELAYED IGNORE INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `submitted_at`) VALUES
(1, 'milu', 'milu@gmail.com', '', 'abcd', '2025-07-19 15:59:07', '2025-07-19 15:59:07');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_answers`
--

DROP TABLE IF EXISTS `faculty_answers`;
CREATE TABLE IF NOT EXISTS `faculty_answers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `answer` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `question_id` (`question_id`),
  KEY `faculty_id` (`faculty_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_answers`
--

INSERT DELAYED IGNORE INTO `faculty_answers` (`id`, `question_id`, `faculty_id`, `answer`, `created_at`) VALUES
(5, 8, 24, 'You must include session_start() at the very beginning of every page where you set or access session values.', '2025-11-10 08:51:31');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_help`
--

DROP TABLE IF EXISTS `faculty_help`;
CREATE TABLE IF NOT EXISTS `faculty_help` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `answer` text DEFAULT NULL,
  `answered_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `answered_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `answered_by` (`answered_by`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_help`
--

INSERT DELAYED IGNORE INTO `faculty_help` (`id`, `user_id`, `title`, `content`, `answer`, `answered_by`, `created_at`, `answered_at`) VALUES
(8, 26, 'PHP Session Not Working', 'I am trying to store user login data using PHP sessions, but it is not retaining values after page reload. Kindly guide me on how to fix this issue', 'You must include session_start() at the very beginning of every page where you set or access session values.', 24, '2025-11-10 08:50:20', '2025-11-10 08:51:31');

-- --------------------------------------------------------

--
-- Table structure for table `friends`
--

DROP TABLE IF EXISTS `friends`;
CREATE TABLE IF NOT EXISTS `friends` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `friend_id` int(11) NOT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `friends`
--

INSERT DELAYED IGNORE INTO `friends` (`id`, `user_id`, `friend_id`, `status`, `requested_at`, `sender_id`, `receiver_id`) VALUES
(2, 0, 0, 'accepted', '2025-08-01 09:33:03', 8, 9),
(3, 0, 0, 'accepted', '2025-08-04 04:41:21', 26, 12),
(4, 0, 0, 'pending', '2025-09-17 08:20:59', 8, 26),
(5, 0, 0, 'accepted', '2025-09-23 04:02:58', 8, 15),
(6, 0, 0, 'accepted', '2025-11-11 09:29:51', 34, 7);

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

DROP TABLE IF EXISTS `likes`;
CREATE TABLE IF NOT EXISTS `likes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT DELAYED IGNORE INTO `likes` (`id`, `post_id`, `user_id`, `created_at`) VALUES
(4, 2, 8, '2025-08-01 15:03:24'),
(5, 2, 15, '2025-08-06 20:08:26'),
(6, 3, 15, '2025-08-06 20:08:28'),
(7, 4, 15, '2025-08-06 20:08:31'),
(8, 5, 15, '2025-08-06 20:08:34'),
(9, 5, 7, '2025-08-06 20:09:23'),
(10, 3, 7, '2025-08-06 20:09:28'),
(11, 2, 7, '2025-08-06 20:09:31'),
(12, 5, 8, '2025-08-06 20:10:05'),
(13, 4, 8, '2025-08-06 20:10:09'),
(15, 5, 9, '2025-08-06 20:11:06'),
(16, 4, 9, '2025-08-06 20:11:09'),
(17, 3, 9, '2025-08-06 20:11:13'),
(18, 4, 12, '2025-08-06 20:11:50'),
(19, 3, 12, '2025-08-06 20:11:53'),
(20, 2, 12, '2025-08-06 20:11:55'),
(21, 5, 13, '2025-08-06 20:12:21'),
(22, 4, 13, '2025-08-06 20:12:23'),
(23, 3, 13, '2025-08-06 20:12:26'),
(24, 2, 13, '2025-08-06 20:12:32'),
(25, 5, 16, '2025-08-06 20:13:07'),
(26, 4, 16, '2025-08-06 20:13:10'),
(27, 3, 16, '2025-08-06 20:13:13'),
(28, 2, 16, '2025-08-06 20:13:58'),
(29, 5, 17, '2025-08-06 20:14:36'),
(30, 4, 17, '2025-08-06 20:14:38'),
(31, 3, 17, '2025-08-06 20:14:42'),
(32, 2, 17, '2025-08-06 20:14:45'),
(33, 4, 19, '2025-08-06 20:15:18'),
(34, 2, 19, '2025-08-06 20:15:22'),
(35, 4, 20, '2025-08-06 20:15:57'),
(36, 5, 20, '2025-08-06 20:16:13'),
(41, 5, 22, '2025-08-25 10:34:50'),
(42, 4, 22, '2025-08-25 10:35:06'),
(43, 3, 22, '2025-08-25 10:35:10'),
(44, 2, 22, '2025-08-25 10:35:12'),
(49, 5, 30, '2025-08-25 10:36:48'),
(50, 4, 30, '2025-08-25 10:36:51'),
(51, 3, 30, '2025-08-25 10:36:53'),
(52, 2, 30, '2025-08-25 10:36:56'),
(53, 12, 34, '2025-11-11 14:55:23');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT DELAYED IGNORE INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `attachment`, `created_at`, `is_read`) VALUES
(1, 2, 3, 'hi', NULL, '2025-07-19 09:56:41', 1),
(2, 3, 2, '', 'chat_1752919016_Screenshot 2025-07-17 203752.png', '2025-07-19 09:56:56', 1),
(3, 2, 3, 'hloo', NULL, '2025-07-28 03:40:14', 0),
(4, 26, 12, 'Hi', NULL, '2025-08-14 15:34:00', 1),
(5, 12, 26, 'hlo', NULL, '2025-09-17 08:19:18', 1),
(6, 8, 9, 'hi', NULL, '2025-09-22 15:22:05', 0),
(7, 7, 34, 'hiiii', NULL, '2025-11-11 09:47:00', 1),
(8, 34, 7, 'hii', NULL, '2025-11-11 09:47:44', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT DELAYED IGNORE INTO `notifications` (`id`, `user_id`, `type`, `message`, `is_read`, `created_at`) VALUES
(4, 8, NULL, 'Riya accepted your friend request', 1, '2025-08-01 09:36:22'),
(5, 26, NULL, 'Krishnapriya accepted your friend request', 1, '2025-08-04 04:42:27'),
(28, 7, NULL, 'Akshay Suresh commented on your post.', 1, '2025-09-16 14:21:14'),
(29, 7, NULL, 'Ivaan Toms commented on your post.', 1, '2025-09-21 05:49:49'),
(31, 8, NULL, 'Annu Mathew accepted your friend request', 1, '2025-09-23 04:03:33'),
(32, 12, NULL, 'Sam wants to join your team for: \'Looking for a UI/UX Designer for College Fest App\'', 1, '2025-11-07 14:22:02'),
(33, 12, NULL, 'Annu Mathew wants to join your team for: \'Looking for a UI/UX Designer for College Fest App\'', 1, '2025-11-07 14:38:37'),
(34, 15, NULL, 'Your join request for \'Looking for a UI/UX Designer for College Fest App\' was accepted! Workspace: ws_690e04896f2f7', 1, '2025-11-07 14:39:05'),
(35, 7, NULL, 'Your join request for \'Looking for a UI/UX Designer for College Fest App\' was accepted! Workspace: ws_690e04896f2f7', 1, '2025-11-07 14:39:07'),
(36, 12, NULL, 'Milu Rose Sunny wants to join your team for: \'Looking for a UI/UX Designer for College Fest App\'', 1, '2025-11-10 14:59:18'),
(37, 16, NULL, 'Your join request for \'Looking for a UI/UX Designer for College Fest App\' was accepted! Workspace ID: 5', 0, '2025-11-10 15:23:11'),
(38, 12, NULL, 'Anna Babu wants to join your team for: \'Looking for a UI/UX Designer for College Fest App\'', 1, '2025-11-10 15:39:00'),
(39, 17, NULL, 'Your join request for \'Looking for a UI/UX Designer for College Fest App\' was accepted! Check your workspaces.', 0, '2025-11-10 15:39:37'),
(40, 8, NULL, 'Noyal Sam commented on your post.', 1, '2025-11-11 09:25:17'),
(41, 34, NULL, 'Sam accepted your friend request', 0, '2025-11-11 09:46:42');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `content` text DEFAULT NULL,
  `media_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `title` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `media` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT DELAYED IGNORE INTO `posts` (`id`, `user_id`, `content`, `media_path`, `created_at`, `title`, `category`, `media`, `updated_at`) VALUES
(2, 9, 'Web app for administrators to post announcements, circulars, or news for students.\r\n\r\n#projectideas#idea', NULL, '2025-08-01 09:27:34', 'Digital Notice Board', 'project idea', '68c7944b73bae_Everything-You-need-to-know-about-Digital-Notice-Boards.jpg', '2025-09-15 16:25:13'),
(3, 8, 'A smart system using facial recognition to mark attendance. Looking for help with Python and OpenCV integration.\r\n\r\n#projectideas#idea', NULL, '2025-08-04 04:09:00', 'AI-Powered Attendance System', 'idea', '68c79404036ca_user_4_1757607396.jpg', '2025-09-23 03:35:53'),
(4, 7, 'A smart dustbin that detects waste type (bio/non-bio) and segregates accordingly.  Need support from someone with Arduino knowledge.\r\n\r\n#projectideas#idea', '1757869114_IMG_0729-2.jpg', '2025-08-04 04:12:54', 'Eco-Friendly Smart Bin', 'idea', '68c70409d81f6_1757869114_IMG_0729-2.jpg', '2025-09-22 16:03:26'),
(5, 12, 'Working on an event management app for our fest. Need someone who are interested to work with us.\r\n\r\n#teamrequest #projectcollab', NULL, '2025-08-04 04:19:28', 'Looking for a UI/UX Designer for College Fest App', 'team request', NULL, '2025-11-10 08:37:58'),
(6, 7, 'Help needed with normalizing a table to 3NF\r\n\r\n#doubt#database#normalization', NULL, '2025-09-15 04:03:22', 'Normalization', 'doubt', NULL, '2025-09-23 03:40:19'),
(12, 8, 'Project Overview:\r\nStudent Result Management System is a project that stores student details and their academic results in a structured way. It allows easy entry, management, and retrieval of student information and marks, making result processing faster, more accurate, and accessible compared to manual methods.\r\n\r\nTeam Members:\r\n1.Sakhi Benny( sak@gmail.com )-Frontend Developer\r\n2.Anna Babu( anna@gmail.com )-Backend Developer\r\n3.Aravind S( arav@gmail.com )-Database Management\r\n4.John M(  John@gmail.com )- Testing & Documentation\r\n\r\nMentor:\r\nProf. Alby Reji, Computer Science Department( alby@gmail.com)\r\n\r\nTools & Technologies: PHP, MySQL, HTML, CSS, JavaScript.\r\n\r\nAcknowledgement:\r\nThis project was collaboratively developed by the team members mentioned above, with equal contributions from all. We would also like to express our sincere gratitude to our mentor for his valuable guidance and support throughout the development of this project.', NULL, '2025-09-22 15:54:01', 'Student Result Management System', 'project submission', '690b7a9bebf16_Student-Result-Management-System-Using-PHP-V2.0.zip', '2025-11-05 16:26:03');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
CREATE TABLE IF NOT EXISTS `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `creator_id` (`creator_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT DELAYED IGNORE INTO `projects` (`id`, `title`, `description`, `creator_id`, `created_at`) VALUES
(3, 'Looking for a UI/UX Designer for College Fest App', 'Working on an event management app for our fest. ...are you interested to join in this project?', 12, '2025-08-04 04:45:33'),
(4, 'AI-Powered Attendance System', 'i want to join in this project', 15, '2025-09-23 03:58:14'),
(5, 'cloud', 'i am interested to join in this project', 8, '2025-09-23 04:07:19'),
(6, 'cloud', 'i am interested', 24, '2025-09-23 04:19:28'),
(7, 'hgug', 'jhtu', 15, '2025-09-23 04:42:47'),
(8, 'Looking for a UI/UX Designer for College Fest App', 'I like to join in this project', 7, '2025-11-10 08:57:00'),
(9, 'sdfgbhnm', 'xsdcfvgb', 7, '2025-11-11 08:56:04');

-- --------------------------------------------------------

--
-- Table structure for table `project_members`
--

DROP TABLE IF EXISTS `project_members`;
CREATE TABLE IF NOT EXISTS `project_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('creator','collaborator') DEFAULT 'collaborator',
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_members`
--

INSERT DELAYED IGNORE INTO `project_members` (`id`, `project_id`, `user_id`, `role`) VALUES
(4, 3, 12, 'creator'),
(5, 3, 26, 'collaborator'),
(6, 4, 15, 'creator'),
(7, 4, 8, 'collaborator'),
(8, 5, 8, 'creator'),
(9, 5, 16, 'collaborator'),
(10, 6, 24, 'creator'),
(11, 6, 16, 'collaborator'),
(12, 7, 15, 'creator'),
(13, 8, 7, 'creator'),
(14, 9, 7, 'creator');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','student','faculty','admin') DEFAULT 'user',
  `bio` text DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `faculty_id_card` varchar(255) DEFAULT NULL,
  `approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT DELAYED IGNORE INTO `users` (`id`, `name`, `email`, `password`, `role`, `bio`, `skills`, `profile_image`, `faculty_id_card`, `approved`, `created_at`, `profile_pic`, `is_admin`) VALUES
(2, 'Admin', 'admin@gmail.com', '$2y$10$SNlLlmicDfvmDNszj0UfLudhovHPfsx4Vk2REgfJFZc2HZX7FoqE6', 'admin', 'Administrator', '', NULL, NULL, 0, '2025-07-19 09:43:30', 'user_2_1757830227.png', 1),
(7, 'Sam', 'sample@gmail.com', '$2y$10$xkX0/1AXk898xt7ML2zUFuu5Oimf46l8fEvPxWAVKRBb4ahDu0qjO', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-01 09:15:28', NULL, 0),
(8, 'John M', 'john@gmail.com', '$2y$10$d.FufHe4tOcc6WXxk1Q1Y.3yWHgPINrbiDLlH1hNtD0taF3aDAtV2', 'student', 'Completed B TECH COMPUTER SCIENCE', 'Python, UI/UX Designing', NULL, NULL, 0, '2025-08-01 09:16:13', NULL, 0),
(9, 'Riya', 'riya@gmail.com', '$2y$10$xGUFTlebnUFLv81rQtD/eOP8kxCqLdlW0pRr9F2V3jXydYOXSsqhO', 'student', 'Currently pursuing Bachelors Degree in Computer Application.', 'Python, UI/UX Designing', NULL, NULL, 0, '2025-08-01 09:16:47', NULL, 0),
(10, 'Angel Mathew', 'angel@gmail.com', '$2y$10$AkBxv8ike4jSkso.6sIwOeaHE7AZY07yPiMIs8.KmFLCDmirVSC7y', 'faculty', NULL, NULL, NULL, NULL, 0, '2025-08-01 09:17:36', NULL, 0),
(11, 'Rahul Nair', 'rahul@gmail.com', '$2y$10$sQNlRdgFT1iGqHfPbSY8Ee6kkuUClFztepDzfdKnQ/G5ek8BMyx0u', 'faculty', NULL, NULL, NULL, NULL, 0, '2025-08-01 09:18:07', NULL, 0),
(12, 'Krishnapriya', 'krish@gmail.com', '$2y$10$VORIjhOcA.03TKEZSbVRR.m/7qq5baDsuGQC6yH/V/Jw7E/xsT2Ny', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:15:31', NULL, 0),
(13, 'Sakhi Benny', 'sak@gmail.com', '$2y$10$YQqs90JH2Pqnm6iFdLEtdOMmjP8hw6Q./HySf1gI4q1tWE78zQPvO', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:23:53', NULL, 0),
(14, 'Dhea Dominic', 'dhea@gmail.com', '$2y$10$u2S2OyG/qjdWnwbHm/kyl.pc9WjIRgImCaDf.HbARGBsiXWYWqGNe', 'faculty', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:24:48', NULL, 0),
(15, 'Annu Mathew', 'annu@gmail.com', '$2y$10$F2XvwmrkIGyxjMzW8rPtHuX97Su.jzfgtxNCTgivjapkLX5AdG.yK', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:25:13', NULL, 0),
(16, 'Milu Rose Sunny', 'milurose@gmail.com', '$2y$10$VZJpK4iMH5jW.dWb2I8WieX33sus.nqIou0redOwjc3R.AYNXGwaG', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:25:55', NULL, 0),
(17, 'Anna Babu', 'anna@gmail.com', '$2y$10$9SPMsgJcD6f5IRgbFlwtZ.QCoBwLbTvoZST6D4SkDyute8n2ikKtu', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:26:26', NULL, 0),
(18, 'Akshay Suresh', 'akshay@gmail.com', '$2y$10$o4Eot1jhJkoyYoPGejgXvukf4q.TNaymTwjkS8eQVeUmzFWh3lY6.', 'faculty', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:27:02', NULL, 0),
(19, 'Nadia Mubash', 'nadia@gmail.com', '$2y$10$qSZW1vCF6iGCidKdIctgF.Yp.TKbgbLT0uAjtjXde88g/XY9T1O/u', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:27:40', NULL, 0),
(20, 'Diya Mariya Dantes', 'diya@gmail.com', '$2y$10$mHFmCBTu2jnIu58fbwENUOfj/C.IyBEGgXl7.8tyTdPmtUpEJwF9u', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:28:35', NULL, 0),
(21, 'Zian Pranoy', 'zian@gmail.com', '$2y$10$mC55Em0Nxz7WN0I8zC57yOq.xNaohFt3VvnJUqw1W91N/sWLJSIOG', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:29:37', NULL, 0),
(22, 'Aravind S', 'arav@gmail.com', '$2y$10$oioYMIvj9GmsC07WM7P4re0EoWXpqAb5tJGm8xojCkhKfPgom6gT2', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:30:37', NULL, 0),
(23, 'Sabu Thomas', 'sabu@gmail.com', '$2y$10$/JPMn8C0o/Rl82EPyEgCcO9aRsxPMpb5a8MYKuXSlFsqJN4AEglLm', 'faculty', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:31:28', NULL, 0),
(24, 'Alby Reji', 'alby@gmail.com', '$2y$10$owRI8xnvTkwsaQt1O4uO6uJrY03iH2lpxR5PawLf6.bgEEL4RdGce', 'faculty', NULL, 'Javascript', NULL, NULL, 0, '2025-08-04 04:32:20', NULL, 0),
(25, 'Kiran Thomas', 'kiran@gmail.com', '$2y$10$aDA1d4SMu0iNGM.PT5IR.e9PPjbODy4KVwjpgN/xfwoR.9m4Rb6zG', 'faculty', NULL, NULL, NULL, NULL, 0, '2025-08-04 04:33:07', NULL, 0),
(26, 'Ivaan Toms', 'ivu@gmail.com', '$2y$10$21RhLB/O9j3fcdSXBhbsL.Yff9lG7o/B.whqEh0Aed4y14Ros4sem', 'student', 'Degree Student', 'Javascript,Python', NULL, NULL, 0, '2025-08-04 04:34:40', 'user_26_1758096613.jpg', 0),
(30, 'Anu', 'anu@gmail.com', '$2y$10$W1tlIUmskszCIUIUBC1O2ej4okLLabI7ByWs7tIqt1zCQngxlCMm2', 'student', NULL, NULL, NULL, NULL, 0, '2025-08-13 16:20:41', NULL, 0),
(34, 'Noyal Sam', 'noyal@gmail.com', '$2y$10$Y03CT/A7nCAdPbTCLEK2XOHjDzwDy7lmZkzEaxLKAAQvYmaEmMg0.', 'student', NULL, NULL, NULL, NULL, 0, '2025-09-16 05:43:00', NULL, 0),
(35, 'Hannah Thomas', 'hanna@gmail.com', '$2y$10$/96MfZoDbcluW2wn7Xxmq.vLXF/4tIqpDHHaVpLv2yQA/DX80VL32', 'student', NULL, NULL, NULL, NULL, 0, '2025-09-16 06:48:54', NULL, 0),
(36, 'Bibin', 'bibin@gmail.com', '$2y$10$VlCr0Cn2vSLeqrm2NqwUM..xsrtjQT6.YyfMEh9EEwqsF35bX.OCy', 'student', NULL, NULL, NULL, NULL, 0, '2025-09-18 09:25:52', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `workspaces`
--

DROP TABLE IF EXISTS `workspaces`;
CREATE TABLE IF NOT EXISTS `workspaces` (
  `id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `project_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workspaces`
--

INSERT DELAYED IGNORE INTO `workspaces` (`id`, `created_by`, `created_at`, `project_id`) VALUES
(3, 12, '2025-08-04 04:45:33', 3);

-- --------------------------------------------------------

--
-- Table structure for table `workspace_files`
--

DROP TABLE IF EXISTS `workspace_files`;
CREATE TABLE IF NOT EXISTS `workspace_files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `workspace_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `filename` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `workspace_id` (`workspace_id`),
  KEY `user_id` (`user_id`),
  KEY `uploaded_by` (`uploaded_by`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workspace_files`
--

INSERT DELAYED IGNORE INTO `workspace_files` (`id`, `workspace_id`, `user_id`, `file_path`, `uploaded_at`, `filename`, `uploaded_by`) VALUES
(5, 3, 0, NULL, '2025-09-15 03:56:57', 'fest_events_sample.csv', 26),
(7, 3, 0, NULL, '2025-09-17 08:16:45', '98e6186e0bc3e03beb1992e6cc05243d.jpg', 26);

-- --------------------------------------------------------

--
-- Table structure for table `workspace_invites`
--

DROP TABLE IF EXISTS `workspace_invites`;
CREATE TABLE IF NOT EXISTS `workspace_invites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `workspace_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `status` enum('pending','accepted','declined') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workspace_invites`
--

INSERT DELAYED IGNORE INTO `workspace_invites` (`id`, `workspace_id`, `sender_id`, `receiver_id`, `project_id`, `status`, `created_at`) VALUES
(5, 3, 26, 21, NULL, 'accepted', '2025-08-04 05:02:33'),
(6, 3, 26, 10, NULL, '', '2025-08-13 09:17:40'),
(7, 3, 26, 30, NULL, '', '2025-08-13 16:56:18'),
(8, 3, 26, 30, NULL, '', '2025-08-13 16:56:31'),
(9, 3, 26, 29, NULL, '', '2025-08-13 16:58:14'),
(10, 3, 26, 30, NULL, '', '2025-08-14 15:35:28'),
(11, 3, 26, 18, NULL, 'accepted', '2025-09-21 06:06:28'),
(14, 3, 12, 18, NULL, 'accepted', '2025-11-11 07:21:49');

-- --------------------------------------------------------

--
-- Table structure for table `workspace_members`
--

DROP TABLE IF EXISTS `workspace_members`;
CREATE TABLE IF NOT EXISTS `workspace_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `workspace_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('creator','member') DEFAULT 'member',
  PRIMARY KEY (`id`),
  KEY `workspace_id` (`workspace_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workspace_members`
--

INSERT DELAYED IGNORE INTO `workspace_members` (`id`, `workspace_id`, `user_id`, `role`) VALUES
(7, 3, 12, 'creator'),
(8, 3, 26, 'member'),
(9, 3, 21, 'member'),
(21, 3, 18, 'member');

-- --------------------------------------------------------

--
-- Table structure for table `workspace_messages`
--

DROP TABLE IF EXISTS `workspace_messages`;
CREATE TABLE IF NOT EXISTS `workspace_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `workspace_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `workspace_id` (`workspace_id`),
  KEY `sender_id` (`sender_id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workspace_messages`
--

INSERT DELAYED IGNORE INTO `workspace_messages` (`id`, `workspace_id`, `sender_id`, `message`, `attachment`, `is_read`, `created_at`) VALUES
(10, 3, 26, 'Hey!', NULL, 0, '2025-08-04 10:16:29'),
(12, 3, 12, 'Hii', NULL, 0, '2025-08-04 10:19:38'),
(13, 3, 12, 'Do you know anybody who are interested to join this project?', NULL, 0, '2025-08-04 10:24:42'),
(14, 3, 26, 'My friend Zian is really good with app development. Should I invite him to join this project?', NULL, 0, '2025-08-04 10:26:09'),
(15, 3, 12, 'Yes, please do! It’ll be great to have someone skilled with app development. Maybe he can also suggest a clean UI for our dashboard.', NULL, 0, '2025-08-04 10:28:47'),
(16, 3, 26, 'Done. I will Just sent him an invite to this project.', NULL, 0, '2025-08-04 10:31:07'),
(17, 3, 12, 'Okay :)', NULL, 0, '2025-08-04 10:31:36'),
(18, 3, 21, 'Heyy', NULL, 0, '2025-08-04 10:35:52'),
(19, 3, 26, 'Hi Zian', NULL, 0, '2025-08-04 10:36:26'),
(20, 3, 12, 'Hii Zian I\'m Krishnapriya.So glad you joined , we were actually hoping you could help us with the app development. Ivaan mentioned you\'re great with UI/UX and app development.', NULL, 0, '2025-08-04 10:42:04'),
(21, 3, 21, 'Thanks for inviting me. I just accepted the request — excited to be part of this project!', NULL, 0, '2025-08-04 10:42:55'),
(22, 3, 18, 'Hi', NULL, 0, '2025-09-21 11:37:08');

-- --------------------------------------------------------

--
-- Table structure for table `workspace_tasks`
--

DROP TABLE IF EXISTS `workspace_tasks`;
CREATE TABLE IF NOT EXISTS `workspace_tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `workspace_id` int(11) NOT NULL,
  `task` text NOT NULL,
  `is_done` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workspace_tasks`
--

INSERT DELAYED IGNORE INTO `workspace_tasks` (`id`, `workspace_id`, `task`, `is_done`, `created_at`) VALUES
(2, 3, 'Set up project repository (GitHub/GitLab)', 0, '2025-09-09 14:18:19'),
(3, 3, 'Design wireframe for Home Screen (Zian)', 0, '2025-09-09 14:20:22'),
(4, 3, 'Implement user authentication module (Krishnapriya)', 0, '2025-09-09 14:20:54'),
(5, 3, 'Build database schema for events & registrations (Ivaan)', 0, '2025-09-09 14:21:26'),
(6, 3, 'Create API for event listing and registration (Ivaan)', 0, '2025-09-09 14:21:43'),
(7, 3, 'Develop event detail and registration pages (Zian)', 0, '2025-09-09 14:22:00'),
(8, 3, 'Admin panel for adding/editing events (Krishnapriya)', 0, '2025-09-09 14:22:23'),
(9, 3, 'Testing & Debugging (All members)', 0, '2025-09-09 14:22:43');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `collab_requests`
--
ALTER TABLE `collab_requests`
  ADD CONSTRAINT `collab_requests_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collab_requests_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collab_requests_ibfk_3` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `faculty_answers`
--
ALTER TABLE `faculty_answers`
  ADD CONSTRAINT `faculty_answers_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `faculty_help` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `faculty_answers_ibfk_2` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `faculty_help`
--
ALTER TABLE `faculty_help`
  ADD CONSTRAINT `faculty_help_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `faculty_help_ibfk_2` FOREIGN KEY (`answered_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_members`
--
ALTER TABLE `project_members`
  ADD CONSTRAINT `project_members_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_members_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workspaces`
--
ALTER TABLE `workspaces`
  ADD CONSTRAINT `workspaces_ibfk_1` FOREIGN KEY (`id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `workspaces_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workspace_files`
--
ALTER TABLE `workspace_files`
  ADD CONSTRAINT `fk_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `workspace_files_ibfk_1` FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `workspace_files_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workspace_members`
--
ALTER TABLE `workspace_members`
  ADD CONSTRAINT `workspace_members_ibfk_1` FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `workspace_members_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workspace_messages`
--
ALTER TABLE `workspace_messages`
  ADD CONSTRAINT `workspace_messages_ibfk_1` FOREIGN KEY (`workspace_id`) REFERENCES `workspaces` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `workspace_messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
