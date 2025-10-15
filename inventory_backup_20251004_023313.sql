-- MySQL dump 10.13  Distrib 8.0.43, for Linux (x86_64)
--
-- Host: localhost    Database: emraay_inventory
-- ------------------------------------------------------
-- Server version	8.0.43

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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab','i:1;',1759557058),('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer','i:1759557058;',1759557058);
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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#3B82F6',
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_is_active_sort_order_index` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Batteries','batteries','Automotive and industrial batteries','#EF4444','fas fa-battery-full',1,1,'2025-08-16 05:36:35','2025-08-16 05:36:35'),(2,'Tires','tires','Car and truck tires','#10B981','fas fa-circle',1,2,'2025-08-16 05:36:35','2025-08-16 05:36:35'),(3,'Oil & Lubricants','oil-lubricants','Engine oils and lubricants','#F59E0B','fas fa-oil-can',1,3,'2025-08-16 05:36:35','2025-08-16 05:36:35'),(4,'Filters','filters','Air, oil, and fuel filters','#8B5CF6','fas fa-filter',1,4,'2025-08-16 05:36:35','2025-08-16 05:36:35'),(5,'Brake Parts','brake-parts','Brake pads, rotors, and components','#EC4899','fas fa-stop-circle',1,5,'2025-08-16 05:36:35','2025-08-16 05:36:35'),(7,'Mechanical Work','mechanical-work','Mechanical Works Category','#000000',NULL,1,0,'2025-09-10 22:55:03','2025-09-10 22:58:07');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nigeria',
  `customer_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'retail',
  `credit_limit` decimal(10,2) NOT NULL DEFAULT '0.00',
  `balance` decimal(10,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_email_unique` (`email`),
  KEY `customers_customer_type_is_active_index` (`customer_type`,`is_active`),
  KEY `customers_email_is_active_index` (`email`,`is_active`),
  KEY `customers_phone_is_active_index` (`phone`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,'John Doe','john.doe@example.com','+2348012345678','123 Main Street','Lagos','Lagos','100001','Nigeria','retail',50000.00,0.00,1,'Regular customer, prefers cash payments','2025-08-16 05:36:35','2025-08-16 05:36:35'),(2,'ABC Transport Company','info@abctransport.com','+2348098765432','456 Industrial Avenue','Port Harcourt','Rivers','500001','Nigeria','corporate',500000.00,0.00,1,'Corporate client, bulk orders, 30-day payment terms','2025-08-16 05:36:35','2025-08-16 05:36:35'),(3,'Sarah Johnson','sarah.j@example.com','+2348076543210','789 Oak Road','Abuja','FCT','900001','Nigeria','retail',25000.00,0.00,1,'New customer, interested in battery products','2025-08-16 05:36:35','2025-08-16 05:36:35'),(4,'XYZ Auto Parts','sales@xyzautoparts.com','+2348054321098','321 Business District','Kano','Kano','700001','Nigeria','wholesale',200000.00,0.00,1,'Wholesale distributor, monthly orders','2025-08-16 05:36:35','2025-08-16 05:36:35'),(5,'Olufolade Okin','olufolade@aol.com','+2345545454','Ketu Roundabout','Kosofe','Lagos','90001','Nigeria','retail',5000.00,0.00,1,'He wants to use the loyalty app','2025-08-22 21:32:07','2025-08-22 21:32:07'),(6,'Saheed Amedu','saheed@yahoo.com','4366633345','69 Eastern avenue Brampton','Brampton','Ontario','L6X 2T2','Nigeria','retail',0.00,0.00,1,NULL,'2025-09-10 23:10:44','2025-09-10 23:10:44');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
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
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
-- Table structure for table `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoice_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `tax_rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(15,2) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_items_product_id_foreign` (`product_id`),
  KEY `invoice_items_invoice_id_product_id_index` (`invoice_id`,`product_id`),
  CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoice_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_items`
--

LOCK TABLES `invoice_items` WRITE;
/*!40000 ALTER TABLE `invoice_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `invoice_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `status` enum('draft','sent','paid','overdue','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `invoice_date` date NOT NULL,
  `due_date` date NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(15,2) NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `terms` text COLLATE utf8mb4_unicode_ci,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_date` date DEFAULT NULL,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `reference_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  KEY `invoices_status_due_date_index` (`status`,`due_date`),
  KEY `invoices_customer_id_status_index` (`customer_id`,`status`),
  CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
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
  `attempts` tinyint unsigned NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_08_15_044921_create_categories_table',1),(5,'2025_08_15_044930_create_products_table',1),(6,'2025_08_15_044945_create_customers_table',1),(7,'2025_08_15_045018_create_sales_table',1),(8,'2025_08_15_045025_create_sale_items_table',1),(9,'2025_08_15_045032_create_payments_table',1),(10,'2025_08_15_045044_create_serial_numbers_table',1),(11,'2025_08_15_221655_create_roles_table',2),(12,'2025_08_15_221702_create_permissions_table',2),(13,'2025_08_15_221711_create_role_user_table',2),(14,'2025_08_15_221716_create_permission_role_table',2),(15,'2025_08_15_221822_add_rbac_fields_to_users_table',2),(16,'2025_08_16_070331_create_invoices_table',2),(17,'2025_08_16_070358_create_invoice_items_table',2),(18,'2025_01_27_000000_create_product_batches_table',3),(19,'2025_09_08_224339_rename_selling_price_to_suggested_price_in_products_table',3),(20,'2025_09_09_005447_add_suggested_price_to_sale_items_table',3),(21,'2025_09_14_045106_make_sku_nullable_in_products_table',4),(22,'2025_09_19_173131_make_sale_items_fields_nullable',5),(23,'2025_01_19_120000_make_products_fields_nullable_for_battery_store',6);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint unsigned NOT NULL,
  `payment_method` enum('cash','card','bank_transfer','mobile_money') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `payment_date` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_sale_id_payment_method_index` (`sale_id`,`payment_method`),
  KEY `payments_payment_method_payment_date_index` (`payment_method`,`payment_date`),
  CONSTRAINT `payments_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,7,'cash',15000.00,NULL,NULL,'2025-09-19 19:56:40','2025-09-19 19:56:40','2025-09-19 19:56:40'),(2,7,'card',55000.00,NULL,NULL,'2025-09-19 19:56:40','2025-09-19 19:56:40','2025-09-19 19:56:40'),(3,7,'bank_transfer',5000.00,NULL,NULL,'2025-09-19 19:56:40','2025-09-19 19:56:40','2025-09-19 19:56:40'),(4,8,'cash',3000.00,NULL,NULL,'2025-09-19 19:57:27','2025-09-19 19:57:27','2025-09-19 19:57:27'),(5,8,'card',2000.00,NULL,NULL,'2025-09-19 19:57:27','2025-09-19 19:57:27','2025-09-19 19:57:27'),(6,8,'bank_transfer',20000.00,NULL,NULL,'2025-09-19 19:57:27','2025-09-19 19:57:27','2025-09-19 19:57:27');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_role`
--

DROP TABLE IF EXISTS `permission_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_role` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permission_role_permission_id_role_id_unique` (`permission_id`,`role_id`),
  KEY `permission_role_role_id_foreign` (`role_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_role`
--

LOCK TABLES `permission_role` WRITE;
/*!40000 ALTER TABLE `permission_role` DISABLE KEYS */;
INSERT INTO `permission_role` VALUES (1,1,1,NULL,NULL),(2,2,1,NULL,NULL),(3,3,1,NULL,NULL),(4,4,1,NULL,NULL),(5,5,1,NULL,NULL),(6,6,1,NULL,NULL),(7,7,1,NULL,NULL),(8,8,1,NULL,NULL),(9,9,1,NULL,NULL),(10,10,1,NULL,NULL),(11,11,1,NULL,NULL),(12,12,1,NULL,NULL),(13,13,1,NULL,NULL),(14,14,1,NULL,NULL),(15,15,1,NULL,NULL),(16,16,1,NULL,NULL),(17,17,1,NULL,NULL),(18,18,1,NULL,NULL),(19,19,1,NULL,NULL),(20,20,1,NULL,NULL),(21,21,1,NULL,NULL),(22,22,1,NULL,NULL),(23,23,1,NULL,NULL),(24,24,1,NULL,NULL),(25,25,1,NULL,NULL),(26,26,1,NULL,NULL),(27,27,1,NULL,NULL),(28,28,1,NULL,NULL),(29,29,1,NULL,NULL),(30,30,1,NULL,NULL),(31,31,1,NULL,NULL),(32,32,1,NULL,NULL),(33,33,1,NULL,NULL),(34,34,1,NULL,NULL),(35,35,1,NULL,NULL),(36,36,1,NULL,NULL),(37,37,1,NULL,NULL),(38,38,1,NULL,NULL),(39,39,1,NULL,NULL),(40,40,1,NULL,NULL),(41,41,1,NULL,NULL),(42,1,2,NULL,NULL),(43,2,2,NULL,NULL),(44,3,2,NULL,NULL),(45,4,2,NULL,NULL),(46,5,2,NULL,NULL),(47,6,2,NULL,NULL),(48,7,2,NULL,NULL),(49,8,2,NULL,NULL),(50,9,2,NULL,NULL),(51,10,2,NULL,NULL),(52,11,2,NULL,NULL),(53,12,2,NULL,NULL),(54,13,2,NULL,NULL),(55,14,2,NULL,NULL),(56,15,2,NULL,NULL),(57,16,2,NULL,NULL),(58,17,2,NULL,NULL),(59,18,2,NULL,NULL),(60,19,2,NULL,NULL),(61,20,2,NULL,NULL),(62,21,2,NULL,NULL),(63,22,2,NULL,NULL),(64,23,2,NULL,NULL),(65,24,2,NULL,NULL),(66,25,2,NULL,NULL),(67,26,2,NULL,NULL),(68,27,2,NULL,NULL),(69,28,2,NULL,NULL),(70,29,2,NULL,NULL),(71,30,2,NULL,NULL),(72,31,2,NULL,NULL),(73,32,2,NULL,NULL),(74,33,2,NULL,NULL),(75,34,2,NULL,NULL),(76,35,2,NULL,NULL),(77,36,2,NULL,NULL),(78,37,2,NULL,NULL),(79,38,2,NULL,NULL),(80,39,2,NULL,NULL),(81,40,2,NULL,NULL),(82,41,2,NULL,NULL);
/*!40000 ALTER TABLE `permission_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `module` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'view_dashboard','View Dashboard','Access to view dashboard and statistics','dashboard','2025-09-09 07:18:19','2025-09-09 07:18:19'),(2,'view_products','View Products','View product list and details','products','2025-09-09 07:18:19','2025-09-09 07:18:19'),(3,'create_products','Create Products','Create new products','products','2025-09-09 07:18:19','2025-09-09 07:18:19'),(4,'edit_products','Edit Products','Modify existing products','products','2025-09-09 07:18:19','2025-09-09 07:18:19'),(5,'delete_products','Delete Products','Remove products from system','products','2025-09-09 07:18:19','2025-09-09 07:18:19'),(6,'view_categories','View Categories','View category list and details','categories','2025-09-09 07:18:19','2025-09-09 07:18:19'),(7,'create_categories','Create Categories','Create new categories','categories','2025-09-09 07:18:19','2025-09-09 07:18:19'),(8,'edit_categories','Edit Categories','Modify existing categories','categories','2025-09-09 07:18:19','2025-09-09 07:18:19'),(9,'delete_categories','Delete Categories','Remove categories from system','categories','2025-09-09 07:18:19','2025-09-09 07:18:19'),(10,'view_customers','View Customers','View customer list and details','customers','2025-09-09 07:18:19','2025-09-09 07:18:19'),(11,'create_customers','Create Customers','Create new customers','customers','2025-09-09 07:18:19','2025-09-09 07:18:19'),(12,'edit_customers','Edit Customers','Modify existing customers','customers','2025-09-09 07:18:19','2025-09-09 07:18:19'),(13,'delete_customers','Delete Customers','Remove customers from system','customers','2025-09-09 07:18:19','2025-09-09 07:18:19'),(14,'access_pos','Access POS','Access to Point of Sale system','pos','2025-09-09 07:18:19','2025-09-09 07:18:19'),(15,'create_sales','Create Sales','Create new sales transactions','pos','2025-09-09 07:18:19','2025-09-09 07:18:19'),(16,'void_sales','Void Sales','Cancel or void sales transactions','pos','2025-09-09 07:18:19','2025-09-09 07:18:19'),(17,'view_sales','View Sales','View sales history and reports','sales','2025-09-09 07:18:19','2025-09-09 07:18:19'),(18,'edit_sales','Edit Sales','Modify existing sales records','sales','2025-09-09 07:18:19','2025-09-09 07:18:19'),(19,'delete_sales','Delete Sales','Remove sales records','sales','2025-09-09 07:18:19','2025-09-09 07:18:19'),(20,'view_invoices','View Invoices','View invoice list and details','invoices','2025-09-09 07:18:19','2025-09-09 07:18:19'),(21,'create_invoices','Create Invoices','Create new invoices','invoices','2025-09-09 07:18:19','2025-09-09 07:18:19'),(22,'edit_invoices','Edit Invoices','Modify existing invoices','invoices','2025-09-09 07:18:19','2025-09-09 07:18:19'),(23,'delete_invoices','Delete Invoices','Remove invoices from system','invoices','2025-09-09 07:18:19','2025-09-09 07:18:19'),(24,'send_invoices','Send Invoices','Send invoices to customers','invoices','2025-09-09 07:18:19','2025-09-09 07:18:19'),(25,'mark_paid','Mark as Paid','Mark invoices as paid','invoices','2025-09-09 07:18:19','2025-09-09 07:18:19'),(26,'view_users','View Users','View user list and details','users','2025-09-09 07:18:19','2025-09-09 07:18:19'),(27,'create_users','Create Users','Create new user accounts','users','2025-09-09 07:18:19','2025-09-09 07:18:19'),(28,'edit_users','Edit Users','Modify user accounts','users','2025-09-09 07:18:19','2025-09-09 07:18:19'),(29,'delete_users','Delete Users','Remove user accounts','users','2025-09-09 07:18:19','2025-09-09 07:18:19'),(30,'manage_roles','Manage Roles','Create, edit, and delete user roles','roles','2025-09-09 07:18:19','2025-09-09 07:18:19'),(31,'assign_roles','Assign Roles','Assign roles to users','roles','2025-09-09 07:18:19','2025-09-09 07:18:19'),(32,'view_stock','View Stock','View stock levels and inventory','stock','2025-09-09 07:18:19','2025-09-09 07:18:19'),(33,'receive_stock','Receive Stock','Receive new stock and create batches','stock','2025-09-09 07:18:19','2025-09-09 07:18:19'),(34,'manage_batches','Manage Batches','Manage product batches and inventory','stock','2025-09-09 07:18:19','2025-09-09 07:18:19'),(35,'update_suggested_prices','Update Suggested Prices','Update suggested selling prices','stock','2025-09-09 07:18:19','2025-09-09 07:18:19'),(36,'view_revenue','View Revenue','Access to revenue and profit dashboard','revenue','2025-09-09 07:18:19','2025-09-09 07:18:19'),(37,'export_revenue','Export Revenue Data','Export revenue and profit data','revenue','2025-09-09 07:18:19','2025-09-09 07:18:19'),(38,'manage_pricing','Manage Pricing','Manage product pricing and negotiations','revenue','2025-09-09 07:18:19','2025-09-09 07:18:19'),(39,'view_reports','View Reports','Access to system reports and analytics','reports','2025-09-09 07:18:19','2025-09-09 07:18:19'),(40,'export_data','Export Data','Export data to various formats','reports','2025-09-09 07:18:19','2025-09-09 07:18:19'),(41,'system_settings','System Settings','Access to system configuration','settings','2025-09-09 07:18:19','2025-09-09 07:18:19');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_batches`
--

DROP TABLE IF EXISTS `product_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_batches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `batch_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `quantity_received` int NOT NULL,
  `quantity_remaining` int NOT NULL DEFAULT '0',
  `received_date` date NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `supplier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_batches_product_id_is_active_index` (`product_id`,`is_active`),
  KEY `product_batches_received_date_index` (`received_date`),
  KEY `product_batches_batch_number_index` (`batch_number`),
  CONSTRAINT `product_batches_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_batches`
--

LOCK TABLES `product_batches` WRITE;
/*!40000 ALTER TABLE `product_batches` DISABLE KEYS */;
INSERT INTO `product_batches` VALUES (1,3,'BATCH-68C2041F5CABD',13000.00,15,15,'2025-09-10',NULL,NULL,NULL,'New inventory',1,'2025-09-10 23:05:03','2025-09-10 23:05:03'),(2,6,'BATCH-68C238A568E18',220000.00,17,17,'2025-09-11',NULL,NULL,NULL,NULL,1,'2025-09-11 02:49:09','2025-09-11 02:49:09'),(3,24,'BATCH-68D75F5C996D3',250000.00,22,22,'2025-09-27',NULL,NULL,NULL,NULL,1,'2025-09-27 03:51:56','2025-09-27 03:51:56'),(4,25,'BATCH-68D76B64E0F6C',220000.00,1000,1000,'2025-09-27',NULL,NULL,NULL,NULL,1,'2025-09-27 04:43:16','2025-09-27 04:43:16'),(5,28,'BATCH-68DB17EC4E06D',45000.00,34,34,'2025-09-29','2025-09-30',NULL,NULL,'Sale at current price',1,'2025-09-29 23:36:12','2025-09-29 23:36:12'),(6,29,'BATCH-68DE9B241B1DE',160000.00,100,100,'2025-10-02',NULL,NULL,NULL,'More requests',1,'2025-10-02 15:32:52','2025-10-02 15:32:52');
/*!40000 ALTER TABLE `product_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `cost_price` decimal(10,2) NOT NULL,
  `suggested_price` decimal(10,2) NOT NULL,
  `wholesale_price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int NOT NULL DEFAULT '0',
  `min_stock_level` int NOT NULL DEFAULT '5',
  `unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requires_serial` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `specifications` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_is_active_index` (`category_id`,`is_active`),
  KEY `products_sku_is_active_index` (`sku`,`is_active`),
  KEY `products_stock_quantity_min_stock_level_index` (`stock_quantity`,`min_stock_level`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'12V Car Battery 60Ah','BAT-001','High-performance 12V car battery with 60Ah capacity',15000.00,25000.00,20000.00,24,5,'piece',NULL,NULL,1,1,'{\"brand\": \"Premium Auto\", \"voltage\": \"12V\", \"capacity\": \"60Ah\", \"warranty\": \"18 months\"}','2025-08-16 05:36:35','2025-09-19 19:57:27'),(2,1,'Truck Battery 24V 200Ah','BAT-002','Heavy-duty truck battery for commercial vehicles',45000.00,75000.00,60000.00,7,3,'piece',NULL,NULL,1,1,'{\"brand\": \"Heavy Duty Pro\", \"voltage\": \"24V\", \"capacity\": \"200Ah\", \"warranty\": \"24 months\"}','2025-08-16 05:36:35','2025-09-19 19:56:40'),(3,2,'Car Tire 205/55R16','TIR-001','All-season car tire with excellent grip',13000.00,18000.00,15000.00,55,10,'piece',NULL,NULL,0,1,'{\"size\": \"205/55R16\", \"type\": \"All-season\", \"brand\": \"RoadMaster\", \"tread_depth\": \"8mm\"}','2025-08-16 05:36:35','2025-09-10 23:05:03'),(4,3,'Engine Oil 5W-30 4L','OIL-001','Synthetic engine oil for modern engines',2500.00,4000.00,3200.00,60,15,'bottle',NULL,NULL,0,1,'{\"type\": \"Synthetic\", \"brand\": \"EnginePro\", \"volume\": \"4L\", \"viscosity\": \"5W-30\"}','2025-08-16 05:36:35','2025-08-16 05:36:35'),(5,4,'Air Filter Premium','FIL-001','High-quality air filter for better engine performance',800.00,1500.00,1200.00,100,20,'piece',NULL,NULL,0,1,'{\"type\": \"Air Filter\", \"brand\": \"FilterMax\", \"material\": \"Premium Paper\", \"compatibility\": \"Universal\"}','2025-08-16 05:36:35','2025-08-16 05:36:35'),(6,1,'Trailer 98V Battery','BAT-TRA-002','Trailer Battery',220000.00,300000.00,250000.00,22,5,'piece',NULL,NULL,0,1,NULL,'2025-08-22 21:19:43','2025-09-11 02:49:09'),(7,3,'Total Engine Oil','TOT-001','Total Engine Oil',70.00,90.00,80.00,20,5,'piece','3077208651',NULL,1,1,NULL,'2025-08-23 00:10:17','2025-08-23 00:10:17'),(8,1,'VISCA 100AH BATTERY',NULL,'High capacity 100AH battery for heavy vehicles',65000.00,80000.00,NULL,15,3,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(9,1,'VISCA 80AH L Exe European Standard Batt',NULL,'European standard 80AH battery with L terminal',68000.00,85000.00,NULL,12,3,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(10,1,'VISCA 75AH EXE European Standard Battery',NULL,'European standard 75AH battery with EXE terminal',62000.00,78000.00,NULL,18,5,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(11,1,'VISCA 75AH FLAT BATTERY',NULL,'Flat terminal 75AH battery for modern vehicles',46000.00,58000.00,NULL,20,5,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(12,1,'SOLITE 100AH',NULL,'Premium 100AH battery for commercial use',100000.00,125000.00,NULL,8,2,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(13,1,'SOLITE 75Ah',NULL,'High-quality 75AH battery for cars and SUVs',72000.00,90000.00,NULL,25,5,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(14,1,'SOLITE 62AH BATT',NULL,'Reliable 62AH battery for compact cars',49000.00,62000.00,NULL,10,3,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(15,1,'RUN ALL 90AH BATTERY',NULL,'Durable 90AH battery for mid-size vehicles',56000.00,70000.00,NULL,14,3,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(16,1,'RUN-ALL 75AH BATTERY',NULL,'Popular 75AH battery with excellent performance',39500.00,49500.00,NULL,35,8,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(17,1,'RUN ALL 45AH L BATTERY',NULL,'Compact 45AH battery for small cars',32000.00,40000.00,NULL,12,3,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(18,1,'COOL TIGER 75AH BATTERY',NULL,'Premium 75AH battery with advanced cooling technology',39500.00,49500.00,NULL,22,5,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(19,1,'KINGLION 75 AH BATTERY',NULL,'Royal quality 75AH battery for luxury vehicles',39500.00,49500.00,NULL,16,4,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(20,1,'KINGLION 62AH BATTERY',NULL,'Premium 62AH battery with superior build quality',34000.00,43000.00,NULL,8,2,'piece',NULL,NULL,1,1,NULL,'2025-09-19 04:37:36','2025-09-19 04:37:36'),(21,NULL,'Aradite Brand 12V',NULL,'Aradite Brand 12V',80000.00,105000.00,NULL,20,5,NULL,NULL,NULL,0,1,NULL,'2025-09-21 04:35:02','2025-09-21 04:35:02'),(22,NULL,'Turbo V 2025',NULL,'Turbo V 2025',250000.00,300000.00,NULL,10,5,NULL,NULL,NULL,0,1,NULL,'2025-09-21 04:40:26','2025-09-21 04:40:26'),(24,NULL,'Uanahaoo 12Ah',NULL,'Somali better',250000.00,280000.00,NULL,44,5,NULL,NULL,NULL,0,1,NULL,'2025-09-27 03:47:21','2025-09-27 03:51:56'),(25,NULL,'Amazonian 12Ah',NULL,'White color',220000.00,250000.00,NULL,1050,5,NULL,NULL,NULL,0,1,NULL,'2025-09-27 04:36:43','2025-09-27 04:43:16'),(26,NULL,'Aanu Edit',NULL,NULL,222.00,2233.00,NULL,1,5,NULL,NULL,NULL,1,1,NULL,'2025-09-27 16:13:49','2025-09-29 07:09:40'),(27,1,'power 75Ah',NULL,'Durable',20000.00,23000.00,NULL,5,5,NULL,NULL,NULL,1,1,NULL,'2025-09-29 22:52:02','2025-09-29 22:54:43'),(28,5,'Brake pad 1','BAT - 001','Controls friction',45000.00,50000.00,NULL,68,5,'piece',NULL,NULL,1,1,NULL,'2025-09-29 23:02:06','2025-09-29 23:36:12'),(29,NULL,'Kabaka0.1 122Ah',NULL,'White single',160000.00,190000.00,NULL,162,5,NULL,NULL,NULL,0,1,NULL,'2025-10-02 15:29:15','2025-10-02 15:32:52');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_user`
--

DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_user_user_id_role_id_unique` (`user_id`,`role_id`),
  KEY `role_user_role_id_foreign` (`role_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_user`
--

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
INSERT INTO `role_user` VALUES (1,2,1,NULL,NULL),(2,3,1,NULL,NULL),(3,4,2,NULL,NULL),(4,5,3,NULL,NULL),(5,6,4,NULL,NULL),(6,7,5,NULL,NULL),(7,1,1,NULL,NULL);
/*!40000 ALTER TABLE `role_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','Super Administrator','Full system access with all permissions',1,'2025-09-09 07:18:19','2025-09-09 07:18:19'),(2,'admin','Administrator','System management with most permissions',1,'2025-09-09 07:18:19','2025-09-09 07:18:19'),(3,'manager','Manager','Department management with sales and inventory access',1,'2025-09-09 07:18:19','2025-09-09 07:18:19'),(4,'cashier','Cashier','POS operations and basic sales access',1,'2025-09-09 07:18:19','2025-09-09 07:18:19'),(5,'viewer','Viewer','Read-only access to reports and data',1,'2025-09-09 07:18:19','2025-09-09 07:18:19');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sale_items`
--

DROP TABLE IF EXISTS `sale_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sale_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_sku` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `suggested_price` decimal(10,2) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `profit_amount` decimal(10,2) DEFAULT NULL,
  `profit_margin` decimal(5,2) DEFAULT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_items_sale_id_product_id_index` (`sale_id`,`product_id`),
  KEY `sale_items_product_id_created_at_index` (`product_id`,`created_at`),
  CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_items`
--

LOCK TABLES `sale_items` WRITE;
/*!40000 ALTER TABLE `sale_items` DISABLE KEYS */;
INSERT INTO `sale_items` VALUES (1,1,1,'12V Car Battery 60Ah','BAT-001',1,25000.00,25000.00,15000.00,10000.00,66.67,0.00,25000.00,25000.00,NULL,'2025-09-09 09:18:06','2025-09-09 09:18:06'),(2,2,1,'12V Car Battery 60Ah','BAT-001',1,25000.00,25000.00,15000.00,10000.00,66.67,0.00,25000.00,25000.00,NULL,'2025-09-09 09:23:42','2025-09-09 09:23:42'),(3,3,1,'12V Car Battery 60Ah','BAT-001',1,25000.00,25000.00,15000.00,10000.00,66.67,0.00,25000.00,25000.00,NULL,'2025-09-10 22:52:01','2025-09-10 22:52:01'),(4,7,2,NULL,NULL,1,75000.00,NULL,NULL,NULL,NULL,0.00,NULL,NULL,NULL,'2025-09-19 19:56:40','2025-09-19 19:56:40'),(5,8,1,NULL,NULL,1,25000.00,NULL,NULL,NULL,NULL,0.00,NULL,NULL,NULL,'2025-09-19 19:57:27','2025-09-19 19:57:27');
/*!40000 ALTER TABLE `sale_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `status` enum('pending','completed','cancelled','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT '0.00',
  `balance` decimal(10,2) NOT NULL DEFAULT '0.00',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `customer_notes` text COLLATE utf8mb4_unicode_ci,
  `sale_date` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_invoice_number_unique` (`invoice_number`),
  KEY `sales_status_sale_date_index` (`status`,`sale_date`),
  KEY `sales_customer_id_sale_date_index` (`customer_id`,`sale_date`),
  KEY `sales_user_id_sale_date_index` (`user_id`,`sale_date`),
  KEY `sales_invoice_number_index` (`invoice_number`),
  CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (1,'INV-OEOVWDRL',NULL,1,'completed',118000.00,0.00,0.00,118000.00,118000.00,0.00,NULL,NULL,'2025-09-09 09:18:06','2025-09-09 09:18:06','2025-09-09 09:18:06'),(2,'INV-1DE7JYAF',NULL,1,'completed',118000.00,0.00,0.00,118000.00,118000.00,0.00,NULL,NULL,'2025-09-09 09:23:42','2025-09-09 09:23:42','2025-09-09 09:23:42'),(3,'INV-FDJUAX4X',NULL,1,'completed',100000.00,0.00,0.00,100000.00,100000.00,0.00,NULL,NULL,'2025-09-10 22:52:01','2025-09-10 22:52:01','2025-09-10 22:52:01'),(4,'INV-IATSYQAP',NULL,1,'completed',125000.00,0.00,0.00,125000.00,150000.00,-25000.00,NULL,NULL,'2025-09-19 15:34:10','2025-09-19 15:34:10','2025-09-19 15:34:10'),(5,'INV-7JFQ553S',NULL,1,'completed',125000.00,0.00,0.00,125000.00,150000.00,-25000.00,NULL,NULL,'2025-09-19 15:35:04','2025-09-19 15:35:04','2025-09-19 15:35:04'),(6,'INV-ADKRYVBH',NULL,1,'completed',125000.00,0.00,0.00,125000.00,150000.00,-25000.00,NULL,NULL,'2025-09-19 15:35:45','2025-09-19 15:35:45','2025-09-19 15:35:45'),(7,'INV-S9BKKL9J',NULL,1,'completed',75000.00,0.00,0.00,75000.00,75000.00,0.00,NULL,NULL,'2025-09-19 19:56:40','2025-09-19 19:56:40','2025-09-19 19:56:40'),(8,'INV-I4NKTSPG',NULL,1,'completed',25000.00,0.00,0.00,25000.00,25000.00,0.00,NULL,NULL,'2025-09-19 19:57:27','2025-09-19 19:57:27','2025-09-19 19:57:27');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `serial_numbers`
--

DROP TABLE IF EXISTS `serial_numbers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `serial_numbers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint unsigned NOT NULL,
  `sale_item_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `serial_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warranty_details` text COLLATE utf8mb4_unicode_ci,
  `warranty_expiry` date DEFAULT NULL,
  `status` enum('active','expired','void') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `serial_numbers_serial_number_unique` (`serial_number`),
  KEY `serial_numbers_sale_id_foreign` (`sale_id`),
  KEY `serial_numbers_sale_item_id_foreign` (`sale_item_id`),
  KEY `serial_numbers_serial_number_index` (`serial_number`),
  KEY `serial_numbers_product_id_status_index` (`product_id`,`status`),
  KEY `serial_numbers_warranty_expiry_status_index` (`warranty_expiry`,`status`),
  CONSTRAINT `serial_numbers_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `serial_numbers_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `serial_numbers_sale_item_id_foreign` FOREIGN KEY (`sale_item_id`) REFERENCES `sale_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `serial_numbers`
--

LOCK TABLES `serial_numbers` WRITE;
/*!40000 ALTER TABLE `serial_numbers` DISABLE KEYS */;
INSERT INTO `serial_numbers` VALUES (1,7,4,2,'11111',NULL,NULL,'active','2025-09-19 19:56:40','2025-09-19 19:56:40'),(2,8,5,1,'1111',NULL,NULL,'active','2025-09-19 19:57:27','2025-09-19 19:57:27');
/*!40000 ALTER TABLE `serial_numbers` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('25eXXdIvG0UqZtl78rUlgDOMa4rplI698p3J57KG',1,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Mobile Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRU1waENmR1FhZkVCRnNNRDRqTjNSZmdDSlhzVGc0OXdPYm5RTjlqeCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vZGFzaGJvYXJkIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9',1759419931),('9Rxg0ofYq3w2sHv96zuE81hJoNi98eDowTZilWrB',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVGcxZ3lucDJMTXlhM01jT1llVHVuZFJvUGVsTkFjTzVRaDE1ZkVCQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vcHJvZHVjdHMvY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1759418896),('aO6yU5I3jaq272EmnVHD4V8cChIt6hjjMdYDANL5',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOU5aMlFvdGszemE5N29wdXdvS0tZTURuU3MwMFlqRE13b2RjVnFueCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759419201),('cbOdmxkHdEcDb5jxLxFpjHi214Y4cqmtz6iQYJ8u',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoidEtsUU45S2hFNzVlWFd5QUFBeTlFd0I5aTFvcUlsYmMyMnA3S3lhRSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759419076),('cCXyDpjeyo3LxrFbEWHYBaZFu41pLeE9RH9T72Aa',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSmg4MFhQUFFBdTFuSGJYcHdjdWdnWk14WU9kYnJnM0pqU3JQZGtOOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vc3RvY2svcmVjZWl2ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1759419081),('eq2nfjnHKnphPzWIdNnMI570745UQhL3ij5COee3',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiY0RKSDZ4bjVPMEpDSlFYQWRvV2xGTHBYcTV0eGtUSDBGVGxOQlBpOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759418896),('FLwc5I9VwGdCEunKQRBhWhF7YJ0mK1qrOlANFfkm',NULL,'172.22.0.3','Mozilla/4.0 (compatible; Netcraft Web Server Survey)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZzRLTHczazQ4MmJ6clpnWHBYdlYzaHluS1lkU2dsNkNKaXB3NlNyQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759522116),('H3UxrQy3aRdiEquPfRhpvRQIUy7IFKRc5INQLqX5',NULL,'172.22.0.3','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiaUJaMUpyRmZqM3VvVURWVjNjVGZjVDlOR1p4S3h5RGNKZ1dpeUoyeiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759425800),('izXnPTqvYhGa8L3A7GhvtZ9eWY7KcAz43o1PwUfT',1,'172.22.0.3','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoicDJtcHdJUWFyMUxodGtuMnZoYmtlSHcycVhmaHVMb0dnZnRZSnppRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vYXBpL3Byb2R1Y3RzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9',1759556998),('jBZAFz0FYncQ6s6RDdVeKYKGApPh7OdZ2QfUYq4n',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSkRaZ3puSVdiVXFmZ0RpcnBjNTlIZXhybUNhWm1uY1hmQXBVVktiNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759419081),('QXgV8V1TUFJVpbE3n4swVvuUvqFdcSDeRySKbOG0',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoidnVzb1hxRUZmdUQ0RTl4OUxqOWxudVRpRGU1WEtYekh5RnNDTzZzRSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vcG9zIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1759419201),('SauwEx83o78PBg8vPBQz9ywY4jsy5HTcObZO8QkB',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiem1wdFVkd3BOTnRod0RIb2lSVmxlbWNtdEllQ3RwWHdHSkxjN2czTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vc3RvY2siO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759419076),('SQUpgK5N6F0RdEsoJDpDJCsNTblNaiQIL8Fh49TQ',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiam1XTURYelhFZWtwb1VyOFFaMUY5QXBvOXVKM0xwWW1PR29DbnE0MiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759419709),('U0LjFPfyJQ54GJ1rR2QWr2vd5Nvr90QwwXq9AJTK',1,'172.22.0.3','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoia3M0N253R0J6Y0hXbjZ5SEpQc2k4Q1FTczFJVjd5Ym9OWWJleXdraSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20vc3RvY2siO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=',1759190775),('umV5FY1M6bgx84MYhGNzMdb3eHP62gqtFDS21HhM',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiM3JlTXhaemV4dld5TGV5Q1hvSlk0VkRwVExjeDREdlBtUlhManVOZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759419709),('vP2qpCrCXtfVqgqT750lLl9Zt9K7d8GiEWALhjeA',NULL,'172.22.0.3','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)','YTozOntzOjY6Il90b2tlbiI7czo0MDoidmpIcHRMYWhQN25zc2JyRjB1NndYdWluNXNmSllTOFRIUWJhZW5RdCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759419709),('wQTJt58g3tv3hqAWPK5FzGkvlLYewvG6nHu5Pal0',NULL,'172.22.0.3','Mozilla/4.0 (compatible; Netcraft Web Server Survey)','YTozOntzOjY6Il90b2tlbiI7czo0MDoieXFTNkZrWFJJM3MydnFodE1pQUlHYkJZR2tIbVpqZThSM1Q1eGR5ZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759519774),('zzvbFC2V0hRDAIByAyxs3CKR2fpX17ERo1VlEz2J',NULL,'172.22.0.3','Mozilla/4.0 (compatible; Netcraft Web Server Survey)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDN5aVZteVFDMWRwQkkycWVEa2hSaE9jWEhBOTl3emJLWEdFOHdicyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vaW52ZW50b3J5LmVtcmFheXNvbHV0aW9ucy5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1759520950);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Test User','admin@emraay.com',1,'2025-09-17 00:05:25',NULL,'2025-08-16 05:36:35','$2y$12$duFto1dEFiPNsXF4rhMU8OUKA1DLl43dd0ZcNuG.Lt8/owYPto9Ia','sHnp9QaXiBqfhYchoWw8xbn4upj4TNpROZ5RxayEpqzf881kuvQpbWYJc0Ze','2025-08-16 05:36:35','2025-09-17 00:05:25'),(2,'System Administrator','admin@inventorypro.com',1,NULL,NULL,NULL,'$2y$12$zjIgiqFAiF25aqXaXcI.xOarkm9bscWlR3XlINK53inx.1zrUPOiC',NULL,'2025-09-09 07:18:20','2025-09-09 07:18:20'),(3,'Super Admin User','superadmin@test.com',1,NULL,NULL,NULL,'$2y$12$IF90fXwwNhoESXCNe3p2cecMkAKr1QnhH/MKuM2R6N8kEjz3z3s66',NULL,'2025-09-09 07:42:44','2025-09-09 07:42:44'),(4,'Admin User','admin@test.com',1,NULL,NULL,NULL,'$2y$12$MAYFFRkiDKhGZ0FeVzHvTeSCte2E5lUgHQhCnMhJAcJGm/BD3fClO',NULL,'2025-09-09 07:42:44','2025-09-09 07:42:44'),(5,'Manager User','manager@test.com',1,NULL,NULL,NULL,'$2y$12$Jw6hKWgI9OOStlyXgv5FDu5o/3IQXzAd.cjg3bTqZ0RwL//FkVJQq',NULL,'2025-09-09 07:42:44','2025-09-09 07:42:44'),(6,'Cashier User','cashier@test.com',1,'2025-09-11 02:21:45',NULL,NULL,'$2y$12$pKbRj2pvMsCstrjxIUds5uzzhGDhnEmeLirYJgLDDKIIoqASWBi.K',NULL,'2025-09-09 07:42:44','2025-09-11 02:21:45'),(7,'Viewer User','viewer@test.com',1,NULL,NULL,NULL,'$2y$12$a2EmSJ3I1gfS0SjXrY3pvejZbSxgpvKCTsyUu2FPdd1dcBnp6Mp0u',NULL,'2025-09-09 07:42:44','2025-09-09 07:42:44');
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

-- Dump completed on 2025-10-04  6:33:13
