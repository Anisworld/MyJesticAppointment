-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 07:23 AM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `myjesticappointment_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appointment_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `date_time` datetime NOT NULL,
  `status` varchar(20) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appointment_id`, `cust_id`, `staff_id`, `date_time`, `status`, `total_price`, `description`, `created_at`) VALUES
(1, 1, 3, '2025-06-13 10:30:00', 'Completed', '109.00', ' booking untuk urutan tradisional ', '2025-06-10 01:15:22'),
(2, 2, 4, '2025-06-15 15:30:00', 'Cancelled', '30.00', 'potong rambut biasa sahaja (dewasa)', '2025-06-11 03:30:45'),
(3, 3, 16, '2025-06-16 11:15:00', 'Completed', '39.00', 'Basic manicure', '2025-06-12 06:22:10'),
(7, 2, 3, '2025-06-25 16:00:00', 'Booked', '55.00', 'nope', '2025-06-18 07:07:10'),
(8, 4, 3, '2025-06-26 11:00:00', 'Cancelled', '39.00', 'buat basic pendicure', '2025-06-18 14:09:30'),
(9, 5, 3, '2025-06-20 08:00:00', 'Completed', '55.00', 'nak yang cantik yang urut ', '2025-06-19 04:45:21'),
(10, 1, 3, '2025-06-23 14:15:00', 'Booked', '145.00', 'urut yang light sahaja', '2025-06-19 12:59:48'),
(11, 2, 3, '2025-06-24 15:15:00', 'Completed', '69.00', 'mani and pedi service ', '2025-06-19 18:13:30'),
(13, 6, 3, '2025-06-26 16:40:00', 'Completed', '65.00', 'urut yang biasa sahaja', '2025-06-26 05:46:08'),
(14, 2, 3, '2025-12-09 13:10:00', 'Booked', '109.00', 'ringan2 je', '2025-12-08 03:10:29'),
(15, 2, 3, '2025-12-10 15:20:00', 'Booked', '99.00', '', '2025-12-08 03:20:51');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_service`
--

CREATE TABLE `appointment_service` (
  `appService_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `variant_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `appointment_service`
--

INSERT INTO `appointment_service` (`appService_id`, `appointment_id`, `type_id`, `variant_id`) VALUES
(1, 1, 1, 1),
(2, 2, 8, 10),
(4, 3, 5, 7),
(5, 7, 4, 6),
(6, 8, 6, 8),
(7, 9, 4, 6),
(8, 10, 2, 4),
(9, 11, 7, 33),
(17, 13, 3, 5),
(18, 14, 1, 1),
(19, 15, 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `cust_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone_num` varchar(15) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `marital_status` enum('Single','Married','Divorced') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`cust_id`, `email`, `password`, `name`, `phone_num`, `birth_date`, `marital_status`, `address`, `registration_date`) VALUES
(1, 'hk75@gmail.com', '$2y$10$eDpUt8mCocf0JLJGgwZ7cuODAZ836dWEkO1P.dfKNSlrt6UlriB3G', 'Halifah Katas', '0199599692', '1975-05-25', NULL, 'PT 1736, Persiaran Merak 2A,\r\nTaman KP Perdana', '2025-06-03 18:50:44'),
(2, 'zu@gmail.com', '$2y$10$X8vob8w87MqBxC38JrYzIua7Qpz7IF5ngI9kRqlZ91Bs6hY78S9li', 'zulaikha', '0199848692', '2003-04-22', NULL, 'Muar, Johor ', '2025-06-04 07:50:25'),
(3, 'mai97@gmail.com', '$2y$10$8BHFIdgyt6pDbXG6Y4rX7e8cLWSjEv9e7uefEUDBJ6FBPs0gqAfEi', 'Maisarah', '0129717941', '1997-11-16', 'Married', 'PT 1736, Persiaran Merak 2A,\nTaman KP Perdana', '2025-06-14 04:58:54'),
(4, 'alyaQ@gmail.com', '$2y$10$cSNk0EN3FTbAsXHImoR0ruHqtvsEzj548PyCdJ7oih2OVkrSmByDO', 'Alya Qistina', '0198236378', '0000-00-00', NULL, '54/8, Lorong Melur, Parit Jelutong , Batu Pahat, Johor', '2025-06-18 14:03:02'),
(5, 'azila@gmail.com', '$2y$10$/gXjVkVZToPXdh189MKpbewRW6pCsbarLiS0zZC3LiWSZio4UWGaO', 'Azila', '01116053144', '2004-08-18', NULL, 'simpang renggam ', '2025-06-19 04:43:48'),
(6, 'nab@gmail.com', '$2y$10$NMGMBRteOx4Ryp.8D9wa1OzzHneeXTOjoOKufp18eFcMCfarC99pO', 'Nabilah', '0199849692', '2025-06-03', NULL, 'PT 1736, Persiaran Merak 2A,\r\nTaman KP Perdana', '2025-06-26 05:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `packagecomponent`
--

CREATE TABLE `packagecomponent` (
  `component_id` int(11) NOT NULL,
  `variant_id` int(11) DEFAULT NULL,
  `package_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `packagecomponent`
--

INSERT INTO `packagecomponent` (`component_id`, `variant_id`, `package_id`) VALUES
(15, 12, 12),
(16, 13, 12),
(17, 9, 12),
(18, 10, 12),
(19, 7, 12),
(20, 6, 12),
(21, 12, 13),
(22, 13, 13),
(23, 9, 13),
(24, 10, 13),
(25, 7, 13),
(26, 6, 13),
(27, 12, 14),
(28, 13, 14);

-- --------------------------------------------------------

--
-- Table structure for table `servicecategory`
--

CREATE TABLE `servicecategory` (
  `category_id` int(11) NOT NULL,
  `sc_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `servicecategory`
--

INSERT INTO `servicecategory` (`category_id`, `sc_name`) VALUES
(1, 'Urutan Badan'),
(2, 'Rawatan Kuku'),
(3, 'Rawatan Rambut');

-- --------------------------------------------------------

--
-- Table structure for table `servicepackage`
--

CREATE TABLE `servicepackage` (
  `package_id` int(11) NOT NULL,
  `sp_name` varchar(100) NOT NULL,
  `total_price` decimal(10,2) DEFAULT NULL CHECK (`total_price` >= 0),
  `total_duration` int(11) DEFAULT NULL CHECK (`total_duration` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `servicepackage`
--

INSERT INTO `servicepackage` (`package_id`, `sp_name`, `total_price`, `total_duration`) VALUES
(12, 'Pakej Gold', '230.00', 150),
(13, 'Pakej Silver', '100.00', 90),
(14, 'Pakej cantik', '59.00', 60);

-- --------------------------------------------------------

--
-- Table structure for table `servicetype`
--

CREATE TABLE `servicetype` (
  `type_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `st_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `servicetype`
--

INSERT INTO `servicetype` (`type_id`, `category_id`, `st_name`, `description`) VALUES
(1, 1, 'Urutan Tradisional', 'Urutan ini untuk menggalakkan kesihatan keseluruhan dan mengurangkan tekanan, ketegangan dan sakit otot'),
(2, 1, 'Urutan Aromaterapi', 'Urutan lembut yang menggunakan minyak pati untuk menggalakkan kelanggaran dan keseimbangan dalam badan dan minda'),
(3, 1, 'Urutan Kepala, Bahu, Belakang', 'Urutan ini menggunakan teknik urutan dengan gerakan yang perlahan di poin-poin urat tertentu di sekitar tengkuk, bahu & belakang badan dan tangan'),
(4, 1, 'Urutan Kaki', 'Urutan dengan cara menekan dan memicit di poin-poin refleks di sekitar kaki, betis & paha'),
(5, 2, 'Basic Manicure', 'Potong Kuku, Bentuk Kuku, Berkilat, Vitamin Kuku, Minyak Kutikula'),
(6, 2, 'Basic Pedicure', 'Potong Kuku, Bentuk Kuku, Berkilat, Vitamin Kuku, Minyak Kutikula'),
(7, 2, 'Basic Manicure & Pedicure', 'Combination of basic manicure and pedicure'),
(8, 3, 'Gunting Rambut Dewasa', 'Gunting rambut dewasa range harga RM 20-RM30'),
(9, 3, 'Gunting Rambut Kanak-kanak', 'Gunting rambut kanak-kanak fixed harga'),
(10, 3, 'Cuci Rambut Dewasa', 'Cuci rambut dewasa range harga RM 30-RM50'),
(11, 3, 'Cuci Rambut Kanak-kanak', 'Cuci rambut kanak-kanak fixed harga'),
(18, 1, 'Urutan Tekanan 1', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `servicevariant`
--

CREATE TABLE `servicevariant` (
  `variant_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `sv_name` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `servicevariant`
--

INSERT INTO `servicevariant` (`variant_id`, `type_id`, `sv_name`, `price`) VALUES
(1, 1, '60 minutes', '109.00'),
(2, 1, '90 minutes', '159.00'),
(3, 2, '60 minutes', '99.00'),
(4, 2, '90 minutes', '145.00'),
(5, 3, '30 minutes', '65.00'),
(6, 4, '30 minutes', '55.00'),
(7, 5, '30 minutes', '39.00'),
(8, 6, '30 minutes', '39.00'),
(9, 8, 'Pendek', '20.00'),
(10, 8, 'Panjang', '30.00'),
(11, 9, 'Fixed', '7.00'),
(12, 10, 'Pendek', '30.00'),
(13, 10, 'Panjang', '50.00'),
(14, 11, 'Fixed', '13.00'),
(33, 7, '60 minutes', '69.00'),
(35, 18, '60 minutes', '70.00');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Staff','Manager') NOT NULL DEFAULT 'Staff',
  `phone_num` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `name`, `email`, `password`, `role`, `phone_num`) VALUES
(3, 'anis', 'anis@gmail.com', '$2y$10$yC9HfiGMkiX81I9lcJvwqutux.04kefCp/xjXE4ZgYq4D1N4mRXBe', 'Manager', '0199849692'),
(4, 'sofia', 'sofia@gmail.com', '$2y$10$4pWQT7nYyM.UgtXeXHX4q.zNmsZrsrTx2ESvrfQuMSq/DH7a1XzYW', 'Staff', '0104506787'),
(16, 'Umaira', 'mira12@gmail.com', '$2y$10$8wBAVlq.47xxM0vW1pXqAONt3ApeYjh.oJL39.9s/3H43YEnGQAMC', 'Manager', '0133443760'),
(17, 'Zainun', 'kaknun@gmail.com', '$2y$10$lA.wWLogtdsB.GIaJ7roceeys.m8DBfMZj3evjV.Ehv3XHPfoJU/y', 'Staff', '01137782742'),
(18, 'afiqah', 'fiqah@gmail.com', '$2y$10$pnAi02DFxqP4vq0VOKcUJ.DAEhcYJzaqIV1Ti7u0cekP/V/ePDVty', 'Staff', '01123456789'),
(19, 'marissa', 'isya@gmail.com', '$2y$10$KtieQfNleeJsVOb84srnkOVJkCSBqSEB4VjHXglzzoUsuDgvEI1iC', 'Staff', '0109859692'),
(20, 'Mishaal', 'icha@gmail.com', '$2y$10$/iUJi5W/88TeyCLi82H2C.JoyykFT0RYLNS26N7YrXcyv0IpjYN8.', 'Staff', '0199879692'),
(21, 'Sopeah', 'peahsoloz@gmail.com', '$2y$10$vhTgCmUhISCbY0G5lEFI0OW5YgKfzJzfmoob0lHXXPBVlGIYeWx3y', 'Manager', '0193456701'),
(22, 'Fatin', 'fa71@gmail.com', '$2y$10$iRDjkSCQwajXqz9ePI2Czu49Ahk0X0XLWEOW229fTpclRQO7u3JTu', 'Staff', '01927356378'),
(23, 'Anisha', 'anisha14@gmail.com', '$2y$10$vExtMFpES/HGSFi6h.ws4OgZMN4wyYhTfOfQzdhLiEZUuw4xl02aC', 'Staff', '0145678912'),
(24, 'Alya', 'alyaQ08@gmail.com', '$2y$10$k0QGLmm.EsRvoUURgR7gr.v64SSnswSpBj8R5R66.Tl19REeYNv4m', 'Staff', '0198236378'),
(25, 'humaira', 'humaira@gmail.com', '$2y$10$rCh2rIMzHij6NLMyKphgMOTjFgln7ZCar0/kL/X2/A6.pQ1QM8Ooe', 'Staff', '0123456789');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `cust_id` (`cust_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `appointment_service`
--
ALTER TABLE `appointment_service`
  ADD PRIMARY KEY (`appService_id`),
  ADD KEY `appointment_id` (`appointment_id`),
  ADD KEY `type_id` (`type_id`),
  ADD KEY `variant_id` (`variant_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`cust_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `packagecomponent`
--
ALTER TABLE `packagecomponent`
  ADD PRIMARY KEY (`component_id`),
  ADD KEY `variant_id` (`variant_id`),
  ADD KEY `package_id` (`package_id`);

--
-- Indexes for table `servicecategory`
--
ALTER TABLE `servicecategory`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `servicepackage`
--
ALTER TABLE `servicepackage`
  ADD PRIMARY KEY (`package_id`);

--
-- Indexes for table `servicetype`
--
ALTER TABLE `servicetype`
  ADD PRIMARY KEY (`type_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `servicevariant`
--
ALTER TABLE `servicevariant`
  ADD PRIMARY KEY (`variant_id`),
  ADD KEY `type_id` (`type_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `appointment_service`
--
ALTER TABLE `appointment_service`
  MODIFY `appService_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `cust_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `packagecomponent`
--
ALTER TABLE `packagecomponent`
  MODIFY `component_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `servicecategory`
--
ALTER TABLE `servicecategory`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `servicepackage`
--
ALTER TABLE `servicepackage`
  MODIFY `package_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `servicetype`
--
ALTER TABLE `servicetype`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `servicevariant`
--
ALTER TABLE `servicevariant`
  MODIFY `variant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`cust_id`) REFERENCES `customer` (`cust_id`),
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`);

--
-- Constraints for table `appointment_service`
--
ALTER TABLE `appointment_service`
  ADD CONSTRAINT `appointment_service_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointment` (`appointment_id`),
  ADD CONSTRAINT `appointment_service_ibfk_2` FOREIGN KEY (`type_id`) REFERENCES `servicetype` (`type_id`),
  ADD CONSTRAINT `appointment_service_ibfk_3` FOREIGN KEY (`variant_id`) REFERENCES `servicevariant` (`variant_id`);

--
-- Constraints for table `packagecomponent`
--
ALTER TABLE `packagecomponent`
  ADD CONSTRAINT `packagecomponent_ibfk_1` FOREIGN KEY (`variant_id`) REFERENCES `servicevariant` (`variant_id`),
  ADD CONSTRAINT `packagecomponent_ibfk_2` FOREIGN KEY (`package_id`) REFERENCES `servicepackage` (`package_id`);

--
-- Constraints for table `servicetype`
--
ALTER TABLE `servicetype`
  ADD CONSTRAINT `servicetype_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `servicecategory` (`category_id`);

--
-- Constraints for table `servicevariant`
--
ALTER TABLE `servicevariant`
  ADD CONSTRAINT `servicevariant_ibfk_1` FOREIGN KEY (`type_id`) REFERENCES `servicetype` (`type_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
