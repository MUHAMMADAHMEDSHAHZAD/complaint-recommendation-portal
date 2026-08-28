-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql100.infinityfree.com
-- Generation Time: Aug 28, 2026 at 06:55 AM
-- Server version: 11.4.12-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_41590193_fila`
--

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `ticket_no` varchar(50) NOT NULL,
  `student_email` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `assigned_to` varchar(100) DEFAULT 'Admin',
  `status` varchar(50) DEFAULT 'Pending',
  `admin_reply` text DEFAULT NULL,
  `satisfaction_status` enum('Pending','Satisfied','Unsatisfied') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `ticket_no`, `student_email`, `category`, `subject`, `description`, `assigned_to`, `status`, `admin_reply`, `satisfaction_status`, `created_at`) VALUES
(1, 'MNS-1776755648', 'muhammadahmedshahzad07@gmail.com', 'Hostel', 'wifi issue', 'wifi is not working\r\n', 'Hostel', 'Resolved', 'the wire has been changes and your issue is solved', 'Satisfied', '2026-04-21 07:14:08'),
(2, 'MNS-1778070093', 'habib@gmail.com', 'Academic', 'Exam Schedule Clashution', ' Physics and Chemistry exams on same day. Please reschedule. Solution: Physics exam moved to next ', 'Academic', 'Assigned', NULL, 'Pending', '2026-05-06 12:21:32'),
(3, 'MNS-1778070243', 'awais@gmail.com', 'Academic', 'Marks Not Uploaded', 'I submitted my quiz two weeks ago but the marks have not been uploaded to the portal yet. Can you please check and upload the grades?', 'Academic', 'Assigned', NULL, 'Pending', '2026-05-06 12:24:03'),
(4, 'MNS-1778070367', 'faisal@gmail.com', 'Academic', 'Missing Lecture Notes', 'Chapter 5 lecture notes have not been uploaded on the course portal. This chapter is important for the upcoming exam. Please upload the materials urgently.', 'Academic', 'Assigned', NULL, 'Pending', '2026-05-06 12:26:06'),
(5, 'MNS-1778070502', 'ahmer@gmail.com', 'Academic', 'Portal Upload Error Description', 'I am unable to upload my lab report on the online submission portal. The system displays an error message. Can you please fix this issue?\r\n', 'Academic', 'Assigned', NULL, 'Pending', '2026-05-06 12:28:22'),
(6, 'MNS-1778070622', 'ahad@gmail.com', 'Academic', 'Attendence policy unclear', 'The attendance policy is not clear. How many absences are allowed before penalties? Is sick leave counted separately from regular absences?', 'Academic', 'Resolved', 'your issue has been solved.', 'Pending', '2026-05-06 12:30:21'),
(7, 'MNS-1778070738', 'ahmed@gmail.com', 'Academic', ' Midterm Grade Appea', 'I received 65 marks on the midterm exam. I believe the marking was too strict compared to the question difficulty. I request a grade review.', 'Academic', 'Resolved', 'your issue has been solved.', 'Satisfied', '2026-05-06 12:32:17'),
(8, 'MNS-1778071525', 'admin@mnsuam.edu.pk', 'Academic', 'Midterm grade issue', 'want to review paper', 'Academic', 'Assigned', NULL, 'Pending', '2026-05-06 12:45:24'),
(9, 'MNS-1778071660', 'haris@gmail.com', 'Hostel', 'water supply issue ', 'The water supply in the room is frequently interrupted, causing inconvenience in daily routine.\r\n\r\nH002: Room Cleanliness Not Maintained', 'Hostel', 'Assigned', NULL, 'Pending', '2026-05-06 12:47:40'),
(10, 'MNS-1778071776', 'hamza@gmail.com', 'Hostel', 'Room Cleanliness Not Maintained', 'Rooms are not properly cleaned, leading to hygiene issues for students.', 'Hostel', 'Resolved', 'ok', 'Pending', '2026-05-06 12:49:35'),
(11, 'MNS-1778071879', 'sarim@gmail.com', 'Hostel', 'WiFi Not Working in Hostel', 'nternet connectivity is unstable and often unavailable, affecting studies.\r\n\r\nH004: Mess Food Quality Issue', 'Academic', 'Resolved', 'your issue has been solved.', 'Satisfied', '2026-05-06 12:51:19'),
(12, 'MNS-1778071915', 'sarim@gmail.com', 'Hostel', 'Mess Food Quality Issue', 'The quality of food in the hostel mess is poor and sometimes unhygienic.', 'Hostel', 'Resolved', 'your issue has been solved.', 'Satisfied', '2026-05-06 12:51:54'),
(13, 'MNS-1778072187', 'muzamil@gmail.com', 'Transport', 'Bus Late Arrival Issue', 'bus arrived late ', 'Transport', 'Assigned', NULL, 'Pending', '2026-05-06 12:56:26'),
(14, 'MNS-1778072326', 'jhanzaib@gmail.com', 'Transport', 'Bus Overcrowding Problem', 'Buses are often overcrowded, making travel uncomfortable and unsafe.', 'Transport', 'Assigned', NULL, 'Pending', '2026-05-06 12:58:45'),
(15, 'MNS-1778072380', 'jhanzaib@gmail.com', 'I.T Support', 'LMS Login Issue', 'Students face difficulty logging into the Learning Management System', 'I.T Support', 'Resolved', 'your issue has been solved.', 'Satisfied', '2026-05-06 12:59:39'),
(16, 'MNS-1778072532', 'zain@gmail.com', 'Transport', 'Route Timing Mismatch', 'Bus timing does not properly match student class schedules.', 'Transport', 'Assigned', NULL, 'Pending', '2026-05-06 13:02:12'),
(17, 'MNS-1778072716', 'qazim@gmail.com', 'I.T Support', 'Lab System Crash Issue', 'Computer systems in labs frequently crash during work.\r\n\r\n\r\n', 'I.T Support', 'Resolved', 'your issue has been solved.', 'Satisfied', '2026-05-06 13:05:15'),
(18, 'MNS-1778740521', 'admin@mnsuam.edu.pk', 'Hostel', 'Hostel wifi issue', 'the wifi is not working', 'I.T Support', 'Resolved', 'your issue has been solved.', 'Satisfied', '2026-05-14 06:35:21'),
(19, 'MNS-1781580215', 'muhammadahmedshahzad07@gmail.com', 'I.T Support', 'wifi issue', 'The wifi is not working', 'Admin', 'Pending', NULL, 'Pending', '2026-06-16 03:23:35');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `student_email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `date_submitted` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recommendations`
--

CREATE TABLE `recommendations` (
  `id` int(11) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `tip_text` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `recommendations`
--

INSERT INTO `recommendations` (`id`, `category`, `tip_text`) VALUES
(1, 'Academic', 'Tip: For degree verification, please bring your original CNIC to the controller office.'),
(2, 'Hostel', 'Tip: Water issues are typically resolved by 10:00 AM daily.'),
(3, 'Transport', 'Tip: The bus route schedule is updated every Monday on the main notice board.'),
(4, 'I.T Support', 'Tip: If Wi-Fi is slow, try forgetting the network and reconnecting.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `reg_no` varchar(50) DEFAULT NULL,
  `degree` varchar(100) DEFAULT NULL,
  `semester` varchar(20) DEFAULT NULL,
  `role` enum('admin','student') DEFAULT 'student'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `full_name`, `reg_no`, `degree`, `semester`, `role`) VALUES
(1, 'admin@mnsuam.edu.pk', 'admin123', 'System Admin', NULL, 'Main', NULL, 'admin'),
(2, 'hostel@mnsuam.edu.pk', 'hostel123', 'Hostel Dept', NULL, 'Hostel', NULL, 'admin'),
(3, 'academic@mnsuam.edu.pk', 'acad123', 'Academic Dept', NULL, 'Academic', NULL, 'admin'),
(4, 'transport@mnsuam.edu.pk', 'trans123', 'Transport Dept', NULL, 'Transport', NULL, 'admin'),
(5, 'it@mnsuam.edu.pk', 'it123', 'I.T Support Dept', NULL, 'I.T Support', NULL, 'admin'),
(6, 'muhammadahmedshahzad07@gmail.com', 'Ahmed@2007', 'M.Ahmed Shahzad', '2022-uam-4632', 'Bs Data Science', '8th', 'student'),
(7, 'habib@gmail.com', 'habib', 'Habib ', '2022-uam-4623', 'Bs Data Science', '8th', 'student'),
(8, 'awais@gmail.com', 'awais', 'Awais', '2022-uam-4624', 'Bs Data Science', '8th', 'student'),
(9, 'faisal@gmail.com', 'faisal', 'Faisal', '2022-uam-4635', 'Bs Computer science', '6th', 'student'),
(10, 'ahmer@gmail.com', 'ahmer', 'Ahmer', '2022-uam-4656', 'Bs Computer science', '6th', 'student'),
(11, 'ahad@gmail.com', 'ahad', 'Ahad', '2022-uam-4633', 'Bs Computer science', '5th', 'student'),
(12, 'ahmed@gmail.com', 'ahmed', 'Ahmed', '2022-uam-4634', 'Bs IT', '3rd', 'student'),
(13, 'haris@gmail.com', 'haris', 'Haris', '2022-uam-4635', 'Bs IT', '4th', 'student'),
(14, 'hamza@gmail.com', 'hamza', 'Hamza', '2022-uam-4638', 'Bs Agriculture', '6th', 'student'),
(15, 'sarim@gmail.com', 'sarim', 'Sarim', '2022-uam-4639', 'Bs Agriculture', '2nd', 'student'),
(16, 'muzamil@gmail.com', 'muzamil', 'Muzamil', '2022-uam-4657', 'Bs Agriculture', '3rd', 'student'),
(17, 'jhanzaib@gmail.com', 'jhanzaib', 'Jhanzaib', '2022-uam-4653', 'Bs Computer science', '8th', 'student'),
(18, 'zain@gmail.com', 'zain', 'Zain', '2022-uam-4631', 'Bs IT', '6th', 'student'),
(19, 'qazim@gmail.com', 'qazim', 'Qazim', '2022-uam-4662', 'Bs IT', '6th', 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_no` (`ticket_no`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recommendations`
--
ALTER TABLE `recommendations`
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
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recommendations`
--
ALTER TABLE `recommendations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
