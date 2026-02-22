-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 22, 2026 at 07:56 AM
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
-- Database: `binje_wheels_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `log_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `showroom_location` varchar(50) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `vehicle_id`, `booking_date`, `showroom_location`, `status`, `created_at`) VALUES
(1, 3, 1, '2026-02-10', 'Mumbai', 'Approved', '2026-01-31 06:02:09'),
(2, 3, 3, '2026-01-23', 'Pune', 'Approved', '2026-01-31 06:02:55'),
(3, 3, 4, '2026-01-31', 'Mumbai', 'Approved', '2026-01-31 08:30:35'),
(53, 17, 1, '2025-08-12', 'Mumbai', 'Approved', '2025-08-11 18:30:00'),
(54, 18, 2, '2025-08-18', 'Pune', 'Approved', '2025-08-17 18:30:00'),
(55, 19, 3, '2025-09-05', 'Nagpur', 'Approved', '2025-09-04 18:30:00'),
(56, 20, 4, '2025-09-10', 'Mumbai', 'Approved', '2025-09-09 18:30:00'),
(57, 21, 5, '2025-09-18', 'Pune', 'Rejected', '2025-09-17 18:30:00'),
(58, 22, 6, '2025-10-02', 'Mumbai', 'Approved', '2025-10-01 18:30:00'),
(59, 23, 7, '2025-10-08', 'Pune', 'Approved', '2025-10-07 18:30:00'),
(60, 24, 8, '2025-10-15', 'Ahmedabad', 'Rejected', '2025-10-14 18:30:00'),
(61, 25, 9, '2025-10-22', 'Indore', 'Approved', '2025-10-21 18:30:00'),
(62, 26, 10, '2025-11-03', 'Delhi', 'Approved', '2025-11-02 18:30:00'),
(63, 27, 11, '2025-11-09', 'Pune', 'Approved', '2025-11-08 18:30:00'),
(64, 17, 12, '2025-11-17', 'Mumbai', 'Rejected', '2025-11-16 18:30:00'),
(65, 18, 13, '2025-11-25', 'Nashik', 'Rejected', '2025-11-24 18:30:00'),
(66, 19, 14, '2025-12-05', 'Mumbai', 'Approved', '2025-12-04 18:30:00'),
(67, 20, 15, '2025-12-12', 'Pune', 'Approved', '2025-12-11 18:30:00'),
(68, 21, 16, '2025-12-18', 'Nagpur', 'Approved', '2025-12-17 18:30:00'),
(69, 22, 1, '2025-12-26', 'Mumbai', 'Rejected', '2025-12-25 18:30:00'),
(70, 23, 2, '2026-01-05', 'Mumbai', 'Approved', '2026-01-04 18:30:00'),
(71, 24, 3, '2026-01-11', 'Pune', 'Approved', '2026-01-10 18:30:00'),
(72, 25, 4, '2026-01-20', 'Mumbai', 'Approved', '2026-01-19 18:30:00'),
(73, 26, 5, '2026-01-28', 'Mumbai', 'Approved', '2026-01-27 18:30:00'),
(74, 27, 6, '2026-02-01', 'Pune', 'Approved', '2026-01-31 18:30:00'),
(75, 17, 7, '2026-02-05', 'Mumbai', 'Rejected', '2026-02-04 18:30:00'),
(76, 18, 8, '2026-02-10', 'Nagpur', 'Approved', '2026-02-09 18:30:00'),
(77, 3, 6, '2026-02-24', 'Mumbai', 'Approved', '2026-02-02 05:14:24'),
(78, 28, 1, '2026-02-26', 'Mumbai', 'Approved', '2026-02-02 05:22:25'),
(79, 29, 12, '2026-02-28', 'Mumbai', 'Approved', '2026-02-08 06:24:16'),
(80, 29, 14, '2026-02-10', 'Mumbai', 'Approved', '2026-02-08 07:00:07'),
(81, 29, 16, '2026-02-12', 'Mumbai', 'Approved', '2026-02-08 07:03:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `role` enum('admin','customer') NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `phone`, `city`, `role`, `status`, `created_at`) VALUES
(1, 'Admin', 'admin@binjewheels.com', 'admin123', NULL, NULL, 'admin', 'active', '2026-01-30 16:59:11'),
(2, 'Admin', 'admin@binje.com', 'admin123', NULL, NULL, 'admin', 'active', '2026-01-31 04:47:06'),
(3, 'Test Customer', 'customer@binje.com', '12345', NULL, NULL, 'customer', 'active', '2026-01-31 04:48:16'),
(16, 'Admin User', 'admin@binjenew.com', 'admin123', '9999999999', 'Mumbai', 'admin', 'active', '2025-07-31 18:30:00'),
(17, 'Rahul Patil', 'rahul@gmail.com', '1234', '9876543210', 'Mumbai', 'customer', 'active', '2025-09-04 18:30:00'),
(18, 'Ankit Sharma', 'ankit@gmail.com', '1234', '9876501234', 'Pune', 'customer', 'active', '2025-09-17 18:30:00'),
(19, 'Neha Joshi', 'neha@gmail.com', '1234', '9898989898', 'Nagpur', 'customer', 'active', '2025-10-01 18:30:00'),
(20, 'Amit Verma', 'amit@gmail.com', '1234', '9765432109', 'Nashik', 'customer', 'active', '2025-10-19 18:30:00'),
(21, 'Sneha Kulkarni', 'sneha@gmail.com', '1234', '9123456789', 'Pune', 'customer', 'active', '2025-11-04 18:30:00'),
(22, 'Rohit Deshmukh', 'rohit@gmail.com', '1234', '9012345678', 'Mumbai', 'customer', 'active', '2025-11-17 18:30:00'),
(23, 'Pooja Mehta', 'pooja@gmail.com', '1234', '9090909090', 'Mumbai', 'customer', 'active', '2025-11-30 18:30:00'),
(24, 'Kunal Shah', 'kunal@gmail.com', '1234', '9345678901', 'Ahmedabad', 'customer', 'active', '2025-12-09 18:30:00'),
(25, 'Saurabh Jain', 'saurabh@gmail.com', '1234', '9456123789', 'Indore', 'customer', 'active', '2026-01-04 18:30:00'),
(26, 'Isha Kapoor', 'isha@gmail.com', '1234', '9988776655', 'Delhi', 'customer', 'active', '2026-01-14 18:30:00'),
(27, 'Vikas Yadav', 'vikas@gmail.com', '1234', '9877123456', 'Pune', 'customer', 'active', '2026-01-31 18:30:00'),
(28, 'abcd', 'abcd@gmail.com', 'abcd123', '66666677777', 'Khopoli', 'customer', 'active', '2026-02-02 05:21:51'),
(29, 'JEBIN JOY', 'jebin@gmail.com', 'jebin123', '8208675442', 'Khopoli', 'customer', 'active', '2026-02-08 06:23:10'),
(30, 'abcde', 'abcde@gmail.com', '123', '88888888888', 'Abs', 'customer', 'active', '2026-02-17 05:01:59');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `vehicle_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `type` enum('Scooter','Motorcycle','Electric') NOT NULL,
  `engine_cc` varchar(20) DEFAULT NULL,
  `mileage` varchar(30) DEFAULT NULL,
  `transmission` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('Available','Out of Stock') DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`vehicle_id`, `name`, `description`, `brand`, `type`, `engine_cc`, `mileage`, `transmission`, `price`, `quantity`, `image`, `status`, `created_at`) VALUES
(1, 'Honda Shine', 'Honda Shine is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'Honda', 'Motorcycle', '125cc', '65 km/l', 'Manual', 79000.00, 8, 'bike1.jpg', 'Available', '2026-01-30 17:10:10'),
(2, 'TVS Jupiter', 'TVS Jupiter is a reliable Scooter vehicle offering excellent performance and comfort.', 'TVS', 'Scooter', '110cc', '62 km/l', 'Automatic', 76500.00, 12, 'bike2.jpg', 'Available', '2026-01-30 17:10:10'),
(3, 'Ather 450X', 'Ather 450X is a reliable Electric vehicle offering excellent performance and comfort.', 'Ather', 'Electric', 'Electric', '146 km Range', 'Automatic', 134000.00, 7, 'bike3.jpg', 'Available', '2026-01-30 17:10:10'),
(4, 'RE Classic 350', 'RE Classic 350 is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'Royal Enfield', 'Motorcycle', '350cc', '35 km/l', 'Manual', 193000.00, 5, 'bike4.jpg', 'Available', '2026-01-30 17:10:10'),
(5, 'Honda Activa 6G', 'Honda Activa 6G is a reliable Scooter vehicle offering excellent performance and comfort.', 'Honda', 'Scooter', '110cc', '60 km/l', 'Automatic', 74000.00, 15, 'bike5.jpg', 'Available', '2026-01-30 17:10:10'),
(6, 'TVS Apache RTR 160', 'TVS Apache RTR 160 is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'TVS', 'Motorcycle', '160cc', '45 km/l', 'Manual', 118000.00, 6, 'bike6.jpg', 'Available', '2026-01-30 17:10:10'),
(7, 'Bajaj Pulsar 150', 'Bajaj Pulsar 150 is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'Bajaj', 'Motorcycle', '150cc', '50 km/l', 'Manual', 110000.00, 9, 'bike7.jpg', 'Available', '2026-01-30 17:10:10'),
(8, 'Yamaha FZ-S', 'Yamaha FZ-S is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'Yamaha', 'Motorcycle', '149cc', '48 km/l', 'Manual', 122000.00, 6, 'bike8.jpg', 'Available', '2026-01-30 17:10:10'),
(9, 'Hero Splendor Plus', 'Hero Splendor Plus is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'Hero', 'Motorcycle', '97cc', '70 km/l', 'Manual', 72000.00, 20, 'bike9.jpg', 'Available', '2026-01-30 17:10:10'),
(10, 'Suzuki Access 125', 'Suzuki Access 125 is a reliable Scooter vehicle offering excellent performance and comfort.', 'Suzuki', 'Scooter', '125cc', '64 km/l', 'Automatic', 82000.00, 11, 'bike10.jpg', 'Available', '2026-01-30 17:10:10'),
(11, 'Ola S1 Pro', 'Ola S1 Pro is a reliable Electric vehicle offering excellent performance and comfort.', 'Ola', 'Electric', 'Electric', '170 km Range', 'Automatic', 140000.00, 5, 'bike11.jpg', 'Available', '2026-01-30 17:10:10'),
(12, 'RE Hunter 350', 'RE Hunter 350 is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'Royal Enfield', 'Motorcycle', '350cc', '36 km/l', 'Manual', 175000.00, 5, 'bike12.jpg', 'Available', '2026-01-30 17:10:10'),
(13, 'KTM Duke 200', 'KTM Duke 200 is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'KTM', 'Motorcycle', '199cc', '35 km/l', 'Manual', 196000.00, 4, 'bike13.jpg', 'Available', '2026-01-30 17:10:10'),
(14, 'Bajaj Dominar 400', 'Bajaj Dominar 400 is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'Bajaj', 'Motorcycle', '373cc', '28 km/l', 'Manual', 230000.00, 2, 'bike14.jpg', 'Available', '2026-01-30 17:10:10'),
(15, 'Yamaha MT-15', 'Yamaha MT-15 is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'Yamaha', 'Motorcycle', '155cc', '47 km/l', 'Manual', 168000.00, 5, 'bike15.jpg', 'Available', '2026-01-30 17:10:10'),
(16, 'Hero Xpulse 200', 'Hero Xpulse 200 is a reliable Motorcycle vehicle offering excellent performance and comfort.', 'Hero', 'Motorcycle', '199cc', '40 km/l', 'Manual', 145000.00, 6, 'bike16.jpg', 'Available', '2026-01-30 17:10:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `fk_booking_user` (`user_id`),
  ADD KEY `fk_booking_vehicle` (`vehicle_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`vehicle_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_booking_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`vehicle_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
