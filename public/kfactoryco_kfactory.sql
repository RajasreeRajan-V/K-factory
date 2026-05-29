-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 29, 2026 at 04:31 AM
-- Server version: 10.11.16-MariaDB-cll-lve
-- PHP Version: 8.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kfactoryco_kfactory`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tagline1` varchar(255) DEFAULT NULL,
  `tagline2` varchar(255) DEFAULT NULL,
  `title1` varchar(255) DEFAULT NULL,
  `title2` varchar(255) DEFAULT NULL,
  `desc` longtext DEFAULT NULL,
  `background_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `tagline1`, `tagline2`, `title1`, `title2`, `desc`, `background_image`, `created_at`, `updated_at`) VALUES
(1, 'tagline1', 'tagline2', 'title1', 'title2', 'At K Factory Interior Solutions, we don’t just design spaces we create experiences. Every home, office, or commercial project we take on is built with passion, precision, and a commitment to bring your vision to life.\r\n\r\nWith our own modular manufacturing facility, equipped with CNC routing, lamination & mica pressing, edge banding, and advanced drilling systems, we blend technology with craftsmanship to deliver interiors that are stylish, durable, and timeless.\r\n\r\nFrom cozy living rooms to modern workplaces, our skilled team ensures seamless execution, detail in every finish, and spaces that don’t just look good they feel right. Across Kerala, we are proud to be the trusted partner for contractors, designers, and architects.', 'about_us/FEEhXAQozfpdHxZaFd6eIxCkyIgOU6Lb2IgGw18P.jpg', NULL, '2025-09-19 00:18:58'),
(2, NULL, NULL, NULL, NULL, NULL, NULL, '2025-09-19 00:29:27', '2025-09-19 00:29:27'),
(3, NULL, NULL, NULL, NULL, 'abcd', NULL, '2025-09-19 00:31:24', '2025-09-19 00:31:24'),
(4, NULL, NULL, NULL, NULL, 'abcd', NULL, '2025-09-19 00:36:10', '2025-09-19 00:36:10'),
(5, NULL, NULL, NULL, NULL, 'asasss', NULL, '2025-09-19 00:38:13', '2025-09-19 00:38:13'),
(6, NULL, NULL, NULL, NULL, 'asasss', 'about_us/m2vL49ajj0jShgSp3IpxiU8Abmtu1jfFoFuhC685.jpg', '2025-09-19 00:38:51', '2025-09-19 00:38:51'),
(7, 'Crafting Dreams', 'Shaping Spaces', 'Designing Spaces', 'Defining Dreams', 'At K Factory Interior Solutions, we don’t just design spaces we create experiences. Every home, office, or commercial project we take on is built with passion, precision, and a commitment to bring your vision to life.\r\n\r\nWith our own modular manufacturing facility, equipped with CNC routing, lamination & mica pressing, edge banding, and advanced drilling systems, we blend technology with craftsmanship to deliver interiors that are stylish, durable, and timeless.\r\n\r\nFrom cozy living rooms to modern workplaces, our skilled team ensures seamless execution, detail in every finish, and spaces that don’t just look good they feel right. Across Kerala, we are proud to be the trusted partner for contractors, designers, and architects.', 'about_us/J6IqAwpYFATkfMZndR3ANtL5HbXkj86i9AsIGC8R.jpg', '2025-09-19 00:45:33', '2025-09-19 00:54:30'),
(8, 'Crafting Dreams', 'Shaping Spaces', 'Designing Spaces', 'Defining Dreams', 'At K Factory Interior Solutions, we don’t just design spaces we create experiences. Every home, office, or commercial project we take on is built with passion, precision, and a commitment to bring your vision to life.\r\n\r\nWith our own modular manufacturing facility, equipped with CNC routing, lamination & mica pressing, edge banding, and advanced drilling systems, we blend technology with craftsmanship to deliver interiors that are stylish, durable, and timeless.\r\n\r\nFrom cozy living rooms to modern workplaces, our skilled team ensures seamless execution, detail in every finish, and spaces that don’t just look good they feel right. Across Kerala, we are proud to be the trusted partner for contractors, designers, and architects.', 'about_us/gn7FVmzXQGN6leB5gXs4x5GyufY3vZTM9CsGKsdb.jpg', '2025-09-20 09:35:37', '2025-09-21 12:37:13'),
(9, 'Crafting Dreams', 'Shaping Spaces', 'Designing Spaces', 'Defining Dreams.', 'At K Factory Interior Solutions, we don’t just design spaces we create experiences. Every home, office, or commercial project we take on is built with passion, precision, and a commitment to bring your vision to life. With our own modular manufacturing facility, equipped with CNC routing, lamination & mica pressing, edge banding, and advanced drilling systems, we blend technology with craftsmanship to deliver interiors that are stylish, durable, and timeless. From cozy living rooms to modern workplaces, our skilled team ensures seamless execution, detail in every finish, and spaces that don’t just look good they feel right. Across Kerala, we are proud to be the trusted partner for contractors, designers, and architects.', 'about_us/kiYf8uz9utAl1bVuMYUGDTY1SJYerAbKyoZUmZww.jpg', '2025-09-22 06:37:06', '2025-09-24 23:45:40'),
(10, 'Crafting Dreams', 'Shaping Spaces', 'Designing Spaces', 'Defining Dreams', 'At K Factory Interior Solutions, we don’t just design spaces we create experiences. Every home, office, or commercial project we take on is built with passion, precision, and a commitment to bring your vision to life. With our own modular manufacturing facility, equipped with CNC routing, lamination & mica pressing, edge banding, and advanced drilling systems, we blend technology with craftsmanship to deliver interiors that are stylish, durable, and timeless. From cozy living rooms to modern workplaces, our skilled team ensures seamless execution, detail in every finish, and spaces that don’t just look good they feel right. Across Kerala, we are proud to be the trusted partner for contractors, designers, and architects.', 'about_us/PWT2FFCTrsTqziAaoWX8bhZ9bFSEHiDYCHh7UeeW.jpg', '2025-09-25 04:35:21', '2025-09-25 04:35:47'),
(11, 'nooooooooooooooooooo', 'Shaping Spaces.', 'rono', 'Defining Dreams.', 'yess can test', 'about_us/7DadmMmWBjIlTkXkc8FEFNMBpvYE4SlLrpp2ts7B.jpg', '2025-09-26 23:54:08', '2025-09-30 00:01:41'),
(12, 'Crafting Dreams', 'Shaping Spaces', 'Designing Spaces', 'Defining Dreams', 'At K Factory Interior Solutions, we don’t just design spaces we create experiences. Every home, office, or commercial project we take on is built with passion, precision, and a commitment to bring your vision to life. With our own modular manufacturing facility, equipped with CNC routing, lamination & mica pressing, edge banding, and advanced drilling systems, we blend technology with craftsmanship to deliver interiors that are stylish, durable, and timeless. From cozy living rooms to modern workplaces, our skilled team ensures seamless execution, detail in every finish, and spaces that don’t just look good they feel right. Across Kerala, we are proud to be the trusted partner for contractors, designers, and architects.', 'about_us/qbU00317G0UUd7ZNFEm7mcE9sDdojuNHGx8QUIT7.jpg', '2025-09-30 00:44:23', '2025-09-30 03:32:01');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@gmail.com', '$2y$12$McY0LeqN0sIp1BJPsKgO8OaDxyndXnBfnLJck4E9Va6AzZDxDM/PO', NULL, '2025-09-24 22:58:04', '2025-09-24 22:58:04');

-- --------------------------------------------------------

--
-- Table structure for table `ads`
--

CREATE TABLE `ads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `tagline1` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `desc` longtext DEFAULT NULL,
  `background_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ads`
--

INSERT INTO `ads` (`id`, `tagline`, `tagline1`, `title`, `desc`, `background_image`, `created_at`, `updated_at`) VALUES
(5, 'Interior Design', 'Home Styling', 'Home Interior Design', 'Step into elegance with K Interior Design’s 2024 collection. From architectural planning to 3D visualization and project execution, we craft living spaces that balance style, comfort, and functionality. Your dream home begins here.', 'ads/kSFSYbMUBYJYIYt8L8EP1bRH6J1HCRURqSfDeZKv.jpg', '2025-09-22 05:52:16', '2025-09-22 05:52:16'),
(7, 'Modular Kitchen', 'Interior Design', 'Your Perfect Kitchen Solution', 'Discover the elegance of modern kitchen interiors with K Factory. From built-in appliances to sleek cabinetry and functional layouts, we design kitchens that blend style, comfort, and utility. Delivered across Kerala from our facility in Kasargod.', 'ads/POx45BTmHnIyHxiLjlcBr65766cvQR2uOhYt7eqv.jpg', '2025-09-22 05:54:49', '2025-09-22 05:54:49'),
(8, 'Interior', 'Kitchen Design', 'Design Your Dream Kitchen Today!', 'Discover how K Factory transforms everyday kitchens into stunning, functional spaces. With sleek cabinetry, precision finishes, and expert installation, we bring your culinary vision to life crafted for comfort, style, and durability.', 'ads/0W14fKO1LCfg8kydos9uzao5cnJy3pcAiX1bdRRJ.jpg', '2025-09-25 02:36:17', '2025-09-25 02:36:17'),
(10, 'Kitchen Design', 'Interior Solutions', 'Elegant Kitchen Interiors', 'Elevate your kitchen with elegant, functional interiors. From smart storage to stylish finishes, we create kitchens that are beautiful, efficient, and tailored to your lifestyle.', 'ads/tsZd0LeTSqwXQoqaw0WMIUEzJe5Uy3bLLGU1UmGc.jpg', '2025-09-25 02:44:51', '2025-09-25 02:44:51');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) DEFAULT 'pending',
  `reply` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `status`, `reply`, `created_at`, `updated_at`) VALUES
(18, 'waewqeqwewe', 'wewqewe@ewr.cx', 'weqweqwewqef', 'iuihfkfjFYJETFGYJNDFMDFDFMFN', 'pending', NULL, '2025-10-03 02:33:30', '2025-10-03 02:33:30'),
(25, 'Shaju', 'shajupuluvinchi@gmail.com', 'Kichen work', 'Estimation& quotation', 'pending', NULL, '2026-02-06 22:23:40', '2026-02-06 22:23:40'),
(26, 'Sharath', 'sharathraghavan123@gmail.com', 'Interior work', 'I would like to get a quotation for my home interior requirements', 'pending', NULL, '2026-03-06 19:10:54', '2026-03-06 19:10:54'),
(27, 'Olivier Gabriel Balzac', 'projectoffice111@gmail.com', 'Ich würde Ihre Antwort in diesem Fall sehr schätzen, da es dringend ist.', 'Gunten Tag, \r\nMein Name ist Olivier Gabriel Balzac, Ich habe Ihnen zuvor eine Nachricht bezüglich einer Transaktion in Höhe von 13, 5 Millionen US-Dollar gesendet, die mein verstorbener Kunde vor seinem plötzlichen Tod hinterlassen hat. \r\nIch melde mich noch einmal bei Ihnen, da ich nach Durchsicht Ihres Profils fest davon überzeugt bin, dass Sie die Transaktion sehr gut mit mir abwickeln können. \r\nWenn Sie interessiert sind, möchte ich darauf hinweisen, dass nach der Transaktion 10% dieses Geldes unter Wohltätigkeitsorganisationen aufgeteilt werden sollen, während die restlichen 90% zwischen uns aufgeteilt werden, also jeweils 45%. \r\nDiese Transaktion ist zu 100% risikofrei. Bitte antworten Sie mir so schnell wie möglich, um weitere Erläuterungen zur Transaktion zu erhalten, meine E-mail: info@balzacavocate.com \r\nHochachtungsvoll, Ich hoffe von Ihnen so schnell wie möglich zu hören \r\nMit freundlichen Grüssen. \r\nOlivier Gabriel Balzac, \r\nRechtsanwalt. \r\nPhone. +33 756 850 084 \r\nE-mail: info@balzacavocate.com', 'pending', NULL, '2026-03-27 05:20:38', '2026-03-27 05:20:38'),
(28, 'Davidsougs', 'no.reply.GabrielJacobs@gmail.com', 'Offering opinions through the feedback form.', 'Hey there! kfactory.co.in, \r\nI noticed kfactory.co.in while browsing web pages. \r\nOur system efficiently sends messages through website contact forms. \r\nThe platform is built to support website communication at scale. \r\nThe service offers a simple pricing approach for businesses. \r\n  \r\nLet us know if this approach sounds useful. \r\n \r\nThanks for your attention. \r\nContact us. \r\nTelegram - https://t.me/FeedbackFormEU \r\nWhatsApp - +375259112693 \r\nWhatsApp  https://wa.me/+375259112693', 'pending', NULL, '2026-04-04 06:57:48', '2026-04-04 06:57:48'),
(29, 'Felix Lence', 'executive@sapmsllc.ae', 'Project Loan Funding', 'Greetings, \r\n \r\nWe are pleased to offer funding solutions to support your business growth. Our Loan Department provides financing for Working Capital, Start?ups, and expansion projects across sectors including Renewable Energy, Real Estate, Telecommunications, Infrastructure, Agriculture, Healthcare, and Oil & Gas. \r\n \r\nWe offer competitive rates and a fast, reliable application process. \r\n \r\nKindly respond at your earliest convenience so we can proceed with next steps. \r\n \r\nRegards \r\n \r\nFelix Lence \r\n \r\nFinancial Broker Authority to Anwar \r\nDohat Al-Adab Street, Al-Khuwair, \r\nMuscat, Sultanate of Oman \r\nW: +968 7503 9067 \r\nfelix.lence@anwarllc.com \r\nLevel 43, Building 115, King Abdullah Financial \r\nDistrict - Building Riyadh, Saudi Arabia – ETC', 'pending', NULL, '2026-05-22 04:27:45', '2026-05-22 04:27:45');

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Lamination & Mica Pressing', 'We create beautiful and durable surfaces that stand the test of time. Our lamination process adds a high-quality finish, protecting your interiors from daily wear and tear. It’s the key to a polished, long-lasting look you\'ll love', '2025-09-19 03:14:14', '2025-09-19 05:15:16'),
(9, 'All-Kerala Delivery', 'No matter where your project is located in Kerala, we deliver with speed and reliability. Our logistics team ensures your materials arrive safely and on time, ready for installation.', '2025-09-26 01:22:28', '2025-09-26 01:22:28'),
(10, 'CNC Cutting & Routing', 'We bring your designs to life with flawless precision. Our automated CNC technology allows for intricate cuts and perfect shapes, so your vision is executed with a level of accuracy that ensures every detail is perfect.', '2025-09-27 01:02:31', '2025-09-27 01:02:46');

-- --------------------------------------------------------

--
-- Table structure for table `gallerys`
--

CREATE TABLE `gallerys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallerys`
--

INSERT INTO `gallerys` (`id`, `title`, `description`, `image_path`, `created_at`, `updated_at`) VALUES
(9, 'Luminous & Modern Kitchen', 'Step into a kitchen where elegance meets functionality. This luminous and modern design by K Factory Interior Solutions transforms everyday cooking into a refreshing experience.\r\nClean lines, neutral tones, and natural textures blend seamlessly to create a bright and welcoming atmosphere. The combination of sleek modular cabinets, open wooden shelving, and premium finishes ensures both style and practicality. Every element is thoughtfully crafted from precision cut panels and smooth edge banding to durable countertops and space saving storage solutions.', 'gallery/ALO3S123FAJi4iI2ktP9w0UmgaMxOwpw3Fr8oTVQ.jpg', '2025-09-25 01:10:28', '2025-09-25 01:10:28'),
(10, 'Where Modern Living Meets Culinary Art', 'This kitchen embodies the perfect balance of style, functionality, and innovation. Designed by K Factory Interior Solutions, it’s a space where modern living seamlessly blends with the art of cooking.\r\n\r\nThe sleek modular cabinetry, ambient lighting, and contemporary finishes create a sophisticated atmosphere, while the smart layout ensures effortless movement and maximum efficiency. Every element  from precision cut panels to elegant storage solutions reflects K Factory’s dedication to quality craftsmanship and detail.', 'gallery/uEgtrOfOrFzXB7aOtWBbaBkoKtrko6d7xFSUbq7l.png', '2025-09-25 01:21:20', '2025-09-25 01:21:20'),
(16, 'Modern Minimalist White Living Room – Elegant Comfort & Style.', 'A sleek and modern white living room designed with minimal elegance. The cozy sofa, ambient lighting, and stylish wall décor create a welcoming space that combines comfort with contemporary aesthetics, making it perfect for both relaxation and entertainment.', 'gallery/JQ2sYmoKHL6Tn2ArbygvuvfOxAWVLlaJgui3orkt.jpg', '2025-09-27 00:37:07', '2025-09-27 00:58:07'),
(17, 'Contemporary U-Shape Kitchen', 'A stylish modular kitchen featuring CNC-cut panels, high-quality laminates, and precise Minifix assembly. Our expert team ensures flawless installation, combining functionality, modern elegance, and durable design for a kitchen that truly elevates your home.', 'gallery/GdlQHlnnA3O5zJQVpe1DvePdo0bjnN0sPC2EzVMy.jpg', '2025-09-27 01:21:48', '2025-09-27 01:21:48');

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
(1, '2025_09_17_045042_create__admins_table', 1),
(2, '2025_09_17_062736_create_sessions_table', 1),
(3, '2025_09_17_094145_create_cache_table', 1),
(4, '2025_09_18_044149_create_about_us_table', 1),
(5, '2025_09_18_054824_create_gallery_table', 1),
(6, '2025_09_18_090914_create_services_table', 1),
(7, '2025_09_18_102858_create_features_table', 1),
(8, '2025_09_18_105313_create_ads_table', 1),
(9, '2025_09_23_062139_create_password_resets_table', 2),
(10, '2025_09_23_080622_rename_username_to_email_in_admins_table', 3),
(13, '2025_09_23_100755_create_contacts_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Modular Manufacturing', 'From lamination & mica pressing to CNC cutting and routing, our modular facility ensures every component is crafted with accuracy and consistency. We provide dependable support for designers and contractors who demand quality and efficiency.', '2025-09-19 02:35:13', '2025-09-19 03:04:38'),
(2, 'Edge Banding & Drilling', 'Details that make the difference.With advanced edge banding and Minifix drilling, \r\n										we ensure a flawless finish and long-lasting durability in every project. \r\n										Our attention to detail guarantees smooth joins, clean lines, \r\n										and interiors that stand the test of time.', '2025-09-19 02:44:33', '2025-09-21 12:46:44'),
(10, 'Carpentry & Installation', 'Our skilled carpentry team ensures seamless onsite installation and execution. With precision craftsmanship, advanced tools, and attention to detail, we deliver interiors that are functional, stylish, durable, and perfectly tailored to meet the unique needs of every client.', '2025-09-27 00:05:31', '2025-09-27 00:32:05');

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
('5nDK7IWxwIdDDVYxZqT5IPwFCEEEqo9F1PxtNdYf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUXZWMng2UHc4eXE4a2pvZ0xFTXhOZDg4M280ZklXSmo3VXBydDBSRyI7czoyMjoiUEhQREVCVUdCQVJfU1RBQ0tfREFUQSI7YTowOnt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758791616),
('8oc4Vsku3q0qJfO8uyTpRa8OyFfa6NDvq0vv0QLD', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiUVJhQXhKSTdlVUhCeXlBOVc2OVN6WTJVZllSWjFMeE5WUHVrYVd0UyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjM3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vZGFzaGJvYXJkIjt9czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MjI6IlBIUERFQlVHQkFSX1NUQUNLX0RBVEEiO2E6MDp7fX0=', 1758800857),
('DvwCd93zldBXywwGQNFSC5PWnAzmqRDmCAfRn6Hv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiclBqa3hRUGpkcjZBT2xvZW5UM1dSYTRnOFVxMHNkWlplTHNPWkhKTyI7czoyMjoiUEhQREVCVUdCQVJfU1RBQ0tfREFUQSI7YTowOnt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9qZWN0cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758782632),
('dXVkDKLqdWbWrUomwTSomKCxhPuftHtckjJdKse3', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ05KV3RXU0NGaXRqVW5nZHhFeFJFWnZybWowZkRNWGp4MkRvWHpnZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUyOiJsb2dpbl9hZG1pbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoyMjoiUEhQREVCVUdCQVJfU1RBQ0tfREFUQSI7YTowOnt9fQ==', 1758820384),
('HQYvcDQbtuw0Y8t0yU98a0FjOAApwHl4QXiEEKqx', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ3dNSHpMUms5TnJSRUZWTWFkTFRtTjcweGcyNExTU0ZlNkpPRkszRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUyOiJsb2dpbl9hZG1pbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoyMjoiUEhQREVCVUdCQVJfU1RBQ0tfREFUQSI7YTowOnt9fQ==', 1758801781);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ads`
--
ALTER TABLE `ads`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallerys`
--
ALTER TABLE `gallerys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ads`
--
ALTER TABLE `ads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `gallerys`
--
ALTER TABLE `gallerys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
