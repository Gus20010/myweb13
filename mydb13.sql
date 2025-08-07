-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 04:30 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mydb13`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbmember`
--

CREATE TABLE `tbmember` (
  `id` int(6) UNSIGNED ZEROFILL NOT NULL COMMENT 'รหัสสมาชิก',
  `firstname` varchar(30) NOT NULL COMMENT 'ชื่อสมาชิก',
  `lastmame` varchar(20) NOT NULL COMMENT 'นามสกุล',
  `tel` int(10) NOT NULL COMMENT 'เบอร์โทร',
  `nickname` varchar(30) NOT NULL,
  `sex` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbmember`
--

INSERT INTO `tbmember` (`id`, `firstname`, `lastmame`, `tel`, `nickname`, `sex`) VALUES
(000006, 'firstnameแอิืทมใฝ', 'lastmame', 0, '', ''),
(000007, 'firstname', 'lastmame', 0, '', ''),
(000008, 'firstname', 'lastmame', 0, '', ''),
(000009, 'firstname', 'lastmame', 0, '', ''),
(000010, 'firstname', 'lastmame', 0, '', ''),
(000011, 'firstname', 'lastmame', 0, '', ''),
(000012, '้ีีำรไ้ด้ำ', 'sdfsadfasdfasfasfs', 225222222, '', ''),
(000014, '', '', 0, '', ''),
(000016, 'USER1', '1234', 873656566, 'pam', 'm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbmember`
--
ALTER TABLE `tbmember`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbmember`
--
ALTER TABLE `tbmember`
  MODIFY `id` int(6) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT COMMENT 'รหัสสมาชิก', AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
