-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: meal_prep
-- ------------------------------------------------------
-- Server version	8.4.3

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
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_pesanan`
--

DROP TABLE IF EXISTS `detail_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_pesanan` (
  `id_detail` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` int unsigned NOT NULL,
  `id_paket` int unsigned NOT NULL,
  `jumlah_porsi` int NOT NULL DEFAULT '1',
  `subtotal` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `detail_pesanan_id_pesanan_foreign` (`id_pesanan`),
  KEY `detail_pesanan_id_paket_foreign` (`id_paket`),
  CONSTRAINT `detail_pesanan_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_menu` (`id_paket`) ON DELETE RESTRICT,
  CONSTRAINT `detail_pesanan_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_pesanan`
--

LOCK TABLES `detail_pesanan` WRITE;
/*!40000 ALTER TABLE `detail_pesanan` DISABLE KEYS */;
INSERT INTO `detail_pesanan` VALUES (1,1,1,10,380000,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(2,1,2,4,220000,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(3,2,3,14,728000,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(4,3,5,5,340000,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(5,3,6,5,300000,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(6,4,4,7,315000,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(7,4,7,7,210000,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(8,5,8,6,192000,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(9,6,7,3,90000,'2026-11-22 23:49:25','2026-11-22 23:49:25');
/*!40000 ALTER TABLE `detail_pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000001_create_paket_menu_table',1),(5,'2024_01_01_000002_create_resep_table',1),(6,'2024_01_01_000003_create_pesanan_table',1),(7,'2024_01_01_000004_create_pembayaran_table',1),(8,'2024_01_01_000005_create_detail_pesanan_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paket_menu`
--

DROP TABLE IF EXISTS `paket_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paket_menu` (
  `id_paket` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_paket` varchar(255) NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `deskripsi_isi` text NOT NULL,
  `harga_per_porsi` int NOT NULL,
  `stok_porsi` int NOT NULL DEFAULT '0',
  `foto_menu` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_paket`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paket_menu`
--

LOCK TABLES `paket_menu` WRITE;
/*!40000 ALTER TABLE `paket_menu` DISABLE KEYS */;
INSERT INTO `paket_menu` VALUES (1,'Clean Chicken Bowl','Diet','Dada ayam panggang bumbu lemon, brokoli kukus, wortel, dan quinoa. Sekitar 420 kkal dengan 38 g protein.',38000,50,NULL,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(2,'Salmon Teriyaki Light','Diet','Salmon panggang saus teriyaki rendah gula, nasi merah 100 g, edamame, dan salad timun. Sekitar 480 kkal.',55000,30,NULL,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(3,'Beef Power Rice','Bulking','Daging sapi lada hitam, nasi putih 250 g, telur dadar, dan tumis buncis. Sekitar 850 kkal dengan 55 g protein.',52000,40,NULL,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(4,'Chicken Mass Gainer','Bulking','Paha ayam panggang madu, kentang manis, nasi 200 g, dan tumis kangkung. Sekitar 800 kkal.',45000,45,NULL,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(5,'Salmon Avocado Plate','Keto','Salmon panggang mentega, alpukat, telur rebus, dan bayam tumis. Di bawah 8 g karbohidrat per porsi.',68000,25,NULL,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(6,'Beef Cauliflower Rice','Keto','Daging sapi cincang saus krim, nasi kembang kol, dan zucchini panggang. Rendah karbohidrat, tinggi lemak sehat.',60000,25,NULL,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(7,'Nasi Ayam Bakar Sambal Matah','Harian','Ayam bakar bumbu kuning, nasi putih, lalapan, dan sambal matah segar. Menu favorit harian.',30000,80,NULL,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(8,'Pepes Ikan Nasi Merah','Harian','Pepes ikan kembung bumbu kemangi, nasi merah, tumis labu siam, dan tempe goreng.',32000,60,NULL,'2026-11-22 23:49:25','2026-11-22 23:49:25');
/*!40000 ALTER TABLE `paket_menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id_pembayaran` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` int unsigned NOT NULL,
  `metode_bayar` varchar(255) NOT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status_bayar` varchar(255) NOT NULL DEFAULT 'Menunggu Verifikasi',
  `waktu_bayar` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `pembayaran_id_pesanan_unique` (`id_pesanan`),
  CONSTRAINT `pembayaran_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,'Transfer BCA',NULL,'Terverifikasi','2026-11-11 14:30:00','2026-11-22 23:49:25','2026-11-22 23:49:25'),(2,2,'Transfer Mandiri',NULL,'Terverifikasi','2026-11-15 14:30:00','2026-11-22 23:49:25','2026-11-22 23:49:25'),(3,3,'QRIS',NULL,'Terverifikasi','2026-11-19 14:30:00','2026-11-22 23:49:25','2026-11-22 23:49:25'),(4,4,'Transfer BRI',NULL,'Menunggu Verifikasi','2026-11-21 14:30:00','2026-11-22 23:49:25','2026-11-22 23:49:25'),(5,6,'Transfer BCA',NULL,'Ditolak','2026-11-08 14:30:00','2026-11-22 23:49:25','2026-11-22 23:49:25');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan` (
  `id_pesanan` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `tanggal_pesan` date NOT NULL,
  `alamat_kirim` varchar(255) NOT NULL,
  `total_harga` int NOT NULL DEFAULT '0',
  `status_pesanan` varchar(255) NOT NULL DEFAULT 'Menunggu Pembayaran',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pesanan`),
  KEY `pesanan_id_user_foreign` (`id_user`),
  CONSTRAINT `pesanan_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan`
--

LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES (1,2,'2026-11-11','Jl. Gatot Subroto No. 21, Purwokerto Timur',600000,'Selesai','2026-11-22 23:49:25','2026-11-22 23:49:25'),(2,3,'2026-11-15','Perum Griya Satria Blok C5, Purwokerto Utara',728000,'Dikirim','2026-11-22 23:49:25','2026-11-22 23:49:25'),(3,4,'2026-11-19','Jl. Karangkobar No. 7, Purwokerto Selatan',640000,'Diproses','2026-11-22 23:49:25','2026-11-22 23:49:25'),(4,5,'2026-11-21','Jl. Dr. Soeparno No. 45, Purwokerto Barat',525000,'Menunggu Verifikasi','2026-11-22 23:49:25','2026-11-22 23:49:25'),(5,2,'2026-11-22','Jl. Gatot Subroto No. 21, Purwokerto Timur',192000,'Menunggu Pembayaran','2026-11-22 23:49:25','2026-11-22 23:49:25'),(6,3,'2026-11-08','Perum Griya Satria Blok C5, Purwokerto Utara',90000,'Dibatalkan','2026-11-22 23:49:25','2026-11-22 23:49:25');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resep`
--

DROP TABLE IF EXISTS `resep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resep` (
  `id_resep` int unsigned NOT NULL AUTO_INCREMENT,
  `id_paket` int unsigned NOT NULL,
  `judul_resep` varchar(255) NOT NULL,
  `estimasi_waktu` varchar(255) NOT NULL,
  `langkah_masak` text NOT NULL,
  `durasi_timer_detik` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_resep`),
  UNIQUE KEY `resep_id_paket_unique` (`id_paket`),
  CONSTRAINT `resep_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_menu` (`id_paket`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resep`
--

LOCK TABLES `resep` WRITE;
/*!40000 ALTER TABLE `resep` DISABLE KEYS */;
INSERT INTO `resep` VALUES (1,1,'Dada Ayam Panggang Lemon & Quinoa','35 menit','1. Marinasi dada ayam dengan perasan lemon, bawang putih, garam, dan lada selama 15 menit.\n2. Panggang ayam di teflon antilengket 6 menit tiap sisi hingga matang.\n3. Rebus quinoa 15 menit hingga mekar, tiriskan.\n4. Kukus brokoli dan wortel 5 menit.\n5. Susun dalam wadah: quinoa, ayam iris, sayur kukus.',2100,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(2,2,'Salmon Teriyaki Rendah Gula','30 menit','1. Campur kecap asin, madu sedikit, jahe parut, dan bawang putih untuk saus teriyaki.\n2. Lumuri fillet salmon dengan saus, diamkan 10 menit.\n3. Panggang salmon di oven 200°C selama 12 menit.\n4. Rebus edamame 5 menit.\n5. Sajikan dengan nasi merah dan salad timun.',720,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(3,3,'Sapi Lada Hitam Porsi Besar','40 menit','1. Iris tipis daging sapi, marinasi dengan kecap, lada hitam, dan bawang bombay.\n2. Tumis bawang putih hingga harum, masukkan daging, masak 8 menit api besar.\n3. Masak nasi 250 g per porsi.\n4. Buat telur dadar tebal 2 butir.\n5. Tumis buncis dengan sedikit minyak zaitun, lalu susun semua dalam wadah.',1500,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(4,4,'Paha Ayam Madu & Ubi','50 menit','1. Lumuri paha ayam dengan madu, bawang putih, kecap, dan paprika bubuk.\n2. Panggang di oven 190°C selama 35 menit, balik di tengah waktu.\n3. Kukus ubi 20 menit.\n4. Tumis kangkung dengan bawang putih.\n5. Sajikan bersama nasi 200 g.',2100,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(5,5,'Salmon Mentega dengan Alpukat','25 menit','1. Bumbui salmon dengan garam dan lada.\n2. Panggang salmon di wajan dengan mentega 4 menit tiap sisi.\n3. Rebus telur 8 menit, kupas dan belah.\n4. Tumis bayam dengan bawang putih.\n5. Susun dengan alpukat iris.',480,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(6,6,'Sapi Saus Krim & Nasi Kembang Kol','35 menit','1. Cincang kembang kol hingga seukuran butir nasi.\n2. Tumis kembang kol 5 menit dengan mentega, sisihkan.\n3. Tumis daging cincang dengan bawang bombay hingga berubah warna.\n4. Tuang heavy cream, masak 8 menit sampai mengental.\n5. Panggang irisan zucchini 10 menit lalu sajikan bersama.',1200,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(7,7,'Ayam Bakar Bumbu Kuning','60 menit','1. Haluskan kunyit, bawang putih, bawang merah, ketumbar, dan jahe.\n2. Ungkep ayam dengan bumbu halus dan air 30 menit.\n3. Bakar ayam sambil dioles sisa bumbu hingga kecokelatan.\n4. Iris serai, bawang merah, cabai, lalu siram minyak panas untuk sambal matah.\n5. Sajikan dengan nasi dan lalapan.',3600,'2026-11-22 23:49:25','2026-11-22 23:49:25'),(8,8,'Pepes Ikan Kembung Kemangi','55 menit','1. Haluskan bawang merah, bawang putih, kemiri, kunyit, dan cabai.\n2. Campur bumbu dengan ikan, kemangi, tomat, dan daun jeruk.\n3. Bungkus dengan daun pisang, semat dengan lidi.\n4. Kukus 30 menit, lalu bakar sebentar di teflon.\n5. Sajikan dengan nasi merah, tumis labu siam, dan tempe goreng.',1800,'2026-11-22 23:49:25','2026-11-22 23:49:25');
/*!40000 ALTER TABLE `resep` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('8IvDxEnzyb7Ej2CIYoowU6h5GghxQZPKxowv9gUN',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXJSMzRCZXNhZ3hzdUZnZ01lS2Rla1EzMjNuaUVySTRiWkxRUnFTNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjEvbWVhbC1wcmVwLWthdGVyaW5nL3B1YmxpYyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1795416773),('C6X8SuMeQyFu30Mr9W7Ei4D3JBdrfF02eRGs1h2W',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.33.0','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiUkxWZ3RDTkVGT1RmbFN5dnBsV0lROE85V2R4T040NnZCcE80Q0hUUCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi91c2VycyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjA6e31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjYwOiIkMnkkMTIkSDBPVTRQNlhEakNVNU8xMDU2cnZtT3FKY2RCTlAvRkJZYkFSUUN1UFl5SXBja3RFWGpQbGkiO30=',1795419312),('CmNZE7HI3sO9jVIscDy5vz2MBYSZTOOzz8wT6pwD',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOEY3WDF5QUVCcnVYU0g3WWtybGxuZERyc1lNbFFFWmlqUnhTcVBlZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1795417400),('ctgspe2c7kjo3l6BjVugpRh6Pg53DsY6DGupA3l3',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','YTozOntzOjY6Il90b2tlbiI7czo0MDoicHYzMXpRRWZwTHpvREFEdndlVlRZbzlOWUhZOUZrNTU1a0VpZEthbiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1795417414),('CxlXrgMp5zkD0GzzB6g5Iwt5wlDU3ETeJnNhf3B4',1,'127.0.0.1','Symfony','YTo1OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiI0OTJWN3d0YlkydlVPUW15cmxROUs2bzFqSm40Q2lWeFdwa1hIZWZqIjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2MDoiJDJ5JDEyJEgwT1U0UDZYRGpDVTVPMTA1NnJ2bU9xSmNkQk5QL0ZCWWJBUlFDdVBZeUlwY2t0RVhqUGxpIjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyMjoiaHR0cDovL2xvY2FsaG9zdC9hZG1pbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1795418762),('E5BJp0KpjZFbP8cTiqv72wD7YbjSUitBdnD5XG8v',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiWXhXWVhROWtlZjR2bTM0SG5SYUpLQzR1UkhYT0F6UWdtTG1rV2NlbCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM5OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vcGVtYmF5YXJhbnMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjYwOiIkMnkkMTIkSDBPVTRQNlhEakNVNU8xMDU2cnZtT3FKY2RCTlAvRkJZYkFSUUN1UFl5SXBja3RFWGpQbGkiO30=',1795418537),('jSLq8s56VDTYN26rD3Dl2PQFFnhCWpYrAqRqW2Yu',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.33.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNzFDN0hIWG1lYVpCMWJwMDZ3UXJSZGdGcU91cm5ZcXY2ZVg2MFI4MyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTQ6Imh0dHA6Ly9sb2NhbGhvc3QvbWVhbC1wcmVwLWthdGVyaW5nL3B1YmxpYy9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6NDg6Imh0dHA6Ly9sb2NhbGhvc3QvbWVhbC1wcmVwLWthdGVyaW5nL3B1YmxpYy9hZG1pbiI7fX0=',1795417195),('kmvOU8SlTdGMFiJxzEWIgEasmCiO9LIwXCToOkp9',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWDBEM0RyTGN2bFhKTWk3RnNwM1FjVDhZYlU5MXBydVl3U1E2cHJWZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1795417097),('rM6C1dOdDpbQPCx8eePDsZgvqACDT0AapfBQAKZP',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVXg1a01BZlZjdHlOTHREY3ZJYzBkMUxGSHBMT1daMVJqdU1PeGtHNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTQ6Imh0dHA6Ly8xMjcuMC4wLjEvbWVhbC1wcmVwLWthdGVyaW5nL3B1YmxpYy9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1795416785),('snyptvxXZV8KPy99CHAfXd96PlT16LZ4FQb29NjP',NULL,'127.0.0.1','Symfony','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjVmV0hGNlZVRDI2bnJSbnFmWDlIRWtmek5uczNINmNDMzdUSmRkcCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1795416723),('zkGDrNXvlgB7dc8nmzoM7mdQvoxtHUA6ekZlc2eM',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','YTozOntzOjY6Il90b2tlbiI7czo0MDoiV2lZSW1mTXpkR0tlNU5Ja3lIekNPUUdlbDFmQXBibEp6SWVMY1g4MSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1795417096);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `alamat` text,
  `role` varchar(255) NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@mealprep.test','$2y$12$H0OU4P6XDjCU5O1056rvmOqJcdBNP/FBYbARQCuPYyIpcktEXjPli','081200000001','Jl. Jenderal Sudirman No. 10, Purwokerto','admin','jvlmDq141LlF8lZWVgQMLwH44R2FpGgFzybi6fV0fhTnPbQGz3cQ1raFtnjQ','2026-11-22 23:49:23','2026-11-22 23:49:23'),(2,'Dewi Lestari','dewi@example.com','$2y$12$TZ8s6uNmgqnNXQvRvLusOeJS2vgWFmHEG9qE7gRA/m/kxypw3RfMK','081234567801','Jl. Gatot Subroto No. 21, Purwokerto Timur','customer',NULL,'2026-11-22 23:49:23','2026-11-22 23:49:23'),(3,'Rizky Pratama','rizky@example.com','$2y$12$GKmzeZ12co3oRTuzq7P4V.FMzUmSAmDm7bUwki.lniF2/LmRspyQ2','081234567802','Perum Griya Satria Blok C5, Purwokerto Utara','customer',NULL,'2026-11-22 23:49:24','2026-11-22 23:49:24'),(4,'Anisa Putri','anisa@example.com','$2y$12$SjpL2bqgk.NY8Y.RrAIjk.u.XcI.xsaDMGvm27WRkRGJYw5eXJf8y','081234567803','Jl. Karangkobar No. 7, Purwokerto Selatan','customer',NULL,'2026-11-22 23:49:24','2026-11-22 23:49:24'),(5,'Bagas Setiawan','bagas@example.com','$2y$12$vwfFaxEPqw1m6bebV0zCIeg9MCNvuvQ5vK/jpGeJ6Wsew7XMLy6Ly','081234567804','Jl. Dr. Soeparno No. 45, Purwokerto Barat','customer',NULL,'2026-11-22 23:49:24','2026-11-22 23:49:24'),(6,'Chef Arief Wibowo','chef@mealprep.test','$2y$12$0Yqv37E0ArY.a1RfZDQSOeXkzZl2Y1jlankUj.n4.FGZMhZxHxw9a','081200000002','Dapur Pusat MealPrep, Purwokerto','chef',NULL,'2026-11-22 23:49:24','2026-11-22 23:49:24'),(7,'Joko Kurniawan','kurir@mealprep.test','$2y$12$c1OqEoeQGjWzhNzI.GMUQO4xeKRqM4cPw6wbGo7KZ7TK8mKNQEpHK','081200000003','Jl. Overste Isdiman No. 3, Purwokerto','kurir',NULL,'2026-11-22 23:49:25','2026-11-22 23:49:25');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'meal_prep'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-01 10:07:32
