-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 21, 2025 at 08:16 AM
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
-- Database: `gujarat_bus_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'govind', '123');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `from_district` varchar(100) NOT NULL,
  `to_district` varchar(100) NOT NULL,
  `travel_date` date NOT NULL,
  `kilometers` int(11) NOT NULL,
  `seats_booked` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `booking_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `bus_id`, `from_district`, `to_district`, `travel_date`, `kilometers`, `seats_booked`, `total_price`, `payment_method`, `booking_time`) VALUES
(53, 24, 12, 'Ahmedabad', 'Bhavnagar', '2025-09-10', 177, 3, 2100.00, 'cash', '2025-09-10 10:39:36');

-- --------------------------------------------------------

--
-- Table structure for table `bus_data`
--

CREATE TABLE `bus_data` (
  `id` int(11) NOT NULL,
  `bus_name` varchar(100) DEFAULT NULL,
  `from_district` varchar(50) DEFAULT NULL,
  `to_district` varchar(50) DEFAULT NULL,
  `departure_time` time DEFAULT NULL,
  `arrival_time` time DEFAULT NULL,
  `bus_type` varchar(20) DEFAULT NULL,
  `kilometers` int(11) NOT NULL,
  `price` decimal(6,2) DEFAULT NULL,
  `seats_available` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bus_data`
--

INSERT INTO `bus_data` (`id`, `bus_name`, `from_district`, `to_district`, `departure_time`, `arrival_time`, `bus_type`, `kilometers`, `price`, `seats_available`) VALUES
(1, 'Himmat Travels', 'Ahmedabad', 'Amreli', '07:05:00', '01:30:00', 'Sleeper Bus', 250, 500.00, 47),
(2, 'Haridarshan Travels', 'Ahmedabad', 'Amreli', '10:00:00', '06:30:00', 'Luxury Bus', 250, 500.00, 34),
(3, 'Ramdev Travels', 'Ahmedabad', 'Amreli', '11:55:00', '05:00:00', 'AC Bus', 250, 449.00, 27),
(4, 'Shree ganesh Travles', 'Ahmedabad', 'Anand', '05:45:00', '07:30:00', 'AC Bus', 73, 300.00, 34),
(5, 'Haridarshan Travels', 'Ahmedabad', 'Anand', '10:00:00', '06:30:00', 'Sleeper Bus', 73, 350.00, 41),
(6, 'Ramdev Travels', 'Ahmedabad', 'Anand', '11:55:00', '05:00:00', 'Luxury Bus', 73, 400.00, 28),
(7, 'Shree ganesh Travles', 'Ahmedabad', 'Bharuch', '03:45:00', '06:30:00', 'Luxury Bus', 189, 475.00, 25),
(8, 'somnath Travels', 'Ahmedabad', 'Bharuch', '02:00:00', '06:40:00', 'Sleeper Bus', 189, 400.00, 48),
(9, 'Babaraj Travels', 'Ahmedabad', 'Bharuch', '06:55:00', '10:30:00', 'AC Bus', 189, 350.00, 39),
(10, 'Shiv shakti Travels', 'Ahmedabad', 'Bhavnagar', '09:30:00', '02:05:00', 'Sleeper Bus', 177, 650.00, 35),
(11, 'Himmat Travels', 'Ahmedabad', 'Bhavnagar', '10:00:00', '06:30:00', 'Luxury Bus', 177, 600.00, 44),
(12, 'Asha Himmat Travels', 'Ahmedabad', 'Bhavnagar', '11:55:00', '05:00:00', 'Volvo Bus', 177, 700.00, 22),
(13, 'Sony Travels', 'Ahmedabad', 'Botad', '10:50:00', '03:30:00', 'Volvo Bus', 151, 550.00, 47),
(14, 'Savarkundala Travels', 'Ahmedabad', 'Botad', '01:20:00', '05:30:00', 'AC Bus', 151, 470.00, 34),
(15, 'Maruti Travels', 'Ahmedabad', 'Botad', '11:55:00', '04:10:00', 'Ordinary Bus', 151, 590.00, 28),
(16, 'Gatrad Travels', 'Ahmedabad', 'Chhota Udaipur', '08:50:00', '01:15:00', 'Sleeper Bus', 227, 188.00, 31),
(17, 'Gujarat ST', 'Ahmedabad', 'Chhota Udaipur', '01:00:00', '06:05:00', 'Luxury Bus', 227, 200.00, 48),
(18, 'Mira Travels', 'Ahmedabad', 'Chhota Udaipur', '08:35:00', '01:35:00', 'AC Bus', 227, 150.00, 24),
(19, 'M.R. Travels', 'Ahmedabad', 'Dahod', '10:00:00', '01:50:00', 'Volvo Bus', 204, 1150.00, 26),
(20, 'Haridarshan Travels', 'Ahmedabad', 'Dahod', '11:00:00', '07:30:00', 'Luxury Bus', 204, 950.00, 42),
(21, 'Ramdev Travels', 'Ahmedabad', 'Dahod', '07:55:00', '00:00:00', 'Ordinary Bus', 204, 1020.00, 38),
(22, 'Prasanna Travels', 'Ahmedabad', 'Dang', '06:15:00', '10:45:00', 'Ordinary Bus', 367, 900.00, 28),
(23, 'Flixbus Travels', 'Ahmedabad', 'Dang', '05:30:00', '10:50:00', 'Luxury Bus', 367, 850.00, 45),
(24, 'Intracity Smart Travels', 'Ahmedabad', 'Dang', '07:55:00', '11:00:00', 'Volvo Bus', 367, 100.00, 18),
(25, 'Gujarat Travels', 'Ahmedabad', 'Devbhoomi Dwarka', '10:15:00', '06:50:00', 'Sleeper Bus', 397, 500.00, 36),
(26, 'Pavan Travels', 'Ahmedabad', 'Devbhoomi Dwarka', '09:00:00', '07:30:00', 'Luxury Bus', 397, 500.00, 47),
(27, 'Eagle Travels', 'Ahmedabad', 'Devbhoomi Dwarka', '08:00:00', '05:30:00', 'AC Bus', 397, 449.00, 47),
(28, 'MTA Travels', 'Ahmedabad', 'Gandhinagar', '06:00:00', '06:35:00', 'Sleeper Bus', 27, 500.00, 29),
(29, 'Haridarshan Travels', 'Ahmedabad', 'Gandhinagar', '05:00:00', '06:00:00', 'Luxury Bus', 27, 500.00, 32),
(30, 'Mahadev Travels', 'Ahmedabad', 'Gandhinagar', '10:15:00', '10:50:00', 'Volvo Bus', 27, 449.00, 22),
(31, 'Shree Travels', 'Ahmedabad', 'Gir Somnath', '11:00:00', '09:25:00', 'Sleeper Bus', 404, 500.00, 36),
(32, 'Haridarshan Travels', 'Ahmedabad', 'Gir Somnath', '11:00:00', '09:30:00', 'Volvo Bus', 404, 500.00, 34),
(33, 'Radhika Travels', 'Ahmedabad', 'Gir Somnath', '12:00:00', '10:00:00', 'AC Bus', 404, 449.00, 28),
(34, 'Himmat Travels', 'Ahmedabad', 'Jamnagar', '08:00:00', '02:30:00', 'Ordinary Bus', 305, 500.00, 45),
(35, 'Tulsi Travels', 'Ahmedabad', 'Jamnagar', '11:30:00', '04:30:00', 'Luxury Bus', 305, 500.00, 34),
(36, 'Galaxy Travels', 'Ahmedabad', 'Jamnagar', '10:55:00', '06:00:00', 'AC Bus', 305, 449.00, 25),
(37, 'Rajvadi Travels', 'Ahmedabad', 'Junagadh', '09:45:00', '06:20:00', 'Volvo Bus', 321, 500.00, 35),
(38, 'Mahasagar Travels', 'Ahmedabad', 'Junagadh', '08:00:00', '03:30:00', 'Luxury Bus', 321, 500.00, 44),
(39, 'Tulsi Travels', 'Ahmedabad', 'Junagadh', '11:55:00', '07:45:00', 'AC Bus', 321, 449.00, 22),
(40, 'Shree Ganesh Travels', 'Ahmedabad', 'Kheda', '05:30:00', '06:00:00', 'Ordinary Bus', 37, 500.00, 23),
(41, 'Haridarshan Travels', 'Ahmedabad', 'Kheda', '06:45:00', '07:40:00', 'Luxury Bus', 37, 500.00, 34),
(42, 'Ramdev Travels', 'Ahmedabad', 'Kheda', '04:45:00', '05:35:00', 'Volvo Bus', 37, 449.00, 46),
(43, 'HK Travels', 'Ahmedabad', 'Kutch', '09:30:00', '11:30:00', 'Sleeper Bus', 250, 500.00, 47),
(44, 'MAA MOGAL Travels', 'Ahmedabad', 'Kutch', '09:00:00', '10:45:00', 'Luxury Bus', 250, 500.00, 41),
(45, 'BK Travels', 'Ahmedabad', 'Kutch', '11:00:00', '02:40:00', 'AC Bus', 250, 449.00, 29),
(46, 'Shrinath Travels', 'Ahmedabad', 'Mehsana', '06:05:00', '07:40:00', 'Sleeper Bus', 77, 500.00, 42),
(47, 'Raj Travels', 'Ahmedabad', 'Mehsana', '06:30:00', '08:30:00', 'Volvo Bus', 77, 500.00, 43),
(48, 'Ashok Travels', 'Ahmedabad', 'Mehsana', '01:35:00', '03:20:00', 'AC Bus', 77, 449.00, 28),
(49, 'Krishna Travels', 'Ahmedabad', 'Morbi', '06:15:00', '11:15:00', 'AC Bus', 196, 500.00, 28),
(50, 'Haridarshan Travels', 'Ahmedabad', 'Morbi', '11:30:00', '04:30:00', 'Luxury Bus', 196, 500.00, 34),
(51, 'Rajvadi Travels', 'Ahmedabad', 'Navsari', '11:00:00', '07:00:00', 'AC Bus', 279, 449.00, 46),
(52, 'Patel Travels', 'Ahmedabad', 'Navsari', '05:35:00', '10:30:00', 'Sleeper Bus', 279, 500.00, 27),
(53, 'Haridarshan Travels', 'Ahmedabad', 'Navsari', '06:30:00', '11:30:00', 'Luxury Bus', 279, 500.00, 39),
(54, 'Shree nath Travels', 'Ahmedabad', 'Panchmahal', '07:30:00', '09:55:00', 'AC Bus', 125, 449.00, 28),
(55, 'Veer Travels', 'Ahmedabad', 'Panchmahal', '08:45:00', '11:30:00', 'Volvo Bus', 125, 500.00, 47),
(56, 'Haridarshan Travels', 'Ahmedabad', 'Panchmahal', '12:50:00', '01:30:00', 'Luxury Bus', 125, 500.00, 34),
(57, 'Mangal Travels', 'Ahmedabad', 'Patan', '03:15:00', '06:25:00', 'AC Bus', 131, 449.00, 28),
(58, 'Banshidhar Travels', 'Ahmedabad', 'Patan', '05:05:00', '09:15:00', 'Sleeper Bus', 131, 500.00, 47),
(59, 'Haridarshan Travels', 'Ahmedabad', 'Patan', '03:30:00', '06:20:00', 'Luxury Bus', 131, 500.00, 34),
(60, 'Ramkrupa Travels', 'Ahmedabad', 'Porbandar', '10:35:00', '05:30:00', 'Ordinary Bus', 394, 449.00, 28),
(61, 'Shudama Travels', 'Ahmedabad', 'Porbandar', '11:05:00', '07:00:00', 'Sleeper Bus', 394, 500.00, 47),
(62, 'Ramdev Travels', 'Ahmedabad', 'Porbandar', '10:00:00', '06:00:00', 'Luxury Bus', 394, 500.00, 34),
(63, 'Puja Travels', 'Ahmedabad', 'Rajkot', '02:00:00', '07:30:00', 'AC Bus', 210, 449.00, 28),
(64, 'Eagle Travels', 'Ahmedabad', 'Rajkot', '09:00:00', '02:30:00', 'Volvo Bus', 210, 500.00, 47),
(65, 'Patel Travels', 'Ahmedabad', 'Rajkot', '05:00:00', '09:30:00', 'Luxury Bus', 210, 500.00, 34),
(66, 'Ramdev Travels', 'Ahmedabad', 'Sabarkantha', '02:00:00', '03:30:00', 'AC Bus', 111, 349.00, 28),
(67, 'Himmat Travels', 'Ahmedabad', 'Sabarkantha', '08:35:00', '09:45:00', 'Ordinary Bus', 111, 400.00, 47),
(68, 'Haridarshan Travels', 'Ahmedabad', 'Sabarkantha', '05:15:00', '06:50:00', 'Luxury Bus', 111, 520.00, 34),
(69, 'Paras Travels', 'Ahmedabad', 'Surat', '10:00:00', '05:15:00', 'Volvo Bus', 530, 449.00, 28),
(70, 'Gujarat Travels', 'Ahmedabad', 'Surat', '07:35:00', '01:30:00', 'Sleeper Bus', 490, 500.00, 47),
(71, 'Meera Travels', 'Ahmedabad', 'Surat', '11:10:00', '04:40:00', 'Luxury Bus', 273, 600.00, 34),
(72, 'Gujarat ST', 'Ahmedabad', 'Surendranagar', '07:00:00', '10:10:00', 'AC Bus', 127, 120.00, 28),
(73, 'Himmat Travels', 'Ahmedabad', 'Surendranagar', '08:15:00', '11:15:00', 'Sleeper Bus', 127, 150.00, 47),
(74, 'Hamsafar Travels', 'Ahmedabad', 'Surendranagar', '10:30:00', '02:00:00', 'Luxury Bus', 127, 110.00, 34),
(75, 'Ramdev Travels', 'Ahmedabad', 'Vadodara', '12:45:00', '04:10:00', 'Ordinary Bus', 110, 449.00, 28),
(76, 'Himmat Travels', 'Ahmedabad', 'Vadodara', '05:05:00', '06:50:00', 'Luxury Bus', 110, 600.00, 47),
(78, 'Haridarshan Travels', 'Ahmedabad', 'Vadodara', '06:00:00', '08:30:00', 'Sleeper Bus', 110, 500.00, 34);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `city` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `phone`, `city`, `message`, `submitted_at`) VALUES
(1, 'Malam Govind', '6351782424', 'Junagadh', 'This Website is Very very good.', '2025-08-01 17:06:54'),
(2, 'Parth Baraiya', '8511331398', 'Amreli', 'I Like This Website.', '2025-08-01 17:22:33'),
(3, 'Kachot vijay', '7383225822', 'Junagadh', 'this is website is very good for my experiance.', '2025-08-01 17:31:20'),
(4, 'ajay mokariya', '8156040155', 'Junagadh', 'this so help full in traveling.', '2025-08-02 04:51:03'),
(5, 'chavdatejpalsinh', '9275317923', 'Junagadh', 'This website is amazing site and i am happy this website corrently help full me and i am tacking about website this website prow goverment sector and legal plateform.', '2025-08-06 06:23:25'),
(6, 'krish jogal', '7383225822', 'Junagadh', 'very good web site it help me a lot.', '2025-08-18 11:17:48'),
(7, 'Raju Ahir', '9328174479', 'Bhavnagar', 'itz amzing bus ride', '2025-09-10 05:02:58');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` varchar(10) NOT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `login_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `email`, `status`, `ip_address`, `user_agent`, `login_time`) VALUES
(1, 'user4@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-07-31 15:19:02'),
(2, 'baraiyaparth@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-07-31 16:47:49'),
(3, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-07-31 17:37:45'),
(4, 'baraiyaparth@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-07-31 17:43:36'),
(5, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-01 07:54:52'),
(6, 'borichauttam@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-01 16:11:06'),
(7, 'malamgovindd1@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-01 16:12:18'),
(8, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-01 16:12:26'),
(9, 'kachotvijay@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-01 17:29:41'),
(10, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-06 03:45:54'),
(11, 'malamgovidd1@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-06 06:04:04'),
(12, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-06 06:04:18'),
(13, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-06 06:17:37'),
(14, 'chavdatejpalsinh@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-06 06:19:11'),
(15, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-06 07:47:39'),
(16, 'malamgovinnd1@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-15 05:54:12'),
(17, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-15 05:54:20'),
(18, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-15 06:02:02'),
(19, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-15 06:03:42'),
(20, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-15 06:05:31'),
(21, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-15 10:42:38'),
(22, 'malamgovindd1@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-17 13:27:09'),
(23, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-08-17 13:27:22'),
(24, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-17 14:34:38'),
(25, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-17 14:37:34'),
(26, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-17 14:41:12'),
(27, 'chavdatejpalsinh@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-17 16:02:55'),
(28, 'chavdatejpalsinh@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-17 16:03:13'),
(29, 'chavdatejpalsinh@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-17 16:03:34'),
(30, 'chavdatejpalsinh@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-17 16:03:51'),
(31, 'kachotvijay@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-18 05:42:42'),
(32, 'vijaykachot6@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-18 11:11:26'),
(33, 'baraiyaparth@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-19 10:13:51'),
(34, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-21 05:16:20'),
(35, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-21 10:23:51'),
(36, 'bhutsiddh1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-25 03:26:09'),
(37, 'ahirraju06450@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-10 05:05:51'),
(38, 'ahirraju06450@gnail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-10 05:07:54'),
(39, 'ahirraju06450@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-10 05:08:05'),
(40, 'ahirraju06450@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-10 05:12:54'),
(41, 'ranvachirag8400@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-10 06:47:05'),
(42, 'ranvachirag81400@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-10 06:47:21'),
(43, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 18:47:23'),
(44, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 18:52:44'),
(45, 'malamgovindd1@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:06:39'),
(46, 'malamgovindd1@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:06:45'),
(47, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:06:56'),
(48, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:07'),
(49, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:29'),
(50, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:30'),
(51, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:30'),
(52, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:31'),
(53, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:31'),
(54, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:31'),
(55, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:31'),
(56, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:31'),
(57, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:31'),
(58, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:32'),
(59, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:32'),
(60, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:32'),
(61, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:32'),
(62, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:49'),
(63, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:07:50'),
(64, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:08:07'),
(65, 'asdkf@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:10:53'),
(66, 'malamgovindd1@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:49:32'),
(67, 'malamgovindd1@gmail.com', 'failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:49:49'),
(68, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-13 19:52:49'),
(69, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:17:50'),
(70, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:17:56'),
(71, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:18:05'),
(72, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:18:06'),
(73, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:18:13'),
(74, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:18:14'),
(75, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:18:14'),
(76, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:19:56'),
(77, 'ajaymokariya@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:20:52'),
(78, 'ajaymokariya@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:21:08'),
(79, 'ajaymokariya@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 06:31:53'),
(80, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 10:05:08'),
(81, 'malamgovindd1@gmail.com', 'success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 06:26:22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `create_ad` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `phone`, `email`, `password`, `create_ad`) VALUES
(1, 'Malam', 'Govind', '6351782424', 'malamgovindd1@gmail.com', 'govind123', '2025-07-11 18:27:15'),
(8, 'ajay', 'mokariya', '8156040155', 'ajaymokariya@gmail.com', 'ajay123', '2025-07-11 18:32:44'),
(9, 'bhut', 'shiddh', '9978181494', 'bhutshiddh@gmai.com', 'bhut123', '2025-07-12 03:16:20'),
(10, 'patel', 'prince', '9978181494', 'patelprince@gmail.com', 'prince123', '2025-07-13 12:58:03'),
(11, 'malam', 'govind1', '7490031398', 'malamgovind1@gmail.com', 'govind123', '2025-07-14 03:22:13'),
(12, 'baraiya', 'parth', '8511331398', 'baraiyaparth@gmail.com', 'parth123', '2025-07-19 05:05:54'),
(13, 'bhut', 'siddh', '6351782424', 'bhutsiddh1@gmail.com', 'bhut123', '2025-07-19 05:39:50'),
(14, 'malam', 'hari', '7284080686', 'malamhari@gmail.com', 'hari123', '2025-07-19 08:05:49'),
(15, 'patel', 'meet', '6351782425', 'patelmeet@gmail.com', 'meet123', '2025-07-21 04:10:00'),
(16, 'user', '1', '6351782425', 'user1@gmail.com', '123', '2025-07-21 04:35:18'),
(17, 'user', '2', '6351782425', 'user2@gmail.com', '123', '2025-07-23 08:42:21'),
(18, 'user', '3', '6351782425', 'user3@gmail.com', '123', '2025-07-31 11:23:02'),
(19, 'user', '4', '6351782425', 'user4@gmail.com', '123', '2025-07-31 11:47:15'),
(20, 'borichata', 'uttam', '8200061570', 'borichauttam@gmail.com', 'uttam123', '2025-08-01 16:10:21'),
(21, 'kachot', 'vijay', '7383225822', 'kachotvijay@gmail.com', 'vijay123', '2025-08-01 17:29:04'),
(22, 'chavda', 'tejpalsinh', '9275317923', 'chavdatejpalsinh@gmail.com', 'tejpalshinh123', '2025-08-06 06:18:51'),
(23, 'krish', 'jogal', '7383225822', 'vijaykachot6@gmail.com', 'krish123', '2025-08-18 11:10:33'),
(24, 'Raju', 'Ahir', '9328174479', 'ahirraju06450@gmail.com', 'raju123', '2025-09-10 05:07:07'),
(25, 'chirag', 'ranva', '7698364782', 'ranvachirag81400@gmail.com', 'chirag123', '2025-09-10 06:46:40'),
(28, 'malaskfj', 'sldkfj', '6351782455', 'foskrn@gmail.com', '123', '2025-09-13 17:53:07'),
(29, 'sddfb', 'zdfh', '6351758274', 'asjdfsfh@gmail.com', '123', '2025-09-13 18:03:47'),
(30, 'asfsadfsf', 'sdlfamsf', '6351782424', 'asdkf@gmail.com', '123', '2025-09-13 18:43:46'),
(31, 'sdgdgs', 'dgdfg', '6351782424', 'wernxusf@gmail.com', '123', '2025-09-13 19:31:19'),
(32, 'govind', '123', '6351782424', 'govind123@gmail.com', 'govind123', '2025-09-14 06:48:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `bus_id` (`bus_id`);

--
-- Indexes for table `bus_data`
--
ALTER TABLE `bus_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `bus_data`
--
ALTER TABLE `bus_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`bus_id`) REFERENCES `bus_data` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
