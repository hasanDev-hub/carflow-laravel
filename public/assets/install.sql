-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 29, 2024 at 09:34 AM
-- Server version: 5.7.24
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test_2`
--

-- --------------------------------------------------------

--
-- Table structure for table `agent_contacts`
--

CREATE TABLE `agent_contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` longtext COLLATE utf8mb4_unicode_ci,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `agent_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `day` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zoom_meeting_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_category_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8_unicode_ci,
  `thumbnail` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `is_popular` int(11) NOT NULL,
  `likes` longtext COLLATE utf8_unicode_ci,
  `status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `keywords` text COLLATE utf8_unicode_ci,
  `meta_title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `meta_keywords` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `meta_description` longtext COLLATE utf8_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `og_title` longtext COLLATE utf8_unicode_ci,
  `og_description` longtext COLLATE utf8_unicode_ci,
  `json_ld` longtext COLLATE utf8_unicode_ci,
  `og_image` longtext COLLATE utf8_unicode_ci,
  `canonical` longtext COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_category`
--

CREATE TABLE `blog_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `subtitle` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `is_featured` int(11) DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `massage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dial_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_symbol` int(11) DEFAULT NULL,
  `currency_code` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name`, `code`, `dial_code`, `currency_name`, `currency_symbol`, `currency_code`, `created_at`, `updated_at`) VALUES
(1, 'Afghanistan', 'AF', '+93', 'Afghan afghani', 0, 0, NULL, NULL),
(2, 'Aland Islands', 'AX', '+358', '', 0, 0, NULL, NULL),
(3, 'Albania', 'AL', '+355', 'Albanian lek', 0, 0, NULL, NULL),
(4, 'Algeria', 'DZ', '+213', 'Algerian dinar', 0, 0, NULL, NULL),
(5, 'AmericanSamoa', 'AS', '+1684', '', 0, 0, NULL, NULL),
(6, 'Andorra', 'AD', '+376', 'Euro', 0, 0, NULL, NULL),
(7, 'Angola', 'AO', '+244', 'Angolan kwanza', 0, 0, NULL, NULL),
(8, 'Anguilla', 'AI', '+1264', 'East Caribbean dolla', 0, 0, NULL, NULL),
(9, 'Antarctica', 'AQ', '+672', '', 0, 0, NULL, NULL),
(10, 'Antigua and Barbuda', 'AG', '+1268', 'East Caribbean dolla', 0, 0, NULL, NULL),
(11, 'Argentina', 'AR', '+54', 'Argentine peso', 0, 0, NULL, NULL),
(12, 'Armenia', 'AM', '+374', 'Armenian dram', 0, 0, NULL, NULL),
(13, 'Aruba', 'AW', '+297', 'Aruban florin', 0, 0, NULL, NULL),
(14, 'Australia', 'AU', '+61', 'Australian dollar', 0, 0, NULL, NULL),
(15, 'Austria', 'AT', '+43', 'Euro', 0, 0, NULL, NULL),
(16, 'Azerbaijan', 'AZ', '+994', 'Azerbaijani manat', 0, 0, NULL, NULL),
(17, 'Bahamas', 'BS', '+1242', '', 0, 0, NULL, NULL),
(18, 'Bahrain', 'BH', '+973', 'Bahraini dinar', 0, 0, NULL, NULL),
(19, 'Bangladesh', 'BD', '+880', 'Bangladeshi taka', 0, 0, NULL, NULL),
(20, 'Barbados', 'BB', '+1246', 'Barbadian dollar', 0, 0, NULL, NULL),
(21, 'Belarus', 'BY', '+375', 'Belarusian ruble', 0, 0, NULL, NULL),
(22, 'Belgium', 'BE', '+32', 'Euro', 0, 0, NULL, NULL),
(23, 'Belize', 'BZ', '+501', 'Belize dollar', 0, 0, NULL, NULL),
(24, 'Benin', 'BJ', '+229', 'West African CFA fra', 0, 0, NULL, NULL),
(25, 'Bermuda', 'BM', '+1441', 'Bermudian dollar', 0, 0, NULL, NULL),
(26, 'Bhutan', 'BT', '+975', 'Bhutanese ngultrum', 0, 0, NULL, NULL),
(27, 'Bolivia, Plurination', 'BO', '+591', '', 0, 0, NULL, NULL),
(28, 'Bosnia and Herzegovi', 'BA', '+387', '', 0, 0, NULL, NULL),
(29, 'Botswana', 'BW', '+267', 'Botswana pula', 0, 0, NULL, NULL),
(30, 'Brazil', 'BR', '+55', 'Brazilian real', 0, 0, NULL, NULL),
(31, 'British Indian Ocean', 'IO', '+246', '', 0, 0, NULL, NULL),
(32, 'Brunei Darussalam', 'BN', '+673', '', 0, 0, NULL, NULL),
(33, 'Bulgaria', 'BG', '+359', 'Bulgarian lev', 0, 0, NULL, NULL),
(34, 'Burkina Faso', 'BF', '+226', 'West African CFA fra', 0, 0, NULL, NULL),
(35, 'Burundi', 'BI', '+257', 'Burundian franc', 0, 0, NULL, NULL),
(36, 'Cambodia', 'KH', '+855', 'Cambodian riel', 0, 0, NULL, NULL),
(37, 'Cameroon', 'CM', '+237', 'Central African CFA ', 0, 0, NULL, NULL),
(38, 'Canada', 'CA', '+1', 'Canadian dollar', 0, 0, NULL, NULL),
(39, 'Cape Verde', 'CV', '+238', 'Cape Verdean escudo', 0, 0, NULL, NULL),
(40, 'Cayman Islands', 'KY', '+ 345', 'Cayman Islands dolla', 0, 0, NULL, NULL),
(41, 'Central African Repu', 'CF', '+236', '', 0, 0, NULL, NULL),
(42, 'Chad', 'TD', '+235', 'Central African CFA ', 0, 0, NULL, NULL),
(43, 'Chile', 'CL', '+56', 'Chilean peso', 0, 0, NULL, NULL),
(44, 'China', 'CN', '+86', 'Chinese yuan', 0, 0, NULL, NULL),
(45, 'Christmas Island', 'CX', '+61', '', 0, 0, NULL, NULL),
(46, 'Cocos (Keeling) Isla', 'CC', '+61', '', 0, 0, NULL, NULL),
(47, 'Colombia', 'CO', '+57', 'Colombian peso', 0, 0, NULL, NULL),
(48, 'Comoros', 'KM', '+269', 'Comorian franc', 0, 0, NULL, NULL),
(49, 'Congo', 'CG', '+242', '', 0, 0, NULL, NULL),
(50, 'Congo, The Democrati', 'CD', '+243', '', 0, 0, NULL, NULL),
(51, 'Cook Islands', 'CK', '+682', 'New Zealand dollar', 0, 0, NULL, NULL),
(52, 'Costa Rica', 'CR', '+506', 'Costa Rican colón', 0, 0, NULL, NULL),
(53, 'Cote d\'Ivoire', 'CI', '+225', 'West African CFA fra', 0, 0, NULL, NULL),
(54, 'Croatia', 'HR', '+385', 'Croatian kuna', 0, 0, NULL, NULL),
(55, 'Cuba', 'CU', '+53', 'Cuban convertible pe', 0, 0, NULL, NULL),
(56, 'Cyprus', 'CY', '+357', 'Euro', 0, 0, NULL, NULL),
(57, 'Czech Republic', 'CZ', '+420', 'Czech koruna', 0, 0, NULL, NULL),
(58, 'Denmark', 'DK', '+45', 'Danish krone', 0, 0, NULL, NULL),
(59, 'Djibouti', 'DJ', '+253', 'Djiboutian franc', 0, 0, NULL, NULL),
(60, 'Dominica', 'DM', '+1767', 'East Caribbean dolla', 0, 0, NULL, NULL),
(61, 'Dominican Republic', 'DO', '+1849', 'Dominican peso', 0, 0, NULL, NULL),
(62, 'Ecuador', 'EC', '+593', 'United States dollar', 0, 0, NULL, NULL),
(63, 'Egypt', 'EG', '+20', 'Egyptian pound', 0, 0, NULL, NULL),
(64, 'El Salvador', 'SV', '+503', 'United States dollar', 0, 0, NULL, NULL),
(65, 'Equatorial Guinea', 'GQ', '+240', 'Central African CFA ', 0, 0, NULL, NULL),
(66, 'Eritrea', 'ER', '+291', 'Eritrean nakfa', 0, 0, NULL, NULL),
(67, 'Estonia', 'EE', '+372', 'Euro', 0, 0, NULL, NULL),
(68, 'Ethiopia', 'ET', '+251', 'Ethiopian birr', 0, 0, NULL, NULL),
(69, 'Falkland Islands (Ma', 'FK', '+500', '', 0, 0, NULL, NULL),
(70, 'Faroe Islands', 'FO', '+298', 'Danish krone', 0, 0, NULL, NULL),
(71, 'Fiji', 'FJ', '+679', 'Fijian dollar', 0, 0, NULL, NULL),
(72, 'Finland', 'FI', '+358', 'Euro', 0, 0, NULL, NULL),
(73, 'France', 'FR', '+33', 'Euro', 0, 0, NULL, NULL),
(74, 'French Guiana', 'GF', '+594', '', 0, 0, NULL, NULL),
(75, 'French Polynesia', 'PF', '+689', 'CFP franc', 0, 0, NULL, NULL),
(76, 'Gabon', 'GA', '+241', 'Central African CFA ', 0, 0, NULL, NULL),
(77, 'Gambia', 'GM', '+220', '', 0, 0, NULL, NULL),
(78, 'Georgia', 'GE', '+995', 'Georgian lari', 0, 0, NULL, NULL),
(79, 'Germany', 'DE', '+49', 'Euro', 0, 0, NULL, NULL),
(80, 'Ghana', 'GH', '+233', 'Ghana cedi', 0, 0, NULL, NULL),
(81, 'Gibraltar', 'GI', '+350', 'Gibraltar pound', 0, 0, NULL, NULL),
(82, 'Greece', 'GR', '+30', 'Euro', 0, 0, NULL, NULL),
(83, 'Greenland', 'GL', '+299', '', 0, 0, NULL, NULL),
(84, 'Grenada', 'GD', '+1473', 'East Caribbean dolla', 0, 0, NULL, NULL),
(85, 'Guadeloupe', 'GP', '+590', '', 0, 0, NULL, NULL),
(86, 'Guam', 'GU', '+1671', '', 0, 0, NULL, NULL),
(87, 'Guatemala', 'GT', '+502', 'Guatemalan quetzal', 0, 0, NULL, NULL),
(88, 'Guernsey', 'GG', '+44', 'British pound', 0, 0, NULL, NULL),
(89, 'Guinea', 'GN', '+224', 'Guinean franc', 0, 0, NULL, NULL),
(90, 'Guinea-Bissau', 'GW', '+245', 'West African CFA fra', 0, 0, NULL, NULL),
(91, 'Guyana', 'GY', '+595', 'Guyanese dollar', 0, 0, NULL, NULL),
(92, 'Haiti', 'HT', '+509', 'Haitian gourde', 0, 0, NULL, NULL),
(93, 'Holy See (Vatican Ci', 'VA', '+379', '', 0, 0, NULL, NULL),
(94, 'Honduras', 'HN', '+504', 'Honduran lempira', 0, 0, NULL, NULL),
(95, 'Hong Kong', 'HK', '+852', 'Hong Kong dollar', 0, 0, NULL, NULL),
(96, 'Hungary', 'HU', '+36', 'Hungarian forint', 0, 0, NULL, NULL),
(97, 'Iceland', 'IS', '+354', 'Icelandic króna', 0, 0, NULL, NULL),
(98, 'India', 'IN', '+91', 'Indian rupee', 0, 0, NULL, NULL),
(99, 'Indonesia', 'ID', '+62', 'Indonesian rupiah', 0, 0, NULL, NULL),
(100, 'Iran, Islamic Republ', 'IR', '+98', '', 0, 0, NULL, NULL),
(101, 'Iraq', 'IQ', '+964', 'Iraqi dinar', 0, 0, NULL, NULL),
(102, 'Ireland', 'IE', '+353', 'Euro', 0, 0, NULL, NULL),
(103, 'Isle of Man', 'IM', '+44', 'British pound', 0, 0, NULL, NULL),
(104, 'Israel', 'IL', '+972', 'Israeli new shekel', 0, 0, NULL, NULL),
(105, 'Italy', 'IT', '+39', 'Euro', 0, 0, NULL, NULL),
(106, 'Jamaica', 'JM', '+1876', 'Jamaican dollar', 0, 0, NULL, NULL),
(107, 'Japan', 'JP', '+81', 'Japanese yen', 0, 0, NULL, NULL),
(108, 'Jersey', 'JE', '+44', 'British pound', 0, 0, NULL, NULL),
(109, 'Jordan', 'JO', '+962', 'Jordanian dinar', 0, 0, NULL, NULL),
(110, 'Kazakhstan', 'KZ', '+7 7', 'Kazakhstani tenge', 0, 0, NULL, NULL),
(111, 'Kenya', 'KE', '+254', 'Kenyan shilling', 0, 0, NULL, NULL),
(112, 'Kiribati', 'KI', '+686', 'Australian dollar', 0, 0, NULL, NULL),
(113, 'Korea, Democratic Pe', 'KP', '+850', '', 0, 0, NULL, NULL),
(114, 'Korea, Republic of S', 'KR', '+82', '', 0, 0, NULL, NULL),
(115, 'Kuwait', 'KW', '+965', 'Kuwaiti dinar', 0, 0, NULL, NULL),
(116, 'Kyrgyzstan', 'KG', '+996', 'Kyrgyzstani som', 0, 0, NULL, NULL),
(117, 'Laos', 'LA', '+856', 'Lao kip', 0, 0, NULL, NULL),
(118, 'Latvia', 'LV', '+371', 'Euro', 0, 0, NULL, NULL),
(119, 'Lebanon', 'LB', '+961', 'Lebanese pound', 0, 0, NULL, NULL),
(120, 'Lesotho', 'LS', '+266', 'Lesotho loti', 0, 0, NULL, NULL),
(121, 'Liberia', 'LR', '+231', 'Liberian dollar', 0, 0, NULL, NULL),
(122, 'Libyan Arab Jamahiri', 'LY', '+218', '', 0, 0, NULL, NULL),
(123, 'Liechtenstein', 'LI', '+423', 'Swiss franc', 0, 0, NULL, NULL),
(124, 'Lithuania', 'LT', '+370', 'Euro', 0, 0, NULL, NULL),
(125, 'Luxembourg', 'LU', '+352', 'Euro', 0, 0, NULL, NULL),
(126, 'Macao', 'MO', '+853', '', 0, 0, NULL, NULL),
(127, 'Macedonia', 'MK', '+389', '', 0, 0, NULL, NULL),
(128, 'Madagascar', 'MG', '+261', 'Malagasy ariary', 0, 0, NULL, NULL),
(129, 'Malawi', 'MW', '+265', 'Malawian kwacha', 0, 0, NULL, NULL),
(130, 'Malaysia', 'MY', '+60', 'Malaysian ringgit', 0, 0, NULL, NULL),
(131, 'Maldives', 'MV', '+960', 'Maldivian rufiyaa', 0, 0, NULL, NULL),
(132, 'Mali', 'ML', '+223', 'West African CFA fra', 0, 0, NULL, NULL),
(133, 'Malta', 'MT', '+356', 'Euro', 0, 0, NULL, NULL),
(134, 'Marshall Islands', 'MH', '+692', 'United States dollar', 0, 0, NULL, NULL),
(135, 'Martinique', 'MQ', '+596', '', 0, 0, NULL, NULL),
(136, 'Mauritania', 'MR', '+222', 'Mauritanian ouguiya', 0, 0, NULL, NULL),
(137, 'Mauritius', 'MU', '+230', 'Mauritian rupee', 0, 0, NULL, NULL),
(138, 'Mayotte', 'YT', '+262', '', 0, 0, NULL, NULL),
(139, 'Mexico', 'MX', '+52', 'Mexican peso', 0, 0, NULL, NULL),
(140, 'Micronesia, Federate', 'FM', '+691', '', 0, 0, NULL, NULL),
(141, 'Moldova', 'MD', '+373', 'Moldovan leu', 0, 0, NULL, NULL),
(142, 'Monaco', 'MC', '+377', 'Euro', 0, 0, NULL, NULL),
(143, 'Mongolia', 'MN', '+976', 'Mongolian tögrög', 0, 0, NULL, NULL),
(144, 'Montenegro', 'ME', '+382', 'Euro', 0, 0, NULL, NULL),
(145, 'Montserrat', 'MS', '+1664', 'East Caribbean dolla', 0, 0, NULL, NULL),
(146, 'Morocco', 'MA', '+212', 'Moroccan dirham', 0, 0, NULL, NULL),
(147, 'Mozambique', 'MZ', '+258', 'Mozambican metical', 0, 0, NULL, NULL),
(148, 'Myanmar', 'MM', '+95', 'Burmese kyat', 0, 0, NULL, NULL),
(149, 'Namibia', 'NA', '+264', 'Namibian dollar', 0, 0, NULL, NULL),
(150, 'Nauru', 'NR', '+674', 'Australian dollar', 0, 0, NULL, NULL),
(151, 'Nepal', 'NP', '+977', 'Nepalese rupee', 0, 0, NULL, NULL),
(152, 'Netherlands', 'NL', '+31', 'Euro', 0, 0, NULL, NULL),
(153, 'Netherlands Antilles', 'AN', '+599', '', 0, 0, NULL, NULL),
(154, 'New Caledonia', 'NC', '+687', 'CFP franc', 0, 0, NULL, NULL),
(155, 'New Zealand', 'NZ', '+64', 'New Zealand dollar', 0, 0, NULL, NULL),
(156, 'Nicaragua', 'NI', '+505', 'Nicaraguan córdoba', 0, 0, NULL, NULL),
(157, 'Niger', 'NE', '+227', 'West African CFA fra', 0, 0, NULL, NULL),
(158, 'Nigeria', 'NG', '+234', 'Nigerian naira', 0, 0, NULL, NULL),
(159, 'Niue', 'NU', '+683', 'New Zealand dollar', 0, 0, NULL, NULL),
(160, 'Norfolk Island', 'NF', '+672', '', 0, 0, NULL, NULL),
(161, 'Northern Mariana Isl', 'MP', '+1670', '', 0, 0, NULL, NULL),
(162, 'Norway', 'NO', '+47', 'Norwegian krone', 0, 0, NULL, NULL),
(163, 'Oman', 'OM', '+968', 'Omani rial', 0, 0, NULL, NULL),
(164, 'Pakistan', 'PK', '+92', 'Pakistani rupee', 0, 0, NULL, NULL),
(165, 'Palau', 'PW', '+680', 'Palauan dollar', 0, 0, NULL, NULL),
(166, 'Palestinian Territor', 'PS', '+970', '', 0, 0, NULL, NULL),
(167, 'Panama', 'PA', '+507', 'Panamanian balboa', 0, 0, NULL, NULL),
(168, 'Papua New Guinea', 'PG', '+675', 'Papua New Guinean ki', 0, 0, NULL, NULL),
(169, 'Paraguay', 'PY', '+595', 'Paraguayan guaraní', 0, 0, NULL, NULL),
(170, 'Peru', 'PE', '+51', 'Peruvian nuevo sol', 0, 0, NULL, NULL),
(171, 'Philippines', 'PH', '+63', 'Philippine peso', 0, 0, NULL, NULL),
(172, 'Pitcairn', 'PN', '+872', '', 0, 0, NULL, NULL),
(173, 'Poland', 'PL', '+48', 'Polish z?oty', 0, 0, NULL, NULL),
(174, 'Portugal', 'PT', '+351', 'Euro', 0, 0, NULL, NULL),
(175, 'Puerto Rico', 'PR', '+1939', '', 0, 0, NULL, NULL),
(176, 'Qatar', 'QA', '+974', 'Qatari riyal', 0, 0, NULL, NULL),
(177, 'Romania', 'RO', '+40', 'Romanian leu', 0, 0, NULL, NULL),
(178, 'Russia', 'RU', '+7', 'Russian ruble', 0, 0, NULL, NULL),
(179, 'Rwanda', 'RW', '+250', 'Rwandan franc', 0, 0, NULL, NULL),
(180, 'Reunion', 'RE', '+262', '', 0, 0, NULL, NULL),
(181, 'Saint Barthelemy', 'BL', '+590', '', 0, 0, NULL, NULL),
(182, 'Saint Helena, Ascens', 'SH', '+290', '', 0, 0, NULL, NULL),
(183, 'Saint Kitts and Nevi', 'KN', '+1869', '', 0, 0, NULL, NULL),
(184, 'Saint Lucia', 'LC', '+1758', 'East Caribbean dolla', 0, 0, NULL, NULL),
(185, 'Saint Martin', 'MF', '+590', '', 0, 0, NULL, NULL),
(186, 'Saint Pierre and Miq', 'PM', '+508', '', 0, 0, NULL, NULL),
(187, 'Saint Vincent and th', 'VC', '+1784', '', 0, 0, NULL, NULL),
(188, 'Samoa', 'WS', '+685', 'Samoan t?l?', 0, 0, NULL, NULL),
(189, 'San Marino', 'SM', '+378', 'Euro', 0, 0, NULL, NULL),
(190, 'Sao Tome and Princip', 'ST', '+239', '', 0, 0, NULL, NULL),
(191, 'Saudi Arabia', 'SA', '+966', 'Saudi riyal', 0, 0, NULL, NULL),
(192, 'Senegal', 'SN', '+221', 'West African CFA fra', 0, 0, NULL, NULL),
(193, 'Serbia', 'RS', '+381', 'Serbian dinar', 0, 0, NULL, NULL),
(194, 'Seychelles', 'SC', '+248', 'Seychellois rupee', 0, 0, NULL, NULL),
(195, 'Sierra Leone', 'SL', '+232', 'Sierra Leonean leone', 0, 0, NULL, NULL),
(196, 'Singapore', 'SG', '+65', 'Brunei dollar', 0, 0, NULL, NULL),
(197, 'Slovakia', 'SK', '+421', 'Euro', 0, 0, NULL, NULL),
(198, 'Slovenia', 'SI', '+386', 'Euro', 0, 0, NULL, NULL),
(199, 'Solomon Islands', 'SB', '+677', 'Solomon Islands doll', 0, 0, NULL, NULL),
(200, 'Somalia', 'SO', '+252', 'Somali shilling', 0, 0, NULL, NULL),
(201, 'South Africa', 'ZA', '+27', 'South African rand', 0, 0, NULL, NULL),
(202, 'South Georgia and th', 'GS', '+500', '', 0, 0, NULL, NULL),
(203, 'Spain', 'ES', '+34', 'Euro', 0, 0, NULL, NULL),
(204, 'Sri Lanka', 'LK', '+94', 'Sri Lankan rupee', 0, 0, NULL, NULL),
(205, 'Sudan', 'SD', '+249', 'Sudanese pound', 0, 0, NULL, NULL),
(206, 'Suriname', 'SR', '+597', 'Surinamese dollar', 0, 0, NULL, NULL),
(207, 'Svalbard and Jan May', 'SJ', '+47', '', 0, 0, NULL, NULL),
(208, 'Swaziland', 'SZ', '+268', 'Swazi lilangeni', 0, 0, NULL, NULL),
(209, 'Sweden', 'SE', '+46', 'Swedish krona', 0, 0, NULL, NULL),
(210, 'Switzerland', 'CH', '+41', 'Swiss franc', 0, 0, NULL, NULL),
(211, 'Syrian Arab Republic', 'SY', '+963', '', 0, 0, NULL, NULL),
(212, 'Taiwan', 'TW', '+886', 'New Taiwan dollar', 0, 0, NULL, NULL),
(213, 'Tajikistan', 'TJ', '+992', 'Tajikistani somoni', 0, 0, NULL, NULL),
(214, 'Tanzania, United Rep', 'TZ', '+255', '', 0, 0, NULL, NULL),
(215, 'Thailand', 'TH', '+66', 'Thai baht', 0, 0, NULL, NULL),
(216, 'Timor-Leste', 'TL', '+670', '', 0, 0, NULL, NULL),
(217, 'Togo', 'TG', '+228', 'West African CFA fra', 0, 0, NULL, NULL),
(218, 'Tokelau', 'TK', '+690', '', 0, 0, NULL, NULL),
(219, 'Tonga', 'TO', '+676', 'Tongan pa?anga', 0, 0, NULL, NULL),
(220, 'Trinidad and Tobago', 'TT', '+1868', 'Trinidad and Tobago ', 0, 0, NULL, NULL),
(221, 'Tunisia', 'TN', '+216', 'Tunisian dinar', 0, 0, NULL, NULL),
(222, 'Turkey', 'TR', '+90', 'Turkish lira', 0, 0, NULL, NULL),
(223, 'Turkmenistan', 'TM', '+993', 'Turkmenistan manat', 0, 0, NULL, NULL),
(224, 'Turks and Caicos Isl', 'TC', '+1649', '', 0, 0, NULL, NULL),
(225, 'Tuvalu', 'TV', '+688', 'Australian dollar', 0, 0, NULL, NULL),
(226, 'Uganda', 'UG', '+256', 'Ugandan shilling', 0, 0, NULL, NULL),
(227, 'Ukraine', 'UA', '+380', 'Ukrainian hryvnia', 0, 0, NULL, NULL),
(228, 'United Arab Emirates', 'AE', '+971', 'United Arab Emirates', 0, 0, NULL, NULL),
(229, 'United Kingdom', 'GB', '+44', 'British pound', 0, 0, NULL, NULL),
(230, 'United States', 'US', '+1', 'United States dollar', 0, 0, NULL, NULL),
(231, 'Uruguay', 'UY', '+598', 'Uruguayan peso', 0, 0, NULL, NULL),
(232, 'Uzbekistan', 'UZ', '+998', 'Uzbekistani som', 0, 0, NULL, NULL),
(233, 'Vanuatu', 'VU', '+678', 'Vanuatu vatu', 0, 0, NULL, NULL),
(234, 'Venezuela, Bolivaria', 'VE', '+58', '', 0, 0, NULL, NULL),
(235, 'Vietnam', 'VN', '+84', 'Vietnamese ??ng', 0, 0, NULL, NULL),
(236, 'Virgin Islands, Brit', 'VG', '+1284', '', 0, 0, NULL, NULL),
(237, 'Virgin Islands, U.S.', 'VI', '+1340', '', 0, 0, NULL, NULL),
(238, 'Wallis and Futuna', 'WF', '+681', 'CFP franc', 0, 0, NULL, NULL),
(239, 'Yemen', 'YE', '+967', 'Yemeni rial', 0, 0, NULL, NULL),
(240, 'Zambia', 'ZM', '+260', 'Zambian kwacha', 0, 0, NULL, NULL),
(241, 'Zimbabwe', 'ZW', '+263', 'Botswana pula', 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` int(11) NOT NULL,
  `name` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `code` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `symbol` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `paypal_supported` int(11) NOT NULL DEFAULT '0',
  `stripe_supported` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`id`, `name`, `code`, `symbol`, `paypal_supported`, `stripe_supported`) VALUES
(1, 'Leke', 'ALL', 'Lek', 0, 1),
(2, 'Dollars', 'USD', '$', 1, 1),
(3, 'Afghanis', 'AFN', '؋', 0, 1),
(4, 'Pesos', 'ARS', '$', 0, 1),
(5, 'Guilders', 'AWG', 'ƒ', 0, 1),
(6, 'Dollars', 'AUD', '$', 1, 1),
(7, 'New Manats', 'AZN', 'ман', 0, 1),
(8, 'Dollars', 'BSD', '$', 0, 1),
(9, 'Dollars', 'BBD', '$', 0, 1),
(10, 'Rubles', 'BYR', 'p.', 0, 0),
(11, 'Euro', 'EUR', '€', 1, 1),
(12, 'Dollars', 'BZD', 'BZ$', 0, 1),
(13, 'Dollars', 'BMD', '$', 0, 1),
(14, 'Bolivianos', 'BOB', '$b', 0, 1),
(15, 'Convertible Marka', 'BAM', 'KM', 0, 1),
(16, 'Pula', 'BWP', 'P', 0, 1),
(17, 'Leva', 'BGN', 'лв', 0, 1),
(18, 'Reais', 'BRL', 'R$', 1, 1),
(19, 'Pounds', 'GBP', '£', 1, 1),
(20, 'Dollars', 'BND', '$', 0, 1),
(21, 'Riels', 'KHR', '៛', 0, 1),
(22, 'Dollars', 'CAD', '$', 1, 1),
(23, 'Dollars', 'KYD', '$', 0, 1),
(24, 'Pesos', 'CLP', '$', 0, 1),
(25, 'Yuan Renminbi', 'CNY', '¥', 0, 1),
(26, 'Pesos', 'COP', '$', 0, 1),
(27, 'Colón', 'CRC', '₡', 0, 1),
(28, 'Kuna', 'HRK', 'kn', 0, 1),
(29, 'Pesos', 'CUP', '₱', 0, 0),
(30, 'Koruny', 'CZK', 'Kč', 1, 1),
(31, 'Kroner', 'DKK', 'kr', 1, 1),
(32, 'Pesos', 'DOP ', 'RD$', 0, 1),
(33, 'Dollars', 'XCD', '$', 0, 1),
(34, 'Pounds', 'EGP', '£', 0, 1),
(35, 'Colones', 'SVC', '$', 0, 0),
(36, 'Pounds', 'FKP', '£', 0, 1),
(37, 'Dollars', 'FJD', '$', 0, 1),
(38, 'Cedis', 'GHC', '¢', 0, 0),
(39, 'Pounds', 'GIP', '£', 0, 1),
(40, 'Quetzales', 'GTQ', 'Q', 0, 1),
(41, 'Pounds', 'GGP', '£', 0, 0),
(42, 'Dollars', 'GYD', '$', 0, 1),
(43, 'Lempiras', 'HNL', 'L', 0, 1),
(44, 'Dollars', 'HKD', '$', 1, 1),
(45, 'Forint', 'HUF', 'Ft', 1, 1),
(46, 'Kronur', 'ISK', 'kr', 0, 1),
(47, 'Rupees', 'INR', 'Rp', 1, 1),
(48, 'Rupiahs', 'IDR', 'Rp', 0, 1),
(49, 'Rials', 'IRR', '﷼', 0, 0),
(50, 'Pounds', 'IMP', '£', 0, 0),
(51, 'New Shekels', 'ILS', '₪', 1, 1),
(52, 'Dollars', 'JMD', 'J$', 0, 1),
(53, 'Yen', 'JPY', '¥', 1, 1),
(54, 'Pounds', 'JEP', '£', 0, 0),
(55, 'Tenge', 'KZT', 'лв', 0, 1),
(56, 'Won', 'KPW', '₩', 0, 0),
(57, 'Won', 'KRW', '₩', 0, 1),
(58, 'Soms', 'KGS', 'лв', 0, 1),
(59, 'Kips', 'LAK', '₭', 0, 1),
(60, 'Lati', 'LVL', 'Ls', 0, 0),
(61, 'Pounds', 'LBP', '£', 0, 1),
(62, 'Dollars', 'LRD', '$', 0, 1),
(63, 'Switzerland Francs', 'CHF', 'CHF', 1, 1),
(64, 'Litai', 'LTL', 'Lt', 0, 0),
(65, 'Denars', 'MKD', 'ден', 0, 1),
(66, 'Ringgits', 'MYR', 'RM', 1, 1),
(67, 'Rupees', 'MUR', '₨', 0, 1),
(68, 'Pesos', 'MXN', '$', 1, 1),
(69, 'Tugriks', 'MNT', '₮', 0, 1),
(70, 'Meticais', 'MZN', 'MT', 0, 1),
(71, 'Dollars', 'NAD', '$', 0, 1),
(72, 'Rupees', 'NPR', '₨', 0, 1),
(73, 'Guilders', 'ANG', 'ƒ', 0, 1),
(74, 'Dollars', 'NZD', '$', 1, 1),
(75, 'Cordobas', 'NIO', 'C$', 0, 1),
(76, 'Nairas', 'NGN', '₦', 0, 1),
(77, 'Krone', 'NOK', 'kr', 1, 1),
(78, 'Rials', 'OMR', '﷼', 0, 0),
(79, 'Rupees', 'PKR', '₨', 0, 1),
(80, 'Balboa', 'PAB', 'B/.', 0, 1),
(81, 'Guarani', 'PYG', 'Gs', 0, 1),
(82, 'Nuevos Soles', 'PEN', 'S/.', 0, 1),
(83, 'Pesos', 'PHP', 'Php', 1, 1),
(84, 'Zlotych', 'PLN', 'zł', 1, 1),
(85, 'Rials', 'QAR', '﷼', 0, 1),
(86, 'New Lei', 'RON', 'lei', 0, 1),
(87, 'Rubles', 'RUB', 'руб', 0, 1),
(88, 'Pounds', 'SHP', '£', 0, 1),
(89, 'Riyals', 'SAR', '﷼', 0, 1),
(90, 'Dinars', 'RSD', 'Дин.', 0, 1),
(91, 'Rupees', 'SCR', '₨', 0, 1),
(92, 'Dollars', 'SGD', '$', 1, 1),
(93, 'Dollars', 'SBD', '$', 0, 1),
(94, 'Shillings', 'SOS', 'S', 0, 1),
(95, 'Rand', 'ZAR', 'R', 0, 1),
(96, 'Rupees', 'LKR', '₨', 0, 1),
(97, 'Kronor', 'SEK', 'kr', 1, 1),
(98, 'Dollars', 'SRD', '$', 0, 1),
(99, 'Pounds', 'SYP', '£', 0, 0),
(100, 'New Dollars', 'TWD', 'NT$', 1, 1),
(101, 'Baht', 'THB', '฿', 1, 1),
(102, 'Dollars', 'TTD', 'TT$', 0, 1),
(103, 'Lira', 'TRY', 'TL', 0, 1),
(104, 'Liras', 'TRL', '£', 0, 0),
(105, 'Dollars', 'TVD', '$', 0, 0),
(106, 'Hryvnia', 'UAH', '₴', 0, 1),
(107, 'Pesos', 'UYU', '$U', 0, 1),
(108, 'Sums', 'UZS', 'лв', 0, 1),
(109, 'Bolivares Fuertes', 'VEF', 'Bs', 0, 0),
(110, 'Dong', 'VND', '₫', 0, 1),
(111, 'Rials', 'YER', '﷼', 0, 1),
(112, 'Zimbabwe Dollars', 'ZWD', 'Z$', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` longtext,
  `created_at` varchar(50) DEFAULT NULL,
  `updated_at` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `follow_agents`
--

CREATE TABLE `follow_agents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `agent_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `frontend_settings`
--

CREATE TABLE `frontend_settings` (
  `id` int(11) NOT NULL,
  `type` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `frontend_settings`
--

INSERT INTO `frontend_settings` (`id`, `type`, `description`) VALUES
(1, 'light_logo', 'light_logo'),
(2, 'dark_logo', 'dark_logo'),
(3, 'favicon', 'facicon'),
(4, 'blog_visibility_on_home_page', '1'),
(5, 'global_blog_title', 'Blog'),
(6, 'global_blog_subtitle', 'Our Latest Blog'),
(7, 'website_title', 'The Smart Way to Find Your Car'),
(8, 'website_subtitle', 'Create subscription-based packages for your agents and list real estate properties in your application'),
(9, 'feature_city_subtitle', 'Explore a Neighborhood or City'),
(10, 'real_estate_subtitle', 'The featured listings are progressively below'),
(20, 'real_estate_title', 'Search Properties for Buy and Rent'),
(21, 're_subtitle', 'Lorem Ipsum available, but the majority have suffered alteration.'),
(22, 're_listing_title', 'The featured listings are progressively below.'),
(23, 'faq_title', 'Frequently Asked Questions.'),
(24, 'faq_subtitle', 'Lorem Ipsum available, but the majority have suffered alteration some'),
(25, 'blog_title', 'Blog'),
(26, 'blog_subtitle', 'Our Latest Blog'),
(27, 'feature_video_title', 'Trending Business Places'),
(28, 'feature_video_subtitle', 'Prepare to be inspired by delight in luxury stunning property highlights'),
(29, 'feature_video_description', 'Prepare to be inspired by delight in luxury stunning property highlights'),
(30, 'feature_video_url', 'feature_video_url'),
(31, 'footer_need_help_text', 'We are Always here for you! Knock us on Messenger anytime or Call our Hotline (10AM - 10PM)'),
(32, 'facebook_link', 'facebook_link'),
(33, 'twitter_link', 'twitter_link'),
(34, 'linkedin_link', 'linkedin_link\n'),
(35, 'instagram_link', 'instagram_link'),
(36, 'footer_description', 'Perfect choice for your real'),
(37, 'directory_title', '© Copyright by Carsell. All rights reserved.'),
(38, 'bannar', 'bannar'),
(39, 'footer_logo', 'footer_logo'),
(40, 'video_image', 'video_image'),
(41, 'website_hero_title', 'We help you to shop with confidence'),
(42, 'feature_city_title', 'Find your property city'),
(43, 'pricing_subtitle', 'PRICING PLAN'),
(44, 'pricing_title', 'Pricing Plan for Real Estate'),
(45, 'brand_logo', '[]');

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE `languages` (
  `id` int(11) NOT NULL,
  `name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `phrase` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `translated` varchar(300) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `languages`
--

INSERT INTO `languages` (`id`, `name`, `phrase`, `translated`, `created_at`, `updated_at`) VALUES
(1, 'english', 'Dashboard', 'Dashboard', '2023-10-15 05:36:37', '2023-10-17 00:53:38'),
(3383, 'english', 'Login', 'Login', '2024-02-29 09:13:23', '2024-02-29 09:13:23'),
(3384, 'english', 'Sign into your account to start using Carsell', 'Sign into your account to start using Carsell', '2024-02-29 09:13:23', '2024-02-29 09:13:23'),
(3385, 'english', 'Email', 'Email', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3386, 'english', 'user@example.com', 'user@example.com', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3387, 'english', 'Password', 'Password', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3388, 'english', 'Remember me', 'Remember me', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3389, 'english', 'Forgot password?', 'Forgot password?', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3390, 'english', 'Do not have an account?', 'Do not have an account?', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3391, 'english', 'Sign up', 'Sign up', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3392, 'english', 'Admin', 'Admin', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3393, 'english', 'Customer', 'Customer', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3394, 'english', 'Agent', 'Agent', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3395, 'english', 'Home', 'Home', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3396, 'english', 'New cars', 'New cars', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3397, 'english', 'Used cars', 'Used cars', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3398, 'english', 'Listing', 'Listing', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3399, 'english', 'Pricing', 'Pricing', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3400, 'english', 'Blog', 'Blog', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3401, 'english', 'Contact', 'Contact', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3402, 'english', 'Enter your email Address', 'Enter your email Address', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3403, 'english', 'Subscribe', 'Subscribe', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3404, 'english', 'Model', 'Model', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3405, 'english', 'Car Type', 'Car Type', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3406, 'english', 'Quick Links', 'Quick Links', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3407, 'english', 'Contact us', 'Contact us', '2024-02-29 09:13:24', '2024-02-29 09:13:24'),
(3408, 'english', 'All', 'All', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3409, 'english', 'New', 'New', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3410, 'english', 'Used', 'Used', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3411, 'english', 'Brand', 'Brand', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3412, 'english', 'Select brand', 'Select brand', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3413, 'english', 'Select model', 'Select model', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3414, 'english', 'Year', 'Year', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3415, 'english', 'Select year', 'Select year', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3416, 'english', 'Show matches', 'Show matches', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3417, 'english', 'Recently Added New Cars', 'Recently Added New Cars', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3418, 'english', 'See All', 'See All', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3419, 'english', 'Recently Added Used Cars', 'Recently Added Used Cars', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3420, 'english', 'Read More', 'Read More', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3421, 'english', 'Pricing Plan for Becoming Agent', 'Pricing Plan for Becoming Agent', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3422, 'english', 'Latest Blog Posts', 'Latest Blog Posts', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3423, 'english', 'Explore our premium brands', 'Explore our premium brands', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3424, 'english', 'Frequently Asked Questions.', 'Frequently Asked Questions.', '2024-02-29 09:28:43', '2024-02-29 09:28:43'),
(3425, 'english', 'Listings', 'Listings', '2024-02-29 09:28:49', '2024-02-29 09:28:49'),
(3426, 'english', 'All in One Listing', 'All in One Listing', '2024-02-29 09:28:49', '2024-02-29 09:28:49'),
(3427, 'english', 'Search', 'Search', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3428, 'english', 'Map view', 'Map view', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3429, 'english', 'New Car', 'New Car', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3430, 'english', 'Used Car', 'Used Car', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3431, 'english', 'Grid View', 'Grid View', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3432, 'english', 'list View', 'list View', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3433, 'english', 'Filter', 'Filter', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3434, 'english', 'Reset', 'Reset', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3435, 'english', 'Location', 'Location', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3436, 'english', 'New York', 'New York', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3437, 'english', 'Condition', 'Condition', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3438, 'english', 'Price', 'Price', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3439, 'english', 'Mileage', 'Mileage', '2024-02-29 09:28:50', '2024-02-29 09:28:50'),
(3440, 'english', 'Blogs', 'Blogs', '2024-02-29 09:29:00', '2024-02-29 09:29:00'),
(3441, 'english', 'Our Lates Blogs', 'Our Lates Blogs', '2024-02-29 09:29:00', '2024-02-29 09:29:00'),
(3442, 'english', 'Related Post', 'Related Post', '2024-02-29 09:29:00', '2024-02-29 09:29:00'),
(3443, 'english', 'Categories', 'Categories', '2024-02-29 09:29:00', '2024-02-29 09:29:00'),
(3444, 'english', 'Send a message', 'Send a message', '2024-02-29 09:29:01', '2024-02-29 09:29:01'),
(3445, 'english', 'Name*', 'Name*', '2024-02-29 09:29:01', '2024-02-29 09:29:01'),
(3446, 'english', 'Email*', 'Email*', '2024-02-29 09:29:01', '2024-02-29 09:29:01'),
(3447, 'english', 'Phone number*', 'Phone number*', '2024-02-29 09:29:01', '2024-02-29 09:29:01'),
(3448, 'english', 'company*', 'company*', '2024-02-29 09:29:01', '2024-02-29 09:29:01'),
(3449, 'english', 'Write Your Message*', 'Write Your Message*', '2024-02-29 09:29:01', '2024-02-29 09:29:01'),
(3450, 'english', 'I am bound by the terms of the service I accept Privacy Policy.', 'I am bound by the terms of the service I accept Privacy Policy.', '2024-02-29 09:29:01', '2024-02-29 09:29:01'),
(3451, 'english', 'Send Message', 'Send Message', '2024-02-29 09:29:01', '2024-02-29 09:29:01'),
(3452, 'english', 'Welcome John Paul', 'Welcome John Paul', '2024-02-29 09:30:25', '2024-02-29 09:30:25'),
(3453, 'english', 'Success', 'Success', '2024-02-29 09:30:25', '2024-02-29 09:30:25'),
(3454, 'english', 'Total Listing', 'Total Listing', '2024-02-29 09:30:25', '2024-02-29 09:30:25'),
(3455, 'english', 'Total User', 'Total User', '2024-02-29 09:30:25', '2024-02-29 09:30:25'),
(3456, 'english', 'Total Earning', 'Total Earning', '2024-02-29 09:30:25', '2024-02-29 09:30:25'),
(3457, 'english', 'Total Agent', 'Total Agent', '2024-02-29 09:30:25', '2024-02-29 09:30:25'),
(3458, 'english', 'Subscription this year', 'Subscription this year', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3459, 'english', 'Users from all channels', 'Users from all channels', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3460, 'english', 'close', 'close', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3461, 'english', 'Listing Element', 'Listing Element', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3462, 'english', 'Listing Type', 'Listing Type', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3463, 'english', 'State & Cities', 'State & Cities', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3464, 'english', 'Users', 'Users', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3465, 'english', 'Package', 'Package', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3466, 'english', 'All Blogs', 'All Blogs', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3467, 'english', 'Create New Blog', 'Create New Blog', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3468, 'english', 'Blog Category', 'Blog Category', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3469, 'english', 'My Profile', 'My Profile', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3470, 'english', 'Settings', 'Settings', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3471, 'english', 'System Settings', 'System Settings', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3472, 'english', 'Webstie Settings', 'Webstie Settings', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3473, 'english', 'SEO Settings', 'SEO Settings', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3474, 'english', 'Language Settings', 'Language Settings', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3475, 'english', 'SMTP Settings', 'SMTP Settings', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3476, 'english', 'Payment Settings', 'Payment Settings', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3477, 'english', 'Contact Settings', 'Contact Settings', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3478, 'english', 'Manage FAQ', 'Manage FAQ', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3479, 'english', 'Visit Webstie', 'Visit Webstie', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3480, 'english', 'Superadmin', 'Superadmin', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3481, 'english', 'My Account', 'My Account', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3482, 'english', 'Log out', 'Log out', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3483, 'english', 'Loading...', 'Loading...', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3484, 'english', 'Heads up', 'Heads up', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3485, 'english', 'Are you sure', 'Are you sure', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3486, 'english', 'Back', 'Back', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3487, 'english', 'Continue', 'Continue', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3488, 'english', 'You won\'t able to revert this', 'You won\'t able to revert this', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3489, 'english', 'Yes', 'Yes', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3490, 'english', 'Cancel', 'Cancel', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3491, 'english', 'Your title', 'Your title', '2024-02-29 09:30:26', '2024-02-29 09:30:26'),
(3492, 'english', 'Listing Material', 'Listing Material', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3493, 'english', 'Directories', 'Directories', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3494, 'english', 'All Directories', 'All Directories', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3495, 'english', 'Fuel Type', 'Fuel Type', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3496, 'english', 'Transmission', 'Transmission', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3497, 'english', 'Cylinder', 'Cylinder', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3498, 'english', 'Interior Color', 'Interior Color', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3499, 'english', 'Exterior Color', 'Exterior Color', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3500, 'english', 'Drive Train', 'Drive Train', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3501, 'english', 'Trim', 'Trim', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3502, 'english', 'Engine Size', 'Engine Size', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3503, 'english', 'Total model', 'Total model', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3504, 'english', 'Add Model', 'Add Model', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3505, 'english', 'No data found', 'No data found', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3506, 'english', 'Total Fuel Types', 'Total Fuel Types', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3507, 'english', 'Add Fuel Type', 'Add Fuel Type', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3508, 'english', 'Total Types', 'Total Types', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3509, 'english', 'Add Type', 'Add Type', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3510, 'english', 'Total Transmission', 'Total Transmission', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3511, 'english', 'Add Transmission', 'Add Transmission', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3512, 'english', 'Total Brand', 'Total Brand', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3513, 'english', 'Add Brand', 'Add Brand', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3514, 'english', 'Total Cylinder', 'Total Cylinder', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3515, 'english', 'Add Cylinder', 'Add Cylinder', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3516, 'english', 'Total Interior Color', 'Total Interior Color', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3517, 'english', 'Add Interior Color', 'Add Interior Color', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3518, 'english', 'Total Exterior Color', 'Total Exterior Color', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3519, 'english', 'Add Exterior Color', 'Add Exterior Color', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3520, 'english', 'Total Drive Train', 'Total Drive Train', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3521, 'english', 'Add Drive Train', 'Add Drive Train', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3522, 'english', 'Total Trim', 'Total Trim', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3523, 'english', 'Add Trim', 'Add Trim', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3524, 'english', 'Total Engine Size', 'Total Engine Size', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3525, 'english', 'Add Engine Size', 'Add Engine Size', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3526, 'english', 'Add Car Model', 'Add Car Model', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3527, 'english', 'Car Model', 'Car Model', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3528, 'english', 'Enter model', 'Enter model', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3529, 'english', 'Save', 'Save', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3530, 'english', 'Add Car Type', 'Add Car Type', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3531, 'english', 'Enter Type', 'Enter Type', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3532, 'english', 'Enter Fuel Type', 'Enter Fuel Type', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3533, 'english', 'Enter transmission', 'Enter transmission', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3534, 'english', 'Brand Name', 'Brand Name', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3535, 'english', 'Enter Name', 'Enter Name', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3536, 'english', 'Enter cylinder', 'Enter cylinder', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3537, 'english', 'Enter interior color', 'Enter interior color', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3538, 'english', 'Enter exterior color', 'Enter exterior color', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3539, 'english', 'Enter Drive Train', 'Enter Drive Train', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3540, 'english', 'Enter trim', 'Enter trim', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3541, 'english', 'Enter Size', 'Enter Size', '2024-02-29 09:30:31', '2024-02-29 09:30:31'),
(3542, 'english', 'List of State & Cities', 'List of State & Cities', '2024-02-29 09:30:34', '2024-02-29 09:30:34'),
(3543, 'english', 'States & Cities', 'States & Cities', '2024-02-29 09:30:34', '2024-02-29 09:30:34'),
(3544, 'english', 'Add new State', 'Add new State', '2024-02-29 09:30:34', '2024-02-29 09:30:34'),
(3545, 'english', 'Add new Cities', 'Add new Cities', '2024-02-29 09:30:34', '2024-02-29 09:30:34'),
(3546, 'english', 'Select Country First', 'Select Country First', '2024-02-29 09:30:34', '2024-02-29 09:30:34'),
(3547, 'english', 'Agent List', 'Agent List', '2024-02-29 09:30:35', '2024-02-29 09:30:35'),
(3548, 'english', 'Customer List', 'Customer List', '2024-02-29 09:30:36', '2024-02-29 09:30:36'),
(3549, 'english', 'Create Customer', 'Create Customer', '2024-02-29 09:30:37', '2024-02-29 09:30:37'),
(3550, 'english', 'Packages', 'Packages', '2024-02-29 09:30:39', '2024-02-29 09:30:39'),
(3551, 'english', 'Add Package', 'Add Package', '2024-02-29 09:30:39', '2024-02-29 09:30:39'),
(3552, 'english', 'Contact List', 'Contact List', '2024-02-29 09:30:40', '2024-02-29 09:30:40'),
(3553, 'english', 'Blog List', 'Blog List', '2024-02-29 09:30:43', '2024-02-29 09:30:43'),
(3554, 'english', 'Add new blog', 'Add new blog', '2024-02-29 09:30:43', '2024-02-29 09:30:43'),
(3555, 'english', 'Add Blog Form', 'Add Blog Form', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3556, 'english', 'Create Blog', 'Create Blog', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3557, 'english', 'Blog Title', 'Blog Title', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3558, 'english', 'Select a category', 'Select a category', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3559, 'english', 'Blog Description', 'Blog Description', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3560, 'english', 'keywords', 'keywords', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3561, 'english', 'Blog Thumbnail', 'Blog Thumbnail', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3562, 'english', 'Do you want to mark it as popular', 'Do you want to mark it as popular', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3563, 'english', 'Mark as popular', 'Mark as popular', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3564, 'english', 'Create', 'Create', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3565, 'english', 'Meta Title', 'Meta Title', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3566, 'english', 'Meta Keywords', 'Meta Keywords', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3567, 'english', 'Meta Description', 'Meta Description', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3568, 'english', 'Og Title', 'Og Title', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3569, 'english', ' Canonical Url', ' Canonical Url', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3570, 'english', 'https://example.com/dresses/cocktail?gclid=ABCD.', 'https://example.com/dresses/cocktail?gclid=ABCD.', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3571, 'english', 'Og Description', 'Og Description', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3572, 'english', 'Og Image', 'Og Image', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3573, 'english', 'Json Id', 'Json Id', '2024-02-29 09:30:44', '2024-02-29 09:30:44'),
(3574, 'english', 'Blog Categories', 'Blog Categories', '2024-02-29 09:30:47', '2024-02-29 09:30:47'),
(3575, 'english', 'Add blog category', 'Add blog category', '2024-02-29 09:30:47', '2024-02-29 09:30:47'),
(3576, 'english', 'Update Your Profile Information', 'Update Your Profile Information', '2024-02-29 09:30:49', '2024-02-29 09:30:49'),
(3577, 'english', 'Name', 'Name', '2024-02-29 09:30:50', '2024-02-29 09:30:50'),
(3578, 'english', 'Profile Image', 'Profile Image', '2024-02-29 09:30:50', '2024-02-29 09:30:50'),
(3579, 'english', 'Update Your Password', 'Update Your Password', '2024-02-29 09:30:50', '2024-02-29 09:30:50'),
(3580, 'english', 'Current Password', 'Current Password', '2024-02-29 09:30:50', '2024-02-29 09:30:50'),
(3581, 'english', 'New Password', 'New Password', '2024-02-29 09:30:50', '2024-02-29 09:30:50'),
(3582, 'english', 'Confirm Password', 'Confirm Password', '2024-02-29 09:30:50', '2024-02-29 09:30:50'),
(3583, 'english', 'System setting', 'System setting', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3584, 'english', 'System Title', 'System Title', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3585, 'english', 'System Email', 'System Email', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3586, 'english', 'Address', 'Address', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3587, 'english', 'Phone', 'Phone', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3588, 'english', 'System language', 'System language', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3589, 'english', 'Select a system language', 'Select a system language', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3590, 'english', 'English', 'English', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3591, 'english', 'Country', 'Country', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3592, 'english', 'Select a Country', 'Select a Country', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3593, 'english', 'Afghanistan', 'Afghanistan', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3594, 'english', 'Aland Islands', 'Aland Islands', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3595, 'english', 'Albania', 'Albania', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3596, 'english', 'Algeria', 'Algeria', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3597, 'english', 'AmericanSamoa', 'AmericanSamoa', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3598, 'english', 'Andorra', 'Andorra', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3599, 'english', 'Angola', 'Angola', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3600, 'english', 'Anguilla', 'Anguilla', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3601, 'english', 'Antarctica', 'Antarctica', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3602, 'english', 'Antigua and Barbuda', 'Antigua and Barbuda', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3603, 'english', 'Argentina', 'Argentina', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3604, 'english', 'Armenia', 'Armenia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3605, 'english', 'Aruba', 'Aruba', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3606, 'english', 'Australia', 'Australia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3607, 'english', 'Austria', 'Austria', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3608, 'english', 'Azerbaijan', 'Azerbaijan', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3609, 'english', 'Bahamas', 'Bahamas', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3610, 'english', 'Bahrain', 'Bahrain', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3611, 'english', 'Bangladesh', 'Bangladesh', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3612, 'english', 'Barbados', 'Barbados', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3613, 'english', 'Belarus', 'Belarus', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3614, 'english', 'Belgium', 'Belgium', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3615, 'english', 'Belize', 'Belize', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3616, 'english', 'Benin', 'Benin', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3617, 'english', 'Bermuda', 'Bermuda', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3618, 'english', 'Bhutan', 'Bhutan', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3619, 'english', 'Bolivia, Plurination', 'Bolivia, Plurination', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3620, 'english', 'Bosnia and Herzegovi', 'Bosnia and Herzegovi', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3621, 'english', 'Botswana', 'Botswana', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3622, 'english', 'Brazil', 'Brazil', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3623, 'english', 'British Indian Ocean', 'British Indian Ocean', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3624, 'english', 'Brunei Darussalam', 'Brunei Darussalam', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3625, 'english', 'Bulgaria', 'Bulgaria', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3626, 'english', 'Burkina Faso', 'Burkina Faso', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3627, 'english', 'Burundi', 'Burundi', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3628, 'english', 'Cambodia', 'Cambodia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3629, 'english', 'Cameroon', 'Cameroon', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3630, 'english', 'Canada', 'Canada', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3631, 'english', 'Cape Verde', 'Cape Verde', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3632, 'english', 'Cayman Islands', 'Cayman Islands', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3633, 'english', 'Central African Repu', 'Central African Repu', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3634, 'english', 'Chad', 'Chad', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3635, 'english', 'Chile', 'Chile', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3636, 'english', 'China', 'China', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3637, 'english', 'Christmas Island', 'Christmas Island', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3638, 'english', 'Cocos (Keeling) Isla', 'Cocos (Keeling) Isla', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3639, 'english', 'Colombia', 'Colombia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3640, 'english', 'Comoros', 'Comoros', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3641, 'english', 'Congo', 'Congo', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3642, 'english', 'Congo, The Democrati', 'Congo, The Democrati', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3643, 'english', 'Cook Islands', 'Cook Islands', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3644, 'english', 'Costa Rica', 'Costa Rica', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3645, 'english', 'Cote d\'Ivoire', 'Cote d\'Ivoire', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3646, 'english', 'Croatia', 'Croatia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3647, 'english', 'Cuba', 'Cuba', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3648, 'english', 'Cyprus', 'Cyprus', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3649, 'english', 'Czech Republic', 'Czech Republic', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3650, 'english', 'Denmark', 'Denmark', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3651, 'english', 'Djibouti', 'Djibouti', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3652, 'english', 'Dominica', 'Dominica', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3653, 'english', 'Dominican Republic', 'Dominican Republic', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3654, 'english', 'Ecuador', 'Ecuador', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3655, 'english', 'Egypt', 'Egypt', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3656, 'english', 'El Salvador', 'El Salvador', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3657, 'english', 'Equatorial Guinea', 'Equatorial Guinea', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3658, 'english', 'Eritrea', 'Eritrea', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3659, 'english', 'Estonia', 'Estonia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3660, 'english', 'Ethiopia', 'Ethiopia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3661, 'english', 'Falkland Islands (Ma', 'Falkland Islands (Ma', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3662, 'english', 'Faroe Islands', 'Faroe Islands', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3663, 'english', 'Fiji', 'Fiji', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3664, 'english', 'Finland', 'Finland', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3665, 'english', 'France', 'France', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3666, 'english', 'French Guiana', 'French Guiana', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3667, 'english', 'French Polynesia', 'French Polynesia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3668, 'english', 'Gabon', 'Gabon', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3669, 'english', 'Gambia', 'Gambia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3670, 'english', 'Georgia', 'Georgia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3671, 'english', 'Germany', 'Germany', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3672, 'english', 'Ghana', 'Ghana', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3673, 'english', 'Gibraltar', 'Gibraltar', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3674, 'english', 'Greece', 'Greece', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3675, 'english', 'Greenland', 'Greenland', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3676, 'english', 'Grenada', 'Grenada', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3677, 'english', 'Guadeloupe', 'Guadeloupe', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3678, 'english', 'Guam', 'Guam', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3679, 'english', 'Guatemala', 'Guatemala', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3680, 'english', 'Guernsey', 'Guernsey', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3681, 'english', 'Guinea', 'Guinea', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3682, 'english', 'Guinea-Bissau', 'Guinea-Bissau', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3683, 'english', 'Guyana', 'Guyana', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3684, 'english', 'Haiti', 'Haiti', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3685, 'english', 'Holy See (Vatican Ci', 'Holy See (Vatican Ci', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3686, 'english', 'Honduras', 'Honduras', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3687, 'english', 'Hong Kong', 'Hong Kong', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3688, 'english', 'Hungary', 'Hungary', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3689, 'english', 'Iceland', 'Iceland', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3690, 'english', 'India', 'India', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3691, 'english', 'Indonesia', 'Indonesia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3692, 'english', 'Iran, Islamic Republ', 'Iran, Islamic Republ', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3693, 'english', 'Iraq', 'Iraq', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3694, 'english', 'Ireland', 'Ireland', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3695, 'english', 'Isle of Man', 'Isle of Man', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3696, 'english', 'Israel', 'Israel', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3697, 'english', 'Italy', 'Italy', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3698, 'english', 'Jamaica', 'Jamaica', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3699, 'english', 'Japan', 'Japan', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3700, 'english', 'Jersey', 'Jersey', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3701, 'english', 'Jordan', 'Jordan', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3702, 'english', 'Kazakhstan', 'Kazakhstan', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3703, 'english', 'Kenya', 'Kenya', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3704, 'english', 'Kiribati', 'Kiribati', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3705, 'english', 'Korea, Democratic Pe', 'Korea, Democratic Pe', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3706, 'english', 'Korea, Republic of S', 'Korea, Republic of S', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3707, 'english', 'Kuwait', 'Kuwait', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3708, 'english', 'Kyrgyzstan', 'Kyrgyzstan', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3709, 'english', 'Laos', 'Laos', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3710, 'english', 'Latvia', 'Latvia', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3711, 'english', 'Lebanon', 'Lebanon', '2024-02-29 09:30:54', '2024-02-29 09:30:54'),
(3712, 'english', 'Lesotho', 'Lesotho', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3713, 'english', 'Liberia', 'Liberia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3714, 'english', 'Libyan Arab Jamahiri', 'Libyan Arab Jamahiri', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3715, 'english', 'Liechtenstein', 'Liechtenstein', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3716, 'english', 'Lithuania', 'Lithuania', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3717, 'english', 'Luxembourg', 'Luxembourg', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3718, 'english', 'Macao', 'Macao', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3719, 'english', 'Macedonia', 'Macedonia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3720, 'english', 'Madagascar', 'Madagascar', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3721, 'english', 'Malawi', 'Malawi', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3722, 'english', 'Malaysia', 'Malaysia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3723, 'english', 'Maldives', 'Maldives', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3724, 'english', 'Mali', 'Mali', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3725, 'english', 'Malta', 'Malta', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3726, 'english', 'Marshall Islands', 'Marshall Islands', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3727, 'english', 'Martinique', 'Martinique', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3728, 'english', 'Mauritania', 'Mauritania', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3729, 'english', 'Mauritius', 'Mauritius', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3730, 'english', 'Mayotte', 'Mayotte', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3731, 'english', 'Mexico', 'Mexico', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3732, 'english', 'Micronesia, Federate', 'Micronesia, Federate', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3733, 'english', 'Moldova', 'Moldova', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3734, 'english', 'Monaco', 'Monaco', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3735, 'english', 'Mongolia', 'Mongolia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3736, 'english', 'Montenegro', 'Montenegro', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3737, 'english', 'Montserrat', 'Montserrat', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3738, 'english', 'Morocco', 'Morocco', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3739, 'english', 'Mozambique', 'Mozambique', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3740, 'english', 'Myanmar', 'Myanmar', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3741, 'english', 'Namibia', 'Namibia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3742, 'english', 'Nauru', 'Nauru', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3743, 'english', 'Nepal', 'Nepal', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3744, 'english', 'Netherlands', 'Netherlands', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3745, 'english', 'Netherlands Antilles', 'Netherlands Antilles', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3746, 'english', 'New Caledonia', 'New Caledonia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3747, 'english', 'New Zealand', 'New Zealand', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3748, 'english', 'Nicaragua', 'Nicaragua', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3749, 'english', 'Niger', 'Niger', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3750, 'english', 'Nigeria', 'Nigeria', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3751, 'english', 'Niue', 'Niue', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3752, 'english', 'Norfolk Island', 'Norfolk Island', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3753, 'english', 'Northern Mariana Isl', 'Northern Mariana Isl', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3754, 'english', 'Norway', 'Norway', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3755, 'english', 'Oman', 'Oman', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3756, 'english', 'Pakistan', 'Pakistan', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3757, 'english', 'Palau', 'Palau', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3758, 'english', 'Palestinian Territor', 'Palestinian Territor', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3759, 'english', 'Panama', 'Panama', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3760, 'english', 'Papua New Guinea', 'Papua New Guinea', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3761, 'english', 'Paraguay', 'Paraguay', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3762, 'english', 'Peru', 'Peru', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3763, 'english', 'Philippines', 'Philippines', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3764, 'english', 'Pitcairn', 'Pitcairn', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3765, 'english', 'Poland', 'Poland', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3766, 'english', 'Portugal', 'Portugal', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3767, 'english', 'Puerto Rico', 'Puerto Rico', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3768, 'english', 'Qatar', 'Qatar', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3769, 'english', 'Romania', 'Romania', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3770, 'english', 'Russia', 'Russia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3771, 'english', 'Rwanda', 'Rwanda', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3772, 'english', 'Reunion', 'Reunion', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3773, 'english', 'Saint Barthelemy', 'Saint Barthelemy', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3774, 'english', 'Saint Helena, Ascens', 'Saint Helena, Ascens', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3775, 'english', 'Saint Kitts and Nevi', 'Saint Kitts and Nevi', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3776, 'english', 'Saint Lucia', 'Saint Lucia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3777, 'english', 'Saint Martin', 'Saint Martin', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3778, 'english', 'Saint Pierre and Miq', 'Saint Pierre and Miq', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3779, 'english', 'Saint Vincent and th', 'Saint Vincent and th', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3780, 'english', 'Samoa', 'Samoa', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3781, 'english', 'San Marino', 'San Marino', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3782, 'english', 'Sao Tome and Princip', 'Sao Tome and Princip', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3783, 'english', 'Saudi Arabia', 'Saudi Arabia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3784, 'english', 'Senegal', 'Senegal', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3785, 'english', 'Serbia', 'Serbia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3786, 'english', 'Seychelles', 'Seychelles', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3787, 'english', 'Sierra Leone', 'Sierra Leone', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3788, 'english', 'Singapore', 'Singapore', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3789, 'english', 'Slovakia', 'Slovakia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3790, 'english', 'Slovenia', 'Slovenia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3791, 'english', 'Solomon Islands', 'Solomon Islands', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3792, 'english', 'Somalia', 'Somalia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3793, 'english', 'South Africa', 'South Africa', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3794, 'english', 'South Georgia and th', 'South Georgia and th', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3795, 'english', 'Spain', 'Spain', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3796, 'english', 'Sri Lanka', 'Sri Lanka', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3797, 'english', 'Sudan', 'Sudan', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3798, 'english', 'Suriname', 'Suriname', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3799, 'english', 'Svalbard and Jan May', 'Svalbard and Jan May', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3800, 'english', 'Swaziland', 'Swaziland', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3801, 'english', 'Sweden', 'Sweden', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3802, 'english', 'Switzerland', 'Switzerland', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3803, 'english', 'Syrian Arab Republic', 'Syrian Arab Republic', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3804, 'english', 'Taiwan', 'Taiwan', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3805, 'english', 'Tajikistan', 'Tajikistan', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3806, 'english', 'Tanzania, United Rep', 'Tanzania, United Rep', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3807, 'english', 'Thailand', 'Thailand', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3808, 'english', 'Timor-Leste', 'Timor-Leste', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3809, 'english', 'Togo', 'Togo', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3810, 'english', 'Tokelau', 'Tokelau', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3811, 'english', 'Tonga', 'Tonga', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3812, 'english', 'Trinidad and Tobago', 'Trinidad and Tobago', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3813, 'english', 'Tunisia', 'Tunisia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3814, 'english', 'Turkey', 'Turkey', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3815, 'english', 'Turkmenistan', 'Turkmenistan', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3816, 'english', 'Turks and Caicos Isl', 'Turks and Caicos Isl', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3817, 'english', 'Tuvalu', 'Tuvalu', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3818, 'english', 'Uganda', 'Uganda', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3819, 'english', 'Ukraine', 'Ukraine', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3820, 'english', 'United Arab Emirates', 'United Arab Emirates', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3821, 'english', 'United Kingdom', 'United Kingdom', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3822, 'english', 'United States', 'United States', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3823, 'english', 'Uruguay', 'Uruguay', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3824, 'english', 'Uzbekistan', 'Uzbekistan', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3825, 'english', 'Vanuatu', 'Vanuatu', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3826, 'english', 'Venezuela, Bolivaria', 'Venezuela, Bolivaria', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3827, 'english', 'Vietnam', 'Vietnam', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3828, 'english', 'Virgin Islands, Brit', 'Virgin Islands, Brit', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3829, 'english', 'Virgin Islands, U.S.', 'Virgin Islands, U.S.', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3830, 'english', 'Wallis and Futuna', 'Wallis and Futuna', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3831, 'english', 'Yemen', 'Yemen', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3832, 'english', 'Zambia', 'Zambia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3833, 'english', 'Zimbabwe', 'Zimbabwe', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3834, 'english', 'Time zone', 'Time zone', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3835, 'english', 'Select a Time zone', 'Select a Time zone', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3836, 'english', 'Africa/Abidjan', 'Africa/Abidjan', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3837, 'english', 'Africa/Accra', 'Africa/Accra', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3838, 'english', 'Africa/Addis_Ababa', 'Africa/Addis_Ababa', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3839, 'english', 'Africa/Algiers', 'Africa/Algiers', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3840, 'english', 'Africa/Asmara', 'Africa/Asmara', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3841, 'english', 'Africa/Bamako', 'Africa/Bamako', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3842, 'english', 'Africa/Bangui', 'Africa/Bangui', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3843, 'english', 'Africa/Banjul', 'Africa/Banjul', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3844, 'english', 'Africa/Bissau', 'Africa/Bissau', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3845, 'english', 'Africa/Blantyre', 'Africa/Blantyre', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3846, 'english', 'Africa/Brazzaville', 'Africa/Brazzaville', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3847, 'english', 'Africa/Bujumbura', 'Africa/Bujumbura', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3848, 'english', 'Africa/Cairo', 'Africa/Cairo', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3849, 'english', 'Africa/Casablanca', 'Africa/Casablanca', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3850, 'english', 'Africa/Ceuta', 'Africa/Ceuta', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3851, 'english', 'Africa/Conakry', 'Africa/Conakry', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3852, 'english', 'Africa/Dakar', 'Africa/Dakar', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3853, 'english', 'Africa/Dar_es_Salaam', 'Africa/Dar_es_Salaam', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3854, 'english', 'Africa/Djibouti', 'Africa/Djibouti', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3855, 'english', 'Africa/Douala', 'Africa/Douala', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3856, 'english', 'Africa/El_Aaiun', 'Africa/El_Aaiun', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3857, 'english', 'Africa/Freetown', 'Africa/Freetown', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3858, 'english', 'Africa/Gaborone', 'Africa/Gaborone', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3859, 'english', 'Africa/Harare', 'Africa/Harare', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3860, 'english', 'Africa/Johannesburg', 'Africa/Johannesburg', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3861, 'english', 'Africa/Juba', 'Africa/Juba', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3862, 'english', 'Africa/Kampala', 'Africa/Kampala', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3863, 'english', 'Africa/Khartoum', 'Africa/Khartoum', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3864, 'english', 'Africa/Kigali', 'Africa/Kigali', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3865, 'english', 'Africa/Kinshasa', 'Africa/Kinshasa', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3866, 'english', 'Africa/Lagos', 'Africa/Lagos', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3867, 'english', 'Africa/Libreville', 'Africa/Libreville', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3868, 'english', 'Africa/Lome', 'Africa/Lome', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3869, 'english', 'Africa/Luanda', 'Africa/Luanda', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3870, 'english', 'Africa/Lubumbashi', 'Africa/Lubumbashi', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3871, 'english', 'Africa/Lusaka', 'Africa/Lusaka', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3872, 'english', 'Africa/Malabo', 'Africa/Malabo', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3873, 'english', 'Africa/Maputo', 'Africa/Maputo', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3874, 'english', 'Africa/Maseru', 'Africa/Maseru', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3875, 'english', 'Africa/Mbabane', 'Africa/Mbabane', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3876, 'english', 'Africa/Mogadishu', 'Africa/Mogadishu', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3877, 'english', 'Africa/Monrovia', 'Africa/Monrovia', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3878, 'english', 'Africa/Nairobi', 'Africa/Nairobi', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3879, 'english', 'Africa/Ndjamena', 'Africa/Ndjamena', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3880, 'english', 'Africa/Niamey', 'Africa/Niamey', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3881, 'english', 'Africa/Nouakchott', 'Africa/Nouakchott', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3882, 'english', 'Africa/Ouagadougou', 'Africa/Ouagadougou', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3883, 'english', 'Africa/Porto-Novo', 'Africa/Porto-Novo', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3884, 'english', 'Africa/Sao_Tome', 'Africa/Sao_Tome', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3885, 'english', 'Africa/Tripoli', 'Africa/Tripoli', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3886, 'english', 'Africa/Tunis', 'Africa/Tunis', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3887, 'english', 'Africa/Windhoek', 'Africa/Windhoek', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3888, 'english', 'America/Adak', 'America/Adak', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3889, 'english', 'America/Anchorage', 'America/Anchorage', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3890, 'english', 'America/Anguilla', 'America/Anguilla', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3891, 'english', 'America/Antigua', 'America/Antigua', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3892, 'english', 'America/Araguaina', 'America/Araguaina', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3893, 'english', 'America/Argentina/Buenos_Aires', 'America/Argentina/Buenos_Aires', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3894, 'english', 'America/Argentina/Catamarca', 'America/Argentina/Catamarca', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3895, 'english', 'America/Argentina/Cordoba', 'America/Argentina/Cordoba', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3896, 'english', 'America/Argentina/Jujuy', 'America/Argentina/Jujuy', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3897, 'english', 'America/Argentina/La_Rioja', 'America/Argentina/La_Rioja', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3898, 'english', 'America/Argentina/Mendoza', 'America/Argentina/Mendoza', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3899, 'english', 'America/Argentina/Rio_Gallegos', 'America/Argentina/Rio_Gallegos', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3900, 'english', 'America/Argentina/Salta', 'America/Argentina/Salta', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3901, 'english', 'America/Argentina/San_Juan', 'America/Argentina/San_Juan', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3902, 'english', 'America/Argentina/San_Luis', 'America/Argentina/San_Luis', '2024-02-29 09:30:55', '2024-02-29 09:30:55'),
(3903, 'english', 'America/Argentina/Tucuman', 'America/Argentina/Tucuman', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3904, 'english', 'America/Argentina/Ushuaia', 'America/Argentina/Ushuaia', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3905, 'english', 'America/Aruba', 'America/Aruba', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3906, 'english', 'America/Asuncion', 'America/Asuncion', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3907, 'english', 'America/Atikokan', 'America/Atikokan', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3908, 'english', 'America/Bahia', 'America/Bahia', '2024-02-29 09:30:56', '2024-02-29 09:30:56');
INSERT INTO `languages` (`id`, `name`, `phrase`, `translated`, `created_at`, `updated_at`) VALUES
(3909, 'english', 'America/Bahia_Banderas', 'America/Bahia_Banderas', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3910, 'english', 'America/Barbados', 'America/Barbados', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3911, 'english', 'America/Belem', 'America/Belem', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3912, 'english', 'America/Belize', 'America/Belize', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3913, 'english', 'America/Blanc-Sablon', 'America/Blanc-Sablon', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3914, 'english', 'America/Boa_Vista', 'America/Boa_Vista', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3915, 'english', 'America/Bogota', 'America/Bogota', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3916, 'english', 'America/Boise', 'America/Boise', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3917, 'english', 'America/Cambridge_Bay', 'America/Cambridge_Bay', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3918, 'english', 'America/Campo_Grande', 'America/Campo_Grande', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3919, 'english', 'America/Cancun', 'America/Cancun', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3920, 'english', 'America/Caracas', 'America/Caracas', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3921, 'english', 'America/Cayenne', 'America/Cayenne', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3922, 'english', 'America/Cayman', 'America/Cayman', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3923, 'english', 'America/Chicago', 'America/Chicago', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3924, 'english', 'America/Chihuahua', 'America/Chihuahua', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3925, 'english', 'America/Costa_Rica', 'America/Costa_Rica', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3926, 'english', 'America/Creston', 'America/Creston', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3927, 'english', 'America/Cuiaba', 'America/Cuiaba', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3928, 'english', 'America/Curacao', 'America/Curacao', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3929, 'english', 'America/Danmarkshavn', 'America/Danmarkshavn', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3930, 'english', 'America/Dawson', 'America/Dawson', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3931, 'english', 'America/Dawson_Creek', 'America/Dawson_Creek', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3932, 'english', 'America/Denver', 'America/Denver', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3933, 'english', 'America/Detroit', 'America/Detroit', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3934, 'english', 'America/Dominica', 'America/Dominica', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3935, 'english', 'America/Edmonton', 'America/Edmonton', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3936, 'english', 'America/Eirunepe', 'America/Eirunepe', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3937, 'english', 'America/El_Salvador', 'America/El_Salvador', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3938, 'english', 'America/Fort_Nelson', 'America/Fort_Nelson', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3939, 'english', 'America/Fortaleza', 'America/Fortaleza', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3940, 'english', 'America/Glace_Bay', 'America/Glace_Bay', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3941, 'english', 'America/Goose_Bay', 'America/Goose_Bay', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3942, 'english', 'America/Grand_Turk', 'America/Grand_Turk', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3943, 'english', 'America/Grenada', 'America/Grenada', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3944, 'english', 'America/Guadeloupe', 'America/Guadeloupe', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3945, 'english', 'America/Guatemala', 'America/Guatemala', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3946, 'english', 'America/Guayaquil', 'America/Guayaquil', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3947, 'english', 'America/Guyana', 'America/Guyana', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3948, 'english', 'America/Halifax', 'America/Halifax', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3949, 'english', 'America/Havana', 'America/Havana', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3950, 'english', 'America/Hermosillo', 'America/Hermosillo', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3951, 'english', 'America/Indiana/Indianapolis', 'America/Indiana/Indianapolis', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3952, 'english', 'America/Indiana/Knox', 'America/Indiana/Knox', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3953, 'english', 'America/Indiana/Marengo', 'America/Indiana/Marengo', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3954, 'english', 'America/Indiana/Petersburg', 'America/Indiana/Petersburg', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3955, 'english', 'America/Indiana/Tell_City', 'America/Indiana/Tell_City', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3956, 'english', 'America/Indiana/Vevay', 'America/Indiana/Vevay', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3957, 'english', 'America/Indiana/Vincennes', 'America/Indiana/Vincennes', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3958, 'english', 'America/Indiana/Winamac', 'America/Indiana/Winamac', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3959, 'english', 'America/Inuvik', 'America/Inuvik', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3960, 'english', 'America/Iqaluit', 'America/Iqaluit', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3961, 'english', 'America/Jamaica', 'America/Jamaica', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3962, 'english', 'America/Juneau', 'America/Juneau', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3963, 'english', 'America/Kentucky/Louisville', 'America/Kentucky/Louisville', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3964, 'english', 'America/Kentucky/Monticello', 'America/Kentucky/Monticello', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3965, 'english', 'America/Kralendijk', 'America/Kralendijk', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3966, 'english', 'America/La_Paz', 'America/La_Paz', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3967, 'english', 'America/Lima', 'America/Lima', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3968, 'english', 'America/Los_Angeles', 'America/Los_Angeles', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3969, 'english', 'America/Lower_Princes', 'America/Lower_Princes', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3970, 'english', 'America/Maceio', 'America/Maceio', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3971, 'english', 'America/Managua', 'America/Managua', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3972, 'english', 'America/Manaus', 'America/Manaus', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3973, 'english', 'America/Marigot', 'America/Marigot', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3974, 'english', 'America/Martinique', 'America/Martinique', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3975, 'english', 'America/Matamoros', 'America/Matamoros', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3976, 'english', 'America/Mazatlan', 'America/Mazatlan', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3977, 'english', 'America/Menominee', 'America/Menominee', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3978, 'english', 'America/Merida', 'America/Merida', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3979, 'english', 'America/Metlakatla', 'America/Metlakatla', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3980, 'english', 'America/Mexico_City', 'America/Mexico_City', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3981, 'english', 'America/Miquelon', 'America/Miquelon', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3982, 'english', 'America/Moncton', 'America/Moncton', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3983, 'english', 'America/Monterrey', 'America/Monterrey', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3984, 'english', 'America/Montevideo', 'America/Montevideo', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3985, 'english', 'America/Montserrat', 'America/Montserrat', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3986, 'english', 'America/Nassau', 'America/Nassau', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3987, 'english', 'America/New_York', 'America/New_York', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3988, 'english', 'America/Nipigon', 'America/Nipigon', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3989, 'english', 'America/Nome', 'America/Nome', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3990, 'english', 'America/Noronha', 'America/Noronha', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3991, 'english', 'America/North_Dakota/Beulah', 'America/North_Dakota/Beulah', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3992, 'english', 'America/North_Dakota/Center', 'America/North_Dakota/Center', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3993, 'english', 'America/North_Dakota/New_Salem', 'America/North_Dakota/New_Salem', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3994, 'english', 'America/Nuuk', 'America/Nuuk', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3995, 'english', 'America/Ojinaga', 'America/Ojinaga', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3996, 'english', 'America/Panama', 'America/Panama', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3997, 'english', 'America/Pangnirtung', 'America/Pangnirtung', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3998, 'english', 'America/Paramaribo', 'America/Paramaribo', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(3999, 'english', 'America/Phoenix', 'America/Phoenix', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4000, 'english', 'America/Port-au-Prince', 'America/Port-au-Prince', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4001, 'english', 'America/Port_of_Spain', 'America/Port_of_Spain', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4002, 'english', 'America/Porto_Velho', 'America/Porto_Velho', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4003, 'english', 'America/Puerto_Rico', 'America/Puerto_Rico', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4004, 'english', 'America/Punta_Arenas', 'America/Punta_Arenas', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4005, 'english', 'America/Rainy_River', 'America/Rainy_River', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4006, 'english', 'America/Rankin_Inlet', 'America/Rankin_Inlet', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4007, 'english', 'America/Recife', 'America/Recife', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4008, 'english', 'America/Regina', 'America/Regina', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4009, 'english', 'America/Resolute', 'America/Resolute', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4010, 'english', 'America/Rio_Branco', 'America/Rio_Branco', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4011, 'english', 'America/Santarem', 'America/Santarem', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4012, 'english', 'America/Santiago', 'America/Santiago', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4013, 'english', 'America/Santo_Domingo', 'America/Santo_Domingo', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4014, 'english', 'America/Sao_Paulo', 'America/Sao_Paulo', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4015, 'english', 'America/Scoresbysund', 'America/Scoresbysund', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4016, 'english', 'America/Sitka', 'America/Sitka', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4017, 'english', 'America/St_Barthelemy', 'America/St_Barthelemy', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4018, 'english', 'America/St_Johns', 'America/St_Johns', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4019, 'english', 'America/St_Kitts', 'America/St_Kitts', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4020, 'english', 'America/St_Lucia', 'America/St_Lucia', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4021, 'english', 'America/St_Thomas', 'America/St_Thomas', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4022, 'english', 'America/St_Vincent', 'America/St_Vincent', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4023, 'english', 'America/Swift_Current', 'America/Swift_Current', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4024, 'english', 'America/Tegucigalpa', 'America/Tegucigalpa', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4025, 'english', 'America/Thule', 'America/Thule', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4026, 'english', 'America/Thunder_Bay', 'America/Thunder_Bay', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4027, 'english', 'America/Tijuana', 'America/Tijuana', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4028, 'english', 'America/Toronto', 'America/Toronto', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4029, 'english', 'America/Tortola', 'America/Tortola', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4030, 'english', 'America/Vancouver', 'America/Vancouver', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4031, 'english', 'America/Whitehorse', 'America/Whitehorse', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4032, 'english', 'America/Winnipeg', 'America/Winnipeg', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4033, 'english', 'America/Yakutat', 'America/Yakutat', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4034, 'english', 'America/Yellowknife', 'America/Yellowknife', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4035, 'english', 'Antarctica/Casey', 'Antarctica/Casey', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4036, 'english', 'Antarctica/Davis', 'Antarctica/Davis', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4037, 'english', 'Antarctica/DumontDUrville', 'Antarctica/DumontDUrville', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4038, 'english', 'Antarctica/Macquarie', 'Antarctica/Macquarie', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4039, 'english', 'Antarctica/Mawson', 'Antarctica/Mawson', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4040, 'english', 'Antarctica/McMurdo', 'Antarctica/McMurdo', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4041, 'english', 'Antarctica/Palmer', 'Antarctica/Palmer', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4042, 'english', 'Antarctica/Rothera', 'Antarctica/Rothera', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4043, 'english', 'Antarctica/Syowa', 'Antarctica/Syowa', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4044, 'english', 'Antarctica/Troll', 'Antarctica/Troll', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4045, 'english', 'Antarctica/Vostok', 'Antarctica/Vostok', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4046, 'english', 'Arctic/Longyearbyen', 'Arctic/Longyearbyen', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4047, 'english', 'Asia/Aden', 'Asia/Aden', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4048, 'english', 'Asia/Almaty', 'Asia/Almaty', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4049, 'english', 'Asia/Amman', 'Asia/Amman', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4050, 'english', 'Asia/Anadyr', 'Asia/Anadyr', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4051, 'english', 'Asia/Aqtau', 'Asia/Aqtau', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4052, 'english', 'Asia/Aqtobe', 'Asia/Aqtobe', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4053, 'english', 'Asia/Ashgabat', 'Asia/Ashgabat', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4054, 'english', 'Asia/Atyrau', 'Asia/Atyrau', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4055, 'english', 'Asia/Baghdad', 'Asia/Baghdad', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4056, 'english', 'Asia/Bahrain', 'Asia/Bahrain', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4057, 'english', 'Asia/Baku', 'Asia/Baku', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4058, 'english', 'Asia/Bangkok', 'Asia/Bangkok', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4059, 'english', 'Asia/Barnaul', 'Asia/Barnaul', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4060, 'english', 'Asia/Beirut', 'Asia/Beirut', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4061, 'english', 'Asia/Bishkek', 'Asia/Bishkek', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4062, 'english', 'Asia/Brunei', 'Asia/Brunei', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4063, 'english', 'Asia/Chita', 'Asia/Chita', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4064, 'english', 'Asia/Choibalsan', 'Asia/Choibalsan', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4065, 'english', 'Asia/Colombo', 'Asia/Colombo', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4066, 'english', 'Asia/Damascus', 'Asia/Damascus', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4067, 'english', 'Asia/Dhaka', 'Asia/Dhaka', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4068, 'english', 'Asia/Dili', 'Asia/Dili', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4069, 'english', 'Asia/Dubai', 'Asia/Dubai', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4070, 'english', 'Asia/Dushanbe', 'Asia/Dushanbe', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4071, 'english', 'Asia/Famagusta', 'Asia/Famagusta', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4072, 'english', 'Asia/Gaza', 'Asia/Gaza', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4073, 'english', 'Asia/Hebron', 'Asia/Hebron', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4074, 'english', 'Asia/Ho_Chi_Minh', 'Asia/Ho_Chi_Minh', '2024-02-29 09:30:56', '2024-02-29 09:30:56'),
(4075, 'english', 'Asia/Hong_Kong', 'Asia/Hong_Kong', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4076, 'english', 'Asia/Hovd', 'Asia/Hovd', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4077, 'english', 'Asia/Irkutsk', 'Asia/Irkutsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4078, 'english', 'Asia/Jakarta', 'Asia/Jakarta', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4079, 'english', 'Asia/Jayapura', 'Asia/Jayapura', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4080, 'english', 'Asia/Jerusalem', 'Asia/Jerusalem', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4081, 'english', 'Asia/Kabul', 'Asia/Kabul', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4082, 'english', 'Asia/Kamchatka', 'Asia/Kamchatka', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4083, 'english', 'Asia/Karachi', 'Asia/Karachi', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4084, 'english', 'Asia/Kathmandu', 'Asia/Kathmandu', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4085, 'english', 'Asia/Khandyga', 'Asia/Khandyga', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4086, 'english', 'Asia/Kolkata', 'Asia/Kolkata', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4087, 'english', 'Asia/Krasnoyarsk', 'Asia/Krasnoyarsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4088, 'english', 'Asia/Kuala_Lumpur', 'Asia/Kuala_Lumpur', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4089, 'english', 'Asia/Kuching', 'Asia/Kuching', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4090, 'english', 'Asia/Kuwait', 'Asia/Kuwait', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4091, 'english', 'Asia/Macau', 'Asia/Macau', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4092, 'english', 'Asia/Magadan', 'Asia/Magadan', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4093, 'english', 'Asia/Makassar', 'Asia/Makassar', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4094, 'english', 'Asia/Manila', 'Asia/Manila', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4095, 'english', 'Asia/Muscat', 'Asia/Muscat', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4096, 'english', 'Asia/Nicosia', 'Asia/Nicosia', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4097, 'english', 'Asia/Novokuznetsk', 'Asia/Novokuznetsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4098, 'english', 'Asia/Novosibirsk', 'Asia/Novosibirsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4099, 'english', 'Asia/Omsk', 'Asia/Omsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4100, 'english', 'Asia/Oral', 'Asia/Oral', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4101, 'english', 'Asia/Phnom_Penh', 'Asia/Phnom_Penh', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4102, 'english', 'Asia/Pontianak', 'Asia/Pontianak', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4103, 'english', 'Asia/Pyongyang', 'Asia/Pyongyang', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4104, 'english', 'Asia/Qatar', 'Asia/Qatar', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4105, 'english', 'Asia/Qostanay', 'Asia/Qostanay', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4106, 'english', 'Asia/Qyzylorda', 'Asia/Qyzylorda', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4107, 'english', 'Asia/Riyadh', 'Asia/Riyadh', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4108, 'english', 'Asia/Sakhalin', 'Asia/Sakhalin', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4109, 'english', 'Asia/Samarkand', 'Asia/Samarkand', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4110, 'english', 'Asia/Seoul', 'Asia/Seoul', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4111, 'english', 'Asia/Shanghai', 'Asia/Shanghai', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4112, 'english', 'Asia/Singapore', 'Asia/Singapore', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4113, 'english', 'Asia/Srednekolymsk', 'Asia/Srednekolymsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4114, 'english', 'Asia/Taipei', 'Asia/Taipei', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4115, 'english', 'Asia/Tashkent', 'Asia/Tashkent', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4116, 'english', 'Asia/Tbilisi', 'Asia/Tbilisi', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4117, 'english', 'Asia/Tehran', 'Asia/Tehran', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4118, 'english', 'Asia/Thimphu', 'Asia/Thimphu', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4119, 'english', 'Asia/Tokyo', 'Asia/Tokyo', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4120, 'english', 'Asia/Tomsk', 'Asia/Tomsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4121, 'english', 'Asia/Ulaanbaatar', 'Asia/Ulaanbaatar', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4122, 'english', 'Asia/Urumqi', 'Asia/Urumqi', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4123, 'english', 'Asia/Ust-Nera', 'Asia/Ust-Nera', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4124, 'english', 'Asia/Vientiane', 'Asia/Vientiane', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4125, 'english', 'Asia/Vladivostok', 'Asia/Vladivostok', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4126, 'english', 'Asia/Yakutsk', 'Asia/Yakutsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4127, 'english', 'Asia/Yangon', 'Asia/Yangon', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4128, 'english', 'Asia/Yekaterinburg', 'Asia/Yekaterinburg', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4129, 'english', 'Asia/Yerevan', 'Asia/Yerevan', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4130, 'english', 'Atlantic/Azores', 'Atlantic/Azores', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4131, 'english', 'Atlantic/Bermuda', 'Atlantic/Bermuda', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4132, 'english', 'Atlantic/Canary', 'Atlantic/Canary', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4133, 'english', 'Atlantic/Cape_Verde', 'Atlantic/Cape_Verde', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4134, 'english', 'Atlantic/Faroe', 'Atlantic/Faroe', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4135, 'english', 'Atlantic/Madeira', 'Atlantic/Madeira', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4136, 'english', 'Atlantic/Reykjavik', 'Atlantic/Reykjavik', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4137, 'english', 'Atlantic/South_Georgia', 'Atlantic/South_Georgia', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4138, 'english', 'Atlantic/St_Helena', 'Atlantic/St_Helena', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4139, 'english', 'Atlantic/Stanley', 'Atlantic/Stanley', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4140, 'english', 'Australia/Adelaide', 'Australia/Adelaide', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4141, 'english', 'Australia/Brisbane', 'Australia/Brisbane', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4142, 'english', 'Australia/Broken_Hill', 'Australia/Broken_Hill', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4143, 'english', 'Australia/Darwin', 'Australia/Darwin', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4144, 'english', 'Australia/Eucla', 'Australia/Eucla', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4145, 'english', 'Australia/Hobart', 'Australia/Hobart', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4146, 'english', 'Australia/Lindeman', 'Australia/Lindeman', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4147, 'english', 'Australia/Lord_Howe', 'Australia/Lord_Howe', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4148, 'english', 'Australia/Melbourne', 'Australia/Melbourne', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4149, 'english', 'Australia/Perth', 'Australia/Perth', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4150, 'english', 'Australia/Sydney', 'Australia/Sydney', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4151, 'english', 'Europe/Amsterdam', 'Europe/Amsterdam', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4152, 'english', 'Europe/Andorra', 'Europe/Andorra', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4153, 'english', 'Europe/Astrakhan', 'Europe/Astrakhan', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4154, 'english', 'Europe/Athens', 'Europe/Athens', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4155, 'english', 'Europe/Belgrade', 'Europe/Belgrade', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4156, 'english', 'Europe/Berlin', 'Europe/Berlin', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4157, 'english', 'Europe/Bratislava', 'Europe/Bratislava', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4158, 'english', 'Europe/Brussels', 'Europe/Brussels', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4159, 'english', 'Europe/Bucharest', 'Europe/Bucharest', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4160, 'english', 'Europe/Budapest', 'Europe/Budapest', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4161, 'english', 'Europe/Busingen', 'Europe/Busingen', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4162, 'english', 'Europe/Chisinau', 'Europe/Chisinau', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4163, 'english', 'Europe/Copenhagen', 'Europe/Copenhagen', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4164, 'english', 'Europe/Dublin', 'Europe/Dublin', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4165, 'english', 'Europe/Gibraltar', 'Europe/Gibraltar', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4166, 'english', 'Europe/Guernsey', 'Europe/Guernsey', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4167, 'english', 'Europe/Helsinki', 'Europe/Helsinki', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4168, 'english', 'Europe/Isle_of_Man', 'Europe/Isle_of_Man', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4169, 'english', 'Europe/Istanbul', 'Europe/Istanbul', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4170, 'english', 'Europe/Jersey', 'Europe/Jersey', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4171, 'english', 'Europe/Kaliningrad', 'Europe/Kaliningrad', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4172, 'english', 'Europe/Kirov', 'Europe/Kirov', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4173, 'english', 'Europe/Kyiv', 'Europe/Kyiv', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4174, 'english', 'Europe/Lisbon', 'Europe/Lisbon', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4175, 'english', 'Europe/Ljubljana', 'Europe/Ljubljana', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4176, 'english', 'Europe/London', 'Europe/London', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4177, 'english', 'Europe/Luxembourg', 'Europe/Luxembourg', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4178, 'english', 'Europe/Madrid', 'Europe/Madrid', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4179, 'english', 'Europe/Malta', 'Europe/Malta', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4180, 'english', 'Europe/Mariehamn', 'Europe/Mariehamn', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4181, 'english', 'Europe/Minsk', 'Europe/Minsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4182, 'english', 'Europe/Monaco', 'Europe/Monaco', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4183, 'english', 'Europe/Moscow', 'Europe/Moscow', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4184, 'english', 'Europe/Oslo', 'Europe/Oslo', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4185, 'english', 'Europe/Paris', 'Europe/Paris', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4186, 'english', 'Europe/Podgorica', 'Europe/Podgorica', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4187, 'english', 'Europe/Prague', 'Europe/Prague', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4188, 'english', 'Europe/Riga', 'Europe/Riga', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4189, 'english', 'Europe/Rome', 'Europe/Rome', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4190, 'english', 'Europe/Samara', 'Europe/Samara', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4191, 'english', 'Europe/San_Marino', 'Europe/San_Marino', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4192, 'english', 'Europe/Sarajevo', 'Europe/Sarajevo', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4193, 'english', 'Europe/Saratov', 'Europe/Saratov', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4194, 'english', 'Europe/Simferopol', 'Europe/Simferopol', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4195, 'english', 'Europe/Skopje', 'Europe/Skopje', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4196, 'english', 'Europe/Sofia', 'Europe/Sofia', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4197, 'english', 'Europe/Stockholm', 'Europe/Stockholm', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4198, 'english', 'Europe/Tallinn', 'Europe/Tallinn', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4199, 'english', 'Europe/Tirane', 'Europe/Tirane', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4200, 'english', 'Europe/Ulyanovsk', 'Europe/Ulyanovsk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4201, 'english', 'Europe/Vaduz', 'Europe/Vaduz', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4202, 'english', 'Europe/Vatican', 'Europe/Vatican', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4203, 'english', 'Europe/Vienna', 'Europe/Vienna', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4204, 'english', 'Europe/Vilnius', 'Europe/Vilnius', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4205, 'english', 'Europe/Volgograd', 'Europe/Volgograd', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4206, 'english', 'Europe/Warsaw', 'Europe/Warsaw', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4207, 'english', 'Europe/Zagreb', 'Europe/Zagreb', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4208, 'english', 'Europe/Zurich', 'Europe/Zurich', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4209, 'english', 'Indian/Antananarivo', 'Indian/Antananarivo', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4210, 'english', 'Indian/Chagos', 'Indian/Chagos', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4211, 'english', 'Indian/Christmas', 'Indian/Christmas', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4212, 'english', 'Indian/Cocos', 'Indian/Cocos', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4213, 'english', 'Indian/Comoro', 'Indian/Comoro', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4214, 'english', 'Indian/Kerguelen', 'Indian/Kerguelen', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4215, 'english', 'Indian/Mahe', 'Indian/Mahe', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4216, 'english', 'Indian/Maldives', 'Indian/Maldives', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4217, 'english', 'Indian/Mauritius', 'Indian/Mauritius', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4218, 'english', 'Indian/Mayotte', 'Indian/Mayotte', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4219, 'english', 'Indian/Reunion', 'Indian/Reunion', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4220, 'english', 'Pacific/Apia', 'Pacific/Apia', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4221, 'english', 'Pacific/Auckland', 'Pacific/Auckland', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4222, 'english', 'Pacific/Bougainville', 'Pacific/Bougainville', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4223, 'english', 'Pacific/Chatham', 'Pacific/Chatham', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4224, 'english', 'Pacific/Chuuk', 'Pacific/Chuuk', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4225, 'english', 'Pacific/Easter', 'Pacific/Easter', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4226, 'english', 'Pacific/Efate', 'Pacific/Efate', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4227, 'english', 'Pacific/Fakaofo', 'Pacific/Fakaofo', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4228, 'english', 'Pacific/Fiji', 'Pacific/Fiji', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4229, 'english', 'Pacific/Funafuti', 'Pacific/Funafuti', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4230, 'english', 'Pacific/Galapagos', 'Pacific/Galapagos', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4231, 'english', 'Pacific/Gambier', 'Pacific/Gambier', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4232, 'english', 'Pacific/Guadalcanal', 'Pacific/Guadalcanal', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4233, 'english', 'Pacific/Guam', 'Pacific/Guam', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4234, 'english', 'Pacific/Honolulu', 'Pacific/Honolulu', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4235, 'english', 'Pacific/Kanton', 'Pacific/Kanton', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4236, 'english', 'Pacific/Kiritimati', 'Pacific/Kiritimati', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4237, 'english', 'Pacific/Kosrae', 'Pacific/Kosrae', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4238, 'english', 'Pacific/Kwajalein', 'Pacific/Kwajalein', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4239, 'english', 'Pacific/Majuro', 'Pacific/Majuro', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4240, 'english', 'Pacific/Marquesas', 'Pacific/Marquesas', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4241, 'english', 'Pacific/Midway', 'Pacific/Midway', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4242, 'english', 'Pacific/Nauru', 'Pacific/Nauru', '2024-02-29 09:30:57', '2024-02-29 09:30:57'),
(4243, 'english', 'Pacific/Niue', 'Pacific/Niue', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4244, 'english', 'Pacific/Norfolk', 'Pacific/Norfolk', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4245, 'english', 'Pacific/Noumea', 'Pacific/Noumea', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4246, 'english', 'Pacific/Pago_Pago', 'Pacific/Pago_Pago', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4247, 'english', 'Pacific/Palau', 'Pacific/Palau', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4248, 'english', 'Pacific/Pitcairn', 'Pacific/Pitcairn', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4249, 'english', 'Pacific/Pohnpei', 'Pacific/Pohnpei', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4250, 'english', 'Pacific/Port_Moresby', 'Pacific/Port_Moresby', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4251, 'english', 'Pacific/Rarotonga', 'Pacific/Rarotonga', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4252, 'english', 'Pacific/Saipan', 'Pacific/Saipan', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4253, 'english', 'Pacific/Tahiti', 'Pacific/Tahiti', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4254, 'english', 'Pacific/Tarawa', 'Pacific/Tarawa', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4255, 'english', 'Pacific/Tongatapu', 'Pacific/Tongatapu', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4256, 'english', 'Pacific/Wake', 'Pacific/Wake', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4257, 'english', 'Pacific/Wallis', 'Pacific/Wallis', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4258, 'english', 'UTC', 'UTC', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4259, 'english', 'Purchase Code', 'Purchase Code', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4260, 'english', 'Footer Newsleter Title', 'Footer Newsleter Title', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4261, 'english', 'Footer Newsleter Short Description', 'Footer Newsleter Short Description', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4262, 'english', 'Email Verification', 'Email Verification', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4263, 'english', 'Select email verfication', 'Select email verfication', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4264, 'english', 'Enable', 'Enable', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4265, 'english', 'Disable', 'Disable', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4266, 'english', 'Footer Text', 'Footer Text', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4267, 'english', 'Footer Link', 'Footer Link', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4268, 'english', 'Map access token', 'Map access token', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4269, 'english', 'Max zoom level', 'Max zoom level', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4270, 'english', 'Default location', 'Default location', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4271, 'english', 'Submit', 'Submit', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4272, 'english', 'Recapcha Settings', 'Recapcha Settings', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4273, 'english', 'Active', 'Active', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4274, 'english', 'In Active', 'In Active', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4275, 'english', 'Site Key', 'Site Key', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4276, 'english', 'Secrect Key', 'Secrect Key', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4277, 'english', 'Update recapcha', 'Update recapcha', '2024-02-29 09:30:58', '2024-02-29 09:30:58'),
(4278, 'english', 'Web setting', 'Web setting', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4279, 'english', 'Website Settings', 'Website Settings', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4280, 'english', 'FRONTEND SETTINGS', 'FRONTEND SETTINGS', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4281, 'english', 'Website Hero Subtitle', 'Website Hero Subtitle', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4282, 'english', 'Website Title', 'Website Title', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4283, 'english', 'Contact us page Subtitle', 'Contact us page Subtitle', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4284, 'english', 'Feature video Sub Title', 'Feature video Sub Title', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4285, 'english', 'Feature Video Title', 'Feature Video Title', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4286, 'english', 'Feature Video Subtitle', 'Feature Video Subtitle', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4287, 'english', 'Feature Video Url', 'Feature Video Url', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4288, 'english', 'E.g:\r\n                                    https://www.youtube.com/watch?v=oBtf8Yglw2w', 'E.g:\r\n                                    https://www.youtube.com/watch?v=oBtf8Yglw2w', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4289, 'english', 'Footer Description', 'Footer Description', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4290, 'english', 'Copyright Note', 'Copyright Note', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4291, 'english', 'Facebook', 'Facebook', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4292, 'english', 'Twitter', 'Twitter', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4293, 'english', 'Linkedin', 'Linkedin', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4294, 'english', 'Instagram', 'Instagram', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4295, 'english', 'Admin Navigation logo', 'Admin Navigation logo', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4296, 'english', '(85 x 160)', '(85 x 160)', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4297, 'english', 'Header logo', 'Header logo', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4298, 'english', 'Favicon', 'Favicon', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4299, 'english', '(80 x 80)', '(80 x 80)', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4300, 'english', 'Footer logo', 'Footer logo', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4301, 'english', 'Update', 'Update', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4302, 'english', 'Banner Image', 'Banner Image', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4303, 'english', 'Choose a banner', 'Choose a banner', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4304, 'english', '(2000 x 500)', '(2000 x 500)', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4305, 'english', 'Promo Image', 'Promo Image', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4306, 'english', 'Choose a Video Image', 'Choose a Video Image', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4307, 'english', 'Brand Logos', 'Brand Logos', '2024-02-29 09:31:02', '2024-02-29 09:31:02'),
(4308, 'english', 'Manage SEO Settings', 'Manage SEO Settings', '2024-02-29 09:31:05', '2024-02-29 09:31:05'),
(4309, 'english', 'Language', 'Language', '2024-02-29 09:31:07', '2024-02-29 09:31:07'),
(4310, 'english', 'Language List', 'Language List', '2024-02-29 09:31:08', '2024-02-29 09:31:08'),
(4311, 'english', 'Setting', 'Setting', '2024-02-29 09:31:08', '2024-02-29 09:31:08'),
(4312, 'english', 'Add Language', 'Add Language', '2024-02-29 09:31:08', '2024-02-29 09:31:08'),
(4313, 'english', 'ID', 'ID', '2024-02-29 09:31:08', '2024-02-29 09:31:08'),
(4314, 'english', 'Language Name', 'Language Name', '2024-02-29 09:31:08', '2024-02-29 09:31:08'),
(4315, 'english', 'Action', 'Action', '2024-02-29 09:31:08', '2024-02-29 09:31:08'),
(4316, 'english', 'Actions', 'Actions', '2024-02-29 09:31:08', '2024-02-29 09:31:08'),
(4317, 'english', 'Edit', 'Edit', '2024-02-29 09:31:08', '2024-02-29 09:31:08'),
(4318, 'english', 'Edit Phrase', 'Edit Phrase', '2024-02-29 09:31:08', '2024-02-29 09:31:08'),
(4319, 'english', 'SMTP setting', 'SMTP setting', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4320, 'english', 'Protocol', 'Protocol', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4321, 'english', 'smtp or ssmtp or mail', 'smtp or ssmtp or mail', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4322, 'english', 'Smtp crypto', 'Smtp crypto', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4323, 'english', 'ssl or tls', 'ssl or tls', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4324, 'english', 'Smtp host', 'Smtp host', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4325, 'english', 'Smtp port', 'Smtp port', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4326, 'english', 'Smtp from email', 'Smtp from email', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4327, 'english', 'Smtp username', 'Smtp username', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4328, 'english', 'Smtp password', 'Smtp password', '2024-02-29 09:31:10', '2024-02-29 09:31:10'),
(4329, 'english', 'Payment geteways', 'Payment geteways', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4330, 'english', 'Payment geteway', 'Payment geteway', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4331, 'english', 'List', 'List', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4332, 'english', 'Payment Gateway', 'Payment Gateway', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4333, 'english', 'Currency', 'Currency', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4334, 'english', 'Environment', 'Environment', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4335, 'english', 'Status', 'Status', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4336, 'english', 'Test Mode', 'Test Mode', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4337, 'english', 'Deactive', 'Deactive', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4338, 'english', 'Activate live mode', 'Activate live mode', '2024-02-29 09:31:13', '2024-02-29 09:31:13'),
(4339, 'english', 'Save Changes', 'Save Changes', '2024-02-29 09:31:17', '2024-02-29 09:31:17'),
(4340, 'english', 'FAQ view', 'FAQ view', '2024-02-29 09:31:19', '2024-02-29 09:31:19'),
(4341, 'english', 'Add question and answer', 'Add question and answer', '2024-02-29 09:31:19', '2024-02-29 09:31:19'),
(4342, 'english', 'Profile', 'Profile', '2024-02-29 09:31:21', '2024-02-29 09:31:21'),
(4343, 'english', 'Logout', 'Logout', '2024-02-29 09:31:21', '2024-02-29 09:31:21');

-- --------------------------------------------------------

--
-- Table structure for table `listings`
--

CREATE TABLE `listings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `condition` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transmission` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fuel_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `engine_size` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cylinder` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `interior_color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `exterior_color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `drive_train` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `trim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mileage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visiblity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `feature` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specification` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keyword` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `json_id` longtext COLLATE utf8mb4_unicode_ci,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `longitude` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `listing_elements`
--

CREATE TABLE `listing_elements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `element_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `element_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `element_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `listing_features`
--

CREATE TABLE `listing_features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` int(11) NOT NULL,
  `feature_id` int(11) DEFAULT NULL,
  `feature` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `listing_specifications`
--

CREATE TABLE `listing_specifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` int(11) NOT NULL,
  `specification_id` int(11) DEFAULT NULL,
  `specification` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_10_12_090901_create_settings_table', 1),
(6, '2023_10_23_070752_create_contact_us_table', 2),
(7, '2023_12_05_070933_create_listings_table', 2),
(8, '2023_12_05_073819_create_listing_features_table', 2),
(9, '2023_12_05_073844_create_listing_specifications_table', 2),
(10, '2023_12_06_103809_create_listing_elements_table', 3),
(13, '2023_12_12_102006_create_listing_features_table', 4),
(14, '2023_12_12_104140_create_listing_specifications_table', 4),
(15, '2023_12_20_063820_create_wishlists_table', 5),
(16, '2023_12_20_094018_create_follow_agents_table', 6),
(17, '2023_12_25_093415_create_messages_table', 7),
(18, '2023_12_25_120052_create_message_heads_table', 8),
(19, '2023_12_28_060119_create_schedules_table', 9),
(20, '2024_01_01_080637_create_subscribes_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` double(8,2) DEFAULT NULL,
  `package_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon_type` int(11) DEFAULT NULL,
  `services` longtext COLLATE utf8mb4_unicode_ci,
  `interval` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('admin@example.com', '$2y$10$HnHvWqez0n.rcL5.YsX1BuGayRbpnv.0io9jsr3P7IxIOkBizWBNS', '2024-01-08 06:16:44'),
('roky.creativeitem@gmail.com', '$2y$10$ifRkPAGlNzSmJksxfNA4S.pF.l3rgMF2yJgiCrHnoDcBSQioETtDO', '2024-01-01 01:12:40');

-- --------------------------------------------------------

--
-- Table structure for table `payment_geteways`
--

CREATE TABLE `payment_geteways` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `identifier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `currency` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keys` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `test_mode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_addon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `review_id` int(11) NOT NULL,
  `star` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `start_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `end_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weekly_schedule` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seo_meta_tags`
--

CREATE TABLE `seo_meta_tags` (
  `id` bigint(20) NOT NULL,
  `route` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `name_route` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `keywords` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8_unicode_ci,
  `url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `og_title` longtext COLLATE utf8_unicode_ci,
  `og_description` longtext COLLATE utf8_unicode_ci,
  `json_ld` longtext COLLATE utf8_unicode_ci,
  `og_image` longtext COLLATE utf8_unicode_ci,
  `canonical` longtext COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscribes`
--

CREATE TABLE `subscribes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `package_id` bigint(20) UNSIGNED NOT NULL,
  `paid_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `expire_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` varchar(255) NOT NULL,
  `subscription_payment_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `key` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `value` longtext COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `key`, `value`) VALUES
(1, 'website_title', 'Car Saling'),
(2, 'system_title', 'Carflow'),
(4, 'system_email', 'admin@example.com'),
(5, 'address', '3 Mavis St, Footscray, VIC3011'),
(6, 'phone', '00000'),
(7, 'vat_percentage', NULL),
(8, 'country_id', '73'),
(9, 'text_align', NULL),
(10, 'currency_position', 'left'),
(11, 'language', 'english'),
(12, 'purchase_code', 'Enter-your-purchase-code'),
(13, 'timezone', 'Asia/Dhaka'),
(14, 'paypal', '{\"status\":\"0\",\"mode\":\"test\",\"test_client_id\":\"test_client_id\",\"test_secret_key\":\"test_secret_key\",\"live_client_id\":\"your_live_client_id\",\"live_secret_key\":\"your_live_secret_key\"}'),
(15, 'stripe', '{\"status\":\"1\",\"mode\":\"test\",\"test_key\":\"your_test_key\",\"test_secret_key\":\"your_test_secret_key\",\"public_live_key\":\"your_public_live_key\",\"secret_live_key\":\"your_secret_live_key\"}'),
(18, 'system_currency', 'USD'),
(19, 'paypal_currency', 'USD'),
(20, 'frontend_view', '1'),
(21, 'youtube_api_key', ''),
(22, 'vimeo_api_key', ''),
(23, 'smtp_protocol', 'SMTP'),
(24, 'smtp_host', 'smtp_host'),
(25, 'smtp_port', 'smtp_port'),
(26, 'smtp_user', 'smtp_user'),
(27, 'smtp_pass', 'smtp_pass'),
(28, 'social_links', '{\"facebook\":\"\",\"twitter\":\"\",\"linkedin\":\"\"}'),
(29, 'about', ''),
(30, 'term_and_condition', ''),
(31, 'privacy_policy', ''),
(32, 'faq', ''),
(35, 'footer_text', 'Creativeitem'),
(36, 'footer_link', 'http://creativeitem.com/'),
(37, 'version', '1'),
(38, 'meta_keyword', 'business'),
(39, 'meta_description', 'Car saling'),
(40, 'map_access_token', 'map_access_token'),
(41, 'max_zoom_level', '10'),
(42, 'min_zoom_listings_page', '2'),
(43, 'min_zoom_directory_page', '10'),
(44, 'default_location', '40.702210, -74.015880'),
(45, 'active_map', 'mapbox'),
(46, 'recaptcha_status', '0'),
(47, 'recaptcha_sitekey', 'recaptcha_sitekey'),
(48, 'recaptcha_secretkey', 'recaptcha_secretkey'),
(49, 'meta_pixel', 'your-pixel-id-goes-here'),
(50, 'smtp_crypto', 'tls'),
(51, 'zoom_api_key', 'zoom_api_key'),
(52, 'signup_email_verification', '0'),
(53, 'agents_blog_permission', '1'),
(55, 'newsleter_footer_text', 'Sign up to our newsletter'),
(56, 'newsleter_short_text', 'Stay up to date with the latest news, announcements, and articles.'),
(57, 'smtp_from_email', 'smtp from email');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_agent` int(11) DEFAULT NULL,
  `package` int(11) DEFAULT NULL,
  `is_customer` int(11) DEFAULT NULL,
  `address` varchar(125) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` int(15) DEFAULT NULL,
  `archive` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `listing_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agent_contacts`
--
ALTER TABLE `agent_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_listring_id_foreign` (`listing_id`),
  ADD KEY `appointments_customer_id_foreign` (`customer_id`),
  ADD KEY `appointments_agent_id_foreign` (`agent_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blogs_user_id_foreign` (`user_id`),
  ADD KEY `blogs_blog_category_id_foreign` (`blog_category_id`);

--
-- Indexes for table `blog_category`
--
ALTER TABLE `blog_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cities_country_id_foreign` (`country_id`),
  ADD KEY `cities_state_id_foreign` (`state_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `countries_code_unique` (`code`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `follow_agents`
--
ALTER TABLE `follow_agents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `frontend_settings`
--
ALTER TABLE `frontend_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `listings`
--
ALTER TABLE `listings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `listing_elements`
--
ALTER TABLE `listing_elements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `listing_features`
--
ALTER TABLE `listing_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `listing_specifications`
--
ALTER TABLE `listing_specifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_geteways`
--
ALTER TABLE `payment_geteways`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `seo_meta_tags`
--
ALTER TABLE `seo_meta_tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`),
  ADD KEY `states_country_id_foreign` (`country_id`);

--
-- Indexes for table `subscribes`
--
ALTER TABLE `subscribes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscriptions_subscription_payment_id_foreign` (`subscription_payment_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agent_contacts`
--
ALTER TABLE `agent_contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_category`
--
ALTER TABLE `blog_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=242;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `follow_agents`
--
ALTER TABLE `follow_agents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `frontend_settings`
--
ALTER TABLE `frontend_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `languages`
--
ALTER TABLE `languages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4344;

--
-- AUTO_INCREMENT for table `listings`
--
ALTER TABLE `listings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `listing_elements`
--
ALTER TABLE `listing_elements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `listing_features`
--
ALTER TABLE `listing_features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `listing_specifications`
--
ALTER TABLE `listing_specifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_geteways`
--
ALTER TABLE `payment_geteways`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seo_meta_tags`
--
ALTER TABLE `seo_meta_tags`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscribes`
--
ALTER TABLE `subscribes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_agent_id_foreign` FOREIGN KEY (`agent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_listring_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_blog_category_id_foreign` FOREIGN KEY (`blog_category_id`) REFERENCES `blog_category` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blogs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `states`
--
ALTER TABLE `states`
  ADD CONSTRAINT `states_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
