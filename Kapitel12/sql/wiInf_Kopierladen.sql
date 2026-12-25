-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Erstellungszeit: 22. Dez 2026 um 15:31
-- Server-Version: 8.0.46-0ubuntu0.24.04.5
-- PHP-Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Datenbank: `wiInf_Kopierladen`
--
CREATE DATABASE IF NOT EXISTS `wiInf_Kopierladen` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `wiInf_Kopierladen`;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Kunde`
--

DROP TABLE IF EXISTS `Kunde`;
CREATE TABLE `Kunde` (
  `KundeNr` int NOT NULL,
  `Name` varchar(50) NOT NULL DEFAULT '',
  `Rabatt` double NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Daten für Tabelle `Kunde`
--

INSERT INTO `Kunde` (`KundeNr`, `Name`, `Rabatt`) VALUES
(1, 'Mustermann', 20),
(2, 'Meier', 10);

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `Kunde`
--
ALTER TABLE `Kunde`
  ADD PRIMARY KEY (`KundeNr`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `Kunde`
--
ALTER TABLE `Kunde`
  MODIFY `KundeNr` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

