-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2026 at 05:10 PM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 8.0.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bbb`
--

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Password` varchar(255) NOT NULL,
  `HireDate` date DEFAULT NULL,
  `Salary` decimal(12,2) DEFAULT NULL,
  `RoleID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `Phone`, `Email`, `Password`, `HireDate`, `Salary`, `RoleID`) VALUES
(1, 'Ahmed Hassan', '050000001', 'd@d', '123456', '2024-01-10', '8000.00', 1),
(2, 'Mohamed Ali', '050000002', 'b@b', '123456', '2024-02-15', '6000.00', 2),
(3, 'Omar Khaled', '050000003', 'a@a', '123456', '2024-03-01', '3500.00', 3),
(4, 'Ali Saad', '050000004', 'c@c', '123456', '2024-03-10', '3500.00', 1),
(5, 'Ahmed Ali', '0501234567', 'j@j', '123456', '2024-12-01', '1213.00', 2),
(6, 'Sara Mohammed', '0509876543', 'm@m', '123456', '2026-03-24', '4321.00', 2),
(7, 'Khalid Hassan', '0502223344', 'e@e', '123456', '2024-08-01', '125.00', 2),
(8, 'Noura Saad', '0505566778', 'f@f', '123456', '2024-01-01', '3143.00', 2),
(9, 'Faisal Omar', '0508899001', 'h@h', '123456', '2026-03-01', '1523.00', 2),
(10, 'Laila Yousef', '0507788990', 'i@i', '123456', '2025-03-01', '2131.00', 2);

-- --------------------------------------------------------

--
-- Table structure for table `employee_projects`
--

CREATE TABLE `employee_projects` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `employee_projects`
--

INSERT INTO `employee_projects` (`id`, `employee_id`, `project_id`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 2),
(4, 4, 2),
(5, 5, 1),
(6, 6, 1),
(7, 7, 2),
(8, 8, 2),
(9, 9, 2),
(10, 10, 2);

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `Location` varchar(100) DEFAULT NULL,
  `StartDate` date DEFAULT NULL,
  `EndDate` date DEFAULT NULL,
  `Budget` decimal(15,2) DEFAULT NULL,
  `Status` varchar(50) DEFAULT NULL,
  `ImagePath` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `name`, `Location`, `StartDate`, `EndDate`, `Budget`, `Status`, `ImagePath`) VALUES
(1, 'Residential Building', 'Damascus', '2024-04-01', '2029-12-31', '600000.00', 'Active', 'img/m.jpg'),
(2, 'Shopping Mall', 'Aleppo', '2022-05-01', '2028-06-30', '320000000.00', 'Active', 'img/mr.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `EmployeeProjectID` int(11) DEFAULT NULL,
  `ReportDate` date DEFAULT NULL,
  `ReportType` varchar(50) DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `Status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `EmployeeProjectID`, `ReportDate`, `ReportType`, `Description`, `Status`) VALUES
(1, 1, '2024-04-10', 'Daily', 'Foundation progress 30%', 'Pending'),
(2, 2, '2024-04-15', 'Weekly', 'Foundation completed', 'Pending'),
(3, 3, '2024-05-05', 'Daily', 'Excavation started', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `ResourceType` varchar(50) NOT NULL,
  `UnitCost` decimal(12,2) DEFAULT NULL,
  `QuantityAvailable` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`id`, `name`, `ResourceType`, `UnitCost`, `QuantityAvailable`) VALUES
(1, 'Cement', 'Material', '5.00', 1000),
(2, 'Steel', 'Material', '1800.00', 50),
(3, 'Sand', 'Material', '3.00', 800),
(4, 'Bricks', 'Material', '0.50', 5000),
(5, 'Excavator', 'Equipment', '200.00', 2),
(6, 'Crane', 'Equipment', '250.00', 1),
(7, 'Concrete Mixer', 'Equipment', '50.00', 3),
(8, 'Truck', 'Equipment', '120.00', 4);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'Engineer'),
(3, 'Manager'),
(2, 'Worker');

-- --------------------------------------------------------

--
-- Table structure for table `taskresources`
--

CREATE TABLE `taskresources` (
  `id` int(11) NOT NULL,
  `TaskID` int(11) NOT NULL,
  `ResourceID` int(11) NOT NULL,
  `QuantityUsed` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `taskresources`
--

INSERT INTO `taskresources` (`id`, `TaskID`, `ResourceID`, `QuantityUsed`) VALUES
(1, 1, 1, 50),
(2, 1, 2, 3),
(3, 1, 3, 100),
(4, 1, 5, 1),
(5, 2, 1, 80),
(6, 2, 2, 5),
(7, 2, 4, 1000),
(8, 2, 7, 1),
(9, 3, 5, 1),
(10, 3, 8, 2),
(11, 5, 1, 120),
(12, 5, 3, 200),
(13, 5, 7, 1),
(14, 12, 1, 80),
(15, 12, 4, 500),
(16, 12, 7, 1),
(17, 13, 1, 150),
(18, 13, 2, 10),
(19, 13, 3, 300),
(20, 13, 5, 1),
(21, 17, 3, 100),
(22, 17, 4, 200),
(23, 7, 4, 1200),
(24, 7, 1, 50),
(25, 10, 8, 20),
(26, 10, 1, 10),
(27, 19, 3, 500),
(28, 19, 5, 1),
(29, 19, 8, 2),
(30, 8, 3, 150),
(31, 8, 4, 80),
(32, 9, 4, 300),
(33, 9, 3, 50),
(34, 18, 6, 2),
(35, 18, 1, 5),
(36, 1, 1, 50),
(37, 1, 2, 3),
(38, 1, 3, 100),
(39, 1, 5, 1),
(40, 2, 1, 80),
(41, 2, 2, 5),
(42, 2, 4, 1000),
(43, 2, 7, 1),
(44, 3, 5, 1),
(45, 3, 8, 2),
(46, 4, 1, 120),
(47, 4, 3, 200),
(48, 4, 6, 1),
(49, 6, 3, 150),
(50, 6, 4, 500),
(51, 6, 7, 1),
(52, 11, 2, 10),
(53, 11, 5, 1),
(59, 16, 2, 15),
(60, 16, 8, 20),
(61, 20, 3, 200),
(62, 20, 4, 150);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `ProjectID` int(11) NOT NULL,
  `AssignedToEmployeeID` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `StartDate` date DEFAULT NULL,
  `EndDate` date DEFAULT NULL,
  `Status` varchar(50) DEFAULT NULL,
  `Priority` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `ProjectID`, `AssignedToEmployeeID`, `name`, `Description`, `StartDate`, `EndDate`, `Status`, `Priority`) VALUES
(1, 1, 2, 'Foundation Work', 'Building foundation', '2024-04-01', '2024-04-20', 'In Progress', 'High'),
(2, 1, 2, 'Concrete Structure', 'Columns and slabs', '2024-04-21', '2024-06-30', 'Pending', 'High'),
(3, 1, 2, 'Excavation', 'Land excavation', '2024-05-01', '2024-05-20', 'Done', 'Medium'),
(4, 1, 1, 'HVAC Installation', 'Central air conditioning ducts and units', '2024-07-01', '2024-08-30', 'Done', 'High'),
(5, 2, 4, 'Water Plumbing', 'Install water supply pipes', '2024-06-10', '2024-07-05', 'In Progress', 'High'),
(6, 1, 5, 'Drainage System', 'Install drainage and sewage system', '2024-06-15', '2024-07-20', 'Pending', 'High'),
(7, 2, 9, 'Floor Tiling', 'Tiles installation for floors', '2024-08-01', '2024-09-01', 'Pending', 'Medium'),
(8, 2, 10, 'Wall Painting', 'Interior and exterior painting', '2024-09-05', '2024-09-25', 'Pending', 'Medium'),
(9, 2, 10, 'False Ceiling', 'Gypsum ceiling installation', '2024-08-10', '2024-09-05', 'Pending', 'Medium'),
(10, 2, 9, 'Lighting Installation', 'Install lighting fixtures', '2024-09-10', '2024-09-25', 'Pending', 'Medium'),
(11, 1, 1, 'Elevator Installation', 'Install elevators system', '2024-08-01', '2024-09-20', 'Pending', 'High'),
(12, 2, 4, 'Fire Fighting System', 'Install fire alarm and sprinklers', '2024-07-15', '2024-08-15', 'Pending', 'High'),
(13, 2, 4, 'Foundation Work', 'Building foundation', '2024-04-01', '2024-04-20', 'In Progress', 'High'),
(16, 1, 1, 'Electrical Wiring', 'Install main wiring', '2024-06-01', '2024-06-25', 'Pending', 'Medium'),
(17, 2, 4, 'Interior Design', 'Walls and painting', '2024-07-01', '2024-08-15', 'Pending', 'Low'),
(18, 2, 10, 'Security Systems', 'Cameras and alarms', '2024-08-01', '2024-08-20', 'Pending', 'High'),
(19, 2, 9, 'Parking Area', 'Outdoor parking construction', '2024-05-15', '2024-06-10', 'In Progress', 'Medium'),
(20, 1, 1, 'Glass Facade', 'Install glass exterior', '2024-06-15', '2024-07-10', 'Pending', 'High');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `RoleID` (`RoleID`);

--
-- Indexes for table `employee_projects`
--
ALTER TABLE `employee_projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `EmployeeProjectID` (`EmployeeProjectID`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `taskresources`
--
ALTER TABLE `taskresources`
  ADD PRIMARY KEY (`id`),
  ADD KEY `TaskID` (`TaskID`),
  ADD KEY `ResourceID` (`ResourceID`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ProjectID` (`ProjectID`),
  ADD KEY `AssignedToEmployeeID` (`AssignedToEmployeeID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `employee_projects`
--
ALTER TABLE `employee_projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `taskresources`
--
ALTER TABLE `taskresources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`RoleID`) REFERENCES `roles` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `employee_projects`
--
ALTER TABLE `employee_projects`
  ADD CONSTRAINT `employee_projects_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_projects_ibfk_2` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`EmployeeProjectID`) REFERENCES `employee_projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `taskresources`
--
ALTER TABLE `taskresources`
  ADD CONSTRAINT `taskresources_ibfk_1` FOREIGN KEY (`TaskID`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `taskresources_ibfk_2` FOREIGN KEY (`ResourceID`) REFERENCES `resources` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`ProjectID`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`AssignedToEmployeeID`) REFERENCES `employees` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
