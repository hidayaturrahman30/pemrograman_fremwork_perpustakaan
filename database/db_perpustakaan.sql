-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2026 at 03:19 AM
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
-- Database: `db_perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `publisher` varchar(255) NOT NULL,
  `year` year(4) NOT NULL,
  `isbn` varchar(30) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `cover` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `category_id`, `title`, `author`, `publisher`, `year`, `isbn`, `stock`, `cover`, `description`, `created_at`, `updated_at`) VALUES
(22, 8, 'Comic 8', 'Pandji prajiwaksono', 'Stand up Indonesia', '2024', '978-602-001-1', 2, 'covers/6yiS1RzFmvpTjMYM5fGJMy9bX6h79gmAQYdMpDd4.jpg', 'Panduan lengkap membuat web dinamis.', '2026-11-26 19:08:28', '2026-11-26 19:41:37'),
(23, 8, 'Naruto VOL 2', 'Masashi Kisimoto', 'Dayat', '2026', '978-602-001-2', 7, 'covers/dBCkGOvq2wgw0AkJNSFwKSj4J0WxkrGH5YjpDr1B.jpg', 'Naruto manga', '2026-11-26 19:14:03', '2026-12-17 19:20:19'),
(26, 8, 'Comic Boruto Blue Vortex 4', 'Masashi Kisimoto', 'Dayat', '2026', '978-602-001-3', 4, 'covers/eX4Wblhmq98HWZJNJ8gzpBDQjcS5b4KPRwCpnSZB.png', 'Anak Naruto', '2026-12-17 19:09:23', '2026-12-17 19:25:52'),
(27, 8, 'Comic Naruto Vol12', 'Masashi Kisimoto', 'Dayat', '2026', '978-602-001-4', 7, 'covers/eCRO9xZTIdOFtvRP3uN2SkxrVGwhLeHrarN5zRSQ.jpg', 'anjay', '2026-12-17 19:10:41', '2026-12-17 19:10:41'),
(28, 8, 'Comic Boruto Blue Vortex 6', 'Masashi Kisimoto', 'Dayat', '2026', '978-602-001-5', 5, 'covers/cXCGS5PPbjgmUbGTzLPHbVFonwabFtgpZxdQjPgD.jpg', 'Anak naruto', '2026-12-17 19:14:00', '2026-12-17 19:14:00'),
(29, 8, 'Comic Boruto Blue Vortex7', 'Masashi Kisimoto', 'Dayat', '2026', '978-602-001-6', 7, 'covers/GOl4L3A0Vv4k0hgi0NNbidELcpf8UfhBv24FsV66.jpg', 'Anak Naruto', '2026-12-17 19:15:02', '2026-12-17 19:15:02'),
(30, 8, 'Comic Boruto Blue Vortex cap 5', 'Masashi Kisimoto', 'Dayat', '2026', '978-602-001-7', 7, 'covers/lMPUBcrA8S2RG8hNXu3XXPrldoh20h8IBSAUiVFe.jpg', 'MOMOSIKHI', '2026-12-17 19:16:40', '2026-12-17 19:16:40'),
(31, 8, 'Comic Boruto Blue Vortex 4', 'Masashi Kisimoto', 'Dayat', '2026', '978-602-001-9', 7, 'covers/CO6eQ8vsF5itIsnJEGjFyi7pRgOCxI480QNzrpqd.jpg', NULL, '2026-12-17 19:19:43', '2026-12-17 19:19:43'),
(32, 8, 'Comic Boruto Blue Vortex 9', 'Masashi Kisimoto', 'Dayat', '2026', '978-602-001-8', 7, 'covers/iJQKKjxXX1XqUvaX2OjXCOiPsZPVhmBl9TELrdrT.jpg', 'Ncao Ama Labo ana na', '2026-12-17 19:21:37', '2026-12-17 19:21:37'),
(33, 8, 'Comic Boruto Blue Vortex 9', 'Masashi Kisimoto', 'Dayat', '2026', '978-602-001-10', 7, 'covers/l1IXgsUkNAtqG10jm9SiazUBsC8HBRakTfZA6BUj.jpg', 'hiu', '2026-12-17 19:22:43', '2026-12-17 19:22:43');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(7, 'Teknologi Informasi', 'teknologi-informasi', '2026-11-26 19:08:28', '2026-11-26 19:08:28'),
(8, 'Manga', 'manga', '2026-11-26 19:11:54', '2026-11-26 19:11:54');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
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
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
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
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan','terlambat') NOT NULL DEFAULT 'dipinjam',
  `fine` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `book_id`, `loan_date`, `due_date`, `return_date`, `status`, `fine`, `created_at`, `updated_at`) VALUES
(19, 28, 23, '2026-11-27', '2026-12-04', '2026-12-18', 'terlambat', 14000, '2026-11-26 19:25:36', '2026-12-17 19:20:19'),
(20, 30, 26, '2026-12-18', '2026-12-25', NULL, 'dipinjam', 0, '2026-12-17 19:25:52', '2026-12-17 19:25:52');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_30_030502_add_library_fields_to_users_table', 1),
(5, '2026_10_30_030615_create_categories_table', 1),
(6, '2026_10_30_030632_create_books_table', 1),
(7, '2026_10_30_030643_create_loans_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','member') NOT NULL DEFAULT 'member',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `member_code` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `member_code`, `phone`, `address`) VALUES
(28, 'Hidayaturrahman', 'hdytrhmn23@gmail.com', NULL, '$2y$12$i4FYez5iy9PtGz3JjOKndeoswxYJTQkPNPdCV6AEoJgIFAAomG89S', 'member', NULL, '2026-11-26 19:06:23', '2026-11-26 19:06:23', NULL, NULL, NULL),
(29, 'Petugas Admin', 'admin@perpus.local', NULL, '$2y$12$tzSwazxgT1aQP5ePHe85sOlmGPjQszXEg13.Z2xz.Lreh7JlV0j.y', 'admin', '4bEOT38zQsw3XkiEI1UO5C2t0u0feAmnsNkn6lFxKQHzQ1OlGkJWsBRR42jD', '2026-11-26 19:08:27', '2026-11-26 19:08:27', 'ADM-001', NULL, NULL),
(30, 'Siswa Percobaan', 'member@perpus.local', NULL, '$2y$12$zOekMXugFY3RgDytiNQcI.fOnKT4j2LE.rCcSodEqgUpafbmdXQcq', 'member', NULL, '2026-11-26 19:08:28', '2026-11-26 19:08:28', 'MBR-2026-001', NULL, NULL),
(35, 'Hidayaturrahman', 'dayat@gmail.com', NULL, '$2y$12$Pnyl8k187w3TxdzIcAoIsei5R2zZ.YTtFp2Rw/lpbQXv8ZLocA8n.', 'member', NULL, '2026-12-24 09:49:17', '2026-12-24 09:49:17', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `books_isbn_unique` (`isbn`),
  ADD KEY `books_category_id_foreign` (`category_id`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loans_user_id_foreign` (`user_id`),
  ADD KEY `loans_book_id_foreign` (`book_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_member_code_unique` (`member_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
