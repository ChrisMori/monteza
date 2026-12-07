-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 07, 2026 at 12:58 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `monteza`
--

-- --------------------------------------------------------

--
-- Table structure for table `sessionToken`
--

CREATE TABLE `sessionToken` (
  `sessionTokenId` int(100) UNSIGNED NOT NULL,
  `userId` int(100) NOT NULL DEFAULT 0,
  `tokenHashed` text DEFAULT NULL,
  `expirationDate` varchar(50) DEFAULT NULL,
  `dateAdded` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sessionToken`
--

INSERT INTO `sessionToken` (`sessionTokenId`, `userId`, `tokenHashed`, `expirationDate`, `dateAdded`) VALUES
(2, 11, '20389e552d2b1011caaab0eb21857c8e1d9ede56c8a64be2e7ff47f39189dcfc', '2027-01-04 19:13:05', '2026-12-05 19:13:05'),
(4, 11, 'b10c3f11e3e466ae5dcb726ecd0218da5745fee0a75ca39787538750b18cbf7a', '2027-01-05 22:56:33', '2026-12-06 22:56:33'),
(6, 11, '7b7862ec77d66070412cbd1942a1f6ec92485c513fca94d4933b1e85e4aa41b3', '2027-01-06 18:31:05', '2026-12-07 18:31:05');

-- --------------------------------------------------------

--
-- Table structure for table `tblClient`
--

CREATE TABLE `tblClient` (
  `clientId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `middleName` varchar(100) DEFAULT NULL,
  `contactNum` varchar(30) DEFAULT NULL,
  `emailAddress` varchar(255) NOT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblClient`
--

INSERT INTO `tblClient` (`clientId`, `userId`, `firstName`, `lastName`, `middleName`, `contactNum`, `emailAddress`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 4, 'Ronald', 'Tangguan', 'Pagran', '432432', 'tangguanronald@gmail.com', '2026-12-05 17:20:27', NULL, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblCrew`
--

CREATE TABLE `tblCrew` (
  `crewId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL,
  `farmId` int(11) DEFAULT NULL,
  `supervisorId` int(11) DEFAULT NULL,
  `crewName` varchar(150) NOT NULL,
  `membersId` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`membersId`)),
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblCrew`
--

INSERT INTO `tblCrew` (`crewId`, `clientId`, `farmId`, `supervisorId`, `crewName`, `membersId`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 1, NULL, 1, 'Gang 01', '[]', '2026-12-05 18:30:56', 4, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblCropType`
--

CREATE TABLE `tblCropType` (
  `cropTypeId` int(11) NOT NULL,
  `clientId` int(11) DEFAULT NULL,
  `cropTypeName` varchar(100) NOT NULL,
  `isDefault` tinyint(1) NOT NULL DEFAULT 0,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblCropType`
--

INSERT INTO `tblCropType` (`cropTypeId`, `clientId`, `cropTypeName`, `isDefault`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, NULL, 'Sugarcane', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(2, NULL, 'Rice Grain', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(3, NULL, 'Banana', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(4, NULL, 'Corn', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(5, NULL, 'Coconut', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(6, NULL, 'Cassava', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(7, NULL, 'Coffee', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(8, NULL, 'Cacao', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(9, NULL, 'Mango', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(10, NULL, 'Pineapple', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(11, NULL, 'Vegetables', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(12, NULL, 'Diversified', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblDepartment`
--

CREATE TABLE `tblDepartment` (
  `departmentId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL,
  `departmentName` varchar(150) NOT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblDepartment`
--

INSERT INTO `tblDepartment` (`departmentId`, `clientId`, `departmentName`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 1, 'Accounting', '2026-12-05 17:30:17', 4, '2026-12-06 02:11:45', 11, NULL, NULL, 0),
(2, 1, 'Field Worker', '2026-12-05 17:32:22', 4, '2026-12-06 02:11:53', 11, NULL, NULL, 0),
(3, 1, 'Inspector', '2026-12-05 17:32:30', 4, '2026-12-06 02:12:03', 11, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblEmployee`
--

CREATE TABLE `tblEmployee` (
  `employeeId` int(11) NOT NULL,
  `employeeNum` varchar(50) NOT NULL,
  `clientId` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `middleName` varchar(100) DEFAULT NULL,
  `nickName` varchar(100) DEFAULT NULL,
  `emailAddress` varchar(255) DEFAULT NULL,
  `mobileNumber` varchar(30) DEFAULT NULL,
  `homeAddress` text DEFAULT NULL,
  `employmentStatus` varchar(50) NOT NULL DEFAULT 'Regular',
  `departmentId` int(11) DEFAULT NULL,
  `positionId` int(11) DEFAULT NULL,
  `farmId` int(11) DEFAULT NULL,
  `crewId` int(11) DEFAULT NULL,
  `dateHired` date DEFAULT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblEmployee`
--

INSERT INTO `tblEmployee` (`employeeId`, `employeeNum`, `clientId`, `firstName`, `lastName`, `middleName`, `nickName`, `emailAddress`, `mobileNumber`, `homeAddress`, `employmentStatus`, `departmentId`, `positionId`, `farmId`, `crewId`, `dateHired`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 'EMP-001', 1, 'Ronald', 'Tangguan', NULL, 'Nad', 'tangguanronald@gmail.com', '09928522244', 'Mandalagan', 'Regular', 1, 1, NULL, NULL, '2001-07-17', '2026-12-05 18:03:13', 4, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblEmployeeDetails`
--

CREATE TABLE `tblEmployeeDetails` (
  `employeeDetailsId` int(11) NOT NULL,
  `employeeId` int(11) NOT NULL,
  `IDPicture` varchar(255) DEFAULT NULL,
  `SSSNum` varchar(50) DEFAULT NULL,
  `philhealthNum` varchar(50) DEFAULT NULL,
  `pagIbigNum` varchar(50) DEFAULT NULL,
  `compensationType` varchar(50) NOT NULL DEFAULT 'Daily',
  `payRate` decimal(12,2) DEFAULT NULL,
  `payoutMethod` varchar(100) DEFAULT NULL,
  `payoutNumber` varchar(100) DEFAULT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblEmployeeDetails`
--

INSERT INTO `tblEmployeeDetails` (`employeeDetailsId`, `employeeId`, `IDPicture`, `SSSNum`, `philhealthNum`, `pagIbigNum`, `compensationType`, `payRate`, `payoutMethod`, `payoutNumber`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 1, '105122026180313.png', NULL, NULL, NULL, 'Daily', 565.00, 'GCash', '09928522244', '2026-12-05 18:03:13', 4, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblFarm`
--

CREATE TABLE `tblFarm` (
  `farmId` int(11) NOT NULL,
  `clientId` int(11) DEFAULT NULL,
  `farmName` varchar(150) NOT NULL,
  `fieldNum` varchar(50) NOT NULL,
  `fieldLocation` varchar(255) DEFAULT NULL,
  `fieldArea` decimal(10,2) DEFAULT NULL,
  `cropTypeId` int(11) DEFAULT NULL,
  `fieldVariety` varchar(100) DEFAULT NULL,
  `cropStage` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`cropStage`)),
  `datePlanted` date DEFAULT NULL,
  `dateHarvested` date DEFAULT NULL,
  `newPlant` tinyint(1) NOT NULL DEFAULT 0,
  `fieldStatus` varchar(50) NOT NULL DEFAULT 'Active',
  `mapVertex` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`mapVertex`)),
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblFarm`
--

INSERT INTO `tblFarm` (`farmId`, `clientId`, `farmName`, `fieldNum`, `fieldLocation`, `fieldArea`, `cropTypeId`, `fieldVariety`, `cropStage`, `datePlanted`, `dateHarvested`, `newPlant`, `fieldStatus`, `mapVertex`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(3, 1, 'Hacienda Balatong', 'A1', 'Cabatangan, City Of Talisay, Negros Occidental', 4.00, 2, 'VMC 86-550', '{\"stage\":\"Growing\",\"cropYear\":\"2001-09-05\"}', '2001-07-17', '2001-07-17', 1, 'Active', '[[10.6675666887658255888027269975282251834869384765625,123.10270814993469912224099971354007720947265625],[10.665552889354643184560700319707393646240234375,123.10255229601852988707832992076873779296875],[10.665494900168898340098166954703629016876220703125,123.10425836246935205053887329995632171630859375],[10.66727674464598152326288982294499874114990234375,123.10443002899575049013947136700153350830078125]]', '2026-12-06 01:55:15', NULL, '2026-12-07 19:41:28', 11, NULL, NULL, 0),
(4, 1, 'Hacienda Balatong', 'A2', 'Cabatangan, City Of Talisay, Negros Occidental, Region VI (Western Visayas)', 5.00, 2, 'VMC 86-550', '{\"stage\":\"Germination\",\"cropYear\":\"2026-12-12\"}', '2027-02-12', '2027-02-12', 1, 'Active', '[[10.6672741087890745603772302274592220783233642578125,123.1044298397542178236108156852424144744873046875],[10.665494900168898340098166954703629016876220703125,123.1042608625173357950188801623880863189697265625],[10.6652945738058324565145085216499865055084228515625,123.106699014327972463433980010449886322021484375],[10.666876094134646990596593241207301616668701171875,123.106811669681292187306098639965057373046875]]', '2026-12-07 19:15:10', NULL, '2026-12-07 19:41:45', 11, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblFarmDetails`
--

CREATE TABLE `tblFarmDetails` (
  `farmDetailsId` int(11) NOT NULL,
  `farmId` int(11) NOT NULL,
  `farmManager` varchar(150) DEFAULT NULL,
  `soilType` varchar(100) DEFAULT NULL,
  `IrrigationStatus` enum('Irrigated','Rainfed','Drip','Sprinkler','None') NOT NULL DEFAULT 'None',
  `farmYield` decimal(10,2) DEFAULT NULL,
  `tonnageResult` decimal(10,2) DEFAULT NULL,
  `LKGResult` decimal(10,2) DEFAULT NULL,
  `farmLong` decimal(10,7) DEFAULT NULL,
  `farmLat` decimal(10,7) DEFAULT NULL,
  `farmAttachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`farmAttachments`)),
  `remarksObservation` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblFarmDetails`
--

INSERT INTO `tblFarmDetails` (`farmDetailsId`, `farmId`, `farmManager`, `soilType`, `IrrigationStatus`, `farmYield`, `tonnageResult`, `LKGResult`, `farmLong`, `farmLat`, `farmAttachments`, `remarksObservation`) VALUES
(3, 3, 'Ronald Tangguan', 'Loam', 'Irrigated', 21.00, 12.00, 12.00, 123.1054170, 10.6700170, '[\"12026120519352611.jpeg\",\"22026120519352611.png\",\"32026120519352611.png\",\"42026120519352611.jpeg\"]', 'N/A'),
(4, 4, 'Ronald Tangguan', 'Clay Loam', 'Rainfed', 150.00, 150.00, 150.00, 123.1054170, 10.6700170, '[\"12026120719151011.png\",\"22026120719151011.jpeg\",\"32026120719151011.png\",\"42026120719151011.png\"]', 'N/A');

-- --------------------------------------------------------

--
-- Table structure for table `tblPosition`
--

CREATE TABLE `tblPosition` (
  `positionId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL,
  `departmentId` int(11) DEFAULT NULL,
  `positionName` varchar(150) NOT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblPosition`
--

INSERT INTO `tblPosition` (`positionId`, `clientId`, `departmentId`, `positionName`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 1, 2, 'Position Sample', '2026-12-05 17:32:48', 4, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblUser`
--

CREATE TABLE `tblUser` (
  `userId` int(100) UNSIGNED NOT NULL,
  `clientId` int(11) DEFAULT NULL,
  `firstName` varchar(50) DEFAULT NULL,
  `lastName` varchar(50) DEFAULT NULL,
  `userEmail` varchar(50) DEFAULT NULL,
  `userContact` varchar(50) DEFAULT NULL,
  `userPassword` text DEFAULT NULL,
  `dateAdded` varchar(50) DEFAULT NULL,
  `addedBy` int(11) NOT NULL DEFAULT 0,
  `dateModified` varchar(50) DEFAULT NULL,
  `modifiedBy` int(11) NOT NULL DEFAULT 0,
  `dateDeleted` varchar(50) DEFAULT NULL,
  `deletedBy` int(11) NOT NULL DEFAULT 0,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0,
  `lastLogin` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `uid` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblUser`
--

INSERT INTO `tblUser` (`userId`, `clientId`, `firstName`, `lastName`, `userEmail`, `userContact`, `userPassword`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`, `lastLogin`, `uid`) VALUES
(1, NULL, 'Trident', 'Corporation', 'trident@gmail.com', NULL, '$2y$10$xBT6X3bxEH7V/9RXUlycTO.WKQZGvGhHDR2/Rt9TWZrOktwyAbj/.', '2024-11-19 10:18:56', 1, NULL, 0, NULL, 0, 0, '2024-11-26 07:37:01', 'c4ca4238a0b923820dcc509a6f75849b'),
(2, NULL, 'Super', 'Admin', 'superadmin@gmail.com', NULL, '$2y$10$E0T.3t9a.tJSY3/J/zSpq.aqoAgTIoYy0CJucSBrY7PlbjHUWfY1y', '2024-11-19 10:27:38', 1, NULL, 0, NULL, 0, 0, '2024-11-26 07:37:03', 'c81e728d9d4c2f636f067f89cc14862c'),
(3, NULL, 'Admin', 'Admin', 'admin@gmail.com', NULL, '$2y$10$E0T.3t9a.tJSY3/J/zSpq.aqoAgTIoYy0CJucSBrY7PlbjHUWfY1y', '2024-11-19 10:35:35', 1, NULL, 0, NULL, 0, 0, '2025-02-14 05:02:30', 'eccbc87e4b5ce2fe28308fd9f2a7baf3'),
(4, 1, 'Ronald', 'Tangguan', 'ronald@gmail.com', NULL, '$2y$10$3L4FOlaoc6tLAtncIJnYgOJJfUMDQdBqSLO.MZIYlIPGa0msBfMWK', '2024-11-26 13:40:23', 1, NULL, 0, NULL, 0, 0, '2026-12-05 09:19:58', 'a87ff679a2f3e71d9181a67b7542122c'),
(5, NULL, 'Benz', 'Lozada', 'benz@gmail.com', NULL, '$2y$10$Ak9bkFuEtCGZPIZkF5A4rObu7yF8qh.C0LxTHaksnF5tnkkOHjdQq', '2024-11-26 13:41:04', 1, NULL, 0, NULL, 0, 0, '2024-11-26 07:39:13', 'e4da3b7fbbce2345d7772b0674a318d5'),
(6, NULL, 'Kevin', 'Cortez', 'kevin@gmail.com', NULL, '$2y$10$OrZmObNRQApwT4l6llgNZObwWTLSJOImTk4FxRKEDQaD7Gwgmtia.', '2024-11-26 13:43:41', 1, NULL, 0, NULL, 0, 0, '2024-11-26 07:39:16', '1679091c5a880faf6fb5e6087eb1b2dc'),
(7, NULL, 'Hadden', 'James', 'hadden@gmail.com', NULL, '$2y$10$Cbra9y/DgbllPEOex0GKK.X11gWVuPIQx4vIV8eDvB3lkAbesMJZO', '2024-11-26 13:45:54', 1, NULL, 0, NULL, 0, 0, '2024-11-26 07:39:23', '8f14e45fceea167a5a36dedd4bea2543'),
(8, NULL, 'Christian', 'Mori', 'christian@gmail.com', NULL, '$2y$10$6WG3ZyqTH.6OpawAmc1oG.JrtAH7yOR.m4V.TmW2Yf8tEZvu05ZZy', '2024-11-26 13:47:17', 1, NULL, 0, NULL, 0, 0, '2024-12-27 03:06:22', 'c9f0f895fb98ab9159f51fd0297e236d'),
(9, NULL, NULL, NULL, 'ronald23@gmail.com', NULL, '$2y$10$EE9CVY6kScu4qf21SYHume/3bOsSfvxnBYHqHDNOWAT6tdFeA1Tvu', '2025-03-03 14:13:09', 0, NULL, 0, NULL, 0, 0, '2025-03-03 06:13:09', '45c48cce2e2d7fbdea1afc51c7c6ad26'),
(10, NULL, NULL, NULL, 'sample@gmail.com', NULL, '$2y$10$ruDD9e7YXEovs9O/8ZjAI.bR71zHQ8gMMwTXG8DnShu9kErbVCW3y', '2025-03-03 14:13:41', 0, NULL, 0, NULL, 0, 0, '2025-03-03 06:13:56', 'd3d9446802a44259755d38e6d163e820'),
(11, 1, 'Ronald', 'Tangguan', 'tangguanronald@gmail.com', '09928522244', '$2y$10$3L4FOlaoc6tLAtncIJnYgOJJfUMDQdBqSLO.MZIYlIPGa0msBfMWK', NULL, 0, NULL, 0, NULL, 0, 0, '2026-12-07 10:31:05', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sessionToken`
--
ALTER TABLE `sessionToken`
  ADD PRIMARY KEY (`sessionTokenId`);

--
-- Indexes for table `tblClient`
--
ALTER TABLE `tblClient`
  ADD PRIMARY KEY (`clientId`),
  ADD UNIQUE KEY `uq_tblClient_emailAddress` (`emailAddress`),
  ADD KEY `idx_tblClient_userId` (`userId`);

--
-- Indexes for table `tblCrew`
--
ALTER TABLE `tblCrew`
  ADD PRIMARY KEY (`crewId`),
  ADD KEY `idx_tblCrew_clientId` (`clientId`),
  ADD KEY `idx_tblCrew_farmId` (`farmId`),
  ADD KEY `idx_tblCrew_supervisorId` (`supervisorId`);

--
-- Indexes for table `tblCropType`
--
ALTER TABLE `tblCropType`
  ADD PRIMARY KEY (`cropTypeId`),
  ADD KEY `idx_tblCropType_clientId` (`clientId`);

--
-- Indexes for table `tblDepartment`
--
ALTER TABLE `tblDepartment`
  ADD PRIMARY KEY (`departmentId`),
  ADD KEY `idx_tblDepartment_clientId` (`clientId`);

--
-- Indexes for table `tblEmployee`
--
ALTER TABLE `tblEmployee`
  ADD PRIMARY KEY (`employeeId`),
  ADD KEY `idx_tblEmployee_clientId` (`clientId`),
  ADD KEY `idx_tblEmployee_employeeNum` (`employeeNum`),
  ADD KEY `idx_tblEmployee_departmentId` (`departmentId`),
  ADD KEY `idx_tblEmployee_positionId` (`positionId`),
  ADD KEY `idx_tblEmployee_farmId` (`farmId`),
  ADD KEY `idx_tblEmployee_crewId` (`crewId`);

--
-- Indexes for table `tblEmployeeDetails`
--
ALTER TABLE `tblEmployeeDetails`
  ADD PRIMARY KEY (`employeeDetailsId`),
  ADD KEY `idx_tblEmployeeDetails_employeeId` (`employeeId`);

--
-- Indexes for table `tblFarm`
--
ALTER TABLE `tblFarm`
  ADD PRIMARY KEY (`farmId`),
  ADD KEY `idx_tblFarm_clientId` (`clientId`),
  ADD KEY `idx_tblFarm_cropTypeId` (`cropTypeId`);

--
-- Indexes for table `tblFarmDetails`
--
ALTER TABLE `tblFarmDetails`
  ADD PRIMARY KEY (`farmDetailsId`),
  ADD KEY `idx_tblFarmDetails_farmId` (`farmId`);

--
-- Indexes for table `tblPosition`
--
ALTER TABLE `tblPosition`
  ADD PRIMARY KEY (`positionId`),
  ADD KEY `idx_tblPosition_clientId` (`clientId`),
  ADD KEY `idx_tblPosition_departmentId` (`departmentId`);

--
-- Indexes for table `tblUser`
--
ALTER TABLE `tblUser`
  ADD PRIMARY KEY (`userId`),
  ADD KEY `idx_tblUser_clientId` (`clientId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sessionToken`
--
ALTER TABLE `sessionToken`
  MODIFY `sessionTokenId` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblClient`
--
ALTER TABLE `tblClient`
  MODIFY `clientId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblCrew`
--
ALTER TABLE `tblCrew`
  MODIFY `crewId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblCropType`
--
ALTER TABLE `tblCropType`
  MODIFY `cropTypeId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblDepartment`
--
ALTER TABLE `tblDepartment`
  MODIFY `departmentId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblEmployee`
--
ALTER TABLE `tblEmployee`
  MODIFY `employeeId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblEmployeeDetails`
--
ALTER TABLE `tblEmployeeDetails`
  MODIFY `employeeDetailsId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblFarm`
--
ALTER TABLE `tblFarm`
  MODIFY `farmId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblFarmDetails`
--
ALTER TABLE `tblFarmDetails`
  MODIFY `farmDetailsId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblPosition`
--
ALTER TABLE `tblPosition`
  MODIFY `positionId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblUser`
--
ALTER TABLE `tblUser`
  MODIFY `userId` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblFarmDetails`
--
ALTER TABLE `tblFarmDetails`
  ADD CONSTRAINT `fk_tblFarmDetails_farmId` FOREIGN KEY (`farmId`) REFERENCES `tblFarm` (`farmId`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
