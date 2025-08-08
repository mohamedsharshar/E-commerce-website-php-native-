-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 08, 2025 at 02:51 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('superadmin','admin','moderator') COLLATE utf8mb4_unicode_ci DEFAULT 'admin',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin two', 'admin2@email.com', '$2y$10$/GF6BH4KCASOC1QcpVgTQO324d2Fyb.QbbILtagOpxOnQMvxnhkLO', 'admin', 1, '2025-06-25 14:49:53', '2025-07-26 06:42:36'),
(2, 'Super Admin1', 'superadmin@email.com', '$2y$10$X3pjcnwGeueBKr.UGDZ1cOLL7/HbMc7X9YOAuA4ghE/8cUabUpA/q', 'superadmin', 1, '2025-06-25 14:49:53', '2025-07-28 20:35:45');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `image`, `created_at`) VALUES
(34, '2', NULL, '2025-07-25 12:48:51'),
(35, '3', NULL, '2025-07-25 12:48:51'),
(36, '4', NULL, '2025-07-25 12:48:51'),
(37, '5', NULL, '2025-07-25 12:48:51'),
(38, '6', NULL, '2025-07-25 12:48:51'),
(39, '7', NULL, '2025-07-25 12:48:51'),
(40, '8', NULL, '2025-07-25 12:48:51'),
(41, '9', NULL, '2025-07-25 12:48:51'),
(44, '12', 'brand_68837d524faf9.png', '2025-07-25 12:48:51'),
(45, 'von', 'brand_68837d4060113.png', '2025-07-25 12:48:51');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `session_id` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `session_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 'fil23tbr48c4n6a9j5tcm11u59', 1503, 11, '2025-08-08 09:40:10', '2025-08-08 14:49:43'),
(2, 1, 'b4qbv59fvidq7ojuu2568al27q', 1502, 4, '2025-08-08 09:45:44', '2025-08-08 09:45:44'),
(22, 1, NULL, 1497, 1, '2025-08-08 09:51:11', '2025-08-08 09:51:11'),
(23, 1, NULL, 1497, 1, '2025-08-08 09:51:21', '2025-08-08 09:51:21'),
(24, 1, NULL, 1496, 1, '2025-08-08 11:14:52', '2025-08-08 11:14:52'),
(25, 1, NULL, 1497, 1, '2025-08-08 11:17:56', '2025-08-08 11:17:56'),
(26, 1, NULL, 1497, 1, '2025-08-08 11:17:58', '2025-08-08 11:17:58'),
(27, 1, NULL, 1497, 1, '2025-08-08 11:17:58', '2025-08-08 11:17:58'),
(28, 1, NULL, 1497, 1, '2025-08-08 11:17:58', '2025-08-08 11:17:58'),
(29, 1, NULL, 1502, 1, '2025-08-08 11:18:20', '2025-08-08 11:18:20'),
(30, 1, NULL, 1502, 1, '2025-08-08 11:18:20', '2025-08-08 11:18:20'),
(31, 1, NULL, 1502, 1, '2025-08-08 11:18:20', '2025-08-08 11:18:20'),
(32, 1, NULL, 1503, 1, '2025-08-08 11:18:48', '2025-08-08 11:18:48'),
(33, 1, NULL, 1503, 1, '2025-08-08 11:18:48', '2025-08-08 11:18:48'),
(34, 1, NULL, 1503, 1, '2025-08-08 11:18:48', '2025-08-08 11:18:48'),
(35, 1, NULL, 1503, 1, '2025-08-08 11:18:59', '2025-08-08 11:18:59'),
(36, 1, NULL, 1503, 1, '2025-08-08 11:18:59', '2025-08-08 11:18:59'),
(37, 1, NULL, 1503, 1, '2025-08-08 11:18:59', '2025-08-08 11:18:59'),
(38, 1, NULL, 1502, 1, '2025-08-08 11:21:42', '2025-08-08 11:21:42'),
(39, 1, NULL, 1502, 1, '2025-08-08 11:21:42', '2025-08-08 11:21:42'),
(40, 1, NULL, 1503, 1, '2025-08-08 11:21:51', '2025-08-08 11:21:51'),
(41, 1, NULL, 1503, 1, '2025-08-08 11:21:51', '2025-08-08 11:21:51'),
(42, 1, NULL, 1503, 1, '2025-08-08 11:21:51', '2025-08-08 11:21:51'),
(43, 1, NULL, 1503, 1, '2025-08-08 11:22:16', '2025-08-08 11:22:16'),
(44, 1, NULL, 1503, 1, '2025-08-08 11:22:16', '2025-08-08 11:22:16');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `images`, `created_at`, `updated_at`) VALUES
(122, 'مستحضرات العناية بالبشرة', 'مجموعة من الكريمات والمقشرات وزيوت طبيعية للعناية بالبشرة', 'cat_687fac43971ee6.26210045.png', '2025-07-22 14:51:50', '2025-07-22 15:20:35'),
(123, 'مستحضرات العناية بالشعر', 'شامبوهات، بلسم، وزيوت لتغذية وتقوية الشعر', 'cat_687fac39830c15.12339526.png', '2025-07-22 14:51:50', '2025-07-22 15:20:25'),
(124, 'مكياج الوجه', 'أساس، بودرة، كريم أساس، وكريمات تصحيح ألوان للبشرة', 'cat_687fac320b56c1.08904752.png', '2025-07-22 14:51:50', '2025-07-22 15:20:18'),
(125, 'مكياج العيون', 'ظلال عيون، ماسكارا، وأقلام تحديد العيون', 'cat_687fac2c08c1c8.85598419.png', '2025-07-22 14:51:50', '2025-07-22 15:20:12'),
(126, 'عطور ومستحضرات عطرية', 'عطور فواحة وماء تواليت للجنسين', 'cat_687fac24a2ffb3.49447809.png', '2025-07-22 14:51:50', '2025-07-22 15:20:04'),
(127, 'مستحضرات العناية بالجسم', 'لوشنات، مقشرات جسم، وزيوت الاسترخاء', 'cat_687fac1237da38.82676249.png', '2025-07-22 14:51:50', '2025-07-22 15:19:46'),
(128, 'مستحضرات العناية بالشفاه', 'بلسمات وزبدة الشفاه وملمعات الشفاه', 'cat_687fabf46bdb94.28409103.png', '2025-07-22 14:51:50', '2025-07-22 15:19:16'),
(129, 'مجموعة العناية الطبيعية', 'منتجات طبيعية 100% خالية من المواد الكيميائية', 'cat_6880e4eb578836.48967319.png', '2025-07-22 14:51:50', '2025-07-23 13:34:35'),
(131, '1', 'Sample Product 1', 'This is a description for Sample Product 1.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(132, '2', 'Sample Product 2', 'This is a description for Sample Product 2.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(133, '3', 'Sample Product 3', 'This is a description for Sample Product 3.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(134, '4', 'Sample Product 4', 'This is a description for Sample Product 4.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(135, '5', 'Sample Product 5', 'This is a description for Sample Product 5.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(136, '6', 'Sample Product 6', 'This is a description for Sample Product 6.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(137, '7', 'Sample Product 7', 'This is a description for Sample Product 7.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(138, '8', 'Sample Product 8', 'This is a description for Sample Product 8.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(139, '9', 'Sample Product 9', 'This is a description for Sample Product 9.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(140, '10', 'Sample Product 10', 'This is a description for Sample Product 10.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(141, '11', 'Sample Product 11', 'This is a description for Sample Product 11.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(142, '12', 'Sample Product 12', 'This is a description for Sample Product 12.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(143, '13', 'Sample Product 13', 'This is a description for Sample Product 13.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(144, '14', 'Sample Product 14', 'This is a description for Sample Product 14.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(145, '15', 'Sample Product 15', 'This is a description for Sample Product 15.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(146, '16', 'Sample Product 16', 'This is a description for Sample Product 16.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(147, '17', 'Sample Product 17', 'This is a description for Sample Product 17.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(148, '18', 'Sample Product 18', 'This is a description for Sample Product 18.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(149, '19', 'Sample Product 19', 'This is a description for Sample Product 19.', '2025-07-24 12:25:23', '2025-07-24 12:25:23'),
(150, '20', 'Sample Product 20', 'cat_68822640e67562.04236438.png', '2025-07-24 12:25:23', '2025-07-24 12:25:36'),
(151, 'sad', 'asd', 'cat_6887df41f02f3.png', '2025-07-28 20:36:17', '2025-07-28 20:36:17');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` enum('percentage','fixed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `max_uses` int DEFAULT NULL,
  `uses` int DEFAULT '0',
  `expiry_date` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `discount_type`, `discount_value`, `max_uses`, `uses`, `expiry_date`, `status`, `created_at`) VALUES
(9, 'good403', 'percentage', 22.00, 1, 0, '2025-07-29', 1, '2025-07-27 07:43:00'),
(10, 'good405', 'percentage', 15.00, 3, 0, '2025-07-30', 1, '2025-07-27 07:49:17');

-- --------------------------------------------------------

--
-- Table structure for table `coupon_user`
--

CREATE TABLE `coupon_user` (
  `id` int NOT NULL,
  `coupon_id` int NOT NULL,
  `user_id` int NOT NULL,
  `used_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `type` enum('order','review','user','general') COLLATE utf8mb4_unicode_ci DEFAULT 'general',
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `address` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('جديد','قيد المعالجة','تم الشحن','تم التسليم','ملغي') COLLATE utf8mb4_unicode_ci DEFAULT 'جديد',
  `total` decimal(10,2) DEFAULT '0.00',
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `address`, `product_name`, `quantity`, `price`, `status`, `total`, `order_date`) VALUES
(10, 1, 'تلا', 'iPhone X, Sony WH-1000XM4', 3, 2349.97, 'جديد', 2349.97, '2025-07-01 10:00:00'),
(11, 2, 'تلا', 'Samsung Galaxy S21', 1, 799.00, 'قيد المعالجة', 799.00, '2025-07-02 12:30:00'),
(12, 3, 'تلا', 'LG OLED TV, Huawei P30', 3, 1899.49, 'تم الشحن', 1899.49, '2025-07-03 09:15:00'),
(14, 1, 'تلا', 'Xiaomi Mi 11, Dell XPS 13', 4, 2898.99, 'جديد', 2898.99, '2025-07-05 16:45:00'),
(15, 2, NULL, 'HP Spectre x360', 1, 1249.00, 'ملغي', 1249.00, '2025-07-06 11:10:00'),
(16, 3, NULL, 'Google Pixel 5, Nokia 3310', 3, 819.97, 'قيد المعالجة', 819.97, '2025-07-07 13:25:00'),
(18, 1, NULL, 'Nike Air Max 90, iPhone X', 3, 1119.99, 'جديد', 1119.99, '2025-07-09 15:30:00'),
(19, 2, NULL, 'samsung', 1, 10000.00, 'تم التسليم', 10000.00, '2025-07-10 10:05:00'),
(20, 3, NULL, 'Sony WH-1000XM4, Samsung Galaxy S21', 4, 2298.99, 'جديد', 2298.99, '2025-07-11 17:40:00'),
(22, 1, NULL, 'Huawei P30, Xiaomi Mi 11', 3, 1298.99, 'تم الشحن', 1298.99, '2025-07-13 09:00:00'),
(23, 2, NULL, 'Dell XPS 13', 2, 2199.98, 'تم التسليم', 2199.98, '2025-07-14 14:25:00'),
(24, 3, NULL, 'HP Spectre x360, Google Pixel 5', 3, 2648.99, 'جديد', 2648.99, '2025-07-15 16:50:00'),
(26, 1, NULL, 'Panasonic Lumix G7, Nike Air Max 90', 3, 737.98, 'قيد المعالجة', 737.98, '2025-07-17 13:45:00'),
(27, 2, NULL, 'iPhone X', 1, 999.99, 'تم الشحن', 999.99, '2025-07-18 10:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(32, 10, 5, 2, 999.99),
(33, 10, 6, 1, 349.99),
(34, 11, 7, 1, 799.00),
(35, 12, 1490, 1, 1299.50),
(36, 12, 1492, 2, 299.99),
(38, 14, 1493, 3, 699.00),
(39, 14, 1494, 1, 1099.99),
(40, 15, 1495, 1, 1249.00),
(41, 16, 1496, 2, 699.99),
(42, 16, 1497, 1, 59.99),
(45, 18, 5, 1, 999.99),
(46, 19, 1502, 1, 10000.00),
(47, 20, 6, 2, 349.99),
(48, 20, 7, 2, 799.00),
(50, 22, 1492, 1, 599.99),
(51, 22, 1493, 2, 349.50),
(52, 23, 1494, 2, 1099.99),
(53, 24, 1495, 1, 1249.00),
(54, 24, 1496, 2, 699.99),
(56, 26, 1498, 1, 497.99),
(58, 27, 5, 1, 999.99),
(63, 10, 5, 2, 999.99),
(64, 10, 6, 1, 349.99),
(65, 11, 7, 1, 799.00),
(66, 12, 1490, 1, 1299.50),
(67, 12, 1492, 2, 299.99),
(69, 14, 1493, 3, 699.00),
(70, 14, 1494, 1, 1099.99),
(71, 15, 1495, 1, 1249.00),
(72, 16, 1496, 2, 699.99),
(73, 16, 1497, 1, 59.99),
(76, 18, 5, 1, 999.99),
(77, 19, 1502, 1, 10000.00),
(78, 20, 6, 2, 349.99),
(79, 20, 7, 2, 799.00),
(81, 22, 1492, 1, 599.99),
(82, 22, 1493, 2, 349.50),
(83, 23, 1494, 2, 1099.99),
(84, 24, 1495, 1, 1249.00),
(85, 24, 1496, 2, 699.99),
(87, 26, 1498, 1, 497.99),
(89, 27, 5, 1, 999.99);

-- --------------------------------------------------------

--
-- Table structure for table `partners_requests`
--

CREATE TABLE `partners_requests` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `submitted_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `partners_requests`
--

INSERT INTO `partners_requests` (`id`, `name`, `email`, `brand`, `message`, `submitted_at`) VALUES
(1, 'mohamed waleed sharshar', 'mmshsh05@gmail.com', 'laravel', 'nice to meet you', '2025-08-01 22:21:07'),
(2, 'Mohamed Waleed sharshar', 'mmshsh05@gmail.com', 'سشي', 'سشي', '2025-08-01 22:35:07'),
(3, 'mohamed sharshar', 'mmshsh05@gmail.com', 'sad', 'asd', '2025-08-01 22:35:28');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL,
  `images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `brand_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `quantity`, `images`, `category_id`, `brand_id`, `created_at`) VALUES
(5, 'iPhone X', 'هاتف iPhone X بشاشة OLED وكاميرا مزدوجة', 999.99, 50, 'iphone_x.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(6, 'Sony WH-1000XM4', 'سماعات رأس لاسلكية بعزل الضوضاء من سوني', 349.99, 30, 'sony_wh1000xm4.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(7, 'Samsung Galaxy S21', 'هاتف Samsung Galaxy S21 بأداء فائق وكاميرات متطورة', 799.00, 40, 'galaxy_s21.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1490, 'LG OLED TV', 'تلفاز OLED بتقنية 4K من LG', 1299.50, 20, 'lg_oled_tv.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1491, 'Microsoft Surface Pro', 'جهاز لوحي Surface Pro من Microsoft مع لوحة مفاتيح', 1199.00, 15, 'surface_pro.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1492, 'Huawei P30', 'هاتف Huawei P30 مع كاميرا Leica ثلاثية', 599.99, 25, 'huawei_p30.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1493, 'Xiaomi Mi 11', 'هاتف Xiaomi Mi 11 بمعالج Snapdragon 888', 699.00, 35, 'xiaomi_mi11.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1494, 'Dell XPS 13', 'لابتوب Dell XPS 13 فائق النحافة والأداء', 1099.99, 10, 'dell_xps13.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1495, 'HP Spectre x360', 'لابتوب HP Spectre x360 قابل للتحويل', 1249.00, 12, 'hp_spectre_x360.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1496, 'Google Pixel 5', 'هاتف Google Pixel 5 بكاميرا ممتازة', 699.99, 18, 'pixel_5.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1497, 'Nokia 3310', 'هاتف Nokia الكلاسيكي 3310', 59.99, 100, 'prod_687fa2313d5bd.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1498, 'Panasonic Lumix G7', 'كاميرا Panasonic Lumix G7 بدقة 4K', 497.99, 8, 'lumix_g7.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1502, 'samsung', 'kjsadnasd', 10000.00, 22, 'prod_687f8ff1d5d07.jpg', NULL, NULL, '2025-07-22 13:19:45'),
(1503, 'ايفون', 'جامد', 12222.00, 50, 'prod_688395a78faf2.png', 125, 45, '2025-07-25 14:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `reset_tokens`
--

CREATE TABLE `reset_tokens` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `created_at`) VALUES
(1, 1, 5, 4, '2025-07-01 10:15:00'),
(2, 2, 6, 4, '2025-07-02 14:30:00'),
(3, 3, 7, 3, '2025-07-03 12:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `gender` enum('ذكر','أنثى') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `nationality`, `birthdate`, `gender`, `email`, `phone`, `address`, `avatar`, `password`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '11Mohamed Test', 'sharshar', 'مصري', '2004-04-29', 'ذكر', 'test1@example.com', '01003831471', 'تلا', '1_1754664517.jpeg', '$2y$10$QMqwRO/cPPlPNw84UBuL9e/MfbKyXTMqxDrLJ9NE9Wbzaqr0/.8Za', 1, '2025-07-13 11:45:33', '2025-08-08 14:49:21'),
(2, 'mohamed sharshar', NULL, NULL, NULL, NULL, 'user1@gmail.com', '01097002270', 'تلا', NULL, '$2y$10$XgcsakCcxgobfntCxp91Bu0.H/Rt2cCO873Jg2v62/AjxoPSVa/hq', 1, '2025-07-14 06:33:00', '2025-07-28 11:53:10'),
(3, 'Sharshar', NULL, NULL, NULL, NULL, 'sharshar@gmail.com', '01006370238', 'تلا', NULL, '$2y$10$yx/jfDlaPS2RTOlIwVgmuOHC3NH02C0Pg6.WP/D67Yqy0ohIWUPSi', 1, '2025-07-14 11:15:33', '2025-07-28 11:53:16'),
(5, 'khaled', '', 'مصري', '2004-06-09', 'ذكر', 'khaled@gmail.com', '01003831471', 'تلا', 'avatar_6_1753513409.jpeg', '$2y$10$WhHg.OWN5EJqUuvTHs8zMeG7Wt9x6qzMoOLDFbY6gm85oiHWb1sOe', 1, '2025-07-25 11:45:31', '2025-07-28 11:53:00'),
(8, 'Mohamed Waleed sharshar', NULL, NULL, NULL, NULL, 'mmshsh05@gmail.com', NULL, NULL, NULL, '$2y$10$TfoxINRmaBYVQo71b5JxVej4v71TpCgJAgnMdeo4vMIUDptgOSwCy', 1, '2025-08-03 08:03:35', '2025-08-03 08:03:35'),
(9, 'Mohamed Waleed sharshar', NULL, NULL, NULL, NULL, 'mmshsh005@gmail.com', '01003831471', NULL, NULL, '$2y$10$DcGQyD5u1vmp.V.3LquFhOpXmkelDHevSUswu.sifq2m/gzf5GpQi', 1, '2025-08-06 13:48:52', '2025-08-06 13:48:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`session_id`,`product_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `coupon_user`
--
ALTER TABLE `coupon_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `coupon_id` (`coupon_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_product` (`product_id`);

--
-- Indexes for table `partners_requests`
--
ALTER TABLE `partners_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `reset_tokens`
--
ALTER TABLE `reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=152;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `coupon_user`
--
ALTER TABLE `coupon_user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `partners_requests`
--
ALTER TABLE `partners_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1506;

--
-- AUTO_INCREMENT for table `reset_tokens`
--
ALTER TABLE `reset_tokens`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coupon_user`
--
ALTER TABLE `coupon_user`
  ADD CONSTRAINT `coupon_user_ibfk_1` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coupon_user_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reset_tokens`
--
ALTER TABLE `reset_tokens`
  ADD CONSTRAINT `reset_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
