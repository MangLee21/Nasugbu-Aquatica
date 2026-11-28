-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: nasugbu_aquatica
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cart_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1 CHECK (`quantity` > 0),
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cart_user_product` (`user_id`,`product_id`),
  KEY `fk_cart_product` (`product_id`),
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'bi-tag',
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Fish','bi-water','Freshwater and saltwater live aquarium fishes','2026-11-16 15:10:00'),(2,'Aquarium Plants','bi-flower1','Live aquatic plants and mosses for aquascaping','2026-11-16 15:10:00'),(3,'Fish Food','bi-basket2','Nutrient flakes, pellets, and freeze-dried feed','2026-11-16 15:10:00'),(4,'Aquarium Equipment','bi-gear-wide-connected','Filters, lights, air pumps, and heaters','2026-11-16 15:10:00'),(5,'Decorations','bi-gem','Driftwoods, rocks, caves, and ornaments','2026-11-16 15:10:00'),(6,'Water Care','bi-droplet-half','Water conditioners, test kits, and bacteria starter','2026-11-16 15:10:00');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_customers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,3,'Juan Dela Cruz','09987654321','Barangay 4, Nasugbu, Batangas','2026-11-16 15:10:00','2026-11-16 15:10:00'),(2,5,'Ramon Aquino','09171234567','Wawa, Nasugbu, Batangas','2026-11-16 15:10:00','2026-11-16 15:10:00'),(3,6,'Liza Bautista','09181234567','Poblacion Escalera, Nasugbu, Batangas','2026-11-16 15:10:00','2026-11-16 15:10:00'),(4,7,'Maria Santos','09201234567','Pantalan, Nasugbu, Batangas','2026-11-16 15:10:00','2026-11-16 15:10:00'),(5,8,'Mark Villanueva','09221234567','Lumbangan, Nasugbu, Batangas','2026-11-16 15:10:00','2026-11-16 15:10:00'),(6,9,'Angelica Reyes','09231234567','Bucana, Nasugbu, Batangas','2026-11-16 15:10:00','2026-11-16 15:10:00'),(7,10,'Eduardo Ramos','09251234567','Natipuan, Nasugbu, Batangas','2026-11-16 15:10:00','2026-11-16 15:10:00'),(8,4,'Elena Cruz','09271234567','Barangay 1, Nasugbu, Batangas','2026-11-16 15:10:00','2026-11-16 15:10:00');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(10) unsigned NOT NULL CHECK (`quantity` > 0),
  `line_total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_items_product` (`product_id`),
  KEY `idx_items_order` (`order_id`),
  CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(20) NOT NULL,
  `customer_id` int(10) unsigned DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `delivery_address` varchar(255) DEFAULT NULL,
  `fulfillment_type` enum('Pickup','Delivery') NOT NULL DEFAULT 'Pickup',
  `order_note` text DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `payment_method` enum('Cash on Delivery') NOT NULL DEFAULT 'Cash on Delivery',
  `payment_status` enum('Unpaid','Paid') NOT NULL DEFAULT 'Unpaid',
  `order_status` enum('Pending','Processing','Ready','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_code` (`order_code`),
  KEY `idx_orders_customer` (`customer_id`),
  KEY `idx_orders_status` (`order_status`),
  KEY `idx_orders_created` (`created_at`),
  CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'NA-1003',2,'Ramon Aquino','09171234567','Wawa, Nasugbu, Batangas','Delivery',NULL,870.00,50.00,920.00,'Cash on Delivery','Unpaid','Pending','2026-11-12 06:22:00','2026-11-16 15:10:00'),(2,'NA-1015',1,'Juan Dela Cruz','09987654321','Barangay 4, Nasugbu, Batangas','Pickup',NULL,410.00,0.00,410.00,'Cash on Delivery','Paid','Ready','2026-11-12 03:45:00','2026-11-16 15:10:00'),(3,'NA-1013',3,'Liza Bautista','09181234567','Poblacion Escalera, Nasugbu, Batangas','Pickup',NULL,215.00,0.00,215.00,'Cash on Delivery','Paid','Ready','2026-11-12 01:15:00','2026-11-16 15:10:00'),(4,'NA-1011',4,'Maria Santos','09201234567','Pantalan, Nasugbu, Batangas','Delivery',NULL,420.00,50.00,470.00,'Cash on Delivery','Unpaid','Pending','2026-11-11 08:30:00','2026-11-16 15:10:00'),(5,'NA-1012',5,'Mark Villanueva','09221234567','Lumbangan, Nasugbu, Batangas','Pickup',NULL,170.00,0.00,170.00,'Cash on Delivery','Paid','Completed','2026-11-10 07:10:00','2026-11-16 15:10:00'),(6,'NA-1024',6,'Angelica Reyes','09231234567','Bucana, Nasugbu, Batangas','Delivery',NULL,350.00,50.00,400.00,'Cash on Delivery','Paid','Completed','2026-11-10 02:05:00','2026-11-16 15:10:00');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL CHECK (`price` >= 0),
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_status` (`status`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'Halfmoon Betta – Blue','0',180.00,24,'assets/images/products/p001_betta.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(2,1,'Neon Tetra (Pack of 6)','0',120.00,40,'assets/images/products/p002_neon_tetra.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(3,1,'Fancy Guppy Pair','0',90.00,55,'assets/images/products/p003_guppy.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(4,1,'Oranda Goldfish','0',250.00,8,'assets/images/products/p004_oranda.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(5,2,'Java Fern','0',85.00,30,'assets/images/products/p005_java_fern.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(6,2,'Amazon Sword Plant','0',150.00,18,'assets/images/products/p006_amazon_sword.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(7,2,'Anubias Nana','0',120.00,4,'assets/images/products/p007_anubias_nana.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(8,3,'Premium Fish Flakes 100g','0',165.00,60,'assets/images/products/p008_fish_flakes.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(9,3,'Betta Pellets 50g','0',95.00,35,'assets/images/products/p009_betta_pellets.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(10,3,'Frozen Bloodworm Cubes','0',140.00,0,'assets/images/products/p010_bloodworms.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(11,4,'Sponge Filter Set','0',320.00,15,'assets/images/products/p011_sponge_filter.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(12,4,'LED Aquarium Light 60cm','0',1250.00,9,'assets/images/products/p012_led_light.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(13,4,'Submersible Heater 100W','0',780.00,5,'assets/images/products/p013_heater.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(14,4,'Dual Outlet Air Pump','0',540.00,12,'assets/images/products/p014_air_pump.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(15,5,'Driftwood Centerpiece','0',450.00,7,'assets/images/products/p015_driftwood.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(16,5,'Mini Castle Ornament','0',380.00,11,'assets/images/products/p016_castle_ornament.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(17,6,'Water Conditioner 250ml','0',210.00,45,'assets/images/products/p017_water_conditioner.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38'),(18,6,'Freshwater pH Test Kit','0',360.00,3,'assets/images/products/p018_ph_test_kit.jpg','Active','2026-11-17 10:12:38','2026-11-17 10:12:38');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `temperature_data`
--

DROP TABLE IF EXISTS `temperature_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `temperature_data` (
  `id` int(11) NOT NULL,
  `temperature` decimal(5,2) NOT NULL,
  `sensor_status` enum('Connected','Disconnected') DEFAULT 'Disconnected',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `temperature_data`
--

LOCK TABLES `temperature_data` WRITE;
/*!40000 ALTER TABLE `temperature_data` DISABLE KEYS */;
INSERT INTO `temperature_data` VALUES (1,28.50,'Connected','2026-11-16 15:10:00'),(2,31.20,'Connected','2026-11-16 15:10:00');
/*!40000 ALTER TABLE `temperature_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `turbidity_data`
--

DROP TABLE IF EXISTS `turbidity_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `turbidity_data` (
  `id` int(11) NOT NULL,
  `raw_value` int(11) NOT NULL,
  `voltage` decimal(5,2) NOT NULL,
  `clarity_status` enum('Clear','Slightly Cloudy','Cloudy','Very Cloudy') NOT NULL,
  `sensor_status` enum('Connected','Disconnected') NOT NULL DEFAULT 'Disconnected',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `turbidity_data`
--

LOCK TABLES `turbidity_data` WRITE;
/*!40000 ALTER TABLE `turbidity_data` DISABLE KEYS */;
/*!40000 ALTER TABLE `turbidity_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Store Owner','admin@aquatica.ph','09123456789','$2y$10$Ajbeeath6h37w9/mr81XueQtq9m8AYHGW5a3KK2lS9jZ4FbWiTfbW','admin','2026-11-16 15:10:00'),(2,'Store Owner','admin@aquatica.pn','09123456789','$2y$10$Ajbeeath6h37w9/mr81XueQtq9m8AYHGW5a3KK2lS9jZ4FbWiTfbW','admin','2026-11-16 15:10:00'),(3,'Juan Dela Cruz','customer@aquatica.ph','09987654321','$2y$10$6IKTArHwed/NDzqE99jVgOmUp8sAzFzyi8hAU7Qv.w.jrPY5C0efG','customer','2026-11-16 15:10:00'),(4,'Juan Dela Cruz','customer@aquatica.pn','09987654321','$2y$10$6IKTArHwed/NDzqE99jVgOmUp8sAzFzyi8hAU7Qv.w.jrPY5C0efG','customer','2026-11-16 15:10:00'),(5,'Ramon Aquino','ramon.aquino@gmail.com','09171234567','$2y$10$6IKTArHwed/NDzqE99jVgOmUp8sAzFzyi8hAU7Qv.w.jrPY5C0efG','customer','2026-11-16 15:10:00'),(6,'Liza Bautista','liza.b@yahoo.com','09181234567','$2y$10$6IKTArHwed/NDzqE99jVgOmUp8sAzFzyi8hAU7Qv.w.jrPY5C0efG','customer','2026-11-16 15:10:00'),(7,'Maria Santos','maria.santos@gmail.com','09201234567','$2y$10$6IKTArHwed/NDzqE99jVgOmUp8sAzFzyi8hAU7Qv.w.jrPY5C0efG','customer','2026-11-16 15:10:00'),(8,'Mark Villanueva','mark.v@gmail.com','09221234567','$2y$10$6IKTArHwed/NDzqE99jVgOmUp8sAzFzyi8hAU7Qv.w.jrPY5C0efG','customer','2026-11-16 15:10:00'),(9,'Angelica Reyes','angelica.r@outlook.com','09231234567','$2y$10$6IKTArHwed/NDzqE99jVgOmUp8sAzFzyi8hAU7Qv.w.jrPY5C0efG','customer','2026-11-16 15:10:00'),(10,'Eduardo Ramos','eduardo.r@gmail.com','09251234567','$2y$10$6IKTArHwed/NDzqE99jVgOmUp8sAzFzyi8hAU7Qv.w.jrPY5C0efG','customer','2026-11-16 15:10:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `water_level_data`
--

DROP TABLE IF EXISTS `water_level_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `water_level_data` (
  `id` int(11) NOT NULL,
  `distance` decimal(10,2) NOT NULL,
  `water_level` decimal(10,2) NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `sensor_status` enum('Connected','Disconnected') DEFAULT 'Disconnected',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `water_level_data`
--

LOCK TABLES `water_level_data` WRITE;
/*!40000 ALTER TABLE `water_level_data` DISABLE KEYS */;
/*!40000 ALTER TABLE `water_level_data` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-17 18:12:44
