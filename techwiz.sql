-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 21, 2024 at 01:53 PM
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
-- Database: `techwiz`
--

-- --------------------------------------------------------

--
-- Table structure for table `ambulances`
--

CREATE TABLE `ambulances` (
  `ambulanceid` int(11) NOT NULL,
  `vehicle_number` varchar(255) DEFAULT NULL,
  `equipment_level` varchar(255) DEFAULT NULL,
  `current_status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ambulances`
--

INSERT INTO `ambulances` (`ambulanceid`, `vehicle_number`, `equipment_level`, `current_status`) VALUES
(1, 'AB12345', 'Basic', 'Available'),
(2, 'CD67890', 'Advanced', 'On Duty'),
(3, 'EF11223', 'ICU', 'In Maintenance'),
(4, 'GH44556', 'Basic', 'Available'),
(5, 'IJ78901', 'Advanced', 'On Duty');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `firstname` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `phonenumber` varchar(255) DEFAULT NULL,
  `driverid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`firstname`, `lastname`, `phonenumber`, `driverid`) VALUES
('Ahmed', 'Khan', '0301-1234567', 5),
('Ayesha', 'Malik', '0321-2345678', 6),
('Bilal', 'Sheikh', '0333-3456789', 7),
('Fatima', 'Hassan', '0345-4567890', 8),
('Usman', 'Ali', '0312-5678901', 9);

-- --------------------------------------------------------

--
-- Table structure for table `emergency_requests`
--

CREATE TABLE `emergency_requests` (
  `requestid` int(11) NOT NULL,
  `userid` int(11) DEFAULT NULL,
  `request_time` datetime DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `emts`
--

CREATE TABLE `emts` (
  `emtid` int(11) NOT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `certification` varchar(255) DEFAULT NULL,
  `phonenumber` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emts`
--

INSERT INTO `emts` (`emtid`, `firstname`, `lastname`, `certification`, `phonenumber`, `email`) VALUES
(1, 'Ahmed', 'Khan', 'EMT-Basic', '0301-1234567', 'ahmed.khan@example.com'),
(2, 'Ayesha', 'Iqbal', 'EMT-Advanced', '0321-2345678', 'ayesha.iqbal@example.com'),
(3, 'Bilal', 'Hussain', 'Paramedic', '0333-3456789', 'bilal.hussain@example.com'),
(4, 'Fatima', 'Shaikh', 'EMT-Basic', '0345-4567890', 'fatima.shaikh@example.com');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(244) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `subject` varchar(400) DEFAULT NULL,
  `message` varchar(1200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `email`, `subject`, `message`) VALUES
(1, 'umamakhan', 'umama@gmail.com', 'Services', 'your'),
(2, 'Umama', 'umama@gmail.com', 'Services', 'Thankyou for your services'),
(3, 'umamakhan', 'kamiumam@gmail.com', 'Services', 'Thankyou');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userid` int(11) NOT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phonenumber` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userid`, `firstname`, `lastname`, `email`, `phonenumber`, `password`, `date_of_birth`, `address`) VALUES
(1, 'UMAMA', 'Khan', 'umama@gmail.com', '0333928121', '123', '2024-09-17', 'Hyderabad'),
(2, 'imama', 'ali', 'imama@gmail.com', '0329032212', 'imama', '2024-09-24', 'house no : , unit no :  , latifabad ,hyderabad'),
(5, 'Kashaf', 'khan', 'kashaf@gmail.com', '03334578297', '123', '2024-09-18', 'Latifabad'),
(10, 'Umamaaa', 'Khann', 'ka19@gmail.com', '03334578297', '123', '2024-09-25', 'Latifabad');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ambulances`
--
ALTER TABLE `ambulances`
  ADD PRIMARY KEY (`ambulanceid`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`driverid`);

--
-- Indexes for table `emergency_requests`
--
ALTER TABLE `emergency_requests`
  ADD PRIMARY KEY (`requestid`),
  ADD KEY `userid` (`userid`);

--
-- Indexes for table `emts`
--
ALTER TABLE `emts`
  ADD PRIMARY KEY (`emtid`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `driverid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `emergency_requests`
--
ALTER TABLE `emergency_requests`
  ADD CONSTRAINT `emergency_requests_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `users` (`userid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
