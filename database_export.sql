-- MySQL dump 10.13  Distrib 8.0.45, for Linux (x86_64)
--
-- Host: localhost    Database: sistempakargiziburuk
-- ------------------------------------------------------
-- Server version	8.0.45

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `username` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (1,'admin','$2y$10$TJ/8pkaj.VQ22yVZt9n9V.IbVCOIPNYSW.IiFhi3VXilvoKL.kHsm');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gejala`
--

DROP TABLE IF EXISTS `gejala`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gejala` (
  `id_gejala` int NOT NULL AUTO_INCREMENT,
  `id_admin` int NOT NULL,
  `id_penyakit` int NOT NULL,
  `nama_gejala` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_gejala`),
  KEY `id_admin` (`id_admin`),
  KEY `id_penyakit` (`id_penyakit`),
  CONSTRAINT `gejala_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`),
  CONSTRAINT `gejala_ibfk_2` FOREIGN KEY (`id_penyakit`) REFERENCES `penyakit` (`id_penyakit`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gejala`
--

LOCK TABLES `gejala` WRITE;
/*!40000 ALTER TABLE `gejala` DISABLE KEYS */;
INSERT INTO `gejala` VALUES (1,1,1,'bengkak seluruh tubu'),(2,1,1,'rambut terlihat tipis'),(3,1,1,'wajah membulat dan sembab'),(4,1,1,'pembesaran hati'),(5,1,1,'susah makan'),(6,1,1,'otot mengecil'),(7,1,1,'kelainan kulit'),(8,1,1,'anemia'),(9,1,1,'mata sayu'),(10,1,1,'cengeng dan mudah bawel'),(11,1,2,'usus tampak membulat'),(12,1,2,'sangat kurus dan wajah membulat'),(13,1,2,'perut mencekung dan otot mengecil'),(14,1,2,'kulit keriput terjadi kelainan kulit'),(15,1,2,'pengurangan lemak bawah kulit seperti marasmus'),(16,1,3,'rambut terlihat tipis dan mudah dicabut'),(17,1,3,'susah buang air besar'),(18,1,3,'mudah terjangkit penyakit'),(19,1,3,'bentuk fisik beruah'),(20,1,3,'sangat kurus'),(21,1,3,'wajah seperti orang tua'),(22,1,3,'perut cekung'),(23,1,3,'kulit kering'),(24,1,3,'cengeng dan mudah bawel'),(25,1,3,'bagian daerah pantat tampak seperti memakai celana longgar'),(26,1,3,'berat badan hanya sekitar 60% dari seharusnya'),(27,1,3,'otot mengecil'),(28,1,2,'nnnnnn');
/*!40000 ALTER TABLE `gejala` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hasil`
--

DROP TABLE IF EXISTS `hasil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hasil` (
  `id_hasil` int NOT NULL AUTO_INCREMENT,
  `id_penyakit` int NOT NULL,
  `namapasien` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jeniskelamin` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `hasildiagnosa` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_hasil`),
  KEY `id_penyakit` (`id_penyakit`),
  CONSTRAINT `hasil_ibfk_1` FOREIGN KEY (`id_penyakit`) REFERENCES `penyakit` (`id_penyakit`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hasil`
--

LOCK TABLES `hasil` WRITE;
/*!40000 ALTER TABLE `hasil` DISABLE KEYS */;
INSERT INTO `hasil` VALUES (20,1,'JOY ','Laki-Laki','Kwarshiorkor'),(22,1,'JOY','Laki-Laki','Kwarshiorkor');
/*!40000 ALTER TABLE `hasil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nilai`
--

DROP TABLE IF EXISTS `nilai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nilai` (
  `id_nilai` int NOT NULL AUTO_INCREMENT,
  `id_penyakit` int NOT NULL,
  `nilai` double NOT NULL,
  `id_sesi` varchar(128) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id_nilai`),
  KEY `id_penyakit` (`id_penyakit`),
  KEY `idx_nilai_sesi` (`id_sesi`),
  CONSTRAINT `nilai_ibfk_1` FOREIGN KEY (`id_penyakit`) REFERENCES `penyakit` (`id_penyakit`)
) ENGINE=InnoDB AUTO_INCREMENT=3617 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nilai`
--

LOCK TABLES `nilai` WRITE;
/*!40000 ALTER TABLE `nilai` DISABLE KEYS */;
INSERT INTO `nilai` VALUES (3563,1,0.36,''),(3564,1,0.36,''),(3565,1,0.36,''),(3566,1,0.36,''),(3567,1,0.36,''),(3568,1,0.36,''),(3569,1,0.32,''),(3570,1,0.32,''),(3571,1,0.32,''),(3572,1,0.32,''),(3573,1,0.32,''),(3574,1,0.32,''),(3575,2,0.32,''),(3576,2,0.32,''),(3577,2,0.32,''),(3578,2,0.32,''),(3579,2,0.32,''),(3580,2,0.32,''),(3581,2,0.36,''),(3582,2,0.32,''),(3583,2,0.32,''),(3584,2,0.32,''),(3585,2,0.32,''),(3586,2,0.32,''),(3587,3,0.32,''),(3588,3,0.32,''),(3589,3,0.32,''),(3590,3,0.32,''),(3591,3,0.32,''),(3592,3,0.32,''),(3593,3,0.32,''),(3594,3,0.36,''),(3595,3,0.36,''),(3596,3,0.36,''),(3597,3,0.36,''),(3598,3,0.36,''),(3608,1,0.3448275862069,'f891f08e583ae5f0808afd0f48668a05'),(3609,1,0.3448275862069,'f891f08e583ae5f0808afd0f48668a05'),(3610,1,0.3448275862069,'f891f08e583ae5f0808afd0f48668a05'),(3611,2,0.31034482758621,'f891f08e583ae5f0808afd0f48668a05'),(3612,2,0.31034482758621,'f891f08e583ae5f0808afd0f48668a05'),(3613,2,0.31034482758621,'f891f08e583ae5f0808afd0f48668a05'),(3614,3,0.31034482758621,'f891f08e583ae5f0808afd0f48668a05'),(3615,3,0.31034482758621,'f891f08e583ae5f0808afd0f48668a05'),(3616,3,0.31034482758621,'f891f08e583ae5f0808afd0f48668a05');
/*!40000 ALTER TABLE `nilai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nilai_akhir`
--

DROP TABLE IF EXISTS `nilai_akhir`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nilai_akhir` (
  `id_nilaiakhir` int NOT NULL AUTO_INCREMENT,
  `id_penyakit` int NOT NULL,
  `nilai_akhir` float NOT NULL,
  `id_sesi` varchar(128) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id_nilaiakhir`),
  KEY `id_penyakit` (`id_penyakit`),
  KEY `idx_nilai_akhir_sesi` (`id_sesi`),
  CONSTRAINT `nilai_akhir_ibfk_1` FOREIGN KEY (`id_penyakit`) REFERENCES `penyakit` (`id_penyakit`)
) ENGINE=InnoDB AUTO_INCREMENT=352 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nilai_akhir`
--

LOCK TABLES `nilai_akhir` WRITE;
/*!40000 ALTER TABLE `nilai_akhir` DISABLE KEYS */;
INSERT INTO `nilai_akhir` VALUES (343,1,0.0000007791,''),(344,2,0.000000432345,''),(345,3,0.000000692533,''),(349,1,0.0136674,'f891f08e583ae5f0808afd0f48668a05'),(350,2,0.00996351,'f891f08e583ae5f0808afd0f48668a05'),(351,3,0.00996351,'f891f08e583ae5f0808afd0f48668a05');
/*!40000 ALTER TABLE `nilai_akhir` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pasien`
--

DROP TABLE IF EXISTS `pasien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pasien` (
  `id_pasien` int NOT NULL AUTO_INCREMENT,
  `id_admin` int NOT NULL,
  `nama_pasien` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `usernameuser` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `jk` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `usia` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `password_user` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_pasien`),
  KEY `id_admin` (`id_admin`),
  CONSTRAINT `pasien_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pasien`
--

LOCK TABLES `pasien` WRITE;
/*!40000 ALTER TABLE `pasien` DISABLE KEYS */;
INSERT INTO `pasien` VALUES (1,1,'budi','budi','Laki-Laki','5 Tahun','$2y$10$7vQcgbB4a1njn/HWSDvK/OQSzmLi5VREwTxzhNYtu8IEk2p4NiS9S');
/*!40000 ALTER TABLE `pasien` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penyakit`
--

DROP TABLE IF EXISTS `penyakit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penyakit` (
  `id_penyakit` int NOT NULL AUTO_INCREMENT,
  `id_pasien` int NOT NULL,
  `nama_penyakit` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `solusi` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_penyakit`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penyakit`
--

LOCK TABLES `penyakit` WRITE;
/*!40000 ALTER TABLE `penyakit` DISABLE KEYS */;
INSERT INTO `penyakit` VALUES (1,1,'Kwarshiorkor','tesing'),(2,1,'Marasmik-Kwarshiorkor','testing2'),(3,1,'Marasmus','Testing 3');
/*!40000 ALTER TABLE `penyakit` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-24  6:01:31
