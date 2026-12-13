-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 01:25 AM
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
-- Database: `np03cs4a250036`
--

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `CustomerID` varchar(10) NOT NULL,
  `Phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`CustomerID`, `Phone`) VALUES
('C01', '9841000001'),
('C01', '9841000009'),
('C02', '9862000002'),
('C03', '9803000004');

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
('C02', 'Rajan Thapa', 'Pokhara'),
('C03', 'Anisha Gurung', 'Lalitpur');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(101, 'C01', 'P01'),
(102, 'C01', 'P02'),
(103, 'C02', 'P01');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`) VALUES
('P01', 'Wireless Mouse', 850.00),
('P02', 'USB-C Cable', 350.00);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_KathmanduOrders` (
`CustomerName` varchar(100)
,`CustomerCity` varchar(50)
,`OrderID` int(11)
,`ProductName` varchar(100)
,`Price` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `Wp_Course`
--

CREATE TABLE `Wp_Course` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `Image` varchar(255) NOT NULL,
  `Alt` varchar(150) NOT NULL,
  `SubjectID` int(11) NOT NULL,
  `LevelID` int(11) NOT NULL,
  `LengthWeeks` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Wp_Course`
--

INSERT INTO `Wp_Course` (`CourseID`, `Title`, `Description`, `Image`, `Alt`, `SubjectID`, `LevelID`, `LengthWeeks`) VALUES
(1, 'Web Design', 'Learn HTML and CSS.', 'https://picsum.photos/id/1/300/200.jpg', 'Laptop on a desk for learning to code', 1, 1, 6),
(2, 'English', 'Improve reading and writing.', 'https://picsum.photos/id/24/300/200.jpg', 'Open book for reading and study', 2, 1, 4),
(3, 'Mathematics', 'Algebra and geometry basics.', 'https://picsum.photos/id/20/300/200.jpg', 'Notebook and pen for taking notes', 3, 2, 8),
(4, 'PHP Fundamentals', 'Arrays, loops and functions in PHP.', 'https://picsum.photos/id/0/300/200.jpg', 'Laptop and coffee on a work desk', 1, 2, 5),
(5, 'Study Skills', 'Plan your time and take better notes.', 'https://picsum.photos/id/60/300/200.jpg', 'Bright workspace set up for studying', 4, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `Wp_CourseLevel`
--

CREATE TABLE `Wp_CourseLevel` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Wp_CourseLevel`
--

INSERT INTO `Wp_CourseLevel` (`LevelID`, `LevelName`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Stand-in structure for view `Wp_course_resources`
-- (See below for the actual view)
--
CREATE TABLE `Wp_course_resources` (
`CourseName` varchar(100)
,`SubjectName` varchar(50)
,`ResourceTitle` varchar(100)
,`ResourceType` varchar(20)
);

-- --------------------------------------------------------

--
-- Table structure for table `Wp_Resource`
--

CREATE TABLE `Wp_Resource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `ResourceType` varchar(20) NOT NULL,
  `FileName` varchar(150) NOT NULL,
  `CourseID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Wp_Resource`
--

INSERT INTO `Wp_Resource` (`ResourceID`, `Title`, `ResourceType`, `FileName`, `CourseID`) VALUES
(1, 'Web Design Basics', 'Video', 'media/web-design-lesson.mp4', 1),
(2, 'HTML and CSS Cheat Sheet', 'Document', 'materials/html-css-cheatsheet.pdf', 1),
(3, 'Essay Writing Guide', 'Document', 'materials/essay-writing-guide.pdf', 2),
(4, 'Math Formula Sheet', 'Document', 'materials/math-formula-sheet.pdf', 3),
(5, 'Science Notes', 'Document', 'materials/science-notes.pdf', 3),
(6, '5 Study Skills That Work', 'Audio', 'media/study-skills-lesson.mp3', 5);

-- --------------------------------------------------------

--
-- Table structure for table `Wp_Subject`
--

CREATE TABLE `Wp_Subject` (
  `SubjectID` int(11) NOT NULL,
  `SubjectName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Wp_Subject`
--

INSERT INTO `Wp_Subject` (`SubjectID`, `SubjectName`) VALUES
(2, 'Language'),
(3, 'Science'),
(4, 'Skills'),
(1, 'Technology');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerID`,`Phone`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Wp_Course`
--
ALTER TABLE `Wp_Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `SubjectID` (`SubjectID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `Wp_CourseLevel`
--
ALTER TABLE `Wp_CourseLevel`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `LevelName` (`LevelName`);

--
-- Indexes for table `Wp_Resource`
--
ALTER TABLE `Wp_Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `Wp_Subject`
--
ALTER TABLE `Wp_Subject`
  ADD PRIMARY KEY (`SubjectID`),
  ADD UNIQUE KEY `SubjectName` (`SubjectName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Wp_Course`
--
ALTER TABLE `Wp_Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Wp_CourseLevel`
--
ALTER TABLE `Wp_CourseLevel`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Wp_Resource`
--
ALTER TABLE `Wp_Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Wp_Subject`
--
ALTER TABLE `Wp_Subject`
  MODIFY `SubjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `vw_KathmanduOrders`
--
DROP TABLE IF EXISTS `vw_KathmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250036`@`localhost` SQL SECURITY DEFINER VIEW `vw_KathmanduOrders`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName`, `p`.`Price` AS `Price` FROM ((`Customers` `c` join `Orders` `o` on(`o`.`CustomerID` = `c`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

-- --------------------------------------------------------

--
-- Structure for view `Wp_course_resources`
--
DROP TABLE IF EXISTS `Wp_course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250036`@`localhost` SQL SECURITY DEFINER VIEW `Wp_course_resources`  AS SELECT `c`.`Title` AS `CourseName`, `s`.`SubjectName` AS `SubjectName`, `r`.`Title` AS `ResourceTitle`, `r`.`ResourceType` AS `ResourceType` FROM ((`Wp_Course` `c` join `Wp_Subject` `s` on(`c`.`SubjectID` = `s`.`SubjectID`)) join `Wp_Resource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`);

--
-- Constraints for table `Wp_Course`
--
ALTER TABLE `Wp_Course`
  ADD CONSTRAINT `Wp_Course_ibfk_1` FOREIGN KEY (`SubjectID`) REFERENCES `Wp_Subject` (`SubjectID`),
  ADD CONSTRAINT `Wp_Course_ibfk_2` FOREIGN KEY (`LevelID`) REFERENCES `Wp_CourseLevel` (`LevelID`);

--
-- Constraints for table `Wp_Resource`
--
ALTER TABLE `Wp_Resource`
  ADD CONSTRAINT `Wp_Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Wp_Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
