-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306:4306
-- Generation Time: Mar 09, 2026 at 04:08 PM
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
-- Database: `foodihub`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(2, 'siba', '$2y$10$GKNHa7PH5eIgKJBqxWpaCOeL8S1Svf/AI4lhRBphOB2cgzMaU3hR2'),
(10, 'rashmi', '$2y$10$EKB2cW8FUOBkSfGTbdf/yOiNGxahHZc/kF0Ev7B8V8ouBNCEfqa7y'),
(11, 'aditya', '$2y$10$tyM3LCs6ZQRqRyhwgrQOZeUnqs1ZSLGLPOzgFjbS0QXgLWCikDJ2e');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `rating`, `message`, `created_at`) VALUES
(1, 'sibasnakar', 'sonu@gmail.com', 4, 'nice item are there', '2026-02-03 16:02:09');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(30) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `full_name`, `email`, `phone`, `address`, `payment_method`, `payment_id`, `total_amount`, `status`, `created_at`) VALUES
(1, 'sibasnakar', 'siba@gmail.com', '789456123', 'at/po-dengapadar', 'Cash on Delivery', NULL, 305.00, 'Delivered', '2026-01-28 10:07:00'),
(2, 'sankar', 'sonu@gmail.com', '456123788', 'dsfsg', 'Cash on Delivery', NULL, 80.00, 'Delivered', '2026-01-27 17:35:08'),
(4, 'sonu', 'sonu@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', NULL, 560.00, 'Pending', '2026-01-28 14:07:05'),
(6, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', NULL, 170.00, 'Processing', '2026-01-29 05:01:28'),
(7, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', NULL, 140.00, 'Delivered', '2026-01-29 07:34:40'),
(8, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', NULL, 340.00, 'Processing', '2026-01-30 10:41:58'),
(9, 'Asish', 'asish@gmail.com', '7584554124', 'at/po- takarada', 'Cash on Delivery', NULL, 80.00, 'Delivered', '2026-01-31 05:13:22'),
(10, 'sibasnakar', 'siba@gmail.com', '7897897898', 'at/po-dengapadar', 'UPI', NULL, 170.00, 'Delivered', '2026-02-03 05:06:39'),
(11, 'sibasnakar', 'siba@gmail.com', '7897897898', 'at/po-dengapadar', 'Cash on Delivery', NULL, 70.00, 'Delivered', '2026-02-04 11:03:19'),
(12, 'sibasnakar', 'siba@gmail.com', '7897897898', 'at/po-dengapadar', 'Cash on Delivery', NULL, 70.00, 'Delivered', '2026-02-04 11:04:45'),
(13, 'hii', 'sonu@gmail.com', '987676', 'takarada', 'Cash on Delivery', NULL, 350.00, 'Delivered', '2026-02-05 06:03:16'),
(15, 'sibasnakar', 'siba@gmail.com', '7897897898', 'at/po-dengapadar', 'Cash on Delivery', NULL, 110.00, 'Delivered', '2026-02-08 12:18:42'),
(16, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', NULL, 475.00, 'Delivered', '2026-02-09 02:40:11'),
(17, 'Sibasankar Sabat', 'sonusabat31@gmail.com', '7978228079', 'Dengapadar Indian overseas Bank\r\nDengapadar', 'Cash on Delivery', NULL, 80.00, 'Pending', '2026-02-09 02:56:44'),
(18, 'Sibasankar Sabat', 'sonusabat31@gmail.com', '7978228079', 'Dengapadar Indian overseas Bank\r\nDengapadar', 'Cash on Delivery', NULL, 90.00, 'Pending', '2026-02-09 02:58:24'),
(19, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', NULL, 90.00, 'Cancelled', '2026-02-13 14:45:34'),
(20, 'sibasnakar', 'siba@gmail.com', '7754684164', 'at/po-dengapadar', 'Cash on Delivery', NULL, 190.00, 'Cancelled', '2026-02-14 06:07:46'),
(22, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', NULL, 80.00, 'Cancelled', '2026-02-17 14:09:20'),
(23, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', NULL, 80.00, 'Cancelled', '2026-02-26 18:04:18'),
(24, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', '', NULL, 90.00, 'Pending', '2026-03-08 07:47:59'),
(25, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', '', NULL, 90.00, 'Pending', '2026-03-08 07:49:33'),
(26, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', '', NULL, 80.00, 'Pending', '2026-03-08 07:50:16'),
(27, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', NULL, 90.00, 'Pending', '2026-03-08 08:30:18'),
(28, 'sibasnakar', 'siba@gmail.com', '7978228079', 'at/po-dengapadar', 'Cash on Delivery', '', 90.00, 'Pending', '2026-03-08 09:45:18');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `price`, `quantity`) VALUES
(3, 2, 'Burger', 80.00, 1),
(5, 1, 'Dora Cake', 90.00, 1),
(6, 1, 'Burger', 80.00, 1),
(7, 1, 'egg role', 45.00, 3),
(8, 4, 'Burger', 80.00, 6),
(9, 4, 'Chicken Shorma', 80.00, 1),
(13, 6, 'Burger', 80.00, 1),
(14, 6, 'Dora Cake', 90.00, 1),
(15, 7, 'pasta', 50.00, 1),
(16, 7, 'Dora Cake', 90.00, 1),
(17, 8, 'Burger', 80.00, 1),
(18, 8, 'Sandwhich', 80.00, 2),
(19, 8, 'pasta', 50.00, 2),
(20, 9, 'Burger', 80.00, 1),
(21, 10, 'pasta', 70.00, 1),
(22, 10, 'Tanduri Momo', 100.00, 1),
(23, 11, 'chicken stick', 70.00, 1),
(24, 12, 'chicken stick', 70.00, 1),
(25, 13, 'pasta', 70.00, 5),
(30, 15, 'Fish Finger', 110.00, 1),
(31, 16, 'Dora Cake', 90.00, 1),
(32, 16, 'Fish Finger', 110.00, 1),
(33, 16, 'South Indian meal', 150.00, 1),
(34, 16, 'Dum Biriyani', 125.00, 1),
(35, 17, 'Burger', 80.00, 1),
(36, 18, 'Dora Cake', 90.00, 1),
(37, 19, 'Dora Cake', 90.00, 1),
(38, 20, 'Fish Finger', 110.00, 1),
(39, 20, 'Sandwhich', 80.00, 1),
(41, 22, 'Chicken Shorma', 80.00, 1),
(42, 23, 'Sandwhich', 80.00, 1),
(43, 24, 'Dora Cake', 90.00, 1),
(44, 25, 'pizza', 90.00, 1),
(45, 26, 'Burger', 80.00, 1),
(46, 27, 'pizza', 90.00, 1),
(47, 28, 'Dora Cake', 90.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`) VALUES
(1, 'Chicken Shorma', 80.00, 'images/products/Chicken_shorma.png'),
(3, 'Burger', 80.00, 'images/products/Burger.jpg'),
(7, 'Dora Cake', 1.00, 'images/products/Dora_cake.png'),
(8, 'Sandwhich', 80.00, 'images/products/Sandwhich.png'),
(9, 'Donot', 50.00, 'images/products/Donote.jpg'),
(12, 'Cup Cake', 50.00, 'images/products/img3.jpg'),
(13, 'Tanduri Momo', 80.00, 'images/products/tanduri stick.jpg'),
(14, 'pizza', 90.00, 'images/products/veg_pizza.jpg'),
(15, 'Egg Role', 55.00, 'images/products/Egg_role.jpg'),
(16, 'Pasta', 110.00, 'images/products/Pasta.png');

-- --------------------------------------------------------

--
-- Table structure for table `product_meal`
--

CREATE TABLE `product_meal` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `category` varchar(20) DEFAULT 'non-veg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `product_meal`
--

INSERT INTO `product_meal` (`id`, `name`, `price`, `image`, `category`) VALUES
(1, 'chicken stick', 70.00, 'images/products/1770189499_chicken_stick.jpeg', 'non-veg'),
(2, 'Fish Finger', 110.00, 'images/products/1770205190_Fish Fingers.jpg', 'non-veg'),
(3, 'leg  pis', 90.00, 'images/products/1770205232_leg_pics.jpg', 'non-veg'),
(4, 'The North Indian Executive Meal', 203.00, 'images/products/1770205464_The North Indian.jpg', 'veg'),
(5, 'Dahi Pakhala', 45.00, 'images/products/1770302487_Dahi Pakhala.jpg', 'veg'),
(6, 'Dum Biriyani', 125.00, 'images/products/1770302526_Dum Biriyani.jpg', 'non-veg'),
(7, 'Paneer Nan', 70.00, 'images/products/1770302570_Paneer Lababdar Meal.jpg', 'veg'),
(8, 'Maharaja Thali', 250.00, 'images/products/1770302607_Royal Maharaja Thali.jpg', 'veg'),
(9, 'South Indian meal', 150.00, 'images/products/1770302644_South Indian Mini-Meal.jpg', 'veg'),
(10, 'Dragon Chicken', 1500.00, 'images/products/1771052681_Dragon_Chicken.jpg', 'non-veg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `pincode` varchar(6) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `otp` varchar(6) DEFAULT NULL,
  `otp_expire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `mobile`, `username`, `password`, `address`, `pincode`, `created_at`, `otp`, `otp_expire`) VALUES
(1, 'sibasnakar', 'siba@gmail.com', '7978228079', 'siba', '$2y$10$4r5UAPIc1uFGkbBIoWfhAOMX1U8/UgCR0Y/dskOdXg5V00oqCDCRe', 'at/po-dengapadar', '761146', '2026-01-27 16:52:30', NULL, NULL),
(6, 'mom', 'mom@gmail.com', '7978187295', 'mom', '$2y$10$4Rnje0GsFcRrBFspD/q8J.vHzu/7SE37SbcP/BnBE25htHtrHOCPi', 'at/po-dengapader', '761146', '2026-02-15 08:37:59', '173778', '2026-02-15 09:51:32'),
(7, 'raja', 'raja@gmail.com', '7894561255', 'raja', '$2y$10$no2n4TNV0TngJZ5fNGt/0.MyLx15L13Depd2DvVpZWeTtg7bPQVgm', 'hlo', '798842', '2026-02-17 15:01:32', NULL, NULL),
(9, 'sss', 's@gmail.com', '7978228079', 's', '$2y$10$CVXaJtqkaGGbDZouWgMytOFPtv.uqtp3rRtgFoMINMlMRHkxnDlGe', 'hhh', '456123', '2026-03-04 15:54:42', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_meal`
--
ALTER TABLE `product_meal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `product_meal`
--
ALTER TABLE `product_meal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
