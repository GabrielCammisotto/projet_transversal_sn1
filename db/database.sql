/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.13-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: pendu
-- ------------------------------------------------------
-- Server version	11.4.13-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `difficulties`
--

DROP TABLE IF EXISTS `difficulties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `difficulties` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `difficulties`
--

LOCK TABLES `difficulties` WRITE;
/*!40000 ALTER TABLE `difficulties` DISABLE KEYS */;
INSERT INTO `difficulties` VALUES
(1,'easy'),
(2,'medium'),
(3,'hard'),
(4,'impossible'),
(6,'test');
/*!40000 ALTER TABLE `difficulties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `games`
--

DROP TABLE IF EXISTS `games`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `games` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `word_id` int(11) NOT NULL,
  `difficulty_id` int(11) NOT NULL,
  `attempts` int(11) NOT NULL,
  `victory` tinyint(1) DEFAULT NULL,
  `points` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_real` tinyint(1) DEFAULT 1,
  `round_state` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`round_state`)),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1492 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `games`
--

LOCK TABLES `games` WRITE;
/*!40000 ALTER TABLE `games` DISABLE KEYS */;
INSERT INTO `games` VALUES
(1,4,0,1,0,NULL,0,'2026-11-30 20:24:16',1,NULL),
(2,4,0,1,0,NULL,0,'2026-11-30 20:42:13',1,NULL),
(3,4,0,1,0,NULL,0,'2026-11-30 21:01:56',1,NULL),
(4,4,0,1,0,NULL,0,'2026-11-30 21:05:24',1,NULL),
(5,4,0,1,0,NULL,0,'2026-11-30 21:05:32',1,NULL),
(6,4,0,1,0,NULL,0,'2026-11-30 21:07:20',1,NULL),
(7,4,0,1,0,NULL,0,'2026-11-30 21:09:10',1,NULL),
(8,4,0,1,0,NULL,0,'2026-11-30 21:11:51',1,NULL),
(9,4,0,1,5,NULL,0,'2026-11-30 21:15:07',1,NULL),
(10,4,0,2,8,1,0,'2026-11-30 21:21:38',1,NULL),
(11,4,0,2,0,1,0,'2026-11-30 21:22:35',1,NULL),
(12,4,0,2,0,NULL,0,'2026-11-30 21:27:37',1,NULL),
(13,4,0,0,0,NULL,0,'2026-11-30 21:38:22',1,NULL),
(14,4,0,0,0,NULL,0,'2026-11-30 21:39:01',1,NULL),
(15,4,0,0,0,NULL,0,'2026-11-30 21:39:09',1,NULL),
(16,4,0,2,0,NULL,0,'2026-11-30 21:39:13',1,NULL),
(17,4,0,1,0,NULL,0,'2026-11-30 21:39:19',1,NULL),
(18,4,0,1,0,NULL,0,'2026-11-30 21:39:55',1,NULL),
(19,4,0,1,0,NULL,0,'2026-11-30 21:40:08',1,NULL),
(20,4,0,1,0,NULL,0,'2026-11-30 21:40:59',1,NULL),
(21,4,0,1,0,NULL,0,'2026-11-30 21:41:11',1,NULL),
(22,4,0,1,0,NULL,0,'2026-11-30 21:42:16',1,NULL),
(23,4,0,1,0,NULL,0,'2026-11-30 21:45:22',1,NULL),
(24,4,0,1,0,NULL,0,'2026-11-30 21:45:32',1,NULL),
(25,4,0,1,0,NULL,0,'2026-11-30 21:48:42',1,NULL),
(26,4,0,1,0,NULL,0,'2026-11-30 21:49:03',1,NULL),
(27,4,0,1,0,NULL,0,'2026-11-30 21:50:17',1,NULL),
(28,4,0,1,2,NULL,0,'2026-11-30 21:50:25',1,NULL),
(29,4,0,1,0,1,0,'2026-11-30 21:51:45',1,NULL),
(30,4,0,1,0,1,0,'2026-11-30 21:51:57',1,NULL),
(31,4,0,1,0,1,0,'2026-11-30 21:52:05',1,NULL),
(32,4,0,1,0,1,0,'2026-11-30 21:54:34',1,NULL),
(33,4,0,1,0,1,0,'2026-11-30 21:55:03',1,NULL),
(34,4,0,1,0,NULL,0,'2026-11-30 21:55:10',1,NULL),
(35,4,0,1,0,1,0,'2026-11-30 21:55:14',1,NULL),
(36,4,0,1,0,1,0,'2026-11-30 21:55:21',1,NULL),
(37,4,0,1,0,NULL,0,'2026-11-30 21:55:24',1,NULL),
(38,4,0,0,0,0,0,'2026-11-30 23:06:47',1,NULL),
(39,4,0,2,0,0,0,'2026-11-30 23:07:30',1,NULL),
(40,4,0,2,0,0,0,'2026-11-30 23:08:04',1,NULL),
(41,4,0,2,0,1,27,'2026-11-30 23:10:45',1,NULL),
(42,4,0,1,0,1,17,'2026-11-30 23:11:02',1,NULL),
(43,4,0,1,0,1,17,'2026-11-30 23:14:06',1,NULL),
(44,6,0,1,7,0,10,'2026-12-01 17:38:23',1,NULL),
(848,4,0,0,2,1,5,'2026-12-03 17:00:15',1,NULL),
(849,4,0,0,0,1,7,'2026-12-03 17:00:32',1,NULL),
(850,4,0,0,0,1,7,'2026-12-03 17:00:37',1,NULL),
(851,4,0,0,0,1,7,'2026-12-03 17:00:42',1,NULL),
(852,4,0,0,0,1,7,'2026-12-03 17:00:46',1,NULL),
(853,4,0,0,0,1,7,'2026-12-03 17:00:49',1,NULL),
(854,4,0,0,0,1,7,'2026-12-03 17:00:52',1,NULL),
(855,4,0,0,0,1,7,'2026-12-03 17:00:56',1,NULL),
(856,6,0,0,0,NULL,120,'2026-12-03 18:24:43',0,NULL),
(857,4,0,0,0,NULL,6969,'2026-12-03 18:24:59',0,NULL),
(858,4,4,1,2,1,15,'2026-12-06 20:45:44',1,NULL),
(859,4,11,1,0,1,17,'2026-12-06 20:46:56',1,NULL),
(860,4,4,1,0,1,17,'2026-12-06 20:47:10',1,NULL),
(861,4,10,5,1,1,56,'2026-12-06 20:50:00',1,NULL),
(862,4,4,1,0,1,17,'2026-12-06 21:13:05',1,'{\"word\":\"GITHUB\",\"found\":[\"T\",\"G\",\"I\",\"H\",\"U\",\"B\"],\"missed\":[]}'),
(864,4,2,0,2,1,5,'2026-12-07 09:58:51',1,'{\"word\":\"DEBIAN\",\"found\":[\"D\",\"E\",\"B\",\"I\",\"A\",\"N\"],\"missed\":[\"L\"]}'),
(866,4,2,0,0,1,7,'2026-12-07 10:00:22',1,'{\"word\":\"DEBIAN\",\"found\":[\"D\",\"E\",\"B\",\"I\",\"A\",\"N\"],\"missed\":[]}'),
(868,4,1,0,0,1,7,'2026-12-07 10:00:34',1,'{\"word\":\"NIXOS\",\"found\":[\"N\",\"I\",\"X\",\"O\",\"S\"],\"missed\":[]}'),
(869,4,1,0,0,1,7,'2026-12-07 10:00:37',1,'{\"word\":\"NIXOS\",\"found\":[\"N\",\"I\",\"X\",\"O\",\"S\"],\"missed\":[]}'),
(870,4,3,0,0,1,7,'2026-12-07 10:00:41',1,'{\"word\":\"LINUX\",\"found\":[\"L\",\"I\",\"N\",\"U\",\"X\"],\"missed\":[]}'),
(871,4,1,0,0,1,7,'2026-12-07 10:00:44',1,'{\"word\":\"NIXOS\",\"found\":[\"N\",\"I\",\"X\",\"O\",\"S\"],\"missed\":[]}'),
(872,4,9,0,0,1,7,'2026-12-07 10:00:49',1,'{\"word\":\"HELLO\",\"found\":[\"H\",\"E\",\"L\",\"L\",\"O\"],\"missed\":[]}'),
(873,4,2,0,2,1,5,'2026-12-07 10:00:52',1,'{\"word\":\"DEBIAN\",\"found\":[\"D\",\"E\",\"B\",\"I\",\"A\",\"N\"],\"missed\":[\"ARABES\"]}'),
(875,4,1,0,4,1,3,'2026-12-07 10:01:12',1,'{\"word\":\"NIXOS\",\"found\":[\"N\",\"I\",\"X\",\"O\",\"S\"],\"missed\":[\"NIX\",\"NIXO\"]}'),
(876,4,2,0,2,1,5,'2026-12-07 10:01:39',1,'{\"word\":\"DEBIAN\",\"found\":[\"D\",\"E\",\"B\",\"I\",\"A\",\"N\"],\"missed\":[\"DEBIA\"]}'),
(877,4,1,0,0,1,7,'2026-12-07 10:01:54',1,'{\"word\":\"NIXOS\",\"found\":[\"N\",\"I\",\"X\",\"O\",\"S\"],\"missed\":[]}'),
(878,4,2,0,0,1,7,'2026-12-07 10:01:58',1,'{\"word\":\"DEBIAN\",\"found\":[\"D\",\"N\",\"E\",\"B\",\"I\",\"A\"],\"missed\":[]}'),
(879,4,11,1,0,1,17,'2026-12-08 08:54:56',1,'{\"word\":\"LAPTOP\",\"found\":[\"P\",\"L\",\"A\",\"T\",\"O\"],\"missed\":[]}'),
(880,4,11,1,0,NULL,0,'2026-12-08 08:55:43',1,'{\"word\":\"LAPTOP\",\"found\":[\"A\"],\"missed\":[]}'),
(881,4,11,1,0,1,17,'2026-12-08 08:55:55',1,'{\"word\":\"LAPTOP\",\"found\":[\"P\",\"L\",\"A\",\"T\",\"O\"],\"missed\":[]}'),
(882,4,4,1,7,0,-10,'2026-12-08 08:56:04',1,'{\"word\":\"GITHUB\",\"found\":[\"U\",\"G\",\"H\"],\"missed\":[\"M\",\"L\",\"O\",\"P\",\"Q\",\"E\",\"S\"]}'),
(883,4,9,0,0,NULL,0,'2026-12-08 09:11:27',1,'{\"word\":\"HELLO\",\"found\":[\"L\",\"L\"],\"missed\":[]}'),
(884,4,3,0,0,NULL,0,'2026-12-08 09:11:31',1,'{\"word\":\"LINUX\",\"found\":[\"U\",\"L\"],\"missed\":[]}'),
(885,4,9,0,0,1,7,'2026-12-08 09:13:00',1,'{\"word\":\"HELLO\",\"found\":[\"L\",\"E\",\"H\",\"O\"],\"missed\":[]}'),
(886,4,1,0,0,NULL,0,'2026-12-08 09:13:08',1,'{\"word\":\"NIXOS\",\"found\":[\"I\",\"S\"],\"missed\":[]}'),
(887,4,4,1,0,1,17,'2026-12-08 09:15:56',1,'{\"word\":\"GITHUB\",\"found\":[\"G\",\"I\",\"T\",\"H\",\"U\",\"B\"],\"missed\":[]}'),
(888,4,4,1,0,1,17,'2026-12-08 09:16:46',1,'{\"word\":\"GITHUB\",\"found\":[\"B\",\"G\",\"I\",\"T\",\"H\",\"U\"],\"missed\":[]}'),
(889,4,4,1,0,1,17,'2026-12-08 09:22:45',1,'{\"word\":\"GITHUB\",\"found\":[\"T\",\"G\",\"I\",\"H\",\"U\",\"B\"],\"missed\":[]}'),
(890,4,7,2,0,1,27,'2026-12-08 09:22:56',1,'{\"word\":\"LABANQUISE\",\"found\":[\"L\",\"A\",\"B\",\"A\",\"N\",\"Q\",\"U\",\"I\",\"S\",\"E\"],\"missed\":[]}'),
(891,4,2,0,0,NULL,0,'2026-12-08 09:25:24',1,'{\"word\":\"DEBIAN\",\"found\":[\"I\",\"A\"],\"missed\":[]}');
/*!40000 ALTER TABLE `games` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guesses`
--

DROP TABLE IF EXISTS `guesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `guesses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `game_id` int(11) NOT NULL,
  `guess` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=156 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guesses`
--

LOCK TABLES `guesses` WRITE;
/*!40000 ALTER TABLE `guesses` DISABLE KEYS */;
INSERT INTO `guesses` VALUES
(1,6,'I'),
(2,6,'S'),
(3,6,'E'),
(4,7,'DEBIAN'),
(5,7,'DEBIAN'),
(6,8,'E'),
(8,9,'I'),
(9,9,'U'),
(10,9,'E'),
(11,9,'B'),
(12,9,'A'),
(13,9,'N'),
(18,11,'CODEBERG'),
(19,11,'CODEBERG'),
(20,28,'I'),
(21,28,'T'),
(22,29,'O'),
(23,29,'F'),
(24,29,'T'),
(25,29,'W'),
(26,29,'A'),
(27,29,'R'),
(28,29,'E'),
(29,30,'SOFTWARE'),
(30,31,'I'),
(31,31,'T'),
(32,31,'H'),
(33,31,'U'),
(34,31,'B'),
(35,32,'I'),
(36,32,'T'),
(37,32,'H'),
(38,32,'U'),
(39,32,'B'),
(40,33,'SOFTWARE'),
(41,35,'SOFTWARE'),
(42,36,'GITHUB'),
(43,37,'I'),
(44,37,'E'),
(45,37,'R'),
(46,37,'S'),
(47,38,'E'),
(48,38,'DEBIAN'),
(49,39,'CODEBERG'),
(50,40,'CODEBERG'),
(51,41,'CODEBERG'),
(52,42,'SOFTWARE'),
(53,42,'SOFTWARE'),
(54,43,'SOFTWARE'),
(55,44,'G'),
(57,44,'SLP'),
(58,44,'SALOPE'),
(66,848,'NIXOS'),
(67,848,'LINUX'),
(68,849,'NIXOS'),
(69,850,'LINUX'),
(70,851,'NIXOS'),
(71,852,'LINUX'),
(72,853,'NIXOS'),
(73,854,'DEBIAN'),
(74,855,'HELLO'),
(75,858,'L'),
(76,858,'N'),
(77,858,'G'),
(78,858,'T'),
(79,858,'H'),
(80,858,'U'),
(81,858,'B'),
(82,859,'L'),
(83,859,'A'),
(84,859,'T'),
(85,859,'O'),
(86,860,'G'),
(87,860,'I'),
(88,860,'H'),
(89,860,'U'),
(90,860,'B'),
(91,861,'B'),
(92,861,'T'),
(93,861,'R'),
(94,861,'U'),
(95,861,'C'),
(96,862,'G'),
(97,862,'I'),
(98,862,'H'),
(99,862,'U'),
(100,862,'B'),
(101,864,'L'),
(102,864,'D'),
(103,864,'DEBIAN'),
(105,866,'DEBIAN'),
(107,868,'NIXOS'),
(108,869,'NIXOS'),
(109,870,'LINUX'),
(110,871,'NIXOS'),
(111,872,'HELLO'),
(112,873,'ARABES'),
(113,873,'DEBIAN'),
(115,875,'NIX'),
(116,875,'NIXO'),
(117,875,'NIXOS'),
(118,876,'DEBIA'),
(119,876,'DEBIAN'),
(120,877,'NIXOS'),
(121,878,'E'),
(122,878,'B'),
(123,878,'I'),
(124,878,'A'),
(125,879,'L'),
(126,879,'A'),
(127,879,'T'),
(128,879,'O'),
(129,881,'L'),
(130,881,'A'),
(131,881,'T'),
(132,881,'O'),
(133,882,'G'),
(134,882,'H'),
(135,882,'M'),
(136,882,'L'),
(137,882,'O'),
(138,882,'P'),
(139,882,'Q'),
(140,882,'E'),
(141,882,'S'),
(142,885,'H'),
(143,885,'O'),
(144,887,'GITHUB'),
(145,888,'G'),
(146,888,'I'),
(147,888,'T'),
(148,888,'H'),
(149,888,'U'),
(150,889,'G'),
(151,889,'I'),
(152,889,'H'),
(153,889,'U'),
(154,889,'B'),
(155,890,'LABANQUISE');
/*!40000 ALTER TABLE `guesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` text NOT NULL,
  `password_hash` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `role` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`) USING HASH
) ENGINE=InnoDB AUTO_INCREMENT=177 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'test@example.com','$2y$12$BW0wa2W.oNomy9W/turuU.a9WEsSVZEoIiDG.rPAPhGYjP8can7zm','2026-11-30 15:22:46',NULL),
(3,'test@test','$2y$12$tcxOQakPWEvHBHhvPbkGBe/S.0O2etF2JXjdfXo7rP7bmaPGwPol2','2026-11-30 15:31:26',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `words`
--

DROP TABLE IF EXISTS `words`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `words` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `word` text NOT NULL,
  `difficulty_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `words`
--

LOCK TABLES `words` WRITE;
/*!40000 ALTER TABLE `words` DISABLE KEYS */;
INSERT INTO `words` VALUES
(1,'nixos',1),
(2,'debian',1),
(3,'linux',1),
(4,'github',2),
(6,'codeberg',3),
(7,'labanquise',3),
(9,'Hello',1),
(10,'truc',6),
(11,'LAPTOP',2);
/*!40000 ALTER TABLE `words` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-08  9:56:00
