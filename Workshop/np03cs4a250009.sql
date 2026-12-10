-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 04:36 PM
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
-- Database: `np03cs4a250009`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(10) UNSIGNED NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `Level` varchar(30) NOT NULL,
  `DurationWeeks` tinyint(3) UNSIGNED NOT NULL,
  `ImageURL` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `CourseName`, `Description`, `Level`, `DurationWeeks`, `ImageURL`) VALUES
(1, 'Programming', 'Variables, loops and functions.', 'Beginner', 6, 'https://i.pinimg.com/1200x/39/de/a6/39dea6832eb68b1bf701cb76bb1b6ed4.jpg'),
(2, 'Data Basics', 'Read and understand data.', 'Beginner', 4, 'https://i.pinimg.com/736x/98/cf/c6/98cfc6d00332ee28072d98c747f8234f.jpg'),
(3, 'AI Fundamentals', 'How modern AI works.', 'Intermediate', 8, 'https://i.pinimg.com/736x/0a/e2/8f/0ae28f3610d706df41d8b092a5ebc9bb.jpg');

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseResourceDetails`
-- (See below for the actual view)
--
CREATE TABLE `CourseResourceDetails` (
`CourseID` int(10) unsigned
,`CourseName` varchar(100)
,`Level` varchar(30)
,`DurationWeeks` tinyint(3) unsigned
,`ResourceName` varchar(100)
,`CategoryName` varchar(50)
,`ResourceURL` varchar(500)
);

-- --------------------------------------------------------

-- Table structure for table `LearningResource`
--

CREATE TABLE `LearningResource` (
  `ResourceID` int(10) UNSIGNED NOT NULL,
  `CourseID` int(10) UNSIGNED DEFAULT NULL,
  `CategoryID` int(10) UNSIGNED NOT NULL,
  `ResourceName` varchar(100) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `ResourceURL` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LearningResource`
--

INSERT INTO `LearningResource` (`ResourceID`, `CourseID`, `CategoryID`, `ResourceName`, `Description`, `ResourceURL`) VALUES
(1, 1, 1, 'W3Schools', 'Web development tutorials and examples.', 'https://www.w3schools.com'),
(2, 2, 2, 'Coursera', 'Online courses, including data learning.', 'https://www.coursera.org'),
(3, NULL, 2, 'Coursera - General Learning', 'A general learning resource not assigned to one course.', 'https://www.coursera.org');

-- --------------------------------------------------------

--
-- Table structure for table `ResourceCategory`
--

CREATE TABLE `ResourceCategory` (
  `CategoryID` int(10) UNSIGNED NOT NULL,
  `CategoryName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `ResourceCategory`
--

INSERT INTO `ResourceCategory` (`CategoryID`, `CategoryName`) VALUES
(2, 'Online course'),
(1, 'Website');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_KathmanduOrders` (
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD UNIQUE KEY `CourseName` (`CourseName`);

--

-- Indexes for table `LearningResource`
--
ALTER TABLE `LearningResource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `fk_resource_course` (`CourseID`),
  ADD KEY `fk_resource_category` (`CategoryID`);

--
-- Indexes for table `ResourceCategory`
--
ALTER TABLE `ResourceCategory`
  ADD PRIMARY KEY (`CategoryID`),
  ADD UNIQUE KEY `CategoryName` (`CategoryName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `LearningResource`
--
ALTER TABLE `LearningResource`
  MODIFY `ResourceID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ResourceCategory`
--
ALTER TABLE `ResourceCategory`
  MODIFY `CategoryID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- --------------------------------------------------------

--
-- Structure for view `CourseResourceDetails`
--
DROP TABLE IF EXISTS `CourseResourceDetails`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250009`@`localhost` SQL SECURITY DEFINER VIEW `CourseResourceDetails`  AS SELECT `c`.`CourseID` AS `CourseID`, `c`.`CourseName` AS `CourseName`, `c`.`Level` AS `Level`, `c`.`DurationWeeks` AS `DurationWeeks`, `r`.`ResourceName` AS `ResourceName`, `rc`.`CategoryName` AS `CategoryName`, `r`.`ResourceURL` AS `ResourceURL` FROM ((`Course` `c` left join `LearningResource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) left join `ResourceCategory` `rc` on(`r`.`CategoryID` = `rc`.`CategoryID`)) ;

-- --------------------------------------------------------


--
-- Constraints for table `LearningResource`
--
ALTER TABLE `LearningResource`
  ADD CONSTRAINT `fk_resource_category` FOREIGN KEY (`CategoryID`) REFERENCES `ResourceCategory` (`CategoryID`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_resource_course` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
