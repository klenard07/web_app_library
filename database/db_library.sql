-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Εξυπηρετητής: 127.0.0.1:3306
-- Έκδοση διακομιστή: 8.4.7
-- Έκδοση PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `db_library`
--
CREATE DATABASE IF NOT EXISTS `db_library` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_library`;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE IF NOT EXISTS `books` (
  `book_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isbn` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publish_year` int DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  PRIMARY KEY (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `isbn`, `category`, `publish_year`, `status`) VALUES
(1, 'Ο Χάρι Πότερ και η Φιλοσοφική Λίθος', 'J. K. Rowling', '978-960-274-332-4', 'Φαντασία', 1998, 'borrowed'),
(2, 'Ο Χάρι Πότερ και η Φιλοσοφική Λίθος', 'J. K. Rowling', '978-960-274-332-4', 'Φαντασία', 1998, 'available'),
(3, 'Ο Χάρι Πότερ και η Κάμαρα με τα Μυστικά', 'J. K. Rowling', '978-960-274-396-6', 'Φαντασία', 1999, 'available'),
(4, 'Ο Χάρι Πότερ και ο Αιχμάλωτος του Αζκαμπάν', 'J. K. Rowling', '978-960-274-456-7', 'Φαντασία', 2000, 'reserved'),
(5, 'Ο Χάρι Πότερ και το Κύπελλο της Φωτιάς', 'J. K. Rowling', '978-960-274-514-4', 'Φαντασία', 2001, 'available'),
(6, 'Ο Χάρι Πότερ και το Τάγμα του Φοίνικα', 'J. K. Rowling', '978-960-274-734-6', 'Φαντασία', 2003, 'available'),
(7, 'Ο Χάρι Πότερ και ο Ημίαιμος Πρίγκιψ', 'J. K. Rowling', '978-960-274-926-5', 'Φαντασία', 2005, 'available'),
(8, 'Ο Χάρι Πότερ και οι Κλήροι του Θανάτου', 'J. K. Rowling', '978-960-453-270-4', 'Φαντασία', 2007, 'available'),
(9, 'Ο Μαγικός Κόσμος του Χάρι Πότερ: Ο Απόλυτος Οδηγός', 'Εκδόσεις Ψυχογιός', '978-618-01-4926-5', 'Οδηγός', 2023, 'available');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `loans`
--

DROP TABLE IF EXISTS `loans`;
CREATE TABLE IF NOT EXISTS `loans` (
  `loan_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `book_id` int NOT NULL,
  `reservation_id` int DEFAULT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  PRIMARY KEY (`loan_id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`),
  KEY `reservation_id` (`reservation_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `loans`
--

INSERT INTO `loans` (`loan_id`, `user_id`, `book_id`, `reservation_id`, `loan_date`, `due_date`, `return_date`, `status`) VALUES
(1, 1, 3, 1, '2026-12-05', '2026-12-19', '2026-12-17', 'returned'),
(2, 1, 1, 3, '2026-12-20', '2027-01-03', NULL, 'active');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `reservation_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `book_id` int NOT NULL,
  `reservation_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  PRIMARY KEY (`reservation_id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `user_id`, `book_id`, `reservation_date`, `status`) VALUES
(1, 1, 3, '2026-12-05 11:20:00', 'fulfilled'),
(2, 1, 5, '2026-12-12 16:40:00', 'cancelled'),
(3, 1, 1, '2026-12-19 10:15:00', 'fulfilled'),
(4, 1, 4, '2026-12-23 14:30:00', 'active');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`role_id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(2, 'librarian'),
(1, 'member');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role_id`, `created_at`) VALUES
(1, 'member', 'member@gmail.com', '$2y$10$CsXBN2kNdtxpkcP/ledfgeW7yQ8vLisQ8yFPSd6/ffYViRsQOOl.G', 1, '2026-12-18 10:00:00'),
(2, 'librarian', 'librarian@gmail.com', '$2y$10$HWT.x2ognIL2sT1rqmqveO1ARERnf0UtxUDyA1t22H/Bn8Z5yOS2q', 2, '2026-12-18 10:05:00');

--
-- Περιορισμοί για πίνακες
--

ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`),
  ADD CONSTRAINT `loans_ibfk_3` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`);

ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`);

ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
