-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 17, 2026 at 02:25 PM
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
-- Database: `shiksha_setu`
--

-- --------------------------------------------------------

--
-- Table structure for table `comming_courses`
--

CREATE TABLE `comming_courses` (
  `id` int(11) NOT NULL,
  `title` varchar(20) NOT NULL,
  `teacher` varchar(30) NOT NULL,
  `date` date NOT NULL,
  `weeks` int(11) NOT NULL,
  `feature1` varchar(20) NOT NULL,
  `feature2` varchar(20) NOT NULL,
  `feature3` varchar(20) NOT NULL,
  `registered` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comming_courses`
--

INSERT INTO `comming_courses` (`id`, `title`, `teacher`, `date`, `weeks`, `feature1`, `feature2`, `feature3`, `registered`) VALUES
(1, 'Artificial Intellige', 'Dr. Priya Sharma', '2026-04-30', 8, 'Live Session', 'AI Project ', 'Certificates', 450),
(2, 'Cloud Computing Esse', 'Vikram Singh', '2026-05-03', 8, 'Live Session ', 'Real Cloud Projects', ' Certificates ', 320),
(3, 'Indian Constitution ', 'Rahul Mehta', '2026-05-05', 8, 'Live Session ', 'Learn with Visual Ma', 'Downloadable Notes ', 580),
(4, 'Self-Development ', ' Sneha Kapoor ', '2026-05-10', 8, 'Interactive Activiti', 'Leadership Skills ', 'Self Dicipline', 290);

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `phone` int(10) NOT NULL,
  `message` text NOT NULL,
  `subject` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `title` varchar(40) NOT NULL,
  `discription` varchar(100) NOT NULL,
  `lable` varchar(20) NOT NULL,
  `weeks` int(11) NOT NULL,
  `modules` int(11) NOT NULL,
  `language` varchar(20) NOT NULL,
  `rating` float NOT NULL,
  `image` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `title`, `discription`, `lable`, `weeks`, `modules`, `language`, `rating`, `image`) VALUES
(1, 'Computer Basics for Beginners', 'Learn to use a computer step by step — from basic operations to everyday practical tasks.', 'Computer Skills', 4, 12, 'Hindi/English', 4.8, 'assets/images/computer-basic.png'),
(2, 'Comunication Skills', 'Improve your English speaking and communication skills with daily practice and real-life examples.', 'English Speaking & C', 6, 18, 'Hindi/English/Gujara', 4.5, 'assets/images/english speking.jpg'),
(3, 'Introduction to Digital Skills', 'Learn essential digital skills to use computers, smartphones, and the internet confidently in daily ', 'Computer Skills', 5, 15, 'Hindi/English', 4.7, 'assets/images/digital skills.jpg'),
(4, 'Mathematics For Everyone', 'Understand basic maths concepts through simple examples and practical problem-solving.', 'Mathematics', 8, 20, 'Hindi/English', 4.6, 'assets/images/maths.avif'),
(5, 'Basic Science & Technology', 'Explore basic science concepts through fun, simple experiments and real-life examples.', 'Science', 6, 14, 'Hindi/English', 4.8, 'assets/images/sciencew.jpg'),
(6, 'Career Development Skills', 'Build confidence and learn key career skills like communication, teamwork, and professional growth.', 'Career Development', 4, 10, 'English', 4.5, 'assets/images/cerrer development skills.jpg'),
(7, 'Web Development Fundamentals', 'Learn the basics of web development and start creating your own websites using HTML, CSS, and JavaSc', 'Computer Skills', 10, 25, 'English', 4.7, 'assets/images/web devlopment.jpg'),
(8, 'Hindi Language Mastery', 'Improve your Hindi reading, writing, and speaking skills with easy lessons and daily practice.', 'Languages', 8, 16, 'Hindi', 4.6, 'assets/images/hindi.jpg'),
(9, 'Digital Marketing Basics', 'Learn the fundamentals of digital marketing, including social media, SEO, and online advertising.', 'Career Development', 6, 14, 'English', 4.6, 'assets/images/digital marketing.jpg'),
(10, 'Graphic Design Essential', 'Learn the essentials of graphic design and create eye-catching visuals using simple design tools.', 'Creative Art', 7, 18, 'English', 4.5, 'assets/images/graphic design.jpg'),
(11, 'Financial Literacy & Money Management', 'Learn how to manage money wisely, budget effectively, and make smart financial choices.', 'Career Development', 5, 12, 'Hindi', 4.9, 'assets/images/finance.jpg'),
(12, 'Data Entry & MS Office', 'Learn practical data entry skills and how to work efficiently with MS Word, Excel, and PowerPoint.', 'Computer Skills', 6, 16, 'Hindi/English', 3.7, 'assets/images/data entry.jpg'),
(16, 'html', 'html css js', 'language', 4, 10, 'computer', 5, 'assets/images/hello world.jpg'),
(17, 'sanskrit', 'mahabhart ramayan', 'language', 4, 10, 'computer', 5, 'assets/images/1811576.jpg'),
(18, 'gujarati', 'gujarati ....', 'language', 4, 10, 'computer', 5, 'assets/images/hello world.jpg'),
(19, 'maths', 'advance maths', 'language', 4, 10, 'computer', 5, 'assets/images/1811576.jpg'),
(20, 'gujrati', '', 'language', 4, 10, 'computer', 5, 'assets/images/jiyaaaru.png'),
(21, 'title', 'describtion. lnvicxon eekln ewion', 'label', 5, 11, 'language', 5, 'assets/images/hello world.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `donation_id` int(11) NOT NULL,
  `donor_name` varchar(100) DEFAULT NULL,
  `donor_email` varchar(100) DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `status` enum('created','paid','failed') DEFAULT 'created',
  `purpose` varchar(100) DEFAULT NULL,
  `donation_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`donation_id`, `donor_name`, `donor_email`, `contact`, `amount`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`, `status`, `purpose`, `donation_date`) VALUES
(71, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 100.00, 'order_T2GA3fADu1M13d', 'pay_T2GAOskSCtwGte', '61f679b0fc745d5898f7562649587365f3ef524e1813681ee95cddd2a0d09626', 'paid', 'Digital skills', '2026-06-16 15:21:47'),
(72, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 1000.00, 'order_T2GFsgiOM6DhI4', 'pay_T2GG1gmp61dqbd', 'abca285a6217782b1b249fac805a4cee672d5028286516595e5c62b3f08de124', 'paid', 'Digital skills', '2026-06-16 15:27:18'),
(73, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 100.00, 'order_T2GREyMyNfhy8p', 'pay_T2GSsSJgZyncwm', 'f63d7d7b5eac78d7f379ed3186d567c256a57e050a16d1c822c730370a518014', 'paid', 'Digital skills', '2026-06-16 15:38:03'),
(74, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 1000.00, 'order_T2GV1mzaspDQTj', 'pay_T2GVEZyhCxq30W', '1abff8db2a16abd201907ffab8760e0cf22a2041724186ba45b289bc5b2e0c58', 'paid', '', '2026-06-16 15:41:38'),
(76, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 100.00, 'order_T2GhKM2aMY7bPb', 'pay_T2GhTpOx1Dc8sX', '3dc7674691bd8b320dc6cb7c57637172786d12301f97fc68d03ad5e06ea6f335', 'paid', '', '2026-06-16 15:53:17'),
(77, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 100.00, 'order_T2HCm984Saglsn', 'pay_T2HCthtTeiDb4K', '3771613e742a8e862a0e18b26c929cc55f58a51fc24ea114fc759d82fdfa0bab', 'paid', '', '2026-06-16 16:23:03'),
(78, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 1.00, 'order_T2HJeIexK11iWc', 'pay_T2HJjs618pd4fl', 'eff4c14421c00c6ffe22e1cb5088b1828df93240c74775589a5fe1e606929ea4', 'paid', '', '2026-06-16 16:29:33'),
(83, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 1.00, 'order_T2HmdqlDvzONRG', NULL, NULL, 'created', '', '2026-06-16 16:57:00'),
(84, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 500.00, 'order_T2Hw7jQv8rpiXs', NULL, NULL, 'created', 'General support', '2026-06-16 17:05:59'),
(85, 'Jiya Odedara', 'jiyaodedara16@gmail.com', '8780990398', 500.00, 'order_T2HwkV55jjIC1z', 'pay_T2HwsrzB7Zyw08', '7d217c6cf8c68a221f78200846445976d02082d07226dd5ab1676b6a16826a15', 'paid', 'General support', '2026-06-16 17:06:34'),
(86, 'Shital Odedara', 'shitalodedara2@gmail.com', '7990742578', 1000.00, 'order_T2IKEEMWsCPyl4', 'pay_T2IKOEcg6Qxj08', 'b05fd81904bad42e974cb645defb23b01ed03b490a2ae7c5f3cd6e4a46f811e7', 'paid', 'Digital skills', '2026-06-16 17:28:48');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `course_id`, `enrolled_at`) VALUES
(9, 13, 2, '2026-04-29 09:17:27'),
(10, 13, 8, '2026-04-29 09:17:51'),
(11, 13, 5, '2026-05-02 07:16:05'),
(12, 13, 4, '2026-06-02 05:01:00'),
(13, 13, 10, '2026-06-03 14:07:27'),
(14, 14, 5, '2026-06-08 10:02:55'),
(15, 14, 3, '2026-06-08 10:03:03'),
(16, 14, 2, '2026-06-08 10:03:08'),
(17, 14, 4, '2026-06-08 10:03:14'),
(18, 14, 9, '2026-06-11 09:05:55'),
(19, 25, 1, '2026-06-15 08:04:49');

-- --------------------------------------------------------

--
-- Table structure for table `reminders`
--

CREATE TABLE `reminders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reminders`
--

INSERT INTO `reminders` (`id`, `user_id`, `course_id`, `created_at`) VALUES
(18, 6, 1, '2026-04-23 06:59:00'),
(22, 13, 2, '2026-04-29 09:18:04'),
(23, 13, 3, '2026-04-29 09:52:33'),
(24, 13, 1, '2026-05-02 07:15:24'),
(25, 13, 4, '2026-05-02 07:15:37'),
(29, 14, 2, '2026-06-08 10:03:24'),
(30, 14, 4, '2026-06-08 10:03:30');

-- --------------------------------------------------------

--
-- Table structure for table `suggest_course`
--

CREATE TABLE `suggest_course` (
  `id` int(11) NOT NULL,
  `sug_course` varchar(30) NOT NULL,
  `user` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suggest_course`
--

INSERT INTO `suggest_course` (`id`, `sug_course`, `user`) VALUES
(1, 'mathematics', 'diyaodedara34@gmail.com'),
(2, 'mathematics', 'diyaodedara34@gmail.com'),
(3, 'mathematics', 'diyaodedara34@gmail.com'),
(4, 'mathematics', 'diyaodedara34@gmail.com'),
(5, 'mathematics', 'diyaodedara34@gmail.com'),
(6, 'mathematics', 'diyaodedara34@gmail.com'),
(7, 'mathematics', 'diyaodedara34@gmail.com'),
(8, 'mathematics', 'diyaodedara34@gmail.com'),
(9, 'mathematics', 'diyaodedara34@gmail.com'),
(10, 'mathematics', 'diyaodedara34@gmail.com'),
(11, 'mathematics', 'diyaodedara34@gmail.com'),
(12, 'mathematics', 'diyaodedara34@gmail.com'),
(13, 'mathematics', 'diyaodedara34@gmail.com'),
(14, 'mathematics', 'diyaodedara34@gmail.com'),
(15, 'mathematics', 'diyaodedara34@gmail.com'),
(16, 'mathematics', 'diyaodedara34@gmail.com'),
(17, 'mathematics', 'diyaodedara34@gmail.com'),
(18, 'mathematics', 'diyaodedara34@gmail.com'),
(19, 'mathematics', 'diyaodedara34@gmail.com'),
(20, 'mathematics', 'diyaodedara34@gmail.com'),
(21, 'mathematics', 'bhartiodedra345@gmail.com'),
(22, 'mathematics', 'bhartiodedra345@gmail.com'),
(23, 'mathematics', 'bhartiodedra345@gmail.com'),
(24, 'mathematics', 'bhartiodedra345@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `state` varchar(100) DEFAULT 'Gujarat',
  `password` varchar(255) DEFAULT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `mobile`, `state`, `password`, `role`, `created_at`, `last_login`) VALUES
(1, 'Rahul Sharma', 'rahul.sharma@gmail.com', '9876543210', 'Gujarat', 'rahul123', 'student', '2026-06-06 14:06:17', NULL),
(2, 'Priya Patel', 'priya.patel@gmail.com', '9876543211', 'Maharashtra', 'priya123', 'student', '2026-06-06 14:06:17', NULL),
(3, 'Amit Verma', 'amit.verma@gmail.com', '9876543212', 'Rajasthan', 'amit123', 'student', '2026-06-06 14:06:17', NULL),
(4, 'Sneha Joshi', 'sneha.joshi@gmail.com', '9876543213', 'Delhi', 'sneha123', 'student', '2026-06-06 14:06:17', NULL),
(5, 'Vikram Singh', 'vikram.singh@gmail.com', '9876543214', 'Punjab', 'vikram123', 'student', '2026-06-06 14:06:17', NULL),
(6, 'Neha Shah', 'neha.shah@gmail.com', '9876543215', 'Gujarat', 'neha123', 'student', '2026-06-06 14:06:17', NULL),
(7, 'Arjun Kumar', 'arjun.kumar@gmail.com', '9876543216', 'Karnataka', 'arjun123', 'student', '2026-06-06 14:06:17', NULL),
(8, 'Kavya Mehta', 'kavya.mehta@gmail.com', '9876543217', 'Tamil Nadu', 'kavya123', 'student', '2026-06-06 14:06:17', NULL),
(9, 'Rohan Desai', 'rohan.desai@gmail.com', '9876543218', 'Madhya Pradesh', 'rohan123', 'student', '2026-06-06 14:06:17', NULL),
(10, 'Pooja Nair', 'pooja.nair@gmail.com', '9876543219', 'Kerala', 'pooja123', 'student', '2026-06-06 14:06:17', NULL),
(11, 'Manish Gupta', 'manish.gupta@gmail.com', '9876543220', 'Uttar Pradesh', 'manish123', 'student', '2026-06-06 14:06:17', NULL),
(12, 'Anjali Roy', 'anjali.roy@gmail.com', '9876543221', 'West Bengal', 'anjali123', 'student', '2026-06-06 14:06:17', NULL),
(13, 'Suresh Yadav', 'suresh.yadav@gmail.com', '9876543222', 'Bihar', 'suresh123', 'student', '2026-06-06 14:06:17', NULL),
(14, 'Admin User', 'admin@shikshasetu.com', '9876543223', 'Gujarat', 'admin123', 'admin', '2026-06-06 14:06:17', NULL),
(15, 'Super Admin', 'superadmin@shikshasetu.com', '9876543224', 'Delhi', 'super123', 'admin', '2026-06-06 14:06:17', NULL),
(16, 'shital odedara', 'shitalodedara2@gmail.com', '7990742578', 'Gujarat', '79907420', 'student', '2026-06-08 08:29:46', NULL),
(17, 'jiya odedara', 'jiyaodedara16@gmail.com', '8780990398', 'Gujarat', '12345678', 'student', '2026-06-10 09:09:58', '2026-06-13 17:29:58'),
(18, 'bharti', 'bhartiodedra345@gmail.com', '1234567890', 'Gujarat', '12345678', 'student', '2026-06-11 12:29:41', NULL),
(23, 'dia odedara', 'diyaodedara12@gmail.com', '8780990325', 'Gujarat', 'Diya1234', 'student', '2026-06-12 18:05:35', NULL),
(24, 'dia odedara', 'diyaodedara34@gmail.com', '8780990325', 'Gujarat', 'Diya1234', 'student', '2026-06-12 18:08:09', '2026-06-13 12:55:57'),
(25, 'vandana kuchhadia', 'vandanakuchhadia.edu@gmail.com', '8320216177', 'Gujarat', 'Vk@7788.99', 'student', '2026-06-15 08:02:48', '2026-06-15 13:32:48'),
(26, 'nidhi jeet jadeja', 'nidhijadeja09@gmail.com', '9904202047', 'Gujarat', 'nidhi123', 'student', '2026-06-15 08:21:49', '2026-06-15 13:51:49'),
(27, 'virat kohli', 'virat@gmail.com', '9907425780', 'Gujarat', 'virat123', 'student', '2026-06-15 12:18:35', '2026-06-15 17:48:35'),
(32, 'anushka sharma', 'anushka@gmail.com', '1234567890', 'Meghalaya', 'anushka1', 'student', '2026-06-15 12:48:42', '2026-06-15 18:18:42'),
(34, 'anushka sharma', 'anushka01@gmail.com', '1234567890', 'Meghalaya', '12345678', 'student', '2026-06-15 15:03:43', '2026-06-15 20:33:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comming_courses`
--
ALTER TABLE `comming_courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`donation_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reminders`
--
ALTER TABLE `reminders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_course` (`user_id`,`course_id`);

--
-- Indexes for table `suggest_course`
--
ALTER TABLE `suggest_course`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `comming_courses`
--
ALTER TABLE `comming_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `reminders`
--
ALTER TABLE `reminders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `suggest_course`
--
ALTER TABLE `suggest_course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
