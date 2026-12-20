-- ============================================================
-- Database : db_ci4_ipul
-- Cara pakai: phpMyAdmin > Import  (atau salin-tempel ke tab SQL)
-- File ini otomatis membuat database, tabel, dan data contoh.
-- ============================================================
CREATE DATABASE IF NOT EXISTS `db_ci4_ipul`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_ci4_ipul`;

DROP TABLE IF EXISTS `jadwal`;
DROP TABLE IF EXISTS `mahasiswa`;

CREATE TABLE `mahasiswa` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nim`           VARCHAR(20)  NOT NULL,
  `nama`          VARCHAR(100) NOT NULL,
  `prodi`         VARCHAR(100) NOT NULL,
  `instansi`      VARCHAR(150) NOT NULL,
  `semester`      TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `email`         VARCHAR(100) NOT NULL,
  `kota`          VARCHAR(100) NOT NULL,
  `tugas_selesai` INT NOT NULL DEFAULT 0,
  `ipk`           DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nim` (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `jadwal` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` INT UNSIGNED NOT NULL,
  `mata_kuliah`  VARCHAR(120) NOT NULL,
  `hari`         VARCHAR(10)  NOT NULL,
  `jam_mulai`    TIME NOT NULL,
  `jam_selesai`  TIME NOT NULL,
  `ruang`        VARCHAR(30)  NOT NULL,
  `sks`          TINYINT UNSIGNED NOT NULL DEFAULT 3,
  PRIMARY KEY (`id`),
  KEY `mahasiswa_id` (`mahasiswa_id`),
  CONSTRAINT `fk_jadwal_mhs` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `mahasiswa` (`id`,`nim`,`nama`,`prodi`,`instansi`,`semester`,`email`,`kota`,`tugas_selesai`,`ipk`) VALUES
(1,'25.240.0022','Muhammad Saeful Romadhona','Teknik Informatika','Institut Widya Pratama Pekalongan',3,'saeful@example.ac.id','Pekalongan, Jawa Tengah',14,3.85);

INSERT INTO `jadwal` (`mahasiswa_id`,`mata_kuliah`,`hari`,`jam_mulai`,`jam_selesai`,`ruang`,`sks`) VALUES
(1,'Pemrograman Web Framework','Senin','08:00:00','10:30:00','Lab 2',3),
(1,'Basis Data Lanjut','Selasa','10:30:00','12:10:00','R. 204',3),
(1,'Rekayasa Perangkat Lunak','Rabu','13:00:00','15:30:00','R. 301',3),
(1,'Jaringan Komputer','Kamis','08:00:00','10:30:00','Lab 1',3),
(1,'Kecerdasan Buatan','Jumat','09:00:00','11:30:00','R. 105',3),
(1,'Etika Profesi','Jumat','13:00:00','14:40:00','R. 202',2);
