-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Εξυπηρετητής: 127.0.0.1
-- Χρόνος δημιουργίας: 04 Απρ 2026 στις 15:53:31
-- Έκδοση διακομιστή: 10.4.32-MariaDB
-- Έκδοση PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `koureiodb`
--

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `about`
--

CREATE TABLE `about` (
  `title` varchar(50) DEFAULT NULL,
  `text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `about`
--

INSERT INTO `about` (`title`, `text`) VALUES
('About Us', 'Ace of Fades is an oldschool barbershop inspired by the classic neighborhood barbers of the past – a place with real atmosphere, good conversation, and razor-sharp cuts. This isn’t a quick in-and-out salon. We take our time, listen to what you want, and make sure you leave feeling fresh, confident, and taken care of, just like back in the day.  In the chair, you’ll find traditional men’s cuts, hard parts, slick backs, oldschool styles, classic hot towel shaves, and proper beard grooming. We mix time‑tested techniques with quality products and a steady hand, so your haircut not only looks sharp when you stand up, but holds its shape until your next visit.  Ace of Fades isn’t just another barbershop – it’s a hangout. A spot where you can grab a coffee, talk, listen to good music, and feel like you belong. If you miss the vibe of the authentic, traditional barbershop, your seat is waiting at our chair.');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `calendar`
--

CREATE TABLE `calendar` (
  `calendar_id` int(11) NOT NULL,
  `dates` varchar(50) DEFAULT NULL,
  `hours` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `calendar`
--

INSERT INTO `calendar` (`calendar_id`, `dates`, `hours`) VALUES
(1, 'Monday', '8:00-12:00 & 5:00-7:00'),
(2, 'Tuesday', '8:00-12:00 & 5:00-7:00'),
(3, 'Wednesday', '8:00-12:00 & 5:00-7:00'),
(4, 'Thursday', '8:00-12:00 & 5:00-7:00'),
(5, 'Friday', '8:00-12:00 & 5:00-7:00'),
(6, 'Saturday', '8:00-12:00 & 5:00-7:00');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `contact`
--

CREATE TABLE `contact` (
  `contact_id` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Ευρετήρια για άχρηστους πίνακες
--

--
-- Ευρετήρια για πίνακα `calendar`
--
ALTER TABLE `calendar`
  ADD PRIMARY KEY (`calendar_id`),
  ADD UNIQUE KEY `dates` (`dates`);

--
-- Ευρετήρια για πίνακα `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`contact_id`);

--
-- AUTO_INCREMENT για άχρηστους πίνακες
--

--
-- AUTO_INCREMENT για πίνακα `calendar`
--
ALTER TABLE `calendar`
  MODIFY `calendar_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3140;

--
-- AUTO_INCREMENT για πίνακα `contact`
--
ALTER TABLE `contact`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
