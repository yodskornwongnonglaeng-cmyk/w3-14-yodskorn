-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 04, 2026 at 09:17 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `game_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `game_id` varchar(255) NOT NULL,
  `game_name` varchar(255) NOT NULL,
  `game_price` double NOT NULL,
  `game_cover` text NOT NULL,
  `type_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`game_id`, `game_name`, `game_price`, `game_cover`, `type_id`) VALUES
('P001', 'Accelworld vs sword art online', 1499, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQtmL8j_CCky6wEYgyzJWsTpEGgjVz8-S0dq_JQzpY1-10p28zoQKJWuV_8&s=10', 3),
('P004', 'Creepy Scary', 199, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_7ZJ4QAiKFEczLEQvXtvwDX8qwHZyLq1SBgylLlMIPw&s=10', 2),
('P005', 'Cyberpunk', 799, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQAedsoo305iKmlnMuTgQiA8k5vnJXCIVmFTYM8Wr05OA&s=10', 4),
('P006', 'Fortnite', 489, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSei7nuFGIBAO_ZDc6flG9_cVcO6GospuF_q5qNA2rX-g&s=10', 5),
('P007', 'Valorant', 0, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRvZQ1n-y0kNVgjP6w1XDIkagBYSCCO4bgNOIZXt3ZekA&s=10', 1),
('P008', 'Hogwarts legacy', 2649, 'https://miro.medium.com/1*8654UqFU1HNVh2myfvv5fw.jpeg', 3),
('P009', 'Minecraft', 649, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTsi9N5Hr9vhHtpEh9ZqAPrNkSqZq6w1JHaKFLiAonasw&s', 3),
('P010', 'Mechachameleon', 149, 'https://img.tapimg.net/market/images/0c64341204adffb8e48e3af97879225d.jpg', 4),
('P013', 'fgss', 99, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcREWKDD4mTWVyCLvqZwuCkOMkzydSeKaMj_JCTTQLDC5A&s', 1);

-- --------------------------------------------------------

--
-- Table structure for table `game_types`
--

CREATE TABLE `game_types` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_types`
--

INSERT INTO `game_types` (`type_id`, `type_name`) VALUES
(1, 'แบทเทิลรอยัล'),
(2, 'สยองขวัญ'),
(3, 'ผจญภัย'),
(4, 'แอ็คชั่น'),
(5, 'อาร์พีจี');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`game_id`),
  ADD KEY `type_id` (`type_id`);

--
-- Indexes for table `game_types`
--
ALTER TABLE `game_types`
  ADD PRIMARY KEY (`type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `game_types`
--
ALTER TABLE `game_types`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `games`
--
ALTER TABLE `games`
  ADD CONSTRAINT `games_ibfk_1` FOREIGN KEY (`type_id`) REFERENCES `game_types` (`type_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
