-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 11:21 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250014`
--

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` varchar(10) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
('C01', 'Sunita Rai', 'Kathmandu'),
('C03', 'Anisha Gururng', 'Lalitput'),
('CO2', 'Rajan Thapa', 'Pokhara');

-- --------------------------------------------------------

--
-- Table structure for table `CustomersPhones`
--

CREATE TABLE `CustomersPhones` (
  `CustomerID` varchar(10) NOT NULL,
  `Phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomersPhones`
--

INSERT INTO `CustomersPhones` (`CustomerID`, `Phone`) VALUES
('C01', '9860000001'),
('C01', '9864567890'),
('C03', '9800000015'),
('CO2', '9834567890');

-- --------------------------------------------------------

--
-- Stand-in structure for view `KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `KathmanduOrders` (
);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wp_ai_resource`
--

CREATE TABLE `wp_ai_resource` (
  `ai_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `image_path` varchar(100) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `review_count` int(11) DEFAULT NULL,
  `plan_type` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_ai_resource`
--

INSERT INTO `wp_ai_resource` (`ai_id`, `course_id`, `title`, `image_path`, `rating`, `review_count`, `plan_type`) VALUES
(1, 3, 'AI Engineering: Using Coding Agents', 'Images/AI.png', 4.6, 1000, 'Learning Plan'),
(2, 7, 'AI for Data Analytics', 'Images/AI_2.png', 4.6, 1000, 'Learning Plan'),
(3, NULL, 'AI for Project Management', 'Images/AI_2.png', 4.6, 1000, 'Learning Plan'),
(4, NULL, 'AI for Digital Marketing', 'Images/AI_2.png', 4.6, 1000, 'Learning Plan');

-- --------------------------------------------------------

--
-- Table structure for table `wp_course`
--

CREATE TABLE `wp_course` (
  `course_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(100) DEFAULT NULL,
  `level` varchar(20) DEFAULT NULL,
  `duration_weeks` int(11) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_course`
--

INSERT INTO `wp_course` (`course_id`, `title`, `description`, `image_path`, `level`, `duration_weeks`, `rating`) VALUES
(1, 'HTML Foundations', 'Learn how web pages are structured: headings, lists, links, images, forms and semantic elements. No experience needed.', 'Images/html.jpeg', 'Beginner', 3, 4.8),
(2, 'CSS Fundamentals', 'Discover how to style websites using CSS. Learn selectors, colors, typography, box model, Flexbox, CSS Grid and responsive web design.', 'Images/css.jpeg', 'Beginner', 4, 4.9),
(3, 'JavaScript Programming', 'Learn how to make websites interactive using JavaScript. Explore variables, functions, conditions, loops, arrays, objects and DOM manipulation.', 'Images/js.jpeg', 'Intermediate', 6, 4.2),
(4, 'PHP Development', 'Learn server-side programming using PHP. Explore variables, arrays, functions, forms, validation, sessions, database connectivity and dynamic web development.', 'Images/php.jpeg', 'Intermediate', 6, 4.4),
(5, 'React Development', 'Learn frontend development using React. Explore components, props, state, hooks, events, conditional rendering and reusable user interfaces.', 'Images/react.jpeg', 'Advanced', 8, 4.6),
(6, 'Node.js and Express', 'Learn backend development using Node.js and Express. Explore servers, routing, middleware, APIs, requests, responses and application development.', 'Images/node.jpeg', 'Advanced', 7, 4.2),
(7, 'Database and SQL', 'Learn database management using SQL. Explore tables, queries, relationships, joins, filtering, sorting, data manipulation and database design.', 'Images/database.jpeg', 'Beginner', 4, 4.8);

-- --------------------------------------------------------

--
-- Table structure for table `wp_course_resource`
--

CREATE TABLE `wp_course_resource` (
  `resource_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `minutes` int(11) DEFAULT NULL,
  `image_path` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_course_resource`
--

INSERT INTO `wp_course_resource` (`resource_id`, `course_id`, `type_id`, `title`, `minutes`, `image_path`) VALUES
(1, 1, 2, 'HTML Tags Cheat Sheet', 10, 'Images/html_cheatsheet.png'),
(2, 2, 3, 'Style a Landing Page', 45, 'Images/css_fundamentals.jpg'),
(3, 3, 4, 'AI Debugging Assistant', 20, 'Images/js_programming.jpg'),
(4, 3, 3, 'DOM Manipulation Practice', 30, 'Images/js_dom.jpg'),
(5, 4, 3, 'PHP Forms and Validation Lab', 40, 'Images/php_form.jpg'),
(6, 5, 1, 'Components and Props Walkthrough', 25, 'Images/react_prop.jpg'),
(7, 7, 1, 'SQL Joins Explained', 15, 'Images/sql_joins.jpg'),
(8, 7, 4, 'AI SQL Query Helper', 20, 'Images/sql_query.jpg');

-- --------------------------------------------------------

--
-- Stand-in structure for view `wp_course_resource_view`
-- (See below for the actual view)
--
CREATE TABLE `wp_course_resource_view` (
`course_title` varchar(100)
,`resource_title` varchar(100)
,`type_name` varchar(30)
,`minutes` int(11)
);

-- --------------------------------------------------------

--
-- Table structure for table `wp_resource_type`
--

CREATE TABLE `wp_resource_type` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(30) DEFAULT NULL,
  `icon` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_resource_type`
--

INSERT INTO `wp_resource_type` (`type_id`, `type_name`, `icon`) VALUES
(1, 'Video', 'fa-circle-play'),
(2, 'Cheat sheet', 'fa-file-lines'),
(3, 'Practice lab', 'fa-flask'),
(4, 'AI tutor', 'fa-robot');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `CustomersPhones`
--
ALTER TABLE `CustomersPhones`
  ADD PRIMARY KEY (`CustomerID`,`Phone`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `wp_ai_resource`
--
ALTER TABLE `wp_ai_resource`
  ADD PRIMARY KEY (`ai_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `wp_course`
--
ALTER TABLE `wp_course`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `wp_course_resource`
--
ALTER TABLE `wp_course_resource`
  ADD PRIMARY KEY (`resource_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `type_id` (`type_id`);

--
-- Indexes for table `wp_resource_type`
--
ALTER TABLE `wp_resource_type`
  ADD PRIMARY KEY (`type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `wp_ai_resource`
--
ALTER TABLE `wp_ai_resource`
  MODIFY `ai_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wp_course_resource`
--
ALTER TABLE `wp_course_resource`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `wp_resource_type`
--
ALTER TABLE `wp_resource_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `KathmanduOrders`
--
DROP TABLE IF EXISTS `KathmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250014`@`localhost` SQL SECURITY DEFINER VIEW `KathmanduOrders`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName`, `p`.`Price` AS `Price` FROM ((`Customers` `c` join `Orders` `o` on(`o`.`CustomerID` = `c`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

-- --------------------------------------------------------

--
-- Structure for view `wp_course_resource_view`
--
DROP TABLE IF EXISTS `wp_course_resource_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250014`@`localhost` SQL SECURITY DEFINER VIEW `wp_course_resource_view`  AS SELECT `wp_course`.`title` AS `course_title`, `wp_course_resource`.`title` AS `resource_title`, `wp_resource_type`.`type_name` AS `type_name`, `wp_course_resource`.`minutes` AS `minutes` FROM ((`wp_course_resource` join `wp_course` on(`wp_course_resource`.`course_id` = `wp_course`.`course_id`)) join `wp_resource_type` on(`wp_course_resource`.`type_id` = `wp_resource_type`.`type_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomersPhones`
--
ALTER TABLE `CustomersPhones`
  ADD CONSTRAINT `CustomersPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `wp_ai_resource`
--
ALTER TABLE `wp_ai_resource`
  ADD CONSTRAINT `wp_ai_resource_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `wp_course` (`course_id`);

--
-- Constraints for table `wp_course_resource`
--
ALTER TABLE `wp_course_resource`
  ADD CONSTRAINT `wp_course_resource_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `wp_course` (`course_id`),
  ADD CONSTRAINT `wp_course_resource_ibfk_2` FOREIGN KEY (`type_id`) REFERENCES `wp_resource_type` (`type_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
