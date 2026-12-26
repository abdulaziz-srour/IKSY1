-- Original vom Hochschulserver (Export vom 25.12.2026) fuer Aufgabe 12.1 bis 12.3 und 13.1.
-- Die Zeilen ganz unten sind zum Testen ergaenzt und stehen nicht im Original.
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `wiInf_Projekt` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `wiInf_Projekt`;

DROP TABLE IF EXISTS `Projektart`;
CREATE TABLE `Projektart` (
  `ProjektartNr` int(11) NOT NULL AUTO_INCREMENT,
  `Bezeichnung` varchar(255) NOT NULL,
  PRIMARY KEY (`ProjektartNr`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `Projektart` (`ProjektartNr`, `Bezeichnung`) VALUES
(1, 'Entwicklungsprojekt'),
(2, 'Marketingprojekt');

DROP TABLE IF EXISTS `Projekt`;
CREATE TABLE `Projekt` (
  `ProjektNr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `Bezeichnung` varchar(255) NOT NULL,
  `ProjektartNr` int(10) UNSIGNED NOT NULL,
  `AufwandTage` tinyint(3) UNSIGNED NOT NULL,
  PRIMARY KEY (`ProjektNr`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `Projekt` (`ProjektNr`, `Bezeichnung`, `ProjektartNr`, `AufwandTage`) VALUES
(1, 'Restrukturierung der Website', 1, 25),
(2, 'Onlinekampagne', 2, 4),
(3, 'Marktanalyse', 2, 10),
(4, 'Restrukturierung Adressdatenbank', 1, 5);

DROP TABLE IF EXISTS `Umsatz`;
CREATE TABLE `Umsatz` (
  `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `Monat` varchar(15) NOT NULL,
  `Erloes` double NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `Umsatz` (`ID`, `Monat`, `Erloes`) VALUES
(1, 'Januar', 155202),
(2, 'Februar', 232214),
(3, 'März', 127482),
(4, 'April', 167872),
(5, 'Mai', 232956),
(6, 'Juni', 233898),
(7, 'Juli', 241287),
(8, 'August', 237472),
(9, 'September', 257892),
(10, 'Oktober', 242800),
(11, 'November', 231728),
(12, 'Dezember', 203872);

-- Zum Testen ergaenzt: Apostroph (escape), HTML-Tags (htmlentities), Umlaut (PDF)
INSERT INTO `Projektart` (`ProjektartNr`, `Bezeichnung`) VALUES
(3, 'Let\'s Learn');

INSERT INTO `Projekt` (`ProjektNr`, `Bezeichnung`, `ProjektartNr`, `AufwandTage`) VALUES
(5, 'Umzug <b>Rechenzentrum</b>', 2, 15),
(6, 'Git für Einsteiger', 3, 3);
