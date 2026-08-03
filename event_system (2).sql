-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 25 أبريل 2026 الساعة 18:39
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `event_system`
--

DELIMITER $$
--
-- الإجراءات
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `add_event` (IN `p_title` VARCHAR(100), IN `p_city` VARCHAR(50), IN `p_price` INT, IN `p_image` VARCHAR(255), IN `p_description` TEXT, IN `p_full_location` VARCHAR(255), IN `p_event_date` VARCHAR(100), IN `p_event_time` VARCHAR(100))   BEGIN
    INSERT INTO events (title, city, price, image, description, full_location, event_date, event_time)
    VALUES (p_title, p_city, p_price, p_image, p_description, p_full_location, p_event_date, p_event_time);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `delete_event` (IN `p_id` INT)   BEGIN
    DELETE FROM events WHERE id = p_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `get_events` ()   BEGIN
    SELECT * FROM events;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `update_event` (IN `p_id` INT, IN `p_title` VARCHAR(100), IN `p_city` VARCHAR(50), IN `p_price` INT, IN `p_image` VARCHAR(255), IN `p_description` TEXT, IN `p_full_location` VARCHAR(255), IN `p_event_date` VARCHAR(100), IN `p_event_time` VARCHAR(100))   BEGIN
    UPDATE events
    SET title = p_title,
        city = p_city,
        price = p_price,
        image = p_image,
        description = p_description,
        full_location = p_full_location,
        event_date = p_event_date,
        event_time = p_event_time
    WHERE id = p_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- بنية الجدول `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `total_price` int(11) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `event_id`, `quantity`, `total_price`, `booking_date`) VALUES
(1, 2, 3, 3, 1350, '2026-04-06 15:55:55'),
(2, 1, 2, 1, 150, '2026-04-24 08:25:10'),
(3, 3, 2, 1, 150, '2026-04-24 13:57:47'),
(4, 3, 2, 1, 150, '2026-04-24 13:58:38'),
(5, 3, 2, 1, 150, '2026-04-24 14:00:53'),
(14, 3, 2, 1, 150, '2026-04-24 14:27:54'),
(15, 3, 2, 1, 150, '2026-04-24 14:30:16'),
(16, 3, 2, 1, 150, '2026-04-24 14:31:30'),
(17, 3, 2, 1, 150, '2026-04-24 14:32:05'),
(18, 3, 2, 1, 150, '2026-04-24 14:32:35'),
(19, 3, 2, 1, 150, '2026-04-24 14:41:23'),
(20, 3, 2, 1, 150, '2026-04-24 14:50:59'),
(24, 1, 1, 2, 160, '2026-04-24 18:02:30');

-- --------------------------------------------------------

--
-- بنية الجدول `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `full_location` varchar(255) DEFAULT NULL,
  `event_date` varchar(100) DEFAULT NULL,
  `event_time` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `events`
--

INSERT INTO `events` (`id`, `title`, `city`, `price`, `image`, `description`, `full_location`, `event_date`, `event_time`) VALUES
(1, 'Al Safia Garden', 'Madinah', 80, 'assets\\thirdevent.jpeg', 'A cultural tour in the museum and garden of Al Safia in Madinah. Discover the islamic heritage and enjoy the peaceful green spaces.', 'Al Safia District. Madinah', '2026-04-15', '20:17'),
(2, 'Diriyah Nights', 'Riyadh', 150, 'assets/Diriyahevent.jpeg', 'Experience the magic of Diriyah Nights in the historic district of At-Turaif.', 'Al Safia District, Madinah', 'November 10, 2026', '04:00 PM - 11:00 PM'),
(3, 'Formula 1 - Jeddah', 'Jeddah', 450, 'assets/Seconedevent.jpeg', 'The fastest street race in the world on the Jeddah Corniche.', 'Jeddah Corniche Circuit', 'March 15, 2026', '08:00 PM - 11:00 PM'),
(6, 'The Taif Rose Festival', 'Al-Taif', 100, 'assets/Taif.jpg', 'The Taif Rose Festival is a vibrant annual celebration held in Saudi Arabia\'s \"City of Roses\" to mark the harvest season of the world-famous Taif Rose. Usually taking place between March and May, the festival transforms the city into a fragrant oasis of color and heritage.', 'Al-taif - Ar Ruddaf Park', 'April 15 - 30 March', '8 am - 12 pm');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'doaa', 'doaa@gmail.com', '111', 'admin'),
(2, 'fai', 'fai@gmail.com', '111', 'admin'),
(3, 'jumana', 'jumana@gmail.com', '123', 'user'),
(4, 'thahab', 'thahab@gmail.com', '1234', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
