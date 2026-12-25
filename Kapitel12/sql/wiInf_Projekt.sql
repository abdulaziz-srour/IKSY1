-- Nachgebaut fuer Aufgabe 12.1, 12.2 und 13.1.
-- Tabellen und Spalten wie in der Musterloesung, die Daten sind ausgedacht.
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `wiInf_Projekt` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `wiInf_Projekt`;

DROP TABLE IF EXISTS `Projekt`;
DROP TABLE IF EXISTS `Projektart`;

CREATE TABLE `Projektart` (
  `ProjektartNr` int NOT NULL AUTO_INCREMENT,
  `Bezeichnung` varchar(50) NOT NULL,
  PRIMARY KEY (`ProjektartNr`)
);

INSERT INTO `Projektart` (`ProjektartNr`, `Bezeichnung`) VALUES
(1, 'Softwareentwicklung'),
(2, 'Beratung'),
(3, 'Schulung'),
(4, 'Let\'s Learn');

CREATE TABLE `Projekt` (
  `ProjektNr` int NOT NULL AUTO_INCREMENT,
  `Bezeichnung` varchar(100) NOT NULL,
  `ProjektartNr` int NOT NULL,
  `AufwandTage` int NOT NULL,
  PRIMARY KEY (`ProjektNr`)
);

INSERT INTO `Projekt` (`ProjektNr`, `Bezeichnung`, `ProjektartNr`, `AufwandTage`) VALUES
(1, 'Webshop für Fahrräder', 1, 25),
(2, 'Einführung ERP-System', 2, 40),
(3, 'Excel-Grundkurs', 3, 2),
(4, 'Kassen-App', 1, 10),
(5, 'IT-Sicherheitskonzept', 2, 9),
(6, 'Umzug <b>Rechenzentrum</b>', 2, 15),
(7, 'Git für Einsteiger', 4, 3);
