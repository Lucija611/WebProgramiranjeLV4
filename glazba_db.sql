-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2026 at 08:17 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.4.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `glazba_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `korisnici`
--

CREATE TABLE `korisnici` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `lozinka` varchar(255) NOT NULL,
  `uloga` enum('korisnik','admin') DEFAULT 'korisnik'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `korisnici`
--

INSERT INTO `korisnici` (`id`, `username`, `email`, `lozinka`, `uloga`) VALUES
(1, 'Lucija', 'lucija@gmail.com', '$2y$10$/kiOwyAPvByWJ4DuddKJ7OLHk/4ax7T0ovB/AGoa.GgQ5.9e6dBOy', 'korisnik'),
(2, 'Kolega', 'kolega@gmail.com', '$2y$10$a.JPVv5ps2u7d2D3S0S.A.soOKmsxIPmkH5QETvpJyyeyxGPycGE6', 'korisnik');

-- --------------------------------------------------------

--
-- Table structure for table `ocjene`
--

CREATE TABLE `ocjene` (
  `id` int(11) NOT NULL,
  `id_korisnika` int(11) NOT NULL,
  `id_slike` int(11) NOT NULL,
  `ocjena` int(11) NOT NULL,
  `vrijeme_ocjene` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ocjene`
--

INSERT INTO `ocjene` (`id`, `id_korisnika`, `id_slike`, `ocjena`, `vrijeme_ocjene`) VALUES
(1, 1, 1, 3, '2026-06-01 14:51:02'),
(2, 1, 2, 4, '2026-06-01 14:51:06'),
(3, 1, 3, 5, '2026-06-01 14:51:09'),
(4, 1, 4, 4, '2026-06-01 14:51:15'),
(5, 2, 1, 2, '2026-06-01 15:21:31'),
(6, 2, 2, 5, '2026-06-01 15:21:36'),
(7, 2, 3, 2, '2026-06-01 15:21:39'),
(8, 2, 5, 5, '2026-06-01 15:21:43');

-- --------------------------------------------------------

--
-- Table structure for table `pjesme`
--

CREATE TABLE `pjesme` (
  `id` int(11) NOT NULL,
  `naziv` varchar(100) NOT NULL,
  `izvodac` varchar(100) NOT NULL,
  `zanr` varchar(50) DEFAULT NULL,
  `bpm` int(11) DEFAULT NULL,
  `godina` int(11) DEFAULT NULL,
  `raspolozenje` varchar(50) DEFAULT NULL,
  `popularnost` decimal(3,1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pjesme`
--

INSERT INTO `pjesme` (`id`, `naziv`, `izvodac`, `zanr`, `bpm`, `godina`, `raspolozenje`, `popularnost`) VALUES
(1, 'Blinding Lights', 'The Weeknd', 'Synthwave', 171, 2020, 'Energetic', '4.5'),
(2, 'Bohemian Rhapsody', 'Queen', 'Rock', 72, 1975, 'Dramatic', '4.9'),
(3, 'Bad Guy', 'Billie Eilish', 'Electropop', 135, 2019, 'Dark', '4.3'),
(4, 'Shape of You', 'Ed Sheeran', 'Pop', 96, 2017, 'Happy', '4.2'),
(5, 'Hotel California', 'Eagles', 'Rock', 74, 1976, 'Melancholic', '4.8'),
(6, 'Levitating', 'Dua Lipa', 'Disco-Pop', 103, 2020, 'Cheerful', '4.4'),
(7, 'Thunderstruck', 'AC/DC', 'Hard Rock', 134, 1990, 'Powerful', '4.7'),
(8, 'Stay', 'The Kid LAROI & Justin Bieber', 'Pop', 170, 2021, 'Energetic', '4.1'),
(9, 'Smells Like Teen Spirit', 'Nirvana', 'Grunge', 117, 1991, 'Aggressive', '4.9'),
(10, 'In the End', 'Linkin Park', 'Nu Metal', 105, 2000, 'Emotional', '4.8'),
(11, 'Superstition', 'Stevie Wonder', 'Funk', 101, 1972, 'Groovy', '4.7'),
(12, 'Don\'t Stop Believin\'', 'Journey', 'Rock', 119, 1981, 'Inspirational', '4.6'),
(13, 'Rolling in the Deep', 'Adele', 'Soul', 105, 2011, 'Passionate', '4.7'),
(14, 'Take Five', 'Dave Brubeck', 'Jazz', 174, 1959, 'Relaxed', '4.9'),
(15, 'One More Time', 'Daft Punk', 'House', 123, 2000, 'Festive', '4.6'),
(16, 'Lose Yourself', 'Eminem', 'Hip Hop', 171, 2002, 'Determined', '4.9'),
(17, 'Dreams', 'Fleetwood Mac', 'Soft Rock', 120, 1977, 'Dreamy', '4.8'),
(18, 'Master of Puppets', 'Metallica', 'Thrash Metal', 212, 1986, 'Intense', '4.9'),
(19, 'Uptown Funk', 'Mark Ronson ft. Bruno Mars', 'Funk', 115, 2014, 'Funky', '4.5'),
(20, 'Billie Jean', 'Michael Jackson', 'Pop', 117, 1982, 'Danceable', '4.9'),
(21, 'Mr. Brightside', 'The Killers', 'Indie Rock', 148, 2004, 'Anthemic', '4.7'),
(22, 'Starboy', 'The Weeknd', 'R&B', 186, 2016, 'Moody', '4.4'),
(23, 'Another One Bites the Dust', 'Queen', 'Funk Rock', 110, 1980, 'Confident', '4.7'),
(24, 'Flowers', 'Miley Cyrus', 'Pop', 118, 2023, 'Empowering', '4.3'),
(25, 'Highway to Hell', 'AC/DC', 'Hard Rock', 116, 1979, 'Wild', '4.8'),
(26, 'Sweet Child O Mine', 'Guns N Roses', 'Hard Rock', 125, 1987, 'Romantic', '4.9'),
(27, 'Humble', 'Kendrick Lamar', 'Hip Hop', 150, 2017, 'Serious', '4.6'),
(28, 'Seven Nation Army', 'The White Stripes', 'Garage Rock', 124, 2003, 'Gritty', '4.7'),
(29, 'Wake Me Up', 'Avicii', 'EDM', 124, 2013, 'Uplifting', '4.5'),
(30, 'Watermelon Sugar', 'Harry Styles', 'Pop', 95, 2019, 'Summer Vibes', '4.2'),
(35, 'With or Without You', 'U2', 'Pop', 100, 1987, 'Romantic', '4.5');

-- --------------------------------------------------------

--
-- Table structure for table `playlista`
--

CREATE TABLE `playlista` (
  `id` int(11) NOT NULL,
  `id_korisnika` int(11) NOT NULL,
  `id_pjesme` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `playlista`
--

INSERT INTO `playlista` (`id`, `id_korisnika`, `id_pjesme`) VALUES
(3, 1, 26),
(5, 1, 23),
(6, 1, 30),
(7, 2, 12),
(8, 2, 1),
(10, 2, 35);

-- --------------------------------------------------------

--
-- Table structure for table `slike`
--

CREATE TABLE `slike` (
  `id` int(11) NOT NULL,
  `naziv_datoteke` varchar(100) NOT NULL,
  `putanja` varchar(255) NOT NULL,
  `opis` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `slike`
--

INSERT INTO `slike` (`id`, `naziv_datoteke`, `putanja`, `opis`) VALUES
(1, 'slika3.png', 'images/slika3.png', 'Franz Ferdinand'),
(2, 'slika4.jfif', 'images/slika4.jfif', 'Nirvana'),
(3, 'slika5.webp', 'images/slika5.webp', 'Metallica'),
(4, 'slika6.webp', 'images/slika6.webp', 'Oasis'),
(5, 'slika7.jfif', 'images/slika7.jfif', 'The White Stripes');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `korisnici`
--
ALTER TABLE `korisnici`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `ocjene`
--
ALTER TABLE `ocjene`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_korisnika` (`id_korisnika`),
  ADD KEY `id_slike` (`id_slike`);

--
-- Indexes for table `pjesme`
--
ALTER TABLE `pjesme`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `playlista`
--
ALTER TABLE `playlista`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_korisnika` (`id_korisnika`),
  ADD KEY `id_pjesme` (`id_pjesme`);

--
-- Indexes for table `slike`
--
ALTER TABLE `slike`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `korisnici`
--
ALTER TABLE `korisnici`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ocjene`
--
ALTER TABLE `ocjene`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pjesme`
--
ALTER TABLE `pjesme`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `playlista`
--
ALTER TABLE `playlista`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `slike`
--
ALTER TABLE `slike`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ocjene`
--
ALTER TABLE `ocjene`
  ADD CONSTRAINT `ocjene_ibfk_1` FOREIGN KEY (`id_korisnika`) REFERENCES `korisnici` (`id`),
  ADD CONSTRAINT `ocjene_ibfk_2` FOREIGN KEY (`id_slike`) REFERENCES `slike` (`id`);

--
-- Constraints for table `playlista`
--
ALTER TABLE `playlista`
  ADD CONSTRAINT `playlista_ibfk_1` FOREIGN KEY (`id_korisnika`) REFERENCES `korisnici` (`id`),
  ADD CONSTRAINT `playlista_ibfk_2` FOREIGN KEY (`id_pjesme`) REFERENCES `pjesme` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
