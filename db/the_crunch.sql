-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 29, 2026 at 03:24 PM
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
-- Database: `the_crunch`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(15) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(500) NOT NULL,
  `role_id` int(15) NOT NULL,
  `branch_id` int(15) NOT NULL,
  `age` int(15) DEFAULT NULL,
  `mobnum` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `firstname`, `lastname`, `email`, `password`, `role_id`, `branch_id`, `age`, `mobnum`, `created_at`) VALUES
(3, 'Admin', 'Account', 'adminaccount123@gmail.com', '$2y$10$m149DGoUOfZKEoLpiExjleS0fGRbwkJcaJxX6sRlTPn.yjEKHVjQq', 3, 1, 22, '09233728932', '2026-03-04 11:43:08'),
(4, 'Kitchen', 'Staff', 'kitchenstaff@gmail.com', '$2y$10$620EnlBvW1C6aWamYAyEXeAa4PVN/ZSkwfgUXp6g1bXWs29E1HpRO', 4, 1, 26, '099712324562', '2026-03-04 11:45:10'),
(7, 'Manager', 'Staff', 'managerstaff@gmail.com', '$2y$10$QML4rAd2k0o6Rnynk20azuDo64AZfmmaTY0uGTeeQ9SClxTMXSF9C', 2, 1, 23, '099712344257', '2026-03-04 11:47:15'),
(8, 'Cashier', 'Staff', 'cashierstaff@gmail.com', '$2y$10$B1PL/4STnfmFMQ2foTjSiO33n2x1YCydJtMU1wiKEy0rZUHXK0ZEi', 1, 1, 25, '09971235462', '2026-03-04 11:47:57'),
(10, 'Gaisano', 'Manager', 'gaisanomanager@gmail.com', '$2y$10$Ui4pzVBwC3/YYoiJSY3zx.KLiZTKVf5vvdBLWpcBuExPWjCrX6aCi', 2, 2, 24, '9983263222', '2026-03-24 17:37:45'),
(11, 'Gaisano', 'Cashier', 'gaisanocashier@gmail.com', '$2y$10$af7RW85Isl80dJPGRsE6FehfdYVfA2RdxvtgzXS9ErWFN8ytNsG02', 1, 2, 23, '9123901926', '2026-03-24 18:02:55'),
(13, 'Ako Si', 'Yul', 'gaisanokitchen@gmail.com', '$2y$10$tX66tp13qFZyc5T3CuZzLuUAWe8vjUOee/Zo0aI1VwnQP5PUAIgym', 4, 2, 34, '9983263324', '2026-03-26 16:47:29'),
(14, 'clyde', 'ok', 'joreeese@gmail.com', '$2y$10$o/0LPMF.XCFtDbMuSCHbB.k26uGekebi8Nbs7RimmAU57t.szt1vO', 1, 2, 18, '9983263222', '2026-03-29 17:02:27');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(15) NOT NULL,
  `branch_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_name`) VALUES
(1, 'Quezon Ave.'),
(2, 'Gaisano');

-- --------------------------------------------------------

--
-- Table structure for table `convenience_category`
--

CREATE TABLE `convenience_category` (
  `id` int(15) NOT NULL,
  `con_cat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `convenience_category`
--

INSERT INTO `convenience_category` (`id`, `con_cat`) VALUES
(1, 'Dine-In'),
(2, 'Take-Out');

-- --------------------------------------------------------

--
-- Table structure for table `discount_categories`
--

CREATE TABLE `discount_categories` (
  `id` int(15) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discount_categories`
--

INSERT INTO `discount_categories` (`id`, `name`) VALUES
(3, 'PWD'),
(1, 'Regular Customer'),
(2, 'Senior Citizen');

-- --------------------------------------------------------

--
-- Table structure for table `discount_information`
--

CREATE TABLE `discount_information` (
  `id` int(15) NOT NULL,
  `order_id` int(15) NOT NULL,
  `customer_type` int(15) NOT NULL,
  `discount_id_number` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `discount_amount` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discount_information`
--

INSERT INTO `discount_information` (`id`, `order_id`, `customer_type`, `discount_id_number`, `created_at`, `discount_amount`, `total_amount`) VALUES
(93, 106, 2, '69-69-69', '2026-03-27 01:25:43', 30.43, 121.71),
(94, 107, 2, '', '2026-03-27 01:12:26', 7.00, 35.00),
(95, 108, 2, '', '2026-03-27 01:22:05', 34.08, 170.40),
(96, 109, 2, '', '2026-03-27 01:25:33', 34.08, 170.40),
(97, 110, 2, '', '2026-03-27 01:26:07', 0.00, 170.40),
(98, 111, 2, '', '2026-03-27 01:29:15', 0.00, 573.60),
(99, 112, 2, '', '2026-03-27 17:04:54', 0.00, 2019.20),
(100, 113, 2, '69-69-69', '2026-03-28 05:10:48', 0.00, 35.00),
(101, 114, 2, '', '2026-03-28 05:11:25', 0.00, 171.20),
(102, 115, 2, '', '2026-03-28 05:15:02', 403.84, 2019.20),
(103, 116, 2, '', '2026-03-29 09:24:48', 0.00, 170.40),
(104, 117, 2, '69-69-69', '2026-03-29 13:09:55', 360.57, 1442.29);

-- --------------------------------------------------------

--
-- Table structure for table `menu_availability`
--

CREATE TABLE `menu_availability` (
  `id` int(15) NOT NULL,
  `avab_name` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_availability`
--

INSERT INTO `menu_availability` (`id`, `avab_name`, `updated_at`) VALUES
(1, 'Available', '2026-03-19 08:10:34'),
(2, 'Not Available', '2026-03-19 08:10:34'),
(3, 'Out of Stock', '2026-03-19 08:10:56');

-- --------------------------------------------------------

--
-- Table structure for table `menu_categories`
--

CREATE TABLE `menu_categories` (
  `id` int(11) NOT NULL,
  `cat_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_categories`
--

INSERT INTO `menu_categories` (`id`, `cat_name`) VALUES
(8, 'bottled drinks'),
(1, 'bundle meals'),
(3, 'burger meals'),
(12, 'float drinks'),
(6, 'fruit sodas'),
(11, 'hot drinks'),
(10, 'iced drinks'),
(5, 'korean faves'),
(7, 'pitchers'),
(2, 'rice meals'),
(4, 'sides'),
(9, 'soft served ice cream');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(15) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `availability` int(15) NOT NULL,
  `picture` varchar(255) DEFAULT NULL,
  `category_id` int(15) DEFAULT NULL,
  `sauces` varchar(255) DEFAULT NULL,
  `dips` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `item_name`, `price`, `availability`, `picture`, `category_id`, `sauces`, `dips`, `description`, `created_at`, `updated_at`) VALUES
(3, 'Coke in Can', 67.00, 1, 'uploads/menu/menu_69a7cc85bdc5c.jpeg', 10, '', '', '', '2026-03-04 14:09:09', '2026-03-19 16:13:31'),
(7, 'Chicken Shots', 120.00, 1, 'uploads/menu/menu_69bce5ebb7739.jpg', 2, '', '', '2 pcs Boneless fried chicken with rice w/o Beverage', '2026-03-20 14:15:07', '2026-03-26 17:59:49'),
(9, 'Bundle A', 1233.60, 1, 'uploads/menu/menu_69c213b85c537.jpg', 1, '', '', 'Good for 3-4 pax | 4 pcs chicken, chicken skin, twister fries, 3 sauces, vinegar auce, 3 kimchi, 3 drinks', '2026-03-24 12:31:52', '2026-03-26 18:06:52'),
(10, 'Bundle B', 2019.20, 1, 'uploads/menu/menu_69c213d2a3fc1.jpg', 1, '', '', 'Good for 6- 7 pax  | 12pcs chicken, chicken skin, chicken shots, twister fries, 3 sauces, vinegar, 3 kimchi, 4 rice, 4 drinks', '2026-03-24 12:32:18', '2026-03-26 18:07:21'),
(11, 'Classic Chicken Skin Platter', 236.80, 1, 'uploads/menu/menu_69c21546898df.webp', 1, '', '', 'Crunchy and flavorful chicken skin food for barkada sharing with a side of special vinegar', '2026-03-24 12:38:30', '2026-03-24 12:38:30'),
(12, 'Chicken Shots Bucket', 171.20, 1, 'uploads/menu/menu_69c2157002fb5.webp', 1, '', '', 'A bucket of bite-sized boneless chicken. Perfect for sharing. Served with 1 signature sauce', '2026-03-24 12:39:12', '2026-03-24 12:39:12'),
(13, 'Classic Chicken Skin Bucket', 151.20, 1, 'uploads/menu/menu_69c2159c09698.webp', 1, '', '', 'Classic chicken skin bucket with 1 vinegar dip. A bucket of classic crispy chicken skin. Served with 1 vinegar dip', '2026-03-24 12:39:56', '2026-03-24 12:39:56'),
(14, 'Flavored Chicken Skin Bucket', 151.20, 1, 'uploads/menu/menu_69c215e14f2d8.webp', 1, '', '', 'A bucket of crispy chicken skin coated in your choice of flavor', '2026-03-24 12:41:05', '2026-03-24 12:41:05'),
(15, 'Chicken Bundle', 573.60, 1, 'uploads/menu/menu_69c21632afe89.webp', 1, '', '', '12 pcs good for 4-6 pax', '2026-03-24 12:42:26', '2026-03-26 18:03:16'),
(16, 'Blueberry Float', 95.20, 1, 'uploads/menu/menu_69c2183f95316.jpg', 12, '', '', 'Blueberry soda with softserve on top', '2026-03-24 12:51:11', '2026-03-24 12:51:11'),
(17, 'Strawberry Float', 95.20, 1, 'uploads/menu/menu_69c2185c4ad00.jpg', 12, '', '', 'Strawberry flavored soda with softserve in top', '2026-03-24 12:51:40', '2026-03-24 12:51:40'),
(18, 'Kiwi Float', 95.20, 1, 'uploads/menu/menu_69c2187298847.jpg', 12, '', '', 'Kiwi flavored soda with softserve on top', '2026-03-24 12:52:02', '2026-03-24 12:52:02'),
(19, 'Mango Soda Float', 95.20, 1, 'uploads/menu/menu_69c2188777b6f.jpg', 12, '', '', 'Mango flavored soda with softserve on top', '2026-03-24 12:52:23', '2026-03-24 12:52:23'),
(20, 'Lychee Float', 95.20, 1, 'uploads/menu/menu_69c218a12fd95.jpg', 12, '', '', 'Lychee flavored soda with softserve on top', '2026-03-24 12:52:49', '2026-03-24 12:52:49'),
(21, 'Green Apple Float', 95.20, 1, 'uploads/menu/menu_69c218b3d08f0.jpg', 12, '', '', 'Green apple flavored soda with softserve on top', '2026-03-24 12:53:07', '2026-03-24 12:53:07'),
(22, 'Iced Coffee Float', 72.80, 1, 'uploads/menu/menu_69c218c958c70.jpg', 12, '', '', 'Iced coffee with softserve on top', '2026-03-24 12:53:29', '2026-03-24 12:53:29'),
(23, 'Mocha Float', 119.20, 1, 'uploads/menu/menu_69c218dda3d96.jpg', 12, '', '', 'Mocha coffee with softserve on top', '2026-03-24 12:53:49', '2026-03-24 12:53:49'),
(24, 'Iced Choco Float', 72.80, 1, 'uploads/menu/menu_69c218f4bd11c.jpg', 12, '', '', 'Iced Choco with softserve on top', '2026-03-24 12:54:12', '2026-03-24 12:54:12'),
(25, 'Mountain Dew', 30.00, 1, 'uploads/menu/menu_69c418f7ae8cc.webp', 8, '', '', '', '2026-03-24 14:41:01', '2026-03-26 01:18:47'),
(26, 'The Crunch Mini Burgers', 95.20, 1, 'uploads/menu/menu_69c4122b3d392.webp', 3, '', '', 'Crunchy mini burger goodness with a dunk cheese sauce', '2026-03-26 00:49:47', '2026-03-26 00:49:47'),
(27, 'Breakfast Burger', 132.80, 1, 'uploads/menu/menu_69c412476aaa3.webp', 3, '', '', 'Crispy chicken burger with cheese and egg goodness', '2026-03-26 00:50:15', '2026-03-26 00:50:15'),
(28, 'The Crunch Aloha Burger', 170.40, 1, 'uploads/menu/menu_69c4126554d21.webp', 3, '', '', 'Crispy boneless chicken with cheese, lettuce and pineapple ring.', '2026-03-26 00:50:45', '2026-03-26 00:50:45'),
(29, 'The Crunch Burger with Cheese', 113.60, 1, 'uploads/menu/menu_69c4127a60196.webp', 3, '', '', 'Crispy boneless chicken fillet with cheese in a bun & drizzled with creamy honey mustard sauce', '2026-03-26 00:51:06', '2026-03-26 00:51:06'),
(30, 'The Crunch Burger', 103.20, 1, 'uploads/menu/menu_69c41295a4727.webp', 3, '', '', 'Crispy boneless chicken fillet in a bun & drizzled with creamy honey mustard sauce', '2026-03-26 00:51:33', '2026-03-26 00:51:33'),
(31, 'The Crunch Burger Combo', 208.00, 1, 'uploads/menu/menu_69c412bdbafa3.jpg', 3, '', '', 'Burger with Cheese, Fries and Drinks', '2026-03-26 00:52:13', '2026-03-26 00:52:13'),
(32, 'Tteokbokki', 138.40, 1, 'uploads/menu/menu_69c41323713ac.webp', 5, '', '', 'Coated with k-style sauce & flavor. Korean rice cakes smothered in your choice of k-style sauce or flavor. Chewy, spicy & savory', '2026-03-26 00:53:55', '2026-03-26 00:53:55'),
(33, 'Fish Cake', 138.40, 1, 'uploads/menu/menu_69c4133d49f21.webp', 5, '', '', 'Coated with k-style sauce & flavor. K-style fish cake pieces tossed in your choice of k-style sauce or flavor', '2026-03-26 00:54:21', '2026-03-26 00:54:21'),
(34, 'Iced Mocha Latte', 95.20, 1, 'uploads/menu/menu_69c414a5dc022.webp', 11, '', '', 'Smooth blend of Expresso, milk, and rich chocolate syrup served over ice.', '2026-03-26 00:54:40', '2026-03-26 01:00:21'),
(35, 'Dark Chocolate Latte', 95.20, 1, 'uploads/menu/menu_69c414d7d7f0b.webp', 11, '', '', 'Bold Expresso blended with rich dark chocolate and creamy milk.', '2026-03-26 01:01:11', '2026-03-26 01:01:11'),
(36, 'Butter Caramel Latte', 95.20, 1, 'uploads/menu/menu_69c414ef7b224.webp', 11, '', '', 'Smooth espresso combine with creamy milk and rich buttery caramel.', '2026-03-26 01:01:35', '2026-03-26 01:01:35'),
(37, 'Mocha Hazelnut Latte', 95.20, 1, 'uploads/menu/menu_69c4150b99857.webp', 11, '', '', 'Rich espresso blended with smooth chocolate, creamy milk, and hint of hazelnut.', '2026-03-26 01:02:03', '2026-03-26 01:02:03'),
(38, 'Iced Matcha Latte', 133.60, 1, 'uploads/menu/menu_69c41522d13a8.webp', 11, '', '', 'Matcha blended with cold milk and served over ice.', '2026-03-26 01:02:26', '2026-03-26 01:02:26'),
(39, 'Vanilla Butterscotch Latte', 95.20, 1, 'uploads/menu/menu_69c41533dc90c.webp', 11, '', '', 'Rich espresso blended with creamy milk, smooth vanilla, and sweet butterscotch', '2026-03-26 01:02:43', '2026-03-26 01:02:43'),
(40, 'Hot Brewed Coffee', 56.00, 1, 'uploads/menu/menu_69c415466fa80.webp', 11, '', '', 'Special requests are subject to the restaurant\'s approval. Tell us here!', '2026-03-26 01:03:02', '2026-03-26 01:03:02'),
(41, 'Hot Choco', 56.00, 1, 'uploads/menu/menu_69c4155789616.webp', 11, '', '', 'Warm, creamy hot choco drink', '2026-03-26 01:03:19', '2026-03-26 01:03:19'),
(42, 'Iced Coffee Latte', 56.00, 1, 'uploads/menu/menu_69c4156b5309f.webp', 11, '', '', 'Iced coffee with cream', '2026-03-26 01:03:39', '2026-03-26 01:03:39'),
(43, 'Iced Choco', 56.00, 1, 'uploads/menu/menu_69c415798c0fb.webp', 11, '', '', 'Dark chocolate iced drink', '2026-03-26 01:03:53', '2026-03-26 01:03:53'),
(44, '1 PC Chicken Steak & Beverage', 124.00, 1, 'uploads/menu/menu_69c416106bdae.webp', 2, '', '', 'Chicken patty steak in mushroom gravy with drinks', '2026-03-26 01:06:24', '2026-03-26 01:06:24'),
(45, '2 PC Chicken Steak & Beverage', 168.00, 1, 'uploads/menu/menu_69c4161e92350.webp', 2, '', '', '2 PC Chicken patty in mushroom gravy', '2026-03-26 01:06:38', '2026-03-26 01:06:38'),
(46, 'Chicken Rice & Beverage -', 141.60, 1, 'uploads/menu/menu_69c4162dbd12b.webp', 2, '', '', 'Boneless fried chicken with rice', '2026-03-26 01:06:53', '2026-03-26 01:06:53'),
(47, 'Chicken Shots Rice & Beverage', 215.20, 1, 'uploads/menu/menu_69c4163fe1e2f.webp', 2, '', '', 'Bite-sized boneless chicken with rice', '2026-03-26 01:07:11', '2026-03-26 01:07:11'),
(48, 'Chicken Skin with Rice & Beverage', 200.80, 1, 'uploads/menu/menu_69c4164f4adb0.webp', 2, '', '', 'Crispy chicken skin with rice', '2026-03-26 01:07:27', '2026-03-26 01:07:27'),
(49, 'Mango', 72.00, 1, 'uploads/menu/menu_69c416cf05249.webp', 6, '', '', 'Mango-flavored sparkling fruit drink', '2026-03-26 01:09:35', '2026-03-26 01:09:35'),
(50, 'Kiwi', 72.00, 1, 'uploads/menu/menu_69c416dd75f4e.webp', 6, '', '', 'Kiwi-flavored sparkling fruit drink', '2026-03-26 01:09:49', '2026-03-26 01:09:49'),
(51, 'Lychee', 72.00, 1, 'uploads/menu/menu_69c416eb2986a.webp', 6, '', '', 'Lychee-flavored sparkling fruit drink', '2026-03-26 01:10:03', '2026-03-26 01:10:03'),
(52, 'Green Apple', 72.00, 1, 'uploads/menu/menu_69c416f92e1b2.webp', 6, '', '', 'Green apple-flavored sparkling fruit drink', '2026-03-26 01:10:17', '2026-03-26 01:10:17'),
(53, 'Blueberry', 72.00, 1, 'uploads/menu/menu_69c41706818da.webp', 6, '', '', 'Blueberry-flavored sparkling fruit drink', '2026-03-26 01:10:30', '2026-03-26 01:10:30'),
(54, 'Strawberry', 72.00, 1, 'uploads/menu/menu_69c4171c00787.webp', 6, '', '', 'Strawberry-flavored sparkling fruit drink', '2026-03-26 01:10:52', '2026-03-26 01:10:52'),
(55, 'Chicken Shots Bucket', 275.40, 1, 'uploads/menu/menu_69c41804b252d.webp', 4, '', '', 'A bucket of bite-sized boneless chicken, perfect for sharing! Served with 1 Signature Sauce.', '2026-03-26 01:14:44', '2026-03-26 01:14:44'),
(56, 'Classic Chicken Skin Bucket', 243.95, 1, 'uploads/menu/menu_69c4181205e6e.webp', 4, '', '', 'Classic Chicken Skin Bucket paired with our Special Vinegar Sauce!', '2026-03-26 01:14:58', '2026-03-26 01:14:58'),
(57, 'Twister Fries', 224.40, 1, 'uploads/menu/menu_69c418203a451.webp', 4, '', '', 'Get twisted with our crispy, golden twister fries, the perfect crunchy side!', '2026-03-26 01:15:12', '2026-03-26 01:15:12'),
(58, 'The Crunch Burger with Cheese', 182.75, 1, 'uploads/menu/menu_69c4185fe0dff.webp', 4, '', '', 'Crispy boneless chicken fillet in a bun, drizzled with creamy honey mustard sauce.', '2026-03-26 01:16:15', '2026-03-26 01:16:15'),
(59, 'Pepsi', 35.00, 1, 'uploads/menu/menu_69c41927eae43.jpg', 8, '', '', '', '2026-03-26 01:19:35', '2026-03-26 01:19:35'),
(60, 'Coca Cola', 25.00, 1, 'uploads/menu/menu_69c4194849944.webp', 8, '', '', '', '2026-03-26 01:20:08', '2026-03-26 17:56:30'),
(61, 'Water Amlan', 25.00, 1, 'uploads/menu/menu_69c419635a9a7.jpg', 10, '', '', '', '2026-03-26 01:20:35', '2026-03-26 01:20:35'),
(62, 'Vanilla In A Cone', 29.00, 1, 'uploads/menu/menu_69c4f8011e2cf.webp', 9, '', '', '', '2026-03-26 17:08:13', '2026-03-26 17:10:25'),
(63, 'Additional  Toppings', 10.00, 1, 'uploads/menu/menu_69c4f82e0edca.webp', 9, 'Choco Syrup, Ice Cream', '', '', '2026-03-26 17:08:57', '2026-03-26 17:11:39'),
(65, 'Vanilla Sundae W/ Choco Syrup', 55.00, 1, 'uploads/menu/menu_69c4f88291eb1.webp', 9, '', '', '', '2026-03-26 17:12:34', '2026-03-26 17:12:34'),
(66, 'Cucumber Lemonade', 195.00, 1, 'uploads/menu/menu_69c4f9095c383.jpg', 7, '', '', '', '2026-03-26 17:14:49', '2026-03-26 17:14:49'),
(67, 'Blue Lemonade', 195.00, 1, 'uploads/menu/menu_69c4f91d05783.jpg', 7, '', '', '', '2026-03-26 17:15:09', '2026-03-26 17:15:09'),
(68, 'Minute Maid', 49.00, 1, 'uploads/menu/menu_69c4f9a2dc8ac.jpg', 8, '', '', '', '2026-03-26 17:17:22', '2026-03-26 17:17:22'),
(69, '1.5 Liter Coca Cola', 109.00, 1, 'uploads/menu/menu_69c4f9b41d739.webp', 8, '', '', '', '2026-03-26 17:17:40', '2026-03-26 17:57:14'),
(70, '1.5 Liter Royal', 109.00, 1, 'uploads/menu/menu_69c4f9c41c1cd.webp', 8, '', '', '', '2026-03-26 17:17:56', '2026-03-26 17:57:29'),
(71, '1.5 LITER SPRITE', 109.00, 1, 'uploads/menu/menu_69c4f9d6a6acc.jpg', 8, '', '', '', '2026-03-26 17:18:14', '2026-03-26 17:18:14');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(15) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` int(15) NOT NULL,
  `status` int(15) DEFAULT NULL,
  `beeper_number` varchar(255) DEFAULT NULL,
  `cashier_id` int(15) DEFAULT NULL,
  `cashier_name` varchar(255) DEFAULT NULL,
  `kitchen_name` varchar(255) NOT NULL,
  `concerns` text DEFAULT NULL,
  `convenience` int(15) NOT NULL,
  `reference_number` varchar(255) DEFAULT NULL,
  `cashier_processed_at` datetime DEFAULT NULL,
  `kitchen_completed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `customer_type` int(15) NOT NULL,
  `discount_id_number` varchar(255) DEFAULT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `branch_id` int(15) DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `total_amount`, `payment_method`, `status`, `beeper_number`, `cashier_id`, `cashier_name`, `kitchen_name`, `concerns`, `convenience`, `reference_number`, `cashier_processed_at`, `kitchen_completed_at`, `created_at`, `customer_type`, `discount_id_number`, `discount_amount`, `branch_id`, `amount_paid`) VALUES
(105, 170.40, 2, 4, '15', 11, 'Gaisano Cashier', 'Ako Si Yul', '', 1, '2342342', '2026-03-27 08:52:52', '2026-03-27 09:56:20', '2026-03-27 08:51:14', 3, NULL, 30.43, 2, 121.71),
(106, 170.40, 1, 4, '15', 11, 'Gaisano Cashier', 'Ako Si Yul', '', 1, NULL, '2026-03-27 09:25:43', '2026-03-27 09:56:21', '2026-03-27 09:00:11', 2, '69-69-69', 30.43, 2, 121.71),
(107, 35.00, 1, 6, NULL, NULL, NULL, '', NULL, 1, NULL, NULL, NULL, '2026-03-27 09:12:26', 2, NULL, 0.00, 2, 0.00),
(108, 170.40, 2, 6, NULL, NULL, NULL, '', NULL, 1, NULL, NULL, NULL, '2026-03-27 09:22:05', 3, NULL, 0.00, 2, 0.00),
(109, 170.40, 2, 6, NULL, NULL, NULL, '', NULL, 1, NULL, NULL, NULL, '2026-03-27 09:25:33', 2, NULL, 0.00, 2, 0.00),
(110, 170.40, 1, 6, NULL, NULL, NULL, '', NULL, 1, NULL, NULL, NULL, '2026-03-27 09:26:07', 1, NULL, 0.00, 2, 0.00),
(111, 573.60, 2, 4, '30', 11, 'Gaisano Cashier', 'Ako Si Yul', '', 1, '03-30', '2026-03-27 09:30:17', '2026-03-27 09:56:23', '2026-03-27 09:29:15', 1, NULL, 0.00, 2, 573.60),
(112, 2019.20, 1, 4, '3', 11, 'Gaisano Cashier', 'Ako Si Yul', '', 1, NULL, '2026-03-28 01:09:39', '2026-03-29 17:05:47', '2026-03-28 01:04:54', 1, NULL, 0.00, 2, 2019.20),
(113, 35.00, 2, 4, '21', 11, 'Gaisano Cashier', 'Ako Si Yul', '', 1, '32', '2026-03-28 13:10:48', '2026-03-29 17:05:50', '2026-03-28 13:09:30', 2, '69-69-69', 0.00, 2, 35.00),
(114, 171.20, 1, 4, '21', 11, 'Gaisano Cashier', 'Ako Si Yul', '', 1, NULL, '2026-03-28 13:11:45', '2026-03-29 17:05:51', '2026-03-28 13:11:25', 1, NULL, 0.00, 2, 171.20),
(115, 2019.20, 1, 4, '2', 14, 'clyde ok', 'Ako Si Yul', '', 1, NULL, '2026-03-29 17:05:22', '2026-03-29 17:05:58', '2026-03-28 13:15:02', 1, NULL, 0.00, 2, 2019.20),
(116, 170.40, 1, 3, '2', 11, 'Gaisano Cashier', '', '', 1, NULL, '2026-03-29 17:25:14', NULL, '2026-03-29 17:24:48', 1, NULL, 0.00, 2, 170.40),
(117, 2019.20, 2, 4, '15', 8, 'Cashier Staff', 'Kitchen Staff', '', 1, 'O10', '2026-03-29 21:09:55', '2026-03-29 21:14:33', '2026-03-29 21:08:42', 2, '69-69-69', 360.57, 1, 1500.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(15) NOT NULL,
  `order_id` int(15) NOT NULL,
  `menu_item_id` int(15) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int(15) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `sc_pwd_eligible` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `item_name`, `quantity`, `price`, `subtotal`, `sc_pwd_eligible`) VALUES
(53, 105, 28, 'The Crunch Aloha Burger', 1, 170.40, 170.40, 1),
(54, 106, 28, 'The Crunch Aloha Burger', 1, 170.40, 170.40, 1),
(55, 107, 59, 'Pepsi', 1, 35.00, 35.00, 0),
(56, 108, 28, 'The Crunch Aloha Burger', 1, 170.40, 170.40, 0),
(57, 109, 28, 'The Crunch Aloha Burger', 1, 170.40, 170.40, 0),
(58, 110, 28, 'The Crunch Aloha Burger', 1, 170.40, 170.40, 0),
(59, 111, 15, 'Chicken Bundle', 1, 573.60, 573.60, 0),
(60, 112, 10, 'Bundle B', 1, 2019.20, 2019.20, 0),
(61, 113, 59, 'Pepsi', 1, 35.00, 35.00, 0),
(62, 114, 12, 'Chicken Shots Bucket', 1, 171.20, 171.20, 0),
(63, 115, 10, 'Bundle B', 1, 2019.20, 2019.20, 0),
(64, 116, 28, 'The Crunch Aloha Burger', 1, 170.40, 170.40, 0),
(65, 117, 10, 'Bundle B', 1, 2019.20, 2019.20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_item_sauces`
--

CREATE TABLE `order_item_sauces` (
  `id` int(15) NOT NULL,
  `order_item_id` int(15) NOT NULL,
  `sauce_id` int(15) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_item_sauces`
--

INSERT INTO `order_item_sauces` (`id`, `order_item_id`, `sauce_id`, `created_at`) VALUES
(53, 53, 8, '2026-03-27 08:51:14'),
(54, 54, 8, '2026-03-27 09:04:36'),
(55, 59, 1, '2026-03-27 09:29:15'),
(56, 60, 8, '2026-03-28 01:04:54'),
(57, 62, 8, '2026-03-28 13:11:25'),
(58, 63, 1, '2026-03-28 13:15:02');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(15) NOT NULL,
  `order_id` int(15) NOT NULL,
  `payment_method` int(15) NOT NULL,
  `amount_due` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `change_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `reference_number` varchar(255) DEFAULT NULL,
  `payment_status` int(15) DEFAULT NULL,
  `cashier_id` int(15) DEFAULT NULL,
  `payment_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `amount_due`, `amount_paid`, `change_amount`, `reference_number`, `payment_status`, `cashier_id`, `payment_date`) VALUES
(79, 96, 1, 121.71, 130.00, 8.29, '67-67-67', 1, 11, '2026-03-27 05:54:05'),
(81, 97, 1, 121.71, 500.00, 378.29, NULL, 1, 11, '2026-03-27 06:40:22'),
(85, 98, 1, 121.71, 125.00, 3.29, NULL, 1, 11, '2026-03-27 06:43:16'),
(88, 99, 1, 121.71, 122.00, 0.29, NULL, 1, 11, '2026-03-27 06:46:23'),
(91, 100, 2, 121.71, 122.00, 0.29, '67-67-67', 1, 11, '2026-03-27 06:53:38'),
(94, 101, 1, 77.86, 100.00, 22.14, NULL, 1, 11, '2026-03-27 06:55:22'),
(97, 102, 2, 121.71, 122.00, 0.29, '67-67-67', 1, 11, '2026-03-27 07:01:44'),
(100, 103, 1, 121.71, 122.00, 0.29, NULL, 1, 11, '2026-03-27 07:04:08'),
(102, 104, 1, 17.86, 18.00, 0.14, NULL, 1, 11, '2026-03-27 07:12:28'),
(105, 105, 2, 121.71, 121.71, 0.00, '2342342', 1, 11, '2026-03-27 08:51:14'),
(107, 106, 1, 121.71, 121.71, 0.00, NULL, 1, 11, '2026-03-27 09:00:11'),
(109, 107, 1, 28.00, 0.00, 0.00, NULL, 1, NULL, '2026-03-27 09:12:26'),
(110, 108, 2, 136.00, 0.00, 0.00, NULL, 1, NULL, '2026-03-27 09:22:05'),
(111, 109, 2, 136.00, 0.00, 0.00, NULL, 1, NULL, '2026-03-27 09:25:33'),
(113, 110, 1, 170.00, 0.00, 0.00, NULL, 1, NULL, '2026-03-27 09:26:07'),
(114, 111, 2, 573.60, 573.60, 0.00, '03-30', 1, 11, '2026-03-27 09:29:15'),
(116, 112, 1, 2019.20, 2019.20, 0.00, NULL, 1, 11, '2026-03-28 01:04:54'),
(118, 113, 2, 35.00, 35.00, 0.00, '32', 1, 11, '2026-03-28 13:09:30'),
(120, 114, 1, 171.20, 171.20, 0.00, NULL, 1, 11, '2026-03-28 13:11:25'),
(122, 115, 1, 2019.20, 2019.20, 0.00, NULL, 1, 14, '2026-03-28 13:15:02'),
(124, 116, 1, 170.40, 170.40, 0.00, NULL, 1, 11, '2026-03-29 17:24:48'),
(126, 117, 2, 1442.29, 1500.00, 57.71, 'O10', 1, 8, '2026-03-29 21:08:42');

-- --------------------------------------------------------

--
-- Table structure for table `payment_method`
--

CREATE TABLE `payment_method` (
  `id` int(15) NOT NULL,
  `payment_method_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_method`
--

INSERT INTO `payment_method` (`id`, `payment_method_name`) VALUES
(1, 'Cash'),
(2, 'Gcash');

-- --------------------------------------------------------

--
-- Table structure for table `payment_status`
--

CREATE TABLE `payment_status` (
  `id` int(15) NOT NULL,
  `payment_status_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_status`
--

INSERT INTO `payment_status` (`id`, `payment_status_name`) VALUES
(1, 'Pending'),
(2, 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`) VALUES
(3, 'admin'),
(1, 'cashier'),
(4, 'kitchen'),
(2, 'manager');

-- --------------------------------------------------------

--
-- Table structure for table `sauces`
--

CREATE TABLE `sauces` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sauces`
--

INSERT INTO `sauces` (`id`, `name`) VALUES
(1, 'Classic'),
(8, 'Garlic Mayo'),
(5, 'Garlic Parmesan'),
(2, 'Honey Garlic'),
(6, 'K Style'),
(7, 'Spicy K Style'),
(3, 'Teriyaki'),
(4, 'Texas BBQ');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `id` int(15) NOT NULL,
  `status_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`id`, `status_name`) VALUES
(1, 'pending'),
(2, 'in cashier'),
(3, 'in kitchen'),
(4, 'completed'),
(5, 'paid'),
(6, 'canceled');

-- --------------------------------------------------------

--
-- Table structure for table `user_action`
--

CREATE TABLE `user_action` (
  `id` int(15) NOT NULL,
  `user_action` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_action`
--

INSERT INTO `user_action` (`id`, `user_action`) VALUES
(1, 'login'),
(2, 'logout');

-- --------------------------------------------------------

--
-- Table structure for table `user_logs`
--

CREATE TABLE `user_logs` (
  `id` int(15) NOT NULL,
  `user_id` int(15) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `action` int(15) NOT NULL,
  `branch_id` int(15) NOT NULL,
  `logged_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_logs`
--

INSERT INTO `user_logs` (`id`, `user_id`, `user_name`, `role`, `action`, `branch_id`, `logged_at`) VALUES
(59, 3, 'Admin Account', 'admin', 2, 0, '2026-03-22 16:16:39'),
(60, 3, 'Admin Account', 'admin', 1, 0, '2026-03-22 16:16:42'),
(61, 8, 'Cashier Staff', 'cashier', 1, 0, '2026-03-22 16:18:51'),
(62, 8, 'Cashier Staff', 'cashier', 2, 0, '2026-03-22 16:19:01'),
(63, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-22 16:19:34'),
(64, 7, 'Manager Staff', 'manager', 2, 0, '2026-03-22 16:19:47'),
(65, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-22 16:25:20'),
(66, 3, 'Admin Account', 'admin', 1, 0, '2026-03-22 16:25:28'),
(67, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-22 16:34:13'),
(68, 3, 'Admin Account', 'admin', 1, 0, '2026-03-22 16:38:55'),
(69, 8, 'Cashier Staff', 'cashier', 1, 0, '2026-03-23 10:33:29'),
(70, 8, 'Cashier Staff', 'cashier', 1, 0, '2026-03-23 10:35:52'),
(71, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 11:23:58'),
(72, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-23 11:27:15'),
(73, 7, 'Manager Staff', 'manager', 2, 0, '2026-03-23 11:34:17'),
(74, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-23 11:37:01'),
(75, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 11:37:47'),
(76, 4, 'Kitchen Staff', 'kitchen', 2, 0, '2026-03-23 11:38:29'),
(77, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 11:38:58'),
(78, 4, 'Kitchen Staff', 'kitchen', 2, 0, '2026-03-23 11:39:07'),
(79, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 11:41:14'),
(80, 4, 'Kitchen Staff', 'kitchen', 2, 0, '2026-03-23 11:41:18'),
(81, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-23 11:41:25'),
(82, 7, 'Manager Staff', 'manager', 2, 0, '2026-03-23 11:41:28'),
(83, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-23 11:41:33'),
(84, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 11:42:55'),
(85, 4, 'Kitchen Staff', 'kitchen', 2, 0, '2026-03-23 11:42:58'),
(86, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 11:43:02'),
(87, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 11:46:29'),
(88, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 11:47:05'),
(89, 8, 'Cashier Staff', 'cashier', 1, 0, '2026-03-23 11:47:32'),
(90, 3, 'Admin Account', 'admin', 1, 0, '2026-03-23 16:09:55'),
(91, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-23 17:13:38'),
(92, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 17:19:31'),
(93, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 17:20:10'),
(94, 8, 'Cashier Staff', 'cashier', 1, 0, '2026-03-23 17:20:49'),
(95, 4, 'Kitchen Staff', 'kitchen', 1, 0, '2026-03-23 17:21:44'),
(96, 8, 'Cashier Staff', 'cashier', 1, 0, '2026-03-23 21:12:21'),
(97, 3, 'Admin Account', 'admin', 1, 0, '2026-03-23 21:26:31'),
(98, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-23 21:36:07'),
(99, 3, 'Admin Account', 'admin', 1, 0, '2026-03-23 21:43:49'),
(100, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-23 21:44:00'),
(101, 8, 'Cashier Staff', 'cashier', 1, 0, '2026-03-23 21:44:23'),
(102, 8, 'Cashier Staff', 'cashier', 1, 0, '2026-03-23 21:48:58'),
(103, 3, 'Admin Account', 'admin', 1, 0, '2026-03-24 14:26:18'),
(104, 8, 'Cashier Staff', 'cashier', 1, 0, '2026-03-24 14:29:42'),
(105, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-24 14:32:01'),
(106, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-24 14:51:06'),
(107, 3, 'Admin Account', 'admin', 1, 0, '2026-03-24 16:49:43'),
(108, 3, 'Admin Account', 'admin', 1, 0, '2026-03-24 16:59:43'),
(109, 7, 'Manager Staff', 'manager', 1, 0, '2026-03-24 17:00:36'),
(110, 3, 'Admin Account', 'admin', 1, 0, '2026-03-24 17:33:04'),
(111, 10, 'Gaisano Manager', 'manager', 1, 0, '2026-03-24 17:42:39'),
(112, 3, 'Admin Account', 'admin', 1, 0, '2026-03-24 17:46:50'),
(113, 10, 'Gaisano Manager', 'manager', 1, 1, '2026-03-24 17:49:30'),
(114, 8, 'Cashier Staff', 'cashier', 1, 1, '2026-03-24 17:51:43'),
(115, 3, 'Admin Account', 'admin', 1, 1, '2026-03-24 17:52:12'),
(116, 10, 'Gaisano Manager', 'manager', 1, 0, '2026-03-24 17:53:13'),
(117, 10, 'Gaisano Manager', 'manager', 2, 0, '2026-03-24 17:55:50'),
(118, 10, 'Gaisano Manager', 'manager', 1, 0, '2026-03-24 17:55:55'),
(119, 10, 'Gaisano Manager', 'manager', 2, 2, '2026-03-24 17:58:44'),
(120, 3, 'Admin Account', 'admin', 1, 0, '2026-03-24 17:59:59'),
(121, 10, 'Gaisano Manager', 'manager', 1, 2, '2026-03-24 18:00:15'),
(122, 10, 'Gaisano Manager', 'manager', 2, 2, '2026-03-24 18:03:10'),
(123, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-24 18:03:22'),
(124, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-24 18:07:54'),
(125, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-24 18:07:58'),
(126, 3, 'Admin Account', 'admin', 1, 1, '2026-03-24 18:13:28'),
(127, 3, 'Admin Account', 'admin', 1, 0, '2026-03-24 18:15:14'),
(129, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-24 18:16:01'),
(131, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-24 18:17:02'),
(136, 4, 'Kitchen Staff', 'kitchen', 1, 1, '2026-03-24 18:22:02'),
(137, 7, 'Manager Staff', 'manager', 1, 1, '2026-03-24 18:22:47'),
(138, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-24 18:42:18'),
(139, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-24 18:47:57'),
(140, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-24 20:33:13'),
(141, 8, 'Cashier Staff', 'cashier', 1, 1, '2026-03-24 20:33:22'),
(142, 8, 'Cashier Staff', 'cashier', 1, 1, '2026-03-24 21:02:25'),
(143, 3, 'Admin Account', 'admin', 1, 1, '2026-03-24 21:10:39'),
(144, 8, 'Cashier Staff', 'cashier', 1, 1, '2026-03-24 21:16:35'),
(145, 8, 'Cashier Staff', 'cashier', 1, 1, '2026-03-25 12:46:54'),
(146, 4, 'Kitchen Staff', 'kitchen', 1, 1, '2026-03-25 12:48:01'),
(147, 8, 'Cashier Staff', 'cashier', 1, 1, '2026-03-25 12:49:19'),
(148, 4, 'Kitchen Staff', 'kitchen', 1, 1, '2026-03-25 12:50:18'),
(149, 8, 'Cashier Staff', 'cashier', 1, 1, '2026-03-25 18:56:58'),
(150, 8, 'Cashier Staff', 'cashier', 2, 1, '2026-03-25 19:11:50'),
(151, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-25 19:12:00'),
(156, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-25 19:58:38'),
(157, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-25 20:09:18'),
(160, 10, 'Gaisano Manager', 'manager', 1, 2, '2026-03-25 23:28:41'),
(161, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 15:15:16'),
(162, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 15:16:06'),
(163, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 15:22:51'),
(164, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 15:24:19'),
(165, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 15:24:24'),
(166, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 15:24:45'),
(167, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 15:25:22'),
(168, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 15:38:12'),
(169, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-26 15:39:05'),
(172, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 15:41:34'),
(177, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 16:09:58'),
(178, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-26 16:23:03'),
(181, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 16:35:53'),
(182, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-26 16:37:16'),
(185, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 16:38:45'),
(186, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-26 16:41:38'),
(187, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 16:41:50'),
(188, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 16:44:19'),
(189, 3, 'Admin Account', 'admin', 2, 1, '2026-03-26 16:46:34'),
(190, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 16:47:47'),
(191, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-26 16:48:30'),
(192, 13, 'Ako Si Yul', 'kitchen', 2, 2, '2026-03-26 16:49:29'),
(193, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 16:49:34'),
(194, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-26 16:52:58'),
(195, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-26 16:53:02'),
(196, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 17:56:20'),
(197, 3, 'Admin Account', 'admin', 2, 1, '2026-03-26 18:25:34'),
(198, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 18:25:40'),
(199, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-26 18:56:27'),
(200, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-26 18:56:33'),
(201, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 19:22:40'),
(202, 3, 'Admin Account', 'admin', 2, 1, '2026-03-26 19:24:03'),
(203, 3, 'Admin Account', 'admin', 1, 1, '2026-03-26 19:24:32'),
(204, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-26 19:25:08'),
(205, 13, 'Ako Si Yul', 'kitchen', 2, 2, '2026-03-26 22:24:12'),
(206, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 22:24:16'),
(207, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-26 22:26:12'),
(208, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-26 22:26:17'),
(209, 13, 'Ako Si Yul', 'kitchen', 2, 2, '2026-03-26 22:27:12'),
(210, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 22:27:16'),
(211, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-26 22:44:53'),
(212, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-26 22:44:57'),
(213, 13, 'Ako Si Yul', 'kitchen', 2, 2, '2026-03-26 22:51:44'),
(214, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-26 22:51:47'),
(215, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-26 22:56:59'),
(216, 4, 'Kitchen Staff', 'kitchen', 1, 1, '2026-03-26 22:57:05'),
(217, 4, 'Kitchen Staff', 'kitchen', 2, 1, '2026-03-26 22:57:10'),
(218, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-26 22:57:14'),
(219, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-27 06:03:36'),
(220, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-27 06:53:13'),
(221, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-27 06:53:26'),
(222, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-27 08:51:48'),
(223, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-27 09:32:33'),
(224, 10, 'Gaisano Manager', 'manager', 1, 2, '2026-03-27 09:32:39'),
(225, 10, 'Gaisano Manager', 'manager', 1, 2, '2026-03-27 09:44:02'),
(226, 10, 'Gaisano Manager', 'manager', 1, 2, '2026-03-27 09:50:26'),
(227, 10, 'Gaisano Manager', 'manager', 1, 2, '2026-03-27 09:51:41'),
(228, 10, 'Gaisano Manager', 'manager', 2, 2, '2026-03-27 09:56:12'),
(229, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-27 09:56:17'),
(230, 13, 'Ako Si Yul', 'kitchen', 2, 2, '2026-03-27 09:56:25'),
(231, 10, 'Gaisano Manager', 'manager', 1, 2, '2026-03-27 09:56:30'),
(232, 10, 'Gaisano Manager', 'manager', 2, 2, '2026-03-27 09:56:37'),
(233, 3, 'Admin Account', 'admin', 1, 1, '2026-03-27 09:56:47'),
(234, 3, 'Admin Account', 'admin', 2, 1, '2026-03-27 09:57:02'),
(235, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-28 01:02:40'),
(236, 13, 'Ako Si Yul', 'kitchen', 2, 2, '2026-03-28 01:04:59'),
(237, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-28 01:05:05'),
(238, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-28 01:10:03'),
(239, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-28 01:10:08'),
(240, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-28 13:09:39'),
(241, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-29 14:57:10'),
(242, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-29 15:00:22'),
(243, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-29 15:00:25'),
(244, 3, 'Admin Account', 'admin', 1, 1, '2026-03-29 15:05:53'),
(245, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-29 16:37:00'),
(246, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-29 16:38:59'),
(247, 3, 'Admin Account', 'admin', 1, 1, '2026-03-29 16:53:06'),
(248, 3, 'Admin Account', 'admin', 2, 1, '2026-03-29 16:54:37'),
(249, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-29 16:56:48'),
(250, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-29 16:56:53'),
(251, 3, 'Admin Account', 'admin', 1, 1, '2026-03-29 16:56:57'),
(252, 3, 'Admin Account', 'admin', 1, 1, '2026-03-29 17:03:09'),
(253, 3, 'Admin Account', 'admin', 2, 1, '2026-03-29 17:03:34'),
(254, 14, 'clyde ok', 'cashier', 1, 2, '2026-03-29 17:04:37'),
(255, 14, 'clyde ok', 'cashier', 2, 2, '2026-03-29 17:05:36'),
(256, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-29 17:05:41'),
(257, 13, 'Ako Si Yul', 'kitchen', 2, 2, '2026-03-29 17:06:09'),
(258, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-29 17:06:24'),
(259, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-29 17:09:31'),
(260, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-29 17:09:36'),
(261, 13, 'Ako Si Yul', 'kitchen', 2, 2, '2026-03-29 17:09:49'),
(262, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-29 17:10:18'),
(263, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-29 17:13:44'),
(264, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-29 17:18:33'),
(265, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-29 17:20:53'),
(266, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-29 17:23:55'),
(267, 11, 'Gaisano Cashier', 'cashier', 2, 2, '2026-03-29 17:24:22'),
(268, 11, 'Gaisano Cashier', 'cashier', 1, 2, '2026-03-29 17:25:01'),
(269, 13, 'Ako Si Yul', 'kitchen', 1, 2, '2026-03-29 17:28:13'),
(270, 13, 'Ako Si Yul', 'kitchen', 2, 2, '2026-03-29 17:38:46'),
(271, 8, 'Cashier Staff', 'cashier', 1, 1, '2026-03-29 21:08:28'),
(272, 7, 'Manager Staff', 'manager', 1, 1, '2026-03-29 21:12:14'),
(273, 7, 'Manager Staff', 'manager', 2, 1, '2026-03-29 21:12:17'),
(274, 7, 'Manager Staff', 'manager', 1, 1, '2026-03-29 21:12:22'),
(275, 4, 'Kitchen Staff', 'kitchen', 1, 1, '2026-03-29 21:14:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role_id` (`role_id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `fk_branch` (`branch_id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `convenience_category`
--
ALTER TABLE `convenience_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `discount_categories`
--
ALTER TABLE `discount_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `discount_information`
--
ALTER TABLE `discount_information`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD UNIQUE KEY `order_id_2` (`order_id`),
  ADD KEY `di_order` (`order_id`),
  ADD KEY `di_customer_type` (`customer_type`);

--
-- Indexes for table `menu_availability`
--
ALTER TABLE `menu_availability`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_categories`
--
ALTER TABLE `menu_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cat_name` (`cat_name`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_menu_items_category` (`category_id`),
  ADD KEY `fk_menu_items_avaab` (`availability`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_cashier_id` (`cashier_id`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `customer_type` (`customer_type`),
  ADD KEY `con_cat` (`convenience`),
  ADD KEY `very_branch` (`branch_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_itemes_dawg` (`order_id`),
  ADD KEY `menu_dawg` (`menu_item_id`);

--
-- Indexes for table `order_item_sauces`
--
ALTER TABLE `order_item_sauces`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_item_id` (`order_item_id`),
  ADD KEY `sauce_id` (`sauce_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD UNIQUE KEY `order_id_2` (`order_id`),
  ADD KEY `idx_payment_order` (`order_id`),
  ADD KEY `idx_payment_cashier` (`cashier_id`),
  ADD KEY `idx_payment_date` (`payment_date`),
  ADD KEY `payment_method_name` (`payment_method`),
  ADD KEY `payment_status_name` (`payment_status`);

--
-- Indexes for table `payment_method`
--
ALTER TABLE `payment_method`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_status`
--
ALTER TABLE `payment_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `sauces`
--
ALTER TABLE `sauces`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_action`
--
ALTER TABLE `user_action`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_logs`
--
ALTER TABLE `user_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_user_id` (`user_id`),
  ADD KEY `idx_log_action` (`action`),
  ADD KEY `idx_log_logged_at` (`logged_at`),
  ADD KEY `idx_log_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `convenience_category`
--
ALTER TABLE `convenience_category`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `discount_categories`
--
ALTER TABLE `discount_categories`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `discount_information`
--
ALTER TABLE `discount_information`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `menu_availability`
--
ALTER TABLE `menu_availability`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `menu_categories`
--
ALTER TABLE `menu_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `order_item_sauces`
--
ALTER TABLE `order_item_sauces`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `payment_method`
--
ALTER TABLE `payment_method`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payment_status`
--
ALTER TABLE `payment_status`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sauces`
--
ALTER TABLE `sauces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_action`
--
ALTER TABLE `user_action`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_logs`
--
ALTER TABLE `user_logs`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=276;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`);

--
-- Constraints for table `discount_information`
--
ALTER TABLE `discount_information`
  ADD CONSTRAINT `di_customer_type` FOREIGN KEY (`customer_type`) REFERENCES `orders` (`customer_type`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `di_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `fk_menu_items_avaab` FOREIGN KEY (`availability`) REFERENCES `menu_availability` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_menu_items_category` FOREIGN KEY (`category_id`) REFERENCES `menu_categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `con_cat` FOREIGN KEY (`convenience`) REFERENCES `convenience_category` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `customer_type` FOREIGN KEY (`customer_type`) REFERENCES `discount_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_cashier` FOREIGN KEY (`cashier_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_status` FOREIGN KEY (`status`) REFERENCES `status` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `very_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `menu_dawg` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_itemes_dawg` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_item_sauces`
--
ALTER TABLE `order_item_sauces`
  ADD CONSTRAINT `order_item_sauces_ibfk_1` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_item_sauces_ibfk_2` FOREIGN KEY (`sauce_id`) REFERENCES `sauces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payment_cashier` FOREIGN KEY (`cashier_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `payment_method_name` FOREIGN KEY (`payment_method`) REFERENCES `payment_method` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `payment_status_name` FOREIGN KEY (`payment_status`) REFERENCES `payment_status` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_logs`
--
ALTER TABLE `user_logs`
  ADD CONSTRAINT `logs_user` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_log_action` FOREIGN KEY (`action`) REFERENCES `user_action` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
