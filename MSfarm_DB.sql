-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 03, 2026 at 05:39 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `msfarm`
--

-- --------------------------------------------------------

--
-- Table structure for table `admistrator_details`
--

CREATE TABLE `admistrator_details` (
  `id` tinyint(4) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email_id` varchar(30) NOT NULL,
  `passward` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admistrator_details`
--

INSERT INTO `admistrator_details` (`id`, `name`, `email_id`, `passward`) VALUES
(1, 'hiten', 'hypatel0808@gmail.com', 'hy31082005'),
(2, 'vedant', 'vhpatel1407gmail.com', 'vh14072004');

-- --------------------------------------------------------

--
-- Table structure for table `customer_details`
--

CREATE TABLE `customer_details` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile_no` varchar(15) NOT NULL,
  `address` varchar(255) NOT NULL,
  `adhar_no` varchar(20) NOT NULL,
  `gender` tinyint(1) NOT NULL COMMENT '0=Male, 1=Female, 2=Other',
  `email_id` varchar(100) NOT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `administrator_id` int(11) NOT NULL,
  `Active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_details`
--

INSERT INTO `customer_details` (`id`, `name`, `mobile_no`, `address`, `adhar_no`, `gender`, `email_id`, `reference`, `administrator_id`, `Active`) VALUES
(1, 'Patel Harsh sharadBhai', '083202828', 'Gandhinagar', '12345678998', 0, 'harsh.patel081004@gmail.com', 'Patel hiten', 1, 1),
(2, 'Patel Vedant Harishkumar', '9924189876', '116 GaneshDwar bunglos new ranip', '123456789012', 0, 'vhpatel1407@gmail.com', 'patel harish', 1, 1),
(3, 'Patel Krupa Harishkumar', '7698371221', '116 GaneshDwar bunglos new ranip', '1234356789', 1, 'krupa1102@gmail.com', 'patel harish', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `event_details`
--

CREATE TABLE `event_details` (
  `Event_id` int(11) NOT NULL,
  `cos_id` int(11) NOT NULL,
  `Event` varchar(30) NOT NULL,
  `description` varchar(30) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_details`
--

INSERT INTO `event_details` (`Event_id`, `cos_id`, `Event`, `description`, `date`) VALUES
(8, 2, 'Marriage', 'DINNER', '2025-09-30'),
(9, 2, 'reception', 'lunch', '2025-10-01'),
(10, 3, 'Marriage', 'DINNER', '2025-10-02'),
(11, 1, 'Marriage', 'DINNER', '2025-08-02');

-- --------------------------------------------------------

--
-- Table structure for table `payment_details`
--

CREATE TABLE `payment_details` (
  `Payment_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `cos_id` int(11) NOT NULL,
  `total` double NOT NULL,
  `paid` double NOT NULL,
  `pending` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_details`
--

INSERT INTO `payment_details` (`Payment_id`, `event_id`, `cos_id`, `total`, `paid`, `pending`) VALUES
(25, 10, 3, 250000, 10000, 240000),
(26, 11, 1, 250000, 50000, 200000);

-- --------------------------------------------------------

--
-- Table structure for table `payment_history`
--

CREATE TABLE `payment_history` (
  `id` int(11) NOT NULL,
  `payment_id` int(11) NOT NULL,
  `method` tinyint(4) NOT NULL DEFAULT 1,
  `amount_paid` double NOT NULL,
  `paid_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_history`
--

INSERT INTO `payment_history` (`id`, `payment_id`, `method`, `amount_paid`, `paid_date`) VALUES
(4, 25, 0, 10000, '2025-09-05'),
(5, 26, 0, 10000, '2025-10-03'),
(6, 26, 0, 20000, '2025-10-03'),
(7, 26, 0, 20000, '2025-10-03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admistrator_details`
--
ALTER TABLE `admistrator_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_details`
--
ALTER TABLE `customer_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_mobile` (`mobile_no`),
  ADD UNIQUE KEY `unique_aadhar` (`adhar_no`);

--
-- Indexes for table `event_details`
--
ALTER TABLE `event_details`
  ADD PRIMARY KEY (`Event_id`);

--
-- Indexes for table `payment_details`
--
ALTER TABLE `payment_details`
  ADD PRIMARY KEY (`Payment_id`);

--
-- Indexes for table `payment_history`
--
ALTER TABLE `payment_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_id` (`payment_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admistrator_details`
--
ALTER TABLE `admistrator_details`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customer_details`
--
ALTER TABLE `customer_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `event_details`
--
ALTER TABLE `event_details`
  MODIFY `Event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payment_details`
--
ALTER TABLE `payment_details`
  MODIFY `Payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `payment_history`
--
ALTER TABLE `payment_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payment_history`
--
ALTER TABLE `payment_history`
  ADD CONSTRAINT `fk_payment_history_payment` FOREIGN KEY (`payment_id`) REFERENCES `payment_details` (`Payment_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
