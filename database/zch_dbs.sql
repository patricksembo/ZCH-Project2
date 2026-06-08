-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3308
-- Generation Time: Jun 05, 2026 at 11:20 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zch_dbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `home_pages`
--

CREATE TABLE `home_pages` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Home Page',
  `sliders` json DEFAULT NULL,
  `cta_blocks` json DEFAULT NULL,
  `about_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about_subtitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about_paragraph_1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `about_paragraph_2` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `about_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about_button_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats` json DEFAULT NULL,
  `leadership_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `leadership_highlight` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `leadership_intro` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `leaders` json DEFAULT NULL,
  `news_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `news_highlight` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `news_intro` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `news_items` json DEFAULT NULL,
  `partners_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `partners_subtitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `partners` json DEFAULT NULL,
  `bottom_cta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bottom_cta_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `bottom_cta_button_1_text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bottom_cta_button_1_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bottom_cta_button_2_text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bottom_cta_button_2_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bottom_cta_background_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_pages`
--

INSERT INTO `home_pages` (`id`, `title`, `sliders`, `cta_blocks`, `about_title`, `about_subtitle`, `about_paragraph_1`, `about_paragraph_2`, `about_image`, `about_button_url`, `stats`, `leadership_title`, `leadership_highlight`, `leadership_intro`, `leaders`, `news_title`, `news_highlight`, `news_intro`, `news_items`, `partners_title`, `partners_subtitle`, `partners`, `bottom_cta_title`, `bottom_cta_text`, `bottom_cta_button_1_text`, `bottom_cta_button_1_url`, `bottom_cta_button_2_text`, `bottom_cta_button_2_url`, `bottom_cta_background_image`, `created_at`, `updated_at`) VALUES
(1, 'Home Page', '[{\"title\": \"World-Class Health in Zomba by Sembo Patrick\", \"subtitle\": \"Providing compassionate care and advanced medical treatment to the community. Your health is our priority\", \"css_class\": \"slide1\", \"is_active\": true, \"button_url\": \"frontend.about\", \"button_text\": \"Read More\", \"background_image\": \"images/slider/slider-bg-1p.jpg\"}, {\"title\": \"We Care About Your Health\", \"subtitle\": \"We believe that healthcare is more than treatment -it is about listening, caring, supporting, and restoring hope\", \"css_class\": null, \"is_active\": true, \"button_url\": \"frontend.about\", \"button_text\": \"ABOUT US\", \"background_image\": \"images/slider/slider-bg-1a.jpg\"}, {\"title\": \"Best Medical Services\", \"subtitle\": \"With experienced healthcare professionals, modern medical facilities, and a patient-centered approach,.\", \"css_class\": null, \"is_active\": true, \"button_url\": \"frontend.services\", \"button_text\": \"SERVICES\", \"background_image\": \"images/slider/slider-bg-3o.jpg\"}]', '[{\"body\": \"24/7 emergency response for accidents, trauma, and urgent medical care.\", \"icon\": \"fa fa-phone\", \"type\": \"emergency\", \"phone\": \"+265 999\", \"title\": \"Emergency & Ambulance\", \"phone_link\": \"tel:+265999\"}, {\"body\": \"Maternity, Pediatrics, Surgery, and Outpatient services led by dedicated clinical teams.\", \"icon\": \"fa fa-stethoscope\", \"type\": \"departments\", \"title\": \"Key Departments\", \"button_url\": \"frontend.services\", \"button_text\": \"View Services\"}, {\"icon\": \"fa fa-hourglass-o\", \"type\": \"hours\", \"hours\": [{\"time\": \"08:00 - 17:00\", \"label\": \"Outpatient (Mon - Fri)\"}, {\"time\": \"08:00 - 12:00\", \"label\": \"Weekend Clinic (Sat)\"}, {\"time\": \"24 Hours\", \"label\": \"Emergency Department\"}], \"title\": \"Clinic & Visiting Hours\"}]', 'About Zomba Central Hospital', 'Serving the Community Since the 1930s', 'Zomba Central Hospital was established in the 1930s with a vision to provide quality healthcare services to the people of Zomba and surrounding districts. What started as a modest 50-bed facility has grown into a comprehensive healthcare institution serving thousands of patients every year.', 'Over the decades, we have continued to evolve by adopting modern medical technologies and expanding our services to meet growing healthcare needs. Our commitment to excellence, compassion, and patient-centered care remains strong.', 'images/about/1a.jpg', 'frontend.about', '[{\"icon\": \"fas fa-calendar-alt\", \"label\": \"Years of Service\", \"value\": \"90+\"}, {\"icon\": \"fas fa-users\", \"label\": \"Staff Members\", \"value\": \"500+\"}, {\"icon\": \"fas fa-bed\", \"label\": \"Hospital Beds\", \"value\": \"150+\"}, {\"icon\": \"fas fa-smile\", \"label\": \"Patients Served Annually\", \"value\": \"10K+\"}]', 'Hospital', 'Leadership', 'Meet the visionary leaders driving excellence, innovation, and compassionate care at Zomba Central Hospital.\nOur dedicated leadership team is committed to strengthening healthcare delivery, advancing medical services, and ensuring patient-centered care for every individual we serve.\nThrough professionalism, integrity, and strategic direction, they continue to shape the hospital into a trusted center of excellence in healthcare, research, and community service across Malawi.', '[{\"name\": \"Dr. Soulos Nyirenda\", \"image\": \"images/services/service-one1.jpg\", \"tab_id\": \"dormitory\", \"tab_label\": \"Hospital Director General\", \"button_url\": \"frontend.services\", \"paragraphs\": [\"Dr. Soulos Nyirenda is a Malawian medical doctor and public health administrator serving as Director General of Zomba Central Hospital, one of Malawi\'s largest tertiary referral hospitals. He is known for improving hospital operations, patient care delivery, and system-wide efficiency in Southern Malawi.\", \"He leads medical, administrative, and infrastructure functions for a referral network serving over four million people, while strengthening partnerships with the Ministry of Health and key international health programs.\"], \"button_text\": \"Read more\", \"bullet_points\": [\"Focus areas: hospital management, public health systems, and medical service delivery.\", \"Supports expansion of specialized services including surgical, pediatric, and obstetric care.\", \"Strengthens Zomba Central Hospital\'s teaching and research role within Malawi\'s referral network.\"]}, {\"name\": \"Dr.Delia Munthali Mabedi\", \"image\": \"images/services/service-three1a.jpg\", \"tab_id\": \"orthopedic\", \"tab_label\": \"Deputy Hospital Director\", \"button_url\": \"frontend.services\", \"paragraphs\": [\"Dr. Delia Munthali Mabedi is a Malawian physician and anesthesiologist serving as Deputy Hospital Director and Anesthetic Consultant at Zomba Central Hospital. She is recognized as one of Malawi\'s leading voices in anesthesia, intensive care, and perioperative patient safety.\", \"With training in medicine, anesthesia, and critical care, she combines hospital leadership with specialist clinical oversight, supporting service quality, workforce development, and safer surgical outcomes across Southern Malawi.\"], \"button_text\": \"Read more\", \"bullet_points\": [\"Focus areas: anesthesia, intensive care, perioperative medicine, and patient safety.\", \"Leadership: founding chairperson and former first female chairperson of the Society of Anaesthesiologists of Malawi.\", \"Advocates mentorship, protocol-driven care, and stronger national capacity in surgical and critical care services.\"]}, {\"name\": \"Mrs. Judith Chirwa\", \"image\": \"images/services/service-two1a.jpg\", \"tab_id\": \"sonogram\", \"tab_label\": \"Deputy Director, Nursing Dept\", \"button_url\": \"frontend.services\", \"paragraphs\": [\"Mrs. Judith Chirwa is a senior Malawian nurse and healthcare administrator serving as Deputy Director of the Nursing Department at Zomba Central Hospital. She is recognized for leadership in nursing management, clinical coordination, and patient care quality improvement.\", \"She oversees nursing operations across high-demand service areas, supports workforce planning and in-service training, and helps align hospital nursing systems with Malawi\'s national public health priorities.\"], \"button_text\": \"Read more\", \"bullet_points\": [\"Focus areas: nursing management, patient safety, and continuous professional development.\", \"Supports care delivery across internal medicine, pediatrics, surgery, and maternity services.\", \"Contributes to national goals on maternal health, infection control, and strengthened nursing practice.\"]}]', 'Latest', 'News', 'Stay updated with the latest announcements, hospital milestones, service updates, and public health information from Zomba Central Hospital and our partners.', '[{\"url\": \"frontend.news\", \"type\": \"news\", \"image\": \"images/blog/5a1a.jpg\", \"title\": \"Improving Emergency and Surgical Care Delivery\", \"excerpt\": \"Zomba Central Hospital continues to modernize urgent and specialist care pathways for better outcomes.\", \"category\": \"Latest News\"}, {\"url\": \"frontend.news\", \"type\": \"news\", \"image\": \"images/blog/7a1.jpg\", \"title\": \"Maternal and Child Health Services Expanded\", \"excerpt\": \"New service improvements support safer maternity care and stronger pediatric follow-up programs.\", \"category\": \"Latest News\"}, {\"url\": \"https://web.facebook.com/malawigovernment/?ref=embed_page#\", \"type\": \"facebook\", \"title\": \"Follow ZCH on Facebook\", \"excerpt\": \"View official announcements, public notices, and updates from the Malawi Government page.\", \"category\": \"Social Updates\", \"facebook_title\": \"Follow Us on Facebook\", \"facebook_embed_url\": \"https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fmalawigovernment%2F&tabs=timeline&width=340&height=700&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=false&appId\"}]', 'OUR PARTNERS', 'Collaborating with institutions and partners to deliver national impact.', '[{\"url\": \"https://www.bbc.com/\", \"logo\": \"images/partners/gov.jpg\", \"name\": \"Ministry of Health\"}, {\"url\": null, \"logo\": \"images/partners/giz1.jpg\", \"name\": \"GIZ Malawi\"}, {\"url\": null, \"logo\": \"images/partners/medical.jpg\", \"name\": \"Medical Council of Malawi\"}, {\"url\": null, \"logo\": \"images/partners/reunion.jpg\", \"name\": \"Réunion Médicale\"}, {\"url\": null, \"logo\": \"images/partners/unima1.jpg\", \"name\": \"University of Malawi\"}, {\"url\": null, \"logo\": \"images/partners/council.jpg\", \"name\": \"Zomba City Council\"}]', 'Dedicated to Your Health & Well-being', 'Our doors are always open for those in need of compassionate and professional healthcare. Join us in our mission to build a healthier community.', 'Get in Touch', 'frontend.contact', 'Our Services', 'frontend.services', 'images/background/appoinment.jpg', '2026-06-04 23:48:46', '2026-06-05 09:17:25');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_06_05_000001_create_home_pages_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ina4mUBTLPoJd10C03rI1xJZDtvFTRNpdM8jER1l', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoibWFwWDF5bTdlcm5vWmtZZEhXZWNTN1FybHg5eFh5dERhMTZOY0N0diI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTU6Imh0dHA6Ly96Y2gudGVzdCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6Ijk4ZmQwMmE0ZTdiMDU2NzQyMWE3YTdiNzlkMzA4MjdkMTdhMWU4ZjQ4YmFlNzNlMTcyMGRmODgzMjNlYzI1NTIiO3M6NjoidGFibGVzIjthOjE6e3M6NDA6IjY3ZmI5NzliYTM5NTI0ZTMwMzNiNmZkMmE2MmZiMjNiX2NvbHVtbnMiO2E6Mjp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6InRpdGxlIjtzOjU6ImxhYmVsIjtzOjU6IlRpdGxlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoidXBkYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiVXBkYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319fXM6ODoiZmlsYW1lbnQiO2E6MDp7fX0=', 1780658254),
('JD3zF1XFbXdFb9ozbY0gTbZ2cwLD6Rkd2nUtlxIN', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoibEFnOHBub0N2OVAybVFPaUt3YkxUSTN5bmJsMmhseWNyc05rY2hTeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly96Y2gudGVzdC9hYm91dCI7czo1OiJyb3V0ZSI7czoxNDoiZnJvbnRlbmQuYWJvdXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YTowOnt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiOThmZDAyYTRlN2IwNTY3NDIxYTdhN2I3OWQzMDgyN2QxN2ExZThmNDhiYWU3M2UxNzIwZGY4ODMyM2VjMjU1MiI7czo2OiJ0YWJsZXMiO2E6MTp7czo0MDoiNjdmYjk3OWJhMzk1MjRlMzAzM2I2ZmQyYTYyZmIyM2JfY29sdW1ucyI7YToyOntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NToidGl0bGUiO3M6NToibGFiZWwiO3M6NToiVGl0bGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJVcGRhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fX19czo4OiJmaWxhbWVudCI7YTowOnt9fQ==', 1780657613);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@zch.gov.mw', NULL, '$2y$12$re2cAMz76RRZpC/y6r9iMeEnCbsszeny6MCwyZmoPlZBIrMN8KtB2', NULL, '2026-06-04 09:42:11', '2026-06-04 09:42:11'),
(2, 'Test User', 'test@example.com', '2026-06-05 08:05:46', '$2y$12$VZ4dhi7efaODwWQDpPX1r.j7idCZCO.IiWDwhRPilOy3ma3Qs12NO', '936mI5Vlss', '2026-06-05 08:05:46', '2026-06-05 08:05:46');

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `home_pages`
--
ALTER TABLE `home_pages`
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
-- AUTO_INCREMENT for table `home_pages`
--
ALTER TABLE `home_pages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
