-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 25, 2026 at 04:43 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rekomendasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-otto@gmail.com|127.0.0.1', 'i:1;', 1767354833),
('laravel-cache-otto@gmail.com|127.0.0.1:timer', 'i:1767354833;', 1767354833),
('laravel-cache-test@gmail.com|127.0.0.1', 'i:2;', 1782821279),
('laravel-cache-test@gmail.com|127.0.0.1:timer', 'i:1782821279;', 1782821279),
('laravel-cache-user1@gmail.com|127.0.0.1', 'i:3;', 1782821261),
('laravel-cache-user1@gmail.com|127.0.0.1:timer', 'i:1782821261;', 1782821261);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_penginapan` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_kamar` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `fasilitas` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` double NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kriteria` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` enum('benefit','cost') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'benefit',
  `bobot` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id`, `nama_kriteria`, `tipe`, `bobot`, `created_at`, `updated_at`) VALUES
(1, 'Harga', 'cost', 35, '2025-12-29 07:05:35', '2026-07-07 07:04:57'),
(2, 'Fasilitas', 'benefit', 25, '2025-12-29 07:06:08', '2025-12-29 07:06:08'),
(3, 'Rating', 'benefit', 25, '2025-12-29 07:06:18', '2025-12-29 07:06:18'),
(4, 'Tipe Kamar', 'benefit', 15, '2025-12-29 07:06:27', '2025-12-29 07:17:28');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_28_124415_create_permission_tables', 1),
(5, '2025_12_21_113113_create_hotels_table', 2),
(6, '2025_12_21_113123_create_rules_table', 2),
(7, '2025_12_21_113128_create_preferences_table', 2),
(8, '2025_12_28_010354_create_penginapan_table', 2),
(10, '2025_12_28_010438_create_preferensi_table', 2),
(11, '2025_12_28_010506_create_rekomendasi_table', 2),
(12, '2025_12_28_010419_create_kriteria_table', 3),
(13, '2026_07_03_105059_add_kategori_kamar_to_penginapan_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4),
(2, 'App\\Models\\User', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('user2@gmail.com', '$2y$12$iTewnu12skApLTEmsRNEx.eVxfAOXLQaHoejt.JE57ftemx9nJ.02', '2025-12-29 06:20:44');

-- --------------------------------------------------------

--
-- Table structure for table `penginapan`
--

CREATE TABLE `penginapan` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_penginapan` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_kamar` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_kamar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `fasilitas` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` double NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penginapan`
--

INSERT INTO `penginapan` (`id`, `nama_penginapan`, `tipe_kamar`, `kategori_kamar`, `lokasi`, `harga`, `fasilitas`, `rating`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'The Royal Surakarta Heritage - Handwritten Collection', 'Standard Double', 'Ekonomis', 'Jl. Slamet Riyadi No.6, Kampung Baru, Pasar Kliwon, Surakarta', '585001.00', 'Kolam Renang, Restoran, Smart TV', 8.2, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(2, 'Alila Solo', 'Junior Suite', 'Premium', 'Jl. Slamet Riyadi No.562, Jajar, Laweyan, Surakarta', '1415700.00', 'Kolam Renang Infinity, Gym, Smart TV', 9.1, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(3, 'Doeloerkoe Homestay', 'Standard Room', 'Ekonomis', 'Jl. Mawar No.46, Serengan, Surakarta', '292500.00', 'WiFi Cepat, AC Dingin, TV', 9.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(4, 'HARRIS Hotel & Conventions Solo', 'Grand Deluxe', 'Menengah', 'Jl. Slamet Riyadi No.464, Purwosari, Laweyan, Surakarta', '615000.00', 'Kolam Renang, Restoran, Smart TV', 7.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(5, 'Ibis Styles Solo', 'Standard Double', 'Ekonomis', 'Jl. Gajahmada No.23, Timuran, Banjarsari, Surakarta', '433499.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 7.9, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(6, 'Grand Mercure Solo Baru', 'Deluxe Premium', 'Menengah', 'Jl. Kenanga No.110, Laweyan, Surakarta', '924262.00', 'Kolam Renang Infinity, Gym, Smart TV', 8.6, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(7, 'Novotel Solo', 'Standard Double', 'Ekonomis', 'Jl. Slamet Riyadi No.272, Timuran, Banjarsari, Surakarta', '561000.00', 'AC Central, Ruang Rapat, Gym', 7.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(8, 'MAHALAYA The Legacy Hotel', 'Grand Deluxe', 'Menengah', 'Jl. Veteran No.78, Banjarsari, Surakarta', '674532.00', 'AC Central, Ruang Rapat, Gym', 8.9, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(9, 'Swiss-Belhotel Solo', 'Executive Room', 'Menengah', 'Jl. Ahmad Yani No.101, Gilingan, Banjarsari, Surakarta', '970000.00', 'Kolam Renang Rooftop, Spa, Fine Dining', 8.7, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(10, 'Hotel Indah Palace Solo', 'Superior Twin', 'Menengah', 'Jl. Merak No.31, Banjarsari, Surakarta', '322070.00', 'WiFi Cepat, AC Dingin, TV', 7.4, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(11, 'Townhouse Oak near The Park Mall Solo formerly D’Nawasena Guest House', 'Economy Double', 'Ekonomis', 'Jl. Merak No.134, Serengan, Surakarta', '211828.00', 'WiFi Cepat, AC Dingin, TV', 10, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(12, 'Hotel Sahid Jaya Solo', 'Standard Double', 'Ekonomis', 'Jl. Gajah Mada No.77, Jebres, Surakarta', '397375.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 7.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(13, 'Moxy Solo', 'Grand Deluxe', 'Menengah', 'Jl. Rajawali No.44, Pasar Kliwon, Surakarta', '660000.00', 'AC Central, Ruang Rapat, Gym', 8.9, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(14, 'favehotel Solo Baru', 'Standard Double', 'Ekonomis', 'Jl. Adisucipto No.60, Kerten, Laweyan, Surakarta', '390711.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 7.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(15, 'Ayom Java Village Solo', 'Junior Suite', 'Premium', 'Jl. Melati No.41, Jebres, Surakarta', '1128121.00', 'Kolam Renang Infinity, Gym, Smart TV', 8.9, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(16, 'Hotel O near Kampung Batik Kauman formerly Chakra Homestay', 'Standard Fan Room', 'Ekonomis', 'Jl. Rajawali No.60, Pasar Kliwon, Surakarta', '132975.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 2.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(17, 'The Sunan Hotel Solo', 'Superior Room', 'Menengah', 'Jl. Ahmad Yani No.40, Kerten, Laweyan, Surakarta', '573579.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 8.4, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(18, 'favehotel Manahan - Solo', 'Standard Double', 'Ekonomis', 'Jl. Adisucipto No.60, Kerten, Laweyan, Surakarta', '445554.00', 'Kolam Renang, Restoran, Smart TV', 7.6, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(19, 'Solo Grand City', 'Economy Double', 'Ekonomis', 'Jl. Merak No.42, Jebres, Surakarta', '270000.00', 'WiFi Cepat, AC Dingin, TV', 7.9, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(20, 'The Alana Hotel & Convention Center Solo by ASTON', 'Grand Deluxe', 'Menengah', 'Jl. Melati No.47, Pasar Kliwon, Surakarta', '962524.00', 'Kolam Renang Infinity, Gym, Smart TV', 8.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(21, 'Zigna Kampung Batik', 'Superior Room', 'Menengah', 'Jl. Kenanga No.99, Serengan, Surakarta', '528866.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 8.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(22, 'Bobopod Slamet Riyadi, Solo', 'Economy Double', 'Ekonomis', 'Jl. Rajawali No.129, Laweyan, Surakarta', '203826.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 8.6, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(23, 'Megaland Hotel Solo', 'Standard Double', 'Ekonomis', 'Jl. Gajah Mada No.15, Laweyan, Surakarta', '499500.00', 'Kolam Renang, Restoran, Smart TV', 7.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(24, 'Rumah Batu Boutique Hotel', 'Executive Room', 'Menengah', 'Jl. Melati No.5, Pasar Kliwon, Surakarta', '617272.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(25, 'Hotel O Gurita', 'Bed in Dormitory', 'Ekonomis', 'Jl. Melati No.26, Serengan, Surakarta', '121038.00', 'Kasur Premium, Air Panas, Parkir', 7, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(26, 'Grand Amira Hotel Solo, Azana Hotels Collection', 'Economy Double', 'Ekonomis', 'Jl. Veteran No.128, Serengan, Surakarta', '270371.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 7.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(27, 'Hotel Brothers Solo', 'Deluxe Room', 'Menengah', 'Jl. Gajah Mada No.40, Jebres, Surakarta', '461972.00', 'AC Central, Ruang Rapat, Gym', 7, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(28, 'OYO 95110 Eksklusif Gueshouse Syariah', 'Bed in Dormitory', 'Ekonomis', 'Jl. Mawar No.146, Banjarsari, Surakarta', '47507.00', 'WiFi Cepat, AC Dingin, TV', 6, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(29, 'Gria Kerten', 'Executive Suite', 'Menengah', 'Jl. Kenanga No.23, Banjarsari, Surakarta', '3222000.00', 'Kolam Renang Infinity, Gym, Smart TV', 8.9, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(30, 'POP! Hotel Solo', 'Standard Room', 'Ekonomis', 'Jl. Rajawali No.102, Laweyan, Surakarta', '257447.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 7.4, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(31, 'Aston Solo Hotel', 'Executive Room', 'Menengah', 'Jl. Mawar No.133, Serengan, Surakarta', '782296.00', 'Kolam Renang, Restoran, Smart TV', 8.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(32, 'Amarelo Hotel Solo', 'Superior Twin', 'Menengah', 'Jl. Merak No.129, Jebres, Surakarta', '292950.00', 'WiFi Cepat, AC Dingin, TV', 7.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(33, 'Dancenter Amanah Sehajtera', 'Bed in Dormitory', 'Ekonomis', 'Jl. Gajah Mada No.29, Serengan, Surakarta', '79418.00', 'WiFi Cepat, AC Dingin, TV', 5.1, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(34, 'Amaris Hotel Sriwedari Solo', 'Superior Room', 'Menengah', 'Jl. Kenanga No.67, Laweyan, Surakarta', '382500.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 7.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(35, 'Omah Melati - Vacation Home', 'Junior Suite', 'Premium', 'Jl. Kenanga No.50, Laweyan, Surakarta', '1100000.00', 'Kolam Renang Infinity, Gym, Smart TV', 8.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(36, 'M Living Surakarta', 'Superior Twin', 'Menengah', 'Jl. Kenanga No.40, Jebres, Surakarta', '309272.00', 'Kasur Premium, Air Panas, Parkir', 8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(37, 'Sala View Hotel', 'Standard Double', 'Ekonomis', 'Jl. Mawar No.52, Serengan, Surakarta', '470000.00', 'Kolam Renang, Restoran, Smart TV', 8.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(38, 'Nexdeco House Homestay Syariah Solo', 'Bed in Dormitory', 'Ekonomis', 'Jl. Merak No.30, Banjarsari, Surakarta', '156843.00', 'WiFi Cepat, AC Dingin, TV', 9.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(39, 'FIM by Zigna', 'Superior Room', 'Menengah', 'Jl. Rajawali No.114, Pasar Kliwon, Surakarta', '535329.00', 'AC Central, Ruang Rapat, Gym', 8.3, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(40, 'Syariah Arini Hotel', 'Standard Room', 'Ekonomis', 'Jl. Veteran No.119, Jebres, Surakarta', '213258.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(41, 'House of Asiyah Syariah', 'Economy Double', 'Ekonomis', 'Jl. Merak No.3, Laweyan, Surakarta', '214200.00', 'WiFi Cepat, AC Dingin, TV', 7.3, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(42, 'Super 8 by Wyndham Solo', 'Superior Twin', 'Menengah', 'Jl. Merak No.40, Serengan, Surakarta', '263250.00', 'WiFi Cepat, AC Dingin, TV', 7.7, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(43, 'D\'Paragon Manduro', 'Superior Twin', 'Menengah', 'Jl. Gajah Mada No.75, Serengan, Surakarta', '243000.00', 'Kasur Premium, Air Panas, Parkir', 6.8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(44, 'Red Chilies Hotel', 'Standard Room', 'Ekonomis', 'Jl. Veteran No.118, Laweyan, Surakarta', '244871.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 7.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(45, 'De Solo Boutique Hotel', 'Executive Room', 'Menengah', 'Jl. Gajah Mada No.9, Serengan, Surakarta', '999000.00', 'Kolam Renang Rooftop, Spa, Fine Dining', 8.2, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(46, 'JW NAUNGAN COLIVING', 'Superior Room', 'Menengah', 'Jl. Kenanga No.38, Laweyan, Surakarta', '401191.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 7.9, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(47, 'PETIT BOUTIQUE HOTEL SOLO', 'Standard Room', 'Ekonomis', 'Jl. Gajah Mada No.85, Serengan, Surakarta', '267102.00', 'Kasur Premium, Air Panas, Parkir', 8.2, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(48, 'Hotel O near Pasar Gede Solo formerly Indria Pasar Gede', 'Economy Room', 'Ekonomis', 'Jl. Merak No.33, Jebres, Surakarta', '184118.00', 'WiFi Cepat, AC Dingin, TV', 7, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(49, 'Monoloog Hotel Solo', 'Economy Double', 'Ekonomis', 'Jl. Melati No.143, Laweyan, Surakarta', '252207.00', 'Kasur Premium, Air Panas, Parkir', 6.4, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(50, 'Lorin Dwangsa Solo Hotel', 'Deluxe Room', 'Menengah', 'Jl. Rajawali No.147, Pasar Kliwon, Surakarta', '536030.00', 'AC Central, Ruang Rapat, Gym', 8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(51, 'Mercure Solo', 'Deluxe Premium', 'Menengah', 'Jl. Rajawali No.25, Serengan, Surakarta', '692999.00', 'AC Central, Ruang Rapat, Gym', 7.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(52, 'Hotel O Tamansari Guest House', 'Single Room', 'Ekonomis', 'Jl. Gajah Mada No.143, Serengan, Surakarta', '135709.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 5.5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(53, 'Loji Hotel', 'Standard Room', 'Ekonomis', 'Jl. Kenanga No.128, Pasar Kliwon, Surakarta', '294474.00', 'Kasur Premium, Air Panas, Parkir', 8.6, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(54, 'Lorin Syariah Solo Hotel', 'Standard Double', 'Ekonomis', 'Jl. Mawar No.136, Banjarsari, Surakarta', '448875.00', 'Kolam Renang, Restoran, Smart TV', 8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(55, 'Adhiwangsa Hotel', 'Deluxe Room', 'Menengah', 'Jl. Melati No.11, Serengan, Surakarta', '524151.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 7.9, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(56, 'Sans Hotel Fourth Loft Solo', 'Single Room', 'Ekonomis', 'Jl. Veteran No.45, Laweyan, Surakarta', '192299.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 5, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(57, 'Omah Manahan', 'Economy Double', 'Ekonomis', 'Jl. Merak No.16, Laweyan, Surakarta', '234850.00', 'WiFi Cepat, AC Dingin, TV', 6.7, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(58, 'RedDoorz Apartment near Exit Toll Colomadu', 'Superior Twin', 'Menengah', 'Jl. Gajah Mada No.67, Pasar Kliwon, Surakarta', '226183.00', 'Kasur Premium, Air Panas, Parkir', 9.2, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(59, 'Choko Guest House', 'Deluxe Room', 'Menengah', 'Jl. Merak No.91, Serengan, Surakarta', '539987.00', 'Kolam Renang, Restoran, Smart TV', 7.6, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(60, 'Rumah Turi Eco Boutique Hotel', 'Deluxe Room', 'Menengah', 'Jl. Melati No.19, Banjarsari, Surakarta', '382500.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 6.7, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(61, 'Omah Sinten Heritage Hotel & Resto', 'Standard Double', 'Ekonomis', 'Jl. Merak No.78, Pasar Kliwon, Surakarta', '525000.00', 'Kolam Renang, Restoran, Smart TV', 7.4, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(62, 'Lorin Solo Hotel', 'Deluxe Premium', 'Menengah', 'Jl. Veteran No.58, Jebres, Surakarta', '728851.00', 'AC Central, Ruang Rapat, Gym', 8.1, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(63, 'DPARAGON KERTEN', 'Standard Room', 'Ekonomis', 'Jl. Veteran No.13, Laweyan, Surakarta', '268974.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 8, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(64, 'Istana Griya 2 Hotel Solo RedPartner', 'Standard Fan Room', 'Ekonomis', 'Jl. Kenanga No.63, Laweyan, Surakarta', '163636.00', 'Kasur Premium, Air Panas, Parkir', 7.2, 'default-hotel.jpg', '2026-06-30 06:20:55', '2026-07-06 08:47:19'),
(65, 'Hotel Neo Gading Solo', 'Standard Double', 'Ekonomis', 'Jl. Veteran No.103, Serengan, Surakarta', '373944.00', 'AC Central, Ruang Rapat, Gym', 8.1, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(66, 'Hotel O Paviliun Permata', 'Bed in Dormitory', 'Ekonomis', 'Jl. Merak No.21, Pasar Kliwon, Surakarta', '123500.00', 'WiFi Cepat, AC Dingin, TV', 5.6, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(67, 'RedDoorz Plus near UMS Solo', 'Single Room', 'Ekonomis', 'Jl. Rajawali No.85, Jebres, Surakarta', '141124.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 6.5, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(68, 'Front One Luxe Hotel Solo', 'Standard Double', 'Ekonomis', 'Jl. Veteran No.144, Serengan, Surakarta', '414465.00', 'AC Central, Ruang Rapat, Gym', 7.2, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(69, 'Pose In Hotel Solo', 'Standard Room', 'Ekonomis', 'Jl. Merak No.139, Pasar Kliwon, Surakarta', '277183.00', 'WiFi Cepat, AC Dingin, TV', 7.1, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(70, 'RedDoorz at H&W Hotel Solo', 'Standard Fan Room', 'Ekonomis', 'Jl. Mawar No.69, Serengan, Surakarta', '144442.00', 'WiFi Cepat, AC Dingin, TV', 4.9, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(71, 'RedDoorz @ Urip Sumoharjo Solo', 'Standard Fan Room', 'Ekonomis', 'Jl. Melati No.146, Banjarsari, Surakarta', '145316.00', 'Kasur Premium, Air Panas, Parkir', 4, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(72, 'D\'Waru Homestay Syariah near Jl Slamet Riyadi Mitra RedDoorz', 'Economy Room', 'Ekonomis', 'Jl. Rajawali No.140, Laweyan, Surakarta', '131625.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 6.3, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(73, 'Townhouse Oak near Stasiun Purwosari formerly Graha Gentan Solo', 'Economy Room', 'Ekonomis', 'Jl. Merak No.19, Serengan, Surakarta', '114226.00', 'WiFi Cepat, AC Dingin, TV', 7.8, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(74, 'Capital O 2258 Santana Syariah Guest House', 'Standard Fan Room', 'Ekonomis', 'Jl. Melati No.97, Serengan, Surakarta', '121387.00', 'Kasur Premium, Air Panas, Parkir', 3, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(75, 'Brothers Inn Solo Baru', 'Standard Room', 'Ekonomis', 'Jl. Melati No.143, Banjarsari, Surakarta', '291330.00', 'Kasur Premium, Air Panas, Parkir', 7.7, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(76, 'Homestay Laweyan', 'Executive Suite', 'Menengah', 'Jl. Mawar No.7, Serengan, Surakarta', '1035000.00', 'Kolam Renang Rooftop, Spa, Fine Dining', 9, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(77, 'RedDoorz @ Kratonan Solo', 'Standard Fan Room', 'Ekonomis', 'Jl. Rajawali No.51, Laweyan, Surakarta', '137107.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 7.3, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(78, 'Urbanview TeBeYe Syariah UNS Solo', 'Single Room', 'Ekonomis', 'Jl. Merak No.59, Banjarsari, Surakarta', '184963.00', 'WiFi Cepat, AC Dingin, TV', 7.6, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(79, 'D Palma Near Lokananta Manahan Mitra RedDoorz', 'Single Room', 'Ekonomis', 'Jl. Kenanga No.113, Laweyan, Surakarta', '158066.00', 'Kasur Premium, Air Panas, Parkir', 6, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(80, 'Kusuma Sahid Prince Hotel Solo', 'Deluxe Room', 'Menengah', 'Jl. Rajawali No.80, Serengan, Surakarta', '551572.00', 'AC Central, Ruang Rapat, Gym', 6, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(81, 'Homi Stay', 'Superior Twin', 'Menengah', 'Jl. Merak No.31, Jebres, Surakarta', '249587.00', 'WiFi Cepat, AC Dingin, TV', 7.5, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(82, 'Collection O Jalan Slamet Riyadi Near Kampung Batik Kauman Formerly Hotel Grand Kota', 'Economy Room', 'Ekonomis', 'Jl. Rajawali No.19, Jebres, Surakarta', '109685.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 1.8, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(83, 'Sans Hotel City Inn Solo by RedDoorz', 'Standard Room', 'Ekonomis', 'Jl. Kenanga No.147, Banjarsari, Surakarta', '222689.00', 'Kasur Premium, Air Panas, Parkir', 8.1, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(84, 'RedDoorz near UNS Solo', 'Single Room', 'Ekonomis', 'Jl. Gajah Mada No.67, Serengan, Surakarta', '169419.00', 'Kasur Premium, Air Panas, Parkir', 8.2, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(85, 'Omah Pinaringan', 'Presidential Suite', 'Premium', 'Jl. Melati No.25, Laweyan, Surakarta', '1400000.00', 'Kolam Renang Infinity, Gym, Smart TV', 9.4, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(86, 'Nata Azana Hotel Solo', 'Deluxe Room', 'Menengah', 'Jl. Veteran No.27, Laweyan, Surakarta', '470006.00', 'AC Central, Ruang Rapat, Gym', 8.2, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(87, 'Front One Budget Hotel Tirtonadi Solo', 'Bed in Dormitory', 'Ekonomis', 'Jl. Kenanga No.117, Laweyan, Surakarta', '165600.00', 'Kasur Premium, Air Panas, Parkir', 7.4, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(88, 'nDalem Kartowikoro 1835', 'Grand Deluxe', 'Menengah', 'Jl. Rajawali No.104, Pasar Kliwon, Surakarta', '666672.00', 'AC Central, Ruang Rapat, Gym', 8.6, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(89, 'RedDoorz at Omah Joyo Solo Inn', 'Single Room', 'Ekonomis', 'Jl. Melati No.143, Pasar Kliwon, Surakarta', '197600.00', 'Kasur Premium, Air Panas, Parkir', 6.3, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(90, 'Mawar Indah Hotel near Stasiun Balapan Solo Mitra RedDoorz', 'Superior Twin', 'Menengah', 'Jl. Veteran No.77, Laweyan, Surakarta', '216402.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 8.9, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(91, 'Urbanview ANT Living near Jalan Slamet Riyadi Solo', 'Single Room', 'Ekonomis', 'Jl. Merak No.61, Pasar Kliwon, Surakarta', '179199.00', 'WiFi Cepat, AC Dingin, TV', 8, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(92, 'Hotel O Jalan Slamet Riyadi Near Bandara Adi Soemarmo Formerly Amanah Sejahtera', 'Single Room', 'Ekonomis', 'Jl. Veteran No.13, Serengan, Surakarta', '161384.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 6.5, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(93, 'Hotel Laweyan Solo', 'Bed in Dormitory', 'Ekonomis', 'Jl. Kenanga No.121, Banjarsari, Surakarta', '92569.00', 'Kasur Premium, Air Panas, Parkir', 5.7, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(94, 'OYO 95055 Homestay Panasan Pak Budi', 'Single Room', 'Ekonomis', 'Jl. Melati No.3, Jebres, Surakarta', '71809.00', 'Kasur Premium, Air Panas, Parkir', 8.7, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(95, 'IDR Green Guest House Syariah Mitra RedDoorz', 'Standard Fan Room', 'Ekonomis', 'Jl. Gajah Mada No.61, Banjarsari, Surakarta', '171340.00', 'WiFi Cepat, AC Dingin, TV', 7, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(96, 'Galareka House 2 - with 4 bedrooms in Solo Center', 'Executive Room', 'Menengah', 'Jl. Melati No.45, Jebres, Surakarta', '780000.00', 'Smart TV, Sarapan Gratis, Parkir Luas', 9.2, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(97, 'Hotel O Solo near RS JIH Solo formerly Azifa Inn', 'Standard Fan Room', 'Ekonomis', 'Jl. Gajah Mada No.33, Laweyan, Surakarta', '119117.00', 'WiFi Cepat, AC Dingin, TV', 5, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(98, 'RedDoorz Syariah near UMS Solo - RSO Soeharso', 'Standard Fan Room', 'Ekonomis', 'Jl. Veteran No.40, Pasar Kliwon, Surakarta', '115100.00', 'Kopi/Teh Gratis, AC, Kamar Mandi Dalam', 8, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(99, 'INNCA The Amerta Private Villa, Solo', 'Executive Room', 'Menengah', 'Jl. Merak No.127, Pasar Kliwon, Surakarta', '919578.00', 'Kolam Renang Rooftop, Spa, Fine Dining', 7.3, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19'),
(100, 'SUPER OYO Capital O 1644 Hotel Griya Kencana', 'Economy Double', 'Ekonomis', 'Jl. Kenanga No.127, Serengan, Surakarta', '242917.00', 'Kasur Premium, Air Panas, Parkir', 4.2, 'default-hotel.jpg', '2026-06-30 06:20:56', '2026-07-06 08:47:19');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `preferences`
--

CREATE TABLE `preferences` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `preferensi`
--

CREATE TABLE `preferensi` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `rentang_harga` decimal(10,2) NOT NULL,
  `fasilitas` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_kamar` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rekomendasi`
--

CREATE TABLE `rekomendasi` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `penginapan_id` bigint UNSIGNED NOT NULL,
  `nilai_rekomendasi` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2025-12-28 05:47:21', '2025-12-28 05:47:21'),
(2, 'user', 'web', '2025-12-28 05:47:21', '2025-12-28 05:47:21');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rules`
--

CREATE TABLE `rules` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('FU5q4YIOvoCee4UXsyzNnLeqs9u5dkPxlZAvnsJi', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiR05SazhrZDQ4R2I0TGZtTXNhblFQTExLMmhMZksycURiRjlFd3kyaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wZW5naW5hcGFuIjtzOjU6InJvdXRlIjtzOjE2OiJhZG1pbi5wZW5naW5hcGFuIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1783570182),
('NvhsKCuCYW1MBwJXgGHWRdwR3RfeFUvrRvmkZply', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY0RsdndFODVxUmxDb281M2VrNExoaThuS2hkZW1EZFpZaHY4QmpOSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1783563171),
('RSRZ59vyDd78i8In8zxp9hYiecLDTl7pQJWv7HFv', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQjhITVNXUTNEZmg1V1NhU0ZFSmdhemRRQUk0U0tRczBKSUNPUVYxeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wZW5naW5hcGFuIjtzOjU6InJvdXRlIjtzOjE2OiJhZG1pbi5wZW5naW5hcGFuIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1783500861),
('vQiSxh5J23DT53Y5jN5fXSi5oWeLemQFBlXvwBUr', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQUhWWjQxVjhDbHBHeWxPVWtOYUMwdlJtWU1hd3cwSGV6azdvQzhDWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9oaXN0b3JpIjtzOjU6InJvdXRlIjtzOjEzOiJhZG1pbi5oaXN0b3JpIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1783513962);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@admin.com', NULL, '$2y$12$wOqrGMx9/xgGe5mBuWQQBOj6lo5iGhR3HvF.2ym9wF3HOHQMscCRi', NULL, '2025-12-28 05:49:41', '2025-12-28 05:49:41'),
(2, 'User 1', 'user1@gmail.com', NULL, '$2y$12$Fdl2ToScTXHR82.NMaHKwO4f/MLw/vuNbKdvwkmSUL1gBFAULxlRO', NULL, '2025-12-28 06:21:21', '2025-12-28 06:21:21'),
(3, 'User 2', 'user2@gmail.com', NULL, '$2y$12$gzuaUjNV0s3It8dVGfsZDeA.TN/WBpBu9oLr8NPOKAOwXDtK3eT2m', NULL, '2025-12-28 06:29:02', '2025-12-28 06:29:02'),
(4, 'Otto', 'test@gmail.com', NULL, '$2y$12$39azTbeLDRddS8r6Nq4NpeTQLr.di0vIrs5w8obW/ev.SLk8hFXFG', NULL, '2025-12-31 22:36:59', '2025-12-31 22:36:59'),
(5, 'Sahrul', 'sahrul@gmail.com', NULL, '$2y$12$6HjUn.ls9FRpsCcH6pxrsO2HFvCB9dl86kA7e1AUd/booQnu4WAi.', NULL, '2026-01-02 04:50:14', '2026-01-02 04:50:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `penginapan`
--
ALTER TABLE `penginapan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `preferences`
--
ALTER TABLE `preferences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `preferensi`
--
ALTER TABLE `preferensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `preferensi_user_id_foreign` (`user_id`);

--
-- Indexes for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rekomendasi_user_id_foreign` (`user_id`),
  ADD KEY `rekomendasi_penginapan_id_foreign` (`penginapan_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `rules`
--
ALTER TABLE `rules`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `penginapan`
--
ALTER TABLE `penginapan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `preferences`
--
ALTER TABLE `preferences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `preferensi`
--
ALTER TABLE `preferensi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rules`
--
ALTER TABLE `rules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `preferensi`
--
ALTER TABLE `preferensi`
  ADD CONSTRAINT `preferensi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  ADD CONSTRAINT `rekomendasi_penginapan_id_foreign` FOREIGN KEY (`penginapan_id`) REFERENCES `penginapan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rekomendasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
