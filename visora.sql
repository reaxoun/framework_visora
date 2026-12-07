-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.40 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for visora
CREATE DATABASE IF NOT EXISTS `visora` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `visora`;

-- Dumping structure for table visora.addon_layanan
CREATE TABLE IF NOT EXISTS `addon_layanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_addon` varchar(150) NOT NULL,
  `deskripsi` text,
  `harga` decimal(12,2) NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.hasil_pekerjaan
CREATE TABLE IF NOT EXISTS `hasil_pekerjaan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pengerjaan_id` int NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `path_file` varchar(500) NOT NULL,
  `tipe_file` varchar(100) DEFAULT NULL,
  `ukuran_file` bigint DEFAULT NULL,
  `versi` int NOT NULL DEFAULT '1',
  `status_hasil` enum('draft','final','revisi') NOT NULL DEFAULT 'draft',
  `keterangan` text,
  `tanggal_upload` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_hasil_versi` (`pengerjaan_id`,`versi`),
  CONSTRAINT `fk_hasil_pengerjaan` FOREIGN KEY (`pengerjaan_id`) REFERENCES `pengerjaan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.kategori_layanan
CREATE TABLE IF NOT EXISTS `kategori_layanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nama_kategori` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.paket_layanan
CREATE TABLE IF NOT EXISTS `paket_layanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kategori_layanan_id` int NOT NULL,
  `nama_paket` varchar(150) NOT NULL,
  `deskripsi` text,
  `harga` decimal(12,2) NOT NULL,
  `estimasi_hari` int NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_paket_kategori` (`kategori_layanan_id`),
  CONSTRAINT `fk_paket_kategori` FOREIGN KEY (`kategori_layanan_id`) REFERENCES `kategori_layanan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.pemesanan
CREATE TABLE IF NOT EXISTS `pemesanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `paket_layanan_id` int NOT NULL,
  `brief` text NOT NULL,
  `deadline` date NOT NULL,
  `harga_paket` decimal(12,2) NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `status` enum('menunggu_penugasan','dalam_penugasan','dikerjakan','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_penugasan',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_pemesanan_user` (`user_id`),
  KEY `fk_pemesanan_paket` (`paket_layanan_id`),
  CONSTRAINT `fk_pemesanan_paket` FOREIGN KEY (`paket_layanan_id`) REFERENCES `paket_layanan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_pemesanan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.pemesanan_addon
CREATE TABLE IF NOT EXISTS `pemesanan_addon` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pemesanan_id` int NOT NULL,
  `addon_layanan_id` int NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pemesanan_addon` (`pemesanan_id`,`addon_layanan_id`),
  KEY `fk_pemaddon_addon` (`addon_layanan_id`),
  CONSTRAINT `fk_pemaddon_addon` FOREIGN KEY (`addon_layanan_id`) REFERENCES `addon_layanan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_pemaddon_pemesanan` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.penerimaan_pesanan
CREATE TABLE IF NOT EXISTS `penerimaan_pesanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `penugasan_id` int NOT NULL,
  `status_penerimaan` enum('diterima','ditolak') NOT NULL,
  `alasan` text,
  `tanggal_respon` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_penerimaan_penugasan` (`penugasan_id`),
  CONSTRAINT `fk_penerimaan_penugasan` FOREIGN KEY (`penugasan_id`) REFERENCES `penugasan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.pengerjaan
CREATE TABLE IF NOT EXISTS `pengerjaan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `penugasan_id` int NOT NULL,
  `tanggal_mulai` datetime DEFAULT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `status_pengerjaan` enum('belum_dimulai','dikerjakan','menunggu_revisi','selesai') NOT NULL DEFAULT 'belum_dimulai',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pengerjaan_penugasan` (`penugasan_id`),
  CONSTRAINT `fk_pengerjaan_penugasan` FOREIGN KEY (`penugasan_id`) REFERENCES `penugasan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.penugasan
CREATE TABLE IF NOT EXISTS `penugasan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pemesanan_id` int NOT NULL,
  `admin_id` int NOT NULL,
  `eksekutor_id` int NOT NULL,
  `tanggal_penugasan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_penugasan` enum('menunggu_respon','diterima','ditolak','aktif','selesai') NOT NULL DEFAULT 'menunggu_respon',
  `catatan_admin` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_penugasan_pemesanan` (`pemesanan_id`),
  KEY `fk_penugasan_admin` (`admin_id`),
  KEY `fk_penugasan_eksekutor` (`eksekutor_id`),
  CONSTRAINT `fk_penugasan_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_penugasan_eksekutor` FOREIGN KEY (`eksekutor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_penugasan_pemesanan` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.progres_pengerjaan
CREATE TABLE IF NOT EXISTS `progres_pengerjaan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pengerjaan_id` int NOT NULL,
  `persentase` tinyint NOT NULL,
  `keterangan` text,
  `tanggal_progres` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_progres_pengerjaan` (`pengerjaan_id`),
  CONSTRAINT `fk_progres_pengerjaan` FOREIGN KEY (`pengerjaan_id`) REFERENCES `pengerjaan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_persentase` CHECK ((`persentase` between 0 and 100))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table visora.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user','eksekutor') NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
