/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `barangays`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barangays` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Official barangay code',
  `district` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Administrative district (1-16)',
  `legislative_district` int DEFAULT NULL COMMENT 'Legislative district (1-6)',
  `zone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Zone classification if applicable',
  `latitude` decimal(10,8) DEFAULT NULL COMMENT 'Barangay center latitude',
  `longitude` decimal(11,8) DEFAULT NULL COMMENT 'Barangay center longitude',
  `boundaries` text COLLATE utf8mb4_unicode_ci COMMENT 'Text description of boundaries',
  `area_hectares` decimal(8,4) DEFAULT NULL COMMENT 'Area in hectares',
  `city` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Manila' COMMENT 'Always Manila for this system',
  `province` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Metro Manila' COMMENT 'Province/Region',
  `region` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NCR' COMMENT 'Region code',
  `zip_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Postal code',
  `barangay_hall_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Physical address of barangay hall',
  `contact_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Official contact number',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Official email address',
  `population` int DEFAULT '0' COMMENT 'Current population estimate',
  `households` int DEFAULT '0' COMMENT 'Number of households',
  `voters` int DEFAULT '0' COMMENT 'Registered voters count',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Whether barangay is active',
  `notes` text COLLATE utf8mb4_unicode_ci COMMENT 'Additional notes or remarks',
  `metadata` json DEFAULT NULL COMMENT 'Additional flexible data storage',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `barangays_code_unique` (`code`),
  KEY `barangays_district_name_index` (`district`,`name`),
  KEY `barangays_is_active_index` (`is_active`),
  KEY `barangays_city_district_index` (`city`,`district`),
  KEY `barangays_deleted_at_index` (`deleted_at`),
  KEY `barangays_name_index` (`name`),
  KEY `barangays_district_index` (`district`),
  KEY `barangays_legislative_district_index` (`legislative_district`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `benefit_distributions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `benefit_distributions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `program_beneficiary_id` bigint unsigned NOT NULL,
  `program_id` bigint unsigned NOT NULL,
  `inhabitant_id` bigint unsigned NOT NULL,
  `barangay_id` bigint unsigned NOT NULL,
  `distribution_batch` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Batch identifier for group distributions',
  `scheduled_date` date DEFAULT NULL,
  `distributed_date` date DEFAULT NULL,
  `status` enum('scheduled','distributed','received','verified','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `distributed_amount` decimal(10,2) DEFAULT NULL COMMENT 'Actual amount distributed',
  `benefit_description` text COLLATE utf8mb4_unicode_ci COMMENT 'Description of benefits distributed',
  `distributed_items` json DEFAULT NULL COMMENT 'List of items/services provided',
  `distribution_method` enum('cash','check','bank_transfer','mobile_wallet','goods','voucher','service','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `distribution_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Reference number (check number, transfer ID, etc.)',
  `distribution_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `received_confirmed` tinyint(1) NOT NULL DEFAULT '0',
  `received_date` date DEFAULT NULL,
  `received_time` time DEFAULT NULL,
  `receiver_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Name of person who received (if different from beneficiary)',
  `receiver_relationship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Relationship to beneficiary',
  `receiver_id_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receiver_id_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receiving_notes` text COLLATE utf8mb4_unicode_ci,
  `verified` tinyint(1) NOT NULL DEFAULT '0',
  `verified_date` date DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verification_notes` text COLLATE utf8mb4_unicode_ci,
  `verification_evidence` json DEFAULT NULL COMMENT 'Photos, documents, etc.',
  `quality_check_passed` tinyint(1) DEFAULT NULL,
  `quality_check_notes` text COLLATE utf8mb4_unicode_ci,
  `quality_checked_by` bigint unsigned DEFAULT NULL,
  `quality_check_date` date DEFAULT NULL,
  `has_issues` tinyint(1) NOT NULL DEFAULT '0',
  `issues_reported` json DEFAULT NULL COMMENT 'List of issues encountered',
  `resolution_notes` text COLLATE utf8mb4_unicode_ci,
  `resolved_date` date DEFAULT NULL,
  `distributed_by` bigint unsigned DEFAULT NULL,
  `recorded_by` bigint unsigned NOT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `benefit_distributions_program_beneficiary_id_foreign` (`program_beneficiary_id`),
  KEY `benefit_distributions_verified_by_foreign` (`verified_by`),
  KEY `benefit_distributions_quality_checked_by_foreign` (`quality_checked_by`),
  KEY `benefit_distributions_distributed_by_foreign` (`distributed_by`),
  KEY `benefit_distributions_recorded_by_foreign` (`recorded_by`),
  KEY `benefit_distributions_updated_by_foreign` (`updated_by`),
  KEY `benefit_distributions_program_id_status_index` (`program_id`,`status`),
  KEY `benefit_distributions_inhabitant_id_status_index` (`inhabitant_id`,`status`),
  KEY `benefit_distributions_barangay_id_status_index` (`barangay_id`,`status`),
  KEY `benefit_distributions_distribution_batch_index` (`distribution_batch`),
  KEY `benefit_distributions_scheduled_date_index` (`scheduled_date`),
  KEY `benefit_distributions_distributed_date_index` (`distributed_date`),
  KEY `benefit_distributions_received_date_index` (`received_date`),
  KEY `benefit_distributions_verified_date_index` (`verified_date`),
  KEY `benefit_distributions_received_confirmed_verified_index` (`received_confirmed`,`verified`),
  KEY `benefit_distributions_has_issues_index` (`has_issues`),
  CONSTRAINT `benefit_distributions_barangay_id_foreign` FOREIGN KEY (`barangay_id`) REFERENCES `barangays` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `benefit_distributions_distributed_by_foreign` FOREIGN KEY (`distributed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `benefit_distributions_inhabitant_id_foreign` FOREIGN KEY (`inhabitant_id`) REFERENCES `inhabitants` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `benefit_distributions_program_beneficiary_id_foreign` FOREIGN KEY (`program_beneficiary_id`) REFERENCES `program_beneficiaries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `benefit_distributions_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `benefit_distributions_quality_checked_by_foreign` FOREIGN KEY (`quality_checked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `benefit_distributions_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `benefit_distributions_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `benefit_distributions_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `household_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `household_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `household_id` bigint unsigned NOT NULL,
  `inhabitant_id` bigint unsigned NOT NULL,
  `relationship_to_head` enum('head','spouse','partner','child','parent','sibling','grandparent','grandchild','aunt_uncle','nephew_niece','cousin','in_law','stepchild','stepparent','adopted_child','foster_child','boarder','domestic_helper','caregiver','other_relative','other_non_relative') COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_joined` date DEFAULT NULL COMMENT 'When this person joined the household',
  `date_left` date DEFAULT NULL COMMENT 'When this person left the household',
  `status` enum('active','inactive','temporary','moved_out') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_primary_residence` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Is this their primary residence?',
  `notes` text COLLATE utf8mb4_unicode_ci COMMENT 'Additional notes about the relationship or membership',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_active_membership` (`household_id`,`inhabitant_id`,`status`),
  UNIQUE KEY `unique_household_head` (`household_id`,`relationship_to_head`),
  KEY `household_members_created_by_foreign` (`created_by`),
  KEY `household_members_updated_by_foreign` (`updated_by`),
  KEY `household_members_household_id_status_index` (`household_id`,`status`),
  KEY `household_members_inhabitant_id_is_primary_residence_index` (`inhabitant_id`,`is_primary_residence`),
  KEY `household_members_relationship_to_head_index` (`relationship_to_head`),
  KEY `household_members_date_joined_index` (`date_joined`),
  KEY `household_members_status_index` (`status`),
  CONSTRAINT `household_members_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `household_members_household_id_foreign` FOREIGN KEY (`household_id`) REFERENCES `households` (`id`) ON DELETE CASCADE,
  CONSTRAINT `household_members_inhabitant_id_foreign` FOREIGN KEY (`inhabitant_id`) REFERENCES `inhabitants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `household_members_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `households`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `households` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `household_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Auto-generated ID like HH-MNL-2025-0001',
  `head_id` bigint unsigned DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `zone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `member_count` int NOT NULL DEFAULT '0' COMMENT 'Auto-calculated from household members',
  `household_type` enum('nuclear','single_parent','extended','childless','grandparent_led','stepfamily','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `household_unit` enum('single_family_house','townhouse','condominium','duplex','mobile_home','informal_dwelling','apartment','boarding_house','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `income_bracket` enum('low','medium','high') COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Low: <₱10k, Medium: ₱10k-₱50k, High: >₱50k',
  `housing_tenure` enum('owned','rented','rent_free','informal_settler','caretaker') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `water_source` enum('faucet','deep_well','shallow_well','public_standpipe','spring','rainwater','water_vendor','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sanitation_type` enum('water_sealed','pit_latrine','open_pit','pour_flush','composting','none','shared') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `electricity_source` enum('grid','solar','generator','battery','candle_kerosene','none') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL COMMENT 'Decimal degrees',
  `longitude` decimal(11,8) DEFAULT NULL COMMENT 'Decimal degrees',
  `location_accuracy` enum('manual','gps_device','google_maps','geocoded','approximate') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map_notes` text COLLATE utf8mb4_unicode_ci COMMENT 'Notes about location/coordinates',
  `status` enum('active','inactive','abandoned','relocated') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `registered_at` timestamp NULL DEFAULT NULL,
  `barangay_id` bigint unsigned NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `households_household_id_unique` (`household_id`),
  KEY `households_head_id_foreign` (`head_id`),
  KEY `households_created_by_foreign` (`created_by`),
  KEY `households_updated_by_foreign` (`updated_by`),
  KEY `households_barangay_id_status_index` (`barangay_id`,`status`),
  KEY `households_zone_index` (`zone`),
  KEY `households_household_type_index` (`household_type`),
  KEY `households_income_bracket_index` (`income_bracket`),
  KEY `households_housing_tenure_index` (`housing_tenure`),
  KEY `households_member_count_index` (`member_count`),
  KEY `households_created_at_index` (`created_at`),
  KEY `coordinates_index` (`latitude`,`longitude`),
  KEY `location_status_index` (`barangay_id`,`zone`,`status`),
  CONSTRAINT `households_barangay_id_foreign` FOREIGN KEY (`barangay_id`) REFERENCES `barangays` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `households_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `households_head_id_foreign` FOREIGN KEY (`head_id`) REFERENCES `inhabitants` (`id`) ON DELETE SET NULL,
  CONSTRAINT `households_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `inhabitants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inhabitants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `middle_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `suffix` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` date NOT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `blood_type` enum('A+','A-','B+','B-','AB+','AB-','O+','O-','Unknown') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL COMMENT 'Height in meters',
  `weight` decimal(5,2) DEFAULT NULL COMMENT 'Weight in kilograms',
  `complexion` enum('fair','medium','dark','very_dark') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `civil_status` enum('single','married','widowed','separated','divorced','annulled') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citizenship` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Filipino',
  `religion` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ethnicity` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `education` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registered_voter` tinyint(1) NOT NULL DEFAULT '0',
  `resident_voter` tinyint(1) NOT NULL DEFAULT '0',
  `last_voted_year` year DEFAULT NULL,
  `id_type` enum('philsys','voters_id','sss','tin','umid','passport','drivers_license','postal_id','senior_citizen_id','pwd_id','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_4ps` tinyint(1) NOT NULL DEFAULT '0' COMMENT '4Ps Beneficiary',
  `is_senior` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Senior Citizen (60+)',
  `is_pwd` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Person with Disability',
  `pwd_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Type of disability',
  `is_ip` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indigenous Person',
  `ip_tribe` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indigenous tribe name',
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `zone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive','deceased','moved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `registered_at` timestamp NULL DEFAULT NULL,
  `barangay_id` bigint unsigned NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_id_per_barangay` (`barangay_id`,`id_type`,`id_number`),
  KEY `inhabitants_created_by_foreign` (`created_by`),
  KEY `inhabitants_updated_by_foreign` (`updated_by`),
  KEY `inhabitants_barangay_id_status_index` (`barangay_id`,`status`),
  KEY `inhabitants_last_name_first_name_index` (`last_name`,`first_name`),
  KEY `inhabitants_birth_date_index` (`birth_date`),
  KEY `inhabitants_zone_index` (`zone`),
  KEY `inhabitants_registered_voter_resident_voter_index` (`registered_voter`,`resident_voter`),
  KEY `inhabitants_is_4ps_index` (`is_4ps`),
  KEY `inhabitants_is_senior_index` (`is_senior`),
  KEY `inhabitants_is_pwd_index` (`is_pwd`),
  KEY `inhabitants_created_at_index` (`created_at`),
  CONSTRAINT `inhabitants_barangay_id_foreign` FOREIGN KEY (`barangay_id`) REFERENCES `barangays` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inhabitants_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inhabitants_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `program_beneficiaries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `program_beneficiaries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `program_id` bigint unsigned NOT NULL,
  `inhabitant_id` bigint unsigned NOT NULL,
  `barangay_id` bigint unsigned NOT NULL,
  `status` enum('registered','approved','rejected','suspended','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'registered',
  `registered_date` date NOT NULL,
  `registration_notes` text COLLATE utf8mb4_unicode_ci,
  `eligibility_verified` tinyint(1) NOT NULL DEFAULT '0',
  `eligibility_checklist` json DEFAULT NULL COMMENT 'Checklist of met eligibility criteria',
  `submitted_documents` json DEFAULT NULL COMMENT 'List of submitted documents',
  `eligibility_notes` text COLLATE utf8mb4_unicode_ci,
  `approved_date` date DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approval_notes` text COLLATE utf8mb4_unicode_ci,
  `rejected_date` date DEFAULT NULL,
  `rejected_by` bigint unsigned DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `calculated_benefit_amount` decimal(10,2) DEFAULT NULL COMMENT 'Calculated benefit amount for this beneficiary',
  `benefit_details` json DEFAULT NULL COMMENT 'Details of benefits to be received',
  `priority_score` int DEFAULT NULL COMMENT 'Priority score for benefit distribution',
  `priority_justification` text COLLATE utf8mb4_unicode_ci,
  `registered_by` bigint unsigned NOT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_program_beneficiary` (`program_id`,`inhabitant_id`),
  KEY `program_beneficiaries_approved_by_foreign` (`approved_by`),
  KEY `program_beneficiaries_rejected_by_foreign` (`rejected_by`),
  KEY `program_beneficiaries_registered_by_foreign` (`registered_by`),
  KEY `program_beneficiaries_updated_by_foreign` (`updated_by`),
  KEY `program_beneficiaries_program_id_status_index` (`program_id`,`status`),
  KEY `program_beneficiaries_inhabitant_id_status_index` (`inhabitant_id`,`status`),
  KEY `program_beneficiaries_barangay_id_status_index` (`barangay_id`,`status`),
  KEY `program_beneficiaries_registered_date_index` (`registered_date`),
  KEY `program_beneficiaries_approved_date_index` (`approved_date`),
  KEY `program_beneficiaries_priority_score_index` (`priority_score`),
  KEY `program_beneficiaries_eligibility_verified_index` (`eligibility_verified`),
  CONSTRAINT `program_beneficiaries_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `program_beneficiaries_barangay_id_foreign` FOREIGN KEY (`barangay_id`) REFERENCES `barangays` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `program_beneficiaries_inhabitant_id_foreign` FOREIGN KEY (`inhabitant_id`) REFERENCES `inhabitants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `program_beneficiaries_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `program_beneficiaries_registered_by_foreign` FOREIGN KEY (`registered_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `program_beneficiaries_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `program_beneficiaries_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `programs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('cash_assistance','food_assistance','medical_assistance','educational_assistance','livelihood','infrastructure','disaster_relief','senior_citizen','pwd_assistance','housing','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive','completed','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `scope` enum('national','city','district','barangay') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'barangay',
  `eligibility_criteria` json DEFAULT NULL COMMENT 'JSON object with eligibility requirements',
  `required_documents` json DEFAULT NULL COMMENT 'List of required documents',
  `benefit_type` enum('one_time','recurring','as_needed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `benefit_amount` decimal(10,2) DEFAULT NULL COMMENT 'Amount per beneficiary if cash assistance',
  `benefit_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Description of non-cash benefits',
  `distribution_schedule` json DEFAULT NULL COMMENT 'Schedule for recurring benefits',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `registration_deadline` date DEFAULT NULL,
  `max_beneficiaries` int DEFAULT NULL COMMENT 'Maximum number of beneficiaries',
  `total_budget` decimal(15,2) DEFAULT NULL COMMENT 'Total program budget',
  `allocated_budget` decimal(15,2) DEFAULT NULL COMMENT 'Budget allocated so far',
  `implementing_agency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `funding_source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Official program code/reference',
  `created_by` bigint unsigned NOT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `programs_program_code_unique` (`program_code`),
  KEY `programs_created_by_foreign` (`created_by`),
  KEY `programs_updated_by_foreign` (`updated_by`),
  KEY `programs_status_scope_index` (`status`,`scope`),
  KEY `programs_type_status_index` (`type`,`status`),
  KEY `programs_start_date_end_date_index` (`start_date`,`end_date`),
  KEY `programs_registration_deadline_index` (`registration_deadline`),
  KEY `programs_created_at_index` (`created_at`),
  CONSTRAINT `programs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `programs_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `middle_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `barangay_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT '1',
  `password_changed_at` timestamp NULL DEFAULT NULL,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `preferences` json DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_barangay_code_index` (`barangay_code`),
  KEY `users_approved_by_foreign` (`approved_by`),
  KEY `users_is_active_index` (`is_active`),
  KEY `users_approved_at_index` (`approved_at`),
  KEY `users_barangay_code_is_active_index` (`barangay_code`,`is_active`),
  CONSTRAINT `users_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_barangay_code_foreign` FOREIGN KEY (`barangay_code`) REFERENCES `barangays` (`code`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2025_09_12_141253_create_permission_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2025_09_12_141255_create_activity_log_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2025_09_12_141256_add_event_column_to_activity_log_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2025_09_12_141257_add_batch_uuid_column_to_activity_log_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2025_09_12_141547_create_barangays_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2025_09_12_145618_add_legislative_district_to_barangays_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2025_09_12_151944_add_government_fields_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2025_09_12_153245_create_inhabitants_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2025_09_12_153717_create_households_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2025_09_12_154051_create_household_members_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2025_09_13_000001_create_programs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2025_09_13_000002_create_program_beneficiaries_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2025_09_13_000003_create_benefit_distributions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2025_09_14_183559_add_preferences_to_users_table',2);
