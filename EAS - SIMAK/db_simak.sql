-- =====================================================
-- SIMAK - Sistem Informasi Manajemen Akademik Universitas
-- File   : db_simak.sql
-- Engine : MySQL / MariaDB (XAMPP) - InnoDB, utf8mb4
-- =====================================================

DROP DATABASE IF EXISTS `db_simak`;
CREATE DATABASE `db_simak` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_simak`;

SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------
-- 1. users
-- -----------------------------------------------------
CREATE TABLE `users` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)  NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `role`       ENUM('admin','dosen','mahasiswa') NOT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 2. dosen
-- -----------------------------------------------------
CREATE TABLE `dosen` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT UNSIGNED NOT NULL,
  `nidn`        VARCHAR(20)  NOT NULL,
  `nama_dosen`  VARCHAR(100) NOT NULL,
  `email`       VARCHAR(100) NOT NULL,
  `no_hp`       VARCHAR(20)  NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dosen_user` (`user_id`),
  UNIQUE KEY `uq_dosen_nidn` (`nidn`),
  CONSTRAINT `fk_dosen_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 3. mahasiswa
-- -----------------------------------------------------
CREATE TABLE `mahasiswa` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`         INT UNSIGNED NOT NULL,
  `nim`             VARCHAR(20)  NOT NULL,
  `nama_mahasiswa`  VARCHAR(100) NOT NULL,
  `jurusan`         VARCHAR(100) NOT NULL,
  `angkatan`        YEAR NOT NULL,
  `dosen_wali_id`   INT UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_mahasiswa_user` (`user_id`),
  UNIQUE KEY `uq_mahasiswa_nim` (`nim`),
  KEY `idx_mahasiswa_wali` (`dosen_wali_id`),
  CONSTRAINT `fk_mahasiswa_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_mahasiswa_wali` FOREIGN KEY (`dosen_wali_id`)
    REFERENCES `dosen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 4. mata_kuliah
-- -----------------------------------------------------
CREATE TABLE `mata_kuliah` (
  `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_mk`   VARCHAR(20)  NOT NULL,
  `nama_mk`   VARCHAR(100) NOT NULL,
  `sks`       TINYINT UNSIGNED NOT NULL,
  `semester`  TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_mk_kode` (`kode_mk`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 5. kelas
-- -----------------------------------------------------
CREATE TABLE `kelas` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_kelas`      VARCHAR(20)  NOT NULL,
  `mata_kuliah_id`  INT UNSIGNED NOT NULL,
  `dosen_id`        INT UNSIGNED NOT NULL,
  `hari`            ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai`       TIME NOT NULL,
  `jam_selesai`     TIME NOT NULL,
  `ruangan`         VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kelas_kode` (`kode_kelas`),
  KEY `idx_kelas_mk` (`mata_kuliah_id`),
  KEY `idx_kelas_dosen` (`dosen_id`),
  CONSTRAINT `fk_kelas_mk` FOREIGN KEY (`mata_kuliah_id`)
    REFERENCES `mata_kuliah` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_kelas_dosen` FOREIGN KEY (`dosen_id`)
    REFERENCES `dosen` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 6. nilai
--    Satu baris nilai = satu mahasiswa mengambil satu kelas
-- -----------------------------------------------------
CREATE TABLE `nilai` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mahasiswa_id`  INT UNSIGNED NOT NULL,
  `kelas_id`      INT UNSIGNED NOT NULL,
  `nilai_angka`   DECIMAL(5,2) NULL DEFAULT NULL,
  `nilai_huruf`   ENUM('A','AB','B','BC','C','D','E') NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nilai_mhs_kelas` (`mahasiswa_id`,`kelas_id`),
  KEY `idx_nilai_kelas` (`kelas_id`),
  CONSTRAINT `fk_nilai_mhs` FOREIGN KEY (`mahasiswa_id`)
    REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_nilai_kelas` FOREIGN KEY (`kelas_id`)
    REFERENCES `kelas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- DATA DUMMY
-- Password (bcrypt / password_hash):
--   admin     -> admin123
--   dosen1/2  -> dosen123
--   mahasiswa -> mhs123
-- =====================================================

-- users: 1 admin, 2 dosen, 3 mahasiswa
INSERT INTO `users` (`id`,`username`,`password`,`role`,`created_at`,`updated_at`) VALUES
(1,'admin',    '$2y$10$p7836gbWj7TNpAheI50bLusGcZNLl9XA4Z.T2K1TDcqOv8VoJXiT2','admin',     NOW(),NOW()),
(2,'dosen1',   '$2y$10$lsZEd655LxANvszdMWN58O01BsPJ0sdJMUON.xJc9WU7kqQnMa2Rm','dosen',     NOW(),NOW()),
(3,'dosen2',   '$2y$10$lsZEd655LxANvszdMWN58O01BsPJ0sdJMUON.xJc9WU7kqQnMa2Rm','dosen',     NOW(),NOW()),
(4,'2201001',  '$2y$10$38VVIu2xvzsZahlBoqtpiuY3gDhpXiJ6mwI8ulAlz3EKeDVFgGbX.','mahasiswa', NOW(),NOW()),
(5,'2201002',  '$2y$10$38VVIu2xvzsZahlBoqtpiuY3gDhpXiJ6mwI8ulAlz3EKeDVFgGbX.','mahasiswa', NOW(),NOW()),
(6,'2301003',  '$2y$10$38VVIu2xvzsZahlBoqtpiuY3gDhpXiJ6mwI8ulAlz3EKeDVFgGbX.','mahasiswa', NOW(),NOW());

-- dosen
INSERT INTO `dosen` (`id`,`user_id`,`nidn`,`nama_dosen`,`email`,`no_hp`) VALUES
(1,2,'0411058801','Dr. Budi Santoso, M.Kom.','budi.santoso@kampus.ac.id','081234567801'),
(2,3,'0422098502','Siti Rahmawati, M.T.',    'siti.rahmawati@kampus.ac.id','081234567802');

-- mahasiswa
INSERT INTO `mahasiswa` (`id`,`user_id`,`nim`,`nama_mahasiswa`,`jurusan`,`angkatan`,`dosen_wali_id`) VALUES
(1,4,'2201001','Andi Pratama',  'Teknik Informatika','2022',1),
(2,5,'2201002','Dewi Lestari',  'Teknik Informatika','2022',1),
(3,6,'2301003','Rizky Maulana', 'Sistem Informasi',  '2023',2);

-- mata_kuliah
INSERT INTO `mata_kuliah` (`id`,`kode_mk`,`nama_mk`,`sks`,`semester`) VALUES
(1,'IF101','Pemrograman Web',  3,3),
(2,'IF102','Basis Data',       3,3),
(3,'IF103','Algoritma dan Struktur Data',4,2);

-- kelas
INSERT INTO `kelas` (`id`,`kode_kelas`,`mata_kuliah_id`,`dosen_id`,`hari`,`jam_mulai`,`jam_selesai`,`ruangan`) VALUES
(1,'IF101-A',1,1,'Senin', '08:00:00','10:30:00','Lab Komputer 1'),
(2,'IF102-A',2,2,'Selasa','10:00:00','12:30:00','Ruang 204'),
(3,'IF103-A',3,1,'Rabu',  '13:00:00','16:00:00','Ruang 301');

-- nilai (nilai_huruf: A>=85, AB>=80, B>=75, BC>=70, C>=60, D>=50, E<50)
INSERT INTO `nilai` (`mahasiswa_id`,`kelas_id`,`nilai_angka`,`nilai_huruf`) VALUES
(1,1,88.00,'A'),
(1,2,78.50,'B'),
(1,3,82.00,'AB'),
(2,1,72.00,'BC'),
(2,2,65.00,'C'),
(3,2,55.00,'D'),
(3,3,NULL,NULL);
