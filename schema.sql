-- ==============================================
--  Internal Request & Mini CRM System
--  Database Schema + Dummy Data
-- ==============================================

CREATE DATABASE IF NOT EXISTS crm_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crm_system;

-- -----------------------------------------------
-- Table: users
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)        NOT NULL,
    email       VARCHAR(150)        NOT NULL UNIQUE,
    password    VARCHAR(255)        NOT NULL,
    role        ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------
-- Table: requests
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS requests (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(200)                        NOT NULL,
    description TEXT                                NOT NULL,
    priority    ENUM('low','medium','high')          NOT NULL DEFAULT 'medium',
    status      ENUM('pending','urgent','approved')  NOT NULL DEFAULT 'pending',
    created_by  INT UNSIGNED                        NOT NULL,
    created_at  DATETIME                            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME                            NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_requests_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------
-- Dummy Users  (passwords are bcrypt of "password123")
-- -----------------------------------------------
INSERT INTO users (name, email, password, role) VALUES
('Admin Utama',  'admin@crm.dev',  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Budi Santoso', 'budi@crm.dev',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff'),
('Siti Rahayu',  'siti@crm.dev',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff'),
('Dani Wijaya',  'dani@crm.dev',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff');

-- -----------------------------------------------
-- Dummy Requests
-- -----------------------------------------------
INSERT INTO requests (title, description, priority, status, created_by, created_at) VALUES
('Pengadaan Laptop Baru',
 'Permintaan pengadaan 5 unit laptop untuk tim engineering dengan spesifikasi minimal i5 Gen 12, RAM 16GB, SSD 512GB.',
 'high', 'urgent', 2, NOW() - INTERVAL 2 HOUR),

('Perbaikan AC Ruangan Server',
 'AC ruangan server mengalami kerusakan sehingga suhu ruangan melebihi batas normal. Perlu perbaikan segera.',
 'high', 'urgent', 3, NOW() - INTERVAL 5 HOUR),

('Permohonan Akses VPN',
 'Mohon diberikan akses VPN untuk keperluan WFH.',
 'medium', 'pending', 2, NOW() - INTERVAL 1 DAY),

('Renovasi Meeting Room',
 'Perlu penambahan layar proyektor dan whiteboard di ruang meeting lantai 2.',
 'low', 'approved', 4, NOW() - INTERVAL 2 DAY),

('Update Software Antivirus',
 'Lisensi antivirus seluruh komputer akan expired bulan depan. Mohon segera diperpanjang untuk 50 unit komputer di seluruh kantor.',
 'medium', 'approved', 3, NOW() - INTERVAL 3 DAY),

('Permintaan ATK Bulanan',
 'Stok ATK (pulpen, kertas A4, toner printer) sudah hampir habis.',
 'low', 'pending', 4, NOW() - INTERVAL 4 DAY),

('Penggantian Keyboard & Mouse',
 'Beberapa perangkat input sudah rusak dan perlu diganti segera untuk menunjang produktivitas tim. Total ada 8 unit keyboard dan 8 unit mouse yang perlu diganti karena sudah tidak berfungsi dengan baik dan mengganggu pekerjaan sehari-hari.',
 'medium', 'urgent', 2, NOW() - INTERVAL 6 HOUR),

('Setup Workstation Developer Baru',
 'Onboarding 2 developer baru minggu depan, perlu setup workstation lengkap.',
 'high', 'pending', 3, NOW() - INTERVAL 12 HOUR);
