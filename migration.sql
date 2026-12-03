-- OPSIONAL. api.php sudah membuat tabel jurnal ini otomatis saat pertama dipakai.
-- Jalankan file ini di phpMyAdmin hanya jika user database tidak punya hak CREATE TABLE.

CREATE TABLE IF NOT EXISTS journals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  journal_date DATE NOT NULL,
  description VARCHAR(255) NOT NULL,
  ref_type VARCHAR(20) DEFAULT NULL,
  ref_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS journal_lines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  journal_id INT NOT NULL,
  kode_akun VARCHAR(20) NOT NULL,
  debit DECIMAL(14,2) NOT NULL DEFAULT 0,
  credit DECIMAL(14,2) NOT NULL DEFAULT 0,
  KEY idx_journal (journal_id),
  KEY idx_akun (kode_akun)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
