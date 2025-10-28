-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 27, 2025 at 02:59 AM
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
-- Database: `cv_ranker`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer_text` text NOT NULL,
  `score` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id`, `question_id`, `answer_text`, `score`) VALUES
(1, 1, 'true', 1),
(2, 1, 'false', 0),
(3, 2, '1-2', 0),
(4, 2, '2-4', 1),
(5, 2, '5-7', 0),
(6, 3, 'true', 1),
(7, 3, 'false', 0),
(8, 4, 'free style answer', 1),
(9, 4, 'wrong one', 0),
(10, 4, 'another wrong', 0),
(11, 5, 'true', 0),
(12, 5, 'false', 1),
(13, 6, 'tired', 0),
(14, 6, 'a tired correct answer', 1),
(15, 6, 'test', 0);

-- --------------------------------------------------------

--
-- Table structure for table `applicant_responses`
--

CREATE TABLE `applicant_responses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer_id` int(11) DEFAULT NULL,
  `score` int(11) DEFAULT 0,
  `submitted_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicant_responses`
--

INSERT INTO `applicant_responses` (`id`, `user_id`, `question_id`, `answer_id`, `score`, `submitted_at`) VALUES
(1, 2, 1, 1, 1, '2025-10-20 18:09:05'),
(2, 2, 2, 4, 1, '2025-10-20 18:09:05'),
(3, 5, 1, 1, 1, '2025-10-20 18:36:09'),
(4, 5, 2, 4, 1, '2025-10-20 18:36:09'),
(5, 5, 3, 6, 1, '2025-10-20 18:46:04'),
(6, 5, 5, 12, 1, '2025-10-20 18:46:04'),
(7, 5, 6, 14, 1, '2025-10-20 18:46:04');

-- --------------------------------------------------------

--
-- Table structure for table `cvs`
--

CREATE TABLE `cvs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `job_id` int(11) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `status` enum('pending','valid','invalid') DEFAULT 'pending',
  `uploaded_at` timestamp NULL DEFAULT current_timestamp(),
  `file_name` varchar(255) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `validation_notes` text DEFAULT NULL,
  `score` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cvs`
--

INSERT INTO `cvs` (`id`, `user_id`, `job_id`, `file_path`, `status`, `uploaded_at`, `file_name`, `file_size`, `file_type`, `validation_notes`, `score`) VALUES
(1, 2, NULL, 'public/uploads/cvs/cv_68da8ffa159a49.78732298.docx', 'valid', '2025-09-29 11:56:10', 'cv_template.docx', 36846, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'Missing required sections: Education, Work Experience, Skills', 32),
(2, 4, NULL, 'public/uploads/cvs/cv_68dbd0134c3d95.15122404.docx', 'valid', '2025-09-30 10:41:55', 'cv_template.docx', 37353, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'CV structure meets requirements.', 32),
(3, 5, NULL, 'public/uploads/cvs/cv_68dbd25c3a78f6.70758282.docx', 'invalid', '2025-09-30 10:51:40', 'cv_68da8ffa159a49.78732298.docx', 36846, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'Missing required sections: Education, Work Experience, Skills', 0),
(4, 5, NULL, 'public/uploads/cvs/cv_68dbd26c7768d2.31365975.docx', 'invalid', '2025-09-30 10:51:56', 'cv_68da8ffa159a49.78732298 (1).docx', 36846, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'Missing required sections: Education, Work Experience, Skills', 0),
(5, 5, NULL, 'public/uploads/cvs/cv_68dbd273349e29.45464928.docx', 'valid', '2025-09-30 10:52:03', 'cv_template.docx', 37353, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'CV structure meets requirements.', 0),
(6, 2, NULL, 'public/uploads/cvs/cv_68f67726826411.30268542.pdf', 'invalid', '2025-10-20 17:53:42', 'bill_BL001001.pdf', 724, 'application/pdf', 'CV structure meets requirements.', 22),
(7, 6, NULL, 'public/uploads/cvs/cv_68feccfd759af8.66068110.docx', 'pending', '2025-10-27 01:38:05', 'cv_68da8ffa159a49.78732298.docx', 36846, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, 0),
(8, 6, NULL, 'public/uploads/cvs/cv_68fececee5f147.42814820.docx', 'pending', '2025-10-27 01:45:50', 'cv_68da8ffa159a49.78732298.docx', 36846, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, 0),
(9, 6, NULL, 'public/uploads/cvs/cv_68fed0e0343c51.72380323.docx', 'valid', '2025-10-27 01:54:40', 'cv_68da8ffa159a49.78732298.docx', 36846, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'All required sections found. Additional details: Education details detected; Work experience details detected', 0),
(10, 6, NULL, 'public/uploads/cvs/cv_68fed19adba787.83948790.docx', 'invalid', '2025-10-27 01:57:46', 'tes.docx', 13376, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'Missing required sections: Personal info, Education, Work experience, Skills. Please ensure your CV includes Personal Information, Education, Work Experience, and Skills sections.', 0);

-- --------------------------------------------------------

--
-- Table structure for table `cv_sections`
--

CREATE TABLE `cv_sections` (
  `id` int(11) NOT NULL,
  `cv_id` int(11) NOT NULL,
  `section_name` varchar(100) NOT NULL,
  `content` text DEFAULT NULL,
  `score` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cv_sections`
--

INSERT INTO `cv_sections` (`id`, `cv_id`, `section_name`, `content`, `score`) VALUES
(1, 1, 'Personal Information', 'Extracted personal details...', 8),
(2, 1, 'Education', 'Extracted education history...', 7),
(3, 1, 'Work Experience', 'Extracted work experience...', 9),
(4, 1, 'Skills', 'Extracted skills...', 8),
(5, 2, 'Personal Information', 'Extracted personal details...', 8),
(6, 2, 'Education', 'Extracted education history...', 7),
(7, 2, 'Work Experience', 'Extracted work experience...', 9),
(8, 2, 'Skills', 'Extracted skills...', 8),
(9, 5, 'Personal Information', 'Extracted personal details...', 8),
(10, 5, 'Education', 'Extracted education history...', 7),
(11, 5, 'Work Experience', 'Extracted work experience...', 9),
(12, 5, 'Skills', 'Extracted skills...', 8),
(13, 3, 'Personal Information', 'Extracted personal details...', 8),
(14, 3, 'Education', 'Extracted education history...', 7),
(15, 3, 'Work Experience', 'Extracted work experience...', 9),
(16, 3, 'Skills', 'Extracted skills...', 8),
(17, 6, 'Personal Information', 'Extracted personal details including contact information and summary...', 5),
(18, 6, 'Education', 'Extracted education history with degrees, institutions, and dates...', 4),
(19, 6, 'Work Experience', 'Extracted work experience with job titles, companies, and responsibilities...', 7),
(20, 6, 'Skills', 'Extracted technical skills, languages, and competencies...', 6);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `min_education` varchar(100) DEFAULT NULL,
  `min_experience` varchar(100) DEFAULT NULL,
  `required_skills` text DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `description`, `requirements`, `created_by`, `created_at`, `min_education`, `min_experience`, `required_skills`, `updated_at`, `status`) VALUES
(1, 'Senior Software Engineer', 'we need a propper software dev ', 'Software Engineering Degree, Java, Python, Cpp, Node, with 4 years experience', 3, '2025-09-29 11:20:26', 'Associate Degree', '3-5 years', 'PHP, Java, Cpp, Node', '2025-09-29 11:20:26', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cv_id` int(11) DEFAULT NULL,
  `status` enum('applied','under_review','shortlisted','rejected') DEFAULT 'applied',
  `applied_at` timestamp NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL,
  `cv_score` int(11) DEFAULT 0,
  `test_score` int(11) DEFAULT 0,
  `total_score` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `job_id`, `user_id`, `cv_id`, `status`, `applied_at`, `notes`, `cv_score`, `test_score`, `total_score`) VALUES
(1, 1, 2, 1, 'applied', '2025-09-29 12:01:38', NULL, 32, 0, 32),
(2, 1, 4, 2, 'applied', '2025-09-30 10:43:37', NULL, 32, 0, 32),
(3, 1, 5, 5, 'applied', '2025-10-20 18:35:56', NULL, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `weight` int(11) DEFAULT 1,
  `question_type` enum('multiple_choice','true_false','short_answer') DEFAULT 'multiple_choice',
  `is_required` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `test_id`, `question_text`, `weight`, `question_type`, `is_required`) VALUES
(1, 1, 'Rerum officiis qui i', 6, 'true_false', 1),
(2, 1, 'how  many years experiences', 1, 'multiple_choice', 1),
(3, 2, 'test question 1', 1, 'true_false', 1),
(4, 2, 'test question 2', 1, 'short_answer', 1),
(5, 2, 'test question 3', 1, 'true_false', 1),
(6, 2, 'test question 1', 1, 'multiple_choice', 1);

-- --------------------------------------------------------

--
-- Table structure for table `rankings`
--

CREATE TABLE `rankings` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_score` int(11) NOT NULL,
  `rank_position` int(11) DEFAULT NULL,
  `shortlisted` tinyint(4) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rankings`
--

INSERT INTO `rankings` (`id`, `job_id`, `user_id`, `total_score`, `rank_position`, `shortlisted`, `created_at`) VALUES
(1, 1, 2, 32, 1, 1, '2025-10-20 03:42:50'),
(2, 1, 4, 32, 2, 1, '2025-10-20 03:42:51');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `type` enum('aptitude','personality') NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL,
  `time_limit` int(11) DEFAULT 0,
  `passing_score` int(11) DEFAULT 60,
  `is_active` tinyint(1) DEFAULT 1,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`id`, `job_id`, `title`, `type`, `created_by`, `created_at`, `description`, `time_limit`, `passing_score`, `is_active`, `updated_at`) VALUES
(1, 1, 'Autem eum aut volupt', 'personality', 3, '2025-09-30 10:22:07', 'In et excepturi prae', 61, 88, 1, '2025-09-30 10:22:07'),
(2, 1, 'Test 2', 'aptitude', 3, '2025-10-20 18:45:01', 'this is to test', 20, 50, 1, '2025-10-20 18:45:01');

-- --------------------------------------------------------

--
-- Table structure for table `test_attempts`
--

CREATE TABLE `test_attempts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `started_at` timestamp NULL DEFAULT current_timestamp(),
  `completed_at` timestamp NULL DEFAULT NULL,
  `score` int(11) DEFAULT 0,
  `status` enum('in_progress','completed','expired') DEFAULT 'in_progress'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_attempts`
--

INSERT INTO `test_attempts` (`id`, `user_id`, `test_id`, `job_id`, `started_at`, `completed_at`, `score`, `status`) VALUES
(1, 2, 1, 1, '2025-10-20 18:08:30', '2025-10-20 18:09:05', 2, 'completed'),
(2, 5, 1, 1, '2025-10-20 18:36:02', '2025-10-20 18:36:09', 29, 'completed'),
(3, 5, 2, 1, '2025-10-20 18:45:36', '2025-10-20 18:46:04', 75, 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `test_results`
--

CREATE TABLE `test_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `total_score` int(11) DEFAULT 0,
  `completed_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `test_scores`
--

CREATE TABLE `test_scores` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `score` int(11) DEFAULT 0,
  `max_score` int(11) DEFAULT 100,
  `completed_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_scores`
--

INSERT INTO `test_scores` (`id`, `user_id`, `test_id`, `job_id`, `score`, `max_score`, `completed_at`) VALUES
(1, 2, 1, 1, 2, 7, '2025-10-20 18:09:05'),
(2, 5, 1, 1, 29, 7, '2025-10-20 18:36:09'),
(3, 5, 2, 1, 75, 4, '2025-10-20 18:46:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('applicant','officer','admin') DEFAULT 'applicant',
  `first_name` varchar(150) NOT NULL,
  `last_name` varchar(150) NOT NULL,
  `phone` varchar(45) NOT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `first_name`, `last_name`, `phone`, `profile_pic`, `created_at`) VALUES
(1, 'sysekunety', 'vimosyher@mailinator.com', '$2y$10$n/dimzmUK9j9gbXBtbSu2edqprskPMkYRFAc4rS0qLzXNIXToFH7S', 'applicant', 'Christian', 'Walls', '+13095917361', 'public/uploads/profile_pics/profile_68da858f61f4f7.79778429.png', '2025-09-29 11:11:43'),
(2, 'applicant', 'applicant@gmail.com', '$2y$10$PM4tPPjssyv.5gFJXeHT1.PhQrT0OqiZllcaev69hBqK4HIOh6rGu', 'applicant', 'appli', 'cant', '0776606789', 'public/uploads/profile_pics/profile_68da86240d07c7.57028070.png', '2025-09-29 11:14:12'),
(3, 'officer', 'officer@gmail.com', '$2y$10$oGc9Gw.uUiulW1uzzWcNFOVbVRMIBnS1FAxS/O1bNv245U6XRAhPS', 'officer', 'recruitiment', 'officer', '0776689093', 'public/uploads/profile_pics/profile_68da869ed2e872.75651164.png', '2025-09-29 11:16:14'),
(4, 'user', 'user@gmail.com', '$2y$10$0VoFf.mnBfZUc/R9iM/nreG.8C2jwao.FIOgQc7dcN0rMAFpM5plC', 'applicant', 'user', 'user', '0776606897', 'public/uploads/profile_pics/profile_68dbcf96c35bf5.44045176.png', '2025-09-30 10:39:50'),
(5, 'iman', 'iman@gmail.com', '$2y$10$.tEAChLcAcDkdK6Vpf3tqOr4uRDrOUPVcguChRLs7Q2SbpTRuzhF6', 'applicant', 'iman', 'shumpet', '+18677039947', 'public/uploads/profile_pics/profile_68dbd2450cef03.10789519.png', '2025-09-30 10:51:17'),
(6, 'test', 'test@gmail.com', '$2y$10$vIxNbYXhTFDklc50x39N6.gX2PUW5M0oczCsFWhaBk9H/wBRdzn/q', 'applicant', 'Test', 'User', '0776606865', 'public/uploads/profile_pics/profile_68feccad21a3b7.04356091.jpg', '2025-10-27 01:36:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `applicant_responses`
--
ALTER TABLE `applicant_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `answer_id` (`answer_id`);

--
-- Indexes for table `cvs`
--
ALTER TABLE `cvs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indexes for table `cv_sections`
--
ALTER TABLE `cv_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cv_id` (`cv_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_id` (`job_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cv_id` (`cv_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_id` (`test_id`);

--
-- Indexes for table `rankings`
--
ALTER TABLE `rankings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_id` (`job_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_id` (`job_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `test_attempts`
--
ALTER TABLE `test_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test_id` (`test_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indexes for table `test_results`
--
ALTER TABLE `test_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test_id` (`test_id`);

--
-- Indexes for table `test_scores`
--
ALTER TABLE `test_scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test_id` (`test_id`),
  ADD KEY `job_id` (`job_id`);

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
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `applicant_responses`
--
ALTER TABLE `applicant_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cvs`
--
ALTER TABLE `cvs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `cv_sections`
--
ALTER TABLE `cv_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rankings`
--
ALTER TABLE `rankings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `test_attempts`
--
ALTER TABLE `test_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `test_results`
--
ALTER TABLE `test_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `test_scores`
--
ALTER TABLE `test_scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`);

--
-- Constraints for table `applicant_responses`
--
ALTER TABLE `applicant_responses`
  ADD CONSTRAINT `applicant_responses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `applicant_responses_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`),
  ADD CONSTRAINT `applicant_responses_ibfk_3` FOREIGN KEY (`answer_id`) REFERENCES `answers` (`id`);

--
-- Constraints for table `cvs`
--
ALTER TABLE `cvs`
  ADD CONSTRAINT `cvs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cvs_ibfk_2` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`);

--
-- Constraints for table `cv_sections`
--
ALTER TABLE `cv_sections`
  ADD CONSTRAINT `cv_sections_ibfk_1` FOREIGN KEY (`cv_id`) REFERENCES `cvs` (`id`);

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `jobs_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD CONSTRAINT `job_applications_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`),
  ADD CONSTRAINT `job_applications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `job_applications_ibfk_3` FOREIGN KEY (`cv_id`) REFERENCES `cvs` (`id`);

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`);

--
-- Constraints for table `rankings`
--
ALTER TABLE `rankings`
  ADD CONSTRAINT `rankings_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`),
  ADD CONSTRAINT `rankings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `tests`
--
ALTER TABLE `tests`
  ADD CONSTRAINT `tests_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`),
  ADD CONSTRAINT `tests_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `test_attempts`
--
ALTER TABLE `test_attempts`
  ADD CONSTRAINT `test_attempts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `test_attempts_ibfk_2` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`),
  ADD CONSTRAINT `test_attempts_ibfk_3` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`);

--
-- Constraints for table `test_results`
--
ALTER TABLE `test_results`
  ADD CONSTRAINT `test_results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `test_results_ibfk_2` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`);

--
-- Constraints for table `test_scores`
--
ALTER TABLE `test_scores`
  ADD CONSTRAINT `test_scores_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `test_scores_ibfk_2` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`),
  ADD CONSTRAINT `test_scores_ibfk_3` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
