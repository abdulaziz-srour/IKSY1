-- Nachgebaut nach Skript S. 138, 141 und 146.
-- Im Skript heisst die Datenbank IKSYVorlesung, hier mit wiInf_ davor,
-- weil der Benutzer wiInf nur solche Datenbanken anlegen darf.
-- Raumnummern und Namen stehen so im Skript, Kapazitaet ist ueberall 0.
-- Passwoerter: admin/admin123, Meyer/frank123, Schmid/sabine123 (nur zum Ueben)
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `wiInf_IKSYVorlesung` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `wiInf_IKSYVorlesung`;

DROP TABLE IF EXISTS `Raum`;
CREATE TABLE `Raum` (
  `RaumNr` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(11) NOT NULL,
  `Kapazitaet` int NOT NULL DEFAULT 0,
  `Planbar` tinyint NOT NULL DEFAULT 1,
  PRIMARY KEY (`RaumNr`)
);

INSERT INTO `Raum` (`RaumNr`, `Name`) VALUES
(1, 'AW 01-36'),
(2, 'AW 01-37'),
(3, 'AW 0-38'),
(4, 'AW 0-39'),
(5, 'AW 1-39'),
(6, 'AW 1-40'),
(7, 'AW 1-41'),
(8, 'AW 2-33'),
(9, 'AW 2-34'),
(10, 'AW 2-35'),
(11, 'AW 3-33'),
(35, 'RUB ND 2-99'),
(13, 'AW 3-35'),
(14, 'AW 4-23'),
(15, 'AW 4-24'),
(16, 'AW 4-25'),
(17, 'AW 5-24'),
(18, 'AW 5-26'),
(19, 'H 6'),
(20, 'H 7'),
(21, 'AW 1-26'),
(22, 'NN'),
(23, 'C4-07'),
(24, 'C3-12'),
(25, 'C3-13'),
(26, 'C2-15'),
(27, 'AW 0-36'),
(28, 'RUB H-ZO 50'),
(29, 'H 4'),
(30, 'RUB H-GB 20'),
(31, 'RUB H-ZO 80'),
(32, 'H 1'),
(33, 'AW 01-30'),
(34, 'RUB H-ZO 60'),
(36, 'AW 01-39'),
(37, 'AW 01-36/37'),
(38, 'H 5');

DROP TABLE IF EXISTS `User`;
CREATE TABLE `User` (
  `UserId` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) NOT NULL DEFAULT '',
  `Vorname` varchar(50) NOT NULL DEFAULT '',
  `Username` varchar(50) NOT NULL,
  `Passwort` varchar(32) NOT NULL,
  `PasswortNeu` varchar(255) NOT NULL,
  PRIMARY KEY (`UserId`)
);

INSERT INTO `User` (`UserId`, `Name`, `Vorname`, `Username`, `Passwort`, `PasswortNeu`) VALUES
(1, 'admin', 'admin', 'admin', md5('admin123'), '$2y$10$vLJ4pjNhlthWxaKnCWnzAOYDb09i8e9XoQ5Pr.OIn9sNNGtPFYxI2'),
(2, 'Meyer', 'Frank', 'Meyer', md5('frank123'), '$2y$10$6ep0rqkO/jgTSfZJeXb.LupYVOz.wPBwJ0u5h5oZ2vgWEaKbbcfsK'),
(3, 'Schmid', 'Sabine', 'Schmid', md5('sabine123'), '$2y$10$iM1lGMoC1.gMLGVtE7aA9.UO7aL5kn6pd2HVDfiryuSM15hcFJMCK');
