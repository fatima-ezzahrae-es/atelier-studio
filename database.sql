-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: 23 ديسمبر 2026 الساعة 12:52
-- إصدار الخادم: 9.1.0
-- PHP Version: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `atelier_studio`
--

-- --------------------------------------------------------

--
-- بنية الجدول `expenses`
--

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `category` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `expenses`
--

INSERT INTO `expenses` (`id`, `title`, `amount`, `category`, `created_at`) VALUES
(5, 't', 23.00, 'skincare', '2026-12-23 11:49:56'),
(7, 'salade', 15.00, 'food', '2026-12-23 11:51:49'),
(18, 'Maille Légère', 190.00, 'clothes', '2026-12-23 12:50:29'),
(9, 'bus', 6.00, 'transport', '2026-12-23 11:52:03'),
(12, 'jean', 260.00, 'vetements', '2026-12-23 12:30:06'),
(11, 'trench', 300.00, 'vetements', '2026-12-23 12:21:17'),
(17, 'Sérum Hydratant', 165.00, 'skincare', '2026-12-23 12:37:42');

-- --------------------------------------------------------

--
-- بنية الجدول `notes`
--

DROP TABLE IF EXISTS `notes`;
CREATE TABLE IF NOT EXISTS `notes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#ffffff',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `notes`
--

INSERT INTO `notes` (`id`, `title`, `body`, `color`, `created_at`) VALUES
(1, 'asfdg', 'ASfdzgf', '#ffffff', '2026-12-23 11:51:19'),
(2, 'SD', 'dasfd', '#f3efe6', '2026-12-23 11:51:30');

-- --------------------------------------------------------

--
-- بنية الجدول `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('skincare','clothes') COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`) VALUES
(1, 'Nettoyant Doux', 'skincare', 95.00),
(2, 'Crème Solaire SPF50', 'skincare', 140.00),
(3, 'Sérum Hydratant', 'skincare', 165.00),
(4, 'Trench Beige', 'clothes', 420.00),
(5, 'Pantalon Fluide', 'clothes', 240.00),
(6, 'Maille Légère', 'clothes', 190.00);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
