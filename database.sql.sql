-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 05, 2026 at 01:56 PM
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
-- Database: `student_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `course` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `fullname`, `email`, `phone`, `course`, `password`, `created_at`, `photo`) VALUES
(4, 'shahid khan', 'shahidkhanbenz03@gmail.com', '7411030938', 'BCA', '$2y$10$YshpuwDIvQwvzNb1cIiRd.QmUQkB99/XnHjohfD2EOlO9OH8q5cha', '2026-07-03 10:34:41', 'IMG_7385.JPG'),
(5, 'shalu', 'shalu@123', '3456787612', 'BBA', '$2y$10$5vyDoEhII9pnDU3mH4.hmuim9OhgjFPQb8Art0fuCA3z3c3Mu4h/S', '2026-07-04 07:43:14', 'IMG_7392.JPG'),
(6, 'shravani', 'shivani@123', '3456787613', 'B.Com', '$2y$10$zA6FogtEXHW/nKsmg8BCme60mWkUPpGPi/2WMlumgweZ2jayehu5i', '2026-07-04 07:44:01', 'IMG_7429.JPG'),
(7, 'ravi', 'ravi@123', '3456787623', 'B.Sc', '$2y$10$9OeQ57xu1r5inpJPtHMw4uJq4zqAdYDcWd5bHTMFrzUnqZI/I/6ea', '2026-07-04 07:44:54', ''),
(8, 'vineet', 'vin@1234', '7411030912', 'MCA', '$2y$10$q5/wXtR1wwCQ3.fkNMIi2.xY1sNzjgih1b2M1IY5HT8HDL86dkfyi', '2026-07-04 07:45:30', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
