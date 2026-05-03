-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 07, 2026 at 10:59 AM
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
-- Database: `servis_hp`
--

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
(1, '2024_01_01_000000_create_users_table', 1),
(2, '2024_01_01_000001_create_servis_hp_table', 1),
(3, '2024_01_01_000002_create_riwayat_status_table', 1),
(4, '2026_03_20_165030_create_sessions_table', 2),
(5, '2024_01_02_000000_add_cancel_to_servis_hp', 3),
(6, '2024_01_03_000000_add_detail_fields_to_servis_hp', 3),
(8, '2026_04_04_071528_tambah_update_status', 4),
(9, '2026_04_04_083024_update_status_enum_servis_hp', 5);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_status`
--

CREATE TABLE `riwayat_status` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `servis_hp_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('diterima','proses','selesai','antri','proses_cek','proses_perbaikan','selesai_ambil','selesai_belum_ambil','cancel_ambil','cancel_belum_ambil') NOT NULL,
  `keterangan` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_status`
--

INSERT INTO `riwayat_status` (`id`, `servis_hp_id`, `status`, `keterangan`, `user_id`, `created_at`, `updated_at`) VALUES
(11, 7, 'diterima', 'HP diterima di counter layanan.', 1, '2026-04-04 00:35:14', '2026-04-04 00:35:14'),
(12, 6, 'diterima', 'ORDER DIBATALKAN. Alasan: m,', 1, '2026-04-04 00:36:37', '2026-04-04 00:36:37'),
(13, 7, 'proses', 'HP sedang dalam proses perbaikan.', 2, '2026-04-04 00:37:08', '2026-04-04 00:37:08'),
(14, 8, 'diterima', 'HP diterima di counter layanan.', 1, '2026-04-04 00:46:34', '2026-04-04 00:46:34'),
(15, 8, 'proses', 'HP sedang dalam proses perbaikan.', 2, '2026-04-04 00:47:14', '2026-04-04 00:47:14'),
(16, 8, 'diterima', 'ORDER DIBATALKAN. Alasan: wdsfds', 1, '2026-04-04 01:25:05', '2026-04-04 01:25:05'),
(17, 7, 'diterima', 'HP diterima dan siap diperiksa.', 2, '2026-04-04 01:31:56', '2026-04-04 01:31:56'),
(18, 7, 'selesai_belum_ambil', '', 2, '2026-04-04 01:32:58', '2026-04-04 01:32:58'),
(19, 7, 'proses_perbaikan', '', 2, '2026-04-04 01:33:28', '2026-04-04 01:33:28'),
(20, 7, 'cancel_belum_ambil', '', 2, '2026-04-04 01:33:59', '2026-04-04 01:33:59'),
(21, 7, 'proses_cek', '', 2, '2026-04-04 01:34:17', '2026-04-04 01:34:17'),
(22, 7, 'selesai_ambil', '', 2, '2026-04-04 02:14:54', '2026-04-04 02:14:54'),
(23, 7, 'diterima', 'HP diterima dan siap diperiksa.', 2, '2026-04-04 22:19:23', '2026-04-04 22:19:23'),
(24, 7, 'antri', '', 2, '2026-04-04 22:19:29', '2026-04-04 22:19:29'),
(25, 7, 'proses_cek', '', 2, '2026-04-04 22:19:32', '2026-04-04 22:19:32'),
(26, 7, 'proses_perbaikan', '', 2, '2026-04-04 22:19:37', '2026-04-04 22:19:37'),
(27, 7, 'proses', 'HP sedang dalam proses perbaikan.', 2, '2026-04-04 22:19:41', '2026-04-04 22:19:41'),
(28, 7, 'selesai', 'Perbaikan selesai. HP siap diambil.', 2, '2026-04-04 22:19:44', '2026-04-04 22:19:44'),
(29, 7, 'selesai_ambil', '', 2, '2026-04-04 22:20:58', '2026-04-04 22:20:58'),
(30, 7, 'selesai_belum_ambil', '', 2, '2026-04-04 22:21:03', '2026-04-04 22:21:03'),
(31, 7, 'cancel_ambil', '', 2, '2026-04-04 22:21:07', '2026-04-04 22:21:07'),
(32, 7, 'cancel_belum_ambil', '', 2, '2026-04-04 22:21:11', '2026-04-04 22:21:11'),
(33, 7, 'selesai_belum_ambil', '', 2, '2026-04-04 22:21:19', '2026-04-04 22:21:19'),
(34, 9, 'diterima', 'HP diterima di counter layanan.', 1, '2026-04-04 22:50:30', '2026-04-04 22:50:30'),
(35, 9, 'antri', '', 2, '2026-04-05 02:08:59', '2026-04-05 02:08:59'),
(36, 9, 'diterima', '', 2, '2026-04-05 02:12:25', '2026-04-05 02:12:25'),
(37, 9, 'proses_cek', '', 2, '2026-04-05 02:12:29', '2026-04-05 02:12:29'),
(38, 9, 'selesai_ambil', '', 2, '2026-04-05 02:13:33', '2026-04-05 02:13:33'),
(39, 10, 'diterima', 'HP diterima di counter layanan.', 1, '2026-04-05 02:17:35', '2026-04-05 02:17:35'),
(40, 9, 'selesai_ambil', 'lembiru', 2, '2026-04-05 05:10:57', '2026-04-05 05:10:57'),
(41, 10, 'proses_perbaikan', 'ganti komponen', 2, '2026-04-05 07:30:50', '2026-04-05 07:30:50'),
(42, 10, 'selesai', '', 2, '2026-04-05 07:31:28', '2026-04-05 07:31:28'),
(43, 10, 'selesai', '', 2, '2026-04-05 07:31:28', '2026-04-05 07:31:28');

-- --------------------------------------------------------

--
-- Table structure for table `servis_hp`
--

CREATE TABLE `servis_hp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomor_tiket` varchar(255) NOT NULL,
  `nama_pelanggan` varchar(255) NOT NULL,
  `no_hp_pelanggan` varchar(255) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `merk_hp` varchar(255) NOT NULL,
  `model_hp` varchar(255) NOT NULL,
  `imei_sn` varchar(255) DEFAULT NULL,
  `kelengkapan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`kelengkapan`)),
  `kelengkapan_lain` varchar(255) DEFAULT NULL,
  `warna_hp` varchar(255) DEFAULT NULL,
  `keluhan` text NOT NULL,
  `riwayat_kerusakan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`riwayat_kerusakan`)),
  `riwayat_kerusakan_lain` varchar(255) DEFAULT NULL,
  `sandi_layar` varchar(255) DEFAULT NULL,
  `catatan_teknisi` text DEFAULT NULL,
  `status` enum('diterima','antri','proses_cek','proses_perbaikan','proses','selesai','selesai_ambil','selesai_belum_ambil','cancel_ambil','cancel_belum_ambil') NOT NULL DEFAULT 'diterima',
  `dibatalkan` tinyint(1) NOT NULL DEFAULT 0,
  `alasan_batal` text DEFAULT NULL,
  `tanggal_batal` timestamp NULL DEFAULT NULL,
  `estimasi_biaya` decimal(10,2) DEFAULT NULL,
  `garansi` varchar(255) DEFAULT NULL,
  `kondisi_hp` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`kondisi_hp`)),
  `catatan` text DEFAULT NULL,
  `biaya_final` decimal(10,2) DEFAULT NULL,
  `user_layanan_id` bigint(20) UNSIGNED NOT NULL,
  `user_teknisi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teknisi_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`teknisi_ids`)),
  `tanggal_masuk` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggal_selesai` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `servis_hp`
--

INSERT INTO `servis_hp` (`id`, `nomor_tiket`, `nama_pelanggan`, `no_hp_pelanggan`, `alamat`, `merk_hp`, `model_hp`, `imei_sn`, `kelengkapan`, `kelengkapan_lain`, `warna_hp`, `keluhan`, `riwayat_kerusakan`, `riwayat_kerusakan_lain`, `sandi_layar`, `catatan_teknisi`, `status`, `dibatalkan`, `alasan_batal`, `tanggal_batal`, `estimasi_biaya`, `garansi`, `kondisi_hp`, `catatan`, `biaya_final`, `user_layanan_id`, `user_teknisi_id`, `teknisi_ids`, `tanggal_masuk`, `tanggal_selesai`, `created_at`, `updated_at`) VALUES
(5, 'SHP202604040001', 'budi', '0812345678', 'malang', 'iphone', 'a42', '123980923423', '[\"sim1\",\"sim2\"]', NULL, 'puthi', 'layar pecah', '[\"jatuh\"]', 'asdas', 'absnsd', NULL, 'diterima', 1, 'nlknlk', '2026-04-04 00:31:27', NULL, NULL, '{\"lcd_touch\":\"abnormal\",\"power_button\":\"normal\",\"volume_button\":\"abnormal\",\"home_button\":null,\"fingerprint\":null,\"face_id\":null,\"truetone\":null,\"kamera_depan\":null,\"kamera_belakang\":null,\"flash\":null,\"signal_sim\":null,\"wifi\":null,\"bluetooth\":null,\"gps\":null,\"speaker_atas\":null,\"speaker_bawah\":null,\"mikrofon\":null,\"getar\":null,\"charger_port\":null}', 'das', NULL, 1, 2, '[\"2\"]', '2026-04-04 00:28:53', NULL, '2026-04-04 00:28:53', '2026-04-04 00:31:27'),
(6, 'SHP202604040002', 'doni', '083824123', 'bululawang', 'samsing', 'a32', '1232132131', '[\"sim1\",\"sim2\"]', 'pojoi', 'biru', 'opipo', '[\"jatuh\"]', 'iojoijojo', 'oijoij', NULL, 'diterima', 1, 'm,', '2026-04-04 00:36:37', NULL, NULL, '{\"lcd_touch\":null,\"power_button\":\"normal\",\"volume_button\":null,\"home_button\":null,\"fingerprint\":null,\"face_id\":\"abnormal\",\"truetone\":null,\"kamera_depan\":null,\"kamera_belakang\":null,\"flash\":null,\"signal_sim\":\"abnormal\",\"wifi\":null,\"bluetooth\":null,\"gps\":null,\"speaker_atas\":null,\"speaker_bawah\":null,\"mikrofon\":null,\"getar\":null,\"charger_port\":null}', 'oijoij', NULL, 1, 2, '[\"2\"]', '2026-04-04 00:33:58', NULL, '2026-04-04 00:33:58', '2026-04-04 00:36:37'),
(7, 'SHP202604040003', 'doni', '083824123', 'bululawang', 'samsing', 'a32', '1232132131', '[\"sim1\",\"sim2\"]', 'pojoi', 'biru', 'opipo', '[\"jatuh\"]', 'iojoijojo', 'oijoij', NULL, 'selesai_belum_ambil', 0, NULL, NULL, NULL, NULL, '{\"lcd_touch\":null,\"power_button\":null,\"volume_button\":null,\"home_button\":null,\"fingerprint\":null,\"face_id\":null,\"truetone\":null,\"kamera_depan\":null,\"kamera_belakang\":null,\"flash\":null,\"signal_sim\":null,\"wifi\":null,\"bluetooth\":null,\"gps\":null,\"speaker_atas\":null,\"speaker_bawah\":null,\"mikrofon\":null,\"getar\":null,\"charger_port\":null}', 'oijoij', NULL, 1, 2, '[\"2\"]', '2026-04-04 00:35:14', '2026-04-04 22:19:44', '2026-04-04 00:35:14', '2026-04-04 22:21:19'),
(8, 'SHP202604040004', 'adasdasd', '08392123213123', 'malang', 'samsung', 'A53', '1239123123', '[\"sim1\",\"sim2\"]', 'headset', 'hitam', 'tidak bisa cas', '[\"jatuh\",\"air\"]', 'modif pelk', '1233', NULL, 'proses', 1, 'wdsfds', '2026-04-04 01:25:05', 123333.00, 'asdasd', '{\"lcd_touch\":null,\"power_button\":\"normal\",\"volume_button\":null,\"home_button\":null,\"fingerprint\":null,\"face_id\":\"abnormal\",\"truetone\":null,\"kamera_depan\":null,\"kamera_belakang\":null,\"flash\":null,\"signal_sim\":null,\"wifi\":\"normal\",\"bluetooth\":null,\"gps\":null,\"speaker_atas\":null,\"speaker_bawah\":null,\"mikrofon\":null,\"getar\":null,\"charger_port\":null}', 'asdasd', NULL, 1, 2, '[\"2\"]', '2026-04-04 00:46:34', NULL, '2026-04-04 00:46:34', '2026-04-04 01:25:05'),
(9, 'SHP202604050001', 'tio', '08123456789', 'kepanjen', 'samsung', 'A12', '123789123', '[\"sim1\",\"sim2\",\"sdcard\",\"slot_sim\",\"dusbok\"]', 'headset', 'hitam', 'tidak bisa cas', '[\"jatuh\"]', 'pernah dicas dengan cas laptop', 'Z', 'kobong', 'selesai_ambil', 0, NULL, NULL, 200000.00, NULL, '{\"lcd_touch\":\"normal\",\"power_button\":\"abnormal\",\"volume_button\":\"normal\",\"home_button\":\"normal\",\"fingerprint\":\"normal\",\"face_id\":\"normal\",\"truetone\":\"normal\",\"kamera_depan\":\"normal\",\"kamera_belakang\":\"abnormal\",\"flash\":\"abnormal\",\"signal_sim\":\"normal\",\"wifi\":\"abnormal\",\"bluetooth\":\"abnormal\",\"gps\":\"abnormal\",\"speaker_atas\":\"abnormal\",\"speaker_bawah\":\"normal\",\"mikrofon\":\"normal\",\"getar\":\"normal\",\"charger_port\":\"normal\"}', 'selesai hari jum\'at', 300000.00, 1, 2, '[\"2\"]', '2026-04-04 22:50:30', '2026-04-05 02:13:33', '2026-04-04 22:50:30', '2026-04-05 05:10:57'),
(10, 'SVC202604050002', 'tio', '08123213', 'malang', 'samsung', 'a12', '12312321312', '[\"sim1\",\"sim2\",\"sdcard\"]', NULL, 'hitam', 'terbanting', '[\"jatuh\"]', NULL, '123123', 'ada komponen charger yang rusak', 'selesai', 0, NULL, NULL, NULL, NULL, '{\"lcd_touch\":null,\"power_button\":null,\"volume_button\":null,\"home_button\":null,\"fingerprint\":null,\"face_id\":null,\"truetone\":null,\"kamera_depan\":null,\"kamera_belakang\":null,\"flash\":null,\"signal_sim\":null,\"wifi\":null,\"bluetooth\":null,\"gps\":null,\"speaker_atas\":null,\"speaker_bawah\":null,\"mikrofon\":null,\"getar\":null,\"charger_port\":null}', NULL, 300000.00, 1, 2, '[\"4\"]', '2026-04-05 02:17:35', '2026-04-05 07:31:28', '2026-04-05 02:17:35', '2026-04-05 07:31:28');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1QxdnaVDezfVidlFX7FrFO2uofqoB5KMw3gqfH6u', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVjc2MHV4Q2lTOFlIT0xtdE5oUzB1MVB3MzBWU212UTVWM1VWZkxoUCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMjoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL3Rla25pc2kvMTAiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyOToiaHR0cDovL2xvY2FsaG9zdDo4MDAwL25vdGEvMTAiO3M6NToicm91dGUiO3M6OToibm90YS5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1775391069),
('IMMvpKyizFlDFFNh9ive0OefRRsS9y3QQ8oBe1pY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieUZBZXZYdGV6anNCdk9xZkZ1VGU0VHJyNm9jZlhWUThUb1BPTUlteSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1775400091),
('KSwVkUSMTERY5XTgN9Qf40KosgJFwBEGvNzu3Gko', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidlVkZzEyUDA1VGNudTRmWDVqRzhtWXNSeG1Yb3Z1WGdVSUZ4MGVpaiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMjoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL3Rla25pc2kvMTAiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozMjoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL3Rla25pc2kvMTAiO3M6NToicm91dGUiO3M6MTI6InRla25pc2kuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1775390966),
('LytixzZfOn4okgICLzf7Md7ardJmXnrS5ckYNO4e', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoibXE5cE5Xd2VLdFZMYld0ZXkycjA4WlZzN3FCb25HRkdLU2E4YUpZcCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1775382469),
('mVd0MBufguKe3Zjk3s35Py9bOWzHXaEq27WN1XiU', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMGJ6cXJpN2s4dVNsaDQ5ZDhTUER2TmZtbm9LdTMxblFtRnZ2QzJXNCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC90ZWtuaXNpLzEwIjtzOjU6InJvdXRlIjtzOjEyOiJ0ZWtuaXNpLnNob3ciO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1775382769);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('layanan','teknisi') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Staff Layanan', 'layanan@servis.com', '$2y$12$/Pe/cCRTlYrHyzGY6PQWseBD/R1fcY7FihABqhbc0JmlydYGkzEMO', 'layanan', '2026-03-20 09:48:30', '2026-03-20 09:48:30'),
(2, 'Vicki', 'vicki@servis.com', '$2y$12$ofrzDv2z.P7Tiwdze/Bz2eDGqmnaJyQRUg3YhEwwBA0t7eluq3w7G', 'teknisi', '2026-03-20 09:48:31', '2026-04-04 20:48:26'),
(4, 'budi', 'budi@servis.com', '$2y$12$D5p7K88h/Nsf7CjTeZ3gnegvSHABUXiQP/T1FRjfB73ws3w9V5P9W', 'teknisi', '2026-04-04 22:52:57', '2026-04-04 22:52:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD PRIMARY KEY (`id`),
  ADD KEY `riwayat_status_servis_hp_id_foreign` (`servis_hp_id`),
  ADD KEY `riwayat_status_user_id_foreign` (`user_id`);

--
-- Indexes for table `servis_hp`
--
ALTER TABLE `servis_hp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `servis_hp_nomor_tiket_unique` (`nomor_tiket`),
  ADD KEY `servis_hp_user_layanan_id_foreign` (`user_layanan_id`),
  ADD KEY `servis_hp_user_teknisi_id_foreign` (`user_teknisi_id`);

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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `servis_hp`
--
ALTER TABLE `servis_hp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD CONSTRAINT `riwayat_status_servis_hp_id_foreign` FOREIGN KEY (`servis_hp_id`) REFERENCES `servis_hp` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `riwayat_status_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `servis_hp`
--
ALTER TABLE `servis_hp`
  ADD CONSTRAINT `servis_hp_user_layanan_id_foreign` FOREIGN KEY (`user_layanan_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `servis_hp_user_teknisi_id_foreign` FOREIGN KEY (`user_teknisi_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
