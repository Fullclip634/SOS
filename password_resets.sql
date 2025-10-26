CREATE TABLE IF NOT EXISTS `password_resets` (
  `ResetID` int(11) NOT NULL AUTO_INCREMENT,
  `UserID` int(11) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `VerificationCode` varchar(6) NOT NULL,
  `ExpiryTime` datetime NOT NULL,
  `Used` tinyint(1) NOT NULL DEFAULT 0,
  `CreatedAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ResetID`),
  KEY `UserID` (`UserID`),
  KEY `Email` (`Email`),
  CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; 