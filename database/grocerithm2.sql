-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 09:54 PM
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
-- Database: `grocerithm`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 50,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`, `stock`, `created_at`) VALUES
(4, 'Fresh Asparagus (Bundle)', 'Vegetables', 150.00, 'images/placeholder-asparagus.jpg', 19, '2025-12-08 20:49:58'),
(5, 'Baby Spinach', 'Vegetables', 120.00, 'images/placeholder-baby-spinach.jpg', 15, '2025-12-08 20:51:04'),
(6, 'Fresh Celery', 'Vegetables', 80.00, 'images/placeholder-celery.jpg', 12, '2025-12-08 20:51:04'),
(7, 'Iceberg Lettuce', 'Vegetables', 90.00, 'images/placeholder-lettuce-iceberg.jpg', 25, '2025-12-08 20:51:04'),
(8, 'Romaine Lettuce', 'Vegetables', 110.00, 'images/placeholder-romaine-lettuce.jpg', 20, '2025-12-08 20:51:04'),
(9, 'Fresh Cherries (1kg)', 'Fruits', 550.00, 'images/placeholder-cherries.jpg', 8, '2025-12-08 20:51:52'),
(10, 'Golden Pear', 'Fruits', 45.00, 'images/placeholder-golden-pear.jpg', 40, '2025-12-08 20:51:52'),
(11, 'Fresh Kiwi', 'Fruits', 35.00, 'images/placeholder-kiwi.jpg', 50, '2025-12-08 20:51:52'),
(12, 'Ripe Mango (1kg)', 'Fruits', 140.00, 'images/placeholder-mango.jpg', 30, '2025-12-08 20:51:52'),
(13, 'Sweet Pomelo', 'Fruits', 160.00, 'images/placeholder-pomelo.jpg', 10, '2025-12-08 20:51:52'),
(14, 'Chicken Breast (1kg)', 'Meat', 240.00, 'images/placeholder-chicken-breast.jpg', 25, '2025-12-08 20:51:52'),
(15, 'Ground Beef (1kg)', 'Meat', 380.00, 'images/placeholder-ground-beef.jpg', 15, '2025-12-08 20:51:52'),
(16, 'Ground Pork (1kg)', 'Meat', 290.00, 'images/placeholder-ground-pork.jpg', 18, '2025-12-08 20:51:52'),
(17, 'Pork Chops (1kg)', 'Meat', 320.00, 'images/placeholder-pork-chops.jpg', 14, '2025-12-08 20:51:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
