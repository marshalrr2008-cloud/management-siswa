-- ============================================
-- SISTEM MANAGEMENT SISWA - DATABASE SCHEMA
-- ============================================
-- Import file ini ke MySQL/phpMyAdmin
-- Database: management_siswa
-- ============================================

CREATE DATABASE IF NOT EXISTS `management_siswa` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `management_siswa`;

-- ============================================
-- TABEL USERS (Login untuk semua role)
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'guru', 'siswa') NOT NULL DEFAULT 'siswa',
    `avatar` VARCHAR(255) NULL,
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL KELAS
-- ============================================
CREATE TABLE IF NOT EXISTS `kelas` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_kelas` VARCHAR(50) NOT NULL,
    `tingkat` ENUM('10', '11', '12') NOT NULL,
    `jurusan` VARCHAR(100) NULL,
    `tahun_ajaran` VARCHAR(20) NOT NULL,
    `wali_kelas_id` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL GURU
-- ============================================
CREATE TABLE IF NOT EXISTS `guru` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `nip` VARCHAR(30) NOT NULL UNIQUE,
    `nama_lengkap` VARCHAR(255) NOT NULL,
    `jenis_kelamin` ENUM('L', 'P') NOT NULL,
    `tempat_lahir` VARCHAR(100) NULL,
    `tanggal_lahir` DATE NULL,
    `alamat` TEXT NULL,
    `no_telepon` VARCHAR(20) NULL,
    `pendidikan_terakhir` VARCHAR(50) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Foreign key for wali_kelas after guru table exists
ALTER TABLE `kelas` ADD FOREIGN KEY (`wali_kelas_id`) REFERENCES `guru`(`id`) ON DELETE SET NULL;

-- ============================================
-- TABEL SISWA
-- ============================================
CREATE TABLE IF NOT EXISTS `siswa` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `nis` VARCHAR(20) NOT NULL UNIQUE,
    `nisn` VARCHAR(20) NULL UNIQUE,
    `nama_lengkap` VARCHAR(255) NOT NULL,
    `jenis_kelamin` ENUM('L', 'P') NOT NULL,
    `tempat_lahir` VARCHAR(100) NULL,
    `tanggal_lahir` DATE NULL,
    `alamat` TEXT NULL,
    `no_telepon` VARCHAR(20) NULL,
    `nama_wali` VARCHAR(255) NULL,
    `no_telepon_wali` VARCHAR(20) NULL,
    `kelas_id` BIGINT UNSIGNED NULL,
    `status` ENUM('aktif', 'tidak_aktif', 'lulus', 'pindah') NOT NULL DEFAULT 'aktif',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL MATA PELAJARAN
-- ============================================
CREATE TABLE IF NOT EXISTS `mata_pelajaran` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kode` VARCHAR(20) NOT NULL UNIQUE,
    `nama` VARCHAR(255) NOT NULL,
    `guru_id` BIGINT UNSIGNED NULL,
    `kkm` INT NOT NULL DEFAULT 75,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`guru_id`) REFERENCES `guru`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL NILAI
-- ============================================
CREATE TABLE IF NOT EXISTS `nilai` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `siswa_id` BIGINT UNSIGNED NOT NULL,
    `mata_pelajaran_id` BIGINT UNSIGNED NOT NULL,
    `semester` ENUM('1', '2') NOT NULL,
    `tahun_ajaran` VARCHAR(20) NOT NULL,
    `tugas` DECIMAL(5,2) NULL DEFAULT 0,
    `uts` DECIMAL(5,2) NULL DEFAULT 0,
    `uas` DECIMAL(5,2) NULL DEFAULT 0,
    `nilai_akhir` DECIMAL(5,2) NULL DEFAULT 0,
    `predikat` ENUM('A', 'B', 'C', 'D', 'E') NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`mata_pelajaran_id`) REFERENCES `mata_pelajaran`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_nilai` (`siswa_id`, `mata_pelajaran_id`, `semester`, `tahun_ajaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL ABSENSI
-- ============================================
CREATE TABLE IF NOT EXISTS `absensi` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `siswa_id` BIGINT UNSIGNED NOT NULL,
    `tanggal` DATE NOT NULL,
    `status` ENUM('hadir', 'izin', 'sakit', 'alpha') NOT NULL DEFAULT 'hadir',
    `keterangan` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_absensi` (`siswa_id`, `tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL PENGUMUMAN
-- ============================================
CREATE TABLE IF NOT EXISTS `pengumuman` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(255) NOT NULL,
    `konten` TEXT NOT NULL,
    `kategori` ENUM('umum', 'akademik', 'kegiatan', 'penting') NOT NULL DEFAULT 'umum',
    `target` ENUM('semua', 'guru', 'siswa') NOT NULL DEFAULT 'semua',
    `author_id` BIGINT UNSIGNED NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `tanggal_publish` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SEED DATA - Admin Default
-- ============================================
-- Password: admin123 (bcrypt hash)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@sekolah.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Seed Guru
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Budi Santoso', 'budi@sekolah.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru'),
('Siti Rahayu', 'siti@sekolah.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru'),
('Ahmad Wijaya', 'ahmad@sekolah.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru');

INSERT INTO `guru` (`user_id`, `nip`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telepon`, `pendidikan_terakhir`) VALUES
(2, '198501012010011001', 'Budi Santoso, S.Pd', 'L', 'Jakarta', '1985-01-01', 'Jl. Merdeka No. 10, Jakarta', '081234567890', 'S1'),
(3, '198602022011012002', 'Siti Rahayu, M.Pd', 'P', 'Bandung', '1986-02-02', 'Jl. Asia Afrika No. 5, Bandung', '081234567891', 'S2'),
(4, '198703032012011003', 'Ahmad Wijaya, S.Pd', 'L', 'Surabaya', '1987-03-03', 'Jl. Tunjungan No. 15, Surabaya', '081234567892', 'S1');

-- Seed Kelas
INSERT INTO `kelas` (`nama_kelas`, `tingkat`, `jurusan`, `tahun_ajaran`, `wali_kelas_id`) VALUES
('X-A', '10', 'IPA', '2025/2026', 1),
('X-B', '10', 'IPS', '2025/2026', 2),
('XI-A', '11', 'IPA', '2025/2026', 3),
('XI-B', '11', 'IPS', '2025/2026', NULL),
('XII-A', '12', 'IPA', '2025/2026', NULL),
('XII-B', '12', 'IPS', '2025/2026', NULL);

-- Seed Mata Pelajaran
INSERT INTO `mata_pelajaran` (`kode`, `nama`, `guru_id`, `kkm`) VALUES
('MTK', 'Matematika', 1, 75),
('BIN', 'Bahasa Indonesia', 2, 75),
('BIG', 'Bahasa Inggris', 3, 75),
('FIS', 'Fisika', 1, 70),
('KIM', 'Kimia', NULL, 70),
('BIO', 'Biologi', 2, 70);

-- Seed Siswa
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Andi Pratama', 'andi@siswa.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Dewi Lestari', 'dewi@siswa.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Rudi Hermawan', 'rudi@siswa.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Putri Anggraeni', 'putri@siswa.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Fajar Nugroho', 'fajar@siswa.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Maya Sari', 'maya@siswa.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Rizki Ramadhan', 'rizki@siswa.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Nur Hidayah', 'nur@siswa.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa');

INSERT INTO `siswa` (`user_id`, `nis`, `nisn`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telepon`, `nama_wali`, `no_telepon_wali`, `kelas_id`, `status`) VALUES
(5, '2025001', '0012345001', 'Andi Pratama', 'L', 'Jakarta', '2008-05-15', 'Jl. Kenari No. 1', '082111111001', 'Hadi Pratama', '081000000001', 1, 'aktif'),
(6, '2025002', '0012345002', 'Dewi Lestari', 'P', 'Bogor', '2008-03-20', 'Jl. Melati No. 2', '082111111002', 'Slamet Lestari', '081000000002', 1, 'aktif'),
(7, '2025003', '0012345003', 'Rudi Hermawan', 'L', 'Depok', '2008-07-10', 'Jl. Anggrek No. 3', '082111111003', 'Joko Hermawan', '081000000003', 2, 'aktif'),
(8, '2025004', '0012345004', 'Putri Anggraeni', 'P', 'Tangerang', '2007-11-25', 'Jl. Mawar No. 4', '082111111004', 'Dedi Anggraeni', '081000000004', 3, 'aktif'),
(9, '2025005', '0012345005', 'Fajar Nugroho', 'L', 'Bekasi', '2007-01-30', 'Jl. Dahlia No. 5', '082111111005', 'Sugeng Nugroho', '081000000005', 3, 'aktif'),
(10, '2025006', '0012345006', 'Maya Sari', 'P', 'Bandung', '2008-09-12', 'Jl. Tulip No. 6', '082111111006', 'Bambang Sari', '081000000006', 4, 'aktif'),
(11, '2025007', '0012345007', 'Rizki Ramadhan', 'L', 'Semarang', '2006-12-05', 'Jl. Flamboyan No. 7', '082111111007', 'Eko Ramadhan', '081000000007', 5, 'aktif'),
(12, '2025008', '0012345008', 'Nur Hidayah', 'P', 'Yogyakarta', '2006-08-18', 'Jl. Sakura No. 8', '082111111008', 'Agus Hidayah', '081000000008', 6, 'aktif');

-- Seed Nilai
INSERT INTO `nilai` (`siswa_id`, `mata_pelajaran_id`, `semester`, `tahun_ajaran`, `tugas`, `uts`, `uas`, `nilai_akhir`, `predikat`) VALUES
(1, 1, '1', '2025/2026', 85, 80, 90, 85, 'A'),
(1, 2, '1', '2025/2026', 78, 82, 85, 82, 'B'),
(1, 3, '1', '2025/2026', 90, 88, 92, 90, 'A'),
(2, 1, '1', '2025/2026', 70, 75, 72, 72, 'C'),
(2, 2, '1', '2025/2026', 88, 90, 85, 88, 'A'),
(3, 1, '1', '2025/2026', 65, 70, 68, 68, 'C'),
(3, 3, '1', '2025/2026', 75, 78, 80, 78, 'B'),
(4, 1, '1', '2025/2026', 92, 95, 90, 92, 'A'),
(4, 2, '1', '2025/2026', 85, 88, 82, 85, 'A'),
(5, 1, '1', '2025/2026', 78, 72, 80, 77, 'B'),
(5, 4, '1', '2025/2026', 82, 85, 88, 85, 'A');

-- Seed Absensi
INSERT INTO `absensi` (`siswa_id`, `tanggal`, `status`, `keterangan`) VALUES
(1, '2026-04-28', 'hadir', NULL),
(2, '2026-04-28', 'hadir', NULL),
(3, '2026-04-28', 'sakit', 'Demam'),
(4, '2026-04-28', 'hadir', NULL),
(5, '2026-04-28', 'izin', 'Acara keluarga'),
(6, '2026-04-28', 'hadir', NULL),
(7, '2026-04-28', 'hadir', NULL),
(8, '2026-04-28', 'alpha', NULL),
(1, '2026-04-29', 'hadir', NULL),
(2, '2026-04-29', 'hadir', NULL),
(3, '2026-04-29', 'hadir', NULL),
(4, '2026-04-29', 'sakit', 'Flu'),
(5, '2026-04-29', 'hadir', NULL),
(6, '2026-04-29', 'izin', 'Keperluan keluarga'),
(7, '2026-04-29', 'hadir', NULL),
(8, '2026-04-29', 'hadir', NULL);

-- Seed Pengumuman
INSERT INTO `pengumuman` (`judul`, `konten`, `kategori`, `target`, `author_id`, `is_active`, `tanggal_publish`) VALUES
('Ujian Tengah Semester', 'Ujian Tengah Semester akan dilaksanakan pada tanggal 10-15 Mei 2026. Siswa diharapkan mempersiapkan diri dengan baik.', 'akademik', 'semua', 1, 1, '2026-04-28'),
('Libur Hari Raya', 'Sekolah akan libur pada tanggal 1-5 Mei 2026 dalam rangka Hari Raya. Selamat merayakan bagi yang merayakan.', 'umum', 'semua', 1, 1, '2026-04-25'),
('Rapat Guru Bulanan', 'Rapat guru bulanan akan diadakan pada hari Jumat, 2 Mei 2026 pukul 14:00 di ruang guru.', 'penting', 'guru', 1, 1, '2026-04-27'),
('Pengumpulan Tugas Akhir', 'Batas akhir pengumpulan tugas semester genap adalah tanggal 20 Mei 2026. Pastikan semua tugas dikumpulkan tepat waktu.', 'akademik', 'siswa', 1, 1, '2026-04-29');
