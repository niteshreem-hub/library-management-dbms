-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 15, 2026 at 12:22 PM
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
-- Database: `library_db2`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `isbn` varchar(30) DEFAULT NULL,
  `copies` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `copies`) VALUES
(1, 'Data Structures in C', 'Reema Thareja', '9788131795486', 4),
(2, 'Let Us C', 'Yashavant Kanetkar', '9788183331630', 4),
(3, 'Operating System Concepts', 'Galvin', '9781118063330', 2),
(6, 'Data Structures and Algorithms in Java', 'Robert Lafore', NULL, 5),
(7, 'Operating System Concepts', 'Abraham Silberschatz', NULL, 3),
(8, 'Database System Concepts', 'Henry F. Korth', NULL, 4),
(9, 'Introduction to Algorithms (CLRS)', 'Thomas H. Cormen', NULL, 2),
(10, 'wee', 'Paulo Coelho', NULL, 4),
(11, 'erygb', 'F. Scott Fitzgerald', NULL, 4),
(12, 'ABC', 'Harper Lee', NULL, 12);

-- --------------------------------------------------------

--
-- Table structure for table `issue_records`
--

CREATE TABLE `issue_records` (
  `id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `issue_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Issued'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `issue_records`
--

INSERT INTO `issue_records` (`id`, `book_id`, `member_id`, `issue_date`, `return_date`, `status`) VALUES
(1, 1, 1, '2025-11-25', '2025-11-25', 'Returned'),
(2, 1, 1, '2025-11-25', '2025-11-25', 'Returned'),
(3, 1, 3, '2025-11-26', '2025-11-26', 'Returned'),
(4, 3, 2, '2025-11-26', '2025-11-26', 'Returned'),
(5, 3, 2, '2025-11-26', NULL, 'Issued'),
(6, 1, 1, '2025-11-26', '2025-11-26', 'Returned'),
(7, 1, 4, '2025-11-26', NULL, 'Issued'),
(8, 1, 1, '2025-11-26', '2025-11-26', 'Returned'),
(9, 12, 1, '2025-12-11', '2025-12-11', 'Returned');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `name`, `email`, `phone`) VALUES
(1, 'Rahul Sharma', 'rahul@gmail.com', '9876543210'),
(2, 'Ananya Rao', 'ananya@gmail.com', '9900234455'),
(3, 'Meena P', 'meena123@gmail.com', '9988776655'),
(4, 'Meena P', 'meena123@gmail.com', '9988776655');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `issue_records`
--
ALTER TABLE `issue_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `issue_records`
--
ALTER TABLE `issue_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `issue_records`
--
ALTER TABLE `issue_records`
  ADD CONSTRAINT `issue_records_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  ADD CONSTRAINT `issue_records_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
