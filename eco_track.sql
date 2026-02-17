-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 16, 2026 at 06:05 PM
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
-- Database: `eco_track`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Available',
  `user_id` int(11) DEFAULT NULL,
  `borrowed_by` int(11) DEFAULT NULL,
  `borrower_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `title`, `category`, `owner_name`, `status`, `user_id`, `borrowed_by`, `borrower_id`, `image`) VALUES
(2, 'Camping Tent', 'Outdoor', 'Sneha', '', NULL, NULL, NULL, 'default.jpg'),
(3, 'Air Fryer', 'Kitchen', 'Rahul', 'Available', NULL, NULL, NULL, 'default.jpg'),
(4, 'Electric Drill', 'Tools', 'Suneel', '', NULL, NULL, NULL, 'default.jpg'),
(5, 'Camping Tent', 'Outdoor', 'Sneha', 'Available', NULL, NULL, NULL, 'default.jpg'),
(6, 'Air Fryer', 'Kitchen', 'Rahul', 'Available', NULL, NULL, NULL, 'default.jpg'),
(8, 'Poor Dad and Rich Dad', 'Books', 'SuneelKumar', 'Available', NULL, NULL, NULL, 'default.jpg'),
(9, 'laptop', 'Electronics', 'suneelkumar17264@gmail.com', 'Available', 1, NULL, 3, 'default.jpg'),
(11, 'speaker', 'Electronics', 'suneelkumar_17264', 'Available', 3, NULL, NULL, 'default.jpg'),
(12, 'Flower Pot', 'Garden', 'suneelkumar17264@gmail.com', 'Available', 1, NULL, NULL, 'default.jpg'),
(13, 'speaker', 'Electronics', NULL, 'Available', 3, NULL, NULL, 'uploads/1771259748_WhatsApp Image 2026-02-16 at 10.02.52 PM.jpeg'),
(14, 'speaker', 'Electronics', NULL, 'Available', 1, NULL, NULL, 'uploads/1771260401_istockphoto.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `location`, `contact`) VALUES
(1, 'suneelkumar17264@gmail.com', 'suneelkumar17264@gmail.com', '$2y$10$faTV2UHqJejoQgO3MYAGPevqTyBxOCxfnw30N9RobdBd9N66LmFYC', 'Hyderabad, Telangana, IND', '8464050497'),
(3, 'suneelkumar_17264', 'suneelkumar17263@gmail.com', '$2y$10$5WqyimK2rSIZiM1ZvykySO/lxGAc/ZcobE/0EKNzV9foqdgoEKa/a', 'Porumamilla', '+919347807471');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
