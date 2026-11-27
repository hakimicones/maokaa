-- MySQL dump 10.19  Distrib 10.3.39-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: fatt
-- ------------------------------------------------------
-- Server version	10.3.39-MariaDB-0ubuntu0.20.04.2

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
-- Table structure for table `actualites`
--

DROP TABLE IF EXISTS `actualites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `actualites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `excerpt` varchar(500) DEFAULT NULL,
  `published_at` datetime DEFAULT current_timestamp(),
  `status` enum('published','draft') DEFAULT 'draft',
  `author_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `author_id` (`author_id`),
  KEY `published_at` (`published_at`),
  KEY `status` (`status`),
  CONSTRAINT `actualites_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `actualites`
--

LOCK TABLES `actualites` WRITE;
/*!40000 ALTER TABLE `actualites` DISABLE KEYS */;
/*!40000 ALTER TABLE `actualites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `fullname` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `active` tinyint(4) DEFAULT 1,
  `must_change_password` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `role` enum('admin','editor') DEFAULT 'admin',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'admin','$2y$10$lcQB5JIPnZeOTONHpzso0uFDSFQ1TNh5OH2lqw/wTgrw7h.XEx7wK','Admin VEP','admin@vep.dz',1,0,'2026-05-23 08:29:22','2026-07-27 10:54:39','admin');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,1,'activate_theme','Thème \'hebergement\' activé','154.243.40.112','2026-11-26 08:37:14'),(2,1,'upload_theme','Thème \'fatt-f-d-ration-alg-rienne-de-tennis-de-table\' installé et activé','154.243.40.112','2026-11-26 08:45:28'),(3,1,'upload_theme','Thème \'fatt-version2\' installé et activé','154.243.40.112','2026-11-26 08:55:23'),(4,1,'menu_add','Ajout menu : CAF','154.243.40.112','2026-11-26 08:56:05'),(5,1,'menu_add','Ajout menu : Annuaire','154.243.40.112','2026-11-26 09:42:03'),(6,1,'menu_add','Ajout menu : Compétitions','154.243.40.112','2026-11-26 09:42:50'),(7,1,'delete_theme','Thème \'fatt-f-d-ration-alg-rienne-de-tennis-de-table\' supprimé','154.243.40.112','2026-11-26 10:11:09'),(8,1,'upload_theme','Thème \'fatt-version4\' installé et activé','154.243.40.112','2026-11-26 10:11:42'),(9,1,'delete_theme','Thème \'fatt-version2\' supprimé','154.243.40.112','2026-11-26 10:21:47'),(10,1,'upload_theme','Thème \'version-2\' installé et activé','154.243.40.112','2026-11-26 10:22:08'),(11,1,'delete_theme','Thème \'fatt-version4\' supprimé','154.243.40.112','2026-11-26 10:34:53'),(12,1,'upload_theme','Thème \'version-3\' installé et activé','154.243.40.112','2026-11-26 10:35:26'),(13,1,'upload_theme','Thème \'version4\' installé et activé','154.243.40.112','2026-11-26 10:53:24'),(14,1,'activate_theme','Thème \'version-3\' activé','154.243.40.112','2026-11-26 10:54:36'),(15,1,'activate_theme','Thème \'version4\' activé','154.243.40.112','2026-11-26 10:54:57'),(16,1,'upload_logo','Logo modifié','154.243.40.112','2026-11-26 10:55:18'),(17,1,'inline_edit','Champ \'body\' modifié sur la page \'contact\'','154.243.40.112','2026-11-26 10:58:47'),(18,1,'inline_edit','Champ \'body\' modifié sur la page \'news\'','154.243.40.112','2026-11-26 13:37:11'),(19,1,'inline_edit','Champ \'body\' modifié sur la page \'news\'','154.243.40.112','2026-11-26 13:41:33'),(20,1,'inline_edit','Champ \'body\' modifié sur la page \'news\'','154.243.40.112','2026-11-26 13:41:38'),(21,1,'inline_edit','Champ \'body\' modifié sur la page \'news\'','154.243.40.112','2026-11-26 13:41:40'),(22,1,'inline_edit','Champ \'body\' modifié sur la page \'news\'','154.243.40.112','2026-11-26 13:41:41');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `parent_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `sujet` varchar(255) DEFAULT NULL,
  `message` longtext DEFAULT NULL,
  `lu` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `lu` (`lu`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `content`
--

DROP TABLE IF EXISTS `content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `content` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(512) DEFAULT NULL,
  `body` longtext DEFAULT NULL,
  `template` varchar(100) DEFAULT 'default',
  `status` enum('published','draft') DEFAULT 'published',
  `language` varchar(10) DEFAULT 'fr',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `content`
--

LOCK TABLES `content` WRITE;
/*!40000 ALTER TABLE `content` DISABLE KEYS */;
INSERT INTO `content` VALUES (1,'home','Accueil',NULL,NULL,NULL,NULL,'home','published','fr','2026-11-26 06:50:25',NULL),(2,'about','À propos',NULL,NULL,NULL,NULL,'page','published','fr','2026-11-26 06:50:25',NULL),(3,'contact','Contact','','','','<section class=\"py-5 fade-in\"><div class=\"container\"><div class=\"row g-4 g-lg-5 align-items-stretch\"><div class=\"col-md-6 col-lg-3\"><div class=\"info-card h-100 text-center\"><div class=\"mb-3\"><i class=\"fas fa-table-tennis-paddle-ball fa-2x\"></i></div><h3>La FATT</h3><p>Promouvoir et développer le tennis de table à travers tout le territoire national, de la formation des jeunes à l’élite internationale.</p></div></div><div class=\"col-md-6 col-lg-3\"><div class=\"info-card h-100 text-center\"><div class=\"mb-3\"><i class=\"fas fa-location-dot fa-2x\"></i></div><h3>Adresse</h3><p>Complexe sportif olympique, Alger</p></div></div><div class=\"col-md-6 col-lg-3\"><div class=\"info-card h-100 text-center\"><div class=\"mb-3\"><i class=\"fas fa-phone fa-2x\"></i></div><h3>Téléphone</h3><p><a href=\"tel:+213211234567\">+213 21 123 45 67</a></p></div></div><div class=\"col-md-6 col-lg-3\"><div class=\"info-card h-100 text-center\"><div class=\"mb-3\"><i class=\"fas fa-envelope fa-2x\"></i></div><h3>Email</h3><p><a href=\"mailto:info@fatt.dz\">info@fatt.dz</a></p></div></div></div></div></section>[contact_form]','page','published','fr','2026-11-26 06:50:25','2026-11-26 11:26:50'),(4,'news','News','','','','<div class=\"container\"><div class=\"collapse navbar-collapse\" id=\"navbarNav\"><ul class=\"navbar-nav ml-auto\"><li class=\"nav-item\"><a class=\"nav-link\" href=\"index.html\">Accueil</a></li><li class=\"nav-item dropdown\"><a class=\"nav-link dropdown-toggle\" data-toggle=\"dropdown\" href=\"#\">Ligues et Régions</a><div class=\"dropdown-menu\"><a class=\"dropdown-item\" href=\"generic.html?page=ligues-alger\">Alger</a><a class=\"dropdown-item\" href=\"generic.html?page=ligues-oran\">Oran</a><a class=\"dropdown-item\" href=\"generic.html?page=ligues-constantine\">Constantine</a><a class=\"dropdown-item\" href=\"generic.html?page=ligues-toutes\">Toutes les ligues</a></div></li><li class=\"nav-item active\"><a class=\"nav-link\" href=\"news.html\">News</a></li><li class=\"nav-item\"><a class=\"nav-link\" href=\"generic.html?page=tennis-table\">Tennis de Table</a></li><li class=\"nav-item dropdown\"><a class=\"nav-link dropdown-toggle\" data-toggle=\"dropdown\" href=\"#\">La FATT</a><div class=\"dropdown-menu\"><a class=\"dropdown-item\" href=\"generic.html?page=fatt-presentation\">Présentation</a><a class=\"dropdown-item\" href=\"generic.html?page=fatt-bureau\">Bureau Exécutif</a><a class=\"dropdown-item\" href=\"generic.html?page=fatt-palmares\">Palmarès National et International</a><a class=\"dropdown-item\" href=\"generic.html?page=fatt-encadrement\">Encadrement Technique</a></div></li><li class=\"nav-item\"><a class=\"nav-link\" href=\"generic.html?page=dtn\">D.T.N</a></li><li class=\"nav-item dropdown\"><a class=\"nav-link dropdown-toggle\" data-toggle=\"dropdown\" href=\"#\">Compétitions</a><div class=\"dropdown-menu\"><a class=\"dropdown-item\" href=\"generic.html?page=competitions-national\">Championnat National</a><a class=\"dropdown-item\" href=\"generic.html?page=competitions-regional\">Championnat Régional</a><a class=\"dropdown-item\" href=\"generic.html?page=competitions-coupe\">Coupe d\'Algérie</a><a class=\"dropdown-item\" href=\"generic.html?page=competitions-toutes\">Toutes les compétitions</a></div></li><li class=\"nav-item\"><a class=\"nav-link\" href=\"generic.html?page=galerie\">Galeries</a></li><li class=\"nav-item\"><a class=\"nav-link\" href=\"generic.html?page=annuaire\">Annuaire</a></li><li class=\"nav-item\"><a class=\"nav-link\" href=\"contact.html\">Nous Contacter</a></li></ul></div></div><section class=\"py-5\"><div class=\"container\"><div class=\"row\"><div class=\"col-lg-8 news-list\"><h2 class=\"news-heading\">Toutes les actualités</h2><article class=\"news-item\"><a class=\"news-item__media\" href=\"news-detail.html\"><img src=\"themes/version4/assets/images/news-1.jpg\" alt=\"Dispositions pratiques 2026-2027\"><span class=\"news-item__plus\"><i class=\"fas fa-plus\"></i></span></a><div class=\"news-item__body\"><span class=\"news-item__date\"><i class=\"far fa-calendar-alt\"></i> Saison 2026-2027</span><h3 class=\"news-item__title\"><a href=\"news-detail.html\">Dispositions pratiques 2026-2027 <span class=\"ar\">أحكام التطبيقية</span></a></h3><p class=\"news-item__text\">Disponible suite à la tenue de la réunion de la commission technique nationale.</p><a class=\"news-item__btn\" href=\"news-detail.html\">Détails <i class=\"fas fa-plus\"></i></a></div></article><article class=\"news-item\"><a class=\"news-item__media\" href=\"news-detail.html\"><img src=\"themes/version4/assets/images/news-2.jpg\" alt=\"Engagement des arbitres 2026-2027\"><span class=\"news-item__plus\"><i class=\"fas fa-plus\"></i></span></a><div class=\"news-item__body\"><span class=\"news-item__date\"><i class=\"far fa-calendar-alt\"></i> Saison 2026-2027</span><h3 class=\"news-item__title\"><a href=\"news-detail.html\">Engagement des arbitres 2026-2027</a></h3><p class=\"news-item__text\">La Fédération met à la disposition des arbitres l\'imprimé portant fiche d\'engagement de la saison.</p><a class=\"news-item__btn\" href=\"news-detail.html\">Détails <i class=\"fas fa-plus\"></i></a></div></article><article class=\"news-item\"><a class=\"news-item__media\" href=\"news-detail.html\"><img src=\"themes/version4/assets/images/news-3.jpg\" alt=\"Calendrier et Domiciliation des compétitions\"><span class=\"news-item__plus\"><i class=\"fas fa-plus\"></i></span></a><div class=\"news-item__body\"><span class=\"news-item__date\"><i class=\"far fa-calendar-alt\"></i> Saison 2026/2027</span><h3 class=\"news-item__title\"><a href=\"news-detail.html\">Calendrier et Domiciliation des compétitions 2026/2027 <span class=\"ar\">برنامج المنافسات و توطينها</span></a></h3><p class=\"news-item__text\">En prévision du nouveau championnat sportif 2027/2026.</p><a class=\"news-item__btn\" href=\"news-detail.html\">Détails <i class=\"fas fa-plus\"></i></a></div></article><article class=\"news-item\"><a class=\"news-item__media\" href=\"news-detail.html\"><img src=\"themes/version4/assets/images/news-1.jpg\" alt=\"Mbarat Essed 2026-2027\"><span class=\"news-item__plus\"><i class=\"fas fa-plus\"></i></span></a><div class=\"news-item__body\"><span class=\"news-item__date\"><i class=\"far fa-calendar-alt\"></i> 9 &amp; 10 octobre 2026</span><h3 class=\"news-item__title\"><a href=\"news-detail.html\">إعلان يخص مبريات السد 2026-2027</a></h3><p class=\"news-item__text\">تأجيل مباريات السد إلى يومي 9 و 10 أكتوبر 2026.</p><a class=\"news-item__btn\" href=\"news-detail.html\">Détails <i class=\"fas fa-plus\"></i></a></div></article><ul class=\"pagination\"></ul></div><div class=\"sidebar mb-4\"><h4 class=\"sidebar-title\">Prochaines compétitions</h4><ul class=\"competition-list\"><li><a href=\"generic.html?page=competitions-national\"><span class=\"comp-title\">Championnat National U15</span><span class=\"comp-date\"><i class=\"far fa-calendar-alt\"></i> 15-20 Nov 2026 · Alger</span></a></li><li><a href=\"generic.html?page=competitions-regional\"><span class=\"comp-title\">Tournoi Régional Est</span><span class=\"comp-date\"><i class=\"far fa-calendar-alt\"></i> 25-28 Nov 2026 · Constantine</span></a></li><li><a href=\"generic.html?page=competitions-coupe\"><span class=\"comp-title\">Coupe d\'Algérie</span><span class=\"comp-date\"><i class=\"far fa-calendar-alt\"></i> 10-15 Déc 2026 · Oran</span></a></li></ul></div><div class=\"sidebar mb-4\"><h4 class=\"sidebar-title\">Actualités récentes</h4><ul class=\"sidebar-list\"><li><a href=\"news-detail.html\">Dispositions pratiques 2026-2027</a></li><li><a href=\"news-detail.html\">Engagement des arbitres 2026-2027</a></li><li><a href=\"news-detail.html\">Calendrier et Domiciliation des compétitions</a></li><li><a href=\"news-detail.html\">إعلان يخص مبريات السد 2026-2027</a></li></ul></div><div class=\"sidebar\"><h4 class=\"sidebar-title\">Newsletter</h4><p class=\"text-muted small mb-3\">Recevez les dernières actualités de la FATT directement dans votre boîte mail.</p></div></div></div></section>','default','published','fr','2026-11-26 07:56:49','2026-11-26 14:34:47');
/*!40000 ALTER TABLE `content` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_attempts`
--

DROP TABLE IF EXISTS `login_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip` varchar(45) NOT NULL,
  `attempted_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ip` (`ip`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_attempts`
--

LOCK TABLES `login_attempts` WRITE;
/*!40000 ALTER TABLE `login_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `login_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marques`
--

DROP TABLE IF EXISTS `marques`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `marques` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marques`
--

LOCK TABLES `marques` WRITE;
/*!40000 ALTER TABLE `marques` DISABLE KEYS */;
/*!40000 ALTER TABLE `marques` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `position` int(11) DEFAULT 0,
  `active` tinyint(1) DEFAULT 1,
  `params` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  KEY `idx_menu_position` (`menu_id`,`position`),
  CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE,
  CONSTRAINT `menu_items_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_items`
--

LOCK TABLES `menu_items` WRITE;
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
INSERT INTO `menu_items` VALUES (1,1,NULL,'Accueil','/',NULL,0,1,'{\"icon\":0}','2026-11-26 06:50:25','2026-11-26 10:13:16'),(2,1,NULL,'Ligues et Régions','/ligues','fas fa-info-circle',1,1,'{\"icon\":0}','2026-11-26 06:50:25','2026-11-26 09:49:55'),(3,1,NULL,'News','/news','fas fa-award',2,1,'{\"icon\":0}','2026-11-26 06:50:25','2026-11-26 09:29:26'),(4,1,NULL,'FATT','/FATT','fas fa-handshake',4,1,'{\"icon\":0}','2026-11-26 06:50:25','2026-11-26 09:49:33'),(5,1,NULL,'Tennis de Table','/tennis','fas fa-box',4,1,'{\"icon\":0}','2026-11-26 06:50:25','2026-11-26 09:29:50'),(6,1,NULL,'DTN','/DTN','fas fa-newspaper',5,1,'{\"icon\":0}','2026-11-26 06:50:25','2026-11-26 09:32:09'),(7,1,NULL,'Contacts','/contact','fas fa-envelope',9,1,'{\"icon\":0}','2026-11-26 06:50:25','2026-11-26 09:46:55'),(8,1,NULL,'Galeries','/galeries',NULL,7,1,'{\"icon\":0}','2026-11-26 08:56:05','2026-11-26 09:46:39'),(9,1,NULL,'Annuaire','/Annuaire',NULL,8,1,'{\"icon\":0}','2026-11-26 09:42:03',NULL),(10,1,NULL,'Compétitions','/competition','6',0,1,'{\"icon\":0}','2026-11-26 09:42:50','2026-11-26 09:46:22');
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `label` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (1,'main','Menu Principal','Menu de navigation principal du site','2026-11-26 06:50:25',NULL);
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modules`
--

DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('core','annex','addon') NOT NULL DEFAULT 'addon',
  `enabled` tinyint(1) NOT NULL DEFAULT 0,
  `depends_on` varchar(255) DEFAULT NULL,
  `installed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modules`
--

LOCK TABLES `modules` WRITE;
/*!40000 ALTER TABLE `modules` DISABLE KEYS */;
INSERT INTO `modules` VALUES (1,'pages','Pages CMS','core',1,NULL,'2026-11-26 06:50:25'),(2,'media','Médias','annex',1,'pages','2026-11-26 06:50:25'),(3,'menus','Menus','annex',1,'pages','2026-11-26 06:50:25'),(4,'messages','Messages','annex',1,'pages','2026-11-26 06:50:25'),(5,'sliders','Sliders','annex',1,'pages','2026-11-26 06:50:25'),(6,'products','Produits','addon',0,'pages,media','2026-11-26 06:50:25'),(7,'brands','Marques','addon',0,'pages,media','2026-11-26 06:50:25'),(8,'partners','Partenaires','addon',0,'pages,media','2026-11-26 06:50:25'),(9,'news','Actualités','addon',1,'pages,media','2026-11-26 06:50:25');
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partenaires`
--

DROP TABLE IF EXISTS `partenaires`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `partenaires` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partenaires`
--

LOCK TABLES `partenaires` WRITE;
/*!40000 ALTER TABLE `partenaires` DISABLE KEYS */;
/*!40000 ALTER TABLE `partenaires` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produit_images`
--

DROP TABLE IF EXISTS `produit_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produit_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produit_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `produit_id` (`produit_id`),
  KEY `display_order` (`display_order`),
  CONSTRAINT `produit_images_ibfk_1` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produit_images`
--

LOCK TABLES `produit_images` WRITE;
/*!40000 ALTER TABLE `produit_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `produit_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produits`
--

DROP TABLE IF EXISTS `produits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `description_complete` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `brochure_pdf` varchar(255) DEFAULT NULL,
  `categorie_id` int(11) NOT NULL,
  `marque_id` int(11) DEFAULT NULL,
  `lettre_alphabet` char(1) DEFAULT NULL,
  `caracteristiques_techniques` longtext DEFAULT NULL,
  `active` tinyint(4) DEFAULT 1,
  `featured` tinyint(4) DEFAULT 0,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `marque_id` (`marque_id`),
  KEY `lettre_alphabet` (`lettre_alphabet`),
  KEY `categorie_id` (`categorie_id`),
  KEY `featured` (`featured`),
  KEY `active` (`active`),
  CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `produits_ibfk_2` FOREIGN KEY (`marque_id`) REFERENCES `marques` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produits`
--

LOCK TABLES `produits` WRITE;
/*!40000 ALTER TABLE `produits` DISABLE KEYS */;
/*!40000 ALTER TABLE `produits` ENABLE KEYS */;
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'active_theme','version4','2026-11-26 10:54:57'),(11,'site_logo','assets/images/settings/logo_6b081016b4858.png','2026-11-26 10:55:18');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sliders`
--

DROP TABLE IF EXISTS `sliders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sliders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slider_id` int(11) NOT NULL,
  `label` varchar(255) NOT NULL,
  `subtitle` varchar(500) DEFAULT NULL,
  `bg` varchar(100) NOT NULL DEFAULT '#dde4ee',
  `image` varchar(500) DEFAULT NULL,
  `text_position` varchar(20) NOT NULL DEFAULT 'center',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_slider_id` (`slider_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sliders`
--

LOCK TABLES `sliders` WRITE;
/*!40000 ALTER TABLE `sliders` DISABLE KEYS */;
/*!40000 ALTER TABLE `sliders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'fatt'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-27 10:00:48
