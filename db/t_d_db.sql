-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2024 at 08:03 AM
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
-- Database: `t&d_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` varchar(100) NOT NULL,
  `admin_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_password`) VALUES
('Admin1', '$2y$10$mEXkrRhV8ZnB9YIn.HNJquYxe0yyWUdR4d5lYb4K5JkiGBbaarA2.');

-- --------------------------------------------------------

--
-- Table structure for table `employee_details`
--

CREATE TABLE `employee_details` (
  `emp_id` varchar(20) NOT NULL,
  `initials` varchar(20) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `nic` varchar(20) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dob` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `contactNo` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `branch` varchar(100) NOT NULL,
  `startDate` date NOT NULL,
  `password` varchar(255) NOT NULL,
  `display_name` varchar(50) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_details`
--

INSERT INTO `employee_details` (`emp_id`, `initials`, `fullName`, `nic`, `gender`, `dob`, `email`, `contactNo`, `address`, `branch`, `startDate`, `password`, `display_name`, `profile_image`) VALUES
('ritz/2024/001', 'H.G.U.Sandalika', 'Hatharasinghe Gamaathige Udari Sandalika', '200062401684', 'Female', '2000-05-03', 'udarihatharasinghe@gmail.com', '0701094099', 'No.54/30, Villuda Uyana, Panagoda, Homagama', 'Battaramulla', '2024-08-12', '$2y$10$rUrwkwkN/6ld02wBmd58zeA4WH320SyHw71F1itoAnSxaI02U94Wy', 'Udari Sandalika', NULL),
('ritz/2024/002', 'D.I.K.Perera', 'Dharmakeerthi Ishan Kavishka Perera', '200208100306', 'Male', '2002-03-21', 'ishankavishka76@gmail.com', '0784814629', 'No.13, Jumpettah Street, Colombo 13.', 'Battaramulla', '2024-07-01', '$2y$10$rpNaQibVPpySsGTRYHNJp.64.8dVHwA0Pd98mSkmRASBFzWyxxrl6', 'Ishan Perera', NULL),
('ritz/2024/003', 'H.G.N.Tharuni', 'Hatharaliyadda Gamaathige Nimesha Tharuni', '20008978675', 'Female', '2000-04-21', 'nimesha@gmail.com', '0778654321', 'No.2, Hiripitiya Rd, Makumbura', 'Battaramulla', '2024-07-07', '$2y$10$rpNaQibVPpySsGTRYHNJp.64.8dVHwA0Pd98mSkmRASBFzWyxxrl6', 'Nimesha Tharuni', 'ritz-2024-003.jpeg'),
('ritz/2024/004', 'B.G.K.M. Thilakaratn', 'Kavindya Madhubashini Thilakaratne', '20004567895', 'Female', '2000-06-12', 'kavi@gmail.com', '0776543212', 'No.23, Diyasunnatha, Rambukkana', 'Yapahuwa', '2024-10-08', '$2y$10$QT65ihNq0G5sn0r/zncX2eVu0RBhJ.lp4FNW3VQRpnYT//swqXrgi', 'Kavindya Madhubashini', 'ritz-2024-004.jpeg'),
('ritz/2024/005', 'M.G.T.H.Kaushalya', 'Hashini Kaushalya Wijesinghe', '20002345678', 'Female', '2000-10-09', 'ritzclothingtd123@gmail.com', '0765432123', 'No.45, 1st Lane, Walasmulla', 'Matara', '2024-10-21', '$2y$10$BiJyuW1n3e8ADW30BJheQePZG42CcXoTvCpxv1Y79m91uLCgAVN1a', 'Hashini Kaushalya', 'ritz-2024-005.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `emp_id` varchar(20) DEFAULT NULL,
  `p_session_id` varchar(50) DEFAULT NULL,
  `question1` int(11) DEFAULT NULL,
  `question2` int(11) DEFAULT NULL,
  `question3` int(11) DEFAULT NULL,
  `question4` int(11) DEFAULT NULL,
  `question5` int(11) DEFAULT NULL,
  `question6` int(11) DEFAULT NULL,
  `question7` int(11) DEFAULT NULL,
  `question8` int(11) DEFAULT NULL,
  `question9` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `feedback_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `emp_id`, `p_session_id`, `question1`, `question2`, `question3`, `question4`, `question5`, `question6`, `question7`, `question8`, `question9`, `comment`, `created_at`, `feedback_date`) VALUES
(11, 'ritz/2024/002', 'P-001', 5, 4, 3, 5, 4, 3, 5, 4, 3, 'test comment', '2024-10-13 11:28:35', '2024-10-13'),
(12, 'ritz/2024/001', 'P-001', 1, 2, 3, 4, 5, 1, 2, 3, 4, 'test comment', '2024-10-13 11:30:45', '2024-10-13'),
(13, 'ritz/2024/003', 'P-001', 1, 3, 3, 4, 5, 5, 5, 4, 5, 'test comment', '2024-10-13 18:42:22', '2024-10-14'),
(18, 'ritz/2024/001', 'P-001', 3, 4, 5, 5, 4, 3, 4, 5, 4, 'test comment', '2024-10-14 11:19:18', '2024-10-14'),
(24, 'ritz/2024/003', 'P-001', 5, 5, 4, 5, 5, 3, 5, 3, 4, 'comment', '2024-10-17 14:42:49', '2024-10-17'),
(25, 'ritz/2024/002', 'P-001', 4, 5, 4, 4, 5, 4, 4, 5, 4, 'try', '2024-10-17 14:43:33', '2024-10-17'),
(26, 'ritz/2024/001', 'P-001', 4, 4, 5, 5, 4, 5, 5, 4, 5, 'test', '2024-10-17 14:44:23', '2024-10-17'),
(32, 'ritz/2024/001', 'P-001', 4, 4, 5, 5, 4, 5, 5, 4, 5, 'test', '2024-10-31 14:44:23', '2024-10-31'),
(33, 'ritz/2024/003', 'P-004', 1, 4, 5, 5, 4, 5, 5, 4, 5, 'test', '2024-11-03 04:49:22', '2024-11-03');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`) VALUES
(38, 'udarihatharasinghe@gmail.com', '0837885db6776ea5def286bdeffa1bd60f9a2e15537a538604a4da105da25aac8612a493420f3b24363329cae526ac8f794d', '2024-09-21 22:52:42'),
(39, 'udarihatharasinghe@gmail.com', 'd5033e08c837a20465da5dcbd3801d0ae8d4edb1b9eafcea912ce296f74f03173fad46dc96fb6baa70095ccf6f6c24e12746', '2024-09-21 22:53:52'),
(43, 'udarihatharasinghe@gmail.com', 'd1869baa93aa2584641dd580dde65b0a3c57599eaeb390c5c7b99da554f6c3a8a03fcc2e7c63b2bd74d0dab8fd1ec8b9dcf5', '2024-09-28 15:17:12'),
(45, 'udarihatharasinghe@gmail.com', '426145d9fd23574fcd5add6e3ef927a574c71be51e948944c004c27bd8d7b22fd65c2ac61864e5376cf7bdd5d8ffe161413a', '2024-10-03 08:34:52'),
(46, 'udarihatharasinghe@gmail.com', 'fab0f71d970020a75b46ac469ea10072f3fd0b64aff5f35f45d21af9f2b3179f224e1bd551ca38759f4bb0b5ad6e71af7218', '2024-10-03 10:43:48');

-- --------------------------------------------------------

--
-- Table structure for table `p_training`
--

CREATE TABLE `p_training` (
  `p_session_id` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `activities` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `venue` varchar(255) NOT NULL,
  `is_disabled` tinyint(1) DEFAULT 0,
  `is_feedback_enable` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `p_training`
--

INSERT INTO `p_training` (`p_session_id`, `title`, `description`, `activities`, `date`, `time`, `venue`, `is_disabled`, `is_feedback_enable`) VALUES
('P-001', 'Building Effective Leadership Foundations', 'This session will cover the fundamentals of leadership, including setting clear goals, motivating teams, and leading by example.', 'Leadership Role-Play: Participants will engage in scenarios where they must lead a team through a challenge.\r\nGroup Discussion: Analyze real-life leadership case studies to identify what makes a leader effective.', '2024-10-14', '10:30:00', 'Main Conference Hall.', 0, 0),
('P-002', 'Enhancing workplace communication', 'Join us for insightful session\r\nThis session will cover effective messaging, active listening and provide constructive feedback. \r\n', 'Ice-break exercise\r\nRole play scenarios\r\nActive listening workshops\r\nFeedback sessions\r\nCommunication style assessment\r\n', '2024-10-19', '10:30:00', 'Auditorium', 0, 0),
('P-003', 'Building Resilience and Stress Management', 'Join us for an engaging session to strengthen resilience and handle stress effectively.\r\nThis session will cover techniques for managing stress, understanding resilience, and methods for staying calm under pressure.', 'Guided meditation exercise\r\nGroup discussions on stress triggers\r\nResilience-building scenarios\r\nStress-management workshops\r\nPersonal resilience assessment', '2024-12-02', '14:30:00', 'Auditorium', 0, 0),
('P-004', 'Teamwork and Collaboration Skills', 'Develop strong teamwork skills in a hands-on session focused on collaborative success.\r\nThis session will cover essential teamwork strategies, effective communication, and the value of diverse perspectives in teams.\r\n', '\r\n• Team-building exercises\r\n• Collaborative problem-solving tasks\r\n• Group discussions on conflict resolution\r\n• Brainstorming workshops\r\n• Team dynamics assessment', '2024-11-22', '11:00:00', 'Auditorium', 0, 0),
('P-005', 'Time Management and Productivity', 'Discover strategies for boosting productivity and managing time effectively in this practical session.\r\nThis session will cover: Techniques for prioritization, avoiding procrastination, and balancing tasks effectively.', '• Time audit exercise\r\n• Goal-setting workshops\r\n• Task prioritization exercises', '2024-11-08', '22:00:00', 'Auditorium', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `quiz_id` int(11) NOT NULL,
  `s_session_id` varchar(50) DEFAULT NULL,
  `quiz_title` varchar(255) NOT NULL,
  `duration` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_disabled` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`quiz_id`, `s_session_id`, `quiz_title`, `duration`, `created_at`, `is_disabled`) VALUES
(4, 'S-001', 'Email Quiz', 30, '2024-09-20 11:19:54', 0),
(17, 'S-002', 'Mastering virtual meetings', 30, '2024-10-18 17:47:58', 0),
(18, 'S-003', 'Effective Time Management', 30, '2024-11-01 17:14:28', 0),
(19, 'S-004', 'Public Speaking Essentials', 30, '2024-11-01 19:07:13', 0);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `quiz_id` int(11) DEFAULT NULL,
  `question_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `answer_option_1` varchar(255) NOT NULL,
  `answer_option_2` varchar(255) NOT NULL,
  `answer_option_3` varchar(255) NOT NULL,
  `answer_option_4` varchar(255) NOT NULL,
  `correct_answer` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_questions`
--

INSERT INTO `quiz_questions` (`quiz_id`, `question_id`, `question_text`, `answer_option_1`, `answer_option_2`, `answer_option_3`, `answer_option_4`, `correct_answer`) VALUES
(4, 4, 'Which of these phrases is most appropriate for welcoming a guest??', 'hi', 'in', 'at', 'please', 2),
(4, 5, 'Choose the correct preposition: \"The conference room is located ___ the second floor.\"', '\"Hey, what\'s up?\"', '\"Hello, how can I assist you today?\"', '\"What\'s your problem?\"', '\"You here?\"', 1),
(17, 12, 'ytfuyfguj', 'f', 'b', 'v', 't', 2),
(18, 13, 'What is a main focus of the \"Effective Time Management\" session?', 'Analyzing team behavior', 'Reducing time spent on breaks', 'Prioritizing tasks effectively', 'Delegating team tasks', 3),
(18, 14, 'Which technique helps manage daily schedules?', 'Time-blocking', 'Writing task reports', 'Organizing team meetings', 'Setting random goals', 1),
(18, 15, 'What is a benefit of avoiding procrastination?', 'Increased stress', 'Improved productivity', 'Longer work hours', 'Reduced task completion', 2),
(18, 16, 'How can interruptions be effectively managed?', 'Ignoring coworkers', 'Prioritizing urgent tasks', 'Multitasking', 'Taking frequent breaks', 2),
(18, 17, 'Which is an example of time-wasting behavior?', 'Setting clear goals', 'Checking social media frequently', 'Completing tasks early', 'Planning ahead', 2),
(18, 18, 'What is the purpose of setting goals in time management?', 'Increase pressure', 'Delay task completion', 'Add unnecessary work', 'Increase focus and motivation', 4),
(18, 19, 'Which of these helps reduce stress in time management?', 'Overloading your schedule', 'Avoiding planning', 'Delegating tasks when possible', 'Working continuously without breaks', 3),
(18, 20, 'How can \"time-blocking\" help with productivity?', 'By scheduling specific times for tasks', 'By adding flexibility B) By scheduling specific time', 'By allowing multitasking', 'By encouraging unscheduled work', 1),
(18, 21, 'Why is prioritizing tasks essential?', 'It helps delay tasks', 'It prevents burnout', 'It allows efficient use of time', ' It increases multitasking', 3),
(18, 22, 'Which activity often causes time management issues?', 'Setting deadlines', 'Procrastinating on tasks', 'Finishing tasks early', 'Delegating work', 2),
(19, 23, 'Which is a core skill in public speaking?', 'Eye contact', 'Ignoring the audience', 'Turning away while speaking', 'Avoiding body language', 1),
(19, 24, 'What helps reduce speaking anxiety?', 'Avoiding preparation', 'Practicing beforehand', 'Ignoring feedback', 'Rushing through points', 2),
(19, 25, 'How can you engage your audience?', 'Speak in a monotone', 'Use voice modulation', 'Avoid pauses', 'Skip main points', 2),
(19, 26, 'What is the benefit of body language in speaking?', 'Enhances engagement', 'Distracts the audience', 'Reduces confidence', 'Avoids audience interaction', 1),
(19, 27, 'What is crucial for structuring a presentation?', 'Clear and organized flow', 'Random topic changes', 'Limited planning', 'Excessive use of jargon', 1),
(19, 28, 'How does practicing help?', 'Reduces nervousness', 'Creates anxiety', 'Hinders spontaneity', 'Causes monotony', 1),
(19, 29, 'What improves the clarity of a presentation?', 'Complicated language', 'Lack of preparation', 'Rapid speaking', 'Clear organization', 4),
(19, 30, 'Why is audience engagement important?', 'It makes presentations interactive', 'It distracts from content', 'It reduces presenter focus', 'It lengthens the presentation', 1),
(19, 31, 'What can undermine confidence in public speaking?', 'Thorough preparation', 'Excessive fear of mistakes', 'Clear speaking points', 'Engaging content', 2),
(19, 32, 'How does feedback help?', 'Identifies improvement areas', 'Discourages speaking', 'Reduces focus', 'Adds unnecessary steps', 1);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_results`
--

CREATE TABLE `quiz_results` (
  `result_id` int(11) NOT NULL,
  `s_session_id` varchar(50) DEFAULT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `emp_id` varchar(20) DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `percentage` decimal(5,2) DEFAULT NULL,
  `submission_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `attempt` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_results`
--

INSERT INTO `quiz_results` (`result_id`, `s_session_id`, `quiz_id`, `emp_id`, `score`, `percentage`, `submission_time`, `attempt`) VALUES
(5, 'S-001', 4, 'ritz/2024/001', 1, 50.00, '2024-09-30 12:33:29', 9),
(6, 'S-001', 4, 'ritz/2024/002', 1, 50.00, '2024-10-13 13:44:20', 2),
(8, 'S-002', 17, 'ritz/2024/003', 1, 100.00, '2024-10-19 04:43:33', 1),
(22, 'S-002', 17, 'ritz/2024/001', 0, 0.00, '2024-10-19 06:54:27', 1),
(23, 'S-001', 4, 'ritz/2024/003', 2, 100.00, '2024-10-19 07:02:53', 1),
(24, 'S-003', 18, 'ritz/2024/001', 9, 90.00, '2024-11-13 06:50:13', 2);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_summary`
--

CREATE TABLE `quiz_summary` (
  `id` int(11) NOT NULL,
  `s_session_id` varchar(50) DEFAULT NULL,
  `session_name` varchar(255) DEFAULT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `quiz_title` varchar(255) DEFAULT NULL,
  `total_users` int(11) DEFAULT NULL,
  `total_attempts` int(11) DEFAULT NULL,
  `total_score` int(11) DEFAULT 0,
  `average_score` decimal(5,2) DEFAULT NULL,
  `pass_rate` decimal(5,2) DEFAULT NULL,
  `fail_rate` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_summary`
--

INSERT INTO `quiz_summary` (`id`, `s_session_id`, `session_name`, `quiz_id`, `quiz_title`, `total_users`, `total_attempts`, `total_score`, `average_score`, `pass_rate`, `fail_rate`, `created_at`) VALUES
(7, 'S-001', 'Crafting Professional Emails in Hospitality', 4, 'Email Quiz', 3, 12, 200, 16.67, 100.00, 0.00, '2024-10-19 05:34:46'),
(8, 'S-002', 'Mastering virtual meetings', 17, 'Mastering virtual meetings', 2, 2, 100, 50.00, 50.00, 50.00, '2024-10-19 05:34:46'),
(127, 'S-003', 'Effective Time Management', 18, 'Effective Time Management', 1, 2, 90, 45.00, 100.00, 0.00, '2024-11-13 10:56:50');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `register_id` int(11) NOT NULL,
  `p_session_id` varchar(50) DEFAULT NULL,
  `session_name` varchar(255) DEFAULT NULL,
  `emp_id` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact_no` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`register_id`, `p_session_id`, `session_name`, `emp_id`, `email`, `contact_no`) VALUES
(20, 'P-001', 'Building Effective Leadership Foundations', 'ritz/2024/001', 'udarihatharasinghe@gmail.com', '0701094099'),
(21, 'P-001', 'Building Effective Leadership Foundations', 'ritz/2024/002', 'ishankavishka76@gmail.com', '0784814629'),
(23, 'P-001', 'Building Effective Leadership Foundations', 'ritz/2024/003', 'nimesha@gmail.com', '0778654321'),
(28, 'P-004', 'Teamwork and Collaboration Skills', 'ritz/2024/003', 'nimesha@gmail.com', '0778654321'),
(29, 'P-005', 'Time Management and Productivity', 'ritz/2024/003', 'nimesha@gmail.com', '0778654321'),
(30, 'P-004', 'Teamwork and Collaboration Skills', 'ritz/2024/001', 'udarihatharasinghe@gmail.com', '0701094099');

-- --------------------------------------------------------

--
-- Table structure for table `session_satisfaction_summary`
--

CREATE TABLE `session_satisfaction_summary` (
  `p_session_id` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `session_date` date NOT NULL,
  `total_satisfaction` decimal(5,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `session_satisfaction_summary`
--

INSERT INTO `session_satisfaction_summary` (`p_session_id`, `title`, `session_date`, `total_satisfaction`, `created_at`, `updated_at`) VALUES
('P-001', 'Building Effective Leadership Foundations', '2024-10-13', 67.78, '2024-10-14 15:01:22', '2024-10-17 13:50:35'),
('P-001', 'Building Effective Leadership Foundations', '2024-10-14', 80.00, '2024-10-14 15:01:22', '2024-11-13 10:16:43'),
('P-001', 'Building Effective Leadership Foundations', '2024-10-17', 88.15, '2024-10-17 14:43:36', '2024-10-17 14:44:26'),
('P-001', 'Building Effective Leadership Foundations', '2024-10-31', 91.11, '2024-10-31 20:51:49', '2024-10-31 20:51:49'),
('P-004', 'Teamwork and Collaboration Skills', '2024-11-03', 84.44, '2024-11-08 14:31:21', '2024-11-08 14:31:21');

-- --------------------------------------------------------

--
-- Table structure for table `s_training`
--

CREATE TABLE `s_training` (
  `s_session_id` varchar(50) NOT NULL,
  `session_name` varchar(255) NOT NULL,
  `preview_title` varchar(255) NOT NULL,
  `preview_description` text NOT NULL,
  `preview_content` text NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_disabled` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `s_training`
--

INSERT INTO `s_training` (`s_session_id`, `session_name`, `preview_title`, `preview_description`, `preview_content`, `video_url`, `created_at`, `is_disabled`) VALUES
('S-001', 'Crafting Professional Emails in Hospitality', 'Effective Email Writing', 'Learn how to write clear, concise, and professional emails that reflect the Ritz-Clothing brand..', 'Email Drafting Exercises: Employees can draft emails in different scenarios (e.g., responding to a guest inquiry) and receive system-generated feedback..', 'https://youtu.be/1XctnF7C74s?si=CjQxSgRk1MvNdYJH', '2024-09-20 11:18:40', 0),
('S-002', 'Mastering virtual meetings', 'Mastering virtual meetings', 'Navigate the world of online collaboration with confidence. Utilize video conference tools effectively and troubleshooting.', 'Mastering Virtual Meetings\' session. This program covers essential skills for leading and participating in virtual meetings, including setting clear agendas, utilizing video conferencing tools effectively, engaging participants, and troubleshooting common technical issues. Enhance your virtual communication prowess and contribute more effectively in online meetings.', 'https://youtu.be/6IX0ypyIZUM?si=zTtwNQsh3FhnHyVB', '2024-10-18 17:47:05', 0),
('S-003', 'Effective Time Management', 'Boost Your Productivity with Effective Time Management', 'Learn how to manage your time wisely to increase productivity and reduce stress.', 'This session provides essential techniques to help you prioritize tasks, avoid procrastination, and achieve a balanced workflow. Key topics include goal-setting, time-blocking, and managing interruptions effectively. Master these skills to optimize your time and reach your goals more efficiently.', 'https://youtu.be/xgp6eELYY1M?si=CsV8WwxtlRFiW3Ur', '2024-11-01 17:02:39', 0),
('S-004', 'Public Speaking Essentials', 'Enhance Your Public Speaking Skills', 'Gain confidence and clarity in public speaking with essential techniques and practice tips.', 'This session focuses on building confidence, structuring presentations, and engaging the audience. Key techniques include voice modulation, body language, and practicing to reduce anxiety.', 'https://youtu.be/tShavGuo0_E?si=qqan0gsAflUObzD3', '2024-11-01 18:55:25', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `employee_details`
--
ALTER TABLE `employee_details`
  ADD PRIMARY KEY (`emp_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD UNIQUE KEY `unique_feedback_entry` (`emp_id`,`p_session_id`,`feedback_date`),
  ADD KEY `fk_p_session_id` (`p_session_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `p_training`
--
ALTER TABLE `p_training`
  ADD PRIMARY KEY (`p_session_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`quiz_id`),
  ADD KEY `quizzes_ibfk_1` (`s_session_id`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `quiz_questions_ibfk_1` (`quiz_id`);

--
-- Indexes for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD PRIMARY KEY (`result_id`),
  ADD KEY `s_session_id` (`s_session_id`),
  ADD KEY `quiz_id` (`quiz_id`),
  ADD KEY `quiz_results_ibfk_3` (`emp_id`);

--
-- Indexes for table `quiz_summary`
--
ALTER TABLE `quiz_summary`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_session_quiz` (`s_session_id`,`quiz_id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`register_id`),
  ADD KEY `register_ibfk_1` (`p_session_id`),
  ADD KEY `fk_register_employee` (`emp_id`);

--
-- Indexes for table `session_satisfaction_summary`
--
ALTER TABLE `session_satisfaction_summary`
  ADD PRIMARY KEY (`p_session_id`,`session_date`);

--
-- Indexes for table `s_training`
--
ALTER TABLE `s_training`
  ADD PRIMARY KEY (`s_session_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `quiz_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `quiz_results`
--
ALTER TABLE `quiz_results`
  MODIFY `result_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `quiz_summary`
--
ALTER TABLE `quiz_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `register_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_employee` FOREIGN KEY (`emp_id`) REFERENCES `employee_details` (`emp_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_p_session_id` FOREIGN KEY (`p_session_id`) REFERENCES `p_training` (`p_session_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`s_session_id`) REFERENCES `s_training` (`s_session_id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`quiz_id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD CONSTRAINT `quiz_results_ibfk_1` FOREIGN KEY (`s_session_id`) REFERENCES `s_training` (`s_session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_results_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`quiz_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_results_ibfk_3` FOREIGN KEY (`emp_id`) REFERENCES `employee_details` (`emp_id`) ON DELETE CASCADE;

--
-- Constraints for table `register`
--
ALTER TABLE `register`
  ADD CONSTRAINT `fk_register_employee` FOREIGN KEY (`emp_id`) REFERENCES `employee_details` (`emp_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `register_ibfk_1` FOREIGN KEY (`p_session_id`) REFERENCES `p_training` (`p_session_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
