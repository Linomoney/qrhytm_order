-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: qrhytm_order
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `category` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_name_unique` (`name`),
  UNIQUE KEY `category_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category`
--

LOCK TABLES `category` WRITE;
/*!40000 ALTER TABLE `category` DISABLE KEYS */;
INSERT INTO `category` VALUES (1,'Coffee Beans','coffee-beans',1,'2026-12-16 01:48:34','2026-12-16 02:49:34'),(2,'Lain-lain','lain-lain',2,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(3,'Special Drinks','special-drinks',3,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(4,'Tea','tea',4,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(5,'Soda','soda',5,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(6,'Snacks','snacks',6,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(7,'Pancong','pancong',7,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(8,'Roti Bakar','roti-bakar',8,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(9,'Pisang Bakar','pisang-bakar',9,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(10,'Mie Instant','mie-instant',10,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(11,'Nasi Goreng','nasi-goreng',11,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(12,'Kwetiau','kwetiau',12,'2026-12-16 01:48:35','2026-12-16 02:49:34'),(13,'Ayam Geprek','ayam-geprek',13,'2026-12-16 01:48:36','2026-12-16 02:49:34'),(14,'Spaghetti','spaghetti',14,'2026-12-16 01:48:36','2026-12-16 02:49:34'),(15,'Rice Bowl','rice-bowl',15,'2026-12-16 01:48:36','2026-12-16 02:49:34');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loyalty_points` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer`
--

LOCK TABLES `customer` WRITE;
/*!40000 ALTER TABLE `customer` DISABLE KEYS */;
INSERT INTO `customer` VALUES (1,'Budi Santoso',NULL,120,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(2,'Siti Rahmawati',NULL,85,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(3,'Andi Wijaya',NULL,60,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(4,'Dewi Lestari',NULL,45,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(5,'aa',NULL,16,'2026-12-16 02:50:25','2026-12-16 02:50:34'),(6,'junaa',NULL,16,'2026-12-16 03:33:59','2026-12-16 03:34:10'),(7,'juna',NULL,71,'2026-12-16 03:48:10','2026-12-16 03:48:49'),(8,'wya',NULL,0,'2026-12-17 00:56:41','2026-12-17 00:56:41');
/*!40000 ALTER TABLE `customer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu`
--

DROP TABLE IF EXISTS `menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` int unsigned DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('tersedia','habis') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `is_best_seller` tinyint(1) NOT NULL DEFAULT '0',
  `badge` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_category_id_status_index` (`category_id`,`status`),
  CONSTRAINT `menu_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu`
--

LOCK TABLES `menu` WRITE;
/*!40000 ALTER TABLE `menu` DISABLE KEYS */;
INSERT INTO `menu` VALUES (1,1,'Aren Latte','Perpaduan espresso house blend, susu segar creamy, dan manisnya gula aren asli.',19000,NULL,'tersedia',1,'Best Seller','2026-12-16 01:48:35','2026-12-17 01:25:01'),(2,1,'Dirty Matcha Latte','Matcha Jepang autentik dengan susu segar dan shot espresso nikmat.',19000,NULL,'tersedia',1,'Favorit','2026-12-16 01:48:35','2026-12-17 01:25:01'),(3,1,'Cafe Latte',NULL,18000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(4,1,'Spanish Latte',NULL,18000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(5,1,'Cappucino',NULL,18000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(6,1,'Americano','Double shot espresso house blend dengan air mineral dingin yang menyegarkan.',16000,NULL,'tersedia',1,NULL,'2026-12-16 01:48:35','2026-12-17 01:25:01'),(7,1,'Espresso',NULL,12000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(8,1,'Add Extra Shoot',NULL,6000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(9,2,'Nescafe / Liong / Kapal Api',NULL,7000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(10,2,'Luwak White Coffee',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(11,2,'Indocafe Coffeemix',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(12,2,'ABC Mocca',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(13,2,'ABC Klepon',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(14,2,'Goodday Cappucino',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(15,2,'Goodday Freeze',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(16,2,'Chocolatos',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(17,2,'Chocolatos Matcha',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(18,2,'Beng Beng Drink',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(19,2,'Milo',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(20,2,'Ovaltine',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(21,2,'Dancow',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(22,2,'Nutrisari',NULL,7000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(23,2,'Jahe',NULL,7000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(24,2,'Air Mineral',NULL,5000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(25,3,'Blueberry Cheese Drink','Kesegaran selai blueberry manis asam berpadu dengan cheese cream lembut.',11000,NULL,'tersedia',1,'Favorit','2026-12-16 01:48:35','2026-12-17 01:25:01'),(26,3,'Strawberry Cheese Drink',NULL,11000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(27,3,'Chocolate Cheese Drink',NULL,11000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(28,3,'Lychee Yogurt',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(29,3,'Strawberry Yogurt',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(30,3,'Mango Yogurt',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(31,4,'Thai Tea','Teh susu ala Thailand yang creamy dan menyegarkan.',10000,NULL,'tersedia',1,'Favorit','2026-12-16 01:48:35','2026-12-17 01:25:01'),(32,4,'Teh Tarik',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(33,4,'Lemon Tea',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(34,4,'Lychee Tea',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(35,4,'Teh Poci',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(36,4,'Teh Manis',NULL,6000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(37,4,'Teh Tawar',NULL,3000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(38,5,'Soda Susu',NULL,13000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(39,5,'Fanta Susu',NULL,13000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(40,5,'Coffee Beer',NULL,15000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(41,5,'Temulawak',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(42,5,'Sarsaparilla',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(43,5,'Banteng',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(44,5,'Extra Joss',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(45,5,'Kuku Bima',NULL,7000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(46,5,'Extra Susu',NULL,2000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(47,6,'French Fries',NULL,12000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(48,6,'Otak-Otak',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(49,6,'Cireng',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(50,6,'Mixed Platter',NULL,20000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(51,6,'Tahu Bakso',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(52,6,'Dimsum Chili Oil',NULL,12000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(53,6,'Dimsum Kuah Creamy',NULL,13000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(54,7,'Pancong Ori',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(55,7,'Pancong Coklat',NULL,9000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(56,7,'Pancong Keju',NULL,9000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(57,7,'Pancong Coklat Keju',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(58,8,'Roti Bakar Coklat',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(59,8,'Roti Bakar Keju',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(60,8,'Roti Bakar Coklat Keju',NULL,12000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(61,9,'Pisang Bakar Coklat',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(62,9,'Pisang Bakar Keju',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(63,9,'Pisang Bakar Coklat Keju',NULL,12000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(64,10,'Mi Rebus / Goreng Polos',NULL,8000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(65,10,'Mi Rebus / Goreng Telur',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(66,10,'Mi Rebus / Goreng Telur Sosis',NULL,12000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(67,10,'Mi Rebus / Goreng Telur Keju',NULL,12000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(68,10,'Mi Rebus / Goreng Spesial',NULL,15000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(69,10,'Mi Rebus / Goreng Double Polos',NULL,12000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(70,10,'Mi Rebus / Goreng Double Telur',NULL,14000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(71,11,'Nasi Goreng Polos',NULL,11000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(72,11,'Nasi Goreng Telur',NULL,13000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(73,11,'Nasi Goreng Katsu','Nasi goreng gurih khas Rindang Teduh dengan topping chicken katsu renyah.',16000,NULL,'tersedia',1,'Favorit','2026-12-16 01:48:35','2026-12-17 01:25:01'),(74,11,'Nasi Goreng Combo',NULL,16000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(75,12,'Kwetiau Polos',NULL,11000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:35','2026-12-16 01:48:35'),(76,12,'Kwetiau Katsu',NULL,15000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:36','2026-12-16 01:48:36'),(77,13,'Ayam Geprek','Ayam renyah dengan sambal bawang pedas segar dan nasi hangat.',16000,NULL,'tersedia',1,'Best Seller','2026-12-16 01:48:36','2026-12-17 01:25:01'),(78,14,'Spaghetti Bolognaise Original',NULL,15000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:36','2026-12-16 01:48:36'),(79,14,'Spaghetti Bolognaise Katsu',NULL,17000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:36','2026-12-16 01:48:36'),(80,14,'Spaghetti Carbonara Original',NULL,15000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:36','2026-12-16 01:48:36'),(81,14,'Spaghetti Carbonara Katsu',NULL,15000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:36','2026-12-16 01:48:36'),(82,15,'Nasi Telur',NULL,10000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:36','2026-12-16 01:48:36'),(83,15,'Nasi Nugget Sosis',NULL,14000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:36','2026-12-16 01:48:36'),(84,15,'Nasi Combo',NULL,16000,NULL,'tersedia',0,NULL,'2026-12-16 01:48:36','2026-12-16 01:48:36');
/*!40000 ALTER TABLE `menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_16_000001_create_customers_table',1),(5,'2026_12_16_000002_create_tables_table',1),(6,'2026_12_16_000003_create_categories_table',1),(7,'2026_12_16_000004_create_menus_table',1),(8,'2026_12_16_000005_create_orders_table',1),(9,'2026_12_16_000006_create_order_items_table',1),(10,'2026_12_16_000007_create_payments_table',1),(11,'2026_12_16_000008_make_customer_phone_nullable',2),(12,'2026_12_16_000009_drop_phone_from_customer_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order`
--

DROP TABLE IF EXISTS `order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `table_id` bigint unsigned NOT NULL,
  `queue_number` int unsigned NOT NULL,
  `order_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` int unsigned NOT NULL,
  `service_fee` int unsigned NOT NULL DEFAULT '0',
  `total` int unsigned NOT NULL,
  `payment_method` enum('qris','transfer_bank','e-wallet','tunai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'qris',
  `payment_status` enum('pending','paid','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `order_status` enum('diterima','diproses','siap_diambil','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diterima',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `estimated_minutes` smallint unsigned NOT NULL DEFAULT '15',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_order_number_unique` (`order_number`),
  KEY `order_customer_id_foreign` (`customer_id`),
  KEY `order_table_id_foreign` (`table_id`),
  KEY `order_payment_status_order_status_index` (`payment_status`,`order_status`),
  KEY `order_created_at_index` (`created_at`),
  CONSTRAINT `order_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `table` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order`
--

LOCK TABLES `order` WRITE;
/*!40000 ALTER TABLE `order` DISABLE KEYS */;
INSERT INTO `order` VALUES (1,1,5,1,'#QRH-20261216-001',54000,0,54000,'qris','paid','selesai',NULL,15,'2026-12-16 01:55:32','2026-12-16 02:38:42'),(2,2,2,2,'#QRH-20261216-002',31000,0,31000,'qris','paid','diterima',NULL,15,'2026-12-16 01:59:32','2026-12-16 01:59:32'),(3,3,3,3,'#QRH-20261216-003',52000,0,52000,'e-wallet','paid','diproses',NULL,15,'2026-12-16 01:45:32','2026-12-16 01:45:32'),(4,4,7,4,'#QRH-20261216-004',32000,0,32000,'tunai','paid','selesai',NULL,15,'2026-12-16 01:32:32','2026-12-17 01:06:53'),(5,1,5,5,'#QRH-20261216-005',29000,0,29000,'qris','paid','selesai',NULL,15,'2026-12-16 00:07:32','2026-12-16 00:07:32'),(6,1,5,1,'#QRH-20261215-001',58000,0,58000,'qris','paid','selesai',NULL,15,'2026-12-15 07:15:00','2026-12-15 07:15:00'),(7,2,2,1,'#QRH-20261214-001',52000,0,52000,'transfer_bank','paid','selesai',NULL,15,'2026-12-14 09:40:00','2026-12-14 09:40:00'),(8,1,5,1,'#QRH-20261213-001',16000,0,16000,'qris','failed','dibatalkan',NULL,15,'2026-12-13 06:05:00','2026-12-13 06:05:00'),(9,5,1,6,'#QRH-20261216-006',16000,0,16000,'qris','paid','diterima',NULL,15,'2026-12-16 02:50:25','2026-12-16 02:50:34'),(10,5,1,7,'#QRH-20261216-007',24000,0,24000,'qris','failed','diterima',NULL,15,'2026-12-16 02:53:35','2026-12-16 02:55:44'),(11,6,1,8,'#QRH-20261216-008',16000,0,16000,'tunai','paid','diterima',NULL,15,'2026-12-16 03:33:59','2026-12-16 03:34:10'),(12,7,1,9,'#QRH-20261216-009',71000,0,71000,'qris','paid','diterima',NULL,15,'2026-12-16 03:48:10','2026-12-16 03:48:49'),(13,8,2,1,'#QRH-20261217-001',54000,0,54000,'qris','pending','diterima',NULL,15,'2026-12-17 00:56:41','2026-12-17 00:56:41'),(14,2,2,2,'#QRH-20261217-002',31000,0,31000,'qris','paid','diterima',NULL,15,'2026-12-17 01:09:07','2026-12-17 01:09:07'),(15,3,3,3,'#QRH-20261217-003',52000,0,52000,'e-wallet','paid','diproses',NULL,15,'2026-12-17 00:55:07','2026-12-17 00:55:07'),(16,4,7,4,'#QRH-20261217-004',32000,0,32000,'tunai','paid','siap_diambil',NULL,15,'2026-12-17 00:42:07','2026-12-17 00:42:07'),(17,1,5,5,'#QRH-20261217-005',29000,0,29000,'qris','paid','selesai',NULL,15,'2026-12-16 23:17:07','2026-12-16 23:17:07');
/*!40000 ALTER TABLE `order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_item`
--

DROP TABLE IF EXISTS `order_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_item` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `menu_id` bigint unsigned DEFAULT NULL,
  `menu_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` int unsigned NOT NULL,
  `qty` smallint unsigned NOT NULL,
  `subtotal` int unsigned NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_item_order_id_foreign` (`order_id`),
  KEY `order_item_menu_id_foreign` (`menu_id`),
  CONSTRAINT `order_item_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_item_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_item`
--

LOCK TABLES `order_item` WRITE;
/*!40000 ALTER TABLE `order_item` DISABLE KEYS */;
INSERT INTO `order_item` VALUES (1,1,73,'Nasi Goreng Katsu',16000,1,16000,'Pedas Sedang','2026-12-16 02:07:32','2026-12-16 02:07:32'),(2,1,1,'Aren Latte',19000,2,38000,'Less Sugar','2026-12-16 02:07:32','2026-12-16 02:07:32'),(3,2,2,'Dirty Matcha Latte',19000,1,19000,'Less Sugar','2026-12-16 02:07:32','2026-12-16 02:07:32'),(4,2,60,'Roti Bakar Coklat Keju',12000,1,12000,NULL,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(5,3,77,'Ayam Geprek',16000,2,32000,'Sambal pisah','2026-12-16 02:07:32','2026-12-16 02:07:32'),(6,3,34,'Lychee Tea',10000,2,20000,'Es normal','2026-12-16 02:07:32','2026-12-16 02:07:32'),(7,4,31,'Thai Tea',10000,2,20000,NULL,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(8,4,47,'French Fries',12000,1,12000,'Saos sambal','2026-12-16 02:07:32','2026-12-16 02:07:32'),(9,5,1,'Aren Latte',19000,1,19000,NULL,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(10,5,57,'Pancong Coklat Keju',10000,1,10000,NULL,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(11,6,1,'Aren Latte',19000,2,38000,'Normal Ice','2026-12-16 02:07:32','2026-12-16 02:07:32'),(12,6,50,'Mixed Platter',20000,1,20000,NULL,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(13,7,78,'Spaghetti Bolognaise Original',15000,2,30000,NULL,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(14,7,25,'Blueberry Cheese Drink',11000,2,22000,NULL,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(15,8,6,'Americano',16000,1,16000,'Less Ice','2026-12-16 02:07:32','2026-12-16 02:07:32'),(16,9,6,'Americano',16000,1,16000,NULL,'2026-12-16 02:50:25','2026-12-16 02:50:25'),(17,10,8,'Add Extra Shoot',6000,1,6000,NULL,'2026-12-16 02:53:35','2026-12-16 02:53:35'),(18,10,4,'Spanish Latte',18000,1,18000,NULL,'2026-12-16 02:53:35','2026-12-16 02:53:35'),(19,11,6,'Americano',16000,1,16000,NULL,'2026-12-16 03:33:59','2026-12-16 03:33:59'),(20,12,6,'Americano',16000,1,16000,NULL,'2026-12-16 03:48:10','2026-12-16 03:48:10'),(21,12,13,'ABC Klepon',8000,1,8000,NULL,'2026-12-16 03:48:10','2026-12-16 03:48:10'),(22,12,49,'Cireng',8000,2,16000,NULL,'2026-12-16 03:48:10','2026-12-16 03:48:10'),(23,12,52,'Dimsum Chili Oil',12000,1,12000,NULL,'2026-12-16 03:48:10','2026-12-16 03:48:10'),(24,12,1,'Aren Latte',19000,1,19000,NULL,'2026-12-16 03:48:10','2026-12-16 03:48:10'),(25,13,6,'Americano',16000,1,16000,NULL,'2026-12-17 00:56:41','2026-12-17 00:56:41'),(26,13,1,'Aren Latte',19000,2,38000,NULL,'2026-12-17 00:56:41','2026-12-17 00:56:41'),(27,14,2,'Dirty Matcha Latte',19000,1,19000,'Less Sugar','2026-12-17 01:17:07','2026-12-17 01:17:07'),(28,14,60,'Roti Bakar Coklat Keju',12000,1,12000,NULL,'2026-12-17 01:17:07','2026-12-17 01:17:07'),(29,15,77,'Ayam Geprek',16000,2,32000,'Sambal pisah','2026-12-17 01:17:07','2026-12-17 01:17:07'),(30,15,34,'Lychee Tea',10000,2,20000,'Es normal','2026-12-17 01:17:07','2026-12-17 01:17:07'),(31,16,31,'Thai Tea',10000,2,20000,NULL,'2026-12-17 01:17:07','2026-12-17 01:17:07'),(32,16,47,'French Fries',12000,1,12000,'Saos sambal','2026-12-17 01:17:07','2026-12-17 01:17:07'),(33,17,1,'Aren Latte',19000,1,19000,NULL,'2026-12-17 01:17:07','2026-12-17 01:17:07'),(34,17,57,'Pancong Coklat Keju',10000,1,10000,NULL,'2026-12-17 01:17:07','2026-12-17 01:17:07');
/*!40000 ALTER TABLE `order_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int unsigned NOT NULL,
  `status` enum('pending','paid','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `dummy_reference_number` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_order_id_foreign` (`order_id`),
  CONSTRAINT `payment_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment`
--

LOCK TABLES `payment` WRITE;
/*!40000 ALTER TABLE `payment` DISABLE KEYS */;
INSERT INTO `payment` VALUES (1,1,'qris',54000,'paid','2026-12-16 01:55:32','QRH-DEMO-1','2026-12-16 02:07:32','2026-12-16 02:07:32'),(2,2,'qris',31000,'paid','2026-12-16 01:59:32','QRH-DEMO-2','2026-12-16 02:07:32','2026-12-16 02:07:32'),(3,3,'e-wallet',52000,'paid','2026-12-16 01:45:32','QRH-DEMO-3','2026-12-16 02:07:32','2026-12-16 02:07:32'),(4,4,'tunai',32000,'paid','2026-12-16 01:32:32','QRH-DEMO-4','2026-12-16 02:07:32','2026-12-16 02:07:32'),(5,5,'qris',29000,'paid','2026-12-16 00:07:32','QRH-DEMO-5','2026-12-16 02:07:32','2026-12-16 02:07:32'),(6,6,'qris',58000,'paid','2026-12-15 07:15:00','QRH-DEMO-6','2026-12-16 02:07:32','2026-12-16 02:07:32'),(7,7,'transfer_bank',52000,'paid','2026-12-14 09:40:00','QRH-DEMO-7','2026-12-16 02:07:32','2026-12-16 02:07:32'),(8,8,'qris',16000,'failed',NULL,NULL,'2026-12-16 02:07:32','2026-12-16 02:07:32'),(9,9,'qris',16000,'paid','2026-12-16 02:50:34','QRH-SIM-Q0QVDNLQ','2026-12-16 02:50:25','2026-12-16 02:50:34'),(10,10,'qris',24000,'failed',NULL,NULL,'2026-12-16 02:53:35','2026-12-16 02:55:44'),(11,11,'tunai',16000,'paid','2026-12-16 03:34:10','QRH-SIM-7BUIWABW','2026-12-16 03:33:59','2026-12-16 03:34:10'),(12,12,'qris',71000,'paid','2026-12-16 03:48:49','QRH-SIM-JIBWPGFX','2026-12-16 03:48:10','2026-12-16 03:48:49'),(13,13,'qris',54000,'pending',NULL,NULL,'2026-12-17 00:56:41','2026-12-17 00:56:41'),(14,14,'qris',31000,'paid','2026-12-17 01:09:07','QRH-DEMO-14','2026-12-17 01:17:07','2026-12-17 01:17:07'),(15,15,'e-wallet',52000,'paid','2026-12-17 00:55:07','QRH-DEMO-15','2026-12-17 01:17:07','2026-12-17 01:17:07'),(16,16,'tunai',32000,'paid','2026-12-17 00:42:07','QRH-DEMO-16','2026-12-17 01:17:07','2026-12-17 01:17:07'),(17,17,'qris',29000,'paid','2026-12-16 23:17:07','QRH-DEMO-17','2026-12-17 01:17:07','2026-12-17 01:17:07');
/*!40000 ALTER TABLE `payment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('7NsgDzx5HnWVJoKBCezk6TFcCVpcf4etWN6vY0tW',NULL,'114.10.76.17','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','eyJfdG9rZW4iOiJlUTY0cmdZcnRFQllTemVhZjY2VXI0MkNJblpLY2NKdGROWmpVVFlGIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cHM6XC9cL2NvbXBhdGliaWxpdHktcGhhbnRvbS1idWNrcy1ncmFudHMudHJ5Y2xvdWRmbGFyZS5jb21cL293bmVyIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwczpcL1wvY29tcGF0aWJpbGl0eS1waGFudG9tLWJ1Y2tzLWdyYW50cy50cnljbG91ZGZsYXJlLmNvbVwvY2hlY2tvdXQiLCJyb3V0ZSI6ImN1c3RvbWVyLmNoZWNrb3V0LmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidGFibGVfaWQiOjEsInRhYmxlX251bWJlciI6IjAxIiwicXJoeXRtX2NhcnQiOnsiOF9kNDFkOGNkOThmMDBiMjA0ZTk4MDA5OThlY2Y4NDI3ZSI6eyJtZW51X2lkIjo4LCJxdHkiOjEsIm5vdGVzIjpudWxsfX19',1797494203),('97DncuPDxePSj9DcxrjB8KQkDOZjlggnl2y0o6Jp',NULL,'202.51.197.81','Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.2 Mobile/15E148 Safari/604.1','eyJfdG9rZW4iOiJmYW9NSVJ0b1RoakRaNTBMMWR0TWpBNEVlWnlES29CS0UwaEhWM1lnIiwidGFibGVfaWQiOjIsInRhYmxlX251bWJlciI6IjAyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9jb21wYXRpYmlsaXR5LXBoYW50b20tYnVja3MtZ3JhbnRzLnRyeWNsb3VkZmxhcmUuY29tXC9wYXltZW50XC8xM1wvcXJpcyIsInJvdXRlIjoiY3VzdG9tZXIucGF5bWVudC5wcm9jZWVkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiY3VzdG9tZXJfaWQiOjgsImN1c3RvbWVyX25hbWUiOiJ3eWEiLCJjdXN0b21lcl9vcmRlcl9pZHMiOlsxM119',1797494202),('c87RqdPDx54HN7pCPzBaq3W1go0z47TMFEJvNaV3',NULL,'82.158.131.182','WhatsApp/2.23.20.0','eyJfdG9rZW4iOiJ1dzM2NXB0ZzQwbjFoYXRQUUFjTFpWaUFVSk1Ha0hhQXFYRkl4Y1ZwIiwidGFibGVfaWQiOjEsInRhYmxlX251bWJlciI6IjAxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9jb21wYXRpYmlsaXR5LXBoYW50b20tYnVja3MtZ3JhbnRzLnRyeWNsb3VkZmxhcmUuY29tIiwicm91dGUiOiJjdXN0b21lci5zcGxhc2gifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797494095),('CF38pQ9bPeC64HimVa8qON9NNgyFljyHHotqk1q0',NULL,'82.158.131.182','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','eyJfdG9rZW4iOiJWbmlSekxFd0lQcHNiRFF6Z1ZCNUV0MkV2aW1NSHVETXV0TWJuR1F0IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cHM6XC9cL2NvbXBhdGliaWxpdHktcGhhbnRvbS1idWNrcy1ncmFudHMudHJ5Y2xvdWRmbGFyZS5jb21cL293bmVyIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwczpcL1wvY29tcGF0aWJpbGl0eS1waGFudG9tLWJ1Y2tzLWdyYW50cy50cnljbG91ZGZsYXJlLmNvbVwvbWVudSIsInJvdXRlIjoiY3VzdG9tZXIubWVudS5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInRhYmxlX2lkIjoyLCJ0YWJsZV9udW1iZXIiOiIwMiJ9',1797494943),('GJSxer1BiY3g5Scfq68xKVes8PVG71Hb4Uhc9MPI',NULL,'82.158.131.182','WhatsApp/2.23.20.0','eyJfdG9rZW4iOiJGVkwyeDJjaGZaUWFuM2RpOFZsQVRxQmdpZnVLdkhreDR0U1JFNE1kIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cHM6XC9cL2NvbXBhdGliaWxpdHktcGhhbnRvbS1idWNrcy1ncmFudHMudHJ5Y2xvdWRmbGFyZS5jb21cL3N0YWZmIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwczpcL1wvY29tcGF0aWJpbGl0eS1waGFudG9tLWJ1Y2tzLWdyYW50cy50cnljbG91ZGZsYXJlLmNvbVwvc3RhZmYiLCJyb3V0ZSI6InN0YWZmLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1797494096),('Hxq3U8hp4qcxwgl25kRWByDoTJFqS6N0MHPQyf4Q',NULL,'82.158.131.182','WhatsApp/2.23.20.0','eyJfdG9rZW4iOiJqaFV0S1dPM3c1QmFoYzlKc0p1cmsyaDFIRGxaa1B2a3ZTQXNiNFhoIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9jb21wYXRpYmlsaXR5LXBoYW50b20tYnVja3MtZ3JhbnRzLnRyeWNsb3VkZmxhcmUuY29tXC9vd25lclwvbG9naW4iLCJyb3V0ZSI6Im93bmVyLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797494103),('mFcVEbXdGx6v03iKbmcOgRWwfILERF2Bl731QWBF',2,'202.51.197.81','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','eyJfdG9rZW4iOiJZbEo5ZzJCNU5YdkczTFMzekxJWHNMOGZnUHVoSTlZejh5QzA5MVpxIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9jb21wYXRpYmlsaXR5LXBoYW50b20tYnVja3MtZ3JhbnRzLnRyeWNsb3VkZmxhcmUuY29tXC9zdGFmZlwvb3JkZXJcL3BvbGwiLCJyb3V0ZSI6InN0YWZmLm9yZGVyLnBvbGwifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiIyMmRjMmM4ZjA3NzA2NzdmYTZkNWUyMWRiM2YzMTJmZTNlYzBiNTQ1ODJjMjQwNWU1ZTRjYjEzZTQxNDFhMmFlIn0=',1797495364),('QLHfbEpkYhcps1m56NJkU8iVBgukiGEGLDT0UfpA',2,'202.51.197.81','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJBRTQwMG5INkFyTWhMU0xSYnFoeG95Ykw0U3I0TVB5MTdpYmFEaGoyIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9jb21wYXRpYmlsaXR5LXBoYW50b20tYnVja3MtZ3JhbnRzLnRyeWNsb3VkZmxhcmUuY29tXC9zdGFmZlwvb3JkZXJcL3BvbGwiLCJyb3V0ZSI6InN0YWZmLm9yZGVyLnBvbGwifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiIyMmRjMmM4ZjA3NzA2NzdmYTZkNWUyMWRiM2YzMTJmZTNlYzBiNTQ1ODJjMjQwNWU1ZTRjYjEzZTQxNDFhMmFlIn0=',1797496324),('rOY3cnMeaVq81U86qAih7M1bXiaYYqw9exp80Jai',NULL,'82.158.131.182','WhatsApp/2.23.20.0','eyJfdG9rZW4iOiJzNjU2VW1xMU1haUZqZDV6TVFhUTJ6dGlqVWpxME1RNlpiczE5aE1vIiwidGFibGVfaWQiOjEsInRhYmxlX251bWJlciI6IjAxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9jb21wYXRpYmlsaXR5LXBoYW50b20tYnVja3MtZ3JhbnRzLnRyeWNsb3VkZmxhcmUuY29tXC9ob21lIiwicm91dGUiOiJjdXN0b21lci5ob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797494085),('SK1Y45RXxmpAwTzyPtrNpbaZK5JRLoRvYSTMk4ye',NULL,'82.158.131.182','WhatsApp/2.23.20.0','eyJfdG9rZW4iOiJwT0VJUnp6RWFlSWxmaGZxRVBSVEJSTDE2bnFhdk5Zc0luYVdVWEIxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9jb21wYXRpYmlsaXR5LXBoYW50b20tYnVja3MtZ3JhbnRzLnRyeWNsb3VkZmxhcmUuY29tXC9zdGFmZlwvbG9naW4iLCJyb3V0ZSI6InN0YWZmLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797494096),('T8zD7s2MPIH514KrqjaXEIsgiHRYuANP7Hg0lLqP',NULL,'82.158.131.182','WhatsApp/2.23.20.0','eyJfdG9rZW4iOiIxY25POU9HbFhEN0xkU3lRTVg5Y2RLRUdUOHNlV3hsNGxURnh0bGRBIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cHM6XC9cL2NvbXBhdGliaWxpdHktcGhhbnRvbS1idWNrcy1ncmFudHMudHJ5Y2xvdWRmbGFyZS5jb21cL293bmVyIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwczpcL1wvY29tcGF0aWJpbGl0eS1waGFudG9tLWJ1Y2tzLWdyYW50cy50cnljbG91ZGZsYXJlLmNvbVwvb3duZXIiLCJyb3V0ZSI6Im93bmVyLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1797494102),('vBNyBeMiR3qUwJQHOltaHkmGDotwCulT2xKEdiy5',NULL,'140.213.30.227','Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.2 Mobile/15E148 Safari/604.1','eyJfdG9rZW4iOiI0dzNjVFI3NTR0ZWowRUpZekxkejBwTEVwNXRKRmVmWEZNUTBNbmxUIiwidGFibGVfaWQiOjIsInRhYmxlX251bWJlciI6IjAyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9jb21wYXRpYmlsaXR5LXBoYW50b20tYnVja3MtZ3JhbnRzLnRyeWNsb3VkZmxhcmUuY29tXC9ob21lIiwicm91dGUiOiJjdXN0b21lci5ob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797503656),('VI11er2nLHr5pFh7zyFktoUWUjDP6cTnwvnNZ1AH',2,'82.158.131.182','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','eyJfdG9rZW4iOiIyM3RVclg4WldxdTFZVkJGWmY3bDhYOTloU2kxcnpiaEh1YXBVV1ZVIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cHM6XC9cL2NvbXBhdGliaWxpdHktcGhhbnRvbS1idWNrcy1ncmFudHMudHJ5Y2xvdWRmbGFyZS5jb21cL3N0YWZmXC9wb3MiLCJyb3V0ZSI6InN0YWZmLnBvcy5jcmVhdGUifSwidXJsIjpbXSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiMjJkYzJjOGYwNzcwNjc3ZmE2ZDVlMjFkYjNmMzEyZmUzZWMwYjU0NTgyYzI0MDVlNWU0Y2IxM2U0MTQxYTJhZSIsInRhYmxlX2lkIjoxLCJ0YWJsZV9udW1iZXIiOiIwMSJ9',1797502113),('zyvPvvGdETlSTowl7c098tAmfIbz6OxcRO07aUwY',NULL,'202.51.197.81','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJaRGhBZ2JzaVJLTURIaWlUQ25DZGs1T25icTcwZkR2Wk5wNGo0T0lKIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cHM6XC9cL2NvbXBhdGliaWxpdHktcGhhbnRvbS1idWNrcy1ncmFudHMudHJ5Y2xvdWRmbGFyZS5jb21cL3N0YWZmXC9vcmRlciJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cHM6XC9cL2NvbXBhdGliaWxpdHktcGhhbnRvbS1idWNrcy1ncmFudHMudHJ5Y2xvdWRmbGFyZS5jb21cL3N0YWZmXC9sb2dpbiIsInJvdXRlIjoic3RhZmYubG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797494469);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `table`
--

DROP TABLE IF EXISTS `table`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `table` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `table_number` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_slug` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `table_table_number_unique` (`table_number`),
  UNIQUE KEY `table_qr_slug_unique` (`qr_slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `table`
--

LOCK TABLES `table` WRITE;
/*!40000 ALTER TABLE `table` DISABLE KEYS */;
INSERT INTO `table` VALUES (1,'01','meja-01',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(2,'02','meja-02',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(3,'03','meja-03',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(4,'04','meja-04',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(5,'05','meja-05',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(6,'06','meja-06',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(7,'07','meja-07',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(8,'08','meja-08',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(9,'09','meja-09',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(10,'10','meja-10',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(11,'11','meja-11',1,'2026-12-16 01:48:34','2026-12-16 01:48:34'),(12,'12','meja-12',1,'2026-12-16 01:48:34','2026-12-16 01:48:34');
/*!40000 ALTER TABLE `table` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('owner','staff','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `outlet_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Warkop Rindang Teduh',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_username_unique` (`username`),
  UNIQUE KEY `user_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'Owner Warkop Rindang Teduh','owner','owner@rindangteduh.local',NULL,'$2y$12$daXUP5DxT8X4ZOEhvhTfJeyREd3ajGsP5r7WW8XvBzjWi5txNEoae','owner',NULL,'Warkop Rindang Teduh',NULL,'2026-12-16 01:48:33','2026-12-17 01:25:00'),(2,'Budi (Barista)','STF001','stf001@rindangteduh.local',NULL,'$2y$12$ZNLCCk18dIS9vVu9.B8V9O42vbVB69DGmPqPYT8zy4OmpnNpFthH2','staff','Pagi (08:00 - 16:00)','Warkop Rindang Teduh',NULL,'2026-12-16 01:48:34','2026-12-17 01:25:00'),(3,'Siti (Barista)','STF002','stf002@rindangteduh.local',NULL,'$2y$12$2uiEirnxIiYRplPxA8bCdeQfs.JOUFQF40tMn4.53GdsrRuNBtCVi','staff','Sore (15:00 - 23:00)','Warkop Rindang Teduh',NULL,'2026-12-16 01:48:34','2026-12-17 01:25:00'),(4,'Andi (Dapur/Bar)','STF003','stf003@rindangteduh.local',NULL,'$2y$12$t2t0.noROiMtL843.zNaUePlJ7/nl6zccG2aFTd6qh5Dv2L2bgRhS','staff','Sore (15:00 - 23:00)','Warkop Rindang Teduh',NULL,'2026-12-16 01:48:34','2026-12-17 01:25:01');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-25 18:27:14
