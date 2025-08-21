-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2022 at 01:06 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hospitaldb`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminusers`
--

CREATE TABLE `adminusers` (
  `usersId` int(11) NOT NULL,
  `usersName` varchar(128) NOT NULL,
  `usersEmail` varchar(128) NOT NULL,
  `usersUid` varchar(128) NOT NULL,
  `usersPass` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `adminusers`
--

INSERT INTO `adminusers` (`usersId`, `usersName`, `usersEmail`, `usersUid`, `usersPass`) VALUES
(6, 'brian', 'brian@gmail.com', 'brian', '$2y$10$LRdAd4PEKbj3Wt5iDmgr8e7EzpS5CP0Jug.D74T0vQnaKKBIkQxWi'),
(8, 'minjire', 'minjire@gmail.com', 'minjire', '$2y$10$UMVXavm/W9nVl6l6XHMbQuJPh/7uRIomX/jlVx5DPdtMMqy8HORhW'),
(9, 'rick1', 'rick@gmail.com', 'rick1', '$2y$10$IGbDxq7Hg48vuADks1cBCuziDIVc069vTO9Pv7n9d0aJhHz2XdVNq');

-- --------------------------------------------------------

--
-- Table structure for table `application`
--

CREATE TABLE `application` (
  `id` int(11) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `DOB` date NOT NULL,
  `phoneNo` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(20) NOT NULL,
  `gender` enum('m','f','n') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `medical`
--

CREATE TABLE `medical` (
  `id` int(11) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `DOB` date NOT NULL,
  `phoneNo` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(20) NOT NULL,
  `gender` enum('m','f','n') NOT NULL,
  `cv_files` varchar(250) NOT NULL,
  `apply_condition` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `medical`
--

INSERT INTO `medical` (`id`, `fullName`, `DOB`, `phoneNo`, `email`, `address`, `gender`, `cv_files`, `apply_condition`) VALUES
(32, 'brian', '2022-06-21', '77666', 'rick@gmail.com', 'aaabb22', 'f', '../uploads/6298c001e8d373.79573895.png', 'accept'),
(33, 'rick', '2022-06-16', '77666', 'rick@gmail.com', 'aaabb22', 'm', '../uploads/629f6e752f7ba9.46590514.png', 'accept'),
(34, 'brian Wambugu', '2022-06-10', '77666', 'rick@gmail.com', 'aaabb22', 'm', '../uploads/62a8c8a666ea76.52107397.png', 'accept'),
(35, 'wambugu', '2022-06-29', '77666', 'wambugu@gmail.com', 'afdwff', 'm', '../uploads/62bee4e9e732d5.48043366.pdf', 'accept'),
(36, 'wambugu', '2022-06-29', '77666', 'wambugu@gmail.com', 'afdwff', 'm', '../uploads/62bee52d45ce45.21164116.pdf', 'accept'),
(37, 'Asta', '2022-07-01', '77666', 'asta@gmail.com', 'aaabb22', 'm', '../uploads/62c149cc300dc4.41533002.txt', 'accept');

-- --------------------------------------------------------

--
-- Table structure for table `nurse`
--

CREATE TABLE `nurse` (
  `id` int(11) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `DOB` date NOT NULL,
  `phoneNo` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(20) NOT NULL,
  `gender` enum('m','f','n') NOT NULL,
  `cv_files` varchar(250) NOT NULL,
  `apply_condition` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `radiologic`
--

CREATE TABLE `radiologic` (
  `id` int(11) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `DOB` date NOT NULL,
  `phoneNo` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(20) NOT NULL,
  `gender` enum('m','f','n') NOT NULL,
  `cv_files` varchar(250) NOT NULL,
  `apply_condition` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `radiologic`
--

INSERT INTO `radiologic` (`id`, `fullName`, `DOB`, `phoneNo`, `email`, `address`, `gender`, `cv_files`, `apply_condition`) VALUES
(2, 'brian', '2022-06-17', '77666', 'rick@gmail.com', 'aaabb22', 'm', '../uploads/6298c1cab6b2e5.00894870.png', 'decline');

-- --------------------------------------------------------

--
-- Table structure for table `respiratory`
--

CREATE TABLE `respiratory` (
  `id` int(11) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `DOB` date NOT NULL,
  `phoneNo` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(20) NOT NULL,
  `gender` enum('m','f','n') NOT NULL,
  `cv_files` varchar(250) NOT NULL,
  `apply_condition` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminusers`
--
ALTER TABLE `adminusers`
  ADD PRIMARY KEY (`usersId`);

--
-- Indexes for table `application`
--
ALTER TABLE `application`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medical`
--
ALTER TABLE `medical`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nurse`
--
ALTER TABLE `nurse`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `radiologic`
--
ALTER TABLE `radiologic`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `respiratory`
--
ALTER TABLE `respiratory`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminusers`
--
ALTER TABLE `adminusers`
  MODIFY `usersId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `application`
--
ALTER TABLE `application`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical`
--
ALTER TABLE `medical`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `nurse`
--
ALTER TABLE `nurse`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `radiologic`
--
ALTER TABLE `radiologic`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `respiratory`
--
ALTER TABLE `respiratory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
