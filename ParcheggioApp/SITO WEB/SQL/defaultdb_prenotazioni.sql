/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

USE if0_39223309_parkinglife;

DROP TABLE IF EXISTS `prenotazioni`;
CREATE TABLE `prenotazioni` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome_utente` varchar(100) DEFAULT NULL,
  `nome` varchar(100) NOT NULL,
  `cognome` varchar(100) NOT NULL,
  `targa` varchar(50) NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `data_arrivo` date DEFAULT NULL,
  `ora_arrivo` time DEFAULT NULL,
  `data_partenza` date DEFAULT NULL,
  `ora_partenza` time DEFAULT NULL,
  `costo` double DEFAULT NULL,
  `xPosto` int DEFAULT NULL,
  `yPosto` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_utente` (`nome_utente`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `prenotazioni` WRITE;
/*!40000 ALTER TABLE `prenotazioni` DISABLE KEYS */;
INSERT INTO `prenotazioni` VALUES
(1, 'a', 'Giorgio', 'Mancini', 'KL123MN', 'Corriera', '2025-06-25', '06:00:00', '2025-06-25', '21:00:00', 18.0, 4, 2),
(2, 'a', 'Paola', 'Barbieri', 'LM234NO', 'Moto', '2025-06-26', '08:30:00', '2025-06-26', '11:45:00', 2.8, 3, 5),
(3, 'a', 'Simone', 'Palmieri', 'MN345OP', 'Auto', '2025-06-27', '09:00:00', '2025-06-27', '17:30:00', 9.9, 1, 2),
(4, 'a', 'Irene', 'Testa', 'NO456PQ', 'Camion', '2025-06-28', '07:45:00', '2025-06-28', '18:30:00', 14.6, 2, 4),
(5, 'a', 'Lorenzo', 'Giordano', 'OP567QR', 'Auto', '2025-06-29', '08:20:00', '2025-06-29', '16:50:00', 8.3, 5, 2),
(6, 'a', 'Federica', 'Martini', 'PQ678RS', 'Moto', '2025-06-30', '10:00:00', '2025-06-30', '12:00:00', 2.9, 4, 3),
(7, 'a', 'Nicola', 'Caruso', 'QR789ST', 'Auto', '2025-07-01', '09:10:00', '2025-07-01', '18:10:00', 11.2, 3, 4),
(8, 'a', 'Valeria', 'Rinaldi', 'RS890TU', 'Camion', '2025-07-02', '06:30:00', '2025-07-02', '17:00:00', 13.9, 2, 2),
(9, 'a', 'Daniele', 'Bianco', 'ST901UV', 'Auto', '2025-07-03', '10:30:00', '2025-07-03', '20:00:00', 9.1, 5, 5),
(10, 'a', 'Chiara', 'Longo', 'TU012VW', 'Corriera', '2025-07-04', '06:45:00', '2025-07-04', '21:15:00', 17.3, 1, 1);
/*!40000 ALTER TABLE `prenotazioni` ENABLE KEYS */;
UNLOCK TABLES;

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;