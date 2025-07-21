-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 20, 2025 at 11:41 PM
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
(1, 'إلكترونيات', 'كل ما يخص الأجهزة الذكية والإلكترونيات', 'cat_1.jpg', '2025-07-18 12:39:53', '2025-07-18 12:42:43'),
(2, 'إكسسوارات', 'مجموعة متنوعة من الإكسسوارات العصرية', 'cat_2.jpg', '2025-07-18 12:39:53', '2025-07-18 12:42:48'),
(3, 'حقائب', 'حقائب ظهر ويد للمدرسة والعمل والسفر', 'cat_3.jpg', '2025-07-18 12:39:53', '2025-07-18 12:42:51'),
(4, 'ملابس', 'أحدث صيحات الملابس الرجالي والحواري', 'cat_4.jpg', '2025-07-18 12:39:53', '2025-07-18 12:42:55'),
(5, 'أحذية', 'تشمل أحذية رياضية ورسمية وكاجوال', 'cat_5.jpg', '2025-07-18 12:39:53', '2025-07-18 12:42:58'),
(6, 'ساعات', 'ساعات يد وتقويم ذكي وموديلات فاخرة', 'cat_6.jpg', '2025-07-18 12:39:53', '2025-07-18 12:43:01'),
(7, 'كتب', 'مجموعة واسعة من الكتب والروايات والمؤلفات', 'cat_7.jpg', '2025-07-18 12:39:53', '2025-07-18 12:43:05'),
(8, 'ألعاب', 'ألعاب الفيديو والألعاب التعليمية للأطفال', 'cat_8.jpg', '2025-07-18 12:39:53', '2025-07-18 12:43:08'),
(9, 'مستحضرات تجميل', 'منتجات العناية بالبشرة والمكياج والعطور', 'cat_9.jpg', '2025-07-18 12:39:53', '2025-07-18 12:43:10'),
(11, 'رياضة', 'معدات وأدوات وألبسة رياضية', 'cat_11.jpg', '2025-07-18 12:39:53', '2025-07-18 12:43:17'),
(12, 'مستلزمات طبية', 'جراحة', 'cat_12.jpg', '2025-07-18 12:39:53', '2025-07-19 13:53:33'),
(46, 'إلكترونيات', 'كل ما يخص الأجهزة الذكية والإلكترونيات', 'cat_1.jpg', '2025-07-19 14:10:05', '2025-07-19 14:10:05'),
(47, 'إكسسوارات', 'مجموعة متنوعة من الإكسسوارات العصرية', 'cat_2.jpg', '2025-07-19 14:10:05', '2025-07-19 14:10:05'),
(48, 'حقائب', 'حقائب ظهر ويد للمدرسة والعمل والسفر', 'cat_3.jpg', '2025-07-19 14:10:05', '2025-07-19 14:10:05'),
(49, 'ملابس', 'أحدث صيحات الملابس الرجالي والحواري', 'cat_4.jpg', '2025-07-19 14:10:05', '2025-07-19 14:10:05'),
(50, 'أحذية', 'تشمل أحذية رياضية ورسمية وكاجوال', 'cat_5.jpg', '2025-07-19 14:10:05', '2025-07-19 14:10:05'),
(51, 'ساعات', 'ساعات يد وتقويم ذكي وموديلات فاخرة', 'cat_6.jpg', '2025-07-19 14:10:05', '2025-07-19 14:10:05'),
(52, 'كتب', 'مجموعة واسعة من الكتب والروايات والمؤلفات', 'cat_7.jpg', '2025-07-19 14:10:05', '2025-07-19 14:10:05'),
(60, 'إلكترونيات', 'كل ما يخص الأجهزة الذكية والإلكترونيات', 'cat_1.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(61, 'إكسسوارات', 'مجموعة متنوعة من الإكسسوارات العصرية', 'cat_2.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(62, 'حقائب', 'حقائب ظهر ويد للمدرسة والعمل والسفر', 'cat_3.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(63, 'ملابس', 'أحدث صيحات الملابس الرجالي والحواري', 'cat_4.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(64, 'أحذية', 'تشمل أحذية رياضية ورسمية وكاجوال', 'cat_5.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(65, 'ساعات', 'ساعات يد وتقويم ذكي وموديلات فاخرة', 'cat_6.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(66, 'كتب', 'مجموعة واسعة من الكتب والروايات والمؤلفات', 'cat_7.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(67, 'ألعاب', 'ألعاب الفيديو والألعاب التعليمية للأطفال', 'cat_8.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(68, 'مستحضرات تجميل', 'منتجات العناية بالبشرة والمكياج والعطور', 'cat_9.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(69, 'منزل', 'أدوات وأثاث ومستلزمات منزلية', 'cat_10.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(70, 'رياضة', 'معدات وأدوات وألبسة رياضية', 'cat_11.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50'),
(71, 'مستلزمات أطفال', 'ملابس وألعاب وتعليم للأطفال والرضع', 'cat_12.jpg', '2025-07-20 22:55:50', '2025-07-20 22:55:50');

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
(5, 1, 'منتج تجريبي', 2, 250.00, 'تم التسليم', 500.00, '2025-07-13 15:12:00');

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
(1323, 'Sony WH-1000XM4', 'سماعات رأس لاسلكية بعزل الضوضاء من سوني', 349.99, 30, 'prod_687a4563285db.webp', 2, 2, '2025-07-18 09:44:58'),
(1324, 'Samsung Galaxy S21', 'هاتف Samsung Galaxy S21 بأداء فائق وكاميرات متطورة', 799.00, 40, 'galaxy_s21.jpg', 1, 4, '2025-07-18 09:44:58'),
(1325, 'LG OLED TV', 'تلفاز OLED بتقنية 4K من LG', 1299.50, 20, 'lg_oled_tv.jpg', 1, 5, '2025-07-18 09:44:58'),
(1326, 'Microsoft Surface Pro', 'جهاز لوحي Surface Pro من Microsoft مع لوحة مفاتيح', 1199.00, 15, 'surface_pro.jpg', 1, 6, '2025-07-18 09:44:58'),
(1327, 'Huawei P30', 'هاتف Huawei P30 مع كاميرا Leica ثلاثية', 599.99, 25, 'huawei_p30.jpg', 1, 7, '2025-07-18 09:44:58'),
(1328, 'Xiaomi Mi 11', 'هاتف Xiaomi Mi 11 بمعالج Snapdragon 888', 699.00, 35, 'xiaomi_mi11.jpg', 1, 8, '2025-07-18 09:44:58'),
(1329, 'Dell XPS 13', 'لابتوب Dell XPS 13 فائق النحافة والأداء', 1099.99, 10, 'dell_xps13.jpg', 1, 9, '2025-07-18 09:44:58'),
(1330, 'HP Spectre x360', 'لابتوب HP Spectre x360 قابل للتحويل', 1249.00, 12, 'hp_spectre_x360.jpg', 1, 10, '2025-07-18 09:44:58'),
(1331, 'Google Pixel 5', 'هاتف Google Pixel 5 بكاميرا ممتازة', 699.99, 18, 'pixel_5.jpg', 1, 11, '2025-07-18 09:44:58'),
(1332, 'Nokia 3310', 'هاتف Nokia الكلاسيكي 3310', 59.99, 100, 'prod_687a46a1d34f6.jpg', 1, NULL, '2025-07-18 09:44:58'),
(1333, 'Panasonic Lumix G7', 'كاميرا Panasonic Lumix G7 بدقة 4K', 497.99, 8, 'lumix_g7.jpg', 1, 13, '2025-07-18 09:44:58'),
(1334, 'Nike Air Max 90', 'حذاء رياضي Nike Air Max 90 مريح', 120.00, 60, 'nike_air_max90.jpg', 5, 2, '2025-07-18 09:44:59'),
(1335, 'Adidas Ultraboost', 'حذاء Adidas Ultraboost للأداء العالي', 180.00, 45, 'adidas_ultraboost.jpg', 5, 3, '2025-07-18 09:44:59'),
(1336, 'Leather Backpack', 'حقيبة جلدية ظهر متعددة الاستخدامات', 75.50, 70, 'leather_backpack.jpg', 3, 4, '2025-07-18 09:44:59'),
(1337, 'Sample Product 1', 'This is a description for Sample Product 1.', 12.50, 11, 'product_1.jpg', 2, 2, '2025-07-19 07:51:03'),
(1338, 'Sample Product 2', 'This is a description for Sample Product 2.', 15.00, 12, 'product_2.jpg', 3, 3, '2025-07-19 07:51:03'),
(1339, 'Sample Product 3', 'This is a description for Sample Product 3.', 17.50, 13, 'product_3.jpg', 4, NULL, '2025-07-19 07:51:03'),
(1340, 'Sample Product 4', 'This is a description for Sample Product 4.', 20.00, 14, 'product_4.jpg', 5, 2, '2025-07-19 07:51:03'),
(1341, 'Sample Product 5', 'This is a description for Sample Product 5.', 22.50, 15, 'product_5.jpg', 1, 3, '2025-07-19 07:51:03'),
(1342, 'Sample Product 6', 'This is a description for Sample Product 6.', 25.00, 16, 'product_6.jpg', 2, NULL, '2025-07-19 07:51:03'),
(1343, 'Sample Product 7', 'This is a description for Sample Product 7.', 27.50, 17, 'product_7.jpg', 3, 2, '2025-07-19 07:51:03'),
(1344, 'Sample Product 8', 'This is a description for Sample Product 8.', 30.00, 18, 'product_8.jpg', 4, 3, '2025-07-19 07:51:03'),
(1345, 'Sample Product 9', 'This is a description for Sample Product 9.', 32.50, 19, 'product_9.jpg', 5, NULL, '2025-07-19 07:51:03'),
(1346, 'Sample Product 10', 'This is a description for Sample Product 10.', 35.00, 20, 'product_10.jpg', 1, 2, '2025-07-19 07:51:03'),
(1347, 'Sample Product 11', 'This is a description for Sample Product 11.', 37.50, 21, 'product_11.jpg', 2, 3, '2025-07-19 07:51:03'),
(1348, 'Sample Product 12', 'This is a description for Sample Product 12.', 40.00, 22, 'product_12.jpg', 3, NULL, '2025-07-19 07:51:03'),
(1349, 'Sample Product 13', 'This is a description for Sample Product 13.', 42.50, 23, 'product_13.jpg', 4, 2, '2025-07-19 07:51:03'),
(1350, 'Sample Product 14', 'This is a description for Sample Product 14.', 45.00, 24, 'product_14.jpg', 5, 3, '2025-07-19 07:51:03'),
(1351, 'Sample Product 15', 'This is a description for Sample Product 15.', 47.50, 25, 'product_15.jpg', 1, NULL, '2025-07-19 07:51:03'),
(1352, 'Sample Product 16', 'This is a description for Sample Product 16.', 50.00, 26, 'product_16.jpg', 2, 2, '2025-07-19 07:51:03'),
(1353, 'Sample Product 17', 'This is a description for Sample Product 17.', 52.50, 27, 'product_17.jpg', 3, 3, '2025-07-19 07:51:03'),
(1356, 'Sample Product 20', 'This is a description for Sample Product 20.', 60.00, 30, 'prod_687ba2398390a.png', 1, 3, '2025-07-19 07:51:03');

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1357;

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
