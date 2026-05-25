-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 25, 2026 at 04:18 AM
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
-- Database: `im_php`
--

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `studentID` varchar(50) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `course` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`studentID`, `lastname`, `firstname`, `middlename`, `course`, `email`, `address`) VALUES
('2024-006443', 'Floriza', 'Ladyle', 'Alforque', 'Bachelor of Science in Information System', 'ladylefloriza@gmail.com', 'Clarin, Misamis Occidental'),
('2024-006637', 'Silatuna', 'Zachary Theodore', 'Ocila', 'Bachelor of Science in Mathematics', 'theodore@gmail.com', 'Pan-ay Diot, Clarin, Misamis Occidental'),
('2024-062206', 'Liray', 'Adonis Grant', 'Intong', 'Bachelor of Science in Information Technology', 'adonis@gmail.com', 'Clarin, Misamis Occidental'),
('2024-094532', 'Bucayon', 'Marianne Gayle', 'Floriza', 'Bachelor of Science in Information Technology', 'marianne@gmail.com', 'Tinaclaan, Clarin, Misamis Occidental'),
('2025-0631512', 'Floriza', 'Izinia', 'Alforque', 'Bachelor of Science in Mathematics', 'izinia@gmail.com', 'Clarin, Misamis Occidental'),
('2026-051222', 'Bucayon', 'Xyvielle Rayne', 'Floriza', 'Bachelor of Science in Biology', 'xyvielle@gmail.com', 'Tinaclaan, Clarin, Misamis Occidental');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`studentID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
