-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 14, 2026 at 09:06 AM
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
(9, 11, '25bd39da45d35f29cbc59cd3a07598502918ed22691f90c9a451aa03277b9a28', '2027-01-07 19:25:35', '2026-12-08 19:25:35'),
(10, 11, 'ce95d68667195c6caefda4ff367da975767ab5318bc64b6926a7d0c89721b9a7', '2027-01-09 20:28:59', '2026-12-10 20:28:59'),
(11, 11, 'ba8962615310614d41fca9ecb1521863e1881aaf3b821a1ff844b934f2b95300', '2027-01-11 22:28:41', '2026-12-12 22:28:41');

-- --------------------------------------------------------

--
-- Table structure for table `tblBodega`
--

CREATE TABLE `tblBodega` (
  `bodegaId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL,
  `bodegaName` varchar(150) NOT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblBodega`
--

INSERT INTO `tblBodega` (`bodegaId`, `clientId`, `bodegaName`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 1, 'Motorpool', '2026-12-08 20:03:01', 11, NULL, NULL, NULL, NULL, 0);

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
-- Table structure for table `tblCropOperation`
--

CREATE TABLE `tblCropOperation` (
  `operationId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL DEFAULT 0,
  `operationType` varchar(120) NOT NULL,
  `operationName` varchar(180) DEFAULT NULL,
  `targetStartDate` date DEFAULT NULL,
  `durationDays` int(11) NOT NULL DEFAULT 1,
  `assignedTo` varchar(150) DEFAULT NULL,
  `priority` varchar(30) NOT NULL DEFAULT 'Medium',
  `affectedFields` longtext DEFAULT NULL,
  `inputStocks` longtext DEFAULT NULL,
  `equipmentIds` longtext DEFAULT NULL,
  `requiredLabor` int(11) DEFAULT NULL,
  `estimatedCost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(50) NOT NULL DEFAULT 'Scheduled',
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblCropOperation`
--

INSERT INTO `tblCropOperation` (`operationId`, `clientId`, `operationType`, `operationName`, `targetStartDate`, `durationDays`, `assignedTo`, `priority`, `affectedFields`, `inputStocks`, `equipmentIds`, `requiredLabor`, `estimatedCost`, `status`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 1, 'Planting', 'Sample', '2026-12-13', 3, 'Ronald Tangguan', 'High', '[3]', '[{\"inventoryId\":11,\"qty\":0}]', '[3]', 3, 0.00, 'Scheduled', '2026-12-13 16:32:16', 11, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblCropStage`
--

CREATE TABLE `tblCropStage` (
  `cropStageId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL DEFAULT 0,
  `cropStageName` varchar(100) NOT NULL,
  `isDefault` tinyint(1) NOT NULL DEFAULT 0,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblCropStage`
--

INSERT INTO `tblCropStage` (`cropStageId`, `clientId`, `cropStageName`, `isDefault`, `dateAdded`, `addedBy`, `isDeleted`) VALUES
(1, 0, 'Germination', 1, '2026-12-12 22:53:32', NULL, 0),
(2, 0, 'Tillering', 1, '2026-12-12 22:53:32', NULL, 0),
(3, 0, 'Growing', 1, '2026-12-12 22:53:32', NULL, 0),
(4, 0, 'Maturing', 1, '2026-12-12 22:53:32', NULL, 0),
(5, 0, 'Harvested', 1, '2026-12-12 22:53:32', NULL, 0),
(8, 1, 'Sample1', 0, '2026-12-12 22:57:20', 11, 0);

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
(12, NULL, 'Diversified', 1, '2026-12-07 18:30:52', NULL, NULL, NULL, NULL, NULL, 0),
(13, 1, 'Sample', 0, '2026-12-12 22:45:56', 11, NULL, NULL, NULL, NULL, 0);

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
  `clientId` int(11) NOT NULL,
  `farmName` varchar(150) NOT NULL,
  `farmLocation` varchar(255) DEFAULT NULL,
  `farmMap` text DEFAULT NULL,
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

INSERT INTO `tblFarm` (`farmId`, `clientId`, `farmName`, `farmLocation`, `farmMap`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 1, 'Hacienda Balatong', 'Cabatangan, City Of Talisay, Negros Occidental, Region VI (Western Visayas)', '{\"lat\":10.66661500000000017962520360015332698822021484375,\"lng\":123.1029439999999937072061584331095218658447265625}', '2026-12-10 23:16:42', 11, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblField`
--

CREATE TABLE `tblField` (
  `fieldId` int(11) NOT NULL,
  `clientId` int(11) DEFAULT NULL,
  `farmName` varchar(150) NOT NULL,
  `fieldNum` varchar(50) NOT NULL,
  `fieldLocation` varchar(255) DEFAULT NULL,
  `fieldArea` decimal(10,2) DEFAULT NULL,
  `cropTypeId` int(11) DEFAULT NULL,
  `fieldVariety` varchar(100) DEFAULT NULL,
  `cropStage` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`cropStage`)),
  `datePlanted` date DEFAULT NULL,
  `estimatedHarvestDate` date DEFAULT NULL,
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
-- Dumping data for table `tblField`
--

INSERT INTO `tblField` (`fieldId`, `clientId`, `farmName`, `fieldNum`, `fieldLocation`, `fieldArea`, `cropTypeId`, `fieldVariety`, `cropStage`, `datePlanted`, `estimatedHarvestDate`, `newPlant`, `fieldStatus`, `mapVertex`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(3, 1, 'Hacienda Balatong', 'A1', 'Cabatangan, City Of Talisay, Negros Occidental', 4.00, 2, 'VMC 86-550', '{\"stage\":\"Growing\",\"cropYear\":\"2001-09-05\"}', '2001-07-17', '2001-07-17', 1, 'Active', '[[10.6675666887658255888027269975282251834869384765625,123.10270814993469912224099971354007720947265625],[10.665552889354643184560700319707393646240234375,123.10255229601852988707832992076873779296875],[10.665494900168898340098166954703629016876220703125,123.10425836246935205053887329995632171630859375],[10.66727674464598152326288982294499874114990234375,123.10443002899575049013947136700153350830078125]]', '2026-12-06 01:55:15', NULL, '2026-12-07 19:41:28', 11, NULL, NULL, 0),
(4, 1, 'Hacienda Balatong', 'A2', 'Cabatangan, City Of Talisay, Negros Occidental, Region VI (Western Visayas)', 5.00, 2, 'VMC 86-550', '{\"stage\":\"Germination\",\"cropYear\":\"2026-12-12\"}', '2027-02-12', '2027-02-12', 1, 'Active', '[[10.6672741087890745603772302274592220783233642578125,123.1044298397542178236108156852424144744873046875],[10.665494900168898340098166954703629016876220703125,123.1042608625173357950188801623880863189697265625],[10.6652945738058324565145085216499865055084228515625,123.106699014327972463433980010449886322021484375],[10.666876094134646990596593241207301616668701171875,123.106811669681292187306098639965057373046875]]', '2026-12-07 19:15:10', NULL, '2026-12-07 19:41:45', 11, NULL, NULL, 0),
(6, 1, 'Hacienda Balatong', 'A3', 'Cabatangan, City Of Talisay, Negros Occidental, Region VI (Western Visayas)', 3.00, 13, 'Sample', '{\"stage\":\"Sample\",\"ratoon\":\"1\",\"cropYear\":\"2017-2018\"}', '2026-12-25', '2026-12-31', 1, 'Active', NULL, '2026-12-12 22:46:44', NULL, '2026-12-12 22:51:03', 11, '2026-12-12 22:51:03', 11, 1),
(7, 1, 'Hacienda Balatong', 'A3', 'Cabatangan, City Of Talisay, Negros Occidental, Region VI (Western Visayas)', 3.00, 1, 'Sample', '{\"stage\":\"Sample1\",\"ratoon\":\"1\",\"cropYear\":\"2017-2018\"}', '2026-12-22', '2026-12-31', 1, 'Active', NULL, '2026-12-12 22:57:20', NULL, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblFieldActivity`
--

CREATE TABLE `tblFieldActivity` (
  `activityId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL DEFAULT 0,
  `activityType` varchar(120) NOT NULL,
  `farmName` varchar(150) DEFAULT NULL,
  `fieldId` int(11) DEFAULT NULL,
  `activityDate` date DEFAULT NULL,
  `areaCovered` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `inputStocks` longtext DEFAULT NULL,
  `equipmentIds` longtext DEFAULT NULL,
  `leadBy` varchar(150) DEFAULT NULL,
  `crewId` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblFieldActivity`
--

INSERT INTO `tblFieldActivity` (`activityId`, `clientId`, `activityType`, `farmName`, `fieldId`, `activityDate`, `areaCovered`, `status`, `inputStocks`, `equipmentIds`, `leadBy`, `crewId`, `remarks`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 1, 'Land Preparation', 'Hacienda Balatong', 3, '2026-12-14', 4.00, 'Completed', '[{\"inventoryId\":11,\"qty\":2}]', '[3]', 'Ronald Tangguan', 1, 'N/A', '2026-12-13 00:07:05', 11, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblFieldDetails`
--

CREATE TABLE `tblFieldDetails` (
  `fieldDetailsId` int(11) NOT NULL,
  `fieldId` int(11) NOT NULL,
  `fieldManager` varchar(150) DEFAULT NULL,
  `soilType` varchar(100) DEFAULT NULL,
  `IrrigationStatus` varchar(100) NOT NULL DEFAULT 'None',
  `farmLong` decimal(10,7) DEFAULT NULL,
  `farmLat` decimal(10,7) DEFAULT NULL,
  `farmAttachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`farmAttachments`)),
  `remarksObservation` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblFieldDetails`
--

INSERT INTO `tblFieldDetails` (`fieldDetailsId`, `fieldId`, `fieldManager`, `soilType`, `IrrigationStatus`, `farmLong`, `farmLat`, `farmAttachments`, `remarksObservation`) VALUES
(3, 3, 'Ronald Tangguan', 'Loam', 'Irrigated', 123.1054170, 10.6700170, '[\"12026120519352611.jpeg\",\"22026120519352611.png\",\"32026120519352611.png\",\"42026120519352611.jpeg\"]', 'N/A'),
(4, 4, 'Ronald Tangguan', 'Clay Loam', 'Rainfed', 123.1054170, 10.6700170, '[\"12026120719151011.png\",\"22026120719151011.jpeg\",\"32026120719151011.png\",\"42026120719151011.png\"]', 'N/A'),
(5, 6, 'Ronald Tangguan', NULL, 'None', 123.1029440, 10.6666150, '[\"12026121222464411.webp\",\"22026121222464411.jpeg\",\"32026121222464411.jpeg\",\"42026121222464411.jpg\"]', 'Sample'),
(6, 7, 'Ronald Tangguan', 'Loam', 'Sprinkler', 123.1029440, 10.6666150, '[\"12026121222572011.jpeg\",\"22026121222572011.jpeg\",\"32026121222572011.png\",\"42026121222572011.png\"]', 'N/A');

-- --------------------------------------------------------

--
-- Table structure for table `tblInventory`
--

CREATE TABLE `tblInventory` (
  `inventoryId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL,
  `inventoryNumber` varchar(30) NOT NULL,
  `category` enum('Tractors & Fleet','Implements','Spare Parts','Warehouse Stock') NOT NULL,
  `itemName` varchar(150) NOT NULL,
  `codeNumber` varchar(100) DEFAULT NULL,
  `locationType` enum('farm','bodega') NOT NULL DEFAULT 'farm',
  `mainId` int(11) DEFAULT NULL,
  `quantity` decimal(12,2) NOT NULL DEFAULT 1.00,
  `unitCost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reorderPoint` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `extraDetails` longtext DEFAULT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `dateModified` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `modifiedBy` int(11) DEFAULT NULL,
  `dateDeleted` datetime DEFAULT NULL,
  `deletedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblInventory`
--

INSERT INTO `tblInventory` (`inventoryId`, `clientId`, `inventoryNumber`, `category`, `itemName`, `codeNumber`, `locationType`, `mainId`, `quantity`, `unitCost`, `reorderPoint`, `status`, `notes`, `extraDetails`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, 1, 'FLT-001', 'Tractors & Fleet', 'John Deere 5075E Utility Tractor', 'PLT-4821 / JD5075E-992', 'farm', 1, 1.00, 2450000.00, NULL, 'Operational', '75 HP 4WD turbo diesel utility tractor for primary land prep.', '{\"currentMeter\":\"1,428 hrs\",\"nextServiceTrigger\":\"1,500 hrs\"}', '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(2, 1, 'FLT-002', 'Tractors & Fleet', 'Kubota M9540 Sugarcane Tractor', 'PLT-7730 / KB9540-418', 'farm', 1, 1.00, 2850000.00, NULL, 'Operational', '95 HP high-clearance tractor for furrowing and cultivation.', '{\"currentMeter\":\"2,110 hrs\",\"nextServiceTrigger\":\"2,250 hrs\"}', '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(3, 1, 'FLT-003', 'Tractors & Fleet', 'Isuzu Giga 10-Wheeler Cane Hauler', 'NGA-8842', 'bodega', 1, 1.00, 3200000.00, NULL, 'Under Maintenance', 'Heavy cane hauling truck; undergoing brake and clutch service.', '{\"currentMeter\":\"48,920 km\",\"nextServiceTrigger\":\"50,000 km\"}', '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(4, 1, 'FLT-004', 'Tractors & Fleet', 'Case IH Austoft 8000 Cane Harvester', 'SN-AUST8000-104', 'farm', 1, 1.00, 8900000.00, NULL, 'Idle / Standby', 'Mechanical billet harvester on standby for milling season.', '{\"currentMeter\":\"3,340 hrs\",\"nextServiceTrigger\":\"3,500 hrs\"}', '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(5, 1, 'IMP-001', 'Implements', '3-Disc Heavy Duty Disc Plow', 'IMP-DP3-0094', 'farm', 1, 1.00, 185000.00, NULL, 'Ready / Available', '26-inch boron steel discs for deep primary plowing.', '{\"compatibleTractor\":\"75–90 HP • Cat II 3-Point Hitch\",\"nextServiceTrigger\":\"Every 150 Hectares\"}', '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(6, 1, 'IMP-002', 'Implements', '24-Disc Trailing Offset Harrow', 'IMP-OH24-0112', 'farm', 1, 1.00, 265000.00, NULL, 'In Use', 'Heavy-duty harrow for clod breaking and seedbed leveling.', '{\"compatibleTractor\":\"100–130 HP • Cat II/III 3-Point Hitch\",\"nextServiceTrigger\":\"Every 200 Hectares\"}', '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(7, 1, 'IMP-003', 'Implements', 'Mechanical Fertilizer Spreader (600kg)', 'IMP-FS600-0031', 'bodega', 1, 1.00, 145000.00, NULL, 'Ready / Available', 'PTO-driven twin-disc broadcast spreader for basal & top-dress.', '{\"compatibleTractor\":\"45–60 HP • Cat I 3-Point Hitch\",\"nextServiceTrigger\":\"Quarterly\"}', '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(8, 1, 'IMP-004', 'Implements', '3-Row Sugarcane Furrower & Subsoiler', 'IMP-FR3-0067', 'bodega', 1, 1.00, 210000.00, NULL, 'Under Repair', 'Replacing worn ripper shanks and shear bolts.', '{\"compatibleTractor\":\"75–90 HP • Cat II 3-Point Hitch\",\"nextServiceTrigger\":\"Pre-Season\"}', '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(9, 1, 'PRT-001', 'Spare Parts', 'Primary Fuel & Hydraulic Filter Kit', 'JD-RE504836', 'bodega', 1, 24.00, 3850.00, 6, 'In Stock', 'Fits John Deere 5075E & 5090E tractors; replace every 500 hrs.', NULL, '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(10, 1, 'PRT-002', 'Spare Parts', 'Hydraulic Hose Assembly (3/4\" High-Pressure)', 'HYD-34-4000PSI', 'bodega', 1, 5.00, 2450.00, 10, 'Low Stock', 'Crimped JIC fittings for harvester and loader lines.', NULL, '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(11, 1, 'PRT-003', 'Spare Parts', '26\" Boron Steel Disc Harrow Blade', 'BLD-26B-881', 'bodega', 1, 16.00, 4200.00, 8, 'In Stock', 'Notched heavy-duty replacement discs for offset harrow.', NULL, '2026-12-08 20:44:53', 4, '2026-12-13 00:07:05', 11, NULL, NULL, 0),
(12, 1, 'PRT-004', 'Spare Parts', 'PTO Universal Joint Cross Bearing Kit', 'PTO-UJ-550', 'bodega', 1, 3.00, 1950.00, 6, 'Low Stock', 'Fits Cat II implement PTO shafts and fertilizer spreaders.', NULL, '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(13, 1, 'WH-001', 'Warehouse Stock', 'Urea 46-0-0 Fertilizer (50kg Bag)', 'FPA-1-1IF-2094', 'bodega', 1, 450.00, 1680.00, 100, 'In Stock', 'Store on wooden pallets away from moisture.', NULL, '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(14, 1, 'WH-002', 'Warehouse Stock', 'Complete 14-14-14 NPK Fertilizer (50kg Bag)', 'FPA-1-1IF-3108', 'bodega', 1, 320.00, 1750.00, 80, 'In Stock', 'Basal and side-dress sugarcane fertilizer.', NULL, '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(15, 1, 'WH-003', 'Warehouse Stock', 'Glyphosate 480 SL Herbicide (20L Carboy)', 'FPA-422-119', 'bodega', 1, 14.00, 5400.00, 20, 'Low Stock', 'Pre-plant and inter-row weed control; keep locked in chem bay.', NULL, '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0),
(16, 1, 'WH-004', 'Warehouse Stock', 'Bulk Industrial Diesel Fuel (Liters)', 'FUEL-TANK-A26', 'bodega', 1, 12400.00, 60.00, 3000, 'In Stock', 'Main fuel depot tank for tractors, trucks, and harvesters.', NULL, '2026-12-08 20:44:53', 4, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblInventoryAudit`
--

CREATE TABLE `tblInventoryAudit` (
  `auditId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL,
  `inventoryId` int(11) NOT NULL,
  `locationType` enum('farm','bodega') NOT NULL DEFAULT 'bodega',
  `mainId` int(11) DEFAULT NULL,
  `systemQty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `actualQty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `varianceQty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `varianceValue` decimal(12,2) NOT NULL DEFAULT 0.00,
  `varianceCause` varchar(150) DEFAULT NULL,
  `auditDate` date DEFAULT NULL,
  `inspectedBy` varchar(150) DEFAULT NULL,
  `auditRemarks` text DEFAULT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblInventoryRunning`
--

CREATE TABLE `tblInventoryRunning` (
  `runningId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL,
  `inventoryId` int(11) NOT NULL,
  `locationType` enum('farm','bodega') NOT NULL DEFAULT 'bodega',
  `mainId` int(11) DEFAULT NULL,
  `movementType` enum('ADD','REDUCE') NOT NULL,
  `referenceType` enum('INITIAL','RESTOCK','TRANSFER_OUT','TRANSFER_IN','AUDIT','USAGE') NOT NULL,
  `referenceId` int(11) DEFAULT NULL,
  `quantity` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balanceBefore` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balanceAfter` decimal(12,2) NOT NULL DEFAULT 0.00,
  `remarks` text DEFAULT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblInventoryRunning`
--

INSERT INTO `tblInventoryRunning` (`runningId`, `clientId`, `inventoryId`, `locationType`, `mainId`, `movementType`, `referenceType`, `referenceId`, `quantity`, `balanceBefore`, `balanceAfter`, `remarks`, `dateAdded`, `addedBy`) VALUES
(1, 1, 1, 'farm', 1, 'ADD', 'INITIAL', NULL, 1.00, 0.00, 1.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(2, 1, 2, 'farm', 1, 'ADD', 'INITIAL', NULL, 1.00, 0.00, 1.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(3, 1, 3, 'bodega', 1, 'ADD', 'INITIAL', NULL, 1.00, 0.00, 1.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(4, 1, 4, 'farm', 1, 'ADD', 'INITIAL', NULL, 1.00, 0.00, 1.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(5, 1, 5, 'farm', 1, 'ADD', 'INITIAL', NULL, 1.00, 0.00, 1.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(6, 1, 6, 'farm', 1, 'ADD', 'INITIAL', NULL, 1.00, 0.00, 1.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(7, 1, 7, 'bodega', 1, 'ADD', 'INITIAL', NULL, 1.00, 0.00, 1.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(8, 1, 8, 'bodega', 1, 'ADD', 'INITIAL', NULL, 1.00, 0.00, 1.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(9, 1, 9, 'bodega', 1, 'ADD', 'INITIAL', NULL, 24.00, 0.00, 24.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(10, 1, 10, 'bodega', 1, 'ADD', 'INITIAL', NULL, 5.00, 0.00, 5.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(11, 1, 11, 'bodega', 1, 'ADD', 'INITIAL', NULL, 18.00, 0.00, 18.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(12, 1, 12, 'bodega', 1, 'ADD', 'INITIAL', NULL, 3.00, 0.00, 3.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(13, 1, 13, 'bodega', 1, 'ADD', 'INITIAL', NULL, 450.00, 0.00, 450.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(14, 1, 14, 'bodega', 1, 'ADD', 'INITIAL', NULL, 320.00, 0.00, 320.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(15, 1, 15, 'bodega', 1, 'ADD', 'INITIAL', NULL, 14.00, 0.00, 14.00, 'Initial stock entry', '2026-12-08 23:05:24', 4),
(16, 1, 16, 'bodega', 1, 'ADD', 'INITIAL', NULL, 12400.00, 0.00, 12400.00, 'Initial stock entry', '2026-12-08 23:05:24', 4);

-- --------------------------------------------------------

--
-- Table structure for table `tblInventoryTransfer`
--

CREATE TABLE `tblInventoryTransfer` (
  `transferId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL,
  `inventoryId` int(11) NOT NULL,
  `fromLocationType` enum('farm','bodega') NOT NULL DEFAULT 'farm',
  `fromMainId` int(11) DEFAULT NULL,
  `toLocationType` enum('farm','bodega') NOT NULL DEFAULT 'farm',
  `toMainId` int(11) DEFAULT NULL,
  `transferQty` decimal(12,2) NOT NULL DEFAULT 1.00,
  `meterOut` varchar(100) DEFAULT NULL,
  `receivingManager` varchar(150) DEFAULT NULL,
  `transferDate` date DEFAULT NULL,
  `transferNotes` text DEFAULT NULL,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblOperationType`
--

CREATE TABLE `tblOperationType` (
  `operationTypeId` int(11) NOT NULL,
  `clientId` int(11) NOT NULL DEFAULT 0,
  `operationTypeName` varchar(120) NOT NULL,
  `isDefault` tinyint(1) NOT NULL DEFAULT 0,
  `dateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `addedBy` int(11) DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblOperationType`
--

INSERT INTO `tblOperationType` (`operationTypeId`, `clientId`, `operationTypeName`, `isDefault`, `dateAdded`, `addedBy`, `isDeleted`) VALUES
(1, 0, 'Top-Dress Fertilizer', 1, '2026-12-13 16:20:48', NULL, 0),
(2, 0, 'Land Prep', 1, '2026-12-13 16:20:48', NULL, 0),
(3, 0, 'Planting', 1, '2026-12-13 16:20:48', NULL, 0),
(4, 0, 'Basal Fertilizer', 1, '2026-12-13 16:20:48', NULL, 0),
(5, 0, 'Weed Control', 1, '2026-12-13 16:20:48', NULL, 0),
(6, 0, 'Irrigation', 1, '2026-12-13 16:20:48', NULL, 0),
(7, 0, 'Cultivation', 1, '2026-12-13 16:20:48', NULL, 0),
(8, 0, 'Harvesting', 1, '2026-12-13 16:20:48', NULL, 0),
(9, 0, 'Ratoon Stubble Shaving', 1, '2026-12-13 16:20:48', NULL, 0);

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
(11, 1, 'Ronald', 'Tangguan', 'tangguanronald@gmail.com', '09928522244', '$2y$10$3L4FOlaoc6tLAtncIJnYgOJJfUMDQdBqSLO.MZIYlIPGa0msBfMWK', NULL, 0, NULL, 0, NULL, 0, 0, '2026-12-12 14:28:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblVariety`
--

CREATE TABLE `tblVariety` (
  `varietyId` int(11) NOT NULL,
  `clientId` int(11) DEFAULT NULL,
  `varietyName` varchar(100) NOT NULL,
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
-- Dumping data for table `tblVariety`
--

INSERT INTO `tblVariety` (`varietyId`, `clientId`, `varietyName`, `isDefault`, `dateAdded`, `addedBy`, `dateModified`, `modifiedBy`, `dateDeleted`, `deletedBy`, `isDeleted`) VALUES
(1, NULL, 'Phil 8013', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(2, NULL, 'Phil 99-1793', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(3, NULL, 'Phil 2000-2569', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(4, NULL, 'Phil 2004-1011', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(5, NULL, 'Phil 2006-2289', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(6, NULL, 'VMC 84-524', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(7, NULL, 'VMC 86-550', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(8, NULL, 'VMC 00-344', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(9, NULL, 'PSR 2009-1', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(10, NULL, 'LCP 85-384', 1, '2026-12-07 21:17:19', NULL, NULL, NULL, NULL, NULL, 0),
(11, 1, 'Sample', 0, '2026-12-12 22:45:56', 11, NULL, NULL, NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sessionToken`
--
ALTER TABLE `sessionToken`
  ADD PRIMARY KEY (`sessionTokenId`);

--
-- Indexes for table `tblBodega`
--
ALTER TABLE `tblBodega`
  ADD PRIMARY KEY (`bodegaId`),
  ADD KEY `idx_bodega_client` (`clientId`);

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
-- Indexes for table `tblCropOperation`
--
ALTER TABLE `tblCropOperation`
  ADD PRIMARY KEY (`operationId`),
  ADD KEY `idx_co_client` (`clientId`),
  ADD KEY `idx_co_start` (`targetStartDate`);

--
-- Indexes for table `tblCropStage`
--
ALTER TABLE `tblCropStage`
  ADD PRIMARY KEY (`cropStageId`),
  ADD KEY `idx_cropStage_client` (`clientId`);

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
  ADD KEY `idx_farm_client` (`clientId`);

--
-- Indexes for table `tblField`
--
ALTER TABLE `tblField`
  ADD PRIMARY KEY (`fieldId`),
  ADD KEY `idx_tblFarm_clientId` (`clientId`),
  ADD KEY `idx_tblFarm_cropTypeId` (`cropTypeId`);

--
-- Indexes for table `tblFieldActivity`
--
ALTER TABLE `tblFieldActivity`
  ADD PRIMARY KEY (`activityId`),
  ADD KEY `idx_fa_client` (`clientId`),
  ADD KEY `idx_fa_field` (`fieldId`),
  ADD KEY `idx_fa_crew` (`crewId`);

--
-- Indexes for table `tblFieldDetails`
--
ALTER TABLE `tblFieldDetails`
  ADD PRIMARY KEY (`fieldDetailsId`),
  ADD KEY `idx_tblFarmDetails_farmId` (`fieldId`);

--
-- Indexes for table `tblInventory`
--
ALTER TABLE `tblInventory`
  ADD PRIMARY KEY (`inventoryId`),
  ADD KEY `idx_inv_client` (`clientId`),
  ADD KEY `idx_inv_number` (`inventoryNumber`),
  ADD KEY `idx_inv_category` (`category`),
  ADD KEY `idx_inv_location` (`locationType`,`mainId`);

--
-- Indexes for table `tblInventoryAudit`
--
ALTER TABLE `tblInventoryAudit`
  ADD PRIMARY KEY (`auditId`),
  ADD KEY `idx_aud_client` (`clientId`),
  ADD KEY `idx_aud_inv` (`inventoryId`);

--
-- Indexes for table `tblInventoryRunning`
--
ALTER TABLE `tblInventoryRunning`
  ADD PRIMARY KEY (`runningId`),
  ADD KEY `idx_run_client` (`clientId`),
  ADD KEY `idx_run_inv` (`inventoryId`),
  ADD KEY `idx_run_loc` (`locationType`,`mainId`);

--
-- Indexes for table `tblInventoryTransfer`
--
ALTER TABLE `tblInventoryTransfer`
  ADD PRIMARY KEY (`transferId`),
  ADD KEY `idx_tr_client` (`clientId`),
  ADD KEY `idx_tr_inv` (`inventoryId`);

--
-- Indexes for table `tblOperationType`
--
ALTER TABLE `tblOperationType`
  ADD PRIMARY KEY (`operationTypeId`),
  ADD KEY `idx_ot_client` (`clientId`);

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
-- Indexes for table `tblVariety`
--
ALTER TABLE `tblVariety`
  ADD PRIMARY KEY (`varietyId`),
  ADD KEY `idx_variety_client` (`clientId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sessionToken`
--
ALTER TABLE `sessionToken`
  MODIFY `sessionTokenId` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tblBodega`
--
ALTER TABLE `tblBodega`
  MODIFY `bodegaId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
-- AUTO_INCREMENT for table `tblCropOperation`
--
ALTER TABLE `tblCropOperation`
  MODIFY `operationId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblCropStage`
--
ALTER TABLE `tblCropStage`
  MODIFY `cropStageId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblCropType`
--
ALTER TABLE `tblCropType`
  MODIFY `cropTypeId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
  MODIFY `farmId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblField`
--
ALTER TABLE `tblField`
  MODIFY `fieldId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tblFieldActivity`
--
ALTER TABLE `tblFieldActivity`
  MODIFY `activityId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblFieldDetails`
--
ALTER TABLE `tblFieldDetails`
  MODIFY `fieldDetailsId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblInventory`
--
ALTER TABLE `tblInventory`
  MODIFY `inventoryId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblInventoryAudit`
--
ALTER TABLE `tblInventoryAudit`
  MODIFY `auditId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblInventoryRunning`
--
ALTER TABLE `tblInventoryRunning`
  MODIFY `runningId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblInventoryTransfer`
--
ALTER TABLE `tblInventoryTransfer`
  MODIFY `transferId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblOperationType`
--
ALTER TABLE `tblOperationType`
  MODIFY `operationTypeId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
-- AUTO_INCREMENT for table `tblVariety`
--
ALTER TABLE `tblVariety`
  MODIFY `varietyId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
