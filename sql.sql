-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 15, 2025 at 01:21 PM
-- Server version: 10.11.10-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u797393545_expertTaxConsu`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email_id` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email_id`, `password`) VALUES
(1, 'ADMIN', 'webquick@gmail.com', '$2y$10$YJgEBJKFnBrVnjkHtKfk7.dDcc6no9cncghDosXn6ngliP5nrDrfy');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `blog_title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_keywords` text DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `canonical` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `deleted` int(11) DEFAULT 0,
  `created_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `blog_title`, `slug`, `image`, `image_alt`, `seo_title`, `seo_keywords`, `seo_description`, `canonical`, `content`, `deleted`, `created_at`) VALUES
(3, 'Business Set-Up in UAE: Your Complete Guide', 'business-setup-uae-guide', '1752124875_686f4dcbc2e2d7.03344263.jpg', 'Business Set-Up in UAE: Your Complete Guide', '', '', '', '', '<p data-start=\"258\" data-end=\"684\">Setting up a business in the UAE has become increasingly popular due to its investor-friendly policies, world-class infrastructure, and strategic location. Entrepreneurs from around the world are drawn to the UAE&rsquo;s vibrant economy and diverse opportunities. Whether you\'re looking at the bustling city of Dubai or the industrial hubs of Ajman and Sharjah, the UAE offers multiple options to start your business.</p>\r\n<p data-start=\"686\" data-end=\"1097\">The UAE provides three main types of business jurisdictions: Mainland, Free Zone, and Offshore. Each has its own regulations, benefits, and limitations. For example, Mainland companies allow you to trade within the UAE market directly, while Free Zone entities offer 100% foreign ownership and simplified import-export regulations. Offshore companies are ideal for international operations and asset protection.</p>\r\n<p data-start=\"1099\" data-end=\"1381\">Business setup procedures can vary depending on the jurisdiction, but generally involve choosing a business activity, registering a trade name, obtaining licenses, and securing a physical or virtual office space. Government fees and approval timelines also differ between locations.</p>\r\n<p data-start=\"1383\" data-end=\"1670\">The UAE is also known for its ease of doing business. Initiatives like the Instant License in Dubai can enable entrepreneurs to start operations in just one day. Moreover, industries such as real estate, tourism, tech, and e-commerce are flourishing, offering ample growth opportunities.</p>\r\n<p data-start=\"1672\" data-end=\"1953\">Professional assistance is highly recommended to navigate the legal landscape, including compliance with UAE corporate laws, tax regulations, and Emiratisation rules. Working with a consultancy like Expert Tax Consultants ensures that your business is fully compliant from day one.</p>\r\n<p data-start=\"1955\" data-end=\"2110\">With the right support, setting up your business in the UAE can unlock incredible potential, positioning you in a tax-efficient, globally connected market.</p>', 0, '2025-04-26 12:53:18'),
(4, 'Navigating Mainland, Freezone & Offshore Company Formation in UAE', 'mainland-freezone-offshore-uae', '1752125081_686f4e994fe516.23269803.jpg', 'Navigating Mainland, Freezone & Offshore Company Formation in UAE', '', '', '', '', '<p data-start=\"2255\" data-end=\"2539\">Understanding the key differences between Mainland, Free Zone, and Offshore business setups in the UAE is essential for selecting the right structure for your company. Each offers unique advantages depending on your business goals, operational needs, and target market.</p>\r\n<p data-start=\"2541\" data-end=\"2930\"><strong data-start=\"2541\" data-end=\"2563\">Mainland companies</strong> are licensed by the Department of Economic Development (DED) in each emirate. These companies can operate freely within the UAE and internationally. They are ideal for businesses that wish to trade directly within the local UAE market or require office space in prime locations. However, some business activities may require a local service agent or Emirati partner.</p>\r\n<p data-start=\"2932\" data-end=\"3319\"><strong data-start=\"2932\" data-end=\"2955\">Free Zone companies</strong> are established within special economic areas that offer benefits like 100% foreign ownership, full repatriation of profits, and tax exemptions. Popular Free Zones include Jebel Ali Free Zone (JAFZA), Dubai Multi Commodities Centre (DMCC), and Ajman Free Zone. Free Zones are ideal for import/export businesses, consultancies, tech companies, and logistics firms.</p>\r\n<p data-start=\"3321\" data-end=\"3569\"><strong data-start=\"3321\" data-end=\"3343\">Offshore companies</strong> are designed primarily for international business, asset protection, and holding purposes. They are not permitted to conduct business within the UAE but benefit from confidentiality, zero taxation, and ease of global banking.</p>\r\n<p data-start=\"3571\" data-end=\"3757\">Each option has varying setup costs, documentation requirements, and timelines. For instance, Free Zone and Offshore companies often have lower startup costs compared to Mainland setups.</p>\r\n<p data-start=\"3759\" data-end=\"3959\">Expert Tax Consultants can guide you through the entire process, ensuring a smooth registration experience, regulatory compliance, and the selection of the right business model tailored to your needs.</p>', 0, '2025-04-26 12:54:39'),
(5, 'The Role of Accounting & Bookkeeping in UAE Business Success', 'accounting-bookkeeping-uae-business', '1752125193_686f4f096bfaa8.52290102.jpg', 'The Role of Accounting & Bookkeeping in UAE Business Success', '', '', '', '', '<p data-start=\"4104\" data-end=\"4434\">Accounting and bookkeeping are essential pillars of business success in the UAE, where regulatory frameworks demand strict financial transparency and compliance. Whether you run a small startup or a large enterprise, maintaining accurate financial records is not just a legal requirement&mdash;it\'s a strategic advantage.</p>\r\n<p data-start=\"4436\" data-end=\"4756\">The UAE mandates that all businesses maintain proper accounting books in accordance with International Financial Reporting Standards (IFRS). This includes keeping detailed records of income, expenses, assets, and liabilities for at least five years. Failure to comply can result in penalties or even business suspension.</p>\r\n<p data-start=\"4758\" data-end=\"5079\">Effective bookkeeping provides valuable insights into cash flow, profitability, and financial health. It allows business owners to make informed decisions on cost management, investment opportunities, and operational efficiency. Moreover, it plays a vital role in securing loans, attracting investors, and managing taxes.</p>\r\n<p data-start=\"5081\" data-end=\"5279\">With the introduction of VAT in the UAE, precise accounting has become even more crucial. Businesses must regularly file VAT returns and ensure accurate documentation of transactions to avoid fines.</p>\r\n<p data-start=\"5281\" data-end=\"5517\">Professional accounting services, such as those offered by Expert Tax Consultants, help streamline this process. They handle day-to-day bookkeeping, prepare financial reports, and offer advisory services to enhance business performance.</p>\r\n<p data-start=\"5519\" data-end=\"5692\">By outsourcing accounting and bookkeeping, businesses gain access to expert financial management without the overhead of an in-house team&mdash;freeing up time to focus on growth.</p>', 0, '2025-04-26 12:55:57'),
(6, 'Why Auditing & Reviewing Are Essential for Business Growth in UAE', 'auditing-reviewing-uae-business', '1752125319_686f4f873d14e5.47423010.jpg', 'Why Auditing & Reviewing Are Essential for Business Growth in UAE', '', '', '', '', '<p data-start=\"198\" data-end=\"453\">Auditing and reviewing are critical processes for businesses in the UAE aiming for long-term success and regulatory compliance. These financial examinations help ensure transparency, accuracy, and accountability in your business operations.</p>\r\n<p data-start=\"455\" data-end=\"746\">The UAE requires certain companies&mdash;especially those in Free Zones, listed companies, and large private firms&mdash;to conduct mandatory audits annually. Even when not legally required, many businesses voluntarily undergo audits to enhance their credibility with banks, investors, and stakeholders.</p>\r\n<p data-start=\"748\" data-end=\"1069\">Auditing involves a comprehensive review of financial statements to verify their fairness and accuracy. External auditors evaluate whether the company&rsquo;s books adhere to applicable accounting standards, such as IFRS. This process helps detect financial irregularities, fraud, or internal weaknesses in business operations.</p>\r\n<p data-start=\"1071\" data-end=\"1383\">Reviewing, while less extensive than auditing, still provides valuable assurance. It involves analyzing financial records and identifying areas of concern, giving management a clearer picture of business risks and opportunities. Reviews are often done quarterly or semi-annually to maintain financial discipline.</p>\r\n<p data-start=\"1385\" data-end=\"1608\">By identifying operational inefficiencies, hidden risks, or compliance gaps, audits and reviews can prevent future problems. They also offer strategic advice on improving internal controls and reducing unnecessary expenses.</p>\r\n<p data-start=\"1610\" data-end=\"1851\">Expert Tax Consultants provides independent auditing and reviewing services tailored to UAE businesses. With years of experience, we help companies strengthen their financial integrity, comply with regulations, and boost investor confidence.</p>\r\n<p data-start=\"1853\" data-end=\"1980\">Ultimately, regular auditing and reviewing aren&rsquo;t just about compliance&mdash;they&rsquo;re about building a robust, future-ready business.</p>', 0, '2025-04-26 12:59:25');

-- --------------------------------------------------------

--
-- Table structure for table `call_and_whatsapp_tracking`
--

CREATE TABLE `call_and_whatsapp_tracking` (
  `id` int(11) NOT NULL,
  `type` varchar(10) DEFAULT NULL,
  `page` longtext DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categorys`
--

CREATE TABLE `categorys` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categorys`
--

INSERT INTO `categorys` (`id`, `title`, `date_time`) VALUES
(7, ' ERP', '2024-11-19 00:45:28'),
(8, ' CRM', '2024-11-12 01:11:58'),
(9, ' Mobile App Development', '2024-11-12 01:12:07'),
(10, ' Website Development', '2024-11-12 01:13:57'),
(11, ' Digital Marketing', '2024-11-12 01:14:09'),
(12, ' SEO', '2024-11-12 01:14:16');

-- --------------------------------------------------------

--
-- Table structure for table `form_data`
--

CREATE TABLE `form_data` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `service` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `page_url` longtext DEFAULT NULL,
  `date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(255) NOT NULL,
  `gallery` varchar(255) NOT NULL,
  `created_at` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` int(11) NOT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `facebook`, `instagram`, `youtube`, `twitter`, `linkedin`, `created_at`) VALUES
(1, 'https://www.facebook.com/people/Expert-tax-consultant/61578009397881/', 'https://www.instagram.com/expert.tax.consultant', '', '', '', '2025-04-24 09:58:28');

-- --------------------------------------------------------

--
-- Table structure for table `user_data`
--

CREATE TABLE `user_data` (
  `id` int(11) NOT NULL,
  `url` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `referrer` varchar(255) NOT NULL,
  `device` text NOT NULL,
  `screen_width` int(11) NOT NULL,
  `screen_height` int(11) NOT NULL,
  `language` varchar(50) NOT NULL,
  `timestamp` datetime NOT NULL,
  `ip` varchar(45) NOT NULL,
  `country` varchar(100) DEFAULT 'Unknown',
  `region` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `website_settings`
--

CREATE TABLE `website_settings` (
  `id` int(11) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `phone2` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `logo_header` varchar(255) DEFAULT NULL,
  `logo_footer` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `website_settings`
--

INSERT INTO `website_settings` (`id`, `phone`, `phone2`, `email`, `email2`, `address`, `address2`, `logo_header`, `logo_footer`, `favicon`, `created_at`, `updated_at`) VALUES
(2, '+971 58 124 2195', '+91 9899563128', 'info@expertstaxconsultants.com', 'prachi.jain2805@gmail.com', 'Office No-C1, 1F-SF5070, C1 Building, Ajman, UAE', 'G-27/220, Sector-3 Rohini,Near Abhinandan Jewellers  North West New Delhi-110085', 'assets/logo/logo-1752057596-removebg-preview-1752152076.png', 'assets/logo/logo-1752057596-removebg-preview-1752152051.png', 'assets/logo/logo-1752057596.png', '2025-04-24 15:06:25', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `call_and_whatsapp_tracking`
--
ALTER TABLE `call_and_whatsapp_tracking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `form_data`
--
ALTER TABLE `form_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_data`
--
ALTER TABLE `user_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_settings`
--
ALTER TABLE `website_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `call_and_whatsapp_tracking`
--
ALTER TABLE `call_and_whatsapp_tracking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `form_data`
--
ALTER TABLE `form_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_data`
--
ALTER TABLE `user_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `website_settings`
--
ALTER TABLE `website_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
