-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: rudraksh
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
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT '+91 98765 43210',
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('Super Admin','Admin','Manager') DEFAULT 'Super Admin',
  `reset_otp` varchar(10) DEFAULT NULL,
  `reset_otp_expiry` datetime DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'export@rudrakshglobalco.com','export@rudrakshglobalco.com','9510699954','$2y$10$c1k6i0/L.wSf2T0sOOrxROz3jW3p6wBo1B6jqQEmuFHza72JB0/Nq','Rudraksh Global Administrator','Super Admin','947045','2026-11-28 14:48:01',NULL,'2026-11-28 10:27:10','2026-11-19 05:43:56','2026-12-03 11:49:00');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blog_categories`
--

DROP TABLE IF EXISTS `blog_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blog_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog_categories`
--

LOCK TABLES `blog_categories` WRITE;
/*!40000 ALTER TABLE `blog_categories` DISABLE KEYS */;
INSERT INTO `blog_categories` VALUES (1,'Industry Insights','industry-insights','2026-11-02 11:23:43'),(2,'Materials & Engineering','materials-engineering','2026-11-02 11:23:43'),(3,'Global Trade & Supply','global-trade-supply','2026-11-02 11:23:43'),(4,'Design & Architecture','design-architecture','2026-11-02 11:23:43');
/*!40000 ALTER TABLE `blog_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blogs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `short_content` text NOT NULL,
  `content` longtext NOT NULL,
  `author` varchar(100) DEFAULT 'Rudraksh Export Desk',
  `read_time` varchar(50) DEFAULT '5 min read',
  `status` enum('Published','Draft') DEFAULT 'Published',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blogs`
--

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
INSERT INTO `blogs` VALUES (1,'The Rise of GFRP Composite Rebar in Modern Marine and Coastal Infrastructure','rise-of-gfrp-composite-rebar-marine-infrastructure','Composite Engineering','p22.jpeg','How composite fiberglass rebar is replacing traditional black steel across worldwide marine ports, seawalls, and coastal bridge projects.','<p>Corrosion of steel reinforcement in marine environments is one of the costliest infrastructure challenges globally. Seawater and airborne chlorides permeate porous concrete, oxidizing steel and causing catastrophic spalling.</p><p>Glass Fiber Reinforced Polymer (GFRP) rebar delivers an impervious alternative. With tensile strengths exceeding 1000 MPa and zero magnetic or electrochemical conductivity, GFRP provides civil structures with over a century of maintenance-free service life.</p><p>At Rudraksh Global, our continuous pultrusion manufacturing ensures uniform fiber-to-resin ratios adhering to strict ASTM D7957 specifications.</p>','Dr. A. Sharma (Lead Material Engineer)','6 min read','Published',NULL,NULL,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(2,'Architectural Hardware Trends 2026: The Resurgence of Brushed Copper & Warm Brass','architectural-hardware-trends-copper-brass','Hardware Design','p6.jpeg','Interior design masters are turning away from sterile metals towards tactile warm metals, artisanal knurling, and rich earthy patinas.','<p>In architectural luxury interiors, hardware is the tactile touchpoint of every space. Over the past three seasons, international interior design firms have embraced warm organic metallics: brushed copper, antique brass, and living patinas.</p><p>Rudraksh Global utilizes high-density vacuum PVD coating and micro-crystalline clear lacquering to preserve the delicate depth of warm copper while preventing oxidation from human hand perspiration.</p>','Elena Rostova (Design Trend Analyst)','4 min read','Published',NULL,NULL,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(3,'Stainless Steel Grade 304 vs 316: Specifying Luxury Bathware for International Projects','specifying-ss304-vs-316-luxury-bathware','Bathware Standards','p1.jpeg','A comprehensive comparison between AISI 304 and 316 austenitic stainless steels for commercial hospitality and high-humidity coastal bathrooms.','<p>Choosing the correct stainless steel alloy for bathroom fixtures can be the difference between a pristine five-star suite and unsightly corrosion within six months.</p><p>While SS 304 provides outstanding durability for standard indoor hospitality environments, projects situated directly on oceanfronts or featuring chlorinated indoor pools benefit enormously from the molybdenum content of SS 316. Our technical team guides global procurement directors on optimum value engineering.</p>','Rajesh Varma (QC Director)','5 min read','Published',NULL,NULL,'2026-11-19 05:43:56','2026-11-19 05:43:56');
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `catalogues`
--

DROP TABLE IF EXISTS `catalogues`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `catalogues` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT 'General',
  `description` text DEFAULT NULL,
  `pdf_file` varchar(255) NOT NULL,
  `file_size` varchar(50) DEFAULT 'PDF',
  `cover_image` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `download_count` int(11) DEFAULT 0,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `catalogues`
--

LOCK TABLES `catalogues` WRITE;
/*!40000 ALTER TABLE `catalogues` DISABLE KEYS */;
INSERT INTO `catalogues` VALUES (5,'cx','Hardware','vcm vcbvm','cat_1795865053_NORVEXA_Combined_Product_Catal.pdf','13.8 MB',NULL,1,0,'Active','2026-11-28 11:24:13','2026-11-28 11:24:13');
/*!40000 ALTER TABLE `catalogues` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Hardware','hardware','Architectural hardware, premium cabinet pulls, designer knobs, and door fittings crafted from solid brass and alloys.','p6.jpeg',1,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(2,'Bathware','bathware','Luxury stainless steel and brass bathroom accessories, towel bars, soap dishes, tumbler holders, and fittings.','p1.jpeg',2,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(3,'Composite','composite','High-strength structural FRP and GFRP rebar coils, reinforcement mesh, rods, and advanced infrastructure materials.','p22.jpeg',3,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certificates`
--

DROP TABLE IF EXISTS `certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `certificates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `certificate_number` varchar(100) NOT NULL,
  `issuing_organization` varchar(150) NOT NULL,
  `issue_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificates`
--

LOCK TABLES `certificates` WRITE;
/*!40000 ALTER TABLE `certificates` DISABLE KEYS */;
INSERT INTO `certificates` VALUES (1,'ISO 9001:2015 Quality Management System','ISO/QMS/IND-88921','TUV SUD International Certification Body','2022-01-15','2028-01-14',NULL,'Certified manufacturing processes ensuring rigorous international quality standards for precision hardware and bathware production.','Active','2026-11-19 05:43:57'),(2,'CE Conformity European Union Standard','CE-EU-2023-4109','Eurofins Product Testing EU','2023-04-10','2028-04-09',NULL,'Compliance with EU safety, health, and environmental protection requirements for export throughout the European Economic Area.','Active','2026-11-19 05:43:57'),(3,'ASTM International Rebar Specification (ASTM D7957)','ASTM-CR-90412','Bureau Veritas Technical Testing','2022-08-20','2027-08-19',NULL,'Verified physical, mechanical, and durability properties of Glass Fiber Reinforced Polymer (GFRP) structural rebar.','Active','2026-11-19 05:43:57'),(4,'RoHS Compliance Directive (EU) 2015/863','ROHS-RG-2023-009','SGS Laboratories International','2023-03-05','2028-03-04',NULL,'Restriction of Hazardous Substances validation verifying heavy-metal and toxin free architectural hardware and coatings.','Active','2026-11-19 05:43:57'),(5,'Government Recognized Star Export House','EEPC-EXP-2024-551','Ministry of Commerce & Industry, Government of India','2024-02-01','2029-01-31',NULL,'Accredited export manufacturing enterprise contributing significantly to international trade infrastructure.','Active','2026-11-19 05:43:57');
/*!40000 ALTER TABLE `certificates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `company` varchar(150) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('Unread','Read','Replied') DEFAULT 'Unread',
  `is_read` tinyint(1) DEFAULT 0,
  `reply_status` enum('Unanswered','Replied') DEFAULT 'Unanswered',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES (1,'Michael Chen','chen@pacificbuild.sg','+65 6789 0123','Pacific Buildtech Singapore','Pacific Buildtech Singapore','Singapore','Dealership Inquiry for Southeast Asia','We are interested in becoming the sole distributor for Rudraksh composite products in Singapore and Malaysia.','Read',1,'Replied','2026-11-19 05:43:56'),(2,'Hans Weber','weber@bavaria-bau.de','+49 89 123456','Bavaria Bau GmbH','Bavaria Bau GmbH','Germany','Request for Technical Data Sheet - SS Bathware','Could your technical team forward the 3D CAD files and technical datasheets for SS304 towel rails?','Read',0,'Unanswered','2026-11-19 05:43:56');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery`
--

DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery`
--

LOCK TABLES `gallery` WRITE;
/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
INSERT INTO `gallery` VALUES (1,'HexaLine Luxury Brass Hardware Collection','Hardware Products','prod_1791783690.png','Solid forged brass mortise door handle sets with brushed copper and matte black PVD finishes.',1,'Active','2026-11-02 11:23:43'),(2,'Precision CNC Machining Facility','Business Activities','norvexa_manufacturing_quality.jpg','Automated CNC lathe and multi-axis milling center for architectural brass components.',2,'Active','2026-11-02 11:23:43'),(3,'AquaVogue Designer Waterfall Faucets','Bathware Products','prod_1791786478.jpeg','Modern low-lead brass single lever mixers with open cascading water spout design.',3,'Active','2026-11-02 11:23:43'),(4,'Global Maritime Container Loading','Logistics','global_shipping_containers.jpg','Full container load (FCL) dispatch from Mundra Port to European and Middle Eastern hubs.',4,'Active','2026-11-02 11:23:43'),(5,'AluCore Architectural PVDF Panels','Composite Products','prod_1791788827.jpeg','4mm high-gloss and metallic copper aluminum composite panels ready for facade installation.',5,'Active','2026-11-02 11:23:43'),(6,'Heavy-Duty Bearing Hinges Inspection','Hardware Products','gal_1791785807_536.png','Strict cycle-fatigue and load testing on SS 316 four-ball bearing architectural hinges.',6,'Active','2026-11-02 11:23:43'),(7,'Thermostatic Shower Column Assembly','Bathware Products','prod_1791786613.png','Finished thermostatic rain shower columns with anti-scald Vernet temperature cartridges.',7,'Active','2026-11-02 11:23:43'),(8,'Export Protective Wooden Crate Packaging','Packaging','Global Shipping Across the Globe.png','Drop-tested 7-ply export shipper cartons and fumigated seaworthy wooden crates.',8,'Active','2026-11-02 11:23:43'),(9,'3D Fluted Composite Louvers Showcase','Composite Products','prod_1791789193.png','Tongue-and-groove interior architectural louvers in warm copper and smoked wood finishes.',9,'Active','2026-11-02 11:23:43'),(10,'Diamond-Knurled Brass Joinery Pulls','Product Collections','prod_1791784905.jpeg','Unified cabinetry hardware collection engineered for bespoke luxury joinery and kitchens.',10,'Active','2026-11-02 11:23:43');
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_concerns`
--

DROP TABLE IF EXISTS `group_concerns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `group_concerns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_name` varchar(150) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `industry` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `website` varchar(200) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_concerns`
--

LOCK TABLES `group_concerns` WRITE;
/*!40000 ALTER TABLE `group_concerns` DISABLE KEYS */;
INSERT INTO `group_concerns` VALUES (1,'Rudraksh Precision Hardware & Alloys','rudraksh_logo.png','Industrial Metallurgy & Hardware','Specialized foundry and precision machining facility manufacturing architectural hardware, brass alloys, and stainless steel fittings.','https://rudrakshglobal.com','Active','2026-11-28 05:40:17','2026-11-28 05:40:17'),(2,'Rudraksh Global Logistics & Freight','rudraksh_logo.png','Maritime Supply Chain & Freight','Dedicated container consolidation, customs documentation, and port export logistics at Mundra & Kandla ports.','https://rudrakshglobal.com','Active','2026-11-28 05:40:17','2026-11-28 05:40:17'),(3,'Rudraksh Bathware & Polymer Innovations','rudraksh_logo.png','Sanitaryware & Composites','Advanced injection molding and electroplating division for luxury bathware and composite architectural fittings.','https://rudrakshglobal.com','Active','2026-11-28 05:40:17','2026-11-28 05:40:17');
/*!40000 ALTER TABLE `group_concerns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `header_menus`
--

DROP TABLE IF EXISTS `header_menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `header_menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `item_type` enum('nav_link','action_btn','utility') DEFAULT 'nav_link',
  `badge_text` varchar(50) DEFAULT NULL,
  `is_dropdown` tinyint(1) DEFAULT 0,
  `target` varchar(20) DEFAULT '_self',
  `sort_order` int(11) DEFAULT 0,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `subtitle` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `header_menus`
--

LOCK TABLES `header_menus` WRITE;
/*!40000 ALTER TABLE `header_menus` DISABLE KEYS */;
INSERT INTO `header_menus` VALUES (1,'Home','index.php','fas fa-home','nav_link',NULL,0,'_self',1,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(2,'Company Profile','about.php',NULL,'nav_link',NULL,0,'_self',2,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(3,'Products','products.php',NULL,'nav_link',NULL,1,'_self',3,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(4,'Career','career.php',NULL,'nav_link',NULL,0,'_self',4,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(5,'Blog','blog.php',NULL,'nav_link',NULL,0,'_self',5,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(6,'Contact','contact.php',NULL,'nav_link',NULL,0,'_self',6,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(7,'Language Selector','#','fas fa-globe','utility',NULL,1,'_self',7,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(8,'Wishlist','wishlist.php','far fa-heart','utility','0',0,'_self',8,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(9,'User Account','login.php','far fa-user','utility',NULL,1,'_self',9,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(10,'Book Meeting','meeting.php','far fa-calendar-alt','action_btn',NULL,0,'_self',10,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(11,'Get Quote','quote.php','fas fa-file-invoice','action_btn',NULL,0,'_self',11,'Active','2026-11-20 05:11:16','2026-11-20 05:11:16',NULL,NULL),(36,'Hardware','products.php?category=hardware','fas fa-door-open','',NULL,0,'_self',1,'Active','2026-11-28 11:49:58','2026-11-28 11:49:58','Luxury Knobs, Pulls & Architectural Brass','assets/images/products/p6.jpeg'),(37,'Bathware','products.php?category=bathware','fas fa-bath','',NULL,0,'_self',2,'Active','2026-11-28 11:49:58','2026-11-28 11:49:58','SS304 Towel Rails, Soap Dishes & Fixtures','assets/images/products/p1.jpeg'),(38,'Composite','products.php?category=composite','fas fa-cubes','',NULL,0,'_self',3,'Active','2026-11-28 11:49:58','2026-11-28 11:49:58','Structural GFRP Rebar Coils, Mesh & Rods','assets/images/products/p22.jpeg'),(39,'All Products','products.php','fas fa-th-large','',NULL,0,'_self',4,'Active','2026-11-28 11:49:58','2026-11-28 11:49:58','Complete 31+ Certified Export Range','');
/*!40000 ALTER TABLE `header_menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home_continents`
--

DROP TABLE IF EXISTS `home_continents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `home_continents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `continent_name` varchar(150) NOT NULL,
  `countries_list` text NOT NULL,
  `icon` varchar(100) DEFAULT 'fa-solid fa-globe',
  `btn_text` varchar(100) DEFAULT 'Inquire for Region',
  `btn_link` varchar(255) DEFAULT 'quote.php',
  `display_order` int(11) DEFAULT 0,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home_continents`
--

LOCK TABLES `home_continents` WRITE;
/*!40000 ALTER TABLE `home_continents` DISABLE KEYS */;
INSERT INTO `home_continents` VALUES (1,'Europe','Germany, United Kingdom, France, Netherlands, Italy, Spain, Poland','fa-solid fa-earth-europe','Inquire for Europe','quote.php',1,'Active','2026-11-28 05:40:17','2026-11-28 05:40:17'),(2,'North America','United States, Canada, Mexico, Caribbean Trading Hubs','fa-solid fa-earth-americas','Inquire for Americas','quote.php',2,'Active','2026-11-28 05:40:17','2026-11-28 05:40:17'),(3,'Middle East & GCC','UAE, Saudi Arabia, Qatar, Kuwait, Oman, Bahrain','fa-solid fa-earth-asia','Inquire for Middle East','quote.php',3,'Active','2026-11-28 05:40:17','2026-11-28 05:40:17'),(4,'Oceania & Asia-Pacific','Australia, New Zealand, Singapore, Malaysia, Japan','fa-solid fa-earth-oceania','Inquire for Oceania','quote.php',4,'Active','2026-11-28 05:40:17','2026-11-28 05:40:17');
/*!40000 ALTER TABLE `home_continents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home_features`
--

DROP TABLE IF EXISTS `home_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `home_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(100) DEFAULT 'fa-solid fa-industry',
  `display_order` int(11) DEFAULT 0,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home_features`
--

LOCK TABLES `home_features` WRITE;
/*!40000 ALTER TABLE `home_features` DISABLE KEYS */;
INSERT INTO `home_features` VALUES (1,'Direct Factory Source','In-house high-pressure die casting, gravity casting, and CNC precision machining with zero middlemen.','fa-solid fa-industry',1,'Active','2026-11-28 05:40:17','2026-11-28 05:40:17'),(2,'International Certifications','Rigorous salt-spray testing, micron plating checks, and compliance with ASTM & EN standards.','fa-solid fa-certificate',2,'Active','2026-11-28 05:40:17','2026-11-28 05:40:17'),(3,'OEM & Custom Packaging','Bespoke retail packaging, laser branding, and customized dimensions for private label brands.','fa-solid fa-boxes-packing',3,'Active','2026-11-28 05:40:17','2026-11-28 10:16:00'),(4,'Worldwide Logistics','Proximity to Mundra, Kandla, and Pipavav ports with complete documentation and customs clearance.','fa-solid fa-ship',4,'Active','2026-11-28 05:40:17','2026-11-28 05:40:17');
/*!40000 ALTER TABLE `home_features` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home_stats`
--

DROP TABLE IF EXISTS `home_stats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `home_stats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stat_number` varchar(50) NOT NULL,
  `stat_label` varchar(150) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home_stats`
--

LOCK TABLES `home_stats` WRITE;
/*!40000 ALTER TABLE `home_stats` DISABLE KEYS */;
INSERT INTO `home_stats` VALUES (1,'50+','EXPORT COUNTRIES',1,'Active','2026-11-28 10:37:25','2026-11-28 10:37:25'),(5,'1,000+','MONTHLY CAPACITY',2,'Active','2026-11-28 11:07:17','2026-11-28 11:07:17');
/*!40000 ALTER TABLE `home_stats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `industries`
--

DROP TABLE IF EXISTS `industries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `industries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `icon` varchar(100) DEFAULT 'fa-solid fa-building',
  `short_description` varchar(300) NOT NULL,
  `full_description` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `industries`
--

LOCK TABLES `industries` WRITE;
/*!40000 ALTER TABLE `industries` DISABLE KEYS */;
INSERT INTO `industries` VALUES (1,'Commercial & High-Rise Buildings','commercial-high-rise','fa-solid fa-city','Supplying certified heavy-duty architectural hardware, structural composite facades, and durable sanitary solutions for skyscrapers and commercial complexes.','Modern commercial skyscrapers and high-rise developments demand hardware and exterior facade systems that endure hundreds of thousands of daily operational cycles while maintaining flawless safety and architectural aesthetics. Rudraksh Global Company supplies certified grade-1 mortise locks, panic exit devices, heavy pivot hinges, and fire-rated exterior composite panels engineered to international building standards.',NULL,1,'Active','2026-11-02 11:23:43','2026-11-02 11:23:43'),(2,'Residential & Luxury Developments','residential-luxury-developments','fa-solid fa-house-chimney','Premium residential door furniture, designer faucets, waterfall showers, and decorative composite wall louvers for high-end villas and gated communities.','Luxury residential developers, architects, and interior designers rely on Rudraksh Global for cohesive hardware and bathware finishes. Our signature brushed copper, antique brass, and matte black collections bring unified elegance across front entrance doors, interior cabinetry, master en-suites, and exterior outdoor decks.',NULL,2,'Active','2026-11-02 11:23:43','2026-11-02 11:23:43'),(3,'Hospitality & Luxury Hotels','hospitality-luxury-hotels','fa-solid fa-hotel','Specialized hotel bathroom suites, quiet-closing hinges, high-security master-keyed cylinder systems, and acoustic composite panels for world-class resorts.','The global hospitality sector requires products that combine supreme luxury aesthetics with zero-maintenance durability. Rudraksh Global provides commercial hotels with water-saving aerated faucets, thermostatic rainfall showers, magnetic latch locks, and hygienic bathroom fixtures that withstand rigorous cleaning and continuous guest usage.',NULL,3,'Active','2026-11-02 11:23:43','2026-11-02 11:23:43'),(4,'Interior Architecture & Millwork','interior-architecture-millwork','fa-solid fa-compass-drafting','Fluted composite wall louvers, diamond-knurled brass cabinet pulls, and concealed sliding hardware for bespoke joinery and interior design projects.','Custom millwork studios, architectural joiners, and interior design firms source our precision brass handles, knurled knobs, and decorative composite wall panels to elevate high-end luxury interiors, corporate boardrooms, and hospitality lounges.',NULL,4,'Active','2026-11-02 11:23:43','2026-11-02 11:23:43'),(5,'Infrastructure & Public Projects','infrastructure-public-projects','fa-solid fa-road','Vandal-resistant commercial hardware, high-flow sanitary fixtures, and weather-resistant composite boards for airports, railway terminals, and civic venues.','Public transit hubs and government infrastructure demand bulletproof durability. Rudraksh Global supplies marine-grade SS 316 glass spider fittings, heavy stainless kickplates, high-pressure sensor faucets, and corrosion-free composite drainage grating.',NULL,5,'Active','2026-11-02 11:23:43','2026-11-02 11:23:43'),(6,'Bathroom & Sanitary Projects','bathroom-sanitary-projects','fa-solid fa-shower','Complete sanitary fitting collections including single-lever mixers, concealed diverters, pop-up waste couplings, and bidet sprayers.','Specialized plumbing contractors and sanitary ware distributors trust our lead-free DZR brass valves and multi-layer PVD finished faucets for commercial plumbing projects, corporate restrooms, and residential high-rises.',NULL,6,'Active','2026-11-02 11:23:43','2026-11-02 11:23:43'),(7,'Furniture & Cabinetry Manufacturing','furniture-cabinetry-manufacturing','fa-solid fa-couch','High-volume supply of drawer slides, soft-close hinges, structural composite backing boards, and designer furniture handles for furniture factories.','We cater directly to global furniture manufacturers and OEM cabinet brands requiring bulk container shipments of precision drawer runners, hydraulic soft-close hinges, decorative metal legs, and eco-friendly composite boards.',NULL,7,'Active','2026-11-02 11:23:43','2026-11-02 11:23:43'),(8,'Industrial & Exterior Facades','industrial-exterior-facades','fa-solid fa-industry','Kynar 500 PVDF aluminum composite panels, insulated cladding boards, and structural glass facade fittings for industrial parks and corporate hubs.','Our advanced composite division provides heavy-duty industrial facade panels, weather-resistant exterior cladding, and anti-corrosion composite sheets tested for high wind shear, seismic movement, and extreme temperature variations.',NULL,8,'Active','2026-11-02 11:23:43','2026-11-02 11:23:43');
/*!40000 ALTER TABLE `industries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_applications`
--

DROP TABLE IF EXISTS `job_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `job_id` int(11) NOT NULL,
  `preferred_job_type` varchar(150) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `resume_path` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `experience` varchar(100) NOT NULL,
  `current_company` varchar(150) DEFAULT NULL,
  `resume_file` varchar(255) NOT NULL,
  `cover_note` text DEFAULT NULL,
  `status` enum('New','Shortlisted','Interview Scheduled','Rejected','Hired') DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `job_id` (`job_id`),
  CONSTRAINT `fk_job_app` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_applications`
--

LOCK TABLES `job_applications` WRITE;
/*!40000 ALTER TABLE `job_applications` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `department` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `employment_type` enum('Full Time','Part Time','Contract') DEFAULT 'Full Time',
  `experience` varchar(100) NOT NULL,
  `openings` int(11) DEFAULT 1,
  `description` text NOT NULL,
  `requirements` text NOT NULL,
  `status` enum('Active','Closed') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
INSERT INTO `jobs` VALUES (1,'Senior International Business Development Manager (Export)','senior-international-business-development-manager','International Sales','Rajkot, Gujarat (HQ) / Hybrid','Full Time','5-8 Years in B2B Export Sales',2,'Lead international client acquisition across Europe, Middle East, and North America. Negotiate LC terms, oversee freight logistics coordination, and manage overseas trade expo booths.','Degree in Foreign Trade / MBA. Proven track record in B2B export of hardware, building materials, or composites. Flawless business English; foreign language skills (Spanish/Arabic/German) a big plus.','Active','2026-11-19 05:43:56','2026-11-19 05:43:56');
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `meetings`
--

DROP TABLE IF EXISTS `meetings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `meetings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `meeting_code` varchar(40) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `company` varchar(150) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `country` varchar(100) NOT NULL,
  `meeting_date` date NOT NULL,
  `meeting_time` varchar(50) NOT NULL,
  `meeting_type` varchar(100) DEFAULT NULL,
  `meeting_purpose` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `meeting_link` varchar(255) DEFAULT NULL,
  `meeting_password` varchar(40) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'PENDING',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `email_status` varchar(50) DEFAULT 'Sent',
  `email_sent_at` datetime DEFAULT NULL,
  `email_error` text DEFAULT NULL,
  `action_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `meetings`
--

LOCK TABLES `meetings` WRITE;
/*!40000 ALTER TABLE `meetings` DISABLE KEYS */;
INSERT INTO `meetings` VALUES (1,'MTG-1',1,'David Miller','Miller Architectural Imports LLC','Miller Architectural Imports LLC','david.miller@globalb2b.com','+1 415 890 2341','United States','2026-11-22','14:00 - 14:30 GMT','Online Meeting','Product Catalog Discussion & Custom Finishes','Want to align on Q1 shipping schedule and private label laser marking on hardware items.','https://meet.google.com/rud-rak-exp',NULL,'APPROVED',NULL,'2026-11-19 05:43:56','2026-12-03 12:13:19','SENT','2026-12-03 17:43:19',NULL,'2026-12-03 17:43:19'),(2,'MTG-2',2,'Jonathan Hayes','Apex Infrastructure UK Ltd','Apex Infrastructure UK Ltd','j.hayes@apexbuild.co.uk','+44 20 7946 0912','United Kingdom','2026-11-24','10:00 - 10:30 GMT','Online Meeting','Technical Specification & Plant Audit','Reviewing ISO test compliance reports for composite rebar supply.','',NULL,'APPROVED','','2026-11-19 05:43:56','2026-12-03 12:32:37','SENT','2026-12-03 18:02:37',NULL,NULL),(4,NULL,5,'arshit',NULL,'norva','adtimbadiya7@gmail.com','323313313','nnfmnvcb','2026-12-05','09:00 - 09:30 GMT',NULL,'Live Virtual Factory Tour','vbvc bbcbcv',NULL,NULL,'Pending',NULL,'2026-12-03 12:53:58','2026-12-03 12:53:58','Sent',NULL,NULL,NULL);
/*!40000 ALTER TABLE `meetings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(120) NOT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
INSERT INTO `newsletter_subscribers` VALUES (1,'xyz@gmail.com','::1','2026-11-28 06:40:29');
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `otp_verifications`
--

DROP TABLE IF EXISTS `otp_verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `otp_verifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `otp_hash` varchar(255) NOT NULL,
  `purpose` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email_purpose` (`email`,`purpose`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `otp_verifications`
--

LOCK TABLES `otp_verifications` WRITE;
/*!40000 ALTER TABLE `otp_verifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `otp_verifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_prod_images` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (1,1,'p1.jpeg',1,1,'2026-11-19 05:43:56'),(2,2,'p2.jpeg',1,1,'2026-11-19 05:43:56'),(3,3,'p3.jpeg',1,1,'2026-11-19 05:43:56'),(4,4,'p4.jpeg',1,1,'2026-11-19 05:43:56'),(5,5,'p5.jpeg',1,1,'2026-11-19 05:43:56'),(6,6,'p6.jpeg',1,1,'2026-11-19 05:43:56'),(7,7,'p7.jpeg',1,1,'2026-11-19 05:43:56'),(8,8,'p8.jpeg',1,1,'2026-11-19 05:43:56'),(9,9,'p9.jpeg',1,1,'2026-11-19 05:43:56'),(10,10,'p10.jpeg',1,1,'2026-11-19 05:43:56'),(11,11,'p11.jpeg',1,1,'2026-11-19 05:43:56'),(12,12,'p12.jpeg',1,1,'2026-11-19 05:43:56'),(13,13,'p13.jpeg',1,1,'2026-11-19 05:43:56'),(14,14,'p14.jpeg',1,1,'2026-11-19 05:43:56'),(15,15,'p15.jpeg',1,1,'2026-11-19 05:43:56'),(16,16,'p16.jpeg',1,1,'2026-11-19 05:43:56'),(17,17,'p17.jpeg',1,1,'2026-11-19 05:43:56'),(18,18,'p18.jpeg',1,1,'2026-11-19 05:43:56'),(19,19,'p19.jpeg',1,1,'2026-11-19 05:43:56'),(20,20,'p20.jpeg',1,1,'2026-11-19 05:43:56'),(21,21,'p21.jpeg',1,1,'2026-11-19 05:43:56'),(22,21,'p25.jpeg',0,2,'2026-11-19 05:43:56'),(23,22,'p22.jpeg',1,1,'2026-11-19 05:43:56'),(24,22,'p26.jpeg',0,2,'2026-11-19 05:43:56'),(25,23,'p23.jpeg',1,1,'2026-11-19 05:43:56'),(26,23,'p25.jpeg',0,2,'2026-11-19 05:43:56'),(27,24,'p24.jpeg',1,1,'2026-11-19 05:43:56'),(28,25,'p25.jpeg',1,1,'2026-11-19 05:43:56'),(29,26,'p26.jpeg',1,1,'2026-11-19 05:43:56'),(30,27,'p27.jpeg',1,1,'2026-11-19 05:43:56'),(31,27,'p28.jpeg',0,2,'2026-11-19 05:43:56'),(32,28,'p28.jpeg',1,1,'2026-11-19 05:43:56'),(33,29,'p29.jpeg',1,1,'2026-11-19 05:43:56'),(34,30,'p30.jpeg',1,1,'2026-11-19 05:43:56'),(35,31,'p31.jpeg',1,1,'2026-11-19 05:43:56');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_specifications`
--

DROP TABLE IF EXISTS `product_specifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_specifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `spec_title` varchar(150) NOT NULL,
  `spec_value` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_prod_specs` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_specifications`
--

LOCK TABLES `product_specifications` WRITE;
/*!40000 ALTER TABLE `product_specifications` DISABLE KEYS */;
INSERT INTO `product_specifications` VALUES (1,1,'Material Grade','AISI 304 Stainless Steel (18/8 Chrome-Nickel)',1),(2,1,'Salt Spray Test','NSS 96 Hours Pass (Zero Pitting)',2),(3,1,'Tensile Strength','520 MPa',3),(4,1,'Installation','Concealed Hex Set-Screw Wall Anchor',4),(5,6,'Material','CuZn39Pb3 Solid Cast Architectural Brass',1),(6,6,'Diameter / Height','38mm Dia x 28mm Projection',2),(7,6,'Finish Technique','Hand-Distressed Antique Patina + Clear Lacquer',3),(8,6,'Thread Size','Standard Metric M4 Internal Thread',4),(9,8,'Material','Heavy Architectural Zinc Alloy (Zamak 5)',1),(10,8,'Hole Centers (CC)','96mm, 128mm, 192mm, 256mm, 320mm',2),(11,8,'Pull Force Rating','Tested up to 850 N without deformation',3),(12,21,'Tensile Strength','> 1000 MPa (2.5x higher than Grade 60 Steel)',1),(13,21,'Modulus of Elasticity','>= 50 GPa',2),(14,21,'Density','1.95 - 2.1 g/cm3 (75% lighter than steel)',3),(15,21,'Corrosion Resistance','100% Rust-Proof, Impervious to Chlorides & Acids',4),(16,21,'Standard Compliance','ASTM D7957, ACI 440.1R, CSA S807',5),(17,22,'Diameter Tolerance','+/- 0.3 mm',1),(18,22,'Ultimate Tensile Load','> 52 kN (for 8mm bar)',2),(19,22,'Thermal Conductivity','0.35 W/(m*K) (High Thermal Insulation)',3);
/*!40000 ALTER TABLE `product_specifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_code` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` varchar(350) NOT NULL,
  `description` longtext NOT NULL,
  `material` varchar(150) NOT NULL,
  `size` varchar(100) NOT NULL,
  `dimensions` varchar(150) DEFAULT NULL,
  `weight` varchar(100) DEFAULT '',
  `product_function` varchar(150) DEFAULT '',
  `product_type` varchar(150) DEFAULT '',
  `capacity` varchar(100) DEFAULT NULL,
  `finish` varchar(100) NOT NULL,
  `color_variants` varchar(255) DEFAULT 'Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome',
  `moq` varchar(100) NOT NULL,
  `packaging` varchar(255) NOT NULL,
  `main_image` varchar(255) NOT NULL,
  `pdf_catalogue` varchar(255) DEFAULT NULL,
  `export_availability` varchar(150) DEFAULT 'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)',
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `is_featured` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  KEY `subcategory_id` (`subcategory_id`),
  CONSTRAINT `fk_products_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,2,4,'Stainless Steel Premium Single Towel Rail','RG-BW-101','ss-premium-single-towel-rail','Precision-crafted SS304 grade single towel bar with sleek cylindrical wall escutcheons and mirror chrome polish.','Manufactured from 100% rust-proof SS304 grade stainless steel, this heavy-duty towel bar is engineered for five-star hotels and luxury residential projects worldwide. Features solid wall anchor brackets, seamless tube welding, and multi-layer corrosion protection.','SS 304 Stainless Steel','24 Inch / 600mm','600mm x 65mm x 50mm','','','',NULL,'Mirror Chrome / Brushed Nickel','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','200 Pieces','Individually polybagged with inner EPE foam box, 20 pcs per master export carton','p1.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,1,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(2,2,6,'Wall-Mounted Designer Tumbler & Toothbrush Holder','RG-BW-102','wall-mounted-designer-tumbler-holder','Contemporary chrome-plated brass tumbler holder with precision wall mount and removable solid cup.','Architectural grade wall-mounted tumbler holder crafted from heavy forged brass and finished with high-gloss electrolytic chrome. Designed for modern luxury bathrooms, commercial hospitality, and high-end residential suites.','Solid Forged Brass & Stainless Steel','Standard Single Cup','125mm x 95mm x 110mm','','','',NULL,'Bright Chrome / Satin Nickel','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','300 Pieces','Individual foam padded box with mounting hardware, 40 pcs per seaworthy export carton','p2.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,2,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(3,2,5,'Matte Black Designer Wall-Mounted Soap Dish','RG-BW-103','matte-black-designer-wall-soap-dish','Geometric contoured matte black soap tray with self-draining slotted surface and concealed wall fasteners.','Fabricated with electro-deposited matte black coating over solid brass core, offering high thermal and chemical resistance to soaps and moisture. Slotted base prevents water stagnation, keeping soap dry and extending product longevity.','Solid Brass with PVD Coating','Standard Oval-Square','140mm x 100mm x 45mm','','','',NULL,'Electrostatic Matte Black','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','300 Pieces','Gift box with protective velvet sleeve, 50 pcs per export crate','p3.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,3,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(4,2,5,'Dual Function Soap Dish & Tumbler Holder Combo','RG-BW-104','dual-function-soap-dish-tumbler-holder','Multi-utility matte black bathroom unit combining an aerated soap tray with an integrated toothbrush tumbler.','An all-in-one space-saving luxury bathroom fixture. High-resistance architectural black finish over reinforced brass substrate, ideal for compact guest powder rooms and luxury hotel ensuites.','Architectural Brass & SS','Dual Bay Set','240mm x 115mm x 85mm','','','',NULL,'Matte Black / Brushed Rose Gold','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','200 Pieces','Individual molded foam gift box, 24 pcs per carton','p4.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,4,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(5,2,5,'Twin Tray Luxury Wall Soap Holder','RG-BW-105','twin-tray-luxury-wall-soap-holder','Dual-tier matte black soap dish with independent drainage chambers for master and guest bathrooms.','Features dual independent draining trays mounted on a central precision bracket. Engineered for maximum functionality in master bathrooms, double showers, and spa suites.','Architectural Brass & SS','Twin Tray 260mm','260mm x 110mm x 55mm','','','',NULL,'Matte Black PVD','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','250 Pieces','Padded color box with hex key & mounting anchors, 24 pcs per carton','p5.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,5,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(6,1,2,'Heritage Brass Mandala Round Cabinet Knobs (Code 703)','RG-HW-703','heritage-brass-mandala-knobs-703','Exquisite medallion engraved round knobs with intricate floral mandala relief and multi-metallic plating.','Inspired by timeless royal artisan motifs, these solid brass cabinet knobs feature high-precision die-struck mandala engravings. Available in antique bronze, polished copper, satin gold, matte black, and bright nickel finishes.','Solid Cast Brass','38mm Diameter','38mm Diameter x 28mm Height','','','',NULL,'Antique Brass, Copper, Gold, Chrome, Black','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','500 Pieces','Individual bubble pack with M4 break-off screws, 100 pcs per export carton','p6.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,6,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(7,1,2,'Geometric Beveled Edge Cabinet Knobs (Code 714)','RG-HW-714','geometric-beveled-edge-cabinet-knobs-714','Art Deco rectangular beveled knobs with multi-tier stepped profile and solid ergonomic grip.','Precision CNC machined rectangular knobs featuring an architectural stepped profile. Perfect for contemporary kitchen cabinets, credenzas, and vanity drawers in upscale luxury developments.','Solid Die-Cast Zinc & Brass','42mm x 26mm','42mm Length x 26mm Width x 25mm Projection','','','',NULL,'Brushed Copper, Antique Gold, Satin Brass','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','500 Pieces','Individually wrapped with dual-length screws, 100 pcs per carton','p7.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,7,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(8,1,1,'Angled Facet Contemporary Pull Handles (Code 613)','RG-HW-613','angled-facet-contemporary-pull-handles-613','Chiseled angular handle series with contrasting central inlays and geometric bevel feet.','A masterclass in modern hardware design, featuring tapered trapezoidal feet and a grooved central inlay strip. Engineered for smooth tactile feedback and high load-bearing capacity.','Architectural Zinc Alloy & Aluminum','96mm, 128mm, 192mm, 256mm CC','Length 130mm - 300mm x 18mm Width','','','',NULL,'Rose Gold with Black, Satin Brass, Bright Chrome','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','300 Pieces','Individual PE sleeve, 10 pcs per inner box, 100 pcs per outer master carton','p8.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,8,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(9,1,1,'Knurled Fluted Texture Architectural Handles (Code 617)','RG-HW-617','knurled-fluted-texture-architectural-handles-617','Luxury slimline pull handles with diagonal ribbed grip texture and contrasting dual-tone end accents.','Designed for bespoke joinery, wardrobes, and kitchen cabinetry. Features an ultra-refined textured surface providing superior grip, combined with electroplated dual-finish end brackets.','Solid Aluminum & Brass','128mm, 192mm, 288mm, 350mm CC','Width 12mm x Height 32mm','','','',NULL,'Gold/Black, Rose Gold/Silver, Brass/Black','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','300 Pieces','Protective foam pouch, 10 pcs per inner pack, 80 pcs per export carton','p9.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,9,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(10,1,1,'Minimalist Curved Profile Cabinet Handles (Code 612)','RG-HW-612','minimalist-curved-profile-cabinet-handles-612','Smooth ergonomic curved bar pull with soft radius corners and flawless PVD architectural finish.','A timeless minimalist handle crafted with smooth curved transitions from feet to bar, eliminating sharp edges. Ideal for residential high-rises, commercial offices, and contemporary kitchens.','Solid Extruded Aluminum Alloy','96mm, 128mm, 160mm, 224mm CC','Profile 15mm x 28mm Projection','','','',NULL,'Matte Black, Brushed Copper, Satin Gold, Champagne Nickel','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','400 Pieces','Individual scratch-resistant polybag with 25mm M4 screws, 100 pcs per carton','p10.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,10,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(11,1,1,'Inset Dual-Tone Designer Wardrobe Pulls (Code 620)','RG-HW-620','inset-dual-tone-designer-wardrobe-pulls-620','Contemporary rectangular handles featuring an embedded contrasting acrylic/leather-feel inlay.','Engineered for tall luxury wardrobe doors and modern kitchen islands. The stepped inlay detail provides high visual contrast and an unmistakably upscale aesthetic for high-end international buyers.','Zinc Alloy & Brushed Aluminum','128mm, 192mm, 320mm CC','Total Lengths 160mm, 225mm, 350mm','','','',NULL,'Brushed Gold, Gunmetal Grey, Black/Copper, Silver','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','300 Pieces','Individual foam sleeve, 10 pcs per box, 60 pcs per carton','p11.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,11,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(12,1,1,'Classic Fluted Finial Pull Handles (Code 605)','RG-HW-605','classic-fluted-finial-pull-handles-605','Neo-classical fluted cabinet handle with ribbed column ends and turned finial feet.','A refined classical handle blending traditional fluted columns with modern engineering. Perfect for period renovations, luxury furniture lines, and boutique hotel interiors.','Solid Brass','96mm, 128mm, 224mm CC','135mm, 175mm, 275mm Length','','','',NULL,'Polished Brass, Antique Bronze, Matte Black, Satin Gold','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','300 Pieces','Individual cloth pouch, 10 pcs per box, 80 pcs per carton','p12.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,12,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(13,1,1,'Diamond Knurled Textured T-Bar Handles (Code 619)','RG-HW-619','diamond-knurled-textured-tbar-handles-619','Industrial luxury cylindrical bar handles with cross-hatched knurled grip and flared pedestal feet.','Features industrial diamond-cut knurling across the center section for a non-slip tactile experience. Widely specified by interior designers for luxury kitchens, home bars, and master suites.','Solid Brass & SS','128mm, 192mm, 300mm CC','Diameter 12mm x Projection 35mm','','','',NULL,'Matte Black, Antique Brass, Rose Gold, Satin Nickel','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','300 Pieces','Foam-padded box, 50 pcs per carton','p13.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,13,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(14,1,1,'Oval Inlay Modern Architectural Handles (Code 611)','RG-HW-611','oval-inlay-modern-architectural-handles-611','Sleek rounded-end cabinet handles featuring a raised colored capsule centerpiece.','Modern Scandinavian-inspired door pulls with rounded capsule ends and a raised accent cap. Available in rich sage green, matte black, ivory white, and champagne bronze.','Zinc Die-Cast Alloy','128mm, 192mm CC','Length 160mm & 230mm','','','',NULL,'Sage Green/Black, Black/Rose, Ivory/Silver, Gold','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','400 Pieces','Individually wrapped, 10 pcs per inner pack, 80 pcs per carton','p14.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,14,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(15,1,1,'Dual-Color Luxury Bevel Pull Handles (Code 601)','RG-HW-601','dual-color-luxury-bevel-pull-handles-601','Sharp modern handles with chamfered corners and high-contrast diagonal two-tone finish.','Contemporary furniture pull with geometric diagonal end accents. Fabricated from high-density zinc alloy with automated multi-layer electroplating.','Zinc Alloy','96mm, 128mm, 192mm CC','Height 28mm x Width 16mm','','','',NULL,'Black/Copper, Gold/Bronze, Black/Gold, All Black','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','400 Pieces','Individual polybag with mounting hardware, 100 pcs per carton','p15.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,15,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(16,1,1,'Precision Inlay Bar Handles (Code 614)','RG-HW-614','precision-inlay-bar-handles-614','Slender bar handles with continuous recessed groove inlay in contrasting metallic finishes.','Featuring a fine recessed linear channel that catches natural light, this handle delivers an understated, sophisticated look for premium residential and commercial millwork.','Aluminum Alloy & Zinc Feet','128mm, 192mm, 320mm CC','Length 155mm to 350mm','','','',NULL,'Satin Brass, Black/Gold, Black/Copper, White/Gold','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','350 Pieces','Individual protective sleeve, 10 pcs per box, 80 pcs per carton','p16.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,16,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(17,1,2,'Spherical Ribbed Designer Brass Knobs','RG-HW-501','spherical-ribbed-designer-brass-knobs','Tactile solid brass ball knobs with concentric horizontal reeding and a flared pedestal base.','Solid turned brass knobs with distinctive lathed ribs around the sphere. Offers superb grip and adds rich decorative texture to kitchen pantries, consoles, and vanity cabinets.','Solid Brass','30mm & 35mm Diameter','Diameter 32mm x Height 38mm','','','',NULL,'Matte Black, Polished Copper, Satin Gold, Polished Chrome, Brushed Nickel','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','500 Pieces','Individually boxed with break-off mounting bolts, 100 pcs per carton','p17.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,17,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(18,1,2,'Faceted Crystal Knob with Rectangular Metal Escutcheon','RG-HW-502','faceted-crystal-knob-with-metal-escutcheon','Brilliant optical-grade multifaceted crystal knob mounted on a solid metallic backplate.','A lavish combination of diamond-cut K9 lead-free crystal with a mirror-finished rectangular brass backplate. Illuminates furniture pieces with captivating light reflections.','K9 Optical Crystal & Solid Brass Base','Rectangular 70mm x 32mm','Plate 70mm x 32mm, Crystal 30mm Dia','','','',NULL,'Matte Black, Rose Gold, Mirror Gold, Polished Chrome','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','300 Pieces','Velvet gift box with mounting hardware, 50 pcs per carton','p18.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,18,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(19,1,1,'Semicircular Handcrafted Botanical Pair Pulls','RG-HW-503','semicircular-handcrafted-botanical-pair-pulls','Artisan half-moon handle pair forming a full floral disc when double doors meet.','Hand-enameled botanical illustrations featuring exotic hummingbirds and florals framed by a polished copper rim. When installed on paired wardrobe doors, the two halves form a complete artistic centerpiece.','Cast Brass, Enamel & Resin Inlay','180mm Diameter (Pair)','Each Half: 180mm x 90mm x 25mm Projection','','','',NULL,'Antique Copper & Botanical Enamel','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','100 Pairs','Custom velvet-lined gift case per pair, 20 pairs per carton','p19.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,19,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(20,1,1,'Fluted Ring Accent Contemporary Door & Cabinet Handles','RG-HW-504','fluted-ring-accent-contemporary-door-handles','Tubular architectural pull handle with decorative knurled and grooved metallic collars.','A heavy architectural tubular handle adorned with dual decorative ring collars at both ends. Suitable for large entrance doors, grand wardrobes, and luxury office suites.','Solid Brass & High-Grade Aluminum','200mm, 300mm, 450mm CC','Diameter 25mm x Overall Length 350mm - 500mm','','','',NULL,'Matte Black with Gold, Rose Gold, Antique Brass','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','200 Pieces','Individual foam sleeve, 20 pcs per seaworthy export crate','p20.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,20,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(21,3,7,'GFRP Structural Rebar Coils & Wire Reinforcement Mesh','RG-CP-201','gfrp-structural-rebar-coils-and-mesh','Export-grade Glass Fiber Reinforced Polymer rebar coils and flat structural reinforcement grids.','Manufactured from high-tenacity E-CR fiberglass rovings impregnated with vinyl ester resin. 100% rust-proof, non-magnetic, 2.5x stronger than steel rebar with only 1/4 the weight. Ideal for coastal infrastructure, sea walls, bridges, and corrosive soil foundations.','E-CR Glass Fiber & Vinyl Ester Resin','6mm to 16mm Diameter','50m & 100m continuous coils','','','',NULL,'Helical Sand-Coated Ribbed','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','1000 Meters','Bundled with heavy-duty weather-resistant strapping on wooden pallets','p21.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,21,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(22,3,7,'8mm High-Tensile Fiberglass Composite Rebar Coils','RG-CP-202','8mm-high-tensile-fiberglass-composite-rebar-coils','Continuous 8mm GFRP rebar coil with spirally wound thread for superior concrete mechanical bonding.','High-strength 8mm composite reinforcement rebar supplied in continuous coils. Eliminates thermal bridging, stops chloride-induced concrete spalling, and delivers over 100 years of service life in marine and civil engineering projects.','High-Modulus E-Glass Fiber & Resin','8mm Nominal Diameter','Coil Length 100 Meters / 200 Meters','','','',NULL,'Spirally Ribbed Texture','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','2000 Meters','Coiled with color-coded identification tags, strapped on export wooden pallets','p22.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,22,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(23,3,8,'FRP Composite Reinforcement Mesh Grid','RG-CP-203','frp-composite-reinforcement-mesh-grid','Rigid bidirectional fiberglass reinforcement mesh for bridge decks, pavements, and industrial slabs.','An advanced composite mesh manufactured through automated cross-weaving of high-strength glass rovings. Completely impervious to road salts, industrial acids, and humidity.','E-Glass Fibers & Thermoset Polymer','Grid 50x50mm, 100x100mm, 150x150mm','Sheet Size 2m x 6m or Continuous Rolls','','','',NULL,'Natural Amber Translucent','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','500 Sq. Meters','Flat stacked sheets or rolled with protective film, strapped on pallets','p23.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,23,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(24,3,7,'GFRP Rebar Coils with Pre-Cut Structural Stirrup Links','RG-CP-204','gfrp-rebar-coils-with-stirrup-links','Coiled GFRP reinforcement accompanied by pre-bent composite stirrups and shear ties for beams and columns.','Comprehensive civil engineering reinforcement kit providing continuous composite rebar coils alongside factory-cured shear stirrups. Guarantees uniform tensile strength and zero electrochemical corrosion.','Structural Fiberglass Composite','Coil: 10mm / Ties: 6mm, 8mm','Standard column sizes & custom bends','','','',NULL,'Helically Wrapped Ribbed','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','1500 Meters','Stirrups boxed, rebar coils palletized with waterproof wrap','p24.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,24,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(25,3,8,'Heavy-Duty Structural FRP Geogrid & Rebar Mesh Roll','RG-CP-205','heavy-duty-frp-geogrid-mesh-roll','High-tensile continuous roll of structural composite mesh for soil stabilization, retaining walls, and roadways.','Engineered for major civil geotechnical stabilization and concrete slab reinforcement. Delivers unmatched tensile modulus, low creep, and extreme resistance to chemical leaching.','High-Tenacity Glass Rovings & Resin','Roll Width 1.0m to 2.4m','Roll Length 50m / 100m','','','',NULL,'Amber Resinated Grid','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','1000 Sq. Meters','Shrink-wrapped rolls on heavy export pallets','p25.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,25,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(26,3,7,'Continuous Filament GFRP Rebar Coils for Tunneling & Marine','RG-CP-206','continuous-filament-gfrp-rebar-coils','Long-run flexible composite rebar coils specifically tailored for TBM soft-eye tunneling and maritime piers.','Developed for Tunnel Boring Machine (TBM) soft-eye penetrations and offshore marine jetties. Can be cut easily by boring machine cutterheads without damaging blades, saving millions in excavation costs.','Continuous E-CR Fiber & Vinyl Ester','12mm & 14mm Diameter','Continuous Coil 150m','','','',NULL,'Textured Ribbed with Sand Enhancement','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','1200 Meters','Palletized coils with weather-shield wrapping','p26.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,26,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(27,3,9,'Multi-Diameter Solid GFRP Structural Rebar Rods (6mm-32mm)','RG-CP-207','multi-diameter-solid-gfrp-rebar-rods','Straight solid composite rebar rods spanning 6mm, 8mm, 10mm, 12mm, 16mm, 20mm, 25mm, 30mm, 32mm.','Full spectrum diameter offering of straight GFRP structural rebar rods complying with ACI 440.1R and CSA S807 standards. Ideal for precast elements, swimming pools, chemical plants, and bridge barriers.','Solid Pultruded Fiberglass','6mm to 32mm Diameter','Length 6m / 11.8m (Container Length)','','','',NULL,'Ribbed Deformation Profile','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','5000 Meters','Bundles wrapped in geotextile fabric with lift slings','p27.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,27,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(28,3,9,'Helically Wrapped High-Bond GFRP Rebar Rods','RG-CP-208','helically-wrapped-high-bond-gfrp-rebar-rods','Deep helically wound thread composite rebars engineered for maximum concrete interlock and shear resistance.','Features an aggressive exterior spiral wrap that delivers mechanical bond strength exceeding traditional deformed steel rebar. Tested and proven in high-stress dynamic bridge deck applications.','E-Glass Fibers & High-Strength Resin','12mm, 16mm, 20mm, 25mm','Standard 6.0m & 11.8m Straight Bars','','','',NULL,'High-Relief Helical Thread','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','3000 Meters','Geotextile strapped bundles for container loading','p28.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,28,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(29,3,7,'High-Tensile Helical Ribbed Composite Rebar Warehouse Coils','RG-CP-209','high-tensile-helical-ribbed-rebar-coils','Mass-production continuous rebar coils ready for immediate export shipment from our export inventory.','High-volume export-grade rebar coils with uniform helical ribbing. Lightweight coils lower international freight costs by up to 70% compared to traditional steel shipping weight.','Pultruded Glass Composite','8mm & 10mm Diameter','Coils of 100m / 200m / 500m','','','',NULL,'Helical Ribbed Matrix','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','2500 Meters','Palletized bulk shipment, export strapped','p29.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,29,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(30,3,7,'Pultruded Fiberglass Composite Tension Tendons & Prestressing Cables','RG-CP-210','pultruded-fiberglass-tension-tendons','High-tensile composite tendons designed for post-tensioning, geotechnical ground anchors, and suspended structures.','Exceptional fatigue resistance, zero relaxation under extreme chemical exposure, and high dielectric insulation properties make these tendons the premier choice for electrical substations and railway electrification foundations.','High-Tensile Continuous Glass Fibers','8mm to 16mm Tendon Diameter','Continuous reel length up to 500m','','','',NULL,'Smooth Sand-Enhanced Surface','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','1000 Meters','Heavy wooden reels or coiled pallets','p30.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,30,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(31,3,7,'Industrial Export Warehouse Inventory of GFRP Rebar Coils','RG-CP-211','industrial-export-warehouse-gfrp-coils','Bulk ready-to-ship export stock of certified GFRP rebar coils for international contractors and distributors.','Our state-of-the-art export facility maintains over 500 tonnes of finished GFRP rebar coils ready for rapid containerization and dispatch to any global port within 7 business days.','Export-Certified GFRP Composite','All Standard Sizes (6-16mm)','Coil Heights 1.2m, Diameter 1.1m','','','',NULL,'Standard Industrial Export Grade','Brushed Copper, Antique Brass, Matte Black, Satin Gold, Chrome','5000 Meters / 1 Container','20ft / 40ft High Cube Container Loading','p31.jpeg',NULL,'Worldwide Sea / Air Freight (FOB, CIF, CFR, DDP)','Active',1,31,'2026-11-19 05:43:56','2026-11-19 05:43:56');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotation_items`
--

DROP TABLE IF EXISTS `quotation_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quotation_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quotation_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_code` varchar(100) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit` varchar(50) DEFAULT 'Pcs',
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `specifications` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quotation_id` (`quotation_id`),
  CONSTRAINT `fk_qitems_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotation_items`
--

LOCK TABLES `quotation_items` WRITE;
/*!40000 ALTER TABLE `quotation_items` DISABLE KEYS */;
INSERT INTO `quotation_items` VALUES (1,1,6,'Heritage Brass Mandala Round Cabinet Knobs (Code 703)','RG-HW-703',3000,'Pcs',2.90,8700.00,'Finish: Antique Brass, M4 25mm + 45mm breakaway screws'),(2,1,6,'Heritage Brass Mandala Round Cabinet Knobs (Code 703)','RG-HW-703',2000,'Pcs',2.90,5800.00,'Finish: Electrostatic Matte Black');
/*!40000 ALTER TABLE `quotation_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotations`
--

DROP TABLE IF EXISTS `quotations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quotations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quotation_number` varchar(50) NOT NULL,
  `quote_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `currency` varchar(10) DEFAULT 'USD',
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `freight_charges` decimal(10,2) NOT NULL DEFAULT 0.00,
  `insurance_charges` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `validity_days` int(11) DEFAULT 30,
  `valid_until` date DEFAULT NULL,
  `payment_terms` varchar(255) DEFAULT '30% T/T Advance, 70% against Bill of Lading (B/L)',
  `shipping_terms` varchar(50) DEFAULT 'CIF',
  `delivery_time` varchar(100) DEFAULT '20-25 Working Days from Order Confirmation',
  `pdf_file` varchar(255) DEFAULT NULL,
  `status` enum('Draft','Sent','Accepted','Rejected','Expired') DEFAULT 'Sent',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `quotation_number` (`quotation_number`),
  KEY `quote_id` (`quote_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotations`
--

LOCK TABLES `quotations` WRITE;
/*!40000 ALTER TABLE `quotations` DISABLE KEYS */;
INSERT INTO `quotations` VALUES (1,'QTN-2026-881',1,1,'David Miller','Miller Architectural Imports LLC','david.miller@globalb2b.com','+1 415 890 2341','USD',14500.00,1200.00,150.00,0.00,500.00,15350.00,30,'2026-12-19','30% T/T Deposit, 70% Irrevocable L/C at sight','CIF Port of Los Angeles','21 Days Post LC Opening',NULL,'Sent','Quotation includes custom barcode packaging and export palletization.','2026-11-19 05:43:56','2026-11-19 05:43:56');
/*!40000 ALTER TABLE `quotations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotes`
--

DROP TABLE IF EXISTS `quotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quotes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rfq_code` varchar(50) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `company` varchar(150) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `country` varchar(100) NOT NULL,
  `product_category` varchar(100) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `quantity` varchar(100) NOT NULL,
  `shipping_terms` varchar(50) DEFAULT 'CIF',
  `destination_port` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `status` enum('New','Pending','In Progress','Quotation Sent','Approved','Rejected','Completed') DEFAULT 'New',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `rfq_code` (`rfq_code`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_quotes_prod` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotes`
--

LOCK TABLES `quotes` WRITE;
/*!40000 ALTER TABLE `quotes` DISABLE KEYS */;
INSERT INTO `quotes` VALUES (1,'RFQ-2026-A109B','David Miller','Miller Architectural Imports LLC',1,'David Miller','Miller Architectural Imports LLC','david.miller@globalb2b.com','+1 415 890 2341','United States','Hardware',6,'Heritage Brass Mandala Round Cabinet Knobs (Code 703)','5000 Pieces','CIF','Port of Los Angeles','Require CIF Los Angeles quotation for 5,000 units in Antique Brass and Matte Black finishes. Include factory lead time.',NULL,'Quotation Sent','Quotation QTN-2026-881 generated and sent to client.','2026-11-19 05:43:56','2026-11-28 05:44:28'),(2,'RFQ-2026-B871C','Jonathan Hayes','Apex Infrastructure UK Ltd',2,'Jonathan Hayes','Apex Infrastructure UK Ltd','j.hayes@apexbuild.co.uk','+44 20 7946 0912','United Kingdom','Composite',21,'GFRP Structural Rebar Coils & Wire Reinforcement Mesh','15,000 Meters','FOB','Mundra Port, India','Please provide pricing for 15,000m of 8mm & 12mm GFRP rebar coils for an offshore sea wall project in Scotland.',NULL,'In Progress','Technical spec sheet shared, awaiting freight forwarder rate confirmation.','2026-11-19 05:43:56','2026-11-28 05:44:28'),(3,'RFQ-2026-C442D','Tariq Al-Mansoor','Al-Mansoor Contracting Dubai',3,'Tariq Al-Mansoor','Al-Mansoor Contracting Dubai','tariq@gulfbuildcorp.ae','+971 4 391 8820','United Arab Emirates','Bathware',1,'Stainless Steel Premium Single Towel Rail','1200 Pieces','CIF','Jebel Ali Port, Dubai','Requesting quote for 1,200 units of SS304 towel rails for a 4-star boutique hotel project in Business Bay.',NULL,'','Customer looking for 30-day turnaround.','2026-11-19 05:43:56','2026-11-28 05:54:16');
/*!40000 ALTER TABLE `quotes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `country` varchar(100) NOT NULL,
  `product_purchased` varchar(255) DEFAULT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT 5.0,
  `review_text` text NOT NULL,
  `status` enum('PENDING','APPROVED','REJECTED') DEFAULT 'APPROVED',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,'Markus Schmidt',NULL,'EuroBau Hardware GmbH','Germany','SS 304 Architectural Door Handles',5.0,'Outstanding finishing and dimensional precision. Delivered on schedule at Hamburg port.','APPROVED','2026-11-28 05:40:17','2026-11-28 05:40:17'),(2,'Hassan Al-Mansoor',NULL,'Gulf Construction Supplies','UAE','Concealed Hinges & Bathware',5.0,'Reliable partner for commercial project hardware. The corrosion resistance is exceptional.','APPROVED','2026-11-28 05:40:17','2026-11-28 05:40:17'),(3,'James Thornton',NULL,'Atlas Architectural Inc.','United States','Brass Cabinet Hardware',4.9,'Excellent OEM customization and packaging. Highly recommended for wholesale import.','APPROVED','2026-11-28 05:40:17','2026-11-28 10:19:29');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=171 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_name','RUDRAKSH GLOBAL COMPANY','2026-11-19 05:43:57','2026-11-19 05:43:57'),(2,'site_tagline','Connecting Quality Products to Global Markets','2026-11-19 05:43:57','2026-11-19 05:43:57'),(3,'company_legal_name','Rudraksh Global Company Private Limited','2026-11-19 05:43:57','2026-11-19 05:43:57'),(4,'company_email','info@rudrakshglobal.com','2026-11-19 05:43:57','2026-11-19 05:43:57'),(5,'sales_email','export@rudrakshglobal.com','2026-11-19 05:43:57','2026-11-19 05:43:57'),(6,'company_phone','+91 98765 43210','2026-11-19 05:43:57','2026-11-19 05:43:57'),(7,'company_whatsapp','+919876543210','2026-11-19 05:43:57','2026-11-19 05:43:57'),(8,'company_address','Plot No. 43-45, GIDC Industrial Estate, Shapar (Veraval), Rajkot - 360024, Gujarat, INDIA','2026-11-19 05:43:57','2026-11-28 06:32:21'),(9,'export_ports','Mundra Port, Kandla Port, Pipavav Port, Nhava Sheva (JNPT) Mumbai','2026-11-19 05:43:57','2026-11-19 05:43:57'),(10,'about_company','RUDRAKSH GLOBAL COMPANY is a premier Indian manufacturer, supplier, and international exporter specializing in high-precision Architectural Hardware, Luxury Bathware accessories, and High-Performance Composite Materials. Founded with a mission to bridge superior manufacturing craftsmanship with international standards, we supply contractors, distributors, and infrastructure developments in more than 50 countries worldwide.','2026-11-19 05:43:57','2026-11-19 05:43:57'),(11,'our_story','Established in 2008 in the vibrant engineering hub of Rajkot, Gujarat, Rudraksh Global began as a specialized precision hardware facility. Over nearly two decades of continuous innovation and technological advancement, we expanded our footprint into luxury commercial bathware and cutting-edge structural composite engineering (GFRP). Today, our integrated industrial plants house state-of-the-art CNC machining centers, automated pultrusion lines, electroplating and PVD coating units, and comprehensive testing laboratories.','2026-11-19 05:43:57','2026-11-19 05:43:57'),(12,'vision','To be the most trusted and preferred international manufacturing partner for hardware, bathware, and composite engineering solutions, distinguished by exceptional quality, ethical trade practices, and sustainable innovation.','2026-11-19 05:43:57','2026-11-19 05:43:57'),(13,'mission','To manufacture and deliver zero-defect precision products that meet and exceed international specifications (ASTM, EN, CE, ISO), ensuring seamless global supply chains, direct manufacturer value, and long-term client relationships across all continents.','2026-11-19 05:43:57','2026-11-19 05:43:57'),(14,'facebook_url','https://facebook.com/rudrakshglobal','2026-11-19 05:43:57','2026-11-19 05:43:57'),(15,'linkedin_url','https://linkedin.com/company/rudrakshglobal','2026-11-19 05:43:57','2026-11-19 05:43:57'),(16,'instagram_url','https://instagram.com/rudrakshglobal','2026-11-19 05:43:57','2026-11-19 05:43:57'),(17,'youtube_url','https://youtube.com/@rudrakshglobal','2026-11-19 05:43:57','2026-11-19 05:43:57'),(18,'whatsapp_url','https://wa.me/919876543210','2026-11-19 05:43:57','2026-11-19 05:43:57'),(19,'meta_title','Rudraksh Global Company | Manufacturer & International Exporter','2026-11-19 05:43:57','2026-11-19 05:43:57'),(20,'meta_description','Manufacturer, supplier and global exporter of high-precision hardware, luxury bathware, and high-tensile composite rebar & mesh. Serving 50+ countries worldwide with ISO 9001 certified quality.','2026-11-19 05:43:57','2026-11-19 05:43:57'),(21,'company_name','RUDRAKSH GLOBAL COMPANY','2026-11-28 05:40:17','2026-11-28 05:40:17'),(22,'company_tagline','Connecting Quality Products to Global Markets','2026-11-28 05:40:17','2026-11-28 05:40:17'),(23,'business_nature','Architectural Hardware & Bathware Manufacturer & Global Exporter','2026-11-28 05:40:17','2026-11-28 05:40:17'),(24,'home_hero_badge','GLOBAL ARCHITECTURAL HARDWARE & BATHWARE EXPORTER','2026-11-28 05:40:17','2026-11-28 05:40:17'),(25,'home_hero_title','Quality Across <span class=\"text-teal\">Every Architectural Solution</span>','2026-11-28 05:40:17','2026-11-28 05:40:17'),(26,'home_hero_lead','RUDRAKSH GLOBALCOMPANY delivers precision-engineered architectural hardware, luxury bathware fittings, and export-grade industrial components to commercial and residential distributors across 45+ countries.','2026-11-28 05:40:17','2026-11-28 10:24:08'),(27,'home_hero_btn1_text','Explore Products','2026-11-28 05:40:17','2026-11-28 05:40:17'),(28,'home_hero_btn1_link','products.php','2026-11-28 05:40:17','2026-11-28 05:40:17'),(29,'home_hero_btn2_text','Get Quote','2026-11-28 05:40:17','2026-11-28 05:40:17'),(30,'home_hero_btn2_link','quote.php','2026-11-28 05:40:17','2026-11-28 05:40:17'),(31,'home_catalogue_btn_text','Catalogues','2026-11-28 05:40:17','2026-11-28 13:12:54'),(32,'home_about_badge','OUR HERITAGE & INFRASTRUCTURE','2026-11-28 05:40:17','2026-11-28 05:40:17'),(33,'home_about_title','About RUDRAKSH GLOBAL COMPANY','2026-11-28 05:40:17','2026-11-28 05:40:17'),(34,'home_about_content_1','RUDRAKSH GLOBAL COMPANY is a premier Indian manufacturer and global exporter of high-precision architectural hardware, stainless steel bathware, and export-grade composite solutions.','2026-11-28 05:40:17','2026-11-28 05:40:17'),(35,'home_about_content_2','From Rajkot, Gujarat to worldwide seaports, our state-of-the-art foundry, automated CNC machining, and electroplating infrastructure ensure zero-defect quality and dependable global supply.','2026-11-28 05:40:17','2026-11-28 05:40:17'),(36,'home_export_badge','GLOBAL EXPORT NETWORK','2026-11-28 05:40:17','2026-11-28 05:40:17'),(37,'home_export_title','Supplying Over 45+ Nations Worldwide','2026-11-28 05:40:17','2026-11-28 05:40:17'),(38,'home_export_subtitle','Seamless export execution with proximity to Mundra and Kandla ports, offering complete container consolidation (FCL/LCL) and compliant documentation.','2026-11-28 05:40:17','2026-11-28 05:40:17'),(39,'home_hero_image','p6.jpeg','2026-11-28 06:21:36','2026-11-28 06:21:36'),(45,'whatsapp_number','','2026-11-28 06:32:21','2026-11-28 06:32:21'),(47,'business_hours','','2026-11-28 06:32:21','2026-11-28 06:32:21'),(48,'countries_exported','65+','2026-11-28 06:32:21','2026-11-28 06:32:21'),(49,'annual_production','12 Million+ Units','2026-11-28 06:32:21','2026-11-28 06:32:21'),(50,'manufacturing_area','250,000 Sq. Ft.','2026-11-28 06:32:21','2026-11-28 06:32:21'),(51,'global_clients','450+ Importers','2026-11-28 06:32:21','2026-11-28 06:32:21'),(54,'twitter_url','','2026-11-28 06:32:21','2026-11-28 06:32:21'),(57,'smtp_host','smtp.gmail.com','2026-11-28 06:32:21','2026-12-03 12:11:24'),(58,'smtp_port','587','2026-11-28 06:32:21','2026-12-03 12:11:24'),(59,'smtp_username','export@rudrakshglobalco.com','2026-11-28 06:32:21','2026-12-03 12:11:24'),(60,'smtp_password','jvvrrhkzjnegxkhc','2026-11-28 06:32:21','2026-12-03 12:11:24'),(61,'smtp_encryption','tls','2026-11-28 06:32:21','2026-12-03 12:11:24'),(62,'smtp_from_email','export@rudrakshglobalco.com','2026-11-28 06:32:21','2026-12-03 12:11:24'),(63,'smtp_from_name','RUDRAKSH','2026-11-28 06:32:21','2026-12-03 12:11:24'),(106,'about_certs_badge','Compliance','2026-11-28 12:24:14','2026-11-28 12:24:14'),(107,'about_certs_title','Certificates of Quality Assurance','2026-11-28 12:24:14','2026-11-28 12:24:14'),(108,'about_certs_subtitle','','2026-11-28 12:24:14','2026-11-28 12:24:14'),(109,'home_featured_badge','FLAGSHIP LINES','2026-11-28 12:32:49','2026-11-28 12:32:49'),(110,'home_featured_title','Featured Export Collections','2026-11-28 12:32:49','2026-11-28 12:32:49'),(111,'home_featured_count','6','2026-11-28 12:32:49','2026-11-28 12:39:42'),(115,'home_divisions_badge','OUR DIVISIONS','2026-11-28 12:34:44','2026-11-28 12:34:44'),(116,'home_divisions_title','Engineered For Architecture, Built For Generations','2026-11-28 12:34:44','2026-11-28 12:34:44'),(117,'home_divisions_sub','Explore our three core manufacturing divisions delivering precision architectural components to international distributors.','2026-11-28 12:34:44','2026-11-28 12:34:44'),(118,'home_div1_desc','High-end solid brass cabinet knobs, architectural pull handles, zinc alloy fittings, and luxury wardrobe joinery hardware manufactured for premier global millwork.','2026-11-28 12:34:44','2026-11-28 12:35:10'),(119,'home_div2_desc','Luxury AISI 304/316 grade stainless steel towel bars, designer soap dishes, tumbler holders, and commercial hospitality accessories engineered for zero rust.','2026-11-28 12:34:44','2026-11-28 12:34:44'),(120,'home_div3_desc','Cutting-edge Glass Fiber Reinforced Polymer (GFRP) structural rebar coils, reinforcement mesh, and continuous composite rods exceeding ASTM D7957 for bridges and marine ports.','2026-11-28 12:34:44','2026-11-28 12:34:44'),(155,'contact_show_plant_map','1','2026-12-03 12:59:30','2026-12-03 12:59:31'),(156,'contact_show_port_box','1','2026-12-03 12:59:30','2026-12-03 12:59:31'),(161,'footer_show_badges','1','2026-12-03 13:14:14','2026-12-03 13:14:52'),(162,'footer_show_quick_links','1','2026-12-03 13:14:14','2026-12-03 13:14:14'),(163,'footer_show_whatsapp','1','2026-12-03 13:14:14','2026-12-03 13:14:14'),(164,'footer_copyright_text','','2026-12-03 13:14:14','2026-12-03 13:14:14');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subcategories`
--

DROP TABLE IF EXISTS `subcategories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `fk_subcategories_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subcategories`
--

LOCK TABLES `subcategories` WRITE;
/*!40000 ALTER TABLE `subcategories` DISABLE KEYS */;
INSERT INTO `subcategories` VALUES (1,1,'Cabinet Handles & Pulls','cabinet-handles','Modern architectural cabinet and wardrobe handles',NULL,1,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(2,1,'Designer Knobs','designer-knobs','Intricately patterned brass and zinc knobs',NULL,2,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(3,1,'Door & Gate Hardware','door-hardware','Luxury heavy-duty door pulls and fittings',NULL,3,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(4,2,'Towel Rails & Bars','towel-rails','High-grade stainless steel towel rails',NULL,1,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(5,2,'Soap Dishes & Trays','soap-dishes','Wall-mounted designer soap dishes and holders',NULL,2,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(6,2,'Tumbler & Toothbrush Holders','tumbler-holders','Modern wall-mounted tumbler holders',NULL,3,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(7,3,'GFRP Rebar Coils','gfrp-rebar-coils','Corrosion-proof continuous fiber rebar coils',NULL,1,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(8,3,'FRP Reinforcement Mesh','frp-reinforcement-mesh','Structural fiberglass geogrid and wire mesh',NULL,2,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56'),(9,3,'Solid Composite Rods','solid-composite-rods','High-tensile pultruded rebar rods 6mm to 32mm',NULL,3,'Active','2026-11-19 05:43:56','2026-11-19 05:43:56');
/*!40000 ALTER TABLE `subcategories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_name` varchar(100) NOT NULL,
  `client_company` varchar(150) NOT NULL,
  `country` varchar(100) NOT NULL,
  `rating` int(11) DEFAULT 5,
  `content` text NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Alexander Wright','Wright & Co. Architectural Hardware','United Kingdom',5,'Rudraksh Global has been our premier supplier of luxury brass handles and knobs for 4 years. Their packaging, dimensional consistency, and custom finishes are indistinguishable from European high-end brands at very competitive FOB rates.',NULL,'Active','2026-11-19 05:43:57'),(2,'Marcus Vance','Vance Coastal Construction LLC','United States (Florida)',5,'Switching to Rudraksh GFRP rebar coils for our seawater canal walls in Southern Florida eliminated chloride corrosion issues completely. Deliveries to Miami port have been punctual without a single broken coil.',NULL,'Active','2026-11-19 05:43:57'),(3,'Rashid Al-Kuwari','Doha Luxury Resorts & Spa','Qatar',5,'We procured over 4,000 units of SS304 bathware accessories for a major hospitality project in Doha. The mirror polish and matte black coatings have remained pristine despite heavy humidity.',NULL,'Active','2026-11-19 05:43:57'),(4,'Frederik Lindqvist','Nordic Building Supplies AB','Sweden',5,'Extremely professional export team. From rapid quotation generation to transparent container tracking and pristine pallets, Rudraksh sets the standard for international B2B suppliers.',NULL,'Active','2026-11-19 05:43:57');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `mobile` varchar(40) NOT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `country` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('Active','Suspended') DEFAULT 'Active',
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'David Miller','david.miller@globalb2b.com','+1 415 890 2341','Miller Architectural Imports LLC','United States','$2y$10$Bax//eR883ZMeHV0yzxJEOjpmr..uKqz/sXb2aCZQhIfSTmVJqr0i','Active',NULL,NULL,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(2,'Jonathan Hayes','j.hayes@apexbuild.co.uk','+44 20 7946 0912','Apex Infrastructure UK Ltd','United Kingdom','$2y$10$Bax//eR883ZMeHV0yzxJEOjpmr..uKqz/sXb2aCZQhIfSTmVJqr0i','Active',NULL,NULL,'2026-11-19 05:43:56','2026-11-19 05:43:56'),(3,'Tariq Al-Mansoor','tariq@gulfbuildcorp.ae','+971 4 391 8820','Al-Mansoor Contracting Dubai','United Arab Emirates','$2y$10$Bax//eR883ZMeHV0yzxJEOjpmr..uKqz/sXb2aCZQhIfSTmVJqr0i','Active',NULL,NULL,'2026-11-19 05:43:56','2026-11-19 05:43:56');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_wishlist_prod` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist`
--

LOCK TABLES `wishlist` WRITE;
/*!40000 ALTER TABLE `wishlist` DISABLE KEYS */;
INSERT INTO `wishlist` VALUES (1,1,NULL,6,'2026-11-19 05:43:56'),(2,1,NULL,11,'2026-11-19 05:43:56'),(3,1,NULL,21,'2026-11-19 05:43:56'),(4,NULL,'a1ac6c33c65266783292622c5d90d749',6,'2026-11-19 06:20:28');
/*!40000 ALTER TABLE `wishlist` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'rudraksh'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-03 18:44:59
