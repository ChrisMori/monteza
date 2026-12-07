SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `sessionToken` (
  `sessionTokenId` int(100) UNSIGNED NOT NULL,
  `userId` int(100) NOT NULL DEFAULT 0,
  `tokenHashed` varchar(50) DEFAULT NULL,
  `expirationDate` varchar(50) DEFAULT NULL,
  `dateAdded` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

ALTER TABLE `sessionToken`
  ADD PRIMARY KEY (`sessionTokenId`);

ALTER TABLE `sessionToken`
  MODIFY `sessionTokenId` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;
