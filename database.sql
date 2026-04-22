-- ============================================================
-- DATABASE: dbtugasharian
-- Buat database terlebih dahulu, lalu pilih database ini
-- ============================================================

CREATE DATABASE IF NOT EXISTS dbtugasharian;
USE dbtugasharian;

-- ============================================================
-- TABEL: todolist
-- Menyimpan semua data tugas harian
-- ============================================================
CREATE TABLE IF NOT EXISTS todolist (
  id        INT AUTO_INCREMENT PRIMARY KEY,  -- ID unik, otomatis naik
  taskname  VARCHAR(100) NOT NULL,           -- Nama tugas, max 100 karakter
  status    ENUM('selesai', 'belum selesai') NOT NULL DEFAULT 'belum selesai', -- Hanya 2 nilai yang boleh
  prioritas ENUM('tinggi', 'sedang', 'rendah') NOT NULL DEFAULT 'sedang',      -- Hanya 3 nilai yang boleh
  tanggal   DATE NOT NULL                    -- Format tanggal: YYYY-MM-DD
);

-- ============================================================
-- DATA CONTOH (opsional, bisa dihapus)
-- Untuk keperluan testing/demo
-- ============================================================
INSERT INTO todolist (taskname, status, prioritas, tanggal) VALUES
('Belajar PHP dan MySQL',      'selesai',       'tinggi', '2025-04-20'),
('Kerjakan soal USK',          'belum selesai', 'tinggi', '2025-04-22'),
('Buat laporan praktikum',     'belum selesai', 'sedang', '2025-04-23'),
('Olahraga pagi',              'selesai',       'rendah', '2025-04-21');
