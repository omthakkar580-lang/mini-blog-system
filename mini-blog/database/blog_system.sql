-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2025 at 04:44 PM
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
-- Database: `blog_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `content`, `slug`, `created_at`) VALUES
(2, 'Learning PHP Basics', 'PHP is a powerful scripting language for web development. In this post, we explore basics like variables, loops, and functions. It\'s essential for building dynamic websites.', 'learning-php-basics', '2025-12-31 13:23:32'),
(3, 'SEO-Friendly Slugs Explained', 'Slugs are URL-friendly versions of titles. They help with search engine optimization by making links readable and keyword-rich. For example, this post\'s slug is seo-friendly-slugs-explained.', 'seo-friendly-slugs-explained', '2025-12-31 13:23:32'),
(4, 'Building a Blog System', 'Creating a blog management system involves frontend and backend. We use HTML, CSS, PHP, and MySQL for a simple yet effective solution. Pagination and CRUD operations are key features.', 'building-a-blog-system', '2025-12-31 13:23:32'),
(5, 'Responsive Design Tips', 'Responsive design ensures your site looks great on all devices. Use media queries, flexible grids, and mobile-first approaches. This post covers best practices for UI/UX.', 'responsive-design-tips', '2025-12-31 13:23:32'),
(6, 'Understanding Databases', 'Databases store and manage data efficiently. MySQL is relational and supports queries, joins, and indexing. In our blog system, we use it for storing posts with titles, content, and slugs.', 'understanding-databases', '2025-12-31 13:23:32'),
(10, 'Importance of Time Management', 'Time management is one of the most important skills in today’s busy life. Proper use of time helps us complete our work efficiently and reduces stress. When we plan our day, we can balance work, study, and personal life easily. Time management also improves productivity and helps us achieve goals faster. Students who manage time well perform better in exams and assignments. Professionals can meet deadlines and maintain work quality. Simple habits like making a to-do list, setting priorities, and avoiding distractions can improve time management. Using time wisely not only brings success but also creates peace of mind and confidence in daily life.', 'importance-of-time-management', '2025-12-31 14:37:13'),
(11, 'Benefits of Learning Programming', 'earning programming opens many career opportunities in today’s digital world. Programming helps develop logical thinking and problem-solving skills. It allows us to create websites, mobile apps, and software solutions. Even basic programming knowledge is useful in many non-technical fields. Students who learn programming gain confidence and creativity. Programming also teaches patience, accuracy, and discipline. With the growth of technology, programmers are in high demand across industries. Learning languages like Python, JavaScript, or PHP can help build a strong career. Overall, programming is a valuable skill that prepares individuals for future challenges.', 'benefits-of-learning-programming', '2025-12-31 14:38:05'),
(12, 'Healthy Lifestyle for a Better Life', 'A healthy lifestyle is essential for a happy and active life. Eating nutritious food, exercising regularly, and getting enough sleep keeps our body and mind fit. Drinking plenty of water and avoiding junk food improves digestion and energy levels. Physical activities like walking, yoga, or sports reduce stress and boost immunity. Mental health is also important, so spending time with family and practicing relaxation helps maintain balance. A healthy lifestyle prevents diseases and improves overall quality of life. Small daily habits, when followed consistently, can lead to long-term health benefits and a positive mindset.', 'healthy-lifestyle-for-a-better-life', '2025-12-31 14:38:31');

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
