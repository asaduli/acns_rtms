/*!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.6.18-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: acns
-- ------------------------------------------------------
-- Server version	10.6.18-MariaDB-0ubuntu0.22.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `appointment`
--

DROP TABLE IF EXISTS `appointment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `appointment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `information` text DEFAULT NULL,
  `type` enum('1','2') NOT NULL COMMENT '1 => general , 2 => battalion appointment',
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '1 => active , 2 => inactive',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointment`
--

LOCK TABLES `appointment` WRITE;
/*!40000 ALTER TABLE `appointment` DISABLE KEYS */;
INSERT INTO `appointment` VALUES (1,'General Officer Commanding','GOC',NULL,'1',1,'1','2018-03-04 05:39:33',1,'2021-02-02 02:16:59',1),(2,'Military Secretary','MS',NULL,'1',2,'1','2018-03-04 05:48:47',1,'2019-09-20 19:38:12',1),(3,'Chief of Army Staff','CAS',NULL,'1',3,'1','2018-03-29 05:32:03',3,'2019-07-04 17:47:41',1),(4,'Director','Dir',NULL,'1',4,'1','2018-04-02 10:07:40',18,'2019-09-20 19:38:12',18),(5,'Commandant','Comdt',NULL,'1',5,'1','2018-04-02 10:08:30',18,'2019-09-20 19:38:12',18),(6,'Commander','Comd',NULL,'1',6,'1','2018-04-02 10:08:55',18,'2019-09-20 19:38:12',18),(7,'Chief Evaluator','CE',NULL,'1',7,'1','2018-04-02 10:09:47',18,'2019-09-20 19:38:12',18),(8,'Chief of Doctrine Division','CODD',NULL,'1',8,'1','2018-04-02 10:10:04',18,'2019-09-21 20:02:45',18),(9,'Chief Instructor','CI',NULL,'1',9,'1','2018-04-02 10:10:27',18,'2019-09-20 19:38:12',18),(10,'Colonel Staff','Col Staff',NULL,'1',10,'1','2018-04-02 10:10:49',18,'2019-09-20 19:38:12',18),(11,'General Staff Officer 1','GSO 1',NULL,'1',11,'1','2018-04-02 10:11:09',18,'2019-09-20 19:38:12',18),(12,'General Staff Officer 1 (Coord)','GSO 1 (Coord)',NULL,'1',12,'1','2018-04-02 10:11:28',18,'2019-09-20 19:38:12',18),(13,'General Staff Officer 1 (Trg)','GSO 1 (Trg)',NULL,'1',13,'1','2018-04-02 10:11:51',18,'2019-09-20 19:38:12',18),(14,'General Staff Officer 1 (R&D)','GSO 1 (R&D)',NULL,'1',14,'1','2018-04-02 10:12:07',18,'2019-09-20 19:38:12',18),(15,'General Staff Officer 2','GSO 2 (Coord)',NULL,'1',15,'1','2018-04-02 10:12:25',18,'2019-09-20 19:38:12',18),(16,'General Staff Officer 2 (Training)','GSO 2 (Trg)',NULL,'1',16,'1','2018-04-05 13:30:05',18,'2019-09-20 19:38:12',18),(17,'Officer In Charge','OIC',NULL,'1',17,'1','2018-04-08 14:20:13',18,'2019-09-20 19:38:12',18),(18,'Adjutant','Adjt',NULL,'1',18,'1','2018-04-26 23:23:11',26,'2019-09-21 20:02:45',1),(19,'Cell OIC','Cell OIC',NULL,'1',19,'1','2019-08-23 21:20:44',1,'2023-12-24 06:42:44',1),(20,'Adjutant General','AG',NULL,'1',20,'1','2019-09-18 20:33:54',1,'2019-09-18 20:35:31',1),(21,'General Officer Commanding ARTDOC','GOC ARTDOC',NULL,'1',21,'1','2019-09-18 20:34:31',1,'2019-09-20 19:36:12',1),(22,'Chief of General Staff','CGS',NULL,'1',22,'1','2019-09-18 20:34:58',1,'2019-09-20 19:35:27',1),(23,'Assistant Adjutant General','AAG',NULL,'1',23,'1','2019-09-18 20:37:08',1,'2019-09-20 19:38:12',1),(24,'Deputy Assistant Adjutant General','DAAG',NULL,'1',24,'1','2019-09-18 20:38:02',1,'2019-09-20 19:38:12',1),(25,'Coy Comd','Coy Comd',NULL,'1',25,'1','2019-09-18 20:39:53',1,'2019-09-20 19:38:12',1),(26,'Education Officer','AEC',NULL,'1',26,'1','2021-02-02 02:46:19',1,'2021-02-02 02:46:19',1),(27,'Female Rect OIC','Capt',NULL,'1',27,'1','2023-03-05 18:15:46',1,'2023-03-05 18:16:17',1),(28,'Cell Clerk','Cell Clk',NULL,'1',28,'1','2023-12-24 06:48:51',1,'2023-12-24 06:48:52',1),(29,'BSR','BSR',NULL,'2',29,'1','2024-03-12 15:29:24',11,'2024-03-12 15:29:25',11),(30,'BASR','BASR',NULL,'2',30,'1','2024-03-12 15:30:27',11,'2024-03-12 15:30:28',11),(31,'BQMRR','BQMRR',NULL,'2',31,'1','2024-03-12 15:31:02',11,'2024-03-12 15:31:02',11),(32,'BCR','BCR',NULL,'2',32,'1','2024-03-12 15:33:00',11,'2024-03-12 15:33:01',11),(33,'BGR','BGR',NULL,'2',33,'1','2024-03-12 15:33:17',11,'2024-03-12 15:33:17',11),(34,'BAQMR','BAQMR',NULL,'2',34,'1','2024-03-12 15:33:44',11,'2024-03-12 15:33:45',11),(35,'BACR','BACR',NULL,'2',35,'1','2024-03-12 15:35:24',11,'2024-03-12 15:35:25',11),(36,'BAGR','BAGR',NULL,'2',36,'1','2024-03-12 15:43:29',11,'2024-03-12 15:43:30',11),(37,'CSR','CSR',NULL,'2',37,'1','2024-03-12 15:44:49',11,'2024-03-12 15:44:55',11),(38,'CASR','CASR',NULL,'2',38,'1','2024-03-12 15:44:49',11,'2024-03-12 15:44:55',11),(39,'CQMR','CQMR',NULL,'2',39,'1','2024-03-12 15:46:54',11,'2024-03-12 15:46:55',11),(40,'CAQMR','CAQMR',NULL,'2',40,'1','2024-03-12 15:47:20',11,'2024-03-12 15:47:21',11),(41,'CCR','CCR',NULL,'2',41,'1','2024-03-12 15:49:24',11,'2024-03-12 15:49:25',11),(42,'CACR','CACR',NULL,'2',42,'1','2024-03-12 15:50:20',11,'2024-03-12 15:50:21',11),(43,'CGR','CGR',NULL,'2',43,'1','2024-03-12 15:50:41',11,'2024-03-12 15:50:42',11),(44,'CAGR','CAGR',NULL,'2',44,'1','2024-03-12 15:51:02',11,'2024-03-12 15:51:03',11),(45,'CDR','CDR',NULL,'2',45,'1','2024-03-12 15:56:33',11,'2024-03-12 15:56:35',11),(46,'CADR','CADR',NULL,'2',46,'1','2024-03-12 15:56:55',11,'2024-03-12 15:56:35',11),(47,'PSR','PSR',NULL,'2',47,'1','2024-03-12 15:57:36',11,'2024-03-12 15:57:36',11),(48,'RECT','RECT',NULL,'2',48,'1','2024-03-12 15:58:06',11,'2024-03-12 15:58:07',11);
/*!40000 ALTER TABLE `appointment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `arms_service`
--

DROP TABLE IF EXISTS `arms_service`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `arms_service` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `arms_service`
--

LOCK TABLES `arms_service` WRITE;
/*!40000 ALTER TABLE `arms_service` DISABLE KEYS */;
INSERT INTO `arms_service` VALUES (16,'Armed Forces Nursing Svc','AFNS',17,1,'2018-03-05 05:57:50',1,'2018-04-16 10:35:05',26),(17,'Signals','Sigs',4,1,'2018-03-05 05:58:30',1,'2018-04-02 09:58:23',18),(18,'Armoured','Armr',1,1,'2018-04-02 09:57:11',18,'2019-07-04 09:21:17',1),(19,'Artillery','Arty',2,1,'2018-04-02 09:57:31',18,'2018-04-02 09:57:31',18),(20,'Engineers','Engrs',3,1,'2018-04-02 09:57:44',18,'2018-04-02 09:57:44',18),(21,'East Bengal Regiment','EB',5,1,'2018-04-02 09:58:38',18,'2019-09-18 20:41:49',1),(22,'Bangladesh Infantry Regiment','BIR',6,1,'2018-04-02 09:58:54',18,'2018-04-02 09:58:54',18),(23,'Army Aviation','Avn',7,1,'2018-04-02 09:59:08',18,'2018-04-02 09:59:08',18),(24,'Army Supply Corps','ASC',8,1,'2018-04-02 09:59:24',18,'2018-04-02 09:59:24',18),(25,'Army Medical Corps','AMC',9,1,'2018-04-02 09:59:41',18,'2018-04-02 09:59:41',18),(26,'Ordnance','Ord',10,1,'2018-04-02 09:59:55',18,'2018-04-02 09:59:55',18),(27,'Electrical and Mechanical Engineering','EME',11,1,'2018-04-02 10:00:11',18,'2018-04-02 10:00:11',18),(28,'Remount, Veterinary and Farm Corps','RV&FC',12,1,'2018-04-02 10:00:24',18,'2018-04-02 10:00:24',18),(29,'Army Dental Corps','ADC',13,1,'2018-04-02 10:00:43',18,'2018-04-02 10:00:43',18),(30,'Corps of Military Police','CMP',14,1,'2018-04-02 10:01:00',18,'2018-04-02 10:01:00',18),(31,'Army Education Corps','AEC',15,1,'2018-04-02 10:01:35',18,'2018-04-03 14:02:23',18),(32,'Army Corps of Clerks','ACC',16,1,'2018-04-02 10:01:50',18,'2018-04-02 10:01:50',18);
/*!40000 ALTER TABLE `arms_service` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `batches`
--

DROP TABLE IF EXISTS `batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `batches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_year_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_wt` decimal(10,2) NOT NULL,
  `planned_rect` int(11) NOT NULL,
  `daily_period` int(11) unsigned NOT NULL,
  `initial_date` date NOT NULL,
  `termination_date` date NOT NULL,
  `no_of_weeks` int(11) NOT NULL,
  `short_info` varchar(255) DEFAULT NULL,
  `status` enum('0','1','2') NOT NULL DEFAULT '0' COMMENT '0 = InActive,1 = Active 2=Close',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `training_year_id` (`training_year_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `batches`
--

LOCK TABLES `batches` WRITE;
/*!40000 ALTER TABLE `batches` DISABLE KEYS */;
INSERT INTO `batches` VALUES (1,1,'93 GEN Rect Batch 2024',100.00,863,6,'2024-03-03','2024-11-07',36,'GEN RECT BATCH','1','2024-09-15 19:29:23',1,'2024-09-15 19:29:28',1);
/*!40000 ALTER TABLE `batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `battery`
--

DROP TABLE IF EXISTS `battery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `battery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `center_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `battery`
--

LOCK TABLES `battery` WRITE;
/*!40000 ALTER TABLE `battery` DISABLE KEYS */;
INSERT INTO `battery` VALUES (1,1,'Mujib Bty','Muj',1,'1','2023-12-23 14:40:54',1,'2024-09-13 16:15:35',1),(2,1,'Mushfiq Bty','Mus',2,'1','2023-12-23 14:41:09',1,'2024-09-13 16:16:21',1),(3,1,'Nasir Bty','Nas',3,'1','2023-12-23 14:41:32',1,'2024-09-13 16:16:55',1),(4,1,'Rowshan ara Bty','Row',4,'1','2023-12-23 14:41:42',1,'2024-09-13 16:17:32',1),(5,1,'battery 5','battery 5',5,'1','2023-12-23 14:46:00',1,'2023-12-23 14:46:00',1),(6,1,'battery 6','battery 6',6,'1','2023-12-23 14:46:12',1,'2023-12-23 14:46:12',1);
/*!40000 ALTER TABLE `battery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `battery_to_squad`
--

DROP TABLE IF EXISTS `battery_to_squad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `battery_to_squad` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `battery_id` int(11) NOT NULL,
  `squad_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `battery_to_squad`
--

LOCK TABLES `battery_to_squad` WRITE;
/*!40000 ALTER TABLE `battery_to_squad` DISABLE KEYS */;
/*!40000 ALTER TABLE `battery_to_squad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `board`
--

DROP TABLE IF EXISTS `board`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `board` (
  `id` int(2) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `board`
--

LOCK TABLES `board` WRITE;
/*!40000 ALTER TABLE `board` DISABLE KEYS */;
INSERT INTO `board` VALUES (1,'Barisal'),(2,'Chittagong'),(3,'Comilla'),(4,'Dhaka'),(5,'Dinajpur'),(6,'Jessore'),(7,'Mymensingh'),(8,'Rajshahi'),(9,'Sylhet'),(10,'Technical'),(11,' Madrasah ');
/*!40000 ALTER TABLE `board` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch`
--

DROP TABLE IF EXISTS `branch`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(100) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '"1"=>"Active", "2"=>"Inactive"',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch`
--

LOCK TABLES `branch` WRITE;
/*!40000 ALTER TABLE `branch` DISABLE KEYS */;
INSERT INTO `branch` VALUES (1,'PT Branch','PT Br',1,'1','2023-10-30 06:09:42',1,'2024-07-30 10:49:57',1),(2,'BMR Branch','BMR Branch',6,'1','2023-10-30 06:10:01',1,'2024-08-01 14:00:38',1),(3,'Firing Branch','Firing Br',3,'1','2023-10-30 06:10:29',1,'2024-07-30 10:51:27',1),(4,'Drill Branch','Drill Br',2,'1','2023-10-30 06:10:49',1,'2024-07-30 10:50:19',1),(5,'Wpn Trg Branch','Wpn Trg Br',4,'1','2023-12-23 12:45:34',1,'2024-07-30 10:51:45',1),(6,'Tac Branch','Tac Br',5,'1','2023-12-23 12:45:48',1,'2024-07-30 10:57:13',1),(7,'Education Branch','Education Br',8,'1','2023-12-23 12:46:19',1,'2024-07-30 10:58:11',1);
/*!40000 ALTER TABLE `branch` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_to_batch`
--

DROP TABLE IF EXISTS `branch_to_batch`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch_to_batch` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `branch_oic_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `batch_id_branch_id` (`batch_id`,`branch_id`),
  KEY `batch_id` (`batch_id`),
  KEY `cell_id` (`branch_id`) USING BTREE,
  KEY `cell_oic_id` (`branch_oic_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_to_batch`
--

LOCK TABLES `branch_to_batch` WRITE;
/*!40000 ALTER TABLE `branch_to_batch` DISABLE KEYS */;
INSERT INTO `branch_to_batch` VALUES (1,1,1,3,'2024-09-18 18:31:53',1),(2,1,4,5,'2024-09-18 18:31:53',1),(3,1,3,6,'2024-09-18 18:31:53',1),(4,1,5,7,'2024-09-18 18:31:53',1),(5,1,6,8,'2024-09-18 18:31:53',1),(6,1,2,11,'2024-09-18 18:31:53',1),(7,1,7,10,'2024-09-18 18:31:53',1);
/*!40000 ALTER TABLE `branch_to_batch` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_to_subject`
--

DROP TABLE IF EXISTS `branch_to_subject`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch_to_subject` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `subject_id` (`subject_id`),
  KEY `cell_id` (`branch_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_to_subject`
--

LOCK TABLES `branch_to_subject` WRITE;
/*!40000 ALTER TABLE `branch_to_subject` DISABLE KEYS */;
INSERT INTO `branch_to_subject` VALUES (1,1,1,1,'2024-09-18 18:32:14',1),(2,1,4,2,'2024-09-18 18:32:14',1),(3,1,3,3,'2024-09-18 18:32:14',1),(4,1,5,4,'2024-09-18 18:32:14',1),(5,1,6,5,'2024-09-18 18:32:14',1),(6,1,2,6,'2024-09-18 18:32:14',1),(7,1,7,10,'2024-09-18 18:32:14',1);
/*!40000 ALTER TABLE `branch_to_subject` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bru`
--

DROP TABLE IF EXISTS `bru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bru` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bru`
--

LOCK TABLES `bru` WRITE;
/*!40000 ALTER TABLE `bru` DISABLE KEYS */;
INSERT INTO `bru` VALUES (1,'Rangpur',1,'1','2024-03-12 15:10:38',11,'2024-03-12 15:10:39',11),(2,'Bogura',2,'1','2024-03-12 15:10:58',11,'2024-03-12 15:10:59',11),(3,'Rajshahi',3,'1','2024-03-12 15:12:46',11,'2024-03-12 15:12:47',11),(4,'Ghatail',4,'1','2024-03-12 15:13:18',11,'2024-03-12 15:13:18',11),(5,'Jashore',5,'1','2024-03-12 15:13:36',11,'2024-03-12 15:13:36',11),(6,'Khulna',6,'1','2024-03-12 15:14:03',11,'2024-03-12 15:14:04',11),(7,'Cumilla',7,'1','2024-03-12 15:14:36',11,'2024-03-12 15:14:37',11),(8,'Chattogram',8,'1','2024-03-12 15:15:02',11,'2024-03-12 15:15:03',11),(9,'Dhaka',9,'1','2024-03-12 15:15:19',11,'2024-03-12 15:15:19',11);
/*!40000 ALTER TABLE `bru` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `center`
--

DROP TABLE IF EXISTS `center`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `center` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `contact_info` text DEFAULT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `center`
--

LOCK TABLES `center` WRITE;
/*!40000 ALTER TABLE `center` DISABLE KEYS */;
INSERT INTO `center` VALUES (1,'EBRC','Chattogram Cantt',NULL,NULL,1,'1','2019-05-29 20:40:32',1,'2023-12-18 11:17:31',1);
/*!40000 ALTER TABLE `center` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `character_assessment`
--

DROP TABLE IF EXISTS `character_assessment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `character_assessment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `module_wise_obsn` enum('0','1') NOT NULL COMMENT '''1''=>No, ''2''=>''Yes''',
  `status` enum('1','2') NOT NULL COMMENT '''1''=>''Active'', ''2''=>''Inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `character_assessment`
--

LOCK TABLES `character_assessment` WRITE;
/*!40000 ALTER TABLE `character_assessment` DISABLE KEYS */;
INSERT INTO `character_assessment` VALUES (4,'Mutual Assessment',9,'0','1','2023-11-12 06:12:40',1,'2024-07-30 10:03:09',1),(5,'Squad PT Instructor',4,'1','1','2024-07-29 15:25:09',1,'2024-07-30 09:57:24',1),(6,'Bty Comd',1,'0','1','2024-07-30 09:55:32',1,'2024-08-08 11:56:53',1),(7,'Bty Instructor JCO',2,'0','1','2024-07-30 09:56:34',1,'2024-08-08 11:57:00',1),(8,'Squad Comd',3,'0','1','2024-07-30 09:57:12',1,'2024-08-08 11:57:08',1),(9,'Squad Drill Instructor',5,'1','1','2024-07-30 10:00:57',1,'2024-07-30 10:00:57',1),(10,'Squad BMR Instructor',6,'1','1','2024-07-30 10:01:29',1,'2024-07-30 10:01:29',1),(11,'Squad Wpn Instructor',7,'1','1','2024-07-30 10:02:16',1,'2024-07-30 10:02:17',1),(12,'Squad TAC Instructor',8,'1','1','2024-07-30 10:02:59',1,'2024-07-30 10:03:09',1),(13,'Boxing',10,'0','1','2024-07-30 10:07:02',1,'2024-07-30 10:07:02',1);
/*!40000 ALTER TABLE `character_assessment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `character_assessment_marking`
--

DROP TABLE IF EXISTS `character_assessment_marking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `character_assessment_marking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `mark` decimal(10,6) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `batch_id_role_id_recruit_id` (`batch_id`,`role_id`,`recruit_id`),
  KEY `batch_id` (`batch_id`),
  KEY `role_id` (`role_id`),
  KEY `recruit_id` (`recruit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `character_assessment_marking`
--

LOCK TABLES `character_assessment_marking` WRITE;
/*!40000 ALTER TABLE `character_assessment_marking` DISABLE KEYS */;
/*!40000 ALTER TABLE `character_assessment_marking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `character_assessment_marking_lock`
--

DROP TABLE IF EXISTS `character_assessment_marking_lock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `character_assessment_marking_lock` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1' COMMENT '''1''=''Locked'', ''2''=''Unlock Request''',
  `unlock_message` text DEFAULT NULL,
  `locked_at` datetime NOT NULL,
  `locked_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `role_id` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `character_assessment_marking_lock`
--

LOCK TABLES `character_assessment_marking_lock` WRITE;
/*!40000 ALTER TABLE `character_assessment_marking_lock` DISABLE KEYS */;
/*!40000 ALTER TABLE `character_assessment_marking_lock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `character_assessment_to_br_oic`
--

DROP TABLE IF EXISTS `character_assessment_to_br_oic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `character_assessment_to_br_oic` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `instr_role_id` int(11) NOT NULL,
  `branch_oic_id` int(11) NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `instr_role_id` (`instr_role_id`),
  KEY `br_oic_id` (`branch_oic_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `character_assessment_to_br_oic`
--

LOCK TABLES `character_assessment_to_br_oic` WRITE;
/*!40000 ALTER TABLE `character_assessment_to_br_oic` DISABLE KEYS */;
INSERT INTO `character_assessment_to_br_oic` VALUES (1,1,5,3,'2024-09-18 18:33:27',1),(2,1,9,5,'2024-09-18 18:33:27',1),(3,1,10,11,'2024-09-18 18:33:27',1),(4,1,11,7,'2024-09-18 18:33:27',1),(5,1,12,8,'2024-09-18 18:33:27',1);
/*!40000 ALTER TABLE `character_assessment_to_br_oic` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `character_assmt_wt_distr`
--

DROP TABLE IF EXISTS `character_assmt_wt_distr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `character_assmt_wt_distr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `character_assessment_id` int(11) NOT NULL,
  `mark` decimal(10,2) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `character_assessment_d` (`character_assessment_id`),
  KEY `module_id` (`module_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `character_assmt_wt_distr`
--

LOCK TABLES `character_assmt_wt_distr` WRITE;
/*!40000 ALTER TABLE `character_assmt_wt_distr` DISABLE KEYS */;
INSERT INTO `character_assmt_wt_distr` VALUES (1,1,14,6,100.00,1.000000,'2024-09-18 19:04:01',1),(2,1,14,7,100.00,1.000000,'2024-09-18 19:04:01',1),(3,1,14,8,100.00,1.000000,'2024-09-18 19:04:01',1),(4,1,14,5,100.00,1.000000,'2024-09-18 19:04:01',1),(5,1,14,9,100.00,1.000000,'2024-09-18 19:04:01',1),(6,1,14,10,100.00,1.000000,'2024-09-18 19:04:01',1),(7,1,14,11,100.00,1.000000,'2024-09-18 19:04:01',1),(8,1,14,12,100.00,1.000000,'2024-09-18 19:04:01',1),(9,1,14,4,100.00,2.000000,'2024-09-18 19:04:01',1),(10,1,14,13,100.00,5.000000,'2024-09-18 19:04:01',1);
/*!40000 ALTER TABLE `character_assmt_wt_distr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configuration`
--

DROP TABLE IF EXISTS `configuration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `configuration` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `pass_mks_percent` int(11) DEFAULT NULL,
  `event_based_decision` enum('0','1') NOT NULL COMMENT '0 = No 1 = yes',
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configuration`
--

LOCK TABLES `configuration` WRITE;
/*!40000 ALTER TABLE `configuration` DISABLE KEYS */;
/*!40000 ALTER TABLE `configuration` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `country`
--

DROP TABLE IF EXISTS `country`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `country` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=246 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `country`
--

LOCK TABLES `country` WRITE;
/*!40000 ALTER TABLE `country` DISABLE KEYS */;
INSERT INTO `country` VALUES (1,'Afghanistan'),(2,'Albania'),(3,'Algeria'),(4,'American Samoa'),(5,'Andorra'),(6,'Angola'),(7,'Anguilla'),(8,'Antarctica'),(9,'Antigua and Barbuda'),(10,'Argentina'),(11,'Armenia'),(12,'Aruba'),(13,'Australia'),(14,'Austria'),(15,'Azerbaijan'),(16,'Bahamas'),(17,'Bahrain'),(18,'Bangladesh'),(19,'Barbados'),(20,'Belarus'),(21,'Belgium'),(22,'Belize'),(23,'Benin'),(24,'Bermuda'),(25,'Bhutan'),(26,'Bolivia'),(27,'Bosnia and Herzegovina'),(28,'Botswana'),(29,'Bouvet Island'),(30,'Brazil'),(31,'British Indian Ocean Territory'),(32,'Brunei Darussalam'),(33,'Bulgaria'),(34,'Burkina Faso'),(35,'Burundi'),(36,'Cambodia'),(37,'Cameroon'),(38,'Canada'),(39,'Cape Verde'),(40,'Cayman Islands'),(41,'Central African Republic'),(42,'Chad'),(43,'Chile'),(44,'China'),(45,'Christmas Island'),(46,'Cocos (Keeling) Islands'),(47,'Colombia'),(48,'Comoros'),(49,'Congo'),(50,'Cook Islands'),(51,'Costa Rica'),(52,'Croatia (Hrvatska)'),(53,'Cuba'),(54,'Cyprus'),(55,'Czech Republic'),(56,'Denmark'),(57,'Djibouti'),(58,'Dominica'),(59,'Dominican Republic'),(60,'East Timor'),(61,'Ecuador'),(62,'Egypt'),(63,'El Salvador'),(64,'Equatorial Guinea'),(65,'Eritrea'),(66,'Estonia'),(67,'Ethiopia'),(68,'Falkland Islands (Malvinas)'),(69,'Faroe Islands'),(70,'Fiji'),(71,'Finland'),(72,'France'),(73,'France, Metropolitan'),(74,'French Guiana'),(75,'French Polynesia'),(76,'French Southern Territories'),(77,'Gabon'),(78,'Gambia'),(79,'Georgia'),(80,'Germany'),(81,'Ghana'),(82,'Gibraltar'),(83,'Guernsey'),(84,'Greece'),(85,'Greenland'),(86,'Grenada'),(87,'Guadeloupe'),(88,'Guam'),(89,'Guatemala'),(90,'Guinea'),(91,'Guinea-Bissau'),(92,'Guyana'),(93,'Haiti'),(94,'Heard and Mc Donald Islands'),(95,'Honduras'),(96,'Hong Kong'),(97,'Hungary'),(98,'Iceland'),(99,'India'),(100,'Isle of Man'),(101,'Indonesia'),(102,'Iran (Islamic Republic of)'),(103,'Iraq'),(104,'Ireland'),(105,'Israel'),(106,'Italy'),(107,'Ivory Coast'),(108,'Jersey'),(109,'Jamaica'),(110,'Japan'),(111,'Jordan'),(112,'Kazakhstan'),(113,'Kenya'),(114,'Kiribati'),(115,'Korea, Democratic People\'s Republic of'),(116,'Korea, Republic of'),(117,'Kosovo'),(118,'Kuwait'),(119,'Kyrgyzstan'),(120,'Lao People\'s Democratic Republic'),(121,'Latvia'),(122,'Lebanon'),(123,'Lesotho'),(124,'Liberia'),(125,'Libyan Arab Jamahiriya'),(126,'Liechtenstein'),(127,'Lithuania'),(128,'Luxembourg'),(129,'Macau'),(130,'Macedonia'),(131,'Madagascar'),(132,'Malawi'),(133,'Malaysia'),(134,'Maldives'),(135,'Mali'),(136,'Malta'),(137,'Marshall Islands'),(138,'Martinique'),(139,'Mauritania'),(140,'Mauritius'),(141,'Mayotte'),(142,'Mexico'),(143,'Micronesia, Federated States of'),(144,'Moldova, Republic of'),(145,'Monaco'),(146,'Mongolia'),(147,'Montenegro'),(148,'Montserrat'),(149,'Morocco'),(150,'Mozambique'),(151,'Myanmar'),(152,'Namibia'),(153,'Nauru'),(154,'Nepal'),(155,'Netherlands'),(156,'Netherlands Antilles'),(157,'New Caledonia'),(158,'New Zealand'),(159,'Nicaragua'),(160,'Niger'),(161,'Nigeria'),(162,'Niue'),(163,'Norfolk Island'),(164,'Northern Mariana Islands'),(165,'Norway'),(166,'Oman'),(167,'Pakistan'),(168,'Palau'),(169,'Palestine'),(170,'Panama'),(171,'Papua New Guinea'),(172,'Paraguay'),(173,'Peru'),(174,'Philippines'),(175,'Pitcairn'),(176,'Poland'),(177,'Portugal'),(178,'Puerto Rico'),(179,'Qatar'),(180,'Reunion'),(181,'Romania'),(182,'Russian Federation'),(183,'Rwanda'),(184,'Saint Kitts and Nevis'),(185,'Saint Lucia'),(186,'Saint Vincent and the Grenadines'),(187,'Samoa'),(188,'San Marino'),(189,'Sao Tome and Principe'),(190,'Saudi Arabia'),(191,'Senegal'),(192,'Serbia'),(193,'Seychelles'),(194,'Sierra Leone'),(195,'Singapore'),(196,'Slovakia'),(197,'Slovenia'),(198,'Solomon Islands'),(199,'Somalia'),(200,'South Africa'),(201,'South Georgia South Sandwich Islands'),(202,'Spain'),(203,'Sri Lanka'),(204,'St. Helena'),(205,'St. Pierre and Miquelon'),(206,'Sudan'),(207,'Suriname'),(208,'Svalbard and Jan Mayen Islands'),(209,'Swaziland'),(210,'Sweden'),(211,'Switzerland'),(212,'Syrian Arab Republic'),(213,'Taiwan'),(214,'Tajikistan'),(215,'Tanzania, United Republic of'),(216,'Thailand'),(217,'Togo'),(218,'Tokelau'),(219,'Tonga'),(220,'Trinidad and Tobago'),(221,'Tunisia'),(222,'Turkey'),(223,'Turkmenistan'),(224,'Turks and Caicos Islands'),(225,'Tuvalu'),(226,'Uganda'),(227,'Ukraine'),(228,'United Arab Emirates'),(229,'United Kingdom'),(230,'United States'),(231,'United States minor outlying islands'),(232,'Uruguay'),(233,'Uzbekistan'),(234,'Vanuatu'),(235,'Vatican City State'),(236,'Venezuela'),(237,'Vietnam'),(238,'Virgin Islands (British)'),(239,'Virgin Islands (U.S.)'),(240,'Wallis and Futuna Islands'),(241,'Western Sahara'),(242,'Yemen'),(243,'Zaire'),(244,'Zambia'),(245,'Zimbabwe');
/*!40000 ALTER TABLE `country` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `course_report`
--

DROP TABLE IF EXISTS `course_report`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `course_report` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `report_obj` text NOT NULL,
  `status` enum('1','2','3') NOT NULL COMMENT '1=Not Generate,2=Generate but not Finalized,3=Finalize and view',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_report`
--

LOCK TABLES `course_report` WRITE;
/*!40000 ALTER TABLE `course_report` DISABLE KEYS */;
/*!40000 ALTER TABLE `course_report` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dashboard_setup`
--

DROP TABLE IF EXISTS `dashboard_setup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dashboard_setup` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `layout` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dashboard_setup`
--

LOCK TABLES `dashboard_setup` WRITE;
/*!40000 ALTER TABLE `dashboard_setup` DISABLE KEYS */;
INSERT INTO `dashboard_setup` VALUES (1,3,5,'{\"1\":[\"1\",\"3\"],\"2\":[\"2\",\"4\"]}','2021-04-19 15:49:39'),(2,18,8,'{\"1\":[\"1\",\"4\"],\"2\":[\"3\",\"2\"]}','2021-04-18 09:27:50'),(3,27,8,'{\"1\":[\"1\",\"4\"],\"2\":[\"2\",\"3\"]}','2021-04-18 15:38:26'),(4,1,3,'{\"1\":[\"1\",\"3\"],\"2\":[\"2\",\"4\"]}','2024-03-06 01:02:52'),(5,23,8,'{\"1\":[\"1\",\"3\"],\"2\":[\"2\",\"4\"]}','2021-10-28 14:29:21'),(6,8,6,'{\"1\":[\"1\",\"3\"],\"2\":[\"4\"]}','2024-02-01 17:38:24'),(7,14,7,'{\"1\":[\"1\"],\"2\":[\"2\"]}','2021-02-04 18:35:12'),(8,34,8,'{\"1\":[\"1\"],\"2\":[\"2\"]}','2021-02-01 02:39:15'),(9,19,8,'{\"1\":[\"1\",\"3\"],\"2\":[\"2\",\"4\"]}','2021-06-01 13:10:07'),(10,16,8,'{\"1\":[\"1\",\"4\"],\"2\":[\"2\",\"3\"]}','2021-02-03 17:16:57'),(11,25,8,'{\"1\":[\"1\",\"3\"],\"2\":[\"2\",\"4\"]}','2021-09-09 13:11:21'),(12,51,1,'{\"1\":[\"3\"],\"2\":[\"4\"]}','2024-02-04 10:10:15'),(13,91,14,'{\"1\":[\"1\"],\"2\":[\"2\"]}','2024-07-01 16:06:04');
/*!40000 ALTER TABLE `dashboard_setup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `districts`
--

DROP TABLE IF EXISTS `districts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `districts` (
  `id` int(2) unsigned NOT NULL AUTO_INCREMENT,
  `division_id` int(2) unsigned NOT NULL,
  `name` varchar(30) NOT NULL,
  `bn_name` varchar(50) NOT NULL,
  `lat` double NOT NULL,
  `lon` double NOT NULL,
  `website` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `division_id` (`division_id`),
  CONSTRAINT `districts_ibfk_1` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `districts`
--

LOCK TABLES `districts` WRITE;
/*!40000 ALTER TABLE `districts` DISABLE KEYS */;
INSERT INTO `districts` VALUES (1,3,'Dhaka','à¦¢à¦¾à¦•à¦¾',23.7115253,90.4111451,'www.dhaka.gov.bd'),(2,3,'Faridpur','à¦«à¦°à¦¿à¦¦à¦ªà§à¦°',23.6070822,89.8429406,'www.faridpur.gov.bd'),(3,3,'Gazipur','à¦—à¦¾à¦œà§€à¦ªà§à¦°',24.0022858,90.4264283,'www.gazipur.gov.bd'),(4,3,'Gopalganj','à¦—à§‹à¦ªà¦¾à¦²à¦—à¦žà§à¦œ',23.0050857,89.8266059,'www.gopalganj.gov.bd'),(5,8,'Jamalpur','à¦œà¦¾à¦®à¦¾à¦²à¦ªà§à¦°',24.937533,89.937775,'www.jamalpur.gov.bd'),(6,3,'Kishoreganj','à¦•à¦¿à¦¶à§‹à¦°à¦—à¦žà§à¦œ',24.444937,90.776575,'www.kishoreganj.gov.bd'),(7,3,'Madaripur','à¦®à¦¾à¦¦à¦¾à¦°à§€à¦ªà§à¦°',23.164102,90.1896805,'www.madaripur.gov.bd'),(8,3,'Manikganj','à¦®à¦¾à¦¨à¦¿à¦•à¦—à¦žà§à¦œ',0,0,'www.manikganj.gov.bd'),(9,3,'Munshiganj','à¦®à§à¦¨à§à¦¸à¦¿à¦—à¦žà§à¦œ',0,0,'www.munshiganj.gov.bd'),(10,8,'Mymensingh','à¦®à§Ÿà¦®à¦¨à¦¸à¦¿à¦‚à¦¹',0,0,'www.mymensingh.gov.bd'),(11,3,'Narayanganj','à¦¨à¦¾à¦°à¦¾à§Ÿà¦¾à¦£à¦—à¦žà§à¦œ',23.63366,90.496482,'www.narayanganj.gov.bd'),(12,3,'Narsingdi','à¦¨à¦°à¦¸à¦¿à¦‚à¦¦à§€',23.932233,90.71541,'www.narsingdi.gov.bd'),(13,8,'Netrokona','à¦¨à§‡à¦¤à§à¦°à¦•à§‹à¦£à¦¾',24.870955,90.727887,'www.netrokona.gov.bd'),(14,3,'Rajbari','à¦°à¦¾à¦œà¦¬à¦¾à§œà¦¿',23.7574305,89.6444665,'www.rajbari.gov.bd'),(15,3,'Shariatpur','à¦¶à¦°à§€à§Ÿà¦¤à¦ªà§à¦°',0,0,'www.shariatpur.gov.bd'),(16,8,'Sherpur','à¦¶à§‡à¦°à¦ªà§à¦°',25.0204933,90.0152966,'www.sherpur.gov.bd'),(17,3,'Tangail','à¦Ÿà¦¾à¦™à§à¦—à¦¾à¦‡à¦²',0,0,'www.tangail.gov.bd'),(18,5,'Bogura','à¦¬à¦—à§à§œà¦¾',24.8465228,89.377755,'www.bogra.gov.bd'),(19,5,'Joypurhat','à¦œà§Ÿà¦ªà§à¦°à¦¹à¦¾à¦Ÿ',0,0,'www.joypurhat.gov.bd'),(20,5,'Naogaon','à¦¨à¦“à¦—à¦¾à¦',0,0,'www.naogaon.gov.bd'),(21,5,'Natore','à¦¨à¦¾à¦Ÿà§‹à¦°',24.420556,89.000282,'www.natore.gov.bd'),(22,5,'Chapainawabganj','à¦šà¦¾à¦à¦ªà¦¾à¦‡à¦¨à¦¬à¦¾à¦¬à¦—à¦žà§à¦œ',24.5965034,88.2775122,'www.chapainawabganj.gov.bd'),(23,5,'Pabna','à¦ªà¦¾à¦¬à¦¨à¦¾',23.998524,89.233645,'www.pabna.gov.bd'),(24,5,'Rajshahi','à¦°à¦¾à¦œà¦¶à¦¾à¦¹à§€',0,0,'www.rajshahi.gov.bd'),(25,5,'Sirajgonj','à¦¸à¦¿à¦°à¦¾à¦œà¦—à¦žà§à¦œ',24.4533978,89.7006815,'www.sirajganj.gov.bd'),(26,6,'Dinajpur','à¦¦à¦¿à¦¨à¦¾à¦œà¦ªà§à¦°',25.6217061,88.6354504,'www.dinajpur.gov.bd'),(27,6,'Gaibandha','à¦—à¦¾à¦‡à¦¬à¦¾à¦¨à§à¦§à¦¾',25.328751,89.528088,'www.gaibandha.gov.bd'),(28,6,'Kurigram','à¦•à§à§œà¦¿à¦—à§à¦°à¦¾à¦®',25.805445,89.636174,'www.kurigram.gov.bd'),(29,6,'Lalmonirhat','à¦²à¦¾à¦²à¦®à¦¨à¦¿à¦°à¦¹à¦¾à¦Ÿ',0,0,'www.lalmonirhat.gov.bd'),(30,6,'Nilphamari','à¦¨à§€à¦²à¦«à¦¾à¦®à¦¾à¦°à§€',25.931794,88.856006,'www.nilphamari.gov.bd'),(31,6,'Panchagarh','à¦ªà¦žà§à¦šà¦—à§œ',26.3411,88.5541606,'www.panchagarh.gov.bd'),(32,6,'Rangpur','à¦°à¦‚à¦ªà§à¦°',25.7558096,89.244462,'www.rangpur.gov.bd'),(33,6,'Thakurgaon','à¦ à¦¾à¦•à§à¦°à¦—à¦¾à¦à¦“',26.0336945,88.4616834,'www.thakurgaon.gov.bd'),(34,1,'Barguna','à¦¬à¦°à¦—à§à¦¨à¦¾',0,0,'www.barguna.gov.bd'),(35,1,'Barishal','à¦¬à¦°à¦¿à¦¶à¦¾à¦²',0,0,'www.barisal.gov.bd'),(36,1,'Bhola','à¦­à§‹à¦²à¦¾',22.685923,90.648179,'www.bhola.gov.bd'),(37,1,'Jhalokati','à¦à¦¾à¦²à¦•à¦¾à¦ à¦¿',0,0,'www.jhalakathi.gov.bd'),(38,1,'Patuakhali','à¦ªà¦Ÿà§à§Ÿà¦¾à¦–à¦¾à¦²à§€',22.3596316,90.3298712,'www.patuakhali.gov.bd'),(39,1,'Pirojpur','à¦ªà¦¿à¦°à§‹à¦œà¦ªà§à¦°',0,0,'www.pirojpur.gov.bd'),(40,2,'Bandarban','à¦¬à¦¾à¦¨à§à¦¦à¦°à¦¬à¦¾à¦¨',22.1953275,92.2183773,'www.bandarban.gov.bd'),(41,2,'Brahmanbaria','à¦¬à§à¦°à¦¾à¦¹à§à¦®à¦£à¦¬à¦¾à§œà¦¿à§Ÿà¦¾',23.9570904,91.1119286,'www.brahmanbaria.gov.bd'),(42,2,'Chandpur','à¦šà¦¾à¦à¦¦à¦ªà§à¦°',23.2332585,90.6712912,'www.chandpur.gov.bd'),(43,2,'Chattogram','à¦šà¦Ÿà§à¦Ÿà¦—à§à¦°à¦¾à¦®',22.335109,91.834073,'www.chittagong.gov.bd'),(44,2,'Cumilla','à¦•à§à¦®à¦¿à¦²à§à¦²à¦¾',23.4682747,91.1788135,'www.comilla.gov.bd'),(45,2,'Cox\'s Bazar','à¦•à¦•à§à¦¸ à¦¬à¦¾à¦œà¦¾à¦°',0,0,'www.coxsbazar.gov.bd'),(46,2,'Feni','à¦«à§‡à¦¨à§€',23.023231,91.3840844,'www.feni.gov.bd'),(47,2,'Khagrachhari','à¦–à¦¾à¦—à§œà¦¾à¦›à§œà¦¿',23.119285,91.984663,'www.khagrachhari.gov.bd'),(48,2,'Lakshmipur','à¦²à¦•à§à¦·à§à¦®à§€à¦ªà§à¦°',22.942477,90.841184,'www.lakshmipur.gov.bd'),(49,2,'Noakhali','à¦¨à§‹à§Ÿà¦¾à¦–à¦¾à¦²à§€',22.869563,91.099398,'www.noakhali.gov.bd'),(50,2,'Rangamati','à¦°à¦¾à¦™à§à¦—à¦¾à¦®à¦¾à¦Ÿà¦¿',0,0,'www.rangamati.gov.bd'),(51,7,'Habiganj','à¦¹à¦¬à¦¿à¦—à¦žà§à¦œ',24.374945,91.41553,'www.habiganj.gov.bd'),(52,7,'Moulvibazar','à¦®à§Œà¦²à¦­à§€à¦¬à¦¾à¦œà¦¾à¦°',24.482934,91.777417,'www.moulvibazar.gov.bd'),(53,7,'Sunamganj','à¦¸à§à¦¨à¦¾à¦®à¦—à¦žà§à¦œ',25.0658042,91.3950115,'www.sunamganj.gov.bd'),(54,7,'Sylhet','à¦¸à¦¿à¦²à§‡à¦Ÿ',24.8897956,91.8697894,'www.sylhet.gov.bd'),(55,4,'Bagerhat','à¦¬à¦¾à¦—à§‡à¦°à¦¹à¦¾à¦Ÿ',22.651568,89.785938,'www.bagerhat.gov.bd'),(56,4,'Chuadanga','à¦šà§à§Ÿà¦¾à¦¡à¦¾à¦™à§à¦—à¦¾',23.6401961,88.841841,'www.chuadanga.gov.bd'),(57,4,'Jashore','à¦¯à¦¶à§‹à¦°',23.16643,89.2081126,'www.jessore.gov.bd'),(58,4,'Jhenaidah','à¦à¦¿à¦¨à¦¾à¦‡à¦¦à¦¹',23.5448176,89.1539213,'www.jhenaidah.gov.bd'),(59,4,'Khulna','à¦–à§à¦²à¦¨à¦¾',22.815774,89.568679,'www.khulna.gov.bd'),(60,4,'Kushtia','à¦•à§à¦·à§à¦Ÿà¦¿à§Ÿà¦¾',23.901258,89.120482,'www.kushtia.gov.bd'),(61,4,'Magura','à¦®à¦¾à¦—à§à¦°à¦¾',23.487337,89.419956,'www.magura.gov.bd'),(62,4,'Meherpur','à¦®à§‡à¦¹à§‡à¦°à¦ªà§à¦°',23.762213,88.631821,'www.meherpur.gov.bd'),(63,4,'Narail','à¦¨à§œà¦¾à¦‡à¦²',23.172534,89.512672,'www.narail.gov.bd'),(64,4,'Satkhira','à¦¸à¦¾à¦¤à¦•à§à¦·à§€à¦°à¦¾',0,0,'www.satkhira.gov.bd');
/*!40000 ALTER TABLE `districts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `divisions`
--

DROP TABLE IF EXISTS `divisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `divisions` (
  `id` int(2) unsigned NOT NULL AUTO_INCREMENT,
  `country_id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `bn_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `country_id` (`country_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `divisions`
--

LOCK TABLES `divisions` WRITE;
/*!40000 ALTER TABLE `divisions` DISABLE KEYS */;
INSERT INTO `divisions` VALUES (1,18,'Barishal','à¦¬à¦°à¦¿à¦¶à¦¾à¦²'),(2,18,'Chattogram','à¦šà¦Ÿà§à¦Ÿà¦—à§à¦°à¦¾à¦®'),(3,18,'Dhaka','à¦¢à¦¾à¦•à¦¾'),(4,18,'Khulna','à¦–à§à¦²à¦¨à¦¾'),(5,18,'Rajshahi','à¦°à¦¾à¦œà¦¶à¦¾à¦¹à§€'),(6,18,'Rangpur','à¦°à¦‚à¦ªà§à¦°'),(7,18,'Sylhet','à¦¸à¦¿à¦²à§‡à¦Ÿ'),(8,18,'Mymensingh','à¦®à§Ÿà¦®à¦¨à¦¸à¦¿à¦‚à¦¹');
/*!40000 ALTER TABLE `divisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document`
--

DROP TABLE IF EXISTS `document`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `center_id` int(11) NOT NULL,
  `docu_cat_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `attachement` text NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT ' ''1''=''Active'' , ''2'' => ''Inactive''',
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_category_id` (`docu_cat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document`
--

LOCK TABLES `document` WRITE;
/*!40000 ALTER TABLE `document` DISABLE KEYS */;
/*!40000 ALTER TABLE `document` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_category`
--

DROP TABLE IF EXISTS `document_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('0','1') NOT NULL COMMENT '''0'' =''inactive'', ''1''=''active''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_category`
--

LOCK TABLES `document_category` WRITE;
/*!40000 ALTER TABLE `document_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `document_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `drop_category`
--

DROP TABLE IF EXISTS `drop_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `drop_category` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) unsigned NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1' COMMENT ' ''0'' => ''inactive'', ''1'' => ''active''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `drop_category`
--

LOCK TABLES `drop_category` WRITE;
/*!40000 ALTER TABLE `drop_category` DISABLE KEYS */;
INSERT INTO `drop_category` VALUES (1,'Runaway',1,'1','2024-09-11 12:08:47',1,'2024-09-11 12:08:47',1),(2,'Exemption',2,'1','2024-09-11 12:11:56',1,'2024-09-11 12:11:57',1),(3,'Dismissed',3,'1','2024-09-11 12:12:24',1,'2024-09-11 12:12:25',1),(4,'Religate',4,'1','2024-09-11 12:12:46',1,'2024-09-11 12:12:50',1);
/*!40000 ALTER TABLE `drop_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `drop_logs`
--

DROP TABLE IF EXISTS `drop_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `drop_logs` (
  `recruit_id` int(10) unsigned NOT NULL,
  `drop_category_id` int(10) unsigned NOT NULL,
  `date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' => drafted, ''2'' => dropped',
  `updated_at` datetime NOT NULL,
  `updated_by` int(10) NOT NULL,
  PRIMARY KEY (`recruit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `drop_logs`
--

LOCK TABLES `drop_logs` WRITE;
/*!40000 ALTER TABLE `drop_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `drop_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event`
--

DROP TABLE IF EXISTS `event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `trade` enum('0','1') NOT NULL COMMENT '''0''=''no'' ''1'' =''yes''',
  `code` varchar(100) NOT NULL,
  `order` int(11) NOT NULL,
  `course_parameter_id` int(11) DEFAULT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event`
--

LOCK TABLES `event` WRITE;
/*!40000 ALTER TABLE `event` DISABLE KEYS */;
INSERT INTO `event` VALUES (1,'১.৬ কিঃমিঃ দৌড়','0','১.৬ কিঃমিঃ দৌড়',1,NULL,'1','2024-09-15 00:00:00',1,'2024-09-19 12:23:00',1),(2,'৩.২ কিঃমিঃ দৌড়','0','৩.২ কিঃমিঃ দৌড়',2,NULL,'1','2024-09-15 00:00:00',1,'2024-09-19 12:23:30',1),(3,'পিটি স্পট টেস্ট - ১','0','পিটি স্পট টেস্ট - ১',3,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 21:12:17',1),(4,'পিটি স্পট টেস্ট - ২','0','পিটি স্পট টেস্ট - ২',4,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 21:10:56',1),(5,'মধ্যবর্তী আইপিএফটি - পরীক্ষা ১','0','মধ্যবর্তী আইপিএফটি - পরীক্ষা ১',5,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(6,'মধ্যবর্তী আইপিএফটি - পরীক্ষা ২','0','মধ্যবর্তী আইপিএফটি - পরীক্ষা ২',6,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(7,'চূড়ান্ত আইপিএফটি - পরীক্ষা ৩','0','চূড়ান্ত আইপিএফটি - পরীক্ষা ৩',7,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(8,'ড্রিল পরীক্ষা ১','0','ড্রিল পরীক্ষা ১',8,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 20:05:37',1),(9,'ড্রিল পরীক্ষা ২','0','ড্রিল পরীক্ষা ২',9,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 20:13:21',1),(10,'ড্রিল স্পট টেস্ট ১','0','ড্রিল স্পট টেস্ট ১',10,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 21:12:52',1),(11,'ড্রিল পরীক্ষা ৩','0','ড্রিল পরীক্ষা ৩',11,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 20:13:30',1),(12,'ড্রিল স্পট টেস্ট ২','0','ড্রিল স্পট টেস্ট ২',12,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 21:06:24',1),(13,'বিএমার তাৎক্ষণিক পরীক্ষা','0','বিএমার তাৎক্ষণিক পরীক্ষা',13,NULL,'1','2024-09-15 00:00:00',1,'2024-09-18 17:54:13',1),(14,'বহিরাঙ্গন অনুশীলন','0','বহিরাঙ্গন অনুশীলন',14,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(15,'আইটিটি','0','আইটিটি',15,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(16,'কমিউনিকেশন দক্ষতা','0','কমিউনিকেশন দক্ষতা',16,NULL,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(17,'জিএমটি (পরীক্ষা-১)','0','জিএমটি (পরীক্ষা-১)',17,NULL,'1','2024-09-15 18:46:55',1,'2024-09-15 18:46:55',1),(18,'জিএমটি (পরীক্ষা-২)','0','জিএমটি (পরীক্ষা-২)',18,NULL,'1','2024-09-15 18:47:13',1,'2024-09-15 18:47:13',1),(19,'জিএমটি (পরীক্ষা-৩)','0','জিএমটি (পরীক্ষা-৩)',19,NULL,'1','2024-09-15 18:47:32',1,'2024-09-15 18:47:32',1),(20,'১০ কিঃমিঃ দ্রুত হাটা','0','১০ কিঃমিঃ দ্রুত হাটা',20,NULL,'1','2024-09-15 18:55:01',1,'2024-09-15 18:55:01',1),(21,'১২ কিঃমিঃ দ্রুত হাটা','0','১২ কিঃমিঃ দ্রুত হাটা',21,NULL,'1','2024-09-15 18:55:08',1,'2024-09-15 18:55:08',1),(22,'১৫ কিঃমিঃ দ্রুত হাটা','0','১৫ কিঃমিঃ দ্রুত হাটা',22,NULL,'1','2024-09-15 18:55:15',1,'2024-09-15 18:55:15',1),(23,'অ্যাসল্ট কোর্স','0','অ্যাসল্ট কোর্স',23,NULL,'1','2024-09-15 18:58:09',1,'2024-09-15 18:58:09',1),(24,'ফায়ারিং পরীক্ষা ১','0','ফায়ারিং পরীক্ষা ১',24,NULL,'1','2024-09-15 20:06:46',1,'2024-09-15 20:06:46',1),(25,'ফায়ারিং পরীক্ষা ২','0','ফায়ারিং পরীক্ষা ২',25,NULL,'1','2024-09-15 20:09:00',1,'2024-09-15 20:16:24',1),(26,'অস্ত্র প্রশিক্ষণ পরীক্ষা ১','0','অস্ত্র প্রশিক্ষণ পরীক্ষা ১',26,NULL,'1','2024-09-15 20:09:08',1,'2024-09-15 20:09:08',1),(27,'বিএমআর পরীক্ষা ১','0','বিএমআর পরীক্ষা ১',27,NULL,'1','2024-09-15 20:09:16',1,'2024-09-15 20:09:16',1),(29,'রণকৌশল পরীক্ষা ১','0','রণকৌশল পরীক্ষা ১',28,NULL,'1','2024-09-15 20:09:32',1,'2024-09-15 20:22:21',1),(30,'রণকৌশল পরীক্ষা  ২','0','রণকৌশল পরীক্ষা ২',29,NULL,'1','2024-09-15 20:09:49',1,'2024-09-15 20:22:21',1),(31,'রণকৌশল পরীক্ষা ৩','0','রণকৌশল পরীক্ষা ৩',30,NULL,'1','2024-09-15 20:10:15',1,'2024-09-15 20:22:21',1),(34,'বিএমআর পরীক্ষা ২','0','বিএমআর পরীক্ষা ২',31,NULL,'1','2024-09-15 20:11:17',1,'2024-09-15 20:22:27',1),(35,'অস্ত্র প্রশিক্ষণ পরীক্ষা ২','0','অস্ত্র প্রশিক্ষণ পরীক্ষা ২',32,NULL,'1','2024-09-15 20:11:45',1,'2024-09-15 20:22:27',1),(36,'অস্ত্র প্রশিক্ষণ পরীক্ষা ৩','0','অস্ত্র প্রশিক্ষণ পরীক্ষা ৩',33,NULL,'1','2024-09-15 20:11:52',1,'2024-09-15 20:22:27',1),(37,'ফায়ারিং পরীক্ষা ৩','0','ফায়ারিং পরীক্ষা ৩',34,NULL,'1','2024-09-15 20:12:23',1,'2024-09-15 20:22:27',1),(39,'ফায়ারিং স্পট টেস্ট - ২','0','ফায়ারিং স্পট টেস্ট - ২',35,NULL,'1','2024-09-15 21:16:19',1,'2024-09-15 21:16:19',1);
/*!40000 ALTER TABLE `event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_marking_lock`
--

DROP TABLE IF EXISTS `event_marking_lock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_marking_lock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1' COMMENT '1 = lock, 2 = unlock request',
  `unlock_message` text DEFAULT NULL,
  `locked_at` datetime NOT NULL,
  `locked_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `event_id` (`event_id`),
  KEY `term_id` (`term_id`),
  KEY `module_id` (`module_id`),
  KEY `subject_id` (`subject_id`),
  KEY `platoon_id` (`branch_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_marking_lock`
--

LOCK TABLES `event_marking_lock` WRITE;
/*!40000 ALTER TABLE `event_marking_lock` DISABLE KEYS */;
/*!40000 ALTER TABLE `event_marking_lock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_wt_distr`
--

DROP TABLE IF EXISTS `event_wt_distr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_wt_distr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `mark` decimal(10,2) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `particular` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0=no particular,1=particular',
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `module_id` (`module_id`),
  KEY `subject_id` (`subject_id`),
  KEY `event_id` (`event_id`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_wt_distr`
--

LOCK TABLES `event_wt_distr` WRITE;
/*!40000 ALTER TABLE `event_wt_distr` DISABLE KEYS */;
INSERT INTO `event_wt_distr` VALUES (1,1,10,1,1,NULL,3.000000,'1','2024-09-18 06:57:37',1),(2,1,10,1,2,NULL,3.000000,'1','2024-09-18 06:57:37',1),(3,1,10,1,3,NULL,2.000000,'1','2024-09-18 06:57:37',1),(4,1,10,1,4,NULL,1.000000,'1','2024-09-18 06:57:37',1),(5,1,10,1,5,NULL,1.000000,'1','2024-09-18 06:57:37',1),(6,1,10,1,6,NULL,3.000000,'1','2024-09-18 06:57:37',1),(7,1,10,1,7,NULL,8.000000,'1','2024-09-18 06:57:37',1),(8,1,10,1,20,10.00,1.000000,'0','2024-09-18 06:57:37',1),(9,1,10,1,21,10.00,1.000000,'0','2024-09-18 06:57:37',1),(10,1,10,1,22,10.00,1.000000,'0','2024-09-18 06:57:37',1),(11,1,10,1,23,10.00,3.000000,'0','2024-09-18 06:57:37',1),(12,1,10,2,8,NULL,2.000000,'1','2024-09-18 06:46:38',1),(13,1,10,2,9,NULL,2.000000,'1','2024-09-18 06:46:38',1),(14,1,10,2,10,NULL,0.500000,'1','2024-09-18 06:46:38',1),(15,1,10,2,11,NULL,3.000000,'1','2024-09-18 06:46:38',1),(16,1,10,2,12,NULL,0.500000,'1','2024-09-18 06:46:38',1),(34,1,10,10,15,NULL,7.000000,'1','2024-09-18 06:25:42',1),(35,1,10,10,16,NULL,2.000000,'1','2024-09-18 06:25:42',1),(36,1,10,10,17,25.00,0.500000,'0','2024-09-18 06:25:42',1),(37,1,10,10,18,50.00,1.000000,'0','2024-09-18 06:25:42',1),(38,1,10,10,19,100.00,1.500000,'0','2024-09-18 06:25:42',1),(43,1,10,4,26,NULL,0.500000,'1','2024-09-18 06:07:40',1),(44,1,10,4,35,NULL,1.500000,'1','2024-09-18 06:07:40',1),(45,1,10,4,36,NULL,2.000000,'1','2024-09-18 06:07:40',1),(50,1,10,5,14,NULL,1.500000,'1','2024-09-18 06:35:58',1),(51,1,10,5,29,NULL,2.000000,'1','2024-09-18 06:35:58',1),(52,1,10,5,30,NULL,2.000000,'1','2024-09-18 06:35:58',1),(53,1,10,5,31,NULL,2.500000,'1','2024-09-18 06:35:58',1),(54,1,10,6,13,NULL,1.000000,'1','2024-09-18 06:14:41',1),(55,1,10,6,27,NULL,2.000000,'1','2024-09-18 06:14:41',1),(56,1,10,6,34,NULL,6.000000,'1','2024-09-18 06:14:41',1),(64,1,10,3,24,NULL,2.000000,'1','2024-09-18 06:45:39',1),(65,1,10,3,25,NULL,4.000000,'1','2024-09-18 06:45:39',1),(66,1,10,3,37,NULL,6.000000,'1','2024-09-18 06:45:39',1),(67,1,10,3,39,NULL,2.000000,'1','2024-09-18 06:45:39',1);
/*!40000 ALTER TABLE `event_wt_distr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery`
--

DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `photo_album_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `thumb` varchar(200) DEFAULT NULL,
  `photo` varchar(200) DEFAULT NULL,
  `order` int(11) DEFAULT NULL,
  `status` enum('0','1') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery`
--

LOCK TABLES `gallery` WRITE;
/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `instructor_wt_distr`
--

DROP TABLE IF EXISTS `instructor_wt_distr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `instructor_wt_distr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `character_assessment_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `term1_weight` decimal(10,6) DEFAULT NULL,
  `term2_weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `module_id` (`module_id`),
  KEY `character_assessment_id` (`character_assessment_id`),
  KEY `batch_id` (`batch_id`),
  KEY `instructor_id` (`instructor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `instructor_wt_distr`
--

LOCK TABLES `instructor_wt_distr` WRITE;
/*!40000 ALTER TABLE `instructor_wt_distr` DISABLE KEYS */;
/*!40000 ALTER TABLE `instructor_wt_distr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `major_event`
--

DROP TABLE IF EXISTS `major_event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `major_event` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `major_event`
--

LOCK TABLES `major_event` WRITE;
/*!40000 ALTER TABLE `major_event` DISABLE KEYS */;
INSERT INTO `major_event` VALUES (1,'Test Event','2024-09-01','2024-12-31','1','2024-09-08 19:49:09',1,'2024-09-08 19:49:09',1);
/*!40000 ALTER TABLE `major_event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mark_limit`
--

DROP TABLE IF EXISTS `mark_limit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mark_limit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `oic_donation_from` decimal(10,6) NOT NULL,
  `oic_donation_to` decimal(10,6) NOT NULL,
  `ci_donation_from` decimal(10,6) NOT NULL,
  `ci_donation_to` decimal(10,6) NOT NULL,
  `oic_penalty_mks_limit` decimal(10,6) NOT NULL,
  `oic_penalty_mks_wt` decimal(10,6) NOT NULL,
  `ci_penalty_mks_limit` decimal(10,6) NOT NULL,
  `ci_penalty_mks_wt` decimal(10,6) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `center_id` (`center_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mark_limit`
--

LOCK TABLES `mark_limit` WRITE;
/*!40000 ALTER TABLE `mark_limit` DISABLE KEYS */;
/*!40000 ALTER TABLE `mark_limit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marking`
--

DROP TABLE IF EXISTS `marking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `marking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `particular_id` int(11) DEFAULT NULL,
  `branch_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `mark` decimal(10,6) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `remarks_id` enum('1','2','3','4','5','6','7','8','9','10','11','12') NOT NULL COMMENT '1 = pass, 2 =fail, 3 = absent, 4 = CMH, 5=Not Attend, 6=TMC, 7=Attn C, 8=Attn B, 9=PPGF, 10=OSL/AWOL, 11=>Comd, 12=leave',
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `module_id` (`module_id`),
  KEY `subject_id` (`subject_id`),
  KEY `event_id` (`event_id`),
  KEY `particular_id` (`particular_id`),
  KEY `term_id` (`term_id`),
  KEY `recruit_id` (`recruit_id`),
  KEY `platoon_id` (`branch_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marking`
--

LOCK TABLES `marking` WRITE;
/*!40000 ALTER TABLE `marking` DISABLE KEYS */;
/*!40000 ALTER TABLE `marking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `module`
--

DROP TABLE IF EXISTS `module`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `module` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(100) NOT NULL,
  `order` int(11) NOT NULL,
  `observation_type` enum('0','1','2') NOT NULL DEFAULT '0' COMMENT '''0''=>''No'' ,''1''=>''observation'', ''2''=''character observation''',
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `module`
--

LOCK TABLES `module` WRITE;
/*!40000 ALTER TABLE `module` DISABLE KEYS */;
INSERT INTO `module` VALUES (10,'Event Assessment','01',1,'0','1','2019-06-22 18:26:11',1,'2023-11-09 11:56:37',1),(14,'Character Assessment','05',2,'2','1','2019-06-22 22:37:26',1,'2023-11-12 10:50:05',1),(16,'Observation','06',3,'1','1','2019-06-22 22:39:31',1,'2023-11-12 10:50:13',1);
/*!40000 ALTER TABLE `module` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `module_wt_distr`
--

DROP TABLE IF EXISTS `module_wt_distr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `module_wt_distr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `module_id` (`module_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `module_wt_distr`
--

LOCK TABLES `module_wt_distr` WRITE;
/*!40000 ALTER TABLE `module_wt_distr` DISABLE KEYS */;
INSERT INTO `module_wt_distr` VALUES (1,1,10,82.000000,1,'2024-09-18 06:09:34'),(2,1,14,15.000000,1,'2024-09-18 06:09:34'),(3,1,16,3.000000,1,'2024-09-18 06:09:34');
/*!40000 ALTER TABLE `module_wt_distr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `no_of_particular`
--

DROP TABLE IF EXISTS `no_of_particular`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `no_of_particular` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `no_of_particular` int(11) unsigned NOT NULL,
  `revised_status` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0 not  revised 1= revised',
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `revised_by` int(11) DEFAULT NULL,
  `revised_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `event_id` (`event_id`)
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `no_of_particular`
--

LOCK TABLES `no_of_particular` WRITE;
/*!40000 ALTER TABLE `no_of_particular` DISABLE KEYS */;
INSERT INTO `no_of_particular` VALUES (56,1,1,6,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(57,1,2,4,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(58,1,3,4,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(59,1,4,9,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(60,1,5,9,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(61,1,6,9,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(62,1,7,9,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(63,1,8,8,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(64,1,9,8,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(65,1,10,6,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(66,1,11,7,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(67,1,12,5,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(68,1,13,2,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(69,1,14,1,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(70,1,15,2,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(71,1,16,3,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(72,1,24,2,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(73,1,25,2,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(74,1,26,1,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(75,1,27,2,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(76,1,29,2,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(77,1,30,3,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(78,1,31,2,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(79,1,34,4,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(80,1,35,1,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(81,1,36,2,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(82,1,37,3,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL),(83,1,39,2,'0',1,'2024-09-18 17:28:04',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `no_of_particular` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `observation_marking`
--

DROP TABLE IF EXISTS `observation_marking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `observation_marking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `observer_id` int(11) NOT NULL,
  `mark` decimal(10,6) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `batch_id_recruit_id_observer_id` (`batch_id`,`recruit_id`,`observer_id`),
  KEY `batch_id` (`batch_id`),
  KEY `recruit_id` (`recruit_id`),
  KEY `observer_id` (`observer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `observation_marking`
--

LOCK TABLES `observation_marking` WRITE;
/*!40000 ALTER TABLE `observation_marking` DISABLE KEYS */;
/*!40000 ALTER TABLE `observation_marking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `observation_marking_lock`
--

DROP TABLE IF EXISTS `observation_marking_lock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `observation_marking_lock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `observer_id` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1' COMMENT '1 = lock, 2 = unlock request',
  `unlock_message` text DEFAULT NULL,
  `locked_at` datetime NOT NULL,
  `locked_by` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `batch_id_observer_id` (`batch_id`,`observer_id`),
  KEY `batch_id` (`batch_id`) USING BTREE,
  KEY `platoon_id` (`observer_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `observation_marking_lock`
--

LOCK TABLES `observation_marking_lock` WRITE;
/*!40000 ALTER TABLE `observation_marking_lock` DISABLE KEYS */;
/*!40000 ALTER TABLE `observation_marking_lock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `observation_wt_distr`
--

DROP TABLE IF EXISTS `observation_wt_distr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `observation_wt_distr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `observer_id` int(11) NOT NULL,
  `mark` decimal(10,6) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `module_id` (`module_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `observation_wt_distr`
--

LOCK TABLES `observation_wt_distr` WRITE;
/*!40000 ALTER TABLE `observation_wt_distr` DISABLE KEYS */;
INSERT INTO `observation_wt_distr` VALUES (1,1,16,1,100.000000,1.000000,'2024-09-18 19:04:19',1),(2,1,16,2,100.000000,1.000000,'2024-09-18 19:04:19',1),(3,1,16,3,100.000000,1.000000,'2024-09-18 19:04:19',1);
/*!40000 ALTER TABLE `observation_wt_distr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `observer`
--

DROP TABLE IF EXISTS `observer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `observer` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(15) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL COMMENT '''0''=>''Inactive'', ''1''=>''Active'',',
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `observer`
--

LOCK TABLES `observer` WRITE;
/*!40000 ALTER TABLE `observer` DISABLE KEYS */;
INSERT INTO `observer` VALUES (1,'Rect Oic ',1,'1','2024-08-10 11:32:46',1),(2,'SI ',2,'1','2024-08-10 11:33:08',1),(3,'CI ',3,'1','2024-08-10 11:33:22',1);
/*!40000 ALTER TABLE `observer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parade_state_parameter_to_batch`
--

DROP TABLE IF EXISTS `parade_state_parameter_to_batch`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `parade_state_parameter_to_batch` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) unsigned NOT NULL,
  `parade_state_parameter_id` int(11) unsigned NOT NULL,
  `absent_period_count` int(11) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parade_state_parameter_to_batch`
--

LOCK TABLES `parade_state_parameter_to_batch` WRITE;
/*!40000 ALTER TABLE `parade_state_parameter_to_batch` DISABLE KEYS */;
/*!40000 ALTER TABLE `parade_state_parameter_to_batch` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parade_state_parameters`
--

DROP TABLE IF EXISTS `parade_state_parameters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `parade_state_parameters` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(100) NOT NULL,
  `type` enum('1','2') NOT NULL COMMENT '"1"=>"present", "2" => "absent"',
  `order` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL COMMENT '"1"=>"Active", "0"=>"Inactive"',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parade_state_parameters`
--

LOCK TABLES `parade_state_parameters` WRITE;
/*!40000 ALTER TABLE `parade_state_parameters` DISABLE KEYS */;
INSERT INTO `parade_state_parameters` VALUES (1,'On Parade','OP','1',1,'1','2024-07-28 12:51:55',1,'2024-07-28 13:00:10',1),(2,'PPGF','PPGF','2',2,'1','2024-07-28 12:52:10',1,'2024-07-28 13:08:05',1),(3,'CMH','CMH','2',3,'1','2024-07-28 12:52:22',1,'2024-07-28 12:52:22',1),(4,'AWOL/OSL','AWOL/OSL','2',4,'1','2024-07-28 12:52:37',1,'2024-07-28 12:52:37',1),(5,'COMD','COMD','2',5,'1','2024-07-28 12:52:49',1,'2024-07-28 12:52:49',1),(6,'LEAVE','LEAVE','2',6,'1','2024-07-28 12:52:58',1,'2024-07-28 12:52:58',1),(7,'TMC','TMC','2',7,'1','2024-07-28 12:53:05',1,'2024-07-28 12:53:05',1),(8,'ATTN B','ATTN B','2',8,'1','2024-07-28 12:53:19',1,'2024-07-28 12:53:19',1),(9,'ATTN C/LINE SICK','ATTN C/LINE SICK','2',9,'1','2024-07-28 12:53:53',1,'2024-07-28 13:00:19',1);
/*!40000 ALTER TABLE `parade_state_parameters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `particular`
--

DROP TABLE IF EXISTS `particular`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `particular` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `center_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `trade` enum('0','1') NOT NULL COMMENT ' ''0''=''no'' ,''1'' =''yes''',
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `center_id` (`center_id`)
) ENGINE=InnoDB AUTO_INCREMENT=131 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `particular`
--

LOCK TABLES `particular` WRITE;
/*!40000 ALTER TABLE `particular` DISABLE KEYS */;
INSERT INTO `particular` VALUES (1,1,'১.৬ কিঃমিঃ দৌড়-১','0',1,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(2,1,'১.৬ কিঃমিঃ দৌড়-২','0',2,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(3,1,'১.৬ কিঃমিঃ দৌড়-৩','0',3,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(4,1,'১.৬ কিঃমিঃ দৌড়-৪','0',4,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(5,1,'১.৬ কিঃমিঃ দৌড়-৫','0',5,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(6,1,'১.৬ কিঃমিঃ দৌড়-৬','0',6,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(7,1,'৩.২ কিঃমিঃ দৌড়-১','0',7,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(8,1,'৩.২ কিঃমিঃ দৌড়-২','0',8,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(9,1,'৩.২ কিঃমিঃ দৌড়-৩','0',9,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(10,1,'৩.২ কিঃমিঃ দৌড়-৪','0',10,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(11,1,'১.৬ কিঃমিঃ দৌড় (স্পট টেস্ট - ১)','0',11,'1','2024-09-15 00:00:00',1,'2024-09-19 12:43:45',1),(12,1,'বীম (স্পট টেস্ট - ১)','0',12,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(13,1,'পুশআপ (স্পট টেস্ট - ১)','0',13,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(14,1,'রীচআপ (স্পট টেস্ট - ১)','0',14,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(15,1,'৩.২ কিঃমিঃ দৌড়-৬ (স্পট টেস্ট - ১)','0',15,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(16,1,'আড়াআড়ি রশি (স্পট টেস্ট - ১)','0',16,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(17,1,'৬ ফিট ওয়াল (স্পট টেস্ট - ১)','0',17,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(18,1,'ফায়ারম্যান লিফট (স্পট টেস্ট - ১)','0',18,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(19,1,'সাঁতার (স্পট টেস্ট - ১)','0',19,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(20,1,'১.৬ কিঃমিঃ দৌড় (স্পট টেস্ট - ২)','0',20,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(21,1,'বীম (স্পট টেস্ট - ২)','0',21,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(22,1,'পুশআপ (স্পট টেস্ট - ২)','0',22,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(23,1,'রীচআপ (স্পট টেস্ট - ২)','0',23,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(24,1,'৩.২ কিঃমিঃ দৌড়-৬ (স্পট টেস্ট - ২)','0',24,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(25,1,'আড়াআড়ি রশি (স্পট টেস্ট - ২)','0',25,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(26,1,'৬ ফিট ওয়াল (স্পট টেস্ট - ২)','0',26,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(27,1,'ফায়ারম্যান লিফট (স্পট টেস্ট - ২)','0',27,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(28,1,'সাঁতার (স্পট টেস্ট - ২)','0',28,'1','2024-09-15 00:00:00',1,'2024-09-15 00:00:00',1),(32,1,'১.৬ কিঃমিঃ দৌড় (মধ্যবর্তী আইপিএফটি - পরীক্ষা ১)','0',29,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(33,1,'বীম (মধ্যবর্তী আইপিএফটি - পরীক্ষা ১)','0',30,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(34,1,'পুশআপ (মধ্যবর্তী আইপিএফটি - পরীক্ষা ১)','0',31,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(35,1,'রীচআপ (মধ্যবর্তী আইপিএফটি - পরীক্ষা ১)','0',32,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(36,1,'৩.২ কিঃমিঃ দৌড়-৬ (মধ্যবর্তী আইপিএফটি - পরীক্ষা ১)','0',33,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(37,1,'আড়াআড়ি রশি (মধ্যবর্তী আইপিএফটি - পরীক্ষা ১)','0',34,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(38,1,'৬ ফিট ওয়াল (মধ্যবর্তী আইপিএফটি - পরীক্ষা ১)','0',35,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(39,1,'ফায়ারম্যান লিফট (মধ্যবর্তী আইপিএফটি - পরীক্ষা ১)','0',36,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(40,1,'সাঁতার (মধ্যবর্তী আইপিএফটি - পরীক্ষা ১)','0',37,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(41,1,'১.৬ কিঃমিঃ দৌড় (মধ্যবর্তী আইপিএফটি - পরীক্ষা ২)','0',38,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(42,1,'বীম (মধ্যবর্তী আইপিএফটি - পরীক্ষা ২)','0',39,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(43,1,'পুশআপ (মধ্যবর্তী আইপিএফটি - পরীক্ষা ২)','0',40,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(44,1,'রীচআপ (মধ্যবর্তী আইপিএফটি - পরীক্ষা ২)','0',41,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(45,1,'৩.২ কিঃমিঃ দৌড়-৬ (মধ্যবর্তী আইপিএফটি - পরীক্ষা ২)','0',42,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(46,1,'আড়াআড়ি রশি (মধ্যবর্তী আইপিএফটি - পরীক্ষা ২)','0',43,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(47,1,'৬ ফিট ওয়াল (মধ্যবর্তী আইপিএফটি - পরীক্ষা ২)','0',44,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(48,1,'ফায়ারম্যান লিফট (মধ্যবর্তী আইপিএফটি - পরীক্ষা ২)','0',45,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(49,1,'সাঁতার (মধ্যবর্তী আইপিএফটি - পরীক্ষা ২)','0',46,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(50,1,'১.৬ কিঃমিঃ দৌড় (চূড়ান্ত আইপিএফটি - পরীক্ষা ৩)','0',47,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(51,1,'বীম (চূড়ান্ত আইপিএফটি - পরীক্ষা ৩)','0',48,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(52,1,'পুশআপ (চূড়ান্ত আইপিএফটি - পরীক্ষা ৩)','0',49,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(53,1,'রীচআপ (চূড়ান্ত আইপিএফটি - পরীক্ষা ৩)','0',50,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(54,1,'৩.২ কিঃমিঃ দৌড়-৬ (চূড়ান্ত আইপিএফটি - পরীক্ষা ৩)','0',51,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(55,1,'আড়াআড়ি রশি (চূড়ান্ত আইপিএফটি - পরীক্ষা ৩)','0',52,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(56,1,'৬ ফিট ওয়াল (চূড়ান্ত আইপিএফটি - পরীক্ষা ৩)','0',53,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(57,1,'ফায়ারম্যান লিফট (চূড়ান্ত আইপিএফটি - পরীক্ষা ৩)','0',54,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(58,1,'সাঁতার (চূড়ান্ত আইপিএফটি - পরীক্ষা ৩)','0',55,'1','2024-09-15 00:00:00',1,'2024-09-15 18:56:21',1),(60,1,'টার্ন আউট বিয়ারিং (ড্রিল পরীক্ষা ১)','0',56,'1','2024-09-15 00:00:00',1,'2024-09-19 12:55:13',1),(61,1,'সাবধান আরামে দাড়ানো ডানে সাঁজ (ড্রিল পরীক্ষা ১)','0',57,'1','2024-09-15 00:00:00',1,'2024-09-19 12:55:46',1),(62,1,'দাড়িয়ে দাড়িয়ে ডানে বামে উল্টা ঘোরা (ড্রিল পরীক্ষা ১)','0',58,'1','2024-09-15 00:00:00',1,'2024-09-19 12:56:20',1),(63,1,'জলদি চল থেকে থাম (ড্রিল পরীক্ষা ১)','0',59,'1','2024-09-15 00:00:00',1,'2024-09-19 13:03:10',1),(64,1,'জলদি চল থেকে উল্টা ঘোরা (ড্রিল পরীক্ষা ১)','0',60,'1','2024-09-15 00:00:00',1,'2024-09-19 13:07:43',1),(65,1,'জলদি চল থেকে সামনে সালাম (ড্রিল পরীক্ষা ১)','0',61,'1','2024-09-15 00:00:00',1,'2024-09-19 13:08:03',1),(66,1,'জলদি চল থেকে ডানে ও বামে সালাম (ড্রিল পরীক্ষা ১)','0',62,'1','2024-09-15 00:00:00',1,'2024-09-19 13:08:29',1),(67,1,'ধীরে চলা (ড্রিল পরীক্ষা ১)','0',63,'1','2024-09-15 00:00:00',1,'2024-09-19 13:08:48',1),(68,1,'টার্ন আউট বিয়ারিং (ড্রিল পরীক্ষা ২)','0',64,'1','2024-09-15 00:00:00',1,'2024-09-19 13:41:19',1),(69,1,'সাবধান আরামে দাড়ানো ডানে সাঁজ (ড্রিল পরীক্ষা ২)','0',65,'1','2024-09-15 00:00:00',1,'2024-09-19 13:41:46',1),(70,1,'জলদি চল হতে ডানে ও বামে ঘোরা (ড্রিল পরীক্ষা ২)','0',66,'1','2024-09-15 00:00:00',1,'2024-09-19 13:46:12',1),(71,1,'ধীরে চলা হতে খোলা ও ঘন সারি (ড্রিল পরীক্ষা ২)','0',67,'1','2024-09-15 00:00:00',1,'2024-09-19 13:47:03',1),(72,1,'ধীরে চল থেকে উল্টা ঘোরা (ড্রিল পরীক্ষা ২)','0',68,'1','2024-09-15 00:00:00',1,'2024-09-19 13:52:01',1),(73,1,'জলদি চল থেকে সামনে সালাম (ড্রিল পরীক্ষা ২)','0',69,'1','2024-09-15 00:00:00',1,'2024-09-19 14:01:58',1),(74,1,'জলদি চল থেকে ডানে ও বামে সালাম (ড্রিল পরীক্ষা ২)','0',70,'1','2024-09-15 00:00:00',1,'2024-09-19 14:02:36',1),(75,1,'ধীরে চলা হতে ডানে বামে ও উল্টা ঘোরা (ড্রিল পরীক্ষা ২)','0',71,'1','2024-09-15 00:00:00',1,'2024-09-19 14:03:09',1),(76,1,'টার্ন আউট বিয়ারিং (ড্রিল স্পট টেস্ট ১)','0',72,'1','2024-09-15 00:00:00',1,'2024-09-19 14:05:07',1),(77,1,'সাবধান আরামে দাড়ানো ডানে সাঁজ ( ড্রিল স্পট টেস্ট ১)','0',73,'1','2024-09-15 00:00:00',1,'2024-09-19 14:05:19',1),(78,1,'দাড়িয়ে দাড়িয়ে ডানে বামে উ:টা ঘোরা (ড্রিল স্পট টেস্ট ১)','0',74,'1','2024-09-15 00:00:00',1,'2024-09-19 14:05:29',1),(79,1,'দাড়িয়ে দাড়িয়ে খোলা ও ঘন সারি (ড্রিল স্পট টেস্ট ১)','0',75,'1','2024-09-15 00:00:00',1,'2024-09-19 14:05:54',1),(80,1,'জলদি চল থেকে উ:টা ঘোরা ( ড্রিল  স্পট টেস্ট ১)','0',76,'1','2024-09-15 00:00:00',1,'2024-09-19 14:06:55',1),(81,1,'জলদি সামনে সালাম (ড্রিল স্পট টেস্ট ১ )','0',77,'1','2024-09-15 00:00:00',1,'2024-09-19 14:07:14',1),(82,1,'টার্ন আউট বিয়ারিং (ড্রিল পরীক্ষা ৩)','0',78,'1','2024-09-15 00:00:00',1,'2024-09-19 14:07:38',1),(83,1,'অস্ত্রসহ সাবধান আরামে দাড়া, ডানে সাজ (ড্রিল পরীক্ষা ৩)','0',79,'1','2024-09-15 00:00:00',1,'2024-09-19 14:08:03',1),(84,1,'অস্ত্রসহ জলদি চলা অবস্থায় ডানে ও বামে ঘোরা (ড্রিল পরীক্ষা ৩)','0',80,'1','2024-09-15 00:00:00',1,'2024-09-19 14:08:48',1),(85,1,'অস্ত্রসহ জলদি চলা হতে সামনে সালাম (ড্রিল পরীক্ষা ৩)','0',81,'1','2024-09-15 00:00:00',1,'2024-09-19 14:09:42',1),(86,1,'অস্ত্রসহ জলদি চলা থেকে ডানে ও বামে সালাম (ড্রিল পরীক্ষা ৩)','0',82,'1','2024-09-15 00:00:00',1,'2024-09-19 14:10:24',1),(87,1,'কাঁধে অস্ত্র ও অস্ত্র নামানো (ড্রিল পরীক্ষা ৩)','0',83,'1','2024-09-15 00:00:00',1,'2024-09-19 14:11:02',1),(88,1,'সশস্ত্র সালাম ও অস্ত্র নামানো (ড্রিল পরীক্ষা ৩)','0',84,'1','2024-09-15 00:00:00',1,'2024-09-19 14:13:02',1),(89,1,'টার্ন আউট বিয়ারিং (ড্রিল স্পট টেস্ট ২)','0',85,'1','2024-09-15 00:00:00',1,'2024-09-19 14:13:17',1),(90,1,'অস্ত্রসহ সাবধান আরামে দাড়া (ড্রিল স্পট টেস্ট ২)','0',86,'1','2024-09-15 00:00:00',1,'2024-09-19 14:13:51',1),(91,1,'অস্ত্রসহ কাঁধে অস্ত্র, অস্ত্র নামানো (ড্রিল স্পট টেস্ট ২)','0',87,'1','2024-09-15 00:00:00',1,'2024-09-19 14:14:12',1),(92,1,'অস্ত্রসহ জলদি চলা অবস্থায় ডানে ও বামে ঘারা (ড্রিল স্পট টেস্ট ২)','0',88,'1','2024-09-15 00:00:00',1,'2024-09-19 14:14:31',1),(93,1,'অস্ত্রসহ জলদি চলা থেকে ডানে ও বামে দেখা (ড্রিল স্পট টেস্ট ২)','0',89,'1','2024-09-15 00:00:00',1,'2024-09-19 14:14:37',1),(94,1,'৫০ মিঃ এ্যাপটিচিউট ফায়ার','0',90,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(95,1,'১০০ মিঃ গ্রুপিং ফায়ার ( ফায়ারিং পরীক্ষা ১)','0',91,'1','2024-09-15 00:00:00',1,'2024-09-19 14:33:38',1),(96,1,'১০০ মিঃ গ্রুপিং ফায়ার (ফায়ারিং পরীক্ষা ২)','0',92,'1','2024-09-15 00:00:00',1,'2024-09-19 14:34:11',1),(97,1,'১০০ মিঃ গ্রুপিং ফায়ার (ফায়ারিং পরীক্ষা ৩)','0',93,'1','2024-09-15 00:00:00',1,'2024-09-19 14:34:23',1),(98,1,'১০০ মিঃ গ্রুপিং ফায়ার ( ফায়ারিং স্পট টেস্ট ১)','0',94,'1','2024-09-15 00:00:00',1,'2024-09-19 14:39:32',1),(99,1,'ডেলিবারেট ও স্নাপ স্যুটিং (ফায়ারিং পরীক্ষা ২)','0',95,'1','2024-09-15 00:00:00',1,'2024-09-19 14:53:59',1),(100,1,'ডেলিবারেট ও স্নাপ স্যুটিং ( ফায়ারিং পরীক্ষা ৩)','0',96,'1','2024-09-15 00:00:00',1,'2024-09-19 14:54:20',1),(101,1,'ডেলিবারেট ও স্নাপ স্যুটিং ( ফায়ারিং স্পট টেস্ট ২)','0',97,'1','2024-09-15 00:00:00',1,'2024-09-19 14:54:43',1),(102,1,'গ্রেনেড ফায়ার ( ফায়ারিং পরীক্ষা ৩)','0',98,'1','2024-09-15 00:00:00',1,'2024-09-19 14:32:45',1),(103,1,'অস্ত্র প্রশিক্ষণ (লিখিত) (পরীক্ষা ১)','0',99,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(104,1,'অস্ত্র প্রশিক্ষণ (লিখিত) (পরীক্ষা ২)','0',100,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(105,1,'অস্ত্র প্রশিক্ষণ (লিখিত) (পরীক্ষা ৩)','0',101,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(106,1,'অস্ত্র প্রশিক্ষণ (ব্যবহারিক) (পরীক্ষা ৩)','0',102,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(107,1,'লিখিত ( বিএমআর পরীক্ষা ১)','0',103,'1','2024-09-15 00:00:00',1,'2024-09-19 15:04:55',1),(108,1,'ব্যবহারিক (বিএমআর পরীক্ষা ১)','0',104,'1','2024-09-15 00:00:00',1,'2024-09-19 15:09:56',1),(109,1,'লিখিত (বিএমআর পরীক্ষা ২)','0',105,'1','2024-09-15 00:00:00',1,'2024-09-19 15:10:27',1),(110,1,'ব্যবহারিক (বিএমআর পরীক্ষা ২)','0',106,'1','2024-09-15 00:00:00',1,'2024-09-19 15:10:37',1),(111,1,'লিখিত ১ (বিএমআর তাৎক্ষণিক পরীক্ষা)','0',107,'1','2024-09-15 00:00:00',1,'2024-09-19 15:11:08',1),(112,1,'লিখিত ( বিএমআর পরীক্ষা ২)','0',108,'1','2024-09-15 00:00:00',1,'2024-09-19 15:23:20',1),(113,1,'ব্যবহারিক (বিএমআর পরীক্ষা ২)','0',109,'1','2024-09-15 00:00:00',1,'2024-09-19 15:24:01',1),(114,1,'লিখিত ২ (বিএমআর তাৎক্ষণিক পরীক্ষা)','0',110,'1','2024-09-15 00:00:00',1,'2024-09-19 15:24:36',1),(115,1,'রণকৌশল (লিখিত) (পরীক্ষা ১)','0',111,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(116,1,'ভূ-কৌশল (লিখিত) (পরীক্ষা ১)','0',112,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(117,1,'রণকৌশল (লিখিত) (পরীক্ষা ২)','0',113,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(118,1,'রণকৌশল (ব্যবহারিক) (পরীক্ষা ২)','0',114,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(119,1,'ভূ-কৌশল (লিখিত) (পরীক্ষা ২)','0',115,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(120,1,'রণকৌশল ও ভূ-কৌশল (লিখিত) (পরীক্ষা ৩)','0',116,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(121,1,'রণকৌশল ও ভূ-কৌশল (ব্যবহারিক) (পরীক্ষা ৩)','0',117,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(122,1,'রণকৌশল (ব্যবহারিক)','0',118,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(126,1,'আইটিটি ফাইনাল পরীক্ষা (লিখিত)','0',119,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(127,1,'আইটিটি ফাইনাল পরীক্ষা ( ব্যবহারিক )','0',120,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(128,1,'বাংলা','0',121,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(129,1,'ইংরেজী','0',122,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1),(130,1,'আইসিটি','0',123,'1','2024-09-15 00:00:00',1,'2024-09-15 18:58:04',1);
/*!40000 ALTER TABLE `particular` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `particular_marking_lock`
--

DROP TABLE IF EXISTS `particular_marking_lock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `particular_marking_lock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `particular_id` int(11) DEFAULT NULL,
  `branch_id` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1' COMMENT '1 = lock, 2 = unlock Request ',
  `unlock_message` text DEFAULT NULL,
  `locked_at` datetime NOT NULL,
  `locked_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `module_id` (`module_id`),
  KEY `subject_id` (`subject_id`),
  KEY `event_id` (`event_id`),
  KEY `particular_id` (`particular_id`),
  KEY `term_id` (`term_id`),
  KEY `platoon_id` (`branch_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `particular_marking_lock`
--

LOCK TABLES `particular_marking_lock` WRITE;
/*!40000 ALTER TABLE `particular_marking_lock` DISABLE KEYS */;
/*!40000 ALTER TABLE `particular_marking_lock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `particular_wt_distr`
--

DROP TABLE IF EXISTS `particular_wt_distr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `particular_wt_distr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `trade_id` int(11) DEFAULT NULL,
  `particular_id` int(11) NOT NULL,
  `mark` decimal(10,2) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `center_id` (`center_id`),
  KEY `module_id` (`module_id`),
  KEY `subject_id` (`subject_id`),
  KEY `event_id` (`event_id`),
  KEY `trade_id` (`trade_id`),
  KEY `particular_id` (`particular_id`)
) ENGINE=InnoDB AUTO_INCREMENT=134 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `particular_wt_distr`
--

LOCK TABLES `particular_wt_distr` WRITE;
/*!40000 ALTER TABLE `particular_wt_distr` DISABLE KEYS */;
INSERT INTO `particular_wt_distr` VALUES (1,1,1,10,1,1,NULL,1,10.00,0.500000,'2024-09-18 06:57:42',1),(2,1,1,10,1,1,NULL,2,10.00,0.500000,'2024-09-18 06:57:42',1),(3,1,1,10,1,1,NULL,3,10.00,0.500000,'2024-09-18 06:57:42',1),(4,1,1,10,1,1,NULL,4,10.00,0.500000,'2024-09-18 06:57:42',1),(5,1,1,10,1,1,NULL,5,10.00,0.500000,'2024-09-18 06:57:42',1),(6,1,1,10,1,1,NULL,6,10.00,0.500000,'2024-09-18 06:57:42',1),(11,1,1,10,1,2,NULL,7,10.00,0.750000,'2024-09-18 06:38:43',1),(12,1,1,10,1,2,NULL,8,10.00,0.750000,'2024-09-18 06:38:43',1),(13,1,1,10,1,2,NULL,9,10.00,0.750000,'2024-09-18 06:38:43',1),(14,1,1,10,1,2,NULL,10,10.00,0.750000,'2024-09-18 06:38:43',1),(24,1,1,10,10,16,NULL,128,10.00,0.667000,'2024-09-18 06:56:54',1),(25,1,1,10,10,16,NULL,129,10.00,0.667000,'2024-09-18 06:56:54',1),(26,1,1,10,10,16,NULL,130,10.00,0.666000,'2024-09-18 06:56:54',1),(27,1,1,10,10,15,NULL,126,100.00,3.500000,'2024-09-18 06:33:54',1),(28,1,1,10,10,15,NULL,127,100.00,3.500000,'2024-09-18 06:33:54',1),(29,1,1,10,5,14,NULL,122,100.00,1.500000,'2024-09-18 06:19:54',1),(30,1,1,10,1,4,NULL,20,10.00,0.111000,'2024-09-18 06:09:47',1),(31,1,1,10,1,4,NULL,21,10.00,0.111000,'2024-09-18 06:09:47',1),(32,1,1,10,1,4,NULL,22,10.00,0.111000,'2024-09-18 06:09:47',1),(33,1,1,10,1,4,NULL,23,10.00,0.111000,'2024-09-18 06:09:47',1),(34,1,1,10,1,4,NULL,24,10.00,0.111000,'2024-09-18 06:09:47',1),(35,1,1,10,1,4,NULL,25,10.00,0.111000,'2024-09-18 06:09:47',1),(36,1,1,10,1,4,NULL,26,10.00,0.111000,'2024-09-18 06:09:47',1),(37,1,1,10,1,4,NULL,27,10.00,0.111000,'2024-09-18 06:09:47',1),(38,1,1,10,1,4,NULL,28,10.00,0.112000,'2024-09-18 06:09:47',1),(39,1,1,10,1,5,NULL,32,10.00,0.111000,'2024-09-18 06:10:48',1),(40,1,1,10,1,5,NULL,33,10.00,0.111000,'2024-09-18 06:10:48',1),(41,1,1,10,1,5,NULL,34,10.00,0.111000,'2024-09-18 06:10:48',1),(42,1,1,10,1,5,NULL,35,10.00,0.111000,'2024-09-18 06:10:48',1),(43,1,1,10,1,5,NULL,36,10.00,0.111000,'2024-09-18 06:10:48',1),(44,1,1,10,1,5,NULL,37,10.00,0.111000,'2024-09-18 06:10:48',1),(45,1,1,10,1,5,NULL,38,10.00,0.111000,'2024-09-18 06:10:48',1),(46,1,1,10,1,5,NULL,39,10.00,0.111000,'2024-09-18 06:10:48',1),(47,1,1,10,1,5,NULL,40,10.00,0.112000,'2024-09-18 06:10:48',1),(48,1,1,10,1,6,NULL,41,10.00,0.333000,'2024-09-18 06:39:48',1),(49,1,1,10,1,6,NULL,42,10.00,0.333000,'2024-09-18 06:39:48',1),(50,1,1,10,1,6,NULL,43,10.00,0.333000,'2024-09-18 06:39:48',1),(51,1,1,10,1,6,NULL,44,10.00,0.333000,'2024-09-18 06:39:48',1),(52,1,1,10,1,6,NULL,45,10.00,0.333000,'2024-09-18 06:39:48',1),(53,1,1,10,1,6,NULL,46,10.00,0.333000,'2024-09-18 06:39:48',1),(54,1,1,10,1,6,NULL,47,10.00,0.333000,'2024-09-18 06:39:48',1),(55,1,1,10,1,6,NULL,48,10.00,0.333000,'2024-09-18 06:39:48',1),(56,1,1,10,1,6,NULL,49,10.00,0.336000,'2024-09-18 06:39:48',1),(57,1,1,10,1,7,NULL,50,10.00,0.889000,'2024-09-18 06:51:50',1),(58,1,1,10,1,7,NULL,51,10.00,0.889000,'2024-09-18 06:51:50',1),(59,1,1,10,1,7,NULL,52,10.00,0.889000,'2024-09-18 06:51:50',1),(60,1,1,10,1,7,NULL,53,10.00,0.889000,'2024-09-18 06:51:50',1),(61,1,1,10,1,7,NULL,54,10.00,0.889000,'2024-09-18 06:51:50',1),(62,1,1,10,1,7,NULL,55,10.00,0.889000,'2024-09-18 06:51:50',1),(63,1,1,10,1,7,NULL,56,10.00,0.889000,'2024-09-18 06:51:50',1),(64,1,1,10,1,7,NULL,57,10.00,0.888000,'2024-09-18 06:51:50',1),(65,1,1,10,1,7,NULL,58,10.00,0.889000,'2024-09-18 06:51:50',1),(66,1,1,10,2,8,NULL,60,10.00,0.250000,'2024-09-18 06:36:51',1),(67,1,1,10,2,8,NULL,61,5.00,0.250000,'2024-09-18 06:36:51',1),(68,1,1,10,2,8,NULL,62,5.00,0.250000,'2024-09-18 06:36:51',1),(69,1,1,10,2,8,NULL,63,5.00,0.250000,'2024-09-18 06:36:51',1),(70,1,1,10,2,8,NULL,64,5.00,0.250000,'2024-09-18 06:36:51',1),(71,1,1,10,2,8,NULL,65,5.00,0.250000,'2024-09-18 06:36:51',1),(72,1,1,10,2,8,NULL,66,5.00,0.250000,'2024-09-18 06:36:51',1),(73,1,1,10,2,8,NULL,67,10.00,0.250000,'2024-09-18 06:36:51',1),(74,1,1,10,2,9,NULL,68,5.00,0.250000,'2024-09-18 06:04:52',1),(75,1,1,10,2,9,NULL,69,6.00,0.250000,'2024-09-18 06:04:52',1),(76,1,1,10,2,9,NULL,70,7.00,0.250000,'2024-09-18 06:04:52',1),(77,1,1,10,2,9,NULL,71,5.00,0.250000,'2024-09-18 06:04:52',1),(78,1,1,10,2,9,NULL,72,5.00,0.250000,'2024-09-18 06:04:52',1),(79,1,1,10,2,9,NULL,73,6.00,0.250000,'2024-09-18 06:04:52',1),(80,1,1,10,2,9,NULL,74,10.00,0.250000,'2024-09-18 06:04:52',1),(81,1,1,10,2,9,NULL,75,6.00,0.250000,'2024-09-18 06:04:52',1),(82,1,1,10,2,10,NULL,76,2.00,0.083000,'2024-09-18 06:33:52',1),(83,1,1,10,2,10,NULL,77,1.50,0.083000,'2024-09-18 06:33:52',1),(84,1,1,10,2,10,NULL,78,1.50,0.083000,'2024-09-18 06:33:52',1),(85,1,1,10,2,10,NULL,79,1.50,0.083000,'2024-09-18 06:33:52',1),(86,1,1,10,2,10,NULL,80,1.50,0.083000,'2024-09-18 06:33:52',1),(87,1,1,10,2,10,NULL,81,2.00,0.085000,'2024-09-18 06:33:52',1),(88,1,1,10,2,11,NULL,82,10.00,0.429000,'2024-09-18 06:28:53',1),(89,1,1,10,2,11,NULL,83,5.00,0.429000,'2024-09-18 06:28:53',1),(90,1,1,10,2,11,NULL,84,5.00,0.429000,'2024-09-18 06:28:53',1),(91,1,1,10,2,11,NULL,85,5.00,0.429000,'2024-09-18 06:28:53',1),(92,1,1,10,2,11,NULL,86,10.00,0.429000,'2024-09-18 06:28:53',1),(93,1,1,10,2,11,NULL,87,5.00,0.429000,'2024-09-18 06:28:53',1),(94,1,1,10,2,11,NULL,88,10.00,0.426000,'2024-09-18 06:28:53',1),(97,1,1,10,6,13,NULL,111,25.00,0.500000,'2024-09-18 06:06:54',1),(98,1,1,10,6,13,NULL,114,25.00,0.500000,'2024-09-18 06:06:54',1),(99,1,1,10,3,24,NULL,94,10.00,1.000000,'2024-09-18 06:19:55',1),(100,1,1,10,3,24,NULL,95,10.00,1.000000,'2024-09-18 06:19:55',1),(101,1,1,10,3,25,NULL,96,10.00,2.000000,'2024-09-18 06:42:55',1),(102,1,1,10,3,25,NULL,99,10.00,2.000000,'2024-09-18 06:42:55',1),(103,1,1,10,4,26,NULL,103,25.00,0.500000,'2024-09-18 06:54:55',1),(104,1,1,10,6,27,NULL,107,50.00,1.000000,'2024-09-18 06:12:56',1),(105,1,1,10,6,27,NULL,108,50.00,1.000000,'2024-09-18 06:12:56',1),(106,1,1,10,5,29,NULL,115,25.00,1.000000,'2024-09-18 06:26:56',1),(107,1,1,10,5,29,NULL,116,25.00,1.000000,'2024-09-18 06:26:56',1),(108,1,1,10,5,30,NULL,117,50.00,0.500000,'2024-09-18 06:44:59',1),(109,1,1,10,5,30,NULL,118,50.00,0.500000,'2024-09-18 06:44:59',1),(110,1,1,10,5,30,NULL,119,50.00,1.000000,'2024-09-18 06:44:59',1),(111,1,1,10,5,31,NULL,120,100.00,1.500000,'2024-09-18 07:14:00',1),(112,1,1,10,5,31,NULL,121,100.00,1.000000,'2024-09-18 07:14:00',1),(113,1,1,10,6,34,NULL,109,50.00,1.000000,'2024-09-18 07:59:00',1),(114,1,1,10,6,34,NULL,110,50.00,1.000000,'2024-09-18 07:59:00',1),(115,1,1,10,6,34,NULL,112,100.00,2.000000,'2024-09-18 07:59:00',1),(116,1,1,10,6,34,NULL,113,100.00,2.000000,'2024-09-18 07:59:00',1),(117,1,1,10,4,35,NULL,104,50.00,1.500000,'2024-09-18 07:12:01',1),(118,1,1,10,4,36,NULL,105,100.00,1.000000,'2024-09-18 07:24:01',1),(119,1,1,10,4,36,NULL,106,100.00,1.000000,'2024-09-18 07:24:01',1),(120,1,1,10,3,37,NULL,97,10.00,2.000000,'2024-09-18 07:04:02',1),(121,1,1,10,3,37,NULL,100,10.00,2.000000,'2024-09-18 07:04:02',1),(122,1,1,10,3,37,NULL,102,10.00,2.000000,'2024-09-18 07:04:02',1),(123,1,1,10,2,12,NULL,89,5.00,0.100000,'2024-09-18 06:40:53',1),(124,1,1,10,2,12,NULL,90,5.00,0.100000,'2024-09-18 06:40:53',1),(125,1,1,10,2,12,NULL,91,5.00,0.100000,'2024-09-18 06:40:53',1),(126,1,1,10,2,12,NULL,92,5.00,0.100000,'2024-09-18 06:40:53',1),(127,1,1,10,2,12,NULL,93,5.00,0.100000,'2024-09-18 06:40:53',1),(128,1,1,10,3,39,NULL,98,10.00,1.000000,'2024-09-18 07:40:02',1),(129,1,1,10,3,39,NULL,101,10.00,1.000000,'2024-09-18 07:40:02',1),(130,1,1,10,1,3,NULL,11,10.00,0.500000,'2024-09-18 06:07:44',1),(131,1,1,10,1,3,NULL,12,10.00,0.500000,'2024-09-18 06:07:44',1),(132,1,1,10,1,3,NULL,13,10.00,0.500000,'2024-09-18 06:07:44',1),(133,1,1,10,1,3,NULL,14,10.00,0.500000,'2024-09-18 06:07:44',1);
/*!40000 ALTER TABLE `particular_wt_distr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `photo_album`
--

DROP TABLE IF EXISTS `photo_album`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `photo_album` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `center_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `cover_photo` varchar(200) DEFAULT NULL,
  `status` enum('0','1') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `photo_album`
--

LOCK TABLES `photo_album` WRITE;
/*!40000 ALTER TABLE `photo_album` DISABLE KEYS */;
/*!40000 ALTER TABLE `photo_album` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `post_code`
--

DROP TABLE IF EXISTS `post_code`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `post_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `division_id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `thana_id` int(11) NOT NULL,
  `post_office` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1' COMMENT '''1''=active,''2''=inactive',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=129 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `post_code`
--

LOCK TABLES `post_code` WRITE;
/*!40000 ALTER TABLE `post_code` DISABLE KEYS */;
INSERT INTO `post_code` VALUES (1,2,42,64,'Pak-sreerampur','3236','1','2020-02-02 21:39:43',1,'2020-02-02 21:39:43',1),(2,3,1,145,'Demra','1360','1','2021-02-02 17:07:11',1,'2021-02-02 17:07:11',1),(3,3,1,145,'Saruiia','1361','1','2021-02-02 17:07:55',1,'2021-02-02 17:07:55',1),(4,3,1,145,'Matuail','1362','1','2021-02-02 17:08:16',1,'2021-02-02 17:08:16',1),(5,8,10,208,'Bhaluka','2240','1','2021-02-02 17:09:59',1,'2021-02-02 17:09:59',1),(6,8,10,217,'Mymenshing Sadar','2200','1','2021-02-02 17:11:45',1,'2021-02-02 17:11:45',1),(7,8,10,217,'Kawatkhali','2201','1','2021-02-02 17:12:33',1,'2021-02-02 17:12:33',1),(8,8,10,217,'Agricultural University','2202','1','2021-02-02 17:13:10',1,'2021-02-02 17:13:10',1),(9,8,10,217,'Shombhuganj','2203','1','2021-02-02 17:13:37',1,'2021-02-02 17:13:37',1),(10,8,10,217,'Biddyaganj','2204','1','2021-02-02 17:14:09',1,'2021-02-02 17:14:09',1),(11,8,10,217,'Pearpur','2205','1','2021-02-02 17:14:37',1,'2021-02-02 17:14:37',1),(12,8,13,233,'Atpara','2470','1','2021-02-02 17:15:54',1,'2021-02-02 17:15:54',1),(13,8,13,234,'Barhatta','2440','1','2021-02-02 17:16:26',1,'2021-02-02 17:16:26',1),(14,8,13,241,'Khailajuri','2460','1','2021-02-02 17:17:31',1,'2021-02-02 17:17:31',1),(15,8,13,241,'Khaliajuri','2462','1','2021-02-02 17:18:08',1,'2021-02-02 17:18:08',1),(16,5,18,329,'Adamdighi','5890','1','2021-02-02 17:19:20',1,'2021-02-02 17:19:20',1),(17,5,18,329,'Adamdighi','5892','1','2021-02-02 17:19:43',1,'2021-02-02 17:19:43',1),(18,5,18,329,'Santahar','5891','1','2021-02-02 17:20:11',1,'2021-02-02 17:20:11',1),(19,5,18,330,'Bogura Cantt','5801','1','2021-02-02 17:20:45',1,'2021-02-02 17:20:45',1),(20,5,18,330,'Bagura Sadar','5800','1','2021-02-02 17:21:04',1,'2021-02-02 17:21:04',1),(21,5,18,332,'Dhunat','5850','1','2021-02-02 17:21:27',1,'2021-02-02 17:21:27',1),(22,5,18,332,'Dhunat','5851','1','2021-02-02 17:21:43',1,'2021-02-02 17:21:43',1),(23,5,18,333,'Dupchanchia','5880','1','2021-02-02 17:22:15',1,'2021-02-02 17:22:15',1),(24,2,42,61,'Rampurbazar','3654','1','2021-02-02 17:24:37',1,'2021-02-02 17:24:37',1),(25,2,42,61,'Rupsha','3652','1','2021-02-02 17:25:17',1,'2021-02-02 17:25:17',1),(26,2,42,63,'Bolakhal','3611','1','2021-02-02 17:26:18',1,'2021-02-02 17:26:18',1),(27,2,42,63,'Haziganj','3610','1','2021-02-02 17:26:48',1,'2021-02-02 17:26:48',1),(28,2,42,62,'Hayemchar','3660','1','2021-02-02 17:27:56',1,'2021-02-02 17:27:56',1),(29,2,42,64,'kachua','3630','1','2021-02-02 17:28:47',1,'2021-02-02 17:28:47',1),(30,4,63,319,'Kamalprotap','7500','1','2021-02-02 17:36:46',1,'2021-02-02 17:36:46',1),(31,4,58,292,'Biddydharpur','7340','1','2021-02-02 17:39:59',1,'2021-02-02 17:39:59',1),(32,3,9,202,'Haridia','1333','1','2021-02-04 20:53:50',1,'2021-02-04 20:53:50',1),(33,3,9,202,'Gouragonj','1334','1','2021-02-04 21:14:15',1,'2021-02-04 21:14:15',1),(34,3,9,202,'Madini Mandal','1335','1','2021-02-04 21:14:54',1,'2021-02-04 21:14:54',1),(35,3,9,204,'Munshigonj Sadar','1500','1','2021-02-04 21:22:41',1,'2021-02-04 21:22:41',1),(36,3,9,204,'Munshigonj Sadar','1501','1','2021-02-04 21:28:58',1,'2021-02-04 21:28:58',1),(37,4,55,270,'Bagerhet Sadar','9300','1','2021-02-09 15:13:41',1,'2021-02-09 15:13:41',1),(38,4,55,270,'P.C College','9301','1','2021-02-09 15:14:06',1,'2021-02-09 15:14:06',1),(39,4,55,270,'Rangdia','9302','1','2021-02-09 15:14:25',1,'2021-02-09 15:14:25',1),(40,4,55,271,'Barabaria','9361','1','2021-02-09 15:15:29',1,'2021-02-09 15:15:29',1),(41,4,55,271,'Chitalmari','9360','1','2021-02-09 15:15:58',1,'2021-02-09 15:15:58',1),(42,4,55,272,'Bhanganpar Bazar','9372','1','2021-02-09 15:16:30',1,'2021-02-09 15:16:30',1),(43,4,55,272,'Fakirhat','9370','1','2021-02-09 15:16:51',1,'2021-02-09 15:16:51',1),(44,4,55,272,'Mansa','9371','1','2021-02-09 15:17:14',1,'2021-02-09 15:17:14',1),(45,4,55,273,'Kachua','9310','1','2021-02-09 15:17:38',1,'2021-02-09 15:17:38',1),(46,4,55,273,'Sonarkola','9311','1','2021-02-09 15:18:02',1,'2021-02-09 15:18:02',1),(47,4,55,274,'Charkulia','9383','1','2021-02-09 15:18:44',1,'2021-02-09 15:18:44',1),(48,4,55,274,'Dariala','9382','1','2021-02-09 15:28:17',1,'2021-02-09 15:28:17',1),(49,4,55,274,'Kahakpur','9381','1','2021-02-09 15:28:56',1,'2021-02-09 15:28:56',1),(50,4,55,274,'Mollahat','9380','1','2021-02-09 15:29:35',1,'2021-02-09 15:29:35',1),(51,4,55,274,'Nagarkandi','9384','1','2021-02-09 15:30:19',1,'2021-02-09 15:30:19',1),(52,4,55,274,'Pak Gangni','9385','1','2021-02-09 15:30:50',1,'2021-02-09 15:30:50',1),(53,4,55,274,'Morelganj','9320','1','2021-02-09 15:31:18',1,'2021-02-09 15:31:18',1),(54,4,55,276,'Sannasi Bazar','9321','1','2021-02-09 15:31:56',1,'2021-02-09 15:31:56',1),(55,4,55,276,'Teligatee','9322','1','2021-02-09 15:32:27',1,'2021-02-09 15:32:27',1),(56,4,55,277,'Fiykaghat','9341','1','2021-02-09 15:33:07',1,'2021-02-09 15:33:07',1),(57,4,55,277,'Gourambha','9343','1','2021-02-09 15:33:38',1,'2021-02-09 15:33:38',1),(58,4,55,277,'Rampal','9340','1','2021-02-09 15:34:04',1,'2021-02-09 15:34:04',1),(59,4,55,277,'Sonatunia','9342','1','2021-02-09 15:34:49',1,'2021-02-09 15:34:49',1),(60,4,55,277,'Rayenda','9330','1','2021-02-09 15:36:00',1,'2021-02-09 15:36:00',1),(61,4,56,282,'Alandanga','7210','1','2021-02-09 15:36:30',1,'2021-02-09 15:36:30',1),(62,4,56,282,'Hardi','7211','1','2021-02-09 15:37:14',1,'2021-02-09 15:37:14',1),(63,4,56,280,'Chuadanga Sadar','7200','1','2021-02-09 15:37:45',1,'2021-02-09 15:37:45',1),(64,4,56,280,'Munshiganj','7201','1','2021-02-09 15:38:35',1,'2021-02-09 15:38:35',1),(65,4,56,279,'Andulbaria','7222','1','2021-02-09 15:39:05',1,'2021-02-09 15:39:05',1),(66,4,56,279,'Darshana','7221','1','2021-02-09 15:39:44',1,'2021-02-09 15:39:44',1),(67,4,56,279,'Doulatganj','7230','1','2021-02-09 15:41:00',1,'2021-02-09 15:41:00',1),(68,4,57,285,'Bagherpara','7471','1','2021-02-09 15:41:39',1,'2021-02-09 15:41:39',1),(69,4,57,285,'Chougachha','7410','1','2021-02-09 15:42:46',1,'2021-02-09 15:42:46',1),(70,4,57,286,'Basundia','7406','1','2021-02-09 15:43:15',1,'2021-02-09 15:43:15',1),(71,4,57,286,'Chanchra','7402','1','2021-02-09 15:43:39',1,'2021-02-09 15:43:39',1),(72,4,57,286,'Churankathi','7407','1','2021-02-09 15:44:13',1,'2021-02-09 15:44:13',1),(73,4,57,286,'JashoreAirbach','7404','1','2021-02-09 15:45:28',1,'2021-02-09 15:45:28',1),(74,4,57,286,'Jashore Cantt','7403','1','2021-02-09 15:46:04',1,'2021-02-09 15:46:04',1),(75,4,57,286,'Jashore Sadar','7400','1','2021-02-09 15:46:26',1,'2021-02-09 15:46:26',1),(76,4,57,286,'Rupdia','7405','1','2021-02-09 15:46:54',1,'2021-02-09 15:46:54',1),(77,4,57,289,'Jhikargacha','7420','1','2021-02-09 15:47:36',1,'2021-02-09 15:47:36',1),(78,4,57,284,'Keshabpur','7450','1','2021-02-09 15:49:08',1,'2021-02-09 15:49:08',1),(79,4,57,284,'Bhugolhat','7462','1','2021-02-09 15:58:07',1,'2021-02-09 15:58:07',1),(80,4,57,288,'Monirampur','7440','1','2021-02-09 15:58:48',1,'2021-02-09 15:58:48',1),(81,4,57,290,'Bag Achra','7433','1','2021-02-09 15:59:58',1,'2021-02-09 15:59:58',1),(82,4,57,290,'Benapole','7431','1','2021-02-09 16:00:30',1,'2021-02-09 16:00:30',1),(83,4,57,290,'Jadebpur','7432','1','2021-02-09 16:00:51',1,'2021-02-09 16:00:51',1),(84,4,57,290,'Sarsa','7430','1','2021-02-09 16:01:35',1,'2021-02-09 16:01:35',1),(85,4,58,296,'Harinakundu','7310','1','2021-02-09 16:02:05',1,'2021-02-09 16:02:05',1),(86,4,58,291,'Jhenaidah Cadet College','7301','1','2021-02-09 16:02:41',1,'2021-02-09 16:02:41',1),(87,4,58,291,'Jhenaidha Sadar Thana','7300','1','2021-02-09 16:03:11',1,'2021-02-09 16:03:11',1),(88,4,58,294,'Kotchandpur','7330','1','2021-02-09 16:04:01',1,'2021-02-09 16:04:01',1),(89,4,58,295,'Kumiradaha','7321','1','2021-02-09 16:10:15',1,'2021-02-09 16:10:15',1),(90,4,58,295,'Shailakupa','7320','1','2021-02-09 16:10:39',1,'2021-02-09 16:10:39',1),(91,4,59,298,'Batiaghat','9260','1','2021-02-09 16:12:27',1,'2021-02-09 16:12:27',1),(92,4,59,298,'Surkalee','9261','1','2021-02-09 16:12:52',1,'2021-02-09 16:12:52',1),(93,4,59,301,'Chandni Mahal','9221','1','2021-02-09 16:13:42',1,'2021-02-09 16:13:42',1),(94,4,59,301,'Digalia','9220','1','2021-02-09 16:14:12',1,'2021-02-09 16:14:12',1),(95,4,59,301,'Ganirhat','9224','1','2021-02-09 16:14:43',1,'2021-02-09 16:14:43',1),(96,4,59,301,'Ghoshghati','9223','1','2021-02-09 16:15:08',1,'2021-02-09 16:15:08',1),(97,4,59,301,'Senhati','9222','1','2021-02-09 16:15:31',1,'2021-02-09 16:15:31',1),(98,4,59,302,'Amadee','9291','1','2021-02-09 16:16:57',1,'2021-02-09 16:16:57',1),(99,4,59,302,'Koyra','9290','1','2021-02-09 16:17:30',1,'2021-02-09 16:17:30',1),(100,4,59,303,'Chandkhali','9284','1','2021-02-09 16:18:01',1,'2021-02-09 16:18:01',1),(101,4,59,303,'Garaikhali','9285','1','2021-02-09 16:43:03',1,'2021-02-09 16:43:03',1),(102,4,59,303,'godaipur','9281','1','2021-02-09 16:43:42',1,'2021-02-09 16:43:42',1),(103,4,59,303,'kapilmoni','9282','1','2021-02-09 16:44:09',1,'2021-02-09 16:44:09',1),(104,4,59,303,'katipara','9283','1','2021-02-09 16:44:36',1,'2021-02-09 16:44:36',1),(105,4,59,303,'phultala','9210','1','2021-02-09 16:44:59',1,'2021-02-09 16:44:59',1),(106,4,59,297,'Pak Barasat','9231','1','2021-02-09 16:46:37',1,'2021-02-09 16:46:37',1),(107,4,59,297,'Terakhada','9230','1','2021-02-09 16:47:04',1,'2021-02-09 16:47:04',1),(108,4,60,310,'Allardarga','7042','1','2021-02-09 16:47:54',1,'2021-02-09 16:47:54',1),(109,4,60,310,'Bheramara','7040','1','2021-02-09 16:48:26',1,'2021-02-09 16:48:26',1),(110,4,60,310,'Ganges Bheramara','7041','1','2021-02-09 16:49:00',1,'2021-02-09 16:49:00',1),(111,4,60,307,'Kumarkhali','7010','1','2021-02-09 16:50:00',1,'2021-02-09 16:50:00',1),(112,4,60,307,'Panti','7011','1','2021-02-09 16:50:50',1,'2021-02-09 16:50:50',1),(113,4,60,306,'Islamic University','7003','1','2021-02-09 16:51:32',1,'2021-02-09 16:51:32',1),(114,4,60,306,'Jagati','7002','1','2021-02-09 16:51:55',1,'2021-02-09 16:51:55',1),(115,4,60,306,'Kushtia Mohini','7001','1','2021-02-09 16:52:32',1,'2021-02-09 16:52:32',1),(116,4,60,306,'Kushtia Sadar','7000','1','2021-02-09 16:52:55',1,'2021-02-09 16:52:55',1),(117,4,60,309,'Mirpur','7030','1','2021-02-09 16:53:24',1,'2021-02-09 16:53:24',1),(118,4,60,309,'Amla Sadarpur','7032','1','2021-02-09 16:54:05',1,'2021-02-09 16:54:05',1),(119,4,60,309,'Poradaha','7031','1','2021-02-09 16:54:38',1,'2021-02-09 16:54:38',1),(120,4,61,312,'Magura Sadar','7600','1','2021-02-09 16:58:11',1,'2021-02-09 16:58:11',1),(121,4,61,313,'Binodpur','7631','1','2021-02-09 16:58:52',1,'2021-02-09 16:58:52',1),(122,4,61,313,'mohammadpur','7630','1','2021-02-09 16:59:19',1,'2021-02-09 16:59:19',1),(123,4,61,313,'Nahata','7632','1','2021-02-09 17:00:35',1,'2021-02-09 17:00:35',1),(124,4,61,315,'Langalbadh','7611','1','2021-02-09 17:01:05',1,'2021-02-09 17:01:05',1),(125,4,61,315,'gangni','7110','1','2021-02-09 17:10:50',1,'2021-02-09 17:10:50',1),(126,4,62,318,'Amjhupi','7152','1','2021-02-09 17:12:07',1,'2021-02-09 17:12:07',1),(127,4,62,318,'Meherpur Sadar','7100','1','2021-02-09 17:13:06',1,'2021-02-09 17:13:06',1),(128,4,62,318,'Mujib Nagar Complex','7102','1','2021-02-09 17:13:57',1,'2021-02-09 17:13:57',1);
/*!40000 ALTER TABLE `post_code` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `punishments`
--

DROP TABLE IF EXISTS `punishments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `punishments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) unsigned NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1' COMMENT ' ''0'' => ''inactive'', ''1'' => ''active''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `punishments`
--

LOCK TABLES `punishments` WRITE;
/*!40000 ALTER TABLE `punishments` DISABLE KEYS */;
INSERT INTO `punishments` VALUES (1,'Absent in Class (Per Day)',1,'1','2024-04-01 12:43:30',1,'2024-04-01 12:43:32',1),(2,'Imprisonment (Per Day)',2,'1','2024-04-01 12:46:49',1,'2024-04-01 12:46:50',1),(3,'Character Warning (Per Incident)',3,'1','2024-04-01 12:48:57',1,'2024-04-01 12:48:58',1),(4,'Extra Drill (Per Day)',4,'1','2024-04-01 12:49:32',1,'2024-08-11 16:54:48',1);
/*!40000 ALTER TABLE `punishments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rank`
--

DROP TABLE IF EXISTS `rank`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rank` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `information` text DEFAULT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rank`
--

LOCK TABLES `rank` WRITE;
/*!40000 ALTER TABLE `rank` DISABLE KEYS */;
INSERT INTO `rank` VALUES (1,'General','Gen','Gen',1,'1','2018-02-28 09:36:19',1,'2019-09-18 20:30:23',1),(2,'Lieutenant General','Lt Gen','Lt Gen',2,'1','2018-02-28 09:45:03',1,'2019-09-18 20:30:23',1),(3,'Major General','Maj Gen','Maj Gen',3,'1','2018-02-28 09:45:30',1,'2019-09-18 20:30:23',18),(5,'Brigadier General','Brig Gen',NULL,4,'1','2018-04-02 09:57:34',18,'2019-09-18 20:30:23',18),(6,'Colonel','Col',NULL,5,'1','2018-04-02 09:58:12',18,'2019-09-18 20:30:23',18),(7,'Lieutenant Colonel','Lt Col',NULL,6,'1','2018-04-02 09:58:39',18,'2019-09-18 20:30:23',18),(8,'Major','Maj',NULL,7,'1','2018-04-02 09:59:01',18,'2019-09-18 20:30:23',18),(9,'Captain','Capt',NULL,8,'1','2018-04-02 09:59:22',18,'2019-09-18 20:30:23',18),(10,'Lieutenant','Lt',NULL,9,'1','2018-04-02 10:00:07',18,'2019-09-18 20:30:23',18),(11,'Second Lieutenant','2Lt',NULL,10,'1','2018-04-02 10:00:27',18,'2019-09-18 20:30:23',18),(12,'Master Warrant Officer','MWO',NULL,11,'1','2018-04-02 10:00:47',18,'2019-09-18 20:30:23',18),(13,'Warrant Officer','WO',NULL,13,'1','2018-04-02 10:01:21',18,'2019-09-18 20:30:23',18),(14,'Sergeant','Sgt',NULL,14,'1','2018-04-02 10:01:40',18,'2019-09-18 20:30:23',18),(15,'Senior Warrant Officer','SWO',NULL,12,'1','2018-04-02 10:02:04',18,'2019-09-18 20:30:23',18),(16,'Corporal','Cpl',NULL,15,'1','2018-04-02 10:27:12',18,'2019-09-18 20:30:23',18),(17,'Lance Corporal','Lcpl',NULL,16,'1','2018-04-02 10:27:35',18,'2019-09-20 19:32:55',1),(18,'Sainik','Snk',NULL,17,'1','2018-04-02 10:28:09',18,'2019-09-18 20:30:23',18);
/*!40000 ALTER TABLE `rank` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rct_modify_position`
--

DROP TABLE IF EXISTS `rct_modify_position`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rct_modify_position` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `rect_id` int(11) NOT NULL,
  `system_position` int(50) DEFAULT NULL,
  `actual_position` int(50) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rct_modify_position`
--

LOCK TABLES `rct_modify_position` WRITE;
/*!40000 ALTER TABLE `rct_modify_position` DISABLE KEYS */;
/*!40000 ALTER TABLE `rct_modify_position` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rct_modify_position_lock`
--

DROP TABLE IF EXISTS `rct_modify_position_lock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rct_modify_position_lock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `status` enum('1','2') DEFAULT '1' COMMENT '1 =>''Lock'' , 2=>''Unlock Request''',
  `unlock_message` text DEFAULT NULL,
  `locked_at` datetime NOT NULL,
  `locked_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rct_modify_position_lock`
--

LOCK TABLES `rct_modify_position_lock` WRITE;
/*!40000 ALTER TABLE `rct_modify_position_lock` DISABLE KEYS */;
/*!40000 ALTER TABLE `rct_modify_position_lock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rct_state`
--

DROP TABLE IF EXISTS `rct_state`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rct_state` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `term_id` int(11) DEFAULT NULL,
  `center_id` int(11) NOT NULL,
  `squad_id` int(11) DEFAULT NULL,
  `state_date` date NOT NULL,
  `status` enum('0','1','2') NOT NULL DEFAULT '0' COMMENT '0 = save as draft, 1 = lock, 2 = sent unlock request',
  `unlock_message` text DEFAULT NULL,
  `info` text NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `unlock_request_by` int(11) DEFAULT NULL,
  `unlock_request_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `center_id` (`center_id`),
  KEY `term_id` (`term_id`),
  KEY `platoon_id` (`squad_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rct_state`
--

LOCK TABLES `rct_state` WRITE;
/*!40000 ALTER TABLE `rct_state` DISABLE KEYS */;
/*!40000 ALTER TABLE `rct_state` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_academic_level`
--

DROP TABLE IF EXISTS `rec_academic_level`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_academic_level` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '// 1 => ''Active'', ''2'' => ''Inactive''',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_academic_level`
--

LOCK TABLES `rec_academic_level` WRITE;
/*!40000 ALTER TABLE `rec_academic_level` DISABLE KEYS */;
INSERT INTO `rec_academic_level` VALUES (1,'SSC',1,'1'),(2,'HSC',2,'1');
/*!40000 ALTER TABLE `rec_academic_level` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_address`
--

DROP TABLE IF EXISTS `rec_address`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_address` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `permanent_country_id` int(11) DEFAULT NULL,
  `permanent_division_id` int(11) NOT NULL,
  `permanent_district_id` int(11) NOT NULL,
  `permanent_thana_id` int(11) NOT NULL,
  `permanent_post_office` text NOT NULL,
  `permanent_post_code` int(11) DEFAULT NULL,
  `permanent_vil_road_house` text DEFAULT NULL,
  `same_as_permanent` enum('0','1') DEFAULT NULL COMMENT '''0'' => ''Not as Permanent Address'', ''1'' => ''Yes as Permanent Address''',
  `present_country_id` int(11) DEFAULT NULL,
  `present_division_id` int(11) DEFAULT NULL,
  `present_district_id` int(11) DEFAULT NULL,
  `present_thana_id` int(11) DEFAULT NULL,
  `present_post_office` text DEFAULT NULL,
  `present_post_code` int(11) DEFAULT NULL,
  `present_vil_road_house` text DEFAULT NULL,
  `border_from_permanent_address` decimal(10,2) DEFAULT NULL,
  `border_from_present_address` decimal(10,2) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_address`
--

LOCK TABLES `rec_address` WRITE;
/*!40000 ALTER TABLE `rec_address` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_address` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_civil_case_category`
--

DROP TABLE IF EXISTS `rec_civil_case_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_civil_case_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_civil_case_category`
--

LOCK TABLES `rec_civil_case_category` WRITE;
/*!40000 ALTER TABLE `rec_civil_case_category` DISABLE KEYS */;
INSERT INTO `rec_civil_case_category` VALUES (1,'Female Harassment',1,'1','2019-07-21 17:18:04',1,'2019-07-21 17:18:32',1),(2,'Drugs and Smuggling',2,'1','2019-07-21 17:18:59',1,'2019-07-21 17:18:59',1),(3,'Acid',3,'1','2019-07-21 17:19:10',1,'2019-07-21 17:19:10',1),(4,'Criminal',4,'1','2019-07-21 17:19:19',1,'2019-07-21 17:19:20',1),(5,'Nil',5,'1','2019-08-20 12:45:08',1,'2019-08-20 12:45:08',1);
/*!40000 ALTER TABLE `rec_civil_case_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_division`
--

DROP TABLE IF EXISTS `rec_division`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_division` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '// 1 => ''Active'', ''2'' => ''Inactive''',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_division`
--

LOCK TABLES `rec_division` WRITE;
/*!40000 ALTER TABLE `rec_division` DISABLE KEYS */;
INSERT INTO `rec_division` VALUES (1,'Humanities',3,'1'),(2,'Business  Studies',2,'1'),(3,'Science',1,'1'),(4,'Technical',4,'1'),(5,'Other',5,'1');
/*!40000 ALTER TABLE `rec_division` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_edu_level`
--

DROP TABLE IF EXISTS `rec_edu_level`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_edu_level` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `academic_level_id` int(11) NOT NULL,
  `grade_id` int(11) NOT NULL,
  `division` int(11) DEFAULT NULL COMMENT '1->Arts,2->Commerce,3->Science,4->Technical,5->Other',
  `institute_name` text DEFAULT NULL,
  `year_achivement` year(4) DEFAULT NULL,
  `registration_no` varchar(255) DEFAULT NULL,
  `board_id` int(11) NOT NULL,
  `result` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_edu_level`
--

LOCK TABLES `rec_edu_level` WRITE;
/*!40000 ALTER TABLE `rec_edu_level` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_edu_level` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_fm_close_relatives`
--

DROP TABLE IF EXISTS `rec_fm_close_relatives`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_fm_close_relatives` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `relation_close_relative_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `age` text DEFAULT NULL,
  `permanent_country_id` int(11) DEFAULT NULL,
  `permanent_division_id` int(11) DEFAULT NULL,
  `permanent_district_id` int(11) DEFAULT NULL,
  `permanent_thana_id` int(11) DEFAULT NULL,
  `permanent_post_office` text DEFAULT NULL,
  `permanent_post_code` int(11) DEFAULT NULL,
  `permanent_vil_road_house` text DEFAULT NULL,
  `same_as_permanent` enum('0','1') DEFAULT NULL COMMENT '''0'' => ''Not as Permanent Address'', ''1'' => ''Yes as Permanent Address''',
  `present_country_id` int(11) DEFAULT NULL,
  `present_division_id` int(11) DEFAULT NULL,
  `present_district_id` int(11) DEFAULT NULL,
  `present_thana_id` int(11) DEFAULT NULL,
  `present_post_office` text DEFAULT NULL,
  `present_post_code` int(11) DEFAULT NULL,
  `present_vil_road_house` text DEFAULT NULL,
  `profession_id` int(11) DEFAULT NULL,
  `mobile` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_fm_close_relatives`
--

LOCK TABLES `rec_fm_close_relatives` WRITE;
/*!40000 ALTER TABLE `rec_fm_close_relatives` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_fm_close_relatives` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_fm_earning_info`
--

DROP TABLE IF EXISTS `rec_fm_earning_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_fm_earning_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `name` text NOT NULL COMMENT '1 => ''Single'', 2 => ''Joint''',
  `relation_family_id` int(11) NOT NULL COMMENT '1 => ''Social'' , 2 => ''Cultural'', 3 => ''Service Oriented Activities''',
  `copy_from` enum('0','1') DEFAULT NULL COMMENT '0= no,1=yes',
  `copy_from_ralation_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `division_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `thana_id` int(11) DEFAULT NULL,
  `post_office` text DEFAULT NULL,
  `post_code` int(11) DEFAULT NULL,
  `vil_road_house` text DEFAULT NULL,
  `mobile` text DEFAULT NULL,
  `profession_id` int(11) DEFAULT NULL,
  `nature_of_business` text DEFAULT NULL,
  `monthly_income` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_fm_earning_info`
--

LOCK TABLES `rec_fm_earning_info` WRITE;
/*!40000 ALTER TABLE `rec_fm_earning_info` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_fm_earning_info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_fm_general_info`
--

DROP TABLE IF EXISTS `rec_fm_general_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_fm_general_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `residence` enum('0','1','2') DEFAULT NULL COMMENT '0 => ''Default'' ,1 => ''Single'', 2 => ''Joint''',
  `participation` text DEFAULT NULL,
  `other` text DEFAULT NULL,
  `civil_case_cat_id` int(11) DEFAULT NULL,
  `section` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `marital_status` enum('0','1','2','3','4') DEFAULT NULL COMMENT '0 => ''Default'',1 => ''Married'' , 2 => ''Unmarried'', 3 => ''Divorced'', 4 => ''Widowed''',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_fm_general_info`
--

LOCK TABLES `rec_fm_general_info` WRITE;
/*!40000 ALTER TABLE `rec_fm_general_info` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_fm_general_info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_fm_member`
--

DROP TABLE IF EXISTS `rec_fm_member`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_fm_member` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `relation_family_id` int(11) NOT NULL,
  `permanent_country_id` int(11) DEFAULT NULL,
  `permanent_division_id` int(11) DEFAULT NULL,
  `permanent_district_id` int(11) DEFAULT NULL,
  `permanent_thana_id` int(11) DEFAULT NULL,
  `permanent_post_office` text DEFAULT NULL,
  `permanent_post_code` int(11) DEFAULT NULL,
  `permanent_vil_road_house` text DEFAULT NULL,
  `same_as_permanent` enum('0','1') DEFAULT NULL COMMENT '''0'' => ''Not as Permanent Address'', ''1'' => ''Yes as Permanent Address''',
  `copy_from` enum('0','1') DEFAULT NULL COMMENT '''0'' => ''No '', ''1'' => ''Yes''',
  `present_country_id` int(11) DEFAULT NULL,
  `copy_from_ralation_id` int(11) DEFAULT NULL,
  `present_division_id` int(11) DEFAULT NULL,
  `present_district_id` int(11) DEFAULT NULL,
  `present_thana_id` int(11) DEFAULT NULL,
  `present_post_office` text DEFAULT NULL,
  `present_post_code` int(11) DEFAULT NULL,
  `present_vil_road_house` text DEFAULT NULL,
  `name` text NOT NULL COMMENT '1 => ''Single'', 2 => ''Joint''',
  `age` int(11) DEFAULT NULL,
  `profession_id` int(11) DEFAULT NULL,
  `mobile` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_fm_member`
--

LOCK TABLES `rec_fm_member` WRITE;
/*!40000 ALTER TABLE `rec_fm_member` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_fm_member` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_fm_overseas_relatives`
--

DROP TABLE IF EXISTS `rec_fm_overseas_relatives`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_fm_overseas_relatives` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `relation` text DEFAULT NULL COMMENT '1 => ''Social'' , 2 => ''Cultural'', 3 => ''Service Oriented Activities''',
  `name` text DEFAULT NULL COMMENT '1 => ''Single'', 2 => ''Joint''',
  `age` int(11) DEFAULT NULL,
  `residence_address` text DEFAULT NULL,
  `profession_id` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_fm_overseas_relatives`
--

LOCK TABLES `rec_fm_overseas_relatives` WRITE;
/*!40000 ALTER TABLE `rec_fm_overseas_relatives` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_fm_overseas_relatives` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_fm_serving_relatives`
--

DROP TABLE IF EXISTS `rec_fm_serving_relatives`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_fm_serving_relatives` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `relation` text NOT NULL COMMENT '1 => ''Social'' , 2 => ''Cultural'', 3 => ''Service Oriented Activities''',
  `name` text NOT NULL COMMENT '1 => ''Single'', 2 => ''Joint''',
  `designation` text DEFAULT NULL,
  `appointment` text DEFAULT NULL,
  `organization` text DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `division_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `thana_id` int(11) DEFAULT NULL,
  `post_office` text DEFAULT NULL,
  `post_code` int(11) DEFAULT NULL,
  `vil_road_house` text DEFAULT NULL,
  `mobile` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `job_status` enum('1','2','3') DEFAULT NULL COMMENT '''1'' =>''Running Service'', ''2'' => ''Retired'', ''3'' => ''Disbiursement''',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_fm_serving_relatives`
--

LOCK TABLES `rec_fm_serving_relatives` WRITE;
/*!40000 ALTER TABLE `rec_fm_serving_relatives` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_fm_serving_relatives` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_govt_job_experience`
--

DROP TABLE IF EXISTS `rec_govt_job_experience`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_govt_job_experience` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `institute_name` varchar(50) DEFAULT NULL,
  `appointment` varchar(100) DEFAULT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `applicable_status` enum('1','2') DEFAULT '1' COMMENT '1->applicable,2->not applicable',
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_govt_job_experience`
--

LOCK TABLES `rec_govt_job_experience` WRITE;
/*!40000 ALTER TABLE `rec_govt_job_experience` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_govt_job_experience` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_grade`
--

DROP TABLE IF EXISTS `rec_grade`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_grade` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_grade`
--

LOCK TABLES `rec_grade` WRITE;
/*!40000 ALTER TABLE `rec_grade` DISABLE KEYS */;
INSERT INTO `rec_grade` VALUES (1,'A+'),(2,'A'),(3,'A-'),(4,'B+'),(5,'B'),(6,'B-'),(7,'C+'),(8,'C'),(9,'C-'),(10,'D'),(11,'F');
/*!40000 ALTER TABLE `rec_grade` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_health_profiles`
--

DROP TABLE IF EXISTS `rec_health_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_health_profiles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) unsigned NOT NULL,
  `health_history` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `health_issue_during_training` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `recruit_id` (`recruit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_health_profiles`
--

LOCK TABLES `rec_health_profiles` WRITE;
/*!40000 ALTER TABLE `rec_health_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_health_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_profession`
--

DROP TABLE IF EXISTS `rec_profession`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_profession` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_profession`
--

LOCK TABLES `rec_profession` WRITE;
/*!40000 ALTER TABLE `rec_profession` DISABLE KEYS */;
INSERT INTO `rec_profession` VALUES (1,'Business',8,'1','2019-07-21 16:35:59',1,'2019-10-27 16:37:10',1),(2,'Driver',11,'1','2019-07-21 16:43:40',1,'2019-10-27 17:34:36',1),(3,'Service',12,'1','2019-07-21 16:43:50',1,'2019-10-27 17:34:36',1),(4,'Farmer',9,'1','2019-07-21 16:44:00',1,'2019-10-27 16:37:30',1),(5,'Government service',1,'1','2019-07-21 16:44:10',1,'2019-10-27 16:33:31',1),(6,'Player',13,'1','2019-07-21 16:44:20',1,'2019-10-27 17:34:36',1),(7,'BD Army',2,'1','2019-07-21 16:44:28',1,'2019-10-27 16:33:52',1),(8,'Retired Army',14,'1','2019-07-21 16:44:37',1,'2019-10-27 17:34:36',1),(9,'Garments Job',15,'1','2019-07-21 16:44:49',1,'2019-10-27 17:34:36',1),(10,'Laborer',16,'1','2019-07-21 16:47:14',1,'2019-10-27 17:34:36',1),(11,'Housewife',17,'1','2019-08-18 13:20:52',1,'2019-10-27 17:34:36',1),(12,'Teacher',4,'1','2019-08-18 13:21:04',1,'2019-10-27 16:34:57',1),(13,'Foreign',18,'1','2019-08-18 13:22:44',1,'2019-10-27 17:34:36',1),(14,'Student',19,'1','2019-08-20 12:44:02',1,'2019-10-27 17:34:36',1),(15,'Doctor',5,'1','2019-08-21 10:07:28',1,'2019-10-27 16:35:09',1),(16,'Engineer',20,'1','2019-08-21 10:10:33',1,'2019-10-27 17:34:36',1),(17,'Tailor',21,'1','2019-08-21 17:34:15',1,'2019-10-27 17:34:36',1),(18,'Electrician',22,'1','2019-08-21 17:48:24',1,'2019-10-27 17:34:36',1),(19,'NGO',3,'1','2019-10-27 16:34:41',1,'2019-10-27 16:34:41',1),(20,'mechanic',6,'1','2019-10-27 16:35:53',1,'2019-10-27 16:35:53',1),(21,'Workers',7,'1','2019-10-27 16:36:52',1,'2019-10-27 16:37:10',1),(22,'Dead (no occupation)',10,'1','2019-10-27 17:34:36',1,'2019-10-27 17:34:36',1),(23,'Retired Banker',23,'1','2020-01-28 12:57:49',1,'2020-01-28 12:57:49',1),(24,'BD NAVY',24,'1','2021-02-05 01:47:20',1,'2021-02-05 01:47:20',1),(25,'BD Air force',25,'1','2021-02-05 01:47:54',1,'2021-02-05 01:48:47',1),(26,'Freedom Fighters',26,'1','2022-04-24 18:42:57',1,'2022-04-24 18:42:57',1),(27,'Child',27,'1','2022-04-24 18:44:59',1,'2022-04-24 18:44:59',1);
/*!40000 ALTER TABLE `rec_profession` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_relations_close_relative`
--

DROP TABLE IF EXISTS `rec_relations_close_relative`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_relations_close_relative` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '// 1 => ''Active'', ''2'' => ''Inactive''',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_relations_close_relative`
--

LOCK TABLES `rec_relations_close_relative` WRITE;
/*!40000 ALTER TABLE `rec_relations_close_relative` DISABLE KEYS */;
INSERT INTO `rec_relations_close_relative` VALUES (1,'Uncle',1,'1'),(2,'Aunt',2,'1'),(3,'Grand Father',3,'1'),(4,'Grand Mother',4,'1');
/*!40000 ALTER TABLE `rec_relations_close_relative` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_relations_family`
--

DROP TABLE IF EXISTS `rec_relations_family`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_relations_family` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '// 1 => ''Active'', ''2'' => ''Inactive''',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_relations_family`
--

LOCK TABLES `rec_relations_family` WRITE;
/*!40000 ALTER TABLE `rec_relations_family` DISABLE KEYS */;
INSERT INTO `rec_relations_family` VALUES (1,'Father',1,'1'),(2,'Mother',2,'1'),(3,'Brother',3,'1'),(4,'Sister',4,'1'),(5,'Step Father',5,'1'),(6,'Step  Mother',6,'1'),(7,'Step Brother',7,'1'),(8,'Step  Sister',8,'1');
/*!40000 ALTER TABLE `rec_relations_family` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_skill`
--

DROP TABLE IF EXISTS `rec_skill`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_skill` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `type` enum('1','2') NOT NULL COMMENT '''1'' = sports, ''2'' = cultural/others',
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_skill`
--

LOCK TABLES `rec_skill` WRITE;
/*!40000 ALTER TABLE `rec_skill` DISABLE KEYS */;
INSERT INTO `rec_skill` VALUES (1,'Squash',10,'1','1','2019-07-21 15:29:04',1,'2019-10-27 16:30:56',1),(2,'Wushu',20,'1','1','2019-07-21 15:38:10',1,'2019-10-27 16:30:56',1),(4,'Karate',11,'1','1','2019-07-21 15:38:26',1,'2019-10-27 16:30:56',1),(5,'Computer',1,'2','1','2019-07-21 15:38:34',1,'2023-03-10 15:11:34',1),(6,'Fanching',12,'1','1','2019-07-21 15:38:41',1,'2019-10-27 16:30:56',1),(7,'Resling',13,'1','1','2019-07-21 15:38:50',1,'2019-10-27 16:30:56',1),(8,'Swimmer',14,'1','1','2019-07-21 15:39:00',1,'2019-10-27 16:30:56',1),(9,'Wight Lifting',15,'1','1','2019-07-21 15:39:11',1,'2019-10-27 16:30:56',1),(10,'Cayclaing',16,'1','1','2019-07-21 15:39:21',1,'2019-10-27 16:30:56',1),(11,'Dance',17,'2','1','0000-00-00 00:00:00',0,'2019-10-27 16:30:56',1),(12,'Song',18,'2','1','0000-00-00 00:00:00',0,'2019-10-27 16:30:56',1),(13,'Badmenton',19,'1','1','0000-00-00 00:00:00',0,'2019-10-27 16:30:56',0),(14,'Driving',2,'1','1','2019-10-27 16:25:39',1,'2023-03-10 15:11:34',1),(15,'Technical/Diploma',3,'1','1','2019-10-27 16:27:05',1,'2019-10-27 16:27:24',1),(16,'Debate',4,'2','1','2019-10-27 16:27:47',1,'2019-10-27 16:27:59',1),(17,'Singer',5,'2','1','2019-10-27 16:28:23',1,'2019-10-27 16:28:23',1),(18,'Acting',6,'2','1','2019-10-27 16:28:39',1,'2019-10-27 16:28:39',1),(19,'Football',7,'1','1','2019-10-27 16:30:00',1,'2019-10-27 16:30:00',1),(20,'Volleyball',8,'1','1','2019-10-27 16:30:32',1,'2019-10-27 16:31:34',1),(21,'Basketball',9,'1','1','2019-10-27 16:30:56',1,'2019-10-27 16:30:56',1),(22,'Athlatic',21,'1','1','2020-01-27 18:59:17',1,'2020-01-27 18:59:17',1),(23,'Boxing',22,'1','1','2020-01-27 19:23:23',3,'2020-01-27 19:23:23',3),(24,'Taekwondo',23,'1','1','2020-01-27 19:43:19',3,'2020-01-27 19:43:19',3);
/*!40000 ALTER TABLE `rec_skill` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_special_skill`
--

DROP TABLE IF EXISTS `rec_special_skill`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_special_skill` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `rec_skill_id` int(11) NOT NULL,
  `award_inst` text DEFAULT NULL,
  `achievement` text DEFAULT NULL,
  `level` enum('1','2','3') DEFAULT NULL COMMENT '''1'' => district, ''2'' => division, ''3'' => national',
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_special_skill`
--

LOCK TABLES `rec_special_skill` WRITE;
/*!40000 ALTER TABLE `rec_special_skill` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_special_skill` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_student_academic_activities`
--

DROP TABLE IF EXISTS `rec_student_academic_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_student_academic_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `institute_name` text DEFAULT NULL,
  `achievement_year` year(4) DEFAULT NULL,
  `study_from_year` year(4) DEFAULT NULL,
  `study_to_year` year(4) DEFAULT NULL,
  `class` text DEFAULT NULL,
  `achievement` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_student_academic_activities`
--

LOCK TABLES `rec_student_academic_activities` WRITE;
/*!40000 ALTER TABLE `rec_student_academic_activities` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_student_academic_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_student_political_activities`
--

DROP TABLE IF EXISTS `rec_student_political_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_student_political_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `political_party_name` text DEFAULT NULL,
  `year` year(4) DEFAULT NULL,
  `designation` text DEFAULT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_student_political_activities`
--

LOCK TABLES `rec_student_political_activities` WRITE;
/*!40000 ALTER TABLE `rec_student_political_activities` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_student_political_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rec_verificaion_info`
--

DROP TABLE IF EXISTS `rec_verificaion_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rec_verificaion_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `sending_date` date NOT NULL,
  `received_date` date DEFAULT NULL,
  `status` enum('1','2') DEFAULT NULL COMMENT '''1'' => ''Yes'', ''2'' => ''No''',
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rec_verificaion_info`
--

LOCK TABLES `rec_verificaion_info` WRITE;
/*!40000 ALTER TABLE `rec_verificaion_info` DISABLE KEYS */;
/*!40000 ALTER TABLE `rec_verificaion_info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recruit`
--

DROP TABLE IF EXISTS `recruit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recruit` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) unsigned NOT NULL,
  `appointment_id` int(11) unsigned DEFAULT NULL,
  `arms_svc_id` int(11) unsigned DEFAULT NULL,
  `bru_id` int(11) unsigned NOT NULL,
  `trade_id` int(11) unsigned DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `nick_name` varchar(255) DEFAULT NULL,
  `photo` text DEFAULT NULL,
  `recruit_no` varchar(255) DEFAULT NULL,
  `army_no` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `mobile_no` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `religion_id` int(11) NOT NULL,
  `cast` varchar(255) DEFAULT NULL,
  `blood_group_id` int(11) DEFAULT NULL,
  `birth_certificate_no` varchar(255) DEFAULT NULL,
  `nid_no` varchar(255) DEFAULT NULL,
  `height_feet` decimal(10,0) DEFAULT NULL,
  `height_inch` decimal(10,1) DEFAULT NULL,
  `indentification_mark` varchar(255) DEFAULT NULL,
  `interview_taken` enum('0','1') DEFAULT '0' COMMENT '0 => no , 1 => yes',
  `interview_remarks` text DEFAULT NULL,
  `is_player` enum('0','1') NOT NULL COMMENT '0 => no , 1 => yes',
  `status` enum('1','2') NOT NULL COMMENT '1 => active , 2 => inactive',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `arms_svc_id` (`arms_svc_id`),
  KEY `trade_id` (`trade_id`),
  KEY `appointment_id` (`appointment_id`),
  KEY `bru_id` (`bru_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recruit`
--

LOCK TABLES `recruit` WRITE;
/*!40000 ALTER TABLE `recruit` DISABLE KEYS */;
/*!40000 ALTER TABLE `recruit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recruit_to_punishment`
--

DROP TABLE IF EXISTS `recruit_to_punishment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recruit_to_punishment` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) unsigned NOT NULL,
  `date` date NOT NULL,
  `punishment_id` int(11) unsigned NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `recruit_id` (`recruit_id`),
  KEY `punishment_id` (`punishment_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  CONSTRAINT `FK_recruit_to_punishment_punishments` FOREIGN KEY (`punishment_id`) REFERENCES `punishments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_recruit_to_punishment_recruit` FOREIGN KEY (`recruit_id`) REFERENCES `recruit` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recruit_to_punishment`
--

LOCK TABLES `recruit_to_punishment` WRITE;
/*!40000 ALTER TABLE `recruit_to_punishment` DISABLE KEYS */;
/*!40000 ALTER TABLE `recruit_to_punishment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recruit_to_squad`
--

DROP TABLE IF EXISTS `recruit_to_squad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recruit_to_squad` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `squad_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `center_id` (`center_id`),
  KEY `term_id` (`term_id`),
  KEY `recruit_id` (`recruit_id`),
  KEY `platoon_id` (`squad_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recruit_to_squad`
--

LOCK TABLES `recruit_to_squad` WRITE;
/*!40000 ALTER TABLE `recruit_to_squad` DISABLE KEYS */;
/*!40000 ALTER TABLE `recruit_to_squad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recruit_to_trade`
--

DROP TABLE IF EXISTS `recruit_to_trade`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recruit_to_trade` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `trade_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `center_id` (`center_id`),
  KEY `term_id` (`trade_id`),
  KEY `recruit_id` (`recruit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recruit_to_trade`
--

LOCK TABLES `recruit_to_trade` WRITE;
/*!40000 ALTER TABLE `recruit_to_trade` DISABLE KEYS */;
/*!40000 ALTER TABLE `recruit_to_trade` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recruit_to_unit`
--

DROP TABLE IF EXISTS `recruit_to_unit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recruit_to_unit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `center_id` (`center_id`),
  KEY `term_id` (`unit_id`),
  KEY `recruit_id` (`recruit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recruit_to_unit`
--

LOCK TABLES `recruit_to_unit` WRITE;
/*!40000 ALTER TABLE `recruit_to_unit` DISABLE KEYS */;
/*!40000 ALTER TABLE `recruit_to_unit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rect_oic_to_batch`
--

DROP TABLE IF EXISTS `rect_oic_to_batch`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rect_oic_to_batch` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `rect_oic_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `ci_id` (`rect_oic_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rect_oic_to_batch`
--

LOCK TABLES `rect_oic_to_batch` WRITE;
/*!40000 ALTER TABLE `rect_oic_to_batch` DISABLE KEYS */;
INSERT INTO `rect_oic_to_batch` VALUES (1,1,4,'2024-09-15 19:31:22',1);
/*!40000 ALTER TABLE `rect_oic_to_batch` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `slider`
--

DROP TABLE IF EXISTS `slider`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `slider` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `caption` varchar(200) NOT NULL,
  `banner_image` varchar(200) NOT NULL COMMENT 'Image for desktop 1x  (588x260)',
  `order` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '1 = Active, 2 = Inactive',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `slider`
--

LOCK TABLES `slider` WRITE;
/*!40000 ALTER TABLE `slider` DISABLE KEYS */;
INSERT INTO `slider` VALUES (1,'Slider-01','66ddaaf741928_1.jpg',1,1,1,'2024-09-08 19:47:35','2024-09-08 19:47:35','1');
/*!40000 ALTER TABLE `slider` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `squad`
--

DROP TABLE IF EXISTS `squad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `squad` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `center_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `center_id` (`center_id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `squad`
--

LOCK TABLES `squad` WRITE;
/*!40000 ALTER TABLE `squad` DISABLE KEYS */;
INSERT INTO `squad` VALUES (1,1,'1 No Squad','01',1,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(2,1,'2 No Squad','02',2,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(3,1,'3 No Squad','03',3,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(4,1,'4 No Squad','04',4,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(5,1,'5 No Squad','05',5,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(6,1,'6 No Squad','06',6,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(7,1,'7 No Squad','07',7,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(8,1,'8 No Squad','08',8,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(9,1,'9 No Squad','09',9,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(10,1,'10 No Squad','10',10,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(11,1,'11 No Squad','11',11,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(12,1,'12 No Squad','12',12,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(13,1,'13 No Squad','13',13,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(14,1,'14 No Squad','14',14,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(15,1,'15 No Squad','15',15,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(16,1,'16 No Squad','16',16,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(17,1,'17 No Squad','17',17,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(18,1,'18 No Squad','18',18,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(19,1,'19 No Squad','19',19,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(20,1,'20 No Squad','20',20,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(21,1,'21 No Squad','21',21,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(22,1,'22 No Squad','22',22,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(23,1,'23 No Squad','23',23,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(24,1,'24 No Squad','24',24,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(25,1,'25 No Squad','25',25,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(26,1,'26 No Squad','26',26,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(27,1,'27 No Squad','27',27,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(28,1,'28 No Squad','28',28,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(29,1,'29 No Squad','29',29,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(30,1,'30 No Squad','30',30,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(31,1,'31 No Squad','31',31,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(32,1,'32 No Squad','32',32,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(33,1,'33 No Squad','33',33,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(34,1,'34 No Squad','34',34,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(35,1,'35 No Squad','35',35,'1','2023-12-23 11:27:01',3,'2023-12-23 11:27:01',3),(36,1,'36 No Squad','36',36,'1','2024-03-07 15:27:02',1,'2024-03-07 15:27:02',1);
/*!40000 ALTER TABLE `squad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `squad_inst_obsn_marking_lock`
--

DROP TABLE IF EXISTS `squad_inst_obsn_marking_lock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `squad_inst_obsn_marking_lock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `squad_id` int(11) NOT NULL,
  `pl_role_id` int(11) NOT NULL,
  `status` enum('1','2') DEFAULT '1' COMMENT '''1''=> "Lock", ''2''=>"Unlock Request"',
  `unlock_message` text DEFAULT NULL,
  `locked_at` datetime DEFAULT current_timestamp(),
  `locked_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `batch_id` (`batch_id`) USING BTREE,
  KEY `center_id` (`center_id`) USING BTREE,
  KEY `term_id` (`term_id`) USING BTREE,
  KEY `pl_role_id` (`pl_role_id`),
  KEY `platoon_id` (`squad_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `squad_inst_obsn_marking_lock`
--

LOCK TABLES `squad_inst_obsn_marking_lock` WRITE;
/*!40000 ALTER TABLE `squad_inst_obsn_marking_lock` DISABLE KEYS */;
/*!40000 ALTER TABLE `squad_inst_obsn_marking_lock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `squad_to_batch`
--

DROP TABLE IF EXISTS `squad_to_batch`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `squad_to_batch` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `squad_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `center_id` (`center_id`),
  KEY `platoon_id` (`squad_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `squad_to_batch`
--

LOCK TABLES `squad_to_batch` WRITE;
/*!40000 ALTER TABLE `squad_to_batch` DISABLE KEYS */;
INSERT INTO `squad_to_batch` VALUES (1,1,1,1,'2024-09-15 19:31:48',1),(2,1,1,2,'2024-09-15 19:31:48',1),(3,1,1,3,'2024-09-15 19:31:48',1),(4,1,1,4,'2024-09-15 19:31:48',1),(5,1,1,5,'2024-09-15 19:31:48',1),(6,1,1,6,'2024-09-15 19:31:48',1),(7,1,1,7,'2024-09-15 19:31:48',1),(8,1,1,8,'2024-09-15 19:31:48',1),(9,1,1,9,'2024-09-15 19:31:48',1),(10,1,1,10,'2024-09-15 19:31:48',1);
/*!40000 ALTER TABLE `squad_to_batch` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subject`
--

DROP TABLE IF EXISTS `subject`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subject` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(100) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subject`
--

LOCK TABLES `subject` WRITE;
/*!40000 ALTER TABLE `subject` DISABLE KEYS */;
INSERT INTO `subject` VALUES (1,'PT','001',1,'1','2019-06-22 22:42:18',1,'2023-12-23 12:10:03',1),(2,'Drill','002',2,'1','2019-06-22 22:43:05',1,'2019-06-23 10:21:44',1),(3,'Firing','010',3,'1','2023-12-18 06:44:35',1,'2023-12-23 12:36:05',1),(4,'Wpn Trg','004',4,'1','2019-06-22 22:46:20',1,'2023-12-23 12:36:05',1),(5,'TAC','T',5,'1','2019-06-22 22:47:30',1,'2024-03-06 15:42:32',1),(6,'BMR','007',6,'1','2019-06-22 22:48:26',1,'2023-12-23 12:36:05',1),(10,'Edu','008',7,'1','2024-09-15 19:44:30',1,'2024-09-15 19:44:30',1);
/*!40000 ALTER TABLE `subject` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subject_wt_distr`
--

DROP TABLE IF EXISTS `subject_wt_distr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subject_wt_distr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `module_id` (`module_id`),
  KEY `subject_id` (`subject_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subject_wt_distr`
--

LOCK TABLES `subject_wt_distr` WRITE;
/*!40000 ALTER TABLE `subject_wt_distr` DISABLE KEYS */;
INSERT INTO `subject_wt_distr` VALUES (7,1,10,1,27.000000,'2024-09-18 06:16:35',1),(8,1,10,2,8.000000,'2024-09-18 06:16:35',1),(9,1,10,3,14.000000,'2024-09-18 06:16:35',1),(10,1,10,4,4.000000,'2024-09-18 06:16:35',1),(11,1,10,5,8.000000,'2024-09-18 06:16:35',1),(12,1,10,6,9.000000,'2024-09-18 06:16:35',1),(13,1,10,10,12.000000,'2024-09-18 06:16:35',1);
/*!40000 ALTER TABLE `subject_wt_distr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `term`
--

DROP TABLE IF EXISTS `term`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `term` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `term`
--

LOCK TABLES `term` WRITE;
/*!40000 ALTER TABLE `term` DISABLE KEYS */;
INSERT INTO `term` VALUES (1,'MID Term',1,'1','2024-09-15 11:53:46',1,'2024-09-15 18:34:54',1),(2,'Final Term',2,'1','2024-09-15 11:53:52',1,'2024-09-15 18:35:02',1);
/*!40000 ALTER TABLE `term` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `term_to_batch`
--

DROP TABLE IF EXISTS `term_to_batch`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `term_to_batch` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `initial_date` date NOT NULL,
  `termination_date` date NOT NULL,
  `number_of_week` tinyint(4) NOT NULL,
  `status` enum('0','1','2') NOT NULL DEFAULT '0' COMMENT '0=Default or Inactive,1=Active,2 = Closed',
  `active` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0 =not active 1=active',
  `updated_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`batch_id`),
  KEY `term_id` (`term_id`),
  KEY `center_id` (`center_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `term_to_batch`
--

LOCK TABLES `term_to_batch` WRITE;
/*!40000 ALTER TABLE `term_to_batch` DISABLE KEYS */;
INSERT INTO `term_to_batch` VALUES (1,1,1,1,'2024-03-03','2024-07-18',20,'1','1',1,'2024-09-15 19:30:38'),(2,1,1,2,'2024-07-19','2024-11-07',16,'1','0',1,'2024-09-15 19:30:38');
/*!40000 ALTER TABLE `term_to_batch` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `term_to_event`
--

DROP TABLE IF EXISTS `term_to_event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `term_to_event` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `module_id` (`center_id`),
  KEY `event_id` (`event_id`),
  KEY `term_id` (`term_id`)
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `term_to_event`
--

LOCK TABLES `term_to_event` WRITE;
/*!40000 ALTER TABLE `term_to_event` DISABLE KEYS */;
INSERT INTO `term_to_event` VALUES (66,1,1,1,1,'2024-09-18 18:21:27',1),(67,1,1,1,2,'2024-09-18 18:21:27',1),(68,1,1,1,3,'2024-09-18 18:21:27',1),(69,1,1,1,5,'2024-09-18 18:21:27',1),(70,1,1,1,6,'2024-09-18 18:21:27',1),(71,1,1,1,8,'2024-09-18 18:21:27',1),(72,1,1,1,9,'2024-09-18 18:21:27',1),(73,1,1,1,10,'2024-09-18 18:21:27',1),(74,1,1,1,13,'2024-09-18 18:21:27',1),(75,1,1,1,16,'2024-09-18 18:21:27',1),(76,1,1,1,17,'2024-09-18 18:21:27',1),(77,1,1,1,18,'2024-09-18 18:21:27',1),(78,1,1,1,20,'2024-09-18 18:21:27',1),(79,1,1,1,24,'2024-09-18 18:21:27',1),(80,1,1,1,25,'2024-09-18 18:21:27',1),(81,1,1,1,26,'2024-09-18 18:21:27',1),(82,1,1,1,27,'2024-09-18 18:21:27',1),(83,1,1,1,29,'2024-09-18 18:21:27',1),(84,1,1,1,30,'2024-09-18 18:21:27',1),(85,1,1,1,35,'2024-09-18 18:21:27',1),(86,1,1,1,36,'2024-09-18 18:21:27',1),(87,1,1,1,39,'2024-09-18 18:21:27',1),(104,1,1,2,2,'2024-09-18 18:22:16',1),(105,1,1,2,4,'2024-09-18 18:22:16',1),(106,1,1,2,7,'2024-09-18 18:22:16',1),(107,1,1,2,11,'2024-09-18 18:22:16',1),(108,1,1,2,12,'2024-09-18 18:22:16',1),(109,1,1,2,13,'2024-09-18 18:22:16',1),(110,1,1,2,14,'2024-09-18 18:22:16',1),(111,1,1,2,15,'2024-09-18 18:22:16',1),(112,1,1,2,19,'2024-09-18 18:22:16',1),(113,1,1,2,21,'2024-09-18 18:22:16',1),(114,1,1,2,22,'2024-09-18 18:22:16',1),(115,1,1,2,23,'2024-09-18 18:22:16',1),(116,1,1,2,29,'2024-09-18 18:22:16',1),(117,1,1,2,31,'2024-09-18 18:22:16',1),(118,1,1,2,34,'2024-09-18 18:22:16',1),(119,1,1,2,37,'2024-09-18 18:22:16',1),(120,1,1,2,39,'2024-09-18 18:22:16',1);
/*!40000 ALTER TABLE `term_to_event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `term_to_particular`
--

DROP TABLE IF EXISTS `term_to_particular`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `term_to_particular` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `particular_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `module_id` (`center_id`),
  KEY `event_id` (`event_id`),
  KEY `term_id` (`term_id`),
  KEY `particular_id` (`particular_id`)
) ENGINE=InnoDB AUTO_INCREMENT=133 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `term_to_particular`
--

LOCK TABLES `term_to_particular` WRITE;
/*!40000 ALTER TABLE `term_to_particular` DISABLE KEYS */;
INSERT INTO `term_to_particular` VALUES (14,1,1,1,1,1,'2024-09-18 17:40:23',1),(15,1,1,1,1,2,'2024-09-18 17:40:23',1),(16,1,1,1,1,3,'2024-09-18 17:40:23',1),(17,1,1,1,1,4,'2024-09-18 17:40:23',1),(18,1,1,1,1,5,'2024-09-18 17:40:23',1),(19,1,1,1,1,6,'2024-09-18 17:40:23',1),(20,1,1,1,2,7,'2024-09-18 17:40:29',1),(21,1,1,1,2,8,'2024-09-18 17:40:29',1),(22,1,1,1,2,9,'2024-09-18 17:40:29',1),(23,1,1,1,3,11,'2024-09-18 17:40:48',1),(24,1,1,1,3,12,'2024-09-18 17:40:48',1),(25,1,1,1,3,13,'2024-09-18 17:40:48',1),(26,1,1,1,3,14,'2024-09-18 17:40:48',1),(27,1,1,1,5,32,'2024-09-18 17:41:21',1),(28,1,1,1,5,33,'2024-09-18 17:41:21',1),(29,1,1,1,5,34,'2024-09-18 17:41:21',1),(30,1,1,1,5,35,'2024-09-18 17:41:21',1),(31,1,1,1,5,36,'2024-09-18 17:41:21',1),(32,1,1,1,5,37,'2024-09-18 17:41:21',1),(33,1,1,1,5,38,'2024-09-18 17:41:21',1),(34,1,1,1,5,39,'2024-09-18 17:41:21',1),(35,1,1,1,5,40,'2024-09-18 17:41:21',1),(36,1,1,1,6,41,'2024-09-18 17:41:28',1),(37,1,1,1,6,42,'2024-09-18 17:41:28',1),(38,1,1,1,6,43,'2024-09-18 17:41:28',1),(39,1,1,1,6,44,'2024-09-18 17:41:28',1),(40,1,1,1,6,45,'2024-09-18 17:41:28',1),(41,1,1,1,6,46,'2024-09-18 17:41:28',1),(42,1,1,1,6,47,'2024-09-18 17:41:28',1),(43,1,1,1,6,48,'2024-09-18 17:41:28',1),(44,1,1,1,6,49,'2024-09-18 17:41:28',1),(45,1,1,1,8,60,'2024-09-18 17:41:51',1),(46,1,1,1,8,61,'2024-09-18 17:41:51',1),(47,1,1,1,8,62,'2024-09-18 17:41:51',1),(48,1,1,1,8,63,'2024-09-18 17:41:51',1),(49,1,1,1,8,64,'2024-09-18 17:41:51',1),(50,1,1,1,8,65,'2024-09-18 17:41:51',1),(51,1,1,1,8,66,'2024-09-18 17:41:51',1),(52,1,1,1,8,67,'2024-09-18 17:41:51',1),(53,1,1,1,9,68,'2024-09-18 17:42:10',1),(54,1,1,1,9,69,'2024-09-18 17:42:10',1),(55,1,1,1,9,70,'2024-09-18 17:42:10',1),(56,1,1,1,9,71,'2024-09-18 17:42:10',1),(57,1,1,1,9,72,'2024-09-18 17:42:10',1),(58,1,1,1,9,73,'2024-09-18 17:42:10',1),(59,1,1,1,9,74,'2024-09-18 17:42:10',1),(60,1,1,1,9,75,'2024-09-18 17:42:10',1),(61,1,1,1,10,76,'2024-09-18 17:42:57',1),(62,1,1,1,10,77,'2024-09-18 17:42:57',1),(63,1,1,1,10,78,'2024-09-18 17:42:57',1),(64,1,1,1,10,79,'2024-09-18 17:42:57',1),(65,1,1,1,10,80,'2024-09-18 17:42:57',1),(66,1,1,1,10,81,'2024-09-18 17:42:57',1),(67,1,1,1,13,111,'2024-09-18 17:55:01',1),(68,1,1,1,16,128,'2024-09-18 17:55:31',1),(69,1,1,1,16,129,'2024-09-18 17:55:31',1),(70,1,1,1,16,130,'2024-09-18 17:55:31',1),(71,1,1,1,24,94,'2024-09-18 17:55:56',1),(72,1,1,1,24,95,'2024-09-18 17:55:56',1),(73,1,1,1,25,96,'2024-09-18 17:56:18',1),(74,1,1,1,25,99,'2024-09-18 17:56:18',1),(75,1,1,1,26,103,'2024-09-18 17:56:32',1),(76,1,1,1,27,107,'2024-09-18 17:56:50',1),(77,1,1,1,27,108,'2024-09-18 17:56:50',1),(78,1,1,1,29,116,'2024-09-18 17:59:54',1),(79,1,1,1,30,117,'2024-09-18 18:07:23',1),(80,1,1,1,30,118,'2024-09-18 18:07:23',1),(81,1,1,1,30,119,'2024-09-18 18:07:23',1),(82,1,1,1,35,104,'2024-09-18 18:13:08',1),(83,1,1,2,2,10,'2024-09-18 18:13:14',1),(84,1,1,2,4,20,'2024-09-18 18:13:43',1),(85,1,1,2,4,21,'2024-09-18 18:13:43',1),(86,1,1,2,4,22,'2024-09-18 18:13:43',1),(87,1,1,2,4,23,'2024-09-18 18:13:43',1),(88,1,1,2,4,24,'2024-09-18 18:13:43',1),(89,1,1,2,4,25,'2024-09-18 18:13:43',1),(90,1,1,2,4,26,'2024-09-18 18:13:43',1),(91,1,1,2,4,27,'2024-09-18 18:13:43',1),(92,1,1,2,4,28,'2024-09-18 18:13:43',1),(93,1,1,2,7,50,'2024-09-18 18:13:52',1),(94,1,1,2,7,51,'2024-09-18 18:13:52',1),(95,1,1,2,7,52,'2024-09-18 18:13:52',1),(96,1,1,2,7,53,'2024-09-18 18:13:52',1),(97,1,1,2,7,54,'2024-09-18 18:13:52',1),(98,1,1,2,7,55,'2024-09-18 18:13:52',1),(99,1,1,2,7,56,'2024-09-18 18:13:52',1),(100,1,1,2,7,57,'2024-09-18 18:13:52',1),(101,1,1,2,7,58,'2024-09-18 18:13:52',1),(102,1,1,2,11,82,'2024-09-18 18:14:23',1),(103,1,1,2,11,83,'2024-09-18 18:14:23',1),(104,1,1,2,11,84,'2024-09-18 18:14:23',1),(105,1,1,2,11,85,'2024-09-18 18:14:23',1),(106,1,1,2,11,86,'2024-09-18 18:14:23',1),(107,1,1,2,11,87,'2024-09-18 18:14:23',1),(108,1,1,2,11,88,'2024-09-18 18:14:23',1),(109,1,1,2,12,89,'2024-09-18 18:14:37',1),(110,1,1,2,12,90,'2024-09-18 18:14:37',1),(111,1,1,2,12,91,'2024-09-18 18:14:37',1),(112,1,1,2,12,92,'2024-09-18 18:14:37',1),(113,1,1,2,12,93,'2024-09-18 18:14:37',1),(114,1,1,2,13,114,'2024-09-18 18:14:48',1),(116,1,1,2,14,122,'2024-09-18 18:15:11',1),(117,1,1,2,15,126,'2024-09-18 18:15:28',1),(118,1,1,2,15,127,'2024-09-18 18:15:28',1),(119,1,1,2,31,120,'2024-09-18 18:15:49',1),(120,1,1,2,31,121,'2024-09-18 18:15:49',1),(121,1,1,2,37,97,'2024-09-18 18:16:13',1),(122,1,1,2,37,100,'2024-09-18 18:16:13',1),(123,1,1,2,37,102,'2024-09-18 18:16:13',1),(124,1,1,2,39,101,'2024-09-18 18:18:37',1),(125,1,1,1,36,105,'2024-09-18 18:24:27',1),(126,1,1,1,36,106,'2024-09-18 18:24:27',1),(127,1,1,1,39,98,'2024-09-18 18:24:53',1),(128,1,1,2,29,115,'2024-09-18 18:25:36',1),(129,1,1,2,34,109,'2024-09-18 18:27:48',1),(130,1,1,2,34,110,'2024-09-18 18:27:48',1),(131,1,1,2,34,112,'2024-09-18 18:27:48',1),(132,1,1,2,34,113,'2024-09-18 18:27:48',1);
/*!40000 ALTER TABLE `term_to_particular` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `thana`
--

DROP TABLE IF EXISTS `thana`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `thana` (
  `id` int(2) unsigned NOT NULL AUTO_INCREMENT,
  `district_id` int(2) unsigned NOT NULL,
  `name` varchar(30) NOT NULL,
  `bn_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `district_id` (`district_id`),
  CONSTRAINT `thana_ibfk_1` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=494 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `thana`
--

LOCK TABLES `thana` WRITE;
/*!40000 ALTER TABLE `thana` DISABLE KEYS */;
INSERT INTO `thana` VALUES (1,34,'Amtali Thana','Ã Â¦â€ Ã Â¦Â®Ã Â¦Â¤Ã Â¦Â²Ã Â§â‚¬'),(2,34,'Bamna Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¨Ã Â¦Â¾'),(3,34,'Barguna Sadar Thana','Ã Â¦Â¬Ã Â¦Â°Ã Â¦â€”Ã Â§ÂÃ Â¦Â¨Ã Â¦Â¾ Ã Â¦Â¸Ã Â¦Â¦'),(4,34,'Betagi Thana','Ã Â¦Â¬Ã Â§â€¡Ã Â¦Â¤Ã Â¦Â¾Ã Â¦â€”Ã Â¦Â¿'),(5,34,'Patharghata Thana','Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â¥Ã Â¦Â°Ã Â¦ËœÃ Â¦Â¾Ã Â¦Å¸Ã Â¦Â¾'),(6,34,'Taltali Thana','Ã Â¦Â¤Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¤Ã Â¦Â²Ã Â§â‚¬'),(7,35,'Muladi Thana','Ã Â¦Â®Ã Â§ÂÃ Â¦Â²Ã Â¦Â¾Ã Â¦Â¦Ã Â¦Â¿'),(8,35,'Babuganj Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¬Ã Â§ÂÃ Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(9,35,'Agailjhara Thana','Ã Â¦â€ Ã Â¦â€”Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â²Ã Â¦ÂÃ Â¦Â°Ã Â¦Â'),(10,35,'Barisal Sadar Thana','Ã Â¦Â¬Ã Â¦Â°Ã Â¦Â¿Ã Â¦Â¶Ã Â¦Â¾Ã Â¦Â² Ã Â¦Â¸Ã Â¦Â¦Ã'),(11,35,'Bakerganj Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦â€¢Ã Â§â€¡Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§Â'),(12,35,'Banaripara Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¿Ã Â¦ÂªÃ Â¦Â¾Ã '),(13,35,'Gaurnadi Thana','Ã Â¦â€”Ã Â§Å’Ã Â¦Â°Ã Â¦Â¨Ã Â¦Â¦Ã Â§â‚¬'),(14,35,'Hizla Thana','Ã Â¦Â¹Ã Â¦Â¿Ã Â¦Å“Ã Â¦Â²Ã Â¦Â¾'),(15,35,'Mehendiganj Thana','Ã Â¦Â®Ã Â§â€¡Ã Â¦Â¹Ã Â§â€¡Ã Â¦Â¦Ã Â¦Â¿Ã Â¦â€”Ã Â¦Å'),(16,35,'Wazirpur Thana','Ã Â¦â€œÃ Â§Å¸Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¿Ã Â¦Â°Ã Â¦ÂªÃ Â§ÂÃ'),(17,36,'Bhola Sadar Thana','Ã Â¦Â­Ã Â§â€¹Ã Â¦Â²Ã Â¦Â¾ Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(18,36,'Burhanuddin Thana','Ã Â¦Â¬Ã Â§ÂÃ Â¦Â°Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â¨Ã Â¦â€°Ã Â¦Â¦Ã'),(19,36,'Char Fasson Thana','Ã Â¦Å¡Ã Â¦Â° Ã Â¦Â«Ã Â§ÂÃ Â¦Â¯Ã Â¦Â¾Ã Â¦Â¶Ã Â¦Â¨'),(20,36,'Daulatkhan Thana','Ã Â¦Â¦Ã Â§Å’Ã Â¦Â²Ã Â¦Â¤Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â¨'),(21,36,'Lalmohan Thana','Ã Â¦Â²Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â®Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â¨'),(22,36,'Manpura Thana','Ã Â¦Â®Ã Â¦Â¨Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°Ã Â¦Â¾'),(23,36,'Tazumuddin Thana','Ã Â¦Â¤Ã Â¦Â¾Ã Â¦Å“Ã Â§ÂÃ Â¦Â®Ã Â§ÂÃ Â¦Â¦Ã Â§ÂÃ '),(24,37,'Jhalokati Sadar Thana','Ã Â¦ÂÃ Â¦Â¾Ã Â¦Â²Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â Ã Â¦Â¿ Ã Â¦Â¸'),(25,37,'Kathalia Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦ÂÃ Â¦Â Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â§Å¸Ã'),(26,37,'Nalchity Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â²Ã Â¦Å¡Ã Â¦Â¿Ã Â¦Â¤Ã Â¦Â¿'),(27,37,'Rajapur Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¾Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(28,38,'Bauphal Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦â€°Ã Â¦Â«Ã Â¦Â²'),(29,38,'Dashmina Thana','Ã Â¦Â¦Ã Â¦Â¶Ã Â¦Â®Ã Â¦Â¿Ã Â¦Â¨Ã Â¦Â¾'),(30,38,'Galachipa Thana','Ã Â¦â€”Ã Â¦Â²Ã Â¦Â¾Ã Â¦Å¡Ã Â¦Â¿Ã Â¦ÂªÃ Â¦Â¾'),(31,38,'Kalapara Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¾Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â°Ã Â¦Â¾'),(32,38,'Mirzaganj Thana','Ã Â¦Â®Ã Â¦Â¿Ã Â¦Â°Ã Â§ÂÃ Â¦Å“Ã Â¦Â¾Ã Â¦â€”Ã Â¦Å¾Ã'),(33,38,'Patuakhali Sadar Thana','Ã Â¦ÂªÃ Â¦Å¸Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â²Ã'),(34,38,'Dumki Thana','Ã Â¦Â¡Ã Â§ÂÃ Â¦Â®Ã Â¦â€¢Ã Â¦Â¿'),(35,38,'Rangabali Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾Ã Â¦Â¬Ã Â¦Â¾'),(36,39,'Bhandaria','Ã Â¦Â­Ã Â§ÂÃ Â¦Â¯Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¡Ã Â¦Â¾Ã '),(37,39,'Kaukhali','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦â€°Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿'),(38,39,'Mathbaria','Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â Ã Â¦Â¬Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¿Ã Â§Å¸Ã '),(39,39,'Nazirpur','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¿Ã Â¦Â°Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(40,39,'Nesarabad','Ã Â¦Â¨Ã Â§â€¡Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â¬Ã Â¦Â¾Ã'),(41,39,'Pirojpur Sadar','Ã Â¦ÂªÃ Â¦Â¿Ã Â¦Â°Ã Â§â€¹Ã Â¦Å“Ã Â¦ÂªÃ Â§ÂÃ Â¦Â° '),(42,39,'Zianagar','Ã Â¦Å“Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(43,40,'Bandarban Sadar','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦Â°Ã Â¦Â¬Ã Â¦Â¨ Ã'),(44,40,'Thanchi','Ã Â¦Â¥Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Å¡Ã Â¦Â¿'),(45,40,'Lama','Ã Â¦Â²Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾'),(46,40,'Naikhongchhari','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€¡Ã Â¦â€“Ã Â¦â€šÃ Â¦â€ºÃ Â§Å“Ã Â¦'),(47,40,'Ali kadam','Ã Â¦â€ Ã Â¦Â²Ã Â§â‚¬ Ã Â¦â€¢Ã Â¦Â¦Ã Â¦Â®'),(48,40,'Rowangchhari','Ã Â¦Â°Ã Â¦â€°Ã Â§Å¸Ã Â¦Â¾Ã Â¦â€šÃ Â¦â€ºÃ Â§Å“Ã Â¦Â'),(49,40,'Ruma','Ã Â¦Â°Ã Â§ÂÃ Â¦Â®Ã Â¦Â¾'),(50,41,'Brahmanbaria Sadar Thana','Ã Â¦Â¬Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾Ã Â¦Â¹Ã Â§ÂÃ Â¦Â®Ã Â¦Â£Ã '),(51,41,'Ashuganj Thana','Ã Â¦â€ Ã Â¦Â¶Ã Â§ÂÃ Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(52,41,'Nasirnagar Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â¸Ã Â¦Â¿Ã Â¦Â° Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(53,41,'Nabinagar Thana','Ã Â¦Â¨Ã Â¦Â¬Ã Â§â‚¬Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(54,41,'Sarail Thana','Ã Â¦Â¸Ã Â¦Â°Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â²'),(55,41,'Shahbazpur Town','Ã Â¦Â¶Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Å“Ã Â¦ÂªÃ Â§ÂÃ '),(56,41,'Kasba Thana','Ã Â¦â€¢Ã Â¦Â¸Ã Â¦Â¬Ã Â¦Â¾'),(57,41,'Akhaura Thana','Ã Â¦â€ Ã Â¦â€“Ã Â¦Â¾Ã Â¦â€°Ã Â¦Â°Ã Â¦Â¾'),(58,41,'Bancharampur Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Å¾Ã Â§ÂÃ Â¦â€ºÃ Â¦Â¾Ã Â¦Â°Ã Â¦Â¾Ã'),(59,41,'Bijoynagar Thana','Ã Â¦Â¬Ã Â¦Â¿Ã Â¦Å“Ã Â§Å¸ Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(60,42,'Chandpur Sadar','Ã Â¦Å¡Ã Â¦Â¾Ã Â¦ÂÃ Â¦Â¦Ã Â¦ÂªÃ Â§ÂÃ Â¦Â° Ã Â¦Â¸Ã'),(61,42,'Faridganj','Ã Â¦Â«Ã Â¦Â°Ã Â¦Â¿Ã Â¦Â¦Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(62,42,'Haimchar','Ã Â¦Â¹Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â®Ã Â¦Å¡Ã Â¦Â°'),(63,42,'Haziganj','Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å“Ã Â§â‚¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(64,42,'Kachua','Ã Â¦â€¢Ã Â¦Å¡Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾'),(65,42,'Matlab Uttar','Ã Â¦Â®Ã Â¦Â¤Ã Â¦Â²Ã Â¦Â¬ Ã Â¦â€°Ã Â¦Â¤Ã Â§ÂÃ Â¦Â¤'),(66,42,'Matlab Dakkhin','Ã Â¦Â®Ã Â¦Â¤Ã Â¦Â²Ã Â¦Â¬ Ã Â¦Â¦Ã Â¦â€¢Ã Â§ÂÃ Â¦Â·'),(67,42,'Shahrasti','Ã Â¦Â¶Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â¸Ã Â§ÂÃ Â¦Â¤Ã '),(68,43,'Anwara Thana','Ã Â¦â€ Ã Â¦Â¨Ã Â§â€¹Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¾'),(69,43,'Banshkhali Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¶Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿'),(70,43,'Boalkhali Thana','Ã Â¦Â¬Ã Â§â€¹Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â²Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â²'),(71,43,'Chandanaish Thana','Ã Â¦Å¡Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â¶'),(72,43,'Fatikchhari Thana','Ã Â¦Â«Ã Â¦Å¸Ã Â¦Â¿Ã Â¦â€¢Ã Â¦â€ºÃ Â§Å“Ã Â¦Â¿'),(73,43,'Hathazari Thana','Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¾Ã Â¦Â°Ã '),(74,43,'Lohagara Thana','Ã Â¦Â²Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â¾Ã Â¦â€”Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¾'),(75,43,'Mirsharai Thana','Ã Â¦Â®Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¸Ã Â¦Â°Ã Â¦Â¾Ã Â¦â€¡'),(76,43,'Patiya Thana','Ã Â¦ÂªÃ Â¦Å¸Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(77,43,'Rangunia Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â§ÂÃ Â¦Â¨Ã Â¦Â¿'),(78,43,'Raozan Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦â€°Ã Â¦Å“Ã Â¦Â¾Ã Â¦Â¨'),(79,43,'Sandwip Thana','Ã Â¦Â¸Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â§ÂÃ Â¦Â¬Ã Â§â‚¬Ã Â¦Âª'),(80,43,'Satkania Thana','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â¤Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¿Ã Â§Å¸Ã'),(81,43,'Sitakunda Thana','Ã Â¦Â¸Ã Â§â‚¬Ã Â¦Â¤Ã Â¦Â¾Ã Â¦â€¢Ã Â§ÂÃ Â¦Â£Ã Â§Â'),(82,44,'Barura Thana','Ã Â¦Â¬Ã Â§Å“Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾'),(83,44,'Brahmanpara Thana','Ã Â¦Â¬Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾Ã Â¦Â¹Ã Â§ÂÃ Â¦Â®Ã Â¦Â£Ã '),(84,44,'Burichong Thana','Ã Â¦Â¬Ã Â§ÂÃ Â§Å“Ã Â¦Â¿Ã Â¦Å¡Ã Â¦â€š'),(85,44,'Chandina Thana','Ã Â¦Å¡Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦Â¿Ã Â¦Â¨Ã Â¦Â¾'),(86,44,'Chauddagram Thana','Ã Â¦Å¡Ã Â§Å’Ã Â¦Â¦Ã Â§ÂÃ Â¦Â¦Ã Â¦â€”Ã Â§ÂÃ Â¦Â°Ã'),(87,44,'Daudkandi Thana','Ã Â¦Â¦Ã Â¦Â¾Ã Â¦â€°Ã Â¦Â¦Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â¨Ã Â§Â'),(88,44,'Debidwar Thana','Ã Â¦Â¦Ã Â§â€¡Ã Â¦Â¬Ã Â§â‚¬Ã Â¦Â¦Ã Â§ÂÃ Â¦Â¬Ã Â¦Â¾'),(89,44,'Homna Thana','Ã Â¦Â¹Ã Â§â€¹Ã Â¦Â®Ã Â¦Â¨Ã Â¦Â¾'),(90,44,'Comilla Sadar Thana','Ã Â¦â€¢Ã Â§ÂÃ Â¦Â®Ã Â¦Â¿Ã Â¦Â²Ã Â§ÂÃ Â¦Â²Ã Â¦Â¾ '),(91,44,'Laksam Thana','Ã Â¦Â²Ã Â¦Â¾Ã Â¦â€¢Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â®'),(92,44,'Monohorgonj Thana','Ã Â¦Â®Ã Â¦Â¨Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§Â'),(93,44,'Meghna Thana','Ã Â¦Â®Ã Â§â€¡Ã Â¦ËœÃ Â¦Â¨Ã Â¦Â¾'),(94,44,'Muradnagar Thana','Ã Â¦Â®Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾Ã Â¦Â¦Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(95,44,'Nangalkot Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾Ã Â¦Â²Ã Â¦â€'),(96,44,'Comilla Sadar South Thana','Ã Â¦â€¢Ã Â§ÂÃ Â¦Â®Ã Â¦Â¿Ã Â¦Â²Ã Â§ÂÃ Â¦Â²Ã Â¦Â¾ '),(97,44,'Titas Thana','Ã Â¦Â¤Ã Â¦Â¿Ã Â¦Â¤Ã Â¦Â¾Ã Â¦Â¸'),(98,45,'Chakaria Thana','Ã Â¦Å¡Ã Â¦â€¢Ã Â¦Â°Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(100,45,'Cox\'s Bazar Sadar Thana','Ã Â¦â€¢Ã Â¦â€¢Ã Â§ÂÃ Â¦Â¸ Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â'),(101,45,'Kutubdia Thana','Ã Â¦â€¢Ã Â§ÂÃ Â¦Â¤Ã Â§ÂÃ Â¦Â¬Ã Â¦Â¦Ã Â¦Â¿Ã Â§Å¸Ã'),(102,45,'Maheshkhali Thana','Ã Â¦Â®Ã Â¦Â¹Ã Â§â€¡Ã Â¦Â¶Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â²Ã Â§â‚'),(103,45,'Ramu Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â®Ã Â§Â'),(104,45,'Teknaf Thana','Ã Â¦Å¸Ã Â§â€¡Ã Â¦â€¢Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â«'),(105,45,'Ukhia Thana','Ã Â¦â€°Ã Â¦â€“Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(106,45,'Pekua Thana','Ã Â¦ÂªÃ Â§â€¡Ã Â¦â€¢Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾'),(107,46,'Feni Sadar','Ã Â¦Â«Ã Â§â€¡Ã Â¦Â¨Ã Â§â‚¬ Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(108,46,'Chagalnaiya','Ã Â¦â€ºÃ Â¦Â¾Ã Â¦â€”Ã Â¦Â² Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€¡Ã Â§'),(109,46,'Daganbhyan','Ã Â¦Â¦Ã Â¦Â¾Ã Â¦â€”Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â­Ã Â¦Â¿Ã Â§Å¸Ã'),(110,46,'Parshuram','Ã Â¦ÂªÃ Â¦Â°Ã Â¦Â¶Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾Ã Â¦Â®'),(111,46,'Fhulgazi','Ã Â¦Â«Ã Â§ÂÃ Â¦Â²Ã Â¦â€”Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¿'),(112,46,'Sonagazi','Ã Â¦Â¸Ã Â§â€¹Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€”Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¿'),(113,47,'Dighinala Thana','Ã Â¦Â¦Ã Â¦Â¿Ã Â¦ËœÃ Â¦Â¿Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¾ '),(114,47,'Khagrachhari Thana','Ã Â¦â€“Ã Â¦Â¾Ã Â¦â€”Ã Â§Å“Ã Â¦Â¾Ã Â¦â€ºÃ Â§Å“Ã Â¦Â'),(115,47,'Lakshmichhari Thana','Ã Â¦Â²Ã Â¦â€¢Ã Â§ÂÃ Â¦Â·Ã Â§ÂÃ Â¦Â®Ã Â§â‚¬Ã Â¦â€'),(116,47,'Mahalchhari Thana','Ã Â¦Â®Ã Â¦Â¹Ã Â¦Â²Ã Â¦â€ºÃ Â§Å“Ã Â¦Â¿'),(117,47,'Manikchhari Thana','Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¿Ã Â¦â€¢Ã Â¦â€ºÃ Â§Å“Ã Â¦Â¿'),(118,47,'Matiranga Thana','Ã Â¦Â®Ã Â¦Â¾Ã Â¦Å¸Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ'),(119,47,'Panchhari Thana','Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â¨Ã Â¦â€ºÃ Â§Å“Ã Â¦Â¿'),(120,47,'Ramgarh Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â®Ã Â¦â€”Ã Â§Å“'),(121,48,'Lakshmipur Sadar Thana','Ã Â¦Â²Ã Â¦â€¢Ã Â§ÂÃ Â¦Â·Ã Â§ÂÃ Â¦Â®Ã Â§â‚¬Ã Â¦Âª'),(122,48,'Raipur Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â§Å¸Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(123,48,'Ramganj Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â®Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(124,48,'Ramgati Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â®Ã Â¦â€”Ã Â¦Â¤Ã Â¦Â¿'),(125,48,'Komol Nagar Thana','Ã Â¦â€¢Ã Â¦Â®Ã Â¦Â² Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(126,49,'Noakhali Sadar Thana','Ã Â¦Â¨Ã Â§â€¹Ã Â§Å¸Ã Â¦Â¾Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â²Ã Â§â‚'),(127,49,'Begumganj Thana','Ã Â¦Â¬Ã Â§â€¡Ã Â¦â€”Ã Â¦Â®Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å'),(128,49,'Chatkhil Thana','Ã Â¦Å¡Ã Â¦Â¾Ã Â¦Å¸Ã Â¦â€“Ã Â¦Â¿Ã Â¦Â²'),(129,49,'Companyganj Thana','Ã Â¦â€¢Ã Â§â€¹Ã Â¦Â®Ã Â§ÂÃ Â¦ÂªÃ Â¦Â¾Ã Â¦Â¨Ã Â§â‚'),(130,49,'Shenbag Thana','Ã Â¦Â¶Ã Â§â€¡Ã Â¦Â¨Ã Â¦Â¬Ã Â¦Â¾Ã Â¦â€”'),(131,49,'Hatia Thana','Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â¤Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(132,49,'Kobirhat Thana','Ã Â¦â€¢Ã Â¦Â¬Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å¸ '),(133,49,'Sonaimuri Thana','Ã Â¦Â¸Ã Â§â€¹Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â®Ã Â§ÂÃ Â¦Â°'),(134,49,'Suborno Char Thana','Ã Â¦Â¸Ã Â§ÂÃ Â¦Â¬Ã Â¦Â°Ã Â§ÂÃ Â¦Â£ Ã Â¦Å¡Ã Â¦Â° '),(135,50,'Rangamati Sadar Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾'),(136,50,'Belaichhari Thana','Ã Â¦Â¬Ã Â§â€¡Ã Â¦Â²Ã Â¦Â¾Ã Â¦â€¡Ã Â¦â€ºÃ Â§Å“Ã Â¦Â'),(137,50,'Bagaichhari Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦ËœÃ Â¦Â¾Ã Â¦â€¡Ã Â¦â€ºÃ Â§Å“Ã Â¦Â¿'),(138,50,'Barkal Thana','Ã Â¦Â¬Ã Â¦Â°Ã Â¦â€¢Ã Â¦Â²'),(139,50,'Juraichhari Thana','Ã Â¦Å“Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾Ã Â¦â€¡Ã Â¦â€ºÃ Â§Å“Ã Â¦Â¿'),(140,50,'Rajasthali Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¾Ã Â¦Â¸Ã Â§ÂÃ Â¦Â¥Ã Â¦Â²Ã '),(141,50,'Kaptai Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦ÂªÃ Â§ÂÃ Â¦Â¤Ã Â¦Â¾Ã Â¦â€¡'),(142,50,'Langadu Thana','Ã Â¦Â²Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾Ã Â¦Â¡Ã Â§Â'),(143,50,'Nannerchar Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¨Ã Â§â€¡Ã Â¦Â°Ã Â¦Å¡Ã'),(144,50,'Kaukhali Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦â€°Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿'),(145,1,'Dhamrai Thana','Ã Â¦Â§Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â°Ã Â¦Â¾Ã Â¦â€¡'),(146,1,'Dohar Thana','Ã Â¦Â¦Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â°'),(147,1,'Keraniganj Thana','Ã Â¦â€¢Ã Â§â€¡Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â¨Ã Â§â‚¬Ã Â¦â€”Ã Â¦'),(148,1,'Nawabganj Thana','Ã Â¦Â¨Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(149,1,'Savar Thana','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â­Ã Â¦Â¾Ã Â¦Â°'),(150,2,'Faridpur Sadar Thana','Ã Â¦Â«Ã Â¦Â°Ã Â¦Â¿Ã Â¦Â¦Ã Â¦ÂªÃ Â§ÂÃ Â¦Â° Ã Â¦Â¸Ã'),(151,2,'Boalmari Thana','Ã Â¦Â¬Ã Â§â€¹Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â°Ã'),(152,2,'Alfadanga Thana','Ã Â¦â€ Ã Â¦Â²Ã Â¦Â«Ã Â¦Â¾Ã Â¦Â¡Ã Â¦Â¾Ã Â¦â„¢Ã Â§Â'),(153,2,'Madhukhali Thana','Ã Â¦Â®Ã Â¦Â§Ã Â§ÂÃ Â¦â€“Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿'),(154,2,'Bhanga Thana','Ã Â¦Â­Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾'),(155,2,'Nagarkanda Thana','Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¡'),(156,2,'Charbhadrasan Thana','Ã Â¦Å¡Ã Â¦Â°Ã Â¦Â­Ã Â¦Â¦Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾Ã Â¦Â¸Ã '),(157,2,'Sadarpur Thana','Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(158,2,'Shaltha Thana','Ã Â¦Â¶Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¥Ã Â¦Â¾'),(159,3,'Gazipur Sadar-Joydebpur','Ã Â¦â€”Ã Â¦Â¾Ã Â¦Å“Ã Â§â‚¬Ã Â¦ÂªÃ Â§ÂÃ Â¦Â° Ã Â¦Â'),(160,3,'Kaliakior','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦â€¢Ã Â§Ë†'),(161,3,'Kapasia','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â¸Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(162,3,'Sripur','Ã Â¦Â¶Ã Â§ÂÃ Â¦Â°Ã Â§â‚¬Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(163,3,'Kaliganj','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â§â‚¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å'),(164,3,'Tongi','Ã Â¦Å¸Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¿'),(165,4,'Gopalganj Sadar Thana','Ã Â¦â€”Ã Â§â€¹Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â²Ã Â¦â€”Ã Â¦Å¾Ã Â§Â'),(166,4,'Kashiani Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â¶Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¿'),(167,4,'Kotalipara Thana','Ã Â¦â€¢Ã Â§â€¹Ã Â¦Å¸Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â¦ÂªÃ Â¦Â¾'),(168,4,'Muksudpur Thana','Ã Â¦Â®Ã Â§ÂÃ Â¦â€¢Ã Â¦Â¸Ã Â§ÂÃ Â¦Â¦Ã Â¦ÂªÃ Â§ÂÃ'),(169,4,'Tungipara Thana','Ã Â¦Å¸Ã Â§ÂÃ Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¿Ã Â¦ÂªÃ Â¦Â¾'),(170,5,'Dewanganj Thana','Ã Â¦Â¦Ã Â§â€¡Ã Â¦â€œÃ Â§Å¸Ã Â¦Â¾Ã Â¦Â¨Ã Â¦â€”Ã Â¦Å'),(171,5,'Baksiganj Thana','Ã Â¦Â¬Ã Â¦â€¢Ã Â¦Â¸Ã Â¦Â¿Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(172,5,'Islampur Thana','Ã Â¦â€¡Ã Â¦Â¸Ã Â¦Â²Ã Â¦Â¾Ã Â¦Â®Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(173,5,'Jamalpur Sadar Thana','Ã Â¦Å“Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â²Ã Â¦ÂªÃ Â§ÂÃ Â¦Â° Ã'),(174,5,'Madarganj Thana','Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â¦Ã Â¦Â¾Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ'),(175,5,'Melandaha Thana','Ã Â¦Â®Ã Â§â€¡Ã Â¦Â²Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¦Ã Â¦Â¾Ã Â¦Â¹Ã'),(176,5,'Sarishabari Thana','Ã Â¦Â¸Ã Â¦Â°Ã Â¦Â¿Ã Â¦Â·Ã Â¦Â¾Ã Â¦Â¬Ã Â¦Â¾Ã Â§Å“Ã '),(177,5,'Narundi Police I.C','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â°Ã Â§ÂÃ Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦Â¿'),(178,6,'Astagram Thana','Ã Â¦â€¦Ã Â¦Â·Ã Â§ÂÃ Â¦Å¸Ã Â¦â€”Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾'),(179,6,'Bajitpur Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¿Ã Â¦Â¤Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(180,6,'Bhairab Thana','Ã Â¦Â­Ã Â§Ë†Ã Â¦Â°Ã Â¦Â¬'),(181,6,'Hossainpur Thana','Ã Â¦Â¹Ã Â§â€¹Ã Â¦Â¸Ã Â§â€¡Ã Â¦Â¨Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(182,6,'Itna Thana','Ã Â¦â€¡Ã Â¦Å¸Ã Â¦Â¨Ã Â¦Â¾'),(183,6,'Karimganj Thana','Ã Â¦â€¢Ã Â¦Â°Ã Â¦Â¿Ã Â¦Â®Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(184,6,'Katiadi Thana','Ã Â¦â€¢Ã Â¦Â¤Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â¦Ã Â¦Â¿'),(185,6,'Kishoreganj Sadar Thana','Ã Â¦â€¢Ã Â¦Â¿Ã Â¦Â¶Ã Â§â€¹Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§Â'),(186,6,'Kuliarchar Thana','Ã Â¦â€¢Ã Â§ÂÃ Â¦Â²Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â°Ã Â¦Å¡Ã'),(187,6,'Mithamain Thana','Ã Â¦Â®Ã Â¦Â¿Ã Â¦Â Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â¨'),(188,6,'Nikli Thana','Ã Â¦Â¨Ã Â¦Â¿Ã Â¦â€¢Ã Â¦Â²Ã Â¦Â¿'),(189,6,'Pakundia Thana','Ã Â¦ÂªÃ Â¦Â¾Ã Â¦â€¢Ã Â§ÂÃ Â¦Â¨Ã Â§ÂÃ Â¦Â¡Ã Â¦Â¾'),(190,6,'Tarail Thana','Ã Â¦Â¤Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â²'),(191,7,'Madaripur Sadar','Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â¦Ã Â¦Â¾Ã Â¦Â°Ã Â§â‚¬Ã Â¦ÂªÃ Â§ÂÃ'),(192,7,'Kalkini','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â¦â€¢Ã Â¦Â¿Ã Â¦Â¨Ã Â¦Â¿'),(193,7,'Rajoir','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Å“Ã Â¦â€¡Ã Â¦Â°'),(194,7,'Shibchar','Ã Â¦Â¶Ã Â¦Â¿Ã Â¦Â¬Ã Â¦Å¡Ã Â¦Â°'),(195,8,'Manikganj Sadar Thana','Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¿Ã Â¦â€¢Ã Â¦â€”Ã Â¦Å¾Ã Â§Â'),(196,8,'Singair Thana','Ã Â¦Â¸Ã Â¦Â¿Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â'),(197,8,'Shibalaya Thana','Ã Â¦Â¶Ã Â¦Â¿Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â²Ã Â§Å¸'),(198,8,'Saturia Thana','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â Ã Â§ÂÃ Â¦Â°Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(199,8,'Harirampur Thana','Ã Â¦Â¹Ã Â¦Â°Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â®Ã Â¦ÂªÃ Â§ÂÃ '),(200,8,'Ghior Thana','Ã Â¦ËœÃ Â¦Â¿Ã Â¦â€œÃ Â¦Â°'),(201,8,'Daulatpur Thana','Ã Â¦Â¦Ã Â§Å’Ã Â¦Â²Ã Â¦Â¤Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(202,9,'Lohajang Thana','Ã Â¦Â²Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å“Ã Â¦â€š'),(203,9,'Sreenagar Thana','Ã Â¦Â¶Ã Â§ÂÃ Â¦Â°Ã Â§â‚¬Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(204,9,'Munshiganj Sadar Thana','Ã Â¦Â®Ã Â§ÂÃ Â¦Â¨Ã Â§ÂÃ Â¦Â¸Ã Â¦Â¿Ã Â¦â€”Ã Â¦Å¾Ã'),(205,9,'Sirajdikhan Thana','Ã Â¦Â¸Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¦Ã Â¦Â¿Ã Â¦â€“Ã'),(206,9,'Tongibari Thana','Ã Â¦Å¸Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¿Ã Â¦Â¬Ã Â¦Â¾Ã Â§Å“'),(207,9,'Gazaria Thana','Ã Â¦â€”Ã Â¦Å“Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(208,10,'Bhaluka','Ã Â¦Â­Ã Â¦Â¾Ã Â¦Â²Ã Â§ÂÃ Â¦â€¢Ã Â¦Â¾'),(209,10,'Trishal','Ã Â¦Â¤Ã Â§ÂÃ Â¦Â°Ã Â¦Â¿Ã Â¦Â¶Ã Â¦Â¾Ã Â¦Â²'),(210,10,'Haluaghat','Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â²Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾Ã Â¦ËœÃ Â¦Â¾Ã '),(211,10,'Muktagachha','Ã Â¦Â®Ã Â§ÂÃ Â¦â€¢Ã Â§ÂÃ Â¦Â¤Ã Â¦Â¾Ã Â¦â€”Ã Â¦Â¾'),(212,10,'Dhobaura','Ã Â¦Â§Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â°Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾'),(213,10,'Fulbaria','Ã Â¦Â«Ã Â§ÂÃ Â¦Â²Ã Â¦Â¬Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¿Ã Â§Å¸Ã '),(214,10,'Gaffargaon','Ã Â¦â€”Ã Â¦Â«Ã Â¦Â°Ã Â¦â€”Ã Â¦Â¾Ã Â¦ÂÃ Â¦â€œ'),(215,10,'Gauripur','Ã Â¦â€”Ã Â§Å’Ã Â¦Â°Ã Â¦Â¿Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(216,10,'Ishwarganj','Ã Â¦Ë†Ã Â¦Â¶Ã Â§ÂÃ Â¦Â¬Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ'),(217,10,'Mymensingh Sadar','Ã Â¦Â®Ã Â§Å¸Ã Â¦Â®Ã Â¦Â¨Ã Â¦Â¸Ã Â¦Â¿Ã Â¦â€š Ã Â¦Â¸'),(218,10,'Nandail','Ã Â¦Â¨Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â²'),(219,10,'Phulpur','Ã Â¦Â«Ã Â§ÂÃ Â¦Â²Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(220,11,'Araihazar Thana','Ã Â¦â€ Ã Â§Å“Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¾'),(221,11,'Sonargaon Thana','Ã Â¦Â¸Ã Â§â€¹Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â°Ã Â¦â€”Ã Â¦Â¾Ã Â¦Â'),(222,11,'Bandar','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦Â¾Ã Â¦Â°'),(223,11,'Naryanganj Sadar Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¾Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â¨Ã Â¦â€”Ã'),(224,11,'Rupganj Thana','Ã Â¦Â°Ã Â§â€šÃ Â¦ÂªÃ Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(225,11,'Siddirgonj Thana','Ã Â¦Â¸Ã Â¦Â¿Ã Â¦Â¦Ã Â§ÂÃ Â¦Â§Ã Â¦Â¿Ã Â¦Â°Ã Â¦â€”Ã'),(226,12,'Belabo Thana','Ã Â¦Â¬Ã Â§â€¡Ã Â¦Â²Ã Â¦Â¾Ã Â¦Â¬Ã Â§â€¹'),(227,12,'Monohardi Thana','Ã Â¦Â®Ã Â¦Â¨Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â°Ã Â¦Â¦Ã Â¦Â¿'),(228,12,'Narsingdi Sadar Thana','Ã Â¦Â¨Ã Â¦Â°Ã Â¦Â¸Ã Â¦Â¿Ã Â¦â€šÃ Â¦Â¦Ã Â§â‚¬ Ã Â¦Â'),(229,12,'Palash Thana','Ã Â¦ÂªÃ Â¦Â²Ã Â¦Â¾Ã Â¦Â¶'),(230,12,'Raipura Thana, Narsingdi','Ã Â¦Â°Ã Â¦Â¾Ã Â§Å¸Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(231,12,'Shibpur Thana','Ã Â¦Â¶Ã Â¦Â¿Ã Â¦Â¬Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(232,13,'Kendua Upazilla','Ã Â¦â€¢Ã Â§â€¡Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾'),(233,13,'Atpara Upazilla','Ã Â¦â€ Ã Â¦Å¸Ã Â¦ÂªÃ Â¦Â¾Ã Â§Å“Ã Â¦Â¾'),(234,13,'Barhatta Upazilla','Ã Â¦Â¬Ã Â¦Â°Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å¸Ã Â§ÂÃ Â¦Å¸Ã Â¦Â¾'),(235,13,'Durgapur Upazilla','Ã Â¦Â¦Ã Â§ÂÃ Â¦Â°Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾Ã Â¦ÂªÃ Â§ÂÃ'),(236,13,'Kalmakanda Upazilla','Ã Â¦â€¢Ã Â¦Â²Ã Â¦Â®Ã Â¦Â¾Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â¨Ã Â§Â'),(237,13,'Madan Upazilla','Ã Â¦Â®Ã Â¦Â¦Ã Â¦Â¨'),(238,13,'Mohanganj Upazilla','Ã Â¦Â®Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â¨Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(239,13,'Netrakona-S Upazilla','Ã Â¦Â¨Ã Â§â€¡Ã Â¦Â¤Ã Â§ÂÃ Â¦Â°Ã Â¦â€¢Ã Â§â€¹Ã Â¦Â'),(240,13,'Purbadhala Upazilla','Ã Â¦ÂªÃ Â§â€šÃ Â¦Â°Ã Â§ÂÃ Â¦Â¬Ã Â¦Â§Ã Â¦Â²Ã Â¦Â¾'),(241,13,'Khaliajuri Upazilla','Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦Å“Ã Â§ÂÃ'),(242,14,'Baliakandi Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦â€¢Ã Â¦Â¾Ã'),(243,14,'Goalandaghat Thana','Ã Â¦â€”Ã Â§â€¹Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦'),(244,14,'Pangsha Thana','Ã Â¦ÂªÃ Â¦Â¾Ã Â¦â€šÃ Â¦Â¶Ã Â¦Â¾'),(245,14,'Kalukhali Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â§ÂÃ Â¦â€“Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿'),(246,14,'Rajbari Sadar Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¬Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¿ Ã Â¦Â¸Ã'),(247,15,'Shariatpur Sadar -Palong','Ã Â¦Â¶Ã Â¦Â°Ã Â§â‚¬Ã Â§Å¸Ã Â¦Â¤Ã Â¦ÂªÃ Â§ÂÃ Â¦Â° '),(248,15,'Damudya Thana','Ã Â¦Â¦Ã Â¦Â¾Ã Â¦Â®Ã Â§ÂÃ Â¦Â¦Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(249,15,'Naria Thana','Ã Â¦Â¨Ã Â§Å“Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(250,15,'Jajira Thana','Ã Â¦Å“Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¾'),(251,15,'Bhedarganj Thana','Ã Â¦Â­Ã Â§â€¡Ã Â¦Â¦Ã Â¦Â¾Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§Â'),(252,15,'Gosairhat Thana','Ã Â¦â€”Ã Â§â€¹Ã Â¦Â¸Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â° Ã Â¦Â¹Ã Â¦'),(253,16,'Jhenaigati Thana','Ã Â¦ÂÃ Â¦Â¿Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€¡Ã Â¦â€”Ã Â¦Â¾Ã Â¦Â¤'),(254,16,'Nakla Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€¢Ã Â¦Â²Ã Â¦Â¾'),(255,16,'Nalitabari Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â¦Â¤Ã Â¦Â¾Ã Â¦Â¬Ã Â¦Â¾Ã '),(256,16,'Sherpur Sadar Thana','Ã Â¦Â¶Ã Â§â€¡Ã Â¦Â°Ã Â¦ÂªÃ Â§ÂÃ Â¦Â° Ã Â¦Â¸Ã Â¦Â¦'),(257,16,'Sreebardi Thana','Ã Â¦Â¶Ã Â§ÂÃ Â¦Â°Ã Â§â‚¬Ã Â¦Â¬Ã Â¦Â°Ã Â¦Â¦Ã Â¦Â¿'),(258,17,'Tangail Sadar Thana','Ã Â¦Å¸Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â'),(259,17,'Sakhipur Thana','Ã Â¦Â¸Ã Â¦â€“Ã Â¦Â¿Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(260,17,'Basail Thana','Ã Â¦Â¬Ã Â¦Â¸Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â²'),(261,17,'Madhupur Thana','Ã Â¦Â®Ã Â¦Â§Ã Â§ÂÃ Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(262,17,'Ghatail Thana','Ã Â¦ËœÃ Â¦Â¾Ã Â¦Å¸Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â²'),(263,17,'Kalihati Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â¤Ã Â¦Â¿'),(264,17,'Nagarpur Thana','Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(265,17,'Mirzapur Thana','Ã Â¦Â®Ã Â¦Â¿Ã Â¦Â°Ã Â§ÂÃ Â¦Å“Ã Â¦Â¾Ã Â¦ÂªÃ Â§ÂÃ '),(266,17,'Gopalpur Thana','Ã Â¦â€”Ã Â§â€¹Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â²Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(267,17,'Delduar Thana','Ã Â¦Â¦Ã Â§â€¡Ã Â¦Â²Ã Â¦Â¦Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾Ã Â¦Â°'),(268,17,'Bhuapur Thana','Ã Â¦Â­Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(269,17,'Dhanbari Thana','Ã Â¦Â§Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¬Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¿'),(270,55,'Bagerhat Sadar Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦â€”Ã Â§â€¡Ã Â¦Â°Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å¸'),(271,55,'Chitalmari Thana','Ã Â¦Å¡Ã Â¦Â¿Ã Â¦Â¤Ã Â¦Â²Ã Â¦Â®Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¿'),(272,55,'Fakirhat Thana','Ã Â¦Â«Ã Â¦â€¢Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å¸'),(273,55,'Kachua Thana','Ã Â¦â€¢Ã Â¦Å¡Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾'),(274,55,'Mollahat Thana','Ã Â¦Â®Ã Â§â€¹Ã Â¦Â²Ã Â§ÂÃ Â¦Â²Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Â¾Ã'),(275,55,'Mongla Thana','Ã Â¦Â®Ã Â¦â€šÃ Â¦Â²Ã Â¦Â¾'),(276,55,'Morrelganj Thana','Ã Â¦Â®Ã Â¦Â°Ã Â§â€¡Ã Â¦Â²Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(277,55,'Rampal Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â®Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â²'),(278,55,'Sarankhola Thana','Ã Â¦Â¸Ã Â§ÂÃ Â¦Â®Ã Â¦Â°Ã Â¦Â£Ã Â¦â€“Ã Â§â€¹Ã Â¦Â²'),(279,56,'Damurhuda Thana','Ã Â¦Â¦Ã Â¦Â¾Ã Â¦Â®Ã Â§ÂÃ Â¦Â°Ã Â¦Â¹Ã Â§ÂÃ Â¦Â¦Ã '),(280,56,'Chuadanga-S Thana','Ã Â¦Å¡Ã Â§ÂÃ Â§Å¸Ã Â¦Â¾Ã Â¦Â¡Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ'),(281,56,'Jibannagar Thana','Ã Â¦Å“Ã Â§â‚¬Ã Â¦Â¬Ã Â¦Â¨ Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â° '),(282,56,'Alamdanga Thana','Ã Â¦â€ Ã Â¦Â²Ã Â¦Â®Ã Â¦Â¡Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ Â¦â€'),(283,57,'Abhaynagar Thana','Ã Â¦â€¦Ã Â¦Â­Ã Â§Å¸Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(284,57,'Keshabpur Thana','Ã Â¦â€¢Ã Â§â€¡Ã Â¦Â¶Ã Â¦Â¬Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(285,57,'Bagherpara Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦ËœÃ Â§â€¡Ã Â¦Â° Ã Â¦ÂªÃ Â¦Â¾Ã Â§Å“'),(286,57,'Jessore Sadar Thana','Ã Â¦Â¯Ã Â¦Â¶Ã Â§â€¹Ã Â¦Â° Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(287,57,'Chaugachha Thana','Ã Â¦Å¡Ã Â§Å’Ã Â¦â€”Ã Â¦Â¾Ã Â¦â€ºÃ Â¦Â¾'),(288,57,'Manirampur Thana','Ã Â¦Â®Ã Â¦Â¨Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â®Ã Â¦ÂªÃ Â§ÂÃ '),(289,57,'Jhikargachha Thana','Ã Â¦ÂÃ Â¦Â¿Ã Â¦â€¢Ã Â¦Â°Ã Â¦â€”Ã Â¦Â¾Ã Â¦â€ºÃ Â¦Â'),(290,57,'Sharsha Thana','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¶Ã Â¦Â¾'),(291,58,'Jhenaidah Sadar Thana','Ã Â¦ÂÃ Â¦Â¿Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â¦Ã Â¦Â¹ Ã Â¦Â¸'),(292,58,'Maheshpur Thana','Ã Â¦Â®Ã Â¦Â¹Ã Â§â€¡Ã Â¦Â¶Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(293,58,'Kaliganj Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â§â‚¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å'),(294,58,'Kotchandpur Thana','Ã Â¦â€¢Ã Â§â€¹Ã Â¦Å¸ Ã Â¦Å¡Ã Â¦Â¾Ã Â¦ÂÃ Â¦Â¦Ã Â¦Â'),(295,58,'Shailkupa Thana','Ã Â¦Â¶Ã Â§Ë†Ã Â¦Â²Ã Â¦â€¢Ã Â§ÂÃ Â¦ÂªÃ Â¦Â¾'),(296,58,'Harinakunda Thana','Ã Â¦Â¹Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¿Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€¢Ã Â§ÂÃ'),(297,59,'Terokhada Thana','Ã Â¦Â¤Ã Â§â€¡Ã Â¦Â°Ã Â§â€¹Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â¦Ã Â¦Â'),(298,59,'Batiaghata Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Å¸Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦ËœÃ Â¦Â¾Ã '),(299,59,'Dacope Thana','Ã Â¦Â¡Ã Â¦Â¾Ã Â¦â€¢Ã Â¦ÂªÃ Â§â€¡'),(300,59,'Dumuria Thana','Ã Â¦Â¡Ã Â§ÂÃ Â¦Â®Ã Â§ÂÃ Â¦Â°Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(301,59,'Dighalia Thana','Ã Â¦Â¦Ã Â¦Â¿Ã Â¦ËœÃ Â¦Â²Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(302,59,'Koyra Thana','Ã Â¦â€¢Ã Â§Å¸Ã Â§Å“Ã Â¦Â¾'),(303,59,'Paikgachha Thana','Ã Â¦ÂªÃ Â¦Â¾Ã Â¦â€¡Ã Â¦â€¢Ã Â¦â€”Ã Â¦Â¾Ã Â¦â€ºÃ Â¦'),(304,59,'Phultala Thana','Ã Â¦Â«Ã Â§ÂÃ Â¦Â²Ã Â¦Â¤Ã Â¦Â²Ã Â¦Â¾'),(305,59,'Rupsa Thana','Ã Â¦Â°Ã Â§â€šÃ Â¦ÂªÃ Â¦Â¸Ã Â¦Â¾'),(306,60,'Kushtia Sadar','Ã Â¦â€¢Ã Â§ÂÃ Â¦Â·Ã Â§ÂÃ Â¦Å¸Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾ '),(307,60,'Kumarkhali','Ã Â¦â€¢Ã Â§ÂÃ Â¦Â®Ã Â¦Â¾Ã Â¦Â°Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â²'),(308,60,'Daulatpur','Ã Â¦Â¦Ã Â§Å’Ã Â¦Â²Ã Â¦Â¤Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(309,60,'Mirpur','Ã Â¦Â®Ã Â¦Â¿Ã Â¦Â°Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(310,60,'Bheramara','Ã Â¦Â­Ã Â§â€¡Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¾'),(311,60,'Khoksa','Ã Â¦â€“Ã Â§â€¹Ã Â¦â€¢Ã Â¦Â¸Ã Â¦Â¾'),(312,61,'Magura Sadar Thana','Ã Â¦Â®Ã Â¦Â¾Ã Â¦â€”Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾ Ã Â¦Â¸Ã Â¦Â¦'),(313,61,'Mohammadpur Thana','Ã Â¦Â®Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â®Ã Â§ÂÃ Â¦Â®Ã Â¦Â¾Ã'),(314,61,'Shalikha Thana','Ã Â¦Â¶Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â¦â€“Ã Â¦Â¾'),(315,61,'Sreepur Thana','Ã Â¦Â¶Ã Â§ÂÃ Â¦Â°Ã Â§â‚¬Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(316,62,'angni Thana','Ã Â¦â€ Ã Â¦â€šÃ Â¦Â¨Ã Â¦Â¿'),(317,62,'Mujib Nagar Thana','Ã Â¦Â®Ã Â§ÂÃ Â¦Å“Ã Â¦Â¿Ã Â¦Â¬ Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(318,62,'Meherpur-S Thana','Ã Â¦Â®Ã Â§â€¡Ã Â¦Â¹Ã Â§â€¡Ã Â¦Â°Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(319,63,'Narail-S Upazilla','Ã Â¦Â¨Ã Â§Å“Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â² Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(320,63,'Lohagara Upazilla','Ã Â¦Â²Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â¾Ã Â¦â€”Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¾'),(321,63,'Kalia Upazilla','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(322,64,'Satkhira Sadar Thana','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â¤Ã Â¦â€¢Ã Â§ÂÃ Â¦Â·Ã Â§â‚¬Ã Â¦Â°'),(323,64,'Assasuni Thana','Ã Â¦â€ Ã Â¦Â¸Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â¶Ã Â§ÂÃ Â¦Â¨Ã Â¦Â¿ '),(324,64,'Debhata Thana','Ã Â¦Â¦Ã Â§â€¡Ã Â¦Â­Ã Â¦Â¾Ã Â¦Å¸Ã Â¦Â¾'),(325,64,'Tala Thana','Ã Â¦Â¤Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¾'),(326,64,'Kalaroa Thana','Ã Â¦â€¢Ã Â¦Â²Ã Â¦Â°Ã Â§â€¹Ã Â§Å¸Ã Â¦Â¾'),(327,64,'Kaliganj Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â§â‚¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å'),(328,64,'Shyamnagar Thana','Ã Â¦Â¶Ã Â§ÂÃ Â¦Â¯Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(329,18,'Adamdighi','Ã Â¦â€ Ã Â¦Â¦Ã Â¦Â®Ã Â¦Â¦Ã Â¦Â¿Ã Â¦ËœÃ Â§â‚¬'),(330,18,'Bogra Sadar','Ã Â¦Â¬Ã Â¦â€”Ã Â§ÂÃ Â§Å“Ã Â¦Â¾ Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(331,18,'Sherpur','Ã Â¦Â¶Ã Â§â€¡Ã Â¦Â°Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(332,18,'Dhunat','Ã Â¦Â§Ã Â§ÂÃ Â¦Â¨Ã Â¦Å¸'),(333,18,'Dhupchanchia','Ã Â¦Â¦Ã Â§ÂÃ Â¦ÂªÃ Â¦Å¡Ã Â¦Â¾Ã Â¦Å¡Ã Â¦Â¿Ã Â§Å¸Ã '),(334,18,'Gabtali','Ã Â¦â€”Ã Â¦Â¾Ã Â¦Â¬Ã Â¦Â¤Ã Â¦Â²Ã Â¦Â¿'),(335,18,'Kahaloo','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â²Ã Â§Â'),(336,18,'Nandigram','Ã Â¦Â¨Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦Â¿Ã Â¦â€”Ã Â§ÂÃ Â¦Â°Ã'),(337,18,'Sahajanpur','Ã Â¦Â¶Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Å“Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â¨Ã '),(338,18,'Sariakandi','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦â€¢Ã Â¦Â¾Ã'),(339,18,'Shibganj','Ã Â¦Â¶Ã Â¦Â¿Ã Â¦Â¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(340,18,'Sonatala','Ã Â¦Â¸Ã Â§â€¹Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â¤Ã Â¦Â²Ã Â¦Â¾'),(341,19,'Joypurhat S','Ã Â¦Å“Ã Â§Å¸Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å¸ Ã'),(342,19,'Akkelpur','Ã Â¦â€ Ã Â¦â€¢Ã Â§ÂÃ Â¦â€¢Ã Â§â€¡Ã Â¦Â²Ã Â¦ÂªÃ Â§'),(343,19,'Kalai','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¾Ã Â¦â€¡'),(344,19,'Khetlal','Ã Â¦â€“Ã Â§â€¡Ã Â¦Â¤Ã Â¦Â²Ã Â¦Â¾Ã Â¦Â²'),(345,19,'Panchbibi','Ã Â¦ÂªÃ Â¦Â¾Ã Â¦ÂÃ Â¦Å¡Ã Â¦Â¬Ã Â¦Â¿Ã Â¦Â¬Ã Â¦Â¿'),(346,20,'Naogaon Sadar Thana','Ã Â¦Â¨Ã Â¦â€œÃ Â¦â€”Ã Â¦Â¾Ã Â¦Â Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â'),(347,20,'Mohadevpur Thana','Ã Â¦Â®Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â¦Ã Â§â€¡Ã Â¦Â¬Ã Â¦ÂªÃ Â§ÂÃ'),(348,20,'Manda Thana','Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦Â¾'),(349,20,'Niamatpur Thana','Ã Â¦Â¨Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¤Ã Â¦ÂªÃ Â§ÂÃ '),(350,20,'Atrai Thana','Ã Â¦â€ Ã Â¦Â¤Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾Ã Â¦â€¡'),(351,20,'Raninagar Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â£Ã Â§â‚¬Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(352,20,'Patnitala Thana','Ã Â¦ÂªÃ Â¦Â¤Ã Â§ÂÃ Â¦Â¨Ã Â§â‚¬Ã Â¦Â¤Ã Â¦Â²Ã Â¦Â¾'),(353,20,'Dhamoirhat Thana','Ã Â¦Â§Ã Â¦Â¾Ã Â¦Â®Ã Â¦â€¡Ã Â¦Â°Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å¸ '),(354,20,'Sapahar Thana','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â°'),(355,20,'Porsha Thana','Ã Â¦ÂªÃ Â§â€¹Ã Â¦Â°Ã Â¦Â¶Ã Â¦Â¾'),(356,20,'Badalgachhi Thana','Ã Â¦Â¬Ã Â¦Â¦Ã Â¦Â²Ã Â¦â€”Ã Â¦Â¾Ã Â¦â€ºÃ Â¦Â¿'),(357,21,'Natore Sadar Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Å¸Ã Â§â€¹Ã Â¦Â° Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(358,21,'Baraigram Thana','Ã Â¦Â¬Ã Â§Å“Ã Â¦Â¾Ã Â¦â€¡Ã Â¦â€”Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾'),(359,21,'Bagatipara Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦â€”Ã Â¦Â¾Ã Â¦Â¤Ã Â¦Â¿Ã Â¦ÂªÃ Â¦Â¾Ã'),(360,21,'Lalpur Thana','Ã Â¦Â²Ã Â¦Â¾Ã Â¦Â²Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(361,21,'Natore Sadar Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Å¸Ã Â§â€¹Ã Â¦Â° Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(362,21,'Baraigram Thana','Ã Â¦Â¬Ã Â§Å“Ã Â¦Â¾Ã Â¦â€¡ Ã Â¦â€”Ã Â§ÂÃ Â¦Â°Ã Â¦Â'),(363,22,'Bholahat Thana','Ã Â¦Â­Ã Â§â€¹Ã Â¦Â²Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å¸'),(364,22,'Gomastapur Thana','Ã Â¦â€”Ã Â§â€¹Ã Â¦Â®Ã Â¦Â¸Ã Â§ÂÃ Â¦Â¤Ã Â¦Â¾Ã Â¦Âª'),(365,22,'Nachole Thana','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Å¡Ã Â§â€¹Ã Â¦Â²'),(366,22,'Nawabganj Sadar Thana','Ã Â¦Â¨Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“ '),(367,22,'Shibganj Thana','Ã Â¦Â¶Ã Â¦Â¿Ã Â¦Â¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(368,23,'Atgharia Thana','Ã Â¦â€ Ã Â¦Å¸Ã Â¦ËœÃ Â¦Â°Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(369,23,'Bera Thana','Ã Â¦Â¬Ã Â§â€¡Ã Â§Å“Ã Â¦Â¾'),(370,23,'Bhangura Thana','Ã Â¦Â­Ã Â¦Â¾Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾'),(371,23,'Chatmohar Thana','Ã Â¦Å¡Ã Â¦Â¾Ã Â¦Å¸Ã Â¦Â®Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â°'),(372,23,'Faridpur Thana','Ã Â¦Â«Ã Â¦Â°Ã Â¦Â¿Ã Â¦Â¦Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(373,23,'Ishwardi Thana','Ã Â¦Ë†Ã Â¦Â¶Ã Â§ÂÃ Â¦Â¬Ã Â¦Â°Ã Â¦Â¦Ã Â§â‚¬'),(374,23,'Pabna Sadar Thana','Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â¬Ã Â¦Â¨Ã Â¦Â¾ Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(375,23,'Santhia Thana','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â¥Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(376,23,'Sujanagar Thana','Ã Â¦Â¸Ã Â§ÂÃ Â¦Å“Ã Â¦Â¾Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(377,24,'Bagha','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦ËœÃ Â¦Â¾'),(378,24,'Bagmara','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦â€”Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¾'),(379,24,'Charghat','Ã Â¦Å¡Ã Â¦Â¾Ã Â¦Â°Ã Â¦ËœÃ Â¦Â¾Ã Â¦Å¸'),(380,24,'Durgapur','Ã Â¦Â¦Ã Â§ÂÃ Â¦Â°Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾Ã Â¦ÂªÃ Â§ÂÃ'),(381,24,'Godagari','Ã Â¦â€”Ã Â§â€¹Ã Â¦Â¦Ã Â¦Â¾Ã Â¦â€”Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â'),(382,24,'Mohanpur','Ã Â¦Â®Ã Â§â€¹Ã Â¦Â¹Ã Â¦Â¨Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(383,24,'Paba','Ã Â¦ÂªÃ Â¦Â¬Ã Â¦Â¾'),(384,24,'Puthia','Ã Â¦ÂªÃ Â§ÂÃ Â¦Â Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(385,24,'Tanore','Ã Â¦Â¤Ã Â¦Â¾Ã Â¦Â¨Ã Â§â€¹Ã Â¦Â°'),(386,25,'Sirajganj Sadar Thana','Ã Â¦Â¸Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¾Ã Â¦Å“Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ'),(387,25,'Belkuchi Thana','Ã Â¦Â¬Ã Â§â€¡Ã Â¦Â²Ã Â¦â€¢Ã Â§ÂÃ Â¦Å¡Ã Â¦Â¿'),(388,25,'Chauhali Thana','Ã Â¦Å¡Ã Â§Å’Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿'),(389,25,'Kamarkhanda Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â°Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â¨'),(390,25,'Kazipur Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Å“Ã Â§â‚¬Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(391,25,'Raiganj Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â§Å¸Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(392,25,'Shahjadpur Thana','Ã Â¦Â¶Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Å“Ã Â¦Â¾Ã Â¦Â¦Ã Â¦ÂªÃ Â§ÂÃ '),(393,25,'Tarash Thana','Ã Â¦Â¤Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â¶'),(394,25,'Ullahpara Thana','Ã Â¦â€°Ã Â¦Â²Ã Â§ÂÃ Â¦Â²Ã Â¦Â¾Ã Â¦ÂªÃ Â¦Â¾Ã Â§Å“Ã'),(395,26,'Birampur Thana','Ã Â¦Â¬Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â®Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(396,26,'Birganj','Ã Â¦Â¬Ã Â§â‚¬Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(397,26,'Biral Thana','Ã Â¦Â¬Ã Â¦Â¿Ã Â§Å“Ã Â¦Â¾Ã Â¦Â²'),(398,26,'Bochaganj Thana','Ã Â¦Â¬Ã Â§â€¹Ã Â¦Å¡Ã Â¦Â¾Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(399,26,'Chirirbandar Thana','Ã Â¦Å¡Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¬Ã Â¦Â¨Ã Â§ÂÃ '),(400,26,'Phulbari Thana','Ã Â¦Â«Ã Â§ÂÃ Â¦Â²Ã Â¦Â¬Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¿'),(401,26,'Ghoraghat Thana','Ã Â¦ËœÃ Â§â€¹Ã Â§Å“Ã Â¦Â¾Ã Â¦ËœÃ Â¦Â¾Ã Â¦Å¸'),(402,26,'Hakimpur Thana','Ã Â¦Â¹Ã Â¦Â¾Ã Â¦â€¢Ã Â¦Â¿Ã Â¦Â®Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(403,26,'Kaharole Thana','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â°Ã Â§â€¹Ã Â¦Â²'),(404,26,'Khansama Thana','Ã Â¦â€“Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾'),(405,26,'Dinajpur Sadar Thana','Ã Â¦Â¦Ã Â¦Â¿Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Å“Ã Â¦ÂªÃ Â§ÂÃ Â¦Â° Ã'),(406,26,'Nawabganj','Ã Â¦Â¨Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(407,26,'Parbatipur Thana','Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â°Ã Â§ÂÃ Â¦Â¬Ã Â¦Â¤Ã Â§â‚¬Ã Â¦ÂªÃ'),(408,27,'Fulchhari','Ã Â¦Â«Ã Â§ÂÃ Â¦Â²Ã Â¦â€ºÃ Â§Å“Ã Â¦Â¿'),(409,27,'Gaibandha sadar','Ã Â¦â€”Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ Â¦Â§'),(410,27,'Gobindaganj','Ã Â¦â€”Ã Â§â€¹Ã Â¦Â¬Ã Â¦Â¿Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦â€'),(411,27,'Palashbari','Ã Â¦ÂªÃ Â¦Â²Ã Â¦Â¾Ã Â¦Â¶Ã Â¦Â¬Ã Â¦Â¾Ã Â§Å“Ã Â§â‚¬'),(412,27,'Sadullapur','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦Â¦Ã Â§ÂÃ Â¦Â²Ã Â§ÂÃ Â¦Â¯Ã Â¦Â¾Ã '),(413,27,'Saghata','Ã Â¦Â¸Ã Â¦Â¾Ã Â¦ËœÃ Â¦Â¾Ã Â¦Å¸Ã Â¦Â¾'),(414,27,'Sundarganj','Ã Â¦Â¸Ã Â§ÂÃ Â¦Â¨Ã Â§ÂÃ Â¦Â¦Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã'),(415,28,'Kurigram Sadar','Ã Â¦â€¢Ã Â§ÂÃ Â§Å“Ã Â¦Â¿Ã Â¦â€”Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾'),(416,28,'Nageshwari','Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€”Ã Â§â€¡Ã Â¦Â¶Ã Â§ÂÃ Â¦Â¬Ã Â¦Â°'),(417,28,'Bhurungamari','Ã Â¦Â­Ã Â§ÂÃ Â¦Â°Ã Â§ÂÃ Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾'),(418,28,'Phulbari','Ã Â¦Â«Ã Â§ÂÃ Â¦Â²Ã Â¦Â¬Ã Â¦Â¾Ã Â§Å“Ã Â¦Â¿'),(419,28,'Rajarhat','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Å¸'),(420,28,'Ulipur','Ã Â¦â€°Ã Â¦Â²Ã Â¦Â¿Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(421,28,'Chilmari','Ã Â¦Å¡Ã Â¦Â¿Ã Â¦Â²Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¿'),(422,28,'Rowmari','Ã Â¦Â°Ã Â¦â€°Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¿'),(423,28,'Char Rajibpur','Ã Â¦Å¡Ã Â¦Â° Ã Â¦Â°Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¿Ã Â¦Â¬Ã Â¦ÂªÃ'),(424,29,'Lalmanirhat Sadar','Ã Â¦Â²Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â®Ã Â¦Â¨Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¹Ã '),(425,29,'Aditmari','Ã Â¦â€ Ã Â¦Â¦Ã Â¦Â¿Ã Â¦Â¤Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¿'),(426,29,'Kaliganj','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â²Ã Â§â‚¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å'),(427,29,'Hatibandha','Ã Â¦Â¹Ã Â¦Â¾Ã Â¦Â¤Ã Â¦Â¿Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ '),(428,29,'Patgram','Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Å¸Ã Â¦â€”Ã Â§ÂÃ Â¦Â°Ã Â¦Â¾Ã Â¦Â®'),(429,30,'Nilphamari Sadar','Ã Â¦Â¨Ã Â§â‚¬Ã Â¦Â²Ã Â¦Â«Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â°Ã'),(430,30,'Saidpur','Ã Â¦Â¸Ã Â§Ë†Ã Â§Å¸Ã Â¦Â¦Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(431,30,'Jaldhaka','Ã Â¦Å“Ã Â¦Â²Ã Â¦Â¢Ã Â¦Â¾Ã Â¦â€¢Ã Â¦Â¾'),(432,30,'Kishoreganj','Ã Â¦â€¢Ã Â¦Â¿Ã Â¦Â¶Ã Â§â€¹Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§Â'),(433,30,'Domar','Ã Â¦Â¡Ã Â§â€¹Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â°'),(434,30,'Dimla','Ã Â¦Â¡Ã Â¦Â¿Ã Â¦Â®Ã Â¦Â²Ã Â¦Â¾'),(435,31,'Panchagarh Sadar','Ã Â¦ÂªÃ Â¦Å¾Ã Â§ÂÃ Â¦Å¡Ã Â¦â€”Ã Â§Å“ Ã Â¦Â¸Ã Â¦Â¦'),(436,31,'Debiganj','Ã Â¦Â¦Ã Â§â€¡Ã Â¦Â¬Ã Â§â‚¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å'),(437,31,'Boda','Ã Â¦Â¬Ã Â§â€¹Ã Â¦Â¦Ã Â¦Â¾'),(438,31,'Atwari','Ã Â¦â€ Ã Â¦Å¸Ã Â§â€¹Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¿'),(439,31,'Tetulia','Ã Â¦Â¤Ã Â§â€¡Ã Â¦Â¤Ã Â§ÂÃ Â¦Â²Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(440,32,'Badarganj','Ã Â¦Â¬Ã Â¦Â¦Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(441,32,'Mithapukur','Ã Â¦Â®Ã Â¦Â¿Ã Â¦Â Ã Â¦Â¾Ã Â¦ÂªÃ Â§ÂÃ Â¦â€¢Ã Â§ÂÃ'),(442,32,'Gangachara','Ã Â¦â€”Ã Â¦â„¢Ã Â§ÂÃ Â¦â€”Ã Â¦Â¾Ã Â¦Å¡Ã Â¦Â°Ã Â¦Â'),(443,32,'Kaunia','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦â€°Ã Â¦Â¨Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾'),(444,32,'Rangpur Sadar','Ã Â¦Â°Ã Â¦â€šÃ Â¦ÂªÃ Â§ÂÃ Â¦Â° Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(445,32,'Pirgachha','Ã Â¦ÂªÃ Â§â‚¬Ã Â¦Â°Ã Â¦â€”Ã Â¦Â¾Ã Â¦â€ºÃ Â¦Â¾'),(446,32,'Pirganj','Ã Â¦ÂªÃ Â§â‚¬Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(447,32,'Taraganj','Ã Â¦Â¤Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¾Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(448,33,'Thakurgaon Sadar Thana','Ã Â¦Â Ã Â¦Â¾Ã Â¦â€¢Ã Â§ÂÃ Â¦Â°Ã Â¦â€”Ã Â¦Â¾Ã Â¦Â'),(449,33,'Pirganj Thana','Ã Â¦ÂªÃ Â§â‚¬Ã Â¦Â°Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(450,33,'Baliadangi Thana','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â¡Ã Â¦Â¾Ã '),(451,33,'Haripur Thana','Ã Â¦Â¹Ã Â¦Â°Ã Â¦Â¿Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(452,33,'Ranisankail Thana','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â£Ã Â§â‚¬Ã Â¦Â¸Ã Â¦â€šÃ Â¦â€¢Ã Â¦â'),(453,51,'Ajmiriganj','Ã Â¦â€ Ã Â¦Å“Ã Â¦Â®Ã Â¦Â¿Ã Â¦Â°Ã Â¦Â¿Ã Â¦â€”Ã Â¦Å¾'),(454,51,'Baniachang','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¿Ã Â§Å¸Ã Â¦Â¾Ã Â¦Å¡Ã Â¦â€š'),(455,51,'Bahubal','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â¹Ã Â§ÂÃ Â¦Â¬Ã Â¦Â²'),(456,51,'Chunarughat','Ã Â¦Å¡Ã Â§ÂÃ Â¦Â¨Ã Â¦Â¾Ã Â¦Â°Ã Â§ÂÃ Â¦ËœÃ Â¦Â¾Ã '),(457,51,'Habiganj Sadar','Ã Â¦Â¹Ã Â¦Â¬Ã Â¦Â¿Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“ Ã Â¦Â¸'),(458,51,'Lakhai','Ã Â¦Â²Ã Â¦Â¾Ã Â¦â€¢Ã Â§ÂÃ Â¦Â·Ã Â¦Â¾Ã Â¦â€¡'),(459,51,'Madhabpur','Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â§Ã Â¦Â¬Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(460,51,'Nabiganj','Ã Â¦Â¨Ã Â¦Â¬Ã Â§â‚¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(461,51,'Shaistagonj Thana','Ã Â¦Â¶Ã Â¦Â¾Ã Â§Å¸Ã Â§â€¡Ã Â¦Â¸Ã Â§ÂÃ Â¦Â¤Ã Â¦Â¾Ã'),(462,52,'Moulvibazar Sadar','Ã Â¦Â®Ã Â§Å’Ã Â¦Â²Ã Â¦Â­Ã Â§â‚¬Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Å“Ã'),(463,52,'Barlekha','Ã Â¦Â¬Ã Â§Å“Ã Â¦Â²Ã Â§â€¡Ã Â¦â€“Ã Â¦Â¾'),(464,52,'Juri','Ã Â¦Å“Ã Â§ÂÃ Â§Å“Ã Â¦Â¿'),(465,52,'Kamalganj','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â²Ã Â¦â€”Ã Â¦Å¾Ã Â§Â'),(466,52,'Kulaura','Ã Â¦â€¢Ã Â§ÂÃ Â¦Â²Ã Â¦Â¾Ã Â¦â€°Ã Â¦Â°Ã Â¦Â¾'),(467,52,'Rajnagar','Ã Â¦Â°Ã Â¦Â¾Ã Â¦Å“Ã Â¦Â¨Ã Â¦â€”Ã Â¦Â°'),(468,52,'Sreemangal','Ã Â¦Â¶Ã Â§ÂÃ Â¦Â°Ã Â§â‚¬Ã Â¦Â®Ã Â¦â„¢Ã Â§ÂÃ Â¦â€'),(469,53,'Bishwamvarpur','Ã Â¦Â¬Ã Â¦Â¿Ã Â¦Â¸Ã Â¦Â¶Ã Â¦Â®Ã Â§ÂÃ Â¦Â­Ã Â¦Â¾Ã '),(470,53,'Chhatak','Ã Â¦â€ºÃ Â¦Â¾Ã Â¦Â¤Ã Â¦â€¢'),(471,53,'Derai','Ã Â¦Â¦Ã Â§â€¡Ã Â§Å“Ã Â¦Â¾Ã Â¦â€¡'),(472,53,'Dharampasha','Ã Â¦Â§Ã Â¦Â°Ã Â¦Â®Ã Â¦ÂªÃ Â¦Â¾Ã Â¦Â¶Ã Â¦Â¾'),(473,53,'Dowarabazar','Ã Â¦Â¦Ã Â§â€¹Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â°Ã Â¦Â¾Ã Â¦Â¬Ã Â¦Â¾Ã'),(474,53,'Jagannathpur','Ã Â¦Å“Ã Â¦â€”Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¨Ã Â¦Â¾Ã Â¦Â¥Ã Â¦ÂªÃ'),(475,53,'Jamalganj','Ã Â¦Å“Ã Â¦Â¾Ã Â¦Â®Ã Â¦Â¾Ã Â¦Â²Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ'),(476,53,'Sulla','Ã Â¦Â¸Ã Â§ÂÃ Â¦Â²Ã Â§ÂÃ Â¦Â²Ã Â¦Â¾'),(477,53,'Sunamganj Sadar','Ã Â¦Â¸Ã Â§ÂÃ Â¦Â¨Ã Â¦Â¾Ã Â¦Â®Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ'),(478,53,'Shanthiganj','Ã Â¦Â¶Ã Â¦Â¾Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¤Ã Â¦Â¿Ã Â¦â€”Ã Â¦Å¾Ã'),(479,53,'Tahirpur','Ã Â¦Â¤Ã Â¦Â¾Ã Â¦Â¹Ã Â¦Â¿Ã Â¦Â°Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(480,54,'Sylhet Sadar','Ã Â¦Â¸Ã Â¦Â¿Ã Â¦Â²Ã Â§â€¡Ã Â¦Å¸ Ã Â¦Â¸Ã Â¦Â¦Ã Â¦Â°'),(481,54,'Beanibazar','Ã Â¦Â¬Ã Â§â€¡Ã Â§Å¸Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¿Ã Â¦Â¬Ã Â¦Â¾Ã'),(482,54,'Bishwanath','Ã Â¦Â¬Ã Â¦Â¿Ã Â¦Â¶Ã Â§ÂÃ Â¦Â¬Ã Â¦Â¨Ã Â¦Â¾Ã Â¦Â¥'),(483,54,'Dakshin Surma Thana','Ã Â¦Â¦Ã Â¦â€¢Ã Â§ÂÃ Â¦Â·Ã Â¦Â¿Ã Â¦Â£ Ã Â¦Â¸Ã Â§Â'),(484,54,'Balaganj','Ã Â¦Â¬Ã Â¦Â¾Ã Â¦Â²Ã Â¦Â¾Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(485,54,'Companiganj','Ã Â¦â€¢Ã Â§â€¹Ã Â¦Â®Ã Â§ÂÃ Â¦ÂªÃ Â¦Â¾Ã Â¦Â¨Ã Â¦Â¿'),(486,54,'Fenchuganj','Ã Â¦Â«Ã Â§â€¡Ã Â¦Å¾Ã Â§ÂÃ Â¦Å¡Ã Â§ÂÃ Â¦â€”Ã Â¦Å¾'),(487,54,'Golapganj','Ã Â¦â€”Ã Â§â€¹Ã Â¦Â²Ã Â¦Â¾Ã Â¦ÂªÃ Â¦â€”Ã Â¦Å¾Ã Â§Â'),(488,54,'Gowainghat','Ã Â¦â€”Ã Â§â€¹Ã Â§Å¸Ã Â¦Â¾Ã Â¦â€¡Ã Â¦Â¨Ã Â¦ËœÃ Â¦Â'),(489,54,'Jaintiapur','Ã Â¦Å“Ã Â§Å¸Ã Â¦Â¨Ã Â§ÂÃ Â¦Â¤Ã Â¦ÂªÃ Â§ÂÃ Â¦Â°'),(490,54,'Kanaighat','Ã Â¦â€¢Ã Â¦Â¾Ã Â¦Â¨Ã Â¦Â¾Ã Â¦â€¡Ã Â¦ËœÃ Â¦Â¾Ã Â¦Å¸'),(491,54,'Zakiganj','Ã Â¦Å“Ã Â¦Â¾Ã Â¦â€¢Ã Â¦Â¿Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(492,54,'Nobigonj','Ã Â¦Â¨Ã Â¦Â¬Ã Â§â‚¬Ã Â¦â€”Ã Â¦Å¾Ã Â§ÂÃ Â¦Å“'),(493,21,'Singra Thana','?????');
/*!40000 ALTER TABLE `thana` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trades`
--

DROP TABLE IF EXISTS `trades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `trades` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) DEFAULT NULL,
  `type` enum('1','2') NOT NULL COMMENT '1 => trade 1 , 2 => trade 2',
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '1 => active , 2 => inactive',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trades`
--

LOCK TABLES `trades` WRITE;
/*!40000 ALTER TABLE `trades` DISABLE KEYS */;
INSERT INTO `trades` VALUES (1,'OPR (AD)',NULL,'1',1,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:50',1),(2,'OPR (Locating)',NULL,'1',2,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:02',1),(3,'TA (Field)',NULL,'1',3,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:02',1),(4,'TA (Locating)',NULL,'1',4,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:02',1),(5,'DC (U)',NULL,'1',5,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:02',1),(6,'DMT',NULL,'1',6,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:02',1),(7,'GNR (Field)',NULL,'1',7,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:02',1),(8,'GNR (AD)',NULL,'1',8,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:02',1),(9,'CLK',NULL,'1',9,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:02',1),(10,'Cook (U)','কুক (ইউ)','2',10,'1','2019-06-22 22:27:15',1,'2024-09-02 12:24:02',1),(11,'Cook (Mess)','কুক (মেস)','2',11,'1','2019-06-22 22:30:40',1,'2024-09-12 12:15:57',1),(12,'ENBR',NULL,'2',12,'1','2019-06-22 22:30:40',1,'2024-09-02 12:24:02',1),(13,'Brassband','ব্রাসবেন্ড','2',13,'1','2019-06-22 22:30:40',1,'2024-09-02 12:24:02',1),(14,'Tailor',NULL,'2',14,'1','2019-07-12 08:23:53',1,'2024-09-02 12:24:02',1),(15,'Carpenter',NULL,'2',15,'1','2019-07-12 08:23:53',1,'2024-09-02 12:24:02',1);
/*!40000 ALTER TABLE `trades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `training_year`
--

DROP TABLE IF EXISTS `training_year`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `training_year` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `year` year(4) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('0','1','2') NOT NULL DEFAULT '0' COMMENT '''0 ''=  Not Initiated  ''1'' =''Active'', ''2''=''Closed''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_year`
--

LOCK TABLES `training_year` WRITE;
/*!40000 ALTER TABLE `training_year` DISABLE KEYS */;
INSERT INTO `training_year` VALUES (1,'TY 2024',2024,'2024-01-01','2024-12-31','1','2024-09-12 11:53:29',1,'2024-09-12 11:54:26',1);
/*!40000 ALTER TABLE `training_year` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `unit`
--

DROP TABLE IF EXISTS `unit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `unit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `unit`
--

LOCK TABLES `unit` WRITE;
/*!40000 ALTER TABLE `unit` DISABLE KEYS */;
INSERT INTO `unit` VALUES (1,'55 Infantry Division',1,'1','2020-10-13 07:03:38',1,'2020-11-17 10:15:14',1),(3,'56 Infantry Division',2,'1','2020-10-15 12:46:11',1,'2020-11-17 10:15:28',1),(5,'57 Infantry Division',3,'1','2020-11-09 12:42:51',1,'2020-11-17 10:15:37',1),(6,'58 Infantry Division',4,'1','2020-11-09 12:43:21',1,'2020-11-17 10:15:47',1),(7,'40 Artillery Division',5,'1','2020-11-09 12:44:34',1,'2020-11-17 10:15:56',1),(8,'41 Artillery Division',6,'1','2020-11-09 12:44:49',1,'2020-11-17 10:16:08',1),(9,'42 Artillery Division',7,'1','2020-11-09 12:45:04',1,'2020-11-17 10:16:17',1),(10,'43 Artillery Division',8,'1','2020-11-09 12:45:26',1,'2020-11-17 10:16:25',1),(11,'BANASMU-6',9,'1','2020-12-30 12:56:09',1,'2020-12-30 12:56:09',1),(12,'Dte Rect, Air HQ',10,'1','2020-12-30 13:19:08',1,'2020-12-30 13:19:08',1),(13,'Trg Wg',11,'1','2020-12-30 13:19:46',1,'2020-12-30 13:19:46',1),(14,'15 Sqn BAF',12,'1','2020-12-30 13:20:04',1,'2020-12-30 13:20:04',1),(15,'11 Sqn BAF',13,'1','2020-12-30 13:20:17',1,'2020-12-30 13:20:17',1),(16,'Dte FS, Air HQ',14,'1','2020-12-30 13:20:30',1,'2020-12-30 13:20:30',1),(17,'35 Sqn BAF (Att)',15,'1','2020-12-30 13:20:46',1,'2020-12-30 13:20:46',1),(18,'35 Sqn BAF',16,'1','2020-12-30 13:21:15',1,'2020-12-30 13:21:15',1),(19,'5 Sqn BAF',17,'1','2020-12-30 13:21:33',1,'2020-12-30 13:21:33',1),(22,'Test Unit',18,'1','2023-12-21 05:42:20',1,'2023-12-21 05:42:21',1);
/*!40000 ALTER TABLE `unit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_group`
--

DROP TABLE IF EXISTS `user_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_group`
--

LOCK TABLES `user_group` WRITE;
/*!40000 ALTER TABLE `user_group` DISABLE KEYS */;
INSERT INTO `user_group` VALUES (1,'Observer',1),(2,'Super Administrator',2),(3,'CI',3),(4,'SI',4),(5,'Bty Comd',5),(6,'Rect OIC',6),(7,'Br OIC',7),(8,'Batch NCO/Sick NCO',8);
/*!40000 ALTER TABLE `user_group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `group_id` int(10) NOT NULL DEFAULT 0,
  `center_id` int(11) DEFAULT NULL,
  `rank_id` int(11) DEFAULT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `personal_no` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `official_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `photo` text DEFAULT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1''=''active'' , ''2''= ''inactive''',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_id`),
  KEY `center_id` (`center_id`),
  KEY `rank_id` (`rank_id`),
  KEY `appointment_id` (`appointment_id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,2,1,8,34,'8760','Tawhidur Rahman','Maj Tawhidur','superadmin','$2y$10$mGBaYk0wSi4ZOJI8s8bMj.gbTJhvrjVN2Z0FQVBEzM7W9dcEPpZ/m',NULL,'01756167187','66ddaaa2dfeb8_1.jpg','1','cdoFXz6ixqZ6PrC43K5kq640AZZzHpTMBXiAjqkmQVXwnJfrBdVi2f70kJjD','2018-03-29 05:44:05',3,'2024-09-08 19:48:05',1),(2,1,1,5,7,'12315','Acns Observer','Observer','observer','$2y$10$JjMGHrdShfHCKL5wtH7JV.mmIT7MywJhRdEMtdY7lvcaNn6DmarhS',NULL,NULL,'','1',NULL,'2024-07-28 15:57:56',1,'2024-07-28 15:57:56',1),(3,7,1,10,21,'2154564','PT Branch OIC','PT OIC','ptbroic','$2y$10$etuTR7gsHkwW7i28b4L5VO3OWzYD60kEWTZ2nPX/6.21azxxMbceG',NULL,NULL,'','1',NULL,'2024-07-30 13:44:01',1,'2024-07-30 13:44:01',1),(4,6,1,8,21,'54253453','Rect OIC','Rect OIC','rectoic','$2y$10$ZIq7c4OV423BqcPESKXXaOyCIwEj/oYUIwJz7YITy.nI.ICAlg6f2',NULL,NULL,'','1',NULL,'2024-07-30 13:53:24',1,'2024-07-30 13:53:24',1),(5,7,1,11,21,'32121521','Drill Branch OIC','Drill Oic','drilloic','$2y$10$kuGtK0/seM5pG76yz6YanOGr0jvvCAaydvfwaMNrE00yqh6tax6Cq',NULL,NULL,'','1',NULL,'2024-07-31 13:58:33',1,'2024-07-31 13:58:33',1),(6,7,1,11,21,'5444455','Firing Branch Oic','Frining Oic','firingoic','$2y$10$egRxs2hkRXaXWaSsldcj6u8WNiwSSB9UCd9vnPh8xScSo5HwUGntm',NULL,NULL,'','1',NULL,'2024-07-31 14:07:52',1,'2024-07-31 14:07:52',1),(7,7,1,10,21,'565544584','Wpn Trg Branch Oic','Wpn Oic','wpntrgoic','$2y$10$Basyo3pOhyFKzMcaOP4TeOzIpD8zjaLnLxwAJVNoFfxhTOyFapuh2',NULL,NULL,'','1',NULL,'2024-07-31 14:11:20',1,'2024-07-31 14:11:20',1),(8,7,1,11,28,'564564564','TAC Branch Oic','Tac Oic','tacoic','$2y$10$QS0MbRrOZTn/M/haIQ6GruzdkP60s/5uqbR93pxuSgWKtN99Dvgq.',NULL,NULL,'','1',NULL,'2024-07-31 14:12:38',1,'2024-07-31 14:12:38',1),(9,7,1,11,21,'6455','GMT Branch Oic','GMT Oic','gmtoic','$2y$10$njtOMMj9vA.o1OVVJoskVOpDsEkc5xFuvFcWX07hIjbFyJvH1HfCS',NULL,NULL,'','1',NULL,'2024-07-31 14:29:00',1,'2024-07-31 14:29:00',1),(10,7,1,11,28,'251251','Education Branch Oic','Education Oic','educationoic','$2y$10$4dltRbQL4lrtTK.AgNOnq.5InQLC5ZamA0MvNn6eaIEqshj6v/edC',NULL,NULL,'','1',NULL,'2024-07-31 14:35:54',1,'2024-07-31 14:35:54',1),(11,7,NULL,8,17,'7538','Md. Reazul Haque Bhuian','Reaz','BMROIC','$2y$10$Xx8C9gRRwc7X3zrc.7LRJe8WLD6tLT3q77v8RU7CAhtbTvtzqZ3TW',NULL,NULL,'','1',NULL,'2024-09-13 16:10:25',1,'2024-09-13 16:10:25',1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-09-22 16:15:52
