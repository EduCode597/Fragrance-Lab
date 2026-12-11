-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 08:33 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fragrancelab_ph`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(191) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `newsletter_opt_in` tinyint(1) NOT NULL DEFAULT 0,
  `default_region` varchar(120) DEFAULT NULL,
  `default_city` varchar(120) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `email`, `first_name`, `last_name`, `phone`, `newsletter_opt_in`, `default_region`, `default_city`, `created_at`, `updated_at`) VALUES
(1, 'maria.santos@example.ph', 'Maria', 'Santos', '09171001001', 1, 'NCR - National Capital Region', 'Metro Manila', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(2, 'juan.delacruz@example.ph', 'Juan', 'Dela Cruz', '09181001002', 0, 'CAR - Cordillera Administrative Region', 'Baguio', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(3, 'ana.reyes@example.ph', 'Ana', 'Reyes', '09191001003', 1, 'Region I - Ilocos Region', 'Laoag', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(4, 'carlo.mendoza@example.ph', 'Carlo', 'Mendoza', '09201001004', 0, 'Region II - Cagayan Valley', 'Tuguegarao', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(5, 'sofia.garcia@example.ph', 'Sofia', 'Garcia', '09211001005', 1, 'Region III - Central Luzon', 'Angeles', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(6, 'miguel.torres@example.ph', 'Miguel', 'Torres', '09221001006', 0, 'Region IV-A - CALABARZON', 'Batangas City', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(7, 'camille.bautista@example.ph', 'Camille', 'Bautista', '09231001007', 1, 'Region IV-B - MIMAROPA', 'Puerto Princesa', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(8, 'paolo.villanueva@example.ph', 'Paolo', 'Villanueva', '09241001008', 0, 'Region V - Bicol Region', 'Legazpi', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(9, 'bea.aquino@example.ph', 'Bea', 'Aquino', '09251001009', 1, 'Region VI - Western Visayas', 'Iloilo City', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(10, 'rafael.castillo@example.ph', 'Rafael', 'Castillo', '09261001010', 0, 'Region VII - Central Visayas', 'Cebu City', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(11, 'trisha.navarro@example.ph', 'Trisha', 'Navarro', '09271001011', 1, 'Region VIII - Eastern Visayas', 'Tacloban', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(12, 'daniel.ramos@example.ph', 'Daniel', 'Ramos', '09281001012', 0, 'Region IX - Zamboanga Peninsula', 'Zamboanga City', '2026-12-03 04:16:19', '2026-12-03 04:16:19');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_02_000001_add_is_admin_to_users_table', 1),
(5, '2026_12_02_000002_create_scent_notes_table', 1),
(6, '2026_12_02_000003_create_perfumes_table', 1),
(7, '2026_12_02_000004_create_perfume_scent_note_table', 1),
(8, '2026_12_02_000005_create_perfume_variants_table', 1),
(9, '2026_12_02_000006_create_customers_table', 1),
(10, '2026_12_02_000007_create_orders_table', 1),
(11, '2026_12_02_000008_create_order_items_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(40) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) NOT NULL,
  `discount_code` varchar(40) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `shipping_address` varchar(255) NOT NULL,
  `shipping_apt` varchar(120) DEFAULT NULL,
  `shipping_region` varchar(120) NOT NULL,
  `shipping_city` varchar(120) NOT NULL,
  `shipping_postal_code` varchar(20) NOT NULL,
  `billing_same_as_shipping` tinyint(1) NOT NULL DEFAULT 1,
  `billing_address` varchar(255) DEFAULT NULL,
  `billing_city` varchar(120) DEFAULT NULL,
  `billing_postal_code` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `placed_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `status`, `payment_method`, `discount_code`, `subtotal`, `discount_amount`, `shipping_fee`, `total`, `shipping_address`, `shipping_apt`, `shipping_region`, `shipping_city`, `shipping_postal_code`, `billing_same_as_shipping`, `billing_address`, `billing_city`, `billing_postal_code`, `notes`, `placed_at`, `created_at`, `updated_at`) VALUES
(1, 'FLPH-DEMO-0001', 1, 'delivered', 'Credit or debit card', NULL, 1695.00, 0.00, 0.00, 1695.00, '12 Rizal Street, Brgy. Poblacion', NULL, 'Region II - Cagayan Valley', 'Ilagan', '1111', 1, NULL, NULL, NULL, NULL, '2026-06-11 10:07:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(2, 'FLPH-DEMO-0002', 2, 'delivered', 'Cash on delivery', NULL, 1824.00, 0.00, 0.00, 1824.00, '24 Rizal Street, Brgy. Poblacion', NULL, 'Region IV-B - MIMAROPA', 'Odiongan', '1222', 1, NULL, NULL, NULL, NULL, '2026-06-16 11:14:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(3, 'FLPH-DEMO-0003', 3, 'shipped', 'QRPh', NULL, 129.00, 0.00, 99.00, 228.00, '36 Rizal Street, Brgy. Poblacion', 'Unit 103', 'Region VII - Central Visayas', 'Talisay', '1333', 1, NULL, NULL, NULL, NULL, '2026-06-21 12:21:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(4, 'FLPH-DEMO-0004', 4, 'processing', 'Credit or debit card', 'FLPH10', 1695.00, 169.50, 0.00, 1525.50, '48 Rizal Street, Brgy. Poblacion', NULL, 'Region X - Northern Mindanao', 'Ozamiz', '1444', 1, NULL, NULL, NULL, NULL, '2026-06-26 13:28:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(5, 'FLPH-DEMO-0005', 5, 'paid', 'Cash on delivery', NULL, 1824.00, 0.00, 0.00, 1824.00, '60 Rizal Street, Brgy. Poblacion', NULL, 'Region XIII - Caraga', 'Butuan', '1555', 1, NULL, NULL, NULL, NULL, '2026-07-01 14:35:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(6, 'FLPH-DEMO-0006', 6, 'pending', 'QRPh', NULL, 129.00, 0.00, 99.00, 228.00, '72 Rizal Street, Brgy. Poblacion', 'Unit 106', 'CAR - Cordillera Administrative Region', 'La Trinidad', '1666', 1, NULL, NULL, NULL, NULL, '2026-07-06 15:42:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(7, 'FLPH-DEMO-0007', 7, 'cancelled', 'Credit or debit card', NULL, 1695.00, 0.00, 0.00, 1695.00, '84 Rizal Street, Brgy. Poblacion', NULL, 'Region III - Central Luzon', 'San Jose del Monte', '1777', 1, NULL, NULL, NULL, NULL, '2026-07-11 16:49:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(8, 'FLPH-DEMO-0008', 8, 'delivered', 'Cash on delivery', 'FLPH10', 1824.00, 182.40, 0.00, 1641.60, '96 Rizal Street, Brgy. Poblacion', NULL, 'Region V - Bicol Region', 'Sorsogon City', '1888', 1, NULL, NULL, NULL, NULL, '2026-07-16 17:56:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(9, 'FLPH-DEMO-0009', 9, 'delivered', 'QRPh', NULL, 129.00, 0.00, 99.00, 228.00, '108 Rizal Street, Brgy. Poblacion', 'Unit 109', 'Region VIII - Eastern Visayas', 'Maasin', '1999', 1, NULL, NULL, NULL, NULL, '2026-07-21 18:03:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(10, 'FLPH-DEMO-0010', 10, 'delivered', 'Credit or debit card', NULL, 1695.00, 0.00, 0.00, 1695.00, '120 Rizal Street, Brgy. Poblacion', NULL, 'Region XI - Davao Region', 'Davao City', '2110', 1, NULL, NULL, NULL, NULL, '2026-07-26 09:10:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(11, 'FLPH-DEMO-0011', 11, 'shipped', 'Cash on delivery', NULL, 1824.00, 0.00, 0.00, 1824.00, '132 Rizal Street, Brgy. Poblacion', NULL, 'BARMM - Bangsamoro Autonomous Region', 'Jolo', '2221', 1, NULL, NULL, NULL, NULL, '2026-07-31 10:17:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(12, 'FLPH-DEMO-0012', 12, 'processing', 'QRPh', 'FLPH10', 129.00, 12.90, 99.00, 215.10, '144 Rizal Street, Brgy. Poblacion', 'Unit 112', 'Region I - Ilocos Region', 'Urdaneta', '2332', 1, NULL, NULL, NULL, NULL, '2026-08-05 11:24:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(13, 'FLPH-DEMO-0013', 1, 'paid', 'Credit or debit card', NULL, 1695.00, 0.00, 0.00, 1695.00, '156 Rizal Street, Brgy. Poblacion', NULL, 'Region IV-A - CALABARZON', 'Batangas City', '2443', 1, NULL, NULL, NULL, NULL, '2026-08-10 12:31:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(14, 'FLPH-DEMO-0014', 2, 'pending', 'Cash on delivery', NULL, 1824.00, 0.00, 0.00, 1824.00, '168 Rizal Street, Brgy. Poblacion', NULL, 'Region VI - Western Visayas', 'Roxas City', '2554', 1, NULL, NULL, NULL, NULL, '2026-08-15 13:38:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(15, 'FLPH-DEMO-0015', 3, 'cancelled', 'QRPh', NULL, 129.00, 0.00, 99.00, 228.00, '180 Rizal Street, Brgy. Poblacion', 'Unit 115', 'Region IX - Zamboanga Peninsula', 'Dapitan', '2665', 1, NULL, NULL, NULL, NULL, '2026-08-20 14:45:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(16, 'FLPH-DEMO-0016', 4, 'delivered', 'Credit or debit card', 'FLPH10', 1695.00, 169.50, 0.00, 1525.50, '192 Rizal Street, Brgy. Poblacion', NULL, 'Region XII - SOCCSKSARGEN', 'General Santos', '2776', 1, NULL, NULL, NULL, NULL, '2026-08-25 15:52:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(17, 'FLPH-DEMO-0017', 5, 'delivered', 'Cash on delivery', NULL, 1824.00, 0.00, 0.00, 1824.00, '204 Rizal Street, Brgy. Poblacion', NULL, 'NCR - National Capital Region', 'Pateros', '2887', 1, NULL, NULL, NULL, NULL, '2026-08-30 16:59:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(18, 'FLPH-DEMO-0018', 6, 'delivered', 'QRPh', NULL, 129.00, 0.00, 99.00, 228.00, '216 Rizal Street, Brgy. Poblacion', 'Unit 118', 'Region II - Cagayan Valley', 'Cauayan', '2998', 1, NULL, NULL, NULL, NULL, '2026-09-04 17:06:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(19, 'FLPH-DEMO-0019', 7, 'shipped', 'Credit or debit card', NULL, 1695.00, 0.00, 0.00, 1695.00, '228 Rizal Street, Brgy. Poblacion', NULL, 'Region IV-B - MIMAROPA', 'Boac', '3109', 1, NULL, NULL, NULL, NULL, '2026-09-09 18:13:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(20, 'FLPH-DEMO-0020', 8, 'processing', 'Cash on delivery', 'FLPH10', 1824.00, 182.40, 0.00, 1641.60, '240 Rizal Street, Brgy. Poblacion', NULL, 'Region VII - Central Visayas', 'Danao', '3220', 1, NULL, NULL, NULL, NULL, '2026-09-14 09:20:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(21, 'FLPH-DEMO-0021', 9, 'paid', 'QRPh', NULL, 129.00, 0.00, 99.00, 228.00, '252 Rizal Street, Brgy. Poblacion', 'Unit 121', 'Region X - Northern Mindanao', 'Iligan', '3331', 1, NULL, NULL, NULL, NULL, '2026-09-19 10:27:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(22, 'FLPH-DEMO-0022', 10, 'pending', 'Credit or debit card', NULL, 1695.00, 0.00, 0.00, 1695.00, '264 Rizal Street, Brgy. Poblacion', NULL, 'Region XIII - Caraga', 'Bislig', '3442', 1, NULL, NULL, NULL, NULL, '2026-09-24 11:34:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(23, 'FLPH-DEMO-0023', 11, 'cancelled', 'Cash on delivery', NULL, 1824.00, 0.00, 0.00, 1824.00, '276 Rizal Street, Brgy. Poblacion', NULL, 'CAR - Cordillera Administrative Region', 'Bontoc', '3553', 1, NULL, NULL, NULL, NULL, '2026-09-29 12:41:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(24, 'FLPH-DEMO-0024', 12, 'delivered', 'QRPh', 'FLPH10', 129.00, 12.90, 99.00, 215.10, '288 Rizal Street, Brgy. Poblacion', 'Unit 124', 'Region III - Central Luzon', 'Balanga', '3664', 1, NULL, NULL, NULL, NULL, '2026-10-04 13:48:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(25, 'FLPH-DEMO-0025', 1, 'delivered', 'Credit or debit card', NULL, 1695.00, 0.00, 0.00, 1695.00, '300 Rizal Street, Brgy. Poblacion', NULL, 'Region V - Bicol Region', 'Naga', '3775', 1, NULL, NULL, NULL, NULL, '2026-10-09 14:55:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(26, 'FLPH-DEMO-0026', 2, 'delivered', 'Cash on delivery', NULL, 1824.00, 0.00, 0.00, 1824.00, '312 Rizal Street, Brgy. Poblacion', NULL, 'Region VIII - Eastern Visayas', 'Ormoc', '3886', 1, NULL, NULL, NULL, NULL, '2026-10-14 15:02:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(27, 'FLPH-DEMO-0027', 3, 'shipped', 'QRPh', NULL, 129.00, 0.00, 99.00, 228.00, '324 Rizal Street, Brgy. Poblacion', 'Unit 127', 'Region XI - Davao Region', 'Digos', '3997', 1, NULL, NULL, NULL, NULL, '2026-10-19 16:09:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(28, 'FLPH-DEMO-0028', 4, 'processing', 'Credit or debit card', 'FLPH10', 1695.00, 169.50, 0.00, 1525.50, '336 Rizal Street, Brgy. Poblacion', NULL, 'BARMM - Bangsamoro Autonomous Region', 'Cotabato City', '4108', 1, NULL, NULL, NULL, NULL, '2026-10-24 17:16:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(29, 'FLPH-DEMO-0029', 5, 'paid', 'Cash on delivery', NULL, 1824.00, 0.00, 0.00, 1824.00, '348 Rizal Street, Brgy. Poblacion', NULL, 'Region I - Ilocos Region', 'Vigan', '4219', 1, NULL, NULL, NULL, NULL, '2026-10-29 18:23:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(30, 'FLPH-DEMO-0030', 6, 'pending', 'QRPh', NULL, 129.00, 0.00, 99.00, 228.00, '360 Rizal Street, Brgy. Poblacion', 'Unit 130', 'Region IV-A - CALABARZON', 'Santa Rosa', '4330', 1, NULL, NULL, NULL, NULL, '2026-11-03 09:30:00', '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(33, 'FLPH-TEST-0031', 6, 'delivered', 'QRPh', NULL, 129.00, 0.00, 0.00, 129.00, '101 Rizal Avenue, Brgy. Poblacion', NULL, 'Region IV-A - CALABARZON', 'Batangas City', '4200', 1, NULL, NULL, NULL, NULL, '2026-12-11 15:00:00', '2026-12-11 07:26:07', '2026-12-11 07:26:07');

-- --------------------------------------------------------

--
-- Table structure for table `order_addresses`
--

CREATE TABLE `order_addresses` (
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `address_type` enum('shipping','billing') NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` char(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `perfume_id` bigint(20) UNSIGNED DEFAULT NULL,
  `perfume_variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `perfume_name` varchar(120) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `size_label` varchar(20) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `unit_cost` decimal(10,2) DEFAULT NULL,
  `line_total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `perfume_id`, `perfume_variant_id`, `perfume_name`, `gender`, `size_label`, `quantity`, `unit_price`, `unit_cost`, `line_total`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 17, 'Legendary', 'him', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(2, 1, 13, 39, 'White Blanc', 'him', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(3, 2, 11, 33, 'Code Black', 'him', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(4, 2, 18, 52, 'Aqua de Citrus', 'him', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(5, 2, 25, 74, 'Happy Men', 'him', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(6, 3, 16, 46, 'Silver MT', 'him', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(7, 4, 21, 62, 'Scandal Men', 'him', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(8, 4, 28, 84, 'Sexybomb', 'her', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(9, 5, 26, 78, 'Royale', 'him', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(10, 5, 33, 97, 'Modern Princess', 'her', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(11, 5, 40, 119, 'Spellbound', 'her', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(12, 6, 31, 91, 'L’E Dole', 'her', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(13, 7, 36, 107, 'Purple', 'her', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(14, 7, 43, 129, 'GG Girl', 'her', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(15, 8, 41, 123, 'Peony Blush', 'her', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(16, 8, 48, 142, 'Happy Women', 'her', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(17, 8, 55, 164, 'Billieish', 'her', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(18, 9, 46, 136, 'Lady Damsel', 'her', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(19, 10, 51, 152, 'Miss Ari', 'her', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(20, 10, 58, 174, 'Amethyst', 'her', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(21, 11, 56, 168, 'Berry Goddess', 'her', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(22, 11, 63, 187, 'Sable Rose', 'all', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(23, 11, 70, 209, 'C. One', 'all', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(24, 12, 61, 181, 'Vanilla Powder', 'all', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(25, 13, 66, 197, 'Nectarine', 'all', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(26, 13, 73, 219, 'Baccarat', 'all', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(27, 14, 71, 213, 'Matcha Meditation', 'all', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(28, 14, 78, 232, 'Jardin Verde', 'all', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(29, 14, 3, 8, 'Homme Liberty', 'him', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(30, 15, 76, 226, 'Sundazed', 'all', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(31, 16, 81, 242, 'Another 13', 'all', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(32, 16, 6, 18, 'Legendary', 'him', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(33, 17, 4, 12, 'Myself', 'him', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(34, 17, 11, 31, 'Code Black', 'him', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(35, 17, 18, 53, 'Aqua de Citrus', 'him', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(36, 18, 9, 25, 'Ocean Blue', 'him', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(37, 19, 14, 41, 'Homme Eclat', 'him', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(38, 19, 21, 63, 'Scandal Men', 'him', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(39, 20, 19, 57, 'Stronger Intensely', 'him', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(40, 20, 26, 76, 'Royale', 'him', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(41, 20, 33, 98, 'Modern Princess', 'her', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(42, 21, 24, 70, 'Blueman', 'him', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(43, 22, 29, 86, 'Black Vanilla', 'her', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(44, 22, 36, 108, 'Purple', 'her', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(45, 23, 34, 102, 'Mar de Valaya', 'her', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(46, 23, 41, 121, 'Peony Blush', 'her', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(47, 23, 48, 143, 'Happy Women', 'her', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(48, 24, 39, 115, 'Lite Blue', 'her', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(49, 25, 44, 131, 'Chance Gold', 'her', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(50, 25, 51, 153, 'Miss Ari', 'her', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(51, 26, 49, 147, 'Rosa Delina', 'her', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(52, 26, 56, 166, 'Berry Goddess', 'her', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(53, 26, 63, 188, 'Sable Rose', 'all', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(54, 27, 54, 160, 'Moonlight', 'her', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(55, 28, 59, 176, 'Coral', 'her', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(56, 28, 66, 198, 'Nectarine', 'all', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(57, 29, 64, 192, 'Glossy You', 'all', '50ml', 3, 379.00, 170.00, 1137.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(58, 29, 71, 211, 'Matcha Meditation', 'all', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(59, 29, 78, 233, 'Jardin Verde', 'all', '30ml', 2, 279.00, 125.00, 558.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(60, 30, 69, 205, 'Fluid Silver', 'all', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-03 04:16:19', '2026-12-03 04:16:19'),
(63, 33, 1, 1, 'Mr Sport', 'him', '10ml', 1, 129.00, 58.00, 129.00, '2026-12-11 07:26:07', '2026-12-11 07:26:07');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `method` enum('qrph','card','cash_on_delivery') NOT NULL,
  `status` enum('pending','paid','failed','refunded','cancelled') NOT NULL DEFAULT 'pending',
  `amount` decimal(10,2) NOT NULL CHECK (`amount` >= 0),
  `provider_reference` varchar(191) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perfumes`
--

CREATE TABLE `perfumes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `inspired_by` varchar(180) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_best_seller` tinyint(1) NOT NULL DEFAULT 0,
  `is_new_arrival` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perfumes`
--

INSERT INTO `perfumes` (`id`, `name`, `slug`, `gender`, `inspired_by`, `image_path`, `description`, `is_best_seller`, `is_new_arrival`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Mr Sport', 'mr-sport', 'him', 'Ralph Lauren Polo Sport', '/images/mr-sport.webp', NULL, 0, 0, 1, '2026-12-03 04:15:30', '2026-12-03 04:15:30', NULL),
(2, 'Eroic', 'eroic', 'him', 'Versace Eros', '/images/eroic.webp', NULL, 0, 0, 1, '2026-12-03 04:15:30', '2026-12-03 04:15:30', NULL),
(3, 'Homme Liberty', 'homme-liberty', 'him', 'YSL L’Homme Libre', '/images/homme-liberty.webp', NULL, 0, 0, 1, '2026-12-03 04:15:30', '2026-12-03 04:15:30', NULL),
(4, 'Myself', 'myself', 'him', 'YSL MYSLF', '/images/myself.webp', NULL, 0, 0, 1, '2026-12-03 04:15:30', '2026-12-03 04:15:30', NULL),
(5, 'Y Men EDP', 'y-men-edp', 'him', 'YSL Y Eau de Parfum', '/images/y-men-edp.webp', NULL, 0, 0, 1, '2026-12-03 04:15:30', '2026-12-03 04:15:30', NULL),
(6, 'Legendary', 'legendary', 'him', 'Montblanc Legend', '/images/legendary.webp', NULL, 0, 0, 1, '2026-12-03 04:15:30', '2026-12-03 04:15:30', NULL),
(7, 'Victor', 'victor', 'him', 'Paco Rabanne Invictus', '/images/victor.webp', NULL, 0, 1, 1, '2026-12-03 04:15:30', '2026-12-03 04:15:30', NULL),
(8, 'Millionaire', 'millionaire', 'him', 'Paco Rabanne One Million', '/images/millionaire.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(9, 'Ocean Blue', 'ocean-blue', 'him', 'Ralph Lauren Polo Blue', '/images/ocean-blue.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(10, 'Ultramen', 'ultramen', 'him', 'Jean Paul Gaultier Ultra Male', '/images/ultramen.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(11, 'Code Black', 'code-black', 'him', 'Lacoste Black', '/images/code-black.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(12, 'Code Red', 'code-red', 'him', 'Lacoste Red', '/images/code-red.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(13, 'White Blanc', 'white-blanc', 'him', 'Lacoste White Blanc', '/images/white-blanc.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(14, 'Homme Eclat', 'homme-eclat', 'him', 'Lanvin Homme Eclat', '/images/homme-eclat.webp', NULL, 1, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(15, 'Le Imagination', 'le-imagination', 'him', 'Louis Vuitton Imagination', '/images/le-imagination.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(16, 'Silver MT', 'silver-mt', 'him', 'Creed Silver Mountain Water', '/images/silver-mt.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(17, 'Savage Man', 'savage-man', 'him', 'Dior Sauvage', '/images/savage-man.webp', NULL, 1, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(18, 'Aqua de Citrus', 'aqua-de-citrus', 'him', 'Giorgio Armani Acqua di Gio', '/images/aqua-de-citrus.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(19, 'Stronger Intensely', 'stronger-intensely', 'him', 'Giorgio Armani Stronger With You Intensely', '/images/stronger-intensely.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(20, 'The Boss', 'the-boss', 'him', 'Hugo Boss Bottled', '/images/the-boss.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(21, 'Scandal Men', 'scandal-men', 'him', 'Jean Paul Gaultier Scandal', '/images/scandal-men.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(22, 'Aquatic Marine', 'aquatic-marine', 'him', 'Bvlgari Aqva Marine', '/images/aquatic-marine.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(23, 'Extreme', 'extreme', 'him', 'Bvlgari Pour Homme Extreme', '/images/extreme.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(24, 'Blueman', 'blueman', 'him', 'Chanel Bleu de Chanel', '/images/blueman.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(25, 'Happy Men', 'happy-men', 'him', 'Clinique Happy Men', '/images/happy-men.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(26, 'Royale', 'royale', 'him', 'Creed Aventus', '/images/royale.webp', NULL, 0, 1, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(27, 'Floralbomb', 'floralbomb', 'her', 'Viktor & Rolf Flowerbomb', '/images/floralbomb.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(28, 'Sexybomb', 'sexybomb', 'her', 'Victoria’s Secret Bombshell', '/images/sexybomb.webp', NULL, 1, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(29, 'Black Vanilla', 'black-vanilla', 'her', 'YSL Black Opium', '/images/black-vanilla.webp', NULL, 1, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(30, 'Liberty', 'liberty', 'her', 'YSL Libre', '/images/liberty.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(31, 'L’E Dole', 'le-dole', 'her', 'Lancôme Idôle', '/images/l-e-dole.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(32, 'Eclat', 'eclat', 'her', 'Lanvin Éclat d’Arpège', '/images/eclat.webp', NULL, 1, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(33, 'Modern Princess', 'modern-princess', 'her', 'Lanvin Modern Princess', '/images/modern-princess.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(34, 'Mar de Valaya', 'mar-de-valaya', 'her', 'Parfums de Marly Valaya', '/images/mar-de-valaya.webp', NULL, 0, 1, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(35, 'Bright Crystal', 'bright-crystal', 'her', 'Versace Bright Crystal', '/images/bright-crystal.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(36, 'Purple', 'purple', 'her', 'Versace Dylan Purple', '/images/purple.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(37, 'Joy Adore', 'joy-adore', 'her', 'Dior J’adore', '/images/joy-adore.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(38, 'Miss Roses', 'miss-roses', 'her', 'Dior Miss Dior Roses', '/images/miss-roses.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(39, 'Lite Blue', 'lite-blue', 'her', 'Dolce & Gabbana Light Blue', '/images/lite-blue.webp', NULL, 0, 1, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(40, 'Spellbound', 'spellbound', 'her', 'Louis Vuitton Spell On You', '/images/spellbound.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(41, 'Peony Blush', 'peony-blush', 'her', 'Jo Malone Peony & Blush Suede', '/images/peony-blush.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(42, 'Crystalline', 'crystalline', 'her', 'Bvlgari Omnia Crystalline', '/images/crystalline.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(43, 'GG Girl', 'gg-girl', 'her', 'Carolina Herrera Good Girl', '/images/gg-girl.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(44, 'Chance Gold', 'chance-gold', 'her', 'Chanel Chance', '/images/chance-gold.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(45, 'Chance Pink', 'chance-pink', 'her', 'Chanel Chance Eau Tendre', '/images/chance-pink.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(46, 'Lady Damsel', 'lady-damsel', 'her', 'Chanel Coco Mademoiselle', '/images/lady-damsel.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(47, 'Khloe', 'khloe', 'her', 'Chloé Eau de Parfum', '/images/khloe.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(48, 'Happy Women', 'happy-women', 'her', 'Clinique Happy for Women', '/images/happy-women.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(49, 'Rosa Delina', 'rosa-delina', 'her', 'Parfums de Marly Delina', '/images/rosa-delina.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(50, 'Blooming Floral', 'blooming-floral', 'her', 'Dior Miss Dior Blooming Bouquet', '/images/blooming-floral.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(51, 'Miss Ari', 'miss-ari', 'her', 'Ariana Grande Ari', '/images/miss-ari.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(52, 'Cloud', 'cloud', 'her', 'Ariana Grande Cloud', '/images/cloud.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(53, 'Cloud Pink', 'cloud-pink', 'her', 'Ariana Grande Cloud Pink', '/images/cloud-pink.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(54, 'Moonlight', 'moonlight', 'her', 'Ariana Grande Moonlight', '/images/moonlight.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(55, 'Billieish', 'billieish', 'her', 'Billie Eilish Eilish', '/images/billieish.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(56, 'Berry Goddess', 'berry-goddess', 'her', 'Burberry Goddess', '/images/berry-goddess.webp', NULL, 0, 1, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(57, 'Weekend', 'weekend', 'her', 'Burberry Weekend for Women', '/images/weekend.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(58, 'Amethyst', 'amethyst', 'her', 'Bvlgari Omnia Amethyste', '/images/amethyst.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(59, 'Coral', 'coral', 'her', 'Bvlgari Omnia Coral', '/images/coral.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(60, 'Pistachio Gelato', 'pistachio-gelato', 'all', 'Kayali Yum Pistachio Gelato', '/images/pistachio-gelato.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(61, 'Vanilla Powder', 'vanilla-powder', 'all', 'Matiere Premiere Vanilla Powder', '/images/vanilla-powder.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(62, 'Apogee', 'apogee', 'all', 'Louis Vuitton Apogée', '/images/apogee.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(63, 'Sable Rose', 'sable-rose', 'all', 'Louis Vuitton Les Sables Roses', '/images/sable-rose.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(64, 'Glossy You', 'glossy-you', 'all', 'Glossier You', '/images/glossy-you.webp', NULL, 0, 0, 1, '2026-12-03 04:15:31', '2026-12-03 04:15:31', NULL),
(65, 'English Pear', 'english-pear', 'all', 'Jo Malone English Pear & Freesia', '/images/english-pear.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(66, 'Nectarine', 'nectarine', 'all', 'Jo Malone Nectarine Blossom & Honey', '/images/nectarine.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(67, 'Wild Bluebell', 'wild-bluebell', 'all', 'Jo Malone Wild Bluebell', '/images/wild-bluebell.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(68, 'Fluid Gold', 'fluid-gold', 'all', 'Maison Francis Kurkdjian Gentle Fluidity Gold', '/images/fluid-gold.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(69, 'Fluid Silver', 'fluid-silver', 'all', 'Maison Francis Kurkdjian Gentle Fluidity Silver', '/images/fluid-silver.webp', NULL, 1, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(70, 'C. One', 'c-one', 'all', 'Calvin Klein CK One', '/images/c-one.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(71, 'Matcha Meditation', 'matcha-meditation', 'all', 'Maison Margiela Replica Matcha Meditation', '/images/matcha-meditation.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(72, 'Lazy Sunday', 'lazy-sunday', 'all', 'Maison Margiela Replica Lazy Sunday Morning', '/images/lazy-sunday.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(73, 'Baccarat', 'baccarat', 'all', 'Maison Francis Kurkdjian Baccarat Rouge 540', '/images/baccarat.webp', NULL, 1, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(74, 'Blanch Clean', 'blanch-clean', 'all', 'Byredo Blanche', '/images/blanch-clean.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(75, 'Mojave Ghost', 'mojave-ghost', 'all', 'Byredo Mojave Ghost', '/images/mojave-ghost.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(76, 'Sundazed', 'sundazed', 'all', 'Byredo Sundazed', '/images/sundazed.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(77, 'El Papier', 'el-papier', 'all', 'Diptyque L’Eau Papier', '/images/el-papier.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(78, 'Jardin Verde', 'jardin-verde', 'all', 'Hermès Un Jardin sur le Toit', '/images/jardin-verde.webp', NULL, 0, 1, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(79, 'Poppy & Barley', 'poppy-barley', 'all', 'Jo Malone Poppy & Barley', '/images/poppy-and-barley.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(80, 'Woodsage', 'woodsage', 'all', 'Jo Malone Wood Sage & Sea Salt', '/images/woodsage.webp', NULL, 0, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(81, 'Another 13', 'another-13', 'all', 'Le Labo Another 13', '/images/another-13.webp', NULL, 1, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL),
(82, 'Santalwood', 'santalwood', 'all', 'Le Labo Santal 33', '/images/santalwood.webp', NULL, 1, 0, 1, '2026-12-03 04:15:32', '2026-12-03 04:15:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `perfume_scent_note`
--

CREATE TABLE `perfume_scent_note` (
  `perfume_id` bigint(20) UNSIGNED NOT NULL,
  `scent_note_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perfume_scent_note`
--

INSERT INTO `perfume_scent_note` (`perfume_id`, `scent_note_id`) VALUES
(1, 3),
(1, 4),
(1, 6),
(2, 6),
(2, 13),
(2, 14),
(3, 6),
(3, 12),
(3, 15),
(4, 5),
(4, 6),
(4, 15),
(5, 3),
(5, 6),
(5, 15),
(6, 3),
(6, 6),
(6, 15),
(7, 2),
(7, 6),
(7, 15),
(8, 1),
(8, 12),
(8, 13),
(9, 2),
(9, 3),
(9, 6),
(10, 3),
(10, 13),
(10, 14),
(11, 6),
(11, 12),
(11, 15),
(12, 4),
(12, 12),
(12, 15),
(13, 4),
(13, 6),
(13, 15),
(14, 3),
(14, 4),
(14, 6),
(15, 4),
(15, 12),
(15, 15),
(16, 4),
(16, 6),
(16, 9),
(17, 1),
(17, 4),
(17, 12),
(18, 2),
(18, 4),
(18, 6),
(19, 1),
(19, 12),
(19, 14),
(20, 7),
(20, 12),
(20, 15),
(21, 1),
(21, 8),
(21, 13),
(22, 2),
(22, 4),
(22, 6),
(23, 3),
(23, 4),
(23, 12),
(24, 3),
(24, 4),
(24, 15),
(25, 3),
(25, 4),
(25, 6),
(26, 6),
(26, 7),
(26, 15),
(27, 5),
(27, 11),
(27, 13),
(28, 5),
(28, 7),
(28, 13),
(29, 8),
(29, 13),
(29, 14),
(30, 3),
(30, 5),
(30, 14),
(31, 5),
(31, 10),
(31, 11),
(32, 5),
(32, 6),
(32, 9),
(33, 7),
(33, 8),
(33, 13),
(34, 5),
(34, 10),
(34, 11),
(35, 5),
(35, 6),
(35, 7),
(36, 5),
(36, 7),
(36, 13),
(37, 5),
(37, 6),
(37, 7),
(38, 4),
(38, 5),
(38, 6),
(39, 4),
(39, 6),
(39, 7),
(40, 5),
(40, 7),
(40, 11),
(41, 5),
(41, 7),
(41, 11),
(42, 5),
(42, 6),
(42, 9),
(43, 5),
(43, 8),
(43, 13),
(44, 5),
(44, 6),
(44, 11),
(45, 5),
(45, 7),
(45, 10),
(46, 1),
(46, 4),
(46, 5),
(47, 5),
(47, 6),
(47, 11),
(48, 4),
(48, 5),
(48, 7),
(49, 5),
(49, 7),
(49, 13),
(50, 5),
(50, 6),
(50, 11),
(51, 7),
(51, 10),
(51, 13),
(52, 8),
(52, 13),
(52, 14),
(53, 7),
(53, 10),
(53, 13),
(54, 5),
(54, 10),
(54, 13),
(55, 1),
(55, 13),
(55, 14),
(56, 3),
(56, 8),
(56, 14),
(57, 5),
(57, 6),
(57, 7),
(58, 5),
(58, 7),
(58, 11),
(59, 5),
(59, 6),
(59, 7),
(60, 8),
(60, 13),
(60, 14),
(61, 11),
(61, 13),
(61, 14),
(62, 5),
(62, 6),
(62, 10),
(63, 5),
(63, 12),
(63, 15),
(64, 1),
(64, 10),
(64, 12),
(65, 5),
(65, 6),
(65, 7),
(66, 5),
(66, 7),
(66, 13),
(67, 5),
(67, 6),
(67, 9),
(68, 1),
(68, 12),
(68, 14),
(69, 3),
(69, 10),
(69, 15),
(70, 4),
(70, 9),
(70, 10),
(71, 6),
(71, 9),
(71, 15),
(72, 5),
(72, 10),
(72, 11),
(73, 1),
(73, 13),
(73, 15),
(74, 5),
(74, 10),
(74, 11),
(75, 5),
(75, 10),
(75, 15),
(76, 4),
(76, 6),
(76, 13),
(77, 10),
(77, 11),
(77, 15),
(78, 6),
(78, 7),
(78, 9),
(79, 5),
(79, 9),
(79, 15),
(80, 2),
(80, 3),
(80, 15),
(81, 1),
(81, 10),
(81, 15),
(82, 12),
(82, 13),
(82, 15);

-- --------------------------------------------------------

--
-- Table structure for table `perfume_variants`
--

CREATE TABLE `perfume_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `perfume_id` bigint(20) UNSIGNED NOT NULL,
  `size_label` varchar(20) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `unit_cost` decimal(10,2) DEFAULT NULL,
  `stock_qty` int(10) UNSIGNED NOT NULL DEFAULT 50,
  `sku` varchar(60) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perfume_variants`
--

INSERT INTO `perfume_variants` (`id`, `perfume_id`, `size_label`, `price`, `unit_cost`, `stock_qty`, `sku`, `created_at`, `updated_at`) VALUES
(1, 1, '10ml', 129.00, 58.00, 50, 'FLPH-MRSPORT-10ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(2, 1, '30ml', 279.00, 125.00, 50, 'FLPH-MRSPORT-30ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(3, 1, '50ml', 379.00, 170.00, 50, 'FLPH-MRSPORT-50ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(4, 2, '10ml', 129.00, 58.00, 50, 'FLPH-EROIC-10ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(5, 2, '30ml', 279.00, 125.00, 50, 'FLPH-EROIC-30ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(6, 2, '50ml', 379.00, 170.00, 50, 'FLPH-EROIC-50ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(7, 3, '10ml', 129.00, 58.00, 50, 'FLPH-HOMMELIBERTY-10ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(8, 3, '30ml', 279.00, 125.00, 50, 'FLPH-HOMMELIBERTY-30ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(9, 3, '50ml', 379.00, 170.00, 50, 'FLPH-HOMMELIBERTY-50ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(10, 4, '10ml', 129.00, 58.00, 50, 'FLPH-MYSELF-10ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(11, 4, '30ml', 279.00, 125.00, 50, 'FLPH-MYSELF-30ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(12, 4, '50ml', 379.00, 170.00, 50, 'FLPH-MYSELF-50ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(13, 5, '10ml', 129.00, 58.00, 50, 'FLPH-YMENEDP-10ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(14, 5, '30ml', 279.00, 125.00, 50, 'FLPH-YMENEDP-30ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(15, 5, '50ml', 379.00, 170.00, 50, 'FLPH-YMENEDP-50ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(16, 6, '10ml', 129.00, 58.00, 50, 'FLPH-LEGENDARY-10ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(17, 6, '30ml', 279.00, 125.00, 50, 'FLPH-LEGENDARY-30ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(18, 6, '50ml', 379.00, 170.00, 50, 'FLPH-LEGENDARY-50ML', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(19, 7, '10ml', 129.00, 58.00, 50, 'FLPH-VICTOR-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(20, 7, '30ml', 279.00, 125.00, 50, 'FLPH-VICTOR-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(21, 7, '50ml', 379.00, 170.00, 50, 'FLPH-VICTOR-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(22, 8, '10ml', 129.00, 58.00, 50, 'FLPH-MILLIONAIRE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(23, 8, '30ml', 279.00, 125.00, 50, 'FLPH-MILLIONAIRE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(24, 8, '50ml', 379.00, 170.00, 50, 'FLPH-MILLIONAIRE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(25, 9, '10ml', 129.00, 58.00, 50, 'FLPH-OCEANBLUE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(26, 9, '30ml', 279.00, 125.00, 50, 'FLPH-OCEANBLUE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(27, 9, '50ml', 379.00, 170.00, 50, 'FLPH-OCEANBLUE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(28, 10, '10ml', 129.00, 58.00, 50, 'FLPH-ULTRAMEN-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(29, 10, '30ml', 279.00, 125.00, 50, 'FLPH-ULTRAMEN-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(30, 10, '50ml', 379.00, 170.00, 50, 'FLPH-ULTRAMEN-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(31, 11, '10ml', 129.00, 58.00, 50, 'FLPH-CODEBLACK-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(32, 11, '30ml', 279.00, 125.00, 50, 'FLPH-CODEBLACK-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(33, 11, '50ml', 379.00, 170.00, 50, 'FLPH-CODEBLACK-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(34, 12, '10ml', 129.00, 58.00, 50, 'FLPH-CODERED-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(35, 12, '30ml', 279.00, 125.00, 50, 'FLPH-CODERED-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(36, 12, '50ml', 379.00, 170.00, 50, 'FLPH-CODERED-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(37, 13, '10ml', 129.00, 58.00, 50, 'FLPH-WHITEBLANC-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(38, 13, '30ml', 279.00, 125.00, 50, 'FLPH-WHITEBLANC-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(39, 13, '50ml', 379.00, 170.00, 50, 'FLPH-WHITEBLANC-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(40, 14, '10ml', 129.00, 58.00, 50, 'FLPH-HOMMEECLAT-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(41, 14, '30ml', 279.00, 125.00, 50, 'FLPH-HOMMEECLAT-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(42, 14, '50ml', 379.00, 170.00, 50, 'FLPH-HOMMEECLAT-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(43, 15, '10ml', 129.00, 58.00, 50, 'FLPH-LEIMAGINATION-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(44, 15, '30ml', 279.00, 125.00, 50, 'FLPH-LEIMAGINATION-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(45, 15, '50ml', 379.00, 170.00, 50, 'FLPH-LEIMAGINATION-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(46, 16, '10ml', 129.00, 58.00, 50, 'FLPH-SILVERMT-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(47, 16, '30ml', 279.00, 125.00, 50, 'FLPH-SILVERMT-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(48, 16, '50ml', 379.00, 170.00, 50, 'FLPH-SILVERMT-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(49, 17, '10ml', 129.00, 58.00, 50, 'FLPH-SAVAGEMAN-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(50, 17, '30ml', 279.00, 125.00, 50, 'FLPH-SAVAGEMAN-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(51, 17, '50ml', 379.00, 170.00, 50, 'FLPH-SAVAGEMAN-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(52, 18, '10ml', 129.00, 58.00, 50, 'FLPH-AQUADECITRUS-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(53, 18, '30ml', 279.00, 125.00, 50, 'FLPH-AQUADECITRUS-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(54, 18, '50ml', 379.00, 170.00, 50, 'FLPH-AQUADECITRUS-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(55, 19, '10ml', 129.00, 58.00, 50, 'FLPH-STRONGERINTENSELY-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(56, 19, '30ml', 279.00, 125.00, 50, 'FLPH-STRONGERINTENSELY-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(57, 19, '50ml', 379.00, 170.00, 50, 'FLPH-STRONGERINTENSELY-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(58, 20, '10ml', 129.00, 58.00, 50, 'FLPH-THEBOSS-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(59, 20, '30ml', 279.00, 125.00, 50, 'FLPH-THEBOSS-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(60, 20, '50ml', 379.00, 170.00, 50, 'FLPH-THEBOSS-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(61, 21, '10ml', 129.00, 58.00, 50, 'FLPH-SCANDALMEN-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(62, 21, '30ml', 279.00, 125.00, 50, 'FLPH-SCANDALMEN-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(63, 21, '50ml', 379.00, 170.00, 50, 'FLPH-SCANDALMEN-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(64, 22, '10ml', 129.00, 58.00, 50, 'FLPH-AQUATICMARINE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(65, 22, '30ml', 279.00, 125.00, 50, 'FLPH-AQUATICMARINE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(66, 22, '50ml', 379.00, 170.00, 50, 'FLPH-AQUATICMARINE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(67, 23, '10ml', 129.00, 58.00, 50, 'FLPH-EXTREME-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(68, 23, '30ml', 279.00, 125.00, 50, 'FLPH-EXTREME-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(69, 23, '50ml', 379.00, 170.00, 50, 'FLPH-EXTREME-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(70, 24, '10ml', 129.00, 58.00, 50, 'FLPH-BLUEMAN-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(71, 24, '30ml', 279.00, 125.00, 50, 'FLPH-BLUEMAN-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(72, 24, '50ml', 379.00, 170.00, 50, 'FLPH-BLUEMAN-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(73, 25, '10ml', 129.00, 58.00, 50, 'FLPH-HAPPYMEN-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(74, 25, '30ml', 279.00, 125.00, 50, 'FLPH-HAPPYMEN-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(75, 25, '50ml', 379.00, 170.00, 50, 'FLPH-HAPPYMEN-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(76, 26, '10ml', 129.00, 58.00, 50, 'FLPH-ROYALE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(77, 26, '30ml', 279.00, 125.00, 50, 'FLPH-ROYALE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(78, 26, '50ml', 379.00, 170.00, 50, 'FLPH-ROYALE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(79, 27, '10ml', 129.00, 58.00, 50, 'FLPH-FLORALBOMB-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(80, 27, '30ml', 279.00, 125.00, 50, 'FLPH-FLORALBOMB-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(81, 27, '50ml', 379.00, 170.00, 50, 'FLPH-FLORALBOMB-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(82, 28, '10ml', 129.00, 58.00, 50, 'FLPH-SEXYBOMB-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(83, 28, '30ml', 279.00, 125.00, 50, 'FLPH-SEXYBOMB-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(84, 28, '50ml', 379.00, 170.00, 50, 'FLPH-SEXYBOMB-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(85, 29, '10ml', 129.00, 58.00, 50, 'FLPH-BLACKVANILLA-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(86, 29, '30ml', 279.00, 125.00, 50, 'FLPH-BLACKVANILLA-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(87, 29, '50ml', 379.00, 170.00, 50, 'FLPH-BLACKVANILLA-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(88, 30, '10ml', 129.00, 58.00, 50, 'FLPH-LIBERTY-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(89, 30, '30ml', 279.00, 125.00, 50, 'FLPH-LIBERTY-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(90, 30, '50ml', 379.00, 170.00, 50, 'FLPH-LIBERTY-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(91, 31, '10ml', 129.00, 58.00, 50, 'FLPH-LEDOLE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(92, 31, '30ml', 279.00, 125.00, 50, 'FLPH-LEDOLE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(93, 31, '50ml', 379.00, 170.00, 50, 'FLPH-LEDOLE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(94, 32, '10ml', 129.00, 58.00, 50, 'FLPH-ECLAT-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(95, 32, '30ml', 279.00, 125.00, 50, 'FLPH-ECLAT-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(96, 32, '50ml', 379.00, 170.00, 50, 'FLPH-ECLAT-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(97, 33, '10ml', 129.00, 58.00, 50, 'FLPH-MODERNPRINCESS-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(98, 33, '30ml', 279.00, 125.00, 50, 'FLPH-MODERNPRINCESS-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(99, 33, '50ml', 379.00, 170.00, 50, 'FLPH-MODERNPRINCESS-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(100, 34, '10ml', 129.00, 58.00, 50, 'FLPH-MARDEVALAYA-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(101, 34, '30ml', 279.00, 125.00, 50, 'FLPH-MARDEVALAYA-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(102, 34, '50ml', 379.00, 170.00, 50, 'FLPH-MARDEVALAYA-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(103, 35, '10ml', 129.00, 58.00, 50, 'FLPH-BRIGHTCRYSTAL-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(104, 35, '30ml', 279.00, 125.00, 50, 'FLPH-BRIGHTCRYSTAL-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(105, 35, '50ml', 379.00, 170.00, 50, 'FLPH-BRIGHTCRYSTAL-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(106, 36, '10ml', 129.00, 58.00, 50, 'FLPH-PURPLE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(107, 36, '30ml', 279.00, 125.00, 50, 'FLPH-PURPLE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(108, 36, '50ml', 379.00, 170.00, 50, 'FLPH-PURPLE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(109, 37, '10ml', 129.00, 58.00, 50, 'FLPH-JOYADORE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(110, 37, '30ml', 279.00, 125.00, 50, 'FLPH-JOYADORE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(111, 37, '50ml', 379.00, 170.00, 50, 'FLPH-JOYADORE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(112, 38, '10ml', 129.00, 58.00, 50, 'FLPH-MISSROSES-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(113, 38, '30ml', 279.00, 125.00, 50, 'FLPH-MISSROSES-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(114, 38, '50ml', 379.00, 170.00, 50, 'FLPH-MISSROSES-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(115, 39, '10ml', 129.00, 58.00, 50, 'FLPH-LITEBLUE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(116, 39, '30ml', 279.00, 125.00, 50, 'FLPH-LITEBLUE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(117, 39, '50ml', 379.00, 170.00, 50, 'FLPH-LITEBLUE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(118, 40, '10ml', 129.00, 58.00, 50, 'FLPH-SPELLBOUND-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(119, 40, '30ml', 279.00, 125.00, 50, 'FLPH-SPELLBOUND-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(120, 40, '50ml', 379.00, 170.00, 50, 'FLPH-SPELLBOUND-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(121, 41, '10ml', 129.00, 58.00, 50, 'FLPH-PEONYBLUSH-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(122, 41, '30ml', 279.00, 125.00, 50, 'FLPH-PEONYBLUSH-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(123, 41, '50ml', 379.00, 170.00, 50, 'FLPH-PEONYBLUSH-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(124, 42, '10ml', 129.00, 58.00, 50, 'FLPH-CRYSTALLINE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(125, 42, '30ml', 279.00, 125.00, 50, 'FLPH-CRYSTALLINE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(126, 42, '50ml', 379.00, 170.00, 50, 'FLPH-CRYSTALLINE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(127, 43, '10ml', 129.00, 58.00, 50, 'FLPH-GGGIRL-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(128, 43, '30ml', 279.00, 125.00, 50, 'FLPH-GGGIRL-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(129, 43, '50ml', 379.00, 170.00, 50, 'FLPH-GGGIRL-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(130, 44, '10ml', 129.00, 58.00, 50, 'FLPH-CHANCEGOLD-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(131, 44, '30ml', 279.00, 125.00, 50, 'FLPH-CHANCEGOLD-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(132, 44, '50ml', 379.00, 170.00, 50, 'FLPH-CHANCEGOLD-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(133, 45, '10ml', 129.00, 58.00, 50, 'FLPH-CHANCEPINK-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(134, 45, '30ml', 279.00, 125.00, 50, 'FLPH-CHANCEPINK-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(135, 45, '50ml', 379.00, 170.00, 50, 'FLPH-CHANCEPINK-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(136, 46, '10ml', 129.00, 58.00, 50, 'FLPH-LADYDAMSEL-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(137, 46, '30ml', 279.00, 125.00, 50, 'FLPH-LADYDAMSEL-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(138, 46, '50ml', 379.00, 170.00, 50, 'FLPH-LADYDAMSEL-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(139, 47, '10ml', 129.00, 58.00, 50, 'FLPH-KHLOE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(140, 47, '30ml', 279.00, 125.00, 50, 'FLPH-KHLOE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(141, 47, '50ml', 379.00, 170.00, 50, 'FLPH-KHLOE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(142, 48, '10ml', 129.00, 58.00, 50, 'FLPH-HAPPYWOMEN-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(143, 48, '30ml', 279.00, 125.00, 50, 'FLPH-HAPPYWOMEN-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(144, 48, '50ml', 379.00, 170.00, 50, 'FLPH-HAPPYWOMEN-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(145, 49, '10ml', 129.00, 58.00, 50, 'FLPH-ROSADELINA-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(146, 49, '30ml', 279.00, 125.00, 50, 'FLPH-ROSADELINA-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(147, 49, '50ml', 379.00, 170.00, 50, 'FLPH-ROSADELINA-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(148, 50, '10ml', 129.00, 58.00, 50, 'FLPH-BLOOMINGFLORAL-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(149, 50, '30ml', 279.00, 125.00, 50, 'FLPH-BLOOMINGFLORAL-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(150, 50, '50ml', 379.00, 170.00, 50, 'FLPH-BLOOMINGFLORAL-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(151, 51, '10ml', 129.00, 58.00, 50, 'FLPH-MISSARI-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(152, 51, '30ml', 279.00, 125.00, 50, 'FLPH-MISSARI-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(153, 51, '50ml', 379.00, 170.00, 50, 'FLPH-MISSARI-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(154, 52, '10ml', 129.00, 58.00, 50, 'FLPH-CLOUD-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(155, 52, '30ml', 279.00, 125.00, 50, 'FLPH-CLOUD-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(156, 52, '50ml', 379.00, 170.00, 50, 'FLPH-CLOUD-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(157, 53, '10ml', 129.00, 58.00, 50, 'FLPH-CLOUDPINK-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(158, 53, '30ml', 279.00, 125.00, 50, 'FLPH-CLOUDPINK-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(159, 53, '50ml', 379.00, 170.00, 50, 'FLPH-CLOUDPINK-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(160, 54, '10ml', 129.00, 58.00, 50, 'FLPH-MOONLIGHT-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(161, 54, '30ml', 279.00, 125.00, 50, 'FLPH-MOONLIGHT-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(162, 54, '50ml', 379.00, 170.00, 50, 'FLPH-MOONLIGHT-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(163, 55, '10ml', 129.00, 58.00, 50, 'FLPH-BILLIEISH-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(164, 55, '30ml', 279.00, 125.00, 50, 'FLPH-BILLIEISH-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(165, 55, '50ml', 379.00, 170.00, 50, 'FLPH-BILLIEISH-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(166, 56, '10ml', 129.00, 58.00, 50, 'FLPH-BERRYGODDESS-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(167, 56, '30ml', 279.00, 125.00, 50, 'FLPH-BERRYGODDESS-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(168, 56, '50ml', 379.00, 170.00, 50, 'FLPH-BERRYGODDESS-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(169, 57, '10ml', 129.00, 58.00, 50, 'FLPH-WEEKEND-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(170, 57, '30ml', 279.00, 125.00, 50, 'FLPH-WEEKEND-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(171, 57, '50ml', 379.00, 170.00, 50, 'FLPH-WEEKEND-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(172, 58, '10ml', 129.00, 58.00, 50, 'FLPH-AMETHYST-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(173, 58, '30ml', 279.00, 125.00, 50, 'FLPH-AMETHYST-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(174, 58, '50ml', 379.00, 170.00, 50, 'FLPH-AMETHYST-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(175, 59, '10ml', 129.00, 58.00, 50, 'FLPH-CORAL-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(176, 59, '30ml', 279.00, 125.00, 50, 'FLPH-CORAL-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(177, 59, '50ml', 379.00, 170.00, 50, 'FLPH-CORAL-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(178, 60, '10ml', 129.00, 58.00, 50, 'FLPH-PISTACHIOGELATO-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(179, 60, '30ml', 279.00, 125.00, 50, 'FLPH-PISTACHIOGELATO-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(180, 60, '50ml', 379.00, 170.00, 50, 'FLPH-PISTACHIOGELATO-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(181, 61, '10ml', 129.00, 58.00, 50, 'FLPH-VANILLAPOWDER-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(182, 61, '30ml', 279.00, 125.00, 50, 'FLPH-VANILLAPOWDER-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(183, 61, '50ml', 379.00, 170.00, 50, 'FLPH-VANILLAPOWDER-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(184, 62, '10ml', 129.00, 58.00, 50, 'FLPH-APOGEE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(185, 62, '30ml', 279.00, 125.00, 50, 'FLPH-APOGEE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(186, 62, '50ml', 379.00, 170.00, 50, 'FLPH-APOGEE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(187, 63, '10ml', 129.00, 58.00, 50, 'FLPH-SABLEROSE-10ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(188, 63, '30ml', 279.00, 125.00, 50, 'FLPH-SABLEROSE-30ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(189, 63, '50ml', 379.00, 170.00, 50, 'FLPH-SABLEROSE-50ML', '2026-12-03 04:15:31', '2026-12-03 04:15:31'),
(190, 64, '10ml', 129.00, 58.00, 50, 'FLPH-GLOSSYYOU-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(191, 64, '30ml', 279.00, 125.00, 50, 'FLPH-GLOSSYYOU-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(192, 64, '50ml', 379.00, 170.00, 50, 'FLPH-GLOSSYYOU-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(193, 65, '10ml', 129.00, 58.00, 50, 'FLPH-ENGLISHPEAR-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(194, 65, '30ml', 279.00, 125.00, 50, 'FLPH-ENGLISHPEAR-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(195, 65, '50ml', 379.00, 170.00, 50, 'FLPH-ENGLISHPEAR-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(196, 66, '10ml', 129.00, 58.00, 50, 'FLPH-NECTARINE-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(197, 66, '30ml', 279.00, 125.00, 50, 'FLPH-NECTARINE-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(198, 66, '50ml', 379.00, 170.00, 50, 'FLPH-NECTARINE-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(199, 67, '10ml', 129.00, 58.00, 50, 'FLPH-WILDBLUEBELL-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(200, 67, '30ml', 279.00, 125.00, 50, 'FLPH-WILDBLUEBELL-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(201, 67, '50ml', 379.00, 170.00, 50, 'FLPH-WILDBLUEBELL-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(202, 68, '10ml', 129.00, 58.00, 50, 'FLPH-FLUIDGOLD-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(203, 68, '30ml', 279.00, 125.00, 50, 'FLPH-FLUIDGOLD-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(204, 68, '50ml', 379.00, 170.00, 50, 'FLPH-FLUIDGOLD-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(205, 69, '10ml', 129.00, 58.00, 50, 'FLPH-FLUIDSILVER-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(206, 69, '30ml', 279.00, 125.00, 50, 'FLPH-FLUIDSILVER-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(207, 69, '50ml', 379.00, 170.00, 50, 'FLPH-FLUIDSILVER-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(208, 70, '10ml', 129.00, 58.00, 50, 'FLPH-CONE-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(209, 70, '30ml', 279.00, 125.00, 50, 'FLPH-CONE-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(210, 70, '50ml', 379.00, 170.00, 50, 'FLPH-CONE-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(211, 71, '10ml', 129.00, 58.00, 50, 'FLPH-MATCHAMEDITATION-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(212, 71, '30ml', 279.00, 125.00, 50, 'FLPH-MATCHAMEDITATION-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(213, 71, '50ml', 379.00, 170.00, 50, 'FLPH-MATCHAMEDITATION-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(214, 72, '10ml', 129.00, 58.00, 50, 'FLPH-LAZYSUNDAY-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(215, 72, '30ml', 279.00, 125.00, 50, 'FLPH-LAZYSUNDAY-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(216, 72, '50ml', 379.00, 170.00, 50, 'FLPH-LAZYSUNDAY-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(217, 73, '10ml', 129.00, 58.00, 50, 'FLPH-BACCARAT-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(218, 73, '30ml', 279.00, 125.00, 50, 'FLPH-BACCARAT-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(219, 73, '50ml', 379.00, 170.00, 50, 'FLPH-BACCARAT-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(220, 74, '10ml', 129.00, 58.00, 50, 'FLPH-BLANCHCLEAN-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(221, 74, '30ml', 279.00, 125.00, 50, 'FLPH-BLANCHCLEAN-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(222, 74, '50ml', 379.00, 170.00, 50, 'FLPH-BLANCHCLEAN-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(223, 75, '10ml', 129.00, 58.00, 50, 'FLPH-MOJAVEGHOST-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(224, 75, '30ml', 279.00, 125.00, 50, 'FLPH-MOJAVEGHOST-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(225, 75, '50ml', 379.00, 170.00, 50, 'FLPH-MOJAVEGHOST-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(226, 76, '10ml', 129.00, 58.00, 50, 'FLPH-SUNDAZED-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(227, 76, '30ml', 279.00, 125.00, 50, 'FLPH-SUNDAZED-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(228, 76, '50ml', 379.00, 170.00, 50, 'FLPH-SUNDAZED-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(229, 77, '10ml', 129.00, 58.00, 50, 'FLPH-ELPAPIER-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(230, 77, '30ml', 279.00, 125.00, 50, 'FLPH-ELPAPIER-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(231, 77, '50ml', 379.00, 170.00, 50, 'FLPH-ELPAPIER-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(232, 78, '10ml', 129.00, 58.00, 50, 'FLPH-JARDINVERDE-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(233, 78, '30ml', 279.00, 125.00, 50, 'FLPH-JARDINVERDE-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(234, 78, '50ml', 379.00, 170.00, 50, 'FLPH-JARDINVERDE-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(235, 79, '10ml', 129.00, 58.00, 50, 'FLPH-POPPYBARLEY-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(236, 79, '30ml', 279.00, 125.00, 50, 'FLPH-POPPYBARLEY-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(237, 79, '50ml', 379.00, 170.00, 50, 'FLPH-POPPYBARLEY-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(238, 80, '10ml', 129.00, 58.00, 50, 'FLPH-WOODSAGE-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(239, 80, '30ml', 279.00, 125.00, 50, 'FLPH-WOODSAGE-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(240, 80, '50ml', 379.00, 170.00, 50, 'FLPH-WOODSAGE-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(241, 81, '10ml', 129.00, 58.00, 50, 'FLPH-ANOTHER13-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(242, 81, '30ml', 279.00, 125.00, 50, 'FLPH-ANOTHER13-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(243, 81, '50ml', 379.00, 170.00, 50, 'FLPH-ANOTHER13-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(244, 82, '10ml', 129.00, 58.00, 50, 'FLPH-SANTALWOOD-10ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(245, 82, '30ml', 279.00, 125.00, 50, 'FLPH-SANTALWOOD-30ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32'),
(246, 82, '50ml', 379.00, 170.00, 50, 'FLPH-SANTALWOOD-50ML', '2026-12-03 04:15:32', '2026-12-03 04:15:32');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `inspired_by` varchar(200) NOT NULL,
  `audience` enum('him','her','all') NOT NULL,
  `image_url` varchar(1000) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `inspired_by`, `audience`, `image_url`, `is_active`) VALUES
(1, 'Mr Sport', 'Ralph Lauren Polo Sport', 'him', '/images/mr-sport.webp', 1),
(2, 'Eroic', 'Versace Eros', 'him', '/images/eroic.webp', 1),
(3, 'Homme Liberty', 'YSL L’Homme Libre', 'him', '/images/homme-liberty.webp', 1),
(4, 'Myself', 'YSL MYSLF', 'him', '/images/myself.webp', 1),
(5, 'Y Men EDP', 'YSL Y Eau de Parfum', 'him', '/images/y-men-edp.webp', 1),
(6, 'Legendary', 'Montblanc Legend', 'him', '/images/legendary.webp', 1),
(7, 'Victor', 'Paco Rabanne Invictus', 'him', '/images/victor.webp', 1),
(8, 'Millionaire', 'Paco Rabanne One Million', 'him', '/images/millionaire.webp', 1),
(9, 'Ocean Blue', 'Ralph Lauren Polo Blue', 'him', '/images/ocean-blue.webp', 1),
(10, 'Ultramen', 'Jean Paul Gaultier Ultra Male', 'him', '/images/ultramen.webp', 1),
(11, 'Code Black', 'Lacoste Black', 'him', '/images/code-black.webp', 1),
(12, 'Code Red', 'Lacoste Red', 'him', '/images/code-red.webp', 1),
(13, 'White Blanc', 'Lacoste White Blanc', 'him', '/images/white-blanc.webp', 1),
(14, 'Homme Eclat', 'Lanvin Homme Eclat', 'him', '/images/homme-eclat.webp', 1),
(15, 'Le Imagination', 'Louis Vuitton Imagination', 'him', '/images/le-imagination.webp', 1),
(16, 'Silver MT', 'Creed Silver Mountain Water', 'him', '/images/silver-mt.webp', 1),
(17, 'Savage Man', 'Dior Sauvage', 'him', '/images/savage-man.webp', 1),
(18, 'Aqua de Citrus', 'Giorgio Armani Acqua di Gio', 'him', '/images/aqua-de-citrus.webp', 1),
(19, 'Stronger Intensely', 'Giorgio Armani Stronger With You Intensely', 'him', '/images/stronger-intensely.webp', 1),
(20, 'The Boss', 'Hugo Boss Bottled', 'him', '/images/the-boss.webp', 1),
(21, 'Scandal Men', 'Jean Paul Gaultier Scandal', 'him', '/images/scandal-men.webp', 1),
(22, 'Aquatic Marine', 'Bvlgari Aqva Marine', 'him', '/images/aquatic-marine.webp', 1),
(23, 'Extreme', 'Bvlgari Pour Homme Extreme', 'him', '/images/extreme.webp', 1),
(24, 'Blueman', 'Chanel Bleu de Chanel', 'him', '/images/blueman.webp', 1),
(25, 'Happy Men', 'Clinique Happy Men', 'him', '/images/happy-men.webp', 1),
(26, 'Royale', 'Creed Aventus', 'him', '/images/royale.webp', 1),
(27, 'Floralbomb', 'Viktor & Rolf Flowerbomb', 'her', '/images/floralbomb.webp', 1),
(28, 'Sexybomb', 'Victoria’s Secret Bombshell', 'her', '/images/sexybomb.webp', 1),
(29, 'Black Vanilla', 'YSL Black Opium', 'her', '/images/black-vanilla.webp', 1),
(30, 'Liberty', 'YSL Libre', 'her', '/images/liberty.webp', 1),
(31, 'L’E Dole', 'Lancôme Idôle', 'her', '/images/l-e-dole.webp', 1),
(32, 'Eclat', 'Lanvin Éclat d’Arpège', 'her', '/images/eclat.webp', 1),
(33, 'Modern Princess', 'Lanvin Modern Princess', 'her', '/images/modern-princess.webp', 1),
(34, 'Mar de Valaya', 'Parfums de Marly Valaya', 'her', '/images/mar-de-valaya.webp', 1),
(35, 'Bright Crystal', 'Versace Bright Crystal', 'her', '/images/bright-crystal.webp', 1),
(36, 'Purple', 'Versace Dylan Purple', 'her', '/images/purple.webp', 1),
(37, 'Joy Adore', 'Dior J’adore', 'her', '/images/joy-adore.webp', 1),
(38, 'Miss Roses', 'Dior Miss Dior Roses', 'her', '/images/miss-roses.webp', 1),
(39, 'Lite Blue', 'Dolce & Gabbana Light Blue', 'her', '/images/lite-blue.webp', 1),
(40, 'Spellbound', 'Louis Vuitton Spell On You', 'her', '/images/spellbound.webp', 1),
(41, 'Peony Blush', 'Jo Malone Peony & Blush Suede', 'her', '/images/peony-blush.webp', 1),
(42, 'Crystalline', 'Bvlgari Omnia Crystalline', 'her', '/images/crystalline.webp', 1),
(43, 'GG Girl', 'Carolina Herrera Good Girl', 'her', '/images/gg-girl.webp', 1),
(44, 'Chance Gold', 'Chanel Chance', 'her', '/images/chance-gold.webp', 1),
(45, 'Chance Pink', 'Chanel Chance Eau Tendre', 'her', '/images/chance-pink.webp', 1),
(46, 'Lady Damsel', 'Chanel Coco Mademoiselle', 'her', '/images/lady-damsel.webp', 1),
(47, 'Khloe', 'Chloé Eau de Parfum', 'her', '/images/khloe.webp', 1),
(48, 'Happy Women', 'Clinique Happy for Women', 'her', '/images/happy-women.webp', 1),
(49, 'Rosa Delina', 'Parfums de Marly Delina', 'her', '/images/rosa-delina.webp', 1),
(50, 'Blooming Floral', 'Dior Miss Dior Blooming Bouquet', 'her', '/images/blooming-floral.webp', 1),
(51, 'Miss Ari', 'Ariana Grande Ari', 'her', '/images/miss-ari.webp', 1),
(52, 'Cloud', 'Ariana Grande Cloud', 'her', '/images/cloud.webp', 1),
(53, 'Cloud Pink', 'Ariana Grande Cloud Pink', 'her', '/images/cloud-pink.webp', 1),
(54, 'Moonlight', 'Ariana Grande Moonlight', 'her', '/images/moonlight.webp', 1),
(55, 'Billieish', 'Billie Eilish Eilish', 'her', '/images/billieish.webp', 1),
(56, 'Berry Goddess', 'Burberry Goddess', 'her', '/images/berry-goddess.webp', 1),
(57, 'Weekend', 'Burberry Weekend for Women', 'her', '/images/weekend.webp', 1),
(58, 'Amethyst', 'Bvlgari Omnia Amethyste', 'her', '/images/amethyst.webp', 1),
(59, 'Coral', 'Bvlgari Omnia Coral', 'her', '/images/coral.webp', 1),
(60, 'Pistachio Gelato', 'Kayali Yum Pistachio Gelato', 'all', '/images/pistachio-gelato.webp', 1),
(61, 'Vanilla Powder', 'Matiere Premiere Vanilla Powder', 'all', '/images/vanilla-powder.webp', 1),
(62, 'Apogee', 'Louis Vuitton Apogée', 'all', '/images/apogee.webp', 1),
(63, 'Sable Rose', 'Louis Vuitton Les Sables Roses', 'all', '/images/sable-rose.webp', 1),
(64, 'Glossy You', 'Glossier You', 'all', '/images/glossy-you.webp', 1),
(65, 'English Pear', 'Jo Malone English Pear & Freesia', 'all', '/images/english-pear.webp', 1),
(66, 'Nectarine', 'Jo Malone Nectarine Blossom & Honey', 'all', '/images/nectarine.webp', 1),
(67, 'Wild Bluebell', 'Jo Malone Wild Bluebell', 'all', '/images/wild-bluebell.webp', 1),
(68, 'Fluid Gold', 'Maison Francis Kurkdjian Gentle Fluidity Gold', 'all', '/images/fluid-gold.webp', 1),
(69, 'Fluid Silver', 'Maison Francis Kurkdjian Gentle Fluidity Silver', 'all', '/images/fluid-silver.webp', 1),
(70, 'C. One', 'Calvin Klein CK One', 'all', '/images/c-one.webp', 1),
(71, 'Matcha Meditation', 'Maison Margiela Replica Matcha Meditation', 'all', '/images/matcha-meditation.webp', 1),
(72, 'Lazy Sunday', 'Maison Margiela Replica Lazy Sunday Morning', 'all', '/images/lazy-sunday.webp', 1),
(73, 'Baccarat', 'Maison Francis Kurkdjian Baccarat Rouge 540', 'all', '/images/baccarat.webp', 1),
(74, 'Blanch Clean', 'Byredo Blanche', 'all', '/images/blanch-clean.webp', 1),
(75, 'Mojave Ghost', 'Byredo Mojave Ghost', 'all', '/images/mojave-ghost.webp', 1),
(76, 'Sundazed', 'Byredo Sundazed', 'all', '/images/sundazed.webp', 1),
(77, 'El Papier', 'Diptyque L’Eau Papier', 'all', '/images/el-papier.webp', 1),
(78, 'Jardin Verde', 'Hermès Un Jardin sur le Toit', 'all', '/images/jardin-verde.webp', 1),
(79, 'Poppy & Barley', 'Jo Malone Poppy & Barley', 'all', '/images/poppy-and-barley.webp', 1),
(80, 'Woodsage', 'Jo Malone Wood Sage & Sea Salt', 'all', '/images/woodsage.webp', 1),
(81, 'Another 13', 'Le Labo Another 13', 'all', '/images/another-13.webp', 1),
(82, 'Santalwood', 'Le Labo Santal 33', 'all', '/images/santalwood.webp', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_scent_notes`
--

CREATE TABLE `product_scent_notes` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `scent_note_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_scent_notes`
--

INSERT INTO `product_scent_notes` (`product_id`, `scent_note_id`) VALUES
(1, 3),
(1, 4),
(1, 6),
(2, 6),
(2, 13),
(2, 14),
(3, 6),
(3, 12),
(3, 15),
(4, 5),
(4, 6),
(4, 15),
(5, 3),
(5, 6),
(5, 15),
(6, 3),
(6, 6),
(6, 15),
(7, 2),
(7, 6),
(7, 15),
(8, 1),
(8, 12),
(8, 13),
(9, 2),
(9, 3),
(9, 6),
(10, 3),
(10, 13),
(10, 14),
(11, 6),
(11, 12),
(11, 15),
(12, 4),
(12, 12),
(12, 15),
(13, 4),
(13, 6),
(13, 15),
(14, 3),
(14, 4),
(14, 6),
(15, 4),
(15, 12),
(15, 15),
(16, 4),
(16, 6),
(16, 9),
(17, 1),
(17, 4),
(17, 12),
(18, 2),
(18, 4),
(18, 6),
(19, 1),
(19, 12),
(19, 14),
(20, 7),
(20, 12),
(20, 15),
(21, 1),
(21, 8),
(21, 13),
(22, 2),
(22, 4),
(22, 6),
(23, 3),
(23, 4),
(23, 12),
(24, 3),
(24, 4),
(24, 15),
(25, 3),
(25, 4),
(25, 6),
(26, 6),
(26, 7),
(26, 15),
(27, 5),
(27, 11),
(27, 13),
(28, 5),
(28, 7),
(28, 13),
(29, 8),
(29, 13),
(29, 14),
(30, 3),
(30, 5),
(30, 14),
(31, 5),
(31, 10),
(31, 11),
(32, 5),
(32, 6),
(32, 9),
(33, 7),
(33, 8),
(33, 13),
(34, 5),
(34, 10),
(34, 11),
(35, 5),
(35, 6),
(35, 7),
(36, 5),
(36, 7),
(36, 13),
(37, 5),
(37, 6),
(37, 7),
(38, 4),
(38, 5),
(38, 6),
(39, 4),
(39, 6),
(39, 7),
(40, 5),
(40, 7),
(40, 11),
(41, 5),
(41, 7),
(41, 11),
(42, 5),
(42, 6),
(42, 9),
(43, 5),
(43, 8),
(43, 13),
(44, 5),
(44, 6),
(44, 11),
(45, 5),
(45, 7),
(45, 10),
(46, 1),
(46, 4),
(46, 5),
(47, 5),
(47, 6),
(47, 11),
(48, 4),
(48, 5),
(48, 7),
(49, 5),
(49, 7),
(49, 13),
(50, 5),
(50, 6),
(50, 11),
(51, 7),
(51, 10),
(51, 13),
(52, 8),
(52, 13),
(52, 14),
(53, 7),
(53, 10),
(53, 13),
(54, 5),
(54, 10),
(54, 13),
(55, 1),
(55, 13),
(55, 14),
(56, 3),
(56, 8),
(56, 14),
(57, 5),
(57, 6),
(57, 7),
(58, 5),
(58, 7),
(58, 11),
(59, 5),
(59, 6),
(59, 7),
(60, 8),
(60, 13),
(60, 14),
(61, 11),
(61, 13),
(61, 14),
(62, 5),
(62, 6),
(62, 10),
(63, 5),
(63, 12),
(63, 15),
(64, 1),
(64, 10),
(64, 12),
(65, 5),
(65, 6),
(65, 7),
(66, 5),
(66, 7),
(66, 13),
(67, 5),
(67, 6),
(67, 9),
(68, 1),
(68, 12),
(68, 14),
(69, 3),
(69, 10),
(69, 15),
(70, 4),
(70, 9),
(70, 10),
(71, 6),
(71, 9),
(71, 15),
(72, 5),
(72, 10),
(72, 11),
(73, 1),
(73, 13),
(73, 15),
(74, 5),
(74, 10),
(74, 11),
(75, 5),
(75, 10),
(75, 15),
(76, 4),
(76, 6),
(76, 13),
(77, 10),
(77, 11),
(77, 15),
(78, 6),
(78, 7),
(78, 9),
(79, 5),
(79, 9),
(79, 15),
(80, 2),
(80, 3),
(80, 15),
(81, 1),
(81, 10),
(81, 15),
(82, 12),
(82, 13),
(82, 15);

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `size_ml` smallint(5) UNSIGNED NOT NULL CHECK (`size_ml` > 0),
  `price` decimal(10,2) NOT NULL CHECK (`price` >= 0),
  `stock_quantity` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size_ml`, `price`, `stock_quantity`) VALUES
(1, 1, 10, 129.00, 50),
(2, 1, 30, 279.00, 50),
(3, 1, 50, 379.00, 50),
(4, 2, 10, 129.00, 50),
(5, 2, 30, 279.00, 50),
(6, 2, 50, 379.00, 50),
(7, 3, 10, 129.00, 50),
(8, 3, 30, 279.00, 50),
(9, 3, 50, 379.00, 50),
(10, 4, 10, 129.00, 50),
(11, 4, 30, 279.00, 50),
(12, 4, 50, 379.00, 50),
(13, 5, 10, 129.00, 50),
(14, 5, 30, 279.00, 50),
(15, 5, 50, 379.00, 50),
(16, 6, 10, 129.00, 50),
(17, 6, 30, 279.00, 50),
(18, 6, 50, 379.00, 50),
(19, 7, 10, 129.00, 50),
(20, 7, 30, 279.00, 50),
(21, 7, 50, 379.00, 50),
(22, 8, 10, 129.00, 50),
(23, 8, 30, 279.00, 50),
(24, 8, 50, 379.00, 50),
(25, 9, 10, 129.00, 50),
(26, 9, 30, 279.00, 50),
(27, 9, 50, 379.00, 50),
(28, 10, 10, 129.00, 50),
(29, 10, 30, 279.00, 50),
(30, 10, 50, 379.00, 50),
(31, 11, 10, 129.00, 50),
(32, 11, 30, 279.00, 50),
(33, 11, 50, 379.00, 50),
(34, 12, 10, 129.00, 50),
(35, 12, 30, 279.00, 50),
(36, 12, 50, 379.00, 50),
(37, 13, 10, 129.00, 50),
(38, 13, 30, 279.00, 50),
(39, 13, 50, 379.00, 50),
(40, 14, 10, 129.00, 50),
(41, 14, 30, 279.00, 50),
(42, 14, 50, 379.00, 50),
(43, 15, 10, 129.00, 50),
(44, 15, 30, 279.00, 50),
(45, 15, 50, 379.00, 50),
(46, 16, 10, 129.00, 50),
(47, 16, 30, 279.00, 50),
(48, 16, 50, 379.00, 50),
(49, 17, 10, 129.00, 50),
(50, 17, 30, 279.00, 50),
(51, 17, 50, 379.00, 50),
(52, 18, 10, 129.00, 50),
(53, 18, 30, 279.00, 50),
(54, 18, 50, 379.00, 50),
(55, 19, 10, 129.00, 50),
(56, 19, 30, 279.00, 50),
(57, 19, 50, 379.00, 50),
(58, 20, 10, 129.00, 50),
(59, 20, 30, 279.00, 50),
(60, 20, 50, 379.00, 50),
(61, 21, 10, 129.00, 50),
(62, 21, 30, 279.00, 50),
(63, 21, 50, 379.00, 50),
(64, 22, 10, 129.00, 50),
(65, 22, 30, 279.00, 50),
(66, 22, 50, 379.00, 50),
(67, 23, 10, 129.00, 50),
(68, 23, 30, 279.00, 50),
(69, 23, 50, 379.00, 50),
(70, 24, 10, 129.00, 50),
(71, 24, 30, 279.00, 50),
(72, 24, 50, 379.00, 50),
(73, 25, 10, 129.00, 50),
(74, 25, 30, 279.00, 50),
(75, 25, 50, 379.00, 50),
(76, 26, 10, 129.00, 50),
(77, 26, 30, 279.00, 50),
(78, 26, 50, 379.00, 50),
(79, 27, 10, 129.00, 50),
(80, 27, 30, 279.00, 50),
(81, 27, 50, 379.00, 50),
(82, 28, 10, 129.00, 50),
(83, 28, 30, 279.00, 50),
(84, 28, 50, 379.00, 50),
(85, 29, 10, 129.00, 50),
(86, 29, 30, 279.00, 50),
(87, 29, 50, 379.00, 50),
(88, 30, 10, 129.00, 50),
(89, 30, 30, 279.00, 50),
(90, 30, 50, 379.00, 50),
(91, 31, 10, 129.00, 50),
(92, 31, 30, 279.00, 50),
(93, 31, 50, 379.00, 50),
(94, 32, 10, 129.00, 50),
(95, 32, 30, 279.00, 50),
(96, 32, 50, 379.00, 50),
(97, 33, 10, 129.00, 50),
(98, 33, 30, 279.00, 50),
(99, 33, 50, 379.00, 50),
(100, 34, 10, 129.00, 50),
(101, 34, 30, 279.00, 50),
(102, 34, 50, 379.00, 50),
(103, 35, 10, 129.00, 50),
(104, 35, 30, 279.00, 50),
(105, 35, 50, 379.00, 50),
(106, 36, 10, 129.00, 50),
(107, 36, 30, 279.00, 50),
(108, 36, 50, 379.00, 50),
(109, 37, 10, 129.00, 50),
(110, 37, 30, 279.00, 50),
(111, 37, 50, 379.00, 50),
(112, 38, 10, 129.00, 50),
(113, 38, 30, 279.00, 50),
(114, 38, 50, 379.00, 50),
(115, 39, 10, 129.00, 50),
(116, 39, 30, 279.00, 50),
(117, 39, 50, 379.00, 50),
(118, 40, 10, 129.00, 50),
(119, 40, 30, 279.00, 50),
(120, 40, 50, 379.00, 50),
(121, 41, 10, 129.00, 50),
(122, 41, 30, 279.00, 50),
(123, 41, 50, 379.00, 50),
(124, 42, 10, 129.00, 50),
(125, 42, 30, 279.00, 50),
(126, 42, 50, 379.00, 50),
(127, 43, 10, 129.00, 50),
(128, 43, 30, 279.00, 50),
(129, 43, 50, 379.00, 50),
(130, 44, 10, 129.00, 50),
(131, 44, 30, 279.00, 50),
(132, 44, 50, 379.00, 50),
(133, 45, 10, 129.00, 50),
(134, 45, 30, 279.00, 50),
(135, 45, 50, 379.00, 50),
(136, 46, 10, 129.00, 50),
(137, 46, 30, 279.00, 50),
(138, 46, 50, 379.00, 50),
(139, 47, 10, 129.00, 50),
(140, 47, 30, 279.00, 50),
(141, 47, 50, 379.00, 50),
(142, 48, 10, 129.00, 50),
(143, 48, 30, 279.00, 50),
(144, 48, 50, 379.00, 50),
(145, 49, 10, 129.00, 50),
(146, 49, 30, 279.00, 50),
(147, 49, 50, 379.00, 50),
(148, 50, 10, 129.00, 50),
(149, 50, 30, 279.00, 50),
(150, 50, 50, 379.00, 50),
(151, 51, 10, 129.00, 50),
(152, 51, 30, 279.00, 50),
(153, 51, 50, 379.00, 50),
(154, 52, 10, 129.00, 50),
(155, 52, 30, 279.00, 50),
(156, 52, 50, 379.00, 50),
(157, 53, 10, 129.00, 50),
(158, 53, 30, 279.00, 50),
(159, 53, 50, 379.00, 50),
(160, 54, 10, 129.00, 50),
(161, 54, 30, 279.00, 50),
(162, 54, 50, 379.00, 50),
(163, 55, 10, 129.00, 50),
(164, 55, 30, 279.00, 50),
(165, 55, 50, 379.00, 50),
(166, 56, 10, 129.00, 50),
(167, 56, 30, 279.00, 50),
(168, 56, 50, 379.00, 50),
(169, 57, 10, 129.00, 50),
(170, 57, 30, 279.00, 50),
(171, 57, 50, 379.00, 50),
(172, 58, 10, 129.00, 50),
(173, 58, 30, 279.00, 50),
(174, 58, 50, 379.00, 50),
(175, 59, 10, 129.00, 50),
(176, 59, 30, 279.00, 50),
(177, 59, 50, 379.00, 50),
(178, 60, 10, 129.00, 50),
(179, 60, 30, 279.00, 50),
(180, 60, 50, 379.00, 50),
(181, 61, 10, 129.00, 50),
(182, 61, 30, 279.00, 50),
(183, 61, 50, 379.00, 50),
(184, 62, 10, 129.00, 50),
(185, 62, 30, 279.00, 50),
(186, 62, 50, 379.00, 50),
(187, 63, 10, 129.00, 50),
(188, 63, 30, 279.00, 50),
(189, 63, 50, 379.00, 50),
(190, 64, 10, 129.00, 50),
(191, 64, 30, 279.00, 50),
(192, 64, 50, 379.00, 50),
(193, 65, 10, 129.00, 50),
(194, 65, 30, 279.00, 50),
(195, 65, 50, 379.00, 50),
(196, 66, 10, 129.00, 50),
(197, 66, 30, 279.00, 50),
(198, 66, 50, 379.00, 50),
(199, 67, 10, 129.00, 50),
(200, 67, 30, 279.00, 50),
(201, 67, 50, 379.00, 50),
(202, 68, 10, 129.00, 50),
(203, 68, 30, 279.00, 50),
(204, 68, 50, 379.00, 50),
(205, 69, 10, 129.00, 50),
(206, 69, 30, 279.00, 50),
(207, 69, 50, 379.00, 50),
(208, 70, 10, 129.00, 50),
(209, 70, 30, 279.00, 50),
(210, 70, 50, 379.00, 50),
(211, 71, 10, 129.00, 50),
(212, 71, 30, 279.00, 50),
(213, 71, 50, 379.00, 50),
(214, 72, 10, 129.00, 50),
(215, 72, 30, 279.00, 50),
(216, 72, 50, 379.00, 50),
(217, 73, 10, 129.00, 50),
(218, 73, 30, 279.00, 50),
(219, 73, 50, 379.00, 50),
(220, 74, 10, 129.00, 50),
(221, 74, 30, 279.00, 50),
(222, 74, 50, 379.00, 50),
(223, 75, 10, 129.00, 50),
(224, 75, 30, 279.00, 50),
(225, 75, 50, 379.00, 50),
(226, 76, 10, 129.00, 50),
(227, 76, 30, 279.00, 50),
(228, 76, 50, 379.00, 50),
(229, 77, 10, 129.00, 50),
(230, 77, 30, 279.00, 50),
(231, 77, 50, 379.00, 50),
(232, 78, 10, 129.00, 50),
(233, 78, 30, 279.00, 50),
(234, 78, 50, 379.00, 50),
(235, 79, 10, 129.00, 50),
(236, 79, 30, 279.00, 50),
(237, 79, 50, 379.00, 50),
(238, 80, 10, 129.00, 50),
(239, 80, 30, 279.00, 50),
(240, 80, 50, 379.00, 50),
(241, 81, 10, 129.00, 50),
(242, 81, 30, 279.00, 50),
(243, 81, 50, 379.00, 50),
(244, 82, 10, 129.00, 50),
(245, 82, 30, 279.00, 50),
(246, 82, 50, 379.00, 50);

-- --------------------------------------------------------

--
-- Table structure for table `scent_notes`
--

CREATE TABLE `scent_notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL,
  `slug` varchar(60) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `scent_notes`
--

INSERT INTO `scent_notes` (`id`, `name`, `slug`, `image_path`, `created_at`, `updated_at`) VALUES
(1, 'Amber', 'amber', '/images/notes/amber.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(2, 'Aquatic', 'aquatic', '/images/notes/aquatic.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(3, 'Aromatic', 'aromatic', '/images/notes/aromatic.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(4, 'Citrus', 'citrus', '/images/notes/citrus.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(5, 'Floral', 'floral', '/images/notes/floral.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(6, 'Fresh', 'fresh', '/images/notes/fresh.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(7, 'Fruity', 'fruity', '/images/notes/fruity.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(8, 'Gourmand', 'gourmand', '/images/notes/gourmand.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(9, 'Green', 'green', '/images/notes/green.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(10, 'Musky', 'musky', '/images/notes/musky.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(11, 'Powdery', 'powdery', '/images/notes/powdery.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(12, 'Spicy', 'spicy', '/images/notes/spicy.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(13, 'Sweet', 'sweet', '/images/notes/sweet.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(14, 'Vanilla', 'vanilla', '/images/notes/vanilla.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30'),
(15, 'Woody', 'woody', '/images/notes/woody.webp', '2026-12-03 04:15:30', '2026-12-03 04:15:30');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('cEV9TnmcLZZBT4KvUegVUtuLENK7EBHBWXYY4nAb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT1ZPaThXMnFFV0JjNllWNVhkWjhvU0M4OHh1bjl1YVJsblp3QWltOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxNToic3RvcmVmcm9udC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796971909),
('JKZEWHtw5Yh6uECMP6Xh0DapQGMHNX4fcYJYvUln', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaEl6cjNlRld4TFFtWFpudU1Fc0prQVE4amZpUHJxNG81YzV1VlBrSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxNToic3RvcmVmcm9udC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796972452),
('r6L2QcgO0AkqI4zbwEg9R84SFARvCkBZzDBHusT0', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQUQ3RkJmQ25NTXY2bm9zaloyeFpLZDM3UHVOenF6OHFlRWRTbG9OSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wZXJmdW1lcyI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4ucGVyZnVtZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiIyNmFiNmY4Njk5ZGI1MjA3OGFmOGExNDczMWU2MGUxMTdkNTI3MzE2ODAxNmJlOThhYThmMGNjNDk5MmUyZjkxIjt9', 1796556492),
('uLyZIT4lqaljm5OqVuGdAK8ldSqiwIWYNsw9EZCU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZE05M283cFY5QjExamJHajdBaXpITklEVVhqckFQV0ZlZU1oMG5iUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxNToic3RvcmVmcm9udC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796971952);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'FragrancelabPH Admin', 'admin@fragrancelab.ph', '2026-12-03 04:15:30', '$2y$12$G/Ew4st6KtLejzEsZLfkq.J1lzim6p1izFh5sT0BQ/J4oO6uLKloe', 1, NULL, '2026-12-03 04:15:30', '2026-12-03 04:15:30');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_bi_customers_dim`
-- (See below for the actual view)
--
CREATE TABLE `vw_bi_customers_dim` (
`customer_id` bigint(20) unsigned
,`email` varchar(191)
,`first_name` varchar(100)
,`last_name` varchar(100)
,`phone` varchar(30)
,`newsletter_opt_in` tinyint(1)
,`default_region` varchar(120)
,`default_city` varchar(120)
,`order_count` bigint(21)
,`lifetime_spend` decimal(32,2)
,`first_order_at` datetime
,`last_order_at` datetime
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_bi_products_dim`
-- (See below for the actual view)
--
CREATE TABLE `vw_bi_products_dim` (
`perfume_id` bigint(20) unsigned
,`name` varchar(120)
,`slug` varchar(140)
,`gender` varchar(10)
,`inspired_by` varchar(180)
,`is_best_seller` tinyint(1)
,`is_new_arrival` tinyint(1)
,`is_active` tinyint(1)
,`deleted_at` timestamp
,`scent_notes` mediumtext
,`min_price` decimal(10,2)
,`max_price` decimal(10,2)
,`total_stock` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_bi_sales_fact`
-- (See below for the actual view)
--
CREATE TABLE `vw_bi_sales_fact` (
`order_item_id` bigint(20) unsigned
,`order_id` bigint(20) unsigned
,`order_number` varchar(40)
,`order_status` varchar(30)
,`is_cancelled` int(1)
,`placed_at` datetime
,`customer_id` bigint(20) unsigned
,`shipping_region` varchar(120)
,`shipping_city` varchar(120)
,`payment_method` varchar(50)
,`discount_code` varchar(40)
,`perfume_id` bigint(20) unsigned
,`perfume_name` varchar(120)
,`gender` varchar(10)
,`size_label` varchar(20)
,`quantity` int(10) unsigned
,`unit_price` decimal(10,2)
,`unit_cost` decimal(10,2)
,`gross_line_total` decimal(10,2)
,`allocated_discount` decimal(22,2)
,`net_line_revenue` decimal(23,2)
,`line_cost` decimal(20,2)
,`estimated_profit` decimal(24,2)
);

-- --------------------------------------------------------

--
-- Structure for view `vw_bi_customers_dim`
--
DROP TABLE IF EXISTS `vw_bi_customers_dim`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_bi_customers_dim`  AS SELECT `c`.`id` AS `customer_id`, `c`.`email` AS `email`, `c`.`first_name` AS `first_name`, `c`.`last_name` AS `last_name`, `c`.`phone` AS `phone`, `c`.`newsletter_opt_in` AS `newsletter_opt_in`, `c`.`default_region` AS `default_region`, `c`.`default_city` AS `default_city`, count(`o`.`id`) AS `order_count`, coalesce(sum(`o`.`total`),0) AS `lifetime_spend`, min(`o`.`placed_at`) AS `first_order_at`, max(`o`.`placed_at`) AS `last_order_at` FROM (`customers` `c` left join `orders` `o` on(`o`.`customer_id` = `c`.`id` and `o`.`status` <> 'cancelled')) GROUP BY `c`.`id`, `c`.`email`, `c`.`first_name`, `c`.`last_name`, `c`.`phone`, `c`.`newsletter_opt_in`, `c`.`default_region`, `c`.`default_city` ;

-- --------------------------------------------------------

--
-- Structure for view `vw_bi_products_dim`
--
DROP TABLE IF EXISTS `vw_bi_products_dim`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_bi_products_dim`  AS SELECT `p`.`id` AS `perfume_id`, `p`.`name` AS `name`, `p`.`slug` AS `slug`, `p`.`gender` AS `gender`, `p`.`inspired_by` AS `inspired_by`, `p`.`is_best_seller` AS `is_best_seller`, `p`.`is_new_arrival` AS `is_new_arrival`, `p`.`is_active` AS `is_active`, `p`.`deleted_at` AS `deleted_at`, (select group_concat(`sn`.`name` separator ',') from (`perfume_scent_note` `psn` join `scent_notes` `sn` on(`sn`.`id` = `psn`.`scent_note_id`)) where `psn`.`perfume_id` = `p`.`id`) AS `scent_notes`, (select min(`pv`.`price`) from `perfume_variants` `pv` where `pv`.`perfume_id` = `p`.`id`) AS `min_price`, (select max(`pv`.`price`) from `perfume_variants` `pv` where `pv`.`perfume_id` = `p`.`id`) AS `max_price`, coalesce((select sum(`pv`.`stock_qty`) from `perfume_variants` `pv` where `pv`.`perfume_id` = `p`.`id`),0) AS `total_stock` FROM `perfumes` AS `p` ;

-- --------------------------------------------------------

--
-- Structure for view `vw_bi_sales_fact`
--
DROP TABLE IF EXISTS `vw_bi_sales_fact`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_bi_sales_fact`  AS SELECT `oi`.`id` AS `order_item_id`, `o`.`id` AS `order_id`, `o`.`order_number` AS `order_number`, `o`.`status` AS `order_status`, CASE WHEN `o`.`status` = 'cancelled' THEN 1 ELSE 0 END AS `is_cancelled`, `o`.`placed_at` AS `placed_at`, `o`.`customer_id` AS `customer_id`, `o`.`shipping_region` AS `shipping_region`, `o`.`shipping_city` AS `shipping_city`, `o`.`payment_method` AS `payment_method`, `o`.`discount_code` AS `discount_code`, `oi`.`perfume_id` AS `perfume_id`, `oi`.`perfume_name` AS `perfume_name`, `oi`.`gender` AS `gender`, `oi`.`size_label` AS `size_label`, `oi`.`quantity` AS `quantity`, `oi`.`unit_price` AS `unit_price`, coalesce(`oi`.`unit_cost`,0) AS `unit_cost`, `oi`.`line_total` AS `gross_line_total`, round(case when `o`.`subtotal` > 0 then `o`.`discount_amount` * (`oi`.`line_total` * 1.0 / `o`.`subtotal`) else 0 end,2) AS `allocated_discount`, round(`oi`.`line_total` - round(case when `o`.`subtotal` > 0 then `o`.`discount_amount` * (`oi`.`line_total` * 1.0 / `o`.`subtotal`) else 0 end,2),2) AS `net_line_revenue`, round(coalesce(`oi`.`unit_cost`,0) * `oi`.`quantity`,2) AS `line_cost`, round(`oi`.`line_total` - round(case when `o`.`subtotal` > 0 then `o`.`discount_amount` * (`oi`.`line_total` * 1.0 / `o`.`subtotal`) else 0 end,2) - coalesce(`oi`.`unit_cost`,0) * `oi`.`quantity`,2) AS `estimated_profit` FROM (`order_items` `oi` join `orders` `o` on(`o`.`id` = `oi`.`order_id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_status_index` (`status`),
  ADD KEY `orders_payment_method_index` (`payment_method`),
  ADD KEY `orders_shipping_region_index` (`shipping_region`),
  ADD KEY `orders_placed_at_index` (`placed_at`);

--
-- Indexes for table `order_addresses`
--
ALTER TABLE `order_addresses`
  ADD PRIMARY KEY (`order_id`,`address_type`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_perfume_id_foreign` (`perfume_id`),
  ADD KEY `order_items_perfume_variant_id_foreign` (`perfume_variant_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `provider_reference` (`provider_reference`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `perfumes`
--
ALTER TABLE `perfumes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `perfumes_slug_unique` (`slug`),
  ADD KEY `perfumes_name_index` (`name`),
  ADD KEY `perfumes_gender_index` (`gender`),
  ADD KEY `perfumes_is_best_seller_index` (`is_best_seller`),
  ADD KEY `perfumes_is_new_arrival_index` (`is_new_arrival`),
  ADD KEY `perfumes_is_active_index` (`is_active`);

--
-- Indexes for table `perfume_scent_note`
--
ALTER TABLE `perfume_scent_note`
  ADD PRIMARY KEY (`perfume_id`,`scent_note_id`),
  ADD KEY `perfume_scent_note_scent_note_id_foreign` (`scent_note_id`);

--
-- Indexes for table `perfume_variants`
--
ALTER TABLE `perfume_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `perfume_variants_perfume_id_size_label_unique` (`perfume_id`,`size_label`),
  ADD UNIQUE KEY `perfume_variants_sku_unique` (`sku`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_scent_notes`
--
ALTER TABLE `product_scent_notes`
  ADD PRIMARY KEY (`product_id`,`scent_note_id`),
  ADD KEY `scent_note_id` (`scent_note_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_id` (`product_id`,`size_ml`);

--
-- Indexes for table `scent_notes`
--
ALTER TABLE `scent_notes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `scent_notes_name_unique` (`name`),
  ADD UNIQUE KEY `scent_notes_slug_unique` (`slug`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `perfumes`
--
ALTER TABLE `perfumes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `perfume_variants`
--
ALTER TABLE `perfume_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=247;

--
-- AUTO_INCREMENT for table `scent_notes`
--
ALTER TABLE `scent_notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_perfume_id_foreign` FOREIGN KEY (`perfume_id`) REFERENCES `perfumes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_perfume_variant_id_foreign` FOREIGN KEY (`perfume_variant_id`) REFERENCES `perfume_variants` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `perfume_scent_note`
--
ALTER TABLE `perfume_scent_note`
  ADD CONSTRAINT `perfume_scent_note_perfume_id_foreign` FOREIGN KEY (`perfume_id`) REFERENCES `perfumes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `perfume_scent_note_scent_note_id_foreign` FOREIGN KEY (`scent_note_id`) REFERENCES `scent_notes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `perfume_variants`
--
ALTER TABLE `perfume_variants`
  ADD CONSTRAINT `perfume_variants_perfume_id_foreign` FOREIGN KEY (`perfume_id`) REFERENCES `perfumes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
