-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 22, 2025 at 08:53 PM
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
(1, 'Admin two', 'admin2@email.com', '$2b$12$1O4sEW9ZTk4.2sTQHCV9RO2j2q2exHKjKPuSZVOcYh2.9RgPECuA6', 'admin', 1, '2025-06-25 14:49:53', '2025-07-13 11:35:32'),
(2, 'Super Admin2', 'superadmin@email.com', '$2y$10$X3pjcnwGeueBKr.UGDZ1cOLL7/HbMc7X9YOAuA4ghE/8cUabUpA/q', 'superadmin', 1, '2025-06-25 14:49:53', '2025-07-09 07:06:58');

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
(2, 'Sony', 'brand_sony.jpg', '2025-07-18 12:30:26'),
(3, 'Android', 'brand_android.jpg', '2025-07-18 12:30:26'),
(4, 'Samsung', 'brand_samsung.jpg', '2025-07-18 12:30:26'),
(5, 'LG', 'brand_lg.jpg', '2025-07-18 12:30:26'),
(6, 'Microsoft', 'brand_microsoft.jpg', '2025-07-18 12:30:26'),
(7, 'Huawei', 'brand_huawei.jpg', '2025-07-18 12:30:26'),
(8, 'Xiaomi', 'brand_xiaomi.jpg', '2025-07-18 12:30:26'),
(9, 'Dell', 'brand_dell.jpg', '2025-07-18 12:30:26'),
(10, 'HP', 'brand_hp.jpg', '2025-07-18 12:30:26'),
(11, 'Google', 'brand_google.jpg', '2025-07-18 12:30:26'),
(13, 'Panasonic', 'brand_687d1958ed552.jpg', '2025-07-18 12:30:26');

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
(129, 'مجموعة العناية الطبيعية', 'منتجات طبيعية 100% خالية من المواد الكيميائية', 'cat_687fa7f7e9fe52.55553821.png', '2025-07-22 14:51:50', '2025-07-22 15:02:15');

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
(1, 'good403', 'percentage', 15.00, 10, 1, '2025-07-21', 1, '2025-07-13 12:59:08'),
(2, 'good405', 'percentage', 12.00, 5, 1, '2025-07-15', 1, '2025-07-14 10:46:06'),
(3, 'good406', 'percentage', 50.00, 2, 1, '2025-07-14', 1, '2025-07-14 10:48:05');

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

--
-- Dumping data for table `coupon_user`
--

INSERT INTO `coupon_user` (`id`, `coupon_id`, `user_id`, `used_at`) VALUES
(1, 1, 1, '2025-07-14 13:42:01'),
(2, 2, 1, '2025-07-14 13:47:29'),
(3, 3, 1, '2025-07-14 13:48:13');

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
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('جديد','قيد المعالجة','تم الشحن','تم التسليم','ملغي') COLLATE utf8mb4_unicode_ci DEFAULT 'جديد',
  `total` decimal(10,2) DEFAULT '0.00',
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `product_name`, `quantity`, `price`, `status`, `total`, `order_date`) VALUES
(5, 1, 'منتج تجريبي', 2, 250.00, 'تم التسليم', 500.00, '2025-07-13 15:12:00'),
(6, 1, 'Samsung Galaxy S21', 2, 799.00, 'قيد المعالجة', 1598.00, '2025-07-21 10:30:00'),
(7, 2, 'Sony WH-1000XM4', 1, 349.99, 'جديد', 349.99, '2025-07-21 11:45:00'),
(8, 3, 'LG OLED TV', 1, 1299.50, 'تم الشحن', 1299.50, '2025-07-21 14:20:00');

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
(26, 5, 5, 2, 799.00),
(27, 5, 5, 1, 349.99),
(28, 6, 6, 1, 1299.50),
(29, 7, 7, 1, 699.00);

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
(6, 'Sony WH-1000XM4', 'سماعات رأس لاسلكية بعزل الضوضاء من سوني', 349.99, 30, 'sony_wh1000xm4.jpg', NULL, 2, '2025-07-22 10:18:39'),
(7, 'Samsung Galaxy S21', 'هاتف Samsung Galaxy S21 بأداء فائق وكاميرات متطورة', 799.00, 40, 'galaxy_s21.jpg', NULL, 4, '2025-07-22 10:18:39'),
(1490, 'LG OLED TV', 'تلفاز OLED بتقنية 4K من LG', 1299.50, 20, 'lg_oled_tv.jpg', NULL, 5, '2025-07-22 10:18:39'),
(1491, 'Microsoft Surface Pro', 'جهاز لوحي Surface Pro من Microsoft مع لوحة مفاتيح', 1199.00, 15, 'surface_pro.jpg', NULL, 6, '2025-07-22 10:18:39'),
(1492, 'Huawei P30', 'هاتف Huawei P30 مع كاميرا Leica ثلاثية', 599.99, 25, 'huawei_p30.jpg', NULL, 7, '2025-07-22 10:18:39'),
(1493, 'Xiaomi Mi 11', 'هاتف Xiaomi Mi 11 بمعالج Snapdragon 888', 699.00, 35, 'xiaomi_mi11.jpg', NULL, 8, '2025-07-22 10:18:39'),
(1494, 'Dell XPS 13', 'لابتوب Dell XPS 13 فائق النحافة والأداء', 1099.99, 10, 'dell_xps13.jpg', NULL, 9, '2025-07-22 10:18:39'),
(1495, 'HP Spectre x360', 'لابتوب HP Spectre x360 قابل للتحويل', 1249.00, 12, 'hp_spectre_x360.jpg', NULL, 10, '2025-07-22 10:18:39'),
(1496, 'Google Pixel 5', 'هاتف Google Pixel 5 بكاميرا ممتازة', 699.99, 18, 'pixel_5.jpg', NULL, 11, '2025-07-22 10:18:39'),
(1497, 'Nokia 3310', 'هاتف Nokia الكلاسيكي 3310', 59.99, 100, 'prod_687fa2313d5bd.jpg', NULL, NULL, '2025-07-22 10:18:39'),
(1498, 'Panasonic Lumix G7', 'كاميرا Panasonic Lumix G7 بدقة 4K', 497.99, 8, 'lumix_g7.jpg', NULL, 13, '2025-07-22 10:18:39'),
(1499, 'Nike Air Max 90', 'حذاء رياضي Nike Air Max 90 مريح', 120.00, 60, 'nike_air_max90.jpg', NULL, 2, '2025-07-22 10:18:39'),
(1502, 'samsung', 'kjsadnasd', 10000.00, 22, 'prod_687f8ff1d5d07.jpg', NULL, 4, '2025-07-22 13:19:45');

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
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ;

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
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `nationality`, `birthdate`, `gender`, `email`, `phone`, `avatar`, `password`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Mohamed Test', 'sharshar', 'مصري', '2004-04-29', 'ذكر', 'test1@example.com', '01003831471', NULL, '$2y$10$f0W5akQA5Ymto2SjV9oNK.PA0Od3fdgUJ4HJtS0X2olGYP78RRslW', 1, '2025-07-13 11:45:33', '2025-07-18 12:57:14'),
(2, 'mohamed sharshar', NULL, NULL, NULL, NULL, 'user1@gmail.com', NULL, NULL, '$2y$10$XgcsakCcxgobfntCxp91Bu0.H/Rt2cCO873Jg2v62/AjxoPSVa/hq', 1, '2025-07-14 06:33:00', '2025-07-14 06:33:00'),
(3, 'Sharshar', NULL, NULL, NULL, NULL, 'sharshar@gmail.com', NULL, NULL, '$2y$10$yx/jfDlaPS2RTOlIwVgmuOHC3NH02C0Pg6.WP/D67Yqy0ohIWUPSi', 1, '2025-07-14 11:15:33', '2025-07-14 11:15:33'),
(4, 'shsh', 'sharshar', 'مصري', NULL, 'ذكر', 'mmshsh05@gmail.com', '01003831471', 'avatar_4_1752496250.jpeg', '$2y$10$Lm9ugYcSIyqd0uOASisVDe7cilf68x8INm3r9mOosNX.gTmkzI56S', 1, '2025-07-14 11:16:16', '2025-07-17 12:01:29');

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `coupon_user`
--
ALTER TABLE `coupon_user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1503;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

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
