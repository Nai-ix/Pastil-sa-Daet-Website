-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2026 at 09:41 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pastil_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `display_order`, `created_at`) VALUES
(1, 'Pastil', 'pastil', 1, '2026-11-18 04:51:38'),
(2, 'Bundles', 'bundles', 2, '2026-11-18 04:51:38'),
(3, 'Drinks', 'drinks', 3, '2026-11-18 04:51:38'),
(4, 'Add-ons', 'add-ons', 4, '2026-11-18 04:51:38');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `src` varchar(500) NOT NULL,
  `title` varchar(150) NOT NULL DEFAULT '',
  `caption` varchar(255) NOT NULL DEFAULT '',
  `category` varchar(60) NOT NULL DEFAULT 'Food',
  `show_on_site` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(150) NOT NULL DEFAULT 'Inquiry',
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_resolved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_name`, `email`, `subject`, `message`, `is_read`, `created_at`, `is_resolved`) VALUES
(1, 'Rina P.', 'rina@example.com', 'Daily bundle', 'Is the daily bundle available until 3 PM? I plan to pick up after work. Thank you!', 1, '2026-11-19 12:49:22', 1),
(2, 'Carlo B.', 'carlo@example.com', 'Feedback', 'Loved the pastil! Can I order for a group of ten?', 1, '2026-11-19 11:59:22', 1),
(3, 'Joy L.', 'joy@example.com', 'Visit', 'What time do you open on Saturday?', 1, '2026-11-18 12:59:22', 1),
(4, 'Ken A.', 'ken@example.com', 'Other', 'Thank you for the quick reply!', 1, '2026-11-14 12:59:22', 1),
(5, 'Dana F.', 'dana@example.com', 'Order', 'My order #PD-1031 was great, thanks.', 1, '2026-11-09 12:59:22', 1),
(6, 'Rin.', 'rin@example.com', 'Daily bundle', 'Is the daily bundle available until 3 PM? I plan to pick up after work. Thank you!', 1, '2026-11-20 03:30:17', 0),
(7, 'Carl.', 'carl@example.com', 'Feedback', 'Loved the pastil! Can I order for a group of ten?', 1, '2026-11-20 02:40:17', 0),
(8, 'Jol.', 'jol@example.com', 'Visit', 'What time do you open on Saturday?', 1, '2026-11-19 03:40:17', 1),
(9, 'Ke.', 'ke@example.com', 'Other', 'Thank you for the quick reply!', 1, '2026-11-15 03:40:17', 1),
(10, 'Da.', 'da@example.com', 'Order', 'My order #PD-1031 was great, thanks.', 1, '2026-11-10 03:40:17', 1),
(11, 'Jave.', 'jave@example.com', 'Order', 'Fuck your shop', 1, '2026-11-20 06:05:04', 0);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `service_type` enum('take-out','dine-in') NOT NULL DEFAULT 'take-out',
  `pickup_time` varchar(50) NOT NULL DEFAULT 'As soon as possible',
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('new','preparing','ready','completed','cancelled') NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `customer_phone`, `service_type`, `pickup_time`, `total_amount`, `status`, `created_at`) VALUES
(1, 'PD-1047', 2, 'Rina Perez', '09170000001', 'take-out', '12:30 PM', 125.00, 'completed', '2026-11-21 01:45:36');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `item_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `item_name`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, NULL, 'Classic Chicken Pastil', 2, 50.00, 100.00),
(2, 1, NULL, 'House Blend Iced Tea', 1, 25.00, 25.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) NOT NULL DEFAULT '',
  `is_best_seller` tinyint(1) NOT NULL DEFAULT 0,
  `is_daily_promo` tinyint(1) NOT NULL DEFAULT 0,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `image`, `is_best_seller`, `is_daily_promo`, `is_available`, `created_at`) VALUES
(1, 1, 'Regular Pastil', 'Our first ever dish the pastil regular', 39.00, '../assets/images/products/prod_1795437563_ce888ae8.jpg', 0, 0, 0, '2026-11-23 12:39:23'),
(2, 2, 'Pastil Duo', 'Kulang ang isa don\'t worry pwede kang mag dalawa.', 55.00, '../assets/images/products/prod_1795437748_f6bc38d5.jpg', 0, 0, 1, '2026-11-23 12:42:28'),
(6, 2, 'Pastil with Egg', 'Masarap na Pastil na may kasamang pritong Egg\r\n\r\nIncludes:\r\n- Chicken Pastil\r\n- Egg\r\n- Rice', 39.00, '../assets/images/products/prod_1795841178_2f7d10f8.jpg', 1, 0, 1, '2026-11-28 04:46:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(20) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `email`, `phone_number`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'Store Admin', 'admin@pastilsadaet.com', '', '$2y$10$tCB6n5m9qG.HTu8xn.jj6Op/OgrlJIqRJu9fUbY8ko6/Q3ATHl6zO', 'admin', '2026-11-18 04:51:38'),
(2, 'rinap', 'Rina P.', 'rina@example.com', '09170000001', '$2y$10$tCB6n5m9qG.HTu8xn.jj6Op/OgrlJIqRJu9fUbY8ko6/Q3ATHl6zO', 'customer', '2026-10-11 06:03:54');

-- --------------------------------------------------------

--
-- Table structure for table `visits`
--

CREATE TABLE `visits` (
  `id` int(11) NOT NULL,
  `visitor_id` varchar(64) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `device` varchar(20) NOT NULL DEFAULT 'Computer',
  `pages` varchar(255) NOT NULL DEFAULT '',
  `visited_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visited_at` (`visited_at`),
  ADD KEY `visitor_id` (`visitor_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `visits`
--
ALTER TABLE `visits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
