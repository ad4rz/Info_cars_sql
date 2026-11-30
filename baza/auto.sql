-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Czas generowania: 13 Gru 2022, 13:49
-- Wersja serwera: 10.4.22-MariaDB
-- Wersja PHP: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Baza danych: `auto`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `klasa`
--

CREATE TABLE `klasa` (
  `id_klasa` int(11) NOT NULL,
  `rodzaj` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `klasa`
--

INSERT INTO `klasa` (`id_klasa`, `rodzaj`) VALUES
(1, 'Budżetowa'),
(2, 'Średnia'),
(3, 'Premium'),
(4, 'Luksusowa');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `koncern`
--

CREATE TABLE `koncern` (
  `id_koncern` int(11) NOT NULL,
  `Nazwa` varchar(45) COLLATE utf8_polish_ci DEFAULT NULL,
  `Siedziba` varchar(45) COLLATE utf8_polish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Zrzut danych tabeli `koncern`
--

INSERT INTO `koncern` (`id_koncern`, `Nazwa`, `Siedziba`) VALUES
(1, 'Volkswagen AG', 'Niemcy'),
(2, 'Stellantis', 'Holandia'),
(3, 'BMW AG', 'Niemcy'),
(4, 'Hyundai Motor Group', 'Korea Południowa'),
(5, 'Renault-Nissan-Mitsubishi', NULL),
(6, 'Toyota Motor Corporation', 'Japonia'),
(7, 'Mercedes-Benz Group AG', 'Niemcy'),
(8, 'Tata Motors Limited', 'Indie'),
(9, 'General Motors Company', 'USA'),
(10, 'Ford Motor Company', 'USA'),
(11, 'Tesla', 'USA'),
(12, 'Cupra', 'Hiszpania'),
(13, 'Cupra', 'Hiszpania');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `marka`
--

CREATE TABLE `marka` (
  `id_marka` int(11) NOT NULL,
  `id_koncern` int(11) DEFAULT NULL,
  `nazwa` varchar(45) DEFAULT NULL,
  `id_klasa` int(11) DEFAULT NULL,
  `siedziba` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `marka`
--

INSERT INTO `marka` (`id_marka`, `id_koncern`, `nazwa`, `id_klasa`, `siedziba`) VALUES
(1, 1, 'Volkswagen', 2, 'Niemcy'),
(2, 1, 'Audi', 3, 'Niemcy'),
(3, 1, 'Skoda', 1, 'Czechy'),
(4, 2, 'Citroen', 2, 'Francja'),
(5, 2, 'Peugeot', 2, 'Francja'),
(6, 3, 'BMW', 3, 'Niemcy'),
(7, 3, 'Mini', 3, 'Wielka Brytania'),
(8, 3, 'Rolls-Royce', 4, 'Wielka Brytania'),
(9, 4, 'Hyundai', 2, 'Korea Południowa'),
(10, 4, 'Kia', 2, 'Korea Południowa'),
(11, 4, 'Genesis', 3, 'Korea Południowa'),
(12, 5, 'Renault', 2, 'Francja'),
(13, 5, 'Nissan', 2, 'Japonia'),
(14, 5, 'Dacia', 1, 'Rumunia'),
(15, 6, 'Toyota', 2, 'Japonia'),
(16, 6, 'Lexus', 3, 'Japonia'),
(17, 7, 'Mercedes-Benz', 3, 'Niemcy'),
(18, 8, 'Jaguar', 3, 'Wielka Brytania'),
(19, 8, 'Land Rover', 3, 'Wielka Brytania'),
(20, 9, 'Cadillac', 3, 'USA'),
(21, 9, 'Chevrolet', 2, 'USA'),
(22, 10, 'Ford', 2, 'USA'),
(23, 10, 'Lincoln', 3, 'USA'),
(26, NULL, 'Cupra', NULL, 'Hiszpania'),
(27, NULL, 'Cupra', NULL, 'Hiszpania'),
(28, NULL, 'Cupra', NULL, 'Hiszpania'),
(29, NULL, 'Cupra', NULL, 'Hiszpania'),
(30, NULL, 'Cupra', NULL, 'Hiszpania'),
(31, 3, 'as', 1, 'as'),
(32, 2, 'Alpine', 3, 'Francja');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `model`
--

CREATE TABLE `model` (
  `id_model` int(11) NOT NULL,
  `id_marka` int(11) NOT NULL,
  `nazwa` varchar(45) NOT NULL,
  `id_segment` int(11) DEFAULT NULL,
  `id_silnik` int(11) DEFAULT NULL,
  `id_skrzynia` int(11) DEFAULT NULL,
  `id_platforma` int(11) DEFAULT NULL,
  `id_klasa` int(11) DEFAULT NULL,
  `rocznik` int(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `model`
--

INSERT INTO `model` (`id_model`, `id_marka`, `nazwa`, `id_segment`, `id_silnik`, `id_skrzynia`, `id_platforma`, `id_klasa`, `rocznik`) VALUES
(1, 8, 'Phantom', 2, 22, 1, 5, 4, 2021),
(2, 1, 'Golf', 1, 1, 1, 1, 2, 2022),
(3, 1, 'Golf', 1, 3, 2, 1, 2, 2018),
(4, 1, 'Tiguan', 5, 1, 1, 1, 2, 2017),
(5, 1, 'Passat', 2, 4, 1, 1, 2, 2014),
(6, 1, 'Passat', 3, 2, 1, 1, 2, 2015),
(7, 1, 'Touareg', 5, 5, 1, 2, 3, 2019),
(8, 2, 'A4', 2, 1, 2, 1, 3, 2016),
(9, 2, 'A5', 6, 1, 1, 1, 3, 2018),
(10, 2, 'RS6', 3, 5, 1, 2, 3, 2020),
(11, 3, 'Superb', 3, 4, 1, 1, 2, 2015),
(12, 3, 'Fabia', 1, 1, 1, 1, 1, 2021),
(13, 5, '308', 1, 6, 2, 11, 2, 2023),
(14, 4, 'DS7', 5, 6, 1, 11, 3, 2019),
(15, 4, 'C3', 1, 7, 2, 12, 1, 2017),
(16, 6, 'Seria 5', 2, 9, 1, 4, 3, 2018),
(17, 6, 'Seria 5', 3, 9, 2, 4, 3, 2017),
(18, 6, 'X5', 5, 9, 1, 4, 3, 2019),
(19, 6, 'Seria 1', 1, 10, 1, 3, 3, 2020),
(20, 7, 'One', 1, 10, 1, 3, 3, 2014),
(21, 9, 'Tuscon', 5, 11, 2, 13, 2, 2022),
(1113, 21, 'Camaro', 6, 21, 1, 19, 2, 2010),
(1114, 5, '308', 1, 13, 2, 11, 1, 206),
(1129, 1, 'Defender', 5, 16, 1, 10, 4, 2222),
(1131, 1, 'Gold', 1, 1, 1, 1, 1, 2),
(1132, 1, 'Gold', 1, 1, 1, 1, 1, 2),
(1138, 1, '', 1, 1, 1, 1, 1, 0),
(1144, 1, '', 1, 1, 1, 1, 1, 0);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `paliwo`
--

CREATE TABLE `paliwo` (
  `id_paliwo` int(11) NOT NULL,
  `rodzaj` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `paliwo`
--

INSERT INTO `paliwo` (`id_paliwo`, `rodzaj`) VALUES
(1, 'Diesel'),
(2, 'Benzyna'),
(3, 'Elektryk'),
(4, 'Hybryda');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `platforma`
--

CREATE TABLE `platforma` (
  `id_platforma` int(11) NOT NULL,
  `id_koncern` int(11) DEFAULT NULL,
  `id_klasa` int(11) DEFAULT NULL,
  `nazwa` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `platforma`
--

INSERT INTO `platforma` (`id_platforma`, `id_koncern`, `id_klasa`, `nazwa`) VALUES
(1, 1, 2, 'MQB'),
(2, 1, 3, 'MLB'),
(3, 3, 2, 'UKL'),
(4, 3, 3, 'CLAR'),
(5, 3, 4, 'Architecture of Luxury'),
(6, 7, 3, 'MRA'),
(7, 7, 2, 'MFA'),
(8, 7, 4, 'MSA'),
(9, 8, 3, 'JLR D6a'),
(10, 8, 4, 'JLR D7a'),
(11, 2, 2, 'EMP2'),
(12, 2, 2, 'PF2'),
(13, 4, 2, 'N3'),
(14, 4, 3, 'M3'),
(15, 5, 2, 'C platform'),
(16, 6, 1, 'TNGA GA-B'),
(17, 6, 3, 'TNGA GA-K'),
(18, 6, 2, 'e-TNGA'),
(19, 9, 4, 'GMT T1XX'),
(20, 9, 2, 'E2XX'),
(21, 10, 2, 'CD4'),
(22, 10, 4, 'T3'),
(23, NULL, NULL, 'QQ'),
(24, 3, 1, 'as'),
(25, 10, 2, 'pRZYBYTEK'),
(26, 10, 2, 'pRZYBYTEK');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `segment`
--

CREATE TABLE `segment` (
  `id_segment` int(11) NOT NULL,
  `rodzaj` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `segment`
--

INSERT INTO `segment` (`id_segment`, `rodzaj`) VALUES
(1, 'Kompakt'),
(2, 'Sedan'),
(3, 'Kombi'),
(4, 'Minivan'),
(5, 'SUV'),
(6, 'Coupe'),
(7, 'Kabriolet');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `silnik`
--

CREATE TABLE `silnik` (
  `id_silnik` int(11) NOT NULL,
  `id_koncern` int(11) DEFAULT NULL,
  `kod` varchar(45) DEFAULT NULL,
  `pojemnosc` int(11) DEFAULT NULL,
  `moc_km` varchar(45) DEFAULT NULL,
  `id_paliwo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `silnik`
--

INSERT INTO `silnik` (`id_silnik`, `id_koncern`, `kod`, `pojemnosc`, `moc_km`, `id_paliwo`) VALUES
(1, 1, 'CRLB', 1968, '150', 1),
(2, 1, 'CUAA', 1968, '240', 1),
(3, 1, 'CAEA', 1984, '177', 1),
(4, 1, 'CJXA', 1984, '280', 2),
(5, 1, 'DDTA', 3993, '605', 2),
(6, 2, 'EP6FDT', 1598, '180', 4),
(7, 2, 'HN05', 1199, '130', 2),
(8, 2, 'AH02', 1997, '177', 1),
(9, 3, 'B57D30T0', 2993, '315', 1),
(10, 3, 'B48A20M1', 1998, '189', 2),
(11, 4, 'G4FP', 1591, '204', 2),
(12, 5, 'M9R', 1995, '175', 1),
(13, 5, 'K7J', 1461, '110', 1),
(14, 6, 'A25A-FXS', 2487, '220', 4),
(15, 6, 'A25A-FXS', 2487, '306', 4),
(16, 7, 'M177', 3982, '612', 2),
(17, 7, 'M274', 1991, '211', 4),
(18, 10, 'ECOBOOST', 1999, '197', 2),
(19, 8, 'AJ126', 2995, '250', 2),
(20, 9, 'ECOTEC', 6162, '420', 2),
(21, 9, 'LT2', 6162, '495', 2),
(22, 3, 'merlin', 6749, '581', 2),
(23, NULL, 'qwe', 2133, '123', 3),
(24, NULL, 'Przybytek', 2222, '69', 2),
(25, 13, 'asd', 123, '123', 2),
(26, 1, 'we', 12, '3123', 2),
(28, 3, 'B57', 2993, '333', 1);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `skrzynia_biegow`
--

CREATE TABLE `skrzynia_biegow` (
  `id_skrzynia_biegow` int(11) NOT NULL,
  `rodzaj` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `skrzynia_biegow`
--

INSERT INTO `skrzynia_biegow` (`id_skrzynia_biegow`, `rodzaj`) VALUES
(1, 'automat'),
(2, 'manual');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `klasa`
--
ALTER TABLE `klasa`
  ADD PRIMARY KEY (`id_klasa`);

--
-- Indeksy dla tabeli `koncern`
--
ALTER TABLE `koncern`
  ADD PRIMARY KEY (`id_koncern`);

--
-- Indeksy dla tabeli `marka`
--
ALTER TABLE `marka`
  ADD PRIMARY KEY (`id_marka`),
  ADD KEY `id_koncern` (`id_koncern`),
  ADD KEY `id_klasa` (`id_klasa`);

--
-- Indeksy dla tabeli `model`
--
ALTER TABLE `model`
  ADD PRIMARY KEY (`id_model`),
  ADD KEY `id_marka` (`id_marka`),
  ADD KEY `id_silnik` (`id_silnik`),
  ADD KEY `id_skrzynia` (`id_skrzynia`),
  ADD KEY `id_segment` (`id_segment`),
  ADD KEY `id_platforma` (`id_platforma`),
  ADD KEY `id_klasa` (`id_klasa`);

--
-- Indeksy dla tabeli `paliwo`
--
ALTER TABLE `paliwo`
  ADD PRIMARY KEY (`id_paliwo`);

--
-- Indeksy dla tabeli `platforma`
--
ALTER TABLE `platforma`
  ADD PRIMARY KEY (`id_platforma`),
  ADD KEY `id_klasa` (`id_klasa`),
  ADD KEY `id_koncern` (`id_koncern`);

--
-- Indeksy dla tabeli `segment`
--
ALTER TABLE `segment`
  ADD PRIMARY KEY (`id_segment`);

--
-- Indeksy dla tabeli `silnik`
--
ALTER TABLE `silnik`
  ADD PRIMARY KEY (`id_silnik`),
  ADD KEY `id_paliwo` (`id_paliwo`),
  ADD KEY `id_koncern` (`id_koncern`);

--
-- Indeksy dla tabeli `skrzynia_biegow`
--
ALTER TABLE `skrzynia_biegow`
  ADD PRIMARY KEY (`id_skrzynia_biegow`);

--
-- AUTO_INCREMENT dla zrzuconych tabel
--

--
-- AUTO_INCREMENT dla tabeli `klasa`
--
ALTER TABLE `klasa`
  MODIFY `id_klasa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT dla tabeli `koncern`
--
ALTER TABLE `koncern`
  MODIFY `id_koncern` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT dla tabeli `marka`
--
ALTER TABLE `marka`
  MODIFY `id_marka` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT dla tabeli `model`
--
ALTER TABLE `model`
  MODIFY `id_model` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1146;

--
-- AUTO_INCREMENT dla tabeli `paliwo`
--
ALTER TABLE `paliwo`
  MODIFY `id_paliwo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT dla tabeli `platforma`
--
ALTER TABLE `platforma`
  MODIFY `id_platforma` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT dla tabeli `segment`
--
ALTER TABLE `segment`
  MODIFY `id_segment` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT dla tabeli `silnik`
--
ALTER TABLE `silnik`
  MODIFY `id_silnik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT dla tabeli `skrzynia_biegow`
--
ALTER TABLE `skrzynia_biegow`
  MODIFY `id_skrzynia_biegow` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ograniczenia dla zrzutów tabel
--

--
-- Ograniczenia dla tabeli `marka`
--
ALTER TABLE `marka`
  ADD CONSTRAINT `marka_ibfk_2` FOREIGN KEY (`id_klasa`) REFERENCES `klasa` (`id_klasa`),
  ADD CONSTRAINT `marka_ibfk_3` FOREIGN KEY (`id_koncern`) REFERENCES `koncern` (`id_koncern`);

--
-- Ograniczenia dla tabeli `model`
--
ALTER TABLE `model`
  ADD CONSTRAINT `model_ibfk_1` FOREIGN KEY (`id_marka`) REFERENCES `marka` (`id_marka`),
  ADD CONSTRAINT `model_ibfk_3` FOREIGN KEY (`id_skrzynia`) REFERENCES `skrzynia_biegow` (`id_skrzynia_biegow`),
  ADD CONSTRAINT `model_ibfk_5` FOREIGN KEY (`id_platforma`) REFERENCES `platforma` (`id_platforma`),
  ADD CONSTRAINT `model_ibfk_6` FOREIGN KEY (`id_segment`) REFERENCES `segment` (`id_segment`),
  ADD CONSTRAINT `model_ibfk_7` FOREIGN KEY (`id_silnik`) REFERENCES `silnik` (`id_silnik`),
  ADD CONSTRAINT `model_ibfk_8` FOREIGN KEY (`id_klasa`) REFERENCES `klasa` (`id_klasa`);

--
-- Ograniczenia dla tabeli `platforma`
--
ALTER TABLE `platforma`
  ADD CONSTRAINT `platforma_ibfk_1` FOREIGN KEY (`id_klasa`) REFERENCES `klasa` (`id_klasa`),
  ADD CONSTRAINT `platforma_ibfk_2` FOREIGN KEY (`id_koncern`) REFERENCES `koncern` (`id_koncern`);

--
-- Ograniczenia dla tabeli `silnik`
--
ALTER TABLE `silnik`
  ADD CONSTRAINT `silnik_ibfk_3` FOREIGN KEY (`id_paliwo`) REFERENCES `paliwo` (`id_paliwo`),
  ADD CONSTRAINT `silnik_ibfk_4` FOREIGN KEY (`id_koncern`) REFERENCES `koncern` (`id_koncern`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
