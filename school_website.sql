-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 18, 2026 at 02:08 AM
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
-- Database: `school_website`
--

-- --------------------------------------------------------

--
-- Table structure for table `ai_chat_logs`
--

CREATE TABLE `ai_chat_logs` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `timestamp` datetime NOT NULL,
  `is_ai` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `concerns`
--

CREATE TABLE `concerns` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Open',
  `admin_notes` text DEFAULT NULL,
  `date_submitted` datetime NOT NULL,
  `last_updated` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `concerns`
--

INSERT INTO `concerns` (`id`, `name`, `email`, `category`, `subject`, `message`, `status`, `admin_notes`, `date_submitted`, `last_updated`) VALUES
(1, 'DANNE', 'bahaynidanne@gmail.com', 'Facilities', 'sira ung pc', 'si danne sinira ung pc\r\n', 'Closed', 'namo ayus na', '2025-09-15 08:16:34', '2025-09-17 18:23:19'),
(2, 'JC', 'bahaynijc@gmail.com', 'Student Affairs', 'cheating', 'si danne nag cheat', 'Open', NULL, '2025-09-15 08:17:03', NULL),
(3, 'Dez', 'dezcartesb@gmail.com', 'Other', 'Website ', 'Laki ng concern popup nyo boss', 'Open', NULL, '2025-09-17 12:14:02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` int(11) NOT NULL,
  `building_name` varchar(100) NOT NULL,
  `facility_name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `building_name`, `facility_name`, `description`, `image_path`, `features`, `created_at`, `updated_at`) VALUES
(1, 'Simon', 'Principal\'s Office', 'Main administrative center of the school where key management and executive functions are carried out.', '/CommunityHub/image/principal.jpg', 'Administrative Leadership Hub,Decision-Making Center,Meeting Area', '2025-10-15 16:14:07', '2025-10-15 16:14:07'),
(2, 'Simon', 'Registrar', 'Responsible for maintaining and managing important records of the school.', '/CommunityHub/image/registrar.jpg', 'Records Management,Enrollment and Registration,Support Services', '2025-10-15 16:14:07', '2025-10-15 16:14:07'),
(3, 'Castelo', 'Bistro', 'Spacious, well-lit classrooms equipped with the latest teaching technology and comfortable seating.', '/CommunityHub/photos/bistro.jpg', 'Interactive Boards,Ergonomic Furniture,Climate Control', '2025-10-15 16:14:07', '2025-10-15 16:14:07'),
(4, 'Castelo', 'Science Laboratories', 'Fully equipped labs for Physics, Chemistry, and Biology with modern apparatus for practical learning.', '/CommunityHub/photos/lagrobg.jpg', 'Modern Equipment,Safety Protocols,30 Workstations', '2025-10-15 16:14:07', '2025-10-15 16:14:07'),
(5, 'Castelo', 'Computer Laboratories', 'State-of-the-art computer labs with high-speed internet access and the latest software.', '/CommunityHub/photos/lagrobg4.jpg', '40 Computers,High-speed Internet,Multimedia Tools', '2025-10-15 16:14:07', '2025-10-15 16:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `First_Name` varchar(100) NOT NULL,
  `Middle_Name` varchar(100) NOT NULL,
  `Last_Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Section` varchar(1001) NOT NULL,
  `Adviser` varchar(100) NOT NULL,
  `Strand` varchar(100) NOT NULL,
  `Purpose` varchar(100) NOT NULL,
  `Document` varchar(100) NOT NULL,
  `Certificate` varchar(100) NOT NULL,
  `Status` varchar(100) NOT NULL,
  `Added` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `First_Name`, `Middle_Name`, `Last_Name`, `Email`, `Section`, `Adviser`, `Strand`, `Purpose`, `Document`, `Certificate`, `Status`, `Added`) VALUES
(9, 'Elijah', 'Calicdan', 'Mangentr', 'kozureokami80@gmail.com', 'Rossum', 'Jenny Castillo', 'TVL', 'Enrollment,Collage/University Admission,Transfer,Academic Purpose,Personal Purpose', 'Form 137/sf10', '', 'Accepted', '2026-02-14 12:08:23');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `media_type` enum('image','video') NOT NULL DEFAULT 'image',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `post_id`, `filename`, `media_type`, `created_at`) VALUES
(1, 1, '1742882352_3dea6b598a16b334a53145e78701fa87.png', 'image', '2025-03-25 05:59:12'),
(2, 1, '1742882352_ff096d0e005a8c794b6c1da7c0fd662e.jpg', 'image', '2025-03-25 05:59:12'),
(3, 1, '1742882352_7612936dcc85282c6fa4dd9d4ffe57f1.jpg', 'image', '2025-03-25 05:59:12'),
(29, 4, '1743685040_30c0a496a57bcc2c7c6c481342526729.jpg', 'image', '2025-04-03 12:57:20'),
(30, 4, '1743685040_b356e7aed7ee82589e54a466e0dca157.jpg', 'image', '2025-04-03 12:57:20'),
(31, 4, '1743685040_c8194823937cbafcfcef5b0c21de59bd.jpg', 'image', '2025-04-03 12:57:20'),
(32, 4, '1743685040_e366d105cfd734677897aaccf51e97a3.jpg', 'image', '2025-04-03 12:57:20'),
(33, 4, '1743685040_ffa9b486ad206c638c657b7ed335635c.png', 'image', '2025-04-03 12:57:20'),
(34, 5, '1759831727_a46b6b588543109f13ff64b2bf1104f0.jpg', 'image', '2025-10-07 10:08:47');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `message`, `created_at`, `is_read`) VALUES
(2, 18, 'How send link', '2025-10-16 13:47:44', 0),
(3, 18, 'Niggs', '2025-10-16 13:50:02', 0),
(4, 19, 'Goodmorning', '2025-10-16 13:50:09', 0),
(5, 18, 'Wazzup guys', '2025-10-16 13:50:16', 0),
(6, 19, 'ay Goodnight na pala', '2025-10-16 13:50:18', 0),
(7, 19, 'isa akong N word Enjoyer', '2025-10-16 13:50:35', 0),
(8, 20, 'Ang sarap mo Shin', '2025-10-16 13:51:04', 0),
(9, 22, 'SI danne ay isang N word enjoyer', '2025-10-18 08:16:00', 0),
(10, 1, 'Ambabait nyo gais:))', '2026-02-28 10:48:39', 0);

-- --------------------------------------------------------

--
-- Table structure for table `messages2`
--

CREATE TABLE `messages2` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(11) NOT NULL,
  `Text` varchar(9999) NOT NULL,
  `File` varchar(255) NOT NULL,
  `Time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`id`, `Text`, `File`, `Time`) VALUES
(1, 'Welcome!', '', '2025-03-25 05:59:12'),
(4, '', '', '2025-04-03 12:57:20'),
(5, 'Class Schedule at Lagro High School.', '', '2025-10-07 10:08:47');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(11) NOT NULL,
  `First_Name` varchar(255) NOT NULL,
  `Middle_Name` varchar(255) NOT NULL,
  `Last_Name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `RevealPass` varchar(255) NOT NULL,
  `Age` int(100) NOT NULL,
  `LRN` bigint(20) NOT NULL,
  `Gender` varchar(191) NOT NULL,
  `Contact` varchar(255) NOT NULL,
  `DOB` date NOT NULL,
  `Enrolled` varchar(191) NOT NULL,
  `Enrolling_For` varchar(100) NOT NULL,
  `Grade_Level` varchar(100) NOT NULL,
  `Strand` varchar(100) NOT NULL,
  `profile_pic` varchar(9999) NOT NULL,
  `role` varchar(100) NOT NULL,
  `group_number` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `First_Name`, `Middle_Name`, `Last_Name`, `Email`, `Password`, `RevealPass`, `Age`, `LRN`, `Gender`, `Contact`, `DOB`, `Enrolled`, `Enrolling_For`, `Grade_Level`, `Strand`, `profile_pic`, `role`, `group_number`) VALUES
(1, 'Dezcartes', 'Ferrer', 'Bermudez', 'dezcartesb@gmail.com', '$2y$10$G3U.l3VrbHqDYukXCeWQC.hDqxKvSHv/DrAvRNxEX0Kugm55h1uyC', 'admins', 21, 136536130601, 'Male', '09498597674', '2004-08-08', 'Enrolled', 'Senior Highschool', 'Grade 12', 'TVL', '1000014453.jpg', 'admin', 5),
(3, 'Arianney Mae', 'Facunla', 'Facunla', 'arianneymae05@gmail.com', '$2y$10$Zf/iGnfZ9BCttGMxzdnOCO6arpzL2KP0M.lJp9cMkH05xlYn42TTe', '12345678', 18, 436566835637, 'Female', '9123456789', '2007-08-05', 'Enrolled', 'Senior Highschool', 'Grade 12', 'TVL', 'd50f6572-9bb7-4b26-adab-423cb35061b8.jpg', '', 0),
(16, 'Johan Alexis', 'De Guzman', 'Hipol', 'johanalexishipol@gmail.com', '$2y$10$EG.fpZ6dIEo/C8SPWNqefOGg0d2oT3pG.urTjgxSakpvze.NoE5rK', 'Johanpogi13', 18, 136534120672, 'Male', '09610630870', '2007-03-13', 'Enrolled', 'Senior Highschool', 'Grade 12', 'TVL', 'DSC_0214.JPG', '', 0),
(17, 'Elijah', 'Calicdan', 'Mangente', 'kozureokami80@gmail.com', '$2y$10$FHOWyy.ddqE5XenxVyc5Detwj4Uav/HPafDEN2lJpU500A28a9ete', 'Elijah2007', 18, 136532140109, 'Male', '9393421208', '2007-05-28', 'Enrolled', 'Senior Highschool', 'Grade 12', 'TVL', '1000039814.jpg', '', 0),
(18, 'Adrian Kelly', '', 'Tuason', 'tuasonadrian19@gmail.com', '$2y$10$Wr/C8PGLZ/btI65VJDkNLOJGHQdWeR2Q3k35fZwgNmLaf7wFsRWk6', '19yuankels_', 16, 136532130264, 'Male', '9292753869', '2008-10-19', 'Enrolled', 'Senior Highschool', 'Grade 12', 'TVL', '1000012365.jpg', '', 0),
(19, 'Shin', '', 'Junsay', 'condensedcream1@gmail.com', '$2y$10$I3XgFUdHoI/7rIlUio90G.CJfPp/RTxMcSJGpIgJMznHKVkej7mEO', '#SCBM13245768#', 17, 136534140634, 'Male', '9945501590', '2008-08-24', 'Enrolled', 'Senior Highschool', 'Grade 12', 'TVL', '1000013195.jpg', '', 0),
(20, 'Danne Earll Gabbriel ', 'Adtoon ', 'Baluya', 'dannebaluya0@gmail.com', '$2y$10$XBx2mkLvCNRLiPrXWJNduO1dBbLa2ZtLyW5IOI87S0c74ASNNUssq', 'Danne150515', 17, 136534140459, 'Male', '9915167558', '2008-09-01', 'Enrolled', 'Senior Highschool', 'Grade 12', 'TVL', '1000011690.jpg', '', 0),
(22, 'Carl Jacob', 'Sacariz', 'Abangan', 'abangan.494008150125@depedqc.ph', '$2y$10$QUXScRN/0ih/fFhYYTyTbu6gnUoCoK5ogZwYr2JC1sWWCvskm9pyG', 'carl01123!!!', 17, 494008150125, 'Male', '9535346455', '2007-12-11', 'Enrolled', 'Senior Highschool', 'Grade 12', 'TVL', 'Lagro_High_School_logo.png', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `registrar`
--

CREATE TABLE `registrar` (
  `id` int(11) NOT NULL,
  `First_Name` varchar(100) NOT NULL,
  `Middle_Name` varchar(100) NOT NULL,
  `Last_Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Purpose` varchar(100) NOT NULL,
  `Strand` varchar(100) NOT NULL,
  `Section` varchar(100) NOT NULL,
  `Adviser` varchar(100) NOT NULL,
  `Document` varchar(100) NOT NULL,
  `Certificate` varchar(100) NOT NULL,
  `Request_Letter` varchar(100) NOT NULL,
  `Guardian_id` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `research_papers`
--

CREATE TABLE `research_papers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `link` varchar(500) NOT NULL,
  `section` varchar(100) DEFAULT NULL,
  `strand` enum('STEM','HUMMS','ABM','TVL') NOT NULL,
  `year_uploaded` int(11) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `research_papers`
--

INSERT INTO `research_papers` (`id`, `title`, `link`, `section`, `strand`, `year_uploaded`, `date_added`, `created_at`, `updated_at`) VALUES
(1, 'School Website Development', 'https://docs.google.com/document/d/150o_mcdQMJ1MhNJK1P6gTiL4UwKZy_KW6D7_gnjDHVw/edit?usp=sharing', 'Group 5 || ROSSUM', 'TVL', 2025, '2025-10-15 16:14:18', '2025-10-15 16:14:18', '2025-10-15 16:45:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ai_chat_logs`
--
ALTER TABLE `ai_chat_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `concerns`
--
ALTER TABLE `concerns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrar`
--
ALTER TABLE `registrar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `research_papers`
--
ALTER TABLE `research_papers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ai_chat_logs`
--
ALTER TABLE `ai_chat_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `concerns`
--
ALTER TABLE `concerns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `registrar`
--
ALTER TABLE `registrar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `research_papers`
--
ALTER TABLE `research_papers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `register` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
