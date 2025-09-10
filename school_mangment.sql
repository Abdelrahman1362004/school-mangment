-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 10, 2025 at 01:18 PM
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
-- Database: `school_mangment`
--

-- --------------------------------------------------------

--
-- Table structure for table `class_room_info`
--

CREATE TABLE `class_room_info` (
  `id` int(11) NOT NULL,
  `class_room_grade` varchar(250) NOT NULL,
  `number_of_students` int(11) NOT NULL,
  `floor` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_room_info`
--

INSERT INTO `class_room_info` (`id`, `class_room_grade`, `number_of_students`, `floor`, `user_id`) VALUES
(1, 'Grade one', 30, 1, 6),
(2, 'Grade two', 35, 1, 6),
(3, 'Grade five', 40, 4, 6),
(7, '', 0, 0, 0),
(8, '', 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `student_info`
--

CREATE TABLE `student_info` (
  `id` int(11) NOT NULL,
  `first_name` varchar(250) NOT NULL,
  `last_name` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `age` int(250) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_info`
--

INSERT INTO `student_info` (`id`, `first_name`, `last_name`, `email`, `age`, `user_id`) VALUES
(5, 'ggh', 'nba', 'ggh@email.co', 13, 6),
(25, 'sdsr', 'mlde', 'a@gmail.com', 16, 6),
(26, 'abdelrahman', 'hassan', 'sjddh@gmail.comllll', 10, 6),
(27, '3bood', 'ayman', 'sjddh@gmail.comllll', 13, 6),
(44, 'abdelrahman', 'ali', 'nn@gmail.com', 21, 6),
(45, 'kdkdklmnds', 'dsdsd', '23wq2@gmail.mnf', 11, 1);

-- --------------------------------------------------------

--
-- Table structure for table `teacher_info`
--

CREATE TABLE `teacher_info` (
  `id` int(11) NOT NULL,
  `teacher_first_name` varchar(250) NOT NULL,
  `teacher_last_name` varchar(250) NOT NULL,
  `teaching_subject` varchar(250) NOT NULL,
  `age` int(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_info`
--

INSERT INTO `teacher_info` (`id`, `teacher_first_name`, `teacher_last_name`, `teaching_subject`, `age`, `email`, `password`, `user_id`) VALUES
(3, 'Hassan', 'ali', 'Math', 45, 'ha@gmail.com', '223344', 6),
(4, 'Ali', 'Hassan', 'Arabic', 38, 'ah@gmail.com', '123475', 6),
(5, 'Mohamed', 'Ahmed', 'English', 40, 'sjddh@gmail.comllll', '21313', 6),
(6, 'Ahmed', 'solimani', 'science', 43, 'aso@gmail.com', '332145', 6),
(7, 'kahled', 'moussa', 'Histroy', 41, 'dferx@gmail.com', '123355', 6);

-- --------------------------------------------------------

--
-- Table structure for table `user_info`
--

CREATE TABLE `user_info` (
  `id` int(11) NOT NULL,
  `user_name` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_info`
--

INSERT INTO `user_info` (`id`, `user_name`, `email`, `password`, `user_id`) VALUES
(1, 'klmnb', 'sjddh@gmail.comllll', '21313', 0),
(3, 'gfbhre', 'cdet@gmail.com', '12345678', 0),
(5, 'klmnb', 'cdet@gmail.vom77', '21313', 0),
(6, 'abdelrahman ayman', 'a@gmail.com', '12345678', 0),
(7, 'abdelrahman ayman', 'rr@mns', '12345678', 0),
(8, 'abdelrahman ayman', 'cdet@gmail.vom', '12345678', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `class_room_info`
--
ALTER TABLE `class_room_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_info`
--
ALTER TABLE `student_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher_info`
--
ALTER TABLE `teacher_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_info`
--
ALTER TABLE `user_info`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `class_room_info`
--
ALTER TABLE `class_room_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `student_info`
--
ALTER TABLE `student_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `teacher_info`
--
ALTER TABLE `teacher_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_info`
--
ALTER TABLE `user_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
