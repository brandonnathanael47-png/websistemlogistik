-- ============================================================
-- SPK AHP-TOPSIS - BPBD Kabupaten Minahasa
-- Database Schema (Multi-User + 5 Kriteria Penelitian)
-- ============================================================

DROP DATABASE IF EXISTS spk_ahp_topsis;
CREATE DATABASE spk_ahp_topsis;
USE spk_ahp_topsis;

-- ------------------------------------------------------------
-- 1. Users
-- ------------------------------------------------------------
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. Kriteria (5 kriteria penelitian)
-- ------------------------------------------------------------
CREATE TABLE kriteria (
    id_kriteria INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    kode_kriteria VARCHAR(10) NOT NULL,
    nama_kriteria VARCHAR(100) NOT NULL,
    jenis ENUM('benefit', 'cost') NOT NULL,
    satuan VARCHAR(50) NOT NULL DEFAULT '-',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_kode_user (kode_kriteria, user_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. Alternatif / Lokasi
-- ------------------------------------------------------------
CREATE TABLE alternatif (
    id_alternatif INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    nama_alternatif VARCHAR(100) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. Nilai Alternatif (Penilaian)
-- ------------------------------------------------------------
CREATE TABLE nilai_alternatif (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    id_alternatif INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai DECIMAL(10,4) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_alternatif) REFERENCES alternatif(id_alternatif) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria) REFERENCES kriteria(id_kriteria) ON DELETE CASCADE,
    UNIQUE KEY unique_nilai_user (user_id, id_alternatif, id_kriteria)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. AHP Kriteria (Matriks Perbandingan Berpasangan)
-- ------------------------------------------------------------
CREATE TABLE ahp_kriteria (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    id_kriteria_1 INT NOT NULL,
    id_kriteria_2 INT NOT NULL,
    nilai_perbandingan DECIMAL(10,4) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria_1) REFERENCES kriteria(id_kriteria) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria_2) REFERENCES kriteria(id_kriteria) ON DELETE CASCADE,
    UNIQUE KEY unique_pair_user (user_id, id_kriteria_1, id_kriteria_2)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6. Bobot Kriteria (Hasil AHP)
-- ------------------------------------------------------------
CREATE TABLE bobot_kriteria (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai_bobot DECIMAL(10,6) NOT NULL,
    consistency_ratio DECIMAL(10,6) DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria) REFERENCES kriteria(id_kriteria) ON DELETE CASCADE,
    UNIQUE KEY unique_kriteria_user (user_id, id_kriteria)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7. Hasil Ranking (TOPSIS)
-- ------------------------------------------------------------
CREATE TABLE hasil_ranking (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    id_alternatif INT NOT NULL,
    nilai_preferensi DECIMAL(10,6) NOT NULL,
    ranking INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_alternatif) REFERENCES alternatif(id_alternatif) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 8. Logistik (Katalog Bantuan - tanpa perhitungan SPK)
-- ------------------------------------------------------------
CREATE TABLE logistik (
    id_logistik INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    nama_logistik VARCHAR(100) NOT NULL,
    satuan VARCHAR(50) NOT NULL,
    stok INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 9. RI Values untuk AHP
-- ------------------------------------------------------------
CREATE TABLE ri_values (
    n INT PRIMARY KEY,
    ri DECIMAL(10,6) NOT NULL
);

INSERT INTO ri_values (n, ri) VALUES
(1, 0.00), (2, 0.00), (3, 0.58), (4, 0.90), (5, 1.12),
(6, 1.24), (7, 1.32), (8, 1.41), (9, 1.45), (10, 1.49),
(11, 1.51), (12, 1.48), (13, 1.56), (14, 1.57), (15, 1.59);

-- ------------------------------------------------------------
-- Seed: Admin default (password: admin123)
-- ------------------------------------------------------------
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ------------------------------------------------------------
-- Catatan Import:
-- 1. Jalankan via phpMyAdmin atau MySQL CLI:
--    mysql -u root spk_ahp_topsis < database.sql
-- 2. Akses aplikasi lewat Apache:
--    http://localhost/Web_Sistem/
-- 3. Login default: admin / admin123
-- 4. Setelah login, buka "Setup Kriteria" untuk generate 5 kriteria penelitian.
-- ------------------------------------------------------------
